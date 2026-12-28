<template>
  <div
    v-if="totalItems > 0"
    class="mt-10 pt-6 border-t border-slate-200/80 dark:border-slate-700/35 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
  >
    <!-- Results Summary -->
    <p class="text-xs font-mono text-slate-600 dark:text-[#A1ACBA] text-center sm:text-left">
      Showing
      <span class="font-semibold text-[#0B1220] dark:text-[#F4F7FA]">{{ startItem }}&ndash;{{ endItem }}</span>
      of
      <span class="font-semibold text-[#0B1220] dark:text-[#F4F7FA]">{{ totalItems }}</span>
      {{ itemLabel }}
      <span v-if="totalPages > 1" class="hidden sm:inline text-slate-400 dark:text-[#728091]">
        &middot; Page {{ currentPage }} of {{ totalPages }}
      </span>
    </p>

    <!-- Controls (only rendered when more than 1 page exists) -->
    <nav
      v-if="totalPages > 1"
      :aria-label="ariaLabel"
      class="flex items-center justify-center sm:justify-end gap-1.5"
    >
      <!-- Previous -->
      <button
        type="button"
        :disabled="currentPage <= 1"
        @click="$emit('update:page', currentPage - 1)"
        aria-label="Previous page"
        class="inline-flex items-center justify-center gap-1 min-w-[40px] h-10 sm:h-9 sm:min-w-[36px] px-3 rounded-lg text-xs font-medium border transition-colors duration-200 cursor-pointer disabled:opacity-35 disabled:cursor-not-allowed bg-white dark:bg-[#101A28] border-slate-200 dark:border-slate-700/45 text-slate-700 dark:text-[#A1ACBA] hover:border-[#0E9AA7] dark:hover:border-[#24C9CF]/50 hover:text-[#0B1220] dark:hover:text-[#F4F7FA]"
      >
        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="15 18 9 12 15 6" />
        </svg>
        <span class="hidden sm:inline">Prev</span>
      </button>

      <!-- Desktop / Tablet Numbered Pages -->
      <div class="hidden sm:flex items-center gap-1">
        <template v-for="(token, idx) in pageTokens" :key="`${token}-${idx}`">
          <span
            v-if="token === '...'"
            aria-hidden="true"
            class="w-8 h-9 flex items-center justify-center font-mono text-xs text-slate-400 dark:text-[#728091] select-none"
          >
            &hellip;
          </span>
          <button
            v-else
            type="button"
            @click="$emit('update:page', token)"
            :aria-current="token === currentPage ? 'page' : undefined"
            :aria-label="`Go to page ${token}`"
            class="min-w-[36px] h-9 px-2.5 rounded-lg font-mono text-xs font-medium border transition-colors duration-200 cursor-pointer"
            :class="
              token === currentPage
                ? 'bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/15 border-[#0E9AA7]/50 dark:border-[#24C9CF]/50 text-[#0E9AA7] dark:text-[#24C9CF] font-semibold'
                : 'bg-white dark:bg-[#101A28] border-slate-200 dark:border-slate-700/45 text-slate-600 dark:text-[#A1ACBA] hover:border-slate-300 dark:hover:border-slate-600 hover:text-[#0B1220] dark:hover:text-[#F4F7FA]'
            "
          >
            {{ token }}
          </button>
        </template>
      </div>

      <!-- Compact Mobile Page Indicator -->
      <span
        aria-live="polite"
        class="sm:hidden min-w-[78px] h-10 px-3 rounded-lg border border-slate-200 dark:border-slate-700/45 bg-white dark:bg-[#101A28] flex items-center justify-center font-mono text-xs font-semibold text-[#0B1220] dark:text-[#F4F7FA]"
      >
        {{ currentPage }} / {{ totalPages }}
      </span>

      <!-- Next -->
      <button
        type="button"
        :disabled="currentPage >= totalPages"
        @click="$emit('update:page', currentPage + 1)"
        aria-label="Next page"
        class="inline-flex items-center justify-center gap-1 min-w-[40px] h-10 sm:h-9 sm:min-w-[36px] px-3 rounded-lg text-xs font-medium border transition-colors duration-200 cursor-pointer disabled:opacity-35 disabled:cursor-not-allowed bg-white dark:bg-[#101A28] border-slate-200 dark:border-slate-700/45 text-slate-700 dark:text-[#A1ACBA] hover:border-[#0E9AA7] dark:hover:border-[#24C9CF]/50 hover:text-[#0B1220] dark:hover:text-[#F4F7FA]"
      >
        <span class="hidden sm:inline">Next</span>
        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="9 18 15 12 9 6" />
        </svg>
      </button>
    </nav>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  currentPage: {
    type: Number,
    required: true,
  },
  totalPages: {
    type: Number,
    required: true,
  },
  totalItems: {
    type: Number,
    required: true,
  },
  startItem: {
    type: Number,
    required: true,
  },
  endItem: {
    type: Number,
    required: true,
  },
  itemLabel: {
    type: String,
    default: 'items',
  },
  ariaLabel: {
    type: String,
    default: 'Pagination',
  },
})

defineEmits(['update:page'])

// Smart windowing keeps numbered page buttons compact (no horizontal overflow)
const pageTokens = computed(() => {
  const total = props.totalPages
  const current = props.currentPage

  if (total <= 7) {
    return Array.from({ length: total }, (_, i) => i + 1)
  }

  const tokens = [1]
  const start = Math.max(2, current - 1)
  const end = Math.min(total - 1, current + 1)

  if (start > 2) tokens.push('...')
  for (let p = start; p <= end; p++) tokens.push(p)
  if (end < total - 1) tokens.push('...')
  tokens.push(total)

  return tokens
})
</script>
