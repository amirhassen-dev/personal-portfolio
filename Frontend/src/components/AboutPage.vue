<template>
  <div class="pt-28 pb-20 sm:pt-32 sm:pb-24 relative z-10">
    <div class="dc-container">
      <!-- Breadcrumb -->
      <nav class="flex items-center gap-2 font-mono text-xs text-slate-500 dark:text-[#728091] mb-8" aria-label="Breadcrumb">
        <button type="button" @click="$emit('navigate-page', 'home')" class="hover:text-[#0E9AA7] dark:hover:text-[#24C9CF] transition-colors cursor-pointer">
          Home
        </button>
        <span>/</span>
        <span class="text-[#0B1220] dark:text-[#F4F7FA]">About</span>
      </nav>

      <!-- Editorial Intro -->
      <div class="max-w-3xl mb-14">
        <span class="dc-eyebrow mb-3">ABOUT</span>
        <h1 class="font-display text-3xl sm:text-5xl font-extrabold tracking-[-0.03em] text-[#0B1220] dark:text-[#F4F7FA] mb-4">
          {{ fullName }}
        </h1>
        <p class="text-base sm:text-lg text-slate-600 dark:text-[#A1ACBA] leading-relaxed">
          {{ profile.about_lead || defaultProfile.about_lead }}
        </p>
      </div>

      <!-- Portrait + Story -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start mb-20">
        <div class="lg:col-span-5 flex flex-col items-center lg:items-start">
          <div class="relative w-[240px] h-[240px] sm:w-[280px] sm:h-[280px] lg:w-[300px] lg:h-[300px]">
            <div aria-hidden="true" class="absolute -inset-3 rounded-full border border-[#36D6B0]/20"></div>
            <div class="relative w-full h-full rounded-full overflow-hidden bg-gradient-to-br from-[#0F242B] via-[#0D1420] to-[#081018] ring-2 ring-[#36D6B0]/35 shadow-xl">
              <OptimizedImage
                v-if="avatarUrl"
                :src="avatarUrl"
                :alt="developerName"
                :width="460"
                :height="460"
                sizes="(max-width: 640px) 240px, 300px"
                fit="cover"
                position="top"
                priority
                custom-class="w-full h-full"
              >
                <template #fallback>
                  <div class="w-full h-full flex flex-col items-center justify-center text-[#36D6B0]">
                    <span class="font-display text-5xl font-extrabold">AH</span>
                  </div>
                </template>
              </OptimizedImage>
              <div v-else class="w-full h-full flex flex-col items-center justify-center text-[#36D6B0] px-6 text-center">
                <span class="font-display text-6xl font-extrabold">AH</span>
                <span class="font-mono text-xs text-[#E5ECF2] mt-2">{{ developerName }}</span>
              </div>
            </div>
          </div>

          <div class="mt-6 w-full max-w-sm mx-auto lg:mx-0 dc-card p-4 space-y-2.5 text-xs">
            <div class="flex items-center justify-between gap-2">
              <span class="text-slate-500 dark:text-[#728091] font-mono">Full Name</span>
              <span class="font-semibold text-[#0B1220] dark:text-[#F4F7FA]">{{ fullName }}</span>
            </div>
            <div class="flex items-center justify-between gap-2">
              <span class="text-slate-500 dark:text-[#728091] font-mono">University</span>
              <span class="font-medium text-[#0E9AA7] dark:text-[#24C9CF]">Wollo University (4th Year)</span>
            </div>
            <div class="flex items-center justify-between gap-2">
              <span class="text-slate-500 dark:text-[#728091] font-mono">Location</span>
              <span class="font-medium text-[#0B1220] dark:text-[#F4F7FA]">Dessie, Ethiopia</span>
            </div>
            <div class="flex items-center justify-between gap-2">
              <span class="text-slate-500 dark:text-[#728091] font-mono">Core Stack</span>
              <span class="font-medium text-[#0D9488] dark:text-[#36D6B0]">Laravel · Vue · React · FastAPI · Flutter</span>
            </div>

            <div
              v-if="hasSocials"
              class="pt-3 mt-1 border-t border-slate-200/80 dark:border-slate-700/35 flex items-center justify-between gap-3"
            >
              <span class="text-slate-500 dark:text-[#728091] font-mono">Connect</span>
              <SocialLinks :profile="profile" size="sm" />
            </div>
          </div>
        </div>

        <div class="lg:col-span-7 space-y-6">
          <div v-reveal class="dc-card p-6 sm:p-8 space-y-4">
            <h2 class="font-display text-xl font-bold text-[#0B1220] dark:text-[#F4F7FA]">
              About Me
            </h2>
            <p class="text-sm sm:text-base text-slate-600 dark:text-[#A1ACBA] leading-[1.8]">
              {{ bioText }}
            </p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div v-reveal="0" class="dc-card p-5">
              <h3 class="font-display text-sm font-bold text-[#0B1220] dark:text-[#F4F7FA] mb-1.5">Clean RESTful Architecture</h3>
              <p class="text-xs text-slate-600 dark:text-[#A1ACBA] leading-relaxed">
                Normalized relational schemas, Sanctum/JWT authentication, RBAC policies, and SRS-aligned API design.
              </p>
            </div>
            <div v-reveal="50" class="dc-card p-5">
              <h3 class="font-display text-sm font-bold text-[#0B1220] dark:text-[#F4F7FA] mb-1.5">Offline-First &amp; Applied ML</h3>
              <p class="text-xs text-slate-600 dark:text-[#A1ACBA] leading-relaxed">
                Flutter SQLite caching for resilient mobile UX and scikit-learn pipelines served via FastAPI.
              </p>
            </div>
            <div v-reveal="100" class="dc-card p-5">
              <h3 class="font-display text-sm font-bold text-[#0B1220] dark:text-[#F4F7FA] mb-1.5">Bilingual EN / አማ Craft</h3>
              <p class="text-xs text-slate-600 dark:text-[#A1ACBA] leading-relaxed">
                Accessible, responsive web and mobile interfaces tailored for both English and Amharic users.
              </p>
            </div>
            <div v-reveal="150" class="dc-card p-5">
              <h3 class="font-display text-sm font-bold text-[#0B1220] dark:text-[#F4F7FA] mb-1.5">Dockerized Cloud Delivery</h3>
              <p class="text-xs text-slate-600 dark:text-[#A1ACBA] leading-relaxed">
                Production deployments spanning Vercel, containerized Render services, and TiDB Cloud MySQL.
              </p>
            </div>
          </div>

          <div class="flex flex-wrap gap-3 pt-2">
            <a :href="cvDownloadUrl" target="_blank" rel="noopener noreferrer" class="dc-btn-primary">
              Download CV
            </a>
            <button type="button" @click="$emit('navigate-section', 'projects')" class="dc-btn-secondary">
              View My Projects
            </button>
          </div>
        </div>
      </div>

      <!-- Structured Two-Column Experience & Education Timeline -->
      <div id="experience" class="pt-16 border-t border-slate-200 dark:border-slate-700/35 mb-16 scroll-mt-24">
        <div class="max-w-2xl mb-10">
          <span class="dc-eyebrow mb-3">EXPERIENCE &amp; EDUCATION</span>
          <h2 class="dc-heading">Journey Timeline</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10">
          <div>
            <h3 class="font-display text-lg font-bold text-[#0B1220] dark:text-[#F4F7FA] mb-5">Experience</h3>
            <div class="relative pl-6 border-l border-slate-200 dark:border-slate-700/50 space-y-6">
              <article v-for="(item, idx) in careerItems" :key="item.id || idx" v-reveal="idx * 55" class="relative dc-card p-5 sm:p-6">
                <span aria-hidden="true" class="w-2.5 h-2.5 rounded-full bg-[#24C9CF] ring-4 ring-[#F8FAFC] dark:ring-[#080D14] absolute -left-[29px] top-6"></span>
                <span class="font-mono text-[11px] font-medium text-[#0E9AA7] dark:text-[#24C9CF]">{{ item.period }}</span>
                <h4 class="font-display text-base font-bold text-[#0B1220] dark:text-[#F4F7FA] mt-1.5">{{ item.role_title }}</h4>
                <p class="text-xs font-mono text-slate-500 dark:text-[#A1ACBA] mt-0.5 mb-3">{{ item.institution }}</p>
                <ul v-if="parseBullets(item.description).length > 1" class="space-y-2 text-sm text-slate-600 dark:text-[#A1ACBA] leading-relaxed">
                  <li v-for="(bullet, bIdx) in parseBullets(item.description)" :key="bIdx" class="flex items-start gap-2.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#36D6B0] mt-2 shrink-0"></span>
                    <span>{{ bullet }}</span>
                  </li>
                </ul>
                <p v-else-if="item.description" class="text-sm text-slate-600 dark:text-[#A1ACBA] leading-relaxed">{{ item.description }}</p>
              </article>
            </div>
          </div>

          <div>
            <h3 class="font-display text-lg font-bold text-[#0B1220] dark:text-[#F4F7FA] mb-5">Education</h3>
            <div class="relative pl-6 border-l border-slate-200 dark:border-slate-700/50 space-y-6">
              <article v-for="(item, idx) in educationItems" :key="item.id || idx" v-reveal="idx * 55" class="relative dc-card p-5 sm:p-6">
                <span aria-hidden="true" class="w-2.5 h-2.5 rounded-full bg-[#36D6B0] ring-4 ring-[#F8FAFC] dark:ring-[#080D14] absolute -left-[29px] top-6"></span>
                <span class="font-mono text-[11px] font-medium text-[#0D9488] dark:text-[#36D6B0]">{{ item.period }}</span>
                <h4 class="font-display text-base font-bold text-[#0B1220] dark:text-[#F4F7FA] mt-1.5">{{ item.role_title }}</h4>
                <p class="text-xs font-mono text-slate-500 dark:text-[#A1ACBA] mt-0.5 mb-3">{{ item.institution }}</p>
                <p v-if="item.description" class="text-sm text-slate-600 dark:text-[#A1ACBA] leading-relaxed">{{ item.description }}</p>
              </article>
            </div>
          </div>
        </div>
      </div>

      <!-- Quiet CTA Banner -->
      <div v-reveal class="dc-card p-8 sm:p-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div>
          <h3 class="font-display text-xl sm:text-2xl font-bold text-[#0B1220] dark:text-[#F4F7FA]">
            Let's build something reliable together.
          </h3>
          <p class="text-sm text-slate-600 dark:text-[#A1ACBA] mt-1">
            Open to remote and on-site software engineering internships and freelance builds.
          </p>
        </div>
        <div class="flex flex-wrap items-center gap-3 shrink-0">
          <button type="button" @click="$emit('navigate-section', 'contact')" class="dc-btn-primary">
            Get in Touch
          </button>
          <button type="button" @click="$emit('navigate-page', 'home')" class="dc-btn-secondary">
            &larr; Home
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import OptimizedImage from './OptimizedImage.vue'
import SocialLinks from './SocialLinks.vue'
import { api } from '../services/api'
import { defaultProfile, defaultExperiences } from '../data/fallbackData'

const props = defineProps({
  profile: {
    type: Object,
    default: () => ({}),
  },
  experiences: {
    type: Array,
    default: () => [],
  },
})

defineEmits(['navigate-page', 'navigate-section'])

const cvDownloadUrl = api.getDownloadCvUrl()

const developerName = computed(() => {
  const raw = props.profile?.developer_name?.trim()
  if (!raw || raw.toLowerCase() === 'alex rivera') return 'Amir Hassen'
  return raw
})

const fullName = computed(() => props.profile?.full_name || 'Amir Hassen Yimer')

const bioText = computed(() => {
  const raw = props.profile?.about_bio?.trim()
  if (!raw || raw.includes('Senior Full-Stack Developer')) return defaultProfile.about_bio
  return raw
})

const avatarUrl = computed(() => {
  const url = props.profile?.avatar_url?.trim()
  if (!url || url.includes('photo-1534528741775')) return ''
  return url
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

const hasSocials = computed(() =>
  Boolean(props.profile?.github_url || props.profile?.linkedin_url || props.profile?.twitter_url || props.profile?.telegram_url)
)
</script>
