<template>
  <section id="works" class="proof-works" aria-labelledby="proof-works-title">
    <ProofFrame class="wrap">
      <div class="shead">
        <h2 id="proof-works-title">
          打樣
          <small>{{ countLabel }}</small>
        </h2>
        <button
          v-if="others.length"
          type="button"
          class="more"
          :aria-expanded="showAll"
          aria-controls="proof-works-all"
          @click="showAll = !showAll"
        >
          {{ showAll ? '收起' : `看全部 ${projects.length} 件` }} {{ showAll ? '↑' : '→' }}
        </button>
      </div>
    </ProofFrame>

    <!-- 精選：跟作品頁的場景同一套排法。一件一條滿版色帶，專色淡網與紙色交錯、圖文左右交換；
         大標是作品名，下面是結果、對照條或拖曳比較、按鈕；圖印成白邊樣張，後面墊這件作品的專色 -->
    <article
      v-for="(p, i) in featured"
      :key="p.id"
      ref="bandEls"
      class="band"
      :class="{
        tint: i % 2 === 0,
        flip: i % 2 === 1,
        open: playing && p.case_study?.demo === 'pipeline'
      }"
      :style="{ '--spot': p.showcase?.spot }"
    >
      <div class="wrap band-in">
        <div class="band-text">
          <p class="band-no">
            <span class="chip" aria-hidden="true"></span>
            BB {{ code(p) }}
            <template v-if="p.category">· {{ p.category.name }}</template>
          </p>
          <h3>
            <RouterLink :to="projectRoute(p)">{{ p.title }}</RouterLink>
          </h3>
          <dl v-if="p.case_study" class="case">
            <!-- 手機只留結果，問題與做法在作品頁 -->
            <dt class="detail">問題</dt>
            <dd class="detail">{{ p.case_study.problem }}</dd>
            <dt>結果</dt>
            <dd class="result">{{ p.case_study.result }}</dd>
          </dl>

          <template v-if="p.case_study?.compare">
            <RatioBars v-if="i === 0" class="band-bars" v-bind="p.case_study.compare" />
            <SizeCompare v-else v-bind="p.case_study.compare" />
          </template>

          <div v-if="p.technologies?.length" class="tags detail">
            <span v-for="t in p.technologies.slice(0, 5)" :key="t">{{ t }}</span>
          </div>

          <!-- 每件都有「看完整做法」；有東西可以親手試的再多一顆 -->
          <div class="act">
            <button
              v-if="p.case_study?.demo === 'pipeline'"
              ref="playButton"
              type="button"
              class="act-btn"
              :aria-expanded="playing"
              aria-controls="proof-play"
              @click="togglePlay"
            >
              ▶ 親手跑一次
            </button>
            <a
              v-else-if="p.project_link"
              class="act-btn"
              :href="p.project_link"
              target="_blank"
              rel="noopener"
            >
              試玩正式站 ↗
            </a>
            <RouterLink class="act-btn ghost" :to="projectRoute(p)">看完整做法 →</RouterLink>
          </div>
        </div>

        <!-- 圖也能點進作品頁（標題已經是連結，所以圖這個連結不給鍵盤和報讀器重複一次） -->
        <RouterLink
          class="band-fig spot-fig"
          :class="{ left: i % 2 === 1 }"
          :to="projectRoute(p)"
          tabindex="-1"
          aria-hidden="true"
        >
          <span class="spot-plate" :style="{ '--tilt': `${TILTS[i % TILTS.length]}deg` }">
            <!-- 有桌機與手機截圖就疊成一組原尺寸的畫面，不把封面放大裁切 -->
            <span v-if="screens(p)" class="duo">
              <img
                class="desk"
                :src="screens(p)!.desk.image_url"
                alt=""
                width="1440"
                height="900"
                loading="lazy"
                decoding="async"
              />
              <img
                class="phone"
                :src="screens(p)!.phone.image_url"
                alt=""
                width="780"
                height="1688"
                loading="lazy"
                decoding="async"
              />
            </span>
            <img
              v-else-if="p.cover_image_url"
              :src="p.cover_image_url"
              alt=""
              width="1200"
              height="675"
              loading="lazy"
              decoding="async"
            />
          </span>
        </RouterLink>
      </div>

      <!-- 親手跑一次：桌機在這條色帶下面展開；手機蓋滿整個畫面（版心寬度放外層，蓋滿時才不會被縮窄） -->
      <div v-if="playing && p.case_study?.demo === 'pipeline'" class="wrap">
        <div
          id="proof-play"
          class="play"
          role="region"
          aria-label="親手跑一次地端 AI 內容產線"
          @keydown.esc="togglePlay"
        >
          <div class="play-head">
            <span>CASE STUDY · 地端 AI 內容產線 · 2026/07 起一人重建</span>
            <button ref="closeButton" type="button" @click="togglePlay">收合 ✕</button>
          </div>
          <div class="play-body">
            <h3>親手跑一次這條產線。</h3>
            <p>
              點一個輸入，看它在本機怎麼變成文件。考題與逐字核對流程是真的；海報與貼文為示意稿。
            </p>
            <PipelineDemo />
          </div>
        </div>
      </div>
    </article>

    <!-- 精選看完就接著這條入口：一疊其他作品的小樣張＋還有幾件。標題旁的「看全部」滑過色帶後就看不到了 -->
    <div v-if="others.length" class="wrap more-wrap">
      <button
        type="button"
        class="more-big"
        :aria-expanded="showAll"
        aria-controls="proof-works-all"
        @click="showAll = !showAll"
      >
        <span class="stack" aria-hidden="true">
          <img
            v-for="(p, i) in stackCovers"
            :key="p.id"
            :src="wallThumb(p.cover_image_url!)"
            :style="{ '--tilt': `${STACK_TILTS[i]}deg` }"
            alt=""
            width="96"
            height="54"
            loading="lazy"
            decoding="async"
            @error="useOriginal($event, p.cover_image_url!)"
          />
        </span>
        <span class="more-text">
          <b>
            {{ showAll ? `全部 ${projects.length} 件都在下面` : `還有 ${others.length} 件作品` }}
          </b>
          <span class="detail">網站、AI 工具、品牌與活動視覺，都是實際做過的成品</span>
          <span class="go-sm">{{ showAll ? '收起 ↑' : `看全部 ${projects.length} 件 ↓` }}</span>
        </span>
        <span class="more-go">{{ showAll ? '收起 ↑' : `看全部 ${projects.length} 件 ↓` }}</span>
      </button>
    </div>

    <!-- 其他作品做成色票卡：上面封面、下面白條寫色號式編號與名稱，支援依類別篩選 -->
    <div v-if="showAll" class="wrap">
      <div v-if="othersCategories.length > 1" class="cat-chips" role="group" aria-label="篩選作品類別">
        <button
          type="button"
          class="cat-chip"
          :class="{ active: activeCat === 'all' }"
          :aria-pressed="activeCat === 'all'"
          @click="activeCat = 'all'"
        >
          全部 ({{ others.length }})
        </button>
        <button
          v-for="cat in othersCategories"
          :key="cat.name"
          type="button"
          class="cat-chip"
          :class="{ active: activeCat === cat.name }"
          :aria-pressed="activeCat === cat.name"
          @click="activeCat = cat.name"
        >
          {{ cat.name }} ({{ cat.count }})
        </button>
      </div>
      <ul id="proof-works-all" class="all">
        <li v-for="p in filteredOthers" :key="p.id">
          <RouterLink :to="projectRoute(p)">
            <span class="chip-img">
              <img
                v-if="p.cover_image_url"
                :src="p.cover_image_url"
                alt=""
                width="1200"
                height="675"
                loading="lazy"
                decoding="async"
              />
            </span>
            <span class="label">
              <span class="label-top">
                <span class="code">
                  BB {{ code(p) }}
                  <template v-if="p.category">· {{ p.category.name }}</template>
                </span>
                <span v-if="stampFor(p)" class="chip-stamp">{{ stampFor(p) }}</span>
              </span>
              <span class="title">{{ p.title }}</span>
            </span>
          </RouterLink>
        </li>
      </ul>
    </div>
  </section>
