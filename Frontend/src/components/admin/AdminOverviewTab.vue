<template>
  <div class="space-y-6">
    <!-- Welcome Banner + Quick Actions -->
    <div class="rounded-2xl border border-slate-200 dark:border-slate-700/40 bg-gradient-to-br from-[#0E9AA7]/[0.08] via-white to-[#36D6B0]/[0.06] dark:from-[#24C9CF]/[0.10] dark:via-[#0D1420] dark:to-[#36D6B0]/[0.06] p-5 sm:p-6">
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="space-y-1">
          <div class="inline-flex items-center gap-1.5 text-[11px] font-mono uppercase tracking-[0.14em] text-[#0E9AA7] dark:text-[#24C9CF]">
            <Activity class="w-3.5 h-3.5" />
            <span>Live Portfolio Overview</span>
          </div>
          <h4 class="font-display text-xl font-bold text-[#0B1220] dark:text-[#F4F7FA]">
            Welcome back{{ adminName ? `, ${adminName}` : '' }}
          </h4>
          <p class="text-xs sm:text-sm text-slate-600 dark:text-[#A1ACBA]">
            Monitor traffic, manage content, reply to client inquiries, and control access in one place.
          </p>
        </div>

        <button
          type="button"
          @click="fetchStats"
          :disabled="loading"
          class="inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl text-xs font-medium border border-slate-200 dark:border-slate-700/50 bg-white dark:bg-[#101A28] text-slate-700 dark:text-[#E5ECF2] hover:border-[#0E9AA7] dark:hover:border-[#24C9CF] hover:text-[#0E9AA7] dark:hover:text-[#24C9CF] transition-colors cursor-pointer disabled:opacity-60 self-start lg:self-auto"
        >
          <RefreshCw class="w-3.5 h-3.5" :class="loading ? 'animate-spin' : ''" />
          <span>{{ loading ? 'Refreshing...' : 'Refresh Stats' }}</span>
        </button>
      </div>

      <!-- Quick Actions -->
      <div class="mt-5 pt-4 border-t border-slate-200/80 dark:border-slate-700/35 flex flex-wrap gap-2">
        <button
          type="button"
          @click="$emit('quick-create', 'projects')"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-[#0B1220] dark:bg-[#24C9CF] text-white dark:text-[#061318] hover:opacity-90 transition-opacity cursor-pointer"
        >
          <Plus class="w-3.5 h-3.5" />
          <span>New Project</span>
        </button>
        <button
          type="button"
          @click="$emit('navigate-tab', 'messages')"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-medium bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/50 text-slate-700 dark:text-[#E5ECF2] hover:border-[#0E9AA7] dark:hover:border-[#24C9CF] transition-colors cursor-pointer"
        >
          <Inbox class="w-3.5 h-3.5 text-amber-500" />
          <span>Open Inbox</span>
          <span
            v-if="(stats.unread_messages ?? 0) > 0"
            class="px-1.5 py-0.5 rounded-full text-[10px] font-mono bg-rose-500 text-white leading-none"
          >
            {{ stats.unread_messages }}
          </span>
        </button>
        <button
          type="button"
          @click="$emit('quick-create', 'skills')"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-medium bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/50 text-slate-700 dark:text-[#E5ECF2] hover:border-[#0E9AA7] dark:hover:border-[#24C9CF] transition-colors cursor-pointer"
        >
          <Cpu class="w-3.5 h-3.5 text-[#0E9AA7] dark:text-[#24C9CF]" />
          <span>Add Skill</span>
        </button>
        <button
          type="button"
          @click="$emit('navigate-tab', 'clients')"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-medium bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/50 text-slate-700 dark:text-[#E5ECF2] hover:border-[#0E9AA7] dark:hover:border-[#24C9CF] transition-colors cursor-pointer"
        >
          <Users class="w-3.5 h-3.5 text-emerald-500" />
          <span>Manage Clients</span>
        </button>
        <button
          type="button"
          @click="$emit('navigate-tab', 'profile')"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-medium bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/50 text-slate-700 dark:text-[#E5ECF2] hover:border-[#0E9AA7] dark:hover:border-[#24C9CF] transition-colors cursor-pointer"
        >
          <Settings class="w-3.5 h-3.5 text-slate-500 dark:text-[#A1ACBA]" />
          <span>Site Settings</span>
        </button>
      </div>
    </div>

    <!-- Loading Skeleton -->
    <div v-if="loading && !hasLoaded" class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
      <div
        v-for="i in 8"
        :key="i"
        class="h-28 rounded-2xl bg-slate-100 dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/35 animate-pulse"
      ></div>
    </div>

    <template v-else>
      <!-- KPI Grid -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <button
          v-for="card in kpiCards"
          :key="card.label"
          type="button"
          @click="card.tab ? $emit('navigate-tab', card.tab) : null"
          class="group text-left p-4 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 hover:border-[#0E9AA7]/50 dark:hover:border-[#24C9CF]/40 transition-all"
          :class="card.tab ? 'cursor-pointer hover:-translate-y-0.5' : 'cursor-default'"
        >
          <div class="flex items-start justify-between gap-2">
            <p class="text-[11px] font-mono uppercase tracking-wider text-slate-500 dark:text-[#728091]">
              {{ card.label }}
            </p>
            <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0" :class="card.iconBg">
              <component :is="card.icon" class="w-4 h-4" :class="card.iconColor" />
            </div>
          </div>
          <p class="font-display text-2xl sm:text-[28px] font-extrabold tracking-tight mt-2" :class="card.valueColor">
            {{ card.value }}
          </p>
          <p v-if="card.sub" class="text-[11px] text-slate-500 dark:text-[#A1ACBA] mt-1">
            {{ card.sub }}
          </p>
        </button>
      </div>

      <!-- Recent Activity + System Snapshot -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <!-- Recent Visits -->
        <div class="lg:col-span-8 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 overflow-hidden">
          <div class="px-5 py-3.5 border-b border-slate-200 dark:border-slate-700/35 flex items-center justify-between">
            <div class="flex items-center gap-2">
              <Globe class="w-4 h-4 text-[#0E9AA7] dark:text-[#24C9CF]" />
              <h5 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-800 dark:text-[#E5ECF2]">
                Recent Anonymized Visits
              </h5>
            </div>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-slate-100 dark:bg-white/[0.06] text-slate-600 dark:text-[#A1ACBA]">
              {{ (stats.recent_visits || []).length }} entries
            </span>
          </div>

          <div v-if="!(stats.recent_visits || []).length" class="p-10 text-center">
            <Globe class="w-8 h-8 mx-auto text-slate-300 dark:text-slate-600 mb-2" />
            <p class="text-xs font-medium text-slate-600 dark:text-[#A1ACBA]">No visitor analytics recorded yet</p>
            <p class="text-[11px] text-slate-400 dark:text-[#728091] mt-0.5">Visits appear automatically as users browse your portfolio.</p>
          </div>

          <div v-else class="divide-y divide-slate-100 dark:divide-slate-700/30 max-h-72 overflow-y-auto">
            <div
              v-for="visit in stats.recent_visits"
              :key="visit.id"
              class="px-5 py-3 flex items-center justify-between gap-3 text-xs hover:bg-slate-50 dark:hover:bg-white/[0.02] transition-colors"
            >
              <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-1.5 h-1.5 rounded-full bg-[#36D6B0] shrink-0"></span>
                <span class="font-mono text-[#0E9AA7] dark:text-[#24C9CF] truncate">
                  {{ visit.page_url || '/' }}
                </span>
              </div>
              <span class="text-[11px] font-mono text-slate-500 dark:text-[#728091] shrink-0">
                {{ formatTime(visit.created_at) }}
              </span>
            </div>
          </div>
        </div>

        <!-- Workspace Status Card -->
        <div class="lg:col-span-4 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 p-5 flex flex-col gap-4">
          <div class="flex items-center gap-2">
            <ShieldCheck class="w-4 h-4 text-emerald-500" />
            <h5 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-800 dark:text-[#E5ECF2]">
              System Status
            </h5>
          </div>

          <div class="space-y-2.5 text-xs">
            <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 dark:bg-[#0D1420] border border-slate-200/80 dark:border-slate-700/30">
              <span class="text-slate-600 dark:text-[#A1ACBA]">Access Control</span>
              <span class="px-2 py-0.5 rounded-full font-mono text-[10px] bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30">
                RBAC Active
              </span>
            </div>
            <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 dark:bg-[#0D1420] border border-slate-200/80 dark:border-slate-700/30">
              <span class="text-slate-600 dark:text-[#A1ACBA]">Portfolio Projects</span>
              <span class="font-mono font-semibold text-slate-900 dark:text-[#F4F7FA]">
                {{ stats.total_projects ?? projectsCount }} live
              </span>
            </div>
            <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 dark:bg-[#0D1420] border border-slate-200/80 dark:border-slate-700/30">
              <span class="text-slate-600 dark:text-[#A1ACBA]">Tech Stack Skills</span>
              <span class="font-mono font-semibold text-slate-900 dark:text-[#F4F7FA]">
                {{ skillsCount }} listed
              </span>
            </div>
            <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 dark:bg-[#0D1420] border border-slate-200/80 dark:border-slate-700/30">
              <span class="text-slate-600 dark:text-[#A1ACBA]">Client Inquiries</span>
              <span class="font-mono font-semibold text-slate-900 dark:text-[#F4F7FA]">
                {{ stats.unread_messages ?? 0 }} unread / {{ stats.total_messages ?? 0 }}
              </span>
            </div>
          </div>

          <button
            type="button"
            @click="$emit('navigate-tab', 'security')"
            class="mt-auto w-full inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-medium border border-slate-200 dark:border-slate-700/50 text-slate-700 dark:text-[#E5ECF2] hover:border-[#0E9AA7] dark:hover:border-[#24C9CF] hover:text-[#0E9AA7] dark:hover:text-[#24C9CF] transition-colors cursor-pointer"
          >
            <KeyRound class="w-3.5 h-3.5" />
            <span>Update Password</span>
          </button>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import {
  Activity,
  Cpu,
  Eye,
  FileText,
  FolderKanban,
  Globe,
  Inbox,
  KeyRound,
  MessageSquareQuote,
  Plus,
  RefreshCw,
  Settings,
  ShieldCheck,
  Users,
} from 'lucide-vue-next'
import { api } from '../../services/api'

defineProps({
  adminName: {
    type: String,
    default: '',
  },
  projectsCount: {
    type: Number,
    default: 0,
  },
  skillsCount: {
    type: Number,
    default: 0,
  },
})

defineEmits(['navigate-tab', 'quick-create'])

const loading = ref(false)
const hasLoaded = ref(false)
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
    hasLoaded.value = true
  }
}

const kpiCards = computed(() => [
  {
    label: 'Total Visits',
    value: stats.value.total_visits ?? 0,
    sub: `${stats.value.today_visits ?? 0} today`,
    icon: Eye,
    iconBg: 'bg-cyan-500/10',
    iconColor: 'text-[#0E9AA7] dark:text-[#24C9CF]',
    valueColor: 'text-[#0B1220] dark:text-[#F4F7FA]',
  },
  {
    label: 'Unique Visitors',
    value: stats.value.unique_visitors ?? 0,
    sub: 'Privacy-preserving IP hash',
    icon: Globe,
    iconBg: 'bg-teal-500/10',
    iconColor: 'text-teal-600 dark:text-[#36D6B0]',
    valueColor: 'text-[#0B1220] dark:text-[#F4F7FA]',
  },
  {
    label: 'Active Clients',
    value: stats.value.active_clients ?? 0,
    sub: `${stats.value.total_clients ?? 0} total accounts`,
    icon: Users,
    iconBg: 'bg-emerald-500/10',
    iconColor: 'text-emerald-600 dark:text-emerald-400',
    valueColor: 'text-emerald-600 dark:text-emerald-400',
    tab: 'clients',
  },
  {
    label: 'Unread Inquiries',
    value: stats.value.unread_messages ?? 0,
    sub: `${stats.value.total_messages ?? 0} total messages`,
    icon: Inbox,
    iconBg: 'bg-amber-500/10',
    iconColor: 'text-amber-600 dark:text-amber-400',
    valueColor: (stats.value.unread_messages ?? 0) > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-[#0B1220] dark:text-[#F4F7FA]',
    tab: 'messages',
  },
  {
    label: 'Projects',
    value: stats.value.total_projects ?? 0,
    sub: `${stats.value.assigned_projects_count ?? 0} assigned to clients`,
    icon: FolderKanban,
    iconBg: 'bg-indigo-500/10',
    iconColor: 'text-indigo-600 dark:text-indigo-400',
    valueColor: 'text-[#0B1220] dark:text-[#F4F7FA]',
    tab: 'projects',
  },
  {
    label: 'Articles',
    value: stats.value.published_articles ?? 0,
    sub: 'Published',
    icon: FileText,
    iconBg: 'bg-sky-500/10',
    iconColor: 'text-sky-600 dark:text-sky-400',
    valueColor: 'text-[#0B1220] dark:text-[#F4F7FA]',
    tab: 'content',
  },
  {
    label: 'Testimonials',
    value: stats.value.published_testimonials ?? 0,
    sub: 'Published',
    icon: MessageSquareQuote,
    iconBg: 'bg-purple-500/10',
    iconColor: 'text-purple-600 dark:text-purple-400',
    valueColor: 'text-[#0B1220] dark:text-[#F4F7FA]',
    tab: 'content',
  },
  {
    label: 'Security',
    value: 'RBAC',
    sub: 'Server-enforced auth',
    icon: ShieldCheck,
    iconBg: 'bg-emerald-500/10',
    iconColor: 'text-emerald-600 dark:text-emerald-400',
    valueColor: 'text-[#0E9AA7] dark:text-[#24C9CF]',
    tab: 'security',
  },
])

const formatTime = (ts) => {
  if (!ts) return ''
  return new Date(ts).toLocaleString()
}

onMounted(fetchStats)
</script>
