import type { Project } from '@/types/models'
import WALL_SIZES from './wall-sizes.json'

/** 作品牆上的一張圖 */
export interface WallTile {
  key: string
  project: Project
  src: string // 小圖
  width: number | undefined // 小圖寬（高固定 320），先佔位置
  fallback: string // 小圖不存在時退回原圖
  caption: string
  stamp: string | null // 校對章，只蓋在每件作品的第一張
}

const MAX_PER_PROJECT = 3
/** 大標是前端工程師：設計作品在牆上每件只放 1 張，前端與 AI 作品放 3 張 */
const maxFor = (p: Project) => (p.category?.slug === 'design' ? 1 : MAX_PER_PROJECT)

/** 圖說以「歷程｜」開頭的是過程稿（草稿、線稿、配色），作品頁另外排成「創作歷程」 */
const PROCESS_PREFIX = '歷程｜'
export const isProcessShot = (caption: string | null | undefined) =>
  caption?.startsWith(PROCESS_PREFIX) ?? false
export const shotCaption = (caption: string | null | undefined) =>
  caption?.startsWith(PROCESS_PREFIX) ? caption.slice(PROCESS_PREFIX.length) : (caption ?? '')

/** covers/design/taiyaki-2.webp?v=1 → /wall/design__taiyaki-2.webp?v=1（make-wall-thumbs.py 產的） */
export function wallThumb(url: string): string {
  const [path = '', query] = url.split('?')
  const rest = path.replace(/^\/?covers\//, '')
  if (rest === path) return url // 不是 covers/ 底下的圖，沒有小圖
  return `/wall/${rest.split('/').join('__')}${query ? `?${query}` : ''}`
}

/** 章上的字只從資料欄位來：有正式站連結＝可試玩，有 repo＝開源 */
const SIZES: Record<string, number> = WALL_SIZES
const thumbWidth = (thumb: string) => SIZES[(thumb.split('?')[0] ?? '').replace(/^\/wall\//, '')]

export function stampFor(p: Project): string | null {
  if (p.project_link) return '可試玩'
  if (p.github_link) return '開源'
  return null
}

/** 每件作品挑幾張成品圖（跳過封面重複與架構圖），再輪流排，旁邊的圖盡量來自不同作品 */
export function buildWall(projects: Project[]): WallTile[] {
  const perProject = projects.map((p) => {
    const shots = (p.galleries ?? [])
      .filter((g) => g.sort_order > 0 && !g.caption?.startsWith('架構圖'))
      // 牆上先放成品，過程稿排後面
      .sort(
        (a, b) =>
          Number(isProcessShot(a.caption)) - Number(isProcessShot(b.caption)) ||
          a.sort_order - b.sort_order
      )
      .map((g) => ({ url: g.image_url, caption: shotCaption(g.caption) || p.title }))
    const pics = shots.length ? shots : [{ url: p.cover_image_url ?? '', caption: p.title }]
    return pics
      .filter((pic) => pic.url)
      .slice(0, maxFor(p))
      .map((pic, i) => ({
        key: `${p.id}-${i}`,
        project: p,
        src: wallThumb(pic.url),
        width: thumbWidth(wallThumb(pic.url)),
        fallback: pic.url,
        caption: pic.caption,
        stamp: i === 0 ? stampFor(p) : null
      }))
  })

  const tiles: WallTile[] = []
  for (let round = 0; round < MAX_PER_PROJECT; round++) {
    for (const list of perProject) {
      const tile = list[round]
      if (tile) tiles.push(tile)
    }
  }
  return tiles
}
