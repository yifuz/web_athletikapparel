# HY214044 男款 Merino Wool Boxer Brief 本地验收

- 2026-12-01 在 LocalWP 新增第 9 款 OEM Product Showcase，详情页 `/product-showcase/mens-merino-wool-boxer-brief/`，页面 ID `101`。
- 样品规格为 `HY214044`、`100% Merino wool`、`180 GSM`。样品文案采用已确认的外观，`FLATLOCK` 和 `ACTIVESEAM` 仅列为 OEM 选项。标准 MOQ 为 `500 pieces per style`。
- 代码范围为 `inc/product-example-data.php`、`templates/product-showcase.php`、`templates/product-example.php`。

## 媒体清单

实际图片目录为 `D:\B-视频素材\Google_Omni_素材\2026-9-12 6件男装和13件女装\2 男羊毛短裤_AI精修对比\`。三个源文件名均与执行单一致。
下列 8 个文件共 3,159,919 字节，位于 `wp-content/uploads/myathletik-theme/assets/images/product-examples/mens-merino-wool-boxer-brief/`。

| 输出文件 | 规格 |
|---|---|
| `front-1280.webp`、`side-back-1280.webp`、`back-view-1280.webp` | 1280×720 |
| `front-640.webp`、`side-back-640.webp`、`back-view-640.webp` | 640×360 |
| `front-social.jpg` | 1280×720，JFIF，4:2:0 全范围（FFprobe `yuvj420p`） |
| `overview-1080.mp4` | 1920×1080，H.264 `yuv420p` SDR，9.792 秒，无音轨，`faststart` |

## LocalWP 验收

- 3 个 PHP 文件语法通过。预检媒体数 147 → 155，零冲突。建页后复跑 `setup(true)` 得到 `changed=false`，总页和旧 8 个详情页的发布日期、修改日期和元数据均一致。
- Playwright 1440px / 390px 均通过。总页 9 款、新品置顶，`Underwear (1)` 和货号搜索各返回同一款。详情页 HTTP 200、单一 H1、4 个缩略图满宽；三图可切换，7 张图片 HTTP 200，视频 HTTP 200 / 206 且弹窗实际播放。
- Contact 的 Fluent Forms ID 3 下拉框预填 `Underwear`，正文预填 `HY214044 (180 GSM)`。验收到预填为止。
- 旧半拉链摇粒绒 5 列页和女子骑行竖图 3 列页布局一致。Underwear 页主内容、SEO 元数据、数据库整页记录和元数据一致，预览区为 0。主内容比对排除了表单的动态 ID、nonce 和 honeypot 标签。
- LocalWP 原 Apache 端口无法绑定，验收使用临时 Apache 端口，并通过临时本地路由复验标准本地域名 HTTP 200。生产 `11-28` 观察窗继续按原安排。本次交付为本地审核版本。
