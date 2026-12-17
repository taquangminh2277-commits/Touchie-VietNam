<?php
/**
 * Touchie Vietnam Theme Functions & Definitions
 *
 * @package Touchie_Theme
 * @version 1.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

define( 'TOUCHIE_VERSION', '1.7.3' );
define( 'TOUCHIE_FREESHIP_THRESHOLD', 324000 );
define( 'TOUCHIE_ADMIN_EMAIL', 'touchie.vn@gmail.com' );
define( 'TOUCHIE_BANK_ID', 'ACB' );
define( 'TOUCHIE_BANK_ACCOUNT', '27258741' );
define( 'TOUCHIE_BANK_HOLDER', 'DOAN NGOC MINH CHAU' );
define( 'TOUCHIE_DIR', get_template_directory() );
define( 'TOUCHIE_URI', get_template_directory_uri() );

/**
 * Centralized Official Social & E-Commerce Channel Links
 * Configurable via WP-Admin -> Appearance -> Customize -> Kênh Chính Thức & Shopee
 */
function touchie_get_social_links() {
    return array(
        'facebook'  => trim( (string) get_theme_mod( 'touchie_social_facebook', 'https://www.facebook.com/touchievietnam' ) ),
        'instagram' => trim( (string) get_theme_mod( 'touchie_social_instagram', '' ) ),
        'tiktok'    => trim( (string) get_theme_mod( 'touchie_social_tiktok', '' ) ),
        'shopee'    => trim( (string) get_theme_mod( 'touchie_social_shopee', 'https://shopee.vn/touchie.vn?categoryId=100636&entryPoint=ShopByPDP&itemId=52318657722&is_from_login=true' ) ),
        'website'   => home_url( '/' ),
        'zalo'      => trim( (string) get_theme_mod( 'touchie_social_zalo', 'https://zalo.me/0385315581' ) ),
    );
}

/**
 * Register WP Customizer Panel for Official Channels (Facebook, Instagram, TikTok, Shopee, Zalo)
 */
function touchie_customize_register_social( $wp_customize ) {
    $wp_customize->add_section( 'touchie_social_section', array(
        'title'       => __( 'Kênh Chính Thức & Shopee (Touchie)', 'touchie-theme' ),
        'description' => __( 'Quản lý đường dẫn Facebook, Instagram, TikTok, Shopee và Zalo trên toàn website. Để trống nếu kênh chưa muốn gắn link.', 'touchie-theme' ),
        'priority'    => 30,
    ) );

    $channels = array(
        'touchie_social_facebook' => array(
            'label'   => __( '1. Link Facebook Fanpage', 'touchie-theme' ),
            'default' => 'https://www.facebook.com/touchievietnam',
        ),
        'touchie_social_instagram' => array(
            'label'   => __( '2. Link Instagram (Để trống nếu chưa gắn)', 'touchie-theme' ),
            'default' => '',
        ),
        'touchie_social_tiktok' => array(
            'label'   => __( '3. Link TikTok (Để trống nếu chưa gắn)', 'touchie-theme' ),
            'default' => '',
        ),
        'touchie_social_shopee' => array(
            'label'   => __( '4. Link Gian Hàng Shopee Chính Thức', 'touchie-theme' ),
            'default' => 'https://shopee.vn/touchie.vn?categoryId=100636&entryPoint=ShopByPDP&itemId=52318657722&is_from_login=true',
        ),
        'touchie_social_zalo' => array(
            'label'   => __( '5. Link Zalo CSKH', 'touchie-theme' ),
            'default' => 'https://zalo.me/0385315581',
        ),
        'touchie_hub_webhook_url' => array(
            'label'   => __( '6. Webhook Touchie Hub (Tùy chọn — để trống để tắt)', 'touchie-theme' ),
            'default' => '',
        ),
    );

    foreach ( $channels as $setting_id => $cfg ) {
        $wp_customize->add_setting( $setting_id, array(
            'default'           => $cfg['default'],
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        ) );

        $wp_customize->add_control( $setting_id, array(
            'label'   => $cfg['label'],
            'section' => 'touchie_social_section',
            'type'    => 'url',
        ) );
    }
}
add_action( 'customize_register', 'touchie_customize_register_social' );

/**
 * Resolve optional Touchie Omnichannel Hub Webhook URL from WP Customizer (empty = disabled)
 */
function touchie_get_hub_webhook_url() {
    $configured = trim( (string) get_theme_mod( 'touchie_hub_webhook_url', '' ) );
    return trim( (string) apply_filters( 'touchie_hub_webhook_url', $configured ) );
}

/**
 * Strip English "Category:" / "Tag:" / "Author:" archive prefixes for clean Vietnamese headings
 */
function touchie_clean_archive_title( $title ) {
    if ( is_category() ) {
        return single_cat_title( '', false );
    } elseif ( is_tag() ) {
        return single_tag_title( '', false );
    } elseif ( is_author() ) {
        return get_the_author();
    }
    return $title;
}
add_filter( 'get_the_archive_title', 'touchie_clean_archive_title' );

/**
 * Seasonal Holiday Edition Controls (1-Click Enable / Disable in WP Customizer)
 * WP-Admin -> Giao diện -> Tùy biến -> Chủ Đề Mùa Lễ Hội (Touchie)
 */
function touchie_get_season_mode() {
    $mode = sanitize_key( (string) get_theme_mod( 'touchie_season_mode', 'christmas' ) );
    return in_array( $mode, array( 'christmas', 'newyear', 'none' ), true ) ? $mode : 'christmas';
}

function touchie_is_christmas_mode() {
    return in_array( touchie_get_season_mode(), array( 'christmas', 'newyear' ), true );
}

function touchie_get_seasonal_config() {
    $mode = touchie_get_season_mode();
    $default_announcement = ( 'newyear' === $mode )
        ? '✦ CHÀO NĂM MỚI 2027: TẶNG THIỆP CHÚC TẾT DƯƠNG LỊCH & RUY BĂNG NHUNG CHO SET 3 HŨ (324.000₫) ✦'
        : '✦ MÙA LỄ HỘI 2026: TẶNG THIỆP GIÁNG SINH VIẾT TAY & RUY BĂNG NHUNG CHO SET 3 HŨ (324.000₫) ✦';

    $custom_announcement = trim( (string) get_theme_mod( 'touchie_xmas_announcement', '' ) );

    return array(
        'mode'         => $mode,
        'enabled'      => touchie_is_christmas_mode(),
        'defaultNight' => (bool) get_theme_mod( 'touchie_xmas_default_night', true ),
        'snowEnabled'  => (bool) get_theme_mod( 'touchie_xmas_snow_enabled', true ),
        'announcement' => '' !== $custom_announcement ? $custom_announcement : $default_announcement,
        'cutoffDate'   => trim( (string) get_theme_mod( 'touchie_xmas_cutoff_date', '2026-12-20T23:59:59+07:00' ) ),
        'cutoffLabel'  => trim( (string) get_theme_mod( 'touchie_xmas_cutoff_label', 'Ship tỉnh kịp Noel:' ) ),
    );
}

