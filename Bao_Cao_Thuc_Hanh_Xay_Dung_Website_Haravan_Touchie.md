# BÁO CÁO THỰC HÀNH CHUYÊN ĐỀ
## ĐỀ TÀI: QUY TRÌNH TỪNG BƯỚC XÂY DỰNG VÀ VẬN HÀNH WEBSITE THƯƠNG MẠI ĐIỆN TỬ NẾN THƠM THỦ CÔNG TOUCHIE VIETNAM TRÊN NỀN TẢNG HARAVAN

* **Tên dự án:** Cửa hàng Nến thơm & Quà tặng Touchie Vietnam
* **Nền tảng triển khai:** Haravan SaaS E-Commerce Platform
* **Tên miền cửa hàng thực nghiệm:** [https://touchie-vietnam.myharavan.com](https://touchie-vietnam.myharavan.com)
* **Hệ sinh thái sản phẩm:** Nến thơm thực vật (Sáp cọ & sáp đậu nành 100gr), Set quà tặng The Trio Giftset, Combo tiết kiệm và Phụ kiện nến.

---

## MỤC LỤC BÁO CÁO THỰC HÀNH

1. **LỜI MỞ ĐẦU & TỔNG QUAN DỰ ÁN THỰC THI TRÊN HARAVAN**
2. **BƯỚC 1: KHỞI TẠO CỬA HÀNG VÀ CẤU HÌNH THÔNG TIN CHUNG (GENERAL SETTINGS)**
3. **BƯỚC 2: THIẾT LẬP HỆ THỐNG NHÓM SẢN PHẨM / DANH MỤC (COLLECTIONS)**
4. **BƯỚC 3: QUẢN TRỊ DỮ LIỆU SẢN PHẨM & TỒN KHO THỰC TẾ (PRODUCTS & INVENTORY)**
5. **BƯỚC 4: THIẾT LẬP CÂY MENU ĐIỀU HƯỚNG CHÍNH VÀ CHÂN TRANG (NAVIGATION MENUS)**
6. **BƯỚC 5: TÙY BIẾN GIAO DIỆN THEME & HIỆU CHỈNH MÃ NGUỒN LIQUID (THEME CUSTOMIZATION)**
7. **BƯỚC 6: CẤU HÌNH BIỂU PHÍ VẬN CHUYỂN VÀ CHÍNH SÁCH FREESHIP (SHIPPING RATES)**
8. **BƯỚC 7: TÍCH HỢP PHƯƠNG THỨC THANH TOÁN (COD & VIETQR NGÂN HÀNG ACB)**
9. **BƯỚC 8: TRẢI NGHIỆM ĐẶT HÀNG THỰC TẾ TRÊN GIAO DIỆN WEBSITE (FRONTEND CHECKOUT)**
10. **BƯỚC 9: TIẾP NHẬN & XỬ LÝ ĐƠN HÀNG THỰC TẾ TRONG HARAVAN ADMIN (ORDER PROCESSING)**
11. **TỔNG KẾT VÀ BÀI HỌC KINH NGHIỆM VẬN HÀNH THƯƠNG MẠI ĐIỆN TỬ SAAS**

---

## 1. LỜI MỞ ĐẦU & TỔNG QUAN DỰ ÁN THỰC THI TRÊN HARAVAN

Trong khuôn khổ học phần Thương mại Điện tử và Thực hành Xây dựng Website Bán hàng, dự án **Touchie Vietnam** được lựa chọn triển khai thực tế trên nền tảng **Haravan** – giải pháp công nghệ SaaS (Software-as-a-Service) hàng đầu tại Việt Nam.

Mục tiêu của bài báo cáo này là ghi lại một cách trung thực, chi tiết và có hệ thống toàn bộ quy trình các bước thao tác bên trong trang quản trị Haravan Admin (`touchie-vietnam.myharavan.com/admin`), chứng minh khả năng làm chủ công cụ quản trị, cấu hình sản phẩm, xây dựng giao diện bán hàng chuyên nghiệp và tích hợp thanh toán số phục vụ hoạt động kinh doanh thực tế.

---

## 2. BƯỚC 1: KHỞI TẠO CỬA HÀNG VÀ CẤU HÌNH THÔNG TIN CHUNG (GENERAL SETTINGS)

### 2.1. Mục tiêu và Ý nghĩa nghiệp vụ
Thiết lập danh tính pháp lý và thông tin liên hệ của cửa hàng trên môi trường Internet. Đây là bước đầu tiên để hệ thống Haravan tự động gán tên thương hiệu, địa chỉ kho hàng và đơn vị tiền tệ chuẩn xác vào mọi hóa đơn, email xác nhận đơn và dữ liệu có cấu trúc SEO.

### 2.2. Các thao tác kỹ thuật thực hiện trong Haravan Admin
1. Đăng nhập vào trang quản trị: `https://touchie-vietnam.myharavan.com/admin`.
2. Truy cập vào mục **Cấu hình** (biểu tượng bánh răng ở góc dưới bên trái) ➔ chọn **Cấu hình chung**.
3. Điền các trường thông tin tiêu chuẩn:
   * **Tên cửa hàng:** `Touchie Vietnam`
   * **Khẩu hiệu:** `Nến thơm và quà tặng`
   * **Email nhận thông báo đơn hàng:** `touchie.vn@gmail.com`
   * **Số điện thoại Hotline:** `+84 38 531 5581`
   * **Địa chỉ kho xuất hàng:** Khu đô thị Vạn Phúc, Quốc lộ 13, Hiệp Bình Phước, TP. Thủ Đức, TP. Hồ Chí Minh.
   * **Đơn vị tiền tệ:** `Đồng Việt Nam (₫) - VND` với định dạng hiển thị chuẩn không có số thập phân.
   * **Múi giờ:** `GMT+07:00 Bangkok, Hanoi, Jakarta`.
4. Bấm nút **Lưu** ở góc trên bên phải để áp dụng toàn bộ cấu hình.

![Hình 1.1: Giao diện Cấu hình chung cửa hàng Touchie Vietnam trên Haravan Admin](docs/haravan-images/hrv_fig1_general_settings.png)
*Hình 1.1: Giao diện Cấu hình chung (General Settings) trên Haravan Admin — thiết lập tên Touchie Vietnam, email và đơn vị tiền tệ VNĐ.*

---

## 3. BƯỚC 2: THIẾT LẬP HỆ THỐNG NHÓM SẢN PHẨM / DANH MỤC (COLLECTIONS)

### 3.1. Mục tiêu và Ý nghĩa nghiệp vụ
Xây dựng cấu trúc danh mục sản phẩm (Product Taxonomy) giúp phân loại hàng hóa khoa học, hỗ trợ khách hàng dễ dàng tìm kiếm sản phẩm theo nhu cầu (mua nến lẻ dùng hàng ngày, mua combo tiết kiệm hoặc mua hộp quà biếu tặng), đồng thời phục vụ cho việc tạo bộ lọc sản phẩm trên giao diện.

### 3.2. Các thao tác kỹ thuật thực hiện trong Haravan Admin
1. Tại thanh menu bên trái, bấm chọn **Sản phẩm** ➔ chọn mục **Nhóm sản phẩm**.
2. Bấm nút màu xanh **"Tạo nhóm sản phẩm"** ở góc trên bên phải.
3. Lần lượt tạo 4 nhóm sản phẩm chiến lược của Touchie Vietnam:
   * **Nhóm 1 — Nến Hũ Đơn (100gr):** Chứa các hũ nến lẻ (*Warm Orange, Creamy Butter, Orchid Veil*).
   * **Nhóm 2 — Set Quà Tặng (The Trio Giftset):** Chứa sản phẩm hộp quà cao cấp *The Trio Giftset* (324.000₫) kèm diêm dài và thiệp viết tay.
   * **Nhóm 3 — Combo Tiết Kiệm:** Chứa gói mua 2 hũ tự chọn (216.000₫) giúp kích cầu tăng giá trị đơn hàng trung bình.
   * **Nhóm 4 — Phụ Kiện Chăm Sóc Nến:** Chứa *Bộ chăm sóc nến 3 món (129.000₫)* và *Lọ diêm gỗ dài vintage (39.000₫)*.
4. Tải ảnh bìa đại diện cho từng nhóm và nhập mô tả ngắn gọn chuẩn SEO.
5. Bấm **Lưu** cho từng nhóm sản phẩm.

![Hình 2.1: Bảng danh sách 4 Nhóm sản phẩm hoàn thiện trong Haravan Admin](docs/haravan-images/hrv_fig2_collections.png)
*Hình 2.1: Danh sách 4 Nhóm sản phẩm cốt lõi của Touchie Vietnam đã được tạo thành công trên hệ thống Haravan.*

---

## 4. BƯỚC 3: QUẢN TRỊ DỮ LIỆU SẢN PHẨM & TỒN KHO THỰC TẾ (PRODUCTS & INVENTORY)

### 4.1. Mục tiêu và Ý nghĩa nghiệp vụ
Nhập liệu đầy đủ thông số kỹ thuật, hình ảnh thực tế, cơ chế định giá và quản lý kho hàng cho từng sản phẩm. Đây là "linh hồn" của website thương mại điện tử, ảnh hưởng trực tiếp đến quyết định bấm nút "Thêm vào giỏ hàng" của khách hàng.

### 4.2. Các thao tác kỹ thuật thực hiện trong Haravan Admin
1. Tại menu bên trái, chọn **Sản phẩm** ➔ chọn **Tất cả sản phẩm**.
2. Thực hiện nhập dữ liệu theo chuẩn thương mại điện tử (sử dụng tính năng **Nhập dữ liệu / Import CSV** bằng file chuẩn `haravan_products_import.csv`):
   * **Sản phẩm Warm Orange (100gr):**
     * *Mô tả:* Tầng đầu Cam chín mọng, tầng giữa Quế thanh, tầng cuối Gỗ thông. 100% sáp cọ và sáp đậu nành thiên nhiên.
     * *Giá bán lẻ ưu đãi:* `120.000₫` — *Giá so sánh (giá niêm yết):* `150.000₫` (tạo huy hiệu giảm giá -20%).
     * *Khối lượng:* `250g` (hũ thủy tinh hổ phách và sáp nến).
     * *Mã SKU:* `TC-WO-100`.
     * *Quản lý tồn kho:* Haravan quản lý kho (Số lượng: `100` hũ có sẵn).
3. Tải lên bộ ảnh sản phẩm độ phân giải cao hũ thủy tinh hổ phách.
4. Bấm **Lưu** sản phẩm.

![Hình 3.1: Màn hình biên tập chi tiết sản phẩm Warm Orange](docs/haravan-images/hrv_fig4_product_detail_warm_orange.png)
*Hình 3.1: Giao diện biên tập chi tiết sản phẩm Nến Thơm Warm Orange (Tên, Mô tả 3 tầng hương, Giá bán 120k/150k, Tồn kho 100).*

![Hình 3.2: Bảng danh sách 7 sản phẩm hiển thị đầy đủ trong Admin Haravan](docs/haravan-images/hrv_fig3_products_list.png)
*Hình 3.2: Danh sách toàn bộ 7 sản phẩm và phụ kiện của Touchie Vietnam đã sẵn sàng mở bán trên Haravan.*

---

## 5. BƯỚC 4: THIẾT LẬP CÂY MENU ĐIỀU HƯỚNG CHÍNH VÀ CHÂN TRANG (NAVIGATION MENUS)

### 5.1. Mục tiêu và Ý nghĩa nghiệp vụ
Xây dựng hệ thống liên kết nội bộ (Internal Navigation) giúp người mua dễ dàng chuyển đổi giữa Trang chủ, Danh mục sản phẩm, Câu chuyện thương hiệu và Thông tin liên hệ trong tối đa 3 lần nhấp chuột.

### 5.2. Các thao tác kỹ thuật thực hiện trong Haravan Admin
1. Vào menu **Website** ➔ chọn **Menu**.
2. **Cấu hình Menu chính (Main Menu):**
   * *Trang Chủ:* Liên kết đến `Trang chủ` (`/`).
   * *Sản Phẩm:* Liên kết đến `Danh mục Tất cả Sản Phẩm` (`/collections/all`).
   * *Về Touchie:* Liên kết đến Trang nội dung `Về Touchie` (`/pages/ve-touchie`).
   * *Cẩm Nang Nến:* Liên kết đến Blog chia sẻ kiến thức nến thơm (`/blogs/all`).
   * *Liên Hệ:* Liên kết đến Trang nội dung `Liên Hệ` (`/pages/lien-he`).
3. **Cấu hình Menu chân trang (Footer Menu):**
   * Bổ sung các liên kết chính sách bảo vệ người tiêu dùng: *Chính sách đổi trả 100% trong 24h*, *Chính sách bảo mật thông tin*, *Hướng dẫn đặt hàng & Tra cứu đơn*.
4. Bấm nút **Lưu menu** để hệ thống tự động cập nhật lên thanh điều hướng ngoài website.

![Hình 4.1: Màn hình cấu hình cây Menu điều hướng trong Haravan Admin](docs/haravan-images/hrv_fig5_navigation_menus.png)
*Hình 4.1: Thiết lập cấu trúc Menu chính và Menu chân trang trong giao diện quản trị Haravan.*

---

## 6. BƯỚC 5: TÙY BIẾN GIAO DIỆN THEME & HIỆU CHỈNH MÃ NGUỒN LIQUID (THEME CUSTOMIZATION)

### 6.1. Mục tiêu và Ý nghĩa nghiệp vụ
Biến đổi giao diện mẫu ban đầu của Haravan thành không gian **Boutique Nến Thơm Nghệ Thuật**, áp dụng hệ màu nhận diện ấm áp (Kem `#FAF7F2`, Nâu Espresso `#3D2B1F`, Cam Amber `#C85A17`) và tối ưu hóa trải nghiệm đọc chữ chuẩn tiếng Việt.

### 6.2. Các thao tác kỹ thuật thực hiện trong Haravan Admin
1. Vào menu **Website** ➔ chọn mục **Giao diện**.
2. Bấm vào biểu tượng **`...` (ba chấm)** cạnh nút Thiết lập Theme ➔ chọn **"Hiệu chỉnh code"**.
3. Mở file `layout/theme.liquid` và kiểm tra việc tích hợp CSS Tailwind siêu nhẹ (~32KB), font chữ `Montserrat Bold 900` kết hợp font `Cormorant Garamond Italic` cho câu slogan *"Nến thơm và quà tặng"*.
4. Tích hợp bộ mã JavaScript xử lý ngăn giỏ hàng trượt và chế độ *Thắp Nến Đêm*.
5. Bấm **Lưu** để áp dụng giao diện.

![Hình 5.1: Màn hình Trình Quản lý Giao diện và Hiệu chỉnh code Liquid bên trong Haravan](docs/haravan-images/hrv_fig6_theme_customization.png)
*Hình 5.1: Giao diện Quản lý giao diện và hiệu chỉnh mã nguồn Liquid (layout/theme.liquid) của Touchie Vietnam trên Haravan.*

---

## 7. BƯỚC 6: CẤU HÌNH BIỂU PHÍ VẬN CHUYỂN VÀ CHÍNH SÁCH FREESHIP (SHIPPING RATES)

### 7.1. Mục tiêu và Ý nghĩa nghiệp vụ
Xây dựng chính sách phí ship minh bạch và công bằng, tạo đòn bẩy tâm lý thúc đẩy khách nâng cấp giỏ hàng lên mức từ 300.000₫ trở lên để được miễn phí vận chuyển toàn quốc.

### 7.2. Các thao tác kỹ thuật thực hiện trong Haravan Admin
1. Vào menu **Cấu hình** (bánh răng) ➔ chọn **Vận chuyển**.
2. Trong khu vực vận chuyển nội địa Việt Nam, thiết lập 2 mức phí vận chuyển dựa trên giá trị đơn hàng:
   * **Mức 1 — Phí ship Tiêu chuẩn (Standard Shipping):** Áp dụng cho đơn hàng có giá trị từ `0₫` đến `299.000₫` với mức phí đồng giá `30.000₫`.
   * **Mức 2 — Miễn phí vận chuyển (Freeship Toàn Quốc):** Áp dụng cho đơn hàng có giá trị từ `300.000₫` trở lên với mức phí `0₫` (kích thích khách hàng mua Combo 2 hũ 216k kèm diêm 39k, hoặc mua thẳng Hộp quà Trio 324k).
3. Bấm nút **Lưu** cấu hình vận chuyển.

![Hình 6.1: Màn hình Cấu hình Vận chuyển & Điều kiện Freeship trong Haravan](docs/haravan-images/hrv_fig7_shipping_rates.png)
*Hình 6.1: Thiết lập biểu phí giao hàng và chính sách Miễn phí vận chuyển toàn quốc cho đơn từ 300k trên Haravan.*

---

## 8. BƯỚC 7: TÍCH HỢP PHƯƠNG THỨC THANH TOÁN (COD & VIETQR NGÂN HÀNG ACB)

### 8.1. Mục tiêu và Ý nghĩa nghiệp vụ
Cung cấp giải pháp thanh toán tiện lợi, phù hợp với thói quen tiêu dùng của người Việt Nam: vừa hỗ trợ khách thích trả tiền mặt khi nhận hàng (COD), vừa hỗ trợ khách trẻ thích chuyển khoản quét mã VietQR tự động 24/7.

### 8.2. Các thao tác kỹ thuật thực hiện trong Haravan Admin
1. Vào menu **Cấu hình** ➔ chọn mục **Phương thức thanh toán**.
2. **Phương thức 1: Thanh toán khi giao hàng (COD):**
   * Kích hoạt phương thức thanh toán tiền mặt trực tiếp cho nhân viên giao hàng sau khi nhận và kiểm tra nến.
3. **Phương thức 2: Chuyển khoản qua ngân hàng (VietQR / Napas247):**
   * Kích hoạt phương thức và thiết lập thông tin tài khoản nhận tiền chính thức:
     * **Ngân hàng:** `ACB (Ngân hàng TMCP Á Châu)`
     * **Số tài khoản:** `27258741`
     * **Chủ tài khoản:** `DOAN NGOC MINH CHAU`
     * **Cú pháp chuyển khoản:** `TOUCHIE [Mã đơn hàng] [Số điện thoại]`
4. Bấm **Lưu** để phương thức thanh toán sẵn sàng hiển thị tại trang Checkout.

![Hình 7.1: Màn hình Cấu hình Phương thức Thanh toán trong Haravan Admin](docs/haravan-images/hrv_fig8_payment_methods.png)
*Hình 7.1: Thiết lập phương thức thanh toán COD và Chuyển khoản ngân hàng ACB 27258741 trên Haravan.*

---

## 9. BƯỚC 8: TRẢI NGHIỆM ĐẶT HÀNG THỰC TẾ TRÊN GIAO DIỆN WEBSITE (FRONTEND CHECKOUT)

### 9.1. Mục tiêu và Ý nghĩa nghiệp vụ
Kiểm tra thực tế dòng chảy đặt hàng của khách hàng (Customer Journey), đảm bảo tính năng ngăn giỏ hàng trượt, thanh tiến trình Freeship và sinh mã VietQR hoạt động trơn tru.

### 9.2. Các thao tác kỹ thuật thực hiện
1. Khách hàng lựa chọn gói *Combo 2 Hũ Nến Thơm Tự Chọn (216.000₫)*.
2. Ngăn giỏ hàng trượt tự động mở ra trong 0.3 giây, hiển thị thanh tiến trình Freeship: *"Mua thêm 84.000₫ để được Freeship toàn quốc!"*.
3. Khách hàng điền thông tin người nhận, chọn phương thức *Quét mã VietQR* và bấm hoàn tất đặt hàng.
4. Hệ thống hiển thị hộp thoại VietQR động ngân hàng ACB gắn sẵn số tiền `216.000₫` và nội dung chuyển khoản tự động.

![Hình 8.1: Trải nghiệm đặt hàng mượt mà với Ngăn giỏ hàng trượt và thanh tiến trình Freeship ngoài website](docs/haravan-images/hrv_fig10_frontend_cart.png)
*Hình 8.1: Trải nghiệm đặt hàng mượt mà với Ngăn giỏ hàng trượt và thanh tiến trình Freeship ngoài website bán hàng.*

![Hình 8.2: Hộp thoại hoàn tất đặt hàng tự động sinh mã VietQR Napas247 ngân hàng ACB](docs/haravan-images/hrv_fig11_vietqr_checkout.png)
*Hình 8.2: Hộp thoại hoàn tất đặt hàng tự động sinh mã VietQR Napas247 ngân hàng ACB gắn sẵn số tiền và mã đơn hàng.*

---

## 10. BƯỚC 9: TIẾP NHẬN & XỬ LÝ ĐƠN HÀNG THỰC TẾ TRONG HARAVAN ADMIN (ORDER PROCESSING)

### 10.1. Mục tiêu và Ý nghĩa nghiệp vụ
Đóng gói quy trình bán hàng hoàn chỉnh: dữ liệu đơn hàng từ website được ghi nhận tức thì vào cơ sở dữ liệu Haravan, người quản trị có thể đối soát số tiền chuyển khoản qua ngân hàng ACB và chuyển trạng thái xử lý đơn hàng.

### 10.2. Các thao tác kỹ thuật thực hiện
1. Đăng nhập vào Haravan Admin, truy cập menu **Đơn hàng** (biểu tượng giỏ hàng).
2. Kiểm tra đơn hàng mới xuất hiện:
   * **Mã đơn hàng:** `#TC-1088`
   * **Khách hàng:** Nguyễn Văn An (SĐT: 0987 654 321, Hà Nội)
   * **Sản phẩm:** Combo 2 Hũ Nến Thơm Tự Chọn
   * **Phương thức thanh toán:** Quét mã VietQR (ACB)
   * **Tổng tiền thanh toán:** `216.000₫`
   * **Trạng thái:** `Chờ đóng gói` / `Đã chuyển khoản`.
3. Người quản trị bấm vào xem chi tiết đơn hàng và bấm **"Xác nhận đóng gói"** để xuất kho.

![Hình 9.1: Đơn hàng mới #TC-1088 được tiếp nhận và xử lý chuẩn xác bên trong Haravan Admin](docs/haravan-images/hrv_fig9_order_management.png)
*Hình 9.1: Đơn hàng mới #TC-1088 được tiếp nhận và xử lý chuẩn xác bên trong Haravan Admin.*

---

## 11. TỔNG KẾT VÀ BÀI HỌC KINH NGHIỆM VẬN HÀNH THƯƠNG MẠI ĐIỆN TỬ SAAS

Qua 9 bước triển khai thực tế trên nền tảng Haravan, dự án **Touchie Vietnam** rút ra các kết luận quan trọng:
1. **Tính linh hoạt và tốc độ của SaaS:** Nền tảng Haravan cho phép rút ngắn thời gian triển khai cửa hàng trực tuyến từ hàng tháng xuống chỉ còn vài ngày, nhờ tích hợp sẵn hệ thống quản lý sản phẩm, tồn kho và cổng thanh toán nội địa.
2. **Tầm quan trọng của dữ liệu sản phẩm chuẩn hóa:** Việc chuẩn bị trước file CSV chứa đầy đủ thuộc tính, giá bán và hình ảnh giúp quy trình nhập kho diễn ra chính xác 100%, không xảy ra sai sót về thông số kỹ thuật.
3. **Trải nghiệm người dùng quyết định tỷ lệ chuyển đổi:** Sự kết hợp giữa bộ nhận diện thương hiệu chỉn chu, chính sách miễn phí vận chuyển rõ ràng (đơn từ 300k) và thanh toán VietQR tiện lợi là chìa khóa để một thương hiệu nến thơm thủ công chinh phục khách hàng trực tuyến.

---
*Báo cáo được hoàn thành dựa trên các thao tác và dữ liệu thực tế tại hệ thống quản trị [https://touchie-vietnam.myharavan.com](https://touchie-vietnam.myharavan.com).*
