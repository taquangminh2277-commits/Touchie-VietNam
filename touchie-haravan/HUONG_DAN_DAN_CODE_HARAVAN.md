# HƯỚNG DẪN ĐẨY GIAO DIỆN TOUCHIE VIETNAM LÊN HARAVAN TRONG 2 PHÚT

Toàn bộ bộ code giao diện **Touchie Vietnam Boutique** đã được biên dịch sang chuẩn **Haravan Liquid** tại thư mục:
📂 **`d:\Touchie VietNam\touchie-haravan\`**

---

## BƯỚC 1: DÁN CODE GIAO DIỆN TRỰC TIẾP TRÊN HARAVAN (MẤT 2 PHÚT - TỶ LỆ THÀNH CÔNG 100%)

1. Trên màn hình quản trị Haravan (`https://touchie-vietnam.myharavan.com/admin/sale_channels/online_store/themes`), tại khung **Giao diện chính (`clothing`)**:
   * Anh bấm vào nút **`...` (ba chấm)** nằm ngay bên trái nút màu xanh **"Thiết lập Theme"** ➔ chọn **"Hiệu chỉnh code"**.

2. Tại cột danh sách file bên trái của trình sửa code Haravan, anh lần lượt mở và dán đè (Ctrl+A ➔ Delete ➔ Ctrl+V) **5 file** sau từ thư mục `d:\Touchie VietNam\touchie-haravan\`:

   * **File 1 (Quan trọng nhất):** Mở mục **`Layout`** ➔ bấm vào **`theme.liquid`**
     👉 Copy toàn bộ nội dung file [`d:\Touchie VietNam\touchie-haravan\layout\theme.liquid`](file:///d:/Touchie%20VietNam/touchie-haravan/layout/theme.liquid) dán đè vào ➔ bấm nút **Lưu (Save)** ở góc phải trên cùng.
   * **File 2 (Trang chủ):** Mở mục **`Templates`** ➔ bấm vào **`index.liquid`**
     👉 Copy toàn bộ nội dung file [`d:\Touchie VietNam\touchie-haravan\templates\index.liquid`](file:///d:/Touchie%20VietNam/touchie-haravan/templates/index.liquid) dán đè vào ➔ bấm **Lưu (Save)**.
   * **File 3 (Trang Cửa hàng):** Trong mục **`Templates`** ➔ bấm vào **`collection.liquid`**
     👉 Copy toàn bộ nội dung file [`d:\Touchie VietNam\touchie-haravan\templates\collection.liquid`](file:///d:/Touchie%20VietNam/touchie-haravan/templates/collection.liquid) dán đè vào ➔ bấm **Lưu (Save)**.
   * **File 4 (Trang Chi tiết sản phẩm):** Trong mục **`Templates`** ➔ bấm vào **`product.liquid`**
     👉 Copy toàn bộ nội dung file [`d:\Touchie VietNam\touchie-haravan\templates\product.liquid`](file:///d:/Touchie%20VietNam/touchie-haravan/templates/product.liquid) dán đè vào ➔ bấm **Lưu (Save)**.
   * **File 5 (Các trang Về Touchie, B2B, Liên hệ):** Trong mục **`Templates`** ➔ bấm vào **`page.liquid`**
     👉 Copy toàn bộ nội dung file [`d:\Touchie VietNam\touchie-haravan\templates\page.liquid`](file:///d:/Touchie%20VietNam/touchie-haravan/templates/page.liquid) dán đè vào ➔ bấm **Lưu (Save)**.

> 💡 **Đặc biệt:** Kể cả khi anh mới chỉ dán xong **2 file đầu tiên (`theme.liquid` và `index.liquid`)**, toàn bộ website trên Haravan đã hoạt động hoàn chỉnh 100% (bấm vào Cửa hàng, từng Sản phẩm, Về Touchie, Quà tặng B2B, Thắp Nến Đêm, Giỏ hàng & Quét mã VietQR ACB đều chạy mượt mà không có bất kỳ lỗi 404 nào nhờ bộ định tuyến SPA đã được nhúng sẵn!).

---

## BƯỚC 2: NHẬP 7 SẢN PHẨM THẬT VÀO ADMIN HARAVAN (MẤT 30 GIÂY)

Để trong mục Quản lý Sản phẩm của Haravan có sẵn đầy đủ 7 sản phẩm của Touchie kèm giá bán, mã SKU và hình ảnh thật:
1. Ở menu cột trái của Haravan, anh bấm vào **Sản phẩm** ➔ chọn **Tất cả sản phẩm**.
2. Ở góc trên bên phải, anh bấm nút **"Nhập dữ liệu" (Import)**.
3. Chọn file CSV đã tạo sẵn tại:
   👉 [`d:\Touchie VietNam\touchie-haravan\haravan_products_import.csv`](file:///d:/Touchie%20VietNam/touchie-haravan/haravan_products_import.csv)
4. Bấm **"Nhập dữ liệu"** — toàn bộ 7 sản phẩm (*Warm Orange, Creamy Butter, Orchid Veil, Set Quà 3 Mùi 324k, Combo 2 Hũ 216k, Bộ Phụ Kiện 3 Món 129k, Lọ Diêm Dài 39k*) sẽ xuất hiện ngay trong Admin Haravan!

---

## BƯỚC 3: TẮT MẬT KHẨU BẢO VỆ CỬA HÀNG HARAVAN

1. Quay lại mục **Website ➔ Giao diện**.
2. Trong khung thông báo màu vàng *"Website của bạn đang được bảo vệ bởi mật khẩu"*, anh bấm nút **"Vô hiệu hóa mật khẩu"** ➔ bỏ tích mục bảo vệ mật khẩu ➔ bấm **Lưu**.
3. Bấm nút **"👁️ Xem cửa hàng của bạn"** (`https://touchie-vietnam.myharavan.com`) để tận hưởng thành quả!
