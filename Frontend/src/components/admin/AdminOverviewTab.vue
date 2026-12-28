<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h4 class="text-sm font-bold text-slate-900 dark:text-white font-mono">
          Administrative Analytics &amp; Overview
        </h4>
        <p class="text-xs text-slate-500 dark:text-slate-400">
          Real-time portfolio traffic, client accounts, project assignments, and unread inquiries.
        </p>
      </div>
      <button
        type="button"
        @click="fetchStats"
        class="px-3 py-1.5 rounded-lg text-xs font-mono text-cyan-600 dark:text-cyan-400 border border-cyan-500/30 hover:bg-cyan-500/10 transition-colors cursor-pointer"
      >
        Refresh
      </button>
    </div>

    <div v-if="loading" class="py-10 text-center text-xs text-slate-500 font-mono">
      Loading metrics...
    </div>

    <template v-else>
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <div
          v-for="card in kpiCards"
          :key="card.label"
          class="p-4 rounded-2xl bg-slate-50 dark:bg-white/[0.03] border border-slate-200 dark:border-white/10"
        >
          <p class="text-[11px] font-mono uppercase tracking-wider text-slate-500 dark:text-slate-400">
            {{ card.label }}
          </p>
          <p class="text-2xl font-extrabold mt-1.5" :class="card.color">
            {{ card.value }}
          </p>
          <p v-if="card.sub" class="text-[11px] text-slate-500 mt-1">{{ card.sub }}</p>
        </div>
      </div>

      <!-- Recent Visits -->
      <div class="rounded-2xl bg-slate-50 dark:bg-[#080d19] border border-slate-200 dark:border-white/10 overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-200 dark:border-white/10 flex items-center justify-between">
          <h5 class="text-xs font-mono font-bold text-slate-800 dark:text-slate-200">
            Recent Anonymized Visits
          </h5>
          <span class="text-[11px] font-mono text-slate-500">
            {{ (stats.recent_visits || []).length }} entries
          </span>
        </div>

        <div v-if="!(stats.recent_visits || []).length" class="p-6 text-center text-xs text-slate-500 font-mono">
          No visitor analytics recorded yet.
        </div>

        <div v-else class="divide-y divide-slate-200/70 dark:divide-white/5 max-h-64 overflow-y-auto">
          <div
            v-for="visit in stats.recent_visits"
            :key="visit.id"
            class="px-4 py-2.5 flex items-center justify-between gap-3 text-xs"
          >
            <span class="font-mono text-cyan-700 dark:text-cyan-400 truncate">{{ visit.page_url || '/' }}</span>
            <span class="text-[11px] font-mono text-slate-500 shrink-0">
              {{ formatTime(visit.created_at) }}
            </span>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { api } from '../../services/api'

const loading = ref(false)
const stats = ref({})

const fetchStats = async () => {
  loading.value = true
  try {
    const res = await api.getAnalytics()
    stats.value = res.data?.data || {}
  } catch {
    stats.value = {}
  } finally {
    loading.value = false
  }
}

const kpiCards = computed(() => [
  { label: 'Total Visits', value: stats.value.total_visits ?? 0, sub: `${stats.value.today_visits ?? 0} today`, color: 'text-cyan-600 dark:text-cyan-400' },
  { label: 'Unique Visitors', value: stats.value.unique_visitors ?? 0, sub: 'Hashed IP count', color: 'text-teal-600 dark:text-teal-400' },
  { label: 'Active Clients', value: stats.value.active_clients ?? 0, sub: `${stats.value.total_clients ?? 0} total accounts`, color: 'text-emerald-600 dark:text-emerald-400' },
  { label: 'Assigned Projects', value: stats.value.assigned_projects_count ?? 0, sub: `${stats.value.total_projects ?? 0} portfolio projects`, color: 'text-indigo-600 dark:text-indigo-400' },
  { label: 'Unread Inquiries', value: stats.value.unread_messages ?? 0, sub: `${stats.value.total_messages ?? 0} total messages`, color: 'text-amber-600 dark:text-amber-400' },
  { label: 'Articles', value: stats.value.published_articles ?? 0, sub: 'Published', color: 'text-cyan-600 dark:text-cyan-400' },
  { label: 'Testimonials', value: stats.value.published_testimonials ?? 0, sub: 'Published', color: 'text-emerald-600 dark:text-emerald-400' },
  { label: 'Security', value: 'RBAC', sub: 'Server-enforced', color: 'text-slate-900 dark:text-white' },
])

const formatTime = (ts) => {
  if (!ts) return ''
  return new Date(ts).toLocaleString()
}

onMounted(fetchStats)
</script>
