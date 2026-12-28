<template>
  <div class="dc-card p-6 sm:p-8">
    <!-- Subtle Progress Stepper -->
    <div
      class="mb-6 pb-4 border-b border-slate-200/80 dark:border-slate-700/35 flex items-center justify-between text-xs font-mono select-none"
      aria-label="Contact verification progress"
    >
      <div
        class="flex items-center gap-2"
        :class="step === 'identity' ? 'text-[#0E9AA7] dark:text-[#24C9CF] font-semibold' : 'text-[#0D9488] dark:text-[#36D6B0]'"
      >
        <span
          class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] font-semibold border"
          :class="step === 'identity' ? 'border-[#0E9AA7] dark:border-[#24C9CF] bg-[#24C9CF]/10' : 'border-[#36D6B0] bg-[#36D6B0]/15'"
        >
          {{ step !== 'identity' ? '✓' : '1' }}
        </span>
        <span class="hidden sm:inline">{{ isAmharic ? 'ማንነት' : 'Identity' }}</span>
      </div>

      <span class="h-px flex-1 mx-3 bg-slate-200 dark:bg-slate-700/50" :class="step !== 'identity' ? '!bg-[#36D6B0]/70' : ''"></span>

      <div
        class="flex items-center gap-2"
        :class="step === 'verify_otp' ? 'text-[#0E9AA7] dark:text-[#24C9CF] font-semibold' : ((step === 'project' || step === 'success') ? 'text-[#0D9488] dark:text-[#36D6B0]' : 'text-slate-400 dark:text-[#728091]')"
      >
        <span
          class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] font-semibold border"
          :class="step === 'verify_otp' ? 'border-[#0E9AA7] dark:border-[#24C9CF] bg-[#24C9CF]/10' : ((step === 'project' || step === 'success') ? 'border-[#36D6B0] bg-[#36D6B0]/15' : 'border-slate-300 dark:border-slate-700')"
        >
          {{ (step === 'project' || step === 'success') ? '✓' : '2' }}
        </span>
        <span class="hidden sm:inline">{{ isAmharic ? 'ማረጋገጫ' : 'Verify' }}</span>
      </div>

      <span class="h-px flex-1 mx-3 bg-slate-200 dark:bg-slate-700/50" :class="(step === 'project' || step === 'success') ? '!bg-[#36D6B0]/70' : ''"></span>

      <div
        class="flex items-center gap-2"
        :class="step === 'project' ? 'text-[#0E9AA7] dark:text-[#24C9CF] font-semibold' : (step === 'success' ? 'text-[#0D9488] dark:text-[#36D6B0]' : 'text-slate-400 dark:text-[#728091]')"
      >
        <span
          class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] font-semibold border"
          :class="step === 'project' ? 'border-[#0E9AA7] dark:border-[#24C9CF] bg-[#24C9CF]/10' : (step === 'success' ? 'border-[#36D6B0] bg-[#36D6B0]/15' : 'border-slate-300 dark:border-slate-700')"
        >
          {{ step === 'success' ? '✓' : '3' }}
        </span>
        <span class="hidden sm:inline">{{ isAmharic ? 'መልዕክት' : 'Message' }}</span>
      </div>
    </div>

    <!-- Error Alert -->
    <Transition name="dc-alert-fade">
      <div
        v-if="globalError"
        role="alert"
        class="mb-5 p-3.5 rounded-xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/30 text-rose-700 dark:text-rose-300 text-xs flex items-start gap-2.5"
      >
        <svg class="w-4 h-4 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10" />
          <line x1="12" y1="8" x2="12" y2="12" />
          <line x1="12" y1="16" x2="12.01" y2="16" />
        </svg>
        <span>{{ globalError }}</span>
      </div>
    </Transition>

    <Transition name="dc-fade-switch" mode="out-in">
      <!-- STEP 1: Identity & Send OTP -->
      <form v-if="step === 'identity'" key="step-identity" @submit.prevent="handleSendOtp" novalidate class="space-y-4">
      <div>
        <h3 class="font-display text-base font-bold text-[#0B1220] dark:text-[#F4F7FA]">
          {{ isAmharic ? 'ማንነትዎን ያረጋግጡ' : 'Verify Your Email' }}
        </h3>
        <p class="text-xs text-slate-600 dark:text-[#A1ACBA] mt-1 leading-relaxed">
          {{ isAmharic ? 'አይፈለጌ መልዕክት ለመከላከል የ6-አሃዝ የማረጋገጫ ኮድ ወደ ኢሜይልዎ እንልካለን።' : 'To prevent spam, a one-time 6-digit verification code will be sent to your email before submitting your message.' }}
        </p>
      </div>

      <div>
        <div class="flex items-center justify-between mb-1.5">
          <label for="contact-name" class="text-xs font-medium text-slate-700 dark:text-[#E5ECF2]">
            {{ isAmharic ? 'ሙሉ ስምዎ' : 'Full Name' }} <span class="text-[#0E9AA7] dark:text-[#24C9CF]">*</span>
          </label>
          <span class="font-mono text-[10px] text-slate-500 dark:text-[#728091]">{{ form.name.length }}/30</span>
        </div>
        <input
          id="contact-name"
          ref="nameInputRef"
          v-model="form.name"
          type="text"
          maxlength="35"
          placeholder="Your full name"
          @input="handleFieldInput('name')"
          @blur="handleFieldBlur('name')"
          class="dc-input"
          :class="fieldStateClass('name')"
          aria-required="true"
          :aria-invalid="!!(touched.name && errors.name)"
        />
        <Transition name="dc-alert-fade">
          <p v-if="touched.name && errors.name" role="alert" class="text-xs text-rose-600 dark:text-rose-400 mt-1">{{ errors.name }}</p>
        </Transition>
      </div>

      <div>
        <label for="contact-email" class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1.5">
          {{ isAmharic ? 'የኢሜይል አድራሻ' : 'Email Address' }} <span class="text-[#0E9AA7] dark:text-[#24C9CF]">*</span>
        </label>
        <input
          id="contact-email"
          ref="emailInputRef"
          v-model="form.email"
          type="email"
          placeholder="name@company.com"
          @input="handleFieldInput('email')"
          @blur="handleFieldBlur('email')"
          class="dc-input"
          :class="fieldStateClass('email')"
          aria-required="true"
          :aria-invalid="!!(touched.email && errors.email)"
        />
        <Transition name="dc-alert-fade">
          <p v-if="touched.email && errors.email" role="alert" class="text-xs text-rose-600 dark:text-rose-400 mt-1">{{ errors.email }}</p>
        </Transition>
      </div>

      <button
        type="submit"
        :disabled="sendingOtp"
        class="dc-btn-primary w-full py-3 mt-1 disabled:opacity-50"
      >
        <svg v-if="sendingOtp" class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z" />
        </svg>
        <span>{{ sendingOtp ? (isAmharic ? 'ኮድ በመላክ ላይ...' : 'Sending Code...') : (isAmharic ? 'የማረጋገጫ ኮድ ላክ' : 'Send Verification Code') }}</span>
      </button>

      <p class="text-[11px] text-center text-slate-500 dark:text-[#728091]">
        {{ isAmharic ? 'ኮዱ ለ5 ደቂቃ ብቻ ያገለግላል።' : 'Codes expire after 5 minutes. You can request a new code after 60 seconds.' }}
      </p>
    </form>

    <!-- STEP 2: Verify 6-Digit OTP -->
    <form v-else-if="step === 'verify_otp'" key="step-verify-otp" @submit.prevent="handleVerifyOtp" class="space-y-4">
      <div class="text-center">
        <h3 class="font-display text-base font-bold text-[#0B1220] dark:text-[#F4F7FA]">
          {{ isAmharic ? 'የማረጋገጫ ኮድ አስገባ' : 'Enter 6-Digit Code' }}
        </h3>
        <p class="text-xs text-slate-600 dark:text-[#A1ACBA] mt-1">
          {{ isAmharic ? 'የተላከበት:' : 'Sent to' }}
          <span class="font-mono font-medium text-[#0E9AA7] dark:text-[#24C9CF]">{{ form.email }}</span>
          <button type="button" @click="step = 'identity'" class="ml-1.5 underline hover:text-[#24C9CF] cursor-pointer">
            {{ isAmharic ? 'ቀይር' : 'Change' }}
          </button>
        </p>
      </div>

      <div>
        <label for="contact-otp-input" class="sr-only">6-digit verification code</label>
        <input
          id="contact-otp-input"
          ref="otpInputRef"
          v-model="otpCode"
          type="text"
          inputmode="numeric"
          autocomplete="one-time-code"
          maxlength="6"
          placeholder="000000"
          @input="handleOtpInput"
          class="dc-input max-w-[240px] mx-auto block text-center text-2xl font-mono font-bold tracking-[0.35em] py-3"
          :class="otpError ? '!border-rose-500' : ''"
        />
        <Transition name="dc-alert-fade">
          <p v-if="otpError" role="alert" class="text-center text-xs text-rose-600 dark:text-rose-400 mt-2">{{ otpError }}</p>
        </Transition>

        <p class="text-center text-xs text-slate-500 dark:text-[#728091] mt-3 font-mono">
          {{ isAmharic ? 'የሚያበቃበት ጊዜ:' : 'Expires in' }}
          <strong :class="timerCount < 60 ? 'text-rose-500' : 'text-[#0B1220] dark:text-[#F4F7FA]'">{{ formattedTimer }}</strong>
        </p>
      </div>

      <button
        type="submit"
        :disabled="verifyingOtp || otpCode.trim().length !== 6 || timerCount <= 0"
        class="dc-btn-primary w-full py-3 disabled:opacity-45"
      >
        {{ verifyingOtp ? (isAmharic ? 'በማረጋገጥ ላይ...' : 'Verifying...') : (isAmharic ? 'ኮዱን አረጋግጥ' : 'Verify Code') }}
      </button>

      <div class="flex items-center justify-between text-xs pt-1">
        <button type="button" @click="step = 'identity'" class="text-slate-500 dark:text-[#A1ACBA] hover:text-[#24C9CF] cursor-pointer">
          &larr; {{ isAmharic ? 'ተመለስ' : 'Back' }}
        </button>
        <button
          v-if="cooldownCount === 0"
          type="button"
          @click="handleResendOtp"
          :disabled="sendingOtp"
          class="font-medium text-[#0E9AA7] dark:text-[#24C9CF] hover:underline cursor-pointer disabled:opacity-50"
        >
          {{ isAmharic ? 'እንደገና ላክ' : 'Resend Code' }}
        </button>
        <span v-else class="font-mono text-slate-500 dark:text-[#728091]">
          {{ isAmharic ? `${cooldownCount}s ይጠብቁ` : `Resend in ${cooldownCount}s` }}
        </span>
      </div>
    </form>

    <!-- STEP 3: Subject & Message -->
    <form v-else-if="step === 'project'" key="step-project" @submit.prevent="submitForm" novalidate class="space-y-4">
      <div class="px-3.5 py-2.5 rounded-xl bg-[#36D6B0]/10 border border-[#36D6B0]/30 flex items-center justify-between gap-2 text-xs">
        <div class="min-w-0">
          <span class="font-semibold text-[#0D9488] dark:text-[#36D6B0]">{{ isAmharic ? 'ተረጋግጧል:' : 'Verified:' }}</span>
          <span class="ml-1.5 text-[#0B1220] dark:text-[#F4F7FA] font-medium">{{ form.name }}</span>
          <span class="ml-1.5 font-mono text-slate-500 dark:text-[#A1ACBA] truncate">({{ form.email }})</span>
        </div>
        <span class="font-mono text-[10px] uppercase tracking-wider text-[#0D9488] dark:text-[#36D6B0] shrink-0">Verified</span>
      </div>

      <div>
        <label for="contact-project-type" class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1.5">
          {{ isAmharic ? 'የፕሮጀክት ዓይነት / ርዕስ' : 'Subject' }}
        </label>
        <select id="contact-project-type" v-model="form.project_type" class="dc-input cursor-pointer">
          <option value="Full-Stack Web Application">Full-Stack Web Application</option>
          <option value="High-Throughput Backend API">Backend API &amp; Architecture</option>
          <option value="Modern Vue 3 SPA / Frontend">Frontend &amp; UI Engineering</option>
          <option value="Database Design & Performance Tuning">Database Design &amp; Optimization</option>
          <option value="Full-Time Engineering Role">Full-Time Engineering Role</option>
          <option value="General Technical Consultation">Technical Consultation</option>
        </select>
      </div>

      <div>
        <div class="flex items-center justify-between mb-1.5">
          <label for="contact-message" class="text-xs font-medium text-slate-700 dark:text-[#E5ECF2]">
            {{ isAmharic ? 'መልዕክትዎ' : 'Message' }} <span class="text-[#0E9AA7] dark:text-[#24C9CF]">*</span>
          </label>
          <span class="font-mono text-[10px]" :class="form.message.trim().length >= 15 ? 'text-[#0D9488] dark:text-[#36D6B0]' : 'text-slate-500 dark:text-[#728091]'">
            {{ form.message.trim().length }} / 15 min
          </span>
        </div>
        <textarea
          id="contact-message"
          ref="messageInputRef"
          v-model="form.message"
          rows="4"
          maxlength="5000"
          placeholder="Tell me about your project, timeline, goals, or role..."
          @input="handleFieldInput('message')"
          @blur="handleFieldBlur('message')"
          class="dc-input resize-none"
          :class="fieldStateClass('message')"
          aria-required="true"
          :aria-invalid="!!(touched.message && errors.message)"
        ></textarea>
        <Transition name="dc-alert-fade">
          <p v-if="touched.message && errors.message" role="alert" class="text-xs text-rose-600 dark:text-rose-400 mt-1">{{ errors.message }}</p>
        </Transition>
      </div>

      <button
        type="submit"
        :disabled="loading"
        class="dc-btn-primary w-full py-3 disabled:opacity-50"
      >
        <svg v-if="loading" class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z" />
        </svg>
        <span>{{ loading ? (isAmharic ? 'በመላክ ላይ...' : 'Sending Message...') : (isAmharic ? 'መልዕክት ላክ' : 'Send Message') }}</span>
      </button>
    </form>

    <!-- STEP 4: Success Confirmation -->
    <div v-else key="step-success" class="text-center py-6 space-y-4">
      <div class="w-12 h-12 mx-auto rounded-full bg-[#36D6B0]/15 border border-[#36D6B0]/40 text-[#0D9488] dark:text-[#36D6B0] flex items-center justify-center">
        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <polyline points="20 6 9 17 4 12" />
        </svg>
      </div>

      <div>
        <h3 class="font-display text-xl font-bold text-[#0B1220] dark:text-[#F4F7FA]">
          {{ isAmharic ? 'መልዕክትዎ በስኬት ደርሷል!' : 'Message Received' }}
        </h3>
        <p class="text-sm text-slate-600 dark:text-[#A1ACBA] max-w-md mx-auto mt-2 leading-relaxed">
          {{ isAmharic
            ? `አመሰግናለሁ ${submittedName}። በ ${submittedEmail} በኩል ምላሽ እንሰጥዎታለን።`
            : `Thank you, ${submittedName}. Your inquiry has been received and I'll reply to ${submittedEmail}.` }}
        </p>
      </div>

      <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
        <button type="button" @click="$emit('open-client-dashboard')" class="dc-btn-primary w-full sm:w-auto">
          <span>{{ isAmharic ? 'መግቢያ / ዳሽቦርድ' : 'Login / Account Access' }}</span>
        </button>
        <button type="button" @click="resetForm" class="dc-btn-secondary w-full sm:w-auto">
          <span>{{ isAmharic ? 'ሌላ መልዕክት ላክ' : 'Send Another Message' }}</span>
        </button>
      </div>
    </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onUnmounted } from 'vue'
