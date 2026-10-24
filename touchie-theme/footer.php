<?php
/**
 * Touchie Vietnam Footer Template
 *
 * @package Touchie_Theme
 * @version 1.3.0
 */
?>

<!-- 14. BOUTIQUE FOOTER -->
<footer id="colophon" class="touchie-footer bg-[#1C1917] text-white/80 py-16 px-6 border-t border-[#1C1917]">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-10 text-xs font-light">
        
        <!-- Cột 1: Thông tin thương hiệu -->
        <div class="space-y-4">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block py-1">
                <img src="<?php echo esc_url( touchie_img( 'touchie-logo-light.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="44" style="height: 44px !important; max-height: 44px !important; width: auto !important; max-width: 180px !important; object-fit: contain !important;" class="h-11 w-auto object-contain">
            </a>
            <p class="text-white/60 leading-relaxed">
                Thương hiệu nến thơm thực vật & giải pháp quà tặng khứu giác cao cấp. Tự hào sản xuất thủ công tại Việt Nam từ 100% sáp cọ và đậu nành tự nhiên, an toàn sức khỏe.
            </p>
            <div class="pt-1 flex flex-wrap items-center gap-3 text-white/70">
                <a href="<?php echo esc_url( home_url( '/ve-touchie/' ) ); ?>" class="hover:text-white underline">Về Touchie Vietnam</a>
                <span>•</span>
                <a href="<?php echo esc_url( home_url( '/cam-nang/' ) ); ?>" class="hover:text-white underline">Cẩm Nang Nến Thơm</a>
            </div>
        </div>

        <!-- Cột 2: Danh mục sản phẩm -->
        <div class="space-y-3">
            <h4 class="text-xs uppercase tracking-widest text-white font-medium">Danh mục sản phẩm</h4>
            <ul class="space-y-2 text-white/60">
                <li><a href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="hover:text-white transition-colors">Nến thơm Warm Orange 100gr</a></li>
                <li><a href="<?php echo esc_url( home_url( '/san-pham/creamy-butter/' ) ); ?>" class="hover:text-white transition-colors">Nến thơm Creamy Butter 100gr</a></li>
                <li><a href="<?php echo esc_url( home_url( '/san-pham/orchid-veil/' ) ); ?>" class="hover:text-white transition-colors">Nến thơm Orchid Veil 100gr</a></li>
                <li><a href="<?php echo esc_url( home_url( '/san-pham/giftset-trio/' ) ); ?>" class="hover:text-white transition-colors">The Signature Trio Giftset (399k)</a></li>
                <li><a href="<?php echo esc_url( home_url( '/danh-muc/phu-kien-nen/' ) ); ?>" class="hover:text-white transition-colors">Phụ kiện chăm sóc nến</a></li>
                <li><a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="hover:text-white transition-colors">Xem tất cả cửa hàng &rarr;</a></li>
            </ul>
        </div>

        <!-- Cột 3: Cam kết & Chính sách -->
        <div class="space-y-3">
            <h4 class="text-xs uppercase tracking-widest text-white font-medium">Hỗ trợ & Chính sách</h4>
            <ul class="space-y-2 text-white/60">
                <li><a href="<?php echo esc_url( home_url( '/tra-cuu-don-hang/' ) ); ?>" class="text-[#C85A17] hover:text-white font-medium transition-colors">✦ Tra cứu tiến trình đơn hàng</a></li>
                <li><a href="<?php echo esc_url( home_url( '/chinh-sach-doi-tra/' ) ); ?>" class="hover:text-white transition-colors">Đổi mới 100% nếu nứt vỡ khi vận chuyển</a></li>
                <li><a href="<?php echo esc_url( home_url( '/chinh-sach-giao-hang/' ) ); ?>" class="hover:text-white transition-colors">Chính sách giao hàng & Hỏa tốc 2H</a></li>
                <li><a href="<?php echo esc_url( home_url( '/chinh-sach-bao-mat/' ) ); ?>" class="hover:text-white transition-colors">Chính sách bảo mật thông tin</a></li>
                <li><a href="<?php echo esc_url( home_url( '/dieu-khoan-dich-vu/' ) ); ?>" class="hover:text-white transition-colors">Điều khoản dịch vụ & mua bán</a></li>
            </ul>
        </div>

        <!-- Cột 4: Hotline & Xưởng thủ công -->
        <div class="space-y-3">
            <h4 class="text-xs uppercase tracking-widest text-white font-medium">Liên hệ chúng tôi</h4>
            <p class="text-white/60">Xưởng thủ công: Hà Nội, Việt Nam</p>
            <p class="text-white/60">Hotline / Zalo: <a href="tel:0385315581" class="text-white font-medium hover:underline">0385 315 581</a></p>
            <p class="text-white/60">Email: <a href="mailto:touchie.vn@gmail.com" class="text-white hover:underline">touchie.vn@gmail.com</a></p>
            <p class="text-white/60"><a href="<?php echo esc_url( home_url( '/qua-tang-doanh-nghiep/' ) ); ?>" class="hover:text-white underline">Dịch vụ Quà tặng Doanh nghiệp (B2B)</a></p>
            <p class="text-white/60"><a href="<?php echo esc_url( home_url( '/lien-he/' ) ); ?>" class="text-[#C85A17] hover:underline font-medium">Xem bản đồ & gửi yêu cầu &rarr;</a></p>
        </div>

    </div>

    <div class="max-w-7xl mx-auto mt-12 pt-8 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between text-white/40 text-[11px] gap-4">
        <p>Copyright &copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</p>
        <p>Artisanal Botanical Candles Handcrafted in Vietnam.</p>
    </div>
