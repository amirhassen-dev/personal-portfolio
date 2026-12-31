<template>
  <article
    class="dc-card dc-card-interactive overflow-hidden flex flex-col h-full group"
    :class="project.is_featured ? 'ring-1 ring-[#0E9AA7]/25 dark:ring-[#24C9CF]/25' : ''"
  >
    <!-- Thumbnail Frame (Consistent 16:10 aspect ratio with crisp domain preview fallback) -->
    <button
      type="button"
      @click="$emit('open-case-study', project)"
      class="relative aspect-[16/10] w-full overflow-hidden bg-[#0D1420] text-left cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#24C9CF]"
      :aria-label="`Open case study for ${project.title}`"
    >
      <OptimizedImage
        v-if="project.thumbnail_url"
        :src="project.thumbnail_url"
        :alt="project.title"
        :width="800"
        :height="500"
        sizes="(max-width: 768px) 100vw, 50vw"
        fit="cover"
        position="center"
        custom-class="w-full h-full transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.03]"
      >
        <template #fallback>
          <ProjectPreviewArt
            :slug="project.slug"
            :title="project.title"
            :category="project.category"
            class="transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.03]"
          />
        </template>
      </OptimizedImage>
      <ProjectPreviewArt
        v-else
        :slug="project.slug"
        :title="project.title"
        :category="project.category"
        class="transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.03]"
      />

      <!-- Subtle bottom vignette for crisp tag legibility -->
      <div class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-[#080D14]/85 via-[#080D14]/35 to-transparent pointer-events-none"></div>

      <!-- Category & Featured Pill -->
      <div class="absolute bottom-3 left-3 right-3 flex flex-wrap items-center gap-1.5">
        <span class="px-2.5 py-1 rounded-full bg-[#080D14]/85 border border-white/15 text-[#F4F7FA] font-mono text-[10px] font-medium backdrop-blur-sm">
          {{ project.category }}
        </span>
        <span
          v-if="project.is_featured"
          class="px-2.5 py-1 rounded-full bg-[#24C9CF]/20 border border-[#24C9CF]/45 text-[#7CF1F5] font-mono text-[10px] font-semibold backdrop-blur-sm"
        >
          {{ badgeLabel }}
        </span>
      </div>
    </button>

    <!-- Content -->
    <div class="p-5 sm:p-6 flex flex-col flex-1">
      <h3 class="font-display text-lg font-bold tracking-tight text-[#0B1220] dark:text-[#F4F7FA] leading-snug mb-2">
        <button
          type="button"
          @click="$emit('open-case-study', project)"
          class="text-left hover:text-[#0E9AA7] dark:hover:text-[#24C9CF] transition-colors cursor-pointer"
        >
          {{ project.title }}
        </button>
      </h3>

      <p class="text-sm text-slate-600 dark:text-[#A1ACBA] leading-relaxed mb-4">
        {{ project.summary }}
      </p>

      <!-- Scannable Tech Stack Badges -->
      <div v-if="skillsList.length" class="flex flex-wrap gap-1.5 mb-5">
        <span
          v-for="skill in visibleSkills"
          :key="typeof skill === 'object' ? (skill.id || skill.name) : skill"
          class="dc-tag"
        >
          {{ formatSkillName(skill) }}
        </span>
        <span v-if="overflowCount > 0" class="dc-tag text-[#0E9AA7] dark:text-[#24C9CF]">
          +{{ overflowCount }}
        </span>
      </div>

      <!-- Footer Actions (aligned consistently across cards) -->
      <div class="mt-auto pt-4 border-t border-slate-200/80 dark:border-slate-700/30 flex flex-wrap items-center justify-between gap-2.5">
        <button
          type="button"
          @click="$emit('open-case-study', project)"
          class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-[#0E9AA7] dark:text-[#24C9CF] hover:text-[#0B1220] dark:hover:text-[#36D6B0] transition-colors cursor-pointer group/link"
        >
          <span>{{ t('projects_view_case_study', 'Case Study') }}</span>
          <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover/link:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M5 12h14M13 6l6 6-6 6" />
          </svg>
        </button>

        <div class="flex flex-wrap items-center gap-1.5">
          <a
            v-if="githubHref"
            :href="githubHref"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium border border-slate-200 dark:border-slate-700/45 text-slate-700 dark:text-[#E5ECF2] hover:border-[#0E9AA7] dark:hover:border-[#24C9CF] hover:text-[#0E9AA7] dark:hover:text-[#24C9CF] transition-colors whitespace-nowrap"
            :aria-label="`${project.title} source code on GitHub`"
          >
            <TechIcons name="github" custom-class="w-3.5 h-3.5" />
            <span>{{ t('projects_github', 'GitHub') }}</span>
          </a>

          <a
            v-if="vercelHref"
            :href="vercelHref"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-slate-900 text-white hover:bg-slate-800 dark:bg-white dark:text-[#0B1220] dark:hover:bg-[#E5ECF2] border border-slate-900 dark:border-white transition-colors whitespace-nowrap"
            :aria-label="`${project.title} deployed on Vercel`"
          >
            <TechIcons name="vercel" custom-class="w-3 h-3" />
            <span>{{ t('projects_vercel', 'Vercel') }}</span>
          </a>

          <a
            v-if="demoHref"
            :href="demoHref"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/15 border border-[#0E9AA7]/35 dark:border-[#24C9CF]/40 text-[#0E9AA7] dark:text-[#24C9CF] hover:bg-[#24C9CF] hover:text-[#061318] transition-colors whitespace-nowrap"
            :aria-label="`${project.title} live demo`"
          >
            <span>{{ t('projects_live_demo', 'Live Demo') }}</span>
            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
              <polyline points="15 3 21 3 21 9" />
              <line x1="10" y1="14" x2="21" y2="3" />
            </svg>
          </a>
        </div>
      </div>
    </div>
  </article>
</template>

<script setup>
import { computed } from 'vue'
import TechIcons from './TechIcons.vue'
import OptimizedImage from './OptimizedImage.vue'
import ProjectPreviewArt from './ProjectPreviewArt.vue'
import { safeExternalUrl } from '../utils/urlHelpers'
import { useI18n } from '../composables/useI18n'

const props = defineProps({
  project: {
    type: Object,
    required: true,
  },
})

defineEmits(['open-case-study'])

const { t } = useI18n()
const MAX_TAGS = 7

const skillsList = computed(() => (Array.isArray(props.project.skills) ? props.project.skills : []))
const visibleSkills = computed(() => skillsList.value.slice(0, MAX_TAGS))
const overflowCount = computed(() => Math.max(0, skillsList.value.length - MAX_TAGS))

const formatSkillName = (skill) => {
  const raw = typeof skill === 'object' ? skill.name : skill
  if (!raw) return ''
  // Keep compact badge text on project cards (e.g., "scikit-learn" instead of the long parenthetical)
  return raw.replace(/\s*\([^)]*\)\s*/g, '').trim()
}

const badgeLabel = computed(() => {
  if (props.project.featured_label) return props.project.featured_label.replace(/^Featured\s*[—–-]\s*/i, '')
  return 'Featured'
})

const githubHref = computed(() => safeExternalUrl(props.project.github_url))
const vercelHref = computed(() => {
  const explicit = safeExternalUrl(props.project.vercel_url)
  if (explicit) return explicit
  const demo = safeExternalUrl(props.project.live_demo_url)
  return demo && /vercel\.app/i.test(demo) ? demo : ''
})
const demoHref = computed(() => {
  const demo = safeExternalUrl(props.project.live_demo_url)
  if (!demo || demo === vercelHref.value) return ''
  return demo
})
</script>