import { api } from '../services/api'
import { useToast } from '../composables/useToast'
import { useI18n } from '../composables/useI18n'

const toast = useToast()
const { isAmharic } = useI18n()

defineEmits(['open-client-dashboard'])

const step = ref('identity')

const form = reactive({
  name: '',
  email: '',
  project_type: 'Full-Stack Web Application',
  message: '',
})

const otpCode = ref('')
const verificationToken = ref('')
const sendingOtp = ref(false)
const verifyingOtp = ref(false)
const loading = ref(false)
const otpError = ref('')
const globalError = ref('')
const timerCount = ref(300)
const cooldownCount = ref(0)

let timerInterval = null
let cooldownInterval = null

const submittedName = ref('')
const submittedEmail = ref('')

const touched = reactive({ name: false, email: false, message: false })
const errors = reactive({ name: '', email: '', message: '' })

const nameInputRef = ref(null)
const emailInputRef = ref(null)
const otpInputRef = ref(null)
const messageInputRef = ref(null)

const disposableDomains = [
  'mailinator.com', 'tempmail.com', '10minutemail.com', 'guerrillamail.com',
  'trashmail.com', 'yopmail.com', 'throwawaymail.com', 'dispostable.com',
  'fakeinbox.com', 'sharklasers.com', 'temp-mail.org', 'getairmail.com',
  'burnermail.io', 'mytemp.email', 'crazymailing.com', 'generator.email',
  'maildrop.cc', 'inboxkitten.com', 'dropmail.me', 'mohmal.com',
]

