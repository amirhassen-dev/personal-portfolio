<template>
  <template v-if="hasError || !src">
    <slot name="fallback" />
  </template>

  <picture v-else-if="avifSrcSet || webpSrcSet" class="contents">
    <source v-if="avifSrcSet" type="image/avif" :srcset="avifSrcSet" :sizes="sizes" />
    <source v-if="webpSrcSet" type="image/webp" :srcset="webpSrcSet" :sizes="sizes" />
    <img
      :src="src"
      :srcset="fallbackSrcSet"
      :sizes="fallbackSrcSet ? sizes : undefined"
      :alt="alt"
      :width="width"
      :height="height"
      :loading="priority ? 'eager' : 'lazy'"
      :fetchpriority="priority ? 'high' : undefined"
      decoding="async"
      :class="imgClass"
      @load="onLoad"
      @error="hasError = true"
    />
  </picture>

  <img
    v-else
    :src="src"
    :srcset="fallbackSrcSet"
    :sizes="fallbackSrcSet ? sizes : undefined"
    :alt="alt"
    :width="width"
    :height="height"
    :loading="priority ? 'eager' : 'lazy'"
    :fetchpriority="priority ? 'high' : undefined"
    decoding="async"
    :class="imgClass"
    @load="onLoad"
    @error="hasError = true"
  />
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { buildResponsiveSrcSet, buildFormatSrcSet } from '../utils/imageHelpers'

const props = defineProps({
  src: {
    type: String,
    default: '',
  },
  avifSrc: {
    type: String,
    default: '',
  },
  webpSrc: {
    type: String,
    default: '',
  },
  alt: {
    type: String,
    required: true,
  },
  width: {
    type: [Number, String],
    default: undefined,
  },
  height: {
    type: [Number, String],
    default: undefined,
  },
  sizes: {
    type: String,
    default: '100vw',
  },
  widths: {
    type: Array,
    default: () => [480, 800, 1200],
  },
  fit: {
    type: String,
    default: 'cover', // 'cover' | 'contain'
  },
  position: {
    type: String,
    default: 'center', // 'center' | 'top' | 'bottom'
  },
  priority: {
    type: Boolean,
    default: false,
  },
  customClass: {
    type: String,
    default: '',
  },
})

const emit = defineEmits(['load', 'error'])

const loaded = ref(props.priority)
const hasError = ref(false)

const onLoad = (event) => {
  loaded.value = true
  emit('load', event)
}

watch(
  () => props.src,
  () => {
    hasError.value = false
    loaded.value = props.priority
  }
)

const fallbackSrcSet = computed(() => buildResponsiveSrcSet(props.src, props.widths))
const avifSrcSet = computed(() => props.avifSrc || buildFormatSrcSet(props.src, 'avif', props.widths))
const webpSrcSet = computed(() => props.webpSrc || buildFormatSrcSet(props.src, 'webp', props.widths))

const fitClass = computed(() => (props.fit === 'contain' ? 'object-contain' : 'object-cover'))
const posClass = computed(() => {
  if (props.position === 'top') return 'object-top'
  if (props.position === 'bottom') return 'object-bottom'
  return 'object-center'
})

const imgClass = computed(() => [
  fitClass.value,
  posClass.value,
  !props.priority ? 'transition-opacity duration-300' : '',
  !props.priority && !loaded.value ? 'opacity-0' : 'opacity-100',
  props.customClass,
])
</script>
