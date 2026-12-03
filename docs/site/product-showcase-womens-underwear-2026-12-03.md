# HY091451 女款定位印花保暖内衣套装 + Underwear 双卡预览区（LocalWP 待审）

- 日期：2026-12-03。状态：`local-verified / awaiting-owner-approval`（仅本地提交，未 `git push`、未部署生产）。
- 新增第 10 款 OEM Product Showcase：`/product-showcase/womens-alpine-print-thermal-set/`（LocalWP ID `102`），并在 `/underwear-manufacturer/` 挂载男女双卡预览区（`HY091451` 竖图 + `HY214044` 横图），不改动 `/underwear-manufacturer/` 的 Title、Meta、H1、4 子类与 Seamless 正文（上线时作为 `11-28` 观察窗共同变量披露）。
- 样品事实：`HY091451`、`86% Polyester / 14% Spandex`、`180 GSM`、`Carbondry (coconut-carbon) / antibacterial finish`（无虚构抑菌率与测试标准号，功能验证按客户指定方法在核准批次确认）；`FLATLOCK`/`ACTIVESEAM` 仅列 OEM 选项；标准 MOQ `500 pieces per style`、定制面料/印花 `400–500 pieces per style per colour`。

## 代码与媒体清单（待批准后按清单部署）

- **代码（5 文件）**：`inc/product-example-data.php`、`template-parts/product-category/page.php`、`template-parts/product-showcase/entry.php`、`template-parts/product-showcase/card.php`、`style.css`（含混排双卡 `.ma-pl-related-products--mixed` 统一 `4 / 3` 白底图框与 `subgrid` 行对齐）。
- **媒体（16 文件共 10,453,714 字节 / 9.97 MB，位于 `uploads/myathletik-theme/assets/images/product-examples/womens-alpine-print-thermal-set/`）**：
  - 照片 WebP（6）：`front/side/back-view` × `-1200.webp`（800×1200）与 `-533.webp`（533×800）；
  - 社交 JPG（1）：`front-social.jpg`（1200×630 白底居中 `yuvj420p`）；
  - 视频及帧图（9）：`overview`、`side-stretch`、`back-view` × `-1080.mp4`（1920×1080 24fps SDR，无音轨 `faststart`）、`-poster.webp`（1280×720）、`-thumb.webp`（640×360）。

## LocalWP 验收结果

- 4 个 PHP `php -l` 全部通过；`myathletik_product_showcase_prepare(true)` 预检 `media_count=171`、`plan_count=11`、零冲突；`setup(true)` 新建 Local ID `102`，复跑 `changed=false`，旧 10 页日期与元数据无变动。
- Codex 于 1440px / 390px 验收 `.ma-pl-related-products--mixed`：左右两卡图片框高度差 `0px`，分隔线、eyebrow、H3、参数行与详情链接水平对齐、参数到链接间距统一 `24px`、零横向溢出，Sportswear 纯竖图与 Merino/Outdoor 纯横图预览无回归。
- 主目录实测 `http://myathletik-rebuild-02.local/underwear-manufacturer/`、`/product-showcase/womens-alpine-print-thermal-set/`、`/product-showcase/` 与 `style.css` 均 `HTTP 200` 且新类/规则实时生效。
