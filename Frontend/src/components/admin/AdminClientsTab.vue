<template>
  <div class="space-y-5">
    <!-- Sub-view Switch & Primary Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="inline-flex items-center p-1 rounded-xl bg-slate-100 dark:bg-[#0D1420] border border-slate-200 dark:border-slate-700/40 self-start">
        <button
          type="button"
          @click="subTab = 'clients'"
          class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-medium transition-colors cursor-pointer"
          :class="subTab === 'clients' ? 'bg-white dark:bg-[#152234] text-[#0B1220] dark:text-[#F4F7FA] shadow-sm font-semibold' : 'text-slate-600 dark:text-[#A1ACBA] hover:text-[#0B1220] dark:hover:text-[#F4F7FA]'"
        >
          <Users class="w-3.5 h-3.5" />
          <span>Client Accounts ({{ clients.length }})</span>
        </button>
        <button
          type="button"
          @click="subTab = 'roles'; fetchRoles()"
          class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-medium transition-colors cursor-pointer"
          :class="subTab === 'roles' ? 'bg-white dark:bg-[#152234] text-[#0B1220] dark:text-[#F4F7FA] shadow-sm font-semibold' : 'text-slate-600 dark:text-[#A1ACBA] hover:text-[#0B1220] dark:hover:text-[#F4F7FA]'"
        >
          <ShieldCheck class="w-3.5 h-3.5" />
          <span>Roles &amp; Permissions</span>
        </button>
      </div>

      <button
        v-if="subTab === 'clients'"
        type="button"
        @click="openClientForm(null)"
        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-[#0B1220] dark:bg-[#24C9CF] text-white dark:text-[#061318] text-xs font-semibold hover:opacity-90 transition-opacity cursor-pointer"
      >
        <UserPlus v-if="!showClientForm" class="w-3.5 h-3.5" />
        <X v-else class="w-3.5 h-3.5" />
        <span>{{ showClientForm ? 'Close Form' : 'New Client Account' }}</span>
      </button>
    </div>

    <!-- CLIENTS MANAGEMENT -->
    <div v-if="subTab === 'clients'" class="space-y-4">
      <!-- Search & Filter -->
      <div class="flex flex-col sm:flex-row gap-2.5">
        <div class="relative flex-1">
          <Search class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
          <input
            v-model="clientSearch"
            type="text"
            placeholder="Search clients by name, email, or company..."
            class="dc-input pl-9 py-2 text-xs"
          />
        </div>
        <div class="flex items-center gap-1.5">
          <button
            v-for="f in clientFilters"
            :key="f.id"
            type="button"
            @click="clientStatusFilter = f.id"
            class="px-3 py-2 rounded-xl text-xs font-medium border transition-colors cursor-pointer"
            :class="clientStatusFilter === f.id ? 'bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/15 text-[#0E9AA7] dark:text-[#24C9CF] border-[#0E9AA7]/35 dark:border-[#24C9CF]/40' : 'bg-white dark:bg-[#101A28] text-slate-600 dark:text-[#A1ACBA] border-slate-200 dark:border-slate-700/40'"
          >
            {{ f.label }}
          </button>
        </div>
      </div>

      <!-- Create / Edit Form -->
      <form
        v-if="showClientForm"
        @submit.prevent="handleSaveClient"
        class="p-5 rounded-2xl bg-slate-50 dark:bg-[#0D1420] border border-[#0E9AA7]/35 dark:border-[#24C9CF]/35 space-y-4"
      >
        <div class="flex flex-wrap items-center justify-between gap-2">
          <h5 class="text-xs font-mono font-bold uppercase tracking-wider text-[#0E9AA7] dark:text-[#24C9CF]">
            {{ editingClientId ? 'Edit Client Account' : 'Create Client Account' }}
          </h5>
          <span class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30">
            Role locked to: client
          </span>
        </div>

        <div v-if="clientError" class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-600 dark:text-rose-300 text-xs">
          {{ clientError }}
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Full Name *</label>
            <input v-model="clientForm.name" required class="dc-input py-2 text-xs" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Email Address *</label>
            <input v-model="clientForm.email" type="email" required class="dc-input py-2 text-xs" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">
              Password {{ editingClientId ? '(leave blank to keep current)' : '*' }}
            </label>
            <input v-model="clientForm.password" type="password" :required="!editingClientId" minlength="8" placeholder="Min 8 characters" class="dc-input py-2 text-xs" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Company</label>
            <input v-model="clientForm.company_name" class="dc-input py-2 text-xs" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Job Title</label>
            <input v-model="clientForm.job_title" class="dc-input py-2 text-xs" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Phone</label>
            <input v-model="clientForm.phone" class="dc-input py-2 text-xs" />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 items-center">
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Internal Notes (Admin only)</label>
            <input v-model="clientForm.internal_notes" class="dc-input py-2 text-xs" />
          </div>
          <label class="flex items-center gap-2 text-xs text-slate-700 dark:text-[#E5ECF2] pt-4 cursor-pointer">
            <input v-model="clientForm.is_active" type="checkbox" class="rounded accent-[#36D6B0]" />
            <span>Account active (unchecking suspends &amp; revokes sessions)</span>
          </label>
        </div>

        <div class="flex items-center justify-end gap-2">
          <button type="button" @click="showClientForm = false" class="dc-btn-secondary py-2 px-4 text-xs">Cancel</button>
          <button type="submit" :disabled="savingClient" class="dc-btn-primary py-2 px-5 text-xs disabled:opacity-50">
            {{ savingClient ? 'Saving...' : (editingClientId ? 'Update Client' : 'Create Client') }}
          </button>
        </div>
      </form>

      <!-- Loading / Empty -->
      <div v-if="loadingClients" class="py-10 text-center text-xs text-slate-500 font-mono">Loading client accounts...</div>
      <div v-else-if="filteredClients.length === 0" class="py-12 text-center rounded-2xl bg-white dark:bg-[#101A28] border border-dashed border-slate-300 dark:border-slate-700/50">
        <Users class="w-8 h-8 mx-auto text-slate-300 dark:text-slate-600 mb-2" />
        <p class="text-xs font-medium text-slate-600 dark:text-[#A1ACBA]">
          {{ clients.length === 0 ? 'No client accounts yet. Click "New Client Account" to add one.' : 'No clients match your search.' }}
        </p>
      </div>

      <!-- Clients Cards -->
      <div v-else class="space-y-3.5">
        <div
          v-for="client in filteredClients"
          :key="client.id"
          class="p-4 sm:p-5 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 space-y-4"
        >
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-10 h-10 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-emerald-300 flex items-center justify-center font-display text-xs font-bold shrink-0">
                {{ getInitials(client.name) }}
              </div>
              <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                  <span class="text-sm font-bold text-[#0B1220] dark:text-[#F4F7FA]">{{ client.name }}</span>
                  <span class="text-xs font-mono text-[#0E9AA7] dark:text-[#24C9CF]">{{ client.email }}</span>
                  <span
                    class="px-2 py-0.5 rounded-full text-[10px] font-mono border"
                    :class="client.is_active ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border-emerald-500/30' : 'bg-rose-500/10 text-rose-700 dark:text-rose-300 border-rose-500/30'"
                  >
                    {{ client.is_active ? 'Active' : 'Suspended' }}
                  </span>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-[#728091] mt-0.5">
                  <span v-if="client.client_profile?.company_name">{{ client.client_profile.company_name }}</span>
                  <span v-if="client.client_profile?.job_title"> &middot; {{ client.client_profile.job_title }}</span>
                  <span v-if="client.last_login_at"> &middot; Last login: {{ formatDate(client.last_login_at) }}</span>
                </p>
              </div>
            </div>

            <div class="flex items-center gap-2 shrink-0 self-end sm:self-center">
              <button
                type="button"
                @click="toggleActive(client)"
                class="px-2.5 py-1.5 rounded-lg text-xs font-medium border border-slate-200 dark:border-slate-700/50 text-slate-700 dark:text-[#E5ECF2] hover:bg-slate-100 dark:hover:bg-white/[0.06] cursor-pointer transition-colors"
              >
                {{ client.is_active ? 'Suspend' : 'Activate' }}
              </button>
              <button
                type="button"
                @click="openClientForm(client)"
                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-medium bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/10 text-[#0E9AA7] dark:text-[#24C9CF] hover:bg-[#0E9AA7]/20 dark:hover:bg-[#24C9CF]/20 cursor-pointer transition-colors"
              >
                <Pencil class="w-3 h-3" />
                <span>Edit</span>
              </button>
              <button
                type="button"
                @click="deleteClient(client)"
                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-medium bg-rose-500/10 text-rose-600 dark:text-rose-400 hover:bg-rose-500/20 cursor-pointer transition-colors"
              >
                <Trash2 class="w-3 h-3" />
                <span>Delete</span>
              </button>
            </div>
          </div>

          <!-- Assigned Projects & Permissions -->
          <div class="pt-3 border-t border-slate-200/80 dark:border-slate-700/35 space-y-2.5">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <span class="text-[11px] font-mono uppercase tracking-wider text-slate-500 dark:text-[#728091]">
                Assigned Projects ({{ (client.assigned_projects || []).length }})
              </span>

              <div class="flex items-center gap-1.5">
                <select
                  v-model="assignSelections[client.id]"
                  class="px-2.5 py-1.5 rounded-lg bg-slate-50 dark:bg-[#0D1420] border border-slate-200 dark:border-slate-700/50 text-xs text-slate-800 dark:text-[#E5ECF2]"
                >
                  <option value="">Assign project...</option>
                  <option v-for="proj in availableProjectsFor(client)" :key="proj.id" :value="proj.id">
                    {{ proj.title }}
                  </option>
                </select>
                <button
                  type="button"
                  :disabled="!assignSelections[client.id]"
                  @click="handleAssignProject(client)"
                  class="px-3 py-1.5 rounded-lg bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 text-xs font-semibold disabled:opacity-40 cursor-pointer hover:bg-emerald-500/25 transition-colors"
                >
                  Assign
                </button>
              </div>
            </div>

            <div v-if="(client.assigned_projects || []).length === 0" class="text-[11px] text-slate-500 dark:text-[#728091] italic">
              No projects assigned &mdash; client cannot view any private project data.
            </div>

            <div
              v-for="ap in client.assigned_projects"
              :key="ap.id"
              class="flex flex-wrap items-center justify-between gap-2 px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-[#0D1420] border border-slate-200/80 dark:border-slate-700/35 text-xs"
            >
              <div class="min-w-0">
                <span class="font-semibold text-[#0B1220] dark:text-[#F4F7FA]">{{ ap.title }}</span>
                <span class="ml-2 text-[10px] font-mono text-slate-500 dark:text-[#728091]">{{ ap.progress_percentage }}% &middot; {{ ap.delivery_status }}</span>
              </div>

              <div class="flex flex-wrap items-center gap-3 text-[11px]">
                <select
                  :value="ap.access_level"
                  @change="updatePerm(client.id, ap.id, { access_level: $event.target.value })"
                  class="px-2 py-1 rounded-lg bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/50 text-[11px] text-slate-700 dark:text-[#E5ECF2]"
                >
                  <option value="viewer">Viewer</option>
                  <option value="collaborator">Collaborator</option>
                </select>
                <label class="flex items-center gap-1 cursor-pointer text-slate-600 dark:text-[#A1ACBA]">
                  <input type="checkbox" :checked="ap.can_view_documents" @change="updatePerm(client.id, ap.id, { can_view_documents: $event.target.checked })" class="accent-[#24C9CF]" />
                  <span>Docs</span>
                </label>
                <label class="flex items-center gap-1 cursor-pointer text-slate-600 dark:text-[#A1ACBA]">
                  <input type="checkbox" :checked="ap.can_comment" @change="updatePerm(client.id, ap.id, { can_comment: $event.target.checked })" class="accent-[#36D6B0]" />
                  <span>Comment</span>
                </label>
                <button type="button" @click="unassign(client.id, ap.id)" class="text-rose-500 hover:text-rose-400 font-medium cursor-pointer">
                  Remove
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ROLES & PERMISSIONS MATRIX -->
    <div v-else class="space-y-4">
      <div v-if="loadingRoles" class="py-10 text-center text-xs text-slate-500 font-mono">Loading roles &amp; permissions...</div>
      <div
        v-else
        v-for="roleItem in rolesList"
        :key="roleItem.id"
        class="p-5 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 space-y-4"
      >
        <div class="flex flex-wrap items-center justify-between gap-3">
          <div>
            <h5 class="text-sm font-bold text-[#0B1220] dark:text-[#F4F7FA] flex items-center gap-2">
              <span>{{ roleItem.display_name }}</span>
              <span class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/10 text-[#0E9AA7] dark:text-[#24C9CF] border border-[#0E9AA7]/30 dark:border-[#24C9CF]/30">
                {{ roleItem.name }}
              </span>
            </h5>
            <p class="text-xs text-slate-500 dark:text-[#A1ACBA] mt-0.5">{{ roleItem.description }} ({{ roleItem.users_count }} users)</p>
          </div>
          <button
            type="button"
            @click="saveRolePermissions(roleItem)"
            class="dc-btn-primary py-2 px-4 text-xs"
          >
            Save Permissions
          </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
          <label
            v-for="perm in allPermissions"
            :key="perm.id"
            class="flex items-start gap-2.5 p-3 rounded-xl border text-xs transition-colors"
            :class="
              isPermDisabled(roleItem, perm)
                ? 'opacity-45 cursor-not-allowed bg-slate-50 dark:bg-[#0D1420]/50 border-slate-200 dark:border-slate-700/25'
                : 'cursor-pointer bg-slate-50 dark:bg-[#0D1420] border-slate-200 dark:border-slate-700/35 hover:border-[#0E9AA7]/45 dark:hover:border-[#24C9CF]/40'
            "
          >
            <input
              type="checkbox"
              :disabled="isPermDisabled(roleItem, perm)"
              :checked="(roleSelections[roleItem.id] || []).includes(perm.id)"
              @change="toggleRolePerm(roleItem.id, perm.id, $event.target.checked)"
              class="mt-0.5 accent-[#24C9CF]"
            />
            <span class="min-w-0">
              <span class="font-semibold text-slate-800 dark:text-[#E5ECF2] block">{{ perm.display_name }}</span>
              <span class="text-[10px] font-mono text-slate-500 dark:text-[#728091] block">{{ perm.name }}</span>
            </span>
          </label>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { Pencil, Search, ShieldCheck, Trash2, UserPlus, Users, X } from 'lucide-vue-next'
import { api } from '../../services/api'
import { useToast } from '../../composables/useToast'

const props = defineProps({
  projects: {
    type: Array,
    default: () => [],
  },
})

const emit = defineEmits(['clients-updated'])
const toast = useToast()

const subTab = ref('clients')
const clientSearch = ref('')
const clientStatusFilter = ref('all')
const clientFilters = [
  { id: 'all', label: 'All' },
  { id: 'active', label: 'Active' },
  { id: 'suspended', label: 'Suspended' },
]

const clients = ref([])
const loadingClients = ref(false)
const showClientForm = ref(false)
const editingClientId = ref(null)
const savingClient = ref(false)
const clientError = ref('')
const assignSelections = reactive({})

const clientForm = reactive({
  name: '',
  email: '',
  password: '',
  company_name: '',
  job_title: '',
  phone: '',
  internal_notes: '',
  is_active: true,
})

const rolesList = ref([])
const allPermissions = ref([])
const loadingRoles = ref(false)
const roleSelections = reactive({})

const filteredClients = computed(() => {
  const q = clientSearch.value.trim().toLowerCase()
  return clients.value.filter((c) => {
    if (clientStatusFilter.value === 'active' && !c.is_active) return false
    if (clientStatusFilter.value === 'suspended' && c.is_active) return false
    if (!q) return true
    return (
      c.name?.toLowerCase().includes(q) ||
      c.email?.toLowerCase().includes(q) ||
      c.client_profile?.company_name?.toLowerCase().includes(q)
    )
  })
})

const getInitials = (name) => {
  const parts = (name || 'C').trim().split(/\s+/).filter(Boolean)
  return parts.length ? parts.slice(0, 2).map((p) => p[0].toUpperCase()).join('') : 'CL'
}

const fetchClients = async () => {
  loadingClients.value = true
  try {
    const res = await api.getClients()
    clients.value = res.data?.data || []
    emit('clients-updated', clients.value)
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to load clients.')
  } finally {
    loadingClients.value = false
  }
}

const openClientForm = (client = null) => {
  clientError.value = ''
  if (client) {
    editingClientId.value = client.id
    clientForm.name = client.name || ''
    clientForm.email = client.email || ''
    clientForm.password = ''
    clientForm.company_name = client.client_profile?.company_name || ''
    clientForm.job_title = client.client_profile?.job_title || ''
    clientForm.phone = client.client_profile?.phone || ''
    clientForm.internal_notes = client.client_profile?.internal_notes || ''
    clientForm.is_active = !!client.is_active
    showClientForm.value = true
  } else {
    editingClientId.value = null
    clientForm.name = ''
    clientForm.email = ''
    clientForm.password = ''
    clientForm.company_name = ''
    clientForm.job_title = ''
    clientForm.phone = ''
    clientForm.internal_notes = ''
    clientForm.is_active = true
    showClientForm.value = !showClientForm.value
  }
}

const handleSaveClient = async () => {
  savingClient.value = true
  clientError.value = ''
  try {
    const payload = { ...clientForm }
    if (editingClientId.value && !payload.password) {
      delete payload.password
    }
    if (editingClientId.value) {
      await api.updateClient(editingClientId.value, payload)
      toast.success('Client account updated.')
    } else {
      await api.createClient(payload)
      toast.success('Client account created.')
    }
    showClientForm.value = false
    await fetchClients()
  } catch (err) {
    const errs = err.response?.data?.errors
    clientError.value = errs
      ? Object.values(errs).flat()[0]
      : (err.response?.data?.message || 'Could not save client account.')
  } finally {
    savingClient.value = false
  }
}

const toggleActive = async (client) => {
  try {
    await api.updateClient(client.id, { is_active: !client.is_active })
    toast.success(client.is_active ? 'Account suspended and sessions revoked.' : 'Account activated.')
    await fetchClients()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Action failed.')
  }
}

const deleteClient = async (client) => {
  if (!confirm(`Delete client account for ${client.email}? All sessions and assignments will be revoked.`)) return
  try {
    await api.deleteClient(client.id)
    toast.success('Client account deleted.')
    await fetchClients()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Delete failed.')
  }
}

const availableProjectsFor = (client) => {
  const assignedIds = new Set((client.assigned_projects || []).map((p) => p.id))
  return props.projects.filter((p) => !assignedIds.has(p.id))
}

const handleAssignProject = async (client) => {
  const projectId = assignSelections[client.id]
  if (!projectId) return
  try {
    await api.assignProjectToClient(client.id, {
      project_id: Number(projectId),
      access_level: 'viewer',
      can_view_documents: true,
      can_comment: true,
    })
    assignSelections[client.id] = ''
    toast.success('Project assigned to client.')
    await fetchClients()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Assignment failed.')
  }
}

const updatePerm = async (clientId, projectId, patch) => {
  try {
    await api.updateClientProjectAssignment(clientId, projectId, patch)
    toast.success('Permissions updated.')
    await fetchClients()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Permission update failed.')
  }
}

const unassign = async (clientId, projectId) => {
  if (!confirm('Remove this project from the client account?')) return
  try {
    await api.unassignProjectFromClient(clientId, projectId)
    toast.success('Project unassigned.')
    await fetchClients()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not unassign project.')
  }
}

const fetchRoles = async () => {
  loadingRoles.value = true
  try {
    const res = await api.getRolesAndPermissions()
    rolesList.value = res.data?.data?.roles || []
    allPermissions.value = res.data?.data?.permissions || []
    rolesList.value.forEach((r) => {
      roleSelections[r.id] = (r.permissions || []).map((p) => p.id)
    })
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not load roles.')
  } finally {
    loadingRoles.value = false
  }
}

const isPermDisabled = (roleItem, perm) => {
  if (roleItem.name === 'client' && perm.group === 'admin') return true
  if (roleItem.name === 'admin' && ['manage_clients', 'manage_permissions', 'assign_projects'].includes(perm.name)) return true
  return false
}

const toggleRolePerm = (roleId, permId, checked) => {
  const list = new Set(roleSelections[roleId] || [])
  if (checked) list.add(permId)
  else list.delete(permId)
  roleSelections[roleId] = Array.from(list)
}

const saveRolePermissions = async (roleItem) => {
  try {
    await api.updateRolePermissions(roleItem.id, roleSelections[roleItem.id] || [])
    toast.success(`Permissions updated for ${roleItem.display_name}.`)
    await fetchRoles()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to update permissions.')
  }
}

const formatDate = (d) => (d ? new Date(d).toLocaleDateString() : '')

onMounted(fetchClients)
</script>