function touchie_customize_register_seasonal( $wp_customize ) {
    $wp_customize->add_section( 'touchie_seasonal_section', array(
        'title'       => __( 'Chủ Đề Mùa Lễ Hội — Giáng Sinh (Touchie)', 'touchie-theme' ),
        'description' => __( 'Bật/tắt toàn bộ giao diện Giáng Sinh 2026 chỉ bằng 1 click. Chọn "Tắt" sau 02/01/2027 để quay về bản gốc v1.6.7.', 'touchie-theme' ),
        'priority'    => 28,
    ) );

    $wp_customize->add_setting( 'touchie_season_mode', array(
        'default'           => 'christmas',
        'sanitize_callback' => 'sanitize_key',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'touchie_season_mode', array(
        'label'   => __( '1. Chế độ giao diện mùa lễ', 'touchie-theme' ),
        'section' => 'touchie_seasonal_section',
        'type'    => 'select',
        'choices' => array(
            'christmas' => __( 'Bật — Giáng Sinh 2026 (Holiday Edition)', 'touchie-theme' ),
            'newyear'   => __( 'Bật — Chào Năm Mới 2027 (Giữ khung mùa đông)', 'touchie-theme' ),
            'none'      => __( 'Tắt — Quay về giao diện gốc Touchie', 'touchie-theme' ),
        ),
    ) );

    $wp_customize->add_setting( 'touchie_xmas_default_night', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'touchie_xmas_default_night', array(
        'label'   => __( '2. Mặc định bật "Đêm Giáng Sinh" (nền tối ấm áp) khi khách vừa vào web', 'touchie-theme' ),
        'section' => 'touchie_seasonal_section',
        'type'    => 'checkbox',
    ) );

    $wp_customize->add_setting( 'touchie_xmas_snow_enabled', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'touchie_xmas_snow_enabled', array(
        'label'   => __( '3. Bật hiệu ứng tuyết rơi & bụi vàng nhẹ (khách vẫn tự tắt được)', 'touchie-theme' ),
        'section' => 'touchie_seasonal_section',
        'type'    => 'checkbox',
    ) );

    $wp_customize->add_setting( 'touchie_xmas_announcement', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'touchie_xmas_announcement', array(
        'label'       => __( '4. Nội dung thanh thông báo đầu trang (để trống dùng mặc định)', 'touchie-theme' ),
        'section'     => 'touchie_seasonal_section',
        'type'        => 'text',
        'input_attrs' => array(
            'placeholder' => '✦ MÙA LỄ HỘI 2026: TẶNG THIỆP GIÁNG SINH VIẾT TAY...',
        ),
    ) );

    $wp_customize->add_setting( 'touchie_xmas_cutoff_date', array(
        'default'           => '2026-12-20T23:59:59+07:00',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'touchie_xmas_cutoff_date', array(
        'label'       => __( '5. Mốc đếm ngược hạn giao hàng (ISO 8601)', 'touchie-theme' ),
        'description' => __( 'Đổi sang 2026-12-24T18:00:00+07:00 sau ngày 20/12 cho đơn hỏa tốc Hà Nội.', 'touchie-theme' ),
        'section'     => 'touchie_seasonal_section',
        'type'        => 'text',
    ) );

    $wp_customize->add_setting( 'touchie_xmas_cutoff_label', array(
        'default'           => 'Ship tỉnh kịp Noel:',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'touchie_xmas_cutoff_label', array(
        'label'   => __( '6. Nhãn đếm ngược trên thanh thông báo', 'touchie-theme' ),
        'section' => 'touchie_seasonal_section',
        'type'    => 'text',
    ) );
}
add_action( 'customize_register', 'touchie_customize_register_seasonal' );

/**
 * Append Seasonal Body Classes when Holiday Mode is enabled
 */
function touchie_seasonal_body_classes( $classes ) {
    if ( touchie_is_christmas_mode() ) {
        $cfg       = touchie_get_seasonal_config();
        $classes[] = 'touchie-xmas';
        $classes[] = 'touchie-season-' . $cfg['mode'];
        if ( ! empty( $cfg['defaultNight'] ) ) {
            $classes[] = 'touchie-xmas-night';
            $classes[] = 'candlelight-mode';
        }
        if ( empty( $cfg['snowEnabled'] ) ) {
            $classes[] = 'touchie-snow-off';
        }
    }
    return $classes;
}
add_filter( 'body_class', 'touchie_seasonal_body_classes' );

/**
 * Output Organization JSON-LD Schema with Official Connected Channels (sameAs)
 */
function touchie_output_organization_schema() {
    $links   = touchie_get_social_links();
    $same_as = array();

    foreach ( array( 'facebook', 'shopee', 'instagram', 'tiktok' ) as $key ) {
        if ( ! empty( $links[ $key ] ) ) {
            $same_as[] = esc_url_raw( $links[ $key ] );
        }
    }

    $schema = array(
        '@context'     => 'https://schema.org',
        '@type'        => 'Organization',
        'name'         => 'Touchie Vietnam',
        'alternateName'=> 'Touchie Vietnam — Nến thơm và quà tặng',
        'url'          => home_url( '/' ),
        'logo'         => touchie_img( 'touchie-logo-dark.png' ),
        'contactPoint' => array(
            '@type'             => 'ContactPoint',
            'telephone'         => '+84-38-531-5581',
            'contactType'       => 'customer service',
            'areaServed'        => 'VN',
            'availableLanguage' => array( 'Vietnamese' ),
        ),
        'sameAs'       => array_values( array_unique( $same_as ) ),
    );

    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'touchie_output_organization_schema', 20 );

/**
 * Ensure Permalinks and Rewrite Rules adhere 100% to SITEMAP.md
 */
function touchie_live_site_sync() {
    // 0. Ensure Live Store is open so visitors see the full Luxury Flagship experience
    if ( get_option( 'woocommerce_coming_soon' ) !== 'no' ) {
        update_option( 'woocommerce_coming_soon', 'no' );
    }
    if ( get_option( 'woocommerce_store_pages_only' ) !== 'no' ) {
        update_option( 'woocommerce_store_pages_only', 'no' );
    }

    // 1. Custom rewrite rules for /cam-nang/<slug>/ so both /cam-nang/<slug>/ and /<slug>/ resolve cleanly
    add_rewrite_rule(
        '^cam-nang/([^/]+)/?$',
        'index.php?name=$matches[1]',
        'top'
    );

    // 3. Align WooCommerce permalinks and blog permalinks with SITEMAP.md
    $synced_ver = get_option( 'touchie_sitemap_sync_ver', '' );
    if ( $synced_ver !== TOUCHIE_VERSION ) {
        $wc_permalinks = get_option( 'woocommerce_permalinks', array() );
        $wc_permalinks['product_base']           = '/san-pham';
        $wc_permalinks['category_base']          = 'danh-muc';
        $wc_permalinks['tag_base']               = 'the-san-pham';
        $wc_permalinks['use_verbose_page_rules'] = true;
        update_option( 'woocommerce_permalinks', $wc_permalinks );

        // Ensure cam-nang page is linked as page_for_posts if present
        $cam_nang_page = get_page_by_path( 'cam-nang' );
        if ( $cam_nang_page && ! is_wp_error( $cam_nang_page ) ) {
            update_option( 'page_for_posts', $cam_nang_page->ID );
        }

        // Ensure /ve-touchie/ (Về Chúng Tôi - Câu Chuyện Thương Hiệu) page exists per SITEMAP.md 2.4
        $ve_touchie_page = get_page_by_path( 've-touchie' );
        if ( ! $ve_touchie_page || is_wp_error( $ve_touchie_page ) ) {
            wp_insert_post( array(
                'post_title'   => 'Về Chúng Tôi — Câu Chuyện Thương Hiệu Touchie Vietnam',
                'post_name'    => 've-touchie',
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '<p>Touchie Vietnam — Thương hiệu nến thơm thực vật thủ công và quà tặng tinh tế tại Việt Nam.</p>',
            ) );
        }

        // Sync official Facebook & Shopee URLs in /lien-he/ page content if present
        $lien_he_page = get_page_by_path( 'lien-he' );
        if ( $lien_he_page && ! is_wp_error( $lien_he_page ) ) {
            $lh_content = $lien_he_page->post_content;
            $lh_updated = str_replace(
                array( 'https://facebook.com/touchie.vn', 'facebook.com/touchie.vn', 'https://shopee.vn"' ),
                array( 'https://www.facebook.com/touchievietnam', 'facebook.com/touchievietnam', 'https://shopee.vn/touchie.vn?categoryId=100636&entryPoint=ShopByPDP&itemId=52318657722&is_from_login=true"' ),
                $lh_content
            );
            if ( $lh_updated !== $lh_content ) {
                wp_update_post( array(
                    'ID'           => $lien_he_page->ID,
                    'post_content' => $lh_updated,
                ) );
            }
        }

        flush_rewrite_rules( false );
        update_option( 'touchie_sitemap_sync_ver', TOUCHIE_VERSION );
    }
}
add_action( 'init', 'touchie_live_site_sync' );

// Filter post permalinks to always output /cam-nang/<slug>/ per SITEMAP.md
function touchie_custom_post_permalink( $permalink, $post ) {
    if ( is_object( $post ) && $post->post_type === 'post' && $post->post_status === 'publish' ) {
        return home_url( '/cam-nang/' . $post->post_name . '/' );
    }
    return $permalink;
}
add_filter( 'post_link', 'touchie_custom_post_permalink', 10, 2 );

// Prevent canonical redirect from stripping /cam-nang/ prefix on single posts
function touchie_prevent_cam_nang_canonical_strip( $redirect_url, $requested_url ) {
    if ( strpos( $requested_url, '/cam-nang/' ) !== false && is_singular( 'post' ) ) {
        return false;
    }
    return $redirect_url;
}
add_filter( 'redirect_canonical', 'touchie_prevent_cam_nang_canonical_strip', 10, 2 );

/**
 * Intercept template for Coming Soon mode
 * Shows branded Coming Soon landing page to non-logged-in visitors across the whole site.
 * Logged-in administrators can preview and manage the live site normally.
 */
function touchie_coming_soon_template_include( $template ) {
    $is_coming_soon = get_option( 'woocommerce_coming_soon' ) === 'yes';

    if ( $is_coming_soon && ! current_user_can( 'manage_options' ) && ! is_user_logged_in() ) {
        $coming_soon_file = TOUCHIE_DIR . '/coming-soon.php';
        if ( file_exists( $coming_soon_file ) ) {
            return $coming_soon_file;
        }
    }
    return $template;
}
add_filter( 'template_include', 'touchie_coming_soon_template_include', 99 );

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function touchie_setup() {
    load_theme_textdomain( 'touchie-theme', TOUCHIE_DIR . '/languages' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    set_post_thumbnail_size( 600, 600, true );
    add_image_size( 'touchie-product', 800, 800, true );
    add_image_size( 'touchie-hero', 1200, 800, true );

    register_nav_menus( array(
        'primary' => __( 'Menu Chính (Header)', 'touchie-theme' ),
        'footer'  => __( 'Menu Chân Trang (Footer)', 'touchie-theme' ),
    ) );

    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    add_theme_support( 'site-icon' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'touchie_setup' );

function touchie_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'touchie_content_width', 1200 );
}
add_action( 'after_setup_theme', 'touchie_content_width', 0 );

function touchie_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Thanh bên Cẩm nang (Sidebar)', 'touchie-theme' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Khu vực hiển thị widget ở trang bài viết và cẩm nang.', 'touchie-theme' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s mb-8 p-6 bg-white border border-[#F2ECE4]">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title font-luxury text-xl text-[#1C1917] mb-4 pb-2 border-b border-[#F2ECE4]">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'touchie_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function touchie_scripts() {
    // 1. Google Fonts: Pruned to active weights only (Montserrat 700-900, Quicksand 400-700, Cormorant Garamond 400/italic, + Dancing Script 700 in Holiday mode)
    $google_fonts_url = 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;1,400;1,700&family=Montserrat:wght@700;800;900&family=Quicksand:wght@400;500;600;700&display=swap';
    if ( touchie_is_christmas_mode() ) {
        $google_fonts_url = 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;1,400;1,700&family=Dancing+Script:wght@700&family=Montserrat:wght@700;800;900&family=Quicksand:wght@400;500;600;700&display=swap';
    }
    wp_enqueue_style(
        'touchie-google-fonts',
        $google_fonts_url,
        array(),
        null
    );

    // 2. Compiled Production Tailwind CSS (Instant static render, ~32KB)
    wp_enqueue_style(
        'touchie-tailwind-compiled',
        TOUCHIE_URI . '/assets/css/tailwind.min.css',
        array(),
        TOUCHIE_VERSION
    );

    // 3. Main Theme Stylesheet (Metadata + Base)
    wp_enqueue_style( 'touchie-style', get_stylesheet_uri(), array(), TOUCHIE_VERSION );

    // 4. Comprehensive Boutique CSS
    wp_enqueue_style(
        'touchie-main-css',
        TOUCHIE_URI . '/assets/css/main.css',
        array( 'touchie-style' ),
        TOUCHIE_VERSION
    );

    // 4b. Seasonal Holiday Edition CSS (Zero-bleed: only enqueued when Holiday mode is ON)
    if ( touchie_is_christmas_mode() ) {
        wp_enqueue_style(
            'touchie-christmas-css',
            TOUCHIE_URI . '/assets/css/christmas.css',
            array( 'touchie-main-css' ),
            TOUCHIE_VERSION
        );
    }

    // 5. Vanilla JavaScript Logic (Deferred so HTML parsing & LCP are never blocked)
    wp_enqueue_script(
        'touchie-main-js',
        TOUCHIE_URI . '/assets/js/main.js',
        array(),
        TOUCHIE_VERSION,
        array(
            'in_footer' => true,
            'strategy'  => 'defer',
        )
    );

    // 5b. Seasonal Holiday Edition JS (Deferred)
    if ( touchie_is_christmas_mode() ) {
        wp_enqueue_script(
            'touchie-christmas-js',
            TOUCHIE_URI . '/assets/js/christmas.js',
            array( 'touchie-main-js' ),
            TOUCHIE_VERSION,
            array(
                'in_footer' => true,
                'strategy'  => 'defer',
            )
        );
    }

    // 6. Localize Script for AJAX and Dynamic URLs
    wp_localize_script( 'touchie-main-js', 'touchieData', array(
        'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
        'nonce'       => wp_create_nonce( 'touchie_order_nonce' ),
        'themeUrl'    => TOUCHIE_URI,
        'siteUrl'     => home_url( '/' ),
        'isWc'        => class_exists( 'WooCommerce' ),
        'currency'    => '₫',
        'socialLinks' => touchie_get_social_links(),
        'bankId'      => TOUCHIE_BANK_ID,
        'bankAccount' => TOUCHIE_BANK_ACCOUNT,
        'bankHolder'  => TOUCHIE_BANK_HOLDER,
        'seasonal'    => touchie_get_seasonal_config(),
    ) );
}
add_action( 'wp_enqueue_scripts', 'touchie_scripts' );

/**
 * Performance: Preload LCP Hero / Product WebP image early in <head>
 */
function touchie_preload_lcp_image() {
    if ( is_front_page() ) {
        echo '<link rel="preload" as="image" type="image/webp" href="' . esc_url( touchie_img( 'warm-orange.png' ) ) . '" fetchpriority="high">' . "\n";
    } elseif ( function_exists( 'is_product' ) && is_product() ) {
        global $post;
        $slug = $post ? $post->post_name : 'warm-orange';
        $all  = touchie_get_all_catalog_products();
        if ( isset( $all[ $slug ]['image'] ) && empty( $all[ $slug ]['hidden_in_shop'] ) ) {
            echo '<link rel="preload" as="image" type="image/webp" href="' . esc_url( $all[ $slug ]['image'] ) . '" fetchpriority="high">' . "\n";
        }
    }
}
add_action( 'wp_head', 'touchie_preload_lcp_image', 2 );

/**
 * Performance: Disable unnecessary WordPress Emoji script & styles site-wide
 */
function touchie_disable_emojis() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'touchie_disable_emojis' );

/**
 * Performance: Dequeue unused WooCommerce / Wishlist / Block assets on custom Touchie boutique pages.
 * Keeps /tai-khoan/, /gio-hang/, /thanh-toan/, /wishlist/ and WP-Admin 100% untouched.
 */
function touchie_optimize_storefront_assets() {
    if ( is_admin() ) {
        return;
    }

    $is_wc_native_page = ( function_exists( 'is_cart' ) && is_cart() )
        || ( function_exists( 'is_checkout' ) && is_checkout() )
        || ( function_exists( 'is_account_page' ) && is_account_page() )
        || is_page( array( 'wishlist', 'gio-hang', 'thanh-toan', 'tai-khoan' ) );

    if ( $is_wc_native_page ) {
        return;
    }

    // 1. Dequeue legacy WooCommerce stylesheets (our boutique templates use compiled Tailwind CSS)
    foreach ( array( 'woocommerce-layout', 'woocommerce-smallscreen', 'woocommerce-general', 'wc-blocks-style', 'wc-blocks-vendors-style', 'woocommerce-inline' ) as $h ) {
        wp_dequeue_style( $h );
    }

    // 2. Dequeue TI Wishlist CSS/Webfont/JS on custom storefront pages
    foreach ( array( 'tinvwl', 'tinvwl-webfont', 'tinvwl-webfont-font' ) as $h ) {
        wp_dequeue_style( $h );
        wp_dequeue_script( $h );
    }

    // 3. Dequeue unused WooCommerce frontend JS (Touchie runs its own pure Vanilla JS Cart & Checkout Drawer)
    foreach ( array( 'wc-cart-fragments', 'woocommerce', 'wc-add-to-cart', 'jquery-blockui', 'js-cookie', 'sourcebuster-js', 'wc-order-attribution' ) as $h ) {
        wp_dequeue_script( $h );
    }

    // 4. Dequeue WP Gutenberg block CSS on non-blog custom templates
    if ( ! is_singular( 'post' ) ) {
        foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles' ) as $h ) {
            wp_dequeue_style( $h );
        }
    }

    // 5. Dequeue jQuery for anonymous guests on custom storefront pages (100% Vanilla JS theme)
    if ( ! is_user_logged_in() ) {
        wp_deregister_script( 'jquery' );
        wp_deregister_script( 'jquery-core' );
        wp_deregister_script( 'jquery-migrate' );
    }
}
add_action( 'wp_enqueue_scripts', 'touchie_optimize_storefront_assets', 999 );

/**
 * Helper: Get Asset Image URI (Auto-upgrades .png to optimized .webp when available)
 */
function touchie_img( $filename ) {
    $safe = sanitize_file_name( $filename );
    if ( preg_match( '/\.png$/i', $safe ) ) {
        $webp = preg_replace( '/\.png$/i', '.webp', $safe );
        if ( file_exists( TOUCHIE_DIR . '/assets/images/' . $webp ) ) {
            $safe = $webp;
        }
    }
    return TOUCHIE_URI . '/assets/images/' . $safe;
}

/**
 * Default Signature Trio Products (Used on Home Page)
 */
function touchie_get_default_products() {
    $all = touchie_get_all_catalog_products();
    return array(
        'warm-orange'   => $all['warm-orange'],
        'creamy-butter' => $all['creamy-butter'],
        'orchid-veil'   => $all['orchid-veil'],
    );
}

/**
 * Full Boutique Catalog Data (All 7 Products across 4 Sitemap Categories)
 */
function touchie_get_all_catalog_products() {
    return array(
        'warm-orange' => array(
            'id'             => 'warm-orange',
            'name'           => 'Nến Thơm Warm Orange',
            'short_name'     => 'Warm Orange',
            'sub_title'      => 'Hũ Thủy Tinh Hổ Phách 100gr',
            'category'       => 'Citrus & Wood',
            'cat_slug'       => 'nen-hu-don',
            'cat_label'      => 'Nến Hũ Đơn 100gr',
            'scent_group'    => 'wood',
            'price_group'    => 'under200',
            'badge'          => 'Best Seller',
            'price'          => 120000,
            'regular_price'  => 150000,
            'image'          => touchie_img( 'warm-orange.png' ),
            'gallery'        => array( touchie_img( 'warm-orange.png' ) ),
            'desc'           => 'Sự kết hợp ấm áp giữa hương cam chín mọng, gỗ ấm mộc mạc và hổ phách dịu nhẹ — mang lại cảm giác thư thái, cân bằng và làm mới không gian sống của bạn.',
            'top_note'       => 'Cam chín',
            'top_desc'       => 'Hương cam chín mọng tươi mát, đánh thức năng lượng tích cực ngay khi vừa thắp.',
            'heart_note'     => 'Gỗ ấm',
            'heart_desc'     => 'Nốt gỗ mộc mạc dịu êm, tạo cảm giác ấm cúng và an yên khắp căn phòng.',
            'base_note'      => 'Hổ phách',
            'base_desc'      => 'Hương hổ phách trầm lắng lưu giữ hơi ấm bền lâu trong không gian.',
            'weight'         => '100gr (Hũ thủy tinh hổ phách nắp nhôm đen)',
            'wax_type'       => '100% Sáp cọ & Sáp đậu nành thực vật',
            'wick_type'      => 'Sợi cotton tự nhiên không chì',
            'burn_time'      => '~15 giờ liên tục',
            'room_size'      => '20 - 60m²',
            'scent_strength' => '4/5',
            'tag'            => 'Cam Chín • Gỗ Ấm • Hổ Phách',
            'mood_key'       => 'Cần Xua Tan Áp Lực',
            'mood_icon'      => '🍊',
        ),
        'creamy-butter' => array(
            'id'             => 'creamy-butter',
            'name'           => 'Nến Thơm Creamy Butter',
            'short_name'     => 'Creamy Butter',
            'sub_title'      => 'Hũ Thủy Tinh Hổ Phách 100gr',
            'category'       => 'Gourmand & Vanilla',
            'cat_slug'       => 'nen-hu-don',
            'cat_label'      => 'Nến Hũ Đơn 100gr',
            'scent_group'    => 'gourmand',
            'price_group'    => 'under200',
            'badge'          => 'Ngọt Dịu',
            'price'          => 120000,
            'regular_price'  => 150000,
            'image'          => touchie_img( 'creamy-butter.png' ),
            'gallery'        => array( touchie_img( 'creamy-butter.png' ) ),
            'desc'           => 'Hòa quyện ngọt ngào giữa bơ tươi béo ngậy, vani êm dịu và hạnh nhân bùi thơm — mang lại cảm giác vỗ về, ấm áp như được cuộn tròn trong chiếc chăn êm.',
            'top_note'       => 'Bơ tươi',
            'top_desc'       => 'Vị bơ béo ngậy ngọt lành, mở ra không gian ấm áp như gian bếp nhỏ.',
            'heart_note'     => 'Vani',
            'heart_desc'     => 'Nốt vani dịu ngọt, ôm ấp cảm xúc và xua tan mọi âu lo sau ngày dài.',
            'base_note'      => 'Hạnh nhân',
            'base_desc'      => 'Hương hạnh nhân bùi thơm vương vấn, ru bạn vào giấc ngủ thật sâu.',
            'weight'         => '100gr (Hũ thủy tinh hổ phách nắp nhôm đen)',
            'wax_type'       => '100% Sáp cọ & Sáp đậu nành thực vật',
            'wick_type'      => 'Sợi cotton tự nhiên không chì',
            'burn_time'      => '~15 giờ liên tục',
            'room_size'      => '20 - 60m²',
            'scent_strength' => '5/5',
            'tag'            => 'Bơ Tươi • Vani • Hạnh Nhân',
            'mood_key'       => 'Cần Vỗ Về Ngọt Ngào',
            'mood_icon'      => '🧁',
        ),
        'orchid-veil' => array(
            'id'             => 'orchid-veil',
            'name'           => 'Nến Thơm Orchid Veil',
            'short_name'     => 'Orchid Veil',
            'sub_title'      => 'Hũ Thủy Tinh Hổ Phách 100gr',
            'category'       => 'Floral & Sandalwood',
            'cat_slug'       => 'nen-hu-don',
            'cat_label'      => 'Nến Hũ Đơn 100gr',
            'scent_group'    => 'floral',
            'price_group'    => 'under200',
            'badge'          => 'Thư Giãn',
            'price'          => 120000,
            'regular_price'  => 150000,
            'image'          => touchie_img( 'orchid-veil.png' ),
            'gallery'        => array( touchie_img( 'orchid-veil.png' ) ),
            'desc'           => 'Nốt sương mai thanh mát kết hợp cùng hoa phong lan dịu dàng trên nền gỗ đàn hương trầm ấm — giúp không gian trở nên yên ả, tinh tế và thanh lọc tâm trí.',
            'top_note'       => 'Sương mai',
            'top_desc'       => 'Cảm giác mát lành, trong trẻo như bầu không khí buổi sớm mai.',
            'heart_note'     => 'Hoa phong lan',
            'heart_desc'     => 'Hương lan rừng tao nhã, nhẹ nhàng thanh lọc tâm trí và giảm căng thẳng.',
            'base_note'      => 'Gỗ đàn hương',
            'base_desc'      => 'Nốt gỗ trầm ấm lắng đọng, hoàn hảo cho góc làm việc, đọc sách hay thư giãn.',
            'weight'         => '100gr (Hũ thủy tinh hổ phách nắp nhôm đen)',
            'wax_type'       => '100% Sáp cọ & Sáp đậu nành thực vật',
            'wick_type'      => 'Sợi cotton tự nhiên không chì',
            'burn_time'      => '~15 giờ liên tục',
            'room_size'      => '20 - 60m²',
            'scent_strength' => '4/5',
            'tag'            => 'Sương Mai • Hoa Phong Lan • Gỗ Đàn Hương',
            'mood_key'       => 'Cần Tĩnh Lặng & Tập Trung',
            'mood_icon'      => '🪻',
        ),
        'giftset-trio' => array(
            'id'             => 'giftset-trio',
            'name'           => 'Hộp Quà Tặng 3 Mùi Signature (The Trio Giftset)',
            'short_name'     => 'Set quà Combo 3 mùi hương',
            'sub_title'      => 'Trọn Bộ 3 Hũ 100gr + Hộp Quà Cứng & Diêm Dài',
            'category'       => 'Luxury Gift Box',
            'cat_slug'       => 'set-qua-tang',
            'cat_label'      => 'Set Quà Tặng Cao Cấp',
            'scent_group'    => 'wood gourmand floral',
            'price_group'    => '200to500',
            'badge'          => 'Giảm 10% + Freeship',
            'price'          => 324000,
            'regular_price'  => 450000,
            'image'          => touchie_img( 'warm-orange.png' ),
            'gallery'        => array( touchie_img( 'warm-orange.png' ), touchie_img( 'creamy-butter.png' ), touchie_img( 'orchid-veil.png' ) ),
            'desc'           => 'Hộp quà cao cấp gồm trọn bộ 3 mùi hương nến thơm Touchie (Cam ấm, Bơ béo, Lan gỗ), tặng kèm lọ diêm gỗ dài vintage và thiệp thảo mộc viết tay — món quà tinh tế trao gửi cảm xúc trọn vẹn.',
            'top_note'       => 'Cam chín • Bơ tươi • Sương mai',
            'top_desc'       => 'Trải nghiệm đủ 3 cung bậc mở đầu: Sảng khoái, Ngọt ngào và Thanh khiết.',
            'heart_note'     => 'Gỗ ấm • Vani • Hoa phong lan',
            'heart_desc'       => 'Linh hoạt thay đổi mùi hương theo từng thời điểm trong ngày.',
            'base_note'      => 'Hổ phách • Hạnh nhân • Gỗ đàn hương',
            'base_desc'      => 'Lưu hương bền bỉ, món quà tinh tế cho mọi dịp đặc biệt.',
            'weight'         => '3 x 100gr (Tổng 300gr sáp thực vật)',
            'wax_type'       => '100% Sáp cọ & Sáp đậu nành thực vật',
            'wick_type'      => 'Sợi cotton tự nhiên + Tặng lọ diêm dài',
            'burn_time'      => '~45 giờ tổng thời gian cháy (15h/hũ)',
            'room_size'      => '20 - 60m²',
            'scent_strength' => '5/5',
            'tag'            => 'Trọn Bộ 3 Mùi • Hộp Quà & Thiệp',
            'mood_key'       => 'Quà Tặng Tinh Tế',
            'mood_icon'      => '🎁',
        ),
        'combo-2-hu-tu-chon' => array(
            'id'             => 'combo-2-hu-tu-chon',
            'name'           => 'Combo 2 Hũ Nến Thơm Tự Chọn (Tiết Kiệm)',
            'short_name'     => 'Combo 2 Hũ Tự Chọn',
            'sub_title'      => 'Tự Chọn 2 Mùi Hương 100gr Bất Kỳ',
            'category'       => 'Value Duo Bundle',
            'cat_slug'       => 'combo-tiet-kiem',
            'cat_label'      => 'Combo Tiết Kiệm',
            'scent_group'    => 'wood gourmand floral',
            'price_group'    => '200to500',
            'badge'          => 'Tiết kiệm 10%',
            'price'          => 216000,
            'regular_price'  => 300000,
            'image'          => touchie_img( 'creamy-butter.png' ),
            'gallery'        => array( touchie_img( 'creamy-butter.png' ), touchie_img( 'warm-orange.png' ), touchie_img( 'orchid-veil.png' ) ),
            'desc'           => 'Combo tiết kiệm gồm 02 hũ nến thơm 100gr tùy chọn mùi hương (Warm Orange, Creamy Butter hoặc Orchid Veil). Giải pháp hoàn hảo để luân phiên mùi hương cho phòng khách và phòng ngủ.',
            'top_note'       => 'Tùy chọn kết hợp 2 trong 3 mùi hương Signature',
            'top_desc'       => 'Ghi chú mùi hương bạn chọn trong giỏ hàng (VD: 1 Warm Orange + 1 Creamy Butter).',
            'heart_note'     => 'Sáp thực vật thiên nhiên tỏa hương đồng đều',
            'heart_desc'     => 'Phối hợp hoàn hảo giữa nốt hương ban ngày (tập trung) và ban đêm (ngủ sâu).',
            'base_note'      => 'Hổ phách • Hạnh nhân • Gỗ đàn hương',
            'base_desc'      => 'Tặng kèm diêm dài vintage và thiệp cảm ơn trong mỗi đơn hàng.',
            'weight'         => '2 x 100gr (Tổng 200gr sáp thực vật)',
            'wax_type'       => '100% Sáp cọ & Sáp đậu nành thực vật',
            'wick_type'      => 'Sợi cotton tự nhiên không chì',
            'burn_time'      => '~30 giờ tổng thời gian cháy (15h/hũ)',
            'room_size'      => '20 - 60m²',
            'scent_strength' => '4.5/5',
            'tag'            => 'Tự Chọn 2 Mùi • Tiết Kiệm Ngay',
            'mood_key'       => 'Combo Đôi Linh Hoạt',
            'mood_icon'      => '🕯️',
        ),
        'bo-phu-kien-cham-soc-nen' => array(
            'id'             => 'bo-phu-kien-cham-soc-nen',
            'hidden_in_shop' => true, // Tạm ẩn khỏi cửa hàng cho tới khi có ảnh chụp sản phẩm thật
            'name'           => 'Bộ Phụ Kiện Chăm Sóc Nến 3 Món (Đen Nhám)',
            'short_name'     => 'Bộ Phụ Kiện Nến 3 Món',
            'sub_title'      => 'Kéo Cắt Bấc • Chuông Dập Lửa • Khay Đựng',
            'category'       => 'Candle Care Tools',
            'cat_slug'       => 'phu-kien-nen',
            'cat_label'      => 'Phụ Kiện Nến',
            'scent_group'    => 'accessory',
            'price_group'    => 'under200',
            'badge'          => 'Mới',
            'price'          => 129000,
            'regular_price'  => 169000,
            'image'          => touchie_img( 'warm-orange.png' ),
            'gallery'        => array( touchie_img( 'warm-orange.png' ) ),
            'desc'           => 'Bộ dụng cụ chăm sóc nến chuyên dụng bằng thép không gỉ sơn tĩnh điện đen nhám: gồm Kéo cắt bấc chống rơi tàn, Chuông chụp tắt nến không khói và Khay đặt sang trọng.',
            'top_note'       => 'Kéo cắt bấc cong chuyên dụng (Wick Trimmer)',
            'top_desc'       => 'Giúp cắt gọn bấc nến ở độ dài chuẩn 0.5cm sâu trong hũ mà không làm rơi muội đen vào sáp.',
            'heart_note'     => 'Chuông chụp tắt lửa (Candle Snuffer)',
            'heart_desc'     => 'Tắt ngọn lửa êm ái bằng cách ngăn oxy, không gây khói khét hay bắn sáp nóng.',
            'base_note'      => 'Khay thép sơn tĩnh điện chống gỉ',
            'base_desc'      => 'Giữ bàn trà sạch sẽ và tô điểm góc decor chuẩn phong cách Boutique.',
            'weight'         => 'Bộ 3 món (Thép không gỉ mạ đen nhám)',
            'wax_type'       => 'Phụ kiện chăm sóc nến chuyên dụng',
            'wick_type'      => 'Tương thích mọi loại bấc cotton & bấc gỗ',
            'burn_time'      => 'Sử dụng bền bỉ trọn đời',
            'room_size'      => 'Phụ kiện bàn trà / Phòng ngủ',
            'scent_strength' => 'Chuẩn Boutique',
            'tag'            => 'Kéo Cắt Bấc • Chuông Dập • Khay',
            'mood_key'       => 'Chăm Sóc Nến Chuẩn',
            'mood_icon'      => '✂️',
        ),
        'diem-go-dai-vintage' => array(
            'id'             => 'diem-go-dai-vintage',
            'hidden_in_shop' => true, // Tạm ẩn khỏi cửa hàng cho tới khi có ảnh chụp sản phẩm thật
            'name'           => 'Lọ Diêm Gỗ Dài Vintage Touchie (50 Que)',
            'short_name'     => 'Lọ Diêm Dài Vintage',
            'sub_title'      => 'Que Gỗ Thông Dài 10cm Trong Lọ Thủy Tinh Nút Bần',
            'category'       => 'Candle Accessories',
            'cat_slug'       => 'phu-kien-nen',
            'cat_label'      => 'Phụ Kiện Nến',
            'scent_group'    => 'accessory',
            'price_group'    => 'under200',
            'badge'          => 'Phụ Kiện Hot',
            'price'          => 39000,
            'regular_price'  => 55000,
            'image'          => touchie_img( 'orchid-veil.png' ),
            'gallery'        => array( touchie_img( 'orchid-veil.png' ) ),
            'desc'           => 'Lọ thủy tinh nút bần đựng 50 que diêm gỗ thông tự nhiên dài 10cm, tích hợp giấy đánh lửa ngay dưới đáy lọ. Giúp thắp nến sâu dưới đáy hũ an toàn, không lo nóng tay.',
            'top_note'       => 'Chiều dài que diêm 10cm an toàn tuyệt đối',
            'top_desc'       => 'Dễ dàng chạm tới bấc nến ngay cả khi sáp đã vơi xuống sát đáy hũ.',
            'heart_note'     => 'Lọ thủy tinh trong suốt đậy nút bần mộc mạc',
            'heart_desc'     => 'Chống ẩm tuyệt đối cho đầu diêm và là món đồ decor tinh tế cạnh hũ nến.',
            'base_note'      => 'Tích hợp giấy quẹt diêm ngay thân lọ',
            'base_desc'      => 'Tiện lợi thắp sáng ngọn lửa bình yên chỉ với một thao tác nhẹ.',
            'weight'         => '50 que diêm gỗ thông dài 10cm + Lọ thủy tinh',
            'wax_type'       => 'Gỗ thông tự nhiên sấy khô',
            'wick_type'      => 'Đầu diêm bắt lửa nhạy, ít khói',
            'burn_time'      => '50 lần thắp sáng',
            'room_size'      => 'Đặt cạnh hũ nến decor',
            'scent_strength' => 'An toàn & Tinh tế',
            'tag'            => '50 Que 10cm • Lọ Nút Bần',
            'mood_key'       => 'Thắp Nến An Toàn',
            'mood_icon'      => '🔥',
        ),
    );
}

/**
 * Return storefront-visible catalog products (excludes items flagged hidden_in_shop)
 */
function touchie_get_visible_shop_products() {
    $all = touchie_get_all_catalog_products();
    return array_filter( $all, function( $item ) {
        return empty( $item['hidden_in_shop'] );
    } );
}

/**
 * Lightweight Per-IP Rate Limiter for Public AJAX Endpoints (Cache-Safe)
 */
function touchie_check_ajax_rate_limit( $action_key, $max_requests = 10, $window_seconds = 60 ) {
    $ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '0.0.0.0';
    $key = 'touchie_rl_' . md5( $action_key . '_' . $ip );
    $cnt = (int) get_transient( $key );
    if ( $cnt >= $max_requests ) {
        return false;
    }
    set_transient( $key, $cnt + 1, $window_seconds );
    return true;
}

/**
 * Handle Fast Express Order AJAX (Cache-Safe, Collision-Free & Validated)
 */
function touchie_ajax_submit_order() {
    if ( ! touchie_check_ajax_rate_limit( 'submit_order', 10, 60 ) ) {
        wp_send_json_error( array( 'message' => 'Bạn thao tác hơi nhanh, vui lòng đợi vài giây rồi thử lại nhé!' ) );
    }

    $name     = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
    $phone    = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
    $address  = isset( $_POST['address'] ) ? sanitize_text_field( wp_unslash( $_POST['address'] ) ) : '';
    $note     = isset( $_POST['note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['note'] ) ) : '';
    $method   = isset( $_POST['method'] ) ? sanitize_text_field( wp_unslash( $_POST['method'] ) ) : 'vietqr';
    $method   = in_array( $method, array( 'cod', 'vietqr' ), true ) ? $method : 'cod';
    $total    = isset( $_POST['total'] ) ? intval( $_POST['total'] ) : 0;
    $items    = isset( $_POST['items'] ) ? sanitize_text_field( wp_unslash( $_POST['items'] ) ) : 'Nến thơm Touchie Vietnam';
    $req_id   = isset( $_POST['order_id'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_POST['order_id'] ) ) ) : '';

    $clean_phone = preg_replace( '/[^0-9]/', '', $phone );
    if ( empty( $name ) || strlen( $clean_phone ) < 9 || strlen( $clean_phone ) > 12 || empty( $address ) ) {
        wp_send_json_error( array( 'message' => 'Bạn vui lòng kiểm tra lại Họ tên, Số điện thoại (9–11 số) và Địa chỉ nhận hàng nhé!' ) );
    }

    if ( $total < 10000 || $total > 50000000 ) {
        wp_send_json_error( array( 'message' => 'Tổng giá trị đơn hàng không hợp lệ. Bạn vui lòng chọn lại sản phẩm vào giỏ nhé!' ) );
    }

    $saved_orders = get_option( 'touchie_express_orders', array() );
    if ( ! is_array( $saved_orders ) ) {
        $saved_orders = array();
    }

    // Generate collision-free Order ID so existing orders can never be overwritten
    $order_id = ( ! empty( $req_id ) && preg_match( '/^TC[0-9]{4,8}$/', $req_id ) && ! isset( $saved_orders[ $req_id ] ) && $req_id !== 'TC2026' && $req_id !== 'TC1001' )
        ? $req_id
        : 'TC' . wp_rand( 1000, 9999 );

    $attempts = 0;
    while ( isset( $saved_orders[ $order_id ] ) || $order_id === 'TC2026' || $order_id === 'TC1001' ) {
        $order_id = 'TC' . wp_rand( 10000, 99999 );
        $attempts++;
        if ( $attempts > 20 ) {
            $order_id = 'TC' . substr( (string) time(), -5 ) . wp_rand( 10, 99 );
            break;
        }
    }

    if ( class_exists( 'WC_Order' ) && function_exists( 'wc_create_order' ) ) {
        try {
            $wc_order = wc_create_order();
            $wc_order->set_address( array(
                'first_name' => $name,
                'phone'      => $phone,
                'address_1'  => $address,
            ), 'billing' );
            $wc_order->set_address( array(
                'first_name' => $name,
                'phone'      => $phone,
                'address_1'  => $address,
            ), 'shipping' );
            $wc_order->set_customer_note( trim( $note . ' | Mã tham chiếu: ' . $order_id . ' | SP: ' . $items, ' |' ) );
            $wc_order->set_payment_method( $method === 'vietqr' ? 'bacs' : 'cod' );
            $wc_order->set_payment_method_title( $method === 'vietqr' ? 'Chuyển khoản VietQR' : 'Thanh toán COD' );
            $wc_order->set_total( $total );
            $wc_order->save();
            $wc_order->update_status( 'processing', __( 'Khách đặt đơn nhanh từ theme Touchie Vietnam', 'touchie-theme' ) );
        } catch ( Exception $e ) {
            // Fallback gracefully to express order log
        }
    }

    // Store in express order log for instant lookup on /tra-cuu-don-hang/
    $saved_orders[ $order_id ] = array(
        'order_id' => $order_id,
        'name'     => $name,
        'phone'    => $phone,
        'address'  => $address,
        'note'     => $note,
        'items'    => $items,
        'method'   => $method === 'vietqr' ? 'Chuyển khoản VietQR' : 'Thanh toán khi nhận hàng (COD)',
        'total'    => $total,
        'status'   => $method === 'vietqr' ? 'Chờ ngân hàng ACB xác nhận chuyển khoản' : 'Đang đóng gói tại xưởng Hà Nội',
        'date'     => current_time( 'd/m/Y H:i' ),
    );
    // Keep most recent 200 orders (autoload = false to prevent memory bloat)
    if ( count( $saved_orders ) > 200 ) {
        $saved_orders = array_slice( $saved_orders, -200, null, true );
    }
    update_option( 'touchie_express_orders', $saved_orders, false );

    // Send instant notification email to admin
    touchie_send_order_email( $saved_orders[ $order_id ] );

    // Push order to Touchie Omnichannel Hub (Optional — configured in WP Customizer)
    $hub_webhook_url = touchie_get_hub_webhook_url();
    if ( ! empty( $hub_webhook_url ) ) {
        wp_remote_post( $hub_webhook_url, array(
            'blocking'    => false,
            'timeout'     => 3,
            'headers'     => array( 'Content-Type' => 'application/json' ),
            'body'        => wp_json_encode( array(
                'order_id'     => $order_id,
                'name'         => $name,
                'phone'        => $phone,
                'address'      => $address,
                'note'         => $note,
                'items'        => $items,
                'method'       => $method,
                'total'        => $total,
                'date'         => current_time( 'd/m/Y H:i' ),
                'source'       => 'website'
            ) ),
        ) );
    }

    wp_send_json_success( array(
        'order_id'     => $order_id,
        'total'        => $total,
        'method'       => $method,
        'redirect_url' => home_url( '/hoan-tat-don-hang/?order_id=' . rawurlencode( $order_id ) . '&amount=' . $total . '&method=' . rawurlencode( $method ) ),
        'message'      => 'Yay! Tụi mình đã nhận được đơn hàng và sẽ liên hệ với bạn trong ít phút nhé.',
    ) );
}
add_action( 'wp_ajax_touchie_submit_order', 'touchie_ajax_submit_order' );
add_action( 'wp_ajax_nopriv_touchie_submit_order', 'touchie_ajax_submit_order' );

/**
 * Mask Order Personal Identifiable Information (PII) for Public Tracking
 */
function touchie_mask_order_pii( $ord ) {
    $phone = isset( $ord['phone'] ) ? $ord['phone'] : '';
    $clean = preg_replace( '/[^0-9]/', '', $phone );
    $masked_phone = strlen( $clean ) >= 9
        ? substr( $clean, 0, 3 ) . ' *** ' . substr( $clean, -3 )
        : '***';

    $name = isset( $ord['name'] ) ? trim( $ord['name'] ) : 'Khách hàng';
    $name_parts = explode( ' ', $name );
    if ( count( $name_parts ) > 1 ) {
        $first = $name_parts[0];
        $last  = end( $name_parts );
        $masked_name = $first . ' *** ' . mb_substr( $last, 0, 1, 'UTF-8' ) . '.';
    } else {
        $masked_name = mb_substr( $name, 0, 1, 'UTF-8' ) . '***';
    }

    $address = isset( $ord['address'] ) ? $ord['address'] : '';
    $addr_parts = array_map( 'trim', explode( ',', $address ) );
    $city_area = count( $addr_parts ) > 1 ? end( $addr_parts ) : 'Địa chỉ đã lưu';

    return array(
        'order_id' => isset( $ord['order_id'] ) ? $ord['order_id'] : '',
        'name'     => $masked_name,
        'phone'    => $masked_phone,
        'address'  => 'Khu vực giao: ' . $city_area,
        'items'    => isset( $ord['items'] ) ? $ord['items'] : 'Nến thơm Touchie Vietnam',
        'method'   => isset( $ord['method'] ) ? $ord['method'] : 'Thanh toán trực tuyến',
        'total'    => isset( $ord['total'] ) ? intval( $ord['total'] ) : 0,
        'status'   => isset( $ord['status'] ) ? $ord['status'] : 'Đang xử lý & chuẩn bị giao hàng',
        'date'     => isset( $ord['date'] ) ? $ord['date'] : current_time( 'd/m/Y H:i' ),
    );
}

/**
 * Handle Order Tracking AJAX (/tra-cuu-don-hang/)
 */
function touchie_ajax_track_order() {
    if ( ! touchie_check_ajax_rate_limit( 'track_order', 20, 60 ) ) {
        wp_send_json_error( array( 'message' => 'Bạn thao tác tra cứu hơi nhanh, vui lòng đợi 1 phút rồi thử lại nhé!' ) );
    }

    $query = isset( $_POST['query'] ) ? trim( sanitize_text_field( $_POST['query'] ) ) : '';
    if ( empty( $query ) ) {
        wp_send_json_error( array( 'message' => 'Vui lòng nhập Mã đơn hàng (VD: TC2026) hoặc Số điện thoại đặt hàng.' ) );
    }

    $upper_q     = strtoupper( $query );
    $clean_phone = preg_replace( '/[^0-9]/', '', $query );
    $saved       = get_option( 'touchie_express_orders', array() );

    // 1. Search by exact Order ID in express orders
    if ( is_array( $saved ) && isset( $saved[ $upper_q ] ) ) {
        wp_send_json_success( touchie_mask_order_pii( $saved[ $upper_q ] ) );
    }

    // 2. Search by exact Phone number in express orders (requires exact match, min 10 digits)
    if ( is_array( $saved ) && strlen( $clean_phone ) >= 10 ) {
        foreach ( array_reverse( $saved ) as $ord ) {
            $ord_phone = preg_replace( '/[^0-9]/', '', $ord['phone'] );
            if ( $ord_phone === $clean_phone ) {
                wp_send_json_success( touchie_mask_order_pii( $ord ) );
            }
        }
    }

    // 3. Search in WooCommerce orders if available
    if ( function_exists( 'wc_get_orders' ) ) {
        $num_id = intval( preg_replace( '/[^0-9]/', '', $query ) );
        if ( $num_id > 0 && strpos( $upper_q, 'TC' ) === 0 ) {
            $wc_ord = wc_get_order( $num_id );
            if ( $wc_ord ) {
                $raw_wc = array(
                    'order_id' => 'TC' . $wc_ord->get_id(),
                    'name'     => $wc_ord->get_billing_first_name() . ' ' . $wc_ord->get_billing_last_name(),
                    'phone'    => $wc_ord->get_billing_phone(),
                    'address'  => $wc_ord->get_billing_address_1() . ', ' . $wc_ord->get_billing_city(),
                    'items'    => 'Nến thơm nghệ thuật Touchie Vietnam',
                    'method'   => $wc_ord->get_payment_method_title(),
                    'total'    => intval( $wc_ord->get_total() ),
                    'status'   => 'Đang xử lý & chuẩn bị giao hàng',
                    'date'     => $wc_ord->get_date_created() ? $wc_ord->get_date_created()->date( 'd/m/Y H:i' ) : current_time( 'd/m/Y H:i' ),
                );
                wp_send_json_success( touchie_mask_order_pii( $raw_wc ) );
            }
        }
    }

    // 4. Demo support for sample tracking codes (e.g. TC2026) so customers testing the form see how it works
    if ( $upper_q === 'TC2026' || $upper_q === 'TC1001' || $clean_phone === '0385315581' ) {
        wp_send_json_success( array(
            'order_id' => $upper_q === '0385315581' ? 'TC2026' : $upper_q,
            'name'     => 'Khách hàng Touchie Boutique',
            'phone'    => '0385 *** 581',
            'address'  => 'Khu vực giao: Nội thành Hà Nội',
            'items'    => '01x Set quà Combo 3 mùi hương (3 Hũ 100gr + Hộp quà & Diêm dài)',
            'method'   => 'Chuyển khoản VietQR (Đã xác nhận)',
            'total'    => 324000,
            'status'   => 'Đang vận chuyển (Dự kiến giao trong 24h)',
            'date'     => current_time( 'd/m/Y H:i' ),
        ) );
    }

    wp_send_json_error( array(
        'message' => 'Không tìm thấy đơn hàng với mã/SĐT "' . esc_html( $query ) . '". Quý khách vui lòng kiểm tra lại hoặc nhắn Zalo 0385 315 581 để được hỗ trợ ngay!',
    ) );
}
add_action( 'wp_ajax_touchie_track_order', 'touchie_ajax_track_order' );
add_action( 'wp_ajax_nopriv_touchie_track_order', 'touchie_ajax_track_order' );

/**
 * Handle B2B Quote & Contact Form Inquiries AJAX (/qua-tang-doanh-nghiep/ & /lien-he/)
 */
function touchie_ajax_submit_inquiry() {
    if ( ! touchie_check_ajax_rate_limit( 'submit_inquiry', 10, 60 ) ) {
        wp_send_json_error( array( 'message' => 'Bạn gửi hơi nhanh, vui lòng đợi vài giây rồi thử lại nhé!' ) );
    }

    $type    = isset( $_POST['inquiry_type'] ) ? sanitize_text_field( wp_unslash( $_POST['inquiry_type'] ) ) : 'contact';
    $name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
    $phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
    $email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    $company = isset( $_POST['company'] ) ? sanitize_text_field( wp_unslash( $_POST['company'] ) ) : '';
    $qty     = isset( $_POST['quantity'] ) ? sanitize_text_field( wp_unslash( $_POST['quantity'] ) ) : '';
    $message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

    $clean_phone = preg_replace( '/[^0-9]/', '', $phone );
    if ( empty( $name ) || strlen( $clean_phone ) < 9 ) {
        wp_send_json_error( array( 'message' => 'Bạn vui lòng điền đầy đủ Tên và Số điện thoại (9–11 số) nhé!' ) );
    }

    $inquiries = get_option( 'touchie_inquiries_log', array() );
    if ( ! is_array( $inquiries ) ) {
        $inquiries = array();
    }
    $new_inquiry = array(
        'type'    => $type,
        'name'    => $name,
        'phone'   => $phone,
        'email'   => $email,
        'company' => $company,
        'qty'     => $qty,
        'message' => $message,
        'date'    => current_time( 'd/m/Y H:i' ),
    );
    $inquiries[] = $new_inquiry;
    // Keep most recent 200 inquiries without autoloading
    update_option( 'touchie_inquiries_log', array_slice( $inquiries, -200 ), false );

    // Send instant notification email to admin
    touchie_send_inquiry_email( $new_inquiry );

    $reply_msg = $type === 'b2b'
        ? 'Cảm ơn Quý đối tác! Yêu cầu nhận mẫu thử & báo giá B2B đã được ghi nhận. Chuyên viên B2B Touchie Vietnam sẽ liên hệ qua SĐT/Zalo ' . esc_html( $phone ) . ' trong vòng 2 giờ.'
        : 'Cảm ơn bạn đã nhắn tin cho Touchie Vietnam! Đội ngũ chăm sóc khách hàng sẽ phản hồi bạn trong vòng 15 phút.';

    wp_send_json_success( array( 'message' => $reply_msg ) );
}
add_action( 'wp_ajax_touchie_submit_inquiry', 'touchie_ajax_submit_inquiry' );
add_action( 'wp_ajax_nopriv_touchie_submit_inquiry', 'touchie_ajax_submit_inquiry' );

/**
 * HTML Email Content Type Callback
 */
function touchie_mail_content_type_html() {
    return 'text/html';
}

/**
 * Send Instant Order Email Notification to Admin
 */
function touchie_send_order_email( $order ) {
    $to = defined( 'TOUCHIE_ADMIN_EMAIL' ) ? TOUCHIE_ADMIN_EMAIL : 'touchie.vn@gmail.com';
    $order_id = isset( $order['order_id'] ) ? $order['order_id'] : 'TC';
    $name     = isset( $order['name'] ) ? $order['name'] : 'Khách hàng';
    $phone    = isset( $order['phone'] ) ? $order['phone'] : '';
    $clean_phone = preg_replace( '/[^0-9]/', '', $phone );
    $address  = isset( $order['address'] ) ? $order['address'] : '';
    $note     = isset( $order['note'] ) ? $order['note'] : '';
    $items    = isset( $order['items'] ) ? $order['items'] : '';
    $method   = isset( $order['method'] ) ? $order['method'] : '';
    $total    = isset( $order['total'] ) ? intval( $order['total'] ) : 0;
    $date     = isset( $order['date'] ) ? $order['date'] : current_time( 'd/m/Y H:i' );

    $subject = sprintf( '[Touchie Vietnam] 🕯️ Đơn hàng mới: #%s - %s (%s₫ - %s)', $order_id, $name, number_format( $total, 0, ',', '.' ), $method );

    $admin_url = admin_url( 'admin.php?page=touchie-orders' );
    $note_html = ! empty( $note ) ? '<tr><td style="color: #6B5344; padding: 6px 0; vertical-align: top;">Lời nhắn / Thiệp:</td><td style="color: #C85A17; font-weight: 600;">' . esc_html( $note ) . '</td></tr>' : '';

    $is_vietqr = ( strpos( strtolower( $method ), 'vietqr' ) !== false || strpos( strtolower( $method ), 'chuyển khoản' ) !== false );
    $alert_html = '';
    if ( $is_vietqr ) {
        $alert_html = '
      <div style="background: #FFF8E5; border: 1px solid #FFE082; border-left: 4px solid #FF9800; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px;">
        <p style="margin: 0; font-size: 13px; font-weight: bold; color: #B76E00;">⚠️ CẢNH BÁO AN TOÀN DÒNG TIỀN (VIETQR ACB):</p>
        <p style="margin: 4px 0 0; font-size: 12px; color: #5D4037; line-height: 1.5;">
          Khách chọn thanh toán bằng <strong>Quét mã VietQR</strong>.<br>
          👉 <strong>Vui lòng mở App ACB ONE</strong> xác nhận tài khoản <strong>27258741</strong> đã thực nhận đủ <strong>' . number_format( $total, 0, ',', '.' ) . '₫</strong> với nội dung <strong>TOUCHIE ' . esc_html( $order_id ) . '</strong> trước khi duyệt gửi nến nhé!
        </p>
      </div>';
    }

    $body = '<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; background-color: #FAF7F2; margin: 0; padding: 24px; color: #1C1917;">
  <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 16px; border: 1px solid #F2ECE4; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
    <div style="background: #1C1917; color: #ffffff; padding: 24px; text-align: center;">
      <h1 style="margin: 0; font-size: 22px; font-weight: 600; letter-spacing: 1px; color: #ffffff;">TOUCHIE VIETNAM</h1>
      <p style="margin: 6px 0 0; font-size: 13px; color: #D4AF37;">✨ Có Đơn Hàng Mới Cần Gói Nến!</p>
    </div>
    <div style="padding: 24px; font-size: 14px; line-height: 1.6;">
      <div style="background: #FAF7F2; border-left: 4px solid #C85A17; padding: 12px 16px; border-radius: 4px; margin-bottom: 20px;">
        <p style="margin: 0; font-size: 16px; font-weight: bold; color: #C85A17;">Mã đơn: #' . esc_html( $order_id ) . ' &bull; ' . number_format( $total, 0, ',', '.' ) . '₫ (' . esc_html( $method ) . ')</p>
        <p style="margin: 4px 0 0; font-size: 12px; color: #6B5344;">Thời gian đặt: ' . esc_html( $date ) . '</p>
      </div>
      ' . $alert_html . '

      <h3 style="font-size: 15px; margin: 0 0 10px; color: #1C1917; border-bottom: 1px solid #F2ECE4; padding-bottom: 6px;">👤 Thông tin khách hàng</h3>
      <table style="width: 100%; font-size: 13px; margin-bottom: 20px; border-collapse: collapse;">
        <tr><td style="width: 120px; color: #6B5344; padding: 6px 0;">Họ và tên:</td><td><strong>' . esc_html( $name ) . '</strong></td></tr>
        <tr><td style="color: #6B5344; padding: 6px 0;">Số điện thoại:</td><td><a href="tel:' . esc_attr( $phone ) . '" style="color: #C85A17; font-weight: bold; text-decoration: none;">' . esc_html( $phone ) . '</a> &bull; <a href="https://zalo.me/' . esc_attr( $clean_phone ) . '" target="_blank" style="color: #0068FF; text-decoration: none; font-weight: 600;">[Nhắn Zalo]</a></td></tr>
        <tr><td style="color: #6B5344; padding: 6px 0;">Địa chỉ giao:</td><td><strong>' . esc_html( $address ) . '</strong></td></tr>
        ' . $note_html . '
      </table>

      <h3 style="font-size: 15px; margin: 0 0 10px; color: #1C1917; border-bottom: 1px solid #F2ECE4; padding-bottom: 6px;">🛍️ Chi tiết đơn hàng</h3>
      <table style="width: 100%; font-size: 13px; margin-bottom: 20px; border-collapse: collapse;">
        <tr><td style="width: 120px; color: #6B5344; padding: 6px 0;">Sản phẩm:</td><td><strong>' . esc_html( $items ) . '</strong></td></tr>
        <tr><td style="color: #6B5344; padding: 6px 0;">Hình thức:</td><td><span style="background: #FAF7F2; padding: 2px 8px; border-radius: 4px; border: 1px solid #F2ECE4; font-weight: 600;">' . esc_html( $method ) . '</span></td></tr>
        <tr><td style="color: #6B5344; padding: 6px 0;">Tổng thanh toán:</td><td><strong style="color: #C85A17; font-size: 18px;">' . number_format( $total, 0, ',', '.' ) . '₫</strong></td></tr>
      </table>

      <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #F2ECE4;">
        <a href="' . esc_url( $admin_url ) . '" style="display: inline-block; background: #C85A17; color: #ffffff; text-decoration: none; font-weight: 600; font-size: 13px; padding: 12px 24px; border-radius: 9999px;">📦 Vào Quản Trị Đơn Hàng WP-Admin &rarr;</a>
      </div>
    </div>
    <div style="background: #FAF7F2; padding: 12px; text-align: center; font-size: 11px; color: #6B5344;">
      Touchie Vietnam &bull; Nến thơm thủ công nghệ thuật &bull; Hotline: 0385 315 581
    </div>
  </div>
</body>
</html>';

    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: Touchie Vietnam <no-reply@touchie.vn>',
    );

    add_filter( 'wp_mail_content_type', 'touchie_mail_content_type_html' );
    $mail_sent = wp_mail( $to, $subject, $body, $headers );
    remove_filter( 'wp_mail_content_type', 'touchie_mail_content_type_html' );

    if ( ! $mail_sent ) {
        error_log( sprintf( '[Touchie Vietnam] Không thể gửi email thông báo đơn #%s tới %s. Vui lòng kiểm tra cấu hình SMTP.', $order_id, $to ) );
    }
}

/**
 * Send Instant Inquiry / B2B Email Notification to Admin
 */
function touchie_send_inquiry_email( $inquiry ) {
    $to = defined( 'TOUCHIE_ADMIN_EMAIL' ) ? TOUCHIE_ADMIN_EMAIL : 'touchie.vn@gmail.com';
    $type    = isset( $inquiry['type'] ) && $inquiry['type'] === 'b2b' ? 'B2B Quà Tặng Doanh Nghiệp' : 'Liên Hệ Tư Vấn';
    $name    = isset( $inquiry['name'] ) ? $inquiry['name'] : 'Khách hàng';
    $phone   = isset( $inquiry['phone'] ) ? $inquiry['phone'] : '';
    $clean_phone = preg_replace( '/[^0-9]/', '', $phone );
    $email   = isset( $inquiry['email'] ) ? $inquiry['email'] : '';
    $company = isset( $inquiry['company'] ) ? $inquiry['company'] : '';
    $qty     = isset( $inquiry['qty'] ) ? $inquiry['qty'] : '';
    $message = isset( $inquiry['message'] ) ? $inquiry['message'] : '';
    $date    = isset( $inquiry['date'] ) ? $inquiry['date'] : current_time( 'd/m/Y H:i' );

    $subject = sprintf( '[Touchie Vietnam] 💬 Tin nhắn mới (%s): %s (%s)', $type, $name, $phone );
    $admin_url = admin_url( 'admin.php?page=touchie-inquiries' );

    $extra_b2b = '';
    if ( ! empty( $company ) ) {
        $extra_b2b .= '<tr><td style="color: #6B5344; padding: 6px 0;">Công ty / Tổ chức:</td><td><strong>' . esc_html( $company ) . '</strong></td></tr>';
    }
    if ( ! empty( $qty ) ) {
        $extra_b2b .= '<tr><td style="color: #6B5344; padding: 6px 0;">Số lượng dự kiến:</td><td><strong style="color: #C85A17;">' . esc_html( $qty ) . ' set</strong></td></tr>';
    }

    $body = '<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; background-color: #FAF7F2; margin: 0; padding: 24px; color: #1C1917;">
  <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 16px; border: 1px solid #F2ECE4; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
    <div style="background: #1C1917; color: #ffffff; padding: 24px; text-align: center;">
      <h1 style="margin: 0; font-size: 22px; font-weight: 600; letter-spacing: 1px; color: #ffffff;">TOUCHIE VIETNAM</h1>
      <p style="margin: 6px 0 0; font-size: 13px; color: #D4AF37;">💬 Yêu Cầu Tin Nhắn Mới Từ Website</p>
    </div>
    <div style="padding: 24px; font-size: 14px; line-height: 1.6;">
      <div style="background: #FAF7F2; border-left: 4px solid #C85A17; padding: 12px 16px; border-radius: 4px; margin-bottom: 20px;">
        <p style="margin: 0; font-size: 15px; font-weight: bold; color: #C85A17;">Phân loại: ' . esc_html( $type ) . '</p>
        <p style="margin: 4px 0 0; font-size: 12px; color: #6B5344;">Thời gian gửi: ' . esc_html( $date ) . '</p>
      </div>

      <table style="width: 100%; font-size: 13px; margin-bottom: 20px; border-collapse: collapse;">
        <tr><td style="width: 130px; color: #6B5344; padding: 6px 0;">Họ và tên:</td><td><strong>' . esc_html( $name ) . '</strong></td></tr>
        <tr><td style="color: #6B5344; padding: 6px 0;">Số điện thoại:</td><td><a href="tel:' . esc_attr( $phone ) . '" style="color: #C85A17; font-weight: bold; text-decoration: none;">' . esc_html( $phone ) . '</a> &bull; <a href="https://zalo.me/' . esc_attr( $clean_phone ) . '" target="_blank" style="color: #0068FF; text-decoration: none; font-weight: 600;">[Nhắn Zalo]</a></td></tr>
        ' . ( ! empty( $email ) ? '<tr><td style="color: #6B5344; padding: 6px 0;">Email:</td><td><a href="mailto:' . esc_attr( $email ) . '" style="color: #1C1917; text-decoration: none;">' . esc_html( $email ) . '</a></td></tr>' : '' ) . '
        ' . $extra_b2b . '
        <tr><td style="color: #6B5344; padding: 6px 0; vertical-align: top;">Lời nhắn:</td><td style="background: #FAF7F2; padding: 10px; border-radius: 8px; border: 1px solid #F2ECE4;">' . nl2br( esc_html( $message ) ) . '</td></tr>
      </table>

      <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #F2ECE4;">
        <a href="' . esc_url( $admin_url ) . '" style="display: inline-block; background: #C85A17; color: #ffffff; text-decoration: none; font-weight: 600; font-size: 13px; padding: 12px 24px; border-radius: 9999px;">💬 Xem Danh Sách Tin Nhắn WP-Admin &rarr;</a>
      </div>
    </div>
  </div>
</body>
</html>';

    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: Touchie Vietnam <no-reply@touchie.vn>',
    );

    add_filter( 'wp_mail_content_type', 'touchie_mail_content_type_html' );
    $mail_sent = wp_mail( $to, $subject, $body, $headers );
    remove_filter( 'wp_mail_content_type', 'touchie_mail_content_type_html' );

    if ( ! $mail_sent ) {
        error_log( sprintf( '[Touchie Vietnam] Không thể gửi email thông báo tin nhắn (%s từ %s) tới %s. Vui lòng kiểm tra cấu hình SMTP.', $type, $name, $to ) );
    }
}

