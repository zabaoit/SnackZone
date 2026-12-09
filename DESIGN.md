# DESIGN.md — SnackZone (website bán đồ ăn vặt)

> Nguồn giá trị giao diện duy nhất. Đọc hết trước khi sửa giao diện.
> Dùng giá trị theo vai trò/token. Thiếu vai trò nào thì thêm vào đây và vào `public/css/app.css` cùng lúc.

Updated: 2026-12-08

## Direction

- **Concept:** quầy tạp hoá đồ ăn vặt: túi giấy kraft, tem giá treo bằng dây, nhãn cân ghi gram và vị, mực dấu đỏ ớt.
- **Qualities:** ấm áp, rõ ràng như nhãn hàng, mua nhanh.
- **Avoid:** gradient tím/xanh SaaS, kính mờ (glassmorphism), màu kẹo trẻ con, thẻ nổi bóng đổ dày.
- **Motion:** nhẹ và có trọng lượng như giấy: nhấn thì lún, nhả thì bật nhẹ (spring ~1%). Tem giá đung đưa quanh lỗ xỏ dây khi rê chuột. Món vừa thêm "rơi" vào túi giỏ hàng; số trên túi lăn sang giá trị mới.
- **Signature details:** (1) tem giá kraft có lỗ xỏ dây, số giá viết bằng font mono như máy in nhãn; (2) nhãn sản phẩm vẽ bằng chữ khi chưa có ảnh (màu theo nhóm món), kèm tem cân gram. Hiệu ứng pool: không dùng.

## Code tokens

| Platform | File | Naming |
| --- | --- | --- |
| Web (Blade + Bootstrap 5.3 + jQuery) | `public/css/app.css` (`:root` và `[data-bs-theme="dark"]`) | `--c-*`, `--s-*`, `--r-*`, `--t-*`, `--m-*` |
| Motion baseline | `public/css/interaction-kit.css`, `public/js/interaction-kit.js` | `--ui-*` map sang `--m-*`, `--c-focus` |

Bootstrap đọc token qua `--bs-*` được gán lại trong `app.css`, nên component Bootstrap tự theo theme.
Đơn vị: CSS px.

## Fonts

| Role | Family | Fallback | Weights | Loading | Notes |
| --- | --- | --- | --- | --- | --- |
| Display / wordmark | Bricolage Grotesque | Be Vietnam Pro, sans-serif | 700, 800 | Google Fonts, `display=swap` | Có subset tiếng Việt; nét đậm kiểu chữ in bao bì |
| UI / text | Be Vietnam Pro | system-ui, sans-serif | 400, 500, 600, 700 | Google Fonts | Thiết kế cho dấu tiếng Việt, đọc tốt ở 14–16px |
| Số giá, mã, gram | JetBrains Mono | ui-monospace, monospace | 500, 700 | Google Fonts | Chỉ cho giá, SKU, mã đơn, khối lượng: chất liệu "máy in nhãn" |

Không dùng font khác. Số so sánh dùng `tabular-nums`.

## Type scale

| Role | Token | Size | Line height | Weight | Tracking | Usage |
| --- | --- | --- | --- | --- | --- | --- |
| display | `--t-display` | clamp(36px, 5.2vw, 64px) | 1.02 | 800 | -0.03em | Tiêu đề trang chủ, 1 lần/trang |
| h1 | `--t-h1` | clamp(28px, 3vw, 36px) | 1.1 | 700 | -0.02em | Tiêu đề trang |
| h2 | `--t-h2` | 24px | 1.2 | 700 | -0.01em | Tiêu đề khu vực |
| h3 | `--t-h3` | 18px | 1.3 | 600 | 0 | Tiêu đề khối, tên sản phẩm lớn |
| body | `--t-body` | 16px | 1.55 | 400 | 0 | Nội dung |
| small | `--t-small` | 14px | 1.45 | 400 | 0 | Thông tin phụ, bảng admin |
| label | `--t-label` | 14px | 1.2 | 600 | 0 | Nút, nhãn trường |
| caption | `--t-caption` | 12px | 1.4 | 500 | 0 | Meta, chú thích |
| price | `--t-price` | 16px / 22px (lớn) | 1 | 700 mono | -0.02em | Tem giá |

## Color

