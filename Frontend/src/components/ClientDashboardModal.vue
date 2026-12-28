<template>
  <div
    v-if="isOpen"
    class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/75 dark:bg-black/85 backdrop-blur-md flex items-center justify-center p-3 sm:p-5"
    @click.self="$emit('close')"
    role="dialog"
    aria-modal="true"
  >
    <div class="relative w-full max-w-5xl bg-white dark:bg-[#0B101E] border border-slate-200 dark:border-emerald-500/25 rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[92vh] text-slate-900 dark:text-white">
      <div class="h-1 w-full bg-gradient-to-r from-emerald-400 via-teal-400 to-cyan-400"></div>

      <!-- Header -->
      <div class="px-5 py-4 bg-slate-50 dark:bg-[#080C17] border-b border-slate-200 dark:border-white/10 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
          <div class="w-9 h-9 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="3" width="7" height="7" rx="1" />
              <rect x="14" y="3" width="7" height="7" rx="1" />
              <rect x="14" y="14" width="7" height="7" rx="1" />
              <rect x="3" y="14" width="7" height="7" rx="1" />
            </svg>
          </div>
          <div class="min-w-0">
            <div class="flex items-center gap-2">
              <h2 class="text-sm sm:text-base font-bold truncate">Client Workspace</h2>
              <span class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 shrink-0">
                Client
              </span>
            </div>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
              {{ clientInfo?.name || user?.name }} &middot; {{ clientInfo?.client_profile?.company_name || clientInfo?.email || user?.email }}
            </p>
          </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
          <button
            type="button"
            @click="handleLogout"
            class="px-3 py-1.5 rounded-full text-xs font-medium text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 border border-rose-200 dark:border-rose-500/20 cursor-pointer"
          >
            Sign Out
          </button>
          <button
            type="button"
            @click="$emit('close')"
            aria-label="Close client workspace"
            class="w-8 h-8 rounded-full bg-slate-200/70 dark:bg-white/5 hover:bg-slate-300 dark:hover:bg-white/10 text-slate-600 dark:text-slate-300 flex items-center justify-center cursor-pointer"
          >
            &times;
          </button>
        </div>
      </div>

      <!-- Tabs -->
      <div class="px-5 pt-2.5 bg-slate-50/70 dark:bg-[#080C17]/80 border-b border-slate-200 dark:border-white/10 flex items-center gap-1 overflow-x-auto">
        <button
          v-for="tab in tabs"
          :key="tab.id"
          type="button"
          @click="activeTab = tab.id; selectedProject = null; selectedInquiry = null"
          class="px-3.5 py-2 text-xs font-mono font-medium rounded-t-lg border-b-2 whitespace-nowrap cursor-pointer transition-colors"
          :class="activeTab === tab.id ? 'border-emerald-400 text-emerald-700 dark:text-emerald-300 bg-white/70 dark:bg-white/[0.04]' : 'border-transparent text-slate-500 hover:text-slate-900 dark:hover:text-white'"
        >
          {{ tab.label }}
        </button>
      </div>

      <!-- Body -->
      <div class="p-5 sm:p-6 overflow-y-auto flex-1 space-y-6">
        <div v-if="!isAuthenticated" class="py-12 text-center space-y-3">
          <p class="text-sm font-semibold">Authentication Required</p>
          <p class="text-xs text-slate-500">Please sign in to access your assigned projects.</p>
          <button type="button" @click="$emit('require-auth')" class="px-5 py-2 rounded-full bg-slate-900 dark:bg-cyan-400 text-white dark:text-[#041016] text-xs font-semibold cursor-pointer">
            Sign In
          </button>
        </div>

        <div v-else-if="loading" class="py-16 text-center text-xs text-slate-500 font-mono">
          Loading your workspace...
        </div>

        <!-- ASSIGNED PROJECTS TAB -->
        <template v-else-if="activeTab === 'projects'">
          <!-- Project Detail View -->
          <div v-if="selectedProject" class="space-y-5">
            <button
              type="button"
              @click="selectedProject = null"
              class="text-xs font-mono text-emerald-600 dark:text-emerald-400 hover:underline cursor-pointer"
            >
              &larr; Back to My Projects
            </button>

            <div class="p-5 rounded-2xl bg-slate-50 dark:bg-white/[0.03] border border-slate-200 dark:border-white/10 space-y-4">
              <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                <div>
                  <span class="text-[10px] font-mono uppercase tracking-wider text-cyan-600 dark:text-cyan-400">{{ selectedProject.category }}</span>
                  <h3 class="text-lg font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedProject.title }}</h3>
                  <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 max-w-2xl">{{ selectedProject.description || selectedProject.summary }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-mono border shrink-0 self-start" :class="deliveryBadge(selectedProject.delivery_status)">
                  {{ formatStatus(selectedProject.delivery_status) }}
                </span>
              </div>

              <div>
                <div class="flex items-center justify-between text-xs font-mono mb-1.5">
                  <span class="text-slate-500">Project Progress</span>
                  <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ selectedProject.progress_percentage }}%</span>
                </div>
                <div class="w-full h-2 rounded-full bg-slate-200 dark:bg-white/10 overflow-hidden">
                  <div class="h-full rounded-full bg-gradient-to-r from-cyan-400 to-emerald-400 transition-all duration-500" :style="{ width: `${selectedProject.progress_percentage}%` }"></div>
                </div>
              </div>

              <div class="flex flex-wrap gap-x-6 gap-y-1 text-xs text-slate-500 dark:text-slate-400">
                <span v-if="selectedProject.target_launch_date">Target launch: <strong class="text-slate-800 dark:text-slate-200">{{ selectedProject.target_launch_date }}</strong></span>
                <span>Access level: <strong class="text-slate-800 dark:text-slate-200 capitalize">{{ selectedProject.permissions?.access_level }}</strong></span>
                <a v-if="selectedProject.live_demo_url" :href="selectedProject.live_demo_url" target="_blank" rel="noopener noreferrer" class="text-cyan-600 dark:text-cyan-400 hover:underline">Open Live Preview &nearr;</a>
              </div>

              <div v-if="selectedProject.deliverables_summary" class="p-3.5 rounded-xl bg-white dark:bg-black/25 border border-slate-200/80 dark:border-white/5 text-xs text-slate-700 dark:text-slate-300">
                <span class="font-mono text-[10px] uppercase tracking-wider text-slate-500 block mb-1">Deliverables</span>
                {{ selectedProject.deliverables_summary }}
              </div>
            </div>

            <!-- Milestones -->
            <div class="space-y-2.5">
              <h4 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                Milestones ({{ (selectedProject.milestones || []).length }})
              </h4>
              <div v-if="!(selectedProject.milestones || []).length" class="text-xs text-slate-500 italic">No milestones defined yet.</div>
              <div
                v-for="m in selectedProject.milestones"
                :key="m.id"
                class="p-3.5 rounded-xl bg-slate-50 dark:bg-white/[0.03] border border-slate-200 dark:border-white/10 flex items-start justify-between gap-3"
              >
                <div>
                  <p class="text-xs font-bold text-slate-900 dark:text-white">{{ m.title }}</p>
                  <p v-if="m.description" class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">{{ m.description }}</p>
                  <p v-if="m.due_date" class="text-[10px] font-mono text-slate-500 mt-1">Due: {{ m.due_date }}</p>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono border shrink-0" :class="deliveryBadge(m.status)">
                  {{ formatStatus(m.status) }}
                </span>
              </div>
            </div>

            <!-- Documents -->
            <div class="space-y-2.5">
              <h4 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                Authorized Documents
              </h4>
              <div v-if="!selectedProject.permissions?.can_view_documents" class="p-3.5 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-700 dark:text-amber-300 text-xs">
                Document access is currently restricted for your account on this project.
              </div>
              <div v-else-if="!(selectedProject.documents || []).length" class="text-xs text-slate-500 italic">
                No documents have been shared for this project yet.
              </div>
              <div
                v-else
                v-for="doc in selectedProject.documents"
                :key="doc.id"
                class="p-3.5 rounded-xl bg-slate-50 dark:bg-white/[0.03] border border-slate-200 dark:border-white/10 flex items-center justify-between gap-3"
              >
                <div class="min-w-0">
                  <p class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ doc.title }}</p>
                  <p class="text-[11px] font-mono text-slate-500 truncate">{{ doc.original_name }} &middot; {{ formatBytes(doc.file_size) }}</p>
                </div>
                <button
                  type="button"
                  @click="downloadDoc(doc)"
                  class="px-3 py-1.5 rounded-lg bg-cyan-500/15 text-cyan-700 dark:text-cyan-300 border border-cyan-500/30 text-xs font-semibold shrink-0 cursor-pointer hover:bg-cyan-500/25"
                >
                  Download
                </button>
              </div>
            </div>

            <!-- Updates & Communication -->
            <div class="space-y-3">
              <h4 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                Updates &amp; Discussion
              </h4>
              <div class="space-y-2.5 max-h-64 overflow-y-auto pr-1">
                <div v-if="!(selectedProject.updates || []).length" class="text-xs text-slate-500 italic">No updates yet.</div>
                <div
                  v-for="upd in selectedProject.updates"
                  :key="upd.id"
                  class="p-3.5 rounded-2xl text-xs border max-w-[88%]"
                  :class="upd.sender_role === 'client' ? 'ml-auto bg-emerald-500/10 border-emerald-500/30' : 'bg-slate-100 dark:bg-[#131d33] border-cyan-500/25'"
                >
                  <div class="flex items-center justify-between gap-4 text-[10px] font-mono text-slate-500 mb-1">
                    <span class="font-bold" :class="upd.sender_role === 'client' ? 'text-emerald-600 dark:text-emerald-400' : 'text-cyan-600 dark:text-cyan-400'">
                      {{ upd.author_name }} ({{ upd.sender_role }})
                    </span>
                    <span>{{ formatDate(upd.created_at) }}</span>
                  </div>
                  <p class="leading-relaxed whitespace-pre-line text-slate-800 dark:text-slate-200">{{ upd.body }}</p>
                </div>
              </div>

              <form v-if="selectedProject.permissions?.can_comment" @submit.prevent="postUpdate" class="space-y-2 pt-2 border-t border-slate-200 dark:border-white/10">
                <textarea
                  v-model="newUpdateText"
                  rows="2"
                  required
                  placeholder="Write a message or question for the administrator..."
                  class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-[#070B14] border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500 resize-none"
                ></textarea>
                <div class="flex justify-end">
                  <button type="submit" :disabled="postingUpdate || !newUpdateText.trim()" class="px-4 py-2 rounded-xl bg-gradient-to-r from-cyan-400 to-emerald-400 text-[#041016] text-xs font-bold disabled:opacity-50 cursor-pointer">
                    {{ postingUpdate ? 'Sending...' : 'Send Update' }}
                  </button>
                </div>
              </form>
              <p v-else class="text-[11px] text-slate-500 italic">
                Read-only access — commenting is disabled for this project assignment.
              </p>
            </div>
          </div>

          <!-- Projects Overview Grid -->
          <div v-else class="space-y-5">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
              <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-white/[0.03] border border-slate-200 dark:border-white/10">
                <p class="text-[10px] font-mono uppercase text-slate-500">Assigned Projects</p>
                <p class="text-xl font-extrabold text-cyan-600 dark:text-cyan-400 mt-1">{{ summary.assigned_projects_count ?? 0 }}</p>
              </div>
              <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-white/[0.03] border border-slate-200 dark:border-white/10">
                <p class="text-[10px] font-mono uppercase text-slate-500">Active</p>
                <p class="text-xl font-extrabold text-amber-600 dark:text-amber-400 mt-1">{{ summary.active_projects_count ?? 0 }}</p>
              </div>
              <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-white/[0.03] border border-slate-200 dark:border-white/10">
                <p class="text-[10px] font-mono uppercase text-slate-500">Completed</p>
                <p class="text-xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1">{{ summary.completed_projects_count ?? 0 }}</p>
              </div>
              <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-white/[0.03] border border-slate-200 dark:border-white/10">
                <p class="text-[10px] font-mono uppercase text-slate-500">My Inquiries</p>
                <p class="text-xl font-extrabold text-slate-900 dark:text-white mt-1">{{ summary.inquiries_count ?? 0 }}</p>
              </div>
            </div>

            <div v-if="projects.length === 0" class="py-12 text-center rounded-2xl bg-slate-50 dark:bg-white/[0.02] border border-dashed border-slate-300 dark:border-white/10">
              <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">No projects assigned yet</p>
              <p class="text-xs text-slate-500 mt-1">Once the administrator assigns a project to your account, it will appear here.</p>
            </div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div
                v-for="proj in projects"
                :key="proj.id"
                @click="openProject(proj.id)"
                class="p-4 rounded-2xl bg-slate-50 dark:bg-white/[0.03] border border-slate-200 dark:border-white/10 hover:border-emerald-500/50 transition-all cursor-pointer space-y-3"
              >
                <div class="flex items-start justify-between gap-2">
                  <div>
                    <span class="text-[10px] font-mono uppercase text-cyan-600 dark:text-cyan-400">{{ proj.category }}</span>
                    <h4 class="text-sm font-bold text-slate-900 dark:text-white">{{ proj.title }}</h4>
                  </div>
                  <span class="px-2 py-0.5 rounded-full text-[10px] font-mono border shrink-0" :class="deliveryBadge(proj.delivery_status)">
                    {{ formatStatus(proj.delivery_status) }}
                  </span>
                </div>
                <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-2">{{ proj.summary }}</p>
                <div>
                  <div class="flex justify-between text-[11px] font-mono mb-1">
                    <span class="text-slate-500">Progress</span>
                    <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ proj.progress_percentage }}%</span>
                  </div>
                  <div class="h-1.5 w-full rounded-full bg-slate-200 dark:bg-white/10 overflow-hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-cyan-400 to-emerald-400" :style="{ width: `${proj.progress_percentage}%` }"></div>
                  </div>
                </div>
                <div class="flex items-center justify-between text-[11px] font-mono text-slate-500 pt-1">
                  <span>{{ proj.completed_milestones_count }}/{{ proj.milestones_count }} milestones</span>
                  <span>{{ proj.documents_count }} docs &middot; View &rarr;</span>
                </div>
              </div>
            </div>
          </div>
        </template>

        <!-- MY INQUIRIES TAB -->
        <template v-else-if="activeTab === 'inquiries'">
          <div v-if="selectedInquiry" class="space-y-4">
            <button type="button" @click="selectedInquiry = null" class="text-xs font-mono text-cyan-600 dark:text-cyan-400 hover:underline cursor-pointer">
              &larr; Back to My Inquiries
            </button>

            <div class="p-4 rounded-2xl bg-slate-50 dark:bg-white/[0.03] border border-slate-200 dark:border-white/10">
              <div class="flex items-center justify-between gap-2 mb-2">
                <h4 class="text-sm font-bold text-slate-900 dark:text-white">{{ selectedInquiry.project_type || 'Project Inquiry' }}</h4>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono border" :class="deliveryBadge(selectedInquiry.status)">
                  {{ formatStatus(selectedInquiry.status) }}
                </span>
              </div>
              <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed">{{ selectedInquiry.message }}</p>
            </div>

            <div class="space-y-2.5 max-h-64 overflow-y-auto pr-1">
              <div
                v-for="item in (selectedInquiry.conversations || [])"
                :key="item.id"
                class="flex flex-col"
                :class="item.sender_type === 'client' ? 'items-end' : (item.sender_type === 'system' ? 'items-center' : 'items-start')"
              >
                <div v-if="item.sender_type === 'system'" class="px-3 py-1 rounded-full bg-slate-200/70 dark:bg-white/5 text-[10px] font-mono text-slate-500">
                  {{ item.message }}
                </div>
                <div v-else class="max-w-[85%] p-3 rounded-2xl text-xs border" :class="item.sender_type === 'client' ? 'bg-emerald-500/10 border-emerald-500/30' : 'bg-slate-100 dark:bg-[#131d33] border-cyan-500/25'">
                  <div class="text-[10px] font-mono text-slate-500 mb-0.5">{{ item.sender_type === 'admin' ? 'Administrator' : 'You' }} &middot; {{ formatDate(item.created_at) }}</div>
                  <p class="whitespace-pre-line text-slate-800 dark:text-slate-200">{{ item.message }}</p>
                </div>
              </div>
            </div>

            <form @submit.prevent="sendInquiryReply" class="flex gap-2 pt-2 border-t border-slate-200 dark:border-white/10">
              <input v-model="inquiryReplyText" required placeholder="Reply to administrator..." class="flex-1 px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-[#070B14] border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
              <button type="submit" :disabled="sendingInquiryReply" class="px-4 py-2 rounded-xl bg-gradient-to-r from-cyan-400 to-emerald-400 text-[#041016] text-xs font-bold cursor-pointer">
                Send
              </button>
            </form>
          </div>

          <div v-else class="space-y-3">
            <div v-if="inquiries.length === 0" class="py-10 text-center text-xs text-slate-500 font-mono">
              No inquiries linked to your account yet.
            </div>
            <div
              v-for="inq in inquiries"
              :key="inq.id"
              @click="openInquiry(inq.id)"
              class="p-4 rounded-xl bg-slate-50 dark:bg-white/[0.03] border border-slate-200 dark:border-white/10 hover:border-cyan-500/40 cursor-pointer flex items-center justify-between gap-3"
            >
              <div class="min-w-0">
                <p class="text-xs font-bold text-slate-900 dark:text-white">{{ inq.project_type || 'Project Inquiry' }}</p>
                <p class="text-[11px] text-slate-500 truncate">{{ inq.message }}</p>
              </div>
              <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono border shrink-0" :class="deliveryBadge(inq.status)">
                {{ formatStatus(inq.status) }}
              </span>
            </div>
          </div>
        </template>

        <!-- ACCOUNT & SECURITY TAB -->
        <template v-else>
          <form @submit.prevent="handlePasswordUpdate" class="max-w-md p-5 rounded-2xl bg-slate-50 dark:bg-[#080d19] border border-slate-200 dark:border-white/10 space-y-4">
            <h4 class="text-sm font-bold text-slate-900 dark:text-white">Change Password</h4>
            <div v-if="pwNotice" class="p-2.5 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-700 dark:text-emerald-300 text-xs">{{ pwNotice }}</div>
            <div v-if="pwError" class="p-2.5 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-700 dark:text-rose-300 text-xs">{{ pwError }}</div>
            <div>
              <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Current password</label>
              <input v-model="pwForm.current_password" type="password" required class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">New password (min 8 chars)</label>
              <input v-model="pwForm.new_password" type="password" required minlength="8" class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
            </div>
            <div>
              <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Confirm new password</label>
              <input v-model="pwForm.new_password_confirmation" type="password" required minlength="8" class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
            </div>
            <button type="submit" :disabled="pwSaving" class="px-5 py-2 rounded-xl bg-slate-900 dark:bg-gradient-to-r dark:from-cyan-400 dark:to-emerald-400 text-white dark:text-[#041016] text-xs font-bold cursor-pointer">
              {{ pwSaving ? 'Updating...' : 'Update Password' }}
            </button>
          </form>
        </template>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, watch } from 'vue'