/**
 * Register Admin Menu for Touchie Orders & Inquiries
 */
function touchie_register_admin_menu() {
    $orders = get_option( 'touchie_express_orders', array() );
    $count = is_array( $orders ) ? count( $orders ) : 0;
    $badge = $count > 0 ? sprintf( ' <span class="update-plugins count-%d"><span class="plugin-count">%d</span></span>', $count, $count ) : '';

    add_menu_page(
        'Đơn Hàng Touchie',
        '📦 Đơn Hàng' . $badge,
        'manage_options',
        'touchie-orders',
        'touchie_render_admin_orders_page',
        'dashicons-cart',
        26
    );

    add_submenu_page(
        'touchie-orders',
        'Tất Cả Đơn Hàng',
        '📦 Tất Cả Đơn Hàng',
        'manage_options',
        'touchie-orders',
        'touchie_render_admin_orders_page'
    );

    add_submenu_page(
        'touchie-orders',
        'Tin Nhắn & B2B',
        '💬 Tin Nhắn & B2B',
        'manage_options',
        'touchie-inquiries',
        'touchie_render_admin_inquiries_page'
    );
}
add_action( 'admin_menu', 'touchie_register_admin_menu' );

/**
 * Render Admin Orders Management Page
 */
function touchie_render_admin_orders_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'Bạn không có quyền truy cập trang này.' );
    }

    // Handle Status Update
    if ( isset( $_POST['touchie_update_status_nonce'] ) && wp_verify_nonce( $_POST['touchie_update_status_nonce'], 'touchie_update_status' ) ) {
        $target_id  = isset( $_POST['order_id'] ) ? sanitize_text_field( wp_unslash( $_POST['order_id'] ) ) : '';
        $new_status = isset( $_POST['order_status'] ) ? sanitize_text_field( wp_unslash( $_POST['order_status'] ) ) : '';
        $orders     = get_option( 'touchie_express_orders', array() );
        if ( is_array( $orders ) && isset( $orders[ $target_id ] ) ) {
            $orders[ $target_id ]['status'] = $new_status;
            update_option( 'touchie_express_orders', $orders, false );
            echo '<div class="notice notice-success is-dismissible"><p><strong>✅ Đã cập nhật trạng thái đơn #' . esc_html( $target_id ) . ' thành "' . esc_html( $new_status ) . '"! Khách tra cứu trên /tra-cuu-don-hang/ sẽ thấy ngay.</strong></p></div>';
        }
    }

    // Handle Order Deletion
    if ( isset( $_GET['action'] ) && $_GET['action'] === 'delete' && isset( $_GET['order_id'] ) ) {
        $target_id = sanitize_text_field( wp_unslash( $_GET['order_id'] ) );
        if ( isset( $_GET['_wpnonce'] ) && wp_verify_nonce( $_GET['_wpnonce'], 'touchie_delete_order_' . $target_id ) ) {
            $orders = get_option( 'touchie_express_orders', array() );
            if ( is_array( $orders ) && isset( $orders[ $target_id ] ) ) {
                unset( $orders[ $target_id ] );
                update_option( 'touchie_express_orders', $orders, false );
                echo '<div class="notice notice-success is-dismissible"><p><strong>🗑️ Đã xóa đơn hàng #' . esc_html( $target_id ) . ' khỏi hệ thống.</strong></p></div>';
            }
        }
    }

    $orders = get_option( 'touchie_express_orders', array() );
    if ( ! is_array( $orders ) ) {
        $orders = array();
    }

    // Calculate Summary Stats
    $total_orders  = count( $orders );
    $total_revenue = 0;
    $count_vietqr  = 0;
    $count_cod     = 0;
    foreach ( $orders as $ord ) {
        $tot = isset( $ord['total'] ) ? intval( $ord['total'] ) : 0;
        $total_revenue += $tot;
        $m = isset( $ord['method'] ) ? strtolower( $ord['method'] ) : '';
        if ( strpos( $m, 'vietqr' ) !== false || strpos( $m, 'chuyển khoản' ) !== false ) {
            $count_vietqr++;
        } else {
            $count_cod++;
        }
    }

    // Search Filtering
    $search_query = isset( $_GET['s'] ) ? trim( sanitize_text_field( wp_unslash( $_GET['s'] ) ) ) : '';
    $filtered_orders = array_reverse( $orders ); // Newest first

    if ( ! empty( $search_query ) ) {
        $filtered_orders = array_filter( $filtered_orders, function( $o ) use ( $search_query ) {
            $sq = mb_strtolower( $search_query, 'UTF-8' );
            return (
                ( isset( $o['order_id'] ) && mb_stripos( $o['order_id'], $sq ) !== false ) ||
                ( isset( $o['name'] ) && mb_stripos( $o['name'], $sq ) !== false ) ||
                ( isset( $o['phone'] ) && mb_stripos( $o['phone'], $sq ) !== false ) ||
                ( isset( $o['address'] ) && mb_stripos( $o['address'], $sq ) !== false ) ||
                ( isset( $o['items'] ) && mb_stripos( $o['items'], $sq ) !== false )
            );
        } );
    }

    $standard_statuses = array(
        'Chờ ngân hàng ACB xác nhận chuyển khoản',
        'Chờ xác nhận giao COD',
        'Đang đóng gói tại xưởng Hà Nội',
        'Đang vận chuyển (Giao trong 24h)',
        'Đã giao thành công',
        'Đã hủy'
    );
    ?>
    <div class="wrap" style="max-width: 1300px;">
        <h1 class="wp-heading-inline" style="font-size: 24px; font-weight: 600; color: #1C1917; margin-bottom: 16px;">
            📦 Quản Trị Đơn Hàng Touchie Vietnam
        </h1>

        <!-- Stats Overview Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin: 20px 0;">
            <div style="background: #fff; border: 1px solid #c3c4c7; border-left: 4px solid #C85A17; border-radius: 8px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <span style="font-size: 12px; color: #646970; text-transform: uppercase; font-weight: 600;">Tổng số đơn hàng</span>
                <p style="margin: 6px 0 0; font-size: 28px; font-weight: 700; color: #1C1917;"><?php echo number_format( $total_orders ); ?></p>
            </div>
            <div style="background: #fff; border: 1px solid #c3c4c7; border-left: 4px solid #008a20; border-radius: 8px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <span style="font-size: 12px; color: #646970; text-transform: uppercase; font-weight: 600;">Doanh số ghi nhận</span>
                <p style="margin: 6px 0 0; font-size: 28px; font-weight: 700; color: #008a20;"><?php echo number_format( $total_revenue, 0, ',', '.' ); ?>₫</p>
            </div>
            <div style="background: #fff; border: 1px solid #c3c4c7; border-left: 4px solid #2271b1; border-radius: 8px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <span style="font-size: 12px; color: #646970; text-transform: uppercase; font-weight: 600;">Quét mã VietQR (ACB)</span>
                <p style="margin: 6px 0 0; font-size: 28px; font-weight: 700; color: #2271b1;"><?php echo number_format( $count_vietqr ); ?> <span style="font-size: 13px; font-weight: normal; color: #646970;">đơn</span></p>
            </div>
            <div style="background: #fff; border: 1px solid #c3c4c7; border-left: 4px solid #dba617; border-radius: 8px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <span style="font-size: 12px; color: #646970; text-transform: uppercase; font-weight: 600;">Nhận hàng trả tiền (COD)</span>
                <p style="margin: 6px 0 0; font-size: 28px; font-weight: 700; color: #b26e00;"><?php echo number_format( $count_cod ); ?> <span style="font-size: 13px; font-weight: normal; color: #646970;">đơn</span></p>
            </div>
        </div>

        <!-- Search Bar & Email Target Info -->
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px; background: #fff; padding: 12px 16px; border: 1px solid #c3c4c7; border-radius: 6px;">
            <form method="get" style="display: flex; gap: 8px; align-items: center;">
                <input type="hidden" name="page" value="touchie-orders">
                <input type="search" name="s" value="<?php echo esc_attr( $search_query ); ?>" placeholder="Tìm mã đơn, SĐT, tên khách..." style="width: 280px; height: 34px;">
                <button type="submit" class="button button-primary">🔍 Tìm Kiếm</button>
                <?php if ( ! empty( $search_query ) ) : ?>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=touchie-orders' ) ); ?>" class="button">Đặt lại</a>
                <?php endif; ?>
            </form>
            <div style="font-size: 12px; color: #646970;">
                📧 Email nhận đơn tức thì: <strong style="color: #C85A17;"><?php echo esc_html( defined( 'TOUCHIE_ADMIN_EMAIL' ) ? TOUCHIE_ADMIN_EMAIL : 'touchie.vn@gmail.com' ); ?></strong>
            </div>
        </div>

        <!-- Orders Table -->
        <div style="background: #fff; border: 1px solid #c3c4c7; border-radius: 6px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <table class="wp-list-table widefat fixed striped table-view-list" style="border: none;">
                <thead>
                    <tr>
                        <th style="width: 105px;">Mã Đơn</th>
                        <th style="width: 125px;">Thời Gian</th>
                        <th style="width: 190px;">Khách Hàng</th>
                        <th>Địa Chỉ & Ghi Chú</th>
                        <th>Sản Phẩm Đặt</th>
                        <th style="width: 130px;">Tổng Tiền</th>
                        <th style="width: 220px;">Trạng Thái Tra Cứu</th>
                        <th style="width: 100px; text-align: center;">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( empty( $filtered_orders ) ) : ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 30px; color: #646970;">
                                🕯️ Chưa có đơn hàng nào được ghi nhận.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ( $filtered_orders as $ord ) :
                            $oid   = isset( $ord['order_id'] ) ? $ord['order_id'] : '';
                            $name  = isset( $ord['name'] ) ? $ord['name'] : 'Khách hàng';
                            $phone = isset( $ord['phone'] ) ? $ord['phone'] : '';
                            $clean = preg_replace( '/[^0-9]/', '', $phone );
                            $addr  = isset( $ord['address'] ) ? $ord['address'] : '';
                            $note  = isset( $ord['note'] ) ? $ord['note'] : '';
                            $items = isset( $ord['items'] ) ? $ord['items'] : '';
                            $tot   = isset( $ord['total'] ) ? intval( $ord['total'] ) : 0;
                            $stat  = isset( $ord['status'] ) ? $ord['status'] : 'Đang đóng gói tại xưởng Hà Nội';
                            $meth  = isset( $ord['method'] ) ? $ord['method'] : '';
                            $date  = isset( $ord['date'] ) ? $ord['date'] : '';

                            $is_vietqr = ( strpos( strtolower( $meth ), 'vietqr' ) !== false || strpos( strtolower( $meth ), 'chuyển khoản' ) !== false );
                        ?>
                            <tr>
                                <td>
                                    <strong style="color: #C85A17; font-size: 14px;">#<?php echo esc_html( $oid ); ?></strong>
                                </td>
                                <td style="font-size: 12px; color: #646970;">
                                    <?php echo esc_html( $date ); ?>
                                </td>
                                <td>
                                    <strong style="font-size: 13px;"><?php echo esc_html( $name ); ?></strong>
                                    <div style="margin-top: 4px; font-size: 12px;">
                                        <a href="tel:<?php echo esc_attr( $phone ); ?>" style="text-decoration: none; font-weight: 600; color: #C85A17;">
                                            📞 <?php echo esc_html( $phone ); ?>
                                        </a>
                                        <?php if ( ! empty( $clean ) ) : ?>
                                            &bull; <a href="https://zalo.me/<?php echo esc_attr( $clean ); ?>" target="_blank" style="color: #0068FF; text-decoration: none; font-weight: 600;">[Zalo]</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 12px; line-height: 1.4; color: #1C1917;">
                                        📍 <?php echo esc_html( $addr ); ?>
                                    </div>
                                    <?php if ( ! empty( $note ) ) : ?>
                                        <div style="margin-top: 5px; font-size: 11px; background: #FAF7F2; padding: 4px 8px; border-radius: 4px; border-left: 2px solid #C85A17; color: #6B5344;">
                                            💌 <em><?php echo esc_html( $note ); ?></em>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span style="font-size: 12px; font-weight: 600; color: #1C1917;">
                                        <?php echo esc_html( $items ); ?>
                                    </span>
                                </td>
                                <td>
                                    <strong style="font-size: 15px; color: #C85A17;">
                                        <?php echo number_format( $tot, 0, ',', '.' ); ?>₫
                                    </strong>
                                    <div style="margin-top: 2px;">
                                        <span style="display: inline-block; font-size: 10px; font-weight: 600; padding: 2px 6px; border-radius: 9999px; background: <?php echo $is_vietqr ? '#e7f3fe; color: #185abc;' : '#fff8e5; color: #8a5700;'; ?>">
                                            <?php echo $is_vietqr ? '💳 VietQR' : '💵 COD'; ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <?php if ( $stat === 'Chờ ngân hàng ACB xác nhận chuyển khoản' ) : ?>
                                        <div style="margin-bottom: 6px;">
                                            <span style="display: inline-block; font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 4px; background: #FFF8E5; color: #B76E00; border: 1px solid #FFE082;">
                                                🟡 Chờ tiền về ACB
                                            </span>
                                        </div>
                                        <form method="post" style="margin-bottom: 6px;">
                                            <?php wp_nonce_field( 'touchie_update_status', 'touchie_update_status_nonce' ); ?>
                                            <input type="hidden" name="order_id" value="<?php echo esc_attr( $oid ); ?>">
                                            <input type="hidden" name="order_status" value="Đang đóng gói tại xưởng Hà Nội">
                                            <button type="submit" class="button button-primary button-small" style="background: #008a20; border-color: #008a20; font-weight: 600; font-size: 11px;" title="Xác nhận app ACB ONE đã báo tiền về ví">
                                                ✅ Duyệt Đã Nhận Tiền
                                            </button>
                                        </form>
                                    <?php elseif ( $stat === 'Đang đóng gói tại xưởng Hà Nội' ) : ?>
                                        <div style="margin-bottom: 4px;">
                                            <span style="display: inline-block; font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 4px; background: #EDF7ED; color: #1E4620; border: 1px solid #C8E6C9;">
                                                🟢 Đang đóng gói
                                            </span>
                                        </div>
                                    <?php elseif ( $stat === 'Đang vận chuyển (Giao trong 24h)' ) : ?>
                                        <div style="margin-bottom: 4px;">
                                            <span style="display: inline-block; font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 4px; background: #E7F3FE; color: #185ABC; border: 1px solid #BBDEFB;">
                                                🚚 Đang giao hàng
                                            </span>
                                        </div>
                                    <?php endif; ?>

                                    <form method="post" style="display: flex; gap: 4px; align-items: center;">
                                        <?php wp_nonce_field( 'touchie_update_status', 'touchie_update_status_nonce' ); ?>
                                        <input type="hidden" name="order_id" value="<?php echo esc_attr( $oid ); ?>">
                                        <select name="order_status" style="font-size: 11px; height: 28px; max-width: 165px;">
                                            <?php foreach ( $standard_statuses as $st_opt ) : ?>
                                                <option value="<?php echo esc_attr( $st_opt ); ?>" <?php selected( $stat, $st_opt ); ?>>
                                                    <?php echo esc_html( $st_opt ); ?>
                                                </option>
                                            <?php endforeach; ?>
                                            <?php if ( ! in_array( $stat, $standard_statuses, true ) ) : ?>
                                                <option value="<?php echo esc_attr( $stat ); ?>" selected><?php echo esc_html( $stat ); ?></option>
                                            <?php endif; ?>
                                        </select>
                                        <button type="submit" class="button button-small" style="font-size: 11px; padding: 0 8px; height: 28px;" title="Lưu trạng thái">Lưu</button>
                                    </form>
                                </td>
                                <td style="text-align: center;">
                                    <a href="<?php echo esc_url( home_url( '/tra-cuu-don-hang/?query=' . rawurlencode( $oid ) ) ); ?>" target="_blank" class="button button-small" title="Mở trang tra cứu">
                                        👁️
                                    </a>
                                    <a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=touchie-orders&action=delete&order_id=' . rawurlencode( $oid ) ), 'touchie_delete_order_' . $oid ) ); ?>" onclick="return confirm('Bạn có chắc muốn xóa đơn này khỏi hệ thống?');" class="button button-small" style="color: #b32d2e;" title="Xóa đơn">
                                        🗑️
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
}

