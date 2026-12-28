<template>
  <div
    class="fixed bottom-5 right-5 sm:bottom-6 sm:right-6 z-50 flex flex-col space-y-3 pointer-events-none max-w-sm sm:max-w-md w-full px-4 sm:px-0"
    role="region"
    aria-label="Notifications"
  >
    <transition-group
      enter-active-class="transform ease-out duration-300 transition"
      enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-4 scale-95"
      enter-to-class="translate-y-0 opacity-100 sm:translate-x-0 scale-100"
      leave-active-class="transition ease-in duration-200"
      leave-from-class="opacity-100 scale-100"
      leave-to-class="opacity-0 scale-90"
      move-class="transition-all duration-300 ease-in-out"
    >
      <div
        v-for="toast in toasts"
        :key="toast.id"
        class="pointer-events-auto w-full glass-card rounded-xl p-4 shadow-2xl border backdrop-blur-xl flex items-start space-x-3 transition-all"
        :class="getToastBorderClass(toast.type)"
      >
        <!-- Icon -->
        <div class="flex-shrink-0 mt-0.5">
          <CheckCircle2
            v-if="toast.type === 'success'"
            class="w-5 h-5 text-emerald-600 dark:text-emerald-400"
          />
          <AlertCircle
            v-else-if="toast.type === 'error'"
            class="w-5 h-5 text-rose-600 dark:text-rose-400"
          />
          <AlertTriangle
            v-else-if="toast.type === 'warning'"
            class="w-5 h-5 text-amber-600 dark:text-amber-400"
          />
          <Info
            v-else
            class="w-5 h-5 text-cyan-600 dark:text-cyan-400"
          />
        </div>

        <!-- Content -->
        <div class="flex-1 min-w-0">
          <h4
            v-if="toast.title"
            class="text-xs sm:text-sm font-bold tracking-wide text-slate-900 dark:text-white"
          >
            {{ toast.title }}
          </h4>
          <p class="text-xs sm:text-sm mt-0.5 text-slate-600 dark:text-slate-300 break-words leading-relaxed">
            {{ toast.message }}
          </p>
        </div>

        <!-- Close Button -->
        <button
          type="button"
          @click="removeToast(toast.id)"
          class="flex-shrink-0 text-slate-400 hover:text-slate-700 dark:hover:text-white transition-colors p-1 rounded-lg hover:bg-slate-200/50 dark:hover:bg-white/10 cursor-pointer"
          aria-label="Close notification"
        >
          <X class="w-4 h-4" />
        </button>
      </div>
    </transition-group>
  </div>
</template>

<script setup>
import { CheckCircle2, AlertCircle, AlertTriangle, Info, X } from 'lucide-vue-next'
import { useToast } from '../composables/useToast'

const { toasts, removeToast } = useToast()

const getToastBorderClass = (type) => {
  switch (type) {
    case 'success':
      return 'border-emerald-500/40 bg-emerald-500/10 text-emerald-950 dark:text-emerald-100 shadow-emerald-500/10'
    case 'error':
      return 'border-rose-500/40 bg-rose-500/10 text-rose-950 dark:text-rose-100 shadow-rose-500/10'
    case 'warning':
      return 'border-amber-500/40 bg-amber-500/10 text-amber-950 dark:text-amber-100 shadow-amber-500/10'
    default:
      return 'border-cyan-500/40 bg-cyan-500/10 text-cyan-950 dark:text-cyan-100 shadow-cyan-500/10'
  }
}
</script>
