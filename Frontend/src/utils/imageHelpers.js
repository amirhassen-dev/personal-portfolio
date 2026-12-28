/**
 * Lightweight image optimization helpers.
 * Generates responsive srcset ONLY for CDNs known to support width/format params
 * (never invents URLs that could 404 for local /storage uploads).
 */

export function buildResponsiveSrcSet(src, widths = [480, 800, 1200]) {
  if (!src || typeof src !== 'string') return undefined

  try {
    const url = new URL(src, window.location.origin)
    if (url.hostname === 'images.unsplash.com') {
      return widths
        .map((w) => {
          const sized = new URL(url.toString())
          sized.searchParams.set('auto', 'format')
          sized.searchParams.set('fit', 'crop')
          sized.searchParams.set('w', String(w))
          sized.searchParams.set('q', '80')
          return `${sized.toString()} ${w}w`
        })
        .join(', ')
    }
  } catch {
    return undefined
  }

  return undefined
}

export function buildFormatSrcSet(src, format, widths = [480, 800, 1200]) {
  if (!src || typeof src !== 'string') return undefined

  try {
    const url = new URL(src, window.location.origin)
    if (url.hostname === 'images.unsplash.com') {
      return widths
        .map((w) => {
          const sized = new URL(url.toString())
          sized.searchParams.set('fm', format)
          sized.searchParams.set('fit', 'crop')
          sized.searchParams.set('w', String(w))
          sized.searchParams.set('q', format === 'avif' ? '65' : '78')
          return `${sized.toString()} ${w}w`
        })
        .join(', ')
    }
  } catch {
    return undefined
  }

  return undefined
}
