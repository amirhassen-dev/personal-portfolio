<template>
  <section
    id="hero"
    class="relative min-h-[640px] lg:min-h-[700px] xl:min-h-[740px] pt-24 sm:pt-28 lg:pt-24 flex items-end overflow-x-clip overflow-y-hidden border-b border-slate-200/70 dark:border-white/[0.05] bg-[#F8FAFC] dark:bg-[#050C0F]"
  >
    <!-- Atmospheric Dark-to-Teal Backdrop & Clean Geometric Vector Shapes -->
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
      <div
        class="absolute -right-[10%] top-[-12%] w-[72%] h-[125%] rounded-full opacity-[0.14] dark:opacity-100"
        style="background: radial-gradient(circle at 65% 48%, rgba(22, 128, 122, 0.42) 0%, rgba(10, 56, 58, 0.28) 38%, rgba(5, 12, 15, 0) 70%);"
      ></div>

      <svg
        class="absolute right-0 bottom-0 h-full w-full lg:w-[68%] opacity-[0.18] dark:opacity-90"
        viewBox="0 0 900 720"
        preserveAspectRatio="xMaxYMax slice"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
      >
        <defs>
          <linearGradient id="heroCurveBack" x1="150" y1="0" x2="880" y2="700" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#0B3B3D" stop-opacity="0.7" />
            <stop offset="55%" stop-color="#0D4F50" stop-opacity="0.35" />
            <stop offset="100%" stop-color="#050C0F" stop-opacity="0" />
          </linearGradient>
          <linearGradient id="heroDiscGrad" x1="420" y1="220" x2="720" y2="620" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#36D6B0" stop-opacity="0.72" />
            <stop offset="55%" stop-color="#1E8E8A" stop-opacity="0.45" />
            <stop offset="100%" stop-color="#07191B" stop-opacity="0" />
          </linearGradient>
          <linearGradient id="heroRibbonGrad" x1="450" y1="120" x2="900" y2="480" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#0B4647" stop-opacity="0.85" />
            <stop offset="60%" stop-color="#115E59" stop-opacity="0.32" />
            <stop offset="100%" stop-color="#050C0F" stop-opacity="0" />
          </linearGradient>
        </defs>
        <path d="M900 0C680 90 480 280 390 720H900V0Z" fill="url(#heroCurveBack)" />
        <circle cx="575" cy="495" r="245" fill="url(#heroDiscGrad)" />
        <path d="M900 60C740 165 565 305 460 720H540C650 355 775 210 900 135V60Z" fill="url(#heroRibbonGrad)" />
      </svg>

      <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#F8FAFC] dark:from-[#080D14] to-transparent"></div>
    </div>

    <!-- Foreground Grid -->
    <div class="dc-container relative z-10 w-full">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-end">

        <!-- LEFT COLUMN -->
        <div class="lg:col-span-7 pb-8 sm:pb-12 lg:pb-20 pt-6 flex flex-col items-start text-left">
          <!-- Experience Badge -->
          <div class="dc-hero-fade inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#36D6B0]/10 border border-[#0D9488]/30 dark:border-[#36D6B0]/35 text-[#0D9488] dark:text-[#36D6B0] font-mono text-[11px] sm:text-xs font-medium mb-5">
            <span class="relative flex h-2 w-2 shrink-0">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#36D6B0] opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2 w-2 bg-[#0D9488] dark:bg-[#36D6B0]"></span>
            </span>
            <span>{{ isAmharic ? t('hero_status') : experienceBadge }}</span>
          </div>

          <!-- Display Name & Full Role Headline -->
          <h1
            class="dc-hero-fade font-display text-[42px] sm:text-6xl lg:text-[62px] xl:text-[68px] font-extrabold tracking-[-0.03em] leading-[1.03] text-[#0B1220] dark:text-[#F4F7FA] mb-3"
            style="animation-delay: 50ms;"
          >
            {{ developerName }}
          </h1>

          <p
            class="dc-hero-fade font-display text-lg sm:text-xl lg:text-2xl font-bold text-[#0E9AA7] dark:text-[#36D6B0] leading-snug mb-5"
            style="animation-delay: 90ms;"
          >
            {{ isAmharic ? t('hero_tagline') : roleHeadline }}
          </p>

          <!-- Value Proposition Subtitle -->
          <p
            class="dc-hero-fade text-sm sm:text-base lg:text-[17px] text-slate-600 dark:text-[#A1ACBA] leading-[1.65] max-w-[560px] mb-6"
            style="animation-delay: 130ms;"
          >
            {{ heroDescription }}
          </p>

          <!-- Education & Location Metadata -->
          <div
            class="dc-hero-fade flex flex-col sm:flex-row sm:flex-wrap gap-y-2 gap-x-5 text-xs sm:text-[13px] text-slate-600 dark:text-[#A1ACBA] mb-8"
            style="animation-delay: 165ms;"
          >
            <span class="inline-flex items-center gap-2">
              <svg class="w-4 h-4 text-[#0E9AA7] dark:text-[#24C9CF] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                <path d="M6 12v5c3 3 9 3 12 0v-5" />
              </svg>
              <span>B.Sc. in Software Engineering (4th Year), Wollo University — Ethiopia</span>
            </span>
            <span class="inline-flex items-center gap-2">
              <svg class="w-4 h-4 text-[#0D9488] dark:text-[#36D6B0] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                <circle cx="12" cy="10" r="3" />
              </svg>
              <span>Dessie, Ethiopia (Open to Remote &amp; On-Site Internships / Projects)</span>
            </span>
          </div>

          <!-- 3 Primary CTAs -->
          <div
            class="dc-hero-fade flex flex-wrap items-center gap-3 mb-7 w-full sm:w-auto"
            style="animation-delay: 200ms;"
          >
            <a
              href="#projects"
              @click.prevent="$emit('navigate-section', 'projects')"
              class="group/cta inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full text-sm font-semibold bg-[#0E9AA7] hover:bg-[#0D9488] text-white dark:bg-[#36D6B0] dark:hover:bg-[#24C9CF] dark:text-[#051415] transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98] whitespace-nowrap w-full sm:w-auto"
            >
              <span>{{ t('hero_cta_projects', 'View My Projects') }}</span>
              <span aria-hidden="true" class="transition-transform duration-200 group-hover/cta:translate-x-0.5">&rarr;</span>
            </a>

            <a
              :href="cvDownloadUrl"
              target="_blank"
              rel="noopener noreferrer"
              class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full text-sm font-semibold border border-slate-300 dark:border-white/20 bg-white/80 dark:bg-white/[0.04] text-[#0B1220] dark:text-[#F4F7FA] hover:border-[#0E9AA7] dark:hover:border-[#24C9CF] hover:bg-slate-100 dark:hover:bg-white/[0.08] transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98] whitespace-nowrap w-full sm:w-auto"
            >
              <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                <polyline points="7 10 12 15 17 10" />
                <line x1="12" y1="15" x2="12" y2="3" />
              </svg>
              <span>{{ t('hero_cta_cv', 'Download CV') }}</span>
            </a>

            <a
              href="#contact"
              @click.prevent="$emit('navigate-section', 'contact')"
              class="inline-flex items-center justify-center px-6 py-3 rounded-full text-sm font-semibold border border-slate-300 dark:border-[#36D6B0]/45 bg-white/60 dark:bg-[#081317]/60 text-[#0B1220] dark:text-[#F4F7FA] hover:border-[#0E9AA7] dark:hover:border-[#36D6B0] hover:bg-slate-100 dark:hover:bg-[#36D6B0]/10 transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98] whitespace-nowrap w-full sm:w-auto"
            >
              {{ t('hero_cta_contact', 'Get in Touch') }}
            </a>
          </div>

          <!-- Social Links + Direct Email & Copy-to-Clipboard -->
          <div
            class="dc-hero-fade flex flex-wrap items-center gap-3"
            style="animation-delay: 240ms;"
          >
            <SocialLinks v-if="hasSocials" :profile="profile" size="md" />

            <div
              v-if="emailAddress"
              class="inline-flex items-center gap-1 rounded-full pl-3.5 pr-1 py-1 border border-slate-300 dark:border-white/15 bg-white/80 dark:bg-white/[0.03]"
            >
              <a
                :href="`mailto:${emailAddress}`"
                class="inline-flex items-center gap-1.5 text-xs font-mono text-slate-700 dark:text-[#E5ECF2] hover:text-[#0E9AA7] dark:hover:text-[#36D6B0] transition-colors"
                title="Send email to Amir Hassen"
              >
                <TechIcons name="email" custom-class="w-3.5 h-3.5 shrink-0" />
                <span>{{ emailAddress }}</span>
              </a>
              <button
                type="button"
                @click="copyEmail"
                :aria-label="emailCopied ? 'Email copied' : 'Copy email address'"
                :title="emailCopied ? 'Copied!' : 'Copy email'"
                class="w-7 h-7 rounded-full inline-flex items-center justify-center text-slate-500 dark:text-[#A1ACBA] hover:text-[#0E9AA7] dark:hover:text-[#36D6B0] hover:bg-slate-100 dark:hover:bg-white/[0.08] transition-colors cursor-pointer"
              >
                <svg v-if="emailCopied" class="w-3.5 h-3.5 text-[#0D9488] dark:text-[#36D6B0]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <polyline points="20 6 9 17 4 12" />
                </svg>
                <svg v-else class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="9" y="9" width="13" height="13" rx="2" ry="2" />
                  <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- RIGHT COLUMN: Smart Adaptive Portrait Stage -->
        <div class="dc-hero-portrait lg:col-span-5 relative flex flex-col items-center lg:items-end justify-end self-end w-full" style="animation-delay: 80ms;">

          <!-- MODE 1 & 2: Seamless Full-Height Cutout / Dark-Background Portrait -->
          <div
            v-if="avatarUrl && portraitMode !== 'studio'"
            class="relative w-full max-w-[440px] sm:max-w-[480px] lg:max-w-[520px] flex flex-col items-center lg:items-end"
          >
            <div class="relative z-10 w-full h-[360px] sm:h-[440px] lg:h-[540px] xl:h-[590px] flex items-end justify-center lg:justify-end">
              <OptimizedImage
                :src="avatarUrl"
                :alt="`${developerName} — Full-Stack Software Engineer`"
                :width="900"
                :height="1100"
                sizes="(max-width: 640px) 92vw, (max-width: 1024px) 480px, 520px"
                fit="contain"
                position="bottom"
                priority
                :custom-class="portraitMode === 'cutout' ? 'w-auto h-auto max-w-full max-h-full block' : 'w-auto h-auto max-w-full max-h-full block hero-portrait-mask'"
                @load="analyzePortrait"
              >
                <template #fallback>
                  <div class="w-64 h-64 rounded-full bg-[#0D1420] border border-[#36D6B0]/30 flex items-center justify-center text-[#36D6B0] font-display text-5xl font-bold mb-10">
                    AH
                  </div>
                </template>
              </OptimizedImage>

              <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#F8FAFC] dark:from-[#080D14] to-transparent z-20"
              ></div>
            </div>

            <HeroCodeCard
              :name="developerName"
              class="relative z-30 w-full max-w-[350px] mb-8 lg:mb-0 lg:w-[330px] xl:w-[360px] lg:absolute lg:bottom-[5%] lg:-left-[10%]"
            />
          </div>

          <!-- MODE 3: Studio Circular Monogram / Portrait Stage -->
          <div
            v-else
            class="relative w-full max-w-[420px] lg:max-w-[460px] pb-10 sm:pb-12 lg:pb-16 flex flex-col items-center"
          >
            <div class="relative z-10 flex items-center justify-center">
              <div
                aria-hidden="true"
                class="absolute -inset-4 rounded-full border border-[#36D6B0]/20"
              ></div>
              <div
                aria-hidden="true"
                class="absolute -inset-8 rounded-full border border-[#24C9CF]/10 hidden sm:block"
              ></div>

              <div class="w-[240px] h-[240px] sm:w-[290px] sm:h-[290px] lg:w-[310px] lg:h-[310px] xl:w-[335px] xl:h-[335px] rounded-full overflow-hidden bg-gradient-to-br from-[#0F242B] via-[#0D1420] to-[#081018] ring-2 ring-[#36D6B0]/40 shadow-[0_24px_70px_-18px_rgba(0,0,0,0.65)]">
                <OptimizedImage
                  v-if="avatarUrl"
                  :src="avatarUrl"
                  :alt="`${developerName} — Full-Stack Software Engineer`"
                  :width="460"
                  :height="460"
                  sizes="(max-width: 640px) 240px, (max-width: 1024px) 290px, 335px"
                  fit="cover"
                  position="top"
                  priority
                  custom-class="w-full h-full"
                  @load="analyzePortrait"
                >
                  <template #fallback>
                    <div class="w-full h-full flex flex-col items-center justify-center text-[#36D6B0] px-6 text-center">
                      <span class="font-display text-6xl font-extrabold tracking-tight">AH</span>
                      <span class="font-mono text-[11px] uppercase tracking-[0.2em] text-[#A1ACBA] mt-2">Amir Hassen Yimer</span>
                    </div>
                  </template>
                </OptimizedImage>
                <div v-else class="w-full h-full flex flex-col items-center justify-center text-[#36D6B0] px-6 text-center">
                  <span class="font-display text-6xl sm:text-7xl font-extrabold tracking-tight bg-gradient-to-br from-[#36D6B0] to-[#24C9CF] bg-clip-text text-transparent">AH</span>
                  <span class="font-mono text-[11px] uppercase tracking-[0.18em] text-[#E5ECF2] mt-2">Amir Hassen Yimer</span>
                  <span class="font-mono text-[10px] text-[#728091] mt-1">Wollo University · SWE</span>
                </div>
              </div>
            </div>

            <HeroCodeCard
              :name="developerName"
              class="relative z-20 -mt-5 sm:-mt-6 w-full max-w-[355px] sm:max-w-[385px]"
            />
          </div>

        </div>

      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, computed, watch, onUnmounted } from 'vue'
