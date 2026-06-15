# Hướng dẫn cài đặt Upscayl Theme cho WordPress

## Yêu cầu
- WordPress 6.0+
- PHP 8.0+
- Plugin **Flatsome** (để dùng UX Builder) — mua tại ThemeForest

---

## Bước 1: Nén theme thành file ZIP

1. Chọn toàn bộ folder `upscayl-theme/`
2. Nén thành `upscayl-theme.zip`

---

## Bước 2: Cài theme vào WordPress

1. Vào **WordPress Admin → Appearance → Themes**
2. Nhấn **Add New → Upload Theme**
3. Chọn file `upscayl-theme.zip` → **Install Now**
4. Nhấn **Activate**

---

## Bước 3: Cài plugin Flatsome (UX Builder)

> Nếu không có Flatsome, theme vẫn hoạt động nhưng không có UX Builder.

1. Mua Flatsome tại ThemeForest (themeforest.net/item/flatsome)
2. Vào **Plugins → Add New → Upload Plugin**
3. Cài và activate Flatsome Core plugin đi kèm

---

## Bước 4: Thiết lập trang chủ

1. Vào **Pages → Add New** → đặt tên "Trang chủ"
2. Vào **Settings → Reading** → chọn "A static page" → chọn "Trang chủ"
3. Theme tự động dùng `front-page.php` cho trang chủ

---

## Bước 5: Chỉnh sửa với UX Builder

1. Mở trang chủ → nhấn **Edit with UX Builder** (nút màu xanh trên thanh admin)
2. Kéo thả các block: **Row, Column, Heading, Text, Button, Icon Box...**
3. Dùng shortcode trong Text block:
   ```
   [upscayl_btn text="Tải về" url="#download" style="primary" size="lg"]
   [upscayl_badge text="Miễn phí" icon="sparkles"]
   [upscayl_feature icon="download" title="Miễn phí" text="Không subscription..."]
   [upscayl_stat value="10M+" label="Lượt tải"]
   [upscayl_testimonial name="@user" role="Designer" text="Tuyệt vời!"]
   [upscayl_press names="Digital Trends,Make Use Of,Y Combinator"]
   ```

---

## Bước 6: Tùy chỉnh màu sắc & nội dung

1. Vào **Appearance → Customize**
2. Mở panel **"Cài đặt Upscayl"**:
   - **Hero Section**: chỉnh tiêu đề, mô tả, nút bấm, số liệu thống kê
   - **Màu sắc thương hiệu**: thay màu tím primary
   - **CTA Section**: chỉnh nội dung phần kêu gọi hành động

---

## Bước 7: Thiết lập menus

1. Vào **Appearance → Menus**
2. Tạo menu **"Menu chính"** → gán vào location **"Menu chính"**
3. Tạo menu **"Footer - Sản phẩm"**, **"Footer - Công ty"**, **"Footer - Hỗ trợ"**

---

## Shortcodes đầy đủ

| Shortcode | Tham số | Mô tả |
|-----------|---------|-------|
| `[upscayl_btn]` | text, url, style (primary/secondary/ghost), size (sm/lg), icon, target | Nút bấm |
| `[upscayl_badge]` | text, icon, style | Badge/tag nhỏ |
| `[upscayl_stat]` | value, label | Số liệu thống kê hero |
| `[upscayl_feature]` | icon, title, text | Card tính năng |
| `[upscayl_testimonial]` | name, role, stars, text, avatar | Card đánh giá |
| `[upscayl_press]` | names (ngăn cách bằng dấu phẩy) | Logos báo chí |

---

## Cấu trúc file theme

```
upscayl-theme/
├── style.css              ← Thông tin theme + toàn bộ CSS
├── functions.php          ← Setup, scripts, shortcodes, Customizer
├── header.php             ← Header + navigation
├── footer.php             ← Footer
├── front-page.php         ← Template trang chủ
├── index.php              ← Template blog/archive
├── assets/
│   ├── css/
│   │   └── editor-style.css
│   ├── js/
│   │   └── main.js        ← Mobile menu, scroll reveal, tabs
│   └── images/
│       ├── demo-before.jpg ← Ảnh demo "Trước"
│       └── demo-after.jpg  ← Ảnh demo "Sau"
└── HUONG-DAN-CAI-DAT.md
```

---

## Lưu ý

- Thêm ảnh demo vào `assets/images/demo-before.jpg` và `demo-after.jpg` để hiển thị phần so sánh
- Thay `screenshot.php` bằng ảnh `screenshot.png` (1200×900px) để thumbnail trong WP Admin
- Theme tương thích WooCommerce nếu bạn muốn thêm trang Pricing
