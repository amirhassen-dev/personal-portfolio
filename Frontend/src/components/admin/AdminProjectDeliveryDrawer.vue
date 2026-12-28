<template>
  <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 dark:bg-[#080d19] border border-emerald-500/30 space-y-5">
    <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-3">
      <div>
        <span class="text-[10px] font-mono uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Client Delivery Management</span>
        <h5 class="text-sm font-bold text-slate-900 dark:text-white">{{ details?.title || 'Loading...' }}</h5>
      </div>
      <button type="button" @click="$emit('close')" class="text-xs font-mono text-slate-500 hover:text-slate-900 dark:hover:text-white cursor-pointer">
        Close &times;
      </button>
    </div>

    <div v-if="loading" class="py-8 text-center text-xs text-slate-500 font-mono">Loading delivery details...</div>

    <template v-else-if="details">
      <!-- Delivery Progress & Status -->
      <form @submit.prevent="saveDelivery" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
        <div>
          <label class="block text-[11px] font-medium text-slate-600 dark:text-slate-400 mb-1">Delivery Status</label>
          <select v-model="deliveryForm.delivery_status" class="w-full px-2.5 py-1.5 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white">
            <option value="planning">Planning</option>
            <option value="in_progress">In Progress</option>
            <option value="in_review">In Review</option>
            <option value="completed">Completed</option>
            <option value="on_hold">On Hold</option>
          </select>
        </div>
        <div>
          <label class="block text-[11px] font-medium text-slate-600 dark:text-slate-400 mb-1">Progress ({{ deliveryForm.progress_percentage }}%)</label>
          <input v-model.number="deliveryForm.progress_percentage" type="range" min="0" max="100" class="w-full accent-cyan-500" />
        </div>
        <div class="flex gap-2">
          <input v-model="deliveryForm.target_launch_date" type="date" class="flex-1 px-2.5 py-1.5 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
          <button type="submit" class="px-3 py-1.5 rounded-lg bg-cyan-500 text-[#041016] text-xs font-bold cursor-pointer">Save</button>
        </div>
        <div class="sm:col-span-3">
          <label class="block text-[11px] font-medium text-slate-600 dark:text-slate-400 mb-1">Deliverables Summary</label>
          <textarea v-model="deliveryForm.deliverables_summary" rows="2" class="w-full px-2.5 py-1.5 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white"></textarea>
        </div>
      </form>

      <!-- Milestones -->
      <div class="space-y-2.5 pt-3 border-t border-slate-200 dark:border-white/10">
        <h6 class="text-xs font-mono font-bold text-slate-800 dark:text-slate-200">Milestones ({{ details.milestones.length }})</h6>
        <div v-for="m in details.milestones" :key="m.id" class="flex flex-wrap items-center justify-between gap-2 px-3 py-2 rounded-xl bg-white dark:bg-white/[0.03] border border-slate-200 dark:border-white/10 text-xs">
          <span class="font-medium text-slate-900 dark:text-white">{{ m.title }}</span>
          <div class="flex items-center gap-2">
            <select :value="m.status" @change="updateMilestoneStatus(m.id, $event.target.value)" class="px-2 py-0.5 rounded bg-slate-100 dark:bg-black/40 border border-slate-300 dark:border-white/10 text-[11px] text-slate-700 dark:text-slate-200">
              <option value="pending">Pending</option>
              <option value="in_progress">In Progress</option>
              <option value="completed">Completed</option>
            </select>
            <button type="button" @click="removeMilestone(m.id)" class="text-rose-500 text-[11px] cursor-pointer">Delete</button>
          </div>
        </div>
        <form @submit.prevent="addMilestone" class="flex flex-wrap gap-2">
          <input v-model="newMilestone.title" required placeholder="New milestone title" class="flex-1 min-w-[160px] px-3 py-1.5 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
          <input v-model="newMilestone.due_date" type="date" class="px-2.5 py-1.5 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
          <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 text-xs font-semibold cursor-pointer">+ Add</button>
        </form>
      </div>

      <!-- Private Project Documents -->
      <div class="space-y-2.5 pt-3 border-t border-slate-200 dark:border-white/10">
        <h6 class="text-xs font-mono font-bold text-slate-800 dark:text-slate-200">Private Documents ({{ details.documents.length }})</h6>
        <div v-for="doc in details.documents" :key="doc.id" class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-white dark:bg-white/[0.03] border border-slate-200 dark:border-white/10 text-xs">
          <div class="min-w-0">
            <span class="font-medium text-slate-900 dark:text-white">{{ doc.title }}</span>
            <span class="ml-2 text-[10px] font-mono text-slate-500">{{ doc.original_name }} &middot; {{ doc.is_client_visible ? 'Client Visible' : 'Hidden' }}</span>
          </div>
          <div class="flex items-center gap-2 shrink-0">
            <button type="button" @click="downloadDoc(doc)" class="text-cyan-600 dark:text-cyan-400 text-[11px] cursor-pointer">Download</button>
            <button type="button" @click="removeDoc(doc.id)" class="text-rose-500 text-[11px] cursor-pointer">Delete</button>
          </div>
        </div>
        <form @submit.prevent="uploadDoc" class="flex flex-wrap items-center gap-2">
          <input v-model="newDocTitle" required placeholder="Document title" class="flex-1 min-w-[140px] px-3 py-1.5 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
          <input ref="docFileInput" type="file" required class="text-[11px] text-slate-500" />
          <label class="flex items-center gap-1 text-[11px] text-slate-600 dark:text-slate-300 cursor-pointer">
            <input v-model="newDocVisible" type="checkbox" class="accent-cyan-500" />
            <span>Client Visible</span>
          </label>
          <button type="submit" :disabled="uploadingDoc" class="px-3 py-1.5 rounded-lg bg-cyan-500/20 text-cyan-700 dark:text-cyan-300 border border-cyan-500/30 text-xs font-semibold cursor-pointer">
            {{ uploadingDoc ? 'Uploading...' : 'Upload' }}
          </button>
        </form>
      </div>

      <!-- Updates Thread -->
      <div class="space-y-2.5 pt-3 border-t border-slate-200 dark:border-white/10">
        <h6 class="text-xs font-mono font-bold text-slate-800 dark:text-slate-200">Project Updates ({{ details.updates.length }})</h6>
        <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
          <div
            v-for="upd in details.updates"
            :key="upd.id"
            class="p-2.5 rounded-xl text-xs border"
            :class="upd.is_internal ? 'bg-amber-500/10 border-amber-500/30' : (upd.sender_role === 'admin' ? 'bg-cyan-500/10 border-cyan-500/25' : 'bg-emerald-500/10 border-emerald-500/25')"
          >
            <div class="flex items-center justify-between text-[10px] font-mono text-slate-500 mb-0.5">
              <span>{{ upd.author?.name || upd.sender_role }} ({{ upd.is_internal ? 'Internal Note' : upd.sender_role }})</span>
              <span>{{ new Date(upd.created_at).toLocaleString() }}</span>
            </div>
            <p class="text-slate-800 dark:text-slate-200 whitespace-pre-line">{{ upd.body }}</p>
          </div>
        </div>
        <form @submit.prevent="postUpdate" class="flex flex-wrap items-center gap-2">
          <input v-model="newUpdateBody" required placeholder="Post an update or internal note..." class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
          <label class="flex items-center gap-1 text-[11px] text-slate-600 dark:text-slate-300 cursor-pointer">
            <input v-model="newUpdateInternal" type="checkbox" class="accent-amber-500" />
            <span>Internal only</span>
          </label>
          <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 dark:bg-cyan-400 text-white dark:text-[#041016] text-xs font-bold cursor-pointer">Post</button>
        </form>
      </div>
    </template>
  </div>
</template>

<script setup>
import { ref, reactive, watch } from 'vue'
import { api } from '../../services/api'
import { useToast } from '../../composables/useToast'

const props = defineProps({
  projectId: {
    type: Number,
    required: true,
  },
})

const emit = defineEmits(['close', 'updated'])
const toast = useToast()

const loading = ref(false)
const details = ref(null)
const deliveryForm = reactive({
  delivery_status: 'in_progress',
  progress_percentage: 0,
  target_launch_date: '',
  deliverables_summary: '',
})
const newMilestone = reactive({ title: '', due_date: '' })
const docFileInput = ref(null)
const newDocTitle = ref('')
const newDocVisible = ref(true)
const uploadingDoc = ref(false)
const newUpdateBody = ref('')
const newUpdateInternal = ref(false)

const loadDetails = async () => {
  loading.value = true
  try {
    const res = await api.getAdminProjectDetails(props.projectId)
    details.value = res.data?.data
    deliveryForm.delivery_status = details.value.delivery_status || 'planning'
    deliveryForm.progress_percentage = details.value.progress_percentage ?? 0
    deliveryForm.target_launch_date = details.value.target_launch_date || ''
    deliveryForm.deliverables_summary = details.value.deliverables_summary || ''
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to load project delivery details.')
  } finally {
    loading.value = false
  }
}

watch(() => props.projectId, loadDetails, { immediate: true })

const saveDelivery = async () => {
  try {
    await api.updateProject(props.projectId, deliveryForm)
    toast.success('Delivery status updated.')
    emit('updated')
    await loadDetails()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Update failed.')
  }
}

const addMilestone = async () => {
  try {
    await api.createMilestone(props.projectId, { title: newMilestone.title, due_date: newMilestone.due_date || null })
    newMilestone.title = ''
    newMilestone.due_date = ''
    await loadDetails()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not add milestone.')
  }
}

const updateMilestoneStatus = async (id, status) => {
  try {
    await api.updateMilestone(id, { status })
    await loadDetails()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not update milestone.')
  }
}

const removeMilestone = async (id) => {
  try {
    await api.deleteMilestone(id)
    await loadDetails()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not delete milestone.')
  }
}

const uploadDoc = async () => {
  const file = docFileInput.value?.files?.[0]
  if (!file) return
  uploadingDoc.value = true
  try {
    const fd = new FormData()
    fd.append('title', newDocTitle.value)
    fd.append('is_client_visible', newDocVisible.value ? '1' : '0')
    fd.append('file', file)
    await api.uploadProjectDocument(props.projectId, fd)
    newDocTitle.value = ''
    if (docFileInput.value) docFileInput.value.value = ''
    toast.success('Document uploaded securely.')
    await loadDetails()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Upload failed.')
  } finally {
    uploadingDoc.value = false
  }
}

const downloadDoc = async (doc) => {
  try {
    const res = await api.downloadAdminDocument(doc.id)
    const url = URL.createObjectURL(res.data)
    const a = document.createElement('a')
    a.href = url
    a.download = doc.original_name || 'document'
    document.body.appendChild(a)
    a.click()
    a.remove()
    URL.revokeObjectURL(url)
  } catch (err) {
    toast.error(err.response?.data?.message || 'Download failed.')
  }
}

const removeDoc = async (id) => {
  if (!confirm('Delete this private document?')) return
  try {
    await api.deleteProjectDocument(id)
    await loadDetails()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Delete failed.')
  }
}

const postUpdate = async () => {
  try {
    await api.postAdminProjectUpdate(props.projectId, {
      body: newUpdateBody.value,
      is_internal: newUpdateInternal.value,
    })
    newUpdateBody.value = ''
    await loadDetails()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to post update.')
  }
}
</script>