| Role | Token | Light | Dark | Usage |
| --- | --- | --- | --- | --- |
| canvas | `--c-canvas` | #FAF6EF | #16120E | Nền trang |
| surface | `--c-surface` | #FFFFFF | #201A15 | Thẻ, panel |
| sunken | `--c-sunken` | #F3ECE1 | #1A1511 | Vùng lõm, ô nhập trên nền |
| kraft | `--c-kraft` | #EADCC3 | #3A2E22 | Tem giá, chip vị |
| kraft-ink | `--c-kraft-ink` | #4A3826 | #F0E0C4 | Chữ trên kraft |
| text | `--c-text` | #24190F | #F5EEE4 | Chữ chính |
| text-muted | `--c-muted` | #6B5A49 | #BCAC97 | Chữ phụ |
| border | `--c-border` | #E6DACA | #3A3027 | Đường kẻ mảnh |
| border-control | `--c-border-strong` | #9C8669 | #85735F | Viền ô nhập, checkbox (≥3:1) |
| action | `--c-action` | #B3301B | #FF7D5E | Nút chính, link |
| action-hover | `--c-action-hover` | #962611 | #FF9478 | Hover nút chính |
| on-action | `--c-on-action` | #FFFFFF | #1B0D08 | Chữ trên nút chính |
| turmeric | `--c-turmeric` | #E9A61F | #F2B53A | Nhãn "Mới", sao đánh giá |
| success | `--c-success` | #2B6A3B | #84D49A | Thành công (luôn kèm icon) |
| danger | `--c-danger` | #A3231A | #FF8A80 | Lỗi (luôn kèm icon + chữ) |
| warning | `--c-warning` | #7A4E00 on #FCEBC5 | #F6C96B on #3A2C12 | Sắp hết hàng |
| focus | `--c-focus` | #1F5FBF | #8AB4FF | Vòng focus |

Tông nhãn sản phẩm (chỉ nền minh hoạ, không mang nghĩa trạng thái): `--tone-savory` #EBC6B2 / #4A2A20, `--tone-sweet` #F3DCA6 / #4A3A1A, `--tone-nut` #DFCBAA / #3F3222, `--tone-fruit` #D3DFB4 / #2F3A1E, `--tone-plain` = kraft.

Measured contrast pairs (WCAG 2.x, tính theo công thức độ sáng tương đối):

| Pair | Theme | Ratio | Requirement |
| --- | --- | --- | --- |
| text / canvas | light | 15.97 | 4.5 |
| muted / canvas | light | 6.12 | 4.5 |
| muted / sunken | light | 5.62 | 4.5 |
| on-action / action | light | 6.26 | 4.5 |
| action / canvas (link) | light | 5.81 | 4.5 |
| kraft-ink / kraft | light | 8.24 | 4.5 |
| text / turmeric | light | 8.14 | 4.5 |
| border-strong / surface | light | 3.48 | 3 |
| focus / canvas | light | 5.65 | 3 |
| text / canvas | dark | 16.18 | 4.5 |
| muted / surface | dark | 7.78 | 4.5 |
| on-action / action | dark | 7.54 | 4.5 |
| action / canvas | dark | 7.41 | 4.5 |
| border-strong / surface | dark | 3.78 | 3 |
| focus / canvas | dark | 8.92 | 3 |

Trạng thái không bao giờ chỉ dựa vào màu: luôn có chữ hoặc icon.

## Spacing

Scale: 4, 8, 12, 16, 24, 32, 48, 64, 96 → `--s-1` … `--s-9`.

- Trong nhóm (nhãn/ô, icon/chữ): 4–8
- Giữa các mục cùng loại: 12–16 (lưới sản phẩm: 16 mobile, 24 desktop)
- Giữa các khu vực: 48 mobile / 64–96 desktop
- Padding thẻ: 16; panel: 24
- Lề màn hình: 16 mobile, 24 tablet, container 1240 desktop

## Radii

| Role | Token | Value | Usage |
| --- | --- | --- | --- |
| control | `--r-control` | 10px | Nút, ô nhập |
| container | `--r-container` | 16px | Thẻ, panel |
| overlay | `--r-overlay` | 20px | Modal, offcanvas, dropdown |
| tag | `--r-tag` | 6px | Tem giá, chip nhỏ |
| pill | `--r-pill` | 999px | Badge đếm, avatar |

