<template>
  <section id="about" class="dc-section scroll-mt-20">
    <div class="dc-container space-y-14">
      <!-- Top Row: Monogram/Portrait + Crisp Narrative -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

        <!-- LEFT: Portrait / Identity Card -->
        <div v-reveal class="lg:col-span-4 flex flex-col items-center lg:items-start">
          <div class="dc-card p-6 w-full max-w-sm">
            <div class="flex items-center gap-4 mb-5">
              <button
                type="button"
                @click="$emit('open-about-page')"
                class="relative w-16 h-16 rounded-2xl overflow-hidden bg-gradient-to-br from-[#0F242B] via-[#0D1420] to-[#081018] ring-2 ring-[#36D6B0]/35 flex items-center justify-center shrink-0 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#24C9CF]"
                aria-label="Open full About page"
              >
                <OptimizedImage
                  v-if="avatarUrl"
                  :src="avatarUrl"
                  :alt="developerName"
                  :width="128"
                  :height="128"
                  sizes="64px"
                  fit="cover"
                  position="top"
                  custom-class="w-full h-full"
                >
                  <template #fallback>
                    <span class="font-display text-2xl font-extrabold text-[#36D6B0]">AH</span>
                  </template>
                </OptimizedImage>
                <span v-else class="font-display text-2xl font-extrabold text-[#36D6B0]">AH</span>
              </button>

              <div class="min-w-0">
                <h3 class="font-display text-lg font-bold text-[#0B1220] dark:text-[#F4F7FA] truncate">
                  {{ fullName }}
                </h3>
                <p class="font-mono text-[11px] text-[#0E9AA7] dark:text-[#24C9CF]">
                  Display: {{ developerName }}
                </p>
              </div>
            </div>

            <dl class="space-y-3 text-xs border-t border-slate-200/80 dark:border-slate-700/35 pt-4">
              <div>
                <dt class="font-mono text-[10px] uppercase tracking-wider text-slate-500 dark:text-[#728091]">Education</dt>
                <dd class="text-slate-700 dark:text-[#E5ECF2] font-medium mt-0.5">
                  B.Sc. in Software Engineering (4th Year), Wollo University — Ethiopia
                </dd>
              </div>
              <div>
                <dt class="font-mono text-[10px] uppercase tracking-wider text-slate-500 dark:text-[#728091]">Location</dt>
                <dd class="text-slate-700 dark:text-[#E5ECF2] font-medium mt-0.5">
                  Dessie, Ethiopia (Open to Remote &amp; On-Site)
                </dd>
              </div>
              <div>
                <dt class="font-mono text-[10px] uppercase tracking-wider text-slate-500 dark:text-[#728091]">Experience</dt>
                <dd class="text-[#0D9488] dark:text-[#36D6B0] font-semibold mt-0.5">
                  1+ Year Hands-On Engineering
                </dd>
              </div>
              <div>
                <dt class="font-mono text-[10px] uppercase tracking-wider text-slate-500 dark:text-[#728091]">Languages</dt>
                <dd class="text-slate-700 dark:text-[#E5ECF2] font-medium mt-0.5">
                  English &amp; Amharic (EN / አማ)
                </dd>
              </div>
            </dl>

            <div class="mt-5 pt-4 border-t border-slate-200/80 dark:border-slate-700/35 flex items-center justify-between gap-3">
              <span class="font-mono text-[10px] uppercase tracking-wider text-slate-500 dark:text-[#728091]">Connect</span>
              <SocialLinks :profile="profile" size="sm" />
            </div>
          </div>
        </div>

        <!-- RIGHT: Editorial Bio Narrative & CTAs -->
        <div v-reveal="80" class="lg:col-span-8 flex flex-col">
          <span class="dc-eyebrow mb-3">{{ t('about_badge', 'ABOUT & JOURNEY') }}</span>
          <h2 class="dc-heading mb-4">
            {{ profile.about_heading || t('about_title', 'About Me') }}
          </h2>

          <p class="text-base sm:text-lg font-medium text-[#0B1220] dark:text-[#E5ECF2] leading-relaxed mb-4">
            {{ leadText }}
          </p>

          <p class="text-sm sm:text-base text-slate-600 dark:text-[#A1ACBA] leading-[1.8] mb-7">
            {{ bioText }}
          </p>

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
              <span>{{ t('hero_cta_cv', 'Download CV') }}</span>
            </a>

            <button
              type="button"
              @click="$emit('open-about-page')"
              class="dc-btn-secondary"
            >
              <span>{{ t('about_story_btn', 'Full Profile & Journey') }}</span>
              <span>&rarr;</span>
            </button>

            <a
              href="#projects"
              @click.prevent="$emit('navigate-section', 'projects')"
              class="px-2 py-2 text-sm font-medium text-[#0E9AA7] dark:text-[#24C9CF] hover:underline"
            >
              View My Projects
            </a>
          </div>
        </div>
      </div>

      <!-- Structured Two-Column Timeline: Experience & Education -->
      <div id="experience" class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10 scroll-mt-24">
        <!-- Experience Column -->
        <div v-reveal>
          <div class="flex items-center gap-2.5 mb-6">
            <span class="w-9 h-9 rounded-xl bg-[#24C9CF]/10 border border-[#24C9CF]/25 text-[#0E9AA7] dark:text-[#24C9CF] flex items-center justify-center">
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
              </svg>
            </span>
            <div>
              <h3 class="font-display text-lg font-bold text-[#0B1220] dark:text-[#F4F7FA]">
                Experience
              </h3>
              <p class="font-mono text-[11px] text-slate-500 dark:text-[#728091]">
                Hands-on software engineering
              </p>
            </div>
          </div>

          <div class="relative pl-6 border-l border-slate-200 dark:border-slate-700/50 space-y-5">
            <article
              v-for="(item, idx) in careerItems"
              :key="item.id || `career-${idx}`"
              class="relative dc-card p-5 sm:p-6"
            >
              <span
                aria-hidden="true"
                class="w-2.5 h-2.5 rounded-full bg-[#24C9CF] ring-4 ring-[#F8FAFC] dark:ring-[#080D14] absolute -left-[29px] top-6"
              ></span>
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-mono text-[11px] font-medium bg-[#24C9CF]/10 border border-[#24C9CF]/25 text-[#0E9AA7] dark:text-[#24C9CF] mb-3">
                {{ item.period }}
              </span>
              <h4 class="font-display text-base font-bold text-[#0B1220] dark:text-[#F4F7FA] leading-snug">
                {{ item.role_title }}
              </h4>
              <p v-if="item.institution" class="text-xs font-mono text-slate-500 dark:text-[#A1ACBA] mt-1 mb-3">
                {{ item.institution }}
              </p>
              <ul v-if="parseBullets(item.description).length > 1" class="space-y-2 text-sm text-slate-600 dark:text-[#A1ACBA] leading-relaxed">
                <li
                  v-for="(bullet, bIdx) in parseBullets(item.description)"
                  :key="bIdx"
                  class="flex items-start gap-2.5"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-[#36D6B0] mt-2 shrink-0"></span>
                  <span>{{ bullet }}</span>
                </li>
              </ul>
              <p v-else-if="item.description" class="text-sm text-slate-600 dark:text-[#A1ACBA] leading-relaxed">
                {{ item.description }}
              </p>
            </article>
          </div>
        </div>

        <!-- Education Column -->
        <div v-reveal="80">
          <div class="flex items-center gap-2.5 mb-6">
            <span class="w-9 h-9 rounded-xl bg-[#36D6B0]/10 border border-[#36D6B0]/25 text-[#0D9488] dark:text-[#36D6B0] flex items-center justify-center">
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                <path d="M6 12v5c3 3 9 3 12 0v-5" />
              </svg>
            </span>
            <div>
              <h3 class="font-display text-lg font-bold text-[#0B1220] dark:text-[#F4F7FA]">
                Education
              </h3>
              <p class="font-mono text-[11px] text-slate-500 dark:text-[#728091]">
                Academic foundation
              </p>
            </div>
          </div>

          <div class="relative pl-6 border-l border-slate-200 dark:border-slate-700/50 space-y-5">
            <article
              v-for="(item, idx) in educationItems"
              :key="item.id || `edu-${idx}`"
              class="relative dc-card p-5 sm:p-6"
            >
              <span
                aria-hidden="true"
                class="w-2.5 h-2.5 rounded-full bg-[#36D6B0] ring-4 ring-[#F8FAFC] dark:ring-[#080D14] absolute -left-[29px] top-6"
              ></span>
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-mono text-[11px] font-medium bg-[#36D6B0]/10 border border-[#36D6B0]/25 text-[#0D9488] dark:text-[#36D6B0] mb-3">
                {{ item.period }}
              </span>
              <h4 class="font-display text-base font-bold text-[#0B1220] dark:text-[#F4F7FA] leading-snug">
                {{ item.role_title }}
              </h4>
              <p v-if="item.institution" class="text-xs font-mono text-slate-500 dark:text-[#A1ACBA] mt-1 mb-3">
                {{ item.institution }}
              </p>
              <ul v-if="parseBullets(item.description).length > 1" class="space-y-2 text-sm text-slate-600 dark:text-[#A1ACBA] leading-relaxed">
                <li
                  v-for="(bullet, bIdx) in parseBullets(item.description)"
                  :key="bIdx"
                  class="flex items-start gap-2.5"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-[#24C9CF] mt-2 shrink-0"></span>
                  <span>{{ bullet }}</span>
                </li>
              </ul>
              <p v-else-if="item.description" class="text-sm text-slate-600 dark:text-[#A1ACBA] leading-relaxed">
                {{ item.description }}
              </p>
            </article>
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
import { defaultProfile, defaultExperiences } from '../data/fallbackData'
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

const fullName = computed(() => props.profile?.full_name || 'Amir Hassen Yimer')

const avatarUrl = computed(() => {
  const url = props.profile?.avatar_url?.trim()
  if (!url || url.includes('photo-1534528741775')) return ''
  return url
})

const leadText = computed(() => {
  const raw = props.profile?.about_lead?.trim()
  if (!raw || raw.includes('pixel-perfect')) return defaultProfile.about_lead
  return raw
})

const bioText = computed(() => {
  const raw = props.profile?.about_bio?.trim()
  if (!raw || raw.includes('Senior Full-Stack Developer')) return defaultProfile.about_bio
  return raw
})

const normalizedExperiences = computed(() =>
  Array.isArray(props.experiences) && props.experiences.length > 0
    ? props.experiences
    : defaultExperiences
)

const careerItems = computed(() => {
  const list = normalizedExperiences.value.filter((e) => (e.type || 'career').toLowerCase() === 'career')
  return list.length > 0 ? list : defaultExperiences.filter((e) => e.type === 'career')
})

const educationItems = computed(() => {
  const list = normalizedExperiences.value.filter((e) => (e.type || '').toLowerCase() === 'education')
  return list.length > 0 ? list : defaultExperiences.filter((e) => e.type === 'education')
})

const parseBullets = (text) => {
  if (!text || typeof text !== 'string') return []
  return text
    .split('\n')
    .map((line) => line.replace(/^[-*•]\s*/, '').trim())
    .filter(Boolean)
}
</script>
