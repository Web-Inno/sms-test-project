import assert from 'node:assert/strict';
import test from 'node:test';
import {
    createThemePreferenceController,
    normalizeThemePreference,
    resolveThemePreference,
} from '../../resources/js/theme-preference.js';

function fakeResponse({
    status = 200,
    body = { theme: 'dark' },
    contentType = 'application/json',
    redirected = false,
    jsonError = false,
} = {}) {
    return {
        status,
        ok: status >= 200 && status < 300,
        redirected,
        headers: {
            get: (name) => (name.toLowerCase() === 'content-type' ? contentType : null),
        },
        async json() {
            if (jsonError) {
                throw new Error('Invalid JSON');
            }

            return body;
        },
    };
}

function deferred() {
    let resolve;
    let reject;
    const promise = new Promise((resolvePromise, rejectPromise) => {
        resolve = resolvePromise;
        reject = rejectPromise;
    });

    return { promise, resolve, reject };
}

function flushTasks() {
    return new Promise((resolve) => setImmediate(resolve));
}

test('normalizes supported theme preferences', () => {
    assert.equal(normalizeThemePreference('light'), 'light');
    assert.equal(normalizeThemePreference('dark'), 'dark');
    assert.equal(normalizeThemePreference('system'), 'system');
    assert.equal(normalizeThemePreference('neon'), 'system');
    assert.equal(normalizeThemePreference(null), 'system');
});

test('resolves system preference from the current system appearance', () => {
    assert.equal(resolveThemePreference('system', true), 'dark');
    assert.equal(resolveThemePreference('system', false), 'light');
    assert.equal(resolveThemePreference('light', true), 'light');
    assert.equal(resolveThemePreference('dark', false), 'dark');
});

test('applies a theme immediately and persists a confirmed JSON response', async () => {
    const applied = [];
    const errors = [];
    const requests = [];

    const controller = createThemePreferenceController({
        initialPreference: 'system',
        updateUrl: '/preferences/theme',
        csrfToken: 'csrf-token',
        fetchImpl: async (url, options) => {
            requests.push({ url, options });

            return fakeResponse({ body: { theme: 'dark' } });
        },
        applyPreference: (preference) => applied.push(preference),
        onError: (error, meta) => errors.push({ error, meta }),
    });

    await controller.select('dark');

    assert.equal(applied.at(-1), 'dark');
    assert.equal(controller.savedPreference, 'dark');
    assert.equal(controller.desiredPreference, 'dark');
    assert.equal(requests.length, 1);
    assert.equal(requests[0].url, '/preferences/theme');
    assert.equal(requests[0].options.method, 'PATCH');
    assert.equal(requests[0].options.cache, 'no-store');
    assert.equal(requests[0].options.headers['X-CSRF-TOKEN'], 'csrf-token');
    assert.deepEqual(JSON.parse(requests[0].options.body), { theme: 'dark' });
    assert.equal(errors.length, 0);
});

test('reverts and reports a redirected save response', async () => {
    const applied = [];
    const errors = [];

    const controller = createThemePreferenceController({
        initialPreference: 'system',
        updateUrl: '/preferences/theme',
        fetchImpl: async () => fakeResponse({
            redirected: true,
            contentType: 'text/html',
            body: null,
        }),
        applyPreference: (preference) => applied.push(preference),
        onError: (error, meta) => errors.push({ error, meta }),
    });

    await controller.select('dark');

    assert.equal(controller.savedPreference, 'system');
    assert.equal(controller.desiredPreference, 'system');
    assert.equal(applied.at(-1), 'system');
    assert.equal(errors.length, 1);
    assert.equal(errors[0].meta.stale, false);
    assert.match(errors[0].error.message, /redirected/i);
});

test('reverts and reports a successful non-JSON response', async () => {
    const applied = [];
    const errors = [];

    const controller = createThemePreferenceController({
        initialPreference: 'system',
        updateUrl: '/preferences/theme',
        fetchImpl: async () => fakeResponse({
            contentType: 'text/html',
            body: null,
        }),
        applyPreference: (preference) => applied.push(preference),
        onError: (error, meta) => errors.push({ error, meta }),
    });

    await controller.select('dark');

    assert.equal(controller.savedPreference, 'system');
    assert.equal(applied.at(-1), 'system');
    assert.equal(errors.length, 1);
    assert.equal(errors[0].meta.stale, false);
    assert.match(errors[0].error.message, /non-JSON/i);
});

