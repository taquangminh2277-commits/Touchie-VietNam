<?php
/**
 * Touchie Vietnam Footer Template
 * Colors: Original Luxury Boutique Palette (Dark Charcoal #1C1917, White Text, Terracotta/Mocha Accents)
 * Content: 100% Chuẩn xác theo nội dung ảnh và Brief của khách hàng
 *
 * @package Touchie_Theme
 * @version 1.5.3
 */
?>

<!-- 14. BOUTIQUE FOOTER (MÀU ĐEN CŨ NGUYÊN BẢN #1C1917 + NỘI DUNG CHUẨN ẢNH VÀ BRIEF) -->
<footer id="colophon" class="touchie-footer bg-[#1C1917] text-white/80 py-16 px-6 border-t border-[#1C1917]">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-12 lg:gap-16 text-xs leading-relaxed">
        
        <!-- CỘT 1 (BÊN TRÁI): Logo Touchie + Slogan trong ngoặc kép + Đoạn văn chuẩn ảnh -->
        <div class="space-y-4">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block py-1 group">
                <img src="<?php echo esc_url( touchie_img( 'touchie-logo-light.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="44" width="104" loading="lazy" decoding="async" style="height: 44px !important; max-height: 44px !important; width: auto !important; max-width: 180px !important; object-fit: contain !important;" class="h-11 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
            </a>
            
            <!-- Slogan in serif italic quotes chuẩn 100% ảnh -->
            <p class="font-serif italic text-base sm:text-lg text-[#D8C7B4] tracking-wide" style="font-family: 'Cormorant Garamond', 'Times New Roman', serif; font-style: italic;">
                “Nến thơm và quà tặng”
            </p>
            
            <!-- Đoạn văn mô tả chuẩn 100% ảnh -->
            <p class="text-white/70 text-xs sm:text-[13px] leading-relaxed max-w-sm">
                Thương hiệu nến thơm thực vật thủ công, mang đến những cái chạm cảm xúc ấm áp và bình yên cho không gian sống của bạn.
            </p>
        </div>

        <!-- CỘT 2 (Ở GIỮA): Thông Tin Liên Hệ & Địa Chỉ Chuẩn Brief -->
        <div class="space-y-4">
            <h4 class="text-xs uppercase tracking-[0.2em] text-white font-semibold pb-1 border-b border-white/20 inline-block" style="color: #FFFFFF !important;">Thông Tin Liên Hệ</h4>
            <div class="space-y-3 text-[13px] text-white/80">
                <p class="flex items-start gap-2.5">
                    <span>📞</span>
                    <span>SĐT: <a href="tel:+84385315581" class="font-bold text-white hover:text-[#C85A17] transition-colors" style="color: #FFFFFF !important;">+84 38 531 5581</a></span>
                </p>
                <p class="flex items-start gap-2.5">
                    <span>✉️</span>
                    <span>Email: <a href="mailto:touchie.vn@gmail.com" class="text-white hover:text-[#C85A17] transition-colors" style="color: #FFFFFF !important;">touchie.vn@gmail.com</a></span>
                </p>
                <p class="flex items-start gap-2.5">
                    <span>📍</span>
                    <span>Địa chỉ: <strong class="font-medium text-white" style="color: #FFFFFF !important;">Minh Khai, Hai Bà Trưng, Hà Nội</strong></span>
                </p>
            </div>
        </div>

        <!-- CỘT 3 (BÊN PHẢI): Text "Trang Chính Thức" & 5 Nút Mạng Xã Hội -->
        <?php $social_links = function_exists( 'touchie_get_social_links' ) ? touchie_get_social_links() : array(); ?>
        <div class="space-y-4">
            <h4 class="text-xs uppercase tracking-[0.2em] text-white font-semibold pb-1 border-b border-white/20 inline-block" style="color: #FFFFFF !important;">Trang Chính Thức</h4>
            <p class="text-xs text-white/60">Kết nối và đặt mua sản phẩm qua các kênh:</p>
            <div class="flex flex-wrap gap-2 pt-1">
                <!-- 1. Facebook Fanpage (Chính thức) -->
                <a href="<?php echo esc_url( ! empty( $social_links['facebook'] ) ? $social_links['facebook'] : 'https://www.facebook.com/touchievietnam' ); ?>" target="_blank" rel="noopener noreferrer" class="px-3.5 py-1.5 rounded-full bg-white/10 hover:bg-[#C85A17] hover:border-[#C85A17] transition-all duration-300 text-xs font-medium border border-white/15 text-white inline-flex items-center gap-1.5" title="Facebook Fanpage Touchie Vietnam">
                    <svg width="14" height="14" class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    <span>Facebook</span>
                </a>

                <!-- 2. Instagram (Hỗ trợ gắn link qua Customizer hoặc bật thông báo Concierge) -->
                <?php if ( ! empty( $social_links['instagram'] ) ) : ?>
                    <a href="<?php echo esc_url( $social_links['instagram'] ); ?>" target="_blank" rel="noopener noreferrer" class="px-3.5 py-1.5 rounded-full bg-white/10 hover:bg-[#C85A17] hover:border-[#C85A17] transition-all duration-300 text-xs font-medium border border-white/15 text-white inline-flex items-center gap-1.5" title="Instagram Touchie Vietnam">
                        <svg width="14" height="14" class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        <span>Instagram</span>
                    </a>
                <?php else : ?>
                    <button type="button" onclick="TouchieApp.notifyPendingChannel('Instagram')" class="px-3.5 py-1.5 rounded-full bg-white/10 hover:bg-[#C85A17] hover:border-[#C85A17] transition-all duration-300 text-xs font-medium border border-white/15 text-white inline-flex items-center gap-1.5 cursor-pointer" title="Instagram Touchie Vietnam">
                        <svg width="14" height="14" class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        <span>Instagram</span>
                    </button>
                <?php endif; ?>

                <!-- 3. Website -->
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="px-3.5 py-1.5 rounded-full bg-white/10 hover:bg-[#C85A17] hover:border-[#C85A17] transition-all duration-300 text-xs font-medium border border-white/15 text-white inline-flex items-center gap-1.5" title="Website Touchie.vn">
                    <svg width="14" height="14" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.6 9h16.8M3.6 15h16.8M11.5 3a17 17 0 000 18M12.5 3a17 17 0 010 18"/></svg>
                    <span>Website</span>
                </a>

                <!-- 4. Shopee (Gian hàng chính thức đang mở bán - Nút cam nổi bật) -->
                <a href="<?php echo esc_url( ! empty( $social_links['shopee'] ) ? $social_links['shopee'] : 'https://shopee.vn/touchie.vn?categoryId=100636&entryPoint=ShopByPDP&itemId=52318657722&is_from_login=true' ); ?>" target="_blank" rel="noopener noreferrer" class="px-3.5 py-1.5 rounded-full bg-[#C85A17] text-white hover:bg-[#B34D10] font-bold transition-all duration-300 text-xs inline-flex items-center gap-1.5 shadow-sm" title="Đặt mua tại Gian hàng Shopee chính thức Touchie Vietnam">
                    <svg width="14" height="14" class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M19.9 8.2h-3.4C16.1 5.3 14.3 3 12 3s-4.1 2.3-4.5 5.2H4.1c-.6 0-1.1.5-1.1 1.1l1.4 11.2c.1.9.9 1.5 1.8 1.5h11.6c.9 0 1.7-.6 1.8-1.5l1.4-11.2c0-.6-.5-1.1-1.1-1.1zm-7.9-3.7c1.4 0 2.6 1.6 3 3.7H9c.4-2.1 1.6-3.7 3-3.7zm-1.8 11.1c-.7-.3-1-.7-1-1.2 0-.8.7-1.4 1.8-1.4.9 0 1.7.4 1.9.9l-1 .5c-.2-.3-.5-.4-.9-.4-.4 0-.7.2-.7.5 0 .2.1.4.5.5l.8.3c1 .4 1.4.9 1.4 1.6 0 .9-.7 1.5-1.9 1.5-1.1 0-1.9-.5-2.2-1.2l1-.5c.2.4.6.7 1.2.7.5 0 .8-.2.8-.6 0-.3-.2-.5-.6-.6l-.8-.3z"/></svg>
                    <span>Shopee</span>
                </a>

                <!-- 5. TikTok (Hỗ trợ gắn link qua Customizer hoặc bật thông báo Concierge) -->
                <?php if ( ! empty( $social_links['tiktok'] ) ) : ?>
                    <a href="<?php echo esc_url( $social_links['tiktok'] ); ?>" target="_blank" rel="noopener noreferrer" class="px-3.5 py-1.5 rounded-full bg-white/10 hover:bg-[#C85A17] hover:border-[#C85A17] transition-all duration-300 text-xs font-medium border border-white/15 text-white inline-flex items-center gap-1.5" title="Kênh TikTok Touchie Vietnam">
                        <svg width="14" height="14" class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64c.298-.002.595.042.88.13V9.4a6.33 6.33 0 00-.88-.06A6.34 6.34 0 003.15 15.7 6.34 6.34 0 009.5 22.05a6.33 6.33 0 006.33-6.33V9.17a8.28 8.28 0 004.88 1.57V7.3a4.85 4.85 0 01-1.12-.61z"/></svg>
                        <span>TikTok</span>
                    </a>
                <?php else : ?>
                    <button type="button" onclick="TouchieApp.notifyPendingChannel('TikTok')" class="px-3.5 py-1.5 rounded-full bg-white/10 hover:bg-[#C85A17] hover:border-[#C85A17] transition-all duration-300 text-xs font-medium border border-white/15 text-white inline-flex items-center gap-1.5 cursor-pointer" title="Kênh TikTok Touchie Vietnam">
                        <svg width="14" height="14" class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64c.298-.002.595.042.88.13V9.4a6.33 6.33 0 00-.88-.06A6.34 6.34 0 003.15 15.7 6.34 6.34 0 009.5 22.05a6.33 6.33 0 006.33-6.33V9.17a8.28 8.28 0 004.88 1.57V7.3a4.85 4.85 0 01-1.12-.61z"/></svg>
                        <span>TikTok</span>
                    </button>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- Dòng Copyright chuẩn 100% ảnh tham khảo -->
    <div class="max-w-7xl mx-auto mt-12 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between text-white/50 text-xs gap-3">
        <p>© 2026 Touchie Vietnam. Nến thơm và quà tặng ấm áp.</p>
        <div class="flex items-center gap-4 text-white/40 text-[11px]">
            <a href="<?php echo esc_url( home_url( '/tra-cuu-don-hang/' ) ); ?>" class="hover:text-white transition-colors">Tra cứu đơn hàng</a>
            <span>•</span>
            <a href="<?php echo esc_url( home_url( '/chinh-sach-doi-tra/' ) ); ?>" class="hover:text-white transition-colors">Chính sách đổi trả</a>
            <span>•</span>
            <a href="<?php echo esc_url( home_url( '/chinh-sach-bao-mat/' ) ); ?>" class="hover:text-white transition-colors">Bảo mật thông tin</a>
        </div>
    </div>
</footer>

<!-- 11. SLIDE-OVER CART DRAWER & ONE-STEP CHECKOUT -->
<div id="cart-drawer" class="touchie-drawer-overlay fixed inset-0 z-50 overflow-hidden hidden" role="dialog" aria-modal="true" aria-labelledby="cart-title">
    <!-- Backdrop -->
    <div onclick="TouchieApp.closeDrawer()" class="absolute inset-0 bg-black/50 backdrop-blur-sm transition-opacity"></div>

    <div class="touchie-drawer-panel fixed inset-y-0 right-0 max-w-md w-full bg-white shadow-2xl flex flex-col justify-between border-l border-[#F2ECE4] z-10">
        
        <!-- Drawer Header -->
        <?php $touchie_footer_xmas = function_exists( 'touchie_is_christmas_mode' ) && touchie_is_christmas_mode(); ?>
        <div class="p-6 border-b border-[#F2ECE4] flex items-center justify-between bg-[#FAF7F2]">
            <div class="touchie-logo-swap flex items-center gap-3">
                <img src="<?php echo esc_url( touchie_img( 'touchie-logo-dark.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="32" style="height: 32px !important; max-height: 32px !important; width: auto !important; max-width: 130px !important; object-fit: contain !important;" class="logo-img-dark h-8 w-auto object-contain">
                <?php if ( $touchie_footer_xmas ) : ?>
                <img src="<?php echo esc_url( touchie_img( 'touchie-logo-light.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="32" style="height: 32px !important; max-height: 32px !important; width: auto !important; max-width: 130px !important; object-fit: contain !important;" class="logo-img-light h-8 w-auto object-contain">
                <?php endif; ?>
                <div class="border-l border-[#F2ECE4] pl-3">
                    <h3 id="cart-title" class="font-luxury text-xl text-[#1C1917] font-medium"><?php echo $touchie_footer_xmas ? 'GIỎ QUÀ CỦA BẠN' : 'GIỎ HÀNG CỦA QUÝ KHÁCH'; ?></h3>
                    <p class="text-[11px] text-[#6B5344]"><?php echo $touchie_footer_xmas ? 'Touchie Vietnam • Holiday Edition 2026' : 'Touchie Vietnam • Nến thơm &amp; Quà tặng'; ?></p>
                </div>
            </div>
            <button onclick="TouchieApp.closeDrawer()" aria-label="<?php esc_attr_e( 'Đóng giỏ hàng', 'touchie-theme' ); ?>" class="text-[#6B5344] hover:text-[#1C1917] text-2xl p-2">&times;</button>
        </div>

        <!-- Free Shipping Progress Bar -->
        <div class="px-6 py-3 bg-[#F2ECE4]/50 border-b border-[#F2ECE4] text-xs">
            <div class="flex items-center justify-between text-[11px] text-[#3D2B1F] font-normal mb-1.5">
                <span id="shipping-progress-text">Chọn thêm 324.000₫ để tụi mình <b>Freeship toàn quốc</b> cho bạn nhé!</span>
                <span id="shipping-badge" class="font-semibold text-[#C85A17]">Sắp đạt</span>
            </div>
            <div class="w-full bg-[#F2ECE4] h-1.5 rounded-full overflow-hidden">
                <div id="shipping-progress-bar" class="bg-[#C85A17] h-full w-0 transition-all duration-500"></div>
            </div>
        </div>

        <!-- Cart Items List -->
        <div id="cart-items" class="p-6 overflow-y-auto flex-1 space-y-4">
            <!-- Rendered by JS -->
        </div>

        <!-- Upsell Quick-Add Bundle Options -->
        <div class="p-4 bg-[#FAF7F2] border-t border-[#F2ECE4] text-xs space-y-2">
            <div class="flex items-center justify-between text-[11px] text-[#6B5344] font-semibold">
                <span>💛 Chọn theo bộ để tiết kiệm hơn nè:</span>
                <span class="text-[#C85A17]">Ưu đãi thương mến</span>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" onclick="TouchieApp.addBundle(2)" class="p-2 bg-white border border-[#F2ECE4] hover:border-[#C85A17] rounded-xl text-left transition-colors">
                    <span class="block font-semibold text-[#1C1917]">Đôi Bạn Thân (2 Hũ)</span>
                    <span class="text-[10px] text-[#C85A17] font-semibold">216.000₫ (-24k)</span>
                </button>
                <button type="button" onclick="TouchieApp.addBundle(3)" class="p-2 bg-white border border-[#F2ECE4] hover:border-[#C85A17] rounded-xl text-left transition-colors">
                    <span class="block font-semibold text-[#1C1917]">Hộp Quà 3 Hũ Đủ Hương</span>
                    <span class="text-[10px] text-[#C85A17] font-semibold">324.000₫ (Freeship)</span>
                </button>
            </div>
        </div>

        <!-- Drawer Footer: Subtotal & Checkout -->
        <div class="p-6 border-t border-[#F2ECE4] bg-white space-y-4">
            <div class="space-y-1.5 text-xs text-[#6B5344]">
                <div class="flex justify-between">
                    <span>Tạm tính</span>
                    <span id="cart-subtotal" class="font-semibold text-[#1C1917]">0₫</span>
                </div>
                <div class="flex justify-between">
                    <span>Phí ship</span>
                    <span id="cart-shipping" class="text-[#C85A17]">Miễn phí từ 324k</span>
                </div>
                <div class="flex justify-between text-base font-semibold text-[#1C1917] pt-2 border-t border-[#F2ECE4]">
                    <span>Tổng cộng</span>
                    <span id="cart-total" class="font-luxury text-xl text-[#C85A17]">0₫</span>
                </div>
            </div>

            <!-- One-Step Checkout Form Inside Drawer -->
            <form id="drawer-checkout-form" onsubmit="TouchieApp.submitDrawerOrder(event)" class="space-y-2.5 pt-2">
                <input type="text" id="cust-name" required placeholder="Họ và tên của bạn *" class="w-full px-3.5 py-2.5 text-xs border border-[#F2ECE4] rounded-xl focus:outline-none focus:border-[#C85A17]">
                <input type="tel" id="cust-phone" required placeholder="Số điện thoại nhận hàng *" class="w-full px-3.5 py-2.5 text-xs border border-[#F2ECE4] rounded-xl focus:outline-none focus:border-[#C85A17]">
                <input type="text" id="cust-address" required placeholder="Địa chỉ giao hàng chi tiết *" class="w-full px-3.5 py-2.5 text-xs border border-[#F2ECE4] rounded-xl focus:outline-none focus:border-[#C85A17]">
                <?php if ( ! empty( $touchie_footer_xmas ) ) : ?>
                <div class="touchie-xmas-gift-helper">
                    <div class="text-[11px] font-bold text-[#3D2B1F]">🎀 Chọn nhanh màu ruy băng gói quà (Miễn phí)</div>
                    <div class="touchie-xmas-chip-row">
                        <button type="button" class="touchie-xmas-chip" data-xmas-ribbon="Đỏ Rượu Vang">● Đỏ Rượu</button>
                        <button type="button" class="touchie-xmas-chip" data-xmas-ribbon="Xanh Thông Trầm">● Xanh Thông</button>
                        <button type="button" class="touchie-xmas-chip" data-xmas-ribbon="Mộc Kraft">● Mộc Kraft</button>
                    </div>
                    <div class="text-[11px] font-bold text-[#3D2B1F]">💌 Chọn nhanh lời chúc viết tay trên thiệp</div>
                    <div class="touchie-xmas-chip-row" style="margin-bottom:0;">
                        <button type="button" class="touchie-xmas-chip" data-xmas-wish="Giáng Sinh là ngày gói trọn mọi khoảnh khắc bên nhau. Merry Christmas!">Gói trọn khoảnh khắc</button>
                        <button type="button" class="touchie-xmas-chip" data-xmas-wish="Chúc bạn một mùa Giáng Sinh an lành và thật nhiều hơi ấm!">Giáng Sinh an lành</button>
                        <button type="button" class="touchie-xmas-chip" data-xmas-wish="Cảm ơn vì đã luôn bên nhau suốt một năm qua!">Cảm ơn đã bên nhau</button>
                    </div>
                </div>
                <?php endif; ?>
                <input type="text" id="cust-note" placeholder="Ghi chú đơn hàng hoặc lời nhắn viết thiệp (nếu có)" class="w-full px-3.5 py-2.5 text-xs border border-[#F2ECE4] rounded-xl focus:outline-none focus:border-[#C85A17]">
                
                <div class="grid grid-cols-2 gap-2 pt-1 text-[11px]">
                    <label class="flex items-center gap-1.5 p-2 border border-[#F2ECE4] rounded-xl cursor-pointer hover:border-[#C85A17]">
                        <input type="radio" id="pay-method-cod" name="payment-method" value="cod" checked class="text-[#C85A17]">
                        <span>Nhận hàng trả tiền</span>
                    </label>
                    <label class="flex items-center gap-1.5 p-2 border border-[#F2ECE4] rounded-xl cursor-pointer hover:border-[#C85A17]">
                        <input type="radio" id="pay-method-vietqr" name="payment-method" value="vietqr" class="text-[#C85A17]">
                        <span>Quét mã VietQR</span>
                    </label>
                </div>

                <button type="submit" id="btn-checkout-submit" class="w-full bg-[#1C1917] hover:bg-[#C85A17] text-white py-3.5 text-xs tracking-wide font-semibold rounded-full transition-colors duration-300 mt-2 shadow-sm">
                    TIẾN HÀNH ĐẶT HÀNG
                </button>
            </form>
        </div>

    </div>
</div>

<!-- 12. QUICKVIEW MODAL -->
<div id="quickview-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white max-w-2xl w-full border border-[#F2ECE4] shadow-2xl relative overflow-hidden rounded-3xl">
        <button onclick="TouchieApp.closeQuickView()" class="absolute top-4 right-4 text-[#6B5344] hover:text-[#1C1917] text-2xl z-10 w-8 h-8 flex items-center justify-center">&times;</button>
        
        <div class="grid grid-cols-1 md:grid-cols-2">
            <div class="bg-[#FAF7F2] p-8 flex items-center justify-center border-b md:border-b-0 md:border-r border-[#F2ECE4]">
                <a id="qv-img-link" href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="block">
                    <img id="qv-img" src="<?php echo esc_url( touchie_img( 'warm-orange.png' ) ); ?>" alt="Touchie QuickView" width="400" height="400" loading="lazy" decoding="async" class="max-h-64 object-contain">
                </a>
            </div>

            <div class="p-8 space-y-4">
                <span id="qv-badge" class="text-xs tracking-wide text-[#C85A17] font-semibold">🍊 Được thương nhất</span>
                <h3 class="font-luxury text-3xl text-[#1C1917] font-medium">
                    <a id="qv-title-link" href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="hover:text-[#C85A17] transition-colors">
                        <span id="qv-title">Warm Orange</span>
                    </a>
                </h3>
                <p id="qv-price" class="text-xl font-semibold text-[#1C1917]">120.000₫</p>
                <p id="qv-desc" class="text-xs text-[#6B5344] leading-relaxed font-normal">
                    Sự kết hợp ấm áp giữa hương cam chín mọng, gỗ ấm mộc mạc và hổ phách dịu nhẹ — mang lại cảm giác thư thái, cân bằng và làm mới không gian sống của bạn.
                </p>

                <div class="py-2 border-y border-[#F2ECE4] text-xs space-y-1.5 text-[#3D2B1F]">
                    <p>🕯️ Khối lượng: <b>100gr (Hũ thủy tinh nâu hổ phách)</b></p>
                    <p>🔥 Thời gian thắp ấm: <b>~15 giờ liên tục</b></p>
                    <p>🏡 Thơm dịu vừa vặn: <b>Phòng 20 - 60m²</b></p>
                </div>

                <div class="space-y-2">
                    <button id="qv-btn-add" onclick="" class="w-full bg-[#1C1917] hover:bg-[#C85A17] text-white py-3.5 text-xs tracking-wide font-semibold transition-colors rounded-full">
                        THÊM VÀO GIỎ HÀNG
                    </button>
                    <div class="grid grid-cols-2 gap-2 text-[11px]">
                        <a id="qv-link-detail" href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="py-2.5 px-3 rounded-full border border-[#F2ECE4] hover:border-[#1C1917] text-[#1C1917] font-semibold text-center transition-colors">
                            CHI TIẾT SẢN PHẨM
                        </a>
                        <a href="<?php echo esc_url( ! empty( $social_links['shopee'] ) ? $social_links['shopee'] : 'https://shopee.vn/touchie.vn?categoryId=100636&entryPoint=ShopByPDP&itemId=52318657722&is_from_login=true' ); ?>" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-full bg-[#C85A17] hover:bg-[#B34D10] text-white font-semibold text-center transition-colors">
                            🛍️ Đặt trên Shopee
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 13. POPUP QUÉT MÃ VIETQR HOÀN TẤT ĐƠN HÀNG -->
<div id="qr-popup" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white max-w-sm w-full p-8 border border-[#F2ECE4] shadow-2xl text-center space-y-4 rounded-3xl">
        <span class="text-3xl block">💌</span>
        <h3 class="font-luxury text-3xl text-[#1C1917] font-medium">Đặt Hàng Thành Công</h3>
        <p class="text-xs text-[#6B5344]">Mã đơn hàng của quý khách: <span id="popup-order-id" class="font-bold text-[#1C1917]">TC2026</span></p>

        <div id="popup-qr-box" class="bg-[#FAF7F2] p-4 border border-[#F2ECE4] rounded-2xl">
            <p class="text-[11px] text-[#6B5344] mb-2">Bạn mở ứng dụng ngân hàng quét mã VietQR dưới đây nhé:</p>
            <img id="popup-qr-img" src="" alt="Mã VietQR" class="w-48 h-48 mx-auto shadow-sm border border-white object-contain rounded-xl">
            <p id="popup-amount" class="text-base font-bold text-[#C85A17] mt-2 font-luxury text-2xl">120.000₫</p>
            <div class="mt-3 pt-2.5 border-t border-[#F2ECE4] text-[11px] text-[#3D2B1F] space-y-0.5 text-left bg-white p-2.5 rounded-xl border border-[#F2ECE4]">
                <p>🏦 Ngân hàng: <b>ACB (Á Châu)</b></p>
                <p>💳 Số tài khoản: <b class="text-[#C85A17] tracking-wider font-mono text-xs">27258741</b></p>
                <p>👤 Chủ tài khoản: <b>DOAN NGOC MINH CHAU</b></p>
            </div>
        </div>

        <div class="bg-[#FFF8E5] p-3 rounded-2xl border border-[#FFE082] text-left text-[11px] text-[#5D4037] space-y-1">
            <p class="font-semibold text-[#B76E00]">📸 Mẹo nhỏ cho bạn:</p>
            <p>Sau khi chuyển khoản, bạn nhớ lưu lại ảnh giao dịch nhé. Tụi mình sẽ kiểm tra với ngân hàng ACB và đóng gói nến gửi tới bạn ngay khi tiền về ví!</p>
        </div>

        <a id="popup-thankyou-link" href="<?php echo esc_url( home_url( '/hoan-tat-don-hang/' ) ); ?>" class="block text-xs text-[#C85A17] hover:underline font-semibold">
            Xem trang xác nhận đơn hàng chi tiết &rarr;
        </a>

        <button type="button" onclick="TouchieApp.closeQrPopup()" class="w-full bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs tracking-wide py-3.5 transition-colors font-semibold rounded-full">
            💛 Tôi Đã Chuyển Khoản Xong
        </button>
    </div>
</div>

<!-- 15. THÔNG BÁO CONCIERGE KÊNH ĐANG CẬP NHẬT (INSTAGRAM / TIKTOK) -->
<div id="touchie-channel-toast" class="fixed bottom-5 right-5 z-50 max-w-sm w-[calc(100%-2.5rem)] bg-[#1C1917] text-white p-5 rounded-2xl shadow-2xl border border-white/15 hidden">
    <div class="flex items-start justify-between gap-3">
        <div>
            <span class="text-xs tracking-wide text-[#D9822B] font-semibold">💌 Nhắn nhỏ từ Touchie Vietnam</span>
            <h4 id="channel-toast-title" class="font-luxury text-xl text-white mt-0.5" style="color: #FFFFFF !important;">Tụi mình đang dọn nhà mới nè ~</h4>
        </div>
        <button type="button" onclick="TouchieApp.closeChannelToast()" class="text-white/60 hover:text-white text-xl leading-none p-1">&times;</button>
    </div>
    <p id="channel-toast-desc" class="text-xs text-white/80 mt-2 leading-relaxed font-normal">
        Ngôi nhà nhỏ trên kênh này đang được tụi mình trang hoàng thêm chút nến thơm. Bạn ghé chơi Facebook Fanpage hoặc đặt nến trên Shopee cùng Touchie trước nha!
    </p>
    <div class="mt-4 pt-3 border-t border-white/10 flex flex-wrap items-center gap-2 text-xs">
        <a href="<?php echo esc_url( ! empty( $social_links['facebook'] ) ? $social_links['facebook'] : 'https://www.facebook.com/touchievietnam' ); ?>" target="_blank" rel="noopener noreferrer" class="flex-1 text-center py-2 px-3 rounded-full bg-white/10 hover:bg-white/20 text-white font-semibold transition-colors">
            Ghé Facebook &rarr;
        </a>
        <a href="<?php echo esc_url( ! empty( $social_links['shopee'] ) ? $social_links['shopee'] : 'https://shopee.vn/touchie.vn?categoryId=100636&entryPoint=ShopByPDP&itemId=52318657722&is_from_login=true' ); ?>" target="_blank" rel="noopener noreferrer" class="flex-1 text-center py-2 px-3 rounded-full bg-[#C85A17] hover:bg-[#B34D10] text-white font-bold transition-colors">
            Đặt trên Shopee &rarr;
        </a>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
