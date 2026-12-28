<template>
  <section id="articles" ref="sectionRef" class="dc-section scroll-mt-20">
    <div class="dc-container">
      <!-- Header -->
      <div v-reveal class="max-w-2xl mb-10">
        <span class="dc-eyebrow mb-3">{{ t('articles_badge', 'INSIGHTS & ARCHITECTURE') }}</span>
        <h2 class="dc-heading mb-3">{{ t('articles_title', 'Engineering Articles') }}</h2>
        <p class="dc-subheading">
          {{ t('articles_subtitle', 'Technical deep-dives into backend resilience, database optimization, and modern frontend design.') }}
        </p>
      </div>

      <!-- Filter & Search Bar (only shown when articles exist) -->
      <div v-if="articles.length > 0" class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
        <div v-if="availableTags.length > 1" class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter articles by topic">
          <button
            v-for="tag in availableTags"
            :key="tag"
            type="button"
            role="tab"
            :aria-selected="activeTag === tag"
            @click="activeTag = tag"
            class="dc-filter-pill"
            :class="{ 'dc-filter-pill-active': activeTag === tag }"
          >
            {{ tag }}
          </button>
        </div>

        <div class="relative w-full md:w-72 md:ml-auto">
          <label for="article-search" class="sr-only">Search articles</label>
          <svg class="w-4 h-4 text-slate-400 dark:text-[#728091] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8" />
            <path d="m21 21-4.3-4.3" />
          </svg>
          <input
            id="article-search"
            v-model="searchQuery"
            type="text"
            placeholder="Search articles or topics..."
            class="dc-input pl-10 pr-9 py-2 text-xs sm:text-sm rounded-full"
          />
          <button
            v-if="searchQuery"
            type="button"
            @click="searchQuery = ''"
            aria-label="Clear article search"
            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 dark:hover:text-white cursor-pointer"
          >
            &times;
          </button>
        </div>
      </div>

      <!-- Articles Grid (6/page on lg+, 3/page on tablet & mobile) -->
      <Transition name="dc-fade-switch" mode="out-in">
        <div
          v-if="paginatedItems.length > 0"
          :key="`${activeTag}-${searchQuery.trim()}-${currentPage}`"
          class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
        >
          <ArticleCard
            v-for="(article, idx) in paginatedItems"
            :key="article.id || article.slug"
            v-reveal="idx * 50"
            :article="article"
            :is-amharic="isAmharic"
            :read-time-label="t('articles_read_time', 'min read')"
            @open-article="activeArticle = $event"
          />
        </div>

        <!-- Empty State -->
        <div v-else key="articles-empty" class="dc-card p-10 text-center max-w-md mx-auto">
          <p class="text-sm text-slate-600 dark:text-[#A1ACBA]">
            {{ articles.length === 0 ? 'No published engineering articles yet.' : 'No articles matched your filter or search.' }}
          </p>
          <button
            v-if="articles.length > 0"
            type="button"
            @click="resetFilters"
            class="dc-btn-secondary mt-4 text-xs py-2 px-4"
          >
            Reset Filters
          </button>
        </div>
      </Transition>

      <!-- Reusable Pagination -->
      <Pagination
        v-if="totalItems > 0"
        :current-page="currentPage"
        :total-pages="totalPages"
        :total-items="totalItems"
        :start-item="startItem"
        :end-item="endItem"
        item-label="articles"
        aria-label="Articles pagination"
        @update:page="handlePageChange"
      />
    </div>

    <!-- Article Detail Modal -->
    <Transition name="dc-modal-fade">
      <div
        v-if="activeArticle"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 overflow-y-auto"
        role="dialog"
        aria-modal="true"
        aria-labelledby="article-modal-title"
      >
        <div class="fixed inset-0 bg-[#080D14]/80 backdrop-blur-sm" @click="activeArticle = null"></div>

        <div class="dc-modal-panel relative z-10 w-full max-w-2xl rounded-2xl bg-white dark:bg-[#0D1420] border border-slate-200 dark:border-slate-700/45 shadow-2xl overflow-hidden max-h-[88vh] flex flex-col">
          <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700/35 flex items-center justify-between gap-3">
            <span class="font-mono text-[11px] uppercase tracking-wider text-[#0E9AA7] dark:text-[#24C9CF]">
              <template v-if="activeArticle.read_time">{{ activeArticle.read_time }} {{ t('articles_read_time', 'min read') }}</template>
              <template v-if="activeArticle.read_time && (activeArticle.published_label || activeArticle.date)"> &middot; </template>
              <template v-if="activeArticle.published_label || activeArticle.date">{{ activeArticle.published_label || activeArticle.date }}</template>
            </span>
            <button
              type="button"
              @click="activeArticle = null"
              aria-label="Close article"
              class="w-8 h-8 rounded-full flex items-center justify-center text-slate-500 hover:text-[#0B1220] dark:hover:text-[#F4F7FA] hover:bg-slate-100 dark:hover:bg-white/[0.06] transition-colors duration-[180ms] cursor-pointer"
            >
              &times;
            </button>
          </div>

          <div class="p-6 sm:p-8 overflow-y-auto space-y-5">
            <div v-if="activeArticle.thumbnail_url || activeArticle.thumbnail" class="aspect-[16/9] w-full rounded-xl overflow-hidden bg-[#080D14]">
              <OptimizedImage
                :src="activeArticle.thumbnail_url || activeArticle.thumbnail"
                :alt="isAmharic && activeArticle.title_am ? activeArticle.title_am : activeArticle.title"
                :width="800"
                :height="450"
                sizes="(max-width: 768px) 92vw, 672px"
                fit="cover"
                position="center"
                custom-class="w-full h-full"
              />
            </div>

            <h3 id="article-modal-title" class="font-display text-xl sm:text-2xl font-bold text-[#0B1220] dark:text-[#F4F7FA] leading-tight">
              {{ isAmharic && activeArticle.title_am ? activeArticle.title_am : activeArticle.title }}
            </h3>

            <div v-if="Array.isArray(activeArticle.tags) && activeArticle.tags.length" class="flex flex-wrap gap-1.5">
              <span v-for="tag in activeArticle.tags" :key="tag" class="dc-tag">
                {{ tag }}
              </span>
            </div>

            <p class="text-sm sm:text-base text-slate-700 dark:text-[#E5ECF2] leading-[1.75]">
              {{ isAmharic && activeArticle.summary_am ? activeArticle.summary_am : activeArticle.summary }}
            </p>

            <div v-if="activeArticle.content" class="pt-4 border-t border-slate-200 dark:border-slate-700/35 text-sm text-slate-600 dark:text-[#A1ACBA] leading-[1.8] whitespace-pre-line">
              {{ activeArticle.content }}
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </section>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import ArticleCard from './ArticleCard.vue'
import OptimizedImage from './OptimizedImage.vue'
import Pagination from './Pagination.vue'
import { usePagination } from '../composables/usePagination'
import { useI18n } from '../composables/useI18n'

