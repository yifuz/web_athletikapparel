# HY214044 男款 Merino Wool Boxer Brief 生产部署简报

- 日期：2026-12-01。提交：`c2ed3e4`（已部署生产，暂保留本地提交未 `git push`）。
- 生产详情页：`/product-showcase/mens-merino-wool-boxer-brief/`（**生产页面 ID `125`**，`publish`，`2026-12-01 04:58:57 UTC`）；既有 9 页（Hub `105` + 旧 8 款 `106/107/109/111/113/121/122/123`）ID 与发布日期全部不变，二次执行 `setup(true)` 返回 `changed=false`。
- 样品事实：`HY214044`、`100% Merino wool`、`180 GSM`，`FLATLOCK`/`ACTIVESEAM` 仅列 OEM 选项，标准 MOQ `500 pieces per style`；`/underwear-manufacturer/` 零改动（守住 `11-28` 观察窗）。

## 部署清单与私有备份

- **私有备份**：`C:\Users\Administrator\.ssh\athletik-deploy-backups\2026-12-01-c2ed3e4-underwear-showcase\`（含 3 PHP 原文件、`showcase-pages-before/after.json` 与 `manifest.json`）。
- **代码（3 PHP，远端 `php -l` 与 SHA-256 校验通过）**：`templates/product-example.php`、`templates/product-showcase.php`、`inc/product-example-data.php`。
- **媒体（8 文件共 3,159,919 字节，传至 `uploads/myathletik-theme/assets/images/product-examples/mens-merino-wool-boxer-brief/`，SHA-256 全匹配）**：`front-1280.webp`、`front-640.webp`、`front-social.jpg`、`side-back-1280.webp`、`side-back-640.webp`、`back-view-1280.webp`、`back-view-640.webp`、`overview-1080.mp4`（`1920×1080` 24fps SDR，无音轨，`faststart`）。

## LocalWP 与生产验收结果

- **LocalWP（ID `101`）**：`php -l`、预检 `147 → 155`、Playwright 1440/390px（9 款、置顶、`Underwear (1)` 筛选、`HY214044` 搜索、4 缩略图满宽、静音视频播放、Contact 预填）及回归全部通过。
- **生产 HTTPS 验收（2026-12-01）**：
  - 详情页裸 URL 与 `?nocache=1`：`HTTP 200`（`MISS, MISS`）、单一 H1、Title/Meta/Canonical/`index, follow`/OG 图、`ma-pl-thumbs--photos` 4 列类及 `Explore underwear manufacturing` 内链全部通过；
  - 媒体 8/8 `200`（`front-social.jpg` GET 实收 `46221` 字节且 SHA-256 匹配；`overview-1080.mp4` `Range: bytes=0-1023` 返回 `HTTP 206`）；
  - `/page-sitemap.xml`（裸 URL 与 `?nocache=1`）均已收录 `mens-merino-wool-boxer-brief`；
  - `/underwear-manufacturer/`（无 `ma-pl-entry--underwear` 预览区）与 `/sportswear-manufacturer/` 均 `HTTP 200` 回归正常；
  - 展厅总页 `/product-showcase/` 在 `?nocache=1` 下已实时显示 `Underwear (1)` 与 `9 product examples`，裸 URL 暂命中 Flywheel Varnish（`MISS, HIT`），可在 Flywheel 后台执行 Flush Cache 或待 TTL 自然过期；建议顺手在 GSC 为新详情页提交 1 次编入索引请求。