</template>

<script setup lang="ts">
import { computed, defineAsyncComponent, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { observeReveal } from './proofMotion'
import { RouterLink } from 'vue-router'
import type { Project } from '@/types/models'
import { useGtag } from '@/plugins/gtag'
import { projectRoute } from '@/utils/projectLink'
import { stampFor, wallThumb } from './wall'
import ProofFrame from './ProofFrame.vue'
import RatioBars from './RatioBars.vue'
import SizeCompare from './SizeCompare.vue'

const { trackEvent } = useGtag()

// 產線示範按了才載入，首頁不用先付這段程式
const PipelineDemo = defineAsyncComponent(() => import('./PipelineDemo.vue'))

const props = defineProps<{ projects: Project[] }>()

// 有填 case_study 的才是精選（內容在 ProjectSeeder）
const featured = computed(() => props.projects.filter((p) => p.case_study))
const others = computed(() => props.projects.filter((p) => !p.case_study))

const showAll = ref(false)
const activeCat = ref<string>('all')

const othersCategories = computed(() => {
  const counts = new Map<string, number>()
  for (const p of others.value) {
    const name = p.category?.name
    if (name) counts.set(name, (counts.get(name) ?? 0) + 1)
  }
  return Array.from(counts, ([name, count]) => ({ name, count }))
})

const filteredOthers = computed(() =>
  activeCat.value === 'all'
    ? others.value
    : others.value.filter((p) => p.category?.name === activeCat.value)
)

// 入口那疊小樣張：其他作品裡有封面的前 5 件，用作品牆的小圖（沒有小圖就退回原圖）
const stackCovers = computed(() => others.value.filter((p) => p.cover_image_url).slice(0, 5))
const STACK_TILTS = [-6, 3, -2, 5, -4]
function useOriginal(e: Event, url: string) {
  const img = e.target as HTMLImageElement
  if (img.src !== new URL(url, location.href).href) img.src = url
}

// 樣張歪的角度用固定值（跟作品頁場景同一組），每次進來長得一樣
const TILTS = [-1.4, 1.1, -0.9, 1.5]

// 圖集裡的桌機版與手機版截圖（圖說寫「桌機」「手機」的），兩張都有才用
function screens(p: Project) {
  const shots = (p.galleries ?? []).filter((g) => !g.caption?.startsWith('改版前'))
  const desk = shots.find((g) => g.caption?.includes('桌機'))
  const phone = shots.find((g) => g.caption?.includes('手機'))
  return desk && phone ? { desk, phone } : null
}

// 編號連續：精選卡先編（01 起），其他作品接著編
const code = (p: Project) =>
  String([...featured.value, ...others.value].indexOf(p) + 1).padStart(2, '0')

// 展開後整區就是全部作品，標題跟著換
const countLabel = computed(() =>
  showAll.value
    ? `全部 ${props.projects.length} 件`
    : `精選 ${featured.value.length} / ${props.projects.length}`
)
const playing = ref(false)
const playButton = ref<HTMLButtonElement[]>()
// 兩顆按鈕都在 v-for 的色帶裡，Vue 給的是陣列
const closeButton = ref<HTMLButtonElement[]>()

const isPhone = () => window.matchMedia?.('(max-width: 900px)').matches ?? false

async function togglePlay() {
  playing.value = !playing.value
  if (playing.value) trackEvent('open_pipeline_demo')
  // 手機是全螢幕，背後的頁面先不要捲
  document.body.style.overflow = playing.value && isPhone() ? 'hidden' : ''
  await nextTick()
  if (playing.value) {
    closeButton.value?.[0]?.focus({ preventScroll: true })
    if (!isPhone()) document.getElementById('proof-play')?.scrollIntoView({ behavior: 'smooth' })
  } else {
    playButton.value?.[0]?.focus()
  }
}

const bandEls = ref<HTMLElement[]>([])
let stopBands: (() => void) | null = null

const setupBandReveal = () => {
  stopBands?.()
  stopBands = observeReveal(bandEls.value)
}

onMounted(setupBandReveal)
watch(
  () => featured.value.length,
  async () => {
    await nextTick()
    setupBandReveal()
  }
)

onBeforeUnmount(() => {
  stopBands?.()
  document.body.style.overflow = ''
})
</script>

<style scoped>
.proof-works {
  padding: 60px 0 48px;
}

.shead {
  display: flex;
  justify-content: space-between;
  align-items: baseline;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 22px;
}

.shead h2 {
  display: flex;
  align-items: baseline;
  flex-wrap: wrap;
  gap: 12px;
  margin: 0;
  font-size: var(--fs-h2);
  font-weight: 900;
  letter-spacing: 0.02em;
}

.shead h2 small {
  font-family: var(--latin);
  font-size: var(--fs-ui);
  letter-spacing: 0.04em;
  color: var(--ink-2);
}

.more {
  /* 上下各加 12px 讓手指好點（44px），負 margin 抵掉，排版不變 */
  margin-block: -12px;
  padding: 12px 0;
  border: 0;
  background: none;
  text-decoration: underline 1.5px;
  text-underline-offset: 4px;
  color: var(--ink);
  font: inherit;
  font-size: var(--fs-ui);
  font-weight: 700;
  cursor: pointer;
}

/* ── 精選色帶 ── */
/* 一件＝一條色帶。淡網＝這件作品的專色 18% 疊在紙色上（墨色字放上面對比都在 12:1 以上） */
.band {
  position: relative;
  z-index: 2;
  padding: 80px 0;
}

.band.tint {
  background: color-mix(in srgb, var(--spot) 18%, var(--paper));
}

.band-in {
  display: grid;
  grid-template-columns: minmax(0, 5fr) minmax(0, 7fr);
  align-items: center;
  gap: 56px;
}

.flip .band-in {
  grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
}

.flip .band-text {
  order: 2;
}

.band-text {
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.band-no {
  display: flex;
  align-items: center;
  gap: 10px;
  margin: 0 0 14px;
  font-family: var(--latin);
  font-size: var(--fs-small);
  font-weight: 700;
  letter-spacing: 0.14em;
  color: var(--ink-2);
}

/* 小色票：這件作品的專色實地 */
.chip {
  flex: none;
  width: 18px;
  height: 18px;
  background: var(--spot);
  box-shadow: inset 0 0 0 1px rgb(21 22 26 / 0.15);
}

/* 作品名用 big 那階：作品名多半沒有標點可斷，scene 那階會把「學生端頁面載入優化」擠成兩行斷在詞中間；
   big 放得進一行。中文只在標點與空格斷行，真的放不下才硬斷 */
.band h3 {
  margin: 0;
  font-size: var(--fs-big);
  font-weight: 900;
  line-height: 1.2;
  letter-spacing: 0.01em;
  font-feature-settings: 'palt', 'halt', 'chws';
  text-wrap: balance;
  word-break: keep-all;
  overflow-wrap: anywhere;
}

.band h3 a {
  color: inherit;
  text-decoration: none;
}

.band h3 a:hover {
  text-decoration: underline;
  text-decoration-thickness: 3px;
  text-underline-offset: 6px;
}

.case {
  display: grid;
  grid-template-columns: auto 1fr;
  gap: 8px 12px;
  margin: 20px 0 0;
  font-size: var(--fs-body);
  line-height: 1.7;
}

.case dt {
  padding-top: 4px;
  font-family: var(--latin);
  font-size: var(--fs-small);
  font-weight: 700;
  letter-spacing: 0.1em;
  color: var(--accent-ink);
  white-space: nowrap;
}

/* 淡網上橘色小字對比不到 4.5:1（青瓷綠 4.2、鈷藍 4.0），改用墨色 */
.tint .case dt {
  color: var(--ink);
}

.case dd {
  max-width: 34em;
  margin: 0;
  color: var(--ink);
  text-wrap: pretty;
}

.case dd.result {
  font-size: var(--fs-lead);
  font-weight: 700;
}

.band-bars {
  margin-top: 20px;
  border: 0;
}

.band .size-compare {
  margin-top: 20px;
}

/* 手機：只留標題、結果、互動元件與連結，首頁才不會滑十屏還沒到經歷 */
@media (max-width: 640px) {
  .band .detail,
  .more-big .detail {
    display: none;
  }
}

.tags {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  margin-top: 16px;
}

.tags span {
  padding: 4px 9px;
  border: 1px solid var(--rule);
  border-radius: 999px;
  background: rgb(255 255 255 / 0.55);
  font-size: var(--fs-small);
  color: var(--ink-2);
}

.act {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  padding-top: 22px;
}

.act-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  min-height: 44px;
  padding: 0 16px;
  border: 0;
  border-radius: 10px;
  background: var(--accent-ink);
  color: #fff;
  font: inherit;
  font-size: var(--fs-ui);
  font-weight: 700;
  text-decoration: none;
  cursor: pointer;
  transition: transform 0.15s;
}

.act-btn:active {
  transform: scale(0.97);
}

.act-btn.ghost {
  border: 1.5px solid var(--ink);
  background: transparent;
  color: var(--ink);
  box-shadow: none;
}

/* 圖：白邊樣張＋錯開的專色色塊（共用樣式在 proof-page.css 的 .spot-fig） */
.band-fig {
  display: block;
}

@media (hover: hover) {
  .band-fig:hover .spot-plate {
    transform: rotate(0deg);
    transition-delay: 0s;
  }
}

/* 桌機截圖靠左上、手機截圖疊在右下，都照原比例，不裁 */
.duo {
  position: relative;
  display: block;
  aspect-ratio: 4 / 3;
  overflow: hidden;
  background: #e9e2d4;
}

.spot-plate .duo img {
  position: absolute;
  border-radius: 8px;
  box-shadow: 0 10px 30px rgb(26 23 20 / 18%);
}

.spot-plate .duo .desk {
  inset: 28px auto auto 28px;
  width: calc(100% - 72px);
}

.spot-plate .duo .phone {
  inset: auto 24px 24px auto;
  width: 30%;
  border-radius: 14px;
}

/* ── 看全部的入口 ── */
.more-wrap {
  padding: 36px 0 8px;
}

.more-big {
  display: flex;
  align-items: center;
  gap: 28px;
  width: 100%;
  padding: 20px 24px;
  border: 1.5px solid var(--ink);
  border-radius: 16px;
  background: #fff;
  color: var(--ink);
  font: inherit;
  text-align: left;
  cursor: pointer;
  transition:
    transform 0.2s var(--ease),
    box-shadow 0.2s var(--ease);
}

.more-big:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 24px rgb(21 22 26 / 12%);
}

