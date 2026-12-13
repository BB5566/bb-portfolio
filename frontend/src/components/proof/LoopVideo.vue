<template>
  <!-- 作品的操作短片：先放首格靜態圖，進到畫面才載入影片、靜音循環；離開畫面就暫停。
       設了「減少動態效果」就只放靜態圖 -->
  <video
    ref="video"
    class="loop-video"
    :poster="poster"
    :aria-label="label"
    width="1280"
    height="800"
    muted
    loop
    playsinline
    preload="none"
  />
</template>

<script setup lang="ts">
import { onBeforeUnmount, onMounted, useTemplateRef } from 'vue'

const props = defineProps<{ src: string; poster: string; label: string }>()
const video = useTemplateRef<HTMLVideoElement>('video')
let observer: IntersectionObserver | null = null

onMounted(() => {
  const el = video.value
  if (!el || typeof IntersectionObserver === 'undefined') return
  if (window.matchMedia?.('(prefers-reduced-motion: reduce)').matches) return

  observer = new IntersectionObserver(
    ([entry]) => {
      if (entry?.isIntersecting) {
        if (!el.src) el.src = props.src
        el.play().catch(() => {}) // 瀏覽器不讓自動播放就停在靜態圖
      } else {
        el.pause()
      }
    },
    { threshold: 0.35 }
  )
  observer.observe(el)
})

onBeforeUnmount(() => observer?.disconnect())
</script>

<style scoped>
.loop-video {
  display: block;
  width: 100%;
  height: auto;
  background: #e9e2d4;
}
</style>
