<template>
  <article class="dc-card dc-card-interactive p-6 sm:p-7 flex flex-col h-full">
    <!-- Optional Verified Rating -->
    <div v-if="validRating > 0" class="flex items-center gap-0.5 text-amber-500 dark:text-amber-400 mb-4" :aria-label="`${validRating} out of 5 stars`">
      <svg
        v-for="n in validRating"
        :key="n"
        class="w-3.5 h-3.5 fill-current"
        viewBox="0 0 20 20"
        aria-hidden="true"
      >
        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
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
        <p class="text-xs text-slate-500 dark:text-[#A1ACBA] truncate">
          {{ displayRole }}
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

const validRating = computed(() => {
  const r = Number(props.item.rating)
  return Number.isInteger(r) && r >= 1 && r <= 5 ? r : 0
})

const initials = computed(() =>
  (props.item.name || 'C')
    .split(' ')
    .filter(Boolean)
    .slice(0, 2)
    .map((n) => n[0].toUpperCase())
    .join('')
)
</script>