.more-big:active {
  transform: scale(0.99);
}

/* 一疊小樣張：白邊、各歪一點、往左疊；滑過就攤開 */
.stack {
  display: flex;
  flex: none;
  padding-left: 40px;
}

.stack img {
  width: 96px;
  height: 54px;
  margin-left: -40px;
  object-fit: cover;
  border: 4px solid #fff;
  background: var(--rule);
  box-shadow: 0 4px 12px rgb(21 22 26 / 18%);
  transform: rotate(var(--tilt));
  transition:
    margin 0.3s var(--ease),
    transform 0.3s var(--ease);
}

.more-big:hover .stack img {
  margin-left: -22px;
  transform: rotate(0deg);
}

.more-text {
  display: flex;
  flex: 1;
  flex-direction: column;
  gap: 2px;
  min-width: 0;
}

.more-text b {
  font-size: var(--fs-h2);
  font-weight: 900;
  line-height: 1.25;
}

.more-text span {
  font-size: var(--fs-body);
  color: var(--ink-2);
}

.more-go {
  flex: none;
  padding: 10px 18px;
  border-radius: 999px;
  background: var(--accent-ink);
  color: #fff;
  font-size: var(--fs-ui);
  font-weight: 700;
  white-space: nowrap;
}

/* 手機寬度放不下右邊的膠囊，改成標題下面一行橘字 */
.more-text .go-sm {
  display: none;
  color: var(--accent-ink);
  font-size: var(--fs-ui);
  font-weight: 700;
}