const domainTypoMap = {
  'gmial.com': 'gmail.com',
  'gamil.com': 'gmail.com',
  'gmai.com': 'gmail.com',
  'hotmial.com': 'hotmail.com',
  'yaho.com': 'yahoo.com',
  'outlok.com': 'outlook.com',
}

const validateName = () => {
  const value = form.name.trim()
  if (!value) {
    errors.name = 'Please enter your name.'
    return false
  }
  if (!/^[\p{L}\s]+$/u.test(value)) {
    errors.name = 'Name must contain only letters and spaces.'
    return false
  }
  if (value.length < 3) {
    errors.name = `Name must be at least 3 characters (${value.length}/30).`
    return false
  }
  if (value.length > 30) {
    errors.name = `Name cannot exceed 30 characters (${value.length}/30).`
    return false
  }
  errors.name = ''
  return true
}

const validateEmail = () => {
  const value = form.email.trim()
  if (!value) {
    errors.email = 'Please enter your email address.'
    return false
  }
  const emailRegex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)+$/
  if (!emailRegex.test(value)) {
    errors.email = 'Please enter a valid email address.'
    return false
  }
  const domain = value.split('@')[1].toLowerCase().trim()
  const parts = domain.split('.')
  if (parts.length < 2 || parts[parts.length - 1].length < 2) {
    errors.email = 'Please enter a complete email domain.'
    return false
  }
  if (disposableDomains.includes(domain)) {
    errors.email = 'Temporary or disposable email addresses are not accepted.'
    return false
  }
  if (domainTypoMap[domain]) {
    errors.email = `Did you mean @${domainTypoMap[domain]}?`
    return false
  }
  errors.email = ''
  return true
}

