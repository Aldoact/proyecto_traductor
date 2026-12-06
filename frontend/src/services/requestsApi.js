
import { apiFetch } from './http'

// Solicitudes del cliente autenticado
export async function listarMisSolicitudes() {
  const response = await apiFetch('/api/solicitudes/mine.php')
  return response.data ?? []
}

// Todas las solicitudes: solo administradores
export async function listarSolicitudes() {
  const response = await apiFetch('/api/solicitudes/')
  return response.data ?? []
}

// Crear solicitud: cliente
export async function crearSolicitud(datos) {
  return await apiFetch('/api/solicitudes/store.php', {
    method: 'POST',
    body: JSON.stringify({
      servicio_id: datos.servicio_id,
      observaciones: datos.observaciones ?? ''
    })
  })
}

// Autorizar solicitud
export async function autorizarSolicitud(id) {
  return await apiFetch(`/api/solicitudes/authorize.php?id=${id}`, {
    method: 'PATCH'
  })
}

// Rechazar solicitud
export async function rechazarSolicitud(id, observaciones) {
  return await apiFetch(`/api/solicitudes/reject.php?id=${id}`, {
    method: 'PATCH',
    body: JSON.stringify({ observaciones })
  })
}

// Programar solicitud
export async function programarSolicitud(id, datos) {
  return await apiFetch(`/api/solicitudes/schedule.php?id=${id}`, {
    method: 'PATCH',
    body: JSON.stringify({
      fecha_programada: datos.fecha_programada,
      observaciones: datos.observaciones ?? ''
    })
  })
}

// Iniciar servicio
export async function iniciarSolicitud(id) {
  return await apiFetch(`/api/solicitudes/start.php?id=${id}`, {
    method: 'PATCH'
  })
}

// Completar servicio
export async function completarSolicitud(id, observaciones = '') {
  return await apiFetch(`/api/solicitudes/complete.php?id=${id}`, {
    method: 'PATCH',
    body: JSON.stringify({ observaciones })
  })
}

// Cancelar solicitud
export async function cancelarSolicitud(id, observaciones = '') {
  return await apiFetch(`/api/solicitudes/cancel.php?id=${id}`, {
    method: 'PATCH',
    body: JSON.stringify({ observaciones })
  })
}

// Consultar historial
export async function obtenerHistorial(id) {
  const response = await apiFetch(`/api/solicitudes/history.php?id=${id}`)
  return response.data ?? []
}