Bán kính trong = bán kính ngoài − inset.

## Borders and depth

- Hairline 1px `--c-border`. Viền dày chỉ cho trạng thái chọn/focus/lỗi.
- Phẳng mặc định. Bóng chỉ cho lớp nổi: `--shadow-pop` (dropdown, toast), `--shadow-modal`.
- Thẻ sản phẩm không nổi lên khi hover; thay vào đó tem giá đung đưa và ảnh/nhãn phóng 1.03.

## Icons

- Bootstrap Icons 1.11 (một bộ duy nhất). 16 trong chữ, 18–20 trong nút, 22 trên header.
- Icon đứng cạnh chữ, không đặt trong ô màu trang trí.

## Components

### Button

| Size | Height | Padding X | Type | Icon | Radius |
| --- | --- | --- | --- | --- | --- |
| sm | 34 | 12 | label 13 | 16 | control |
| md | 44 | 18 | label | 18 | control |
| lg | 52 | 24 | label 16 | 20 | control |

Variants: primary (action), secondary (viền border-strong trên surface), ghost, danger. Mỗi vùng tác vụ một nút primary.
States: default, hover, pressed (interaction kit), focus-visible, pending (spinner trong nút, giữ độ rộng), disabled.

### Input

Cao 44, padding 12, nhãn phía trên (label), lỗi chữ + icon phía dưới, viền `--c-border-strong`.

### Tem giá (`.tag-price`)

Nền kraft, lỗ tròn bên trái (mask), số mono 700. Biến thể `--lg` trên trang chi tiết.

### Thẻ sản phẩm (`.p-card`)

Ảnh/nhãn 4:3 → danh mục (caption) → tên (h3, 2 dòng) → thông số (gram, độ cay) → đánh giá → hàng đáy: tem giá + nút thêm.

### Độ cay (`.spice`)

5 nấc chấm ớt + chữ ("Cay vừa"); không chỉ dựa vào màu.

Touch target ≥ 44×44 trên mobile.

## Layout

- Breakpoints Bootstrap: 576, 768, 992, 1200, 1400.
- Container tối đa 1240. Độ dài dòng đọc 60–75 ký tự.
- Lưới sản phẩm: 2 cột < 768, 3 cột ≥ 992 (có bộ lọc bên), 4 cột ở trang chủ ≥ 1200.

## Motion

| Role | Token | Value |
| --- | --- | --- |
| press | `--ui-press-down` / `--ui-release` | 80ms / 520ms spring-pop |
| micro | `--m-micro` | 120ms |
| small | `--m-small` | 180ms |
| medium | `--m-medium` | 260ms |
| large | `--m-large` | 420ms |
| standard | `--ease-standard` | cubic-bezier(0.2, 0, 0, 1) |
| enter | `--ease-enter` | cubic-bezier(0, 0, 0, 1) |
| exit | `--ease-exit` | cubic-bezier(0.3, 0, 1, 1) |

Ra nhanh hơn vào. Reduced motion: bỏ di chuyển/xoay, giữ đổi màu và phản hồi.

## Voice and copy

- Xưng "bạn", câu ngắn, nút gọi đúng hành động ("Thêm vào giỏ", "Đặt hàng").
- Tiền: `39.000đ`; khối lượng: `100g`; ngày: `08/12/2026`.
- Tránh: khẩu hiệu chung chung, mô tả lại tiêu đề, cam kết chưa kiểm chứng (ví dụ "giao trong 2 giờ").

## Prohibited in this project

- slop:ai-palette, slop:lazy-cool (glass/neon), slop:gradient-text, slop:icon-tile, slop:identical-card-grid ở trang chủ (mỗi khu vực một cấu trúc khác), slop:eyebrow, slop:pulsing-dot, slop:scroll-reveal-everywhere.
- Mono chỉ cho giá/mã/gram (chất liệu nhãn in), không dùng cho tiêu đề.

## Discrepancies and exceptions

| Rule | Scope | Reason | Source |
| --- | --- | --- | --- |
| Bootstrap CDN thay vì gói npm | Toàn site | Môn học yêu cầu Bootstrap + jQuery; không thêm dependency khi chưa hỏi | Ghi chú dự án |
