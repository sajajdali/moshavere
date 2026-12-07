import assert from 'node:assert/strict';
import { spawn } from 'node:child_process';
import { readFile, mkdir, writeFile } from 'node:fs/promises';
import { createServer } from 'node:net';
import { resolve } from 'node:path';
import { pathToFileURL } from 'node:url';
import { setTimeout as delay } from 'node:timers/promises';

const root = process.cwd();
const template = await readFile(resolve(root, 'Modules/Finance/resources/views/components/worksheet-modal.blade.php'), 'utf8');
const expression = template.match(/<div wire:ignore x-data="([\s\S]*?)">/)[1];
const styles = template.match(/<style>([\s\S]*?)<\/style>/)[1];
const directory = resolve(root, 'storage/framework/testing');
await mkdir(directory, { recursive: true });
const fixture = resolve(directory, 'worksheet-select2.html');
const local = (path) => pathToFileURL(resolve(root, path)).href;
await writeFile(fixture, `<!doctype html><html dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="${local('public/assets/admin/plugins/bootstrap/css/bootstrap.min.css')}">
<link rel="stylesheet" href="${local('public/assets/admin/css/style.css')}">
<link rel="stylesheet" href="${local('public/assets/admin/css/specific-day-appointment.css')}">
<style>${styles}</style></head><body class="modal-open">
<div class="sar-root"><div class="modal show" id="financialWorksheetModal" style="display:block"><div class="modal-dialog modal-dialog-centered"><form class="modal-content">
<div class="sar-head"><div class="sar-title">ثبت کاربرگ مالی</div><div class="sar-when">اطلاعات مراجع و کاربرگ</div></div>
<div class="sar-body"><section class="sar-section"><div class="sar-section-title"><strong>مشخصات مراجع جدید</strong><span></span></div><div class="sar-grid" id="profile-grid"></div></section>
<section class="sar-section"><div class="sar-section-title"><strong>اطلاعات کاربرگ</strong><span></span></div><div class="sar-grid" id="doctor-grid"></div></section></div>
<div class="sar-foot"><button type="button" class="sar-button sar-primary">ذخیره ردیف</button></div>
</form></div></div></div>
<script>window.livewireScriptConfig = {};</script>
<script src="${local('public/assets/admin/plugins/jquery/jquery.min.js')}"></script>
<script src="${local('vendor/livewire/livewire/dist/livewire.js')}"></script>
<script src="${local('public/assets/admin/plugins/select2/select2.full.min.js')}"></script>
<script>
window.errors = [];
window.addEventListener('error', event => errors.push(event.message));
window.patientForm = Alpine.reactive({form: {doctor_id: '2'}, set(path, value) { this.form.doctor_id = value; }});
Alpine.magic('wire', () => patientForm);
document.getElementById('profile-grid').innerHTML = Array.from({length: 10}, (_, i) => '<label class="sar-field"><span class="sar-label">مشخصات مراجع ' + i + '</span><input class="sar-input"></label>').join('');
window.addDoctor = () => {
    const wrapper = document.createElement('div');
    wrapper.setAttribute('wire:ignore', '');
    wrapper.setAttribute('x-data', ${JSON.stringify(expression)});
    wrapper.innerHTML = '<select id="worksheet-doctor" x-ref="doctor"><option value="">انتخاب پزشک</option><option value="2">علی رضایی</option><option value="3">سارا احمدی</option>' + Array.from({length: 60}, (_, i) => '<option value="' + (i + 10) + '">پزشک آزمایشی ' + i + '</option>').join('') + '</select>';
    document.getElementById('doctor-grid').append(wrapper);
};
addDoctor();
document.getElementById('doctor-grid').insertAdjacentHTML('beforeend', Array.from({length: 8}, (_, i) => '<label class="sar-field"><span class="sar-label">اطلاعات کاربرگ ' + i + '</span><input class="sar-input"></label>').join(''));
Alpine.start();
</script></body></html>`);

