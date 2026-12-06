import { apiFetch } from './http'

export async function obtenerPalabras() {
  const response = await apiFetch('/api/diccionario/index.php')
  return response.data
}

export async function agregarPalabra(datos) {
  return await apiFetch('/api/diccionario/store.php', {
    method: 'POST',
    body: JSON.stringify(datos)
  })
}

export async function editarPalabra(datos) {
  return await apiFetch('/api/diccionario/update.php', {
    method: 'PUT',
    body: JSON.stringify(datos)
  })
}

export async function cambiarEstadoPalabra(id, activo) {
  return await apiFetch('/api/diccionario/status.php', {
    method: 'PATCH',
    body: JSON.stringify({ id, activo })
  })
}