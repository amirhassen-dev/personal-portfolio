<template>
  <div
    class="rounded-xl overflow-hidden border border-[#24C9CF]/25 hover:border-[#24C9CF]/45 bg-[#09111E]/90 backdrop-blur-md shadow-[0_24px_60px_-16px_rgba(0,0,0,0.8)] transition-[transform,border-color] duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-1"
    role="region"
    aria-label="Developer profile code snippet"
  >
    <!-- Minimal 3-dot window header -->
    <div class="flex items-center justify-between px-4 pt-3 pb-1 border-b border-white/[0.06]" aria-hidden="true">
      <div class="flex items-center gap-1.5">
        <span class="w-2.5 h-2.5 rounded-full bg-[#FF5F56]"></span>
        <span class="w-2.5 h-2.5 rounded-full bg-[#FFBD2E]"></span>
        <span class="w-2.5 h-2.5 rounded-full bg-[#27C93F]"></span>
      </div>
      <span class="font-mono text-[10px] text-[#728091]">amir.config.js</span>
    </div>

    <!-- Syntax-Highlighted Code -->
    <pre class="px-4 py-3 font-mono text-[11px] sm:text-[12px] leading-[1.6] overflow-x-auto text-[#E2E8F0]"><code><span class="text-[#C084FC]">const</span> <span class="text-[#7DD3FC]">engineer</span> <span class="text-[#94A3B8]">= {</span>
  <span class="text-[#60A5FA]">name</span><span class="text-[#94A3B8]">:</span> <span class="text-[#86EFAC]">'{{ name }}'</span><span class="text-[#94A3B8]">,</span>
  <span class="text-[#60A5FA]">stack</span><span class="text-[#94A3B8]">: [</span><span class="text-[#86EFAC]">'Laravel'</span><span class="text-[#94A3B8]">, </span><span class="text-[#86EFAC]">'Vue'</span><span class="text-[#94A3B8]">, </span><span class="text-[#86EFAC]">'React'</span><span class="text-[#94A3B8]">, </span><span class="text-[#86EFAC]">'FastAPI'</span><span class="text-[#94A3B8]">, </span><span class="text-[#86EFAC]">'Flutter'</span><span class="text-[#94A3B8]">],</span>
  <span class="text-[#60A5FA]">university</span><span class="text-[#94A3B8]">:</span> <span class="text-[#86EFAC]">'Wollo University'</span><span class="text-[#94A3B8]">,</span>
  <span class="text-[#60A5FA]">location</span><span class="text-[#94A3B8]">:</span> <span class="text-[#86EFAC]">'Dessie, Ethiopia'</span><span class="text-[#94A3B8]">,</span>
  <span class="text-[#60A5FA]">openTo</span><span class="text-[#94A3B8]">:</span> <span class="text-[#86EFAC]">'Internships &amp; Freelance'</span>
<span class="text-[#94A3B8]">};</span></code></pre>
  </div>
</template>

<script setup>
defineProps({
  name: {
    type: String,
    default: 'Amir Hassen',
  },
})
</script>
