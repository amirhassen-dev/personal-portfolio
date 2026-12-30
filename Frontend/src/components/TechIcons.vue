<template>
  <component :is="iconComponent" :class="customClass" />
</template>

<script setup>
import { computed, h } from 'vue'

const props = defineProps({
  name: {
    type: String,
    required: true,
  },
  customClass: {
    type: String,
    default: 'w-6 h-6',
  },
})

const strokeIcon = (children) => () =>
  h(
    'svg',
    {
      viewBox: '0 0 24 24',
      fill: 'none',
      stroke: 'currentColor',
      strokeWidth: '1.9',
      strokeLinecap: 'round',
      strokeLinejoin: 'round',
    },
    children
  )

const iconMap = {
  laravel: () => h('svg', { viewBox: '0 0 24 24', fill: 'currentColor' }, [
    h('path', { d: 'M21.5 5.5l-9.5-5.5-9.5 5.5v13l9.5 5.5 9.5-5.5v-13zm-9.5-3.3l7.4 4.3-3.3 1.9-7.4-4.3 3.3-1.9zm-7.4 6.2l7.4-4.3v3.8l-7.4 4.3v-3.8zm8.4 13.4l-7.4-4.3v-7.3l7.4 4.3v7.3zm1-7.3l7.4-4.3v7.3l-7.4 4.3v-7.3zm7.4-6.2l-3.3-1.9 3.3-1.9v3.8z' }),
  ]),
  php: strokeIcon([
    h('ellipse', { cx: '12', cy: '12', rx: '10', ry: '6' }),
    h('path', { d: 'M7 14V10h2a1.5 1.5 0 0 1 0 3H7m4-3v4m0-2h2v2m2 0v-4h2a1.5 1.5 0 0 1 0 3h-2' }),
  ]),
  python: strokeIcon([
    h('path', { d: 'M12 3c-2.5 0-4 1-4 3v2h5v1H6c-2 0-3 1.5-3 4s1 4 3 4h2v-2.5C8 12.6 9.6 11 11.5 11H16c1.5 0 2-1 2-2.5V6c0-2-1.5-3-4-3h-2z' }),
    h('path', { d: 'M12 21c2.5 0 4-1 4-3v-2h-5v-1h7c2 0 3-1.5 3-4s-1-4-3-4h-2v2.5c0 1.9-1.6 3.5-3.5 3.5H8c-1.5 0-2 1-2 2.5V18c0 2 1.5 3 4 3h2z' }),
  ]),
  fastapi: () => h('svg', { viewBox: '0 0 24 24', fill: 'currentColor' }, [
    h('path', { d: 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-.6 15.5l.6-4.5H8.5l4.9-6.5-.6 4.5h3.5l-4.9 6.5z' }),
  ]),
  sqlalchemy: strokeIcon([
    h('ellipse', { cx: '12', cy: '6', rx: '8', ry: '3' }),
    h('path', { d: 'M4 6v6c0 1.7 3.6 3 8 3s8-1.3 8-3V6' }),
    h('path', { d: 'M4 12v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6' }),
  ]),
  sanctum: strokeIcon([
    h('path', { d: 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z' }),
    h('path', { d: 'm9 12 2 2 4-4' }),
  ]),
  restful: strokeIcon([
    h('path', { d: 'M4 8h12m-4-4 4 4-4 4' }),
    h('path', { d: 'M20 16H8m4-4-4 4 4 4' }),
  ]),
  vue: () => h('svg', { viewBox: '0 0 24 24', fill: 'currentColor' }, [
    h('path', { d: 'M2 3h3.5L12 14.5 18.5 3H22L12 21 2 3zm4.5 0h3L12 7.5 14.5 3h3L12 12 6.5 3z' }),
  ]),
  pinia: strokeIcon([
    h('path', { d: 'M12 20c4 0 6-3.2 6-6.5S15.2 7 12 7 6 10.2 6 13.5 8 20 12 20z' }),
    h('path', { d: 'M12 7V4m-2 1c1-1.5 3-1.5 4 0' }),
    h('circle', { cx: '10', cy: '13', r: '0.8', fill: 'currentColor' }),
    h('circle', { cx: '14', cy: '13', r: '0.8', fill: 'currentColor' }),
  ]),
  react: () => h('svg', { viewBox: '0 0 24 24', fill: 'none', stroke: 'currentColor', strokeWidth: '1.8' }, [
    h('circle', { cx: '12', cy: '12', r: '2.2', fill: 'currentColor' }),
    h('ellipse', { cx: '12', cy: '12', rx: '10', ry: '4.3', transform: 'rotate(0 12 12)' }),
    h('ellipse', { cx: '12', cy: '12', rx: '10', ry: '4.3', transform: 'rotate(60 12 12)' }),
    h('ellipse', { cx: '12', cy: '12', rx: '10', ry: '4.3', transform: 'rotate(120 12 12)' }),
  ]),
  vite: strokeIcon([
    h('path', { d: 'M13 2 4 14h7l-1 8 9-12h-7l1-8z' }),
  ]),
  flutter: () => h('svg', { viewBox: '0 0 24 24', fill: 'currentColor' }, [
    h('path', { d: 'M14.3 2 4 12.3l3.1 3.1L20.5 2h-6.2zm0 9.6-5.5 5.5 5.5 5.5h6.2l-5.5-5.5 5.5-5.5h-6.2z' }),
  ]),
  javascript: strokeIcon([
    h('rect', { x: '3', y: '3', width: '18', height: '18', rx: '3' }),
    h('path', { d: 'M10 9v6c0 1.1-.8 2-2 2-.8 0-1.4-.3-1.8-.9M17.5 11.2c-.3-.7-1-1.2-1.8-1.2-1 0-1.7.6-1.7 1.4 0 2 3.8 1.1 3.8 3.6 0 1.1-.9 2-2.2 2-1.1 0-1.9-.5-2.3-1.4' }),
  ]),
  html: strokeIcon([
    h('path', { d: 'm4 3 1.6 15L12 21l6.4-3L20 3H4z' }),
    h('path', { d: 'M8 8h8l-.4 4H9l.2 2.5L12 16l2.8-1.5.2-1.5' }),
  ]),
  css: strokeIcon([
    h('path', { d: 'm4 3 1.6 15L12 21l6.4-3L20 3H4z' }),
    h('path', { d: 'M8.5 8h7l-.3 3.5H10l.3 2.5L12 15l1.7-1 .2-1.5' }),
  ]),
  tailwind: () => h('svg', { viewBox: '0 0 24 24', fill: 'currentColor' }, [
    h('path', { d: 'M12.001 4.8c-3.2 0-5.2 1.6-6 4.8 1.2-1.6 2.6-2.2 4.2-1.8.913.228 1.565.89 2.288 1.624C13.666 10.618 15.027 12 18.001 12c3.2 0 5.2-1.6 6-4.8-1.2 1.6-2.6 2.2-4.2 1.8-.913-.228-1.565-.89-2.288-1.624C16.336 6.182 14.975 4.8 12.001 4.8zm-6 7.2c-3.2 0-5.2 1.6-6 4.8 1.2-1.6 2.6-2.2 4.2-1.8.913.228 1.565.89 2.288 1.624 1.177 1.194 2.538 2.576 5.512 2.576 3.2 0 5.2-1.6 6-4.8-1.2 1.6-2.6 2.2-4.2 1.8-.913-.228-1.565-.89-2.288-1.624C10.336 13.382 8.975 12 6.001 12z' }),
  ]),
  node: () => h('svg', { viewBox: '0 0 24 24', fill: 'currentColor' }, [
    h('path', { d: 'M12 2l9 5.2v10.4L12 22.8 3 17.6V7.2L12 2zm0 2.3L5 8.3v7.4l7 4.1 7-4.1V8.3L12 4.3z' }),
  ]),
  mysql: strokeIcon([
    h('ellipse', { cx: '12', cy: '5.5', rx: '8', ry: '3' }),
    h('path', { d: 'M4 5.5V12c0 1.66 3.58 3 8 3s8-1.34 8-3V5.5' }),
    h('path', { d: 'M4 12v6.5c0 1.66 3.58 3 8 3s8-1.34 8-3V12' }),
  ]),
  tidb: strokeIcon([
    h('path', { d: 'M12 2 3 7v10l9 5 9-5V7l-9-5z' }),
    h('path', { d: 'M12 22V12M3 7l9 5 9-5' }),
  ]),
  sqlite: strokeIcon([
    h('ellipse', { cx: '12', cy: '6', rx: '7.5', ry: '2.8' }),
    h('path', { d: 'M4.5 6v12c0 1.55 3.36 2.8 7.5 2.8s7.5-1.25 7.5-2.8V6' }),
    h('path', { d: 'm9 14 2 2 4-4' }),
  ]),
  scikitlearn: strokeIcon([
    h('path', { d: 'M12 3a4 4 0 0 1 4 4v1a3 3 0 0 1 3 3 3 3 0 0 1-1.2 2.4A4 4 0 0 1 14 20a4 4 0 0 1-2-.5A4 4 0 0 1 10 20a4 4 0 0 1-3.8-6.6A3 3 0 0 1 5 11a3 3 0 0 1 3-3V7a4 4 0 0 1 4-4z' }),
    h('path', { d: 'M12 7v10M8.5 11h7' }),
  ]),
  docker: () => h('svg', { viewBox: '0 0 24 24', fill: 'currentColor' }, [
    h('path', { d: 'M13.9 11.2h2.2v-2.1h-2.2v2.1zm-3.2 0h2.2v-2.1h-2.2v2.1zm-3.2 0h2.2v-2.1H7.5v2.1zm-3.2 0h2.2v-2.1H4.3v2.1zm6.4-3.2h2.2V5.9h-2.2V8zm-3.2 0h2.2V5.9H7.5V8zm-3.2 0h2.2V5.9H4.3V8zm12.8 3.2h2.2v-2.1h-2.2v2.1zM23.5 12c-.5-.4-1.6-.4-2.4-.1-.4-.8-1.1-1.5-2.2-1.7l-.6-.1-.3.5c-.4.7-.6 1.5-.6 2.3 0 .4.1.8.2 1.2H1.2C.5 14.1 0 14.7 0 15.5c0 3.7 3.3 6.7 7.7 6.7 5.6 0 10.3-3.6 11.7-8.7 1.4-.1 2.9-.8 3.8-1.9.4.2.8.3 1.2.3.2 0 .4 0 .6-.1l.1-.1-.6.3z' }),
  ]),
  github: () => h('svg', { viewBox: '0 0 24 24', fill: 'currentColor' }, [
    h('path', { d: 'M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z' }),
  ]),
  git: strokeIcon([
    h('circle', { cx: '6', cy: '6', r: '2.5' }),
    h('circle', { cx: '18', cy: '6', r: '2.5' }),
    h('circle', { cx: '12', cy: '18', r: '2.5' }),
    h('path', { d: 'M6 8.5v2a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3v-2M12 13.5v2' }),
  ]),
  postman: strokeIcon([
    h('path', { d: 'm22 2-7 20-4-9-9-4 20-7z' }),
    h('path', { d: 'M22 2 11 13' }),
  ]),
  vercel: () => h('svg', { viewBox: '0 0 24 24', fill: 'currentColor' }, [
    h('path', { d: 'M12 3 22 20H2L12 3z' }),
  ]),
  render: strokeIcon([
    h('path', { d: 'M12 2 3 7v10l9 5 9-5V7l-9-5z' }),
    h('circle', { cx: '12', cy: '12', r: '3' }),
  ]),
  linkedin: () => h('svg', { viewBox: '0 0 24 24', fill: 'currentColor' }, [
    h('path', { d: 'M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z' }),
  ]),
  telegram: () => h('svg', { viewBox: '0 0 24 24', fill: 'currentColor' }, [
    h('path', { d: 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69a.2.2 0 00-.05-.18c-.06-.05-.14-.03-.21-.02-.09.02-1.49.95-4.22 2.79-.4.27-.76.41-1.08.4-.36-.01-1.04-.2-1.55-.37-.63-.2-1.12-.31-1.08-.66.02-.18.27-.36.74-.55 2.92-1.27 4.86-2.11 5.83-2.51 2.78-1.16 3.35-1.36 3.73-1.36.08 0 .27.02.39.12.1.08.13.19.14.27-.01.06.01.24 0 .38z' }),
  ]),
  twitter: () => h('svg', { viewBox: '0 0 24 24', fill: 'currentColor' }, [
    h('path', { d: 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z' }),
  ]),
  email: strokeIcon([
    h('path', { d: 'M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z' }),
    h('polyline', { points: '22,6 12,13 2,6' }),
  ]),
}

// Match longer / more specific keys first (e.g. "github" before "git", "laravel sanctum" before "laravel", "sqlite" before "sql")
const orderedKeys = [
  'sanctum',
  'sqlalchemy',
  'scikitlearn',
  'javascript',
  'restful',
  'fastapi',
  'github',
  'laravel',
  'python',
  'flutter',
  'sqlite',
  'tailwind',
  'docker',
  'postman',
  'vercel',
  'render',
  'linkedin',
  'telegram',
  'twitter',
  'pinia',
  'react',
  'mysql',
  'tidb',
  'node',
  'vite',
  'html',
  'css',
  'php',
  'vue',
  'git',
  'email',
]

const iconComponent = computed(() => {
  const key = (props.name || '').toLowerCase().replace(/[^a-z]/g, '')
  for (const k of orderedKeys) {
    if (key.includes(k)) {
      return iconMap[k]
    }
  }
  return strokeIcon([
    h('polyline', { points: '16 18 22 12 16 6' }),
    h('polyline', { points: '8 6 2 12 8 18' }),
  ])
})
</script>
