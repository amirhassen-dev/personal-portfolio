<template>
  <Transition name="dc-modal-fade">
    <div
      v-if="project"
      class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 overflow-y-auto"
      role="dialog"
      aria-modal="true"
      aria-labelledby="case-study-title"
    >
      <div class="fixed inset-0 bg-[#080D14]/80 backdrop-blur-sm" @click="$emit('close')"></div>

      <div class="dc-modal-panel relative z-10 w-full max-w-3xl rounded-2xl bg-white dark:bg-[#0D1420] border border-slate-200 dark:border-slate-700/45 shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
      <!-- Image Header -->
      <div class="relative aspect-[16/7] w-full overflow-hidden bg-[#080D14] shrink-0">
        <OptimizedImage
          v-if="project.thumbnail_url"
          :src="project.thumbnail_url"
          :alt="project.title"
          :width="960"
          :height="420"
          sizes="(max-width: 768px) 92vw, 768px"
          fit="cover"
          position="center"
          custom-class="w-full h-full opacity-75"
        >
          <template #fallback>
            <ProjectPreviewArt :slug="project.slug" :title="project.title" :category="project.category" />
          </template>
        </OptimizedImage>
        <ProjectPreviewArt v-else :slug="project.slug" :title="project.title" :category="project.category" />
        <div class="absolute inset-0 bg-gradient-to-t from-[#0D1420] via-[#0D1420]/35 to-transparent"></div>

        <button
          type="button"
          @click="$emit('close')"
          aria-label="Close case study"
          class="absolute top-4 right-4 w-9 h-9 rounded-full bg-[#080D14]/80 border border-white/15 text-[#F4F7FA] hover:border-[#24C9CF] flex items-center justify-center transition-colors cursor-pointer"
        >
          &times;
        </button>

        <div class="absolute bottom-4 left-6 right-6">
          <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-[#24C9CF] block mb-1">
            {{ project.category }}
          </span>
          <h2 id="case-study-title" class="font-display text-2xl sm:text-3xl font-bold text-[#F4F7FA] tracking-tight">
            {{ project.title }}
          </h2>
        </div>
      </div>

      <!-- Body -->
      <div class="p-6 sm:p-8 space-y-6 overflow-y-auto">
        <div>
          <h3 class="font-mono text-[11px] uppercase tracking-[0.14em] text-[#0E9AA7] dark:text-[#24C9CF] mb-2">
            Overview
          </h3>
          <p class="text-sm sm:text-base text-slate-700 dark:text-[#D1DAE4] leading-[1.75]">
            {{ project.description || project.summary }}
          </p>
        </div>

        <div v-if="project.problem_solved" class="p-5 rounded-xl bg-slate-50 dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/35">
          <h3 class="font-mono text-[11px] uppercase tracking-[0.14em] text-[#0D9488] dark:text-[#36D6B0] mb-2">
            Challenge &amp; Solution
          </h3>
          <p class="text-sm text-slate-700 dark:text-[#A1ACBA] leading-relaxed">
            {{ project.problem_solved }}
          </p>
        </div>

        <div v-if="project.database_architecture" class="p-5 rounded-xl bg-slate-50 dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/35">
          <h3 class="font-mono text-[11px] uppercase tracking-[0.14em] text-[#0E9AA7] dark:text-[#24C9CF] mb-2">
            Architecture &amp; Database
          </h3>
          <p class="text-xs sm:text-sm font-mono text-slate-700 dark:text-[#A1ACBA] leading-relaxed">
            {{ project.database_architecture }}
          </p>
        </div>

        <div v-if="Array.isArray(project.skills) && project.skills.length">
          <h3 class="font-mono text-[11px] uppercase tracking-[0.14em] text-slate-500 dark:text-[#728091] mb-3">
            Technologies
          </h3>
          <div class="flex flex-wrap gap-2">
            <span v-for="s in project.skills" :key="s.id || s" class="dc-tag">
              {{ typeof s === 'object' ? s.name : s }}
            </span>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <div class="px-6 py-4 bg-slate-50 dark:bg-[#080D14] border-t border-slate-200 dark:border-slate-700/35 flex flex-wrap items-center justify-between gap-3 shrink-0">
        <div class="flex flex-wrap items-center gap-2.5">
          <a
            v-if="vercelHref"
            :href="vercelHref"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center justify-center gap-2 py-2 px-4 rounded-xl text-xs font-semibold bg-slate-900 text-white hover:bg-slate-800 dark:bg-white dark:text-[#0B1220] dark:hover:bg-[#E5ECF2] border border-slate-900 dark:border-white transition-colors whitespace-nowrap"
          >
            <TechIcons name="vercel" custom-class="w-3 h-3" />
            <span>Vercel</span>
          </a>
          <a
            v-if="demoHref"
            :href="demoHref"
            target="_blank"
            rel="noopener noreferrer"
            class="dc-btn-primary text-xs py-2 px-4"
          >
            <span>Live Demo</span>
            <span>&nearr;</span>
          </a>
          <a
            v-if="githubHref"
            :href="githubHref"
            target="_blank"
            rel="noopener noreferrer"
            class="dc-btn-secondary text-xs py-2 px-4"
          >
            <TechIcons name="github" custom-class="w-3.5 h-3.5" />
            <span>Source Code</span>
          </a>
        </div>

        <button
          type="button"
          @click="$emit('close')"
          class="font-mono text-xs text-slate-500 hover:text-[#0B1220] dark:hover:text-[#F4F7FA] cursor-pointer"
        >
          Close [Esc]
        </button>
      </div>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { computed, onMounted, onUnmounted } from 'vue'
import TechIcons from './TechIcons.vue'
import OptimizedImage from './OptimizedImage.vue'
import ProjectPreviewArt from './ProjectPreviewArt.vue'
import { safeExternalUrl } from '../utils/urlHelpers'

const props = defineProps({
  project: {
    type: Object,
    default: null,
  },
})

const emit = defineEmits(['close'])

const githubHref = computed(() => safeExternalUrl(props.project?.github_url))
const vercelHref = computed(() => {
  const explicit = safeExternalUrl(props.project?.vercel_url)
  if (explicit) return explicit
  const demo = safeExternalUrl(props.project?.live_demo_url)
  return demo && /vercel\.app/i.test(demo) ? demo : ''
})
const demoHref = computed(() => {
  const demo = safeExternalUrl(props.project?.live_demo_url)
  if (!demo || demo === vercelHref.value) return ''
  return demo
})

const handleKeydown = (e) => {
  if (e.key === 'Escape' && props.project) emit('close')
}

onMounted(() => window.addEventListener('keydown', handleKeydown))
onUnmounted(() => window.removeEventListener('keydown', handleKeydown))
</script>
