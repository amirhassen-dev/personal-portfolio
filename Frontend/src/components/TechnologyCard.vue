<template>
  <div class="group flex items-center gap-3.5 p-3.5 rounded-xl bg-slate-50/90 dark:bg-white/[0.025] border border-slate-200/80 dark:border-slate-700/35 hover:border-[#0E9AA7]/45 dark:hover:border-[#24C9CF]/40 transition-[transform,border-color,background-color] duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-0.5">
    <!-- Crisp Icon Container -->
    <div class="w-10 h-10 rounded-lg bg-white dark:bg-[#0D1420] border border-slate-200 dark:border-slate-700/40 group-hover:border-[#0E9AA7]/40 dark:group-hover:border-[#24C9CF]/40 flex items-center justify-center shrink-0 text-[#0E9AA7] dark:text-[#24C9CF] group-hover:text-[#0D9488] dark:group-hover:text-[#36D6B0] transition-colors duration-200">
      <TechIcons :name="skill.name" custom-class="w-5 h-5" />
    </div>

    <div class="min-w-0 flex-1">
      <h4 class="text-sm font-semibold text-[#0B1220] dark:text-[#F4F7FA] truncate">
        {{ skill.name }}
      </h4>
      <p class="font-mono text-[11px] uppercase tracking-wider text-slate-500 dark:text-[#728091] mt-0.5 truncate">
        {{ categoryLabel }}
        <span v-if="skill.experience_label" class="normal-case tracking-normal text-[#0E9AA7] dark:text-[#36D6B0]">
          &middot; {{ skill.experience_label }}
        </span>
      </p>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import TechIcons from './TechIcons.vue'

const props = defineProps({
  skill: {
    type: Object,
    required: true,
  },
})

const categoryLabels = {
  backend: 'Backend',
  frontend: 'Frontend',
  database: 'Database',
  tools: 'DevOps & Tools',
}

const categoryLabel = computed(() => {
  const key = (props.skill.category || '').toLowerCase()
  return categoryLabels[key] || props.skill.category || 'Engineering'
})
</script>