@media (max-width: 640px) {
  .more-go {
    display: none;
  }

  .more-text .go-sm {
    display: block;
  }
}

@media (prefers-reduced-motion: reduce) {
  .more-big,
  .stack img {
    transition: none;
  }
}

/* ── 展開的產線示範 ── */
.play {
  margin-top: 40px;
  overflow: hidden;
  border: 1px solid var(--rule);
  border-radius: 16px;
  background: var(--paper);
  scroll-margin-top: 16px;
}

.play-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
  min-height: 44px;
  padding: 0 14px;
  background: var(--ink);
  color: #d9d4c8;
  font-family: var(--mono);
  font-size: var(--fs-small);
  letter-spacing: 0.08em;
}

.play-head button {
  flex: none;
  min-height: 32px;
  padding: 0 10px;
  border: 1px solid rgba(243, 239, 230, 0.35);
  border-radius: 8px;
  background: none;
  color: #f3efe6;
  font: inherit;
  font-weight: 700;
  font-size: var(--fs-small);
  cursor: pointer;
}

.play-body {
  padding: 28px 28px 40px;
}

.play-body h3 {
  margin: 0;
  font-size: var(--fs-h2);
  font-weight: 900;
}

.play-body p {
  max-width: 40em;
  margin: 8px 0 28px;
  font-size: var(--fs-body);
  line-height: 1.7;
  color: var(--ink);
}

