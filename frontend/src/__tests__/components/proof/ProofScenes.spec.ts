import { describe, it, expect } from 'vitest'
import { mount } from '@vue/test-utils'
import ProofScenes from '@/components/proof/ProofScenes.vue'
import ProofSpec from '@/components/proof/ProofSpec.vue'
import RatioBars from '@/components/proof/RatioBars.vue'
import type { Project, ProjectScene } from '@/types/models'

const scenes: ProjectScene[] = [
  { heading: '寫幾句就好', text: '說明一', image: '/a.webp', width: 1200, height: 900 },
  { heading: '首頁變輕了', text: '說明二', figure: 'compare' },
  { heading: '大家的月曆', text: '說明三', image: '/c.webp', alt: '月曆' }
]
const compare = { label: '首頁讀取的資料（本機量測）', before: 2033, after: 79, unit: 'KB' }

describe('ProofScenes', () => {
  const wrapper = mount(ProofScenes, { props: { scenes, spot: '#2BA6E0', compare } })
  const items = wrapper.findAll('article.scene')

  it('一段一個場景，編號照順序、id 給段落捷徑用', () => {
    expect(items).toHaveLength(3)
    expect(items.map((s) => s.attributes('id'))).toEqual(['scene-1', 'scene-2', 'scene-3'])
    expect(items[0]?.find('.scene-no').text()).toContain('SCENE 01')
    expect(items[2]?.find('h3').text()).toBe('大家的月曆')
  })

  it('專色淡網跟紙色交錯，圖文左右交換', () => {
    expect(items[0]?.classes()).toContain('tint')
    expect(items[1]?.classes()).toContain('flip')
    expect(items[2]?.classes()).toContain('tint')
    expect(wrapper.find('.scenes').attributes('style')).toContain('--spot: #2BA6E0')
  })

  it('figure 寫 compare 的那段放對照條，不放圖', () => {
    expect(items[1]?.findComponent(RatioBars).exists()).toBe(true)
    expect(items[1]?.find('img').exists()).toBe(false)
    expect(items[0]?.find('img').attributes('src')).toBe('/a.webp')
  })

  it('有圖的場景點了送出 zoom，編號只數有圖的那幾段', async () => {
    const zoom = mount(ProofScenes, { props: { scenes, spot: '#2BA6E0', compare } })
    const buttons = zoom.findAll('button.zoom')
    expect(buttons).toHaveLength(2)
    expect(buttons[1]?.attributes('aria-label')).toBe('放大：月曆')
    await buttons[1]?.trigger('click')
    await buttons[0]?.trigger('click')
    expect(zoom.emitted('zoom')).toEqual([[1], [0]])
  })

  it('沒寫 alt 就用標題當替代文字', () => {
    expect(items[0]?.find('img').attributes('alt')).toBe('寫幾句就好')
    expect(items[2]?.find('img').attributes('alt')).toBe('月曆')
  })
})

describe('ProofSpec', () => {
  const project = {
    id: 1,
    title: 'MoodCanvas',
    is_published: true,
    sort_order: 1,
    category: { id: 2, name: '全端', slug: 'fullstack' },
    technologies: ['PHP', 'SQLite'],
    features: ['先讀日記再生圖'],
    project_link: 'https://bb-made.com/mood/',
    github_link: 'https://github.com/BB5566/MoodCanvas'
  } as Project

  const mountSpec = (extra: Partial<Project> = {}, hasShots = true) =>
    mount(ProofSpec, {
      props: {
        project: { ...project, ...extra },
        spot: '#2ba6e0',
        spotName: '晴空藍',
        scenes,
        hasShots
      },
      slots: { links: '<a class="btn">看線上版</a>' }
    })

  it('色票寫專色名字與色碼', () => {
    const swatch = mountSpec().find('.swatch-label')
    expect(swatch.text()).toContain('晴空藍')
    expect(swatch.text()).toContain('#2BA6E0')
  })

  it('狀態跟校對章同一個來源', () => {
    expect(mountSpec().find('.facts').text()).toContain('可試玩・開源')
    expect(mountSpec({ project_link: null }).find('.facts').text()).toContain('開源')
    expect(
      mountSpec({ project_link: null, github_link: null }).find('.facts').text()
    ).not.toContain('狀態')
  })

  it('段落捷徑照場景排，最後是畫面與回到最上面', () => {
    const links = mountSpec().findAll('.jump a')
    expect(links.map((a) => a.attributes('href'))).toEqual([
      '#scene-1',
      '#scene-2',
      '#scene-3',
      '#shots-title',
      '#main-content'
    ])
    expect(mountSpec({}, false).find('a[href="#shots-title"]').exists()).toBe(false)
  })

  it('連結從 slot 放進來', () => {
    expect(mountSpec().find('.links .btn').text()).toBe('看線上版')
  })
})