import SocialLinks from './SocialLinks.vue'
import TechIcons from './TechIcons.vue'
import OptimizedImage from './OptimizedImage.vue'
import HeroCodeCard from './HeroCodeCard.vue'
import { api } from '../services/api'
import { useI18n } from '../composables/useI18n'
import { useToast } from '../composables/useToast'

const props = defineProps({
  profile: {
    type: Object,
    default: () => ({}),
  },
})

defineEmits(['navigate-page', 'navigate-section'])

const { t, isAmharic } = useI18n()
const toast = useToast()
const cvDownloadUrl = api.getDownloadCvUrl()

const portraitMode = ref('studio')
const emailCopied = ref(false)
let copyTimer = null

const developerName = computed(() => {
  const raw = props.profile?.developer_name?.trim()
  if (!raw || raw.toLowerCase() === 'alex rivera' || raw.toLowerCase() === 'full-stack specialist') {
    return 'Amir Hassen'
  }
  return raw
})

const roleHeadline = computed(() => {
  const raw = props.profile?.tagline?.trim()
  if (!raw || raw.includes('// SPECIALIST')) {
    return 'Full-Stack Software Engineer | 4th-Year Software Engineering Student'
  }
  return raw
})

const experienceBadge = computed(() =>
  props.profile?.experience_badge || '1+ Year of Hands-On Software Engineering Experience'
)

