<template>
  <!-- 作品資訊卡：像遊戲頁最下面的商品資訊。左邊一張專色色票，右邊規格、做了什麼、連結；
       最底下一排這一頁的段落捷徑 -->
  <section id="info" class="wrap spec" :style="{ '--spot': spot }" aria-labelledby="spec-title">
    <div class="spec-card">
      <div class="swatch" aria-hidden="true">
        <span class="swatch-ink"></span>
        <span class="swatch-label">
          <b>{{ spotName }}</b>
          <span>{{ spot.toUpperCase() }}</span>
        </span>
      </div>
      <div class="spec-body">
        <h2 id="spec-title">作品資訊</h2>
        <dl class="facts">
          <div v-if="project.category">
            <dt>類別</dt>
            <dd>{{ project.category.name }}</dd>
          </div>
          <div v-if="status">
            <dt>狀態</dt>
            <dd>{{ status }}</dd>
          </div>
          <div v-if="project.technologies?.length" class="wide">
            <dt>技術</dt>
            <dd class="chips">
              <span v-for="tech in project.technologies" :key="tech">{{ tech }}</span>
            </dd>
          </div>
        </dl>
        <template v-if="project.features?.length">
          <h3>做了什麼</h3>
          <ul class="features">
            <li v-for="(feature, i) in project.features" :key="i">{{ feature }}</li>
          </ul>
        </template>
        <div v-if="project.project_link || project.github_link" class="links">
          <slot name="links" />
        </div>
      </div>
    </div>

    <nav class="jump" aria-label="這一頁的段落">
      <a v-for="(scene, i) in scenes" :key="scene.heading" :href="`#scene-${i + 1}`">
        {{ String(i + 1).padStart(2, '0') }} {{ scene.heading }}
      </a>
      <a v-if="hasShots" href="#shots-title">畫面</a>
      <a href="#main-content">回到最上面 ↑</a>
    </nav>
  </section>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import type { Project, ProjectScene } from '@/types/models'
import { stampFor } from './wall'

const props = defineProps<{
  project: Project
  spot: string
  spotName: string
  scenes: ProjectScene[]
  hasShots: boolean
}>()

// 狀態跟作品牆的校對章同一個來源：有正式站＝可試玩、有 repo＝開源
const status = computed(() => {
  const s = stampFor(props.project)
  if (!s) return null
  return props.project.project_link && props.project.github_link ? '可試玩・開源' : s
})
</script>

<style scoped>
.spec {
  position: relative;
  z-index: 2;
  margin-top: 64px;
}

.spec-card {
  display: grid;
  grid-template-columns: 220px minmax(0, 1fr);
  overflow: hidden;
  background: #fff;
  border: 1px solid var(--rule);
  border-radius: 16px;
}

/* 色票：上面專色實地、下面白條寫名稱與色碼（直角，像真的色票） */
.swatch {
  display: flex;
  flex-direction: column;
  border-right: 1px solid var(--rule);
}

.swatch-ink {
  flex: 1;
  min-height: 160px;
  background: var(--spot);
}

.swatch-label {
  display: flex;
  flex-direction: column;
  gap: 2px;
  padding: 12px 16px 14px;
  font-family: var(--mono);
  font-size: var(--fs-small);
  color: var(--ink-2);
}

.swatch-label b {
  color: var(--ink);
  font-family: var(--sans);
  font-size: var(--fs-ui);
}

.spec-body {
  padding: 28px 32px;
}

.spec-body h2 {
  margin: 0 0 18px;
  font-size: var(--fs-h2);
  font-weight: 900;
}

.facts {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 14px 24px;
  margin: 0 0 22px;
}

.facts .wide {
  grid-column: 1 / -1;
}

.facts dt {
  margin-bottom: 4px;
  font-family: var(--mono);
  font-size: var(--fs-small);
  letter-spacing: 0.12em;
  color: var(--ink-2);
}

.facts dd {
  margin: 0;
  font-size: var(--fs-body);
}

.chips {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}

.chips span {
  padding: 3px 10px;
  border: 1px solid var(--rule);
  border-radius: 999px;
  font-family: var(--latin);
  font-size: var(--fs-small);
}

.spec-body h3 {
  margin: 0 0 10px;
  font-size: var(--fs-lead);
  font-weight: 800;
}

.features {
  margin: 0 0 24px;
  padding-left: 1.2em;
  line-height: 1.75;
}

.features li::marker {
  color: var(--spot);
}

.links {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

/* 段落捷徑：一排膠囊，滑過底色換成專色淡網 */
.jump {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 18px;
}

.jump a {
  padding: 8px 14px;
  border: 1px solid var(--rule);
  border-radius: 999px;
  background: #fff;
  color: var(--ink);
  font-size: var(--fs-ui);
  text-decoration: none;
  transition: background 0.2s var(--ease);
}

.jump a:hover {
  background: color-mix(in srgb, var(--spot) 22%, #fff);
}

@media (max-width: 640px) {
  .spec-card {
    grid-template-columns: 1fr;
  }

  .swatch {
    flex-direction: row;
    border-right: 0;
    border-bottom: 1px solid var(--rule);
  }

  .swatch-ink {
    flex: 0 0 96px;
    min-height: 72px;
  }

  .spec-body {
    padding: 22px 20px;
  }

  .facts {
    grid-template-columns: 1fr;
  }
}
</style>