import { api } from '../services/api'
import { useAuth } from '../composables/useAuth'
import { useToast } from '../composables/useToast'

const props = defineProps({
  isOpen: Boolean,
})

const emit = defineEmits(['close', 'require-auth', 'signed-out'])

const { user, isAuthenticated, logout, changePassword } = useAuth()
const toast = useToast()

const tabs = [
  { id: 'projects', label: 'My Projects' },
  { id: 'inquiries', label: 'My Inquiries' },
  { id: 'security', label: 'Account & Security' },
]

const activeTab = ref('projects')
const loading = ref(false)
const clientInfo = ref(null)
const summary = ref({})
const projects = ref([])
const inquiries = ref([])
const selectedProject = ref(null)
const selectedInquiry = ref(null)
const newUpdateText = ref('')
const postingUpdate = ref(false)
const inquiryReplyText = ref('')
const sendingInquiryReply = ref(false)

const pwForm = reactive({ current_password: '', new_password: '', new_password_confirmation: '' })
const pwSaving = ref(false)
const pwNotice = ref('')
const pwError = ref('')

const loadDashboard = async () => {
  if (!isAuthenticated.value) return
  loading.value = true
  try {
    const res = await api.getClientDashboard()
    const data = res.data?.data || {}
    clientInfo.value = data.client || null
    summary.value = data.summary || {}
    projects.value = data.projects || []
    inquiries.value = data.inquiries || []
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not load client workspace.')
  } finally {
    loading.value = false
  }
}

