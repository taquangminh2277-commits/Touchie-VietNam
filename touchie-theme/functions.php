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

define( 'TOUCHIE_VERSION', '1.4.4' );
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
    // 1. Google Fonts: Cormorant Garamond, Fraunces & Plus Jakarta Sans
    wp_enqueue_style(
        'touchie-google-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap',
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

    // 5. Vanilla JavaScript Logic
    wp_enqueue_script(
        'touchie-main-js',
        TOUCHIE_URI . '/assets/js/main.js',
        array(),
        TOUCHIE_VERSION,
        true
    );

    // 6. Localize Script for AJAX and Dynamic URLs
    wp_localize_script( 'touchie-main-js', 'touchieData', array(
        'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
        'nonce'       => wp_create_nonce( 'touchie_order_nonce' ),
        'themeUrl'    => TOUCHIE_URI,
        'siteUrl'     => home_url( '/' ),
        'isWc'        => class_exists( 'WooCommerce' ),
        'currency'    => '₫',
        'socialLinks' => touchie_get_social_links(),
    ) );
}
add_action( 'wp_enqueue_scripts', 'touchie_scripts' );

/**
 * Helper: Get Asset Image URI
 */
function touchie_img( $filename ) {
    return TOUCHIE_URI . '/assets/images/' . sanitize_file_name( $filename );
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
            'desc'           => 'Hương cam vàng mọng nước chín đượm, hòa quyện hương thông Siberi thanh mát và hổ phách ấm nồng. Thích hợp xua tan áp lực và làm mới không gian.',
            'top_note'       => 'Cam vàng chín mọng, vỏ quýt sấy khô, tinh dầu bưởi hồng',
            'top_desc'       => 'Mang lại cảm giác sảng khoái, xua tan căng thẳng mệt mỏi ngay tức thì (10 phút đầu).',
            'heart_note'     => 'Nhựa thông Siberi mộc mạc, quế thanh thoang thoảng',
            'heart_desc'     => 'Tạo chiều sâu ấm cúng, êm dịu lan tỏa khắp căn phòng khi sáp tan chảy.',
            'base_note'      => 'Hổ phách vàng ấm nồng, gỗ tuyết tùng trầm ấm',
            'base_desc'      => 'Lưu giữ dư vị bình yên bền bỉ nhiều giờ sau khi tắt nến.',
            'weight'         => '100gr (Hũ thủy tinh hổ phách nắp nhôm đen)',
            'wax_type'       => '100% Sáp cọ & Sáp đậu nành thực vật',
            'wick_type'      => 'Sợi cotton tự nhiên không chì',
            'burn_time'      => '~15 giờ liên tục',
            'room_size'      => '15 - 25m²',
            'scent_strength' => '4/5',
            'tag'            => 'Cam Chín • Gỗ Thông • Hổ Phách',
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
            'desc'           => 'Vị béo ngậy ngọt dịu của bơ hạt mỡ kết hợp vani Madagascar và hạnh nhân nướng. Êm ái, ấm cúng và vỗ về cảm xúc như bước vào tiệm bánh.',
            'top_note'       => 'Sữa tươi ấm, hạnh nhân nướng giòn',
            'top_desc'       => 'Cảm giác êm ái, thân thuộc như bước vào một tiệm bánh ngọt châu Âu (10 phút đầu).',
            'heart_note'     => 'Bơ hạt mỡ béo mịn, vỏ bánh nướng thơm lừng',
            'heart_desc'     => 'Vỗ về cảm xúc, thích hợp đốt vào những buổi tối mát mẻ hoặc ngày mưa.',
            'base_note'      => 'Vani hạt Madagascar, đường nâu caramel dịu nhẹ',
            'base_desc'      => 'Dư vị ngọt ngào êm ái ru bạn vào giấc ngủ ngon sâu.',
            'weight'         => '100gr (Hũ thủy tinh hổ phách nắp nhôm đen)',
            'wax_type'       => '100% Sáp cọ & Sáp đậu nành thực vật',
            'wick_type'      => 'Sợi cotton tự nhiên không chì',
            'burn_time'      => '~15 giờ liên tục',
            'room_size'      => '20 - 30m²',
            'scent_strength' => '5/5',
            'tag'            => 'Bơ Ngọt • Hạnh Nhân • Vani',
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
            'desc'           => 'Hương phong lan dại thanh khiết, quả lê tươi mọng kết hợp gỗ đàn hương Mysore trầm lắng. Tinh tế, thanh lọc tâm trí và thích hợp cho góc thiền/làm việc.',
            'top_note'       => 'Quả lê xanh mọng nước, sương mai buổi sớm',
            'top_desc'       => 'Gợi mở không gian tươi mát, thanh lọc khứu giác nhẹ nhàng (10 phút đầu).',
            'heart_note'     => 'Hoa phong lan dại, linh lan trắng thuần khiết',
            'heart_desc'     => 'Mang lại vẻ quý phái sang trọng, giúp đầu óc thư thái và tập trung.',
            'base_note'      => 'Gỗ đàn hương Mysore cổ thụ, xạ hương sạch',
            'base_desc'      => 'Nốt gỗ tĩnh tại, hoàn hảo cho góc thiền định, đọc sách hoặc yoga.',
            'weight'         => '100gr (Hũ thủy tinh hổ phách nắp nhôm đen)',
            'wax_type'       => '100% Sáp cọ & Sáp đậu nành thực vật',
            'wick_type'      => 'Sợi cotton tự nhiên không chì',
            'burn_time'      => '~15 giờ liên tục',
            'room_size'      => '15 - 25m²',
            'scent_strength' => '4/5',
            'tag'            => 'Lan Tím • Lê Xanh • Đàn Hương',
            'mood_key'       => 'Cần Tĩnh Lặng & Tập Trung',
            'mood_icon'      => '🪻',
        ),
        'giftset-trio' => array(
            'id'             => 'giftset-trio',
            'name'           => 'Hộp Quà Tặng 3 Mùi Signature (The Trio Giftset)',
            'short_name'     => 'The Signature Trio Giftset',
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
            'desc'           => 'Hộp quà tặng cao cấp gồm trọn bộ 3 mùi hương Signature (Warm Orange, Creamy Butter, Orchid Veil), tặng kèm lọ diêm gỗ dài vintage, thiệp thảo mộc viết tay và miễn phí vận chuyển toàn quốc.',
            'top_note'       => 'Cam chín mọng • Sữa tươi hạnh nhân • Lê xanh sương sớm',
            'top_desc'       => 'Trải nghiệm đủ 3 cung bậc mở đầu: Sảng khoái, Ngọt ngào và Thanh khiết.',
            'heart_note'     => 'Nhựa thông Siberi • Bơ hạt mỡ • Phong lan tím',
            'heart_desc'       => 'Thay đổi mùi hương linh hoạt theo từng thời điểm sáng, chiều, tối trong tuần.',
            'base_note'      => 'Hổ phách ấm • Vani Madagascar • Gỗ đàn hương Mysore',
            'base_desc'      => 'Lưu hương sang trọng, món quà tinh tế cho sinh nhật, tân gia & đối tác.',
            'weight'         => '3 x 100gr (Tổng 300gr sáp thực vật)',
            'wax_type'       => '100% Sáp cọ & Sáp đậu nành thực vật',
            'wick_type'      => 'Sợi cotton tự nhiên + Tặng lọ diêm dài',
            'burn_time'      => '~45 giờ tổng thời gian cháy (15h/hũ)',
            'room_size'      => '15 - 35m²',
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
            'base_note'      => 'Hổ phách • Vani • Đàn hương',
            'base_desc'      => 'Tặng kèm diêm dài vintage và thiệp cảm ơn trong mỗi đơn hàng.',
            'weight'         => '2 x 100gr (Tổng 200gr sáp thực vật)',
            'wax_type'       => '100% Sáp cọ & Sáp đậu nành thực vật',
            'wick_type'      => 'Sợi cotton tự nhiên không chì',
            'burn_time'      => '~30 giờ tổng thời gian cháy (15h/hũ)',
            'room_size'      => '15 - 30m²',
            'scent_strength' => '4.5/5',
            'tag'            => 'Tự Chọn 2 Mùi • Tiết Kiệm Ngay',
            'mood_key'       => 'Combo Đôi Linh Hoạt',
            'mood_icon'      => '🕯️',
        ),
        'bo-phu-kien-cham-soc-nen' => array(
            'id'             => 'bo-phu-kien-cham-soc-nen',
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
 * Handle Fast Express Order AJAX
 */
function touchie_ajax_submit_order() {
    check_ajax_referer( 'touchie_order_nonce', 'nonce' );

    $name     = isset( $_POST['name'] ) ? sanitize_text_field( $_POST['name'] ) : '';
    $phone    = isset( $_POST['phone'] ) ? sanitize_text_field( $_POST['phone'] ) : '';
    $address  = isset( $_POST['address'] ) ? sanitize_text_field( $_POST['address'] ) : '';
    $note     = isset( $_POST['note'] ) ? sanitize_textarea_field( $_POST['note'] ) : '';
    $method   = isset( $_POST['method'] ) ? sanitize_text_field( $_POST['method'] ) : 'vietqr';
    $total    = isset( $_POST['total'] ) ? intval( $_POST['total'] ) : 0;
    $items    = isset( $_POST['items'] ) ? sanitize_text_field( $_POST['items'] ) : 'Nến thơm Touchie Vietnam';
    $req_id   = isset( $_POST['order_id'] ) ? sanitize_text_field( $_POST['order_id'] ) : '';

    if ( empty( $name ) || empty( $phone ) || empty( $address ) ) {
        wp_send_json_error( array( 'message' => 'Vui lòng cung cấp đầy đủ thông tin giao hàng.' ) );
    }

    $order_id = ! empty( $req_id ) ? $req_id : 'TC' . wp_rand( 1000, 9999 );

    if ( class_exists( 'WC_Order' ) ) {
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
            $wc_order->set_customer_note( $note . ' | Mã tham chiếu: ' . $order_id . ' | SP: ' . $items );
            $wc_order->set_payment_method( $method === 'vietqr' ? 'bacs' : 'cod' );
            $wc_order->set_payment_method_title( $method === 'vietqr' ? 'Chuyển khoản VietQR' : 'Thanh toán COD' );
            $wc_order->set_total( $total );
            $wc_order->calculate_totals();
            $wc_order->update_status( 'processing', __( 'Khách đặt đơn nhanh từ theme Touchie Vietnam', 'touchie-theme' ) );
        } catch ( Exception $e ) {
            // Fallback gracefully
        }
    }

    // Store in express order log for instant lookup on /tra-cuu-don-hang/
    $saved_orders = get_option( 'touchie_express_orders', array() );
    if ( ! is_array( $saved_orders ) ) {
        $saved_orders = array();
    }
    $saved_orders[ strtoupper( $order_id ) ] = array(
        'order_id' => strtoupper( $order_id ),
        'name'     => $name,
        'phone'    => $phone,
        'address'  => $address,
        'note'     => $note,
        'items'    => $items,
        'method'   => $method === 'vietqr' ? 'Chuyển khoản VietQR' : 'Thanh toán khi nhận hàng (COD)',
        'total'    => $total,
        'status'   => 'Đang đóng gói tại xưởng Hà Nội',
        'date'     => current_time( 'd/m/Y H:i' ),
    );
    // Keep most recent 200 orders (autoload = false to prevent memory bloat)
    if ( count( $saved_orders ) > 200 ) {
        $saved_orders = array_slice( $saved_orders, -200, null, true );
    }
    update_option( 'touchie_express_orders', $saved_orders, false );

    wp_send_json_success( array(
        'order_id'     => strtoupper( $order_id ),
        'redirect_url' => home_url( '/hoan-tat-don-hang/?order_id=' . rawurlencode( strtoupper( $order_id ) ) . '&amount=' . $total . '&method=' . rawurlencode( $method ) ),
        'message'      => 'Đặt hàng thành công! Đội ngũ Touchie sẽ liên hệ với bạn trong ít phút.',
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
            'items'    => '01x The Signature Trio Giftset (3 Hũ 100gr + Hộp quà & Diêm dài)',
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
    check_ajax_referer( 'touchie_order_nonce', 'nonce' );

    $type    = isset( $_POST['inquiry_type'] ) ? sanitize_text_field( $_POST['inquiry_type'] ) : 'contact';
    $name    = isset( $_POST['name'] ) ? sanitize_text_field( $_POST['name'] ) : '';
    $phone   = isset( $_POST['phone'] ) ? sanitize_text_field( $_POST['phone'] ) : '';
    $email   = isset( $_POST['email'] ) ? sanitize_email( $_POST['email'] ) : '';
    $company = isset( $_POST['company'] ) ? sanitize_text_field( $_POST['company'] ) : '';
    $qty     = isset( $_POST['quantity'] ) ? sanitize_text_field( $_POST['quantity'] ) : '';
    $message = isset( $_POST['message'] ) ? sanitize_textarea_field( $_POST['message'] ) : '';

    if ( empty( $name ) || empty( $phone ) ) {
        wp_send_json_error( array( 'message' => 'Vui lòng điền Họ tên và Số điện thoại liên hệ.' ) );
    }

    $inquiries = get_option( 'touchie_inquiries_log', array() );
    if ( ! is_array( $inquiries ) ) {
        $inquiries = array();
    }
    $inquiries[] = array(
        'type'    => $type,
        'name'    => $name,
        'phone'   => $phone,
        'email'   => $email,
        'company' => $company,
        'qty'     => $qty,
        'message' => $message,
        'date'    => current_time( 'd/m/Y H:i' ),
    );
    // Keep most recent 200 inquiries without autoloading
    update_option( 'touchie_inquiries_log', array_slice( $inquiries, -200 ), false );

    $reply_msg = $type === 'b2b'
        ? 'Cảm ơn Quý đối tác! Yêu cầu nhận mẫu thử & báo giá B2B đã được ghi nhận. Chuyên viên B2B Touchie Vietnam sẽ liên hệ qua SĐT/Zalo ' . esc_html( $phone ) . ' trong vòng 2 giờ.'
        : 'Cảm ơn bạn đã nhắn tin cho Touchie Vietnam! Đội ngũ chăm sóc khách hàng sẽ phản hồi bạn trong vòng 15 phút.';

    wp_send_json_success( array( 'message' => $reply_msg ) );
}
add_action( 'wp_ajax_touchie_submit_inquiry', 'touchie_ajax_submit_inquiry' );
add_action( 'wp_ajax_nopriv_touchie_submit_inquiry', 'touchie_ajax_submit_inquiry' );
