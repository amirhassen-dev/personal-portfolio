import { reactive, computed, toRefs } from 'vue'
import { api } from '../services/api'

const defaultProfile = {
  brand_name: 'DEV.CRAFT',
  developer_name: 'Amir Hassen',
  status_badge: 'Available for opportunities',
  tagline: 'FULL-STACK DEVELOPER',
  hero_title: 'Building Digital Experiences That Matter',
  hero_subtitle: "I'm a passionate full-stack developer who builds robust backend architectures and modern user interfaces using Laravel, Vue.js, and MySQL. I turn ideas into reliable, scalable digital experiences.",
  about_heading: 'About Me',
  about_lead: 'Bridging reliable backend architecture with clean, modern user interfaces.',
  about_bio: '',
  avatar_url: '',
  cv_url: '/api/v1/download-cv',
  email: '',
  github_url: '',
  linkedin_url: '',
  telegram_url: '',
  twitter_url: '',
  stats: [],
}

// Reactive Singleton Store State
const state = reactive({
  profile: { ...defaultProfile },
  projects: [],
  skills: [],
  experiences: [],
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
      if (state.profile.developer_name && state.profile.brand_name) {
        document.title = `${state.profile.brand_name} | ${state.profile.developer_name}`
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
