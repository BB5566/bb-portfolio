<template>
  <!--
    --mis 控制各色版錯位：1＝完全錯開、0＝對準。
    開場（data-intro="run"）先錯開，450ms 後滑到對準；之後桌機快速移動滑鼠或捲動會微微走位。
  -->
  <section
    id="brief"
    ref="heroEl"
    class="proof-hero"
    :data-intro="intro"
    aria-labelledby="proof-claim"
  >
    <button v-if="intro === 'run'" type="button" class="skip" @click="endIntro(true)">
      跳過開場 ⏭
    </button>

    <ProofFrame class="wrap grid">
      <span class="slug pr" style="--i: 0" aria-hidden="true">
        <span class="swatch">
          <i></i>
          <i></i>
          <i></i>
          <i></i>
        </span>
        <span class="slug-text">BB MADE · 打樣 · 2026 · CMYK</span>
        <span class="slug-text-sm">打樣 2026</span>
      </span>
      <span class="reg reg-tl" aria-hidden="true"></span>
      <span class="reg reg-br" aria-hidden="true"></span>
      <span class="bar" aria-hidden="true">
        <i v-for="n in 8" :key="n"></i>
        <b>C M Y K</b>
      </span>

      <!-- 大標佔滿版心；頭像與姓名職稱排成一組，桌機與手機邏輯一致 -->
      <div class="head">
        <h1 id="proof-claim" class="claim">
          <span
            v-for="plate in PLATES"
            :key="plate"
            :class="['plate', plate]"
            :aria-hidden="plate !== 'k'"
          >
            <span v-for="(line, i) in claimLines" :key="i" class="line">
              <template v-for="(part, j) in line" :key="j">
                <em v-if="part.kind === 'em'">{{ part.text }}</em>
                <small v-else-if="part.kind === 'small'">{{ part.text }}</small>
                <template v-else>{{ part.text }}</template>
              </template>
            </span>
          </span>
        </h1>
      </div>

      <div class="copy">
        <div class="intro">
          <div class="portrait pr" style="--i: 3">
            <div class="frame" :class="{ ready: halftoneReady }">
              <img
                ref="avatarEl"
                src="/avatar.webp?v=20261213a"
                :alt="`${name} 像素自畫像`"
                width="480"
                height="480"
                @load="renderHalftone"
              />
              <span class="halftone" aria-hidden="true">
                <canvas
                  v-for="plate in PLATES"
                  :key="plate"
                  :ref="(el) => setCanvas(plate, el)"
                  :class="['plate', plate]"
                ></canvas>
              </span>
            </div>
            <span class="reg" aria-hidden="true"></span>
          </div>
          <p class="who pr" style="--i: 3">{{ name }} — {{ copy.who }}</p>
          <div class="ctas pr" style="--i: 5">
            <a class="btn primary" href="#works">看作品 ↓</a>
            <button type="button" class="btn quick" @click="emit('quick')">60 秒看重點</button>
          </div>
        </div>
        <p v-if="copy.pitch" class="pitch pr" style="--i: 4">
          <span v-for="(part, i) in pitchParts" :key="i" class="pitch-part">{{ part }}</span>
        </p>
        <p class="how pr" style="--i: 6">{{ copy.how }}</p>
      </div>

      <!-- 手機排在按鈕下面、自介上面，不用捲就看得到 -->
      <ul v-if="stats.length" class="stats pr" style="--i: 7" aria-label="亮點數字">
        <li v-for="s in stats" :key="s.value">
          <b>{{ s.value }}</b>
          <span>{{ s.label }}</span>
        </li>
      </ul>
    </ProofFrame>
  </section>
</template>

<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import type { ProfileHeroProof, ProfileHighlight } from '@/types/models'
import ProofFrame from './ProofFrame.vue'
import {
  canAnimateHero,
  drawHalftone,
  shouldPlayIntro,
  splitClaimLine,
  startDrift,
  type PlateName
} from './proofMotion'

const props = defineProps<{
  name: string
  copy: ProfileHeroProof
  stats: ProfileHighlight[]
}>()

const emit = defineEmits<{ quick: [] }>()

// K 版是真正的文字（給讀者與報讀軟體），C／M／Y 是疊在後面的色版
const PLATES: PlateName[] = ['k', 'c', 'm', 'y']

const claimLines = computed(() => props.copy.claim_lines.map(splitClaimLine))

// 手機把自介依句號、分號分段；桌機仍維持同一段文字
const pitchParts = computed(() => {
  const pitch = props.copy.pitch?.trim()
  if (!pitch) return []
  return (pitch.match(/[^。；]+[。；]?/g) ?? [pitch]).map((part) => part.trim()).filter(Boolean)
})

