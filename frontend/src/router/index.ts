import { createRouter, createWebHistory } from 'vue-router'
import adminRoutes from './modules/admin'
import { useAuthStore } from '@/stores/admin/auth'
import { getAppInstance } from '@/app-instance'
import { loadAdminUI } from '@/plugins/element-plus-admin'
import NProgress from 'nprogress'
// 首頁直接打包進主程式，少一輪「下載主程式 → 再下載首頁」的等待
import HomeProof from '@/views/HomeProof.vue'
import 'nprogress/nprogress.css'

// 配置 NProgress
NProgress.configure({
  showSpinner: false, // 不顯示旋轉圖標
  trickleSpeed: 200,
  minimum: 0.3
})

/** 每 100 毫秒檢查一次，條件成立或過了 3 秒就結束；回傳條件最後有沒有成立 */
function waitFor(check: () => boolean, timeoutMs = 3000): Promise<boolean> {
  return new Promise((resolve) => {
    const start = Date.now()
    const tick = () => {
      if (check()) return resolve(true)
      if (Date.now() - start > timeoutMs) return resolve(false)
      setTimeout(tick, 100)
    }
    tick()
  })
}

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomeProof,
      meta: { paper: true } // 紙色頁面：不放深色系統的金色游標與捲動條
    },
    {
      // Portfolio OS 彩蛋：原本的桌面系統首頁
      path: '/os',
      name: 'os',
      component: () => import('@/views/HomeNew.vue')
    },
    {
      // 印刷打樣版預覽時期的網址，已換成首頁
      path: '/v5',
      redirect: '/'
    },
    {
      path: '/projects/:id',
      name: 'ProjectDetail',
      component: () => import('@/views/ProjectDetail.vue'),
      meta: { paper: true, transition: 'sheet' }
    },
    ...adminRoutes,
    // 404 Not Found - 必須放在最後
    {
      path: '/:pathMatch(.*)*',
      name: 'NotFound',
      component: () => import('@/views/NotFound.vue'),
      meta: { paper: true }
    }
  ],
  // 作品資料是進頁面後才抓的，一開始頁面很短、#works 也還不存在，
  // 所以「上一頁回到原位」和「/#works」都要等內容出來再捲
  scrollBehavior(to, _from, savedPosition) {
    if (savedPosition) {
      const tallEnough = () => document.documentElement.scrollHeight >= savedPosition.top + window.innerHeight
      return waitFor(tallEnough).then(() => savedPosition)
    }
    if (to.hash) {
      const exists = () => document.querySelector(to.hash) !== null
      return waitFor(exists).then((found) => (found ? { el: to.hash, behavior: 'smooth' } : { top: 0 }))
    }
    return { top: 0 }
  }
})

// 路由守衛 - 保護後台路由
router.beforeEach(async (to, from, next) => {
  // 開始進度條
  NProgress.start()

  // 進入後台才動態載入 Element Plus（CSS + 圖標），前台首頁零負擔
  if (to.path.startsWith('/admin')) {
    const app = getAppInstance()
    if (app) await loadAdminUI(app)
  }

  const authStore = useAuthStore()

  // 如果路由需要認證
  if (to.meta.requiresAuth) {
    if (!authStore.isAuthenticated) {
      // 未登入，跳轉到登入頁
      next({ name: 'AdminLogin', query: { redirect: to.fullPath } })
    } else {
      // 已登入，延長 session
      authStore.extendSession()
      next()
    }
  } else if (to.name === 'AdminLogin' && authStore.isAuthenticated) {
    // 已登入卻訪問登入頁，跳轉到後台首頁
    next({ name: 'AdminDashboard' })
  } else {
    next()
  }
})

// 路由完成後關閉進度條
router.afterEach(() => {
  NProgress.done()
})

export default router