const heroDescription = computed(() => {
  if (isAmharic.value) return t('hero_subtitle')
  const raw = props.profile?.hero_subtitle?.trim()
  if (!raw || raw.includes("Hi, I'm a developer who crafts") || raw.includes("I'm a passionate full-stack developer")) {
    return 'Building scalable web applications, mobile platforms, and AI-powered systems with Laravel, Vue, React, FastAPI, and Flutter.'
  }
  return raw
})

const emailAddress = computed(() => {
  const raw = props.profile?.email?.trim()
  if (!raw || raw === 'hello@developer.com') return 'amirhassen2025@gmail.com'
  return raw
})

const avatarUrl = computed(() => {
  const url = props.profile?.avatar_url?.trim()
  if (!url || url.includes('photo-1534528741775')) return ''
  return url
})

watch(avatarUrl, () => {
  portraitMode.value = 'studio'
})

const copyEmail = async () => {
  if (!emailAddress.value) return
  try {
    await navigator.clipboard.writeText(emailAddress.value)
    emailCopied.value = true
    toast.success(`Copied ${emailAddress.value} to clipboard.`, 'Email Copied')
    if (copyTimer) clearTimeout(copyTimer)
    copyTimer = setTimeout(() => {
      emailCopied.value = false
    }, 2200)
  } catch {
    toast.info(`Email: ${emailAddress.value}`, 'Copy Unavailable')
  }
}

