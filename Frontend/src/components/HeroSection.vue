<template>
  <section
    id="hero"
    class="relative min-h-[600px] lg:min-h-[680px] xl:min-h-[720px] pt-24 sm:pt-28 lg:pt-24 flex items-end overflow-x-clip overflow-y-hidden border-b border-slate-200/70 dark:border-white/[0.05] bg-[#F8FAFC] dark:bg-[#050C0F]"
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
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-6 items-end">

        <!-- LEFT COLUMN -->
        <div class="lg:col-span-6 pb-8 sm:pb-12 lg:pb-24 pt-6 flex flex-col items-start text-left">
          <p class="dc-hero-fade font-mono text-xs sm:text-[13px] font-medium uppercase tracking-[0.14em] text-[#0D9488] dark:text-[#36D6B0] mb-4 sm:mb-5">
            <span class="opacity-80 mr-1.5">//</span>
            <span>{{ isAmharic ? t('hero_tagline', 'FULL-STACK DEVELOPER') : 'FULL-STACK DEVELOPER' }}</span>
          </p>

          <h1
            class="dc-hero-fade font-display text-[42px] sm:text-6xl lg:text-[62px] xl:text-[68px] font-extrabold tracking-[-0.03em] leading-[1.03] text-[#0B1220] dark:text-[#F4F7FA] mb-6"
            style="animation-delay: 60ms;"
          >
            <template v-if="isAmharic">
              <span class="block">{{ developerName }}</span>
              <span class="block text-[#0E9AA7] dark:text-[#36D6B0] mt-1">{{ t('hero_title') }}</span>
            </template>
            <template v-else>
              <span class="block">Building</span>
              <span class="block">Digital</span>
              <span class="block text-[#0E9AA7] dark:text-[#36D6B0]">Experiences</span>
              <span class="block">That Matter</span>
            </template>
          </h1>

          <p
            class="dc-hero-fade text-sm sm:text-base lg:text-[17px] text-slate-600 dark:text-[#A1ACBA] leading-[1.65] max-w-[460px] mb-8"
            style="animation-delay: 120ms;"
          >
            {{ heroDescription }}
          </p>

          <div
            class="dc-hero-fade flex flex-wrap items-center gap-3.5 mb-8 w-full sm:w-auto"
            style="animation-delay: 180ms;"
          >
            <a
              href="#projects"
              @click.prevent="$emit('navigate-section', 'projects')"
              class="group/cta inline-flex items-center justify-center gap-2 px-7 py-3 rounded-full text-sm font-semibold bg-[#0E9AA7] hover:bg-[#0D9488] text-white dark:bg-[#36D6B0] dark:hover:bg-[#24C9CF] dark:text-[#051415] transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98] whitespace-nowrap w-full sm:w-auto"
            >
              <span>{{ t('hero_cta_projects', 'View Projects') }}</span>
              <span aria-hidden="true" class="transition-transform duration-200 group-hover/cta:translate-x-0.5">&rarr;</span>
            </a>

            <a
              href="#contact"
              @click.prevent="$emit('navigate-section', 'contact')"
              class="inline-flex items-center justify-center px-7 py-3 rounded-full text-sm font-semibold border border-slate-300 dark:border-[#36D6B0]/45 bg-white/70 dark:bg-[#081317]/60 text-[#0B1220] dark:text-[#F4F7FA] hover:border-[#0E9AA7] dark:hover:border-[#36D6B0] hover:bg-slate-100 dark:hover:bg-[#36D6B0]/10 transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98] whitespace-nowrap w-full sm:w-auto"
            >
              {{ t('hero_cta_contact', 'Get in Touch') }}
            </a>
          </div>

          <SocialLinks
            v-if="hasSocials"
            :profile="profile"
            size="lg"
            class="dc-hero-fade"
            style="animation-delay: 240ms;"
          />
        </div>

        <!-- RIGHT COLUMN: Smart Adaptive Portrait Stage -->
        <!-- Automatically adapts between:
             - 'cutout'     : transparent PNG/WebP -> seamless full-height cutout over teal arc
             - 'dark-blend' : dark-background portrait -> frameless feathered portrait
             - 'studio'     : bright-background / square headshot -> razor-sharp circular portrait inside teal arc -->
        <div class="dc-hero-portrait lg:col-span-6 relative flex flex-col items-center lg:items-end justify-end self-end w-full" style="animation-delay: 80ms;">

          <!-- MODE 1 & 2: Seamless Full-Height Cutout / Dark-Background Portrait -->
          <div
            v-if="avatarUrl && portraitMode !== 'studio'"
            class="relative w-full max-w-[460px] sm:max-w-[520px] lg:max-w-[580px] flex flex-col items-center lg:items-end"
          >
            <div class="relative z-10 w-full h-[380px] sm:h-[470px] lg:h-[580px] xl:h-[630px] flex items-end justify-center lg:justify-end">
              <OptimizedImage
                :src="avatarUrl"
                :alt="`${developerName} — Full-Stack Developer`"
                :width="900"
                :height="1100"
                sizes="(max-width: 640px) 92vw, (max-width: 1024px) 520px, 580px"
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
              class="relative z-30 w-full max-w-[340px] mb-8 lg:mb-0 lg:w-[320px] xl:w-[345px] lg:absolute lg:bottom-[5%] lg:-left-[18%] xl:-left-[22%]"
            />
          </div>

          <!-- MODE 3: Studio Circular Composition (for bright/light-background or close-up square photos — zero ugly box, zero cropped hair, crisp resolution!) -->
          <div
            v-else
            class="relative w-full max-w-[440px] lg:max-w-[500px] pb-10 sm:pb-12 lg:pb-16 flex flex-col items-center"
          >
            <!-- Clean circular portrait stage nestled right over the teal backdrop -->
            <div class="relative z-10 flex items-center justify-center">
              <!-- Delicate concentric accent ring -->
              <div
                aria-hidden="true"
                class="absolute -inset-4 rounded-full border border-[#36D6B0]/20"
              ></div>
              <div
                aria-hidden="true"
                class="absolute -inset-8 rounded-full border border-[#24C9CF]/10 hidden sm:block"
              ></div>

              <div class="w-[260px] h-[260px] sm:w-[310px] sm:h-[310px] lg:w-[340px] lg:h-[340px] xl:w-[360px] xl:h-[360px] rounded-full overflow-hidden bg-[#0D1420] ring-2 ring-[#36D6B0]/40 shadow-[0_24px_70px_-18px_rgba(0,0,0,0.65)]">
                <OptimizedImage
                  v-if="avatarUrl"
                  :src="avatarUrl"
                  :alt="`${developerName} — Full-Stack Developer`"
                  :width="460"
                  :height="460"
                  sizes="(max-width: 640px) 260px, (max-width: 1024px) 310px, 360px"
                  fit="cover"
                  position="top"
                  priority
                  custom-class="w-full h-full"
                  @load="analyzePortrait"
                >
                  <template #fallback>
                    <div class="w-full h-full flex flex-col items-center justify-center text-[#0E9AA7] dark:text-[#36D6B0]">
                      <span class="font-display text-6xl font-bold">AH</span>
                    </div>
                  </template>
                </OptimizedImage>
                <div v-else class="w-full h-full flex flex-col items-center justify-center text-[#0E9AA7] dark:text-[#36D6B0]">
                  <span class="font-display text-6xl font-bold">AH</span>
                  <span class="font-mono text-xs text-slate-500 dark:text-[#A1ACBA] mt-1">DEV.CRAFT</span>
                </div>
              </div>
            </div>

            <!-- Code Editor Card sits cleanly beneath portrait (never touches face or chin) -->
            <HeroCodeCard
              :name="developerName"
              class="relative z-20 -mt-5 sm:-mt-6 w-full max-w-[350px] sm:max-w-[375px] lg:-ml-16 xl:-ml-20"
            />
          </div>

        </div>

      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import SocialLinks from './SocialLinks.vue'
