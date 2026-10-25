<?php
/**
 * Touchie Vietnam Header Template
 * Layout: Brief Client Specification (Logo Left + Slogan, 4 Core Nav Links Center, Preserved Utility Right)
 * Colors: Original Touchie Signature Boutique Palette (Cream #FAF7F2, Border #F2ECE4, Accent #C85A17, Dark #3D2B1F)
 *
 * @package Touchie_Theme
 * @version 1.5.1
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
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
</head>
<body <?php body_class( 'touchie-body touchie-cursor-stage' ); ?>>
<?php wp_body_open(); ?>

<!-- 1. TOP ANNOUNCEMENT BAR (ORIGINAL BOUTIQUE STYLE) -->
<aside aria-label="<?php esc_attr_e( 'Thông báo ưu đãi', 'touchie-theme' ); ?>" class="touchie-announcement-bar">
    <div class="announcement-content">
        <span>✦ MIỄN PHÍ VẬN CHUYỂN TOÀN QUỐC CHO COMBO 3 HŨ (TỪ 324.000₫) ✦ TẶNG DIÊM DÀI VINTAGE & THIỆP THẢO MỘC ✦</span>
    </div>
</aside>

<!-- 2. BOUTIQUE STICKY HEADER (ORIGINAL CREAM #FAF7F2 PALETTE) -->
<header id="masthead" class="touchie-header sticky top-0 z-40 bg-[#FAF7F2]/98 backdrop-blur-sm border-b border-[#F2ECE4]" style="will-change: transform;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        
        <!-- Desktop Navigation: 3 Distinct Sections (Logo Left, Nav Center, Utilities Right) -->
        <div class="hidden lg:flex items-center justify-between h-20">
            
            <!-- BÊN TRÁI: Logo Touchie + Slogan "Nến thơm và quà tặng" -->
            <div class="flex items-center">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="group flex flex-col items-start" aria-label="<?php bloginfo( 'name' ); ?>">
                    <img src="<?php echo esc_url( touchie_img( 'touchie-logo-dark.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="40" style="height: 40px !important; max-height: 40px !important; width: auto !important; max-width: 170px !important; object-fit: contain !important;" class="h-10 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                    <span class="text-[10px] sm:text-[11px] font-light tracking-[0.16em] text-[#6B5344] mt-0.5 whitespace-nowrap">Nến thơm và quà tặng</span>
                </a>
            </div>

            <!-- Ở GIỮA: 4 Mục điều hướng cốt lõi theo Brief (Màu nguyên bản #3D2B1F hover #C85A17) -->
            <nav class="flex items-center gap-7 xl:gap-9 touchie-nav-links">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-link font-medium text-[13px] tracking-wider text-[#3D2B1F] hover:text-[#C85A17] transition-colors relative py-1">Trang Chủ</a>
                <a href="<?php echo esc_url( home_url( '/#products' ) ); ?>" class="nav-link font-medium text-[13px] tracking-wider text-[#3D2B1F] hover:text-[#C85A17] transition-colors relative py-1">Sản Phẩm</a>
                <a href="<?php echo esc_url( home_url( '/#care-guide' ) ); ?>" class="nav-link font-medium text-[13px] tracking-wider text-[#3D2B1F] hover:text-[#C85A17] transition-colors relative py-1">Tin Tức</a>
                <a href="<?php echo esc_url( home_url( '/#story' ) ); ?>" class="nav-link font-medium text-[13px] tracking-wider text-[#3D2B1F] hover:text-[#C85A17] transition-colors relative py-1">Về Chúng Tôi</a>
            </nav>

            <!-- BÊN PHẢI: Giữ nguyên 100% Cụm Tiện Ích Hiện Tại Theo Ảnh (Màu nguyên bản) -->
            <div class="flex items-center gap-2 xl:gap-3">
                <!-- Nút Công Tắc "🕯️ Thắp Nến" bo tròn chuẩn ảnh -->
                <button type="button" onclick="TouchieApp.toggleCandlelightMode()" class="candlelight-toggle-btn px-3.5 py-1.5 rounded-full border border-[#F2ECE4] bg-white hover:border-[#C85A17] shadow-sm text-[10px] uppercase tracking-wider font-semibold text-[#3D2B1F] flex items-center justify-center gap-1.5 transition-all duration-300" title="Bật/Tắt không gian ánh nến đêm" aria-label="<?php esc_attr_e( 'Chế độ thắp nến đêm', 'touchie-theme' ); ?>">
                    <span class="touchie-flame-badge text-xs">🕯️</span>
                    <span class="candlelight-label uppercase font-medium">THẮP NẾN</span>
                </button>

                <!-- Kính Lúp: Tìm Hương Theo Tâm Trạng -->
                <button type="button" onclick="TouchieApp.scrollToScentMatcher()" class="p-2 text-[#6B5344] hover:text-[#C85A17] hover:bg-[#F2ECE4]/60 rounded-full transition-colors flex items-center justify-center" title="Tìm kiếm &amp; Khám phá hương thơm" aria-label="<?php esc_attr_e( 'Tìm hương theo tâm trạng', 'touchie-theme' ); ?>">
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
            <div class="header-logo flex flex-col items-center justify-center">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center justify-center">
                    <img src="<?php echo esc_url( touchie_img( 'touchie-logo-dark.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="36" style="height: 36px !important; max-height: 36px !important; width: auto !important; max-width: 140px !important; object-fit: contain !important;" class="h-9 w-auto object-contain">
                </a>
                <span class="text-[9px] font-light tracking-[0.14em] text-[#6B5344] -mt-0.5">Nến thơm và quà tặng</span>
            </div>

            <!-- Mobile Candlelight Toggle, Search, Account & Cart -->
            <div class="flex items-center gap-1">
                <button type="button" onclick="TouchieApp.toggleCandlelightMode()" class="candlelight-toggle-btn px-2 py-1 rounded-full border border-[#F2ECE4] bg-white text-[10px] font-medium text-[#3D2B1F] flex items-center gap-1" title="Bật/Tắt chế độ Thắp Nến">
                    <span class="touchie-flame-badge">🕯️</span>
                </button>
                <button type="button" onclick="TouchieApp.scrollToScentMatcher()" class="p-2 text-[#3D2B1F] hover:text-[#C85A17] transition-colors flex items-center justify-center" title="Tìm hương theo tâm trạng" aria-label="<?php esc_attr_e( 'Tìm hương theo tâm trạng', 'touchie-theme' ); ?>">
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
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="flex flex-col">
                    <img src="<?php echo esc_url( touchie_img( 'touchie-logo-dark.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="36" style="height: 36px !important; max-height: 36px !important; width: auto !important; max-width: 140px !important; object-fit: contain !important;" class="h-9 w-auto object-contain">
                    <span class="text-[9px] font-light tracking-[0.14em] text-[#6B5344] mt-0.5">Nến thơm và quà tặng</span>
                </a>
                <button onclick="TouchieApp.toggleMobileNav()" class="text-[#6B5344] hover:text-[#1C1917] text-2xl p-1" aria-label="<?php esc_attr_e( 'Đóng menu', 'touchie-theme' ); ?>">&times;</button>
            </div>
            <nav class="flex flex-col gap-4 py-6">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="text-sm uppercase tracking-widest text-[#3D2B1F] hover:text-[#C85A17] font-medium">✦ Trang Chủ</a>
                <a href="<?php echo esc_url( home_url( '/#products' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="text-sm uppercase tracking-widest text-[#3D2B1F] hover:text-[#C85A17] font-medium">✦ Sản Phẩm</a>
                <a href="<?php echo esc_url( home_url( '/#care-guide' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="text-sm uppercase tracking-widest text-[#3D2B1F] hover:text-[#C85A17] font-medium">✦ Tin Tức</a>
                <a href="<?php echo esc_url( home_url( '/#story' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="text-sm uppercase tracking-widest text-[#3D2B1F] hover:text-[#C85A17] font-medium">✦ Về Chúng Tôi</a>
                <div class="border-t border-[#F2ECE4] my-2"></div>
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
