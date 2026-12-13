import { describe, it, expect, vi, afterEach } from 'vitest'
import { nextTick } from 'vue'
import { mount } from '@vue/test-utils'
import ProofWall from '@/components/proof/ProofWall.vue'
import type { Project } from '@/types/models'

const projects = [
  {
    id: 1,
    slug: 'a',
    title: '作品一',
    is_published: true,
    sort_order: 1,
    cover_image_url: '/covers/a.webp',
    galleries: []
  },
  {
    id: 2,
    slug: 'b',
    title: '作品二',
    is_published: true,
    sort_order: 2,
    galleries: [{ id: 9, image_url: '/covers/b-1.webp', caption: '首頁畫面', sort_order: 1 }]
  }
] as unknown as Project[]

const mountWall = () =>
  mount(ProofWall, {
    props: { projects },
    global: { stubs: { RouterLink: { template: '<a><slot /></a>' } } }
  })
const loading = (w: ReturnType<typeof mountWall>) =>
  w.findAll('li.tile:not(.dup) img').map((i) => i.attributes('loading'))

describe('ProofWall', () => {
  afterEach(() => vi.unstubAllGlobals())

  it('圖說跟下面的作品名一樣時，替代文字留空，報讀不念兩次', () => {
    const alts = mountWall()
      .findAll('li.tile:not(.dup) img')
      .map((i) => i.attributes('alt'))
    expect(alts).toEqual(['', '首頁畫面'])
  })

  it('開始捲動後才看牆的位置，靠近了整面牆改成立刻載入', async () => {
    let fire: (entries: { isIntersecting: boolean }[]) => void = () => {}
    vi.stubGlobal(
      'IntersectionObserver',
      class {
        constructor(cb: typeof fire) {
          fire = cb
        }
        observe() {}
        disconnect() {}
      }
    )
    const wrapper = mountWall()
    await nextTick()
    expect(loading(wrapper)).toEqual(['lazy', 'lazy'])
    // 還沒捲動前不觀察，首屏不搶頻寬
    fire([{ isIntersecting: true }])
    await nextTick()
    expect(loading(wrapper)).toEqual(['lazy', 'lazy'])
    window.dispatchEvent(new Event('scroll'))
    fire([{ isIntersecting: false }])
    await nextTick()
    expect(loading(wrapper)).toEqual(['lazy', 'lazy'])
    fire([{ isIntersecting: true }])
    await nextTick()
    expect(loading(wrapper)).toEqual(['eager', 'eager'])
  })
})