const probe = createServer();
await new Promise(done => probe.listen(0, '127.0.0.1', done));
const port = probe.address().port;
await new Promise(done => probe.close(done));
const pageUrl = pathToFileURL(fixture).href;
const browser = spawn('C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe', [
    '--headless=new', '--disable-gpu', '--no-first-run', '--no-default-browser-check',
    '--disable-background-networking', '--remote-debugging-address=127.0.0.1',
    `--remote-debugging-port=${port}`, `--user-data-dir=${resolve(directory, 'edge-worksheet-' + Date.now())}`, pageUrl,
], { stdio: ['ignore', 'ignore', 'pipe'], windowsHide: true });
let browserLog = '';
browser.stderr.on('data', data => { browserLog += data; });
let socket, id = 0;
const pending = new Map();
function send(method, params = {}) {
    return new Promise((done, reject) => {
        const requestId = ++id;
        pending.set(requestId, { done, reject });
        socket.send(JSON.stringify({ id: requestId, method, params }));
    });
}
async function evaluate(expression) {
    const result = await send('Runtime.evaluate', { expression, returnByValue: true, awaitPromise: true });
    if (result.exceptionDetails) throw new Error(result.exceptionDetails.exception?.description || result.exceptionDetails.text);
    return result.result.value;
}
try {
    let target;
    for (let attempt = 0; attempt < 100 && !target; attempt++) {
        try { target = (await (await fetch(`http://127.0.0.1:${port}/json/list`)).json()).find(item => item.url === pageUrl); } catch {}
        if (!target) await delay(100);
    }
    assert.ok(target, 'Browser fixture did not open: ' + browserLog);
    socket = new WebSocket(target.webSocketDebuggerUrl);
    await new Promise((done, reject) => { socket.addEventListener('open', done); socket.addEventListener('error', reject); });
    socket.addEventListener('message', ({ data }) => {
        const response = JSON.parse(data), callback = pending.get(response.id);
        if (!callback) return;
        pending.delete(response.id);
        response.error ? callback.reject(new Error(response.error.message)) : callback.done(response.result);
    });
    await delay(500);
    assert.equal(await evaluate(`!!$('#worksheet-doctor').data('select2')`), true, 'Select2 must initialize after Alpine registers the child select');
    assert.equal(await evaluate(`$('#worksheet-doctor').val()`), '2', 'Initial physician must be selected');
    assert.equal(await evaluate(`document.getElementById('worksheet-doctor').getBoundingClientRect().width <= 1`), true, 'Native select must be visually hidden');
    async function checkDropdownViewport(width, height) {
        await send('Emulation.setDeviceMetricsOverride', { width, height, deviceScaleFactor: 1, mobile: false });
        await delay(80);
        await evaluate(`(() => { $('#worksheet-doctor').select2('close'); const body = document.querySelector('.sar-body'); const selection = document.querySelector('.select2-selection'); body.scrollTop += selection.getBoundingClientRect().bottom - body.getBoundingClientRect().bottom + 4; $('#worksheet-doctor').select2('open'); })()`);
        await delay(50);
        const bounds = await evaluate(`(() => {
            const dropdown = document.querySelector('.select2-dropdown').getBoundingClientRect();
            const selection = document.querySelector('.select2-selection').getBoundingClientRect();
            const body = document.querySelector('.sar-body').getBoundingClientRect();
            const results = document.querySelector('.select2-results__options');
            return {top: dropdown.top, bottom: dropdown.bottom, selectionBottom: selection.bottom, bodyBottom: body.bottom, viewport: innerHeight, scrolls: results.scrollHeight > results.clientHeight};
        })()`);
        assert.ok(bounds.top >= bounds.selectionBottom - 2, `Dropdown must open below the field at ${width}x${height}: ${JSON.stringify(bounds)}`);
        assert.ok(bounds.bottom <= Math.min(bounds.bodyBottom, bounds.viewport) + 2, `Dropdown must remain visible at ${width}x${height}: ${JSON.stringify(bounds)}`);
        assert.equal(bounds.scrolls, true, 'Long physician lists must scroll');
        await evaluate(`$('#worksheet-doctor').select2('close'); void 0;`);
    }
    await checkDropdownViewport(1000, 800);
    await checkDropdownViewport(390, 650);
    await checkDropdownViewport(700, 420);
    await evaluate(`$('#worksheet-doctor').select2('open'); $('.select2-search__field').val('سارا').trigger('input').trigger('keyup'); void 0;`);
    assert.equal(await evaluate(`$('.select2-results__option').filter((i, el) => el.textContent.includes('سارا')).length`), 1, 'Physician search must work');
    assert.equal(await evaluate(`!!document.querySelector('#financialWorksheetModal .select2-dropdown')`), true, 'Dropdown must stay inside the modal');
    await evaluate(`$('#worksheet-doctor').val('3').trigger('change'); void 0;`);
    assert.equal(await evaluate(`patientForm.form.doctor_id`), '3', 'Selection must update Livewire state');
    await evaluate(`patientForm.form.doctor_id = '2';`);
    await delay(50);
    assert.equal(await evaluate(`$('#worksheet-doctor').val()`), '2', 'Server changes must update selection');
    await evaluate(`document.querySelector('[x-data]').remove();`);
    await delay(50);
    assert.equal(await evaluate(`document.querySelectorAll('.select2-container').length`), 0, 'Leaving the step must remove Select2');
    await evaluate(`addDoctor();`);
    await delay(100);
    assert.equal(await evaluate(`!!$('#worksheet-doctor').data('select2')`), true, 'Returning to the step must initialize Select2 again');
    assert.deepEqual(await evaluate('errors'), []);
    console.log('PASS: physician Select2 hides native control, opens below within desktop/mobile/landscape viewport, scrolls 62 physicians, searches, syncs and reopens.');
} finally {
    if (socket?.readyState === WebSocket.OPEN) {
        socket.send(JSON.stringify({ id: ++id, method: 'Browser.close' }));
        await delay(250);
        socket.close();
    }
    if (browser.exitCode === null) browser.kill();
}
