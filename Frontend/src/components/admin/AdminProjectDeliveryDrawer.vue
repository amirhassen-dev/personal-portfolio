<template>
  <div class="p-5 rounded-2xl bg-slate-50 dark:bg-[#0D1420] border border-emerald-500/35 space-y-5">
    <!-- Header -->
    <div class="flex items-start justify-between gap-3 border-b border-slate-200 dark:border-slate-700/35 pb-3.5">
      <div>
        <span class="inline-flex items-center gap-1.5 text-[10px] font-mono uppercase tracking-[0.14em] text-emerald-600 dark:text-[#36D6B0]">
          <FolderKanban class="w-3 h-3" />
          <span>Client Delivery Management</span>
        </span>
        <h5 class="font-display text-base font-bold text-[#0B1220] dark:text-[#F4F7FA] mt-0.5">
          {{ details?.title || 'Loading...' }}
        </h5>
      </div>
      <button
        type="button"
        @click="$emit('close')"
        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-medium text-slate-500 hover:text-slate-900 dark:hover:text-white hover:bg-slate-200/60 dark:hover:bg-white/[0.06] cursor-pointer transition-colors"
      >
        <X class="w-3.5 h-3.5" />
        <span>Close</span>
      </button>
    </div>

    <div v-if="loading" class="py-10 text-center text-xs text-slate-500 font-mono">Loading delivery details...</div>

    <template v-else-if="details">
      <!-- Progress Bar Preview + Form -->
      <form @submit.prevent="saveDelivery" class="p-4 rounded-xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/35 space-y-3.5">
        <div class="flex items-center justify-between text-xs">
          <span class="font-medium text-slate-700 dark:text-[#E5ECF2]">Overall Progress</span>
          <span class="font-mono font-bold text-[#0E9AA7] dark:text-[#24C9CF]">{{ deliveryForm.progress_percentage }}%</span>
        </div>
        <div class="w-full h-2 rounded-full bg-slate-200 dark:bg-white/10 overflow-hidden">
          <div
            class="h-full rounded-full bg-gradient-to-r from-[#24C9CF] to-[#36D6B0] transition-all duration-300"
            :style="{ width: `${deliveryForm.progress_percentage}%` }"
          ></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end pt-1">
          <div>
            <label class="block text-[11px] font-medium text-slate-600 dark:text-[#A1ACBA] mb-1">Delivery Status</label>
            <select v-model="deliveryForm.delivery_status" class="dc-input py-2 text-xs">
              <option value="planning">Planning</option>
              <option value="in_progress">In Progress</option>
              <option value="in_review">In Review</option>
              <option value="completed">Completed</option>
              <option value="on_hold">On Hold</option>
            </select>
          </div>
          <div>
            <label class="block text-[11px] font-medium text-slate-600 dark:text-[#A1ACBA] mb-1">Adjust Progress</label>
            <input v-model.number="deliveryForm.progress_percentage" type="range" min="0" max="100" class="w-full accent-[#24C9CF] cursor-pointer" />
          </div>
          <div class="flex gap-2">
            <input v-model="deliveryForm.target_launch_date" type="date" class="dc-input py-2 text-xs flex-1" />
            <button type="submit" class="dc-btn-primary py-2 px-4 text-xs">Save</button>
          </div>
        </div>

        <div>
          <label class="block text-[11px] font-medium text-slate-600 dark:text-[#A1ACBA] mb-1">Deliverables Summary</label>
          <textarea v-model="deliveryForm.deliverables_summary" rows="2" class="dc-input py-2 text-xs resize-y"></textarea>
        </div>
      </form>

      <!-- Milestones & Documents side-by-side on large screens -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <!-- Milestones -->
        <div class="p-4 rounded-xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/35 space-y-3">
          <div class="flex items-center gap-2">
            <Flag class="w-3.5 h-3.5 text-emerald-500" />
            <h6 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-800 dark:text-[#E5ECF2]">
              Milestones ({{ details.milestones.length }})
            </h6>
          </div>

          <div v-if="details.milestones.length === 0" class="text-[11px] text-slate-500 dark:text-[#728091] italic py-2">
            No milestones added yet.
          </div>

          <div v-for="m in details.milestones" :key="m.id" class="flex flex-wrap items-center justify-between gap-2 px-3 py-2 rounded-xl bg-slate-50 dark:bg-[#0D1420] border border-slate-200/80 dark:border-slate-700/30 text-xs">
            <span class="font-medium text-[#0B1220] dark:text-[#F4F7FA]">{{ m.title }}</span>
            <div class="flex items-center gap-2">
              <select :value="m.status" @change="updateMilestoneStatus(m.id, $event.target.value)" class="px-2 py-1 rounded-lg bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/50 text-[11px] text-slate-700 dark:text-[#E5ECF2]">
                <option value="pending">Pending</option>
                <option value="in_progress">In Progress</option>
                <option value="completed">Completed</option>
              </select>
              <button type="button" @click="removeMilestone(m.id)" class="text-rose-500 hover:text-rose-400 cursor-pointer" title="Delete milestone">
                <Trash2 class="w-3.5 h-3.5" />
              </button>
            </div>
          </div>

          <form @submit.prevent="addMilestone" class="flex flex-wrap gap-2 pt-1">
            <input v-model="newMilestone.title" required placeholder="New milestone title" class="dc-input py-1.5 text-xs flex-1 min-w-[140px]" />
            <input v-model="newMilestone.due_date" type="date" class="dc-input py-1.5 text-xs w-auto" />
            <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 text-xs font-semibold cursor-pointer hover:bg-emerald-500/25 transition-colors">
              + Add
            </button>
          </form>
        </div>

        <!-- Private Documents -->
        <div class="p-4 rounded-xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/35 space-y-3">
          <div class="flex items-center gap-2">
            <Paperclip class="w-3.5 h-3.5 text-[#0E9AA7] dark:text-[#24C9CF]" />
            <h6 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-800 dark:text-[#E5ECF2]">
              Private Documents ({{ details.documents.length }})
            </h6>
          </div>

          <div v-if="details.documents.length === 0" class="text-[11px] text-slate-500 dark:text-[#728091] italic py-2">
            No private documents uploaded yet.
          </div>

          <div v-for="doc in details.documents" :key="doc.id" class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-slate-50 dark:bg-[#0D1420] border border-slate-200/80 dark:border-slate-700/30 text-xs">
            <div class="min-w-0">
              <span class="font-medium text-[#0B1220] dark:text-[#F4F7FA] block truncate">{{ doc.title }}</span>
              <span class="text-[10px] font-mono text-slate-500 dark:text-[#728091]">
                {{ doc.original_name }} &middot; {{ doc.is_client_visible ? 'Client visible' : 'Hidden' }}
              </span>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <button type="button" @click="downloadDoc(doc)" class="text-[#0E9AA7] dark:text-[#24C9CF] hover:underline cursor-pointer" title="Download">
                <Download class="w-3.5 h-3.5" />
              </button>
              <button type="button" @click="removeDoc(doc.id)" class="text-rose-500 hover:text-rose-400 cursor-pointer" title="Delete">
                <Trash2 class="w-3.5 h-3.5" />
              </button>
            </div>
          </div>

          <form @submit.prevent="uploadDoc" class="space-y-2 pt-1">
            <div class="flex gap-2">
              <input v-model="newDocTitle" required placeholder="Document title" class="dc-input py-1.5 text-xs flex-1" />
              <button type="submit" :disabled="uploadingDoc" class="px-3 py-1.5 rounded-xl bg-[#0E9AA7]/15 dark:bg-[#24C9CF]/15 text-[#0E9AA7] dark:text-[#24C9CF] border border-[#0E9AA7]/30 dark:border-[#24C9CF]/30 text-xs font-semibold cursor-pointer whitespace-nowrap disabled:opacity-50">
                {{ uploadingDoc ? 'Uploading...' : 'Upload' }}
              </button>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-2 text-[11px]">
              <input ref="docFileInput" type="file" required class="text-[11px] text-slate-500 max-w-[240px]" />
              <label class="flex items-center gap-1.5 text-slate-600 dark:text-[#A1ACBA] cursor-pointer">
                <input v-model="newDocVisible" type="checkbox" class="accent-[#24C9CF]" />
                <span>Client visible</span>
              </label>
            </div>
          </form>
        </div>
      </div>

      <!-- Updates Thread -->
      <div class="p-4 rounded-xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/35 space-y-3">
        <div class="flex items-center gap-2">
          <MessageSquare class="w-3.5 h-3.5 text-[#0E9AA7] dark:text-[#24C9CF]" />
          <h6 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-800 dark:text-[#E5ECF2]">
            Project Updates ({{ details.updates.length }})
          </h6>
        </div>

        <div v-if="details.updates.length === 0" class="text-[11px] text-slate-500 dark:text-[#728091] italic py-2">
          No updates posted yet.
        </div>

        <div v-else class="space-y-2 max-h-52 overflow-y-auto pr-1">
          <div
            v-for="upd in details.updates"
            :key="upd.id"
            class="p-3 rounded-xl text-xs border"
            :class="upd.is_internal ? 'bg-amber-500/10 border-amber-500/30' : (upd.sender_role === 'admin' ? 'bg-cyan-500/10 border-cyan-500/25' : 'bg-emerald-500/10 border-emerald-500/25')"
          >
            <div class="flex items-center justify-between text-[10px] font-mono text-slate-500 dark:text-[#A1ACBA] mb-1">
              <span>{{ upd.author?.name || upd.sender_role }} &middot; {{ upd.is_internal ? 'Internal Note' : upd.sender_role }}</span>
              <span>{{ new Date(upd.created_at).toLocaleString() }}</span>
            </div>
            <p class="text-slate-800 dark:text-[#E5ECF2] whitespace-pre-line">{{ upd.body }}</p>
          </div>
        </div>

        <form @submit.prevent="postUpdate" class="flex flex-wrap items-center gap-2">
          <input v-model="newUpdateBody" required placeholder="Post an update or internal note..." class="dc-input py-2 text-xs flex-1 min-w-[200px]" />
          <label class="flex items-center gap-1.5 text-[11px] text-slate-600 dark:text-[#A1ACBA] cursor-pointer px-1">
            <input v-model="newUpdateInternal" type="checkbox" class="accent-amber-500" />
            <span>Internal only</span>
          </label>
          <button type="submit" class="dc-btn-primary py-2 px-4 text-xs">Post</button>
        </form>
      </div>
    </template>
  </div>
</template>

<script setup>
import { ref, reactive, watch } from 'vue'
import { Download, Flag, FolderKanban, MessageSquare, Paperclip, Trash2, X } from 'lucide-vue-next'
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
