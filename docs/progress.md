# Athletik Clothing 项目进度

> 更新：2026-11-30。这里保留跨项目最新现状、下一步及**当月（2026-12）工作流水账**；每月底将当月流水账按月归档至 `docs/archive/progress-YYYY-MM.md`。
> 📅 **历月进度归档直达**：[2026-07](archive/progress-2026-07.md) · [2026-08](archive/progress-2026-08.md) · [2026-09](archive/progress-2026-09.md) · [2026-10](archive/progress-2026-10.md) · [2026-11](archive/progress-2026-11.md) · **2026-12（当月见下表）** · [全量合集快照](archive/progress-history-2026-11-18.md)

## 当前状态

- **网站**：https://www.athletikapparel.com/ 已在 Flywheel 运行。Local 审核、所有者批准、生产部署和验收是独立步骤；实施及回退见[部署流程](operations/flywheel-ssh-deployment.md)。
- **GEO**：宽泛采购问题中的独立佐证仍是主要缺口。已发布的买家公开名单、Sportswear 证据及现有样本见 [GEO 工作台](geo/GEO.md)；已上线不代表已被 AI 引用或推荐。
- **询盘来源**：2026-11-18 已在首页、联系页和七个类目页上线可多选的客户自报来源，同时更新 Privacy Policy。2026-11-25 经只读 163 邮箱核验，确认 `11-20` 与 `11-25` 两单真实官网表单通知均正常进入 `INBOX` 并完整显示该自报来源字段（零 PII 落盘）。
- **SEO**：既有页面和观察窗口以 [SEO 工作台](seo/README.md) 及 [V2 Backlog](seo/v2-backlog.md) 为准。2026-11-30 提前执行原定 12-01 的 7 URL `seo-clash url-inspect` 复查，7/7 全部 `PASS / Submitted and indexed`（全站 8/8 Product Showcase 全收录，Tech Pack 指南、首页 `/`、`/sportswear-manufacturer/` 与 `/underwear-manufacturer/` 均确认在最近部署后完成重抓，明细见 [GSC Log](seo/gsc-data-log.md)）。下一窗口为 Services 常规复查（`12-10` 起）与全站 21–28 天正式 SERP/GSC 复盘（`12-18～24`）。
- **对外账号**：聚焦官网与高价值第三方/行业权威背书；2026-11-28 已拍板**永久停产社媒静态图文包**，Instagram 与 LinkedIn 仅作买家背调的极轻量门面（仅手头已有车间/产品实拍短视频时顺手转发，公开发布仍需授权，详录见 [publishing-log.md](geo/distribution/publishing-log.md)）。YouTube 账号不由所有者管理。
- **隐私与询盘**：当前 Privacy Policy 见[批准文本](privacy/policy-draft.md)，其他同意与营销边界见 [privacy 目录](privacy/)。不把来源未知的询盘推断为某一渠道的成果。

## 接下来的工作

1. **站外权威跟进**：**OS Hub 工厂档案（`CN2021314PF2M92`，原 Claim `#6327`）已于 2026-11-26 经所有者确认认领成功并完成认领后资料编辑保存**；继续等待 Merrow、Woolmark、SourceReady 回邮（11-25 查邮暂未见回复）及 `athletik.com.cn` 旧门牌修复。
2. **下一高 ROI 资产方向（基于 11-27 全站 190 词摸底）**：P3（`/` + `/sportswear-manufacturer/`）、P1（Sportswear 8 条去绿幕视频）、`/underwear-manufacturer/`（US 320/月、$5.10 CPC、KD 0）SEO 元数据升级及 **Underwear 男女双款 Showcase（男款 `HY214044` ID `125` + 女款 `HY091451` ID `126`）与品类页混排双卡预览区**均已上线生产（作为 `11-28` 观察窗共同变量披露，守窗至 `12-18～24` 统一复盘）；`Merino`、`Outdoor`、`Knitted Fabrics` 主词正确保持稳态，`Silk Wear` 放最末。
3. **近期观察窗口**：`12-01` 7 URL GSC 索引复查已提前于 `11-30` 完成（7/7 PASS）；`11-23` 车间短视频帖 7 日后台数据按需补录或跳过（不作卡点）；`2026-12-10` 起 Services 月度索引复查；**`2026-12-18～24` 完整窗口复盘**（10 篇技术指南 + Sportswear/Underwear 升级 + 49 款面料图满 21～28 天后跑正式 SERP/GSC 复盘）。

## 2026-12 当月工作流水账（按日追加，严禁抹除，月底归档为 `archive/progress-2026-12.md`）

> 📅 切换月份：[2026-07](archive/progress-2026-07.md) · [2026-08](archive/progress-2026-08.md) · [2026-09](archive/progress-2026-09.md) · [2026-10](archive/progress-2026-10.md) · [2026-11](archive/progress-2026-11.md) · **2026-12（当前月）**