/* ── 其他作品：類別篩選＋色票卡 ── */
.cat-chips {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin: 24px 0 0;
}

.cat-chip {
  appearance: none;
  border: 1px solid var(--rule);
  background: transparent;
  color: var(--ink-2);
  padding: 6px 14px;
  font-family: var(--mono);
  font-size: var(--fs-small);
  font-weight: 700;
  cursor: pointer;
  transition:
    background-color 0.16s ease,
    border-color 0.16s ease,
    color 0.16s ease;
}

.cat-chip:hover {
  border-color: var(--ink);
  color: var(--ink);
}

.cat-chip.active {
  background: var(--ink);
  border-color: var(--ink);
  color: var(--paper);
}

.all {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 20px;
  margin: 20px 0 0;
  padding: 0;
  list-style: none;
}

.all a {
  display: flex;
  flex-direction: column;
  height: 100%;
  border: 1px solid var(--rule);
  background: #fff;
  color: var(--ink);
  text-decoration: none;
  box-shadow: 0 1px 2px rgb(21 22 26 / 6%);
  transition:
    transform 0.2s ease,
    box-shadow 0.2s ease;
}

.all a:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 18px rgb(21 22 26 / 12%);
}

.chip-img {
  display: block;
  aspect-ratio: 16 / 9;
  background: var(--rule);
  overflow: hidden;
}

