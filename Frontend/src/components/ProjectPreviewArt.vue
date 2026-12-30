<template>
  <div
    class="relative w-full h-full overflow-hidden flex items-center justify-center p-5 select-none"
    :style="bgStyle"
    aria-hidden="true"
  >
    <!-- Subtle Blueprint Grid Overlay -->
    <div
      class="absolute inset-0 opacity-20"
      style="background-image: linear-gradient(to right, rgba(255,255,255,0.08) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.08) 1px, transparent 1px); background-size: 24px 24px;"
    ></div>

    <!-- MarketWise AI: Analytics / ML Dashboard Preview -->
    <div v-if="variant === 'marketwise'" class="relative w-full max-w-[260px] rounded-xl bg-[#07111C]/85 border border-[#24C9CF]/30 p-3 shadow-2xl backdrop-blur-sm">
      <div class="flex items-center justify-between mb-2.5">
        <div class="flex items-center gap-1">
          <span class="w-1.5 h-1.5 rounded-full bg-[#FF5F56]"></span>
          <span class="w-1.5 h-1.5 rounded-full bg-[#FFBD2E]"></span>
          <span class="w-1.5 h-1.5 rounded-full bg-[#36D6B0]"></span>
        </div>
        <span class="font-mono text-[8px] text-[#24C9CF]">ML · K-MEANS / RF</span>
      </div>
      <div class="grid grid-cols-3 gap-1.5 mb-2.5">
        <div class="rounded-md bg-white/[0.04] border border-white/[0.08] p-1.5">
          <div class="h-1 w-6 rounded bg-[#24C9CF]/70 mb-1"></div>
          <div class="h-2 w-8 rounded bg-white/80"></div>
        </div>
        <div class="rounded-md bg-white/[0.04] border border-white/[0.08] p-1.5">
          <div class="h-1 w-7 rounded bg-[#36D6B0]/70 mb-1"></div>
          <div class="h-2 w-9 rounded bg-white/80"></div>
        </div>
        <div class="rounded-md bg-white/[0.04] border border-white/[0.08] p-1.5">
          <div class="h-1 w-5 rounded bg-sky-400/70 mb-1"></div>
          <div class="h-2 w-7 rounded bg-white/80"></div>
        </div>
      </div>
      <div class="flex items-end gap-1.5 h-12 px-1">
        <span class="flex-1 rounded-t bg-[#24C9CF]/40 h-[40%]"></span>
        <span class="flex-1 rounded-t bg-[#24C9CF]/60 h-[62%]"></span>
        <span class="flex-1 rounded-t bg-[#36D6B0]/65 h-[48%]"></span>
        <span class="flex-1 rounded-t bg-[#24C9CF]/85 h-[84%]"></span>
        <span class="flex-1 rounded-t bg-[#36D6B0] h-[96%]"></span>
        <span class="flex-1 rounded-t bg-[#24C9CF]/70 h-[72%]"></span>
      </div>
    </div>

    <!-- ArtisanConnect: Mobile + Web Marketplace Preview -->
    <div v-else-if="variant === 'artisan'" class="relative flex items-end gap-3">
      <div class="w-40 rounded-xl bg-[#07111C]/85 border border-[#36D6B0]/30 p-2.5 shadow-2xl">
        <div class="flex items-center justify-between mb-2">
          <span class="font-mono text-[8px] text-[#36D6B0]">ADMIN</span>
          <span class="px-1.5 py-0.5 rounded bg-[#36D6B0]/20 font-mono text-[7px] text-[#36D6B0]">EN / አማ</span>
        </div>
        <div class="space-y-1.5">
          <div class="flex items-center gap-1.5">
            <span class="w-4 h-4 rounded bg-amber-400/30 border border-amber-300/30 shrink-0"></span>
            <div class="flex-1 space-y-1">
              <div class="h-1.5 w-full rounded bg-white/40"></div>
              <div class="h-1 w-2/3 rounded bg-white/20"></div>
            </div>
          </div>
          <div class="flex items-center gap-1.5">
            <span class="w-4 h-4 rounded bg-[#36D6B0]/30 border border-[#36D6B0]/30 shrink-0"></span>
            <div class="flex-1 space-y-1">
              <div class="h-1.5 w-5/6 rounded bg-white/40"></div>
              <div class="h-1 w-1/2 rounded bg-white/20"></div>
            </div>
          </div>
        </div>
      </div>
      <div class="w-16 h-28 rounded-xl bg-[#07111C]/95 border border-[#24C9CF]/40 p-1.5 shadow-2xl flex flex-col">
        <div class="w-6 h-1 rounded-full bg-white/20 mx-auto mb-1.5"></div>
        <div class="h-10 rounded-md bg-gradient-to-br from-amber-500/30 to-[#36D6B0]/30 mb-1.5"></div>
        <div class="h-1.5 w-full rounded bg-white/50 mb-1"></div>
        <div class="h-1.5 w-3/4 rounded bg-white/25 mb-auto"></div>
        <div class="h-4 rounded bg-[#36D6B0]/80"></div>
      </div>
    </div>

    <!-- Helpdesk Pro: Ticketing Queue Preview -->
    <div v-else-if="variant === 'helpdesk'" class="relative w-full max-w-[260px] rounded-xl bg-[#07111C]/85 border border-sky-400/30 p-3 shadow-2xl">
      <div class="flex items-center justify-between mb-2.5">
        <span class="font-mono text-[8px] text-sky-300">TICKET QUEUE · RBAC</span>
        <span class="w-2 h-2 rounded-full bg-[#36D6B0]"></span>
      </div>
      <div class="space-y-1.5">
        <div class="flex items-center justify-between p-1.5 rounded-md bg-white/[0.04] border border-white/[0.08]">
          <div class="flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full bg-rose-400"></span>
            <div class="h-1.5 w-20 rounded bg-white/60"></div>
          </div>
          <span class="font-mono text-[7px] text-rose-300">HIGH</span>
        </div>
        <div class="flex items-center justify-between p-1.5 rounded-md bg-white/[0.04] border border-white/[0.08]">
          <div class="flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
            <div class="h-1.5 w-24 rounded bg-white/60"></div>
          </div>
          <span class="font-mono text-[7px] text-amber-300">OPEN</span>
        </div>
        <div class="flex items-center justify-between p-1.5 rounded-md bg-white/[0.04] border border-white/[0.08]">
          <div class="flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full bg-[#36D6B0]"></span>
            <div class="h-1.5 w-16 rounded bg-white/60"></div>
          </div>
          <span class="font-mono text-[7px] text-[#36D6B0]">DONE</span>
        </div>
      </div>
    </div>

    <!-- Kenean Cake & Bread: Multi-Branch Storefront Preview -->
    <div v-else-if="variant === 'bakery'" class="relative w-full max-w-[260px] rounded-xl bg-[#07111C]/85 border border-amber-400/30 p-3 shadow-2xl">
      <div class="flex items-center justify-between mb-2">
        <span class="font-mono text-[8px] text-amber-300">MULTI-BRANCH · ORDERS</span>
        <span class="font-mono text-[7px] text-white/60">3 Branches</span>
      </div>
      <div class="grid grid-cols-3 gap-1.5">
        <div class="rounded-lg bg-white/[0.04] border border-white/[0.08] p-1.5">
          <div class="h-8 rounded bg-gradient-to-br from-amber-500/40 to-orange-500/20 mb-1.5"></div>
          <div class="h-1.5 w-4/5 rounded bg-white/50"></div>
        </div>
        <div class="rounded-lg bg-white/[0.04] border border-white/[0.08] p-1.5">
          <div class="h-8 rounded bg-gradient-to-br from-orange-400/40 to-amber-300/20 mb-1.5"></div>
          <div class="h-1.5 w-3/4 rounded bg-white/50"></div>
        </div>
        <div class="rounded-lg bg-white/[0.04] border border-white/[0.08] p-1.5">
          <div class="h-8 rounded bg-gradient-to-br from-amber-300/40 to-yellow-500/20 mb-1.5"></div>
          <div class="h-1.5 w-4/5 rounded bg-white/50"></div>
        </div>
      </div>
    </div>

    <!-- Hotel Management PMS: Room Grid Preview -->
    <div v-else-if="variant === 'hotel'" class="relative w-full max-w-[260px] rounded-xl bg-[#07111C]/85 border border-indigo-400/30 p-3 shadow-2xl">
      <div class="flex items-center justify-between mb-2">
        <span class="font-mono text-[8px] text-indigo-300">RESERVATIONS · PMS</span>
        <span class="font-mono text-[7px] text-[#36D6B0]">LIVE GRID</span>
      </div>
      <div class="grid grid-cols-4 gap-1.5">
        <div class="h-6 rounded bg-[#36D6B0]/30 border border-[#36D6B0]/40"></div>
        <div class="h-6 rounded bg-[#36D6B0]/30 border border-[#36D6B0]/40"></div>
        <div class="h-6 rounded bg-indigo-400/35 border border-indigo-400/50 col-span-2"></div>
        <div class="h-6 rounded bg-amber-400/30 border border-amber-400/40 col-span-2"></div>
        <div class="h-6 rounded bg-[#36D6B0]/30 border border-[#36D6B0]/40"></div>
        <div class="h-6 rounded bg-white/[0.06] border border-white/10"></div>
        <div class="h-6 rounded bg-white/[0.06] border border-white/10"></div>
        <div class="h-6 rounded bg-indigo-400/35 border border-indigo-400/50 col-span-3"></div>
      </div>
    </div>

    <!-- Portfolio & CMS / Default Architectural Preview -->
    <div v-else class="relative w-full max-w-[260px] rounded-xl bg-[#07111C]/85 border border-[#24C9CF]/30 p-3 shadow-2xl">
      <div class="flex items-center justify-between mb-2">
        <div class="flex items-center gap-1">
          <span class="w-1.5 h-1.5 rounded-full bg-[#FF5F56]"></span>
          <span class="w-1.5 h-1.5 rounded-full bg-[#FFBD2E]"></span>
          <span class="w-1.5 h-1.5 rounded-full bg-[#36D6B0]"></span>
        </div>
        <span class="font-mono text-[8px] text-[#24C9CF]">CMS · DOCKER · TiDB</span>
      </div>
      <div class="grid grid-cols-12 gap-1.5">
        <div class="col-span-4 space-y-1.5">
          <div class="h-3 rounded bg-[#24C9CF]/35"></div>
          <div class="h-2.5 rounded bg-white/10"></div>
          <div class="h-2.5 rounded bg-white/10"></div>
          <div class="h-2.5 rounded bg-white/10"></div>
        </div>
        <div class="col-span-8 space-y-1.5">
          <div class="h-7 rounded bg-gradient-to-r from-[#24C9CF]/30 to-[#36D6B0]/20 border border-[#24C9CF]/25"></div>
          <div class="grid grid-cols-2 gap-1.5">
            <div class="h-6 rounded bg-white/[0.05] border border-white/10"></div>
            <div class="h-6 rounded bg-white/[0.05] border border-white/10"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  slug: {
    type: String,
    default: '',
  },
  title: {
    type: String,
    default: '',
  },
  category: {
    type: String,
    default: '',
  },
})

