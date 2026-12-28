/**
 * Validate and normalize external social/profile URLs.
 * Rejects unsafe schemes (e.g. javascript:, data:) and prepends https:// when omitted.
 */
export function normalizeSocialUrl(raw) {
  const value = (raw || '').trim()
  if (!value) return { ok: true, value: '' }

  if (/^[a-z][a-z0-9+.-]*:/i.test(value) && !/^https?:\/\//i.test(value)) {
    return { ok: false, error: 'Use an https:// or http:// URL.' }
  }

  const candidate = /^https?:\/\//i.test(value) ? value : `https://${value}`
  try {
    const parsed = new URL(candidate)
    if (!['http:', 'https:'].includes(parsed.protocol) || !parsed.hostname.includes('.')) {
      return { ok: false, error: 'Enter a valid URL (e.g. https://github.com/username).' }
    }
    return { ok: true, value: candidate }
  } catch {
    return { ok: false, error: 'Enter a valid URL (e.g. https://github.com/username).' }
  }
}

export function safeExternalUrl(raw) {
  const res = normalizeSocialUrl(raw)
  return res.ok && res.value ? res.value : ''
}

export function shortUrl(raw) {
  if (!raw) return ''
  return raw.replace(/^https?:\/\/(www\.)?/, '').replace(/\/$/, '')
}
