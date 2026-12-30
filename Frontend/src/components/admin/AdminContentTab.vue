<template>
  <div class="space-y-5">
    <!-- Toolbar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="inline-flex items-center p-1 rounded-xl bg-slate-100 dark:bg-[#0D1420] border border-slate-200 dark:border-slate-700/40 self-start">
        <button
          type="button"
          @click="section = 'articles'"
          class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-medium transition-colors cursor-pointer"
          :class="section === 'articles' ? 'bg-white dark:bg-[#152234] text-[#0B1220] dark:text-[#F4F7FA] shadow-sm font-semibold' : 'text-slate-600 dark:text-[#A1ACBA] hover:text-[#0B1220] dark:hover:text-[#F4F7FA]'"
        >
          <FileText class="w-3.5 h-3.5" />
          <span>Articles ({{ articles.length }})</span>
        </button>
        <button
          type="button"
          @click="section = 'testimonials'"
          class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-medium transition-colors cursor-pointer"
          :class="section === 'testimonials' ? 'bg-white dark:bg-[#152234] text-[#0B1220] dark:text-[#F4F7FA] shadow-sm font-semibold' : 'text-slate-600 dark:text-[#A1ACBA] hover:text-[#0B1220] dark:hover:text-[#F4F7FA]'"
        >
          <MessageSquareQuote class="w-3.5 h-3.5" />
          <span>Testimonials ({{ testimonials.length }})</span>
        </button>
      </div>

      <button
        type="button"
        @click="section === 'articles' ? openArticleForm(null) : openTestimonialForm(null)"
        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-[#0B1220] dark:bg-[#24C9CF] text-white dark:text-[#061318] text-xs font-semibold hover:opacity-90 transition-opacity cursor-pointer"
      >
        <Plus v-if="!(section === 'articles' ? showArticleForm : showTestimonialForm)" class="w-3.5 h-3.5" />
        <X v-else class="w-3.5 h-3.5" />
        <span>
          {{
            section === 'articles'
              ? (showArticleForm ? 'Close Form' : 'New Article')
              : (showTestimonialForm ? 'Close Form' : 'New Testimonial')
          }}
        </span>
      </button>
    </div>

    <!-- Search + Status Filter -->
    <div class="flex flex-col sm:flex-row gap-2.5">
      <div class="relative flex-1">
        <Search class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
        <input
          v-model="searchQuery"
          type="text"
          :placeholder="section === 'articles' ? 'Search articles by title or tag...' : 'Search testimonials by name or role...'"
          class="dc-input pl-9 py-2 text-xs"
        />
      </div>
      <div class="flex items-center gap-1.5">
        <button
          v-for="f in statusFilters"
          :key="f.id"
          type="button"
          @click="statusFilter = f.id"
          class="px-3 py-2 rounded-xl text-xs font-medium border transition-colors cursor-pointer whitespace-nowrap"
          :class="statusFilter === f.id ? 'bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/15 text-[#0E9AA7] dark:text-[#24C9CF] border-[#0E9AA7]/35 dark:border-[#24C9CF]/40' : 'bg-white dark:bg-[#101A28] text-slate-600 dark:text-[#A1ACBA] border-slate-200 dark:border-slate-700/40'"
        >
          {{ f.label }}
        </button>
      </div>
    </div>

    <!-- ARTICLES -->
    <div v-if="section === 'articles'" class="space-y-4">
      <form
        v-if="showArticleForm"
        @submit.prevent="saveArticle"
        class="p-5 rounded-2xl bg-slate-50 dark:bg-[#0D1420] border border-[#0E9AA7]/35 dark:border-[#24C9CF]/35 space-y-4"
      >
        <div class="flex items-center justify-between">
          <h5 class="text-xs font-mono font-bold uppercase tracking-wider text-[#0E9AA7] dark:text-[#24C9CF]">
            {{ editingArticleId ? 'Edit Article' : 'Create New Article' }}
          </h5>
          <button type="button" @click="showArticleForm = false" class="text-xs text-slate-500 hover:text-slate-900 dark:hover:text-white cursor-pointer">
            Cancel
          </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Title (EN) *</label>
            <input v-model="articleForm.title" required class="dc-input py-2 text-xs" placeholder="Engineering article title..." />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Title (AM)</label>
            <input v-model="articleForm.title_am" class="dc-input py-2 text-xs" placeholder="Optional Amharic title..." />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Summary (EN) *</label>
            <textarea v-model="articleForm.summary" rows="3" required class="dc-input py-2 text-xs resize-y" placeholder="Short summary shown on the article card..."></textarea>
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Summary (AM)</label>
            <textarea v-model="articleForm.summary_am" rows="3" class="dc-input py-2 text-xs resize-y" placeholder="Optional Amharic summary..."></textarea>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
          <div>
            <div class="flex items-center justify-between mb-1">
              <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2]">Thumbnail</label>
              <label class="text-[11px] font-medium text-[#0E9AA7] dark:text-[#24C9CF] hover:underline cursor-pointer inline-flex items-center gap-1">
                <Upload class="w-3 h-3" />
                <span>{{ uploadingArticleImg ? 'Uploading...' : 'Upload' }}</span>
                <input type="file" accept="image/*" class="hidden" :disabled="uploadingArticleImg" @change="handleUploadArticleImage" />
              </label>
            </div>
            <div class="flex items-center gap-2">
              <input v-model="articleForm.thumbnail_url" class="dc-input py-2 text-xs" placeholder="https://... or upload" />
              <img v-if="articleForm.thumbnail_url" :src="articleForm.thumbnail_url" alt="" class="w-9 h-9 rounded-lg object-cover border border-slate-200 dark:border-slate-700/50 shrink-0" />
            </div>
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Tags (comma separated)</label>
            <input v-model="articleTagsText" placeholder="Laravel, Vue 3, MySQL" class="dc-input py-2 text-xs" />
          </div>
          <div class="flex items-end gap-3">
            <div class="flex-1">
              <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Read time (min)</label>
              <input v-model.number="articleForm.read_time" type="number" min="1" class="dc-input py-2 text-xs" />
            </div>
            <label class="inline-flex items-center gap-2 text-xs text-slate-700 dark:text-[#E5ECF2] pb-2.5 cursor-pointer whitespace-nowrap">
              <input v-model="articleForm.is_published" type="checkbox" class="rounded accent-[#24C9CF]" />
              <span>Published</span>
            </label>
          </div>
        </div>

        <div class="flex justify-end gap-2 pt-1">
          <button type="button" @click="showArticleForm = false" class="dc-btn-secondary py-2 px-4 text-xs">Cancel</button>
          <button type="submit" class="dc-btn-primary py-2 px-5 text-xs">
            {{ editingArticleId ? 'Update Article' : 'Publish Article' }}
          </button>
        </div>
      </form>

      <div v-if="filteredArticles.length === 0" class="py-12 text-center rounded-2xl bg-white dark:bg-[#101A28] border border-dashed border-slate-300 dark:border-slate-700/50">
        <FileText class="w-8 h-8 mx-auto text-slate-300 dark:text-slate-600 mb-2" />
        <p class="text-xs font-medium text-slate-600 dark:text-[#A1ACBA]">No articles match your filter.</p>
      </div>

      <div v-else class="space-y-2.5">
        <div
          v-for="art in filteredArticles"
          :key="art.id"
          class="p-3.5 sm:p-4 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 hover:border-[#0E9AA7]/40 dark:hover:border-[#24C9CF]/35 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-3"
        >
          <div class="flex items-center gap-3.5 min-w-0">
            <img
              v-if="art.thumbnail_url"
              :src="art.thumbnail_url"
              :alt="art.title"
              class="w-14 h-10 rounded-lg object-cover border border-slate-200 dark:border-slate-700/50 shrink-0"
            />
            <div v-else class="w-14 h-10 rounded-lg bg-slate-100 dark:bg-[#0D1420] border border-slate-200 dark:border-slate-700/40 flex items-center justify-center text-slate-400 shrink-0">
              <FileText class="w-4 h-4" />
            </div>
            <div class="min-w-0">
              <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs sm:text-sm font-semibold text-[#0B1220] dark:text-[#F4F7FA] truncate">{{ art.title }}</span>
                <span
                  class="px-2 py-0.5 rounded-full text-[10px] font-mono border shrink-0"
                  :class="art.is_published ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border-emerald-500/30' : 'bg-amber-500/10 text-amber-700 dark:text-amber-300 border-amber-500/30'"
                >
                  {{ art.is_published ? 'Published' : 'Draft' }}
                </span>
              </div>
              <p class="text-[11px] text-slate-500 dark:text-[#728091] mt-0.5">
                {{ art.read_time }} min read &middot; {{ art.published_label || 'Unscheduled' }}
                <span v-if="Array.isArray(art.tags) && art.tags.length"> &middot; {{ art.tags.join(', ') }}</span>
              </p>
            </div>
          </div>

          <div class="flex items-center gap-2 shrink-0 self-end sm:self-center">
            <button
              type="button"
              @click="openArticleForm(art)"
              class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/10 text-[#0E9AA7] dark:text-[#24C9CF] hover:bg-[#0E9AA7]/20 dark:hover:bg-[#24C9CF]/20 text-xs font-medium cursor-pointer transition-colors"
            >
              <Pencil class="w-3 h-3" />
              <span>Edit</span>
            </button>
            <button
              type="button"
              @click="removeArticle(art.id)"
              class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-400 hover:bg-rose-500/20 text-xs font-medium cursor-pointer transition-colors"
            >
              <Trash2 class="w-3 h-3" />
              <span>Delete</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- TESTIMONIALS -->
    <div v-else class="space-y-4">
      <form
        v-if="showTestimonialForm"
        @submit.prevent="saveTestimonial"
        class="p-5 rounded-2xl bg-slate-50 dark:bg-[#0D1420] border border-[#0E9AA7]/35 dark:border-[#24C9CF]/35 space-y-4"
      >
        <div class="flex items-center justify-between">
          <h5 class="text-xs font-mono font-bold uppercase tracking-wider text-[#0E9AA7] dark:text-[#24C9CF]">
            {{ editingTestimonialId ? 'Edit Testimonial' : 'Add Testimonial' }}
          </h5>
          <button type="button" @click="showTestimonialForm = false" class="text-xs text-slate-500 hover:text-slate-900 dark:hover:text-white cursor-pointer">
            Cancel
          </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Person Name *</label>
            <input v-model="testForm.name" required class="dc-input py-2 text-xs" placeholder="Full name" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Role (EN) *</label>
            <input v-model="testForm.role" required class="dc-input py-2 text-xs" placeholder="e.g. Project Advisor" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Company / Org</label>
            <input v-model="testForm.company" class="dc-input py-2 text-xs" placeholder="Optional" />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Quote (EN) *</label>
            <textarea v-model="testForm.quote" rows="3" required class="dc-input py-2 text-xs resize-y"></textarea>
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Quote (AM)</label>
            <textarea v-model="testForm.quote_am" rows="3" class="dc-input py-2 text-xs resize-y"></textarea>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 items-end">
          <div>
            <div class="flex items-center justify-between mb-1">
              <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2]">Avatar</label>
              <label class="text-[11px] font-medium text-[#0E9AA7] dark:text-[#24C9CF] hover:underline cursor-pointer inline-flex items-center gap-1">
                <Upload class="w-3 h-3" />
                <span>{{ uploadingAvatarImg ? 'Uploading...' : 'Upload' }}</span>
                <input type="file" accept="image/*" class="hidden" :disabled="uploadingAvatarImg" @change="handleUploadTestimonialAvatar" />
              </label>
            </div>
            <div class="flex items-center gap-2">
              <input v-model="testForm.avatar_url" class="dc-input py-2 text-xs" placeholder="https://... or upload" />
              <img v-if="testForm.avatar_url" :src="testForm.avatar_url" alt="" class="w-9 h-9 rounded-full object-cover border border-slate-200 dark:border-slate-700/50 shrink-0" />
            </div>
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Rating (1–5)</label>
            <input v-model.number="testForm.rating" type="number" min="1" max="5" class="dc-input py-2 text-xs" />
          </div>
          <label class="inline-flex items-center gap-2 text-xs text-slate-700 dark:text-[#E5ECF2] pb-2.5 cursor-pointer">
            <input v-model="testForm.is_published" type="checkbox" class="rounded accent-[#36D6B0]" />
            <span>Published on live site</span>
          </label>
        </div>

        <div class="flex justify-end gap-2 pt-1">
          <button type="button" @click="showTestimonialForm = false" class="dc-btn-secondary py-2 px-4 text-xs">Cancel</button>
          <button type="submit" class="dc-btn-primary py-2 px-5 text-xs">
            {{ editingTestimonialId ? 'Update Testimonial' : 'Save Testimonial' }}
          </button>
        </div>
      </form>

      <div v-if="filteredTestimonials.length === 0" class="py-12 text-center rounded-2xl bg-white dark:bg-[#101A28] border border-dashed border-slate-300 dark:border-slate-700/50">
        <MessageSquareQuote class="w-8 h-8 mx-auto text-slate-300 dark:text-slate-600 mb-2" />
        <p class="text-xs font-medium text-slate-600 dark:text-[#A1ACBA]">No testimonials match your filter.</p>
      </div>

      <div v-else class="space-y-2.5">
        <div
          v-for="item in filteredTestimonials"
          :key="item.id"
          class="p-3.5 sm:p-4 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 hover:border-[#0E9AA7]/40 dark:hover:border-[#24C9CF]/35 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-3"
        >
          <div class="flex items-start gap-3 min-w-0">
            <img
              v-if="item.avatar_url"
              :src="item.avatar_url"
              :alt="item.name"
              class="w-10 h-10 rounded-full object-cover border border-slate-200 dark:border-slate-700/50 shrink-0"
            />
            <div v-else class="w-10 h-10 rounded-full bg-[#24C9CF]/10 border border-[#24C9CF]/30 text-[#0E9AA7] dark:text-[#24C9CF] flex items-center justify-center font-display text-xs font-bold shrink-0">
              {{ getInitials(item.name) }}
            </div>
            <div class="min-w-0">
              <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs sm:text-sm font-semibold text-[#0B1220] dark:text-[#F4F7FA]">{{ item.name }}</span>
                <span class="text-[11px] text-slate-500 dark:text-[#728091]">{{ item.role }}</span>
                <span
                  class="px-2 py-0.5 rounded-full text-[10px] font-mono border shrink-0"
                  :class="item.is_published ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border-emerald-500/30' : 'bg-amber-500/10 text-amber-700 dark:text-amber-300 border-amber-500/30'"
                >
                  {{ item.is_published ? 'Published' : 'Draft' }}
                </span>
              </div>
              <p class="text-xs text-slate-600 dark:text-[#A1ACBA] mt-1 line-clamp-2">&ldquo;{{ item.quote }}&rdquo;</p>
            </div>
          </div>

          <div class="flex items-center gap-2 shrink-0 self-end sm:self-center">
            <button
              type="button"
              @click="openTestimonialForm(item)"
              class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/10 text-[#0E9AA7] dark:text-[#24C9CF] hover:bg-[#0E9AA7]/20 dark:hover:bg-[#24C9CF]/20 text-xs font-medium cursor-pointer transition-colors"
            >
              <Pencil class="w-3 h-3" />
              <span>Edit</span>
            </button>
            <button
              type="button"
              @click="removeTestimonial(item.id)"
              class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-400 hover:bg-rose-500/20 text-xs font-medium cursor-pointer transition-colors"
            >
              <Trash2 class="w-3 h-3" />
              <span>Delete</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import {
  FileText,
  MessageSquareQuote,
  Pencil,
  Plus,
  Search,
  Trash2,
  Upload,
  X,
} from 'lucide-vue-next'
import { api } from '../../services/api'
import { useToast } from '../../composables/useToast'

const emit = defineEmits(['content-updated'])
const toast = useToast()

const section = ref('articles')
const searchQuery = ref('')
const statusFilter = ref('all')
const statusFilters = [
  { id: 'all', label: 'All' },
  { id: 'published', label: 'Published' },
  { id: 'draft', label: 'Drafts' },
]

const articles = ref([])
const testimonials = ref([])
const uploadingArticleImg = ref(false)
const uploadingAvatarImg = ref(false)

const showArticleForm = ref(false)
const editingArticleId = ref(null)
const articleTagsText = ref('')
const articleForm = reactive({
  title: '',
  title_am: '',
  summary: '',
  summary_am: '',
  thumbnail_url: '',
  read_time: 5,
  is_published: true,
})

const showTestimonialForm = ref(false)
const editingTestimonialId = ref(null)
const testForm = reactive({
  name: '',
  role: '',
  company: '',
  avatar_url: '',
  rating: 5,
  quote: '',
  quote_am: '',
  is_published: true,
})

const matchesStatus = (isPublished) => {
  if (statusFilter.value === 'published') return !!isPublished
  if (statusFilter.value === 'draft') return !isPublished
  return true
}

const filteredArticles = computed(() => {
  const q = searchQuery.value.trim().toLowerCase()
  return articles.value.filter((a) => {
    if (!matchesStatus(a.is_published)) return false
    if (!q) return true
    return (
      a.title?.toLowerCase().includes(q) ||
      a.summary?.toLowerCase().includes(q) ||
      (Array.isArray(a.tags) && a.tags.some((t) => String(t).toLowerCase().includes(q)))
    )
  })
})

const filteredTestimonials = computed(() => {
  const q = searchQuery.value.trim().toLowerCase()
  return testimonials.value.filter((t) => {
    if (!matchesStatus(t.is_published)) return false
    if (!q) return true
    return (
      t.name?.toLowerCase().includes(q) ||
      t.role?.toLowerCase().includes(q) ||
      t.company?.toLowerCase().includes(q) ||
      t.quote?.toLowerCase().includes(q)
    )
  })
})

const getInitials = (name) => {
  const cleaned = (name || 'C').replace(/[[\]()/\\]+/g, ' ').trim()
  const parts = cleaned.split(/\s+/).filter(Boolean)
  return parts.length ? parts.slice(0, 2).map((p) => p[0].toUpperCase()).join('') : 'TM'
}

const loadAll = async () => {
  try {
    const [aRes, tRes] = await Promise.all([api.getAdminArticles(), api.getAdminTestimonials()])
    articles.value = aRes.data?.data || []
    testimonials.value = tRes.data?.data || []
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to load content.')
  }
}

const handleUploadArticleImage = async (event) => {
  const file = event.target.files?.[0]
  if (!file) return
  uploadingArticleImg.value = true
  try {
    const res = await api.uploadFile(file, 'thumbnails')
    articleForm.thumbnail_url = res.data.data.url
    toast.success('Thumbnail uploaded.')
  } catch (err) {
    toast.error(err.response?.data?.message || 'Upload failed.')
  } finally {
    uploadingArticleImg.value = false
    event.target.value = ''
  }
}

const handleUploadTestimonialAvatar = async (event) => {
  const file = event.target.files?.[0]
  if (!file) return
  uploadingAvatarImg.value = true
  try {
    const res = await api.uploadFile(file, 'avatars')
    testForm.avatar_url = res.data.data.url
    toast.success('Avatar uploaded.')
  } catch (err) {
    toast.error(err.response?.data?.message || 'Upload failed.')
  } finally {
    uploadingAvatarImg.value = false
    event.target.value = ''
  }
}

const openArticleForm = (art) => {
  if (art) {
    editingArticleId.value = art.id
    articleForm.title = art.title || ''
    articleForm.title_am = art.title_am || ''
    articleForm.summary = art.summary || ''
    articleForm.summary_am = art.summary_am || ''
    articleForm.thumbnail_url = art.thumbnail_url || ''
    articleForm.read_time = art.read_time || 5
    articleForm.is_published = !!art.is_published
    articleTagsText.value = Array.isArray(art.tags) ? art.tags.join(', ') : ''
    showArticleForm.value = true
  } else {
    editingArticleId.value = null
    articleForm.title = ''
    articleForm.title_am = ''
    articleForm.summary = ''
    articleForm.summary_am = ''
    articleForm.thumbnail_url = ''
    articleForm.read_time = 5
    articleForm.is_published = true
    articleTagsText.value = ''
    showArticleForm.value = !showArticleForm.value
  }
}

const saveArticle = async () => {
  const payload = {
    ...articleForm,
    tags: articleTagsText.value.split(',').map((t) => t.trim()).filter(Boolean),
  }
  try {
    if (editingArticleId.value) {
      await api.updateArticle(editingArticleId.value, payload)
      toast.success('Article updated.')
    } else {
      await api.createArticle(payload)
      toast.success('Article created.')
    }
    showArticleForm.value = false
    await loadAll()
    emit('content-updated')
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to save article.')
  }
}

const removeArticle = async (id) => {
  if (!confirm('Delete this article?')) return
  try {
    await api.deleteArticle(id)
    toast.success('Article deleted.')
    await loadAll()
    emit('content-updated')
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to delete article.')
  }
}

const openTestimonialForm = (item) => {
  if (item) {
    editingTestimonialId.value = item.id
    testForm.name = item.name || ''
    testForm.role = item.role || ''
    testForm.company = item.company || ''
    testForm.avatar_url = item.avatar_url || ''
    testForm.rating = item.rating || 5
    testForm.quote = item.quote || ''
    testForm.quote_am = item.quote_am || ''
    testForm.is_published = !!item.is_published
    showTestimonialForm.value = true
  } else {
    editingTestimonialId.value = null
    testForm.name = ''
    testForm.role = ''
    testForm.company = ''
    testForm.avatar_url = ''
    testForm.rating = 5
    testForm.quote = ''
    testForm.quote_am = ''
    testForm.is_published = true
    showTestimonialForm.value = !showTestimonialForm.value
  }
}

const saveTestimonial = async () => {
  try {
    if (editingTestimonialId.value) {
      await api.updateTestimonial(editingTestimonialId.value, testForm)
      toast.success('Testimonial updated.')
    } else {
      await api.createTestimonial(testForm)
      toast.success('Testimonial created.')
    }
    showTestimonialForm.value = false
    await loadAll()
    emit('content-updated')
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to save testimonial.')
  }
}

const removeTestimonial = async (id) => {
  if (!confirm('Delete this testimonial?')) return
  try {
    await api.deleteTestimonial(id)
    toast.success('Testimonial deleted.')
    await loadAll()
    emit('content-updated')
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to delete testimonial.')
  }
}

onMounted(loadAll)
</script>
