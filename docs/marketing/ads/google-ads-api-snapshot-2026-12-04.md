# Google Ads API 只读快照与止损审计（2026-12-04）

> 采集时间：`2026-12-04`（账户时区 `America/New_York` 当时为 `2026-12-03`，已排除当天）
> 账户：Athletik Clothing · Customer ID `734-505-8603`（`7345058603`）· 币种 `CNY` · 时区 `America/New_York`
> 数据方式：本机 `google_ads` MCP 纯只读查询（Codex `gpt-6.2-sol high`，派单 `google-ads-readonly-audit-20261204-01`），未修改任何广告设置、未接触凭据
> 窗口口径：最近 30 天 `2026-11-03～2026-12-02` vs 此前 30 天 `2026-10-04～2026-11-02`（均为完整 30 个有流量自然日）

## 1. 核心诊断结论

1. **60 天合计花费 CNY 1,340.25、130 次点击，平台转化均为 `0`**（`Conversions = 0`，`All conversions = 0`）。
2. **94.36% 近期预算消耗在移动端（58/62 点击、CNY 586.22），桌面端全月仅 4 点击（CNY 35.07）**。根因是 `Maximize Clicks`（`TARGET_SPEND`）+ 最高 CPC 卡死在 **CNY 12.00（≈ $1.65）**、日预算 **CNY 20.00**，难以进入美国 B2B 桌面端真实拍卖区间（US $5～$9/点击），流量被迫倒向廉价手机点击。
3. **`activewear supplier` 词组匹配单条吞掉 46.95% 预算（CNY 291.69 / 29 点击）**，其中仅 5/29 点击可见原词，可见原词中大量为非目标词（`soccer jersey supplier`、`wholesale workout clothes`、`tracksuit men wholesale` 等）。
4. **搜索词隐私黑盒占比 71.76%**：近期 45/62 次点击（CNY 445.81）因 Google 隐私阈值未返回原词（`unavailable / privacy-threshold`），可见点击覆盖率仅 `27.42%`（17/62）、可见花费覆盖率 `28.24%`（CNY 175.48/621.29）。

## 2. 当前账户与 Campaign 配置

- 唯一 Campaign：`Leads-Search-1`（`24106243424`，`ENABLED` / `SERVING`，`SEARCH`，始于 `2026-08-06`），日预算 **CNY 20.00**（标准投放、非共享；9 月历史快照为 CNY 25.00）。
- 出价策略：`Maximize Clicks`（`TARGET_SPEND`），最高 CPC 上限 **CNY 12.00**。
- 网络与地域：仅开启 Google Search（Search Partners 与 Display 均关闭，两期花费均为 CNY 0.00）；正向定向仅 United States（`PRESENCE`），排除地域 `0` 条。
- 唯一广告组：`广告组 1`（`204132163812`，`ENABLED`，`SEARCH_STANDARD`）；Primary 转化动作为 `generate_lead`（`7709695594`，GA4 表单线索，单次计数；`purchase` `7709695591` 为 `HIDDEN`）。

## 3. 两窗口表现对比

| 指标 | 此前 30 天（`10-04～11-02`） | 最近 30 天（`11-03～12-02`） | 变化 |
|---|---:|---:|---:|
| 有流量天数 | 30 | 30 | 0 |
| 总花费（日均） | CNY 718.96（23.97） | CNY 621.29（20.71） | −13.58% |
| 展示 / 点击 / CTR | 670 / 68 / 10.15% | 549 / 62 / 11.29% | −18.06% / −8.82% / +1.14pp |
| 平均 CPC | CNY 10.57 | CNY 10.02 | −5.22% |
| Conversions / CPA | 0 / unavailable | 0 / unavailable | 0 |
| 搜索展示份额 / 预算损失 / 排名损失 | <10% / 17.71% / 76.27% | <10% / 22.34% / 72.54% | 排名损失仍为主因 |
| 移动端 vs 桌面端点击（花费） | 63（673.30）vs 5（45.66） | 58（586.22）vs 4（35.07） | 移动端占比 94.36% |

## 4. 全部 9 条在投关键词表现与诊断

