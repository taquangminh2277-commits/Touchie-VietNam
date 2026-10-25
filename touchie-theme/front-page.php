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
            
            <!-- Cột Trái: Text Typography Sang Trọng -->
            <div class="lg:col-span-7 text-center lg:text-left space-y-6 lux-reveal is-visible">
                <div class="inline-flex flex-wrap items-center justify-center lg:justify-start gap-2.5">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 bg-[#F2ECE4] rounded-full border border-[#F2ECE4] text-[11px] font-medium tracking-[0.25em] uppercase text-[#C85A17]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#C85A17]"></span>
                        Artisanal Botanical Candles
                    </div>
                    <button type="button" onclick="TouchieApp.toggleCandlelightMode()" class="candlelight-toggle-btn inline-flex items-center gap-1.5 px-3.5 py-1 bg-white hover:border-[#C85A17] rounded-full border border-[#F2ECE4] text-[11px] font-medium tracking-wider text-[#3D2B1F] transition-all shadow-sm">
                        <span class="touchie-flame-badge">🕯️</span>
                        <span class="candlelight-label">Trải Nghiệm Thắp Nến Đêm</span>
                    </button>
                </div>

                <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-luxury font-light text-[#1C1917] leading-[1.08]">
                    Chạm vào bình yên <span class="italic font-normal text-[#C85A17]">sau một ngày dài</span>.
                </h1>

                <p class="text-sm md:text-base text-[#6B5344] max-w-xl mx-auto lg:mx-0 font-light leading-relaxed">
                    Được đổ tay thủ công từ 100% sáp cọ và sáp đậu nành thiên nhiên. Sự hòa quyện tinh tế giữa tinh dầu cao cấp nhập khẩu và thảo mộc thuần Việt — đưa không gian sống của bạn chạm tới sự thư thái tuyệt đối.
                </p>

                <!-- 3 Thẻ cam kết nhanh (Pill Tags) chuẩn 100% ảnh tham khảo & Brief khách hàng -->
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2 pt-2">
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white border border-[#E8DFD5] shadow-xs text-xs font-normal text-[#3D2B1F] hover:border-[#C85A17] hover:bg-[#FAF7F2] transition-all duration-300">
                        <span>🌿</span>
                        <span>100% Sáp Cọ & Đậu Nành</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white border border-[#E8DFD5] shadow-xs text-xs font-normal text-[#3D2B1F] hover:border-[#C85A17] hover:bg-[#FAF7F2] transition-all duration-300">
                        <span>🔥</span>
                        <span>15 Giờ Thắp Sáng</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white border border-[#E8DFD5] shadow-xs text-xs font-normal text-[#3D2B1F] hover:border-[#C85A17] hover:bg-[#FAF7F2] transition-all duration-300">
                        <span>✨</span>
                        <span>Không Khói Độc</span>
                    </span>
                </div>

                <!-- CTA Action Buttons per SITEMAP.md -->
                <div class="pt-4 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="inline-flex items-center justify-center bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs uppercase tracking-[0.2em] font-medium px-8 py-4 transition-all duration-300 shadow-md hover:shadow-lg rounded-full">
                        Khám Phá Mùi Hương
                    </a>
                    <a href="<?php echo esc_url( home_url( '/san-pham/giftset-trio/' ) ); ?>" class="inline-flex items-center justify-center border border-[#1C1917]/40 hover:border-[#C85A17] bg-white/60 hover:bg-white text-[#1C1917] text-xs uppercase tracking-[0.2em] font-medium px-8 py-4 transition-all duration-300 rounded-full">
                        Đặt Set Quà 324k &rarr;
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

                            <a id="hero-showcase-link" href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="w-full h-full block" title="Xem chi tiết sản phẩm">
                                <img id="hero-showcase-img" src="<?php echo esc_url( touchie_img( 'warm-orange.png' ) ); ?>" alt="Touchie Signature Candle" class="w-full h-full object-cover filter contrast-[1.02] transition-all duration-700 group-hover:scale-105">
                            </a>
                            
                            <span id="hero-showcase-badge" class="absolute top-3 left-3 bg-[#1C1917]/90 text-white text-[9px] tracking-widest uppercase px-3 py-1 font-medium rounded-full shadow-sm pointer-events-none">
                                Signature Scent
                            </span>
                        </div>

                        <!-- Nhãn chú thích bên dưới ảnh (Bấm vào tên dẫn tới sản phẩm đang bán) -->
                        <div class="pt-4 flex items-center justify-between border-b border-[#F2ECE4] pb-3">
                            <div>
                                <p class="text-[10px] tracking-widest uppercase text-[#6B5344]">Hũ Thủy Tinh Hổ Phách 100gr</p>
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
                            <span class="text-[10px] uppercase tracking-wider text-[#C85A17] font-semibold">Tầng hương chính:</span>
                            <span id="hero-showcase-notes" class="font-serif font-medium text-[#1C1917]">Cam Chín • Nhựa Thông • Hổ Phách</span>
                        </div>

                        <!-- Bộ chuyển đổi ánh sáng & mùi hương trực tiếp trên Hero (Nút bo tròn) -->
                        <div class="mt-3 pt-2.5 border-t border-[#F2ECE4] flex items-center justify-between gap-1.5 text-[10px]">
                            <button type="button" onclick="TouchieApp.previewHeroScent('warm-orange')" class="hero-scent-pill flex-1 py-1.5 px-2 border border-[#C85A17] bg-[#FAF7F2] text-[#1C1917] font-medium rounded-full text-center transition-all">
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
                            <a id="hero-showcase-cta" href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="py-2 px-3 rounded-full bg-[#1C1917] hover:bg-[#3D2B1F] text-white font-medium text-center transition-colors">
                                Xem Sản Phẩm &rarr;
                            </a>
                            <a href="<?php echo esc_url( $shopee_url ); ?>" target="_blank" rel="noopener noreferrer" class="py-2 px-3 rounded-full bg-[#C85A17] hover:bg-[#B34D10] text-white font-semibold text-center transition-colors">
                                🛍️ Mua Trên Shopee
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
                <span class="text-[11px] uppercase tracking-[0.3em] text-[#C85A17] font-medium">Boutique Craftsmanship</span>
                <h2 class="text-2xl md:text-4xl font-luxury font-normal text-[#1C1917] mt-1.5">Chuẩn Mực Thực Vật & Chế Tác Thủ Công</h2>
                <p class="text-xs md:text-sm text-[#6B5344] font-light mt-2 leading-relaxed">
                    Mỗi hũ nến Touchie là sự kết tinh khắt khe giữa nguồn sáp cọ tự nhiên và nghệ thuật đổ tay thủ công mang trọn xúc cảm ấm áp.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Trụ Cột 1: 100% Sáp Thực Vật -->
                <div class="lux-reveal lux-stagger-1 lux-card-glow bg-[#FAF7F2]/60 p-7 sm:p-8 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <div class="w-12 h-12 rounded-full bg-[#F2ECE4] flex items-center justify-center text-[#C85A17] mb-5">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <h3 class="font-luxury text-xl sm:text-2xl text-[#1C1917] font-medium">100% Sáp Thực Vật</h3>
                        <p class="text-xs sm:text-[13px] text-[#6B5344] font-light mt-3 leading-relaxed">Sáp cọ & sáp đậu nành thuần khiết. Không pha paraffin, không muội than hay benzen độc hại khi thắp.</p>
                    </div>
                </div>

                <!-- Trụ Cột 2: 15 Giờ Thắp Sáng Êm -->
                <div class="lux-reveal lux-stagger-2 lux-card-glow bg-[#FAF7F2]/60 p-7 sm:p-8 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <div class="w-12 h-12 rounded-full bg-[#F2ECE4] flex items-center justify-center text-[#C85A17] mb-5">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="font-luxury text-xl sm:text-2xl text-[#1C1917] font-medium">15 Giờ Thắp Sáng Êm</h3>
                        <p class="text-xs sm:text-[13px] text-[#6B5344] font-light mt-3 leading-relaxed">Bấc cotton dệt sợi tự nhiên giúp ngọn lửa êm dịu, sáp tan chảy phẳng phiu không bao giờ bị lõm hố.</p>
                    </div>
                </div>

                <!-- Trụ Cột 3: Đổ Tay Tại Việt Nam -->
                <div class="lux-reveal lux-stagger-3 lux-card-glow bg-[#FAF7F2]/60 p-7 sm:p-8 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <div class="w-12 h-12 rounded-full bg-[#F2ECE4] flex items-center justify-center text-[#C85A17] mb-5">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="font-luxury text-xl sm:text-2xl text-[#1C1917] font-medium">Đổ Tay Tại Việt Nam</h3>
                        <p class="text-xs sm:text-[13px] text-[#6B5344] font-light mt-3 leading-relaxed">Từng mẻ nến được nghệ nhân chăm chút thủ công, bảo tồn trọn vẹn hương thơm và vẻ đẹp mộc mạc.</p>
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
                <span class="text-[11px] uppercase tracking-[0.3em] text-[#6B5344] font-medium">Boutique Collection</span>
                <h2 class="text-3xl md:text-5xl font-luxury font-normal text-[#1C1917] mt-1">Nến Thơm Hũ Hổ Phách (100gr)</h2>
            </div>
            <div class="flex flex-wrap items-center gap-4 mt-3 md:mt-0">
                <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="text-xs uppercase tracking-widest text-[#1C1917] hover:text-[#C85A17] font-semibold">
                    Xem Cửa Hàng (7 SP) &rarr;
                </a>
                <a href="<?php echo esc_url( $shopee_url ); ?>" target="_blank" rel="noopener noreferrer" class="text-xs uppercase tracking-widest text-[#C85A17] hover:underline font-semibold">
                    🛍️ Gian Hàng Shopee &rarr;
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
                        <span class="absolute top-3 left-3 z-10 bg-[#1C1917] text-white text-[9px] uppercase tracking-widest px-3 py-1 font-medium rounded-full shadow-sm pointer-events-none">
                            <?php echo esc_html( $prod['badge'] ); ?>
                        </span>

                        <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="w-full h-full block" title="<?php echo esc_attr( $prod['name'] ); ?>">
                            <img src="<?php echo esc_url( $prod['image'] ); ?>" alt="<?php echo esc_attr( $prod['name'] ); ?>" class="w-full h-full object-cover transition-all duration-700 group-hover:scale-105">
                        </a>

                        <!-- Quick View Button Overlay -->
                        <button onclick="TouchieApp.openQuickView('<?php echo esc_attr( $key ); ?>')" class="absolute bottom-3 left-3 right-3 bg-white/95 backdrop-blur-sm text-[#1C1917] text-[11px] uppercase tracking-wider font-medium py-2.5 opacity-0 group-hover:opacity-100 transition-opacity duration-300 border border-[#F2ECE4] hover:bg-[#1C1917] hover:text-white rounded-full shadow-sm">
                            Xem Nhanh Mùi Hương
                        </button>
                    </div>

                    <!-- Product Details -->
                    <div class="mt-5 text-center flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] uppercase tracking-[0.25em] text-[#C85A17] font-medium"><?php echo esc_html( $prod['category'] ); ?></span>
                            <h3 class="font-luxury text-2xl text-[#1C1917] mt-1 font-medium">
                                <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="hover:text-[#C85A17] transition-colors">
                                    <?php echo esc_html( $prod['short_name'] ); ?>
                                </a>
                            </h3>
                            <p class="text-xs text-[#6B5344] mt-1.5 font-light line-clamp-2 min-h-[2.25rem] leading-relaxed">
                                <?php echo esc_html( $prod['desc'] ); ?>
                            </p>
                        </div>
                        
                        <div>
                            <!-- Fragrance Notes Preview (Hộp bo tròn xinh xắn) -->
                            <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="mt-4 py-2 border border-[#F2ECE4]/60 bg-[#FAF7F2]/60 hover:border-[#C85A17] rounded-xl text-[11px] text-[#3D2B1F]/80 flex items-center justify-center gap-1.5 transition-colors">
                                <span class="text-[#6B5344]">Tầng hương:</span>
                                <b class="font-medium text-[#1C1917]"><?php echo esc_html( $prod['tag'] ); ?></b>
                            </a>

                            <div class="mt-3.5 flex items-center justify-center gap-2">
                                <span class="font-medium text-lg text-[#1C1917]"><?php echo number_format( $prod['price'], 0, ',', '.' ); ?>₫</span>
                                <span class="text-xs text-[#6B5344] line-through"><?php echo number_format( $prod['regular_price'], 0, ',', '.' ); ?>₫</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5 space-y-2">
                    <button onclick="TouchieApp.addToCart('<?php echo esc_js( $prod['short_name'] ); ?> (100gr)', <?php echo esc_js( $prod['price'] ); ?>, '<?php echo esc_url( $prod['image'] ); ?>')" class="w-full bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs uppercase tracking-[0.2em] py-3.5 transition-colors font-medium rounded-full shadow-sm hover:shadow-md">
                        Thêm Vào Giỏ Hàng
                    </button>
                    <div class="grid grid-cols-2 gap-2 text-[11px]">
                        <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="py-2 px-3 rounded-full border border-[#F2ECE4] hover:border-[#1C1917] text-[#1C1917] font-medium text-center transition-colors">
                            Chi Tiết Sản Phẩm
                        </a>
                        <a href="<?php echo esc_url( $shopee_url ); ?>" target="_blank" rel="noopener noreferrer" class="py-2 px-3 rounded-full border border-[#C85A17]/30 bg-[#FAF7F2] hover:bg-[#C85A17] text-[#C85A17] hover:text-white font-semibold text-center transition-colors">
                            🛍️ Mua Trên Shopee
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
                <span class="text-[11px] uppercase tracking-[0.3em] text-[#C85A17] font-medium">Scent Olfactory Architecture</span>
                <h2 class="text-3xl md:text-5xl font-luxury font-normal text-[#1C1917] mt-2">Tháp 3 Tầng Hương Chi Tiết</h2>
                <p class="text-xs md:text-sm text-[#6B5344] mt-3 font-light leading-relaxed">
                    Tương tự nghệ thuật nước hoa cao cấp, mỗi hũ nến Touchie giải phóng từng lớp hương tinh tế theo thời gian thắp sáng.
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
                                <span class="text-[10px] uppercase tracking-widest text-[#C85A17] font-medium bg-white px-2.5 py-1 rounded-full border border-[#F2ECE4] inline-block mb-1"><?php echo esc_html( $prod['badge'] ); ?></span>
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
                                <p class="text-[10px] uppercase tracking-wider text-[#6B5344] font-semibold">Tầng Hương Đầu (Top Notes - 15 phút đầu)</p>
                                <p class="text-[#1C1917] font-medium mt-1"><?php echo esc_html( $prod['top_note'] ); ?></p>
                                <p class="text-[11px] text-[#6B5344] mt-0.5 font-light"><?php echo esc_html( $prod['top_desc'] ); ?></p>
                            </div>

                            <div class="bg-white p-3.5 border-l-2 border-[#C5A880] shadow-xs rounded-r-xl">
                                <p class="text-[10px] uppercase tracking-wider text-[#6B5344] font-semibold">Tầng Hương Giữa (Heart Notes - Sau 30 phút)</p>
                                <p class="text-[#1C1917] font-medium mt-1"><?php echo esc_html( $prod['heart_note'] ); ?></p>
                                <p class="text-[11px] text-[#6B5344] mt-0.5 font-light"><?php echo esc_html( $prod['heart_desc'] ); ?></p>
                            </div>

                            <div class="bg-white p-3.5 border-l-2 border-[#3D2B1F] shadow-xs rounded-r-xl">
                                <p class="text-[10px] uppercase tracking-wider text-[#6B5344] font-semibold">Tầng Hương Cuối (Base Notes - Đọng lại lưu hương)</p>
                                <p class="text-[#1C1917] font-medium mt-1"><?php echo esc_html( $prod['base_note'] ); ?></p>
                                <p class="text-[11px] text-[#6B5344] mt-0.5 font-light"><?php echo esc_html( $prod['base_desc'] ); ?></p>
                            </div>
                        </div>

                        <!-- Thanh đo khứu giác động (Animated Olfactory Meters) -->
                        <div class="mt-5 pt-4 border-t border-[#F2ECE4] space-y-2.5 text-[11px]">
                            <div>
                                <div class="flex justify-between text-[#6B5344] mb-1">
                                    <span>Độ tỏa hương (Scent Throw)</span>
                                    <b class="text-[#1C1917]"><?php echo esc_html( $meters['throw'] ); ?></b>
                                </div>
                                <div class="scent-meter-track rounded-full">
                                    <div class="scent-meter-fill" style="--meter-target: <?php echo esc_attr( $meters['throw'] ); ?>;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-[#6B5344] mb-1">
                                    <span>Độ ấm & Chiều sâu cảm xúc</span>
                                    <b class="text-[#1C1917]"><?php echo esc_html( $meters['warmth'] ); ?></b>
                                </div>
                                <div class="scent-meter-track rounded-full">
                                    <div class="scent-meter-fill" style="--meter-target: <?php echo esc_attr( $meters['warmth'] ); ?>;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-[#F2ECE4] flex items-center justify-between text-xs">
                        <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="text-[#6B5344] hover:text-[#1C1917] font-medium">Xem chi tiết &rarr;</a>
                        <button onclick="TouchieApp.addToCart('<?php echo esc_js( $prod['short_name'] ); ?> (100gr)', <?php echo esc_js( $prod['price'] ); ?>, '<?php echo esc_url( $prod['image'] ); ?>')" class="text-[#C85A17] hover:underline font-semibold inline-flex items-center gap-1">
                            + Chọn Mùi Này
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
                <span class="text-[11px] uppercase tracking-[0.3em] text-[#C85A17] font-medium">Interactive Scent Concierge</span>
                <h2 class="text-3xl md:text-5xl font-luxury font-normal text-[#1C1917] mt-2">
                    Hôm Nay Tâm Trạng Bạn Cần Gì Nhất?
                </h2>
                <p class="text-xs md:text-sm text-[#6B5344] mt-3 font-light max-w-lg mx-auto">
                    Chọn mong muốn của bạn dưới đây, không gian ánh sáng và chuyên viên mùi hương Touchie sẽ gợi ý ngay hũ nến thích hợp nhất.
                </p>
            </div>

            <!-- 3 Lựa chọn tâm trạng 1 chạm (Bo tròn 2xl mềm mại) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 mt-10 text-left">
                
                <div onclick="TouchieApp.selectMood('warm-orange')" id="mood-card-1" class="lux-reveal lux-stagger-1 mood-card cursor-pointer bg-white p-6 sm:p-7 border-2 border-[#F2ECE4] hover:border-[#C85A17] transition-all shadow-sm flex flex-col justify-between h-full rounded-2xl">
                    <div>
                        <div class="text-3xl mb-3">🍊</div>
                        <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Cần Xua Tan Áp Lực</h3>
                        <p class="text-xs text-[#6B5344] mt-1.5 font-light leading-relaxed">Sau một ngày dài mệt mỏi, cần năng lượng ấm áp, sảng khoái và thư giãn tinh thần.</p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-[#F2ECE4] flex items-center justify-between text-xs">
                        <span class="text-[#C85A17] font-medium">Gợi ý: Warm Orange</span>
                        <span class="text-[#1C1917]">&rarr;</span>
                    </div>
                </div>

                <div onclick="TouchieApp.selectMood('creamy-butter')" id="mood-card-2" class="lux-reveal lux-stagger-2 mood-card cursor-pointer bg-white p-6 sm:p-7 border-2 border-[#F2ECE4] hover:border-[#D9822B] transition-all shadow-sm flex flex-col justify-between h-full rounded-2xl">
                    <div>
                        <div class="text-3xl mb-3">🧁</div>
                        <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Cần Vỗ Về Ngọt Ngào</h3>
                        <p class="text-xs text-[#6B5344] mt-1.5 font-light leading-relaxed">Muốn một góc phòng êm ái, hương bánh nướng ngậy thơm ru êm và chuẩn bị giấc ngủ ngon.</p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-[#F2ECE4] flex items-center justify-between text-xs">
                        <span class="text-[#D9822B] font-medium">Gợi ý: Creamy Butter</span>
                        <span class="text-[#1C1917]">&rarr;</span>
                    </div>
                </div>

                <div onclick="TouchieApp.selectMood('orchid-veil')" id="mood-card-3" class="lux-reveal lux-stagger-3 mood-card cursor-pointer bg-white p-6 sm:p-7 border-2 border-[#F2ECE4] hover:border-[#8E7C93] transition-all shadow-sm flex flex-col justify-between h-full rounded-2xl">
                    <div>
                        <div class="text-3xl mb-3">🪻</div>
                        <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Cần Tĩnh Lặng & Tập Trung</h3>
                        <p class="text-xs text-[#6B5344] mt-1.5 font-light leading-relaxed">Không gian đọc sách, thiền định hoặc làm việc sâu đòi hỏi nốt hương hoa cỏ đan gỗ trầm thanh sạch.</p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-[#F2ECE4] flex items-center justify-between text-xs">
                        <span class="text-[#8E7C93] font-medium">Gợi ý: Orchid Veil</span>
                        <span class="text-[#1C1917]">&rarr;</span>
                    </div>
                </div>

            </div>

            <!-- Khối hiển thị kết quả tư vấn sau khi click (Bo tròn 2xl & Nút bo tròn) -->
            <div id="mood-result-box" class="mt-8 bg-white p-6 sm:p-8 border border-[#F2ECE4] shadow-lg hidden max-w-2xl mx-auto text-left rounded-2xl">
                <div class="flex items-center gap-5">
                    <div class="text-4xl sm:text-5xl" id="mood-res-icon">🍊</div>
                    <div class="flex-1">
                        <p class="text-[10px] uppercase tracking-widest text-[#6B5344]">Khuyến nghị dành riêng cho bạn:</p>
                        <h4 class="font-luxury text-2xl text-[#1C1917] font-medium mt-0.5">
                            <a id="mood-res-link" href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="hover:text-[#C85A17] transition-colors">
                                <span id="mood-res-title">Nến Thơm Warm Orange</span>
                            </a>
                        </h4>
                        <p class="text-xs text-[#6B5344] mt-1 leading-relaxed" id="mood-res-desc">Mùi hương cam chín kết hợp gỗ ấm giúp cân bằng cảm xúc và nạp lại năng lượng.</p>
                    </div>
                </div>
                <div class="mt-6 pt-5 border-t border-[#F2ECE4] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <span class="font-luxury text-3xl font-bold text-[#1C1917]" id="mood-res-price">120.000₫</span>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <a id="mood-res-detail-btn" href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="border border-[#F2ECE4] hover:border-[#1C1917] text-[#1C1917] text-xs uppercase tracking-widest px-5 py-3.5 transition-colors font-medium rounded-full">
                            Xem Chi Tiết &rarr;
                        </a>
                        <button id="mood-res-btn" onclick="TouchieApp.addSelectedMoodToCart()" class="bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs uppercase tracking-widest px-7 py-3.5 transition-colors font-medium rounded-full shadow-sm hover:shadow-md">
                            Thêm Vào Giỏ Hàng Ngay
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
                    <div class="absolute top-4 left-4 bg-[#C85A17] text-white text-[9px] uppercase tracking-widest px-3.5 py-1.5 font-medium rounded-full shadow-sm">
                        Best Gift Idea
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
                                    <p class="text-[9px] font-medium text-[#1C1917] group-hover/item:text-[#C85A17]">Warm Orange</p>
                                </a>
                                <a href="<?php echo esc_url( home_url( '/san-pham/creamy-butter/' ) ); ?>" class="text-center border-x border-[#F2ECE4]/60 px-1 group/item block">
                                    <div class="w-16 h-16 mx-auto rounded-xl overflow-hidden border border-[#F2ECE4] group-hover/item:border-[#C85A17] shadow-sm mb-1.5 transition-colors">
                                        <img src="<?php echo esc_url( touchie_img( 'creamy-butter.png' ) ); ?>" alt="Creamy Butter" class="w-full h-full object-cover">
                                    </div>
                                    <p class="text-[9px] font-medium text-[#1C1917] group-hover/item:text-[#C85A17]">Creamy Butter</p>
                                </a>
                                <a href="<?php echo esc_url( home_url( '/san-pham/orchid-veil/' ) ); ?>" class="text-center group/item block">
                                    <div class="w-16 h-16 mx-auto rounded-xl overflow-hidden border border-[#F2ECE4] group-hover/item:border-[#C85A17] shadow-sm mb-1.5 transition-colors">
                                        <img src="<?php echo esc_url( touchie_img( 'orchid-veil.png' ) ); ?>" alt="Orchid Veil" class="w-full h-full object-cover">
                                    </div>
                                    <p class="text-[9px] font-medium text-[#1C1917] group-hover/item:text-[#C85A17]">Orchid Veil</p>
                                </a>
                            </div>

                            <div class="mt-4 flex items-center justify-between text-[10px] text-[#6B5344]">
                                <span>+ Que diêm dài vintage</span>
                                <span>+ Thiệp thảo mộc</span>
                            </div>
                        </div>

                        <h3 class="font-luxury text-3xl text-[#1C1917] mt-6 font-medium">
                            <a href="<?php echo esc_url( home_url( '/san-pham/giftset-trio/' ) ); ?>" class="hover:text-[#C85A17] transition-colors">
                                The Signature Trio Giftset
                            </a>
                        </h3>
                        <p class="text-xs text-[#6B5344] mt-1 font-light max-w-md">
                            Hộp cứng nắp gập cao cấp, thắt ruy băng thủ công, trao gửi trọn vẹn 3 sắc thái khứu giác tinh tế.
                        </p>
                    </div>
                </div>

                <!-- Cột Phải: Thông điệp Quà Tặng Doanh Nghiệp & Cá Nhân -->
                <div class="lg:col-span-6 space-y-6 lux-reveal lux-stagger-2">
                    <span class="text-[11px] uppercase tracking-[0.3em] text-[#C85A17] font-medium">Boutique Gifting Service</span>
                    <h2 class="text-3xl md:text-5xl font-luxury font-light text-[#1C1917] leading-tight">
                        Giải pháp quà tặng tinh tế cho cá nhân & doanh nghiệp.
                    </h2>
                    <p class="text-sm text-[#6B5344] leading-relaxed font-light">
                        Dù là sinh nhật, tân gia, kỷ niệm ngày yêu hay món quà tri ấn đối tác kinh doanh, một set nến thơm sáp thực vật tự nhiên luôn là món quà mang theo xúc cảm chân thành và sự chăm chút sâu sắc nhất.
                    </p>

                    <!-- Danh sách quyền lợi -->
                    <div class="space-y-3.5 text-xs text-[#1C1917] font-light pt-2">
                        <div class="flex items-start gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#C85A17] mt-1.5 shrink-0"></span>
                            <span>Trọn bộ 03 hũ nến hổ phách 100gr (Trải nghiệm trọn vẹn cả 3 mùi hương)</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#C85A17] mt-1.5 shrink-0"></span>
                            <span>Hộp quà cứng cao cấp lót rơm mộc, thắt nơ ruy băng vải lụa sang trọng</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#C85A17] mt-1.5 shrink-0"></span>
                            <span>Tặng kèm lọ diêm dài vintage chuyên dụng và que đốt nến an toàn</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#C85A17] mt-1.5 shrink-0"></span>
                            <span>Miễn phí viết tay thiệp chúc mừng theo nội dung bạn yêu cầu</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#C85A17] mt-1.5 shrink-0"></span>
                            <span>Miễn phí vận chuyển toàn quốc (Freeship)</span>
                        </div>
                    </div>

                    <!-- Giá & Nút Chốt Combo (Nút bo tròn) -->
                    <div class="pt-6 border-t border-[#F2ECE4] flex flex-col sm:flex-row sm:items-center gap-6">
                        <div>
                            <p class="text-[11px] text-[#6B5344] uppercase tracking-wider">Giá ưu đãi trọn set quà</p>
                            <div class="flex items-baseline gap-2">
                                <span class="font-luxury text-4xl font-semibold text-[#1C1917]">324.000₫</span>
                                <span class="text-xs text-[#6B5344] line-through">499.000₫</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button onclick="TouchieApp.addToCart('Set 3 Hũ The Signature Trio Giftset', 324000, '<?php echo esc_url( touchie_img( 'warm-orange.png' ) ); ?>')" class="bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs uppercase tracking-[0.2em] px-7 py-4 font-medium transition-colors shadow-md rounded-full hover:shadow-lg">
                                Thêm Set Quà Vào Giỏ
                            </button>
                            <a href="<?php echo esc_url( home_url( '/san-pham/giftset-trio/' ) ); ?>" class="border border-[#1C1917] hover:border-[#C85A17] text-[#1C1917] hover:text-[#C85A17] text-xs uppercase tracking-widest px-5 py-4 font-medium transition-colors rounded-full">
                                Chi Tiết Set Quà &rarr;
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
                <span class="text-[11px] uppercase tracking-[0.3em] text-[#C85A17] font-medium">Boutique Ritual</span>
                <h2 class="text-3xl md:text-5xl font-luxury font-normal text-[#1C1917] mt-2">Nghệ Thuật Chăm Sóc Nến</h2>
                <p class="text-xs md:text-sm text-[#6B5344] mt-2 font-light">
                    Để hũ nến luôn tỏa hương thơm thuần khiết và kéo dài tuổi thọ đốt đến giọt sáp cuối cùng.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
                
                <div class="lux-reveal lux-stagger-1 lux-card-glow bg-white p-6 sm:p-7 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <span class="font-luxury text-3xl text-[#C85A17]">01</span>
                        <h3 class="font-luxury text-lg text-[#1C1917] mt-2 font-medium">Cắt Ngắn Bấc Nến</h3>
                        <p class="text-xs text-[#6B5344] font-light mt-2 leading-relaxed">
                            Trước mỗi lần thắp, hãy cắt bấc nến còn khoảng 0.5cm để ngọn lửa cháy êm, không tỏa khói đen và giữ sáp sạch sẽ.
                        </p>
                    </div>
                </div>

                <div class="lux-reveal lux-stagger-2 lux-card-glow bg-white p-6 sm:p-7 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <span class="font-luxury text-3xl text-[#C85A17]">02</span>
                        <h3 class="font-luxury text-lg text-[#1C1917] mt-2 font-medium">Đốt Đủ 1 - 2 Tiếng</h3>
                        <p class="text-xs text-[#6B5344] font-light mt-2 leading-relaxed">
                            Ở lần đốt đầu tiên, hãy giữ nến cháy tối thiểu 1 tiếng để lớp sáp bề mặt tan đều tới thành cốc, chống hiện tượng tạo hố (tunneling).
                        </p>
                    </div>
                </div>

                <div class="lux-reveal lux-stagger-3 lux-card-glow bg-white p-6 sm:p-7 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <span class="font-luxury text-3xl text-[#C85A17]">03</span>
                        <h3 class="font-luxury text-lg text-[#1C1917] mt-2 font-medium">Đậy Nắp Tắt Lửa</h3>
                        <p class="text-xs text-[#6B5344] font-light mt-2 leading-relaxed">
                            Tránh thổi trực tiếp làm bay tàn bấc vào sáp. Hãy dùng chuông dập hoặc đậy nắp hũ lại để ngọn lửa tự tắt nhẹ nhàng.
                        </p>
                    </div>
                </div>

                <div class="lux-reveal lux-stagger-4 lux-card-glow bg-white p-6 sm:p-7 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <span class="font-luxury text-3xl text-[#C85A17]">04</span>
                        <h3 class="font-luxury text-lg text-[#1C1917] mt-2 font-medium">Bảo Quản Hổ Phách</h3>
                        <p class="text-xs text-[#6B5344] font-light mt-2 leading-relaxed">
                            Đậy kín nắp khi sáp đã nguội và để nơi thoáng mát. Hũ thủy tinh hổ phách sẽ bảo quản trọn vẹn tinh dầu khỏi ánh sáng.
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
            <span class="text-[11px] uppercase tracking-[0.3em] text-[#C85A17] font-medium">Touchie Vietnam Story</span>
            <h2 class="text-3xl md:text-5xl font-luxury font-light text-[#1C1917] mt-2 mb-6">
                "Mỗi ngọn lửa thắp lên là một lời chào bình yên"
            </h2>
            <p class="text-sm md:text-base text-[#6B5344] font-light leading-relaxed max-w-3xl mx-auto">
                Khởi nguồn từ xưởng chế tác thủ công tại Minh Khai, Hai Bà Trưng, Hà Nội, Touchie Vietnam ra đời với mong muốn mang lại những giây phút chậm rãi giữa nhịp sống hối hả. Chúng tôi kiên định sử dụng 100% sáp cọ và sáp đậu nành thiên nhiên, loại bỏ hoàn toàn hóa chất công nghiệp, để mỗi hơi thở trong căn phòng bạn đều là sự thuần khiết vỗ về giác quan.
            </p>
        </div>

        <!-- 4 Chỉ Số Uy Tín Thương Hiệu (Brand Metrics) -->
        <div class="mt-10 grid grid-cols-2 lg:grid-cols-4 gap-4 text-center">
            <div class="lux-reveal lux-stagger-1 bg-white p-5 border border-[#F2ECE4] rounded-2xl shadow-xs">
                <span class="font-luxury text-3xl sm:text-4xl font-semibold text-[#C85A17]">100%</span>
                <p class="text-xs font-medium text-[#1C1917] mt-1">Sáp Cọ &amp; Đậu Nành</p>
                <p class="text-[11px] text-[#6B5344] font-light">Không pha Paraffin dầu mỏ</p>
            </div>
            <div class="lux-reveal lux-stagger-2 bg-white p-5 border border-[#F2ECE4] rounded-2xl shadow-xs">
                <span class="font-luxury text-3xl sm:text-4xl font-semibold text-[#C85A17]">15+ Giờ</span>
                <p class="text-xs font-medium text-[#1C1917] mt-1">Thắp Sáng Liên Tục</p>
                <p class="text-[11px] text-[#6B5344] font-light">Bấc cotton không khói đen</p>
            </div>
            <div class="lux-reveal lux-stagger-3 bg-white p-5 border border-[#F2ECE4] rounded-2xl shadow-xs">
                <span class="font-luxury text-3xl sm:text-4xl font-semibold text-[#C85A17]">3 Tầng</span>
                <p class="text-xs font-medium text-[#1C1917] mt-1">Cấu Trúc Tinh Dầu</p>
                <p class="text-[11px] text-[#6B5344] font-light">Ủ hương trong hũ hổ phách</p>
            </div>
            <div class="lux-reveal lux-stagger-4 bg-white p-5 border border-[#F2ECE4] rounded-2xl shadow-xs">
                <span class="font-luxury text-3xl sm:text-4xl font-semibold text-[#C85A17]">4.9★</span>
                <p class="text-xs font-medium text-[#1C1917] mt-1">Khách Hàng Hài Lòng</p>
                <p class="text-[11px] text-[#6B5344] font-light">Đổi mới 100% nếu nứt vỡ</p>
            </div>
        </div>

        <!-- Nút dẫn thẳng tới Trang Về Chúng Tôi (/ve-touchie/) -->
        <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
            <a href="<?php echo esc_url( home_url( '/ve-touchie/' ) ); ?>" class="inline-flex items-center justify-center bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs uppercase tracking-[0.2em] font-medium px-8 py-4 rounded-full transition-colors shadow-sm hover:shadow-md">
                Khám Phá Câu Chuyện Touchie Vietnam &rarr;
            </a>
            <a href="<?php echo esc_url( home_url( '/qua-tang-doanh-nghiep/' ) ); ?>" class="inline-flex items-center justify-center border border-[#1C1917]/40 hover:border-[#C85A17] bg-white text-[#1C1917] hover:text-[#C85A17] text-xs uppercase tracking-[0.2em] font-medium px-7 py-4 rounded-full transition-colors">
                Dịch Vụ Quà Tặng Doanh Nghiệp B2B
            </a>
        </div>

        <!-- Social Proof Reviews (Bo tròn 2xl mềm mại) -->
        <div class="mt-14 pt-12 border-t border-[#F2ECE4] grid grid-cols-1 md:grid-cols-2 gap-8 text-left">
            <div class="lux-reveal lux-stagger-1 lux-card-glow bg-white p-6 sm:p-8 border border-[#F2ECE4] shadow-sm flex flex-col justify-between h-full rounded-2xl">
                <div>
                    <div class="flex items-center text-[#D9822B] text-xs gap-1 mb-2">★★★★★</div>
                    <p class="text-xs sm:text-sm text-[#3D2B1F] font-light italic leading-relaxed">
                        "Hũ Warm Orange thơm cực kỳ sang và ấm cúng, không hề bị nồng gắt hóa chất như nến thông thường. Vỏ hũ hổ phách để decor góc làm việc cũng rất có gu!"
                    </p>
                </div>
                <p class="text-[11px] font-medium text-[#1C1917] mt-4 pt-3 border-t border-[#F2ECE4]/60">— Chị Mai Phương (TP. HCM)</p>
            </div>

            <div class="lux-reveal lux-stagger-2 lux-card-glow bg-white p-6 sm:p-8 border border-[#F2ECE4] shadow-sm flex flex-col justify-between h-full rounded-2xl">
                <div>
                    <div class="flex items-center text-[#D9822B] text-xs gap-1 mb-2">★★★★★</div>
                    <p class="text-xs sm:text-sm text-[#3D2B1F] font-light italic leading-relaxed">
                        "Mình đặt set 3 hũ tặng tân gia bạn thân, shop đóng gói hộp cứng kèm nơ và thiệp viết tay cực kỳ chỉn chu. Bạn mình khen nức nở mùi Creamy Butter!"
                    </p>
                </div>
                <p class="text-[11px] font-medium text-[#1C1917] mt-4 pt-3 border-t border-[#F2ECE4]/60">— Anh Hoàng Long (Hà Nội)</p>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
