<template>
  <article class="dc-card dc-card-interactive overflow-hidden flex flex-col h-full group">
    <!-- Thumbnail Frame (Consistent 16:10 aspect ratio) -->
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
          <div class="w-full h-full flex items-center justify-center bg-[#0D1420] text-[#6E7B8B]">
            <svg class="w-10 h-10 opacity-40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <rect x="3" y="3" width="18" height="18" rx="3" />
              <path d="M3 16l5-5 4 4 5-6 4 4" />
            </svg>
          </div>
        </template>
      </OptimizedImage>
      <div v-else class="w-full h-full flex items-center justify-center bg-[#0D1420] text-[#6E7B8B]">
        <svg class="w-10 h-10 opacity-40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <rect x="3" y="3" width="18" height="18" rx="3" />
          <path d="M3 16l5-5 4 4 5-6 4 4" />
        </svg>
      </div>

      <!-- Subtle bottom vignette for crisp tag legibility -->
      <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#080D14]/80 via-[#080D14]/30 to-transparent pointer-events-none"></div>

      <!-- Category Pill (bottom-left like Reference Image 1) -->
      <div class="absolute bottom-3 left-3 flex items-center gap-1.5">
        <span class="px-2.5 py-1 rounded-full bg-[#080D14]/80 border border-white/15 text-[#F4F7FA] font-mono text-[11px] font-medium backdrop-blur-sm">
          {{ project.category }}
        </span>
        <span
          v-if="project.is_featured"
          class="px-2 py-1 rounded-full bg-[#24C9CF]/15 border border-[#24C9CF]/40 text-[#24C9CF] font-mono text-[10px] font-semibold backdrop-blur-sm"
        >
          Featured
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

      <p class="text-sm text-slate-600 dark:text-[#A1ACBA] leading-relaxed line-clamp-2 mb-4">
        {{ project.summary }}
      </p>

      <!-- Compact Technology Stack Tags -->
      <div v-if="visibleSkills.length" class="flex flex-wrap gap-1.5 mb-5">
        <span
          v-for="skill in visibleSkills"
          :key="typeof skill === 'object' ? skill.id : skill"
          class="dc-tag"
        >
          {{ typeof skill === 'object' ? skill.name : skill }}
        </span>
        <span v-if="overflowCount > 0" class="dc-tag text-[#0E9AA7] dark:text-[#24C9CF]">
          +{{ overflowCount }}
        </span>
      </div>

      <!-- Footer Actions (aligned consistently across cards) -->
      <div class="mt-auto pt-4 border-t border-slate-200/80 dark:border-slate-700/30 flex items-center justify-between gap-3">
        <button
          type="button"
          @click="$emit('open-case-study', project)"
          class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#0E9AA7] dark:text-[#24C9CF] hover:text-[#0B1220] dark:hover:text-[#36D6B0] transition-colors cursor-pointer group/link"
        >
          <span>Case Study</span>
          <svg class="w-4 h-4 transition-transform duration-200 group-hover/link:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M5 12h14M13 6l6 6-6 6" />
          </svg>
        </button>

        <div class="flex items-center gap-1.5">
          <a
            v-if="project.github_url"
            :href="project.github_url"
            target="_blank"
            rel="noopener noreferrer"
            class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-500 dark:text-[#A1ACBA] hover:text-[#0B1220] dark:hover:text-[#F4F7FA] hover:bg-slate-100 dark:hover:bg-white/[0.06] transition-colors"
            :aria-label="`${project.title} source code on GitHub`"
            title="Source Code"
          >
            <TechIcons name="github" custom-class="w-4 h-4" />
          </a>
          <a
            v-if="project.live_demo_url"
            :href="project.live_demo_url"
            target="_blank"
            rel="noopener noreferrer"
            class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-500 dark:text-[#A1ACBA] hover:text-[#0E9AA7] dark:hover:text-[#24C9CF] hover:bg-slate-100 dark:hover:bg-white/[0.06] transition-colors"
            :aria-label="`${project.title} live demo`"
            title="Live Demo"
          >
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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

const props = defineProps({
  project: {
    type: Object,
    required: true,
  },
})

defineEmits(['open-case-study'])

const MAX_TAGS = 4

const skillsList = computed(() => (Array.isArray(props.project.skills) ? props.project.skills : []))
const visibleSkills = computed(() => skillsList.value.slice(0, MAX_TAGS))
const overflowCount = computed(() => Math.max(0, skillsList.value.length - MAX_TAGS))
</script>
