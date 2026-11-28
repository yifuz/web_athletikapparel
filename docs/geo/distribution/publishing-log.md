# LinkedIn + Instagram 内容发布日志

本文件记录技术内容的准备、发布及复盘状态。平台实时数据和帖子 URL 必须从后台或公开帖子核对后填写，
不得根据聊天推断。

## 2026-11-23 — FLATLOCK vs COVERSTITCH 原生车间视频帖（所有者确认已发布）

| 字段 | 记录 |
|---|---|
| 内部 Campaign | `2026-11-flatlock-vs-coverstitch-video` |
| 状态 | `published / owner-confirmed / public-url-pending / measuring`（所有者于 2026-11-23 确认 LinkedIn + Instagram 视频帖已发布） |
| 官网目标着陆页 | <https://www.athletikapparel.com/flatlock-vs-coverstitch-technical-knitwear/> |
| 素材与规格 | 复用已上线 JACK 平板绷缝车间实拍 720×1280（9:16 竖屏、7.26 MB）原生视频 `coverstitch-hemming-production-web.mp4`，围绕真实 `ISO 607` FLATLOCK vs `ISO 605 / ISO 406` COVERSTITCH 及“假平缝（OVERLOCK + ISO 605）”规格误区做 B2B 技术拆解 |
| LinkedIn UTM content | `flatlock_coverstitch_video`（`linkedin / organic_social / technical_guides`）；公开帖子 URL 待补 |
| Instagram 渠道与 UTM | `@athletikclothinginc` Reels + Story Link Sticker UTM `flatlock_coverstitch_story`（`instagram / organic_social / technical_guides`）；公开帖子 URL 与 Story 发布状态待补 |
| 发布前校验 | 双端生产 UTM 已于 2026-11-23 经 `Invoke-WebRequest -Method Head` 验证返回 HTTP 200、无跳转、参数完整保留 |
| 七日窗口 | `2026-11-24`～`2026-11-30`（GA4 `Asia/Shanghai` 七个完整自然日）；**2026-12-01 起复盘** |
| 待办 | 补录公开帖子 URL；2026-12-01 起复盘平台表现与 GA4 外部 UTM 会话 |

## 2026-11-20 — Sportswear Manufacturing Evidence（LinkedIn + Instagram Feed 已发布）

