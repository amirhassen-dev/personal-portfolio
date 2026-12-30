<template>
  <header
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
    :class="
      isScrolled
        ? 'bg-[#F8FAFC]/90 dark:bg-[#080D14]/90 backdrop-blur-xl border-b border-slate-200/80 dark:border-slate-700/35 py-2.5'
        : 'bg-transparent py-4'
    "
  >
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 2xl:px-8">
      <div class="flex items-center justify-between gap-3 xl:gap-4">

        <!-- Brand Logo -->
        <a
          href="#hero"
          @click.prevent="handleNavClick({ id: 'home', type: 'page', page: 'home' })"
          class="flex items-center gap-2.5 shrink-0 whitespace-nowrap group cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400/70 rounded-lg"
        >
          <div class="relative w-8 h-8 rounded-lg bg-[#24C9CF]/15 border border-[#24C9CF]/40 flex items-center justify-center transition-colors group-hover:border-[#24C9CF]">
            <span class="w-2.5 h-2.5 rounded-full bg-[#24C9CF]"></span>
          </div>
          <span class="font-display text-[15px] sm:text-base font-bold tracking-[0.12em] text-[#0B1220] dark:text-[#F4F7FA] transition-colors">
            {{ brandName || 'AMIR.DEV' }}
          </span>
        </a>

        <!-- Desktop Navigation Links (Unified Glass Pill) -->
        <nav
          aria-label="Primary navigation"
          class="hidden lg:flex items-center gap-0.5 p-1 rounded-full shrink-0 bg-slate-200/70 dark:bg-[#0D1420]/90 border border-slate-300/70 dark:border-slate-700/35 backdrop-blur-xl transition-colors"
        >
          <button
            v-for="item in navLinks"
            :key="item.id"
            type="button"
            @click="handleNavClick(item)"
            :aria-current="isLinkActive(item) ? 'page' : undefined"
            class="dc-nav-link px-2.5 xl:px-3 py-1.5 text-[12px] xl:text-[13px] font-medium leading-none rounded-full whitespace-nowrap shrink-0 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#24C9CF]"
            :class="
              isLinkActive(item)
                ? 'dc-nav-link-active text-[#0B1220] dark:text-[#F4F7FA] bg-white dark:bg-[#152234] shadow-sm font-semibold'
                : 'text-slate-600 dark:text-[#A1ACBA] hover:text-[#0B1220] dark:hover:text-[#F4F7FA] hover:bg-white/60 dark:hover:bg-white/[0.04]'
            "
          >
            {{ item.name }}
          </button>
        </nav>

        <!-- Desktop Right Utility & Single Authentication Entry Point -->
        <div class="hidden lg:flex items-center gap-2 shrink-0">
          <!-- Toggles Cluster -->
          <div class="flex items-center gap-1.5">
            <LanguageToggle />
            <ThemeToggle />
          </div>

          <!-- Hairline Divider -->
          <span aria-hidden="true" class="h-5 w-px bg-slate-300/80 dark:bg-white/[0.1] mx-0.5 shrink-0"></span>

          <!-- Single Unified Login / Account Access Button (Unauthenticated) -->
          <button
            v-if="!isAuthenticated"
            type="button"
            @click="$emit('open-auth')"
            :title="t('nav_account_access', 'Login / Account Access')"
            :aria-label="t('nav_account_access', 'Login / Account Access')"
            class="h-8 px-3.5 rounded-full text-xs font-semibold whitespace-nowrap shrink-0 text-[#0B1220] dark:text-[#061318] bg-white dark:bg-[#24C9CF] hover:bg-slate-100 dark:hover:bg-[#36D6B0] border border-slate-300/80 dark:border-transparent transition-colors duration-200 flex items-center gap-1.5 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#24C9CF]"
          >
            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
              <polyline points="10 17 15 12 10 7" />
              <line x1="15" y1="12" x2="3" y2="12" />
            </svg>
            <span>{{ t('nav_login', 'Login') }}</span>
          </button>

          <!-- Authenticated Account Dropdown (Role detected automatically by backend) -->
          <div v-else ref="accountMenuRef" class="relative shrink-0">
            <button
              type="button"
              @click="accountMenuOpen = !accountMenuOpen"
              :aria-expanded="accountMenuOpen"
              class="h-8 pl-1.5 pr-2.5 rounded-full text-xs font-medium whitespace-nowrap shrink-0 bg-white/80 dark:bg-white/[0.05] hover:bg-white dark:hover:bg-white/[0.09] border border-slate-300/80 dark:border-white/[0.12] text-slate-800 dark:text-slate-100 transition-all duration-200 flex items-center gap-2 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400/70"
            >
              <span
                class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold"
                :class="
                  isAdmin
                    ? 'bg-cyan-500/20 text-cyan-700 dark:text-cyan-300 border border-cyan-500/30'
                    : 'bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30'
                "
              >
                {{ userInitial }}
              </span>
              <span class="max-w-[96px] truncate">{{ firstName }}</span>
              <svg class="w-3 h-3 text-slate-400 transition-transform" :class="{ 'rotate-180': accountMenuOpen }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 12 15 18 9" />
              </svg>
            </button>

            <transition
              enter-active-class="transition duration-150 ease-out"
              enter-from-class="opacity-0 translate-y-1 scale-95"
              enter-to-class="opacity-100 translate-y-0 scale-100"
              leave-active-class="transition duration-100 ease-in"
              leave-from-class="opacity-100 translate-y-0 scale-100"
              leave-to-class="opacity-0 translate-y-1 scale-95"
            >
              <div
                v-if="accountMenuOpen"
                class="absolute right-0 mt-2 w-56 rounded-2xl bg-white/95 dark:bg-[#0D1422]/95 border border-slate-200 dark:border-white/[0.1] backdrop-blur-xl shadow-2xl p-1.5 z-50"
              >
                <div class="px-3 py-2 border-b border-slate-100 dark:border-white/[0.07] mb-1">
                  <p class="text-xs font-semibold text-slate-900 dark:text-white truncate">{{ user?.name }}</p>
                  <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">{{ user?.email }}</p>
                  <span
                    class="inline-flex items-center mt-1.5 px-2 py-0.5 rounded-full text-[10px] font-mono uppercase tracking-wider border"
                    :class="
                      isAdmin
                        ? 'bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 border-cyan-500/30'
                        : 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border-emerald-500/30'
                    "
                  >
                    {{ isAdmin ? 'Administrator' : 'Client Account' }}
                  </span>
                </div>

                <button
                  type="button"
                  @click="openDashboardFromMenu"
                  class="w-full text-left px-3 py-2 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/[0.06] flex items-center gap-2 cursor-pointer transition-colors"
                >
                  <svg class="w-3.5 h-3.5 text-cyan-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="9" rx="1" />
                    <rect x="14" y="3" width="7" height="5" rx="1" />
                    <rect x="14" y="12" width="7" height="9" rx="1" />
                    <rect x="3" y="16" width="7" height="5" rx="1" />
                  </svg>
                  <span>{{ t('nav_dashboard', 'Dashboard') }}</span>
                </button>

                <button
                  type="button"
                  @click="handleSignOut"
                  class="w-full text-left px-3 py-2 rounded-xl text-xs font-medium text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 flex items-center gap-2 cursor-pointer transition-colors"
                >
                  <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    <polyline points="16 17 21 12 16 7" />
                    <line x1="21" y1="12" x2="9" y2="12" />
                  </svg>
                  <span>{{ t('nav_logout', 'Sign Out') }}</span>
                </button>
              </div>
            </transition>
          </div>

        </div>

        <!-- Mobile / Tablet Right Area -->
        <div class="flex items-center gap-2 lg:hidden shrink-0">
          <ThemeToggle size="sm" />

          <button
            type="button"
            @click="mobileMenuOpen = !mobileMenuOpen"
            class="inline-flex items-center justify-center w-9 h-9 rounded-full text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white bg-slate-200/70 dark:bg-white/[0.04] border border-slate-300/80 dark:border-white/[0.1] hover:border-slate-400/70 dark:hover:border-white/[0.2] focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400/70 transition-colors cursor-pointer"
            :aria-expanded="mobileMenuOpen"
            aria-label="Toggle menu"
          >
            <svg v-if="!mobileMenuOpen" class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round">
              <path d="M4 7h16M4 12h16M4 17h16" />
            </svg>
            <svg v-else class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round">
              <path d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

      </div>
    </div>

    <!-- Mobile / Tablet Navigation Drawer -->
    <transition
      enter-active-class="transition duration-[240ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
      enter-from-class="opacity-0 -translate-y-2 scale-[0.99]"
      enter-to-class="opacity-100 translate-y-0 scale-100"
      leave-active-class="transition duration-[180ms] ease-in"
      leave-from-class="opacity-100 translate-y-0 scale-100"
      leave-to-class="opacity-0 -translate-y-2 scale-[0.99]"
    >
      <div
        v-show="mobileMenuOpen"
        class="lg:hidden mt-2 mx-4 sm:mx-6 p-3 rounded-2xl bg-white/95 dark:bg-[#0B101A]/95 border border-slate-200/90 dark:border-white/[0.09] backdrop-blur-2xl shadow-2xl shadow-slate-900/15 dark:shadow-black/60 transition-colors"
      >
        <div class="flex flex-col gap-1">
          <button
            v-for="item in navLinks"
            :key="item.id"
            type="button"
            @click="handleNavClick(item)"
            class="text-left px-3.5 py-2.5 text-sm font-medium rounded-xl transition-colors"
            :class="
              isLinkActive(item)
                ? 'text-slate-900 dark:text-cyan-300 bg-slate-100 dark:bg-cyan-400/10 font-semibold'
                : 'text-slate-700 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100/70 dark:hover:bg-white/[0.05]'
            "
          >
            {{ item.name }}
          </button>

          <div class="my-2 border-t border-slate-200 dark:border-white/[0.08]"></div>

          <!-- Preferences Row -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
            <div class="flex items-center justify-between px-3.5 py-2 rounded-xl bg-slate-100/80 dark:bg-white/[0.03] border border-slate-200/80 dark:border-white/[0.07]">
              <span class="text-xs font-mono text-slate-600 dark:text-slate-400">Language</span>
              <LanguageToggle />
            </div>

            <div class="flex items-center justify-between px-3.5 py-2 rounded-xl bg-slate-100/80 dark:bg-white/[0.03] border border-slate-200/80 dark:border-white/[0.07]">
              <span class="text-xs font-mono text-slate-600 dark:text-slate-400">Theme</span>
              <ThemeToggle size="sm" />
            </div>
          </div>

          <!-- Single Unified Auth / Account Action -->
          <button
            v-if="!isAuthenticated"
            type="button"
            @click="mobileMenuOpen = false; $emit('open-auth')"
            class="w-full mt-1 py-2.5 px-3 rounded-xl text-xs font-semibold text-white dark:text-[#061318] bg-[#0B1220] dark:bg-[#24C9CF] hover:opacity-95 flex items-center justify-center gap-2 transition-opacity cursor-pointer"
          >
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
              <polyline points="10 17 15 12 10 7" />
              <line x1="15" y1="12" x2="3" y2="12" />
            </svg>
            <span>{{ t('nav_account_access', 'Login / Account Access') }}</span>
          </button>

          <div v-else class="grid grid-cols-2 gap-2 mt-1">
            <button
              type="button"
              @click="mobileMenuOpen = false; $emit('open-dashboard')"
              class="py-2.5 px-3 rounded-xl text-xs font-semibold text-[#0B1220] dark:text-[#F4F7FA] bg-slate-100 dark:bg-white/[0.05] border border-slate-200 dark:border-slate-700/40 flex items-center justify-center gap-1.5 cursor-pointer"
            >
              <span
                class="w-2 h-2 rounded-full"
                :class="isAdmin ? 'bg-[#24C9CF]' : 'bg-[#36D6B0]'"
              ></span>
              <span>{{ t('nav_dashboard', 'Dashboard') }}</span>
            </button>
            <button
              type="button"
              @click="handleSignOut"
              class="py-2.5 px-3 rounded-xl text-xs font-semibold text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/25 cursor-pointer"
            >
              {{ t('nav_logout', 'Sign Out') }}
            </button>
          </div>
        </div>
      </div>
    </transition>
  </header>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import ThemeToggle from './ThemeToggle.vue'
