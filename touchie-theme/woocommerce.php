<?php
/**
 * Touchie Vietnam WooCommerce Boutique Template
 *
 * @package Touchie_Theme
 * @version 1.0.3
 */

get_header();

$current_cat = is_product_category() ? get_queried_object()->slug : '';
?>

<main id="primary" class="site-main py-10 md:py-16 bg-[#FAF7F2]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        <?php if ( is_shop() || is_product_category() || is_product_taxonomy() ) : ?>
            
            <!-- 1. BOUTIQUE SHOP HEADER BANNER -->
            <div class="mb-10 text-center max-w-3xl mx-auto">
                <span class="text-[11px] uppercase tracking-[0.25em] text-[#C85A17] font-medium bg-[#F2ECE4] px-3.5 py-1 rounded-full border border-[#F2ECE4]">
                    Artisanal Candles Collection
                </span>
                <h1 class="font-luxury text-3xl sm:text-5xl text-[#1C1917] mt-3 mb-4">
                    <?php
                    if ( is_product_category() ) {
                        single_term_title();
                    } else {
                        esc_html_e( 'Cửa Hàng Nến Thơm Nghệ Thuật', 'touchie-theme' );
                    }
                    ?>
                </h1>
                <p class="text-sm md:text-base text-[#6B5344] font-light leading-relaxed">
                    Được đổ tay thủ công từ 100% sáp cọ và sáp đậu nành thiên nhiên. Khói sạch an toàn, lưu hương êm ái cùng tinh dầu cao cấp chuẩn quốc tế IFRA.
                </p>
            </div>

            <!-- 2. SITEMAP CATEGORY TABS -->
            <div class="mb-8 border-b border-[#F2ECE4] pb-4">
                <div class="flex items-center justify-center flex-wrap gap-2 sm:gap-3 text-xs uppercase tracking-wider font-medium">
                    <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" 
                       class="px-4 py-2 rounded-full border transition-all duration-200 <?php echo empty( $current_cat ) ? 'bg-[#1C1917] text-white border-[#1C1917] shadow-sm' : 'bg-white text-[#6B5344] border-[#F2ECE4] hover:border-[#1C1917] hover:text-[#1C1917]'; ?>">
                        Tất Cả Sản Phẩm
                    </a>
                    <a href="<?php echo esc_url( home_url( '/danh-muc/nen-hu-don/' ) ); ?>" 
                       class="px-4 py-2 rounded-full border transition-all duration-200 <?php echo $current_cat === 'nen-hu-don' ? 'bg-[#1C1917] text-white border-[#1C1917] shadow-sm' : 'bg-white text-[#6B5344] border-[#F2ECE4] hover:border-[#1C1917] hover:text-[#1C1917]'; ?>">
                        Nến Hũ Đơn (100gr)
                    </a>
                    <a href="<?php echo esc_url( home_url( '/danh-muc/set-qua-tang/' ) ); ?>" 
                       class="px-4 py-2 rounded-full border transition-all duration-200 <?php echo $current_cat === 'set-qua-tang' ? 'bg-[#1C1917] text-white border-[#1C1917] shadow-sm' : 'bg-white text-[#6B5344] border-[#F2ECE4] hover:border-[#1C1917] hover:text-[#1C1917]'; ?>">
                        Set Quà Tặng Cao Cấp
                    </a>
                    <a href="<?php echo esc_url( home_url( '/danh-muc/combo-tiet-kiem/' ) ); ?>" 
                       class="px-4 py-2 rounded-full border transition-all duration-200 <?php echo $current_cat === 'combo-tiet-kiem' ? 'bg-[#1C1917] text-white border-[#1C1917] shadow-sm' : 'bg-white text-[#6B5344] border-[#F2ECE4] hover:border-[#1C1917] hover:text-[#1C1917]'; ?>">
                        Combo Tiết Kiệm
                    </a>
                    <a href="<?php echo esc_url( home_url( '/danh-muc/phu-kien-nen/' ) ); ?>" 
                       class="px-4 py-2 rounded-full border transition-all duration-200 <?php echo $current_cat === 'phu-kien-nen' ? 'bg-[#1C1917] text-white border-[#1C1917] shadow-sm' : 'bg-white text-[#6B5344] border-[#F2ECE4] hover:border-[#1C1917] hover:text-[#1C1917]'; ?>">
                        Phụ Kiện Nến
                    </a>
                </div>
            </div>

            <!-- 3. STORE VALUE PROMISES -->
            <div class="mb-10 bg-white border border-[#F2ECE4] p-4 sm:p-5 rounded-sm shadow-sm grid grid-cols-1 sm:grid-cols-3 gap-4 text-center text-xs text-[#3D2B1F]">
                <div class="flex items-center justify-center gap-2">
                    <span class="text-[#C85A17]">✦</span>
                    <span><b>Freeship toàn quốc</b> từ 399.000₫</span>
                </div>
                <div class="flex items-center justify-center gap-2 border-y sm:border-y-0 sm:border-x border-[#F2ECE4] py-2 sm:py-0">
                    <span class="text-[#C85A17]">✦</span>
                    <span><b>Đổi mới 100%</b> nếu nứt vỡ khi vận chuyển</span>
                </div>
                <div class="flex items-center justify-center gap-2">
                    <span class="text-[#C85A17]">✦</span>
                    <span><b>Tặng diêm dài vintage</b> & thiệp thảo mộc</span>
                </div>
            </div>

        <?php endif; ?>

        <!-- 4. WOOCOMMERCE MAIN CONTENT CONTAINER -->
        <div class="touchie-woocommerce-container bg-white border border-[#F2ECE4] p-6 sm:p-12 shadow-sm rounded-sm">
            <?php
            if ( function_exists( 'woocommerce_content' ) ) {
                woocommerce_content();
            } else {
                the_content();
            }
            ?>
        </div>

    </div>
</main>

<?php
get_footer();
