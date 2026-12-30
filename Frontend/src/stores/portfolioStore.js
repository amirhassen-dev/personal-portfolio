import { reactive, computed, toRefs } from 'vue'
import { api } from '../services/api'
import {
  defaultProfile,
  defaultProjects,
  defaultSkills,
  defaultExperiences,
} from '../data/fallbackData'

// Reactive Singleton Store State
const state = reactive({
  profile: { ...defaultProfile },
  projects: [...defaultProjects],
  skills: [...defaultSkills],
  experiences: [...defaultExperiences],
  loading: true,
  selectedProject: null,
  isAdminModalOpen: false,
  searchQuery: '',
  selectedCategory: 'All',
})

// Getters
const categories = computed(() => {
  const cats = new Set(['All'])
  state.projects.forEach((p) => {
    if (p.category) cats.add(p.category)
  })
  return Array.from(cats)
})

const filteredProjects = computed(() => {
  let list = state.projects

  if (state.selectedCategory && state.selectedCategory.toLowerCase() !== 'all') {
    list = list.filter(
      (p) => p.category?.toLowerCase() === state.selectedCategory.toLowerCase()
    )
  }

  if (state.searchQuery.trim()) {
    const q = state.searchQuery.trim().toLowerCase()
    list = list.filter((p) => {
      const matchTitle = p.title?.toLowerCase().includes(q)
      const matchSummary = p.summary?.toLowerCase().includes(q)
      const matchDesc = p.description?.toLowerCase().includes(q)
      const matchCategory = p.category?.toLowerCase().includes(q)
      const matchSkills = p.skills?.some((s) => s.name?.toLowerCase().includes(q))
      return matchTitle || matchSummary || matchDesc || matchCategory || matchSkills
    })
  }

  return list
})

// Auth state is managed exclusively by useAuth() with server-verified sessions

// Actions
const fetchPortfolioData = async () => {
  try {
    const [profileRes, projectsRes, skillsRes] = await Promise.allSettled([
      api.getProfile(),
      api.getProjects(),
      api.getSkills(),
    ])

    if (profileRes.status === 'fulfilled' && profileRes.value.data?.data) {
      const data = profileRes.value.data.data
      if (data.profile) {
        state.profile = { ...defaultProfile, ...data.profile }
      }
      if (Array.isArray(data.experiences) && data.experiences.length > 0) {
        state.experiences = data.experiences
      }
      if (state.profile.developer_name) {
        document.title = `${state.profile.developer_name} — Full-Stack Software Engineer | Portfolio`
      }
    }

    if (projectsRes.status === 'fulfilled' && projectsRes.value.data?.data) {
      const fetched = projectsRes.value.data.data
      if (Array.isArray(fetched) && fetched.length > 0) {
        state.projects = fetched
      }
    }

    if (skillsRes.status === 'fulfilled' && skillsRes.value.data?.data) {
      const fetched = skillsRes.value.data.data
      if (Array.isArray(fetched) && fetched.length > 0) {
        state.skills = fetched
      }
    }
  } catch (err) {
    console.warn('Backend connection warning; running with resilient fallback data:', err)
  } finally {
    state.loading = false
  }
}

const setSearchQuery = (query) => {
  state.searchQuery = query
}

const setSelectedCategory = (category) => {
  state.selectedCategory = category
}

const openCaseStudy = (project) => {
  state.selectedProject = project
}

const closeCaseStudy = () => {
  state.selectedProject = null
}

const openAdminModal = () => {
  state.isAdminModalOpen = true
}

const closeAdminModal = () => {
  state.isAdminModalOpen = false
}

export function usePortfolioStore() {
  return {
    ...toRefs(state),
    categories,
    filteredProjects,
    fetchPortfolioData,
    setSearchQuery,
    setSelectedCategory,
    openCaseStudy,
    closeCaseStudy,
    openAdminModal,
    closeAdminModal,
  }
}