const analyzePortrait = (event) => {
  const img = event?.target
  if (!img || !img.naturalWidth || !img.naturalHeight) return

  const w = img.naturalWidth
  const h = img.naturalHeight
  const isTallPortrait = h >= w * 1.08
  const isHighRes = Math.max(w, h) >= 600

  try {
    const canvas = document.createElement('canvas')
    canvas.width = 24
    canvas.height = 24
    const ctx = canvas.getContext('2d', { willReadFrequently: true })
    if (!ctx) return

    ctx.drawImage(img, 0, 0, 24, 24)
    const sampleCoords = [
      [1, 1],
      [22, 1],
      [1, 10],
      [22, 10],
    ]

    let transparentCount = 0
    let luminanceSum = 0

    for (const [x, y] of sampleCoords) {
      const [r, g, b, a] = ctx.getImageData(x, y, 1, 1).data
      if (a < 40) transparentCount++
      luminanceSum += 0.299 * r + 0.587 * g + 0.114 * b
    }

    const avgLum = luminanceSum / sampleCoords.length

    if (transparentCount >= 2) {
      portraitMode.value = 'cutout'
    } else if (isHighRes && isTallPortrait && avgLum < 90) {
      portraitMode.value = 'dark-blend'
    } else {
      portraitMode.value = 'studio'
    }
  } catch {
    portraitMode.value = 'studio'
  }
}

const hasSocials = computed(() =>
  Boolean(props.profile?.github_url || props.profile?.linkedin_url || props.profile?.twitter_url || props.profile?.telegram_url)
)

onUnmounted(() => {
  if (copyTimer) clearTimeout(copyTimer)
})
</script>