const variant = computed(() => {
  const key = `${props.slug} ${props.title}`.toLowerCase()
  if (key.includes('marketwise')) return 'marketwise'
  if (key.includes('artisan')) return 'artisan'
  if (key.includes('helpdesk')) return 'helpdesk'
  if (key.includes('kenean') || key.includes('cake') || key.includes('bakery')) return 'bakery'
  if (key.includes('hotel') || key.includes('pms')) return 'hotel'
  return 'portfolio'
})

const bgMap = {
  marketwise: 'linear-gradient(135deg, #061826 0%, #0B3340 55%, #0D4B4B 100%)',
  artisan: 'linear-gradient(135deg, #1E170F 0%, #10322E 55%, #091E23 100%)',
  helpdesk: 'linear-gradient(135deg, #0B192C 0%, #0F2B47 55%, #092030 100%)',
  bakery: 'linear-gradient(135deg, #21160B 0%, #3A2511 55%, #16141A 100%)',
  hotel: 'linear-gradient(135deg, #0D1629 0%, #1E2448 55%, #0A1D2B 100%)',
  portfolio: 'linear-gradient(135deg, #07131E 0%, #0D2E3B 55%, #082027 100%)',
}

const bgStyle = computed(() => ({
  background: bgMap[variant.value] || bgMap.portfolio,
}))
</script>