watch(() => props.isOpen, (open) => {
  if (open && isAuthenticated.value) {
    selectedProject.value = null
    selectedInquiry.value = null
    loadDashboard()
  }
})

const openProject = async (id) => {
  try {
    const res = await api.getClientProject(id)
    selectedProject.value = res.data?.data
  } catch (err) {
    toast.error(err.response?.data?.message || 'Access denied or project not found.')
  }
}

const postUpdate = async () => {
  if (!selectedProject.value || !newUpdateText.value.trim()) return
  postingUpdate.value = true
  try {
    const res = await api.postClientProjectUpdate(selectedProject.value.id, newUpdateText.value.trim())
    selectedProject.value.updates.push(res.data.data)
    newUpdateText.value = ''
    toast.success('Message sent.')
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not post message.')
  } finally {
    postingUpdate.value = false
  }
}

const downloadDoc = async (doc) => {
  try {
    const res = await api.downloadClientDocument(doc.id)
    const url = URL.createObjectURL(res.data)
    const a = document.createElement('a')
    a.href = url
    a.download = doc.original_name || 'document'
    document.body.appendChild(a)
    a.click()
    a.remove()
    URL.revokeObjectURL(url)
  } catch (err) {
    toast.error(err.response?.data?.message || 'Document download restricted.')
  }
}