const validateMessage = () => {
  const value = form.message.trim()
  if (!value) {
    errors.message = 'Please enter your message.'
    return false
  }
  if (value.length < 15) {
    errors.message = `Message must be at least 15 characters (${value.length}/15).`
    return false
  }
  if (value.length > 5000) {
    errors.message = 'Message cannot exceed 5000 characters.'
    return false
  }
  errors.message = ''
  return true
}

const handleFieldInput = (field) => {
  if (touched[field] || errors[field]) {
    if (field === 'name') validateName()
    if (field === 'email') validateEmail()
    if (field === 'message') validateMessage()
  }
}

const handleFieldBlur = (field) => {
  touched[field] = true
  if (field === 'name') validateName()
  if (field === 'email') validateEmail()
  if (field === 'message') validateMessage()
}

const fieldStateClass = (field) => {
  if (touched[field] && errors[field]) return '!border-rose-500 focus:!ring-rose-500/20'
  if (touched[field] && !errors[field]) return '!border-[#36D6B0]/60'
  return ''
}

const formattedTimer = computed(() => {
  const m = Math.floor(timerCount.value / 60)
  const s = timerCount.value % 60
  return `${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`
})

const startTimer = (seconds = 300) => {
  if (timerInterval) clearInterval(timerInterval)
  timerCount.value = seconds
  timerInterval = setInterval(() => {
    if (timerCount.value > 0) timerCount.value--
    else {
      clearInterval(timerInterval)
      otpError.value = 'Code expired. Please request a new code.'
    }
  }, 1000)
}

