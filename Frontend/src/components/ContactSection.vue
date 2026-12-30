<template>
  <section id="contact" class="dc-section dc-section-alt scroll-mt-20">
    <div class="dc-container">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

        <!-- Left Column: Copy & Direct Contact Channels -->
        <div class="lg:col-span-5 flex flex-col">
          <div v-reveal>
            <span class="dc-eyebrow mb-3">{{ t('contact_badge', 'GET IN TOUCH') }}</span>
            <h2 class="dc-heading mb-4">
              {{ t('contact_title', "Let's Work Together") }}
            </h2>
            <p class="dc-subheading mb-6 max-w-md">
              {{ t('contact_subtitle', 'Open to remote and on-site software engineering internships, freelance builds, and technical collaborations.') }}
            </p>
          </div>

          <!-- Location & Education Summary -->
          <div v-reveal="40" class="flex flex-col gap-2 mb-6 text-xs text-slate-600 dark:text-[#A1ACBA]">
            <span class="inline-flex items-center gap-2">
              <svg class="w-4 h-4 text-[#0D9488] dark:text-[#36D6B0] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                <circle cx="12" cy="10" r="3" />
              </svg>
              <span>Dessie, Ethiopia (Open to Remote &amp; On-Site Internships / Projects)</span>
            </span>
            <span class="inline-flex items-center gap-2">
              <svg class="w-4 h-4 text-[#0E9AA7] dark:text-[#24C9CF] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                <path d="M6 12v5c3 3 9 3 12 0v-5" />
              </svg>
              <span>B.Sc. in Software Engineering (4th Year), Wollo University</span>
            </span>
          </div>

          <!-- Clean Hairline Contact Links with Copy-to-Clipboard Email -->
          <div v-reveal="70" class="divide-y divide-slate-200 dark:divide-slate-700/35 border-t border-b border-slate-200 dark:border-slate-700/35">
            <div v-if="emailAddress" class="py-4 flex items-center justify-between gap-3 group">
              <a
                :href="`mailto:${emailAddress}`"
                class="flex items-center gap-3.5 min-w-0 flex-1"
              >
                <span class="w-9 h-9 rounded-lg flex items-center justify-center bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 group-hover:border-[#0E9AA7]/50 dark:group-hover:border-[#24C9CF]/50 text-[#0E9AA7] dark:text-[#24C9CF] transition-colors duration-[180ms] shrink-0">
                  <TechIcons name="email" custom-class="w-4 h-4" />
                </span>
                <div class="min-w-0">
                  <span class="block text-xs font-mono uppercase tracking-wider text-slate-500 dark:text-[#728091]">Email</span>
                  <span class="block text-sm font-medium text-[#0B1220] dark:text-[#F4F7FA] group-hover:text-[#0E9AA7] dark:group-hover:text-[#24C9CF] transition-colors duration-[180ms] truncate">
                    {{ emailAddress }}
                  </span>
                </div>
              </a>

              <button
                type="button"
                @click="copyEmail"
                :aria-label="emailCopied ? 'Email copied to clipboard' : 'Copy email address'"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[11px] font-mono font-medium border border-slate-200 dark:border-slate-700/45 bg-white dark:bg-[#101A28] text-slate-700 dark:text-[#E5ECF2] hover:border-[#0E9AA7] dark:hover:border-[#24C9CF] hover:text-[#0E9AA7] dark:hover:text-[#24C9CF] transition-colors cursor-pointer shrink-0"
              >
                <svg v-if="emailCopied" class="w-3.5 h-3.5 text-[#0D9488] dark:text-[#36D6B0]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <polyline points="20 6 9 17 4 12" />
                </svg>
                <svg v-else class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="9" y="9" width="13" height="13" rx="2" ry="2" />
                  <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                </svg>
                <span>{{ emailCopied ? 'Copied' : 'Copy' }}</span>
              </button>
            </div>

            <a
              v-if="githubHref"
              :href="githubHref"
              target="_blank"
              rel="noopener noreferrer"
              class="py-4 flex items-center justify-between gap-4 group transition-colors duration-[180ms]"
            >
              <div class="flex items-center gap-3.5 min-w-0">
                <span class="w-9 h-9 rounded-lg flex items-center justify-center bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 group-hover:border-[#0E9AA7]/50 dark:group-hover:border-[#24C9CF]/50 text-slate-700 dark:text-[#E5ECF2] transition-colors duration-[180ms] shrink-0">
                  <TechIcons name="github" custom-class="w-4 h-4" />
                </span>
                <div class="min-w-0">
                  <span class="block text-xs font-mono uppercase tracking-wider text-slate-500 dark:text-[#728091]">GitHub</span>
                  <span class="block text-sm font-medium text-[#0B1220] dark:text-[#F4F7FA] group-hover:text-[#0E9AA7] dark:group-hover:text-[#24C9CF] transition-colors duration-[180ms] truncate">
                    {{ shortUrl(githubHref) }}
                  </span>
                </div>
              </div>
              <span aria-hidden="true" class="text-slate-400 group-hover:text-[#0E9AA7] dark:group-hover:text-[#24C9CF] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-[color,transform] duration-[180ms] ease-[cubic-bezier(0.22,1,0.36,1)]">&nearr;</span>
            </a>

            <a
              v-if="linkedinHref"
              :href="linkedinHref"
              target="_blank"
              rel="noopener noreferrer"
              class="py-4 flex items-center justify-between gap-4 group transition-colors duration-[180ms]"
            >
              <div class="flex items-center gap-3.5 min-w-0">
                <span class="w-9 h-9 rounded-lg flex items-center justify-center bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 group-hover:border-[#0E9AA7]/50 dark:group-hover:border-[#24C9CF]/50 text-slate-700 dark:text-[#E5ECF2] transition-colors duration-[180ms] shrink-0">
                  <TechIcons name="linkedin" custom-class="w-4 h-4" />
                </span>
                <div class="min-w-0">
                  <span class="block text-xs font-mono uppercase tracking-wider text-slate-500 dark:text-[#728091]">LinkedIn</span>
                  <span class="block text-sm font-medium text-[#0B1220] dark:text-[#F4F7FA] group-hover:text-[#0E9AA7] dark:group-hover:text-[#24C9CF] transition-colors duration-[180ms] truncate">
                    {{ shortUrl(linkedinHref) }}
                  </span>
                </div>
              </div>
              <span aria-hidden="true" class="text-slate-400 group-hover:text-[#0E9AA7] dark:group-hover:text-[#24C9CF] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-[color,transform] duration-[180ms] ease-[cubic-bezier(0.22,1,0.36,1)]">&nearr;</span>
            </a>

            <a
              v-if="safeExternalUrl(profile.telegram_url)"
              :href="safeExternalUrl(profile.telegram_url)"
              target="_blank"
              rel="noopener noreferrer"
              class="py-4 flex items-center justify-between gap-4 group transition-colors duration-[180ms]"
            >
              <div class="flex items-center gap-3.5 min-w-0">
                <span class="w-9 h-9 rounded-lg flex items-center justify-center bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 group-hover:border-[#0E9AA7]/50 dark:group-hover:border-[#24C9CF]/50 text-slate-700 dark:text-[#E5ECF2] transition-colors duration-[180ms] shrink-0">
                  <TechIcons name="telegram" custom-class="w-4 h-4" />
                </span>
                <div class="min-w-0">
                  <span class="block text-xs font-mono uppercase tracking-wider text-slate-500 dark:text-[#728091]">Telegram</span>
                  <span class="block text-sm font-medium text-[#0B1220] dark:text-[#F4F7FA] group-hover:text-[#0E9AA7] dark:group-hover:text-[#24C9CF] transition-colors duration-[180ms] truncate">
                    {{ shortUrl(profile.telegram_url) }}
                  </span>
                </div>
              </div>
              <span aria-hidden="true" class="text-slate-400 group-hover:text-[#0E9AA7] dark:group-hover:text-[#24C9CF] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-[color,transform] duration-[180ms] ease-[cubic-bezier(0.22,1,0.36,1)]">&nearr;</span>
            </a>
          </div>
        </div>

        <!-- Right Column: Modular ContactForm (preserves full OTP & Laravel API integration) -->
        <div v-reveal="120" class="lg:col-span-7">
          <ContactForm @open-client-dashboard="$emit('open-client-dashboard')" />
        </div>

      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, computed, onUnmounted } from 'vue'
