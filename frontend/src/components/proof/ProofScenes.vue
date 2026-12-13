<template>
  <!-- 作品頁的場景：像遊戲介紹頁一段一段介紹玩法。
       每段一句大標、一段說明、一張圖；專色淡網的色場跟紙色交錯，圖片左右交換 -->
  <section class="scenes" :style="{ '--spot': spot }" aria-labelledby="scenes-title">
    <h2 id="scenes-title" class="visually-hidden">重點</h2>
    <article
      v-for="(scene, i) in scenes"
      :id="sceneId(i)"
      :key="scene.heading"
      class="scene"
      :class="{ tint: i % 2 === 0, flip: i % 2 === 1 }"
    >
      <div class="wrap scene-in">
        <div class="scene-text">
          <p class="scene-no" aria-hidden="true">
            <span class="chip"></span>
            SCENE {{ String(i + 1).padStart(2, '0') }}
          </p>
          <h3>{{ scene.heading }}</h3>
          <p class="scene-body">{{ scene.text }}</p>
        </div>
        <figure
          class="scene-fig"
          :class="{
            'spot-fig': scene.figure !== 'compare' && scene.image,
            left: i % 2 === 1,
            tall: (scene.height ?? 0) > (scene.width ?? 0) * 1.4
          }"
        >
          <RatioBars
            v-if="scene.figure === 'compare' && compare"
            class="scene-bars"
            v-bind="compare"
          />
          <!-- 點了放大：卡片圖在手機上縮很小，字要放大才看得清楚 -->
          <button
            v-else-if="scene.image"
            type="button"
            class="spot-plate zoom"
            :style="{ '--tilt': `${TILTS[i % TILTS.length]}deg` }"
            :aria-label="`放大：${scene.alt ?? scene.heading}`"
            @click="emit('zoom', zoomIndex(i))"
          >
            <img
              :src="scene.image"
              :alt="scene.alt ?? scene.heading"
              :width="scene.width"
              :height="scene.height"
              loading="lazy"
              decoding="async"
            />
          </button>
        </figure>
      </div>
    </article>
  </section>
</template>

<script setup lang="ts">
import type { ProjectCaseStudy, ProjectScene } from '@/types/models'
import RatioBars from './RatioBars.vue'

const props = defineProps<{
  scenes: ProjectScene[]
  spot: string
  compare?: ProjectCaseStudy['compare']
}>()

// zoom 送出的是「第幾張有圖的場景」，作品頁拿它對到燈箱裡的位置
const emit = defineEmits<{ zoom: [index: number] }>()
const zoomIndex = (i: number) => props.scenes.slice(0, i).filter((s) => s.image).length

// 圖歪的角度用固定值（跟作品頁樣張同一組的一部分），每次進來長得一樣
const TILTS = [-1.4, 1.1, -0.9, 1.5]

const sceneId = (i: number) => `scene-${i + 1}`
</script>

<style scoped>
.scenes {
  position: relative;
  z-index: 2;
  margin: 8px 0 0;
}

.visually-hidden {
  position: absolute;
  width: 1px;
  height: 1px;
  overflow: hidden;
  clip: rect(0 0 0 0);
  white-space: nowrap;
}

/* 一段＝一個色場。淡網＝專色 18% 疊在紙色上（墨色字放上面對比都在 12:1 以上） */
.scene {
  padding: 88px 0;
}

.scene.tint {
  background: color-mix(in srgb, var(--spot) 18%, var(--paper));
}

.scene-in {
  display: grid;
  grid-template-columns: minmax(0, 5fr) minmax(0, 7fr);
  align-items: center;
  gap: 56px;
}

.flip .scene-in {
  grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
}

.flip .scene-text {
  order: 2;
}

.scene-no {
  display: flex;
  align-items: center;
  gap: 10px;
  margin: 0 0 14px;
  font-family: var(--mono);
  font-size: var(--fs-small);
  letter-spacing: 0.2em;
  color: var(--ink-2);
}

/* 小色票：這件作品的專色實地 */
.chip {
  width: 18px;
  height: 18px;
  background: var(--spot);
  box-shadow: inset 0 0 0 1px rgb(21 22 26 / 0.15);
}

.scene h3 {
  margin: 0 0 18px;
  font-size: var(--fs-scene);
  font-weight: 900;
  line-height: 1.18;
  letter-spacing: 0.01em;
  text-wrap: balance;
  /* 中文只在標點與空格斷行（不把「程式碼」拆開），真的放不下才硬斷 */
  word-break: keep-all;
  overflow-wrap: anywhere;
}

.scene-body {
  max-width: 30em;
  margin: 0;
  font-size: var(--fs-lead);
  line-height: 1.8;
}

.scene-fig {
  margin: 0;
}

/* 直式圖（手機畫面）不撐滿欄寬，不然一張圖比整段還高。白邊樣張與專色色塊在 proof-page.css（.spot-fig） */
.scene-fig.tall {
  width: min(100%, 300px);
  justify-self: center;
}

@media (hover: hover) {
  .scene:hover .spot-plate {
    transform: rotate(0deg);
  }
}

/* 圖是按鈕：拿掉按鈕的預設外觀，樣張外觀照 proof-page.css 的 .spot-plate */
.zoom {
  width: 100%;
  border: 0;
  font: inherit;
  cursor: zoom-in;
}

.scene-bars {
  padding: 24px 28px;
  background: #fff;
  border: 0;
  border-radius: 14px;
}

@media (max-width: 900px) {
  .scene {
    padding: 56px 0;
  }

  .scene-in,
  .flip .scene-in {
    grid-template-columns: minmax(0, 1fr);
    gap: 32px;
  }

  .flip .scene-text {
    order: 0;
  }
}
</style>
