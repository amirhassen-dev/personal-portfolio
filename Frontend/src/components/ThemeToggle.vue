<template>
  <button
    type="button"
    role="switch"
    :aria-checked="isDark"
    :aria-label="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
    :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
    @click="toggleTheme"
    class="inline-flex shrink-0 rounded-full p-[3px] border cursor-pointer select-none transition-colors duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400/70"
    :class="[
      size === 'sm' ? 'h-7 w-[54px]' : 'h-8 w-[64px]',
      isDark
        ? 'bg-[#0D1420] border-slate-700/50 hover:border-slate-600/70'
        : 'bg-slate-200/80 border-slate-300/80 hover:border-slate-400/70'
    ]"
  >
    <span class="relative grid grid-cols-2 w-full h-full">
      <!-- Sliding Active Pill -->
      <span
        aria-hidden="true"
        class="absolute inset-y-0 left-0 w-1/2 rounded-full transition-all duration-300 ease-[cubic-bezier(0.32,0.72,0,1)] pointer-events-none"
        :class="[
          isDark
            ? 'translate-x-full bg-[#152234] border border-[#24C9CF]/40'
            : 'translate-x-0 bg-white border border-slate-200/80 shadow-sm'
        ]"
      ></span>

      <!-- Sun Option -->
      <span
        class="relative z-10 flex items-center justify-center w-full h-full rounded-full transition-colors duration-300"
        :class="!isDark ? 'text-amber-500' : 'text-slate-500 hover:text-slate-300'"
      >
        <svg
          :class="[
            size === 'sm' ? 'w-3 h-3' : 'w-3.5 h-3.5',
            'transition-transform duration-300',
            !isDark ? 'scale-100 rotate-0' : 'scale-90 -rotate-12'
          ]"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <circle cx="12" cy="12" r="4" :fill="!isDark ? 'currentColor' : 'none'" :fill-opacity="!isDark ? '0.2' : '0'" />
          <path d="M12 2v2" />
          <path d="M12 20v2" />
          <path d="m4.93 4.93 1.41 1.41" />
          <path d="m17.66 17.66 1.41 1.41" />
          <path d="M2 12h2" />
          <path d="M20 12h2" />
          <path d="m6.34 17.66-1.41 1.41" />
          <path d="m19.07 4.93-1.41 1.41" />
        </svg>
      </span>

      <!-- Moon Option -->
      <span
        class="relative z-10 flex items-center justify-center w-full h-full rounded-full transition-colors duration-300"
        :class="isDark ? 'text-[#24C9CF]' : 'text-slate-400 hover:text-slate-600'"
      >
        <svg
          :class="[
            size === 'sm' ? 'w-3 h-3' : 'w-3.5 h-3.5',
            'transition-transform duration-300',
            isDark ? 'scale-100 rotate-0' : 'scale-90 rotate-12'
          ]"
          viewBox="0 0 24 24"
          :fill="isDark ? 'currentColor' : 'none'"
          :fill-opacity="isDark ? '0.2' : '0'"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
        </svg>
      </span>
    </span>
  </button>
</template>

<script setup>
import { useTheme } from '../composables/useTheme'

defineProps({
  size: {
    type: String,
    default: 'md', // 'sm' or 'md'
  },
})

const { isDark, toggleTheme } = useTheme()
</script>