import LanguageToggle from './LanguageToggle.vue'
import { useI18n } from '../composables/useI18n'
import { useAuth } from '../composables/useAuth'

const { t } = useI18n()
const { user, isAuthenticated, isAdmin } = useAuth()

const props = defineProps({
  brandName: {
    type: String,
    default: 'AMIR.DEV',
  },
  currentPage: {
    type: String,
    default: 'home',
  },
  activeSection: {
    type: String,
    default: 'hero',
  },
})

const emit = defineEmits(['open-auth', 'open-dashboard', 'sign-out', 'navigate'])

const isScrolled = ref(false)
const mobileMenuOpen = ref(false)
const accountMenuOpen = ref(false)
const accountMenuRef = ref(null)

const firstName = computed(() => {
  const full = user.value?.name || user.value?.email || 'Account'
  return full.split(' ')[0]
})

const userInitial = computed(() => {
  return (user.value?.name || user.value?.email || 'U').charAt(0).toUpperCase()
})

const navLinks = computed(() => [
  { name: t('nav_home', 'Home'), id: 'home', type: 'page', page: 'home' },
  { name: t('nav_projects', 'Projects'), id: 'projects', type: 'section', target: 'projects' },
  { name: t('nav_skills', 'Skills'), id: 'skills', type: 'section', target: 'skills' },
  { name: t('nav_articles', 'Articles'), id: 'articles', type: 'section', target: 'articles' },
  { name: t('nav_testimonials', 'Testimonials'), id: 'testimonials', type: 'section', target: 'testimonials' },
  { name: t('nav_about', 'About'), id: 'about', type: 'section', target: 'about' },
  { name: t('nav_contact', 'Contact'), id: 'contact', type: 'section', target: 'contact' },
])