| 日期 | 领域 | 完成事项与核心结果 | 证据 / 详录入口 |
|---|---|---|---|
| 2026-11-30 | SEO / 文档治理 | 完成 2026-11 整月 46 条流水账原样归档至 `docs/archive/progress-2026-11.md` 并更新历月导航；提前执行 12-01 轻量 7 URL `seo-clash url-inspect` 复查，7/7 全部 `PASS / Submitted and indexed`（3 款新 Sportswear Showcase 已收录，全站 Showcase 8/8；Tech Pack、首页、Sportswear、Underwear 4 个升级页均确认在部署后完成重抓）；`11-23` 车间短视频帖 7 日后台数据待所有者提供后收尾对照 | [`progress-2026-11.md`](archive/progress-2026-11.md) · [`gsc-data-log.md`](seo/gsc-data-log.md) |
| 2026-11-30 | GEO / 文档治理 | 2026-12 全局参谋窗开局：将 11-28 拍板的“永久停产高成本社媒静态图文包、LinkedIn/IG 仅作极轻量门面”纪律同步写入 `AGENTS.md`、`docs/geo/GEO.md` 与 `docs/progress.md`，仅本地提交（不部署、不推送） | [`AGENTS.md`](../AGENTS.md) · [`GEO.md`](geo/GEO.md) · [`publishing-log.md`](geo/distribution/publishing-log.md) |
| 2026-11-30 | SEO / 网站部署 | 完成 P3 轻量收尾并部署生产：全站清理剩余 5 处 `Technical Knitwear Tech Pack Guide` 旧锚文本与 4 处 `#merino-fabric-examples` 旧锚点（统一为 `Activewear & Sportswear Tech Pack Guide` 与 `#fabric-library`）；同步为 `/sports-accessories-manufacturer/` 升级 Title（`Custom Sports Accessories Manufacturer China | Athletik`）与 Meta（152 字符，补齐 `neck gaiters, balaclavas, ski masks, beanies, glove liners & arm sleeves, FLATLOCK/Merino, MOQ 500`，不动 URL 与 H1），纳入 `rank-math.php` 共享过滤（`2807d44`）。经本地 `php -l` 与全库检索归零后，SSH 部署 5 个 PHP 文件（私有备份 `C:\Users\Administrator\.ssh\athletik-deploy-backups\2026-11-30-p3-cleanup`，同步生产 ID 25 Rank Math DB 兜底 + `wp cache flush`）；线上 `/sports-accessories-manufacturer/`、`/activewear-compression-manufacturing-guide/`、`/merino-wool-manufacturer/` 与 `/underwear-manufacturer/` 裸 URL 全部 `HTTP 200`（`MISS, MISS`）验收通过；完成批量推送 `origin/main` | `2807d44` · [`seo-tags.md`](../seo-tags.md) · `rank-math.php` · `inc/product-category-data.php` |
| 2026-12-01 | 网站 / Showcase | LocalWP 新增第 9 款男款 Merino Wool Boxer Brief（`HY214044`，ID `101`）。8 个新媒体通过预检，展厅筛选、搜索、四缩略图、视频及 Contact 预填通过双视口验收。Underwear 品类页保持原样。 | [本地验收简报](site/product-showcase-underwear-2026-12-01.md) |
| 2026-12-01 | 生产部署 / Showcase | 经所有者批准上线，通过 Flywheel SSH 将第 9 款男款 Merino Wool Boxer Brief（`HY214044`，提交 `c2ed3e4`）部署至生产站（3 PHP + 8 媒体全量 SHA-256 与远端 `php -l` 校验通过，私有备份 `C:\Users\Administrator\.ssh\athletik-deploy-backups\2026-12-01-c2ed3e4-underwear-showcase`；受控建页生成生产 ID `125` 并清缓存/Sitemap）；详情页裸 URL、`?nocache=1` 展厅总页、8/8 媒体（视频 `Range 206`）、`/page-sitemap.xml` 与 `/underwear-manufacturer/` 隔离回归全部通过（`/product-showcase/` 裸 URL 待 Flywheel Flush Cache 或 TTL 过期，本地提交暂未 `git push`） | `c2ed3e4` · [部署简报](site/product-showcase-underwear-2026-12-01.md) |
| 2026-12-01 | 生产部署 / 样式微调 | 经所有者批准部署并批量推送 Showcase 详情页开发选项卡片 `subgrid` 行对齐微调（`51691f0`，`style.css` + `templates/product-example.php`）：确认生产 `templates/product-example.php` 已同步至 `dd1f003b...`，以 LF 规范字节补传 `style.css`（`229,074` 字节，SHA-256 校验通过，私有备份 `C:\Users\Administrator\.ssh\athletik-deploy-backups\2026-12-01-subgrid-option-cards`）并执行 `wp cache flush`；线上详情页已实时输出 `--ma-pl-option-rows` 属性（`style.css` 静态层暂由 Flywheel `x-fw-static: YES` 缓存至 `Nov 27` 版本，待后台 Flush Cache 后全站生效）；随后完成 `c2ed3e4`～本批提交同步推送 `origin/main` | `51691f0` · `style.css` · `templates/product-example.php` |
| 2026-12-03 | 网站 / Showcase | 经 Codex 施工并独立复核，在 LocalWP 完成第 10 款女式定位印花保暖内衣套装（`HY091451`，Local ID `102`，16 媒体 `9.97 MB` 预检 `155→171`）与 `/underwear-manufacturer/` 男女双卡预览区挂载（不动 Title/Meta/H1 与现有正文），并修复竖图+横图混排双卡对齐（`.ma-pl-related-products--mixed` 统一 `4 / 3` 白底图框 + `subgrid` 0px 高度差）；本地 HTTP 200 与双视口回归通过（待所有者视觉确认后批准上线） | `62b3432` · [本地验收简报](site/product-showcase-womens-underwear-2026-12-03.md) |
| 2026-12-03 | 生产部署 / Showcase | 经所有者批准上线并同步推送，通过 Flywheel SSH 将第 10 款女式定位印花保暖内衣套装（`HY091451`，提交 `62b3432` + `10c1bb0`）与 `/underwear-manufacturer/` 混排双卡预览区部署至生产站（5 主题文件 LF 规范上传 + 16 媒体 `9.97 MB` 全量 SHA-256 与远端 `php -l` 校验通过，私有备份 `C:\Users\Administrator\.ssh\athletik-deploy-backups\2026-12-03-10c1bb0-womens-underwear-showcase`；受控建页生成生产 ID `126` 并清缓存/Sitemap）；详情页、`/underwear-manufacturer/`、`/product-showcase/` 与 `/page-sitemap.xml` 裸 URL 全部 `HTTP 200`（`MISS, MISS`），16/16 媒体与 3/3 视频 `Range 206` 及 Sportswear/Merino 回归全通过；完成批量推送 `origin/main` | `10c1bb0` · [部署简报](site/product-showcase-womens-underwear-2026-12-03.md) |
| 2026-12-03 | SEO / 合规巡检 | 提前完成 2026 Q4 技术指南外部标准与外链只读复核（`SEO-V2-013`，Codex `gpt-6.2-sol high`）：10 篇生产指南全 200、82 次外链 / 33 个唯一 URL 确认断链 0、21 处 `#fabric-hy…` 锚点 0 失效、`ISO 4915:1991` 仍在审无变更，判 `no-change`（下次复核不晚于 `2027-03-31`）；同步记账所有者已完成男女两款 Underwear Showcase 的 GSC 编入索引请求，并明确放弃低胜率的 Sourcing Journal 冷投稿 | [`v2-backlog.md`](seo/v2-backlog.md) |
| 2026-12-03 | 网站 / 后端性能 | LocalWP 完成两项后端性能优化（待所有者确认后再部署生产）：① `functions.php` 将 11 个一次性建页/菜单/首页标题 `init` 同步任务收敛至 `myathletik_run_seed_sync()` 版本签名守卫（含 `home`/`page_on_front` 与 3 个源码文件 `filemtime`，`autoload=on`），并修复 `myathletik_fix_products_menu_url()` 菜单已正确时漏写 transient 的缺陷；② 为 `inc/` 下 5 个数据文件的 7 个核心数据函数增加请求内 `static` 缓存。本地实测全 6 文件 `php -l` 零错，WP 启动 SQL 从 `79` 降至 `11`（`-68` 条 / `-86%`），暖同步 `0` SQL，面料库二次读取 `1.65ms → 0.001ms`，9 个核心页面 PHP 全链路模板渲染全部 `200` 且零报错 | `functions.php` · `inc/*-data.php` · `inc/fabric-library.php` |
| 2026-12-03 | 生产部署 / 后端性能 | 经所有者批准上线并推送，通过 Flywheel SSH 将后端性能优化（`16fd17e`，6 个 PHP 文件，无媒体、无手工改库）按依赖顺序 LF 规范上传并原子激活（私有备份 `C:\Users\Administrator\.ssh\athletik-deploy-backups\2026-12-03-16fd17e-backend-perf`，6/6 原文件 `matchPrevLF=True`，全量 SHA-256 与远端 `php -l` 校验通过）；`wp cache flush` 后验证 `_myathletik_seed_sync_signature` 匹配且 `autoload=on`；11 个线上核心 URL（含 `/?nocache=1` 及品类页、面料库、技术指南、Showcase、Services、Contact，全部 `MISS, MISS`）均 `HTTP 200` 零错，随后完成 `git push origin main` | `16fd17e` · `functions.php` · `inc/*-data.php` · `inc/fabric-library.php` |

## 使用与维护

- **顶部“当前状态/接下来的工作”**保持最新快照；**每次完成工作必须在上方【近期工作流水账】追加 1 行**，保证所有做过的工作 100% 有迹可循。
- 专项详情留在对应工作台或单页简报中，流水账通过链接指向证据，不重复抄写长篇免责声明。
- 文档入口见 [README](README.md)；涉及网站事实、发布授权及保密边界时先读根目录 AGENTS.md。
