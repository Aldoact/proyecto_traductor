export async function apiFetch(url, options = {}) {
    const response = await fetch(url, {
        ...options,
        credentials: 'include',
        headers: {
            Accept: 'application/json',
            ...(options.body ? { 'Content-Type': 'application/json' } : {}),
            ...options.headers
        }
    })

    const text = await response.text()

    let data = {}

    try {
        data = text ? JSON.parse(text) : {}
    } catch {
        console.error('Respuesta original del servidor:', text)

        throw new Error(
            'Respuesta inválida del servidor: ' + text.substring(0, 500)
        )
    }

    if (!response.ok) {
        const error = new Error(
            data.message || `Error HTTP ${response.status}`
        )

        error.status = response.status
        error.errors = data.errors || {}

        throw error
    }

    return data
}