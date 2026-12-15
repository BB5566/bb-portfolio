<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Services\CacheService;
use Illuminate\Database\Seeder;

/**
 * 公開頁作品的正本。正式環境每次啟動都會跑，改內容就是改這裡、開 PR。
 * 封面圖放在 frontend/public/covers/，前端以 /covers/ 開頭的路徑直接讀。
 */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $frontend = Category::updateOrCreate(['slug' => 'frontend'], ['name' => '前端']);
        $fullstack = Category::updateOrCreate(['slug' => 'fullstack'], ['name' => '全端']);
        $ai = Category::updateOrCreate(['slug' => 'ai-application'], ['name' => 'AI 應用']);
        $design = Category::updateOrCreate(['slug' => 'design'], ['name' => '設計']);

        $projects = [
            [
                // 方法論案例：數字都查證過（PR 數不寫確切數字與截止日，只寫「超過 50 個」，才不會過期；工單 256 筆、根規範 89%、交叉審查規則為 11-07 公司開發機 git 查證；11-12 查私有 repo：10/23 起 claude/ 分支合併 97 個、標題無 revert）
                'slug' => 'how-i-review-ai-code',
                'title' => '我怎麼審 AI 寫的程式',
                'category_id' => $ai->id,
                'cover_image_url' => '/covers/ai-code-review.webp',
                'description' => 'AI 一天能開好幾個 PR，程式看起來都像對的；它說「完成了、測過了」，不代表真的做了。我的做法是讓 AI 寫，但動手前先訂紅線，寫完再過四道關：機器先擋、換一個模型審、看執行紀錄不看說法、數字上線前重量。這個作品集從 2026/10/23 起，AI 分支合併超過 50 個 PR，合併紀錄裡沒有退版。',
                'technologies' => ['Claude Code', 'GitHub Actions', 'Vitest', 'ESLint', 'vue-tsc', 'Lighthouse CI', 'Ollama'],
                'features' => [
                    '動手前先訂紅線：公司主專案的 Claude Code 規範由我起草（根規範約九成由我撰寫），例如「資料庫只能 SELECT」「機密設定檔永不提交」「設定異動要列出改前→改後」；細則由後端主要開發者擴充，4 位開發者在用、累積 250+ 筆工單',
                    '機器先擋（作品集）：型別檢查、ESLint、Vitest、Lighthouse 在 CI 跑，沒過不能合併',
                    '換一個模型審：作品集裡 Claude 開的 PR 交給本機模型審查，審查模型是實測比較後選的，選比較準、不會編造問題的那個；公司那邊我寫進規範：高風險判斷另派一個 agent 獨立解同一題，或派更強的模型反駁第一版結論',
                    '看執行紀錄，不看說法：AI 回報做了什麼時，系統附上它實際執行的動作明細，跟說法對不上就標出來；不靠一條條補規則',
                    '數字上線前重量（作品集）：CI 效能分數 70 查下去是量到錯誤提示框，改用同條件前後對照實測，首頁主要內容約 3 秒→1.8 秒才寫上去；履歷數字逐條對原始資料，不是自己做的就拿掉',
                    '紀錄在哪：PR 與合併紀錄在私有 repo；公開的 bb-portfolio 是同步出來的展示版，CI 設定（.github/workflows/ci.yml）與每次執行結果可以直接看',
                ],
                // 首頁精選卡（數字同上方註解）
                'case_study' => [
                    'problem' => 'AI 說「完成了、測過了」，不代表真的做了；它寫的程式看起來都像對的。',
                    'approach' => '動手前先訂紅線，寫完再過四道關：機器先擋、換一個模型審、看執行紀錄不看說法、數字上線前重量。',
                    'result' => '這個作品集從 2026/10/23 起，AI 分支合併超過 50 個 PR，合併紀錄裡沒有退版。',
                ],
                // 作品頁場景（2026-11-13）：三張圖是用 GitHub API 抓的實際資料排成的卡片（CI 執行 42999378120、PR #225 審查留言、已合併的 claude/ PR 標題），不是截圖
                'showcase' => [
                    'spot' => '#F2C200',
                    'spot_name' => '檸檬黃',
                    'scenes' => [
                        [
                            'heading' => '機器先擋',
                            'text' => '型別檢查、ESLint、Vitest、Lighthouse 在 CI 跑，沒過不能合併。',
                            'image' => '/covers/gallery/review-ci.webp',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => '公開版 bb-portfolio 一次 CI 執行：前端、後端、Lighthouse 三組檢查每一步都通過',
                        ],
                        [
                            'heading' => '換一個模型審',
                            'text' => 'Claude 開的 PR 交給本機模型審查；審查模型是實測比較後選的，選比較準、不會編造問題的那個。',
                            'image' => '/covers/gallery/review-qwen.webp',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => 'PR #225 的本機模型審查留言：結論可以合併，並記下一處潛在問題',
                        ],
                        [
                            'heading' => '合併都有紀錄',
                            'text' => 'PR 與合併紀錄在私有 repo；公開的 bb-portfolio 是同步出來的展示版，CI 設定與每次執行結果可以直接看。',
                            'image' => '/covers/gallery/review-merged.webp',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => '最近幾筆已合併的 AI 分支 PR 標題清單',
                        ],
                    ],
                ],
                'project_link' => null,
                'github_link' => 'https://github.com/BB5566/bb-portfolio', // 公開展示版；PR 紀錄在私有 repo（見 features 最後一條）
                'sort_order' => 3,
                'galleries' => [
                    ['image_url' => '/covers/ai-code-review.webp', 'caption' => '封面'],
                ],
            ],
            [
                'slug' => 'ai-content-pipeline',
                // 2026-11-13 BB 的「AI 辦公室」儀表板畫面（排稿台內網，在瀏覽器裡只錄辦公室動畫那張 canvas，招牌與 4 塊牌子逐格打馬賽克；不含任何數字）
                'preview_media_url' => '/media/pipeline-loop.mp4',
                'title' => '地端 AI 內容產線',
                'category_id' => $ai->id,
                'cover_image_url' => '/covers/ai-pipeline-v2.webp?v=20261108p',
                'description' => '2026/07 起由我一人重建公司的 AI 內容產線並負責維運：從雲端模型改成程式化的本機產線，7 月在 Mac mini 改用 9B 本機模型，2026/09 搬上公司內部 128GB 主機，9 月下旬起模型推論全部在公司機器上、不用雲端模型。涵蓋社群貼文、海報、AI 助理、法條問答、國考題庫轉換、編輯部助理與網頁版排稿台。開發以 AI coding 工具（Claude Code）為主力，規格、架構、審查、測試與上線決策由我負責。',
                'technologies' => ['Hermes Agent', 'Ollama', 'ComfyUI／FLUX', 'Telegram Bot', 'Docker'],
                'features' => [
                    '2026/09 搬上公司內部主機，9 月下旬起模型推論全在公司內',
                    '國考試題免手打：13 個考試機關、829 本教材產品中 786 本可自動抓題（部分科目除外），題數與原卷逐字核對才送出（試轉實例：工程數學卷 36 個公式全轉成可編輯方程式、技檢卷 120 題逐題比對全對）；3 位編輯在用，10/21 起已送到編輯手上 89 份',
                    '社群貼文：2026/09 起已實際發到 5 個粉專共 43 篇；接上成效回收，4,822 筆成效資料對到 126 則貼文',
                    '上線後照使用者回饋持續優化：改圖時間 66 秒→36 秒→約 9 秒（兩次改版，熱啟動量測）',
                    '改圖指令照做率 70%→86%（24 句重播測試，由 AI 逐項看圖判分）',
                    '法條問答抽出條號，離線比對全國法規資料庫；30 題抽考的編造條號降到 0',
                    '三機分工＋統一模型閘道，互動請求優先、背景工作讓路；AI 模型全部本機推論',
                    '品質靠測試守：約 450 個測試檔、6 千多支測試；新規則一律故意弄壞確認測試會紅',
                    '換不換模型一律用真實資料對打：120B 模型快 4 倍，但法規題 6/15 輸給現役 12/15，決定不換',
                    '沒人用的產線用開關關掉，資源讓給主線',
                    '哨兵／每小時健檢／白話早報／每晚備份到第二台機器',
                    'AI 辦公室儀表板：每個 AI 角色畫成像素辦公室裡的同事，點人就看他今天做了什麼；畫面上的數字都來自系統實際紀錄',
                ],
                // 首頁精選卡：有 case_study 的作品才上精選（demo＝卡片上「親手跑一次」）
                'case_study' => [
                    'problem' => '原本的產線靠雲端模型訂閱驅動，模型推論不在公司內，流程也不是程式化的。',
                    'approach' => '2026/07 起一人重建成程式化產線，9 月下旬起模型全部本機推論。',
                    'result' => '改圖時間 66 秒→約 9 秒、指令照做率 70%→86%（測試量測）。',
                    'demo' => 'pipeline',
                    // 首頁色帶的拖曳比較＋作品頁「照回饋一直改」那段的對照條（數字同 features「改圖時間」那條）
                    'compare' => ['label' => '改圖時間（熱啟動量測，約略值）', 'before' => 66, 'after' => 9, 'unit' => '秒'],
                ],
                // 作品頁場景（2026-11-13）：辦公室動畫已是頁首封面，不再截靜態圖；一段配架構圖、一段用改圖時間對照條；文字只重組 features
                'showcase' => [
                    'spot' => '#7A5BC7',
                    'spot_name' => '堇紫',
                    'scenes' => [
                        [
                            'heading' => '三機分工',
                            'text' => '三機分工＋統一模型閘道，互動請求優先、背景工作讓路；AI 模型全部本機推論，9 月下旬起模型推論全在公司內。',
                            'image' => '/covers/ai-pipeline-architecture.webp?v=20261108p',
                            'width' => 1600,
                            'height' => 900,
                            'alt' => '架構圖：統一模型閘道、三機分工、送出前核對關卡',
                        ],
                        [
                            'heading' => '照回饋一直改',
                            'text' => '上線後照使用者回饋持續優化：改圖時間 66 秒→36 秒→約 9 秒（兩次改版，熱啟動量測）；改圖指令照做率 70%→86%（24 句重播測試）。',
                            'figure' => 'compare',
                        ],
                    ],
                ],
                'project_link' => null,
                'github_link' => null,
                'galleries' => [
                    ['image_url' => '/covers/ai-pipeline-v2.webp?v=20261108p', 'caption' => '封面'],
                    ['image_url' => '/covers/ai-pipeline-architecture.webp?v=20261108p', 'caption' => '架構圖：統一模型閘道、三機分工、送出前核對關卡'],
                ],
                'sort_order' => 1,
            ],
            [
                'slug' => 'jay-go-ai-assistant',
                'title' => '本地 AI 助理（個人專案）',
                'category_id' => $ai->id,
                'cover_image_url' => '/covers/local-ai-assistant-v2.webp?v=20261108p',
                'description' => '工作之外用 Hermes Agent 框架開發的個人 AI 助理，接地端模型、對話不送雲端。重點不是功能多，而是讓 AI 不亂講話：說做了什麼要有紀錄對得上、回答要能對到來源、每週自動考試抓退步，改動都用數據決定留不留。',
                'technologies' => ['本地 LLM（Qwen 27B）', '工具呼叫', '自動評測', 'Docker', 'Telegram Bot'],
                'features' => [
                    '工具收據：每次回覆附上系統實際執行的工具紀錄，AI 聲稱的動作對不上就標出來',
                    '逐句查證：回答裡的事實逐句對來源；修正誤判規則後，同一批重播的誤報從 29 條降到 5 條',
                    '固定考題：71 題自動考試，每次改設定都重考，退步就自動改回',
                    '用數據做決定：首句改用小模型能快 10 秒，但誠實度從 29/30 掉到 22/30，所以不採用',
                    '速度：背景先把模型快取暖好，冷啟動的第一個字從 91 秒降到 0.9 秒',
                ],
                // 作品頁場景（2026-11-13）：收據卡與考試卡是從助理的固定考題紀錄（2026/11/06 全套考試）排成的卡片，不是截圖；架構圖題數 68→71 跟著題庫更新；文字只重組 features
                'showcase' => [
                    'spot' => '#4F7C93',
                    'spot_name' => '鋼青',
                    'scenes' => [
                        [
                            'heading' => '說了要對得上',
                            'text' => '每次回覆附上系統實際執行的工具紀錄，AI 聲稱的動作對不上就標出來；回答裡的事實逐句對來源，修正誤判規則後誤報從 29 條降到 5 條。',
                            'image' => '/covers/gallery/jay-receipt.webp',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => '一題固定考題的回覆：答案附來源網址，最後是系統附上的兩筆工具紀錄',
                        ],
                        [
                            'heading' => '每次改都重考',
                            'text' => '71 題自動考試，每次改設定都重考，退步就自動改回。',
                            'image' => '/covers/gallery/jay-exam.webp',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => '2026/11/06 全套考試 66/71 題通過，節錄 10 題，含 2 題沒過',
                        ],
                        [
                            'heading' => '用數據決定',
                            'text' => '首句改用小模型能快 10 秒，但誠實度從 29/30 掉到 22/30，所以不採用；背景先把模型快取暖好，冷啟動的第一個字從 91 秒降到 0.9 秒。',
                            'image' => '/covers/local-ai-assistant-architecture.webp?v=20261113j',
                            'width' => 1600,
                            'height' => 900,
                            'alt' => '架構圖：工具收據與逐句查證、轉接層、每週固定考試',
                        ],
                    ],
                ],
                'project_link' => null,
                'github_link' => null,
                'galleries' => [
                    ['image_url' => '/covers/local-ai-assistant-v2.webp?v=20261108p', 'caption' => '封面'],
                    ['image_url' => '/covers/local-ai-assistant-architecture.webp?v=20261113j', 'caption' => '架構圖：工具收據與逐句查證、轉接層、每週固定考試'],
                ],
                'sort_order' => 4,
            ],
            [
                'slug' => 'student-page-load-optimization',
                'title' => '學生端頁面載入優化',
                'category_id' => $frontend->id,
                'cover_image_url' => '/covers/student-page-perf-v2.webp?v=20261108p',
                'description' => '教育平台學生端最重的一頁：改用壓縮版圖表庫、圖片依顯示尺寸輸出、數學公式庫改共用載入。打字測驗頁單頁少傳 2.4 MB、聊天頭像圖片省 5.15 MB、核心 bundle 縮小 34～42%，平台服務超過 2,100 所學校。',
                'technologies' => ['Vue 3', 'Vite', 'Rollup 分析', '圖片最佳化'],
                'features' => [
                    '先找最重的東西：用 Rollup 分析看每頁實際載了什麼，再逐項處理',
                    'MathJax 改成內容有公式才載入，試卷管理／組卷器開頁少載約 1.3 MB',
                    '數學公式庫改共用載入；圖片依顯示尺寸輸出',
                    '打字測驗頁單頁少傳 2.4 MB；聊天頭像圖片省 5.15 MB',
                    '核心 bundle 縮小 34～42%',
                    '最後一步：前端建置產物導入 Brotli／Gzip 壓縮，主要資源 3.04 MB→788 KB（-74%）',
                ],
                'case_study' => [
                    'problem' => '教育平台學生端最重的一頁，開頁要下載太多東西。',
                    'approach' => '先用 Rollup 分析找出最重的東西：數學公式庫改成有公式才載入、圖表庫換壓縮版、圖片依顯示尺寸輸出；最後建置產物再導入 Brotli／Gzip。',
                    'result' => '打字測驗頁單頁少傳 2.4 MB、核心 bundle 縮小 34～42%。',
                    // 卡片上的拖曳比較
                    'compare' => ['label' => '主要資源合計（壓縮後）', 'before' => 3040, 'after' => 788, 'unit' => 'KB'],
                ],
                // 作品頁場景（2026-11-13）：只有一張非封面的圖（封面已在頁首），所以兩段：一段配練習畫面、一段用壓縮前後對照條；文字只重組 features
                'showcase' => [
                    'spot' => '#3A6FD8',
                    'spot_name' => '鈷藍',
                    'scenes' => [
                        [
                            'heading' => '先找最重的東西',
                            'text' => '用 Rollup 分析看每頁實際載了什麼，再逐項處理：數學公式庫改成內容有公式才載入、圖表庫換壓縮版、圖片依顯示尺寸輸出。',
                            'image' => '/covers/company/student-practice.webp',
                            'width' => 1568,
                            'height' => 772,
                            'alt' => '學生端練習作答畫面（已去識別化）',
                        ],
                        [
                            'heading' => '最後再壓一次',
                            'text' => '前端建置產物導入 Brotli／Gzip 壓縮，主要資源 3.04 MB→788 KB（-74%）。',
                            'figure' => 'compare',
                        ],
                    ],
                ],
                'project_link' => null,
                'github_link' => null,
                'sort_order' => 2,
                'galleries' => [
                    ['image_url' => '/covers/student-page-perf-v2.webp?v=20261108p', 'caption' => '封面'],
                    ['image_url' => '/covers/company/student-practice.webp', 'caption' => '學生端練習作答畫面（已去識別化）'],
                ],
            ],
            [
                'slug' => 'homepage-nuxt-rebuild',
                'title' => '官網首頁改版（Vue 3＋Nuxt）',
                'category_id' => $frontend->id,
                'cover_image_url' => '/covers/company/homepage-cover.webp?v=20261213a',
                'description' => '把教育平台官網首頁從 .NET Razor 遷移到 Vue 3＋Nuxt 4 靜態生成，台灣站與大陸站共用同一套程式碼。我負責前端架構與實作，目前首頁程式碼約九成五由我撰寫；首頁專用 API 的原版後端也由我撰寫（後由同事移植到 .NET 8），.NET 端掛載與上線切換由後端同事負責。2025/11 開工，2026/01 正式上線；2026/10 再做一輪效能優化，首頁讀取的資料 2,033 KB→79 KB、主圖顯示時間（LCP）2.1 秒→0.9 秒（本機量測）。',
                'technologies' => ['Vue 3', 'Nuxt 4', 'SSG', 'Web Performance', 'GSAP', 'SEO', 'JSON-LD', 'ASP.NET'],
                'features' => [
                    '.NET Razor 遷移到 Nuxt 靜態生成與預渲染',
                    '雙站輸出由我設計：建置時依站別產出台灣站／大陸站靜態頁，建置後的腳本把元件樣式與設計令牌同步到 .NET 頁面',
                    '2026/10 效能優化：公告改成選到分類才載入、主視覺改用 CSS 進場不等動畫庫、數學公式庫按需載入；首頁讀取的資料 2,033 KB→79 KB、LCP 2.1 秒→0.9 秒（本機量測）',
                    '首頁專用 API（原版前後端都自己寫）',
                    '書籍列表、詳情頁與會員串接',
                    'meta、JSON-LD、sitemap 等 SEO 全面優化',
                ],
                // 首頁精選第一件（橫幅）。內容只重組上面的描述與 features，沒有新增事實或數字；
                // compare 給橫幅畫真實比例的前後對照條，不顯示百分比
                'case_study' => [
                    'problem' => '教育平台官網首頁原本是 .NET Razor，要遷移到 Vue 3＋Nuxt 4 靜態生成，台灣站與大陸站共用同一套程式碼。',
                    'approach' => '前端架構與實作由我負責，目前首頁程式碼約九成五由我撰寫；首頁專用 API 的原版後端也由我撰寫（後由同事移植到 .NET 8），.NET 端掛載與上線切換由後端同事負責。2026/10 再做一輪效能優化：公告改成選到分類才載入、主視覺改用 CSS 進場不等動畫庫、數學公式庫按需載入。',
                    'result' => '2026/01 正式上線。效能優化後，首頁讀取的資料 2,033 KB→79 KB、主圖顯示時間（LCP）2.1 秒→0.9 秒（本機量測）。',
                    'compare' => ['label' => '首頁讀取的資料（本機量測）', 'before' => 2033, 'after' => 79, 'unit' => 'KB'],
                ],
                // 作品頁的遊戲介紹頁排法：專色＋一段一段的場景。文字只重組上面的描述與 features，沒有新事實或數字
                'showcase' => [
                    'spot' => '#00A99D',
                    'spot_name' => '青瓷綠',
                    'scenes' => [
                        [
                            'heading' => '兩站共用一套',
                            'text' => '雙站輸出由我設計：建置時依站別產出台灣站與大陸站的靜態頁，建置後的腳本再把元件樣式與設計令牌同步到 .NET 頁面。',
                            'image' => '/covers/company/homepage-architecture.webp?v=20261111b',
                            'width' => 1600,
                            'height' => 900,
                            'alt' => '架構圖：一套程式碼建置出台灣站與大陸站',
                        ],
                        [
                            'heading' => 'Razor 換 Nuxt',
                            'text' => '首頁從 .NET Razor 遷移到 Nuxt 靜態生成與預渲染。前端架構與實作由我負責，目前首頁程式碼約九成五由我撰寫；2025/11 開工，2026/01 正式上線。',
                            'image' => '/covers/company/homepage-mobile.webp',
                            'width' => 780,
                            'height' => 1688,
                            'alt' => '改版後的手機版首頁（商標已遮）',
                        ],
                        [
                            'heading' => '首頁變輕了',
                            'text' => '公告改成選到分類才載入、主視覺改用 CSS 進場不等動畫庫、數學公式庫按需載入。首頁讀取的資料 2,033 KB→79 KB、LCP 2.1 秒→0.9 秒（本機量測）。',
                            'figure' => 'compare',
                        ],
                    ],
                ],
                'project_link' => null,
                'github_link' => null,
                'sort_order' => 0,
                'galleries' => [
                    ['image_url' => '/covers/company/homepage-cover.webp?v=20261213a', 'caption' => '封面'],
                    ['image_url' => '/covers/company/homepage-architecture.webp?v=20261111b', 'caption' => '架構圖：一套程式碼建置出台灣站與大陸站，.NET 端掛載與上線由後端同事負責'],
                    ['image_url' => '/covers/company/homepage-desktop.webp?v=20261213a', 'caption' => '改版後：Nuxt 桌機版首頁（商標已遮）'],
                    ['image_url' => '/covers/company/homepage-before-desktop.webp?v=20261111r', 'caption' => '改版前：Razor 舊版首頁，2025/10（商標已遮）'],
                    ['image_url' => '/covers/company/homepage-mobile.webp', 'caption' => '手機版首頁（商標已遮）'],
                ],
            ],
            [
                'slug' => 'exam-landing-pages',
                'title' => '國考網／檢定網落地頁改版',
                'category_id' => $frontend->id,
                'cover_image_url' => '/covers/company/landing-cover.webp?v=20261111r',
                'description' => '負責兩個考試刷題網站的落地頁前端改版：國考網依 PM 新原型整頁重做（2026/09/03 上線）、檢定網 v2（2026/09/11 上線），桌機與手機版同步、兩站各自主色；後端價格與書目串接由同事負責。示意動畫從 1.7 MB 的 GIF 改成約 3 KB 的 DOM 元素動畫，畫面更清楚、載入更輕。',
                'technologies' => ['Vue 3', 'CSS 動畫', 'RWD', '效能優化'],
                'features' => [
                    '1.7 MB GIF → 約 3 KB DOM 動畫',
                    '兩站各自主色',
                    '桌機與手機版同步改版',
                    '考試搜尋與快速入口',
                ],
                // 作品頁場景（2026-11-13）：文字只重組上面的描述與 features；專色取自國考網的深藍主色
                'showcase' => [
                    'spot' => '#22336B',
                    'spot_name' => '藏青',
                    'scenes' => [
                        [
                            'heading' => '國考網整頁重做',
                            'text' => '國考網依 PM 新原型整頁重做，2026/09/03 上線，加上考試搜尋與快速入口。我負責前端改版，後端價格與書目串接由同事負責。',
                            'image' => '/covers/company/landing-exam-desktop.webp?v=20261111r',
                            'width' => 1440,
                            'height' => 900,
                            'alt' => '國考網落地頁（桌機，商標已遮）',
                        ],
                        [
                            'heading' => '兩站各自主色',
                            'text' => '檢定網 v2 在 2026/09/11 上線。兩個考試刷題網站一起改版，各自保留自己的主色。',
                            'image' => '/covers/company/landing-cert-desktop.webp?v=20261111r',
                            'width' => 1440,
                            'height' => 900,
                            'alt' => '檢定網落地頁（桌機，商標已遮）',
                        ],
                        [
                            'heading' => '動畫變輕了',
                            'text' => '桌機與手機版同步改版。示意動畫從 1.7 MB 的 GIF 改成約 3 KB 的 DOM 元素動畫，畫面更清楚、載入更輕。',
                            'image' => '/covers/company/landing-exam-mobile.webp?v=20261111r',
                            'width' => 780,
                            'height' => 1688,
                            'alt' => '國考網落地頁（手機）',
                        ],
                    ],
                ],
                'project_link' => null,
                'github_link' => null,
                'sort_order' => 5,
                'galleries' => [
                    ['image_url' => '/covers/company/landing-cover.webp?v=20261111r', 'caption' => '封面'],
                    ['image_url' => '/covers/company/landing-exam-desktop.webp?v=20261111r', 'caption' => '國考網落地頁（桌機，商標已遮）'],
                    ['image_url' => '/covers/company/landing-cert-desktop.webp?v=20261111r', 'caption' => '檢定網落地頁（桌機，商標已遮）'],
                    ['image_url' => '/covers/company/landing-exam-mobile.webp?v=20261111r', 'caption' => '國考網落地頁（手機）'],
                    ['image_url' => '/covers/company/landing-cert-mobile.webp?v=20261111r', 'caption' => '檢定網落地頁（手機）'],
                ],
            ],
            [
                'slug' => 'cross-site-security-patching',
                'title' => '資安弱掃修補與測試基建',
                'category_id' => $frontend->id,
                'cover_image_url' => '/covers/security-tests-v3.webp?v=20261111s',
                'description' => '弱掃修補與同事分工：我負責前端函式庫升級與遷移（jQuery 1.11／2.1→3.5.1、Bootstrap 3→4 相容層，涵蓋 31 頁與站台級共用 bundle），並主動找出報告沒掃到的 6 處網址參數反射一併修補；複測時獨立完成歸因，負責其中一頁的加固，消除誤報來源。此外，在 code review 時主動修補 4 處 IDOR／SQL Injection，並修補 21 個 npm 安全漏洞。為前端 XSS 淨化模組建立 11 個防護測試，並以人為破壞防護確認測試抓得到失效；為 6 萬多行、原本零測試的答題／組卷套件建立測試基建，補上 150+ 個測試。',
                'technologies' => ['Vitest', '資安修補', 'GitLab CI', 'jQuery 3.5', 'Bootstrap 4'],
                'features' => [
                    '主站 31 頁＋共用 bundle 升級到 jQuery 3.5.1／Bootstrap 4',
                    '弱掃複測與同事分工：獨立完成歸因，負責一頁加固、消除誤報來源',
                    '11 個 XSS 防護測試，以人為破壞防護確認抓得到失效',
                    '6 萬多行零測試套件建立測試基建，補上 150+ 個測試',
                ],
                // 作品頁場景（2026-11-13）：三張卡的資料由公司開發機唯讀核對（2026-11-13：測試實跑結果＋git 紀錄，名稱已去除），不是截圖；文字只重組 description 與 features
                'showcase' => [
                    'spot' => '#7D7A2C',
                    'spot_name' => '橄欖',
                    'scenes' => [
                        [
                            'heading' => 'XSS 防護測試',
                            'text' => '弱掃修補時主動找出報告沒掃到的 6 處網址參數反射一併修補；也為前端 XSS 淨化模組建立 11 個防護測試。',
                            'image' => '/covers/gallery/sec-xss.webp',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => 'XSS 淨化模組的 11 個防護測試名稱，全部通過',
                        ],
                        [
                            'heading' => '弄壞也要抓到',
                            'text' => '11 個防護測試寫完，再以人為破壞防護，確認測試抓得到失效。',
                            'image' => '/covers/gallery/sec-mutation.webp',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => 'commit 訊息原文：把淨化函式改成直接回傳原值，6 個案例立即轉紅',
                        ],
                        [
                            'heading' => '從零測試開始',
                            'text' => '為 6 萬多行、原本零測試的答題／組卷套件建立測試基建，補上 150+ 個測試。',
                            'image' => '/covers/gallery/sec-suite.webp',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => '答題／組卷套件：66,645 行原始碼、310 個測試通過、18 個測試檔由我建立',
                        ],
                    ],
                ],
                'project_link' => null,
                'github_link' => null,
                'sort_order' => 6,
                'galleries' => [
                    ['image_url' => '/covers/security-tests-v3.webp?v=20261111s', 'caption' => '封面'],
                    ['image_url' => '/covers/gallery/security-flow-v2.webp?v=20261111s', 'caption' => '修補流程'],
                ],
            ],
            [
                'slug' => 'portfolio-os',
                'preview_media_url' => '/media/os-loop.mp4?v=20261215b', // 操作短片（無頭 Chrome 錄正式站，首格靜態圖是同名 -poster.webp）
                'title' => 'Portfolio OS（本站）',
                'category_id' => $fullstack->id,
                'cover_image_url' => '/covers/portfolio-os.webp',
                'description' => '作品集網站 bb-made.com：首頁是單頁式作品介紹（精選作品、經歷、技能、聯絡表單），另保留以「桌面作業系統」為隱喻的互動版 /os（視窗可拖曳／縮放／切換，Finder 可依分類瀏覽作品）；Vue 3＋TypeScript 前端、Laravel 12 API、MySQL。部署於自架 NAS（Docker）＋Cloudflare Tunnel，GitHub Actions 建置映像後 Watchtower 自動更新；CI 含 Lint、型別檢查、單元測試與 Lighthouse。',
                'technologies' => ['Vue 3', 'TypeScript', 'Pinia', 'GSAP', 'Laravel 12', 'MySQL', 'Docker', 'GitHub Actions', 'Cloudflare Tunnel'],
                'features' => [
                    '桌面 OS 隱喻：Finder／Terminal／Calendar／Profiler／Chat／Mail',
                    '內容全部來自後端 API，正本以程式碼管理',
                    'NAS 自架＋Watchtower 零觸碰部署',
                    'CI：Lint、型別檢查、Vitest、Lighthouse',
                ],
                // 作品頁場景（2026-11-13）：文字只重組上面的描述與 features；經歷、技能、CI 三張是 11-13 截的正式站與公開 repo；專色取自 /os 的琥珀色分頁
                'showcase' => [
                    'spot' => '#D9922E',
                    'spot_name' => '琥珀',
                    'scenes' => [
                        [
                            'heading' => '桌面就是作品集',
                            'text' => '互動版 /os 以「桌面作業系統」為隱喻：視窗可拖曳、縮放、切換，Finder 可依分類瀏覽作品。',
                            'image' => '/covers/gallery/os-finder.webp',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => 'Finder：作品分類瀏覽',
                        ],
                        [
                            'heading' => '一個 App 一件事',
                            'text' => 'Finder、Terminal、Calendar、Profiler、Chat、Mail，各自打開一段內容：例如 Calendar 是經歷、Profiler 是技能。',
                            'image' => '/covers/gallery/os-career.webp',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => 'Calendar 視窗：工作經歷',
                        ],
                        [
                            'heading' => '內容都從 API 來',
                            'text' => 'Vue 3＋TypeScript 前端、Laravel 12 API、MySQL。畫面上的內容全部來自後端 API，正本以程式碼管理。',
                            'image' => '/covers/gallery/os-skills.webp',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => 'System Profiler 視窗：技能總覽',
                        ],
                        [
                            'heading' => '推上去就上線',
                            'text' => '部署於自架 NAS（Docker）＋Cloudflare Tunnel：GitHub Actions 建置映像後，Watchtower 自動更新。CI 含 Lint、型別檢查、單元測試與 Lighthouse。',
                            'image' => '/covers/gallery/os-ci.webp',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => '公開展示版 bb-portfolio 的 GitHub Actions 執行紀錄',
                        ],
                    ],
                ],
                'project_link' => 'https://bb-made.com/os',
                'github_link' => 'https://github.com/BB5566/bb-portfolio',
                'sort_order' => 7,
                'galleries' => [
                    ['image_url' => '/covers/portfolio-os.webp', 'caption' => '封面'],
                    ['image_url' => '/covers/gallery/os-finder.webp', 'caption' => 'Finder：作品分類瀏覽'],
                    ['image_url' => '/covers/gallery/os-terminal.webp', 'caption' => 'Terminal：關於我'],
                ],
            ],
            [
                'slug' => 'rc-lapbook',
                'preview_media_url' => '/media/rc-loop.mp4?v=20261215b', // 操作短片（無頭 Chrome 錄正式站，首格靜態圖是同名 -poster.webp）
                'title' => '山硬地圈速簿',
                'category_id' => $fullstack->id,
                'cover_image_url' => '/covers/rc-lapbook.webp?v=20261213a',
                'description' => '山佳遙控賽車場小場的車友網站：在場打卡、約車時段、TT-02／M 車／開放組圈速排行、車庫最終齒比（FDR）計算，以及純前端 WebCodecs 手機影片過線計圈（影片不上傳伺服器）。React 19＋TypeScript＋Vite，部署於 Cloudflare Workers＋D1。',
                'technologies' => ['React 19', 'TypeScript', 'Vite', 'Cloudflare Workers', 'D1', 'WebCodecs'],
                'features' => [
                    '在場打卡與約車時段：到場按一下就知道現在誰在跑、有沒有計時器可共用',
                    '分組圈速排行：區分 TT-02、M 車與開放組，並標示影片、截圖或自報證明',
                    '純前端影片計圈：手機直出過線幀標記，影片不上傳伺服器',
                    '車庫與齒比試算：記錄底盤馬達並自動計算最終齒比（FDR）',
                    '場地空拍與腳架擺放圖解，新手到場也能直接架機位計時',
                ],
                'case_study' => null,
                'showcase' => [
                    'spot' => '#1F8A4C',
                    'spot_name' => '賽道綠',
                    'scenes' => [
                        [
                            'heading' => '到場前先看誰在跑',
                            'text' => '即時顯示目前在場人數、時間軸與車友開好的約車時段，下班想練車也不用碰運氣。',
                            'image' => '/covers/gallery/rc-now.webp?v=20261213a',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => '山硬地圈速簿「在場」分頁：在場人數、今日時間軸與約車時段清單',
                        ],
                        [
                            'heading' => '分組排行與證明標籤',
                            'text' => '依底盤與動力分組比較最快單圈與連續三圈，並清楚標出影片、截圖或自報來源。',
                            'image' => '/covers/gallery/rc-board.webp?v=20261213a',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => '山硬地圈速簿「排行」分頁：TT-02 組圈速榜與證明標籤',
                        ],
                        [
                            'heading' => '場地空拍與腳架計圈圖解',
                            'text' => '整合場地空拍照片與直線護欄縫架機位示意圖，讓第一次拍影片計圈的車友一次放對角度。',
                            'image' => '/covers/gallery/rc-video.webp?v=20261213a',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => '山硬地圈速簿「我的／場地」頁面：山佳遙控賽車場空拍與腳架架設圖解',
                        ],
                    ],
                ],
                'project_link' => 'https://rc.bb-made.com',
                'github_link' => 'https://github.com/BB5566/rc-lapbook',
                'sort_order' => 8,
                'galleries' => [
                    ['image_url' => '/covers/rc-lapbook.webp?v=20261213a', 'caption' => '封面'],
                    ['image_url' => '/covers/gallery/rc-now.webp?v=20261213a', 'caption' => '在場打卡與約車時段'],
                    ['image_url' => '/covers/gallery/rc-board.webp?v=20261213a', 'caption' => '分組圈速排行榜'],
                    ['image_url' => '/covers/gallery/rc-video.webp?v=20261213a', 'caption' => '場地空拍與腳架圖解'],
                ],
            ],
            [
                'slug' => 'eat-at-fju',
                'preview_media_url' => '/media/fju-loop.mp4?v=20261215b', // 操作短片（無頭 Chrome 錄正式站，首格靜態圖是同名 -poster.webp）
                'title' => '食在輔大',
                'category_id' => $frontend->id,
                'cover_image_url' => '/covers/eat-at-fju.webp?v=20261112g', // 2026-11-12 新版價目板風格
                'description' => '輔大心園餐廳介紹頁（大學入門課專案）：價格照 Google 地圖使用者拍的價目牌整理成完整價目板，每攤標拍攝月份，照片都標拍攝者；必吃清單可以按推薦，票數即時同步給所有人（Durable Objects 推播），另有「今天吃什麼」抽籤與預算計算機。React 19＋TypeScript＋Vite，部署在 Cloudflare Workers＋D1，手機版 Lighthouse 效能 93～96、無障礙 100。',
                'technologies' => ['React 19', 'TypeScript', 'Vite', 'Cloudflare Workers', 'D1', 'Durable Objects'],
                'features' => [
                    '推薦票數即時同步給所有人',
                    '完整價目板：照價目牌照片整理，每攤標拍攝月份',
                    '「今天吃什麼」抽籤、預算計算機',
                    '手機 Lighthouse 效能 93～96、無障礙 100',
                    'Cloudflare 邊緣部署',
                ],
                // 2026-11-08 退出首頁精選（讓位給「我怎麼審 AI」）；要寫 null，fill() 不會清掉資料庫裡的舊值
                'case_study' => null,
                // 作品頁場景（2026-11-13）：文字只重組上面的描述與 features，圖是正式站截圖；專色取自網站價目板的綠
                'showcase' => [
                    'spot' => '#17703A',
                    'spot_name' => '價目綠',
                    'scenes' => [
                        [
                            'heading' => '照價目牌整理',
                            'text' => '價格照 Google 地圖使用者拍的價目牌，整理成麵食部、果汁吧、鬆餅屋、水果攤的完整價目板，每攤標拍攝月份。',
                            'image' => '/covers/gallery/fju-board.webp?v=20261112g',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => '完整價目板：四攤的價格與拍攝月份',
                        ],
                        [
                            'heading' => '按一下推薦',
                            'text' => '必吃清單吃過覺得好吃就按推薦，票數即時同步給所有人（Durable Objects 推播）。照片都是心園實拍，每張標拍攝者。',
                            'image' => '/covers/gallery/fju-menu.webp',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => '必吃清單：分類按鈕與菜色卡片，每張照片標拍攝者',
                        ],
                        [
                            'heading' => '今天吃什麼',
                            'text' => '不想選就按「幫我選一道」抽籤；預算計算機拉一下今天的預算，配出一樣主食加飲料或點心。',
                            'image' => '/covers/gallery/fju-tools.webp',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => '「今天吃什麼」抽籤與預算計算機',
                        ],
                        [
                            'heading' => '手機上也快',
                            'text' => 'React 19＋TypeScript＋Vite，部署在 Cloudflare Workers＋D1。手機版 Lighthouse 效能 93～96、無障礙 100。',
                            'image' => '/covers/gallery/fju-mobile.webp?v=20261112g',
                            'width' => 780,
                            'height' => 1600,
                            'alt' => '手機版首頁',
                        ],
                    ],
                ],
                'project_link' => 'https://fju.bb-made.com',
                'github_link' => 'https://github.com/BB5566/eat-at-fju',
                'sort_order' => 9,
                'galleries' => [
                    ['image_url' => '/covers/eat-at-fju.webp?v=20261112g', 'caption' => '封面'],
                    ['image_url' => '/covers/gallery/fju-desktop.webp?v=20261112g', 'caption' => '首頁（桌機）'],
                    ['image_url' => '/covers/gallery/fju-board.webp?v=20261112g', 'caption' => '完整價目板'],
                    ['image_url' => '/covers/gallery/fju-mobile.webp?v=20261112g', 'caption' => '首頁（手機）'],
                ],
            ],
            [
                'slug' => 'stock-sync',
                'title' => 'stock-sync 多平台庫存同步',
                'category_id' => $fullstack->id,
                'cover_image_url' => '/covers/stock-sync.webp?v=20261108p',
                'description' => '做電商行銷時被多平台庫存同步卡住，現在用程式把它解了：庫存帳本＋平台轉接器，可售量＝在庫−保留；下單以主鍵冪等、樂觀鎖＋交易防超賣，對平台限流／故障用指數退避重試。Node 24 內建 SQLite＋TypeScript 型別剝除，零執行期依賴，併發／冪等／重試情境都有測試（node:test），GitHub Actions CI。',
                'technologies' => ['Node.js 24', 'TypeScript', 'node:sqlite', 'node:test', 'GitHub Actions'],
                'features' => [
                    '兩平台同時搶最後一件：一個成功、一個拒單，不超賣',
                    '同一訂單重送回「duplicate」，不重複扣庫存',
                    '限流 429／平台故障自動退避重試，用完次數才放棄',
                    '模擬平台固定隨機種子，測試可重現',
                ],
                // 作品頁場景（2026-11-13）：文字只重組上面的描述與 features；程式碼截圖取自公開 repo 的 src/inventory.ts；專色取自示範畫面裡 out_of_stock 的紅
                'showcase' => [
                    'spot' => '#8C2B3F',
                    'spot_name' => '酒紅',
                    'scenes' => [
                        [
                            'heading' => '最後一件不超賣',
                            'text' => '兩個平台同時搶最後一件：一個成功、一個拒單。庫存帳本的規則只有一條，可售量＝在庫−保留。',
                            'image' => '/covers/gallery/ss-demo.webp?v=20261108p',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => '示範：兩平台搶最後一件、限流重試',
                        ],
                        [
                            'heading' => '版本沒變才寫入',
                            'text' => '下單以主鍵冪等，同一訂單重送回「duplicate」、不重複扣庫存；樂觀鎖＋交易防超賣，版本變了就重讀。',
                            'image' => '/covers/gallery/ss-code.webp',
                            'width' => 1180,
                            'height' => 575,
                            'alt' => 'src/inventory.ts 的 reserve()：冪等、讀版本、條件更新、重試',
                        ],
                        [
                            'heading' => '故障也測得到',
                            'text' => '限流 429、平台故障用指數退避重試，用完次數才放棄。模擬平台固定隨機種子，併發、冪等、重試情境都有測試，可重現。',
                            'image' => '/covers/gallery/ss-test.webp?v=20261108p',
                            'width' => 1600,
                            'height' => 1000,
                            'alt' => '11 個情境測試全部通過',
                        ],
                    ],
                ],
                'project_link' => null,
                'github_link' => 'https://github.com/BB5566/stock-sync',
                'sort_order' => 10,
                'galleries' => [
                    ['image_url' => '/covers/stock-sync.webp?v=20261108p', 'caption' => '封面'],
                    ['image_url' => '/covers/gallery/ss-demo.webp?v=20261108p', 'caption' => '示範：兩平台搶最後一件、限流重試'],
                    ['image_url' => '/covers/gallery/ss-test.webp?v=20261108p', 'caption' => '11 個情境測試全部通過'],
                ],
            ],
            [
                'slug' => 'moodcanvas',
                'preview_media_url' => '/media/mood-loop.mp4?v=20261215b', // 操作短片（無頭 Chrome 錄正式站：首頁範例、3D 翻轉與畫風選擇器）
                'title' => 'MoodCanvas',
                'category_id' => $fullstack->id,
                'cover_image_url' => '/covers/moodcanvas.webp?v=20261213a',
                'description' => 'AI 心情日記：寫幾句今天發生的事，GPT-5 nano 先讀懂日記、寫出畫面描述和一句話，Flux 再畫成一張拍立得。不用註冊就能試寫，等待時做成底片顯影，完成後蓋章、自動翻面。PHP MVC＋SQLite，Docker 部署於 NAS，Cloudflare＋nginx 反向代理。',
                'technologies' => ['PHP', 'SQLite', 'Docker', 'GPT-5 nano', 'FLUX', 'CSS 3D', 'Cloudflare'],
                'features' => ['先讀日記寫畫面描述，再生圖，畫面對得上內容', '寫日記的「我」不入鏡，畫成從我的位置看出去（不知道使用者長什麼樣子）', '訪客免註冊試寫，每人每天 3 次、沒畫出圖不扣次數', '訪客牆：訪客的日記彼此看得到但不能改、不能刪，記下 IP 雜湊、AI 檢查過才公開，24 小時後自動刪除', '等待做成底片顯影：真實秒數、完成蓋章、自動翻面', '3D CSS 翻轉卡片＋月曆網格'],
                'showcase' => [
                    'spot' => '#2BA6E0',
                    'spot_name' => '晴空藍',
                    'scenes' => [
                        [
                            'heading' => '寫幾句就好',
                            'text' => '選今天的心情、寫幾句發生的事、挑一種畫風。不用註冊就能試寫，每人每天 3 次，沒畫出圖不扣次數。',
                            'image' => '/covers/moodcanvas/scene-write.webp?v=20261213a',
                            'width' => 1200,
                            'height' => 1323,
                            'alt' => '寫日記的表單：心情、標題、日記內容、畫風',
                        ],
                        [
                            'heading' => 'AI 先讀懂，再動筆',
                            'text' => 'GPT-5 nano 先讀日記，寫出英文畫面描述和一句話，Flux 再照描述畫，畫面才對得上內容。寫日記的「我」不入鏡，畫成從我的位置看出去。',
                            'image' => '/covers/moodcanvas/scene-quote.webp',
                            'width' => 1168,
                            'height' => 760,
                            'alt' => '卡片背面：標題、AI 寫的一句話、日記內容',
                        ],
                        [
                            'heading' => '等待也是一種期待',
                            'text' => '等圖的那幾秒做成底片顯影：照真實秒數慢慢浮現，完成時蓋章，再自動翻到背面，看 AI 寫給你的那句話。',
                            'image' => '/covers/moodcanvas/scene-develop.webp',
                            'width' => 1160,
                            'height' => 620,
                            'alt' => '同一張拍立得：左邊顯影中、右邊顯影完成蓋章',
                        ],
                        [
                            'heading' => '大家的月曆',
                            'text' => '訪客寫的日記其他訪客也看得到，只能看、不能改也不能刪；每篇記下 IP 雜湊，AI 檢查過才公開，24 小時後自動刪除。',
                            'image' => '/covers/moodcanvas/scene-calendar.webp?v=20261213a', // 12-13 重繪範例與畫風後重截
                            'width' => 1200,
                            'height' => 1025,
                            'alt' => '首頁月曆：每天的格子放當天的拍立得',
                        ],
                    ],
                ],
                'project_link' => 'https://bb-made.com/mood/',
                'github_link' => 'https://github.com/BB5566/MoodCanvas',
                'sort_order' => 11,
            ],
            [
                'slug' => 'taiyaki-brand-and-app-ui',
                'title' => '鯛輪軒 品牌識別與點餐 App UI',
                'category_id' => $design->id,
                'cover_image_url' => '/covers/design/taiyaki.webp',
                'description' => '日式鯛魚燒店的完整品牌識別：從構圖草稿、線稿、水彩質感到定稿的 LOGO，延伸到名片、外帶紙盒、立架、禮盒、海報與店面招牌，再做成點餐 App 的啟動、登入與首頁畫面。同一套海浪紋與朱紅主色貫穿實體物件與介面，證明設計能一路落到產品。',
                'technologies' => ['Illustrator', 'Photoshop', 'Figma', '品牌識別', 'UI 設計'],
                'features' => [
                    '一套視覺語言同時用在印刷品、店面與 App 介面',
                    'LOGO 從格線構圖、線稿、取色到水彩質感版，過程稿都留著',
                    '名片、紙盒、立架、禮盒、海報的完整應用系統',
                    'App 啟動／登入／首頁三個畫面延續品牌紋樣',
                ],
                // 作品頁場景（2026-11-13）：文字只重組上面的描述與 features；專色取自店面招牌的木頭色（品牌朱紅跟網站橘色撞色，不用）
                'showcase' => [
                    'spot' => '#A0693A',
                    'spot_name' => '檜木',
                    'scenes' => [
                        [
                            'heading' => '一套海浪紋',
                            'text' => '同一套海浪紋與朱紅主色貫穿實體物件與介面：口味海報、紙盒、招牌到 App 都是同一套。',
                            'image' => '/covers/design/taiyaki-m8.webp',
                            'width' => 2000,
                            'height' => 2000,
                            'alt' => '口味海報四款',
                        ],
                        [
                            'heading' => '店面就是招牌',
                            'text' => 'LOGO 從格線構圖、線稿、取色到水彩質感版，過程稿都留著；定稿後延伸到店面招牌。',
                            'image' => '/covers/design/taiyaki-m1.webp',
                            'width' => 1334,
                            'height' => 2000,
                            'alt' => '店面招牌',
                        ],
                        [
                            'heading' => '帶得走的品牌',
                            'text' => '名片、外帶紙盒、立架、禮盒、海報，做成一整套完整的應用系統。',
                            'image' => '/covers/design/taiyaki-4.webp',
                            'width' => 1600,
                            'height' => 1200,
                            'alt' => '禮盒',
                        ],
                        [
                            'heading' => '做成點餐 App',
                            'text' => '再做成點餐 App 的啟動、登入與首頁畫面，延續品牌紋樣，證明設計能一路落到產品。',
                            'image' => '/covers/design/taiyaki-6.webp',
                            'width' => 1200,
                            'height' => 675,
                            'alt' => '點餐 App 畫面',
                        ],
                    ],
                ],
                'project_link' => null,
                'github_link' => null,
                'sort_order' => 12,
                'galleries' => [
                    ['image_url' => '/covers/design/taiyaki.webp', 'caption' => '封面'],
                    ['image_url' => '/covers/design/taiyaki-p1.webp', 'caption' => '歷程｜格線構圖草稿'],
                    ['image_url' => '/covers/design/taiyaki-p2.webp', 'caption' => '歷程｜線稿與取色'],
                    ['image_url' => '/covers/design/taiyaki-p3.webp', 'caption' => '歷程｜水彩質感版'],
                    ['image_url' => '/covers/design/taiyaki-p4.webp', 'caption' => '歷程｜定稿與海浪紋'],
                    ['image_url' => '/covers/design/taiyaki-m1.webp', 'caption' => '店面招牌'],
                    ['image_url' => '/covers/design/taiyaki-m2.webp', 'caption' => '鐵捲門與立架'],
                    ['image_url' => '/covers/design/taiyaki-m3.webp', 'caption' => '木板浮雕'],
                    ['image_url' => '/covers/design/taiyaki-m4.webp', 'caption' => '印章與名片'],
                    ['image_url' => '/covers/design/taiyaki-m5.webp', 'caption' => '外帶紙盒'],
                    ['image_url' => '/covers/design/taiyaki-m6.webp', 'caption' => '帽子'],
                    ['image_url' => '/covers/design/taiyaki-m7.webp', 'caption' => '立架'],
                    ['image_url' => '/covers/design/taiyaki-4.webp', 'caption' => '禮盒'],
                    ['image_url' => '/covers/design/taiyaki-m8.webp', 'caption' => '口味海報四款'],
                    ['image_url' => '/covers/design/taiyaki-m9.webp', 'caption' => 'A4 海報'],
                    ['image_url' => '/covers/design/taiyaki-6.webp', 'caption' => '點餐 App 畫面'],
                ],
            ],
            [
                'slug' => 'sports-ecommerce-visuals',
                'title' => '運動用品電商活動視覺',
                'category_id' => $design->id,
                'cover_image_url' => '/covers/design/ecommerce-banners.webp',
                'description' => '運動用品通路的電商活動視覺：跑鞋新品主視覺、盲盒促銷、零碼特惠專區橫幅。每張都要在一秒內講清楚賣點與價格，並同時出 Momo／蝦皮／PChome 不同尺寸版本。',
                'technologies' => ['Photoshop', 'Illustrator', '電商視覺', '活動企劃'],
                'features' => [
                    '跑鞋系列主視覺：商品去背、賣點條列、價格層級分明',
                    '盲盒與零碼特惠的促銷橫幅，多平台尺寸延展',
                    '從企劃、文案到完稿一人完成',
                ],
                // 作品頁場景（2026-11-13）：文字只重組上面的描述與 features；專色取自橫幅的深灰底
                'showcase' => [
                    'spot' => '#4A4F57',
                    'spot_name' => '碳灰',
                    'scenes' => [
                        [
                            'heading' => '一秒講清楚',
                            'text' => '每張都要在一秒內講清楚賣點與價格。跑鞋系列主視覺：商品去背、賣點條列、價格層級分明。',
                            'image' => '/covers/design/ecommerce-banners-1.webp',
                            'width' => 1600,
                            'height' => 800,
                            'alt' => '跑鞋主視覺',
                        ],
                        [
                            'heading' => '促銷也要好看',
                            'text' => '盲盒與零碼特惠的促銷橫幅，從企劃、文案到完稿一人完成。',
                            'image' => '/covers/design/ecommerce-banners-4.webp',
                            'width' => 1600,
                            'height' => 800,
                            'alt' => '運動鞋盲盒促銷',
                        ],
                        [
                            'heading' => '一張圖，多種尺寸',
                            'text' => '同一張活動視覺，要同時出 Momo、蝦皮、PChome 不同尺寸的版本。',
                            'image' => '/covers/design/ecommerce-banners-6.webp',
                            'width' => 960,
                            'height' => 320,
                            'alt' => '新品橫幅',
                        ],
                    ],
                ],
                'project_link' => null,
                'github_link' => null,
                'sort_order' => 13,
                'galleries' => [
                    ['image_url' => '/covers/design/ecommerce-banners.webp', 'caption' => '封面'],
                    ['image_url' => '/covers/design/ecommerce-banners-1.webp', 'caption' => '跑鞋主視覺 1'],
                    ['image_url' => '/covers/design/ecommerce-banners-2.webp', 'caption' => '跑鞋主視覺 2'],
                    ['image_url' => '/covers/design/ecommerce-banners-3.webp', 'caption' => '跑鞋主視覺 3'],
                    ['image_url' => '/covers/design/ecommerce-banners-4.webp', 'caption' => '運動鞋盲盒促銷'],
                    ['image_url' => '/covers/design/ecommerce-banners-5.webp?v=20261111r', 'caption' => '零碼特惠專區'],
                    ['image_url' => '/covers/design/ecommerce-banners-6.webp', 'caption' => '新品橫幅'],
                ],
            ],
            [
                'slug' => 'social-promotions-and-infographics',
                'title' => '社群促銷貼文與產品資訊圖',
                'category_id' => $design->id,
                'cover_image_url' => '/covers/design/social-posts.webp',
                'description' => '社群素材：運動相機三機規格比較圖、電商平台優惠倒數貼文、攝影工作坊活動海報。重點是把規格表做成一眼能比的資訊圖，而不是把數字堆上去。',
                'technologies' => ['Illustrator', 'Photoshop', '資訊圖表', '社群行銷'],
                'features' => [
                    '三機規格比較表：用色塊與圖示標出勝出項目',
                    '優惠倒數貼文的系列延展',
                    '活動海報整合品牌、課程資訊與報名方式',
                ],
                // 作品頁場景（2026-11-13）：文字只重組上面的描述與 features
                'showcase' => [
                    'spot' => '#8CC63F',
                    'spot_name' => '萊姆',
                    'scenes' => [
                        [
                            'heading' => '規格一眼能比',
                            'text' => '運動相機三機規格比較圖：把規格表做成一眼能比的資訊圖，用色塊與圖示標出勝出項目，而不是把數字堆上去。',
                            'image' => '/covers/design/social-posts-1.webp',
                            'width' => 1600,
                            'height' => 1600,
                            'alt' => '運動相機規格比較圖',
                        ],
                        [
                            'heading' => '倒數成系列',
                            'text' => '電商平台優惠倒數貼文，做成一整個系列延展。',
                            'image' => '/covers/design/social-posts-2.webp',
                            'width' => 1000,
                            'height' => 1000,
                            'alt' => '優惠倒數貼文',
                        ],
                        [
                            'heading' => '一張海報講完',
                            'text' => '攝影工作坊活動海報，整合品牌、課程資訊與報名方式。',
                            'image' => '/covers/design/social-posts-3.webp?v=20261111r',
                            'width' => 1600,
                            'height' => 1066,
                            'alt' => '攝影工作坊海報',
                        ],
                    ],
                ],
                'project_link' => null,
                'github_link' => null,
                'sort_order' => 14,
                'galleries' => [
                    ['image_url' => '/covers/design/social-posts.webp', 'caption' => '封面'],
                    ['image_url' => '/covers/design/social-posts-1.webp', 'caption' => '運動相機規格比較圖'],
                    ['image_url' => '/covers/design/social-posts-2.webp', 'caption' => '優惠倒數貼文'],
                    ['image_url' => '/covers/design/social-posts-3.webp?v=20261111r', 'caption' => '攝影工作坊海報'],
                ],
            ],
            [
                'slug' => 'food-brand-logos',
                'title' => '餐飲品牌 LOGO 與周邊應用',
                'category_id' => $design->id,
                'cover_image_url' => '/covers/design/food-brand-logos.webp',
                'description' => '三個餐飲小品牌的 LOGO 與周邊：炸雞店的文具與包裝、泰式餐車的圍裙與外帶包裝、豆腐店與選擇障礙主題的字體 LOGO。練的是把一個符號延伸到所有接觸點。',
                'technologies' => ['Illustrator', 'Photoshop', 'LOGO 設計', 'Mockup'],
                'features' => [
                    '炸雞品牌：LOGO 延伸到文具、紙袋與包裝',
                    '泰式餐車：鳳梨符號套用到圍裙、飲料杯、外帶盒',
                    '字體 LOGO 練習：東豆腐、今天吃什麼',
                    '手繪草稿與配色過程稿都保留',
                ],
                // 作品頁場景（2026-11-13）：文字只重組上面的描述與 features
                'showcase' => [
                    'spot' => '#C8377E',
                    'spot_name' => '桃紅',
                    'scenes' => [
                        [
                            'heading' => '炸雞店的一整套',
                            'text' => '炸雞品牌的 LOGO 延伸到文具、紙袋與包裝：練的是把一個符號延伸到所有接觸點。',
                            'image' => '/covers/design/food-brand-logos-1.webp',
                            'width' => 1600,
                            'height' => 1067,
                            'alt' => '炸雞品牌周邊',
                        ],
                        [
                            'heading' => '餐車上的鳳梨',
                            'text' => '泰式餐車用一個鳳梨符號，套用到圍裙、飲料杯、外帶盒。',
                            'image' => '/covers/design/food-brand-logos-3.webp?v=20261111r',
                            'width' => 1024,
                            'height' => 768,
                            'alt' => '泰式餐車外帶包裝',
                        ],
                        [
                            'heading' => '只用字做 LOGO',
                            'text' => '字體 LOGO 練習：東豆腐、今天吃什麼。手繪草稿與配色過程稿都保留。',
                            'image' => '/covers/design/food-brand-logos-4.webp',
                            'width' => 1200,
                            'height' => 675,
                            'alt' => '字體 LOGO',
                        ],
                    ],
                ],
                'project_link' => null,
                'github_link' => null,
                'sort_order' => 15,
                'galleries' => [
                    ['image_url' => '/covers/design/food-brand-logos.webp', 'caption' => '封面'],
                    ['image_url' => '/covers/design/food-p2.webp', 'caption' => '歷程｜泰式餐車：定稿與配色'],
                    ['image_url' => '/covers/design/food-p3.webp', 'caption' => '歷程｜豆腐店：手繪草稿'],
                    ['image_url' => '/covers/design/food-brand-logos-1.webp', 'caption' => '炸雞品牌周邊'],
                    ['image_url' => '/covers/design/food-m3.webp', 'caption' => '炸雞品牌海報'],
                    ['image_url' => '/covers/design/food-m4.webp', 'caption' => '泰式餐車圍裙'],
                    ['image_url' => '/covers/design/food-brand-logos-3.webp?v=20261111r', 'caption' => '泰式餐車外帶包裝'],
                    ['image_url' => '/covers/design/food-brand-logos-4.webp', 'caption' => '字體 LOGO'],
                    ['image_url' => '/covers/design/food-m2.webp', 'caption' => '「今天吃什麼」三種配色'],
                ],
            ],
        ];

        foreach ($projects as $data) {
            $hasGalleries = array_key_exists('galleries', $data);
            $galleries = $data['galleries'] ?? [];
            unset($data['galleries']);

            $project = Project::firstOrNew(['slug' => $data['slug']]);

            if (! $project->exists) {
                $project->is_published = true;
            }

            $project->fill($data);
            $project->save();

            if ($hasGalleries) {
                if (! empty($galleries)) {
                    $galleryImageUrls = array_column($galleries, 'image_url');
                    $project->galleries()->whereNotIn('image_url', $galleryImageUrls)->delete();

                    foreach ($galleries as $i => $g) {
                        $project->galleries()->updateOrCreate(
                            ['image_url' => $g['image_url']],
                            $g + ['sort_order' => $i]
                        );
                    }
                } else {
                    $project->galleries()->delete();
                }
            }
        }

        // 不在正本裡的作品一律下架（含寫到公司名的舊資料）
        Project::whereNotIn('slug', array_column($projects, 'slug'))->update(['is_published' => false]);

        CacheService::clearAll();
        $this->command?->info(count($projects).' 個作品已更新');
    }
}