</footer>

<!-- 11. SLIDE-OVER CART DRAWER & ONE-STEP CHECKOUT -->
<div id="cart-drawer" class="touchie-drawer-overlay fixed inset-0 z-50 overflow-hidden hidden" role="dialog" aria-modal="true" aria-labelledby="cart-title">
    <!-- Backdrop -->
    <div onclick="TouchieApp.closeDrawer()" class="absolute inset-0 bg-black/50 backdrop-blur-sm transition-opacity"></div>

    <div class="touchie-drawer-panel fixed inset-y-0 right-0 max-w-md w-full bg-white shadow-2xl flex flex-col justify-between border-l border-[#F2ECE4] z-10">
        
        <!-- Drawer Header -->
        <div class="p-6 border-b border-[#F2ECE4] flex items-center justify-between bg-[#FAF7F2]">
            <div class="flex items-center gap-3">
                <img src="<?php echo esc_url( touchie_img( 'touchie-logo-dark.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="32" style="height: 32px !important; max-height: 32px !important; width: auto !important; max-width: 130px !important; object-fit: contain !important;" class="h-8 w-auto object-contain">
                <div class="border-l border-[#F2ECE4] pl-3">
                    <h3 id="cart-title" class="font-luxury text-xl text-[#1C1917] font-medium">Giỏ Hàng Của Bạn</h3>
                    <p class="text-[10px] text-[#6B5344] uppercase tracking-wider">Touchie Vietnam Boutique</p>
                </div>
            </div>
            <button onclick="TouchieApp.closeDrawer()" aria-label="<?php esc_attr_e( 'Đóng giỏ hàng', 'touchie-theme' ); ?>" class="text-[#6B5344] hover:text-[#1C1917] text-2xl p-2">&times;</button>
        </div>

        <!-- Free Shipping Progress Bar -->
        <div class="px-6 py-3 bg-[#F2ECE4]/50 border-b border-[#F2ECE4] text-xs">
            <div class="flex items-center justify-between text-[11px] text-[#3D2B1F] font-light mb-1.5">
                <span id="shipping-progress-text">Thêm 399.000₫ để nhận <b>Freeship toàn quốc</b></span>
                <span id="shipping-badge" class="font-semibold text-[#C85A17]">Chưa đạt</span>
            </div>
            <div class="w-full bg-[#F2ECE4] h-1.5 rounded-full overflow-hidden">
                <div id="shipping-progress-bar" class="bg-[#C85A17] h-full w-0 transition-all duration-500"></div>
            </div>
        </div>

        <!-- Drawer Body: Danh sách món & Form đặt hàng -->
        <div class="p-6 overflow-y-auto flex-1 space-y-6">
            
            <!-- Cart Items Container -->
            <div id="cart-items" class="space-y-4">
                <!-- Dynamic Items via JS -->
            </div>

            <!-- Combo Pack Quick Selector -->
            <div class="bg-[#FAF7F2] p-4 border border-[#F2ECE4] space-y-2">
                <p class="text-[11px] uppercase tracking-wider font-semibold text-[#1C1917]">Gói Ưu Đãi Phổ Biến:</p>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <button type="button" onclick="TouchieApp.addBundle(2)" class="p-2 border border-[#F2ECE4] bg-white hover:border-[#C85A17] text-left">
                        <span class="block font-medium text-[#1C1917]">Combo 2 Hũ</span>
                        <span class="block text-[11px] text-[#C85A17] font-semibold">279.000₫ (-19k)</span>
                    </button>
                    <button type="button" onclick="TouchieApp.addBundle(3)" class="p-2 border border-[#C85A17] bg-[#C85A17]/5 hover:bg-[#C85A17]/10 text-left">
                        <span class="block font-medium text-[#1C1917]">Set 3 Hũ + Hộp Quà</span>
                        <span class="block text-[11px] text-[#C85A17] font-semibold">399.000₫ (Freeship)</span>
                    </button>
                </div>
            </div>

            <!-- Form Thông tin Giao hàng Nhanh -->
            <div class="border-t border-[#F2ECE4] pt-5 space-y-3">
                <p class="text-xs uppercase tracking-widest font-semibold text-[#1C1917]">Thông tin giao hàng nhanh</p>
                <input type="text" id="order-name" required placeholder="Họ và tên người nhận *" class="w-full border border-[#F2ECE4] p-3 text-xs bg-[#FAF7F2] focus:outline-none focus:border-[#1C1917]">
                <input type="tel" id="order-phone" required placeholder="Số điện thoại nhận hàng *" class="w-full border border-[#F2ECE4] p-3 text-xs bg-[#FAF7F2] focus:outline-none focus:border-[#1C1917]">
                <input type="text" id="order-address" required placeholder="Địa chỉ giao hàng chi tiết (Số nhà, đường, phường, quận/huyện) *" class="w-full border border-[#F2ECE4] p-3 text-xs bg-[#FAF7F2] focus:outline-none focus:border-[#1C1917]">
                <textarea id="order-note" rows="2" placeholder="Nội dung viết thiệp quà tặng (hoặc dặn dò giao hàng)..." class="w-full border border-[#F2ECE4] p-3 text-xs bg-[#FAF7F2] focus:outline-none focus:border-[#1C1917]"></textarea>

                <div class="space-y-2 pt-2">
                    <label class="flex items-center gap-2.5 text-xs text-[#1C1917] cursor-pointer p-2 border border-[#F2ECE4] hover:bg-[#F2ECE4]/20">
                        <input type="radio" id="pay-method-vietqr" name="pay-method" value="vietqr" checked class="accent-[#C85A17]">
                        <span>Chuyển khoản VietQR (Tự động sinh mã chính xác)</span>
                    </label>
                    <label class="flex items-center gap-2.5 text-xs text-[#1C1917] cursor-pointer p-2 border border-[#F2ECE4] hover:bg-[#F2ECE4]/20">
                        <input type="radio" id="pay-method-cod" name="pay-method" value="cod" class="accent-[#C85A17]">
                        <span>Thanh toán khi nhận hàng (COD tận nhà)</span>
                    </label>
                </div>
            </div>

        </div>

        <!-- Drawer Footer: Tổng tiền & Nút chốt -->
        <div class="p-6 border-t border-[#F2ECE4] bg-[#FAF7F2] space-y-3">
            <div class="flex items-center justify-between text-sm">
                <span class="text-[#6B5344] font-light">Tổng thanh toán:</span>
                <span id="cart-total" class="font-luxury text-2xl font-bold text-[#1C1917]">0₫</span>
            </div>
            <button type="button" onclick="TouchieApp.submitOrder()" class="w-full bg-[#1C1917] hover:bg-[#C85A17] text-white py-4 text-xs uppercase tracking-[0.2em] font-medium transition-colors shadow-md">
                Xác Nhận Đặt Hàng Ngay
            </button>
        </div>

    </div>
