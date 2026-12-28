<template>
  <section id="about" class="dc-section">
    <div class="dc-container">
      <!-- Balanced 2-column editorial layout inspired by Reference Image 5 -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">

        <!-- LEFT: Crisp Portrait & Metadata -->
        <div v-reveal class="lg:col-span-5 flex flex-col items-center lg:items-start">
          <div class="relative w-[260px] h-[260px] sm:w-[300px] sm:h-[300px] lg:w-[320px] lg:h-[320px]">
            <div aria-hidden="true" class="absolute -inset-3 rounded-full border border-[#36D6B0]/20"></div>
            <button
              type="button"
              @click="$emit('open-about-page')"
              class="relative block w-full h-full rounded-full overflow-hidden bg-[#0D1420] ring-2 ring-[#36D6B0]/35 group cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#24C9CF] shadow-xl"
              aria-label="Open full About page"
            >
              <OptimizedImage
                v-if="avatarUrl"
                :src="avatarUrl"
                :alt="developerName"
                :width="460"
                :height="460"
                sizes="(max-width: 640px) 260px, 320px"
                fit="cover"
                position="top"
                custom-class="w-full h-full transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.02]"
              >
                <template #fallback>
                  <div class="w-full h-full flex flex-col items-center justify-center text-[#24C9CF]">
                    <span class="font-display text-5xl font-bold">AH</span>
                  </div>
                </template>
              </OptimizedImage>
              <div
                v-else
                class="w-full h-full flex flex-col items-center justify-center text-[#24C9CF]"
              >
                <span class="font-display text-5xl font-bold">AH</span>
                <span class="font-mono text-xs text-[#728091] mt-2">{{ developerName }}</span>
              </div>
            </button>
          </div>

          <!-- Metadata & Socials Row -->
          <div class="mt-6 max-w-sm mx-auto lg:mx-0 w-full flex items-center justify-between gap-4 pt-4 border-t border-slate-200/80 dark:border-slate-700/35">
            <div>
              <span class="font-mono text-[10px] uppercase tracking-wider text-slate-500 dark:text-[#728091] block">Status</span>
              <span class="text-xs font-semibold text-[#0D9488] dark:text-[#36D6B0]">
                {{ profile.status_badge || 'Available' }}
              </span>
            </div>

            <SocialLinks :profile="profile" size="sm" />
          </div>
        </div>

        <!-- RIGHT: Editorial Bio, Philosophy & Core Focus -->
        <div v-reveal="80" class="lg:col-span-7 flex flex-col">
          <span class="dc-eyebrow mb-3">{{ t('about_badge', 'ABOUT ME') }}</span>
          <h2 class="dc-heading mb-4">
            {{ profile.about_heading || t('about_title', 'About Me') }}
          </h2>

          <p class="text-base sm:text-lg font-medium text-[#0B1220] dark:text-[#E5ECF2] leading-relaxed mb-4">
            {{ profile.about_lead || 'Bridging reliable backend architecture with thoughtful, modern user interfaces.' }}
          </p>

          <p class="text-sm sm:text-base text-slate-600 dark:text-[#A1ACBA] leading-[1.75] mb-6">
            {{ bioText }}
          </p>

          <!-- Compact Backend / Frontend Capability Overview -->
          <div v-if="backendFocus.length || frontendFocus.length" class="grid grid-cols-1 sm:grid-cols-2 gap-6 py-5 border-t border-b border-slate-200/80 dark:border-slate-700/35 mb-6">
            <div v-if="backendFocus.length">
              <h3 class="font-mono text-[11px] uppercase tracking-[0.14em] text-[#0E9AA7] dark:text-[#24C9CF] mb-2.5">
                Backend &amp; Data
              </h3>
              <ul class="space-y-1.5 text-sm text-slate-700 dark:text-[#D1DAE4]">
                <li v-for="item in backendFocus" :key="item" class="flex items-center gap-2">
                  <span class="w-1 h-1 rounded-full bg-[#36D6B0]"></span>
                  <span>{{ item }}</span>
                </li>
              </ul>
            </div>

            <div v-if="frontendFocus.length">
              <h3 class="font-mono text-[11px] uppercase tracking-[0.14em] text-[#0E9AA7] dark:text-[#24C9CF] mb-2.5">
                Frontend &amp; Craft
              </h3>
              <ul class="space-y-1.5 text-sm text-slate-700 dark:text-[#D1DAE4]">
                <li v-for="item in frontendFocus" :key="item" class="flex items-center gap-2">
                  <span class="w-1 h-1 rounded-full bg-[#24C9CF]"></span>
                  <span>{{ item }}</span>
                </li>
              </ul>
            </div>
          </div>

          <!-- Development Philosophy -->
          <blockquote class="border-l-2 border-[#24C9CF] pl-4 text-sm text-slate-600 dark:text-[#A1ACBA] italic mb-8">
            &ldquo;Clean architecture, secure defaults, and clear interfaces outlast every trend.&rdquo;
          </blockquote>

          <!-- Actions -->
          <div class="flex flex-wrap items-center gap-3">
            <a
              :href="cvDownloadUrl"
              target="_blank"
              rel="noopener noreferrer"
              class="dc-btn-primary"
            >
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3" />
              </svg>
              <span>{{ t('hero_cta_cv', 'Download Resume') }}</span>
            </a>

            <button
              type="button"
              @click="$emit('open-about-page')"
              class="dc-btn-secondary"
            >
              <span>{{ t('about_story_btn', 'Full Career Journey') }}</span>
              <span>&rarr;</span>
            </button>

            <a
              href="#projects"
              @click.prevent="$emit('navigate-section', 'projects')"
              class="px-2 py-2 text-sm font-medium text-[#0E9AA7] dark:text-[#24C9CF] hover:underline"
            >
              View Projects
            </a>
          </div>
        </div>

      </div>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue'
import SocialLinks from './SocialLinks.vue'
import OptimizedImage from './OptimizedImage.vue'
import { api } from '../services/api'
import { useI18n } from '../composables/useI18n'

const props = defineProps({
  profile: {
    type: Object,
    default: () => ({}),
  },
  skills: {
    type: Array,
    default: () => [],
  },
  experiences: {
    type: Array,
    default: () => [],
  },
})

defineEmits(['open-about-page', 'navigate-section'])

const { t } = useI18n()
const cvDownloadUrl = api.getDownloadCvUrl()

const developerName = computed(() => {
  const raw = props.profile?.developer_name?.trim()
  if (!raw || raw.toLowerCase() === 'alex rivera') return 'Amir Hassen'
  return raw
})

const avatarUrl = computed(() => {
  const url = props.profile?.avatar_url?.trim()
  if (!url || url.includes('photo-1534528741775')) return ''
  return url
})

const bioText = computed(() => {
  const raw = props.profile?.about_bio?.trim()
  if (!raw) {
    return 'I design and build maintainable web applications end to end — from normalized MySQL schemas and secure Laravel APIs to responsive, accessible Vue.js 3 interfaces.'
  }
  return raw
})

const backendFocus = computed(() =>
  props.skills
    .filter((s) => ['backend', 'database'].includes((s.category || '').toLowerCase()))
    .slice(0, 4)
    .map((s) => s.name)
)

const frontendFocus = computed(() =>
  props.skills
    .filter((s) => (s.category || '').toLowerCase() === 'frontend')
    .slice(0, 4)
    .map((s) => s.name)
)
</script>
