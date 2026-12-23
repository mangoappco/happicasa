/**
 * TruequeRD - Centralized API & Fetch Helper
 * Inyecta automáticamente cabeceras CSRF y gestiona errores JSON.
 */

export function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    if (meta && meta.getAttribute('content')) {
        return meta.getAttribute('content');
    }
    const input = document.querySelector('input[name="_csrf"]');
    return input ? input.value : '';
}

export async function request(endpoint, options = {}) {
    const defaultHeaders = {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
    };

    const csrf = getCsrfToken();
    if (csrf && !['GET', 'HEAD'].includes(options.method?.toUpperCase())) {
        defaultHeaders['X-CSRF-Token'] = csrf;
    }

    if (options.body && typeof options.body === 'object' && !(options.body instanceof FormData)) {
        defaultHeaders['Content-Type'] = 'application/json';
        options.body = JSON.stringify(options.body);
    }

    const config = {
        ...options,
        headers: {
            ...defaultHeaders,
            ...options.headers
        }
    };

    try {
        const response = await fetch(endpoint, config);
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || data.message || `Error HTTP ${response.status}`);
        }

        return data;
    } catch (err) {
        console.error(`[AmorPeludo API] Error en ${endpoint}:`, err);
        throw err;
    }
}

export const api = {
    get: (endpoint, headers = {}) => request(endpoint, { method: 'GET', headers }),
    post: (endpoint, body = {}, headers = {}) => request(endpoint, { method: 'POST', body, headers }),
    put: (endpoint, body = {}, headers = {}) => request(endpoint, { method: 'PUT', body, headers }),
    delete: (endpoint, headers = {}) => request(endpoint, { method: 'DELETE', headers })
};
