<template>
  <div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div class="flex items-center gap-2">
        <button
          type="button"
          @click="section = 'articles'"
          class="px-3.5 py-1.5 rounded-lg text-xs font-mono font-semibold border cursor-pointer"
          :class="section === 'articles' ? 'bg-cyan-500/15 text-cyan-700 dark:text-cyan-300 border-cyan-500/40' : 'text-slate-600 dark:text-slate-400 border-slate-200 dark:border-white/10'"
        >
          Articles ({{ articles.length }})
        </button>
        <button
          type="button"
          @click="section = 'testimonials'"
          class="px-3.5 py-1.5 rounded-lg text-xs font-mono font-semibold border cursor-pointer"
          :class="section === 'testimonials' ? 'bg-cyan-500/15 text-cyan-700 dark:text-cyan-300 border-cyan-500/40' : 'text-slate-600 dark:text-slate-400 border-slate-200 dark:border-white/10'"
        >
          Testimonials ({{ testimonials.length }})
        </button>
      </div>

      <button
        type="button"
        @click="section === 'articles' ? openArticleForm(null) : openTestimonialForm(null)"
        class="px-3.5 py-1.5 rounded-lg bg-slate-900 dark:bg-cyan-400 text-white dark:text-[#041016] text-xs font-semibold cursor-pointer"
      >
        {{ section === 'articles' ? (showArticleForm ? 'Close Form' : '+ New Article') : (showTestimonialForm ? 'Close Form' : '+ New Testimonial') }}
      </button>
    </div>

    <!-- ARTICLES -->
    <div v-if="section === 'articles'" class="space-y-4">
      <form v-if="showArticleForm" @submit.prevent="saveArticle" class="p-4 rounded-2xl bg-slate-50 dark:bg-[#080d19] border border-cyan-500/30 space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Title (EN) *</label>
            <input v-model="articleForm.title" required class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Title (AM)</label>
            <input v-model="articleForm.title_am" class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Summary (EN) *</label>
            <textarea v-model="articleForm.summary" rows="2" required class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white"></textarea>
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Summary (AM)</label>
            <textarea v-model="articleForm.summary_am" rows="2" class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white"></textarea>
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Thumbnail URL</label>
            <input v-model="articleForm.thumbnail_url" class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Tags (comma separated)</label>
            <input v-model="articleTagsText" placeholder="Laravel, Vue 3, MySQL" class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
          </div>
          <div class="flex items-end gap-3">
            <div class="flex-1">
              <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Read min</label>
              <input v-model.number="articleForm.read_time" type="number" min="1" class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
            </div>
            <label class="flex items-center gap-1.5 text-xs text-slate-700 dark:text-slate-300 pb-2 cursor-pointer">
              <input v-model="articleForm.is_published" type="checkbox" class="accent-emerald-500" />
              <span>Published</span>
            </label>
          </div>
        </div>
        <div class="flex justify-end gap-2">
          <button type="button" @click="showArticleForm = false" class="px-3 py-1.5 text-xs text-slate-500 cursor-pointer">Cancel</button>
          <button type="submit" class="px-4 py-1.5 rounded-lg bg-gradient-to-r from-cyan-400 to-emerald-400 text-[#041016] text-xs font-bold cursor-pointer">Save Article</button>
        </div>
      </form>

      <div class="space-y-2.5">
        <div
          v-for="art in articles"
          :key="art.id"
          class="p-3.5 rounded-xl bg-slate-50 dark:bg-white/[0.03] border border-slate-200 dark:border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3"
        >
          <div class="min-w-0">
            <div class="flex items-center gap-2">
              <span class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ art.title }}</span>
              <span class="px-2 py-0.5 rounded-full text-[10px] font-mono border shrink-0" :class="art.is_published ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border-emerald-500/30' : 'bg-amber-500/10 text-amber-700 dark:text-amber-300 border-amber-500/30'">
                {{ art.is_published ? 'Published' : 'Draft' }}
              </span>
            </div>
            <p class="text-[11px] text-slate-500 mt-0.5">{{ art.read_time }} min &middot; {{ art.published_label }}</p>
          </div>
          <div class="flex items-center gap-2 shrink-0">
            <button type="button" @click="openArticleForm(art)" class="px-2.5 py-1 rounded-lg bg-cyan-500/15 text-cyan-700 dark:text-cyan-300 text-[11px] cursor-pointer">Edit</button>
            <button type="button" @click="removeArticle(art.id)" class="px-2.5 py-1 rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-400 text-[11px] cursor-pointer">Delete</button>
          </div>
        </div>
      </div>
    </div>

    <!-- TESTIMONIALS -->
    <div v-else class="space-y-4">
      <form v-if="showTestimonialForm" @submit.prevent="saveTestimonial" class="p-4 rounded-2xl bg-slate-50 dark:bg-[#080d19] border border-cyan-500/30 space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Client Name *</label>
            <input v-model="testForm.name" required class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Role (EN) *</label>
            <input v-model="testForm.role" required class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Company</label>
            <input v-model="testForm.company" class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Quote (EN) *</label>
            <textarea v-model="testForm.quote" rows="2" required class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white"></textarea>
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Quote (AM)</label>
            <textarea v-model="testForm.quote_am" rows="2" class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white"></textarea>
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Avatar URL</label>
            <input v-model="testForm.avatar_url" class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Rating (1-5)</label>
            <input v-model.number="testForm.rating" type="number" min="1" max="5" class="w-full px-3 py-2 rounded-lg bg-white dark:bg-black/40 border border-slate-300 dark:border-white/10 text-xs text-slate-900 dark:text-white" />
          </div>
          <label class="flex items-center gap-1.5 text-xs text-slate-700 dark:text-slate-300 pb-2 cursor-pointer">
            <input v-model="testForm.is_published" type="checkbox" class="accent-emerald-500" />
            <span>Published</span>
          </label>
        </div>
        <div class="flex justify-end gap-2">
          <button type="button" @click="showTestimonialForm = false" class="px-3 py-1.5 text-xs text-slate-500 cursor-pointer">Cancel</button>
          <button type="submit" class="px-4 py-1.5 rounded-lg bg-gradient-to-r from-cyan-400 to-emerald-400 text-[#041016] text-xs font-bold cursor-pointer">Save Testimonial</button>
        </div>
      </form>

      <div class="space-y-2.5">
        <div
          v-for="item in testimonials"
          :key="item.id"
          class="p-3.5 rounded-xl bg-slate-50 dark:bg-white/[0.03] border border-slate-200 dark:border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3"
        >
          <div class="min-w-0">
            <div class="flex items-center gap-2">
              <span class="text-xs font-bold text-slate-900 dark:text-white">{{ item.name }}</span>
              <span class="text-[11px] text-slate-500">{{ item.role }}</span>
              <span class="px-2 py-0.5 rounded-full text-[10px] font-mono border shrink-0" :class="item.is_published ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border-emerald-500/30' : 'bg-amber-500/10 text-amber-700 dark:text-amber-300 border-amber-500/30'">
                {{ item.is_published ? 'Published' : 'Draft' }}
              </span>
            </div>
            <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-1">"{{ item.quote }}"</p>
          </div>
          <div class="flex items-center gap-2 shrink-0">
            <button type="button" @click="openTestimonialForm(item)" class="px-2.5 py-1 rounded-lg bg-cyan-500/15 text-cyan-700 dark:text-cyan-300 text-[11px] cursor-pointer">Edit</button>
            <button type="button" @click="removeTestimonial(item.id)" class="px-2.5 py-1 rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-400 text-[11px] cursor-pointer">Delete</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { api } from '../../services/api'
import { useToast } from '../../composables/useToast'

const emit = defineEmits(['content-updated'])
const toast = useToast()

const section = ref('articles')
const articles = ref([])
const testimonials = ref([])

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

const loadAll = async () => {
  try {
    const [aRes, tRes] = await Promise.all([api.getAdminArticles(), api.getAdminTestimonials()])
    articles.value = aRes.data?.data || []
    testimonials.value = tRes.data?.data || []
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to load content.')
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
