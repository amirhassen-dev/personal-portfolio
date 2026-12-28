import { ref } from 'vue'

const toasts = ref([])
let toastIdCounter = 0

export function useToast() {
  const removeToast = (id) => {
    toasts.value = toasts.value.filter((t) => t.id !== id)
  }

  const addToast = ({ type = 'info', title = '', message = '', duration = 4000 }) => {
    const id = ++toastIdCounter
    const toast = { id, type, title, message, duration }
    toasts.value.push(toast)

    if (duration > 0) {
      setTimeout(() => {
        removeToast(id)
      }, duration)
    }

    return id
  }

  const success = (message, title = 'ስኬታማ (Success)') => {
    return addToast({ type: 'success', title, message })
  }

  const error = (message, title = 'ስህተት (Error)') => {
    return addToast({ type: 'error', title, message, duration: 6000 })
  }

  const info = (message, title = 'መረጃ (Info)') => {
    return addToast({ type: 'info', title, message })
  }

  const warning = (message, title = 'ማስጠንቀቂያ (Warning)') => {
    return addToast({ type: 'warning', title, message, duration: 5000 })
  }

  return {
    toasts,
    addToast,
    removeToast,
    success,
    error,
    info,
    warning,
  }
}
