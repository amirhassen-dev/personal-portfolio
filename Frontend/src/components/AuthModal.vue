<template>
  <div
    v-if="isOpen"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
    role="dialog"
    aria-modal="true"
    aria-labelledby="auth-modal-title"
  >
    <!-- Backdrop -->
    <div
      class="fixed inset-0 bg-slate-950/70 dark:bg-black/80 backdrop-blur-md transition-opacity"
      @click="$emit('close')"
    ></div>

    <!-- Modal Card -->
    <div class="relative z-10 w-full max-w-md rounded-3xl bg-white dark:bg-[#0B111D] border border-slate-200 dark:border-white/[0.1] shadow-2xl dark:shadow-[0_24px_70px_-15px_rgba(0,0,0,0.85)] overflow-hidden">
      <!-- Subtle top accent line -->
      <div class="h-1 w-full bg-gradient-to-r from-cyan-400 via-teal-400 to-emerald-400"></div>

      <!-- Close Button -->
      <button
        type="button"
        @click="$emit('close')"
        aria-label="Close login modal"
        class="absolute top-4 right-4 w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/[0.06] transition-colors cursor-pointer"
      >
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="M18 6L6 18M6 6l12 12" />
        </svg>
      </button>

      <div class="p-6 sm:p-8">
        <!-- Brand / Header -->
        <div class="flex flex-col items-center text-center mb-6">
          <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-cyan-500/15 to-emerald-500/15 border border-cyan-500/30 flex items-center justify-center text-cyan-600 dark:text-cyan-400 mb-3.5 shadow-[0_0_24px_-6px_rgba(6,182,212,0.45)]">
            <svg v-if="mode === 'login'" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
              <path d="m9 12 2 2 4-4" />
            </svg>
            <svg v-else class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
              <path d="M7 11V7a5 5 0 0 1 10 0v4" />
            </svg>
          </div>

          <h2 id="auth-modal-title" class="text-xl font-bold text-slate-900 dark:text-white tracking-tight">
            <span v-if="mode === 'login'">Account Access</span>
            <span v-else-if="mode === 'forgot'">Forgot Password</span>
            <span v-else>Reset Password</span>
          </h2>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 max-w-xs leading-relaxed">
            <span v-if="mode === 'login'">
              Sign in with your email and password. You will be directed to the workspace authorized for your account.
            </span>
            <span v-else-if="mode === 'forgot'">
              Enter your registered email address and we'll send you a secure password reset link.
            </span>
            <span v-else>
              Choose a strong new password of at least 8 characters.
            </span>
          </p>
        </div>

        <!-- Status / Error Alerts -->
        <div
          v-if="generalError"
          role="alert"
          class="mb-4 px-3.5 py-2.5 rounded-xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/30 text-rose-700 dark:text-rose-300 text-xs flex items-start gap-2"
        >
          <svg class="w-4 h-4 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="8" x2="12" y2="12" />
            <line x1="12" y1="16" x2="12.01" y2="16" />
          </svg>
          <span>{{ generalError }}</span>
        </div>

        <div
          v-if="successMessage"
          class="mb-4 px-3.5 py-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-700 dark:text-emerald-300 text-xs flex items-start gap-2"
        >
          <svg class="w-4 h-4 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
            <polyline points="22 4 12 14.01 9 11.01" />
          </svg>
          <span>{{ successMessage }}</span>
        </div>

        <!-- SIGN IN FORM (No role selector — automatic server-side role detection) -->
        <form v-if="mode === 'login'" @submit.prevent="handleLogin" class="space-y-4" novalidate>
          <div>
            <label for="auth-email" class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1.5">
              Email address
            </label>
            <input
              id="auth-email"
              v-model="email"
              type="email"
              autocomplete="email"
              placeholder="name@company.com"
              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-[#070B14] border text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 transition-all"
              :class="fieldErrors.email ? 'border-rose-400 dark:border-rose-500/60 focus:ring-rose-400/30' : 'border-slate-300 dark:border-white/[0.1] focus:border-cyan-500 dark:focus:border-cyan-400 focus:ring-cyan-400/20'"
            />
            <p v-if="fieldErrors.email" class="text-[11px] text-rose-600 dark:text-rose-400 mt-1">
              {{ firstErr(fieldErrors.email) }}
            </p>
          </div>

          <div>
            <div class="flex items-center justify-between mb-1.5">
              <label for="auth-password" class="block text-xs font-medium text-slate-700 dark:text-slate-300">
                Password
              </label>
              <button
                type="button"
                @click="switchMode('forgot')"
                class="text-[11px] font-medium text-cyan-600 dark:text-cyan-400 hover:underline cursor-pointer"
              >
                Forgot password?
              </button>
            </div>
            <div class="relative">
              <input
                id="auth-password"
                v-model="password"
                :type="showPassword ? 'text' : 'password'"
                autocomplete="current-password"
                placeholder="Enter your password"
                class="w-full pl-3.5 pr-10 py-2.5 rounded-xl bg-slate-50 dark:bg-[#070B14] border text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 transition-all"
                :class="fieldErrors.password ? 'border-rose-400 dark:border-rose-500/60 focus:ring-rose-400/30' : 'border-slate-300 dark:border-white/[0.1] focus:border-cyan-500 dark:focus:border-cyan-400 focus:ring-cyan-400/20'"
              />
              <button
                type="button"
                @click="showPassword = !showPassword"
                :aria-label="showPassword ? 'Hide password' : 'Show password'"
                class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1 text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 cursor-pointer"
              >
                <svg v-if="!showPassword" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                  <circle cx="12" cy="12" r="3" />
                </svg>
                <svg v-else class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                  <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                  <line x1="1" y1="1" x2="23" y2="23" />
                </svg>
              </button>
            </div>
            <p v-if="fieldErrors.password" class="text-[11px] text-rose-600 dark:text-rose-400 mt-1">
              {{ firstErr(fieldErrors.password) }}
            </p>
          </div>

          <label class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400 cursor-pointer select-none">
            <input
              v-model="remember"
              type="checkbox"
              class="rounded border-slate-300 dark:border-white/20 text-cyan-500 focus:ring-cyan-400"
            />
            <span>Keep me signed in on this device</span>
          </label>

          <button
            type="submit"
            :disabled="submitting"
            class="w-full py-2.5 px-4 rounded-xl text-sm font-semibold text-white dark:text-[#041016] bg-slate-900 hover:bg-slate-800 dark:bg-gradient-to-r dark:from-cyan-400 dark:to-teal-400 dark:hover:from-cyan-300 dark:hover:to-teal-300 shadow-sm dark:shadow-[0_0_24px_-8px_rgba(34,211,238,0.65)] transition-all active:scale-[0.98] disabled:opacity-50 cursor-pointer flex items-center justify-center gap-2"
          >
            <svg v-if="submitting" class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z" />
            </svg>
            <span>{{ submitting ? 'Signing in...' : 'Sign In' }}</span>
          </button>

          <p class="text-[11px] text-center text-slate-500 dark:text-slate-500 pt-1">
            Protected by server-side role-based access control &amp; encrypted sessions.
          </p>
        </form>

        <!-- FORGOT PASSWORD FORM -->
        <form v-else-if="mode === 'forgot'" @submit.prevent="handleForgotPassword" class="space-y-4" novalidate>
          <div>
            <label for="forgot-email" class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1.5">
              Registered email address
            </label>
            <input
              id="forgot-email"
              v-model="email"
              type="email"
              autocomplete="email"
              placeholder="name@company.com"
              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-[#070B14] border border-slate-300 dark:border-white/[0.1] text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:border-cyan-500 dark:focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20"
            />
          </div>

          <button
            type="submit"
            :disabled="submitting"
            class="w-full py-2.5 px-4 rounded-xl text-sm font-semibold text-white dark:text-[#041016] bg-slate-900 hover:bg-slate-800 dark:bg-gradient-to-r dark:from-cyan-400 dark:to-teal-400 transition-all disabled:opacity-50 cursor-pointer"
          >
            {{ submitting ? 'Sending link...' : 'Send Reset Link' }}
          </button>

          <button
            type="button"
            @click="switchMode('login')"
            class="w-full text-xs font-medium text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors cursor-pointer"
          >
            &larr; Back to Sign In
          </button>
        </form>

        <!-- RESET PASSWORD FORM -->
        <form v-else @submit.prevent="handleResetPassword" class="space-y-4" novalidate>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1.5">Email address</label>
            <input
              v-model="email"
              type="email"
              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-[#070B14] border border-slate-300 dark:border-white/[0.1] text-sm text-slate-900 dark:text-white focus:outline-none focus:border-cyan-500"
            />
          </div>

          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1.5">Reset token</label>
            <input
              v-model="resetToken"
              type="text"
              placeholder="Paste token from email"
              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-[#070B14] border border-slate-300 dark:border-white/[0.1] text-xs font-mono text-slate-900 dark:text-white focus:outline-none focus:border-cyan-500"
            />
          </div>

          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1.5">New password</label>
            <input
              v-model="newPassword"
              type="password"
              placeholder="Minimum 8 characters"
              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-[#070B14] border border-slate-300 dark:border-white/[0.1] text-sm text-slate-900 dark:text-white focus:outline-none focus:border-cyan-500"
            />
          </div>

          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1.5">Confirm new password</label>
            <input
              v-model="newPasswordConfirmation"
              type="password"
              placeholder="Re-enter new password"
              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-[#070B14] border border-slate-300 dark:border-white/[0.1] text-sm text-slate-900 dark:text-white focus:outline-none focus:border-cyan-500"
            />
          </div>

          <button
            type="submit"
            :disabled="submitting"
            class="w-full py-2.5 px-4 rounded-xl text-sm font-semibold text-white dark:text-[#041016] bg-slate-900 hover:bg-slate-800 dark:bg-gradient-to-r dark:from-cyan-400 dark:to-teal-400 transition-all disabled:opacity-50 cursor-pointer"
          >
            {{ submitting ? 'Resetting...' : 'Update Password' }}
          </button>

          <button
            type="button"
            @click="switchMode('login')"
            class="w-full text-xs font-medium text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors cursor-pointer"
          >
            &larr; Back to Sign In
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import { useAuth } from '../composables/useAuth'

const props = defineProps({
  isOpen: Boolean,
  initialMode: {
    type: String,
    default: 'login',
  },
  initialEmail: {
    type: String,
    default: '',
  },
  initialToken: {
    type: String,
    default: '',
  },
})

const emit = defineEmits(['close', 'authenticated'])

const { login, forgotPassword, resetPassword } = useAuth()

const mode = ref('login')
const email = ref('')
const password = ref('')
const remember = ref(false)
const showPassword = ref(false)
const resetToken = ref('')
const newPassword = ref('')
const newPasswordConfirmation = ref('')
const submitting = ref(false)
const generalError = ref('')
const successMessage = ref('')
const fieldErrors = ref({})

const clearAlerts = () => {
  generalError.value = ''
  successMessage.value = ''
  fieldErrors.value = {}
}

const switchMode = (target) => {
  clearAlerts()
  mode.value = target
}

const firstErr = (err) => (Array.isArray(err) ? err[0] : err)

watch(
  () => props.isOpen,
  (open) => {
    if (open) {
      clearAlerts()
      mode.value = props.initialMode || 'login'
      password.value = ''
      if (props.initialEmail) {
        email.value = props.initialEmail
      }
      if (props.initialToken) {
        resetToken.value = props.initialToken
      }
    }
  }
)

const handleLogin = async () => {
  clearAlerts()
  const trimmedEmail = email.value.trim()
  const errs = {}

  if (!trimmedEmail) {
    errs.email = 'Email address is required.'
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(trimmedEmail)) {
    errs.email = 'Please enter a valid email address.'
  }

  if (!password.value) {
    errs.password = 'Password is required.'
  } else if (password.value.length < 6) {
    errs.password = 'Password must be at least 6 characters.'
  }

  if (Object.keys(errs).length > 0) {
    fieldErrors.value = errs
    return
  }

  submitting.value = true
  try {
    const data = await login(trimmedEmail, password.value, remember.value)
    password.value = ''
    emit('authenticated', data)
  } catch (err) {
    const status = err.response?.status
    if (status === 422) {
      fieldErrors.value = err.response.data.errors || {}
      generalError.value = fieldErrors.value.email
        ? firstErr(fieldErrors.value.email)
        : (err.response.data.message || 'Please check your credentials and try again.')
    } else if (status === 429) {
      generalError.value = err.response?.data?.message || 'Too many login attempts. Please wait a minute and try again.'
    } else if (status === 403) {
      generalError.value = err.response?.data?.message || 'This account is not permitted to sign in.'
    } else {
      generalError.value = err.response?.data?.message || 'Unable to sign in right now. Please try again.'
    }
  } finally {
    submitting.value = false
  }
}

const handleForgotPassword = async () => {
  clearAlerts()
  const trimmedEmail = email.value.trim()
  if (!trimmedEmail || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(trimmedEmail)) {
    generalError.value = 'Please enter a valid email address.'
    return
  }

  submitting.value = true
  try {
    const data = await forgotPassword(trimmedEmail)
    successMessage.value = data.message || 'If an active account exists, a password reset link has been sent.'
  } catch (err) {
    generalError.value = err.response?.data?.message || 'Could not process your request right now.'
  } finally {
    submitting.value = false
  }
}

const handleResetPassword = async () => {
  clearAlerts()
  if (!email.value.trim() || !resetToken.value.trim()) {
    generalError.value = 'Email and reset token are required.'
    return
  }
  if (newPassword.value.length < 8) {
    generalError.value = 'New password must be at least 8 characters.'
    return
  }
  if (newPassword.value !== newPasswordConfirmation.value) {
    generalError.value = 'Password confirmation does not match.'
    return
  }

  submitting.value = true
  try {
    const data = await resetPassword({
      email: email.value.trim(),
      token: resetToken.value.trim(),
      password: newPassword.value,
      password_confirmation: newPasswordConfirmation.value,
    })
    successMessage.value = data.message || 'Password updated. You can now sign in.'
    newPassword.value = ''
    newPasswordConfirmation.value = ''
    mode.value = 'login'
  } catch (err) {
    generalError.value = err.response?.data?.message || 'Invalid or expired reset link.'
  } finally {
    submitting.value = false
  }
}
</script>