// ── 四色網點頭像 ──
const avatarEl = ref<HTMLImageElement>()
const canvases: Partial<Record<PlateName, HTMLCanvasElement>> = {}
const halftoneReady = ref(false)

function setCanvas(plate: PlateName, el: unknown) {
  if (el instanceof HTMLCanvasElement) canvases[plate] = el
}

function renderHalftone() {
  const img = avatarEl.value
  if (halftoneReady.value || !img?.naturalWidth) return
  if (!canvases.k || !canvases.c || !canvases.m || !canvases.y) return
  halftoneReady.value = drawHalftone(img, canvases as Record<PlateName, HTMLCanvasElement>)
}

// ── 開場與走位 ──
// 在 setup 就決定，第一次畫面出來就是錯位狀態，不會先閃一下對準的樣子
const intro = ref<'run' | 'done' | 'skip' | undefined>(shouldPlayIntro() ? 'run' : undefined)
const heroEl = ref<HTMLElement>()
const timers: number[] = []
let stopDrift: (() => void) | null = null

function beginDrift() {
  // 手機與減少動態效果：只有開場，沒有走位
  if (!heroEl.value || !canAnimateHero()) return
  stopDrift = startDrift(heroEl.value)
}

function endIntro(skip: boolean) {
  if (intro.value !== 'run') return
  timers.forEach(clearTimeout)
  intro.value = skip ? 'skip' : 'done'
  // 對準動畫 0.9 秒，跑完才開始走位
  timers.push(
    window.setTimeout(
      () => {
        intro.value = undefined
        beginDrift()
      },
      skip ? 50 : 950
    )
  )
}

const onKey = (e: KeyboardEvent) => {
  if (e.key === 'Escape') endIntro(true)
}

onMounted(() => {
  if (avatarEl.value?.complete) renderHalftone()
  if (intro.value === 'run') {
    // 0～0.45 秒：裁切線畫出、C／M／Y 版陸續落下；之後 0.9 秒滑到對準，總長約 1.35 秒
    timers.push(window.setTimeout(() => endIntro(false), 450))
    window.addEventListener('keydown', onKey)
  } else {
    beginDrift()
  }
})

onBeforeUnmount(() => {
  timers.forEach(clearTimeout)
  window.removeEventListener('keydown', onKey)
  stopDrift?.()
})
</script>

<style scoped>
.proof-hero {
  --mis: 0;
  position: relative;
  padding: 28px 0 32px;
}

/* 開場先錯開；對準時 --mis 由 1 滑到 0 */
.proof-hero[data-intro='run'] {
  --mis: 1;
}

@media (prefers-reduced-motion: no-preference) {
  .proof-hero[data-intro='done'] {
    transition: --mis 0.9s var(--ease);
  }

  [data-intro='run'] .pr {
    animation: proof-print 0.6s var(--ease) both;
    animation-delay: calc(0.1s + var(--i, 0) * 60ms);
  }

  /* 自我介紹這段是手機首屏最大的內容（Lighthouse 的 LCP 元素）：只往上滑、不淡入，
     第一格就看得到，不用等排第 4 個的淡入（render delay 量到 1.9～2.5 秒） */
  [data-intro='run'] .pitch.pr {
    animation-name: proof-rise;
  }

  [data-intro='run'] .plate.c {
    animation: proof-plate 0.35s ease both 0.1s;
  }
  [data-intro='run'] .plate.m {
    animation: proof-plate 0.35s ease both 0.22s;
  }
  [data-intro='run'] .plate.y {
    animation: proof-plate 0.35s ease both 0.34s;
  }
}

@keyframes proof-print {
  from {
    opacity: 0;
    transform: translateY(8px);
  }
  to {
    opacity: 1;
    transform: none;
  }
}

@keyframes proof-rise {
  from {
    transform: translateY(8px);
  }
  to {
    transform: none;
  }
}

