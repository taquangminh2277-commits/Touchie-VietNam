<?php
/**
 * Touchie Vietnam WooCommerce Boutique Template
 * Supports both Shop/Category Archive (Sitemap 2.2) and Single Product (Sitemap 2.3)
 *
 * @package Touchie_Theme
 * @version 1.3.0
 */

get_header();

$all_products     = touchie_get_all_catalog_products();
$visible_products = function_exists( 'touchie_get_visible_shop_products' ) ? touchie_get_visible_shop_products() : $all_products;
$freeship_min     = defined( 'TOUCHIE_FREESHIP_THRESHOLD' ) ? TOUCHIE_FREESHIP_THRESHOLD : 324000;
$freeship_fmt     = number_format( $freeship_min, 0, ',', '.' ) . '₫';
$current_cat      = is_product_category() ? get_queried_object()->slug : '';
$wc_social        = function_exists( 'touchie_get_social_links' ) ? touchie_get_social_links() : array();
$shopee_url       = ! empty( $wc_social['shopee'] ) ? $wc_social['shopee'] : 'https://shopee.vn/touchie.vn?categoryId=100636&entryPoint=ShopByPDP&itemId=52318657722&is_from_login=true';
?>

<main id="primary" class="site-main py-10 md:py-16 bg-[#FAF7F2]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        <?php if ( is_product() ) : ?>
            <?php
            // Determine current product slug and lookup rich Boutique data
            global $post;
            $prod_slug = $post ? $post->post_name : 'warm-orange';
            $prod      = isset( $all_products[ $prod_slug ] ) ? $all_products[ $prod_slug ] : $all_products['warm-orange'];
            $gallery   = ! empty( $prod['gallery'] ) ? $prod['gallery'] : array( $prod['image'] );
            ?>

            <?php if ( ! empty( $prod['hidden_in_shop'] ) ) : ?>
                <div class="max-w-xl mx-auto text-center bg-white border border-[#F2ECE4] p-8 sm:p-12 rounded-3xl shadow-sm space-y-4">
                    <span class="text-4xl block">🕯️</span>
                    <span class="text-xs tracking-wide text-[#C85A17] font-semibold uppercase">Đang cập nhật hình ảnh thực tế</span>
                    <h1 class="font-luxury text-2xl sm:text-4xl text-[#3D2B1F] font-extrabold"><?php echo esc_html( $prod['name'] ); ?></h1>
                    <p class="text-xs sm:text-sm text-[#6B5344] leading-relaxed">
                        Sản phẩm này đang được Touchie tạm ẩn khỏi cửa hàng để cập nhật bộ ảnh chụp thực tế mới nhất. Trong lúc chờ đợi, mời bạn khám phá các hũ nến thơm và hộp quà đang sẵn hàng nhé!
                    </p>
                    <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
                        <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs uppercase tracking-widest px-7 py-3.5 rounded-full font-semibold transition-colors">
                            Xem Cửa Hàng Nến Thơm &rarr;
                        </a>
                        <a href="https://zalo.me/0385315581" target="_blank" rel="noopener" class="border border-[#F2ECE4] hover:border-[#C85A17] text-[#1C1917] text-xs px-6 py-3.5 rounded-full font-semibold transition-colors">
                            💬 Hỏi Tư Vấn Qua Zalo
                        </a>
                    </div>
                </div>
            <?php else : ?>

            <!-- 1. BREADCRUMB -->
            <nav aria-label="Breadcrumb" class="mb-8 text-xs text-[#6B5344] flex flex-wrap items-center gap-2 uppercase tracking-wider">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#C85A17]">Trang Chủ</a>
                <span>/</span>
                <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="hover:text-[#C85A17]">Cửa Hàng</a>
                <span>/</span>
                <a href="<?php echo esc_url( home_url( '/danh-muc/' . $prod['cat_slug'] . '/' ) ); ?>" class="hover:text-[#C85A17]"><?php echo esc_html( $prod['cat_label'] ); ?></a>
                <span>/</span>
                <span class="text-[#1C1917] font-medium"><?php echo esc_html( $prod['name'] ); ?></span>
            </nav>

            <!-- 2. SINGLE PRODUCT MAIN SHOWCASE (SITEMAP 2.3) -->
            <div class="bg-white border border-[#F2ECE4] p-6 sm:p-10 lg:p-12 shadow-sm rounded-3xl">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">

                    <!-- Cột Trái: Thư viện ảnh sản phẩm (5 cols) -->
                    <div class="lg:col-span-5 space-y-4">
                        <div class="relative bg-[#FAF7F2] aspect-square border border-[#F2ECE4] overflow-hidden flex items-center justify-center rounded-2xl">
                            <span class="absolute top-4 left-4 z-10 bg-[#1C1917] text-white text-[10px] uppercase tracking-widest px-3.5 py-1 font-medium rounded-full shadow-sm">
                                <?php echo esc_html( $prod['badge'] ); ?>
                            </span>
                            <img id="single-main-img" src="<?php echo esc_url( $prod['image'] ); ?>" alt="<?php echo esc_attr( $prod['name'] ); ?>" width="900" height="900" fetchpriority="high" decoding="async" class="w-full h-full object-cover transition-all duration-500">
                        </div>

                        <!-- Thumbnails (Bo tròn xl) -->
                        <div class="grid grid-cols-3 gap-3">
                            <?php foreach ( $gallery as $idx => $g_img ) : ?>
                                <button type="button" onclick="document.getElementById('single-main-img').src='<?php echo esc_url( $g_img ); ?>'" class="bg-[#FAF7F2] aspect-square border border-[#F2ECE4] hover:border-[#C85A17] p-1 overflow-hidden transition-colors rounded-xl">
                                    <img src="<?php echo esc_url( $g_img ); ?>" alt="Thumbnail <?php echo intval( $idx + 1 ); ?>" class="w-full h-full object-cover rounded-lg">
                                </button>
                            <?php endforeach; ?>
                        </div>

                        <!-- Cam kết chất lượng dưới ảnh (Bo tròn 2xl) -->
                        <div class="bg-[#FAF7F2] border border-[#F2ECE4] p-5 space-y-2.5 text-xs text-[#3D2B1F] rounded-2xl">
                            <div class="flex items-center gap-2.5">
                                <span class="text-[#C85A17] font-bold">✓</span>
                                <span><b>Đổi trả 100% miễn phí</b> nếu nứt vỡ hũ khi vận chuyển</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <span class="text-[#C85A17] font-bold">✓</span>
                                <span><b>Đồng kiểm khi nhận hàng</b> trước khi thanh toán</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <span class="text-[#C85A17] font-bold">✓</span>
                                <span><b>Tặng kèm diêm gỗ dài vintage</b> & thiệp thảo mộc viết tay</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <span class="text-[#C85A17] font-bold">✓</span>
                                <span><b>Freeship toàn quốc</b> cho đơn từ <?php echo esc_html( $freeship_fmt ); ?> (Hỏa tốc 2H Hà Nội)</span>
                            </div>
                        </div>
                    </div>

                    <!-- Cột Phải: Thông tin cảm quan, Tháp hương & Nút mua (7 cols) -->
                    <div class="lg:col-span-7 flex flex-col justify-between space-y-6">
                        <div class="space-y-5">
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#F2ECE4] pb-4">
                                <span class="text-[11px] uppercase tracking-[0.25em] text-[#C85A17] font-semibold">
                                    <?php echo esc_html( $prod['category'] ); ?> • <?php echo esc_html( $prod['sub_title'] ); ?>
                                </span>
                                <span class="text-xs text-[#D9822B]">★★★★★ <span class="text-[#6B5344]">(4.9/5 • Đã bán 350+)</span></span>
                            </div>

                            <h1 class="font-luxury text-3xl sm:text-5xl text-[#3D2B1F] font-extrabold leading-tight tracking-tight">
                                <?php echo esc_html( $prod['name'] ); ?>
                            </h1>

                            <div class="flex items-baseline gap-3">
                                <span class="font-luxury text-3xl sm:text-4xl font-bold text-[#C85A17]">
                                    <?php echo number_format( $prod['price'], 0, ',', '.' ); ?>₫
                                </span>
                                <span class="text-sm text-[#6B5344] line-through">
                                    <?php echo number_format( $prod['regular_price'], 0, ',', '.' ); ?>₫
                                </span>
                                <span class="bg-[#C85A17]/10 text-[#C85A17] text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                                    Tiết kiệm <?php echo number_format( $prod['regular_price'] - $prod['price'], 0, ',', '.' ); ?>₫
                                </span>
                            </div>

                            <p class="text-sm text-[#3D2B1F] font-light leading-relaxed">
                                <?php echo esc_html( $prod['desc'] ); ?>
                            </p>

                            <!-- BẢNG PHÂN TẦNG MÙI HƯƠNG (FRAGRANCE PYRAMID - SITEMAP 2.3.2 - Bo tròn 2xl) -->
                            <div class="bg-[#FAF7F2] border border-[#F2ECE4] p-5 space-y-3.5 rounded-2xl">
                                <div class="flex items-center justify-between border-b border-[#F2ECE4] pb-2.5">
                                    <h2 class="font-luxury text-xl text-[#3D2B1F] font-extrabold tracking-tight">Bảng Phân Tầng Mùi Hương (Fragrance Pyramid)</h2>
                                    <span class="text-[11px] text-[#C85A17] font-medium bg-white px-2.5 py-0.5 rounded-full border border-[#F2ECE4]"><?php echo esc_html( $prod['tag'] ); ?></span>
                                </div>

                                <div class="grid grid-cols-1 gap-3 text-xs">
                                    <div class="bg-white p-3.5 border-l-2 border-[#C85A17] rounded-r-xl shadow-xs">
                                        <p class="text-[10px] uppercase tracking-wider text-[#6B5344] font-semibold">✦ Top Notes (Hương đầu - Cảm nhận trong 10 phút đầu)</p>
                                        <p class="text-[#1C1917] font-medium mt-0.5"><?php echo esc_html( $prod['top_note'] ); ?></p>
                                        <p class="text-[11px] text-[#6B5344] font-light mt-0.5"><?php echo esc_html( $prod['top_desc'] ); ?></p>
                                    </div>
                                    <div class="bg-white p-3.5 border-l-2 border-[#C5A880] rounded-r-xl shadow-xs">
                                        <p class="text-[10px] uppercase tracking-wider text-[#6B5344] font-semibold">✦ Heart Notes (Hương giữa - Tỏa hương chủ đạo khi sáp tan)</p>
                                        <p class="text-[#1C1917] font-medium mt-0.5"><?php echo esc_html( $prod['heart_note'] ); ?></p>
                                        <p class="text-[11px] text-[#6B5344] font-light mt-0.5"><?php echo esc_html( $prod['heart_desc'] ); ?></p>
                                    </div>
                                    <div class="bg-white p-3.5 border-l-2 border-[#3D2B1F] rounded-r-xl shadow-xs">
                                        <p class="text-[10px] uppercase tracking-wider text-[#6B5344] font-semibold">✦ Base Notes (Hương cuối - Đọng lại ấm áp trong không gian)</p>
                                        <p class="text-[#1C1917] font-medium mt-0.5"><?php echo esc_html( $prod['base_note'] ); ?></p>
                                        <p class="text-[11px] text-[#6B5344] font-light mt-0.5"><?php echo esc_html( $prod['base_desc'] ); ?></p>
                                    </div>
                                </div>
                            </div>

                            <!-- THÔNG SỐ KỸ THUẬT (TECHNICAL SPECS - SITEMAP 2.3.3 - Bo tròn 2xl) -->
                            <div class="border border-[#F2ECE4] p-5 bg-white rounded-2xl">
                                <h3 class="font-luxury text-lg text-[#3D2B1F] font-bold mb-3 pb-2 border-b border-[#F2ECE4]">Thông Số Kỹ Thuật Chi Tiết</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-2.5 gap-x-6 text-xs text-[#3D2B1F]">
                                    <div class="flex justify-between border-b border-[#F2ECE4]/60 pb-1.5">
                                        <span class="text-[#6B5344]">Trọng lượng / Quy cách:</span>
                                        <b class="text-[#1C1917] text-right"><?php echo esc_html( $prod['weight'] ); ?></b>
                                    </div>
                                    <div class="flex justify-between border-b border-[#F2ECE4]/60 pb-1.5">
                                        <span class="text-[#6B5344]">Thành phần sáp:</span>
                                        <b class="text-[#1C1917] text-right"><?php echo esc_html( $prod['wax_type'] ); ?></b>
                                    </div>
                                    <div class="flex justify-between border-b border-[#F2ECE4]/60 pb-1.5">
                                        <span class="text-[#6B5344]">Loại bấc nến:</span>
                                        <b class="text-[#1C1917] text-right"><?php echo esc_html( $prod['wick_type'] ); ?></b>
                                    </div>
                                    <div class="flex justify-between border-b border-[#F2ECE4]/60 pb-1.5">
                                        <span class="text-[#6B5344]">Thời gian thắp sáng:</span>
                                        <b class="text-[#1C1917] text-right"><?php echo esc_html( $prod['burn_time'] ); ?></b>
                                    </div>
                                    <div class="flex justify-between border-b border-[#F2ECE4]/60 pb-1.5">
                                        <span class="text-[#6B5344]">Diện tích phòng đề xuất:</span>
                                        <b class="text-[#1C1917] text-right"><?php echo esc_html( $prod['room_size'] ); ?></b>
                                    </div>
                                    <div class="flex justify-between border-b border-[#F2ECE4]/60 pb-1.5">
                                        <span class="text-[#6B5344]">Độ tỏa hương:</span>
                                        <b class="text-[#C85A17] text-right"><?php echo esc_html( $prod['scent_strength'] ); ?> (Dịu nhẹ thư giãn)</b>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CỤM NÚT MUA HÀNG KÉP (SITEMAP 2.3.4 - Bo tròn full) -->
                        <div class="pt-4 border-t border-[#F2ECE4] space-y-3">
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                                <!-- Chọn số lượng (Bo tròn full) -->
                                <div class="flex items-center justify-between border border-[#F2ECE4] bg-[#FAF7F2] px-3.5 py-2 sm:w-32 rounded-full">
                                    <button type="button" onclick="var q=document.getElementById('single-qty'); if(parseInt(q.value)>1) q.value=parseInt(q.value)-1;" class="w-7 h-7 flex items-center justify-center text-sm font-bold text-[#1C1917] hover:text-[#C85A17]">-</button>
                                    <input id="single-qty" type="number" value="1" min="1" max="50" class="w-10 text-center bg-transparent text-xs font-semibold text-[#1C1917] focus:outline-none" readonly>
                                    <button type="button" onclick="var q=document.getElementById('single-qty'); q.value=parseInt(q.value)+1;" class="w-7 h-7 flex items-center justify-center text-sm font-bold text-[#1C1917] hover:text-[#C85A17]">+</button>
                                </div>

                                <!-- Nút Thêm Vào Giỏ (Bo tròn full) -->
                                <button type="button" onclick="TouchieApp.addToCartWithQty('<?php echo esc_js( $prod['name'] ); ?>', <?php echo esc_js( $prod['price'] ); ?>, '<?php echo esc_url( $prod['image'] ); ?>', parseInt(document.getElementById('single-qty').value||1), false)" class="flex-1 bg-[#1C1917] hover:bg-[#3D2B1F] text-white text-xs uppercase tracking-[0.18em] font-medium py-4 px-6 transition-colors rounded-full shadow-sm hover:shadow-md">
                                    Thêm Vào Giỏ Hàng
                                </button>

                                <!-- Nút Mua Ngay Bằng VietQR (Bo tròn full) -->
                                <button type="button" onclick="TouchieApp.addToCartWithQty('<?php echo esc_js( $prod['name'] ); ?>', <?php echo esc_js( $prod['price'] ); ?>, '<?php echo esc_url( $prod['image'] ); ?>', parseInt(document.getElementById('single-qty').value||1), true)" class="flex-1 bg-[#C85A17] hover:bg-[#AF4B0E] text-white text-xs uppercase tracking-[0.18em] font-medium py-4 px-6 transition-colors shadow-md rounded-full hover:shadow-lg">
                                    ✦ Mua Ngay Bằng VietQR
                                </button>
                            </div>

                            <!-- Nút Đặt Mua Trên Gian Hàng Shopee Đang Mở Bán -->
                            <a href="<?php echo esc_url( $shopee_url ); ?>" target="_blank" rel="noopener noreferrer" class="w-full py-3.5 px-6 rounded-full border-2 border-[#C85A17] bg-[#FAF7F2] hover:bg-[#C85A17] text-[#C85A17] hover:text-white text-xs uppercase tracking-[0.15em] font-semibold flex items-center justify-center gap-2 transition-all">
                                <span>🛍️ Đặt Mua Sản Phẩm Này Trên Gian Hàng Shopee Chính Thức &rarr;</span>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            <!-- 3. SẢN PHẨM GỢI Ý MUA KÈM (CROSS-SELL - SITEMAP 2.3.6) -->
            <section class="mt-14 pt-12 border-t border-[#F2ECE4]">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8">
                    <div>
                        <span class="text-[11px] uppercase tracking-[0.25em] text-[#C85A17] font-medium">Complete Your Ritual</span>
                        <h2 class="font-luxury text-2xl sm:text-4xl text-[#3D2B1F] mt-1 font-extrabold tracking-tight">Gợi Ý Mua Kèm & Combo Tiết Kiệm</h2>
                    </div>
                    <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="text-xs uppercase tracking-widest text-[#1C1917] hover:text-[#C85A17] font-medium mt-2 sm:mt-0">
                        Xem toàn bộ cửa hàng &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php
                    // Gợi ý mua kèm chuẩn 100% các nến thơm và combo có sẵn ảnh thật theo Brief
                    $cross_keys = array( 'warm-orange', 'creamy-butter', 'combo-2-hu-tu-chon' );
                    if ( $prod_slug === 'warm-orange' ) {
                        $cross_keys = array( 'creamy-butter', 'orchid-veil', 'combo-2-hu-tu-chon' );
                    } elseif ( $prod_slug === 'creamy-butter' ) {
                        $cross_keys = array( 'warm-orange', 'orchid-veil', 'combo-2-hu-tu-chon' );
                    } elseif ( $prod_slug === 'orchid-veil' ) {
                        $cross_keys = array( 'warm-orange', 'creamy-butter', 'combo-2-hu-tu-chon' );
                    } elseif ( $prod_slug === 'giftset-trio' ) {
                        $cross_keys = array( 'warm-orange', 'creamy-butter', 'combo-2-hu-tu-chon' );
                    } elseif ( $prod_slug === 'combo-2-hu-tu-chon' ) {
                        $cross_keys = array( 'warm-orange', 'creamy-butter', 'giftset-trio' );
                    }

                    foreach ( $cross_keys as $ckey ) :
                        if ( ! isset( $all_products[ $ckey ] ) ) {
                            continue;
                        }
                        $cprod = $all_products[ $ckey ];
                        ?>
                        <div class="bg-white border border-[#F2ECE4] p-5 flex flex-col justify-between hover:border-[#C5A880] transition-all rounded-2xl shadow-xs">
                            <div>
                                <div class="flex items-center gap-4">
                                    <a href="<?php echo esc_url( home_url( '/san-pham/' . $cprod['id'] . '/' ) ); ?>" class="w-20 h-20 bg-[#FAF7F2] border border-[#F2ECE4] shrink-0 overflow-hidden rounded-xl">
                                        <img src="<?php echo esc_url( $cprod['image'] ); ?>" alt="<?php echo esc_attr( $cprod['name'] ); ?>" class="w-full h-full object-cover">
                                    </a>
                                    <div>
                                        <span class="text-[10px] uppercase tracking-wider text-[#C85A17] font-semibold"><?php echo esc_html( $cprod['badge'] ); ?></span>
                                        <h3 class="font-luxury text-lg text-[#3D2B1F] font-bold leading-snug">
                                            <a href="<?php echo esc_url( home_url( '/san-pham/' . $cprod['id'] . '/' ) ); ?>" class="hover:text-[#C85A17]">
                                                <?php echo esc_html( $cprod['short_name'] ); ?>
                                            </a>
                                        </h3>
                                        <div class="flex items-baseline gap-2 mt-1">
                                            <span class="text-sm font-semibold text-[#1C1917]"><?php echo number_format( $cprod['price'], 0, ',', '.' ); ?>₫</span>
                                            <span class="text-[11px] text-[#6B5344] line-through"><?php echo number_format( $cprod['regular_price'], 0, ',', '.' ); ?>₫</span>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-xs text-[#6B5344] font-light mt-3 line-clamp-2">
                                    <?php echo esc_html( $cprod['desc'] ); ?>
                                </p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-[#F2ECE4] flex items-center justify-between gap-2">
                                <a href="<?php echo esc_url( home_url( '/san-pham/' . $cprod['id'] . '/' ) ); ?>" class="text-[11px] uppercase tracking-wider text-[#6B5344] hover:text-[#1C1917]">Xem chi tiết</a>
                                <button type="button" onclick="TouchieApp.addToCart('<?php echo esc_js( $cprod['name'] ); ?>', <?php echo esc_js( $cprod['price'] ); ?>, '<?php echo esc_url( $cprod['image'] ); ?>')" class="bg-[#1C1917] hover:bg-[#C85A17] text-white text-[11px] uppercase tracking-wider px-4 py-2 transition-colors rounded-full">
                                    + Mua Kèm
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

        <?php else : ?>
            
            <!-- =========================================================================
                 TRANG CỬA HÀNG & BỘ SƯU TẬP (/cua-hang/ & /danh-muc/... - SITEMAP 2.2)
                 ========================================================================= -->

            <!-- 1. BOUTIQUE SHOP HEADER BANNER -->
            <div class="mb-10 text-center max-w-3xl mx-auto">
                <span class="text-[11px] uppercase tracking-[0.25em] text-[#C85A17] font-medium bg-[#F2ECE4] px-3.5 py-1 rounded-full border border-[#F2ECE4]">
                    Artisanal Candles & Gifting Collection
                </span>
                <h1 class="font-luxury text-3xl sm:text-5xl text-[#3D2B1F] font-extrabold mt-3 mb-4 tracking-tight">
                    <?php
                    if ( is_product_category() ) {
                        $cat_titles = array(
                            'nen-hu-don'      => 'Nến Hũ Đơn 100gr Signature',
                            'set-qua-tang'    => 'Set Quà Tặng Cao Cấp',
                            'combo-tiet-kiem' => 'Combo 2 Hũ Tự Chọn Tiết Kiệm',
                            'phu-kien-nen'    => 'Phụ Kiện Chăm Sóc Nến Nghệ Thuật',
                        );
                        echo isset( $cat_titles[ $current_cat ] ) ? esc_html( $cat_titles[ $current_cat ] ) : single_term_title( '', false );
                    } else {
                        esc_html_e( 'Cửa Hàng Nến Thơm Nghệ Thuật', 'touchie-theme' );
                    }
                    ?>
                </h1>
                <p class="text-sm md:text-base text-[#6B5344] font-light leading-relaxed">
                    Được đổ tay thủ công từ 100% sáp cọ và sáp đậu nành thiên nhiên. Khói sạch an toàn, lưu hương êm ái cùng tinh dầu tự nhiên nhập khẩu dịu nhẹ.
                </p>
            </div>

            <!-- 2. SITEMAP CATEGORY TABS (LỌC THEO DÒNG SẢN PHẨM) -->
            <?php
            $cat_counts = array(
                'nen-hu-don'      => 0,
                'set-qua-tang'    => 0,
                'combo-tiet-kiem' => 0,
                'phu-kien-nen'    => 0,
            );
            foreach ( $visible_products as $vp ) {
                if ( isset( $vp['cat_slug'], $cat_counts[ $vp['cat_slug'] ] ) ) {
                    $cat_counts[ $vp['cat_slug'] ]++;
                }
            }
            ?>
            <div class="mb-6 border-b border-[#F2ECE4] pb-4">
                <div class="flex items-center justify-center flex-wrap gap-2 sm:gap-3 text-xs uppercase tracking-wider font-medium">
                    <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" 
                       class="px-4 py-2.5 rounded-full border transition-all duration-200 <?php echo empty( $current_cat ) ? 'bg-[#1C1917] text-white border-[#1C1917] shadow-sm' : 'bg-white text-[#6B5344] border-[#F2ECE4] hover:border-[#1C1917] hover:text-[#1C1917]'; ?>">
                        Tất Cả Sản Phẩm (<?php echo count( $visible_products ); ?>)
                    </a>
                    <?php if ( $cat_counts['nen-hu-don'] > 0 ) : ?>
                    <a href="<?php echo esc_url( home_url( '/danh-muc/nen-hu-don/' ) ); ?>" 
                       class="px-4 py-2.5 rounded-full border transition-all duration-200 <?php echo $current_cat === 'nen-hu-don' ? 'bg-[#1C1917] text-white border-[#1C1917] shadow-sm' : 'bg-white text-[#6B5344] border-[#F2ECE4] hover:border-[#1C1917] hover:text-[#1C1917]'; ?>">
                        Nến Hũ Đơn 100gr (<?php echo intval( $cat_counts['nen-hu-don'] ); ?>)
                    </a>
                    <?php endif; ?>
                    <?php if ( $cat_counts['set-qua-tang'] > 0 ) : ?>
                    <a href="<?php echo esc_url( home_url( '/danh-muc/set-qua-tang/' ) ); ?>" 
                       class="px-4 py-2.5 rounded-full border transition-all duration-200 <?php echo $current_cat === 'set-qua-tang' ? 'bg-[#1C1917] text-white border-[#1C1917] shadow-sm' : 'bg-white text-[#6B5344] border-[#F2ECE4] hover:border-[#1C1917] hover:text-[#1C1917]'; ?>">
                        Set Quà Tặng (<?php echo intval( $cat_counts['set-qua-tang'] ); ?>)
                    </a>
                    <?php endif; ?>
                    <?php if ( $cat_counts['combo-tiet-kiem'] > 0 ) : ?>
                    <a href="<?php echo esc_url( home_url( '/danh-muc/combo-tiet-kiem/' ) ); ?>" 
                       class="px-4 py-2.5 rounded-full border transition-all duration-200 <?php echo $current_cat === 'combo-tiet-kiem' ? 'bg-[#1C1917] text-white border-[#1C1917] shadow-sm' : 'bg-white text-[#6B5344] border-[#F2ECE4] hover:border-[#1C1917] hover:text-[#1C1917]'; ?>">
                        Combo Tiết Kiệm (<?php echo intval( $cat_counts['combo-tiet-kiem'] ); ?>)
                    </a>
                    <?php endif; ?>
                    <?php if ( $cat_counts['phu-kien-nen'] > 0 ) : ?>
                    <a href="<?php echo esc_url( home_url( '/danh-muc/phu-kien-nen/' ) ); ?>" 
                       class="px-4 py-2.5 rounded-full border transition-all duration-200 <?php echo $current_cat === 'phu-kien-nen' ? 'bg-[#1C1917] text-white border-[#1C1917] shadow-sm' : 'bg-white text-[#6B5344] border-[#F2ECE4] hover:border-[#1C1917] hover:text-[#1C1917]'; ?>">
                        Phụ Kiện Nến (<?php echo intval( $cat_counts['phu-kien-nen'] ); ?>)
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 3. BỘ LỌC THÔNG MINH (SMART FILTERS: NỐT HƯƠNG & MỨC GIÁ - SITEMAP 2.2 - Bo tròn) -->
            <div class="mb-8 bg-white border border-[#F2ECE4] p-4 sm:p-5 shadow-sm flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 text-xs rounded-2xl">
                <!-- Lọc theo nốt hương -->
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-[#6B5344] uppercase tracking-wider font-semibold mr-1">Lọc nốt hương:</span>
                    <button type="button" onclick="TouchieApp.filterShop('scent', 'all', this)" class="shop-scent-btn active bg-[#1C1917] text-white px-3.5 py-1.5 rounded-full border border-[#1C1917] transition-colors">
                        Tất cả
                    </button>
                    <button type="button" onclick="TouchieApp.filterShop('scent', 'wood', this)" class="shop-scent-btn bg-[#FAF7F2] text-[#3D2B1F] hover:border-[#C85A17] px-3.5 py-1.5 rounded-full border border-[#F2ECE4] transition-colors">
                        🍊 Hương Gỗ Ấm
                    </button>
                    <button type="button" onclick="TouchieApp.filterShop('scent', 'gourmand', this)" class="shop-scent-btn bg-[#FAF7F2] text-[#3D2B1F] hover:border-[#C85A17] px-3.5 py-1.5 rounded-full border border-[#F2ECE4] transition-colors">
                        🧁 Hương Ngọt Béo
                    </button>
                    <button type="button" onclick="TouchieApp.filterShop('scent', 'floral', this)" class="shop-scent-btn bg-[#FAF7F2] text-[#3D2B1F] hover:border-[#C85A17] px-3.5 py-1.5 rounded-full border border-[#F2ECE4] transition-colors">
                        🪻 Hương Hoa Thanh Khiết
                    </button>
                </div>

                <!-- Lọc theo mức giá -->
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-[#6B5344] uppercase tracking-wider font-semibold mr-1">Lọc theo giá:</span>
                    <button type="button" onclick="TouchieApp.filterShop('price', 'all', this)" class="shop-price-btn active bg-[#1C1917] text-white px-3.5 py-1.5 rounded-full border border-[#1C1917] transition-colors">
                        Mọi mức giá
                    </button>
                    <button type="button" onclick="TouchieApp.filterShop('price', 'under200', this)" class="shop-price-btn bg-[#FAF7F2] text-[#3D2B1F] hover:border-[#C85A17] px-3.5 py-1.5 rounded-full border border-[#F2ECE4] transition-colors">
                        Dưới 200k
                    </button>
                    <button type="button" onclick="TouchieApp.filterShop('price', '200to500', this)" class="shop-price-btn bg-[#FAF7F2] text-[#3D2B1F] hover:border-[#C85A17] px-3.5 py-1.5 rounded-full border border-[#F2ECE4] transition-colors">
                        200k – 500k
                    </button>
                </div>
            </div>

            <!-- 4. LƯỚI SẢN PHẨM BOUTIQUE (3 CỘT CHUẨN RESPONSIVE - SITEMAP 2.2 - Bo tròn [24px]) -->
            <?php
            $rendered_shop_cards = 0;
            ?>
            <div id="touchie-shop-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                foreach ( $visible_products as $key => $prod ) :
                    // If viewing a specific category archive, filter server-side by cat_slug
                    if ( ! empty( $current_cat ) && $prod['cat_slug'] !== $current_cat ) {
                        continue;
                    }
                    $rendered_shop_cards++;
                    ?>
                    <article class="touchie-shop-card group bg-white border border-[#F2ECE4] p-5 sm:p-6 flex flex-col justify-between h-full hover:border-[#C85A17]/50 hover:shadow-xl transition-all duration-300 rounded-[24px]"
                             data-scent="<?php echo esc_attr( $prod['scent_group'] ); ?>"
                             data-price="<?php echo esc_attr( $prod['price_group'] ); ?>">
                        <div>
                            <!-- Hình ảnh & Nút Xem Nhanh (Quick View - Bo tròn 2xl & full) -->
                            <div class="relative bg-[#FAF7F2] aspect-square overflow-hidden flex items-center justify-center border border-[#F2ECE4]/60 rounded-2xl">
                                <span class="absolute top-3 left-3 z-10 bg-[#1C1917] text-white text-[9px] uppercase tracking-widest px-3 py-1 font-medium rounded-full shadow-sm">
                                    <?php echo esc_html( $prod['badge'] ); ?>
                                </span>

                                <a href="<?php echo esc_url( home_url( '/san-pham/' . $prod['id'] . '/' ) ); ?>" class="w-full h-full block">
                                    <img src="<?php echo esc_url( $prod['image'] ); ?>" alt="<?php echo esc_attr( $prod['name'] ); ?>" width="900" height="900" loading="lazy" decoding="async" class="w-full h-full object-cover transition-all duration-700 group-hover:scale-105">
                                </a>

                                <button type="button" onclick="TouchieApp.openQuickView('<?php echo esc_attr( $key ); ?>')" class="absolute bottom-3 left-3 right-3 bg-white/95 backdrop-blur-sm text-[#1C1917] text-[11px] uppercase tracking-wider font-medium py-2.5 opacity-0 group-hover:opacity-100 transition-opacity duration-300 border border-[#F2ECE4] hover:bg-[#1C1917] hover:text-white rounded-full shadow-sm">
                                    Xem Nhanh (Quick View)
                                </button>
                            </div>

                            <!-- Thông tin sản phẩm -->
                            <div class="mt-5 text-center">
                                <span class="text-[10px] uppercase tracking-[0.22em] text-[#C85A17] font-medium">
                                    <?php echo esc_html( $prod['cat_label'] ); ?>
                                </span>
                                <h2 class="font-luxury text-2xl text-[#3D2B1F] mt-1 font-bold">
                                    <a href="<?php echo esc_url( home_url( '/san-pham/' . $prod['id'] . '/' ) ); ?>" class="hover:text-[#C85A17] transition-colors">
                                        <?php echo esc_html( $prod['short_name'] ); ?>
                                    </a>
                                </h2>
                                <p class="text-xs text-[#6B5344] mt-1.5 font-light line-clamp-2 min-h-[2.25rem] leading-relaxed">
                                    <?php echo esc_html( $prod['desc'] ); ?>
                                </p>

                                <div class="mt-4 py-2 border border-[#F2ECE4]/70 bg-[#FAF7F2]/60 rounded-xl text-[11px] text-[#3D2B1F] flex items-center justify-center gap-1.5">
                                    <span class="text-[#6B5344]">Điểm nhấn:</span>
                                    <b class="font-medium text-[#1C1917]"><?php echo esc_html( $prod['tag'] ); ?></b>
                                </div>

                                <div class="mt-3.5 flex items-center justify-center gap-2">
                                    <span class="font-medium text-lg text-[#1C1917]"><?php echo number_format( $prod['price'], 0, ',', '.' ); ?>₫</span>
                                    <span class="text-xs text-[#6B5344] line-through"><?php echo number_format( $prod['regular_price'], 0, ',', '.' ); ?>₫</span>
                                </div>
                            </div>
                        </div>

                        <!-- Cụm nút: Chi tiết, Mua ngay & Shopee (Nút bo tròn full) -->
                        <div class="mt-5 space-y-2">
                            <div class="grid grid-cols-12 gap-2">
                                <a href="<?php echo esc_url( home_url( '/san-pham/' . $prod['id'] . '/' ) ); ?>" class="col-span-4 border border-[#F2ECE4] hover:border-[#1C1917] text-[#1C1917] text-[11px] uppercase tracking-wider py-3 flex items-center justify-center transition-colors font-medium rounded-full">
                                    Chi Tiết
                                </a>
                                <button type="button" onclick="TouchieApp.addToCart('<?php echo esc_js( $prod['name'] ); ?>', <?php echo esc_js( $prod['price'] ); ?>, '<?php echo esc_url( $prod['image'] ); ?>')" class="col-span-8 bg-[#1C1917] hover:bg-[#C85A17] text-white text-[11px] uppercase tracking-[0.15em] py-3 transition-colors font-medium rounded-full shadow-sm hover:shadow-md">
                                    + Mua Ngay
                                </button>
                            </div>
                            <a href="<?php echo esc_url( $shopee_url ); ?>" target="_blank" rel="noopener noreferrer" class="w-full py-2 px-3 rounded-full border border-[#C85A17]/30 bg-[#FAF7F2] hover:bg-[#C85A17] text-[#C85A17] hover:text-white text-[11px] font-semibold text-center block transition-colors">
                                🛍️ Mua Trên Gian Hàng Shopee
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ( 0 === $rendered_shop_cards ) : ?>
                <div class="text-center py-12 bg-white border border-[#F2ECE4] mt-6 p-8 rounded-2xl space-y-3">
                    <span class="text-3xl block">🕯️</span>
                    <h2 class="font-luxury text-2xl text-[#3D2B1F] font-bold">Danh mục này đang được cập nhật ảnh thực tế</h2>
                    <p class="text-xs sm:text-sm text-[#6B5344] max-w-md mx-auto">Touchie đang hoàn thiện bộ ảnh chụp thật cho dòng sản phẩm này. Trong lúc chờ, mời bạn khám phá bộ sưu tập nến thơm &amp; set quà đang sẵn hàng nhé!</p>
                    <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="inline-block mt-2 bg-[#1C1917] text-white text-xs uppercase tracking-widest px-6 py-3 rounded-full hover:bg-[#C85A17] transition-colors font-semibold">
                        Khám Phá Tất Cả Sản Phẩm &rarr;
                    </a>
                </div>
            <?php endif; ?>

            <!-- Thông báo khi bộ lọc không khớp -->
            <div id="shop-empty-filter" class="hidden text-center py-12 bg-white border border-[#F2ECE4] mt-6 p-8 rounded-2xl">
                <p class="text-sm text-[#6B5344]">Không có sản phẩm nào khớp với bộ lọc hiện tại.</p>
                <button type="button" onclick="TouchieApp.resetShopFilters()" class="mt-4 bg-[#1C1917] text-white text-xs uppercase tracking-widest px-6 py-2.5 rounded-full hover:bg-[#C85A17] transition-colors">
                    Xem Tất Cả Sản Phẩm
                </button>
            </div>

            <!-- 5. CAM KẾT DỊCH VỤ BOUTIQUE (Bo tròn 2xl) -->
            <div class="mt-12 bg-white border border-[#F2ECE4] p-6 rounded-2xl shadow-sm grid grid-cols-1 sm:grid-cols-3 gap-4 text-center text-xs text-[#3D2B1F]">
                <div class="flex items-center justify-center gap-2">
                    <span class="text-[#C85A17]">✦</span>
                    <span><b>Freeship toàn quốc</b> từ <?php echo esc_html( $freeship_fmt ); ?></span>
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

    </div>
</main>

<?php
get_footer();