</div>

<!-- 12. QUICK VIEW MODAL (XEM CHI TIẾT SẢN PHẨM) -->
<div id="quickview-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="bg-white max-w-2xl w-full border border-[#F2ECE4] shadow-2xl relative overflow-hidden">
        <button onclick="TouchieApp.closeQuickView()" class="absolute top-4 right-4 text-[#6B5344] hover:text-[#1C1917] text-2xl z-10" aria-label="<?php esc_attr_e( 'Đóng xem nhanh', 'touchie-theme' ); ?>">&times;</button>
        
        <div class="grid grid-cols-1 md:grid-cols-2">
            <div class="bg-[#FAF7F2] p-8 flex items-center justify-center border-b md:border-b-0 md:border-r border-[#F2ECE4]">
                <img id="qv-img" src="<?php echo esc_url( touchie_img( 'warm-orange.png' ) ); ?>" alt="Product Quick View" class="max-h-64 object-contain">
            </div>

            <div class="p-8 space-y-4">
                <span id="qv-badge" class="text-[10px] uppercase tracking-widest text-[#C85A17] font-medium">Signature Scent</span>
                <h3 id="qv-title" class="font-luxury text-3xl text-[#1C1917] font-medium">Warm Orange</h3>
                <p id="qv-price" class="text-xl font-semibold text-[#1C1917]">149.000₫</p>
                <p id="qv-desc" class="text-xs text-[#6B5344] leading-relaxed font-light">
                    Cam chín mọng hòa quyện nhựa thông Siberi và hổ phách ấm nồng. 100% sáp cọ tự nhiên.
                </p>

                <div class="py-2 border-y border-[#F2ECE4] text-xs space-y-1.5 text-[#3D2B1F]">
                    <p>✦ Chất lượng: <b>100% Sáp thực vật & Tinh dầu IFRA</b></p>
                    <p>✦ Bảo hành: <b>Đổi mới 100% nếu nứt vỡ khi giao</b></p>
                </div>

                <div class="flex gap-2">
                    <a id="qv-link-detail" href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="border border-[#F2ECE4] hover:border-[#1C1917] text-[#1C1917] px-4 py-3.5 text-xs uppercase tracking-wider font-medium transition-colors">
                        Chi Tiết
                    </a>
                    <button id="qv-btn-add" type="button" class="flex-1 bg-[#1C1917] hover:bg-[#C85A17] text-white py-3.5 text-xs uppercase tracking-widest font-medium transition-colors">
                        Thêm Vào Giỏ Hàng
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 13. POPUP QUÉT MÃ VIETQR HOÀN TẤT ĐƠN HÀNG -->
<div id="qr-popup" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="bg-white max-w-sm w-full p-8 border border-[#F2ECE4] shadow-2xl text-center space-y-4">
        <span class="text-3xl block text-[#C85A17]">✦</span>
        <h3 class="font-luxury text-3xl text-[#1C1917] font-medium">Đặt Hàng Thành Công!</h3>
        <p class="text-xs text-[#6B5344]">Mã đơn hàng: <span id="popup-order-id" class="font-bold text-[#1C1917]">TC2026</span></p>

        <div id="popup-qr-box" class="bg-[#FAF7F2] p-4 border border-[#F2ECE4]">
            <p class="text-[11px] text-[#6B5344] mb-2">Mở app ngân hàng quét mã thanh toán:</p>
            <img id="popup-qr-img" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Crect width='200' height='200' fill='%23FAF7F2'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='%23C5A880' font-size='12' font-family='sans-serif'%3ETouchie VietQR%3C/text%3E%3C/svg%3E" alt="Mã VietQR" class="w-48 h-48 mx-auto shadow-sm border border-white object-contain">
            <p id="popup-amount" class="font-luxury text-2xl font-bold text-[#C85A17] mt-2">149.000₫</p>
        </div>

        <p class="text-[11px] text-[#6B5344] font-light">Chuyên viên tư vấn Touchie Vietnam sẽ liên hệ xác nhận đơn hàng với bạn trong ít phút.</p>

        <div class="space-y-2">
            <button onclick="TouchieApp.closeQrPopup()" type="button" class="w-full bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs uppercase tracking-widest py-3.5 transition-colors font-medium">
                Đã Hoàn Tất & Xác Nhận
            </button>
            <a id="popup-thankyou-link" href="<?php echo esc_url( home_url( '/hoan-tat-don-hang/' ) ); ?>" class="block text-[11px] text-[#C85A17] hover:underline font-medium">
                Mở trang chi tiết xác nhận đơn hàng &rarr;
            </a>
        </div>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