import TechIcons from './TechIcons.vue'
import ContactForm from './ContactForm.vue'
import { useI18n } from '../composables/useI18n'
import { useToast } from '../composables/useToast'
import { safeExternalUrl, shortUrl } from '../utils/urlHelpers'

const props = defineProps({
  profile: {
    type: Object,
    default: () => ({}),
  },
})

defineEmits(['navigate-page', 'open-client-dashboard'])

const { t } = useI18n()
const toast = useToast()

const emailCopied = ref(false)
let copyTimer = null

const emailAddress = computed(() => {
  const raw = props.profile?.email?.trim()
  if (!raw || raw === 'hello@developer.com') return 'amirhassen2025@gmail.com'
  return raw
})

const githubHref = computed(() => {
  const raw = props.profile?.github_url?.trim()
  const target = !raw || raw.includes('github.com/developer') ? 'https://github.com/amirhassen-dev' : raw
  return safeExternalUrl(target)
})

const linkedinHref = computed(() => {
  const raw = props.profile?.linkedin_url?.trim()
  const target = !raw || raw.includes('linkedin.com/in/developer')
    ? 'https://linkedin.com/in/amir-hassen-yimer-2bb470369'
    : raw
  return safeExternalUrl(target)
})

const copyEmail = async () => {
  if (!emailAddress.value) return
  try {
    await navigator.clipboard.writeText(emailAddress.value)
    emailCopied.value = true
    toast.success(`Copied ${emailAddress.value} to clipboard.`, 'Email Copied')
    if (copyTimer) clearTimeout(copyTimer)
    copyTimer = setTimeout(() => {
      emailCopied.value = false
    }, 2200)
  } catch {
    toast.info(`Email: ${emailAddress.value}`, 'Copy Unavailable')
  }
}

onUnmounted(() => {
  if (copyTimer) clearTimeout(copyTimer)
})
</script>
