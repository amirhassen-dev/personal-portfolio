<template>
  <button
    type="button"
    @click="toggleLanguage"
    class="inline-flex shrink-0 h-8 w-[68px] rounded-full p-[3px] border text-[11px] font-mono font-semibold tracking-wide cursor-pointer select-none transition-colors duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#24C9CF] bg-slate-200/80 dark:bg-[#0D1420] border-slate-300/80 dark:border-slate-700/50 hover:border-slate-400/70 dark:hover:border-slate-600/70"
    :title="isAmharic ? 'Switch to English' : 'ወደ አማርኛ ቀይር'"
    :aria-label="isAmharic ? 'Switch to English' : 'ወደ አማርኛ ቀይር'"
  >
    <span class="relative grid grid-cols-2 w-full h-full">
      <!-- Sliding Active Pill -->
      <span
        aria-hidden="true"
        class="absolute inset-y-0 left-0 w-1/2 rounded-full transition-all duration-300 ease-[cubic-bezier(0.32,0.72,0,1)] pointer-events-none bg-white dark:bg-[#152234] border border-slate-200/80 dark:border-[#24C9CF]/40 shadow-sm dark:shadow-none"
        :class="isAmharic ? 'translate-x-full' : 'translate-x-0'"
      ></span>

      <!-- English -->
      <span
        class="relative z-10 flex items-center justify-center w-full h-full leading-none transition-colors duration-200"
        :class="!isAmharic ? 'text-[#0B1220] dark:text-[#24C9CF]' : 'text-slate-500 dark:text-[#728091]'"
      >
        EN
      </span>

      <!-- Amharic -->
      <span
        class="relative z-10 flex items-center justify-center w-full h-full leading-none transition-colors duration-200"
        :class="isAmharic ? 'text-[#0B1220] dark:text-[#24C9CF]' : 'text-slate-500 dark:text-[#728091]'"
      >
        አማ
      </span>
    </span>
  </button>
</template>

<script setup>
import { useI18n } from '../composables/useI18n'

const { isAmharic, toggleLanguage } = useI18n()
</script>
