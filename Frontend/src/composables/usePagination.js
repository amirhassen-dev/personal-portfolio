import { ref, computed, watch, unref } from 'vue'

/**
 * Reusable client-side pagination composable.
 * Supports reactive `items` and reactive `perPage`, automatic page-1 reset
 * when filters/search change, and safe clamping when item counts shrink.
 */
export function usePagination(items, options = {}) {
  const { perPage = 6, resetSources = [] } = options
  const currentPage = ref(1)

  const resolvedPerPage = computed(() => {
    const raw = Number(unref(perPage))
    return Number.isFinite(raw) && raw > 0 ? Math.floor(raw) : 6
  })

  const totalItems = computed(() => (Array.isArray(unref(items)) ? unref(items).length : 0))

  const totalPages = computed(() => {
    if (totalItems.value === 0) return 1
    return Math.ceil(totalItems.value / resolvedPerPage.value)
  })

  // Clamp page safely when total items or viewport perPage changes
  watch(totalPages, (maxPage) => {
    if (currentPage.value > maxPage) {
      currentPage.value = maxPage
    }
    if (currentPage.value < 1) {
      currentPage.value = 1
    }
  })

  // Reset to page 1 when filters or search change
  if (resetSources.length > 0) {
    watch(resetSources, () => {
      currentPage.value = 1
    })
  }

  const startIndex = computed(() => (currentPage.value - 1) * resolvedPerPage.value)

  const paginatedItems = computed(() => {
    const list = unref(items)
    if (!Array.isArray(list) || list.length === 0) return []
    return list.slice(startIndex.value, startIndex.value + resolvedPerPage.value)
  })

  const startItem = computed(() => (totalItems.value === 0 ? 0 : startIndex.value + 1))

  const endItem = computed(() =>
    Math.min(startIndex.value + resolvedPerPage.value, totalItems.value)
  )

  const goToPage = (page) => {
    const target = Number(page)
    if (!Number.isFinite(target)) return
    currentPage.value = Math.min(Math.max(Math.floor(target), 1), totalPages.value)
  }

  const nextPage = () => {
    if (currentPage.value < totalPages.value) {
      currentPage.value += 1
    }
  }

  const prevPage = () => {
    if (currentPage.value > 1) {
      currentPage.value -= 1
    }
  }

  const resetPage = () => {
    currentPage.value = 1
  }

  return {
    currentPage,
    totalItems,
    totalPages,
    startItem,
    endItem,
    paginatedItems,
    goToPage,
    nextPage,
    prevPage,
    resetPage,
  }
}
