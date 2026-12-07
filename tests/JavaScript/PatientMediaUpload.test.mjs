import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';
import vm from 'node:vm';

const source = readFileSync(new URL('../../public/default/admin/js/patient-media-upload.js', import.meta.url), 'utf8');
const MB = 1024 * 1024;

function fixture(compressor) {
    const revoked = [];
    let urlId = 0;
    const root = { Compressor: compressor };
    vm.runInNewContext(source, {
        window: root,
        File,
        URL: {
            createObjectURL: () => 'blob:preview-' + ++urlId,
            revokeObjectURL: (url) => revoked.push(url),
        },
    });
    const state = root.patientMediaUpload();
    state.$refs = { filesInput: { value: 'selected' } };
    const uploads = [];
    const changes = [];
    state.$wire = {
        $set: (...args) => changes.push(args),
        $uploadMultiple: (...args) => uploads.push(args),
        uploadImages: async () => {},
    };
    return { state, root, revoked, uploads, changes };
}

function photo(size, type = 'image/jpeg', name = 'scan.jpg') {
    return new File([new Uint8Array(size)], name, { type });
}

const selection = (...files) => ({ target: { files } });
const tick = () => new Promise((resolve) => setImmediate(resolve));

test('files at or below 1 MB are kept unchanged', async () => {
    const { state } = fixture(() => { throw new Error('Must not compress'); });
    for (const size of [512, MB]) {
        const file = photo(size);
        assert.equal(await state.compressImage(file), file);
    }
});

test('large PNG is compressed and its filename matches the resulting format', async () => {
    let options;
    const { state } = fixture(function (file, config) {
        options = config;
        config.success(new Blob([new Uint8Array(500)], { type: 'image/webp' }));
    });
    const result = await state.compressImage(photo(MB + 1, 'image/png', 'scan.png'));
    assert.equal(result.type, 'image/webp');
    assert.equal(result.name, 'scan.webp');
    assert.equal(result.size, 500);
    assert.equal(options.quality, 0.85);
    assert.equal(options.maxWidth, 4096);
});

test('compression never replaces the source with a bigger file', async () => {
    const { state } = fixture(function (file, options) {
        options.success(new Blob([new Uint8Array(file.size + 1)], { type: file.type }));
    });
    const file = photo(MB + 1);
    assert.equal(await state.compressImage(file), file);
});

test('upload progress, previews and readiness follow the actual upload callbacks', async () => {
    const { state, uploads, revoked } = fixture();
    const file = photo(100);
    const pending = state.selectFiles(selection(file));
    await tick();
    assert.equal(state.uploading, true);
    assert.equal(state.busy, true);
    assert.equal(state.ready, false);
    assert.equal(state.previews[0].name, file.name);
    assert.equal(uploads[0][1][0], file);
    uploads[0][4]({ detail: { progress: 47 } });
    assert.equal(state.progress, 47);
    uploads[0][2]();
    await pending;
    assert.equal(state.progress, 100);
    assert.equal(state.ready, true);
    assert.equal(state.busy, false);
    state.clearSelection();
    assert.equal(state.previews.length, 0);
    assert.equal(state.ready, false);
    assert.deepEqual(revoked, ['blob:preview-1']);
    assert.equal(state.$refs.filesInput.value, '');
});

test('failed uploads cannot be saved and permit choosing the same file again', async () => {
    const { state, uploads } = fixture();
    const pending = state.selectFiles(selection(photo(100)));
    await tick();
    uploads[0][3]();
    await pending;
    assert.equal(state.ready, false);
    assert.equal(state.busy, false);
    assert.notEqual(state.error, '');
    assert.equal(state.$refs.filesInput.value, '');
});

test('invalid file types and batches larger than 10 never start uploads', async () => {
    for (const files of [[photo(100, 'image/svg+xml', 'scan.svg')], Array.from({ length: 11 }, () => photo(100))]) {
        const { state, uploads } = fixture();
        await state.selectFiles(selection(...files));
        assert.equal(uploads.length, 0);
        assert.equal(state.ready, false);
        assert.notEqual(state.error, '');
    }
});

test('compression errors and files still exceeding 10 MB never start uploads', async () => {
    for (const compressor of [
        function (file, options) { options.error(new Error('Invalid image')); },
        function (file, options) { options.success(file); },
    ]) {
        const { state, uploads } = fixture(compressor);
        await state.selectFiles(selection(photo(11 * MB)));
        assert.equal(uploads.length, 0);
        assert.equal(state.busy, false);
        assert.notEqual(state.error, '');
    }
});

test('save is blocked until upload completes and previews survive server validation errors', async () => {
    const { state } = fixture();
    let calls = 0;
    state.$wire.uploadImages = async () => { calls++; };
    await state.saveImages();
    assert.equal(calls, 0);
    state.ready = true;
    state.previews = [{ url: 'blob:pending' }];
    await state.saveImages();
    assert.equal(calls, 1);
    assert.equal(state.saving, false);
    assert.equal(state.previews.length, 1);
    state.clearSelection();
    assert.equal(state.previews.length, 0);
});
