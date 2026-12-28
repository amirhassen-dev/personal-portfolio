<template>
  <div class="space-y-6">
    <!-- Sub-view switch -->
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div class="flex items-center gap-2">
        <button
          type="button"
          @click="subTab = 'clients'"
          class="px-3.5 py-1.5 rounded-lg text-xs font-mono font-semibold border transition-colors cursor-pointer"
          :class="subTab === 'clients' ? 'bg-cyan-500/15 text-cyan-700 dark:text-cyan-300 border-cyan-500/40' : 'text-slate-600 dark:text-slate-400 border-slate-200 dark:border-white/10 hover:text-slate-900 dark:hover:text-white'"
        >
          Client Accounts ({{ clients.length }})
        </button>
        <button
          type="button"
          @click="subTab = 'roles'; fetchRoles()"
          class="px-3.5 py-1.5 rounded-lg text-xs font-mono font-semibold border transition-colors cursor-pointer"
          :class="subTab === 'roles' ? 'bg-cyan-500/15 text-cyan-700 dark:text-cyan-300 border-cyan-500/40' : 'text-slate-600 dark:text-slate-400 border-slate-200 dark:border-white/10 hover:text-slate-900 dark:hover:text-white'"
        >
          Roles &amp; Permissions
        </button>
      </div>

      <button
        v-if="subTab === 'clients'"
        type="button"
        @click="openClientForm(null)"
        class="px-3.5 py-1.5 rounded-lg bg-slate-900 dark:bg-cyan-400 text-white dark:text-[#041016] text-xs font-semibold hover:opacity-90 transition-opacity cursor-pointer"
      >
        {{ showClientForm ? 'Close Form' : '+ New Client Account' }}
      </button>
    </div>

    <!-- CLIENTS MANAGEMENT -->
    <div v-if="subTab === 'clients'" class="space-y-5">
      <!-- Create / Edit Form -->
      <form
        v-if="showClientForm"
        @submit.prevent="handleSaveClient"
        class="p-5 rounded-2xl bg-slate-50 dark:bg-[#080d19] border border-cyan-500/30 space-y-4"
      >
        <div class="flex items-center justify-between">
          <h5 class="text-xs font-mono font-bold uppercase text-cyan-700 dark:text-cyan-300">
            {{ editingClientId ? 'Edit Client Account' : 'Create Client Account' }}
          </h5>
          <span class="text-[11px] font-mono text-slate-500">Role strictly set to: client</span>
        </div>

        <div v-if="clientError" class="p-3 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-600 dark:text-rose-300 text-xs">
          {{ clientError }}
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Full Name *</label>
            <input v-model="clientForm.name" required class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-cyan-400" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Email Address *</label>
            <input v-model="clientForm.email" type="email" required class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-cyan-400" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
              Password {{ editingClientId ? '(leave blank to keep current)' : '*' }}
            </label>
            <input v-model="clientForm.password" type="password" :required="!editingClientId" minlength="8" placeholder="Min 8 characters" class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-cyan-400" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Company</label>
            <input v-model="clientForm.company_name" class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-cyan-400" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Job Title</label>
            <input v-model="clientForm.job_title" class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-cyan-400" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Phone</label>
            <input v-model="clientForm.phone" class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-cyan-400" />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 items-center">
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Internal Notes (Admin only)</label>
            <input v-model="clientForm.internal_notes" class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-cyan-400" />
          </div>
          <label class="flex items-center gap-2 text-xs text-slate-700 dark:text-slate-300 pt-4 cursor-pointer">
            <input v-model="clientForm.is_active" type="checkbox" class="rounded accent-emerald-500" />
            <span>Account Active (uncheck to suspend &amp; revoke sessions immediately)</span>
          </label>
        </div>

        <div class="flex items-center justify-end gap-2">
          <button type="button" @click="showClientForm = false" class="px-4 py-2 rounded-lg text-xs text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-white/5 cursor-pointer">Cancel</button>
          <button type="submit" :disabled="savingClient" class="px-5 py-2 rounded-lg bg-gradient-to-r from-cyan-400 to-emerald-400 text-[#041016] text-xs font-bold disabled:opacity-50 cursor-pointer">
            {{ savingClient ? 'Saving...' : (editingClientId ? 'Update Client' : 'Create Client') }}
          </button>
        </div>
      </form>

      <!-- Clients List -->
      <div v-if="loadingClients" class="py-10 text-center text-xs text-slate-500 font-mono">Loading client accounts...</div>
      <div v-else-if="clients.length === 0" class="py-10 text-center text-xs text-slate-500 font-mono">
        No client accounts yet. Click "+ New Client Account" to create one.
      </div>

      <div v-else class="space-y-4">
        <div
          v-for="client in clients"
          :key="client.id"
          class="p-4 rounded-2xl bg-slate-50 dark:bg-white/[0.03] border border-slate-200 dark:border-white/10 space-y-4"
        >
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
              <div class="flex flex-wrap items-center gap-2">
                <span class="text-sm font-bold text-slate-900 dark:text-white">{{ client.name }}</span>
                <span class="text-xs font-mono text-cyan-600 dark:text-cyan-400">{{ client.email }}</span>
                <span
                  class="px-2 py-0.5 rounded-full text-[10px] font-mono border"
                  :class="client.is_active ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border-emerald-500/30' : 'bg-rose-500/10 text-rose-700 dark:text-rose-300 border-rose-500/30'"
                >
                  {{ client.is_active ? 'Active' : 'Suspended' }}
                </span>
              </div>
              <p class="text-[11px] text-slate-500 mt-0.5">
                <span v-if="client.client_profile?.company_name">{{ client.client_profile.company_name }}</span>
                <span v-if="client.client_profile?.job_title"> &middot; {{ client.client_profile.job_title }}</span>
                <span v-if="client.last_login_at"> &middot; Last login: {{ formatDate(client.last_login_at) }}</span>
              </p>
            </div>

            <div class="flex items-center gap-2">
              <button type="button" @click="toggleActive(client)" class="px-2.5 py-1 rounded-lg text-[11px] font-medium border border-slate-300 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-white/10 cursor-pointer">
                {{ client.is_active ? 'Suspend' : 'Activate' }}
              </button>
              <button type="button" @click="openClientForm(client)" class="px-2.5 py-1 rounded-lg text-[11px] font-medium bg-cyan-500/15 text-cyan-700 dark:text-cyan-300 hover:bg-cyan-500/25 cursor-pointer">
                Edit
              </button>
              <button type="button" @click="deleteClient(client)" class="px-2.5 py-1 rounded-lg text-[11px] font-medium bg-rose-500/10 text-rose-600 dark:text-rose-400 hover:bg-rose-500/20 cursor-pointer">
                Delete
              </button>
            </div>
          </div>

          <!-- Assigned Projects & Per-Project Permissions -->
          <div class="pt-3 border-t border-slate-200 dark:border-white/10 space-y-2.5">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <span class="text-[11px] font-mono uppercase tracking-wider text-slate-500">
                Assigned Projects ({{ (client.assigned_projects || []).length }})
              </span>

              <div class="flex items-center gap-1.5">
                <select
                  v-model="assignSelections[client.id]"
                  class="px-2.5 py-1 rounded-lg bg-white dark:bg-[#080d19] border border-slate-300 dark:border-white/10 text-[11px] text-slate-800 dark:text-slate-200"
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
                  class="px-2.5 py-1 rounded-lg bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 text-[11px] font-semibold disabled:opacity-40 cursor-pointer"
                >
                  Assign
                </button>
              </div>
            </div>

            <div v-if="(client.assigned_projects || []).length === 0" class="text-[11px] text-slate-500 italic">
              No projects assigned — client cannot view any private project data.
            </div>

            <div
              v-for="ap in client.assigned_projects"
              :key="ap.id"
              class="flex flex-wrap items-center justify-between gap-2 px-3 py-2 rounded-xl bg-white dark:bg-[#080d19] border border-slate-200 dark:border-white/10 text-xs"
            >
              <div class="min-w-0">
                <span class="font-semibold text-slate-900 dark:text-white">{{ ap.title }}</span>
                <span class="ml-2 text-[10px] font-mono text-slate-500">{{ ap.progress_percentage }}% &middot; {{ ap.delivery_status }}</span>
              </div>

              <div class="flex flex-wrap items-center gap-3 text-[11px]">
                <select
                  :value="ap.access_level"
                  @change="updatePerm(client.id, ap.id, { access_level: $event.target.value })"
                  class="px-2 py-0.5 rounded bg-slate-100 dark:bg-white/5 border border-slate-300 dark:border-white/10 text-[11px] text-slate-700 dark:text-slate-200"
                >
                  <option value="viewer">Viewer</option>
                  <option value="collaborator">Collaborator</option>
                </select>
                <label class="flex items-center gap-1 cursor-pointer text-slate-600 dark:text-slate-300">
                  <input type="checkbox" :checked="ap.can_view_documents" @change="updatePerm(client.id, ap.id, { can_view_documents: $event.target.checked })" class="accent-cyan-500" />
                  <span>Docs</span>
                </label>
                <label class="flex items-center gap-1 cursor-pointer text-slate-600 dark:text-slate-300">
                  <input type="checkbox" :checked="ap.can_comment" @change="updatePerm(client.id, ap.id, { can_comment: $event.target.checked })" class="accent-emerald-500" />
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
        class="p-4 sm:p-5 rounded-2xl bg-slate-50 dark:bg-[#080d19] border border-slate-200 dark:border-white/10 space-y-3"
      >
        <div class="flex items-center justify-between">
          <div>
            <h5 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
              <span>{{ roleItem.display_name }}</span>
              <span class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 border border-cyan-500/30">
                {{ roleItem.name }}
              </span>
            </h5>
            <p class="text-xs text-slate-500 dark:text-slate-400">{{ roleItem.description }} ({{ roleItem.users_count }} users)</p>
          </div>
          <button
            type="button"
            @click="saveRolePermissions(roleItem)"
            class="px-3.5 py-1.5 rounded-lg bg-slate-900 dark:bg-cyan-400 text-white dark:text-[#041016] text-xs font-semibold cursor-pointer"
          >
            Save Permissions
          </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
          <label
            v-for="perm in allPermissions"
            :key="perm.id"
            class="flex items-start gap-2 p-2.5 rounded-xl border text-xs cursor-pointer transition-colors"
            :class="
              isPermDisabled(roleItem, perm)
                ? 'opacity-45 cursor-not-allowed bg-slate-100 dark:bg-white/[0.02] border-slate-200 dark:border-white/5'
                : 'bg-white dark:bg-white/[0.03] border-slate-200 dark:border-white/10 hover:border-cyan-500/40'
            "
          >
            <input
              type="checkbox"
              :disabled="isPermDisabled(roleItem, perm)"
              :checked="(roleSelections[roleItem.id] || []).includes(perm.id)"
              @change="toggleRolePerm(roleItem.id, perm.id, $event.target.checked)"
              class="mt-0.5 accent-cyan-500"
            />
            <span class="min-w-0">
              <span class="font-semibold text-slate-800 dark:text-slate-200 block">{{ perm.display_name }}</span>
              <span class="text-[10px] font-mono text-slate-500 block">{{ perm.name }}</span>
            </span>
          </label>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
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
