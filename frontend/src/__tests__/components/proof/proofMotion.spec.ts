import { describe, it, expect, vi, afterEach } from 'vitest'
import { observeReveal } from '@/components/proof/proofMotion'

describe('observeReveal', () => {
  const origIO = window.IntersectionObserver
  const origMM = window.matchMedia

  afterEach(() => {
    window.IntersectionObserver = origIO
    window.matchMedia = origMM
  })

  it('偏好減少動態時立即顯示並觸發 onEnter', () => {
    window.matchMedia = vi.fn().mockImplementation((q: string) => ({
      matches: q.includes('reduce'),
      media: q,
      onchange: null,
      addListener: vi.fn(),
      removeListener: vi.fn(),
      addEventListener: vi.fn(),
      removeEventListener: vi.fn(),
      dispatchEvent: vi.fn()
    }))
    const el = document.createElement('div')
    const onEnter = vi.fn()
    const stop = observeReveal([el], onEnter)
    expect(el.getAttribute('data-revealed')).toBe('true')
    expect(onEnter).toHaveBeenCalledWith(el)
    stop()
  })

  it('一般情況待元素進入視窗才標記 data-revealed', () => {
    let cb: IntersectionObserverCallback | undefined
    const unobserve = vi.fn()
    const disconnect = vi.fn()
    class FakeIO {
      observe = vi.fn()
      unobserve = unobserve
      disconnect = disconnect
      constructor(fn: IntersectionObserverCallback) {
        cb = fn
      }
    }
    window.IntersectionObserver = FakeIO as unknown as typeof IntersectionObserver

    const el = document.createElement('div')
    const onEnter = vi.fn()
    const stop = observeReveal([el], onEnter)

    expect(el.getAttribute('data-reveal-ready')).toBe('true')
    expect(el.getAttribute('data-revealed')).toBeNull()

    cb?.([{ target: el, isIntersecting: true } as unknown as IntersectionObserverEntry], {} as IntersectionObserver)
    expect(el.getAttribute('data-revealed')).toBe('true')
    expect(onEnter).toHaveBeenCalledTimes(1)
    expect(unobserve).toHaveBeenCalledWith(el)

    stop()
    expect(disconnect).toHaveBeenCalledTimes(1)
  })
})
