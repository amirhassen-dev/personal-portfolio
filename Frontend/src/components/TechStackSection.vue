<template>
  <section id="skills" class="dc-section dc-section-alt scroll-mt-20">
    <div class="dc-container">
      <!-- Header -->
      <div v-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
        <div class="max-w-xl">
          <span class="dc-eyebrow mb-3">{{ t('skills_badge', 'TECHNICAL SKILLS') }}</span>
          <h2 class="dc-heading mb-3">{{ t('skills_title', 'Technical Skills & Stack') }}</h2>
          <p class="dc-subheading">
            {{ t('skills_subtitle', 'Production technologies and workflows across backend APIs, frontend & mobile apps, databases, AI/ML, and deployment.') }}
          </p>
        </div>

        <!-- Category Filters -->
        <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter technologies by category">
          <button
            v-for="cat in categories"
            :key="cat.id"
            type="button"
            role="tab"
            :aria-selected="activeCategory === cat.id"
            @click="activeCategory = cat.id"
            class="dc-filter-pill"
            :class="{ 'dc-filter-pill-active': activeCategory === cat.id }"
          >
            {{ cat.name }}
          </button>
        </div>
      </div>

      <!-- Smooth Category Switch Transition -->
      <Transition name="dc-fade-switch" mode="out-in">
        <!-- Empty State -->
        <div v-if="skills.length === 0" key="skills-empty" class="dc-card p-10 text-center max-w-md mx-auto">
          <p class="text-sm text-slate-600 dark:text-[#A1ACBA]">
            No technologies added yet.
          </p>
        </div>

        <!-- Categorized Skill Cards (No Fake Percentage Bars) -->
        <div v-else-if="activeCategory === 'all'" key="skills-grouped" class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div
            v-for="(group, idx) in groupedSkills"
            :key="group.id"
            v-reveal="idx * 55"
            class="dc-card p-6 flex flex-col"
          >
            <div class="flex items-center gap-3 mb-5">
              <div class="w-10 h-10 rounded-xl bg-[#24C9CF]/10 border border-[#24C9CF]/25 text-[#0E9AA7] dark:text-[#24C9CF] flex items-center justify-center shrink-0">
                <svg v-if="group.id === 'backend'" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="2" y="3" width="20" height="7" rx="2" />
                  <rect x="2" y="14" width="20" height="7" rx="2" />
                  <line x1="6" y1="6.5" x2="6.01" y2="6.5" />
                  <line x1="6" y1="17.5" x2="6.01" y2="17.5" />
                </svg>
                <svg v-else-if="group.id === 'frontend'" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <polyline points="16 18 22 12 16 6" />
                  <polyline points="8 6 2 12 8 18" />
                </svg>
                <svg v-else-if="group.id === 'database'" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <ellipse cx="12" cy="5" rx="9" ry="3" />
                  <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3" />
                  <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5" />
                </svg>
                <svg v-else class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
                </svg>
              </div>
              <div>
                <h3 class="font-display text-base font-bold text-[#0B1220] dark:text-[#F4F7FA]">
                  {{ group.label }}
                </h3>
                <p class="font-mono text-[11px] text-slate-500 dark:text-[#728091]">
                  {{ group.items.length }} {{ group.items.length === 1 ? 'skill' : 'skills' }}
                </p>
              </div>
            </div>

            <div class="flex flex-wrap gap-2">
              <TechnologyCard
                v-for="(skill, skillIdx) in group.items"
                :key="skill.id || skill.name"
                v-reveal.fade="skillIdx * 25"
                :skill="skill"
              />
            </div>
          </div>
        </div>

        <!-- Filtered Flat Badges -->
        <div v-else :key="activeCategory" class="dc-card p-6 sm:p-8">
          <div class="flex flex-wrap gap-2.5">
            <TechnologyCard
              v-for="skill in filteredSkills"
              :key="skill.id || skill.name"
              :skill="skill"
            />
          </div>
        </div>
      </Transition>
    </div>
  </section>
</template>

<script setup>
import { ref, computed } from 'vue'
import TechnologyCard from './TechnologyCard.vue'
import { useI18n } from '../composables/useI18n'

const props = defineProps({
  skills: {
    type: Array,
    default: () => [],
  },
})

const { t } = useI18n()
const activeCategory = ref('all')

const categories = computed(() => [
  { id: 'all', name: t('skills_all', 'All') },
  { id: 'backend', name: t('skills_backend', 'Backend & APIs') },
  { id: 'frontend', name: t('skills_frontend', 'Frontend & Mobile') },
  { id: 'database', name: t('skills_database', 'Databases & AI/ML') },
  { id: 'tools', name: t('skills_tools', 'DevOps & Workflow') },
])

const filteredSkills = computed(() => {
  if (activeCategory.value === 'all') return props.skills
  return props.skills.filter((s) => s.category?.toLowerCase() === activeCategory.value)
})

const groupedSkills = computed(() => {
  const defs = [
    { id: 'backend', label: t('skills_backend', 'Backend & APIs') },
    { id: 'frontend', label: t('skills_frontend', 'Frontend & Mobile') },
    { id: 'database', label: t('skills_database', 'Databases & AI/ML') },
    { id: 'tools', label: t('skills_tools', 'DevOps & Workflow') },
  ]
  return defs
    .map((d) => ({
      ...d,
      items: props.skills.filter((s) => s.category?.toLowerCase() === d.id),
    }))
    .filter((g) => g.items.length > 0)
})
</script>
