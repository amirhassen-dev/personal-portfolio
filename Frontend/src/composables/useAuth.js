import { reactive, computed } from 'vue'
import { api } from '../services/api'

const state = reactive({
  user: null,
  role: null,
  roles: [],
  permissions: [],
  redirectTo: null,
  sessionExpiresAt: null,
  authChecked: false,
  authLoading: false,
})

const applyAuthPayload = (payload) => {
  state.user = payload?.user || null
  state.role = payload?.role || null
  state.roles = Array.isArray(payload?.roles) ? payload.roles : []
  state.permissions = Array.isArray(payload?.permissions) ? payload.permissions : []
  state.redirectTo = payload?.redirect_to || null
  state.sessionExpiresAt = payload?.session_expires_at || null
}

const SESSION_HINT_KEY = 'dc_session_active'

const setSessionHint = (active) => {
  try {
    if (active) {
      localStorage.setItem(SESSION_HINT_KEY, '1')
    } else {
      localStorage.removeItem(SESSION_HINT_KEY)
    }
  } catch {
    // Ignore storage errors
  }
}

const hasSessionHint = () => {
  try {
    return localStorage.getItem(SESSION_HINT_KEY) === '1'
  } catch {
    return false
  }
}

const clearAuthState = () => {
  state.user = null
  state.role = null
  state.roles = []
  state.permissions = []
  state.redirectTo = null
  state.sessionExpiresAt = null
  setSessionHint(false)
  // Remove legacy insecure storage keys if present from older builds
  try {
    localStorage.removeItem('portfolio_token')
    localStorage.removeItem('client_last_project_token')
  } catch {
    // Ignore storage errors
  }
}

export function useAuth() {
  const isAuthenticated = computed(() => !!state.user && !!state.role)
  const isAdmin = computed(() => isAuthenticated.value && state.roles.includes('admin'))
  const isClient = computed(() => isAuthenticated.value && state.roles.includes('client') && !state.roles.includes('admin'))
  const user = computed(() => state.user)
  const role = computed(() => state.role)
  const roles = computed(() => state.roles)
  const permissions = computed(() => state.permissions)
  const authChecked = computed(() => state.authChecked)
  const authLoading = computed(() => state.authLoading)
  const sessionExpiresAt = computed(() => state.sessionExpiresAt)

  const hasPermission = (permissionName) => {
    return state.permissions.includes(permissionName)
  }

  /**
   * Hydrate authentication state strictly from backend server session.
   * Only probes /auth/user when a non-sensitive session hint is present
   * (or when opening a protected hash route), avoiding 401 console noise for guests.
   * Never trusts client-side storage for roles, permissions, or access control.
   */
  const initAuth = async () => {
    const hash = (window.location.hash || '').toLowerCase()
    const isProtectedHash = hash.startsWith('#admin-dashboard') || hash.startsWith('#client-dashboard')

    if (!hasSessionHint() && !isProtectedHash) {
      clearAuthState()
      state.authChecked = true
      state.authLoading = false
      return false
    }

    state.authLoading = true
    try {
      const res = await api.getCurrentUser()
      applyAuthPayload(res.data)
      setSessionHint(true)
    } catch {
      clearAuthState()
    } finally {
      state.authChecked = true
      state.authLoading = false
    }
    return isAuthenticated.value
  }

  const login = async (email, password, remember = false) => {
    state.authLoading = true
    try {
      const res = await api.login({ email, password, remember })
      applyAuthPayload(res.data)
      setSessionHint(true)
      state.authChecked = true
      return res.data
    } finally {
      state.authLoading = false
    }
  }

  const logout = async () => {
    try {
      await api.logout()
    } catch {
      // Session may already be expired server-side
    } finally {
      clearAuthState()
      state.authChecked = true
    }
  }

  const forgotPassword = async (email) => {
    const res = await api.forgotPassword(email)
    return res.data
  }

  const resetPassword = async (payload) => {
    const res = await api.resetPassword(payload)
    return res.data
  }

  const changePassword = async (payload) => {
    const res = await api.changePassword(payload)
    return res.data
  }

  const handleUnauthorized = () => {
    clearAuthState()
    state.authChecked = true
  }

  return {
    user,
    role,
    roles,
    permissions,
    isAuthenticated,
    isAdmin,
    isClient,
    authChecked,
    authLoading,
    sessionExpiresAt,
    hasPermission,
    initAuth,
    login,
    logout,
    forgotPassword,
    resetPassword,
    changePassword,
    handleUnauthorized,
    clearAuthState,
  }
}
