/**
 * Progressive-enhancement scroll reveal directive (v-reveal).
 *
 * - Content stays fully visible by default (never hidden if JS fails or IO is absent).
 * - Respects prefers-reduced-motion.
 * - Elements already visible inside the viewport on mount stay visible without flashing.
 * - Triggers once and immediately disconnects its IntersectionObserver.
 *
 * Usage:
 *   v-reveal            -> default entrance
 *   v-reveal="120"      -> 120ms stagger delay (capped at 280ms)
 */

const observers = new WeakMap()
const timers = new WeakMap()

const prefersReducedMotion = () =>
  typeof window !== 'undefined' &&
  window.matchMedia &&
  window.matchMedia('(prefers-reduced-motion: reduce)').matches

export const revealDirective = {
  mounted(el, binding) {
    if (prefersReducedMotion() || typeof IntersectionObserver === 'undefined') {
      return
    }

    const rect = el.getBoundingClientRect()
    const viewportHeight = window.innerHeight || document.documentElement.clientHeight

    // Leave elements already in or above the viewport untouched (zero flash, zero LCP delay)
    if (rect.top < viewportHeight * 0.94) {
      return
    }

    const rawDelay = Number(binding.value)
    const delay = Number.isFinite(rawDelay) && rawDelay > 0 ? Math.min(rawDelay, 280) : 0
    if (delay > 0) {
      el.style.transitionDelay = `${delay}ms`
    }

    const readyClass = binding.modifiers?.fade ? 'dc-reveal-fade-ready' : 'dc-reveal-ready'
    el.classList.add(readyClass)

    const observer = new IntersectionObserver(
      (entries) => {
        for (const entry of entries) {
          if (entry.isIntersecting) {
            el.classList.add('dc-reveal-in')
            el.classList.remove(readyClass)
            observer.disconnect()
            observers.delete(el)
            // Remove reveal transition class and inline delay after completion so card hover transitions remain snappy
            const timerId = window.setTimeout(() => {
              el.classList.remove('dc-reveal-in')
              el.style.transitionDelay = ''
              timers.delete(el)
            }, 560 + delay)
            timers.set(el, timerId)
            break
          }
        }
      },
      {
        threshold: 0.04,
        rootMargin: '0px 0px -16px 0px',
      }
    )

    observer.observe(el)
    observers.set(el, observer)
  },

  unmounted(el) {
    const observer = observers.get(el)
    if (observer) {
      observer.disconnect()
      observers.delete(el)
    }
    const timerId = timers.get(el)
    if (timerId) {
      window.clearTimeout(timerId)
      timers.delete(el)
    }
  },
}
