<template>
  <!-- 作品牆：墨色桌面上貼滿各作品的成品圖，兩排反向慢慢滑過。上下緣是郵票齒孔 -->
  <section ref="wallEl" class="proof-wall ink-band" aria-labelledby="proof-wall-title">
    <div class="wrap head">
      <h2 id="proof-wall-title">{{ projects.length }} 件作品，攤開來看</h2>
      <p>網站、AI 工具、品牌與活動視覺，都是實際做過的成品。點任一張看完整做法。</p>
    </div>

    <div v-for="(row, r) in rows" :key="r" class="row" :class="{ reverse: r === 1 }">
      <ul class="track" :style="{ '--dur': `${row.length * 6}s` }">
        <!-- 第二份只為了接成無縫循環，報讀與 Tab 都跳過 -->
        <template v-for="copy in 2" :key="copy">
          <li
            v-for="(t, i) in row"
            :key="`${copy}-${t.key}`"
            class="tile"
            :class="{ dup: copy === 2 }"
            :style="tileStyle(i + r)"
            :aria-hidden="copy === 2 ? 'true' : undefined"
          >
            <RouterLink
              class="print"
              :to="projectRoute(t.project)"
              :tabindex="copy === 2 ? -1 : undefined"
            >
              <img
                :src="t.src"
                :alt="t.caption === t.project.title ? '' : t.caption"
                :width="t.width"
                height="320"
                :loading="near ? 'eager' : 'lazy'"
                decoding="async"
                @error="useFallback($event, t.fallback)"
              />
              <span class="print-label">{{ t.project.title }}</span>
              <span v-if="t.stamp" class="stamp" aria-hidden="true">{{ t.stamp }}</span>
            </RouterLink>
          </li>
        </template>
      </ul>
    </div>
  </section>
</template>

<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { RouterLink } from 'vue-router'
import type { Project } from '@/types/models'
import { projectRoute } from '@/utils/projectLink'
import { buildWall } from './wall'

const props = defineProps<{ projects: Project[] }>()

// 輪流分到兩排
const rows = computed(() => {
  const tiles = buildWall(props.projects)
  return [tiles.filter((_, i) => i % 2 === 0), tiles.filter((_, i) => i % 2 === 1)]
})

// 每張歪一點、高低錯開一點，像手貼上去的；固定的值，每次進來長得一樣
const TILTS = [-2.2, 1.4, -0.8, 2.1, -1.6, 0.9, -2.6, 1.8]
const LIFTS = [0, 10, -6, 4, -10, 8, -2, 6]
const tileStyle = (i: number) => ({
  '--tilt': `${TILTS[i % TILTS.length]}deg`,
  '--lift': `${LIFTS[i % LIFTS.length]}px`
})

// 牆一直在滑，圖等「快進畫面」才載的話，滑進來時常常還是灰的。
// 使用者開始往下捲之後，牆離畫面還有 400px 就整面改成立刻載入。
// 不捲就不提早載：手機首屏只差一點就碰到牆，一開頁就載 23 張會拖慢首屏（Lighthouse LCP 2.9→3.2 秒）
const wallEl = ref<HTMLElement>()
const near = ref(false)
let observer: IntersectionObserver | undefined
const watchWall = () => {
  if (!('IntersectionObserver' in window) || !wallEl.value) {
    near.value = true
    return
  }
  observer = new IntersectionObserver(
    (entries) => {
      if (entries.some((e) => e.isIntersecting)) {
        near.value = true
        observer?.disconnect()
      }
    },
    { rootMargin: '400px 0px' }
  )
  observer.observe(wallEl.value)
}
onMounted(() => window.addEventListener('scroll', watchWall, { once: true, passive: true }))
onBeforeUnmount(() => {
  window.removeEventListener('scroll', watchWall)
  observer?.disconnect()
})

function useFallback(e: Event, src: string) {
  const img = e.target as HTMLImageElement
  if (img.src.endsWith(src)) return
  img.src = src
}
</script>

<style scoped>
.proof-wall {
  margin: 24px 0 0;
  padding: 64px 0 72px;
}

.head {
  display: flex;
  justify-content: space-between;
  align-items: end;
  flex-wrap: wrap;
  gap: 12px 40px;
  margin-bottom: 28px;
}

.head h2 {
  margin: 0;
  font-size: var(--fs-h2);
  font-weight: 900;
  letter-spacing: 0.02em;
}

.head p {
  max-width: 30em;
  margin: 0;
  font-size: var(--fs-body);
  line-height: 1.7;
  color: #d9d4c8;
}

.row {
  --h: 168px;

  padding: 14px 0;
}

.track {
  display: flex;
  width: max-content;
  margin: 0;
  padding: 0;
  list-style: none;
  animation: slide var(--dur) linear infinite;
}

.reverse .track {
  animation-direction: reverse;
}

/* 滑鼠移上去或 Tab 進來就停，才點得到 */
.row:hover .track,
.row:focus-within .track {
  animation-play-state: paused;
}

@keyframes slide {
  to {
    transform: translateX(-50%);
  }
}

.tile {
  flex: none;
  padding: 0 14px;
  transform: translateY(var(--lift));
}

.tile:hover,
.tile:focus-within {
  z-index: 1;
}

.tile img {
  display: block;
  width: auto;
  height: var(--h);
  background: var(--rule);
}

.print-label {
  max-width: 100%;
  overflow: hidden;
  white-space: nowrap;
  text-overflow: ellipsis;
}

/* 校對章：印在右上角，蓋歪一點 */
.stamp {
  position: absolute;
  top: 16px;
  right: 14px;
  padding: 3px 9px;
  border: 2px solid var(--accent-ink);
  border-radius: 6px;
  background: rgb(255 255 255 / 88%);
  color: var(--accent-ink);
  font-size: var(--fs-small);
  font-weight: 900;
  letter-spacing: 0.12em;
  transform: rotate(-8deg);
}

@media (max-width: 640px) {
  .proof-wall {
    padding: 56px 0 64px;
  }

  .head {
    margin-bottom: 20px;
  }

  .row {
    --h: 132px;

    padding: 12px 0;
  }

  .tile {
    padding: 0 9px;
  }
}

/* 減少動態效果或觸控裝置（沒有滑過可以暫停）：不自動滑，改成用手指左右滑的一排 */
@media (prefers-reduced-motion: reduce), (hover: none) {
  .row {
    overflow-x: auto;
  }

  .track {
    animation: none;
    padding: 0 24px;
  }

  .dup {
    display: none;
  }

  .tile {
    transform: none;
  }
}
</style>
