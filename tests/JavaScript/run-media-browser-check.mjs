import { spawn } from 'node:child_process';
import { createServer } from 'node:net';
import { fileURLToPath } from 'node:url';
import { resolve } from 'node:path';
import { setTimeout as delay } from 'node:timers/promises';

const portProbe = createServer();
await new Promise((done) => portProbe.listen(0, '127.0.0.1', done));
const port = portProbe.address().port;
await new Promise((done) => portProbe.close(done));
const pageUrl = new URL('./PatientMediaCompression.browser.html', import.meta.url).href;
const workspace = fileURLToPath(new URL('../../', import.meta.url));
const child = spawn('C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe', [
    '--headless=new', '--disable-gpu', '--no-first-run', '--no-default-browser-check',
    '--disable-background-networking', '--remote-debugging-address=127.0.0.1',
    '--remote-debugging-port=' + port,
    '--user-data-dir=' + resolve(workspace, 'storage/framework/testing/edge-media-' + Date.now()),
    pageUrl,
], { stdio: 'ignore', windowsHide: true });
let socket;
let id = 0;
const pending = new Map();
function send(method, params = {}) {
    return new Promise((done, reject) => {
        const requestId = ++id;
        pending.set(requestId, { done, reject });
        socket.send(JSON.stringify({ id: requestId, method, params }));
    });
}

try {
    let target;
    const deadline = Date.now() + 20000;
    while (!target && Date.now() < deadline) {
        try {
            const targets = await (await fetch('http://127.0.0.1:' + port + '/json/list')).json();
            target = targets.find((item) => item.url === pageUrl);
        } catch {}
        if (!target) await delay(100);
    }
    if (!target) throw new Error('Headless browser did not open the fixture');
    socket = new WebSocket(target.webSocketDebuggerUrl);
    await new Promise((done, reject) => {
        socket.addEventListener('open', done, { once: true });
        socket.addEventListener('error', reject, { once: true });
    });
    socket.addEventListener('message', ({ data }) => {
        const response = JSON.parse(data);
        const callback = pending.get(response.id);
        if (!callback) return;
        pending.delete(response.id);
        if (response.error) callback.reject(new Error(response.error.message));
        else callback.done(response.result);
    });
    let result = 'Running';
    while (result === 'Running' && Date.now() < deadline) {
        const response = await send('Runtime.evaluate', {
            expression: 'document.getElementById("result")?.textContent || "Running"', returnByValue: true,
        });
        result = response.result.value;
        if (result === 'Running') await delay(100);
    }
    if (!result.startsWith('PASS:')) throw new Error(result);
    console.log(result);
} finally {
    if (socket?.readyState === WebSocket.OPEN) {
        socket.send(JSON.stringify({ id: ++id, method: 'Browser.close' }));
        await delay(500);
        socket.close();
    }
    if (child.exitCode === null) child.kill();
}