const startCooldown = (seconds = 60) => {
  if (cooldownInterval) clearInterval(cooldownInterval)
  cooldownCount.value = seconds
  cooldownInterval = setInterval(() => {
    if (cooldownCount.value > 0) cooldownCount.value--
    else clearInterval(cooldownInterval)
  }, 1000)
}

const handleOtpInput = () => {
  otpCode.value = otpCode.value.replace(/\D/g, '').slice(0, 6)
  otpError.value = ''
  if (otpCode.value.length === 6) handleVerifyOtp()
}

const handleSendOtp = async () => {
  globalError.value = ''
  touched.name = true
  touched.email = true

  if (!validateName()) {
    nameInputRef.value?.focus()
    return
  }
  if (!validateEmail()) {
    emailInputRef.value?.focus()
    return
  }

  sendingOtp.value = true
  try {
    const res = await api.sendContactOtp({
      name: form.name.trim(),
      email: form.email.trim(),
    })
    startTimer((res.data.expires_in_minutes || 5) * 60)
    startCooldown(res.data.cooldown_seconds || 60)
    otpCode.value = ''
    otpError.value = ''
    step.value = 'verify_otp'
    toast.success(res.data.message || 'Verification code sent to your email.', 'Code Sent')
  } catch (err) {
    if (err.response?.status === 422) {
      const serverErrors = err.response.data.errors || {}
      if (serverErrors.name) errors.name = serverErrors.name[0]
      if (serverErrors.email) errors.email = serverErrors.email[0]
      globalError.value = err.response.data.message || 'Please review your details.'
    } else if (err.response?.status === 429) {
      globalError.value = 'Too many requests. Please wait a moment before trying again.'
    } else {
      globalError.value = err.response?.data?.message || 'Unable to send verification code.'
    }
    toast.error(globalError.value, 'Verification Error')
  } finally {
    sendingOtp.value = false
  }
}

