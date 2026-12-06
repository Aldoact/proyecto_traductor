import { apiFetch } from './http'

export async function enviarSugerencia(datos) {
  return await apiFetch('/api/sugerencias/store.php', {
    method: 'POST',
    body: JSON.stringify(datos)
  })
}

// Consultar todas las sugerencias: solo administradores
export async function listarSugerencias() {
  const response = await apiFetch('/api/sugerencias/')
  return response.data ?? []
}

// Aprobar o rechazar una sugerencia
export async function revisarSugerencia(id, accion) {
  return await apiFetch('/api/sugerencias/review.php', {
    method: 'POST',
    body: JSON.stringify({ id, accion })
  })
}