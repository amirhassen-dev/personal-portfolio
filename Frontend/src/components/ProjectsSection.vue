<template>
  <section id="projects" ref="sectionRef" class="dc-section scroll-mt-20">
    <div class="dc-container">
      <!-- Header -->
      <div v-reveal class="max-w-2xl mb-10">
        <span class="dc-eyebrow mb-3">{{ t('projects_badge', 'SELECTED WORK') }}</span>
        <h2 class="dc-heading mb-3">{{ t('projects_title', 'Featured Projects') }}</h2>
        <p class="dc-subheading">
          {{ t('projects_subtitle', 'Full-stack web, mobile, and ML systems designed from requirements specs through deployment.') }}
        </p>
      </div>

      <!-- Filter Bar & Search -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
        <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter projects by category">
          <button
            v-for="cat in categories"
            :key="cat"
            type="button"
            role="tab"
            :aria-selected="activeCategory === cat"
            @click="activeCategory = cat"
            class="dc-filter-pill"
            :class="{ 'dc-filter-pill-active': activeCategory === cat }"
          >
            {{ cat }}
          </button>
        </div>

        <div class="relative w-full md:w-72">
          <label for="project-search" class="sr-only">Search projects</label>
          <svg class="w-4 h-4 text-slate-400 dark:text-[#728091] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8" />
            <path d="m21 21-4.3-4.3" />
          </svg>
          <input
            id="project-search"
            v-model="searchQuery"
            type="text"
            :placeholder="t('projects_search_placeholder', 'Search projects or stack...')"
            class="dc-input pl-10 pr-9 py-2 text-xs sm:text-sm rounded-full"
          />
          <button
            v-if="searchQuery"
            type="button"
            @click="searchQuery = ''"
            aria-label="Clear project search"
            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 dark:hover:text-white cursor-pointer"
          >
            &times;
          </button>
        </div>
      </div>

      <!-- Projects Grid with Smooth Filter & Pagination Transition -->
      <Transition name="dc-fade-switch" mode="out-in">
        <div
          v-if="paginatedItems.length > 0"
          :key="`${activeCategory}-${searchQuery.trim()}-${currentPage}`"
          class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
        >
          <ProjectCard
            v-for="(proj, idx) in paginatedItems"
            :key="proj.id || proj.slug"
            v-reveal="idx * 50"
            :project="proj"
            @open-case-study="$emit('open-case-study', $event)"
          />
        </div>

        <!-- Empty State -->
        <div v-else key="projects-empty" class="dc-card p-10 text-center max-w-md mx-auto">
          <h3 class="font-display text-base font-bold text-[#0B1220] dark:text-[#F4F7FA]">
            {{ projects.length === 0 ? 'No projects published yet' : t('projects_empty_title', 'No matching projects found') }}
          </h3>
          <p class="text-xs sm:text-sm text-slate-500 dark:text-[#A1ACBA] mt-1.5">
            {{ projects.length === 0 ? 'Projects added via the dashboard will appear here automatically.' : t('projects_empty_desc', 'Try a different keyword or reset the category filter.') }}
          </p>
          <button
            v-if="projects.length > 0"
            type="button"
            @click="resetFilters"
            class="dc-btn-secondary mt-4 text-xs py-2 px-4"
          >
            {{ t('projects_empty_reset', 'Reset Filters') }}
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
        item-label="projects"
        aria-label="Projects pagination"
        @update:page="handlePageChange"
      />
    </div>
  </section>
</template>

<script setup>
import { ref, computed } from 'vue'
import ProjectCard from './ProjectCard.vue'
import Pagination from './Pagination.vue'
import { usePagination } from '../composables/usePagination'
import { useI18n } from '../composables/useI18n'

const { t } = useI18n()

const props = defineProps({
  projects: {
    type: Array,
    default: () => [],
  },
})

defineEmits(['open-case-study'])

const sectionRef = ref(null)
const activeCategory = ref('All')
const searchQuery = ref('')

// Derive category pills dynamically from loaded projects so AI & ML, Mobile & Web, Full-Stack, etc. stay in sync with the CMS
const categories = computed(() => {
  const list = ['All', 'Featured']
  const seen = new Set(list.map((c) => c.toLowerCase()))
  ;(props.projects || []).forEach((p) => {
    const cat = p.category?.trim()
    if (cat && !seen.has(cat.toLowerCase())) {
      seen.add(cat.toLowerCase())
      list.push(cat)
    }
  })
  return list
})

const resetFilters = () => {
  searchQuery.value = ''
  activeCategory.value = 'All'
}

const filteredProjects = computed(() => {
  let list = [...(props.projects || [])]

  // Featured projects always surface first in their configured sort_order
  list.sort((a, b) => {
    if (Boolean(a.is_featured) !== Boolean(b.is_featured)) {
      return a.is_featured ? -1 : 1
    }
    return (Number(a.sort_order) || 999) - (Number(b.sort_order) || 999)
  })

  if (activeCategory.value === 'Featured') {
    list = list.filter((p) => Boolean(p.is_featured))
  } else if (activeCategory.value !== 'All') {
    list = list.filter((p) => p.category?.toLowerCase() === activeCategory.value.toLowerCase())
  }

  if (searchQuery.value.trim()) {
    const q = searchQuery.value.trim().toLowerCase()
    list = list.filter((p) => {
      return (
        p.title?.toLowerCase().includes(q) ||
        p.summary?.toLowerCase().includes(q) ||
        p.description?.toLowerCase().includes(q) ||
        p.category?.toLowerCase().includes(q) ||
        p.skills?.some((s) => (typeof s === 'object' ? s.name : s)?.toLowerCase().includes(q))
      )
    })
  }

  return list
})

const {
  currentPage,
  totalItems,
  totalPages,
  startItem,
  endItem,
  paginatedItems,
  goToPage,
} = usePagination(filteredProjects, {
  perPage: 6,
  resetSources: [activeCategory, searchQuery],
})

const handlePageChange = (page) => {
  goToPage(page)
  sectionRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' })
}
</script>