const props = defineProps({
  articles: {
    type: Array,
    default: () => [],
  },
})

const { t, isAmharic } = useI18n()
const sectionRef = ref(null)
const activeArticle = ref(null)
const activeTag = ref('All')
const searchQuery = ref('')
const isDesktop = ref(typeof window !== 'undefined' ? window.innerWidth >= 1024 : true)

const perPage = computed(() => (isDesktop.value ? 6 : 3))

const availableTags = computed(() => {
  const tags = new Set(['All'])
  ;(props.articles || []).forEach((a) => {
    if (Array.isArray(a.tags)) {
      a.tags.forEach((tag) => {
        if (tag && typeof tag === 'string') tags.add(tag.trim())
      })
    }
  })
  return Array.from(tags)
})

const filteredArticles = computed(() => {
  let list = props.articles || []

  if (activeTag.value !== 'All') {
    list = list.filter((a) =>
      Array.isArray(a.tags) && a.tags.some((tag) => tag.toLowerCase() === activeTag.value.toLowerCase())
    )
  }

  if (searchQuery.value.trim()) {
    const q = searchQuery.value.trim().toLowerCase()
    list = list.filter((a) => {
      return (
        a.title?.toLowerCase().includes(q) ||
        a.title_am?.toLowerCase().includes(q) ||
        a.summary?.toLowerCase().includes(q) ||
        a.summary_am?.toLowerCase().includes(q) ||
        (Array.isArray(a.tags) && a.tags.some((tag) => tag.toLowerCase().includes(q)))
      )
    })
  }

  return list
})

const resetFilters = () => {
  activeTag.value = 'All'
  searchQuery.value = ''
}

const {
  currentPage,
  totalItems,
  totalPages,
  startItem,
  endItem,
  paginatedItems,
  goToPage,
} = usePagination(filteredArticles, {
  perPage,
  resetSources: [activeTag, searchQuery],
})

const handlePageChange = (page) => {
  goToPage(page)
  sectionRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' })
}

let mq = null
const updateViewport = () => {
  isDesktop.value = mq ? mq.matches : window.innerWidth >= 1024
}

const onKeydown = (e) => {
  if (e.key === 'Escape' && activeArticle.value) {
    activeArticle.value = null
  }
}

onMounted(() => {
  if (window.matchMedia) {
    mq = window.matchMedia('(min-width: 1024px)')
    isDesktop.value = mq.matches
    mq.addEventListener('change', updateViewport)
  }
  window.addEventListener('keydown', onKeydown)
})

onUnmounted(() => {
  if (mq) mq.removeEventListener('change', updateViewport)
  window.removeEventListener('keydown', onKeydown)
})
</script>