import OptimizedImage from './OptimizedImage.vue'
import HeroCodeCard from './HeroCodeCard.vue'
import { useI18n } from '../composables/useI18n'

const props = defineProps({
  profile: {
    type: Object,
    default: () => ({}),
  },
})

defineEmits(['navigate-page', 'navigate-section'])

const { t, isAmharic } = useI18n()

// Default to crisp 'studio' circle to prevent blurry white-box flash; auto-upgrades on load
const portraitMode = ref('studio')

const developerName = computed(() => {
  const raw = props.profile?.developer_name?.trim()
  if (!raw || raw.toLowerCase() === 'alex rivera' || raw.toLowerCase() === 'full-stack specialist') {
    return 'Amir Hassen'
  }
  return raw
})

const heroDescription = computed(() => {
  if (isAmharic.value) return t('hero_subtitle')
  const raw = props.profile?.hero_subtitle?.trim()
  if (!raw || raw.includes("Hi, I'm a developer who crafts") || raw.includes("I'm a passionate full-stack developer")) {
    return 'Crafting elegant solutions with modern technologies. Specialized in Laravel, Vue.js, and scalable web architecture.'
  }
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

// Inspect loaded photo's corners & dimensions so ANY uploaded image looks studio-grade automatically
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
      // Transparent PNG/WebP cutout: seamless full-height presentation matching the reference
      portraitMode.value = 'cutout'
    } else if (isHighRes && isTallPortrait && avgLum < 90) {
      // Dark-background high-res vertical portrait: frameless feathered edge blend
      portraitMode.value = 'dark-blend'
    } else {
      // Light/neutral background or close-up square photo: crisp studio circle (no blurry box, no faded hair)
      portraitMode.value = 'studio'
    }
  } catch {
    // Cross-origin canvas restriction: keep crisp studio circular portrait
    portraitMode.value = 'studio'
  }
}

const hasSocials = computed(() =>
  Boolean(props.profile?.github_url || props.profile?.linkedin_url || props.profile?.twitter_url || props.profile?.telegram_url)
)
</script>
