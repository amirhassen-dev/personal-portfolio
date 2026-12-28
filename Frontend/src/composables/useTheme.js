import { ref, computed } from 'vue'

const THEME_STORAGE_KEY = 'theme'
// Shared reactive theme state across all components
const theme = ref('dark')

export function useTheme() {
  const isDark = computed(() => theme.value === 'dark')

  const applyTheme = (newTheme, withTransition = false) => {
    theme.value = newTheme
    const root = document.documentElement

    if (withTransition) {
      root.classList.add('theme-transition')
      if (applyTheme._timer) {
        window.clearTimeout(applyTheme._timer)
      }
      applyTheme._timer = window.setTimeout(() => {
        root.classList.remove('theme-transition')
      }, 400)
    }

    if (newTheme === 'dark') {
      root.classList.add('dark')
      root.classList.remove('light')
    } else {
      root.classList.remove('dark')
      root.classList.add('light')
    }

    try {
      localStorage.setItem(THEME_STORAGE_KEY, newTheme)
    } catch (err) {
      console.warn('Unable to persist theme to localStorage', err)
    }

    // Synchronize browser header theme-color
    const metaThemeColor = document.querySelector('meta[name="theme-color"]')
    if (metaThemeColor) {
      metaThemeColor.setAttribute('content', newTheme === 'dark' ? '#080D14' : '#F8FAFC')
    }
  }

  const toggleTheme = () => {
    const next = theme.value === 'dark' ? 'light' : 'dark'
    applyTheme(next, true)
  }

  const initTheme = () => {
    let saved = null
    try {
      saved = localStorage.getItem(THEME_STORAGE_KEY)
    } catch (err) {
      console.warn('Unable to access localStorage', err)
    }

    if (saved === 'light' || saved === 'dark') {
      applyTheme(saved, false)
    } else {
      // Default to dark theme for DEV.CRAFT portfolio
      applyTheme('dark', false)
    }
  }

  return {
    theme,
    isDark,
    toggleTheme,
    initTheme,
    setTheme: (t) => applyTheme(t, true),
  }
}
