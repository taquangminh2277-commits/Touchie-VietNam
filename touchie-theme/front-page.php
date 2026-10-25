<?php
/**
 * Touchie Vietnam Front Page Template
 * Version 1.4.0 - $10,000 Flagship Luxury Lighting & Editorial Motion Edition
 *
 * @package Touchie_Theme
 * @version 1.4.0
 */

get_header();

$products    = touchie_get_default_products();
$social_urls = function_exists( 'touchie_get_social_links' ) ? touchie_get_social_links() : array();
$shopee_url  = ! empty( $social_urls['shopee'] ) ? $social_urls['shopee'] : 'https://shopee.vn/touchie.vn?categoryId=100636&entryPoint=ShopByPDP&itemId=52318657722&is_from_login=true';
$scent_meters = array(
    'warm-orange'   => array( 'throw' => '88%', 'warmth' => '95%', 'longevity' => '90%' ),
    'creamy-butter' => array( 'throw' => '96%', 'warmth' => '98%', 'longevity' => '94%' ),
    'orchid-veil'   => array( 'throw' => '84%', 'warmth' => '78%', 'longevity' => '92%' ),
);
?>

<main id="primary" class="site-main relative z-10">

    <!-- 3. HERO SECTION (SENSORY CANDLELIGHT & CHROMATIC AURA STAGE) -->
    <section class="touchie-hero relative min-h-[82vh] md:min-h-[88vh] flex items-center justify-center overflow-hidden bg-[#F2ECE4]/40 border-b border-[#F2ECE4]">
        <!-- Texture background -->
        <div class="absolute inset-0 bg-[radial-gradient(#C5A880_1px,transparent_1px)] [background-size:28px_28px] opacity-20 pointer-events-none"></div>

        <!-- Living Chromatic Candlelight Aura Stage -->
        <div id="hero-ambient-aura" class="touchie-ambient-aura absolute -top-24 right-1/4 w-[28rem] h-[28rem] rounded-full"></div>

        <div class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center relative z-10">
            
            <!-- Cột Trái: Text Typography Ấm Áp & Dễ Thương -->
            <div class="lg:col-span-7 text-center lg:text-left space-y-6 lux-reveal is-visible">
                <div class="inline-flex flex-wrap items-center justify-center lg:justify-start gap-2.5">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 bg-[#F2ECE4] rounded-full border border-[#F2ECE4] text-xs font-semibold tracking-wide text-[#C85A17]">
                        <span>🌿</span>
                        <span>Tiệm nến thơm thủ công nhỏ xinh</span>
                    </div>
                    <button type="button" onclick="TouchieApp.toggleCandlelightMode()" class="candlelight-toggle-btn inline-flex items-center gap-1.5 px-3.5 py-1 bg-white hover:border-[#C85A17] rounded-full border border-[#F2ECE4] text-xs font-semibold tracking-wide text-[#3D2B1F] transition-all shadow-sm">
                        <span class="touchie-flame-badge">🕯️</span>
                        <span class="candlelight-label">✨ Bật góc nến đêm ấm áp</span>
                    </button>
                </div>

                <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-6xl font-luxury font-normal text-[#1C1917] leading-[1.14]">
                    Chạm vào bình yên <span class="italic font-normal text-[#C85A17]">sau một ngày dài chăm chỉ</span>.
                </h1>

                <p class="text-sm md:text-base text-[#6B5344] max-w-xl mx-auto lg:mx-0 font-normal leading-relaxed">
                    Từng hũ nến nhỏ được tụi mình tỉ mẩn đổ tay từ 100% sáp thực vật lành tính. Hương thơm dịu dàng như một cái ôm ấm áp, vỗ về căn phòng và tâm trí bạn mỗi tối.
                </p>

                <!-- 3 Thẻ cam kết nhanh (Pill Tags) dễ thương, thân thiện -->
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2 pt-2">
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white border border-[#E8DFD5] shadow-xs text-xs font-medium text-[#3D2B1F] hover:border-[#C85A17] hover:bg-[#FAF7F2] transition-all duration-300">
                        <span>🌱</span>
                        <span>100% Sáp thực vật lành tính</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white border border-[#E8DFD5] shadow-xs text-xs font-medium text-[#3D2B1F] hover:border-[#C85A17] hover:bg-[#FAF7F2] transition-all duration-300">
                        <span>🔥</span>
                        <span>Thắp ấm suốt 15 giờ</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white border border-[#E8DFD5] shadow-xs text-xs font-medium text-[#3D2B1F] hover:border-[#C85A17] hover:bg-[#FAF7F2] transition-all duration-300">
                        <span>☁️</span>
                        <span>Khói sạch dịu êm</span>
                    </span>
                </div>

                <!-- CTA Action Buttons -->
                <div class="pt-4 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="inline-flex items-center justify-center bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs tracking-wider font-semibold px-8 py-4 transition-all duration-300 shadow-md hover:shadow-lg rounded-full">
                        ✨ Dạo tiệm mùi hương
                    </a>
                    <a href="<?php echo esc_url( home_url( '/san-pham/giftset-trio/' ) ); ?>" class="inline-flex items-center justify-center border border-[#1C1917]/40 hover:border-[#C85A17] bg-white/70 hover:bg-white text-[#1C1917] text-xs tracking-wider font-semibold px-8 py-4 transition-all duration-300 rounded-full">
                        🎁 Rinh hộp quà 3 hũ (324k) &rarr;
                    </a>
                </div>
            </div>

            <!-- Cột Phải: Hình ảnh Hero Độc Bản + Hiệu Ứng Làn Hương & Đốm Sáng Hổ Phách -->
            <div class="lg:col-span-5 flex justify-center relative lux-reveal is-visible lux-stagger-2">
                <div class="relative max-w-sm sm:max-w-md w-full group">
                    <!-- Dynamic Breathing Candlelight Aura Behind Frame -->
                    <div class="touchie-ambient-aura absolute -inset-8 rounded-full"></div>

                    <!-- Floating Golden Micro-Embers (Hạt sáng hổ phách bay lên) -->
                    <span class="touchie-ember" style="left: 22%; bottom: 35%; --ember-duration: 5.8s; --ember-delay: 0s; --ember-drift: -16px;"></span>
                    <span class="touchie-ember" style="left: 48%; bottom: 42%; --ember-duration: 7.2s; --ember-delay: 1.2s; --ember-drift: 18px;"></span>
                    <span class="touchie-ember" style="left: 74%; bottom: 38%; --ember-duration: 6.4s; --ember-delay: 2.4s; --ember-drift: -12px;"></span>
                    <span class="touchie-ember" style="left: 35%; bottom: 55%; --ember-duration: 8.0s; --ember-delay: 0.7s; --ember-drift: 14px;"></span>
                    <span class="touchie-ember" style="left: 62%; bottom: 50%; --ember-duration: 6.1s; --ember-delay: 3.1s; --ember-drift: -20px;"></span>

                    <!-- Khung ảnh Gallery (Bo tròn mềm mại chuẩn Brief) -->
                    <div class="lux-card-glow relative bg-white p-4 sm:p-5 shadow-2xl border border-[#F2ECE4] rounded-[24px]">
                        <div class="overflow-hidden bg-[#FAF7F2] aspect-square flex items-center justify-center relative rounded-2xl">
                            <!-- SVG Botanical Scent Vapor Wisp Overlay -->
                            <svg class="touchie-vapor-wisp absolute top-4 left-1/2 -translate-x-1/2 w-32 h-32 z-10 opacity-30" viewBox="0 0 100 100" fill="none">
                                <path d="M50 90 C35 68, 65 45, 48 15" stroke="#D9822B" stroke-width="1.2" stroke-linecap="round" opacity="0.55"/>
                                <path d="M58 85 C70 60, 40 40, 56 10" stroke="#C5A880" stroke-width="0.9" stroke-linecap="round" opacity="0.4"/>
                            </svg>

                            <a id="hero-showcase-link" href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="w-full h-full block" title="Xem kỹ mùi hương này">
                                <img id="hero-showcase-img" src="<?php echo esc_url( touchie_img( 'warm-orange.png' ) ); ?>" alt="Touchie Signature Candle" class="w-full h-full object-cover filter contrast-[1.02] transition-all duration-700 group-hover:scale-105">
                            </a>
                            
                            <span id="hero-showcase-badge" class="absolute top-3 left-3 bg-[#1C1917]/90 text-white text-[10px] tracking-wide px-3 py-1 font-medium rounded-full shadow-sm pointer-events-none">
                                🍊 Mùi hương được thương nhất
                            </span>
                        </div>

                        <!-- Nhãn chú thích bên dưới ảnh (Bấm vào tên dẫn tới sản phẩm đang bán) -->
                        <div class="pt-4 flex items-center justify-between border-b border-[#F2ECE4] pb-3">
                            <div>
                                <p class="text-[11px] text-[#6B5344]">Hũ thủy tinh hổ phách nhỏ xinh (100gr)</p>
                                <a id="hero-showcase-title-link" href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="hover:text-[#C85A17] transition-colors inline-flex items-center gap-1.5">
                                    <span id="hero-showcase-title" class="font-luxury text-2xl font-medium text-[#1C1917] hover:text-[#C85A17]">Warm Orange</span>
                                    <span class="text-xs text-[#C85A17]">&rarr;</span>
                                </a>
                            </div>
                            <div class="text-right">
                                <span class="text-sm font-semibold text-[#C85A17]">120.000₫</span>
                                <p class="text-[10px] text-[#6B5344] line-through">150.000₫</p>
                            </div>
                        </div>

                        <!-- Tầng hương tích hợp cân đối bên dưới -->
                        <div class="pt-3 flex items-center justify-between text-xs bg-[#FAF7F2]/60 px-3.5 py-2 mt-2 border border-[#F2ECE4] rounded-xl">
                            <span class="text-[11px] text-[#C85A17] font-semibold">Hương thơm:</span>
                            <span id="hero-showcase-notes" class="font-serif font-medium text-[#1C1917]">Cam Chín Mọng • Gỗ Thông • Hổ Phách Ấm</span>
                        </div>

                        <!-- Bộ chuyển đổi ánh sáng & mùi hương trực tiếp trên Hero (Nút bo tròn) -->
                        <div class="mt-3 pt-2.5 border-t border-[#F2ECE4] flex items-center justify-between gap-1.5 text-[10px]">
                            <button type="button" onclick="TouchieApp.previewHeroScent('warm-orange')" class="hero-scent-pill flex-1 py-1.5 px-2 border border-[#C85A17] bg-[#FAF7F2] text-[#1C1917] font-semibold rounded-full text-center transition-all">
                                🍊 Warm Orange
                            </button>
                            <button type="button" onclick="TouchieApp.previewHeroScent('creamy-butter')" class="hero-scent-pill flex-1 py-1.5 px-2 border border-[#F2ECE4] hover:border-[#D9822B] text-[#6B5344] rounded-full text-center transition-all">
                                🧁 Creamy Butter
                            </button>
                            <button type="button" onclick="TouchieApp.previewHeroScent('orchid-veil')" class="hero-scent-pill flex-1 py-1.5 px-2 border border-[#F2ECE4] hover:border-[#8E7C93] text-[#6B5344] rounded-full text-center transition-all">
                                🪻 Orchid Veil
                            </button>
                        </div>

                        <!-- Nút Xem Chi Tiết & Mua Trên Shopee ngay trên thẻ Hero -->
                        <div class="mt-3 pt-2.5 border-t border-[#F2ECE4] grid grid-cols-2 gap-2 text-[11px]">
                            <a id="hero-showcase-cta" href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="py-2 px-3 rounded-full bg-[#1C1917] hover:bg-[#3D2B1F] text-white font-semibold text-center transition-colors">
                                Xem kỹ mùi này &rarr;
                            </a>
                            <a href="<?php echo esc_url( $shopee_url ); ?>" target="_blank" rel="noopener noreferrer" class="py-2 px-3 rounded-full bg-[#C85A17] hover:bg-[#B34D10] text-white font-semibold text-center transition-colors">
                                🛍️ Đặt trên Shopee
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- 4. 3 TRỤ CỘT CHẤT LƯỢNG (BRAND PHILOSOPHY & BOTANICAL TRUST) -->
    <section class="py-16 md:py-20 bg-white border-b border-[#F2ECE4]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-12 lux-reveal">
                <span class="text-xs tracking-wide text-[#C85A17] font-semibold">💛 Lời hứa nhỏ từ tụi mình</span>
                <h2 class="text-2xl md:text-4xl font-luxury font-normal text-[#1C1917] mt-1.5">Lành Tính Từ Thiên Nhiên, Ấm Áp Từ Đôi Tay</h2>
                <p class="text-xs md:text-sm text-[#6B5344] font-normal mt-2 leading-relaxed">
                    Mỗi hũ nến Touchie được tụi mình chăm chút từng chút một để bạn yên tâm thắp sáng mỗi tối mà không lo khói độc hay nồng gắt.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Trụ Cột 1: 100% Sáp Thực Vật -->
                <div class="lux-reveal lux-stagger-1 lux-card-glow bg-[#FAF7F2]/60 p-7 sm:p-8 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <div class="w-12 h-12 rounded-full bg-[#F2ECE4] flex items-center justify-center text-[#C85A17] mb-5 text-xl">
                            🌱
                        </div>
                        <h3 class="font-luxury text-xl sm:text-2xl text-[#1C1917] font-medium">100% Sáp Thực Vật Lành Tính</h3>
                        <p class="text-xs sm:text-[13px] text-[#6B5344] font-normal mt-3 leading-relaxed">Làm hoàn toàn từ sáp cọ và sáp đậu nành thiên nhiên. Không pha paraffin dầu mỏ, không khói đen, thật êm dịu cho giấc ngủ của bạn.</p>
                    </div>
                </div>

                <!-- Trụ Cột 2: 15 Giờ Thắp Sáng Êm -->
                <div class="lux-reveal lux-stagger-2 lux-card-glow bg-[#FAF7F2]/60 p-7 sm:p-8 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <div class="w-12 h-12 rounded-full bg-[#F2ECE4] flex items-center justify-center text-[#C85A17] mb-5 text-xl">
                            🕯️
                        </div>
                        <h3 class="font-luxury text-xl sm:text-2xl text-[#1C1917] font-medium">Thắp Ấm Suốt 15 Giờ Liền</h3>
                        <p class="text-xs sm:text-[13px] text-[#6B5344] font-normal mt-3 leading-relaxed">Bấc sợi bông cotton tự nhiên giúp ngọn lửa nhỏ xinh cháy đều tăm tắp, sáp tan mịn màng tới tận giọt cuối cùng.</p>
                    </div>
                </div>

                <!-- Trụ Cột 3: Đổ Tay Tại Việt Nam -->
                <div class="lux-reveal lux-stagger-3 lux-card-glow bg-[#FAF7F2]/60 p-7 sm:p-8 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <div class="w-12 h-12 rounded-full bg-[#F2ECE4] flex items-center justify-center text-[#C85A17] mb-5 text-xl">
                            🤲
                        </div>
                        <h3 class="font-luxury text-xl sm:text-2xl text-[#1C1917] font-medium">Đổ Tay Thủ Công Tại Hà Nội</h3>
                        <p class="text-xs sm:text-[13px] text-[#6B5344] font-normal mt-3 leading-relaxed">Từng mẻ nến nhỏ được tụi mình tự tay pha hương, rót sáp và gói ghém cẩn thận kèm thiệp viết tay đầy thương mến.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 5. DANH MỤC SẢN PHẨM CHỦ LỰC (THE SIGNATURE COLLECTION) -->
    <section id="products" class="py-20 max-w-7xl mx-auto px-6 scroll-mt-20">
        <div id="collections"></div>
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 border-b border-[#F2ECE4] pb-6 lux-reveal">
            <div>
                <span class="text-xs tracking-wide text-[#C85A17] font-semibold">🕯️ Bộ sưu tập thương mến</span>
                <h2 class="text-3xl md:text-5xl font-luxury font-normal text-[#1C1917] mt-1">Danh mục 3 mùi hương chủ đạo</h2>
            </div>
            <div class="flex flex-wrap items-center gap-4 mt-3 md:mt-0">
                <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="text-xs tracking-wide text-[#1C1917] hover:text-[#C85A17] font-semibold">
                    ✨ Dạo xem cả tiệm (7 món) &rarr;
                </a>
                <a href="<?php echo esc_url( $shopee_url ); ?>" target="_blank" rel="noopener noreferrer" class="text-xs tracking-wide text-[#C85A17] hover:underline font-semibold">
                    🛍️ Ghé Gian Hàng Shopee &rarr;
                </a>
            </div>
        </div>

        <!-- Product Grid 3 Cột Sang Trọng + Hover Chromatic Aura -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-10">
            <?php
            $stagger_idx = 1;
            foreach ( $products as $key => $prod ) :
                ?>
            <div onmouseenter="TouchieApp.setAmbientScent('<?php echo esc_attr( $key ); ?>')"
                 class="lux-reveal lux-stagger-<?php echo intval( $stagger_idx ); ?> lux-card-glow group bg-white border border-[#F2ECE4] p-5 sm:p-6 flex flex-col justify-between h-full rounded-[24px] shadow-sm hover:shadow-lg transition-all duration-300">
                <div>
                    <!-- Image Container (Bo tròn mềm mại) -->
                    <div class="relative bg-[#FAF7F2] aspect-square overflow-hidden flex items-center justify-center border border-[#F2ECE4]/60 rounded-2xl">
                        <span class="absolute top-3 left-3 z-10 bg-[#1C1917] text-white text-[10px] tracking-wide px-3 py-1 font-medium rounded-full shadow-sm pointer-events-none">
                            <?php echo esc_html( $prod['badge'] ); ?>
                        </span>

                        <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="w-full h-full block" title="<?php echo esc_attr( $prod['name'] ); ?>">
                            <img src="<?php echo esc_url( $prod['image'] ); ?>" alt="<?php echo esc_attr( $prod['name'] ); ?>" class="w-full h-full object-cover transition-all duration-700 group-hover:scale-105">
                        </a>

                        <!-- Quick View Button Overlay -->
                        <button onclick="TouchieApp.openQuickView('<?php echo esc_attr( $key ); ?>')" class="absolute bottom-3 left-3 right-3 bg-white/95 backdrop-blur-sm text-[#1C1917] text-xs font-semibold py-2.5 opacity-0 group-hover:opacity-100 transition-opacity duration-300 border border-[#F2ECE4] hover:bg-[#1C1917] hover:text-white rounded-full shadow-sm">
                            ✨ Ngắm nhanh mùi hương
                        </button>
                    </div>

                    <!-- Product Details -->
                    <div class="mt-5 text-center flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] tracking-wide text-[#C85A17] font-semibold"><?php echo esc_html( $prod['category'] ); ?></span>
                            <h3 class="font-luxury text-2xl text-[#1C1917] mt-1 font-medium">
                                <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="hover:text-[#C85A17] transition-colors">
                                    <?php echo esc_html( $prod['short_name'] ); ?>
                                </a>
                            </h3>
                            <p class="text-xs text-[#6B5344] mt-1.5 font-normal line-clamp-2 min-h-[2.25rem] leading-relaxed">
                                <?php echo esc_html( $prod['desc'] ); ?>
                            </p>
                        </div>
                        
                        <div>
                            <!-- Fragrance Notes Preview (Hộp bo tròn xinh xắn) -->
                            <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="mt-4 py-2 border border-[#F2ECE4]/60 bg-[#FAF7F2]/60 hover:border-[#C85A17] rounded-xl text-[11px] text-[#3D2B1F]/80 flex items-center justify-center gap-1.5 transition-colors">
                                <span class="text-[#6B5344]">Hương thơm:</span>
                                <b class="font-semibold text-[#1C1917]"><?php echo esc_html( $prod['tag'] ); ?></b>
                            </a>

                            <div class="mt-3.5 flex items-center justify-center gap-2">
                                <span class="font-semibold text-lg text-[#1C1917]"><?php echo number_format( $prod['price'], 0, ',', '.' ); ?>₫</span>
                                <span class="text-xs text-[#6B5344] line-through"><?php echo number_format( $prod['regular_price'], 0, ',', '.' ); ?>₫</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5 space-y-2">
                    <button onclick="TouchieApp.addToCart('<?php echo esc_js( $prod['short_name'] ); ?> (100gr)', <?php echo esc_js( $prod['price'] ); ?>, '<?php echo esc_url( $prod['image'] ); ?>')" class="w-full bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs tracking-wide py-3.5 transition-colors font-semibold rounded-full shadow-sm hover:shadow-md">
                        🛒 Bỏ vào giỏ nhỏ
                    </button>
                    <div class="grid grid-cols-2 gap-2 text-[11px]">
                        <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="py-2 px-3 rounded-full border border-[#F2ECE4] hover:border-[#1C1917] text-[#1C1917] font-semibold text-center transition-colors">
                            Xem kỹ mùi này
                        </a>
                        <a href="<?php echo esc_url( $shopee_url ); ?>" target="_blank" rel="noopener noreferrer" class="py-2 px-3 rounded-full border border-[#C85A17]/30 bg-[#FAF7F2] hover:bg-[#C85A17] text-[#C85A17] hover:text-white font-semibold text-center transition-colors">
                            🛍️ Đặt trên Shopee
                        </a>
                    </div>
                </div>
            </div>
            <?php
            $stagger_idx++;
            endforeach;
            ?>
        </div>
    </section>

    <!-- 6. CHI TIẾT 3 TẦNG HƯƠNG + THANH ĐO KHỨU GIÁC ĐỘNG (FRAGRANCE PYRAMID) -->
    <section id="fragrance-pyramid" class="py-20 bg-white border-y border-[#F2ECE4]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16 lux-reveal">
                <span class="text-xs tracking-wide text-[#C85A17] font-semibold">🌸 Bảng nhạc mùi hương dịu êm</span>
                <h2 class="text-3xl md:text-5xl font-luxury font-normal text-[#1C1917] mt-2">Câu Chuyện Của 3 Tầng Hương Nhỏ</h2>
                <p class="text-xs md:text-sm text-[#6B5344] mt-3 font-normal leading-relaxed">
                    Cũng giống như một bản nhạc êm đềm, mỗi hũ nến Touchie sẽ thủ thỉ với bạn những nốt hương khác nhau từ lúc mới thắp cho tới khi tắt lửa.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php
                $stagger_idx = 1;
                foreach ( $products as $key => $prod ) :
                    $meters = isset( $scent_meters[ $key ] ) ? $scent_meters[ $key ] : $scent_meters['warm-orange'];
                    ?>
                <div onmouseenter="TouchieApp.setAmbientScent('<?php echo esc_attr( $key ); ?>')"
                     class="lux-reveal lux-stagger-<?php echo intval( $stagger_idx ); ?> lux-card-glow bg-[#FAF7F2] p-7 sm:p-8 border border-[#F2ECE4] flex flex-col justify-between h-full relative rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex-1">
                        <div class="flex items-center justify-between pb-4 border-b border-[#F2ECE4] mb-6">
                            <div>
                                <span class="text-[11px] tracking-wide text-[#C85A17] font-semibold bg-white px-2.5 py-1 rounded-full border border-[#F2ECE4] inline-block mb-1"><?php echo esc_html( $prod['badge'] ); ?></span>
                                <h3 class="font-luxury text-2xl text-[#1C1917] font-medium">
                                    <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="hover:text-[#C85A17] transition-colors">
                                        <?php echo esc_html( $prod['short_name'] ); ?>
                                    </a>
                                </h3>
                            </div>
                            <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="text-2xl hover:scale-110 transition-transform" title="<?php echo esc_attr( $prod['name'] ); ?>"><?php echo esc_html( $prod['mood_icon'] ); ?></a>
                        </div>

                        <div class="space-y-4 text-xs">
                            <div class="bg-white p-3.5 border-l-2 border-[#C85A17] shadow-xs rounded-r-xl">
                                <p class="text-[11px] text-[#C85A17] font-semibold">✨ Nốt hương chào đón (15 phút đầu mới thắp)</p>
                                <p class="text-[#1C1917] font-semibold mt-1"><?php echo esc_html( $prod['top_note'] ); ?></p>
                                <p class="text-[11px] text-[#6B5344] mt-0.5 font-normal"><?php echo esc_html( $prod['top_desc'] ); ?></p>
                            </div>

                            <div class="bg-white p-3.5 border-l-2 border-[#C5A880] shadow-xs rounded-r-xl">
                                <p class="text-[11px] text-[#6B5344] font-semibold">💛 Nốt hương ôm ấp (Sau 30 phút sáp tan đều)</p>
                                <p class="text-[#1C1917] font-semibold mt-1"><?php echo esc_html( $prod['heart_note'] ); ?></p>
                                <p class="text-[11px] text-[#6B5344] mt-0.5 font-normal"><?php echo esc_html( $prod['heart_desc'] ); ?></p>
                            </div>

                            <div class="bg-white p-3.5 border-l-2 border-[#3D2B1F] shadow-xs rounded-r-xl">
                                <p class="text-[11px] text-[#3D2B1F] font-semibold">🌙 Nốt hương vương vấn (Lưu lại thật lâu trong phòng)</p>
                                <p class="text-[#1C1917] font-semibold mt-1"><?php echo esc_html( $prod['base_note'] ); ?></p>
                                <p class="text-[11px] text-[#6B5344] mt-0.5 font-normal"><?php echo esc_html( $prod['base_desc'] ); ?></p>
                            </div>
                        </div>

                        <!-- Thanh đo khứu giác động (Animated Olfactory Meters) -->
                        <div class="mt-5 pt-4 border-t border-[#F2ECE4] space-y-2.5 text-[11px]">
                            <div>
                                <div class="flex justify-between text-[#6B5344] mb-1">
                                    <span>Độ lan tỏa hương thơm</span>
                                    <b class="text-[#1C1917]"><?php echo esc_html( $meters['throw'] ); ?></b>
                                </div>
                                <div class="scent-meter-track rounded-full">
                                    <div class="scent-meter-fill" style="--meter-target: <?php echo esc_attr( $meters['throw'] ); ?>;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-[#6B5344] mb-1">
                                    <span>Độ ấm áp &amp; vỗ về cảm xúc</span>
                                    <b class="text-[#1C1917]"><?php echo esc_html( $meters['warmth'] ); ?></b>
                                </div>
                                <div class="scent-meter-track rounded-full">
                                    <div class="scent-meter-fill" style="--meter-target: <?php echo esc_attr( $meters['warmth'] ); ?>;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-[#F2ECE4] flex items-center justify-between text-xs">
                        <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="text-[#6B5344] hover:text-[#1C1917] font-semibold">Xem kỹ mùi này &rarr;</a>
                        <button onclick="TouchieApp.addToCart('<?php echo esc_js( $prod['short_name'] ); ?> (100gr)', <?php echo esc_js( $prod['price'] ); ?>, '<?php echo esc_url( $prod['image'] ); ?>')" class="text-[#C85A17] hover:underline font-semibold inline-flex items-center gap-1">
                            + Bỏ vào giỏ nhỏ
                        </button>
                    </div>
                </div>
                <?php
                $stagger_idx++;
                endforeach;
                ?>
            </div>
        </div>
    </section>

    <!-- 7. TÌM HƯƠNG THEO TÂM TRẠNG (INTERACTIVE MOOD MATCHER) -->
    <section id="scent-matcher" class="py-20 md:py-24 bg-[#F2ECE4]/40 border-b border-[#F2ECE4] relative overflow-hidden">
        <style>
            .mood-card, #mood-card-1, #mood-card-2, #mood-card-3 {
                border-radius: 16px !important;
                overflow: hidden !important;
            }
            .mood-card.ring-2 {
                border-radius: 16px !important;
            }
        </style>
        <div class="touchie-ambient-aura absolute -bottom-24 left-1/3 w-[26rem] h-[26rem] rounded-full"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 text-center relative z-10">
            <div class="lux-reveal">
                <span class="text-xs tracking-wide text-[#C85A17] font-semibold">💭 Góc lắng nghe tâm trạng</span>
                <h2 class="text-3xl md:text-5xl font-luxury font-normal text-[#1C1917] mt-2">
                    Hôm Nay Tâm Trạng Của Bạn Đang Cần Điều Gì Nhất?
                </h2>
                <p class="text-xs md:text-sm text-[#6B5344] mt-3 font-normal max-w-lg mx-auto">
                    Chạm nhẹ vào cảm xúc của bạn lúc này nhé, Touchie sẽ chọn ngay hũ nến hợp với bạn nhất tối nay!
                </p>
            </div>

            <!-- 3 Lựa chọn tâm trạng 1 chạm (Bo tròn 2xl mềm mại) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 mt-10 text-left">
                
                <div onclick="TouchieApp.selectMood('warm-orange')" id="mood-card-1" style="border-radius: 16px !important;" class="lux-reveal lux-stagger-1 mood-card cursor-pointer bg-white p-6 sm:p-7 border-2 border-[#F2ECE4] hover:border-[#C85A17] transition-all shadow-sm flex flex-col justify-between h-full rounded-2xl">
                    <div>
                        <div class="text-3xl mb-3">🍊</div>
                        <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Hôm nay hơi đuối sức...</h3>
                        <p class="text-xs text-[#6B5344] mt-1.5 font-normal leading-relaxed">Cần một chút năng lượng cam ấm áp, tươi vui để xua tan hết mệt mỏi sau giờ làm!</p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-[#F2ECE4] flex items-center justify-between text-xs">
                        <span class="text-[#C85A17] font-semibold">Gợi ý bé: Warm Orange</span>
                        <span class="text-[#1C1917]">&rarr;</span>
                    </div>
                </div>

                <div onclick="TouchieApp.selectMood('creamy-butter')" id="mood-card-2" style="border-radius: 16px !important;" class="lux-reveal lux-stagger-2 mood-card cursor-pointer bg-white p-6 sm:p-7 border-2 border-[#F2ECE4] hover:border-[#D9822B] transition-all shadow-sm flex flex-col justify-between h-full rounded-2xl">
                    <div>
                        <div class="text-3xl mb-3">🧁</div>
                        <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Muốn được vỗ về ngọt ngào...</h3>
                        <p class="text-xs text-[#6B5344] mt-1.5 font-normal leading-relaxed">Thèm cảm giác cuộn tròn trong chăn ấm, hít hà hương bánh bơ vani thơm lừng và ngủ thật ngon.</p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-[#F2ECE4] flex items-center justify-between text-xs">
                        <span class="text-[#D9822B] font-semibold">Gợi ý bé: Creamy Butter</span>
                        <span class="text-[#1C1917]">&rarr;</span>
                    </div>
                </div>

                <div onclick="TouchieApp.selectMood('orchid-veil')" id="mood-card-3" style="border-radius: 16px !important;" class="lux-reveal lux-stagger-3 mood-card cursor-pointer bg-white p-6 sm:p-7 border-2 border-[#F2ECE4] hover:border-[#8E7C93] transition-all shadow-sm flex flex-col justify-between h-full rounded-2xl">
                    <div>
                        <div class="text-3xl mb-3">🪻</div>
                        <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Chỉ muốn một góc thật yên tĩnh...</h3>
                        <p class="text-xs text-[#6B5344] mt-1.5 font-normal leading-relaxed">Cần bầu không khí trong trẻo mùi hoa lan và gỗ đàn hương để thở phào nhẹ nhõm, đọc sách hay tập trung.</p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-[#F2ECE4] flex items-center justify-between text-xs">
                        <span class="text-[#8E7C93] font-semibold">Gợi ý bé: Orchid Veil</span>
                        <span class="text-[#1C1917]">&rarr;</span>
                    </div>
                </div>

            </div>

            <!-- Khối hiển thị kết quả tư vấn sau khi click (Bo tròn 2xl & Nút bo tròn) -->
            <div id="mood-result-box" class="mt-8 bg-white p-6 sm:p-8 border border-[#F2ECE4] shadow-lg hidden max-w-2xl mx-auto text-left rounded-2xl">
                <div class="flex items-center gap-5">
                    <div class="text-4xl sm:text-5xl" id="mood-res-icon">🍊</div>
                    <div class="flex-1">
                        <p class="text-xs text-[#C85A17] font-semibold">💌 Hũ nến Touchie chọn riêng cho bạn tối nay:</p>
                        <h4 class="font-luxury text-2xl text-[#1C1917] font-medium mt-0.5">
                            <a id="mood-res-link" href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="hover:text-[#C85A17] transition-colors">
                                <span id="mood-res-title">Nến Thơm Warm Orange</span>
                            </a>
                        </h4>
                        <p class="text-xs text-[#6B5344] mt-1 leading-relaxed" id="mood-res-desc">Mùi hương cam chín kết hợp gỗ ấm giúp cân bằng cảm xúc và nạp lại năng lượng ấm áp.</p>
                    </div>
                </div>
                <div class="mt-6 pt-5 border-t border-[#F2ECE4] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <span class="font-luxury text-3xl font-bold text-[#1C1917]" id="mood-res-price">120.000₫</span>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <a id="mood-res-detail-btn" href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="border border-[#F2ECE4] hover:border-[#1C1917] text-[#1C1917] text-xs tracking-wide px-5 py-3.5 transition-colors font-semibold rounded-full">
                            Xem kỹ mùi này &rarr;
                        </a>
                        <button id="mood-res-btn" onclick="TouchieApp.addSelectedMoodToCart()" class="bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs tracking-wide px-7 py-3.5 transition-colors font-semibold rounded-full shadow-sm hover:shadow-md">
                            🛒 Bỏ vào giỏ nhỏ ngay
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- 8. SET QUÀ TẶNG CAO CẤP (THE TRIO GIFTSET SOLUTION) -->
    <section id="giftsets" class="py-20 bg-white border-b border-[#F2ECE4]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Cột Trái: Trực quan Hộp Quà The Signature Trio (Bo tròn [28px]) -->
                <div class="lg:col-span-6 bg-[#FAF7F2] p-8 sm:p-12 border border-[#F2ECE4] shadow-lg text-center relative group lux-reveal rounded-[28px]">
                    <div class="absolute top-4 left-4 bg-[#C85A17] text-white text-[10px] tracking-wide px-3.5 py-1.5 font-semibold rounded-full shadow-sm">
                        🎁 Món quà ai nhận cũng mê
                    </div>

                    <!-- Mockup Hộp Quà Sang Trọng (Bo tròn 2xl) -->
                    <div class="py-8 flex flex-col items-center">
                        <div class="relative w-full max-w-sm bg-white p-6 shadow-xl border border-[#F2ECE4] lux-card-glow rounded-2xl">
                            <!-- Nắp hộp có ruy băng -->
                            <div class="w-full h-2 bg-[#C85A17] mb-4 rounded-full"></div>
                            
                            <div class="grid grid-cols-3 gap-2 py-4 border-y border-[#F2ECE4]/60">
                                <a href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="text-center group/item block">
                                    <div class="w-16 h-16 mx-auto rounded-xl overflow-hidden border border-[#F2ECE4] group-hover/item:border-[#C85A17] shadow-sm mb-1.5 transition-colors">
                                        <img src="<?php echo esc_url( touchie_img( 'warm-orange.png' ) ); ?>" alt="Warm Orange" class="w-full h-full object-cover">
                                    </div>
                                    <p class="text-[9px] font-semibold text-[#1C1917] group-hover/item:text-[#C85A17]">Warm Orange</p>
                                </a>
                                <a href="<?php echo esc_url( home_url( '/san-pham/creamy-butter/' ) ); ?>" class="text-center border-x border-[#F2ECE4]/60 px-1 group/item block">
                                    <div class="w-16 h-16 mx-auto rounded-xl overflow-hidden border border-[#F2ECE4] group-hover/item:border-[#C85A17] shadow-sm mb-1.5 transition-colors">
                                        <img src="<?php echo esc_url( touchie_img( 'creamy-butter.png' ) ); ?>" alt="Creamy Butter" class="w-full h-full object-cover">
                                    </div>
                                    <p class="text-[9px] font-semibold text-[#1C1917] group-hover/item:text-[#C85A17]">Creamy Butter</p>
                                </a>
                                <a href="<?php echo esc_url( home_url( '/san-pham/orchid-veil/' ) ); ?>" class="text-center group/item block">
                                    <div class="w-16 h-16 mx-auto rounded-xl overflow-hidden border border-[#F2ECE4] group-hover/item:border-[#C85A17] shadow-sm mb-1.5 transition-colors">
                                        <img src="<?php echo esc_url( touchie_img( 'orchid-veil.png' ) ); ?>" alt="Orchid Veil" class="w-full h-full object-cover">
                                    </div>
                                    <p class="text-[9px] font-semibold text-[#1C1917] group-hover/item:text-[#C85A17]">Orchid Veil</p>
                                </a>
                            </div>

                            <div class="mt-4 flex items-center justify-between text-[11px] text-[#6B5344]">
                                <span>🔥 Tặng lọ diêm gỗ xinh</span>
                                <span>💌 Tặng thiệp viết tay</span>
                            </div>
                        </div>

                        <h3 class="font-luxury text-3xl text-[#1C1917] mt-6 font-medium">
                            <a href="<?php echo esc_url( home_url( '/san-pham/giftset-trio/' ) ); ?>" class="hover:text-[#C85A17] transition-colors">
                                Hộp Quà 3 Hũ Thương Mến (Trio Giftset)
                            </a>
                        </h3>
                        <p class="text-xs text-[#6B5344] mt-1 font-normal max-w-md">
                            Hộp cứng thắt nơ ruy băng xinh xắn, gói trọn cả 3 mùi hương để bạn trao gửi yêu thương.
                        </p>
                    </div>
                </div>

                <!-- Cột Phải: Thông điệp Quà Tặng Doanh Nghiệp & Cá Nhân -->
                <div class="lg:col-span-6 space-y-6 lux-reveal lux-stagger-2">
                    <span class="text-xs tracking-wide text-[#C85A17] font-semibold">🎁 Gói trọn tấm lòng ấm áp</span>
                    <h2 class="text-3xl md:text-5xl font-luxury font-normal text-[#1C1917] leading-tight">
                        Gói trọn sự ấm áp gửi trao người thương quý.
                    </h2>
                    <p class="text-sm text-[#6B5344] leading-relaxed font-normal">
                        Dù là quà sinh nhật, mừng nhà mới hay chỉ đơn giản là lời nhắn "Cậu vất vả rồi", hộp quà 3 hũ nến kèm thiệp viết tay của Touchie sẽ thay bạn trao gửi cái ôm chân thành nhất.
                    </p>

                    <!-- Danh sách quyền lợi -->
                    <div class="space-y-3.5 text-xs text-[#1C1917] font-normal pt-2">
                        <div class="flex items-start gap-3">
                            <span class="text-[#C85A17] shrink-0">💛</span>
                            <span>Đủ cả 03 hũ nến hổ phách 100gr (Thử được trọn vẹn 3 mùi hương thương mến)</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="text-[#C85A17] shrink-0">🎀</span>
                            <span>Hộp quà cứng cáp lót giấy mộc, thắt nơ ruy băng lụa chỉn chu ngay khi mở hộp</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="text-[#C85A17] shrink-0">🔥</span>
                            <span>Tặng kèm lọ diêm gỗ dài vintage cực xinh và dễ thắp</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="text-[#C85A17] shrink-0">💌</span>
                            <span>Tụi mình miễn phí viết tay thiệp chúc mừng theo đúng lời nhắn bạn gửi gắm</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="text-[#C85A17] shrink-0">🚚</span>
                            <span>Tặng luôn Miễn phí vận chuyển toàn quốc (Freeship)</span>
                        </div>
                    </div>

                    <!-- Giá & Nút Chốt Combo (Nút bo tròn) -->
                    <div class="pt-6 border-t border-[#F2ECE4] flex flex-col sm:flex-row sm:items-center gap-6">
                        <div>
                            <p class="text-xs text-[#6B5344] font-medium">Giá thương mến trọn hộp quà</p>
                            <div class="flex items-baseline gap-2">
                                <span class="font-luxury text-4xl font-semibold text-[#1C1917]">324.000₫</span>
                                <span class="text-xs text-[#6B5344] line-through">499.000₫</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button onclick="TouchieApp.addToCart('Set 3 Hũ The Signature Trio Giftset', 324000, '<?php echo esc_url( touchie_img( 'warm-orange.png' ) ); ?>')" class="bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs tracking-wide px-7 py-4 font-semibold transition-colors shadow-md rounded-full hover:shadow-lg">
                                🎁 Rinh hộp quà vào giỏ
                            </button>
                            <a href="<?php echo esc_url( home_url( '/san-pham/giftset-trio/' ) ); ?>" class="border border-[#1C1917] hover:border-[#C85A17] text-[#1C1917] hover:text-[#C85A17] text-xs tracking-wide px-5 py-4 font-semibold transition-colors rounded-full">
                                Xem kỹ hộp quà &rarr;
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 9. CẨM NANG ĐỐT NẾN THƠM CHUẨN BOUTIQUE (CANDLE CARE GUIDE - Bo tròn 2xl) -->
    <section id="care-guide" class="py-20 md:py-24 bg-[#FAF7F2] border-b border-[#F2ECE4]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-14 lux-reveal">
                <span class="text-xs tracking-wide text-[#C85A17] font-semibold">🕯️ Mẹo nhỏ giữ nến luôn xinh</span>
                <h2 class="text-3xl md:text-5xl font-luxury font-normal text-[#1C1917] mt-2">Bí Kíp Nhỏ Để Hũ Nến Luôn Ngoan &amp; Thơm Lâu</h2>
                <p class="text-xs md:text-sm text-[#6B5344] mt-2 font-normal">
                    Chỉ cần 4 thói quen nhỏ xíu này thôi là hũ nến của bạn sẽ luôn phẳng mịn, không khói đen và thơm tới tận giọt sáp cuối cùng nè!
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
                
                <div class="lux-reveal lux-stagger-1 lux-card-glow bg-white p-6 sm:p-7 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <span class="font-luxury text-3xl text-[#C85A17]">01</span>
                        <h3 class="font-luxury text-lg text-[#1C1917] mt-2 font-medium">Tỉa gọn bấc nến một xíu</h3>
                        <p class="text-xs text-[#6B5344] font-normal mt-2 leading-relaxed">
                            Trước khi thắp, bạn nhớ cắt ngắn bấc còn khoảng 0.5cm nhé. Ngọn lửa sẽ cháy thật êm và sáp lúc nào cũng trong veo!
                        </p>
                    </div>
                </div>

                <div class="lux-reveal lux-stagger-2 lux-card-glow bg-white p-6 sm:p-7 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <span class="font-luxury text-3xl text-[#C85A17]">02</span>
                        <h3 class="font-luxury text-lg text-[#1C1917] mt-2 font-medium">Cho nến cháy đủ 1 – 2 tiếng nhé</h3>
                        <p class="text-xs text-[#6B5344] font-normal mt-2 leading-relaxed">
                            Mỗi lần thắp, hãy để nến cháy ít nhất 1 tiếng cho lớp sáp mặt tan phẳng đều ra sát thành hũ, nến sẽ không bao giờ bị lõm ở giữa.
                        </p>
                    </div>
                </div>

                <div class="lux-reveal lux-stagger-3 lux-card-glow bg-white p-6 sm:p-7 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <span class="font-luxury text-3xl text-[#C85A17]">03</span>
                        <h3 class="font-luxury text-lg text-[#1C1917] mt-2 font-medium">Đậy nắp nhẹ để tắt nến êm</h3>
                        <p class="text-xs text-[#6B5344] font-normal mt-2 leading-relaxed">
                            Đừng thổi phù làm sáp bắn nhé! Bạn chỉ cần dùng chuông chụp hoặc đậy nhẹ nắp nhôm lại là lửa tự tắt êm ru mà không có khói.
                        </p>
                    </div>
                </div>

                <div class="lux-reveal lux-stagger-4 lux-card-glow bg-white p-6 sm:p-7 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <span class="font-luxury text-3xl text-[#C85A17]">04</span>
                        <h3 class="font-luxury text-lg text-[#1C1917] mt-2 font-medium">Cất nến nơi mát mẻ sau khi nguội</h3>
                        <p class="text-xs text-[#6B5344] font-normal mt-2 leading-relaxed">
                            Đợi sáp đông lại rồi đậy kín nắp nhé. Chiếc hũ nâu hổ phách sẽ giữ cho tinh dầu bên trong thơm nguyên vẹn suốt nhiều tháng liền.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 10. CÂU CHUYỆN THƯƠNG HIỆU (BRAND STORY & REVIEWS - Bo tròn 2xl) -->
    <section id="story" class="py-20 md:py-24 max-w-6xl mx-auto px-4 sm:px-6 text-center scroll-mt-20">
        <div id="philosophy"></div>
        <div class="lux-reveal">
            <span class="text-xs tracking-wide text-[#C85A17] font-semibold">💛 Chuyện nhỏ nhà Touchie</span>
            <h2 class="text-3xl md:text-5xl font-luxury font-normal text-[#1C1917] mt-2 mb-6">
                "Mỗi ngọn lửa nhỏ thắp lên là một lời chào bình yên"
            </h2>
            <p class="text-sm md:text-base text-[#6B5344] font-normal leading-relaxed max-w-3xl mx-auto">
                Bắt đầu từ một góc xưởng thủ công nhỏ ấm cúng tại Minh Khai, Hai Bà Trưng, Hà Nội, tụi mình tạo nên Touchie Vietnam với mong muốn gửi đến bạn những phút giây thở phào dịu êm sau một ngày bận rộn. Tụi mình chọn 100% sáp cọ và sáp đậu nành lành tính để mỗi hơi thở trong căn phòng của bạn luôn trong lành, ấm áp và dễ chịu nhất.
            </p>
        </div>

        <!-- 4 Chỉ Số Uy Tín Thương Hiệu (Brand Metrics) -->
        <div class="mt-10 grid grid-cols-2 lg:grid-cols-4 gap-4 text-center">
            <div class="lux-reveal lux-stagger-1 bg-white p-5 border border-[#F2ECE4] rounded-2xl shadow-xs">
                <span class="font-luxury text-3xl sm:text-4xl font-semibold text-[#C85A17]">100%</span>
                <p class="text-xs font-semibold text-[#1C1917] mt-1">Sáp Thực Vật Lành Tính</p>
                <p class="text-[11px] text-[#6B5344] font-normal">Không pha Paraffin dầu mỏ</p>
            </div>
            <div class="lux-reveal lux-stagger-2 bg-white p-5 border border-[#F2ECE4] rounded-2xl shadow-xs">
                <span class="font-luxury text-3xl sm:text-4xl font-semibold text-[#C85A17]">15+ Giờ</span>
                <p class="text-xs font-semibold text-[#1C1917] mt-1">Thắp Ấm Liên Tục</p>
                <p class="text-[11px] text-[#6B5344] font-normal">Bấc bông sạch không khói đen</p>
            </div>
            <div class="lux-reveal lux-stagger-3 bg-white p-5 border border-[#F2ECE4] rounded-2xl shadow-xs">
                <span class="font-luxury text-3xl sm:text-4xl font-semibold text-[#C85A17]">3 Tầng</span>
                <p class="text-xs font-semibold text-[#1C1917] mt-1">Nốt Hương Dịu Êm</p>
                <p class="text-[11px] text-[#6B5344] font-normal">Ủ hương trong hũ hổ phách</p>
            </div>
            <div class="lux-reveal lux-stagger-4 bg-white p-5 border border-[#F2ECE4] rounded-2xl shadow-xs">
                <span class="font-luxury text-3xl sm:text-4xl font-semibold text-[#C85A17]">4.9★</span>
                <p class="text-xs font-semibold text-[#1C1917] mt-1">Lời Khen Thương Mến</p>
                <p class="text-[11px] text-[#6B5344] font-normal">Đổi mới liền nếu hũ nứt vỡ</p>
            </div>
        </div>

        <!-- Nút dẫn thẳng tới Trang Về Chúng Tôi (/ve-touchie/) -->
        <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
            <a href="<?php echo esc_url( home_url( '/ve-touchie/' ) ); ?>" class="inline-flex items-center justify-center bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs tracking-wide font-semibold px-8 py-4 rounded-full transition-colors shadow-sm hover:shadow-md">
                💛 Đọc tiếp chuyện nhà Touchie &rarr;
            </a>
            <a href="<?php echo esc_url( home_url( '/qua-tang-doanh-nghiep/' ) ); ?>" class="inline-flex items-center justify-center border border-[#1C1917]/40 hover:border-[#C85A17] bg-white text-[#1C1917] hover:text-[#C85A17] text-xs tracking-wide font-semibold px-7 py-4 rounded-full transition-colors">
                🎁 Đặt quà tặng số lượng lớn (B2B)
            </a>
        </div>

        <!-- Social Proof Reviews (Bo tròn 2xl mềm mại) -->
        <div class="mt-14 pt-12 border-t border-[#F2ECE4] grid grid-cols-1 md:grid-cols-2 gap-8 text-left">
            <div class="lux-reveal lux-stagger-1 lux-card-glow bg-white p-6 sm:p-8 border border-[#F2ECE4] shadow-sm flex flex-col justify-between h-full rounded-2xl">
                <div>
                    <div class="flex items-center text-[#D9822B] text-xs gap-1 mb-2">★★★★★</div>
                    <p class="text-xs sm:text-sm text-[#3D2B1F] font-normal italic leading-relaxed">
                        "Hũ Warm Orange thơm dịu và ấm cúng cực kỳ, không hề bị nồng gắt như mấy loại nến công nghiệp mình từng mua. Để chiếc hũ nâu trên bàn làm việc nhìn cưng xỉu luôn!"
                    </p>
                </div>
                <p class="text-[11px] font-semibold text-[#1C1917] mt-4 pt-3 border-t border-[#F2ECE4]/60">— Bạn Mai Phương (TP. HCM) 💛</p>
            </div>

            <div class="lux-reveal lux-stagger-2 lux-card-glow bg-white p-6 sm:p-8 border border-[#F2ECE4] shadow-sm flex flex-col justify-between h-full rounded-2xl">
                <div>
                    <div class="flex items-center text-[#D9822B] text-xs gap-1 mb-2">★★★★★</div>
                    <p class="text-xs sm:text-sm text-[#3D2B1F] font-normal italic leading-relaxed">
                        "Mình đặt hộp quà 3 hũ tặng sinh nhật bạn thân, tụi mình bất ngờ vì shop gói nơ và viết thiệp tay nét chữ siêu xinh. Bạn mình mê tít mùi bánh bơ Creamy Butter!"
                    </p>
                </div>
                <p class="text-[11px] font-semibold text-[#1C1917] mt-4 pt-3 border-t border-[#F2ECE4]/60">— Bạn Hoàng Long (Hà Nội) 💛</p>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