const handleVerifyOtp = async () => {
  if (otpCode.value.trim().length !== 6) {
    otpError.value = 'Please enter the 6-digit code.'
    return
  }

  verifyingOtp.value = true
  otpError.value = ''
  try {
    const res = await api.verifyContactOtp({
      email: form.email.trim(),
      otp: otpCode.value.trim(),
    })
    verificationToken.value = res.data.verification_token
    if (timerInterval) clearInterval(timerInterval)
    step.value = 'project'
    toast.success(res.data.message || 'Email verified.', 'Verified')
  } catch (err) {
    otpError.value = err.response?.data?.message || 'Invalid or expired code.'
    toast.error(otpError.value, 'Verification Failed')
  } finally {
    verifyingOtp.value = false
  }
}

const handleResendOtp = async () => {
  if (cooldownCount.value > 0 || sendingOtp.value) return
  await handleSendOtp()
}

const submitForm = async () => {
  globalError.value = ''
  touched.message = true
  if (!validateMessage()) {
    messageInputRef.value?.focus()
    return
  }
  if (!verificationToken.value) {
    globalError.value = 'Please verify your email first.'
    step.value = 'identity'
    return
  }

  loading.value = true
  try {
    const res = await api.sendContact({
      name: form.name.trim(),
      email: form.email.trim(),
      project_type: form.project_type || 'General Inquiry',
      message: form.message.trim(),
      verification_token: verificationToken.value,
    })
    submittedName.value = form.name.trim()
    submittedEmail.value = form.email.trim()
    toast.success(res.data.message || 'Inquiry received.', 'Sent')
    step.value = 'success'
  } catch (err) {
    if (err.response?.status === 422) {
      globalError.value = err.response.data.message || 'Please review your message.'
      if (globalError.value.includes('token') || globalError.value.includes('ቶከኑ')) {
        verificationToken.value = ''
        step.value = 'identity'
      }
    } else {
      globalError.value = err.response?.data?.message || 'Could not send message.'
    }
    toast.error(globalError.value, 'Submission Failed')
  } finally {
    loading.value = false
  }
}

const resetForm = () => {
  form.name = ''
  form.email = ''
  form.project_type = 'Full-Stack Web Application'
  form.message = ''
  otpCode.value = ''
  verificationToken.value = ''
  globalError.value = ''
  otpError.value = ''
  step.value = 'identity'
  touched.name = false
  touched.email = false
  touched.message = false
  errors.name = ''
  errors.email = ''
  errors.message = ''
  if (timerInterval) clearInterval(timerInterval)
  if (cooldownInterval) clearInterval(cooldownInterval)
}

onUnmounted(() => {
  if (timerInterval) clearInterval(timerInterval)
  if (cooldownInterval) clearInterval(cooldownInterval)
})
</script>
