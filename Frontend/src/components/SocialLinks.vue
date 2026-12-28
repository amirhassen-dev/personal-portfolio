<template>
  <div
    v-if="links.length > 0"
    class="flex flex-wrap items-center"
    :class="size === 'lg' ? 'gap-3' : 'gap-2'"
  >
    <a
      v-for="link in links"
      :key="link.key"
      :href="link.href"
      target="_blank"
      rel="noopener noreferrer"
      :aria-label="link.ariaLabel"
      :title="link.label"
      class="dc-social-icon rounded-full flex items-center justify-center border border-slate-300 dark:border-white/15 bg-white/80 dark:bg-white/[0.03] text-slate-700 dark:text-[#F4F7FA] hover:border-[#0E9AA7] dark:hover:border-[#36D6B0] hover:text-[#0E9AA7] dark:hover:text-[#36D6B0]"
      :class="buttonSizeClass"
    >
      <TechIcons :name="link.icon" :custom-class="link.iconClass" />
    </a>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import TechIcons from './TechIcons.vue'
import { safeExternalUrl } from '../utils/urlHelpers'

const props = defineProps({
  profile: {
    type: Object,
    default: () => ({}),
  },
  size: {
    type: String,
    default: 'md', // 'sm' | 'md' | 'lg'
  },
})

const buttonSizeClass = computed(() => {
  if (props.size === 'lg') return 'w-10 h-10'
  if (props.size === 'sm') return 'w-8 h-8'
  return 'w-9 h-9'
})

const links = computed(() => {
  const p = props.profile || {}
  const defs = [
    {
      key: 'github',
      icon: 'github',
      label: 'GitHub',
      ariaLabel: 'GitHub profile',
      raw: p.github_url,
      iconClass: props.size === 'sm' ? 'w-3.5 h-3.5' : 'w-4 h-4',
    },
    {
      key: 'linkedin',
      icon: 'linkedin',
      label: 'LinkedIn',
      ariaLabel: 'LinkedIn profile',
      raw: p.linkedin_url,
      iconClass: props.size === 'sm' ? 'w-3.5 h-3.5' : 'w-4 h-4',
    },
    {
      key: 'twitter',
      icon: 'twitter',
      label: 'X',
      ariaLabel: 'X profile',
      raw: p.twitter_url,
      iconClass: props.size === 'sm' ? 'w-3 h-3' : 'w-3.5 h-3.5',
    },
    {
      key: 'telegram',
      icon: 'telegram',
      label: 'Telegram',
      ariaLabel: 'Telegram',
      raw: p.telegram_url,
      iconClass: props.size === 'sm' ? 'w-3.5 h-3.5' : 'w-4 h-4',
    },
  ]

  return defs
    .map((item) => ({ ...item, href: safeExternalUrl(item.raw) }))
    .filter((item) => Boolean(item.href))
})
</script>
