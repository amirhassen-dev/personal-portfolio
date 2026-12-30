<template>
  <footer class="relative z-10 py-10 sm:py-12 bg-[#F8FAFC] dark:bg-[#080D14]">
    <div class="dc-container">
      <div v-reveal.fade class="dc-card p-6 sm:p-10">
        <!-- Top Bar: Brand + Role Tagline on left, Social Icons on right -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-8 border-b border-slate-200/80 dark:border-slate-700/35">
          <div class="flex flex-wrap items-center gap-3">
            <button
              type="button"
              @click="$emit('navigate', { id: 'home', type: 'page', page: 'home' })"
              class="flex items-center gap-2 font-mono text-sm font-bold tracking-[0.14em] text-[#0B1220] dark:text-[#F4F7FA] cursor-pointer"
            >
              <span class="w-2 h-2 rounded-full bg-[#24C9CF]"></span>
              <span>{{ brandName || 'AMIR.DEV' }}</span>
            </button>
            <span class="hidden sm:inline text-slate-300 dark:text-slate-700">|</span>
            <p class="text-xs text-slate-500 dark:text-[#A1ACBA]">
              {{ t('footer_tagline', 'Full-Stack Software Engineer building with Laravel, Vue, React, FastAPI, and Flutter.') }}
            </p>
          </div>

          <SocialLinks v-if="hasSocials" :profile="profile" size="sm" />
        </div>

        <!-- Middle Row: Statement + Clean Navigation Columns -->
        <div class="py-10 grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
          <div class="md:col-span-6 space-y-4">
            <h3 class="font-display text-2xl sm:text-3xl font-bold tracking-[-0.025em] text-[#0B1220] dark:text-[#F4F7FA] max-w-md leading-tight">
              Let's build reliable software that solves real problems.
            </h3>
            <p class="text-xs text-slate-500 dark:text-[#A1ACBA]">
              {{ ownerName }} &middot; Wollo University, Dessie, Ethiopia
            </p>
            <div class="flex flex-wrap items-center gap-3 pt-1">
              <button
                type="button"
                @click="$emit('navigate', { id: 'contact', type: 'section', target: 'contact' })"
                class="dc-btn-primary text-xs py-2.5 px-4"
              >
                Get in Touch
              </button>
              <a
                :href="cvDownloadUrl"
                target="_blank"
                rel="noopener noreferrer"
                class="dc-btn-secondary text-xs py-2.5 px-4"
              >
                Download CV
              </a>
            </div>
          </div>

          <div class="md:col-span-3">
            <h4 class="font-mono text-[11px] uppercase tracking-[0.16em] text-slate-500 dark:text-[#728091] mb-3">
              Navigate
            </h4>
            <ul class="space-y-2 text-sm">
              <li v-for="link in navItems" :key="link.id">
                <button
                  type="button"
                  @click="$emit('navigate', link)"
                  class="text-slate-600 dark:text-[#A1ACBA] hover:text-[#0E9AA7] dark:hover:text-[#24C9CF] transition-colors duration-[180ms] cursor-pointer"
                >
                  {{ link.label }}
                </button>
              </li>
            </ul>
          </div>

          <div class="md:col-span-3">
            <h4 class="font-mono text-[11px] uppercase tracking-[0.16em] text-slate-500 dark:text-[#728091] mb-3">
              Contact &amp; Links
            </h4>
            <ul class="space-y-2 text-sm">
              <li>
                <a
                  :href="`mailto:${emailAddress}`"
                  class="text-slate-600 dark:text-[#A1ACBA] hover:text-[#0E9AA7] dark:hover:text-[#24C9CF] transition-colors duration-[180ms] break-all"
                >
                  {{ emailAddress }}
                </a>
              </li>
              <li>
                <a
                  :href="githubHref"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="text-slate-600 dark:text-[#A1ACBA] hover:text-[#0E9AA7] dark:hover:text-[#24C9CF] transition-colors duration-[180ms]"
                >
                  GitHub &nearr;
                </a>
              </li>
              <li>
                <a
                  :href="linkedinHref"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="text-slate-600 dark:text-[#A1ACBA] hover:text-[#0E9AA7] dark:hover:text-[#24C9CF] transition-colors duration-[180ms]"
                >
                  LinkedIn &nearr;
                </a>
              </li>
              <li>
                <a
                  :href="cvDownloadUrl"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="text-slate-600 dark:text-[#A1ACBA] hover:text-[#0E9AA7] dark:hover:text-[#24C9CF] transition-colors duration-[180ms]"
                >
                  Resume / CV (PDF)
                </a>
              </li>
            </ul>
          </div>
        </div>

        <!-- Bottom Bar: Copyright & Circular Back to Top -->
        <div class="pt-6 border-t border-slate-200/80 dark:border-slate-700/35 flex items-center justify-between gap-4">
          <p class="text-xs text-slate-500 dark:text-[#728091]">
            &copy; {{ new Date().getFullYear() }} {{ ownerName }} &middot; {{ brandName || 'AMIR.DEV' }}. {{ t('footer_rights', 'All rights reserved.') }}
          </p>

          <button
            type="button"
            @click="scrollToTop"
            aria-label="Back to top"
            title="Back to top"
            class="w-9 h-9 rounded-full flex items-center justify-center bg-[#24C9CF]/15 border border-[#24C9CF]/35 text-[#0E9AA7] dark:text-[#24C9CF] hover:bg-[#24C9CF] hover:text-[#061318] hover:-translate-y-0.5 active:scale-95 transition-[background-color,border-color,color,transform] duration-[180ms] ease-[cubic-bezier(0.22,1,0.36,1)] cursor-pointer shrink-0"
          >
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 19V5M5 12l7-7 7 7" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { computed } from 'vue'
import SocialLinks from './SocialLinks.vue'
import { api } from '../services/api'
import { useI18n } from '../composables/useI18n'
import { safeExternalUrl } from '../utils/urlHelpers'