.chip-img img {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.label {
  display: flex;
  flex-direction: column;
  gap: 4px;
  padding: 12px 14px 16px;
}

.label-top {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  gap: 8px;
}

.chip-stamp {
  flex: none;
  font-family: var(--mono);
  font-size: var(--fs-small);
  font-weight: 700;
  color: var(--accent, #b83a2a);
}

.code {
  font-family: var(--mono);
  font-size: var(--fs-small);
  font-weight: 700;
  letter-spacing: 0.12em;
  color: var(--ink-2);
}

.all .title {
  font-size: var(--fs-body);
  font-weight: 700;
  line-height: 1.4;
}

.all a:hover .title {
  text-decoration: underline;
}

@media (max-width: 1100px) {
  .all {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
}

@media (max-width: 900px) {
  .proof-works {
    padding: 32px 0 0;
  }

  .band {
    padding: 24px 0 30px;
  }

  /* 手機：小樣張疊 3 張、按鈕字收進同一行，整條是一顆按鈕 */
  .more-wrap {
    padding: 24px 0 4px;
  }

  .more-big {
    gap: 16px;
    padding: 14px 16px;
  }

  .stack {
    padding-left: 30px;
  }

  .stack img {
    width: 64px;
    height: 36px;
    margin-left: -30px;
    border-width: 3px;
  }

  .stack img:nth-child(n + 4) {
    display: none;
  }

  .more-text b {
    font-size: var(--fs-lead);
  }

  .case,
  .band-bars,
  .band .size-compare {
    margin-top: 14px;
  }

  .band-in,
  .flip .band-in {
    grid-template-columns: minmax(0, 1fr);
    gap: 18px;
  }

  /* 手機的圖不撐滿：留邊給後面錯開的色塊，整段也短一點 */
  .band-fig {
    width: 80%;
    margin-inline: auto;
  }

  .act {
    padding-top: 16px;
  }

  .flip .band-text {
    order: 0;
  }

  .spot-plate .duo .desk {
    inset: 16px auto auto 16px;
    width: calc(100% - 56px);
  }

  .spot-plate .duo .phone {
    inset: auto 14px 14px auto;
    width: 28%;
  }

  .all {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
  }

  /* 手機：示範蓋滿整個畫面，自己捲。色帶各自是一層，展開的那條要疊在後面幾條上面 */
  .band.open {
    z-index: 95;
  }

  .play {
    position: fixed;
    inset: 0;
    z-index: 90;
    margin: 0;
    border: 0;
    border-radius: 0;
    overflow: auto;
  }

  .play-head {
    position: sticky;
    top: 0;
    z-index: 5;
  }

  .play-body {
    padding: 20px 16px 40px;
  }
}

@media (prefers-reduced-motion: no-preference) {
  .band[data-reveal-ready='true'] .band-text {
    transition:
      opacity 0.6s var(--ease),
      transform 0.6s var(--ease);
  }

  .band[data-reveal-ready='true'] .spot-plate {
    transition:
      opacity 0.72s var(--ease) 0.14s,
      transform 0.72s var(--ease) 0.14s;
  }

  .band[data-reveal-ready='true']:not([data-revealed='true']) .band-text {
    opacity: 0;
    transform: translateY(22px);
  }

  .band[data-reveal-ready='true']:not([data-revealed='true']) .spot-fig::before {
    opacity: 0;
    transform: translate(36px, 36px);
  }

  .band[data-reveal-ready='true']:not([data-revealed='true']) .spot-fig.left::before {
    transform: translate(-36px, 36px);
  }

  .band[data-reveal-ready='true']:not([data-revealed='true']) .spot-plate {
    opacity: 0;
    transform: translateY(28px) rotate(calc(var(--tilt, 0deg) * 2.2));
  }
}
</style>
