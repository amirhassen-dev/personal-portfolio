<template>
  <article class="dc-card dc-card-interactive overflow-hidden flex flex-col h-full group">
    <!-- Featured Image (16:9 editorial aspect ratio) -->
    <button
      type="button"
      @click="$emit('open-article', article)"
      class="relative aspect-[16/9] w-full overflow-hidden bg-[#0D1420] text-left cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#24C9CF]"
      :aria-label="`Read article: ${displayTitle}`"
    >
      <OptimizedImage
        v-if="imageSrc"
        :src="imageSrc"
        :alt="displayTitle"
        :width="800"
        :height="450"
        sizes="(max-width: 768px) 100vw, (max-width: 1024px) 50vw, 33vw"
        fit="cover"
        position="center"
        custom-class="w-full h-full transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.03]"
      >
        <template #fallback>
          <div class="w-full h-full flex items-center justify-center bg-[#0D1420] text-[#728091]">
            <svg class="w-9 h-9 opacity-40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
              <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
            </svg>
          </div>
        </template>
      </OptimizedImage>
      <div v-else class="w-full h-full flex items-center justify-center bg-[#0D1420] text-[#728091]">
        <svg class="w-9 h-9 opacity-40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
          <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
        </svg>
      </div>
      <div class="absolute inset-0 bg-gradient-to-t from-[#080D14]/60 via-transparent to-transparent pointer-events-none"></div>

      <!-- Subtle Corner Arrow (inspired by Reference Image 3) -->
      <span
        aria-hidden="true"
        class="absolute bottom-3 right-3 w-8 h-8 rounded-full bg-[#080D14]/75 border border-white/15 text-[#F4F7FA] flex items-center justify-center backdrop-blur-sm transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"
      >
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="7" y1="17" x2="17" y2="7" />
          <polyline points="7 7 17 7 17 17" />
        </svg>
      </span>
    </button>

    <!-- Body -->
    <div class="p-5 sm:p-6 flex flex-col flex-1">
      <div v-if="primaryTag" class="mb-2.5 flex flex-wrap gap-1.5">
        <span class="font-mono text-[11px] font-medium text-[#0E9AA7] dark:text-[#24C9CF]">
          {{ primaryTag }}
        </span>
      </div>

      <h3 class="font-display text-base sm:text-[17px] font-bold text-[#0B1220] dark:text-[#F4F7FA] leading-snug mb-2">
        <button
          type="button"
          @click="$emit('open-article', article)"
          class="text-left hover:text-[#0E9AA7] dark:hover:text-[#24C9CF] transition-colors duration-[180ms] cursor-pointer"
        >
          {{ displayTitle }}
        </button>
      </h3>

      <p class="text-sm text-slate-600 dark:text-[#A1ACBA] leading-relaxed line-clamp-2 mb-5">
        {{ displaySummary }}
      </p>

      <!-- Single-line Metadata & Action -->
      <div class="mt-auto pt-4 border-t border-slate-200/80 dark:border-slate-700/30 flex items-center justify-between gap-2 text-xs">
        <span class="font-mono text-slate-500 dark:text-[#728091] truncate">
          <template v-if="publishedLabel">{{ publishedLabel }}</template>
          <template v-if="publishedLabel && article.read_time"> &middot; </template>
          <template v-if="article.read_time">{{ article.read_time }} {{ readTimeLabel }}</template>
        </span>

        <button
          type="button"
          @click="$emit('open-article', article)"
          class="inline-flex items-center gap-1 font-semibold text-[#0E9AA7] dark:text-[#24C9CF] hover:text-[#0B1220] dark:hover:text-[#36D6B0] transition-colors duration-[180ms] shrink-0 cursor-pointer group/read"
        >
          <span>Read Article</span>
          <span aria-hidden="true" class="transition-transform duration-[180ms] ease-[cubic-bezier(0.22,1,0.36,1)] group-hover/read:translate-x-0.5">&rarr;</span>
        </button>
      </div>
    </div>
  </article>
</template>

<script setup>
import { computed } from 'vue'
import OptimizedImage from './OptimizedImage.vue'

const props = defineProps({
  article: {
    type: Object,
    required: true,
  },
  isAmharic: {
    type: Boolean,
    default: false,
  },
  readTimeLabel: {
    type: String,
    default: 'min read',
  },
})

defineEmits(['open-article'])

const displayTitle = computed(() =>
  props.isAmharic && props.article.title_am ? props.article.title_am : props.article.title
)

const displaySummary = computed(() =>
  props.isAmharic && props.article.summary_am ? props.article.summary_am : props.article.summary
)

const imageSrc = computed(() => props.article.thumbnail_url || props.article.thumbnail || '')
const publishedLabel = computed(() => props.article.published_label || props.article.date || '')
const primaryTag = computed(() =>
  Array.isArray(props.article.tags) && props.article.tags.length > 0 ? props.article.tags[0] : ''
)
</script>
