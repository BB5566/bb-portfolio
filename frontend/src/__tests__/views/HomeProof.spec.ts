import { describe, it, expect, vi, beforeEach, afterEach } from 'vitest'
import { mount } from '@vue/test-utils'
import { nextTick } from 'vue'
import HomeProof from '@/views/HomeProof.vue'

vi.mock('vue-router', async (importOriginal) => {
  const actual = await importOriginal<typeof import('vue-router')>()
  return {
    ...actual,
    useRoute: () => ({ query: {} })
  }
})

vi.mock('@unhead/vue', () => ({
  useHead: vi.fn()
}))

vi.mock('@/composables/useSEO', () => ({
  useSEO: () => ({
    setPageMeta: vi.fn(),
    generateWebsiteSchema: () => ({}),
    generatePersonSchema: () => ({})
  })
}))

vi.mock('@/plugins/gtag', () => ({
  useGtag: () => ({ trackEvent: vi.fn() })
}))

vi.mock('@/stores/profile', () => ({
  useProfileStore: () => ({
    profile: {
      name: 'Bob Tsou',
      hero_proof: {
        claim_lines: ['設計出身的前端，'],
        who: '前端工程師',
        role: '前端工程師',
        pitch: '自介',
        how: '做法'
      },
      highlights: []
    },
    experiences: [],
    education: [],
    skillsByCategory: {},
    error: null,
    fetchAllProfileData: vi.fn().mockResolvedValue(undefined)
  })
}))

vi.mock('@/stores/projects', () => ({
  useProjectStore: () => ({
    publishedProjects: [],
    fetchProjects: vi.fn().mockResolvedValue(undefined)
  })
}))

describe('HomeProof dock visibility', () => {
  const origInnerHeight = window.innerHeight
  const origScrollY = window.scrollY
  let shipEl: HTMLElement

  beforeEach(() => {
    shipEl = document.createElement('section')
    shipEl.id = 'ship'
    document.body.appendChild(shipEl)
    Object.defineProperty(window, 'innerHeight', { configurable: true, value: 900 })
    Object.defineProperty(window, 'scrollY', { configurable: true, value: 700 })
  })

  afterEach(() => {
    shipEl.remove()
    Object.defineProperty(window, 'innerHeight', { configurable: true, value: origInnerHeight })
    Object.defineProperty(window, 'scrollY', { configurable: true, value: origScrollY })
  })

  it('捲進聯絡區時自動隱藏懸浮工具列，開啟 Q&A 時保持可見', async () => {
    let shipTop = 1200
    vi.spyOn(shipEl, 'getBoundingClientRect').mockImplementation(
      () =>
        ({
          top: shipTop,
          bottom: shipTop + 400,
          left: 0,
          right: 0,
          width: 0,
          height: 400,
          x: 0,
          y: shipTop,
          toJSON: () => ({})
        }) as DOMRect
    )

    const wrapper = mount(HomeProof, {
      global: {
        stubs: {
          ProofTopbar: true,
          ProofHero: true,
          ProofWall: true,
          ProofWorks: true,
          ProofBuild: true,
          ProofShip: true,
          QaPanel: true,
          QuickSheet: true
        }
      }
    })
    await nextTick()

    const dock = wrapper.find('nav.dock')
    expect(dock.classes()).not.toContain('early')

    shipTop = 500
    window.dispatchEvent(new Event('scroll'))
    await nextTick()
    expect(dock.classes()).toContain('early')

    await dock.find('.qa-btn').trigger('click')
    await nextTick()
    expect(dock.classes()).not.toContain('early')
  })
})
