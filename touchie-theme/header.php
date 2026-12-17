<?php
/**
 * Touchie Vietnam Header Template
 * Layout: Brief Client Specification (Logo Left + Slogan, 4 Core Nav Links Center, Preserved Utility Right)
 * Colors: Original Touchie Signature Boutique Palette (Cream #FAF7F2, Border #F2ECE4, Accent #C85A17, Dark #3D2B1F)
 *
 * @package Touchie_Theme
 * @version 1.5.9
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
    <!-- Disable Browser Cache for Instant Fresh Renders -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
  
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Branded Touchie Dark Site Icon / Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo esc_url( get_template_directory_uri() . '/favicon.ico?v=2' ); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/favicon-32x32.png?v=2' ); ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/favicon-16x16.png?v=2' ); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/apple-touch-icon.png?v=2' ); ?>">

    <?php wp_head(); ?>

    <!-- Touchie Montserrat Bold & Super Bold Typography Engine -->
    <style id="touchie-montserrat-typography">
      h1, h2, h3, h4, h5, h6,
      .font-luxury,
      .font-display,
      .font-title,
      .page-title,
      .product-title,
      .entry-title,
      .section-title {
        font-family: 'Montserrat', sans-serif !important;
        color: #3D2B1F;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
      }
      
      /* Default dark brown for headings on standard light background ONLY */
      body:not(.candlelight-mode) h1:not([class*="text-white"]):not([class*="text-[#FAF7F2]"]):not([class*="text-[#D8C7B4]"]),
      body:not(.candlelight-mode) h2:not([class*="text-white"]):not([class*="text-[#FAF7F2]"]):not([class*="text-[#D8C7B4]"]),
      body:not(.candlelight-mode) h3:not([class*="text-white"]):not([class*="text-[#FAF7F2]"]):not([class*="text-[#D8C7B4]"]),
      body:not(.candlelight-mode) h4:not([class*="text-white"]):not([class*="text-[#FAF7F2]"]):not([class*="text-[#D8C7B4]"]),
      body:not(.candlelight-mode) h5:not([class*="text-white"]):not([class*="text-[#FAF7F2]"]):not([class*="text-[#D8C7B4]"]),
      body:not(.candlelight-mode) h6:not([class*="text-white"]):not([class*="text-[#FAF7F2]"]):not([class*="text-[#D8C7B4]"]),
      body:not(.candlelight-mode) .font-luxury:not([class*="text-white"]):not([class*="text-[#FAF7F2]"]):not([class*="text-[#D8C7B4]"]),
      body:not(.candlelight-mode) .font-display:not([class*="text-white"]):not([class*="text-[#FAF7F2]"]):not([class*="text-[#D8C7B4]"]),
      body:not(.candlelight-mode) .font-title:not([class*="text-white"]):not([class*="text-[#FAF7F2]"]):not([class*="text-[#D8C7B4]"]),
      body:not(.candlelight-mode) .page-title:not([class*="text-white"]):not([class*="text-[#FAF7F2]"]):not([class*="text-[#D8C7B4]"]),
      body:not(.candlelight-mode) .product-title:not([class*="text-white"]):not([class*="text-[#FAF7F2]"]):not([class*="text-[#D8C7B4]"]),
      body:not(.candlelight-mode) .entry-title:not([class*="text-white"]):not([class*="text-[#FAF7F2]"]):not([class*="text-[#D8C7B4]"]),
      body:not(.candlelight-mode) .section-title:not([class*="text-white"]):not([class*="text-[#FAF7F2]"]):not([class*="text-[#D8C7B4]"]) {
        color: #3D2B1F !important;
      }

      /* High-contrast overrides for dark containers & footer */
      footer h1, footer h2, footer h3, footer h4, footer h5, footer h6,
      .touchie-footer h1, .touchie-footer h2, .touchie-footer h3, .touchie-footer h4, .touchie-footer h5, .touchie-footer h6,
      #colophon h1, #colophon h2, #colophon h3, #colophon h4, #colophon h5, #colophon h6,
      .bg-\[\#1C1917\] h1, .bg-\[\#1C1917\] h2, .bg-\[\#1C1917\] h3, .bg-\[\#1C1917\] h4, .bg-\[\#1C1917\] h5, .bg-\[\#1C1917\] h6,
      .bg-black h1, .bg-black h2, .bg-black h3, .bg-black h4, .bg-black h5, .bg-black h6,
      h1.text-white, h2.text-white, h3.text-white, h4.text-white, h5.text-white, h6.text-white {
        color: #FFFFFF !important;
      }

      /* Candlelight night mode override */
      body.candlelight-mode h1,
      body.candlelight-mode h2,
      body.candlelight-mode h3,
      body.candlelight-mode h4,
      body.candlelight-mode h5,
      body.candlelight-mode h6,
      body.candlelight-mode .font-luxury,
      body.candlelight-mode .font-display,
      body.candlelight-mode .section-title,
      body.candlelight-mode .product-title,
      body.candlelight-mode .touchie-quote-h2 {
        color: #FAF7F2 !important;
      }
      
      h1,
      h1.font-luxury,
      .page-title,
      .font-superbold {
        font-family: 'Montserrat', sans-serif !important;
        font-weight: 900 !important;
        letter-spacing: -0.025em !important;
      }
      
      h2,
      h2.font-luxury,
      .section-title {
        font-family: 'Montserrat', sans-serif !important;
        font-weight: 800 !important;
        letter-spacing: -0.02em !important;
      }
      
      h3,
      h3.font-luxury,
      h4,
      .product-card-title,
      .card-title {
        font-family: 'Montserrat', sans-serif !important;
        font-weight: 700 !important;
        letter-spacing: -0.01em !important;
      }



      h1 a, h2 a, h3 a, h4 a,
      h1 span:not([class*="font-"]),
      h2 span:not([class*="font-"]),
      h3 span:not([class*="font-"]) {
        font-family: inherit !important;
        font-weight: inherit !important;
        letter-spacing: inherit !important;
      }
      .touchie-quote-h2 {
        font-family: 'Montserrat', sans-serif !important;
        font-weight: 800 !important;
        color: #3D2B1F !important;
        letter-spacing: -0.02em !important;
        font-size: clamp(0.95rem, 1.85vw, 1.55rem) !important;
        white-space: nowrap !important;
        line-height: 1.35 !important;
      }
    </style>

</head>
<body <?php body_class( 'touchie-body touchie-cursor-stage' ); ?>>
<?php
wp_body_open();
$touchie_is_xmas       = function_exists( 'touchie_is_christmas_mode' ) && touchie_is_christmas_mode();
$touchie_xmas_cfg      = ( $touchie_is_xmas && function_exists( 'touchie_get_seasonal_config' ) ) ? touchie_get_seasonal_config() : array();
$touchie_default_night = ! empty( $touchie_xmas_cfg['defaultNight'] );
?>
<?php if ( $touchie_is_xmas ) : ?>
<script>(function(){try{var s=localStorage.getItem('touchie_xmas_night_mode');if(s==='0'){document.body.classList.remove('candlelight-mode','touchie-xmas-night');}else if(s==='1'){document.body.classList.add('candlelight-mode','touchie-xmas-night');}}catch(e){}})();</script>
<canvas id="touchie-snow-canvas" aria-hidden="true"></canvas>
<?php endif; ?>

<!-- 1. TOP ANNOUNCEMENT BAR -->
<aside aria-label="<?php esc_attr_e( 'Thông báo ưu đãi', 'touchie-theme' ); ?>" class="touchie-announcement-bar">
    <div class="announcement-content">
        <?php if ( $touchie_is_xmas ) : ?>
            <span><?php echo esc_html( $touchie_xmas_cfg['announcement'] ); ?></span>
            <?php if ( ! empty( $touchie_xmas_cfg['cutoffDate'] ) ) : ?>
                <span class="touchie-xmas-cutoff-pill">⏳ <?php echo esc_html( $touchie_xmas_cfg['cutoffLabel'] ); ?> <strong id="touchie-xmas-countdown">...</strong></span>
            <?php endif; ?>
        <?php else : ?>
            <span>✦ MIỄN PHÍ VẬN CHUYỂN TOÀN QUỐC CHO COMBO 3 HŨ (TỪ 324.000₫) ✦ TẶNG DIÊM DÀI VINTAGE & THIỆP THẢO MỘC ✦</span>
        <?php endif; ?>
    </div>
</aside>

<!-- 2. BOUTIQUE STICKY HEADER -->
<header id="masthead" class="touchie-header sticky top-0 z-40 bg-[#FAF7F2]/98 backdrop-blur-sm border-b border-[#F2ECE4]" style="will-change: transform;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        
        <!-- Desktop Navigation: 3 Distinct Sections (Logo Left, Nav Center, Utilities Right) -->
        <div class="hidden lg:flex items-center justify-between h-20">
            
            <!-- BÊN TRÁI: Logo Touchie + Slogan "Nến thơm và quà tặng" -->
            <div class="header-logo touchie-logo-swap flex items-center">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="group flex flex-col items-start" aria-label="<?php bloginfo( 'name' ); ?>">
                    <img src="<?php echo esc_url( touchie_img( 'touchie-logo-dark.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="40" style="height: 40px !important; max-height: 40px !important; width: auto !important; max-width: 170px !important; object-fit: contain !important;" class="logo-img-dark h-10 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                    <?php if ( $touchie_is_xmas ) : ?>
                    <img src="<?php echo esc_url( touchie_img( 'touchie-logo-light.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="40" style="height: 40px !important; max-height: 40px !important; width: auto !important; max-width: 170px !important; object-fit: contain !important;" class="logo-img-light h-10 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                    <?php endif; ?>
                    <span class="text-[10px] sm:text-[11px] font-light tracking-[0.16em] text-[#6B5344] mt-0.5 whitespace-nowrap">Nến thơm và quà tặng</span>
                </a>
            </div>

            <!-- Ở GIỮA: 4 Mục điều hướng cốt lõi theo Brief + Dropdown Sản Phẩm Đang Bán -->
            <?php $nav_social = function_exists( 'touchie_get_social_links' ) ? touchie_get_social_links() : array(); ?>
            <nav class="flex items-center gap-7 xl:gap-9 touchie-nav-links">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-link font-medium text-[13px] tracking-wider text-[#3D2B1F] hover:text-[#C85A17] transition-colors relative py-1">Trang Chủ</a>
                
                <!-- Mục Sản Phẩm có Menu Thả Xuống dẫn thẳng tới từng sản phẩm đang bán -->
                <div class="relative group py-2">
                    <a href="<?php echo esc_url( home_url( '/#products' ) ); ?>" class="nav-link font-medium text-[13px] tracking-wider text-[#3D2B1F] hover:text-[#C85A17] transition-colors relative py-1 inline-flex items-center gap-1">
                        <span>Sản Phẩm</span>
                        <svg width="10" height="10" class="w-2.5 h-2.5 opacity-70 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <div class="absolute left-1/2 -translate-x-1/2 top-full pt-2 w-64 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <div class="bg-white border border-[#F2ECE4] rounded-2xl shadow-xl p-3 space-y-1 text-xs">
                            <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-[#FAF7F2] text-[#1C1917] font-semibold border-b border-[#F2ECE4] pb-2.5 mb-1">
                                <span>🕯️ Tất Cả Sản Phẩm (Cửa Hàng)</span>
                                <span class="text-[#C85A17]">&rarr;</span>
                            </a>
                            <a href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-[#FAF7F2] text-[#3D2B1F] hover:text-[#C85A17] transition-colors">
                                <span>🍊 Nến Thơm Warm Orange</span>
                                <span class="text-[10px] font-medium text-[#6B5344]">120k</span>
                            </a>
                            <a href="<?php echo esc_url( home_url( '/san-pham/creamy-butter/' ) ); ?>" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-[#FAF7F2] text-[#3D2B1F] hover:text-[#C85A17] transition-colors">
                                <span>🧁 Nến Thơm Creamy Butter</span>
                                <span class="text-[10px] font-medium text-[#6B5344]">120k</span>
                            </a>
                            <a href="<?php echo esc_url( home_url( '/san-pham/orchid-veil/' ) ); ?>" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-[#FAF7F2] text-[#3D2B1F] hover:text-[#C85A17] transition-colors">
                                <span>🪻 Nến Thơm Orchid Veil</span>
                                <span class="text-[10px] font-medium text-[#6B5344]">120k</span>
                            </a>
                            <a href="<?php echo esc_url( home_url( '/san-pham/giftset-trio/' ) ); ?>" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-[#FAF7F2] text-[#3D2B1F] hover:text-[#C85A17] transition-colors">
                                <span>🎁 Set Quà Tặng 3 Hũ Trio</span>
                                <span class="text-[10px] font-medium text-[#C85A17]">324k</span>
                            </a>
                            <div class="pt-1.5 border-t border-[#F2ECE4]">
                                <a href="<?php echo esc_url( ! empty( $nav_social['shopee'] ) ? $nav_social['shopee'] : 'https://shopee.vn/touchie.vn?categoryId=100636&entryPoint=ShopByPDP&itemId=52318657722&is_from_login=true' ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-[#C85A17] hover:bg-[#B34D10] text-white font-semibold transition-colors">
                                    <span>🛍️ Mua Trên Gian Hàng Shopee</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="<?php echo esc_url( home_url( '/#care-guide' ) ); ?>" class="nav-link font-medium text-[13px] tracking-wider text-[#3D2B1F] hover:text-[#C85A17] transition-colors relative py-1">Tin Tức</a>
                
                <!-- Mục Về Chúng Tôi dẫn thẳng tới trang /ve-touchie/ + Menu thả xuống 6 chương -->
                <div class="relative group py-2">
                    <a href="<?php echo esc_url( home_url( '/ve-touchie/' ) ); ?>" class="nav-link font-medium text-[13px] tracking-wider text-[#3D2B1F] hover:text-[#C85A17] transition-colors relative py-1 inline-flex items-center gap-1">
                        <span>Về Chúng Tôi</span>
                        <svg width="10" height="10" class="w-2.5 h-2.5 opacity-70 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <div class="absolute left-1/2 -translate-x-1/2 top-full pt-2 w-64 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <div class="bg-white border border-[#F2ECE4] rounded-2xl shadow-xl p-3 space-y-1 text-xs">
                            <a href="<?php echo esc_url( home_url( '/ve-touchie/' ) ); ?>" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-[#FAF7F2] text-[#1C1917] font-semibold border-b border-[#F2ECE4] pb-2.5 mb-1">
                                <span>✦ Câu Chuyện Touchie Vietnam</span>
                                <span class="text-[#C85A17]">&rarr;</span>
                            </a>
                            <a href="<?php echo esc_url( home_url( '/ve-touchie/#craftsmanship' ) ); ?>" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-[#FAF7F2] text-[#3D2B1F] hover:text-[#C85A17] transition-colors">
                                <span>🕯️ Nghệ Thuật Đổ Tay Thủ Công</span>
                            </a>
                            <a href="<?php echo esc_url( home_url( '/ve-touchie/#clean-promise' ) ); ?>" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-[#FAF7F2] text-[#3D2B1F] hover:text-[#C85A17] transition-colors">
                                <span>🌿 Sáp Thực Vật vs. Paraffin</span>
                            </a>
                            <a href="<?php echo esc_url( home_url( '/ve-touchie/#second-life' ) ); ?>" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-[#FAF7F2] text-[#3D2B1F] hover:text-[#C85A17] transition-colors">
                                <span>♻️ Tái Sinh Hũ Hổ Phách</span>
                            </a>
                            <div class="pt-1 border-t border-[#F2ECE4] space-y-1">
                                <a href="<?php echo esc_url( home_url( '/qua-tang-doanh-nghiep/' ) ); ?>" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-[#FAF7F2] text-[#3D2B1F] hover:text-[#C85A17] font-medium transition-colors">
                                    <span>🎁 Quà Tặng Doanh Nghiệp B2B</span>
                                </a>
                                <a href="<?php echo esc_url( home_url( '/lien-he/' ) ); ?>" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-[#FAF7F2] text-[#3D2B1F] hover:text-[#C85A17] transition-colors">
                                    <span>📍 Liên Hệ & Xưởng Hà Nội</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- BÊN PHẢI: Cụm Tiện Ích -->
            <div class="flex items-center gap-2 xl:gap-3">
                <?php if ( $touchie_is_xmas ) : ?>
                <button type="button" onclick="window.toggleChristmasSnow && window.toggleChristmasSnow()" class="touchie-snow-toggle-btn" title="Bật/Tắt hiệu ứng tuyết rơi" aria-label="<?php esc_attr_e( 'Bật tắt tuyết rơi', 'touchie-theme' ); ?>">
                    <span>❄</span>
                    <span class="touchie-snow-label">Tắt tuyết</span>
                </button>
                <?php endif; ?>

                <!-- Nút Công Tắc "Thắp Nến / Đêm Giáng Sinh" -->
                <button type="button" onclick="TouchieApp.toggleCandlelightMode()" class="candlelight-toggle-btn px-3.5 py-1.5 rounded-full border border-[#F2ECE4] bg-white hover:border-[#C85A17] shadow-sm text-[10px] uppercase tracking-wider font-semibold text-[#3D2B1F] flex items-center justify-center gap-1.5 transition-all duration-300" title="Bật/Tắt không gian ánh nến đêm" aria-label="<?php esc_attr_e( 'Chế độ thắp nến đêm', 'touchie-theme' ); ?>">
                    <span class="touchie-flame-badge text-xs"><?php echo ( $touchie_is_xmas && $touchie_default_night ) ? '☀️' : '🕯️'; ?></span>
                    <span class="candlelight-label uppercase font-medium"><?php echo ( $touchie_is_xmas && $touchie_default_night ) ? 'Bật Sáng Ban Ngày' : 'THẮP NẾN'; ?></span>
                </button>

                <!-- Kính Lúp: Tìm Hương Theo Tâm Trạng -->
                <button type="button" onclick="TouchieApp.scrollToScentMatcher()" class="p-2 text-[#6B5344] hover:text-[#C85A17] hover:bg-[#F2ECE4]/60 rounded-full transition-colors flex items-center justify-center" title="Khám phá bộ sưu tập nến" aria-label="<?php esc_attr_e( 'Xem bộ sưu tập', 'touchie-theme' ); ?>">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>

                <!-- Tài Khoản & Tra cứu đơn -->
                <a href="<?php echo esc_url( home_url( '/tai-khoan/' ) ); ?>" class="p-2 text-[#6B5344] hover:text-[#C85A17] hover:bg-[#F2ECE4]/60 rounded-full transition-colors flex items-center justify-center" title="Tài khoản &amp; Tra cứu đơn" aria-label="<?php esc_attr_e( 'Tài khoản', 'touchie-theme' ); ?>">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </a>

                <!-- Giỏ Hàng (Icon Only + Badge tròn cam chuẩn ảnh) -->
                <button onclick="TouchieApp.openDrawer()" aria-label="<?php esc_attr_e( 'Mở giỏ hàng', 'touchie-theme' ); ?>" class="touchie-cart-btn relative p-2 text-[#1C1917] hover:text-[#C85A17] hover:bg-[#F2ECE4]/60 rounded-full transition-colors flex items-center justify-center" title="Giỏ hàng">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span id="cart-count-badge" class="absolute -top-0.5 -right-0.5 bg-[#C85A17] text-white text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center leading-none">0</span>
                </button>
            </div>

        </div>

        <!-- Mobile & Tablet Responsive Header (< lg) -->
        <div class="flex lg:hidden items-center justify-between h-20">
            <!-- Mobile Hamburger -->
            <div class="flex items-center">
                <button onclick="TouchieApp.toggleMobileNav()" aria-label="<?php esc_attr_e( 'Mở menu', 'touchie-theme' ); ?>" class="p-2 -ml-2 text-[#3D2B1F] hover:text-[#C85A17] transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile Centered Logo + Slogan -->
            <div class="header-logo touchie-logo-swap flex flex-col items-center justify-center">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center justify-center">
                    <img src="<?php echo esc_url( touchie_img( 'touchie-logo-dark.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="36" style="height: 36px !important; max-height: 36px !important; width: auto !important; max-width: 140px !important; object-fit: contain !important;" class="logo-img-dark h-9 w-auto object-contain">
                    <?php if ( $touchie_is_xmas ) : ?>
                    <img src="<?php echo esc_url( touchie_img( 'touchie-logo-light.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="36" style="height: 36px !important; max-height: 36px !important; width: auto !important; max-width: 140px !important; object-fit: contain !important;" class="logo-img-light h-9 w-auto object-contain">
                    <?php endif; ?>
                </a>
                <span class="text-[9px] font-light tracking-[0.14em] text-[#6B5344] -mt-0.5">Nến thơm và quà tặng</span>
            </div>

            <!-- Mobile Candlelight Toggle, Search, Account & Cart -->
            <div class="flex items-center gap-1">
                <?php if ( $touchie_is_xmas ) : ?>
                <button type="button" onclick="window.toggleChristmasSnow && window.toggleChristmasSnow()" class="touchie-snow-toggle-btn" style="padding:4px 8px;" title="Bật/Tắt tuyết rơi" aria-label="<?php esc_attr_e( 'Bật tắt tuyết rơi', 'touchie-theme' ); ?>">
                    <span>❄</span>
                </button>
                <?php endif; ?>
                <button type="button" onclick="TouchieApp.toggleCandlelightMode()" class="candlelight-toggle-btn px-2 py-1 rounded-full border border-[#F2ECE4] bg-white text-[10px] font-medium text-[#3D2B1F] flex items-center gap-1" title="Bật/Tắt chế độ Thắp Nến">
                    <span class="touchie-flame-badge"><?php echo ( $touchie_is_xmas && $touchie_default_night ) ? '☀️' : '🕯️'; ?></span>
                </button>
                <button type="button" onclick="TouchieApp.scrollToScentMatcher()" class="p-2 text-[#3D2B1F] hover:text-[#C85A17] transition-colors flex items-center justify-center" title="Khám phá bộ sưu tập nến" aria-label="<?php esc_attr_e( 'Xem bộ sưu tập', 'touchie-theme' ); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
                <a href="<?php echo esc_url( home_url( '/tai-khoan/' ) ); ?>" aria-label="<?php esc_attr_e( 'Tài khoản', 'touchie-theme' ); ?>" class="p-2 text-[#3D2B1F] hover:text-[#C85A17] transition-colors" title="Tài khoản">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </a>
                <button onclick="TouchieApp.openDrawer()" aria-label="<?php esc_attr_e( 'Mở giỏ hàng', 'touchie-theme' ); ?>" class="touchie-cart-btn relative p-2 text-[#1C1917] hover:text-[#C85A17] transition-colors flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span id="cart-count-badge-mobile" class="absolute -top-0.5 -right-0.5 bg-[#C85A17] text-white text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center leading-none">0</span>
                </button>
            </div>
        </div>

    </div>
</header>

<!-- MOBILE NAVIGATION DRAWER -->
<div id="mobile-nav-drawer" class="fixed inset-0 z-50 overflow-hidden hidden" aria-hidden="true">
    <div onclick="TouchieApp.toggleMobileNav()" class="absolute inset-0 bg-black/50 backdrop-blur-sm transition-opacity"></div>
    <div class="fixed inset-y-0 left-0 max-w-xs w-full bg-[#FAF7F2] shadow-2xl p-6 flex flex-col justify-between border-r border-[#F2ECE4] z-10">
        <div>
            <div class="flex items-center justify-between pb-6 border-b border-[#F2ECE4]">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="touchie-logo-swap flex flex-col">
                    <img src="<?php echo esc_url( touchie_img( 'touchie-logo-dark.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="36" style="height: 36px !important; max-height: 36px !important; width: auto !important; max-width: 140px !important; object-fit: contain !important;" class="logo-img-dark h-9 w-auto object-contain">
                    <?php if ( $touchie_is_xmas ) : ?>
                    <img src="<?php echo esc_url( touchie_img( 'touchie-logo-light.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="36" style="height: 36px !important; max-height: 36px !important; width: auto !important; max-width: 140px !important; object-fit: contain !important;" class="logo-img-light h-9 w-auto object-contain">
                    <?php endif; ?>
                    <span class="text-[9px] font-light tracking-[0.14em] text-[#6B5344] mt-0.5">Nến thơm và quà tặng</span>
                </a>
                <button onclick="TouchieApp.toggleMobileNav()" class="text-[#6B5344] hover:text-[#1C1917] text-2xl p-1" aria-label="<?php esc_attr_e( 'Đóng menu', 'touchie-theme' ); ?>">&times;</button>
            </div>
            <nav class="flex flex-col gap-3.5 py-6">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="text-sm uppercase tracking-widest text-[#3D2B1F] hover:text-[#C85A17] font-medium">✦ Trang Chủ</a>
                <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="text-sm uppercase tracking-widest text-[#3D2B1F] hover:text-[#C85A17] font-medium">✦ Cửa Hàng Sản Phẩm</a>
                <div class="pl-4 flex flex-col gap-2 text-xs text-[#6B5344] border-l border-[#F2ECE4]">
                    <a href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="hover:text-[#C85A17]">🍊 Nến Thơm Warm Orange (120k)</a>
                    <a href="<?php echo esc_url( home_url( '/san-pham/creamy-butter/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="hover:text-[#C85A17]">🧁 Nến Thơm Creamy Butter (120k)</a>
                    <a href="<?php echo esc_url( home_url( '/san-pham/orchid-veil/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="hover:text-[#C85A17]">🪻 Nến Thơm Orchid Veil (120k)</a>
                    <a href="<?php echo esc_url( home_url( '/san-pham/giftset-trio/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="hover:text-[#C85A17]">🎁 Set Quà Tặng 3 Hũ (324k)</a>
                </div>
                <a href="<?php echo esc_url( home_url( '/#care-guide' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="text-sm uppercase tracking-widest text-[#3D2B1F] hover:text-[#C85A17] font-medium">✦ Tin Tức & Cẩm Nang</a>
                <a href="<?php echo esc_url( home_url( '/ve-touchie/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="text-sm uppercase tracking-widest text-[#3D2B1F] hover:text-[#C85A17] font-medium">✦ Về Chúng Tôi</a>
                <div class="pl-4 flex flex-col gap-2 text-xs text-[#6B5344] border-l border-[#F2ECE4]">
                    <a href="<?php echo esc_url( home_url( '/ve-touchie/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="hover:text-[#C85A17]">✦ Câu Chuyện Thương Hiệu</a>
                    <a href="<?php echo esc_url( home_url( '/ve-touchie/#craftsmanship' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="hover:text-[#C85A17]">🕯️ Nghệ Thuật Đổ Nến Thủ Công</a>
                    <a href="<?php echo esc_url( home_url( '/qua-tang-doanh-nghiep/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="hover:text-[#C85A17]">🎁 Quà Tặng Doanh Nghiệp B2B</a>
                </div>
                <div class="border-t border-[#F2ECE4] my-1.5"></div>
                <a href="<?php echo esc_url( home_url( '/tra-cuu-don-hang/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="text-xs uppercase tracking-wider text-[#6B5344] hover:text-[#3D2B1F]">Tra Cứu Đơn Hàng</a>
                <a href="<?php echo esc_url( home_url( '/lien-he/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="text-xs uppercase tracking-wider text-[#6B5344] hover:text-[#3D2B1F]">Liên Hệ & Hỗ Trợ</a>
            </nav>
        </div>
        <?php $header_social = function_exists( 'touchie_get_social_links' ) ? touchie_get_social_links() : array(); ?>
        <div class="border-t border-[#F2ECE4] pt-5 text-xs text-[#6B5344] space-y-2.5">
            <p>Hotline / Zalo: <a href="tel:0385315581" class="font-medium text-[#1C1917]">0385 315 581</a></p>
            <p>Email: <a href="mailto:touchie.vn@gmail.com" class="hover:underline text-[#1C1917]">touchie.vn@gmail.com</a></p>
            <div class="flex flex-wrap gap-2 pt-2">
                <a href="<?php echo esc_url( ! empty( $header_social['facebook'] ) ? $header_social['facebook'] : 'https://www.facebook.com/touchievietnam' ); ?>" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-full bg-white border border-[#F2ECE4] hover:border-[#C85A17] text-[#1C1917] text-[11px] font-medium inline-flex items-center gap-1.5">
                    <span>Facebook</span>
                </a>
                <a href="<?php echo esc_url( ! empty( $header_social['shopee'] ) ? $header_social['shopee'] : 'https://shopee.vn/touchie.vn?categoryId=100636&entryPoint=ShopByPDP&itemId=52318657722&is_from_login=true' ); ?>" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-full bg-[#C85A17] text-white text-[11px] font-semibold inline-flex items-center gap-1.5">
                    <span>Shopee Chính Thức</span>
                </a>
            </div>
        </div>
    </div>
</div>
