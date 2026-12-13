import { describe, expect, it } from 'vitest'
import type { Project } from '@/types/models'
import { buildWall, stampFor, wallThumb } from '@/components/proof/wall'

const project = (id: number, extra: Partial<Project> = {}) =>
  ({ id, slug: `p${id}`, title: `作品 ${id}`, cover_image_url: `/covers/p${id}.webp`, ...extra }) as Project

describe('作品牆', () => {
  it('小圖路徑：covers/ 後面的 / 換成 __，保留版本參數', () => {
    expect(wallThumb('/covers/design/taiyaki-2.webp?v=1')).toBe('/wall/design__taiyaki-2.webp?v=1')
    expect(wallThumb('https://x.test/a.webp')).toBe('https://x.test/a.webp')
  })

  it('校對章只看資料欄位', () => {
    expect(stampFor(project(1, { project_link: 'https://x.test' }))).toBe('可試玩')
    expect(stampFor(project(2, { github_link: 'https://github.com/x' }))).toBe('開源')
    expect(stampFor(project(3))).toBeNull()
  })

  it('跳過封面與架構圖、沒有圖集用封面、作品輪流排、章只蓋第一張', () => {
    const a = project(1, {
      project_link: 'https://x.test',
      galleries: [
        { id: 1, image_url: '/covers/a0.webp', caption: '封面', sort_order: 0 },
        { id: 2, image_url: '/covers/a1.webp', caption: '架構圖：x', sort_order: 1 },
        { id: 3, image_url: '/covers/a2.webp', caption: '首頁', sort_order: 2 },
        { id: 4, image_url: '/covers/a3.webp', caption: '手機', sort_order: 3 }
      ]
    })
    const b = project(2)
    const tiles = buildWall([a, b])
    expect(tiles.map((t) => t.fallback)).toEqual(['/covers/a2.webp', '/covers/p2.webp', '/covers/a3.webp'])
    expect(tiles.map((t) => t.stamp)).toEqual(['可試玩', null, null])
  })

  it('設計作品每件只上 1 張、小圖帶寬度', () => {
    const shots = [1, 2, 3].map((n) => ({ id: n, image_url: `/covers/d${n}.webp`, caption: `圖 ${n}`, sort_order: n }))
    const design = project(1, { category: { slug: 'design' } as Project['category'], galleries: shots })
    const web = project(2, { category: { slug: 'frontend' } as Project['category'], galleries: shots })
    const tiles = buildWall([design, web])
    expect(tiles.filter((t) => t.project.id === 1)).toHaveLength(1)
    expect(tiles.filter((t) => t.project.id === 2)).toHaveLength(3)
    expect(buildWall([project(3, { cover_image_url: '/covers/ai-code-review.webp' })])[0]?.width).toBe(569)
  })
})
