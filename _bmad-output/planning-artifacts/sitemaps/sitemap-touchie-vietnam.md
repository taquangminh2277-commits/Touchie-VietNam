# SITEMAP: Touchie Vietnam Boutique (`touchie.vn`)

> **Thương hiệu:** Touchie Vietnam – Boutique Nến Thơm Nghệ Thuật  
> **Tên miền chính thức:** [https://touchie.vn](https://touchie.vn)  
> **Nền tảng công nghệ:** WordPress 6.x + WooCommerce + Elementor Pro Builder  
> **Thời gian khởi tạo:** 21/10/2026  
> **Phiên bản:** v1.0.0 (Production Architecture)

---

## 1. Cấu Trúc Cây Thư Mục Tổng Thể (Tree View)

```text
touchie.vn/
│
├── / (Trang Chủ - Home Page / Landing Page)
│
├── /cua-hang/ (Trang Cửa Hàng - Shop Page)
│   ├── /danh-muc/nen-hu-don/ (Nến Hũ Đơn 100gr Signature)
│   ├── /danh-muc/set-qua-tang/ (Set Quà Tặng Cao Cấp)
│   ├── /danh-muc/combo-tiet-kiem/ (Combo 2 Hũ Tự Chọn)
│   ├── /danh-muc/phu-kien-nen/ (Phụ Kiện Nến: Diêm dài, Chuông dập, Kéo cắt bấc)
│   │
│   └── /san-pham/ (Trang Chi Tiết Sản Phẩm - Single Product)
│       ├── /san-pham/warm-orange/ (Nến Thơm Warm Orange - Cam Chín & Gỗ Thông)
│       ├── /san-pham/creamy-butter/ (Nến Thơm Creamy Butter - Bơ Ngọt & Vani)
│       ├── /san-pham/orchid-veil/ (Nến Thơm Orchid Veil - Lan Tím & Đàn Hương)
│       └── /san-pham/giftset-trio/ (Hộp Quà Tặng 3 Mùi Signature 499k)
│
├── /ve-touchie/ (Câu Chuyện Thương Hiệu - About Us / Our Story)
│
├── /quay-chon-huong/ (Trải Nghiệm Tương Tác - Interactive Mood Matcher)
│
├── /cam-nang/ (Cẩm Nang & Phong Cách Sống - Journal / Blog)
│   ├── /cam-nang/huong-dan-cham-soc-nen-dung-cach/
│   ├── /cam-nang/lieu-phap-mui-huong-giam-cang-thang/
│   └── /cam-nang/goi-y-chon-nen-thom-lam-qua-tang/
│
├── /qua-tang-doanh-nghiep/ (Dịch Vụ B2B & Quà Tặng Sự Kiện - Corporate Gifting)
│
├── /lien-he/ (Liên Hệ & Hỗ Trợ - Contact Us)
│
├── 🛒 HỆ THỐNG MUA HÀNG (WooCommerce Funnel)
│   ├── /gio-hang/ (Giỏ Hàng - Cart)
│   ├── /thanh-toan/ (Thanh Toán Nhanh 30s - Express Checkout with VietQR & COD)
│   ├── /hoan-tat-don-hang/ (Trang Cảm Ơn & Mã QR - Order Received)
│   ├── /tai-khoan/ (Quản Lý Tài Khoản Khách Hàng - My Account)
│   └── /tra-cuu-don-hang/ (Tra Cứu Tiến Trình Vận Chuyển - Order Tracking)
│
└── 📄 CHÍNH SÁCH & PHÁP LÝ (Footer Policies)
    ├── /chinh-sach-giao-hang/ (Chính Sách Vận Chuyển & Hỏa Tốc)
    ├── /chinh-sach-doi-tra/ (Chính Sách Đổi Trả 100% Khi Vỡ Hũ)
    ├── /chinh-sach-bao-mat/ (Chính Sách Bảo Mật Thông Tin)
    └── /dieu-khoan-dich-vu/ (Điều Khoản Sử Dụng Website)
```

---

## 2. Chi Tiết Từng Trang Trong Sitemap

### 2.1. Trang Chủ (Home Page)
* **URL:** `https://touchie.vn/`
* **Mục đích:** Tạo ấn tượng thị giác đẳng cấp boutique, truyền tải triết lý "Chạm vào sự ấm áp", giới thiệu 3 mùi hương chủ lực và kích thích mua combo set quà.
* **Các thành phần chính (Sections):**
  1. **Header Sticky:** Logo Touchie Vietnam, Menu điều hướng, Icon Giỏ hàng (Cart Floating), Nút CTA "Mua Ngay".
  2. **Hero Banner:** Tiêu đề "Chạm vào bình yên sau một ngày dài", hình ảnh bộ 3 hũ nến hổ phách trên bàn gỗ mộc, CTA kép (*Khám phá mùi hương / Đặt set quà 499k*).
  3. **Brand Trust (4 Trụ Cột):** 100% Sáp cọ & Đậu nành • Khói sạch an toàn • Thời gian cháy 15h • Lát cam sấy mộc tự nhiên.
  4. **The Signature Trio (Khu vực 3 mùi hương):** Tab chuyển đổi mượt mà giữa *Warm Orange*, *Creamy Butter*, *Orchid Veil* (hiển thị tầng hương, biểu đồ cảm xúc, giá bán).
  5. **Interactive Mood Matcher:** Bảng trắc nghiệm 1-click "Hôm nay tâm trạng bạn thế nào?" để gợi ý mùi hương tương ứng.
  6. **The Giftbox Unboxing:** Trình diễn hộp quà tặng cứng cáp, thiệp viết tay vintage, diêm gỗ dài.
  7. **Đánh Giá & Feedback:** Lời nhận xét từ khách hàng thực tế (hình ảnh góc phòng decor, ánh nến lung linh).
  8. **Footer:** Thông tin xưởng/showroom, hotline, chính sách, kết nối mạng xã hội (Instagram, Facebook, Zalo).
* **CTA Chính:** "Khám phá ngay" / "Thêm vào giỏ hàng" / "Đặt set 3 hũ 499k".

---

### 2.2. Trang Cửa Hàng & Bộ Sưu Tập (Shop / Collections)
* **URL:** `https://touchie.vn/cua-hang/`
* **Mục đích:** Hiển thị danh mục toàn bộ sản phẩm với bộ lọc thông minh, giúp khách hàng tìm kiếm và mua hàng nhanh nhất.
* **Bộ lọc thông minh (Filters):**
  * Lọc theo dòng: *Nến hũ lẻ 100gr | Set quà tặng | Phụ kiện nến*
  * Lọc theo nốt hương: *Hương gỗ ấm | Hương ngọt béo | Hương hoa thanh khiết*
  * Lọc theo giá: *Dưới 200k | 200k - 500k | Trên 500k*
* **Thành phần:**
  * Lưới sản phẩm (Product Grid 3-4 cột chuẩn Responsive).
  * Nút "Xem nhanh" (Quick View) & "Mua ngay" (Quick Add to Cart).
  * Huy hiệu nổi bật: *Best Seller*, *Mới*, *Tiết kiệm 20%*.

---

### 2.3. Trang Chi Tiết Sản Phẩm (Single Product Page)
* **URL Mẫu:** 
  * `https://touchie.vn/san-pham/warm-orange/`
  * `https://touchie.vn/san-pham/creamy-butter/`
  * `https://touchie.vn/san-pham/orchid-veil/`
  * `https://touchie.vn/san-pham/giftset-trio/`
* **Mục đích:** Cung cấp đầy đủ thông tin cảm quan về mùi hương, hình ảnh sắc nét, thuyết phục khách hàng chốt đơn.
* **Các thành phần chi tiết:**
  1. **Thư viện ảnh:** Ảnh chụp cận cảnh sáp nến, lát cam sấy mộc, nắp nhôm đen, ảnh khi thắp sáng trong phòng tối.
  2. **Bảng phân tầng mùi hương (Fragrance Pyramid):**
     * *Top Notes (Hương đầu):* Cảm nhận trong 10 phút đầu.
     * *Heart Notes (Hương giữa):* Tỏa hương chủ đạo khi sáp tan chảy.
     * *Base Notes (Hương cuối):* Đọng lại ấm áp trong không gian.
  3. **Thông số kỹ thuật:** Trọng lượng sáp (100gr), loại sáp (Sáp cọ + Sáp đậu nành), bấc (Sợi cotton/gỗ mộc), thời gian cháy (~15 giờ), diện tích phòng đề xuất (15-25m²).
  4. **Nút Mua Hàng:** Chọn số lượng, nút "Thêm vào giỏ" & nút "Mua ngay bằng VietQR".
  5. **Cam kết chất lượng:** Icon đổi trả 100% nếu nứt vỡ hũ, kiểm tra hàng trước khi thanh toán.
  6. **Sản phẩm gợi ý (Cross-sell):** Diêm dài vintage, combo mua kèm giảm giá.

---

### 2.4. Trang Câu Chuyện Thương Hiệu (About Touchie Vietnam)
* **URL:** `https://touchie.vn/ve-touchie/`
* **Mục đích:** Xây dựng chiều sâu thương hiệu, tạo niềm tin về nguồn gốc sáp thực vật sạch và tình yêu thủ công.
* **Nội dung chính:**
  * **Hành trình ra đời:** Vì sao Touchie Vietnam chọn nến thực vật và tinh dầu tự nhiên?
  * **Triết lý "Touch of Warmth":** Ngọn nến không chỉ để thơm, mà là điểm chạm cảm xúc sưởi ấm tâm hồn sau những giờ làm việc căng thẳng.
  * **Cam kết xanh:** Không Paraffin (dầu mỏ), không chì trong bấc nến, bao bì tái chế bảo vệ môi trường.

---

### 2.5. Trang Quà Tặng Doanh Nghiệp & Sự Kiện (B2B & Corporate Gifting)
* **URL:** `https://touchie.vn/qua-tang-doanh-nghiep/`
* **Mục đích:** Thu hút và chốt đơn khách hàng doanh nghiệp đặt quà tặng số lượng lớn (hội nghị, tri ân nhân viên, tiệc cưới, đối tác).
* **Nội dung chính:**
  * Các gói giải pháp quà tặng B2B (In khắc logo công ty lên hũ nến/hộp quà, thiệp riêng).
  * Bảng chính sách chiết khấu theo số lượng (Từ 20 - 50 - 100+ set).
  * Hình ảnh các dự án quà tặng thực tế đã thực hiện.
  * Form đăng ký nhận mẫu thử & Báo giá nhanh trong 2 giờ.

---

### 2.6. Trang Cẩm Nang & Phong Cách Sống (Journal / Blog)
* **URL:** `https://touchie.vn/cam-nang/`
* **Mục đích:** Thu hút khách hàng tự nhiên từ Google (SEO), chia sẻ kiến thức sử dụng nến an toàn và xây dựng phong cách sống thư giãn.
* **Các bài viết trụ cột (Pillar Articles):**
  * *Hướng dẫn cách đốt nến lần đầu tiên không bị lõm mặt (Tunneling).*
  * *So sánh sáp đậu nành thực vật và sáp Paraffin công nghiệp.*
  * *Top 3 mùi hương giúp cải thiện giấc ngủ và giảm căng thẳng hiệu quả.*
  * *Cách tái sử dụng hũ thủy tinh hổ phách sau khi dùng hết nến.*

---

### 2.7. Trang Liên Hệ & Hỗ Trợ (Contact Us)
* **URL:** `https://touchie.vn/lien-he/`
* **Mục đích:** Tạo kênh liên lạc trực tiếp, giải đáp thắc mắc và hỗ trợ khách hàng nhanh nhất.
* **Nội dung:**
  * Bản đồ vị trí xưởng sản xuất / văn phòng đại diện.
  * Hotline hỗ trợ khẩn cấp & Zalo tư vấn 24/7.
  * Biểu mẫu liên hệ gửi tin nhắn trực tiếp vào Email quản trị.
  * Thời gian phản hồi cam kết (dưới 15 phút).

---

### 2.8. Hệ Thống Thanh Toán & Đơn Hàng (WooCommerce E-Commerce Flow)
* **Giỏ hàng (`/gio-hang/`):** Xem lại sản phẩm đã chọn, mã giảm giá, tính phí vận chuyển tạm tính.
* **Thanh toán nhanh 30 giây (`/thanh-toan/`):** Form điền địa chỉ tối giản 1 bước, lựa chọn thanh toán:
  * **VietQR Tự Động:** Quét mã QR hiển thị sẵn số tiền và nội dung đơn hàng, xác nhận tức thì.
  * **COD:** Thanh toán tiền mặt khi nhận hàng.
* **Xác nhận đơn hàng (`/hoan-tat-don-hang/`):** Hiển thị mã đơn hàng, thông tin giao hàng dự kiến và nút liên hệ Zalo hỗ trợ.
* **Tra cứu đơn hàng (`/tra-cuu-don-hang/`):** Khách hàng chỉ cần nhập Số điện thoại hoặc Mã đơn để biết hàng đang ở đâu.

---

### 2.9. Các Trang Chính Sách Chân Trang (Footer Policies)
* **Chính sách giao hàng (`/chinh-sach-giao-hang/`):** Giao hàng toàn quốc 2-3 ngày, hỗ trợ hỏa tốc 2H nội thành Hà Nội/TP.HCM.
* **Chính sách đổi trả & bảo hành (`/chinh-sach-doi-tra/`):** Cam kết 1 đổi 1 ngay lập tức nếu hũ nến bị nứt vỡ do vận chuyển hoặc không đúng mùi đã đặt.
* **Chính sách bảo mật (`/chinh-sach-bao-mat/`):** Bảo đảm an toàn tuyệt đối thông tin cá nhân và số điện thoại của khách hàng.

---

## 3. Lộ Trình Triển Khai Sitemap Lên Website (Action Plan)

1. **Giai đoạn 1 (Core Launch):** Tạo khung Trang Chủ + Cửa Hàng + 4 Sản Phẩm Chủ Lực + Thanh Toán VietQR.
2. **Giai đoạn 2 (Brand & Experience):** Hoàn thiện trang Về Touchie + Trang Quà Tặng Doanh Nghiệp + Bộ lọc cảm xúc Mood Matcher.
3. **Giai đoạn 3 (Organic Traffic & Retention):** Xuất bản 5 bài viết Cẩm nang chuẩn SEO + Hệ thống Email chăm sóc khách hàng tự động.