const props = defineProps({
  brandName: {
    type: String,
    default: 'AMIR.DEV',
  },
  developerName: {
    type: String,
    default: 'Amir Hassen',
  },
  profile: {
    type: Object,
    default: () => ({}),
  },
})

defineEmits(['navigate'])

const { t } = useI18n()
const cvDownloadUrl = api.getDownloadCvUrl()

const ownerName = computed(() => {
  const raw = (props.developerName || props.profile?.developer_name || '').trim()
  if (!raw || raw.toLowerCase() === 'alex rivera') return 'Amir Hassen Yimer'
  return raw === 'Amir Hassen' ? 'Amir Hassen Yimer' : raw
})

const emailAddress = computed(() => {
  const raw = props.profile?.email?.trim()
  if (!raw || raw === 'hello@developer.com') return 'amirhassen2025@gmail.com'
  return raw
})

const githubHref = computed(() => {
  const raw = props.profile?.github_url?.trim()
  const target = !raw || raw.includes('github.com/developer') ? 'https://github.com/amirhassen-dev' : raw
  return safeExternalUrl(target) || 'https://github.com/amirhassen-dev'
})

const linkedinHref = computed(() => {
  const raw = props.profile?.linkedin_url?.trim()
  const target = !raw || raw.includes('linkedin.com/in/developer')
    ? 'https://linkedin.com/in/amir-hassen-yimer-2bb470369'
    : raw
  return safeExternalUrl(target) || 'https://linkedin.com/in/amir-hassen-yimer-2bb470369'
})

const hasSocials = computed(() =>
  Boolean(props.profile?.github_url || props.profile?.linkedin_url || props.profile?.twitter_url || props.profile?.telegram_url)
)

const navItems = computed(() => [
  { id: 'home', label: t('nav_home', 'Home'), type: 'page', page: 'home' },
  { id: 'projects', label: t('nav_projects', 'Projects'), type: 'section', target: 'projects' },
  { id: 'skills', label: t('nav_skills', 'Skills'), type: 'section', target: 'skills' },
  { id: 'testimonials', label: t('nav_testimonials', 'Testimonials'), type: 'section', target: 'testimonials' },
  { id: 'about', label: t('nav_about', 'About'), type: 'section', target: 'about' },
  { id: 'contact', label: t('nav_contact', 'Contact'), type: 'section', target: 'contact' },
])

const scrollToTop = () => {
  window.scrollTo({ top: 0, behavior: 'smooth' })
}
</script>
