<template>
  <footer class="relative z-10 py-10 sm:py-12 bg-[#F8FAFC] dark:bg-[#080D14]">
    <div class="dc-container">
      <!-- Sleek minimal framed footer inspired by Reference Image 6 -->
      <div v-reveal.fade class="dc-card p-6 sm:p-10">
        <!-- Top Bar: Brand + Tagline on left, Social Icons on right -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-8 border-b border-slate-200/80 dark:border-slate-700/35">
          <div class="flex flex-wrap items-center gap-3">
            <button
              type="button"
              @click="$emit('navigate', { id: 'home', type: 'page', page: 'home' })"
              class="flex items-center gap-2 font-mono text-sm font-bold tracking-[0.14em] text-[#0B1220] dark:text-[#F4F7FA] cursor-pointer"
            >
              <span class="w-2 h-2 rounded-full bg-[#24C9CF]"></span>
              <span>{{ brandName || 'DEV.CRAFT' }}</span>
            </button>
            <span class="hidden sm:inline text-slate-300 dark:text-slate-700">|</span>
            <p class="text-xs text-slate-500 dark:text-[#A1ACBA]">
              Full-stack software engineering with Laravel, Vue.js 3, and MySQL.
            </p>
          </div>

          <SocialLinks v-if="hasSocials" :profile="profile" size="sm" />
        </div>

        <!-- Middle Row: Statement + Clean Navigation Columns -->
        <div class="py-10 grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
          <div class="md:col-span-6 space-y-5">
            <h3 class="font-display text-2xl sm:text-3xl font-bold tracking-[-0.025em] text-[#0B1220] dark:text-[#F4F7FA] max-w-sm leading-tight">
              Let's build reliable software that lasts.
            </h3>
            <div class="flex flex-wrap items-center gap-3">
              <button
                type="button"
                @click="$emit('navigate', { id: 'contact', type: 'section', target: 'contact' })"
                class="dc-btn-primary text-xs py-2.5 px-4"
              >
                Start a Conversation
              </button>
              <a
                :href="cvDownloadUrl"
                target="_blank"
                rel="noopener noreferrer"
                class="dc-btn-secondary text-xs py-2.5 px-4"
              >
                Download Resume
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
              Resources
            </h4>
            <ul class="space-y-2 text-sm">
              <li>
                <button
                  type="button"
                  @click="$emit('navigate', { id: 'articles', type: 'section', target: 'articles' })"
                  class="text-slate-600 dark:text-[#A1ACBA] hover:text-[#0E9AA7] dark:hover:text-[#24C9CF] transition-colors duration-[180ms] cursor-pointer"
                >
                  {{ t('nav_articles', 'Articles') }}
                </button>
              </li>
              <li>
                <button
                  type="button"
                  @click="$emit('navigate', { id: 'testimonials', type: 'section', target: 'testimonials' })"
                  class="text-slate-600 dark:text-[#A1ACBA] hover:text-[#0E9AA7] dark:hover:text-[#24C9CF] transition-colors duration-[180ms] cursor-pointer"
                >
                  {{ t('nav_testimonials', 'Testimonials') }}
                </button>
              </li>
              <li>
                <a
                  :href="cvDownloadUrl"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="text-slate-600 dark:text-[#A1ACBA] hover:text-[#0E9AA7] dark:hover:text-[#24C9CF] transition-colors duration-[180ms]"
                >
                  Resume (PDF)
                </a>
              </li>
            </ul>
          </div>
        </div>

        <!-- Bottom Bar: Copyright & Circular Back to Top -->
        <div class="pt-6 border-t border-slate-200/80 dark:border-slate-700/35 flex items-center justify-between gap-4">
          <p class="text-xs text-slate-500 dark:text-[#728091]">
            &copy; {{ new Date().getFullYear() }} {{ ownerName }} &middot; {{ brandName || 'DEV.CRAFT' }}. {{ t('footer_rights', 'All rights reserved.') }}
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

const props = defineProps({
  brandName: {
    type: String,
    default: 'DEV.CRAFT',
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
  if (!raw || raw.toLowerCase() === 'alex rivera') return 'Amir Hassen'
  return raw
})

const hasSocials = computed(() =>
  Boolean(props.profile?.github_url || props.profile?.linkedin_url || props.profile?.twitter_url || props.profile?.telegram_url)
)

const navItems = computed(() => [
  { id: 'home', label: t('nav_home', 'Home'), type: 'page', page: 'home' },
  { id: 'about', label: t('nav_about', 'About'), type: 'page', page: 'about' },
  { id: 'projects', label: t('nav_projects', 'Projects'), type: 'section', target: 'projects' },
  { id: 'skills', label: t('nav_skills', 'Stack'), type: 'section', target: 'skills' },
  { id: 'contact', label: t('nav_contact', 'Contact'), type: 'section', target: 'contact' },
])

const scrollToTop = () => {
  window.scrollTo({ top: 0, behavior: 'smooth' })
}
</script>