| 字段 | 记录 |
|---|---|
| 内部 Campaign | `2026-11-sportswear-manufacturing-evidence` |
| 状态 | `seven-day-reviewed / stop-static-graphic-packages`；所有者于 2026-11-20（北京时间约 15:00）确认双端发布，2026-11-28 完成 7 天后台数据核验与 ROI 定论 |
| 官网目标着陆页 | <https://www.athletikapparel.com/sportswear-manufacturer/> |
| 素材新增价值 | 2026-11-17 上线的 Sportswear 四卡采购证据区（产品展示、30+ Yamato FLATLOCK / Merrow MB-4DFO 2.0 ACTIVESEAM 生产证据、97 款 75–530 GSM 面料参考库、Canadian Tire / Sainsbury's / Asda / New Balance Licensee Q1-2026 公开名单，仅场地识别） |
| LinkedIn 渠道与格式 | Athletik Clothing 官方公司主页（`company/111831319`）；1 张 1080 × 1350 JPG 信息总览单图 + 英文正文 |
| LinkedIn 公开帖子 URL | <https://www.linkedin.com/feed/update/urn:li:activity:7529436520475267073/>；2026-11-20 匿名 HTTP 200，已核验 Athletik Clothing 账号、5 个标签及公开正文开头 |
| LinkedIn UTM content | `sportswear_manufacturing_evidence_single_image`（`linkedin / organic_social / technical_guides`） |
| Instagram 渠道与格式 | `@athletikclothinginc`；1 张 1080 × 1350 JPG（4:5 原比例无裁切）Feed 单图 + 英文正文 |
| Instagram 公开帖子 URL | <https://www.instagram.com/p/Df9EXeHFOHC/>；2026-11-20 匿名 HTTP 200，已核验 `@athletikclothinginc` 账号与公开正文开头（平台元数据按美西时区显示为 November 19, 2026） |
| Instagram Story / Bio UTM | `sportswear_manufacturing_evidence_story`（`instagram / organic_social / technical_guides`）；Story Link Sticker 是否同步发布暂 `unconfirmed`，不根据 Feed 状态推断 |
| 本地素材包 | `D:\B-视频素材\营销内容包\2026-11-sportswear-manufacturing-evidence\`（Git 与网站 uploads 外运营资产） |
| 发布前校验 | 双端生产 UTM 仅用 `Invoke-WebRequest` 校验返回 HTTP 200、无跳转、参数保留、Canonical 为规范页且含 `ma-sportswear-evidence`（零浏览器打开，无 GA4 污染）；1080×1350 主图与 390×488 手机预览零溢出、无仿按钮 |
| 七日窗口 | `2026-11-21`～`2026-11-27`（GA4 `Asia/Shanghai` 七个完整自然日）；**2026-11-28 起复盘**。精确发布时分与平台后台数据暂 `unavailable` |
| 待办 | 确认是否同步发布了 Instagram Story Link Sticker；2026-11-28 起按 SOP §6 排查内部 QA 后补录平台后台明细与 GA4 `technical_guides` 外部 UTM 会话（未取得项保留 `unavailable`，不填 0） |

原制作包内 `captions.md` 与 `发布说明.md` 保留生成时状态，实际发布状态以本日志及素材包内 `发布记录.md`、`metrics-template.csv` 为准。本次属自有渠道分发，不视为第三方背书或 AI 引用；公开买家名单继续限定为场地识别，不证明特定订单或背书。

### 2026-11-28 七日复盘（2026-11-21～11-27，所有者提供双端后台截图）

- **LinkedIn 公司主页（Track performance 截图）**：Post impressions **`18`**、Page visitors **`1`**、New followers **`0`**、Search appearances **`0`**。
- **Instagram 帖子洞察（`Df9EXeHFOHC` 截图）**：浏览量 **`17`**（粉丝占比 `100%`、非粉丝 `0%`）、覆盖人数 **`12`**、赞/评论/收藏/分享 **`0`**、主页访问/外部链接点击/关注 **`0`**。
- **ROI 定论（停产高成本静态图文包）**：结合 8～9 月历史低表现与本轮双平台实测，定制 HTML 排版静态图文在公司主页与低粉 IG 账号几乎无自然破圈（`0%` 非粉丝触达、`0` 外链点击）。**即日起永久停止投入制作定制静态图文包**；LinkedIn 与 IG 仅保留作为“买家顺手核验企业门面”的极轻量账号（后续仅在已有车间/产品短视频时花 ~3 分钟顺手转发一条即可），全站精力聚焦高回报 Google 自然搜索与 AI 检索实体建设（`11-23` 视频帖仍按原定 `12-01` 顺手抄录后台数作对照验证）。

## 2026-10-30 — Tech Pack 新示范（所有者确认已发布）

| 字段 | 记录 |
|---|---|
| 状态 | `published / owner-confirmed / public-url-pending / measuring`；所有者于 2026-10-30 确认本轮 LinkedIn 已发布 |
| 官网母文章 | <https://www.athletikapparel.com/technical-knitwear-tech-pack-guide/> |
| 素材新增价值 | 10-29 上线的示范尺寸表、BOM 及九页 PDF；8 月旧帖为通用清单与信息图，本次不是简单重发 |
| 本轮格式 | LinkedIn 单张 1080 × 1350 JPG + 英文正文，不制作多图/PDF 附件 |
| 主图内容 | M 码三个测量点及容差、三项 BOM 组件/规格/位置；注明摘录、厘米单位、仅供示范且不用于生产 |
| 本地素材包 | `D:\B-视频素材\营销内容包\2026-10-tech-pack-demo\` |
| 正文 UTM content | `tech_pack_demo_single_image`，source `linkedin` / medium `organic_social` / campaign `technical_guides` |
| 校验 | 英文正文 1,185 字符；图像尺寸及无内容溢出检查通过，原图和 390px 预览已视觉复核；主图字段来自批准网页和 PDF |
| 官网入口 | 带 UTM 的指南 URL 返回 HTTP 200、参数保留、Canonical 为规范指南；PDF HTTP 200，九页，哈希与批准文件相同；HTTP 校验未执行网页分析脚本 |
| 发布日期及链接 | 2026-10-30，精确时分 unknown；实际帖子 URL 待补。本次匿名访问当前公司主页返回 HTTP 999，未独立核验公开正文或图片，不从历史帖子猜测 URL |
| 七日窗口 | 2026-10-31～2026-11-06，七个完整自然日；2026-11-07 起复盘。平台时区如与本记录不同，取得后台数据时另行注明；未创建自动任务 |
| 待办 | 补录实际帖子 URL；窗口结束后记录可得平台数据和外部 UTM 会话。尚未取得的数据保持 unknown / unavailable，不填写为零 |

文件包括 `linkedin/tech-pack-demo-linkedin.jpg`、正文 TXT、alt text、中文发布说明、源数据、HTML 排版源和可重复生成脚本、390px 预览及七日指标模板。运营素材留在 Git 外；原制作包和 ZIP 保留生成时状态，后续实际发布状态以本日志及素材包内 `发布记录.md` 为准。本次属于自有渠道分发，不称独立第三方背书或已获得 AI 引用，也不增加公司登记资料、客户身份、认证或实测承诺。

## 2026-08-12 — FLATLOCK vs OVERLOCK

| 字段 | 记录 |
|---|---|
| 内部 Campaign | `2026-08-flatlock-vs-overlock` |
| 官网母文章 | <https://www.athletikapparel.com/flatlock-vs-overlock-technical-knitwear/> |
| 主题 | FLATLOCK vs OVERLOCK for Technical Knitwear |
| 发布确认 | 所有者于 2026-08-12 确认发布完成 |
| LinkedIn 渠道 | Athletik Clothing 官方公司主页：<https://www.linkedin.com/company/111831319/> |
| LinkedIn 格式 | 7 张 1080 × 1350 JPG 多图帖；当前主页界面不支持 PDF，因此 PDF 未用于发布 |
| LinkedIn UTM content | `flatlock_overlock_multi_image` |
| Instagram 渠道 | `@athletikclothinginc`：<https://www.instagram.com/athletikclothinginc/> |
| Instagram 格式 | 7 张 1080 × 1350 JPG Carousel |
| Instagram 进站方式 | 已准备 Story Link Sticker 素材和 `flatlock_overlock_story` UTM；本次 Story 是否已发布待所有者或后台补录 |
| 发布素材包 | `D:\B-视频素材\营销内容包\2026-08-flatlock-vs-overlock\`（Git 外运营资产） |
| 素材来源 | Yamato FLATLOCK：`羊毛提花260623.mp4`；OVERLOCK：`密拷260718.mp4` |
| 文案状态 | LinkedIn 技术教育版和 Instagram 精简版均经所有者查看后用于发布 |
| 数据复盘日 | 2026-08-19（满七个完整自然日后记录） |

### 已执行的工作流

1. 从已上线的官网指南提取核心判断逻辑。
2. 使用真实生产视频帧与指南封面制作七张 4:5 卡片。
3. 生成联系表并检查七张成图。
4. 分别编写 LinkedIn 技术教育文案和 Instagram 滑读/收藏文案。
5. 为两个渠道设置独立 UTM。
6. 根据实际 LinkedIn 后台能力，把原定 PDF 改为七图帖。
7. 所有者完成发布。

### 待补录

- LinkedIn 公开帖子 URL。
- Instagram 公开帖子 URL。
- Instagram Story 是否发布；如已发布，记录发布时间和 Link Sticker 点击。
- 2026-08-19 起的七日平台数据与 GA4 `technical_guides` Campaign 数据。

### 七日数据

| 平台/内容 | 展示 | 覆盖 | 互动/收藏 | 链接点击/Sticker 点击 | 主页访问 | 新增关注 | GA4 Sessions | GA4 Engaged sessions | 备注 |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| LinkedIn 七图帖 | 待录 | 待录 | 待录 | 待录 | 待录 | 待录 | 待录 | 待录 | — |
| Instagram Carousel | 待录 | 待录 | 待录 | 不适用 | 待录 | 待录 | 待录 | 待录 | — |
| Instagram Story | 待确认 | 待确认 | 不适用 | 待确认 | 待确认 | 待确认 | 待确认 | 待确认 | — |

## 2026-08-13 — Technical Knitwear Tech Pack（已发布）

| 字段 | 记录 |
|---|---|
| 内部 Campaign | `2026-08-technical-knitwear-tech-pack` |
| 官网母文章 | <https://www.athletikapparel.com/technical-knitwear-tech-pack-guide/> |
| 主题 | What to Include in a Tech Pack for Technical Knitwear |
| 当前状态 | 所有者确认 LinkedIn 单图帖和 Instagram Carousel 已于 2026-08-13 发布；公开帖子 URL 待补录 |
| LinkedIn 发布格式 | 1 张 1080 × 1350 信息总览图 + 正文；未使用 PDF/PPT |
| LinkedIn UTM content | `technical_knitwear_tech_pack_single_image` |
| Instagram 发布格式 | 7 张 1080 × 1350 JPG Carousel；Story 状态待确认 |
| Instagram UTM content | `technical_knitwear_tech_pack_story` |
| 发布素材包 | `D:\B-视频素材\营销内容包\2026-08-technical-knitwear-tech-pack\`（Git 外运营资产） |
| 素材来源 | 官网已批准文章封面 + 信息图；本主题未使用额外生产视频 |
| 数据复盘日 | 2026-08-21 起记录满七个完整自然日的数据 |

### 已准备文件

- LinkedIn 单张 4:5 信息总览图；Instagram 七张 4:5 Carousel，以及为原生 Link Sticker 留出安全区的 Story。
- LinkedIn 技术教育正文、Instagram 精简正文和两个渠道的独立 UTM。
- 图片 alt text、联系表、发布说明和七日数据模板。

### 待补录与复盘

- 补录 LinkedIn 与 Instagram 公开帖子 URL 和实际发布时间。
- 单独确认 Instagram Story Link Sticker 是否发布；不根据 Carousel 状态推断。
- 2026-08-21 起记录两个 Feed 帖满七个完整自然日的数据。

## 2026-08-14 — Technical Knitwear OEM Evaluation（LinkedIn 已被 Google 发现）

| 字段 | 记录 |
|---|---|
| 内部 Campaign | `2026-08-evaluate-technical-knitwear-oem` |
| 官网母文章 | <https://www.athletikapparel.com/evaluate-technical-knitwear-oem/> |
| 主题 | How to Evaluate a Vertically Integrated Knitwear OEM |
| 当前状态 | Google AI Mode V2-C08 Sources 面板已发现日期为 2026-08-14 的 Athletik LinkedIn 帖 `Verify Suppliers with a 6-Part Due Diligence Structure`；截图未保留实际 href，因此公开 URL 待补录。Instagram Carousel/Story 状态仍待所有者或后台确认 |
| LinkedIn 计划格式 | 1 张 1080 × 1350 信息总览图 + 正文；不制作 PDF/PPT |
| LinkedIn UTM content | `technical_knitwear_oem_evaluation_single_image` |
| Instagram 计划格式 | 7 张 1080 × 1350 JPG Carousel + 1080 × 1920 Story |
| Instagram UTM content | `technical_knitwear_oem_evaluation_story` |
| 发布素材包 | `D:\B-视频素材\营销内容包\2026-08-evaluate-technical-knitwear-oem\`（Git 外运营资产） |
| 素材来源 | 官网已批准文章封面 + 买家尽调信息图；本主题未使用额外生产视频 |
| 数据复盘日 | LinkedIn 以 2026-08-14 为可见发布日期，七日数据待后台补录；Instagram 待实际状态确认 |

### 已准备文件

- LinkedIn 单张 4:5 信息总览图；Instagram 七张 4:5 Carousel，以及为原生 Link Sticker 留出安全区的 Story。
- LinkedIn 技术教育正文、Instagram 精简正文和两个渠道的独立 UTM。
- 图片 alt text、联系表、发布说明、发布记录和七日数据模板。

### 待补录与后续动作

- 从 LinkedIn 后台或公开主页复制实际帖子 URL，核对 UTM 与发布时间；不从 Google 来源卡猜测 href。
- 确认 Instagram Carousel 与 Story Link Sticker 是否发布；未确认项不得根据 LinkedIn 状态推断。
- 补录 LinkedIn 已到期的七日数据；Instagram 如确认发布，再按实际发布时间补录相同窗口。

## 2026-09-14 — Top 5 OEM/ODM Sportswear Manufacturers in China（Feed 已发布）

| 字段 | 记录 |
|---|---|
| 内部 Campaign | `2026-09-top-sportswear-manufacturers-china` |
| 官网母文章 | <https://www.athletikapparel.com/top-sportswear-manufacturers-china/> |
| 主题 | Top 5 OEM/ODM Sportswear Manufacturers in China for Mid-Sized Brands (2026) |
| 当前状态 | `feed-published / production-verified / indexed-snapshot-confirmed / seven-day-measurement-contaminated / measuring`；所有者确认 LinkedIn 与 Instagram Feed 已发布；2026-09-22 GSC 只读 URL Inspection 已确认规范 URL 收录。2026-09-28 归因复核确认七日 GA4 UTM 会话来自内部 QA，平台后台明细仍缺失 |
| LinkedIn 发布格式 | 1 张单图 + 技术教育型正文；不使用 PDF/PPT |
| LinkedIn UTM content | `top_sportswear_manufacturers_china_single_image` |
| LinkedIn 公开帖子 URL | <https://www.linkedin.com/feed/update/urn:li:activity:7505180674052661248/>；公开页面已核验 |
| Instagram 发布格式 | Feed 已发布；实际单图/Carousel 格式待公开 URL 或后台补录 |
| Instagram UTM content | `top_sportswear_manufacturers_china_story` |
| 发布素材包 | `D:\B-视频素材\营销内容包\2026-09-top-sportswear-manufacturers-china\`（Git 外运营资产） |
| Instagram 公开 URL / Story | Feed URL `unavailable — owner-confirmed published`；Story 状态 `unavailable` |
| 实际发布时间与七日复盘 | 发布日期 2026-09-14，精确时分待后台补录；已在 2026-09-22 复核 2026-09-15～09-21 七个完整自然日（GA4 属性时区 `Asia/Shanghai`） |

### 已准备

- LinkedIn 单图正文、Instagram Carousel 正文和 Story Link Sticker 文案，均保留发布者披露。
- LinkedIn 1200 × 627 JPG：`linkedin/top-sportswear-manufacturers-china-linkedin.jpg`。
- Instagram 7 页文字顺序、替代文字、发布说明和七日数据模板；图片页仍需所有者提供或另行制作。
- 文章封面来源与离线使用说明写入 `source/README.md`。

### 发布后核验与边界

LinkedIn 公开页面可读取已批准正文、五家公司名单、发布者披露、短链接和单张图片，公开 URL 已确认。Instagram Feed 状态来自所有者确认；未取得公开 URL，因此不推断其实际格式、Story 状态或指标。2026-09-16 生产页和社交 UTM 目标均已复核为 HTTP 200，canonical 与 `index` 正常。原 GSC 索引请求本身不等于收录；后续 2026-09-22 的 URL Inspection 才提供了已收录快照。

### 2026-09-22 七日复盘（2026-09-15～09-21）

| 指标 | 结果与数据状态 |
|---|---|
| LinkedIn 帖子后台展示、覆盖、反应、评论、转发、链接点击、主页访问、新增关注 | `unavailable`：本次没有可读取的帖子后台明细；所有者此前称两个平台整体曝光基本为 0，但这不是本帖各指标的精确 0 值。公开帖子可访问，不提供后台曝光或点击数。 |
| Instagram Feed 后台展示、覆盖、互动、收藏、分享、主页活动、新增关注 | `unavailable`：所有者确认已发布 Feed，但公开 URL、实际格式、精确时间及帖子后台明细尚未取得。 |
| Instagram Story / Link Sticker | `unavailable`：尚未确认是否实际发布，不把已准备的 Story UTM 当成已发布或 0 点击。 |
| GA4 LinkedIn 帖子 UTM | 原始固定窗口曾记录 `sessionManualAdContent = top_sportswear_manufacturers_china_single_image`、`sessionSourceMedium = linkedin / organic_social` 的 **7 sessions、5 engagedSessions、1 totalUsers**。2026-09-28 复核确认该唯一用户为所有者使用 Windows / Edge、通过 Clash Verge 切换中国与美国出口进行的内部检查；这些会话标记为 `measurement-contaminated`，外部成效统计中排除。 |
| GA4 官网母文章入口 | 原始同一 UTM 下，`landingPage = /top-sportswear-manufacturers-china` 为 **3 sessions、1 engagedSession**，另外 4 个同标签会话分散于其他站内页面。数字保留作污染审计，不再解释为文章外部落地访问。 |
| GA4 Instagram UTM | 本窗口完整返回的 `sessionSourceMedium` / `sessionManualAdContent` 结果没有 `instagram / organic_social` 或 `top_sportswear_manufacturers_china_story` 行；记录为 **0 个可归因会话**，不是 0 次曝光，也不能判断未确认的 Story 效果。 |
| GA4 询盘信号 | 按 `sessionManualAdContent × eventName` 返回 13/13 行，没有该 UTM 的 `generate_lead`。由于 Campaign 会话已确认属于内部 QA，本窗口记录为 **0 个已确认外部 UTM 会话、0 个与外部 UTM 建立证据链的 GA4 lead event**；人工有效/合格询盘仍 `unavailable`。 |
| GSC URL Inspection | 2026-09-22 只读 API 返回 `PASS / Submitted and indexed`；`pageFetchState = SUCCESSFUL`、robots/indexing allowed，Google 与用户 Canonical 均为该规范 URL，Sitemap 为 `sitemap_index.xml`。最后抓取 `2026-09-16T03:26:39Z`（北京时间 11:26:39）。该快照证明 URL 已收录，不证明此后每次页面修改都已重新抓取。 |
| 当前生产页面 | 2026-09-22 重新抓取返回 HTTP 200、单一 H1、自引用 Canonical、`index`；单页审计 `issues=[]`、`recommendations=[]`。本次仅覆盖该 URL，不代表全站审计。 |

结论：`no-change / seven-day-measurement-contaminated / measuring`。GSC 的“可编入索引”已升级为实际已收录快照；历史 GA4 UTM 会话已确认来自内部 QA，因此本轮为 **0 个已确认外部 UTM 会话**。平台曝光、覆盖和点击仍 `unavailable`，不能据此写成 0，也不能排除拒绝统计同意或拦截器导致的未测访问。当前没有证据证明触达目标买家、获得 AI 引用或进入供应商推荐名单。保留当前文章与分发，不重复申请索引；后续只使用经过内部流量隔离的新数据更新判断。

## 2026-09-18 — Industrial FLATLOCK vs Merrow ACTIVESEAM（Feed 已发布）

| 字段 | 记录 |
|---|---|
| 内部 Campaign | `2026-09-flatlock-vs-activeseam` |
| 官网母文章 | <https://www.athletikapparel.com/flatlock-vs-activeseam-technical-knitwear/> |
| 主题 | Industrial FLATLOCK vs Merrow ACTIVESEAM for Cut-and-Sew Technical Knitwear |
| 当前状态 | `feed-published / public-urls-confirmed / indexed-snapshot-confirmed / seven-day-measurement-contaminated / measuring`；2026-09-28 已完成生产、公开 URL、GSC 与 GA4 固定窗口复核，随后确认 GA4 UTM 会话来自内部 QA；精确时分、平台后台和人工询盘数据仍待补录 |
| LinkedIn 发布格式 | 22.57 秒、720 × 1280、H.264 的真实 Merrow ACTIVESEAM 生产视频 + 技术教育型正文；视频无音轨 |
| LinkedIn UTM content | `flatlock_activeseam_video` |
| LinkedIn 公开帖子 URL | <https://www.linkedin.com/posts/athletik-apparel_technicalknitwear-flatlock-activeseam-activity-7506545366570512384-FnoT>；公开页已核验为 Athletik Clothing 帖子，正文、主题与指南短链接一致 |
| Instagram 发布格式 | 6 张 1080 × 1350 JPG Carousel + 精简正文；未制作 Story |
| Instagram UTM content | `flatlock_activeseam_carousel` |
| Instagram 公开帖子 URL | <https://www.instagram.com/p/Ddaao5dFAj-/>；所有者提供，匿名访问返回 HTTP 200；平台限流导致本次无法独立读取正文与 Carousel 页面内容 |
| 发布素材包 | `D:\B-视频素材\营销内容包\2026-09-flatlock-vs-activeseam\`（Git 外运营资产） |
| 素材来源 | Athletik 已批准的 Yamato FLATLOCK、Merrow ACTIVESEAM `MB-4DFO 2.0` 真实生产画面与自然状态成衣接缝展示 |
| 实际发布时间与七日复盘 | 发布日期 2026-09-18，精确时分待后台补录；2026-09-28 首次复核 2026-09-19～09-25 七个完整自然日，随后经内部流量诊断修正为 `seven-day-measurement-contaminated` |

### 发布事实与边界

- LinkedIn 视频只证明 Merrow ACTIVESEAM 实际生产，不写成同一视频同时展示 FLATLOCK，也不写成同面料对照测试。
- Carousel 区分常见的 4-needle / 6-thread / ISO stitch type 607 industrial FLATLOCK 与 Merrow `MB-4DFO 2.0`、2-needle、2- or 3-thread ACTIVESEAM 配置。
- 不发布未确认的 Slim / Comfort / Infused 版本或 Athletik 自测性能百分比；自然状态画面不写成拉伸或强度测试。
- 静态图片没有仿按钮；末页使用普通文本 URL。

### 待补录与后续动作

- LinkedIn 公开页已核验账号、正文主题与指南短链接；Instagram 正文与 Carousel 内容受匿名抓取限制，保留所有者确认边界。两端精确发布时间和可得后台指标待补录；不可取得字段写 `unavailable`。
- 母文章已在 GSC 完成一次索引申请；2026-09-28 URL Inspection 已取得 `Submitted and indexed` 快照，因此不再重复提交。
- 2026-09-28 首次读取失败后，确认是 Clash Verge 系统代理未被 CLI 自带 Undici 自动采用；通过仅作用于 CLI 子进程的 `seo-clash` 入口恢复读取，并只回填原定 2026-09-19～09-25 固定窗口。

### 2026-09-28 七日复盘（2026-09-19～09-25）

| 证据项 | 结果与数据状态 |
|---|---|
| 生产页与两个 UTM 目标 | `complete`：规范 URL、LinkedIn UTM 和 Instagram UTM 均为 HTTP 200；规范 URL 无跳转。 |
| Indexability 与页面结构 | `complete`：生产抓取为 HTTP 200、Meta robots `index, follow`、无 `X-Robots-Tag`、单一自引用 Canonical、单一 H1；Article、FAQPage、BreadcrumbList 等 JSON-LD 可解析。 |
| Sitemap 与站内发现 | `complete`：Page Sitemap 中规范 URL 仅出现 1 次，`lastmod` 为 `2026-09-18T01:16:20+00:00`；Technical Guides Hub 为 HTTP 200 并链接到该页。 |
| LinkedIn / Instagram 公开 URL | `complete`（仅可达性）：两个公开 URL 均返回 HTTP 200；这不提供帖子后台展示、覆盖、互动或点击数据。 |
| GSC URL Inspection | `complete`：2026-09-28 只读 API 返回 `PASS / Submitted and indexed`；robots 与 indexing allowed，`pageFetchState = SUCCESSFUL`，Google 与用户 Canonical 均为规范 URL，抓取方式为 Mobile。最后抓取为 `2026-09-18T01:43:06Z`。该快照证明 URL 已收录，不证明后续每次改动都已重新抓取。 |
| GSC 七日 Search Analytics | `complete`：固定窗口内该规范页为 0 clicks、18 impressions、CTR 0%、平均排名约 10.67。带 Query 维度的可见行只有品牌/域名查询 `www.athletikapparel.com`，为 3 impressions、平均排名 37；Query 维度不能覆盖匿名查询，因此页面总量优先。 |
| GA4 七日 UTM | `measurement-contaminated`：属性 `547377703`、时区 `Asia/Shanghai`。原始数据中 LinkedIn `flatlock_activeseam_video` 为 `sessions = 6`、`engagedSessions = 4`、`totalUsers = 1`；Instagram `flatlock_activeseam_carousel` 无匹配行。该唯一用户与 Top 5 Campaign 为同一 returning user，固定为 Windows / Edge，国家随 Clash Verge 在中国与美国间切换；所有者确认曾使用该环境打开生产 UTM。Landing Page 为首页 4、`(not set)` 1、Sportswear 1，母文章不是入口。原始数字保留作审计，但从外部访问和转化判断中排除。 |
| LinkedIn / Instagram 后台数据 | `unavailable`：未取得本帖精确展示、覆盖、互动、收藏、分享、链接点击、主页活动或新增关注。 |
| 人工合格询盘 | `unavailable`：本轮没有能与这两个帖子 UTM 或母文章建立证据链的询盘复核数据。 |
| 页面审计 Finding | 只有低严重度 `title_too_wide` 估算提示；生产 Title 与 `seo-tags.md` 批准值一致，且没有 CTR 样本支持改写，处置 `not-needed / no-change`。 |

结论：`no-change / seven-day-measurement-contaminated / measuring`。生产链路与 GSC 已收录快照通过，规范页在固定窗口获得 18 次传统 Web Search 展示但无点击；历史 LinkedIn UTM 的 6 个会话已确认属于内部 QA，Instagram 无匹配行，因此本轮为 **0 个已确认外部 UTM 会话**。平台后台与人工询盘仍 `unavailable`，不能把缺失数据写成 0，也不能排除拒绝统计同意或拦截器导致的未测访问。本轮没有 AI 引用或推荐证据。保留现页，等待月度窗口，不重写页面、不重复提交索引；后续生产 UTM 按分发 SOP 与内部 QA 隔离。