const isLinkActive = (item) => {
  if (item.type === 'page') {
    if (item.page === 'home') {
      return props.currentPage === 'home' && (!props.activeSection || props.activeSection === 'hero')
    }
  } else if (item.type === 'section') {
    if (props.currentPage === 'home') {
      if (item.target === 'about') {
        return props.activeSection === 'about' || props.activeSection === 'experience'
      }
      return props.activeSection === item.target
    }
    if (props.currentPage === 'about' && (item.target === 'about' || item.target === 'experience')) {
      return true
    }
  }
  return false
}

const handleNavClick = (item) => {
  mobileMenuOpen.value = false
  accountMenuOpen.value = false
  emit('navigate', item)
}

const openDashboardFromMenu = () => {
  accountMenuOpen.value = false
  emit('open-dashboard')
}

const handleSignOut = () => {
  accountMenuOpen.value = false
  mobileMenuOpen.value = false
  emit('sign-out')
}

const handleClickOutside = (event) => {
  if (accountMenuRef.value && !accountMenuRef.value.contains(event.target)) {
    accountMenuOpen.value = false
  }
}

const handleScroll = () => {
  isScrolled.value = window.scrollY > 25
}

onMounted(() => {
  window.addEventListener('scroll', handleScroll, { passive: true })
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll)
  document.removeEventListener('click', handleClickOutside)
})
</script>
