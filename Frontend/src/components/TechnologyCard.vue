<template>
  <div
    class="group inline-flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-slate-50/90 dark:bg-white/[0.03] border border-slate-200/80 dark:border-slate-700/35 hover:border-[#0E9AA7]/50 dark:hover:border-[#24C9CF]/45 hover:bg-white dark:hover:bg-white/[0.05] transition-[transform,border-color,background-color] duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-0.5 max-w-full"
  >
    <span class="w-6 h-6 rounded-md bg-white dark:bg-[#0D1420] border border-slate-200 dark:border-slate-700/40 group-hover:border-[#0E9AA7]/40 dark:group-hover:border-[#24C9CF]/40 flex items-center justify-center shrink-0 text-[#0E9AA7] dark:text-[#24C9CF] group-hover:text-[#0D9488] dark:group-hover:text-[#36D6B0] transition-colors duration-200">
      <TechIcons :name="skill.name" custom-class="w-3.5 h-3.5" />
    </span>

    <span class="text-xs sm:text-sm font-medium text-[#0B1220] dark:text-[#F4F7FA] leading-snug">
      {{ skill.name }}
    </span>
  </div>
</template>

<script setup>
import TechIcons from './TechIcons.vue'

defineProps({
  skill: {
    type: Object,
    required: true,
  },
})
</script>