const openInquiry = async (id) => {
  try {
    const res = await api.getClientInquiry(id)
    selectedInquiry.value = res.data?.data
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not load inquiry.')
  }
}

const sendInquiryReply = async () => {
  if (!selectedInquiry.value || !inquiryReplyText.value.trim()) return
  sendingInquiryReply.value = true
  try {
    const res = await api.replyClientInquiry(selectedInquiry.value.id, { message: inquiryReplyText.value.trim() })
    selectedInquiry.value.conversations.push(res.data.data)
    inquiryReplyText.value = ''
    toast.success('Reply sent.')
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not send reply.')
  } finally {
    sendingInquiryReply.value = false
  }
}

const handlePasswordUpdate = async () => {
  pwNotice.value = ''
  pwError.value = ''
  pwSaving.value = true
  try {
    const res = await changePassword(pwForm)
    pwNotice.value = res.message || 'Password updated.'
    pwForm.current_password = ''
    pwForm.new_password = ''
    pwForm.new_password_confirmation = ''
  } catch (err) {
    const errs = err.response?.data?.errors
    pwError.value = errs ? Object.values(errs).flat()[0] : (err.response?.data?.message || 'Password update failed.')
  } finally {
    pwSaving.value = false
  }
}

const handleLogout = async () => {
  await logout()
  emit('signed-out')
  emit('close')
}

const formatStatus = (s) => (s || 'pending').replace(/_/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase())
const formatDate = (d) => (d ? new Date(d).toLocaleString() : '')
const formatBytes = (b) => (!b ? '0 B' : b < 1024 ? `${b} B` : b < 1048576 ? `${(b / 1024).toFixed(1)} KB` : `${(b / 1048576).toFixed(1)} MB`)

const deliveryBadge = (status) => {
  switch (status) {
    case 'completed':
      return 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border-emerald-500/30'
    case 'in_progress':
    case 'in_review':
      return 'bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 border-cyan-500/30'
    case 'on_hold':
    case 'cancelled':
      return 'bg-rose-500/10 text-rose-700 dark:text-rose-300 border-rose-500/30'
    default:
      return 'bg-amber-500/10 text-amber-700 dark:text-amber-300 border-amber-500/30'
  }
}
</script>
