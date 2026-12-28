import { ref, reactive, computed, nextTick } from 'vue'

const currentRoute = reactive({
  path: window.location.pathname || '/',
  hash: window.location.hash || '',
  params: {},
})

const parseLocation = () => {
  const path = window.location.pathname || '/'
  const hash = window.location.hash || ''

  currentRoute.path = path
  currentRoute.hash = hash

  // Parse project slug if URL is /projects/:slug
  const projectMatch = path.match(/^\/projects\/([a-zA-Z0-9_-]+)/)
  if (projectMatch) {
    currentRoute.params = { slug: projectMatch[1] }
  } else {
    currentRoute.params = {}
  }
}

// Initial parse
parseLocation()

// Listen to browser forward/backward buttons
window.addEventListener('popstate', parseLocation)
window.addEventListener('hashchange', parseLocation)

export function useRouter() {
  const isAboutPage = computed(() => {
    return currentRoute.path === '/about' || currentRoute.hash === '#about' || currentRoute.hash === '#/about' || currentRoute.hash === '#experience'
  })

  const push = (target) => {
    if (typeof target === 'string') {
      if (target.startsWith('#')) {
        window.location.hash = target
        parseLocation()
        scrollToElement(target.replace('#', ''))
        return
      }

      window.history.pushState(null, '', target)
      parseLocation()

      if (target.includes('#')) {
        const hashPart = target.split('#')[1]
        nextTick(() => scrollToElement(hashPart))
      } else {
        window.scrollTo({ top: 0, behavior: 'smooth' })
      }
    }
  }

  const replace = (target) => {
    window.history.replaceState(null, '', target)
    parseLocation()
  }

  const scrollToElement = (id) => {
    const el = document.getElementById(id)
    if (el) {
      el.scrollIntoView({ behavior: 'smooth' })
    } else {
      window.scrollTo({ top: 0, behavior: 'smooth' })
    }
  }

  return {
    currentRoute,
    isAboutPage,
    push,
    replace,
    scrollToElement,
  }
}