| 关键词 | 匹配 | QS | 此前 展/点/CNY | 最近 展/点/CNY | 诊断备注 |
|---|---|---:|---:|---:|---|
| `activewear supplier` | PHRASE | — | 0 / 0 / 0.00 | **269 / 29 / 291.69** | 占 46.95% 花费，仅 5/29 点击可见原词（含球衣/批发词） |
| `sportswear manufacturer` | PHRASE | 5 | 399 / 36 / 389.45 | 121 / 15 / 153.65 | 落地页体验低于平均 |
| `performance sportswear manufacturer` | PHRASE | — | 194 / 17 / 187.65 | 59 / 7 / 74.30 | — |
| `technical sportswear manufacturer` | PHRASE | — | 30 / 5 / 47.77 | 68 / 8 / 72.10 | — |
| `sportswear manufacturer` | EXACT | 5 | 7 / 0 / 0.00 | 14 / 2 / 17.60 | 意图最纯，落地页体验低于平均 |
| `custom sportswear manufacturer` | PHRASE | 6 | 13 / 3 / 28.89 | 12 / 1 / 11.95 | 落地页高于平均，预期 CTR 低于平均 |
| `activewear manufacturer` | EXACT | 6 | 5 / 1 / 8.28 | 6 / 0 / 0.00 | 落地页体验低于平均 |
| `activewear manufacturer` | PHRASE | 6 | 1 / 0 / 0.00 | 0 / 0 / 0.00 | 落地页体验低于平均 |
| `sportswear oem` | PHRASE | — | 21 / 6 / 56.92 | 0 / 0 / 0.00 | 近期无展示 |

## 5. 可见搜索词止损候选与品类信号

- **止损/否定候选（仅分析建议，未改账户）**：
  - 优先处理 `activewear supplier` 词组匹配（暂停或转精确匹配）；
  - 否定词候选：`soccer jersey supplier`（近期 4 点击 / CNY 39.16）、`wholesale tracksuits` / `wholesale workout clothes`（两期 5+ 点击 / CNY 54.69+）、`goalkeeper glove manufacturers`（CNY 10.66）、`darc sport wholesale`（CNY 11.97）、`us athletic clothing manufacturers`（CNY 9.87，美国本地生产意图）。
- **品类信号**：`yoga wear manufacturer`（6 展示）+ leggings 相关词（3 展示）近期合计 9 展示 0 点击（泛 Sportswear 广告难承接）；`cut and sew` / `underwear` / `merino` / `knitted fabrics` 因未配置相关投放词而无有效展示。
- **归因边界**：同期 `11-05～12-02` 官网表单实收 3 笔（`11-06`/`11-20`/`11-25`，后两笔自报 `Google or another search engine`），但 Google Ads 平台 `generate_lead = 0`，缺少 UTM/GCLID 证据前不将邮箱询盘归因给 Google Ads。

## 6. 2026-12-04 批准实施与 API 独立验收（9/9 PASS，Day 0 = `2026-12-04`）

经所有者确认变更单并授权内置浏览器操作，已于 `2026-12-04`（账户时间 `2026-12-04 01:39 America/New_York`）在 `Leads-Search-1` 落地全部 6 项优化，并经 Codex 只读 `google_ads` MCP 独立 API 验收 **9/9 PASS**（未触碰安全/账单页）：

- **预算与出价**：日预算 `CNY 20 → CNY 30.00`（30.4 倍月上限 ≤ CNY 912）；`TARGET_SPEND` → `MANUAL_CPC`（`enhanced_cpc_enabled=false`）；广告组默认最高 CPC `CNY 26.00`（9 词 0 独立覆盖）；`DEVICE / MOBILE` `bid_modifier=0.25`（`-75%`，手机上限 `CNY 6.50`）。
- **止血与否定词**：`activewear supplier`（PHRASE）已 `PAUSED`（其余 8 词 `ENABLED`）；新增 32 条 Campaign 级词组否定词（不全局否 `wholesale`）。
- **文案、附加链接与归因**：RSA 与 Campaign Callout 全部 3 处 `MOQ 1,000` 清零并更新为 `MOQ 500 Pcs Per Style`；关闭动态站内链接并移除 3 条指向 `/top-sportswear-manufacturers-china/` 的自动 Sitelink；新增 `Product Showcase`（`/product-showcase/`，`ENABLED / ELIGIBLE`）；Campaign `final_url_suffix` 已设为 `utm_source=google&utm_medium=cpc&utm_campaign=leads_search_1`。
- **观察节点**：约 **14 天后（`2026-12-18` 起）**只读复查桌面/移动花费占比、平均 CPC、可见搜索词纯度及 `generate_lead` / UTM 进站信号，再决定是否调出价或扩词。