/**
 * Render Admin Inquiries Page (B2B & Contact Forms)
 */
function touchie_render_admin_inquiries_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'Bạn không có quyền truy cập trang này.' );
    }

    // Handle Deletion
    if ( isset( $_GET['action'] ) && $_GET['action'] === 'delete' && isset( $_GET['inquiry_id'] ) ) {
        $target_id = intval( $_GET['inquiry_id'] );
        if ( isset( $_GET['_wpnonce'] ) && wp_verify_nonce( $_GET['_wpnonce'], 'touchie_delete_inquiry_' . $target_id ) ) {
            $inquiries = get_option( 'touchie_inquiries_log', array() );
            if ( is_array( $inquiries ) && isset( $inquiries[ $target_id ] ) ) {
                unset( $inquiries[ $target_id ] );
                update_option( 'touchie_inquiries_log', array_values( $inquiries ), false );
                echo '<div class="notice notice-success is-dismissible"><p><strong>🗑️ Đã xóa tin nhắn yêu cầu thành công.</strong></p></div>';
            }
        }
    }

    $inquiries = get_option( 'touchie_inquiries_log', array() );
    if ( ! is_array( $inquiries ) ) {
        $inquiries = array();
    }
    $inquiries_reversed = array_reverse( $inquiries, true );
    ?>
    <div class="wrap" style="max-width: 1200px;">
        <h1 class="wp-heading-inline" style="font-size: 24px; font-weight: 600; color: #1C1917; margin-bottom: 16px;">
            💬 Danh Sách Yêu Cầu B2B & Tin Nhắn Liên Hệ
        </h1>

        <div style="background: #fff; border: 1px solid #c3c4c7; border-radius: 6px; overflow: hidden; margin-top: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <table class="wp-list-table widefat fixed striped table-view-list" style="border: none;">
                <thead>
                    <tr>
                        <th style="width: 140px;">Phân Loại</th>
                        <th style="width: 125px;">Thời Gian</th>
                        <th style="width: 200px;">Khách Hàng</th>
                        <th style="width: 200px;">Doanh Nghiệp / SL</th>
                        <th>Nội Dung Yêu Cầu</th>
                        <th style="width: 70px; text-align: center;">Xóa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( empty( $inquiries_reversed ) ) : ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px; color: #646970;">
                                💬 Chưa có tin nhắn hoặc yêu cầu B2B nào.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ( $inquiries_reversed as $idx => $inq ) :
                            $type    = isset( $inq['type'] ) && $inq['type'] === 'b2b' ? 'B2B Quà Tặng' : 'Liên Hệ';
                            $is_b2b  = ( isset( $inq['type'] ) && $inq['type'] === 'b2b' );
                            $name    = isset( $inq['name'] ) ? $inq['name'] : '';
                            $phone   = isset( $inq['phone'] ) ? $inq['phone'] : '';
                            $clean   = preg_replace( '/[^0-9]/', '', $phone );
                            $email   = isset( $inq['email'] ) ? $inq['email'] : '';
                            $company = isset( $inq['company'] ) ? $inq['company'] : '';
                            $qty     = isset( $inq['qty'] ) ? $inq['qty'] : '';
                            $message = isset( $inq['message'] ) ? $inq['message'] : '';
                            $date    = isset( $inq['date'] ) ? $inq['date'] : '';
                        ?>
                            <tr>
                                <td>
                                    <span style="display: inline-block; font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 9999px; background: <?php echo $is_b2b ? '#e7f3fe; color: #185abc;' : '#f1f1f1; color: #444;'; ?>">
                                        <?php echo esc_html( $type ); ?>
                                    </span>
                                </td>
                                <td style="font-size: 12px; color: #646970;">
                                    <?php echo esc_html( $date ); ?>
                                </td>
                                <td>
                                    <strong><?php echo esc_html( $name ); ?></strong>
                                    <div style="margin-top: 3px; font-size: 12px;">
                                        <a href="tel:<?php echo esc_attr( $phone ); ?>" style="color: #C85A17; font-weight: 600; text-decoration: none;">
                                            📞 <?php echo esc_html( $phone ); ?>
                                        </a>
                                        <?php if ( ! empty( $clean ) ) : ?>
                                            &bull; <a href="https://zalo.me/<?php echo esc_attr( $clean ); ?>" target="_blank" style="color: #0068FF; text-decoration: none; font-weight: 600;">[Zalo]</a>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ( ! empty( $email ) ) : ?>
                                        <div style="font-size: 11px; color: #646970; margin-top: 2px;">
                                            ✉️ <?php echo esc_html( $email ); ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ( ! empty( $company ) ) : ?>
                                        <strong style="color: #1C1917;"><?php echo esc_html( $company ); ?></strong>
                                    <?php endif; ?>
                                    <?php if ( ! empty( $qty ) ) : ?>
                                        <div style="font-size: 12px; color: #C85A17; font-weight: 600; margin-top: 2px;">
                                            Số lượng: <?php echo esc_html( $qty ); ?> set
                                        </div>
                                    <?php endif; ?>
                                    <?php if ( empty( $company ) && empty( $qty ) ) : ?>
                                        <span style="color: #8c8f94;">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div style="font-size: 13px; line-height: 1.5; color: #1C1917;">
                                        <?php echo nl2br( esc_html( $message ) ); ?>
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=touchie-inquiries&action=delete&inquiry_id=' . $idx ), 'touchie_delete_inquiry_' . $idx ) ); ?>" onclick="return confirm('Bạn có chắc muốn xóa tin nhắn này?');" class="button button-small" style="color: #b32d2e;">
                                        🗑️
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
}


