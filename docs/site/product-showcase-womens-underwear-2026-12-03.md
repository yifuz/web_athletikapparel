# HY091451 女款定位印花保暖内衣套装 + Underwear 双卡预览区部署简报

- 日期：2026-12-03。提交：`62b3432` + `10c1bb0`（已部署生产并同步推送 `origin/main`）。
- 生产详情页：`/product-showcase/womens-alpine-print-thermal-set/`（**生产页面 ID `126`**，`publish`，`2026-12-03 02:00:52 UTC`）；既有 10 页（Hub `105` + 旧 9 款 `106～125`）ID 与发布日期不变，复跑 `setup(true)` 返回 `changed=false`。
- `/underwear-manufacturer/` 已挂载男女双卡预览区（`HY091451` 竖图 + `HY214044` 横图，`.ma-pl-related-products--mixed` 统一 `4 / 3` 白底图框 + `subgrid` 对齐），未改动该页 Title、Meta、H1、4 子类与 Seamless 正文；作为 `11-28` 元数据观察窗的共同变量予以披露。
- 样品事实：`HY091451`、`86% Polyester / 14% Spandex`、`180 GSM`、`Carbondry (coconut-carbon) / antibacterial finish`（无虚构抑菌率与测试号）；`FLATLOCK`/`ACTIVESEAM` 仅列 OEM 选项；标准 MOQ `500 pieces per style`、定制面料/印花 `400–500 pieces per style per colour`。

## 部署清单与私有备份

- **私有备份**：`C:\Users\Administrator\.ssh\athletik-deploy-backups\2026-12-03-10c1bb0-womens-underwear-showcase\`（含 5 个原主题文件、`showcase-pages-before/after.json` 与 `manifest.json`）。
- **代码（5 文件，按 LF 规范字节传输，远端 `php -l` 与 SHA-256 全匹配）**：`style.css`、`template-parts/product-showcase/card.php`、`template-parts/product-showcase/entry.php`、`template-parts/product-category/page.php`、`inc/product-example-data.php`。
- **媒体（16 文件共 10,453,714 字节 / 9.97 MB，传至生产 `uploads/myathletik-theme/assets/images/product-examples/womens-alpine-print-thermal-set/`，SHA-256 全匹配）**：6 张 2:3 竖图 WebP + `1200×630` 白底 `front-social.jpg` + 3 条 1080p 无音轨 `faststart` MP4（`overview`、`side-stretch`、`back-view`）+ 6 张海报/缩略 WebP。

## 生产 HTTPS 验收结果（2026-12-03）

- 详情页（ID `126`）、`/underwear-manufacturer/`（`has_mixed=True`、`HY091451 + HY214044`）、`/product-showcase/`（`10 product examples`）裸 URL 与 `?nocache=1` 全部 `HTTP 200`（`MISS, MISS`）；
- 16/16 媒体 `HTTP 200` 字节/SHA 校验全通过，3/3 MP4 `Range: bytes=0-1023` 返回 `HTTP 206`；
- `/page-sitemap.xml` 裸 URL 已收录 `womens-alpine-print-thermal-set`；`/sportswear-manufacturer/` 与 `/merino-wool-manufacturer/` 回归正常（`has_mixed=False`）；
- 建议在 GSC 为新详情页提交 1 次编入索引请求（若 `style.css` 边缘静态层暂缓存旧版可在 Flywheel 后台 Flush Cache）。
