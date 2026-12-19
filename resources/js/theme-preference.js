export const THEME_VALUES = Object.freeze(['light', 'dark', 'system']);

export function normalizeThemePreference(preference) {
    return THEME_VALUES.includes(preference) ? preference : 'system';
}

export function resolveThemePreference(preference, prefersDark) {
    const normalized = normalizeThemePreference(preference);

    return normalized === 'system' ? (prefersDark ? 'dark' : 'light') : normalized;
}

export function createThemePreferenceController({
    initialPreference = 'system',
    updateUrl = '',
    csrfToken = '',
    fetchImpl = (...args) => window.fetch(...args),
    applyPreference = () => {},
    onSelect = () => {},
    onSuccess = () => {},
    onError = () => {},
} = {}) {
    let savedPreference = normalizeThemePreference(initialPreference);
    let desiredPreference = savedPreference;
    let saving = false;
    let disposed = false;
    let savePromise = Promise.resolve();

    async function confirmThemeResponse(response, attemptedPreference) {
        if (!response || response.redirected) {
            throw new Error('Theme preference update was redirected.');
        }

        if (!response.ok) {
            throw new Error(`Theme preference update failed with status ${response.status}.`);
        }

        const contentType = response.headers?.get?.('content-type') ?? '';
        if (!contentType.toLowerCase().includes('application/json')) {
            throw new Error('Theme preference update returned a non-JSON response.');
        }

        let payload;

        try {
            payload = await response.json();
        } catch (error) {
            throw new Error('Theme preference update returned invalid JSON.');
        }

        if (!THEME_VALUES.includes(payload?.theme)) {
            throw new Error('Theme preference update returned an invalid theme.');
        }

        if (payload.theme !== attemptedPreference) {
            throw new Error('Theme preference update did not confirm the selected theme.');
        }

        return payload.theme;
    }

    function save() {
        if (disposed) {
            return Promise.resolve();
        }

        if (saving) {
            return savePromise;
        }

        if (desiredPreference === savedPreference) {
            return Promise.resolve();
        }

        if (!updateUrl) {
            const error = new Error('Theme preference update endpoint is unavailable.');
            desiredPreference = savedPreference;
            applyPreference(savedPreference);
            onError(error, { stale: false });

            return Promise.resolve();
        }

        saving = true;
        savePromise = (async () => {
            try {
                while (!disposed && desiredPreference !== savedPreference) {
                    const attemptedPreference = desiredPreference;

                    try {
                        const response = await fetchImpl(updateUrl, {
                            method: 'PATCH',
                            credentials: 'same-origin',
                            cache: 'no-store',
                            keepalive: true,
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({ theme: attemptedPreference }),
                        });

                        const confirmedPreference = await confirmThemeResponse(response, attemptedPreference);
                        savedPreference = confirmedPreference;

                        if (desiredPreference === attemptedPreference) {
                            applyPreference(confirmedPreference);
                            onSuccess(confirmedPreference);
                        }
                    } catch (error) {
                        const stale = desiredPreference !== attemptedPreference;

                        if (!stale) {
                            desiredPreference = savedPreference;
                            applyPreference(savedPreference);
                        }

                        onError(error, { stale });
                    }
                }
            } finally {
                saving = false;
            }
        })();

        return savePromise;
    }

    function select(preference) {
        if (disposed) {
            return Promise.resolve();
        }

        desiredPreference = normalizeThemePreference(preference);
        applyPreference(desiredPreference);
        onSelect(desiredPreference);

        return save();
    }

    function sync(preference) {
        if (disposed || saving) {
            return;
        }

        savedPreference = normalizeThemePreference(preference);
        desiredPreference = savedPreference;
        applyPreference(savedPreference);
        onSelect(savedPreference);
    }

    return {
        select,
        save,
        sync,
        get savedPreference() {
            return savedPreference;
        },
        get desiredPreference() {
            return desiredPreference;
        },
        get isSaving() {
            return saving;
        },
        dispose() {
            disposed = true;
        },
    };
}
