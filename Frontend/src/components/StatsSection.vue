<template>
  <section v-if="displayStats.length > 0" class="py-8 sm:py-12 relative z-10">
    <div class="dc-container">
      <div
        class="grid gap-4 sm:gap-5"
        :class="gridColsClass"
      >
        <div
          v-for="(item, idx) in displayStats"
          :key="`${item.label}-${idx}`"
          v-reveal="idx * 55"
          class="dc-card p-5 sm:p-6 flex flex-col justify-center"
        >
          <span class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-[#0E9AA7] dark:text-[#36D6B0] tabular-nums">
            {{ item.value }}
          </span>
          <span class="text-xs sm:text-sm text-slate-600 dark:text-[#A1ACBA] mt-1 font-medium">
            {{ item.label }}
          </span>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  stats: {
    type: Array,
    default: () => [],
  },
  projectsCount: {
    type: Number,
    default: 0,
  },
  skillsCount: {
    type: Number,
    default: 0,
  },
  articlesCount: {
    type: Number,
    default: 0,
  },
  experiencesCount: {
    type: Number,
    default: 0,
  },
})

// Use only verified backend stats; when unavailable, fall back to factual live counts from loaded data
const displayStats = computed(() => {
  if (Array.isArray(props.stats) && props.stats.length > 0) {
    return props.stats.filter((s) => s && s.value && s.label)
  }

  const derived = []
  if (props.projectsCount > 0) derived.push({ value: String(props.projectsCount), label: 'Published Projects' })
  if (props.skillsCount > 0) derived.push({ value: String(props.skillsCount), label: 'Technologies Used' })
  if (props.articlesCount > 0) derived.push({ value: String(props.articlesCount), label: 'Engineering Articles' })
  if (props.experiencesCount > 0) derived.push({ value: String(props.experiencesCount), label: 'Career Milestones' })
  return derived
})

const gridColsClass = computed(() => {
  const len = displayStats.value.length
  if (len <= 2) return 'grid-cols-2'
  if (len === 3) return 'grid-cols-1 sm:grid-cols-3'
  return 'grid-cols-2 lg:grid-cols-4'
})
</script>
