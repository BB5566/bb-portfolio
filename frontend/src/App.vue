<script setup lang="ts">
import { onMounted, onUnmounted, ref, computed, defineAsyncComponent } from 'vue'
import { RouterView, useRoute } from 'vue-router'
import { useHead } from '@unhead/vue'
import LoadingSpinner from '@/components/LoadingSpinner.vue'
import ErrorBoundary from '@/components/ErrorBoundary.vue'
import GlobalBackground from '@/components/GlobalBackground.vue'

// 自訂游標用到 gsap，要顯示時才載入：紙色首頁不顯示，就不必預載整包動畫庫
const CustomCursor = defineAsyncComponent(() => import('@/components/CustomCursor.vue'))

// 自訂游標只在前台、且有滑鼠的裝置顯示；後台 admin 與觸控裝置用原生游標
const route = useRoute()
const hasFinePointer =
  typeof window === 'undefined' || !window.matchMedia('(pointer: coarse)').matches
const isPaper = computed(() => route.meta.paper === true)
// 路由還沒解析完時 meta 是空的，別在那一瞬間把深色頁的游標與背景先載進來
const isDark = computed(() => route.matched.length > 0 && !isPaper.value)
const showCustomCursor = computed(
  () => hasFinePointer && !route.path.startsWith('/admin') && isDark.value
)

// 紙色頁面捲過頭時露出的底色也要是紙色，不是全站預設的深色
useHead(() => (isPaper.value ? { bodyAttrs: { style: 'background: #f5f1e9' } } : {}))

// 頁面滾動進度條
const scrollProgress = ref(0)

const updateScrollProgress = () => {
  const scrollTop = window.scrollY
  const docHeight = document.documentElement.scrollHeight - window.innerHeight
  scrollProgress.value = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0
}

onMounted(() => {
  // GSAP 與 ScrollTrigger 由各動畫元件在自己的 onMounted 內 registerPlugin，
  // 此處不再重複動態載入（gsap 已隨首屏元件靜態打包，原 dynamic import 無實際效果）
  document.documentElement.setAttribute('data-theme', 'dark')
  window.addEventListener('scroll', updateScrollProgress, { passive: true })
})

onUnmounted(() => {
  window.removeEventListener('scroll', updateScrollProgress)
})
</script>

<template>
  <div class="app" :class="{ 'is-paper': isPaper }">
    <a href="#main-content" class="skip-to-content">跳至主要內容</a>

    <!-- 頁面滾動進度條 -->
    <div
      v-if="!isPaper"
      class="scroll-progress-bar"
      :style="{ width: scrollProgress + '%' }"
      role="progressbar"
      aria-label="頁面捲動進度"
      :aria-valuenow="Math.round(scrollProgress)"
      aria-valuemin="0"
      aria-valuemax="100"
    />

    <!-- 四周壓暗只給深色頁；紙色頁換頁空檔會露出一圈灰 -->
    <GlobalBackground v-if="isDark" />
    <CustomCursor v-if="showCustomCursor" />
    <LoadingSpinner />
    <ErrorBoundary>
      <RouterView v-slot="{ Component, route: matchedRoute }">
        <Transition :name="(matchedRoute.meta.transition as string) || 'fade'" mode="out-in">
          <component :is="Component" :key="matchedRoute.path" />
        </Transition>
      </RouterView>
    </ErrorBoundary>
  </div>
</template>

<style>
/* ============================================
   APP-LEVEL STYLES
   Note: Core design system is in design-system.css
   ============================================ */

/* Skip to content - Accessibility */
.skip-to-content {
  position: absolute;
  left: -9999px;
  top: auto;
  width: 1px;
  height: 1px;
  overflow: hidden;
  z-index: 99999;
  padding: 1rem 2rem;
  background: var(--volt);
  color: var(--ink);
  font-family: var(--font-body);
  font-weight: 700;
  text-decoration: none;
  border-radius: 0 0 8px 0;
}

.skip-to-content:focus {
  position: fixed;
  left: 0;
  top: 0;
  width: auto;
  height: auto;
  outline: 2px solid var(--ink);
  outline-offset: -2px;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.4);
}

/* App Container */
.app {
  min-height: 100vh;
  min-height: 100dvh;
  position: relative;
}

/* 頁面滾動進度條 */
.scroll-progress-bar {
  position: fixed;
  top: 0;
  left: 0;
  height: 2px;
  background: linear-gradient(90deg, var(--volt), #c19a6b);
  z-index: 9999;
  transition: width 0.1s linear;
  box-shadow: 0 0 8px rgba(225, 193, 110, 0.5);
  pointer-events: none;
}

/* 紙色版頁面：NProgress 與無障礙跳轉按鈕改回暖紅與紙墨 */
.app.is-paper .skip-to-content {
  background: #1b1916;
  color: #f4efe6;
}

body:has(.app.is-paper) #nprogress .bar {
  background: #b83a2a !important;
}

body:has(.app.is-paper) #nprogress .peg {
  box-shadow:
    0 0 10px #b83a2a,
    0 0 5px #b83a2a !important;
}

/* NProgress Styling */
#nprogress .bar {
  background: var(--volt) !important;
  height: 2px !important;
}

#nprogress .peg {
  box-shadow:
    0 0 10px var(--volt),
    0 0 5px var(--volt) !important;
}

/* Page Transitions */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.scale-enter-active,
.scale-leave-active {
  transition: all 0.3s ease;
}

.scale-enter-from {
  opacity: 0;
  transform: scale(0.95);
}

.scale-leave-to {
  opacity: 0;
  transform: scale(1.05);
}

.sheet-enter-active,
.sheet-leave-active {
  transition:
    opacity 0.22s ease,
    transform 0.22s ease;
}

.sheet-enter-from {
  opacity: 0;
  transform: translateY(14px);
}

.sheet-leave-to {
  opacity: 0;
  transform: translateY(-8px);
}

/* Reduced Motion Support */
@media (prefers-reduced-motion: reduce) {
  *,
  *::before,
  *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
  }

  html {
    scroll-behavior: auto;
  }
}

/* Touch Device Cursor */
@media (hover: none) {
  body {
    cursor: auto;
  }
}
</style>