@keyframes proof-plate {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.skip {
  position: fixed;
  top: 72px;
  right: 14px;
  z-index: 80;
  font-family: var(--mono);
  font-size: var(--fs-ui);
  letter-spacing: 0.1em;
  padding: 8px 12px;
  border-radius: 999px;
  background: rgba(21, 22, 26, 0.85);
  color: #fff;
}

/* ── 色版 ── */
.plate {
  transform: translate(calc(var(--mis) * var(--dx, 0px)), calc(var(--mis) * var(--dy, 0px)));
}
/* 大標的錯位跟著字級走（em），字放多大錯位比例都一樣 */
.claim .plate.c {
  --dx: -0.2em;
  --dy: 0.075em;
}
.claim .plate.m {
  --dx: 0.18em;
  --dy: -0.06em;
}
.claim .plate.y {
  --dx: 0.045em;
  --dy: 0.135em;
}
/* 頭像是小張的，錯位用固定的小距離 */
.halftone .plate.c {
  --dx: -6px;
  --dy: 2px;
}
.halftone .plate.m {
  --dx: 5px;
  --dy: -2px;
}
.halftone .plate.y {
  --dx: 1px;
  --dy: 4px;
}

@media (prefers-reduced-motion: reduce) {
  .plate {
    transform: none;
  }
}

/* ── 版面：大標一整列 → 身分緊接按鈕 → 三個數字 → 自介。
   筆電的可視高度只有 650～800，按鈕與數字要排在自介前面才進得了第一屏 ── */
.grid {
  display: grid;
  grid-template-columns: 7fr 5fr;
  grid-template-areas:
    'head head'
    'intro intro'
    'stats stats'
    'pitch how';
  gap: 10px 64px;
  align-items: start;
}

.head {
  grid-area: head;
  position: relative;
  /* 大標字級：寬度剛好排滿版心，矮螢幕再照高度縮（色版錯位用這個 em） */
  font-size: clamp(44px, min(11.2vw, 17svh), 152px);
}
/* 自介那幾段直接當格線的子項，手機才能重排順序 */
.copy {
  display: contents;
}

.slug {
  position: absolute;
  left: 0;
  top: -22px;
  transform: translateY(-100%);
  font-family: var(--mono);
  font-size: var(--fs-mark);
  letter-spacing: 0.12em;
  color: var(--ink-2);
  white-space: nowrap;
  display: flex;
  gap: 14px;
  align-items: center;
}

/* 手機用的精簡版次標籤，桌機只顯示完整印刷標記 */
.slug-text-sm {
  display: none;
}

.swatch {
  display: inline-flex;
  gap: 2px;
}
.swatch i {
  width: 9px;
  height: 9px;
  display: block;
}

/* 色票：C M Y K 實色，後面四格是 50% 網 */
.swatch i:nth-child(1),
.bar i:nth-child(1) {
  background: var(--cy);
}
.swatch i:nth-child(2),
.bar i:nth-child(2) {
  background: var(--mg);
}
.swatch i:nth-child(3),
.bar i:nth-child(3) {
  background: var(--ye);
}
.swatch i:nth-child(4),
.bar i:nth-child(4) {
  background: var(--bk);
}
.bar i:nth-child(5) {
  background: #80d6f7;
}
.bar i:nth-child(6) {
  background: #f580c5;
}
.bar i:nth-child(7) {
  background: #fff880;
}
.bar i:nth-child(8) {
  background: #8f8d8e;
}

.bar {
  position: absolute;
  left: 0;
  bottom: -40px;
  display: flex;
  align-items: center;
  gap: 2px;
  pointer-events: none;
}
.bar i {
  width: 14px;
  height: 10px;
  display: block;
}
.bar b {
  font-family: var(--mono);
  font-size: var(--fs-mark);
  letter-spacing: 0.2em;
  margin-left: 8px;
  color: var(--ink-2);
  font-weight: 400;
}

/* 十字套準記號 */
.reg {
  position: absolute;
  width: 18px;
  height: 18px;
  border: 1px solid var(--ink);
  border-radius: 50%;
  pointer-events: none;
  z-index: 2;
}
.reg::before,
.reg::after {
  content: '';
  position: absolute;
  background: var(--ink);
}
.reg::before {
  left: -5px;
  right: -5px;
  top: 50%;
  height: 1px;
}
.reg::after {
  top: -5px;
  bottom: -5px;
  left: 50%;
  width: 1px;
}
.reg-tl {
  left: -40px;
  top: -40px;
}
.reg-br {
  right: -40px;
  bottom: -40px;
}

/* ── 大標：K 版在最上面，C／M／Y 疊在後面用色彩相乘 ── */
.claim {
  margin-top: 0;
  font-family: var(--serif);
  font-size: 1em;
  font-weight: 900;
  line-height: 1.25;
  letter-spacing: 0;
  margin-bottom: 0;
  font-feature-settings: 'palt' 1, 'halt' 1, 'chws' 1;
  position: relative;
  isolation: isolate;
}
.claim .plate {
  display: block;
}
.claim .plate.c,
.claim .plate.m,
.claim .plate.y {
  position: absolute;
  inset: 0;
  mix-blend-mode: multiply;
  pointer-events: none;
  z-index: -1;
}
.claim .plate.c {
  color: var(--cy);
}
.claim .plate.m {
  color: var(--mg);
}
.claim .plate.y {
  color: var(--ye);
}
.claim .line {
  display: block;
  white-space: nowrap;
}
.claim em {
  font-style: normal;
  font-family: var(--latin);
  font-weight: 700;
  letter-spacing: -0.02em;
}
.claim .plate.k em {
  color: var(--accent-ink);
}
.claim small {
  font-family: var(--sans);
  font-weight: 500;
  font-size: 0.26em;
  color: var(--ink-2);
  letter-spacing: 0.04em;
  vertical-align: middle;
}
.claim .plate.c small,
.claim .plate.m small,
.claim .plate.y small {
  visibility: hidden;
}

/* 頭像、身分與按鈕放在同一列、緊接在姓名後面，不再被推到版心最右側 */
.intro {
  grid-area: intro;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 10px 32px;
  min-width: 0;
}
.who {
  margin: 0;
  font-size: var(--fs-lead);
  font-weight: 700;
  text-wrap: pretty;
}
.pitch {
  grid-area: pitch;
  margin: 4px 0 0;
  font-size: var(--fs-lead);
  line-height: 1.8;
  max-width: 32em;
  color: var(--ink);
  text-wrap: pretty;
}
.pitch-part {
  display: inline;
}
.how {
  grid-area: how;
  margin: 4px 0 0;
  font-size: var(--fs-body);
  line-height: 1.7;
  max-width: 34em;
  padding-left: 14px;
  border-left: 2px solid var(--accent);
  text-wrap: pretty;
}

.ctas {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}
.btn {
  display: inline-flex;
  align-items: center;
  min-height: 48px;
  padding: 0 22px;
  border-radius: 12px;
  font: inherit;
  font-weight: 700;
  font-size: var(--fs-body);
  color: var(--ink);
  text-decoration: none;
  border: 1.5px solid var(--ink);
  background: transparent;
  cursor: pointer;
}
.btn.primary {
  background: var(--ink);
  color: var(--paper);
}
.btn.ghost {
  border-color: var(--rule);
}
/* 次要行動：白底＋墨色外框，對比夠、看得出可點，但仍是黑底「看作品」的配角 */
.btn.quick {
  background: #fff;
  border: 1.5px solid var(--ink);
  color: var(--ink);
  font-weight: 600;
}

/* ── 頭像：網點畫好後蓋掉原圖。跟姓名職稱排成一組，桌機與手機邏輯一致 ── */
.portrait {
  position: relative;
  flex: 0 0 auto;
  width: 56px;
}
.portrait .reg {
  right: -9px;
  top: -9px;
}
.frame {
  aspect-ratio: 1 / 1;
  border-radius: 14%;
  overflow: hidden;
  position: relative;
  background: #f7f3ec;
  transition:
    transform 0.35s var(--ease),
    box-shadow 0.35s var(--ease);
}
@media (hover: hover) and (prefers-reduced-motion: no-preference) {
  .portrait:hover .frame {
    transform: translateY(-2px) scale(1.05) rotate(-2deg);
    box-shadow: 0 8px 18px rgb(21 22 26 / 0.14);
  }
}
@media (prefers-reduced-motion: reduce) {
  .frame {
    transition: none;
  }
}
.frame img {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: opacity 0.6s;
}
.frame.ready img {
  opacity: 0;
}
.halftone canvas {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  mix-blend-mode: multiply;
}

/* 三個數字：前端一格、AI 一格、規模一格，像打樣單上的檢查欄 */
.stats {
  grid-area: stats;
  list-style: none;
  margin: 0;
  padding: 10px 0 0;
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 32px;
  border-top: 1.5px solid var(--ink);
}
.stats b {
  display: block;
  font-family: var(--latin);
  font-weight: 700;
  font-size: var(--fs-big);
  line-height: 1.05;
  letter-spacing: -0.02em;
  white-space: nowrap;
  font-variant-numeric: tabular-nums;
}
.stats span {
  display: block;
  font-size: var(--fs-body);
  color: var(--ink);
  line-height: 1.6;
  margin-top: 4px;
}

/* 桌機：大標與下方資訊多留一點距離；自介與上方拉開，短螢幕時落在首屏折線下方，避免被切半行 */
@media (min-width: 901px) {
  .intro {
    margin-top: 6px;
    gap: 10px 16px;
  }
  /* 頭像與姓名靠緊成一組，按鈕再拉開一點，才不會被讀成同一段 */
  .ctas {
    margin-left: 16px;
  }
  /* 兩顆按鈕加大點擊熱區，避免主要行動被看成姓名旁的標籤 */
  .ctas .btn {
    justify-content: center;
    min-width: 140px;
  }
  .stats {
    padding-top: 4px;
  }
  /* 三個數字之間加細直線，像打樣單上一格一格的檢查欄 */
  .stats li + li {
    border-left: 1px solid var(--rule);
    padding-left: 32px;
  }
  .pitch,
  .how {
    margin-top: clamp(64px, 10svh, 112px);
  }
}

@media (max-width: 900px) {
  .proof-hero {
    padding: 16px 0 48px;
  }
  /* 單欄（641～900）：大標 → 小頭像＋身分＋按鈕 → 三個數字 → 自介；640 以下再重排 */
  .grid {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 0;
  }
  .head {
    display: contents;
  }
  .slug {
    position: static;
    transform: none;
    margin-bottom: 14px;
    order: 0;
  }
  .claim {
    order: 1;
    font-size: clamp(34px, 11.2vw, 96px);
  }
  .intro {
    order: 2;
    flex-direction: column;
    align-items: stretch;
    gap: 14px;
    margin-top: 14px;
  }
  .stats {
    order: 3;
    margin-top: 16px;
  }
  .pitch {
    order: 4;
    margin-top: 22px;
  }
  .how {
    order: 5;
    margin-top: 14px;
  }
  .portrait {
    width: 56px;
    align-self: flex-start;
  }
  .portrait .reg,
  .reg-tl,
  .reg-br {
    display: none;
  }
  .bar {
    bottom: -30px;
  }
}

/* 手機：小頭像貼在姓名左側；三個數字改成數字在上、說明在下的清單 */
@media (max-width: 640px) {
  .grid {
    display: grid;
    grid-template-columns: 56px minmax(0, 1fr);
    grid-template-areas:
      'slug slug'
      'claim claim'
      'portrait who'
      'ctas ctas'
      'stats stats'
      'pitch pitch'
      'how how';
    column-gap: 10px;
    row-gap: 0;
  }
  .slug {
    grid-area: slug;
    gap: 8px;
    margin-bottom: 14px;
  }
  /* 手機只留色塊與精簡版次標籤，完整印刷標記不佔首屏高度 */
  .slug-text {
    display: none;
  }
  .slug-text-sm {
    display: inline;
  }
  .claim {
    grid-area: claim;
  }
  .portrait {
    grid-area: portrait;
    justify-self: start;
    align-self: center;
    width: 56px;
    margin-top: 14px;
  }
  .intro {
    display: contents;
  }
  /* 手機字級降一階，讓姓名與職稱在同一行讀完，也跟頭像垂直置中 */
  .who {
    grid-area: who;
    align-self: center;
    font-size: var(--fs-ui);
    line-height: 1.5;
    margin-top: 14px;
  }
  .ctas {
    grid-area: ctas;
    flex-wrap: nowrap;
    gap: 10px;
    margin-top: 20px;
  }
  /* 單欄三列：三項對齊，不會有第三項孤立在左下角 */
  .stats {
    grid-area: stats;
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 0;
    padding: 6px 0 0;
    margin-top: 18px;
  }
  .pitch {
    grid-area: pitch;
    margin-top: 32px;
    line-height: 1.85;
  }
  .pitch-part {
    display: block;
  }
  .pitch-part + .pitch-part {
    margin-top: 6px;
  }
  .how {
    grid-area: how;
    line-height: 1.8;
  }
  .stats li {
    display: block;
    min-width: 0;
    padding: 14px 0;
    border-bottom: 1px solid var(--rule);
  }
  .stats li:last-child {
    border-bottom: 0;
  }
  .stats b {
    font-size: var(--fs-h2);
    /* 極窄螢幕（320）寧可折行，也不要撐出水平捲動 */
    white-space: normal;
  }
  /* 說明退一階灰、貼緊數字，讓數字先被看到；組與組之間再靠分隔線留白 */
  .stats span {
    margin-top: 0;
    font-size: var(--fs-body);
    line-height: 1.45;
    color: var(--ink-2);
  }
  .ctas .btn {
    justify-content: center;
    white-space: nowrap;
  }
  .ctas .btn.primary {
    flex: 1;
    padding: 0 12px;
  }
  .ctas .btn.quick {
    flex: 0 0 auto;
    padding: 0 14px;
  }
}
</style>