test('reverts and reports a non-success HTTP status', async () => {
    const applied = [];
    const errors = [];

    const controller = createThemePreferenceController({
        initialPreference: 'system',
        updateUrl: '/preferences/theme',
        fetchImpl: async () => fakeResponse({ status: 419, body: null }),
        applyPreference: (preference) => applied.push(preference),
        onError: (error, meta) => errors.push({ error, meta }),
    });

    await controller.select('dark');

    assert.equal(controller.savedPreference, 'system');
    assert.equal(applied.at(-1), 'system');
    assert.equal(errors.length, 1);
    assert.equal(errors[0].meta.stale, false);
    assert.match(errors[0].error.message, /419/);
});

test('serializes rapid selections so the latest choice is persisted last', async () => {
    const applied = [];
    const errors = [];
    const requestThemes = [];
    const firstResponse = deferred();
    const secondResponse = deferred();

    const controller = createThemePreferenceController({
        initialPreference: 'system',
        updateUrl: '/preferences/theme',
        fetchImpl: async (url, options) => {
            requestThemes.push(JSON.parse(options.body).theme);

            return requestThemes.length === 1 ? firstResponse.promise : secondResponse.promise;
        },
        applyPreference: (preference) => applied.push(preference),
        onError: (error, meta) => errors.push({ error, meta }),
    });

    const firstSave = controller.select('dark');
    const secondSave = controller.select('light');

    assert.deepEqual(requestThemes, ['dark']);
    assert.equal(applied.at(-1), 'light');

    firstResponse.resolve(fakeResponse({ body: { theme: 'dark' } }));
    await flushTasks();

    assert.deepEqual(requestThemes, ['dark', 'light']);
    assert.equal(controller.savedPreference, 'dark');
    assert.equal(controller.desiredPreference, 'light');
    assert.equal(applied.at(-1), 'light');

    secondResponse.resolve(fakeResponse({ body: { theme: 'light' } }));
    await Promise.all([firstSave, secondSave]);

    assert.equal(controller.savedPreference, 'light');
    assert.equal(controller.desiredPreference, 'light');
    assert.equal(applied.at(-1), 'light');
    assert.equal(errors.length, 0);
});

test('does not let a stale failed request overwrite a newer selection', async () => {
    const applied = [];
    const errors = [];
    const requestThemes = [];
    const firstResponse = deferred();
    const secondResponse = deferred();

    const controller = createThemePreferenceController({
        initialPreference: 'system',
        updateUrl: '/preferences/theme',
        fetchImpl: async (url, options) => {
            requestThemes.push(JSON.parse(options.body).theme);

            return requestThemes.length === 1 ? firstResponse.promise : secondResponse.promise;
        },
        applyPreference: (preference) => applied.push(preference),
        onError: (error, meta) => errors.push({ error, meta }),
    });

    const firstSave = controller.select('dark');
    const secondSave = controller.select('light');

    firstResponse.reject(new Error('Network unavailable'));
    await flushTasks();

    assert.deepEqual(requestThemes, ['dark', 'light']);
    assert.equal(controller.savedPreference, 'system');
    assert.equal(controller.desiredPreference, 'light');
    assert.equal(applied.at(-1), 'light');
    assert.equal(errors.length, 1);
    assert.equal(errors[0].meta.stale, true);

    secondResponse.resolve(fakeResponse({ body: { theme: 'light' } }));
    await Promise.all([firstSave, secondSave]);

    assert.equal(controller.savedPreference, 'light');
    assert.equal(controller.desiredPreference, 'light');
    assert.equal(applied.at(-1), 'light');
});

test('sync restores the latest saved preference without sending a request', async () => {
    const applied = [];
    let fetchCalls = 0;

    const controller = createThemePreferenceController({
        initialPreference: 'dark',
        updateUrl: '/preferences/theme',
        fetchImpl: async () => {
            fetchCalls += 1;

            return fakeResponse({ body: { theme: 'light' } });
        },
        applyPreference: (preference) => applied.push(preference),
    });

    await controller.select('light');
    assert.equal(controller.savedPreference, 'light');
    controller.sync('dark');

    assert.equal(controller.savedPreference, 'dark');
    assert.equal(controller.desiredPreference, 'dark');
    assert.equal(applied.at(-1), 'dark');
    assert.equal(fetchCalls, 1);
});
