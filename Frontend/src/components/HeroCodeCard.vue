<template>
  <div
    class="rounded-xl overflow-hidden border border-[#24C9CF]/25 hover:border-[#24C9CF]/45 bg-[#09111E]/75 backdrop-blur-md shadow-[0_24px_60px_-16px_rgba(0,0,0,0.8)] transition-[transform,border-color] duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-1"
    role="region"
    aria-label="Developer profile code snippet"
  >
    <!-- Minimal 3-dot window header (matches reference) -->
    <div class="flex items-center gap-1.5 px-4 pt-3.5 pb-1" aria-hidden="true">
      <span class="w-2.5 h-2.5 rounded-full bg-[#FF5F56]"></span>
      <span class="w-2.5 h-2.5 rounded-full bg-[#FFBD2E]"></span>
      <span class="w-2.5 h-2.5 rounded-full bg-[#27C93F]"></span>
    </div>

    <!-- Syntax-Highlighted Code -->
    <pre class="px-4 pt-1.5 pb-3.5 font-mono text-[11px] sm:text-[12px] leading-[1.6] overflow-x-auto text-[#E2E8F0]"><code><span class="text-[#C084FC]">const</span> <span class="text-[#7DD3FC]">developer</span> <span class="text-[#94A3B8]">= {</span>
  <span class="text-[#60A5FA]">name</span><span class="text-[#94A3B8]">:</span> <span class="text-[#86EFAC]">'{{ name }}'</span><span class="text-[#94A3B8]">,</span>
  <span class="text-[#60A5FA]">skills</span><span class="text-[#94A3B8]">: [</span><span class="text-[#86EFAC]">'Laravel'</span><span class="text-[#94A3B8]">, </span><span class="text-[#86EFAC]">'Vue'</span><span class="text-[#94A3B8]">, </span><span class="text-[#86EFAC]">'TypeScript'</span><span class="text-[#94A3B8]">],</span>
  <span class="text-[#60A5FA]">passion</span><span class="text-[#94A3B8]">:</span> <span class="text-[#86EFAC]">'Build Better'</span><span class="text-[#94A3B8]">,</span>
  <span class="text-[#60A5FA]">status</span><span class="text-[#94A3B8]">:</span> <span class="text-[#86EFAC]">'Available for Work'</span>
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
