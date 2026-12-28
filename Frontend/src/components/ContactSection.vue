<template>
  <section id="contact" class="dc-section dc-section-alt">
    <div class="dc-container">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

        <!-- Left Column: Copy & Direct Contact Channels -->
        <div class="lg:col-span-5 flex flex-col">
          <div v-reveal>
            <span class="dc-eyebrow mb-3">{{ t('contact_badge', 'GET IN TOUCH') }}</span>
            <h2 class="dc-heading mb-4">
              {{ t('contact_title', "Let's Build Something Great") }}
            </h2>
            <p class="dc-subheading mb-8 max-w-md">
              {{ t('contact_subtitle', "Have a project in mind or looking to hire? Drop me a message and let's discuss how we can bring your ideas to life.") }}
            </p>
          </div>

          <!-- Clean Hairline Contact Links (no loud colored borders) -->
          <div v-reveal="70" class="divide-y divide-slate-200 dark:divide-slate-700/35 border-t border-b border-slate-200 dark:border-slate-700/35">
            <a
              v-if="profile.email"
              :href="`mailto:${profile.email}`"
              class="py-4 flex items-center justify-between gap-4 group transition-colors duration-[180ms]"
            >
              <div class="flex items-center gap-3.5 min-w-0">
                <span class="w-9 h-9 rounded-lg flex items-center justify-center bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 group-hover:border-[#0E9AA7]/50 dark:group-hover:border-[#24C9CF]/50 text-[#0E9AA7] dark:text-[#24C9CF] transition-colors duration-[180ms] shrink-0">
                  <TechIcons name="email" custom-class="w-4 h-4" />
                </span>
                <div class="min-w-0">
                  <span class="block text-xs font-mono uppercase tracking-wider text-slate-500 dark:text-[#728091]">Email</span>
                  <span class="block text-sm font-medium text-[#0B1220] dark:text-[#F4F7FA] group-hover:text-[#0E9AA7] dark:group-hover:text-[#24C9CF] transition-colors duration-[180ms] truncate">
                    {{ profile.email }}
                  </span>
                </div>
              </div>
              <span aria-hidden="true" class="text-slate-400 group-hover:text-[#0E9AA7] dark:group-hover:text-[#24C9CF] group-hover:translate-x-0.5 transition-[color,transform] duration-[180ms] ease-[cubic-bezier(0.22,1,0.36,1)]">&rarr;</span>
            </a>

            <a
              v-if="safeExternalUrl(profile.github_url)"
              :href="safeExternalUrl(profile.github_url)"
              target="_blank"
              rel="noopener noreferrer"
              class="py-4 flex items-center justify-between gap-4 group transition-colors duration-[180ms]"
            >
              <div class="flex items-center gap-3.5 min-w-0">
                <span class="w-9 h-9 rounded-lg flex items-center justify-center bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 group-hover:border-[#0E9AA7]/50 dark:group-hover:border-[#24C9CF]/50 text-slate-700 dark:text-[#E5ECF2] transition-colors duration-[180ms] shrink-0">
                  <TechIcons name="github" custom-class="w-4 h-4" />
                </span>
                <div class="min-w-0">
                  <span class="block text-xs font-mono uppercase tracking-wider text-slate-500 dark:text-[#728091]">GitHub</span>
                  <span class="block text-sm font-medium text-[#0B1220] dark:text-[#F4F7FA] group-hover:text-[#0E9AA7] dark:group-hover:text-[#24C9CF] transition-colors duration-[180ms] truncate">
                    {{ shortUrl(profile.github_url) }}
                  </span>
                </div>
              </div>
              <span aria-hidden="true" class="text-slate-400 group-hover:text-[#0E9AA7] dark:group-hover:text-[#24C9CF] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-[color,transform] duration-[180ms] ease-[cubic-bezier(0.22,1,0.36,1)]">&nearr;</span>
            </a>

            <a
              v-if="safeExternalUrl(profile.linkedin_url)"
              :href="safeExternalUrl(profile.linkedin_url)"
              target="_blank"
              rel="noopener noreferrer"
              class="py-4 flex items-center justify-between gap-4 group transition-colors duration-[180ms]"
            >
              <div class="flex items-center gap-3.5 min-w-0">
                <span class="w-9 h-9 rounded-lg flex items-center justify-center bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 group-hover:border-[#0E9AA7]/50 dark:group-hover:border-[#24C9CF]/50 text-slate-700 dark:text-[#E5ECF2] transition-colors duration-[180ms] shrink-0">
                  <TechIcons name="linkedin" custom-class="w-4 h-4" />
                </span>
                <div class="min-w-0">
                  <span class="block text-xs font-mono uppercase tracking-wider text-slate-500 dark:text-[#728091]">LinkedIn</span>
                  <span class="block text-sm font-medium text-[#0B1220] dark:text-[#F4F7FA] group-hover:text-[#0E9AA7] dark:group-hover:text-[#24C9CF] transition-colors duration-[180ms] truncate">
                    {{ shortUrl(profile.linkedin_url) }}
                  </span>
                </div>
              </div>
              <span aria-hidden="true" class="text-slate-400 group-hover:text-[#0E9AA7] dark:group-hover:text-[#24C9CF] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-[color,transform] duration-[180ms] ease-[cubic-bezier(0.22,1,0.36,1)]">&nearr;</span>
            </a>

            <a
              v-if="safeExternalUrl(profile.telegram_url)"
              :href="safeExternalUrl(profile.telegram_url)"
              target="_blank"
              rel="noopener noreferrer"
              class="py-4 flex items-center justify-between gap-4 group transition-colors duration-[180ms]"
            >
              <div class="flex items-center gap-3.5 min-w-0">
                <span class="w-9 h-9 rounded-lg flex items-center justify-center bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 group-hover:border-[#0E9AA7]/50 dark:group-hover:border-[#24C9CF]/50 text-slate-700 dark:text-[#E5ECF2] transition-colors duration-[180ms] shrink-0">
                  <TechIcons name="telegram" custom-class="w-4 h-4" />
                </span>
                <div class="min-w-0">
                  <span class="block text-xs font-mono uppercase tracking-wider text-slate-500 dark:text-[#728091]">Telegram</span>
                  <span class="block text-sm font-medium text-[#0B1220] dark:text-[#F4F7FA] group-hover:text-[#0E9AA7] dark:group-hover:text-[#24C9CF] transition-colors duration-[180ms] truncate">
                    {{ shortUrl(profile.telegram_url) }}
                  </span>
                </div>
              </div>
              <span aria-hidden="true" class="text-slate-400 group-hover:text-[#0E9AA7] dark:group-hover:text-[#24C9CF] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-[color,transform] duration-[180ms] ease-[cubic-bezier(0.22,1,0.36,1)]">&nearr;</span>
            </a>

            <a
              v-if="safeExternalUrl(profile.twitter_url)"
              :href="safeExternalUrl(profile.twitter_url)"
              target="_blank"
              rel="noopener noreferrer"
              class="py-4 flex items-center justify-between gap-4 group transition-colors duration-[180ms]"
            >
              <div class="flex items-center gap-3.5 min-w-0">
                <span class="w-9 h-9 rounded-lg flex items-center justify-center bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 group-hover:border-[#0E9AA7]/50 dark:group-hover:border-[#24C9CF]/50 text-slate-700 dark:text-[#E5ECF2] transition-colors duration-[180ms] shrink-0">
                  <TechIcons name="twitter" custom-class="w-3.5 h-3.5" />
                </span>
                <div class="min-w-0">
                  <span class="block text-xs font-mono uppercase tracking-wider text-slate-500 dark:text-[#728091]">X / Twitter</span>
                  <span class="block text-sm font-medium text-[#0B1220] dark:text-[#F4F7FA] group-hover:text-[#0E9AA7] dark:group-hover:text-[#24C9CF] transition-colors duration-[180ms] truncate">
                    {{ shortUrl(profile.twitter_url) }}
                  </span>
                </div>
              </div>
              <span aria-hidden="true" class="text-slate-400 group-hover:text-[#0E9AA7] dark:group-hover:text-[#24C9CF] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-[color,transform] duration-[180ms] ease-[cubic-bezier(0.22,1,0.36,1)]">&nearr;</span>
            </a>
          </div>
        </div>

        <!-- Right Column: Modular ContactForm (preserves full OTP & Laravel API integration) -->
        <div v-reveal="120" class="lg:col-span-7">
          <ContactForm @open-client-dashboard="$emit('open-client-dashboard')" />
        </div>

      </div>
    </div>
  </section>
</template>

<script setup>
import TechIcons from './TechIcons.vue'
import ContactForm from './ContactForm.vue'
import { useI18n } from '../composables/useI18n'
import { safeExternalUrl, shortUrl } from '../utils/urlHelpers'

defineProps({
  profile: {
    type: Object,
    default: () => ({}),
  },
})

defineEmits(['navigate-page', 'open-client-dashboard'])

const { t } = useI18n()
</script>