/**
 * Touchie Omnichannel Hub - Live WooCommerce New Order Webhook
 */
function touchie_push_wc_order_to_hub( $order_id ) {
    $order = wc_get_order( $order_id );
    if ( ! $order ) return;
    $hub_webhook_url = touchie_get_hub_webhook_url();
    if ( empty( $hub_webhook_url ) ) return;

    $line_items = array();
    foreach ( $order->get_items() as $item ) {
        $line_items[] = array(
            'name' => $item->get_name(),
            'qty'  => $item->get_quantity(),
            'price'=> $item->get_total(),
        );
    }

    $billing_name = trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() );
    wp_remote_post( $hub_webhook_url, array(
        'blocking' => false,
        'timeout'  => 3,
        'headers'  => array( 'Content-Type' => 'application/json' ),
        'body'     => wp_json_encode( array(
            'order_id' => 'WC' . $order_id,
            'name'     => ! empty( $billing_name ) ? $billing_name : 'Khách Hàng Web',
            'phone'    => $order->get_billing_phone(),
            'address'  => trim( $order->get_billing_address_1() . ', ' . $order->get_billing_city(), ', ' ),
            'method'   => $order->get_payment_method_title() ?: $order->get_payment_method(),
            'total'    => (float) $order->get_total(),
            'items'    => $line_items,
            'date'     => current_time( 'd/m/Y H:i' ),
            'source'   => 'woocommerce'
        ) ),
    ) );
}
add_action( 'woocommerce_new_order', 'touchie_push_wc_order_to_hub', 20, 1 );
