<template>
  <section id="testimonials" class="dc-section dc-section-alt scroll-mt-20">
    <div class="dc-container">
      <div class="relative rounded-3xl p-6 sm:p-10 lg:p-12 border border-slate-200 dark:border-slate-700/35 bg-white/70 dark:bg-[#080D14]/70 overflow-hidden">
        <div
          aria-hidden="true"
          class="pointer-events-none absolute -bottom-24 left-1/2 -translate-x-1/2 w-[70%] h-48 rounded-full opacity-[0.07] dark:opacity-[0.12] blur-[80px]"
          style="background: radial-gradient(circle, #36D6B0 0%, #24C9CF 45%, transparent 75%);"
        ></div>

        <div class="relative z-10">
          <!-- Header -->
          <div v-reveal class="text-center max-w-2xl mx-auto mb-10">
            <span class="dc-eyebrow mb-3 justify-center">{{ t('testimonials_badge', 'TESTIMONIALS') }}</span>
            <h2 class="dc-heading mb-3">{{ t('testimonials_title', 'What Collaborators & Advisors Say') }}</h2>
            <p class="dc-subheading">
              {{ t('testimonials_subtitle', 'Feedback from project teammates, peer reviewers, and advisors. Attribution labels are editable in the Admin CMS.') }}
            </p>
          </div>

          <!-- Mobile horizontal snap carousel, 3-card grid on md+ -->
          <template v-if="testimonials.length > 0">
            <div v-reveal="40" class="flex md:grid md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 overflow-x-auto md:overflow-visible snap-x snap-mandatory pb-2 md:pb-0 -mx-2 px-2 md:mx-0 md:px-0">
              <TestimonialCard
                v-for="item in visibleTestimonials"
                :key="item.id || item.name"
                :item="item"
                :is-amharic="isAmharic"
                class="min-w-[85%] sm:min-w-[70%] md:min-w-0 snap-center shrink-0 md:shrink"
              />
            </div>

            <div class="md:hidden mt-3 text-center">
              <span class="font-mono text-[10px] text-slate-500 dark:text-[#728091]">
                Swipe to read all {{ visibleTestimonials.length }} testimonials &rarr;
              </span>
            </div>

            <div v-if="testimonials.length > INITIAL_COUNT" class="mt-8 flex flex-col items-center gap-2">
              <button
                type="button"
                @click="toggleExpanded"
                class="dc-btn-secondary text-xs py-2.5 px-5"
              >
                <span v-if="remainingCount > 0">View More ({{ remainingCount }} more)</span>
                <span v-else>Show Less</span>
              </button>
              <span class="font-mono text-[11px] text-slate-500 dark:text-[#728091]">
                Showing {{ visibleTestimonials.length }} of {{ testimonials.length }} testimonials
              </span>
            </div>
          </template>

          <div v-else class="py-10 text-center">
            <p class="text-sm text-slate-500 dark:text-[#A1ACBA]">
              Verified collaborator and advisor testimonials will appear here once published.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import TestimonialCard from './TestimonialCard.vue'
import { useI18n } from '../composables/useI18n'

const props = defineProps({
  testimonials: {
    type: Array,
    default: () => [],
  },
})

const { t, isAmharic } = useI18n()

const INITIAL_COUNT = 3
const visibleCount = ref(INITIAL_COUNT)

watch(
  () => props.testimonials.length,
  (len) => {
    if (visibleCount.value > len && len >= INITIAL_COUNT) {
      visibleCount.value = len
    }
  }
)

const visibleTestimonials = computed(() => props.testimonials.slice(0, visibleCount.value))
const remainingCount = computed(() => Math.max(0, props.testimonials.length - visibleCount.value))

const toggleExpanded = () => {
  if (remainingCount.value > 0) {
    visibleCount.value = Math.min(visibleCount.value + 3, props.testimonials.length)
  } else {
    visibleCount.value = INITIAL_COUNT
  }
}
</script>
