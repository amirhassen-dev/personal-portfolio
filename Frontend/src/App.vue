<template>
  <div class="relative min-h-screen bg-[#F8FAFC] dark:bg-[#080D14] text-[#0B1220] dark:text-[#F4F7FA] overflow-x-hidden">
    <!-- Subtle editorial grid background -->
    <div class="fixed inset-0 bg-grid-pattern opacity-60 pointer-events-none"></div>

    <!-- Loading State -->
    <div v-if="loading" class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-[#F8FAFC] dark:bg-[#080D14]">
      <div class="w-8 h-8 rounded-full border-2 border-[#24C9CF]/25 border-t-[#24C9CF] animate-spin"></div>
      <p class="mt-3 font-mono text-xs text-slate-500 dark:text-[#728091] tracking-wider uppercase">
        Loading DEV.CRAFT
      </p>
    </div>

    <!-- Main Content -->
    <div v-else class="relative z-10 flex flex-col min-h-screen">
      
      <!-- Sticky Navigation Bar -->
      <Navbar
        :brand-name="currentProfile.brand_name"
        :current-page="currentPage"
        :active-section="activeSection"
        @open-auth="openAuthModal('login')"
        @open-dashboard="openRoleDashboard"
        @sign-out="handleGlobalSignOut"
        @navigate="handleNavigation"
      />

      <!-- Dynamic Page Views with Smooth Page Transition -->
      <main class="flex-grow">
        <transition name="page-fade" mode="out-in">
          
          <!-- HOME PAGE VIEW -->
          <div v-if="currentPage === 'home'" key="home-page">
            
            <!-- Hero Section (Profile photo as main visual element) -->
            <HeroSection
              :profile="currentProfile"
              @navigate-page="switchToPage"
              @navigate-section="scrollToSection"
            />

            <!-- Statistics Section (verified data or factual live counts) -->
            <StatsSection
              :stats="currentProfile.stats"
              :projects-count="projects.length"
              :skills-count="skills.length"
              :articles-count="articles.length"
              :experiences-count="experiences.length"
            />

            <!-- Featured Projects with Reactive Filtering -->
            <ProjectsSection
              :projects="projects"
              @open-case-study="openCaseStudy"
            />

            <!-- Tech Stack Grid -->
            <TechStackSection :skills="skills" />

            <!-- Engineering Articles / Tech Blog -->
            <ArticlesSection :articles="articles" />

            <!-- Testimonials & Client Reviews -->
            <TestimonialsSection :testimonials="testimonials" />

            <!-- About Section -->
            <AboutSection
              :profile="currentProfile"
              :skills="skills"
              :experiences="experiences"
              @open-about-page="switchToPage('about')"
              @navigate-section="scrollToSection"
            />

            <!-- Hire Me & Contact Section -->
            <ContactSection
              :profile="currentProfile"
              @navigate-page="switchToPage"
              @open-client-dashboard="openRoleDashboard"
            />

          </div>

          <!-- DEDICATED ABOUT PAGE VIEW -->
          <div v-else-if="currentPage === 'about'" key="about-page">
            <AboutPage
              :profile="currentProfile"
              :experiences="experiences"
              @navigate-page="switchToPage"
              @navigate-section="handleAboutSectionNavigation"
            />
          </div>

        </transition>
      </main>

      <!-- Minimal Footer -->
      <Footer
        :brand-name="currentProfile.brand_name"
        :developer-name="currentProfile.developer_name"
        :profile="currentProfile"
        @navigate="handleNavigation"
      />

      <!-- Case Study Modal (FR-02) -->
      <CaseStudyModal
        :project="selectedProject"
        @close="closeCaseStudy"
      />

      <!-- Unified Login / Password Reset Modal (Automatic Role Detection) -->
      <AuthModal
        :is-open="isAuthModalOpen"
        :initial-mode="authModalMode"
        :initial-email="authResetEmail"
        :initial-token="authResetToken"
        @close="isAuthModalOpen = false"
        @authenticated="handleAuthenticated"
      />

      <!-- Admin Management Portal Modal (RBAC Verified) -->
      <AdminModal
        v-if="isAdmin"
        :is-open="isAdminModalOpen"
        :current-profile="currentProfile"
        :projects="projects"
        :skills="skills"
        :experiences="experiences"
        @close="closeAdminModal"
        @signed-out="handleGlobalSignOut"
        @refresh-data="loadAllData"
      />

      <!-- Authenticated Client Workspace Modal (RBAC Verified) -->
      <ClientDashboardModal
        :is-open="isClientDashboardOpen"
        @close="closeClientDashboard"
        @require-auth="isClientDashboardOpen = false; openAuthModal('login')"
        @signed-out="handleGlobalSignOut"
      />

      <!-- Global Glassmorphic Toast Notification System -->
      <ToastContainer />

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue'
import { api } from './services/api'
import { useTheme } from './composables/useTheme'
import { useAuth } from './composables/useAuth'
import { useToast } from './composables/useToast'

import Navbar from './components/Navbar.vue'
import AuthModal from './components/AuthModal.vue'
import HeroSection from './components/HeroSection.vue'
import StatsSection from './components/StatsSection.vue'
import ProjectsSection from './components/ProjectsSection.vue'
import TechStackSection from './components/TechStackSection.vue'
import ArticlesSection from './components/ArticlesSection.vue'
import TestimonialsSection from './components/TestimonialsSection.vue'
import AboutSection from './components/AboutSection.vue'
import AboutPage from './components/AboutPage.vue'
import ContactSection from './components/ContactSection.vue'
import CaseStudyModal from './components/CaseStudyModal.vue'
import AdminModal from './components/AdminModal.vue'
import ClientDashboardModal from './components/ClientDashboardModal.vue'
import ToastContainer from './components/ToastContainer.vue'
import Footer from './components/Footer.vue'

const loading = ref(true)
const profile = ref({})
const experiences = ref([])
const projects = ref([])
const skills = ref([])
const articles = ref([])
const testimonials = ref([])

const currentPage = ref('home')
const activeSection = ref('hero')
const selectedProject = ref(null)

const isAuthModalOpen = ref(false)
const authModalMode = ref('login')
const authResetEmail = ref('')
const authResetToken = ref('')
const isAdminModalOpen = ref(false)
const isClientDashboardOpen = ref(false)

const toast = useToast()
const {
  isAuthenticated,
  isAdmin,
  authChecked,
  initAuth,
  logout,
  handleUnauthorized,
} = useAuth()

const openAuthModal = (mode = 'login', email = '', token = '') => {
  authModalMode.value = mode
  authResetEmail.value = email
  authResetToken.value = token
  isAuthModalOpen.value = true
}

const openRoleDashboard = () => {
  if (!isAuthenticated.value) {
    openAuthModal('login')
    return
  }
  if (isAdmin.value) {
    isClientDashboardOpen.value = false
    isAdminModalOpen.value = true
    window.location.hash = '#admin-dashboard'
  } else {
    isAdminModalOpen.value = false
    isClientDashboardOpen.value = true
    window.location.hash = '#client-dashboard'
  }
}

const handleAuthenticated = (authData) => {
  isAuthModalOpen.value = false
  const roleName = authData?.role
  if (roleName === 'admin' || authData?.redirect_to === 'admin-dashboard') {
    toast.success('Signed in as Administrator.', 'Welcome back')
    isClientDashboardOpen.value = false
    isAdminModalOpen.value = true
    window.location.hash = '#admin-dashboard'
  } else {
    toast.success('Signed in to your Client Workspace.', 'Welcome back')
    isAdminModalOpen.value = false
    isClientDashboardOpen.value = true
    window.location.hash = '#client-dashboard'
  }
}

const closeAdminModal = () => {
  isAdminModalOpen.value = false
  if (window.location.hash.toLowerCase().startsWith('#admin-dashboard')) {
    window.location.hash = '#hero'
  }
}

const closeClientDashboard = () => {
  isClientDashboardOpen.value = false
  if (window.location.hash.toLowerCase().startsWith('#client-dashboard')) {
    window.location.hash = '#hero'
  }
}

const handleGlobalSignOut = async () => {
  await logout()
  isAdminModalOpen.value = false
  isClientDashboardOpen.value = false
  if (['#admin-dashboard', '#client-dashboard'].some((h) => window.location.hash.toLowerCase().startsWith(h))) {
    window.location.hash = '#hero'
  }
  toast.info('Your session has been ended safely.', 'Signed Out')
}

// Minimal authentic identity defaults (backend profile_settings always overrides)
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

const currentProfile = computed(() => {
  return { ...defaultProfile, ...profile.value }
})

const updatePageMetaTitle = () => {
  const brand = currentProfile.value.brand_name || 'DEV.CRAFT'
  const devName = currentProfile.value.developer_name || 'Full-Stack Developer'
  if (currentPage.value === 'about') {
    document.title = `About & Experience | ${brand} - ${devName}`
  } else {
    document.title = `${brand} | ${devName}`
  }
}

const openCaseStudy = (proj) => {
  selectedProject.value = proj
  if (proj?.slug) {
    window.location.hash = `#project-${proj.slug}`
    document.title = `${proj.title} | ${currentProfile.value.brand_name || 'DEV.CRAFT'} Case Study`
  }
}

const closeCaseStudy = () => {
  selectedProject.value = null
  if (window.location.hash.startsWith('#project-')) {
    window.location.hash = '#projects'
  }
  updatePageMetaTitle()
}

// Page Navigation handling
const switchToPage = (pageName) => {
  currentPage.value = pageName
  if (pageName === 'about') {
    window.location.hash = '#about'
    window.scrollTo({ top: 0, behavior: 'smooth' })
  } else {
    window.location.hash = '#hero'
    window.scrollTo({ top: 0, behavior: 'smooth' })
  }
}

// Scroll to section on home page
const scrollToSection = (sectionId) => {
  if (currentPage.value !== 'home') {
    currentPage.value = 'home'
    nextTick(() => {
      scrollToElement(sectionId)
    })
  } else {
    scrollToElement(sectionId)
  }
}

const scrollToElement = (id) => {
  const el = document.getElementById(id)
  if (el) {
    el.scrollIntoView({ behavior: 'smooth' })
    window.location.hash = `#${id}`
  } else {
    window.scrollTo({ top: 0, behavior: 'smooth' })
  }
}

// Handle navigation events from Navbar & Footer
const handleNavigation = (item) => {
  if (item.type === 'page') {
    switchToPage(item.page)
  } else if (item.type === 'section') {
    if (item.target === 'experience') {
      // Experience timeline is on the About Page
      if (currentPage.value !== 'about') {
        currentPage.value = 'about'
        window.location.hash = '#experience'
        nextTick(() => {
          scrollToElement('experience')
        })
      } else {
        scrollToElement('experience')
      }
    } else {
      // Home sections: hero, projects, skills, contact
      scrollToSection(item.target)
    }
  }
}

// Handle section navigation inside About page
const handleAboutSectionNavigation = (target) => {
  if (target === 'contact' || target === 'projects') {
    scrollToSection(target)
  } else if (target === 'experience') {
    scrollToElement('experience')
  }
}

// Sync current page with browser URL hash
const syncHashWithState = () => {
  const rawHash = window.location.hash
  const rawHashLower = rawHash.toLowerCase()
  const hash = rawHashLower

  if (rawHashLower.startsWith('#reset-password')) {
    const query = rawHash.split('?')[1] || ''
    const params = new URLSearchParams(query)
    openAuthModal('reset', params.get('email') || '', params.get('token') || '')
    return
  }

  if (rawHashLower === '#login') {
    if (isAuthenticated.value) {
      openRoleDashboard()
    } else {
      openAuthModal('login')
    }
    return
  }

  if (rawHashLower.startsWith('#admin-dashboard')) {
    if (!authChecked.value) return
    if (!isAuthenticated.value) {
      isAdminModalOpen.value = false
      openAuthModal('login')
      return
    }
    if (!isAdmin.value) {
      isAdminModalOpen.value = false
      toast.error('Access denied. Administrator role is required.', 'Unauthorized')
      openRoleDashboard()
      return
    }
    isClientDashboardOpen.value = false
    isAdminModalOpen.value = true
    return
  }

  if (rawHashLower.startsWith('#client-dashboard')) {
    if (!authChecked.value) return
    if (!isAuthenticated.value) {
      isClientDashboardOpen.value = false
      openAuthModal('login')
      return
    }
    isAdminModalOpen.value = false
    isClientDashboardOpen.value = true
    return
  }

  if (hash.startsWith('#project-')) {
    const slug = hash.replace('#project-', '')
    const found = projects.value.find((p) => p.slug?.toLowerCase() === slug)
    if (found) {
      selectedProject.value = found
      document.title = `${found.title} | ${currentProfile.value.brand_name || 'DEV.CRAFT'} Case Study`
      return
    }
  }

  if (hash === '#about' || hash === '#/about') {
    currentPage.value = 'about'
    updatePageMetaTitle()
  } else if (hash === '#experience') {
    currentPage.value = 'about'
    updatePageMetaTitle()
    nextTick(() => {
      scrollToElement('experience')
    })
  } else if (hash === '#projects' || hash === '#skills' || hash === '#articles' || hash === '#testimonials' || hash === '#contact') {
    currentPage.value = 'home'
    updatePageMetaTitle()
    nextTick(() => {
      const section = hash.replace('#', '')
      scrollToElement(section)
    })
  } else {
    currentPage.value = 'home'
    updatePageMetaTitle()
  }
}

// Active section observer on scroll
const updateActiveSectionOnScroll = () => {
  if (currentPage.value === 'about') {
    const expEl = document.getElementById('experience')
    if (expEl) {
      const rect = expEl.getBoundingClientRect()
      if (rect.top <= 200 && rect.bottom >= 200) {
        activeSection.value = 'experience'
        return
      }
    }
    activeSection.value = 'about'
    return
  }

  // On Home page, check sections
  const sections = ['contact', 'about', 'testimonials', 'articles', 'skills', 'projects', 'hero']
  for (const sId of sections) {
    const el = document.getElementById(sId)
    if (el) {
      const rect = el.getBoundingClientRect()
      if (rect.top <= 250) {
        activeSection.value = sId
        return
      }
    }
  }
  activeSection.value = 'hero'
}

// Load all dynamic data from Laravel Backend API (Zero Hardcoding)
const loadAllData = async (updatedProfile = null) => {
  if (updatedProfile && typeof updatedProfile === 'object') {
    profile.value = { ...profile.value, ...updatedProfile }
  }

  try {
    const [profileRes, projectsRes, skillsRes, articlesRes, testimonialsRes] = await Promise.allSettled([
      api.getProfile(),
      api.getProjects(),
      api.getSkills(),
      api.getArticles(),
      api.getTestimonials(),
    ])

    if (profileRes.status === 'fulfilled' && profileRes.value.data?.data) {
      const data = profileRes.value.data.data
      if (data.profile) {
        profile.value = data.profile
      }
      if (Array.isArray(data.experiences)) {
        experiences.value = data.experiences
      }

      if (profile.value.developer_name && profile.value.brand_name) {
        document.title = `${profile.value.brand_name} | ${profile.value.developer_name}`
      }
    }

    if (projectsRes.status === 'fulfilled' && projectsRes.value.data?.data) {
      const fetchedProjects = projectsRes.value.data.data
      if (Array.isArray(fetchedProjects)) {
        projects.value = fetchedProjects
      }
    }

    if (skillsRes.status === 'fulfilled' && skillsRes.value.data?.data) {
      const fetchedSkills = skillsRes.value.data.data
      if (Array.isArray(fetchedSkills)) {
        skills.value = fetchedSkills
      }
    }

    if (articlesRes.status === 'fulfilled' && Array.isArray(articlesRes.value.data?.data)) {
      articles.value = articlesRes.value.data.data
    }

    if (testimonialsRes.status === 'fulfilled' && Array.isArray(testimonialsRes.value.data?.data)) {
      testimonials.value = testimonialsRes.value.data.data
    }
  } catch (err) {
    console.warn('Backend API connection warning (running with fallback state):', err)
  } finally {
    loading.value = false
    nextTick(() => {
      syncHashWithState()
    })
  }
}

const { initTheme } = useTheme()

// Window focus handler to sync frontend immediately if MySQL was modified in another tab
const handleWindowFocus = () => {
  loadAllData()
}

let syncTimer = null

const onSessionExpired = () => {
  handleUnauthorized()
  isAdminModalOpen.value = false
  isClientDashboardOpen.value = false
  toast.warning('Your session expired. Please sign in again.', 'Session Expired')
  openAuthModal('login')
}

onMounted(async () => {
  initTheme()
  window.addEventListener('hashchange', syncHashWithState)
  window.addEventListener('scroll', updateActiveSectionOnScroll, { passive: true })
  window.addEventListener('focus', handleWindowFocus)
  window.addEventListener('auth:unauthorized', onSessionExpired)

  // Hydrate server-verified RBAC session and portfolio data in parallel
  await Promise.all([initAuth(), loadAllData()])
  syncHashWithState()

  // Periodic background sync every 20 seconds to guarantee live database consistency
  syncTimer = setInterval(() => {
    loadAllData()
  }, 20000)

  // Track anonymized page visit once per session (Visitor Analytics)
  try {
    const sessionVisited = sessionStorage.getItem('portfolio_visited')
    if (!sessionVisited) {
      api.recordVisit(window.location.pathname + (window.location.hash || ''))
      sessionStorage.setItem('portfolio_visited', 'true')
    }
  } catch (e) {
    // Silent fallback
  }
})

onUnmounted(() => {
  window.removeEventListener('hashchange', syncHashWithState)
  window.removeEventListener('scroll', updateActiveSectionOnScroll)
  window.removeEventListener('focus', handleWindowFocus)
  window.removeEventListener('auth:unauthorized', onSessionExpired)
  if (syncTimer) clearInterval(syncTimer)
})
</script>
