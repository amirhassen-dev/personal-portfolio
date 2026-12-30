<template>
  <article class="dc-card dc-card-interactive p-6 sm:p-7 flex flex-col h-full">
    <!-- Refined Quote Glyph -->
    <div class="mb-4 text-[#0E9AA7]/60 dark:text-[#24C9CF]/60" aria-hidden="true">
      <svg class="w-7 h-7" viewBox="0 0 24 24" fill="currentColor">
        <path d="M9.983 3v7.391c0 5.704-3.731 9.57-8.983 10.609l-.995-2.151c2.432-.917 3.995-3.638 3.995-5.849h-4v-10h9.983zm14.017 0v7.391c0 5.704-3.748 9.571-9 10.609l-.996-2.151c2.433-.917 3.996-3.638 3.996-5.849h-3.983v-10h9.983z" />
      </svg>
    </div>

    <!-- Quote -->
    <blockquote class="text-sm sm:text-[15px] text-slate-700 dark:text-[#E5ECF2] leading-[1.7] flex-1">
      &ldquo;{{ displayQuote }}&rdquo;
    </blockquote>

    <!-- Author Attribution -->
    <footer class="mt-6 pt-5 border-t border-slate-200/80 dark:border-slate-700/30 flex items-center gap-3.5">
      <OptimizedImage
        v-if="avatarSrc"
        :src="avatarSrc"
        :alt="item.name"
        :width="80"
        :height="80"
        :widths="[80, 160, 240]"
        sizes="40px"
        fit="cover"
        position="top"
        custom-class="w-10 h-10 rounded-full border border-slate-200 dark:border-slate-700/50 shrink-0"
      >
        <template #fallback>
          <div
            class="w-10 h-10 rounded-full bg-[#24C9CF]/10 border border-[#24C9CF]/30 text-[#0E9AA7] dark:text-[#24C9CF] flex items-center justify-center font-display text-xs font-bold shrink-0"
            aria-hidden="true"
          >
            {{ initials }}
          </div>
        </template>
      </OptimizedImage>
      <div
        v-else
        class="w-10 h-10 rounded-full bg-[#24C9CF]/10 border border-[#24C9CF]/30 text-[#0E9AA7] dark:text-[#24C9CF] flex items-center justify-center font-display text-xs font-bold shrink-0"
        aria-hidden="true"
      >
        {{ initials }}
      </div>

      <div class="min-w-0">
        <p class="text-sm font-semibold text-[#0B1220] dark:text-[#F4F7FA] truncate">
          {{ item.name }}
        </p>
        <p class="text-xs text-slate-500 dark:text-[#A1ACBA] leading-snug">
          <span class="italic">{{ displayRole }}</span>
          <span v-if="item.company && !displayRole.includes(item.company)"> &middot; {{ item.company }}</span>
        </p>
      </div>
    </footer>
  </article>
</template>

<script setup>
import { computed } from 'vue'
import OptimizedImage from './OptimizedImage.vue'

const props = defineProps({
  item: {
    type: Object,
    required: true,
  },
  isAmharic: {
    type: Boolean,
    default: false,
  },
})

const displayQuote = computed(() =>
  props.isAmharic && props.item.quote_am ? props.item.quote_am : props.item.quote
)

const displayRole = computed(() =>
  props.isAmharic && props.item.role_am ? props.item.role_am : (props.item.role || '')
)

const avatarSrc = computed(() => props.item.avatar_url || props.item.avatar || '')

const initials = computed(() => {
  const cleaned = (props.item.name || 'C').replace(/[[\]()/\\]+/g, ' ').trim()
  const parts = cleaned.split(/\s+/).filter(Boolean)
  if (parts.length === 0) return 'TM'
  return parts
    .slice(0, 2)
    .map((n) => n[0].toUpperCase())
    .join('')
})
</script>
