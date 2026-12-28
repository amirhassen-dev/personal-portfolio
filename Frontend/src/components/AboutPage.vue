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
          {{ profile.about_heading || 'About Me' }}
        </h1>
        <p class="text-base sm:text-lg text-slate-600 dark:text-[#A1ACBA] leading-relaxed">
          {{ profile.about_lead || 'Bridging reliable backend architecture with thoughtful, modern user interfaces.' }}
        </p>
      </div>

      <!-- Portrait + Story -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start mb-20">
        <div class="lg:col-span-5 flex flex-col items-center lg:items-start">
          <div class="relative w-[260px] h-[260px] sm:w-[300px] sm:h-[300px] lg:w-[320px] lg:h-[320px]">
            <div aria-hidden="true" class="absolute -inset-3 rounded-full border border-[#36D6B0]/20"></div>
            <div class="relative w-full h-full rounded-full overflow-hidden bg-[#0D1420] ring-2 ring-[#36D6B0]/35 shadow-xl">
              <OptimizedImage
                v-if="avatarUrl"
                :src="avatarUrl"
                :alt="developerName"
                :width="460"
                :height="460"
                sizes="(max-width: 640px) 260px, 320px"
                fit="cover"
                position="top"
                priority
                custom-class="w-full h-full"
              >
                <template #fallback>
                  <div class="w-full h-full flex flex-col items-center justify-center text-[#24C9CF]">
                    <span class="font-display text-5xl font-bold">AH</span>
                  </div>
                </template>
              </OptimizedImage>
              <div v-else class="w-full h-full flex flex-col items-center justify-center text-[#24C9CF]">
                <span class="font-display text-5xl font-bold">AH</span>
                <span class="font-mono text-xs text-[#728091] mt-2">{{ developerName }}</span>
              </div>
            </div>
          </div>

          <div class="mt-6 w-full max-w-sm mx-auto lg:mx-0 dc-card p-4 space-y-2.5 text-xs">
            <div class="flex items-center justify-between">
              <span class="text-slate-500 dark:text-[#728091] font-mono">Developer</span>
              <span class="font-semibold text-[#0B1220] dark:text-[#F4F7FA]">{{ developerName }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-slate-500 dark:text-[#728091] font-mono">Core Stack</span>
              <span class="font-medium text-[#0E9AA7] dark:text-[#24C9CF]">Laravel · Vue.js 3 · MySQL</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-slate-500 dark:text-[#728091] font-mono">Availability</span>
              <span class="font-medium text-[#0D9488] dark:text-[#36D6B0]">{{ profile.status_badge || 'Available' }}</span>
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
              Engineering Approach
            </h2>
            <p class="text-sm sm:text-base text-slate-600 dark:text-[#A1ACBA] leading-[1.8]">
              {{ profile.about_bio || 'I specialize in building reliable Laravel backends, well-indexed MySQL schemas, and clean, responsive Vue.js 3 applications.' }}
            </p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div v-reveal="0" class="dc-card p-5">
              <h3 class="font-display text-sm font-bold text-[#0B1220] dark:text-[#F4F7FA] mb-1.5">Scalable Architecture</h3>
              <p class="text-xs text-slate-600 dark:text-[#A1ACBA] leading-relaxed">
                Thoughtful database modeling, indexing, transactional safety, and maintainable REST API design.
              </p>
            </div>
            <div v-reveal="50" class="dc-card p-5">
              <h3 class="font-display text-sm font-bold text-[#0B1220] dark:text-[#F4F7FA] mb-1.5">Security-First Defaults</h3>
              <p class="text-xs text-slate-600 dark:text-[#A1ACBA] leading-relaxed">
                Server-side validation, RBAC authorization, encrypted sessions, and disciplined error handling.
              </p>
            </div>
            <div v-reveal="100" class="dc-card p-5">
              <h3 class="font-display text-sm font-bold text-[#0B1220] dark:text-[#F4F7FA] mb-1.5">Modern UI Engineering</h3>
              <p class="text-xs text-slate-600 dark:text-[#A1ACBA] leading-relaxed">
                Responsive, accessible Vue 3 interfaces built with reusable components and consistent design tokens.
              </p>
            </div>
            <div v-reveal="150" class="dc-card p-5">
              <h3 class="font-display text-sm font-bold text-[#0B1220] dark:text-[#F4F7FA] mb-1.5">Clear Communication</h3>
              <p class="text-xs text-slate-600 dark:text-[#A1ACBA] leading-relaxed">
                Direct collaboration, honest scoping, and steady progress updates from discovery to launch.
              </p>
            </div>
          </div>

          <div class="flex flex-wrap gap-3 pt-2">
            <a :href="cvDownloadUrl" target="_blank" rel="noopener noreferrer" class="dc-btn-primary">
              Download Resume
            </a>
            <button type="button" @click="$emit('navigate-section', 'projects')" class="dc-btn-secondary">
              View Projects
            </button>
          </div>
        </div>
      </div>

      <!-- Career & Education Timeline (real backend experiences) -->
      <div v-if="experiences.length > 0" id="experience" class="pt-16 border-t border-slate-200 dark:border-slate-700/35 mb-16">
        <div class="max-w-2xl mb-10">
          <span class="dc-eyebrow mb-3">EXPERIENCE</span>
          <h2 class="dc-heading">Career &amp; Education</h2>
        </div>

        <div class="relative max-w-3xl pl-6 border-l border-slate-200 dark:border-slate-700/50 space-y-6">
          <article v-for="(item, idx) in experiences" :key="item.id || idx" v-reveal="idx * 55" class="relative dc-card p-5 sm:p-6">
            <span
              aria-hidden="true"
              class="w-2.5 h-2.5 rounded-full bg-[#24C9CF] ring-4 ring-[#F8FAFC] dark:ring-[#080D14] absolute -left-[29px] top-6"
            ></span>
            <div class="flex flex-wrap items-center gap-2 mb-2">
              <span class="font-mono text-[11px] font-medium text-[#0E9AA7] dark:text-[#24C9CF]">
                {{ item.period }}
              </span>
              <span class="font-mono text-[10px] uppercase tracking-wider text-slate-500 dark:text-[#728091]">
                &middot; {{ item.type }}
              </span>
            </div>
            <h3 class="font-display text-base font-bold text-[#0B1220] dark:text-[#F4F7FA]">
              {{ item.role_title }}
            </h3>
            <p class="text-xs font-mono text-slate-500 dark:text-[#A1ACBA] mt-0.5 mb-2">
              {{ item.institution }}
            </p>
            <p v-if="item.description" class="text-sm text-slate-600 dark:text-[#A1ACBA] leading-relaxed">
              {{ item.description }}
            </p>
          </article>
        </div>
      </div>

      <!-- Quiet CTA Banner -->
      <div v-reveal class="dc-card p-8 sm:p-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div>
          <h3 class="font-display text-xl sm:text-2xl font-bold text-[#0B1220] dark:text-[#F4F7FA]">
            Let's build something reliable together.
          </h3>
          <p class="text-sm text-slate-600 dark:text-[#A1ACBA] mt-1">
            Available for full-stack development, API architecture, and engineering roles.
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

const avatarUrl = computed(() => {
  const url = props.profile?.avatar_url?.trim()
  if (!url || url.includes('photo-1534528741775')) return ''
  return url
})

const hasSocials = computed(() =>
  Boolean(props.profile?.github_url || props.profile?.linkedin_url || props.profile?.twitter_url || props.profile?.telegram_url)
)
</script>
