<?php
/**
 * Touchie Vietnam Header Template
 *
 * @package Touchie_Theme
 * @version 1.0.0
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'touchie-body' ); ?>>
<?php wp_body_open(); ?>

<!-- 1. TOP ANNOUNCEMENT BAR -->
<aside aria-label="<?php esc_attr_e( 'Thông báo ưu đãi', 'touchie-theme' ); ?>" class="touchie-announcement-bar">
    <div class="announcement-content">
        <span>✦ MIỄN PHÍ VẬN CHUYỂN TOÀN QUỐC CHO ĐƠN TỪ 399.000₫ ✦ TẶNG DIÊM DÀI VINTAGE & THIỆP THẢO MỘC ✦</span>
    </div>
</aside>

<!-- 2. BOUTIQUE STICKY HEADER -->
<header id="masthead" class="touchie-header sticky top-0 z-40 bg-[#FAF7F2]/95 backdrop-blur-md border-b border-[#F2ECE4] transition-all">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between">
        
        <!-- Mobile Hamburger Button -->
        <div class="flex items-center lg:hidden">
            <button onclick="TouchieApp.toggleMobileNav()" aria-label="<?php esc_attr_e( 'Mở menu', 'touchie-theme' ); ?>" class="p-2 -ml-2 text-[#3D2B1F] hover:text-[#C85A17] transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Left: Navigation Links (Desktop) -->
        <nav class="hidden lg:flex items-center gap-7 touchie-nav-links">
            <?php
            if ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'flex items-center gap-7',
                    'fallback_cb'    => false,
                ) );
            } else {
                ?>
                <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="nav-link">Cửa Hàng</a>
                <a href="<?php echo esc_url( home_url( '/#fragrance-pyramid' ) ); ?>" class="nav-link">3 Tầng Hương</a>
                <a href="<?php echo esc_url( home_url( '/quay-chon-huong/' ) ); ?>" class="nav-link">Chọn Mùi Hương</a>
                <a href="<?php echo esc_url( home_url( '/qua-tang-doanh-nghiep/' ) ); ?>" class="nav-link">Quà Doanh Nghiệp</a>
                <a href="<?php echo esc_url( home_url( '/ve-touchie/' ) ); ?>" class="nav-link">Về Touchie</a>
                <a href="<?php echo esc_url( home_url( '/lien-he/' ) ); ?>" class="nav-link">Liên Hệ</a>
                <?php
            }
            ?>
        </nav>

        <!-- Center: Brand Logo -->
        <div class="header-logo text-center flex items-center justify-center py-1">
            <?php
            if ( has_custom_logo() ) {
                the_custom_logo();
            } else {
                ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="group flex items-center justify-center">
                    <img src="<?php echo esc_url( touchie_img( 'touchie-logo-dark.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="h-10 sm:h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                </a>
                <?php
            }
            ?>
        </div>

        <!-- Right: Action Icons & Cart & CTA -->
        <div class="header-actions flex items-center gap-2.5 sm:gap-4">
            <button onclick="TouchieApp.scrollToScentMatcher()" class="text-xs uppercase tracking-wider text-[#6B5344] hover:text-[#C85A17] transition-colors hidden md:flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <span>Tìm Hương</span>
            </button>

            <button onclick="TouchieApp.openDrawer()" aria-label="<?php esc_attr_e( 'Mở giỏ hàng', 'touchie-theme' ); ?>" class="touchie-cart-btn relative p-2 text-[#1C1917] hover:text-[#C85A17] transition-colors flex items-center gap-2 bg-[#F2ECE4]/60 hover:bg-[#F2ECE4] px-3 sm:px-3.5 py-2 rounded-full border border-[#F2ECE4]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <span class="text-[11px] font-medium tracking-wider uppercase hidden sm:inline">Giỏ</span>
                <span id="cart-count-badge" class="bg-[#C85A17] text-white text-[10px] font-bold w-5 h-5 rounded-full flex items-center justify-center">0</span>
            </button>

            <!-- Boutique CTA Button per SITEMAP.md -->
            <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="inline-flex items-center justify-center bg-[#1C1917] hover:bg-[#C85A17] text-white text-[11px] uppercase tracking-[0.2em] font-medium px-4 sm:px-5 py-2.5 transition-all duration-300 shadow-sm hover:shadow-md rounded-sm">
                Mua Ngay
            </a>
        </div>

    </div>
</header>

<!-- MOBILE NAVIGATION DRAWER -->
<div id="mobile-nav-drawer" class="fixed inset-0 z-50 overflow-hidden hidden" aria-hidden="true">
    <div onclick="TouchieApp.toggleMobileNav()" class="absolute inset-0 bg-black/50 backdrop-blur-sm transition-opacity"></div>
    <div class="fixed inset-y-0 left-0 max-w-xs w-full bg-[#FAF7F2] shadow-2xl p-6 flex flex-col justify-between border-r border-[#F2ECE4] z-10">
        <div>
            <div class="flex items-center justify-between pb-6 border-b border-[#F2ECE4]">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()">
                    <img src="<?php echo esc_url( touchie_img( 'touchie-logo-dark.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="h-9 w-auto object-contain">
                </a>
                <button onclick="TouchieApp.toggleMobileNav()" class="text-[#6B5344] hover:text-[#1C1917] text-2xl p-1" aria-label="<?php esc_attr_e( 'Đóng menu', 'touchie-theme' ); ?>">&times;</button>
            </div>
            <nav class="flex flex-col gap-5 py-6">
                <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="text-sm uppercase tracking-widest text-[#3D2B1F] hover:text-[#C85A17]">✦ Cửa Hàng Nến Thơm</a>
                <a href="<?php echo esc_url( home_url( '/quay-chon-huong/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="text-sm uppercase tracking-widest text-[#3D2B1F] hover:text-[#C85A17]">✦ Quầy Chọn Hương Theo Tâm Trạng</a>
                <a href="<?php echo esc_url( home_url( '/qua-tang-doanh-nghiep/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="text-sm uppercase tracking-widest text-[#3D2B1F] hover:text-[#C85A17]">✦ Quà Tặng Doanh Nghiệp (B2B)</a>
                <a href="<?php echo esc_url( home_url( '/ve-touchie/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="text-sm uppercase tracking-widest text-[#3D2B1F] hover:text-[#C85A17]">✦ Câu Chuyện Thương Hiệu</a>
                <a href="<?php echo esc_url( home_url( '/cam-nang/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="text-sm uppercase tracking-widest text-[#3D2B1F] hover:text-[#C85A17]">✦ Cẩm Nang Đốt Nến</a>
                <a href="<?php echo esc_url( home_url( '/lien-he/' ) ); ?>" onclick="TouchieApp.toggleMobileNav()" class="text-sm uppercase tracking-widest text-[#3D2B1F] hover:text-[#C85A17]">✦ Liên Hệ & Hỗ Trợ</a>
            </nav>
        </div>
        <div class="border-t border-[#F2ECE4] pt-6 text-xs text-[#6B5344] space-y-2">
            <p>Hotline / Zalo: <a href="tel:0912345678" class="font-medium text-[#1C1917]">0912 345 678</a></p>
            <p>Email: <a href="mailto:boutique@touchievietnam.com" class="hover:underline">boutique@touchievietnam.com</a></p>
        </div>
    </div>
</div>
