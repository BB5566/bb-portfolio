import { describe, expect, it } from 'vitest'
import { mount } from '@vue/test-utils'
import LoopVideo from '@/components/proof/LoopVideo.vue'

describe('LoopVideo', () => {
  it('先只放首格靜態圖，進到畫面前不載入影片', () => {
    const w = mount(LoopVideo, { props: { src: '/media/a.mp4', poster: '/media/a-poster.webp', label: 'A 操作畫面' } })
    const v = w.get('video')
    expect(v.attributes('poster')).toBe('/media/a-poster.webp')
    expect(v.attributes('preload')).toBe('none')
    expect(v.attributes('src')).toBeUndefined()
    expect((v.element as HTMLVideoElement).muted).toBe(true)
  })
})
