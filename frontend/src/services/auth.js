import { ref, computed } from 'vue'
import { apiFetch } from './http'
const user = ref(null), initialized = ref(false)
const authenticated = computed(() => !!user.value)
const userRole = computed(() => user.value?.rol || '')
async function checkSession(){ try { const d=await apiFetch('/api/session.php'); user.value=d.user||null } catch { user.value=null } finally { initialized.value=true } }
async function login(credentials){ const d=await apiFetch('/api/login.php',{method:'POST',body:JSON.stringify(credentials)}); user.value=d.user; initialized.value=true; return d.user }
async function logout(){ try{await apiFetch('/api/logout.php',{method:'POST'})}finally{user.value=null}}
export function useAuth(){return {user,initialized,authenticated,userRole,checkSession,login,logout}}
