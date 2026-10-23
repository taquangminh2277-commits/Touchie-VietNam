<?php
/**
 * Touchie Vietnam Theme Functions & Definitions
 *
 * @package Touchie_Theme
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

define( 'TOUCHIE_VERSION', '1.0.4' );
define( 'TOUCHIE_DIR', get_template_directory() );
define( 'TOUCHIE_URI', get_template_directory_uri() );

/**
 * Boutique Store Privacy & Coming Soon Gatekeeper
 * Restricts WooCommerce store pages to administrators and authorized previewers.
 * Displays a luxury Touchie Coming Soon notice to all guest visitors.
 */
function touchie_store_privacy_gatekeeper() {
    if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
        return;
    }

    // Determine if current view is part of the WooCommerce shopping funnel
    $is_store_funnel = false;
    if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_shop() || is_product_category() || is_product_tag() || is_product() || is_cart() || is_checkout() ) ) {
        $is_store_funnel = true;
    }

    // URI fallback check for pretty permalinks
    if ( ! $is_store_funnel && isset( $_SERVER['REQUEST_URI'] ) ) {
        $uri = strtok( $_SERVER['REQUEST_URI'], '?' );
        if ( preg_match( '#^/(cua-hang|san-pham|danh-muc|gio-hang|thanh-toan|cart|checkout|shop|product)#', $uri ) ) {
            $is_store_funnel = true;
        }
    }

    if ( ! $is_store_funnel ) {
        return; // Public pages (Home, About, Story, Contact, etc.) remain visible!
    }

    // 1. Authorized users: Administrators, Shop Managers, or logged-in editors
    if ( is_user_logged_in() && ( current_user_can( 'manage_woocommerce' ) || current_user_can( 'manage_options' ) || current_user_can( 'edit_posts' ) ) ) {
        return; // Full access for Admin!
    }

    // 2. Private Preview Key: ?touchie_preview=1609 (sets 30-day cookie)
    if ( isset( $_GET['touchie_preview'] ) && $_GET['touchie_preview'] === '1609' ) {
        setcookie( 'touchie_preview_pass', '1609', time() + ( 86400 * 30 ), '/' );
        return; // Authorized via URL passkey!
    }
    if ( isset( $_COOKIE['touchie_preview_pass'] ) && $_COOKIE['touchie_preview_pass'] === '1609' ) {
        return; // Authorized via Cookie!
    }

    // 3. For all public visitors: Render branded boutique Coming Soon template
    status_header( 503 );
    nocache_headers();
    $coming_soon_file = TOUCHIE_DIR . '/template-parts/store-coming-soon.php';
    if ( file_exists( $coming_soon_file ) ) {
        include $coming_soon_file;
    } else {
        echo '<div style="text-align:center;padding:60px;font-family:sans-serif;"><h2>Gian hàng Touchie Vietnam đang trong giai đoạn hoàn thiện.</h2><p>Vui lòng quay lại sau hoặc liên hệ Hotline: 0912 345 678.</p></div>';
    }
    exit;
}
add_action( 'template_redirect', 'touchie_store_privacy_gatekeeper', 1 );

/**
 * Align WooCommerce permalinks with SITEMAP.md (/san-pham/ and /danh-muc/)
 */
function touchie_live_site_sync() {
    $wc_permalinks = get_option( 'woocommerce_permalinks', array() );
    if ( ! isset( $wc_permalinks['product_base'] ) || $wc_permalinks['product_base'] !== '/san-pham' ) {
        $wc_permalinks['product_base']   = '/san-pham';
        $wc_permalinks['category_base']  = 'danh-muc';
        $wc_permalinks['tag_base']       = 'the-san-pham';
        update_option( 'woocommerce_permalinks', $wc_permalinks );
        flush_rewrite_rules( false );
    }
}
add_action( 'init', 'touchie_live_site_sync' );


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

    // 2. Tailwind CSS CDN
    wp_enqueue_script(
        'touchie-tailwind',
        'https://cdn.tailwindcss.com',
        array(),
        '3.4.16',
        false
    );

    // 3. Inline Tailwind Configuration with Boutique Palette & Typography
    $tailwind_config = "
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            boutique: {
              bg: '#FAF7F2',
              card: '#FFFFFF',
              dark: '#1C1917',
              espresso: '#3D2B1F',
              mocha: '#6B5344',
              sand: '#F2ECE4',
              gold: '#C5A880',
              terracotta: '#C85A17',
              terracotta_hover: '#AF4B0E',
              amber: '#D9822B',
              sage: '#7A8B7B',
              lavender: '#8E7C93'
            }
          },
          fontFamily: {
            serif: ['\"Cormorant Garamond\"', 'Georgia', 'serif'],
            display: ['\"Fraunces\"', 'Georgia', 'serif'],
            sans: ['\"Plus Jakarta Sans\"', '-apple-system', 'BlinkMacSystemFont', 'sans-serif']
          },
          boxShadow: {
            'boutique-card': '0 10px 30px -5px rgba(61, 43, 31, 0.05), 0 2px 6px -1px rgba(61, 43, 31, 0.02)',
            'boutique-hover': '0 20px 35px -8px rgba(61, 43, 31, 0.12), 0 4px 10px -2px rgba(61, 43, 31, 0.05)',
            'boutique-drawer': '-10px 0 35px rgba(28, 25, 23, 0.15)'
          }
        }
      }
    };
    ";
    wp_add_inline_script( 'touchie-tailwind', $tailwind_config, 'after' );

    // 4. Main Theme Stylesheet (Metadata + Base)
    wp_enqueue_style( 'touchie-style', get_stylesheet_uri(), array(), TOUCHIE_VERSION );

    // 5. Comprehensive Boutique CSS
    wp_enqueue_style(
        'touchie-main-css',
        TOUCHIE_URI . '/assets/css/main.css',
        array( 'touchie-style' ),
        TOUCHIE_VERSION
    );

    // 6. Vanilla JavaScript Logic
    wp_enqueue_script(
        'touchie-main-js',
        TOUCHIE_URI . '/assets/js/main.js',
        array(),
        TOUCHIE_VERSION,
        true
    );

    // 7. Localize Script for AJAX and Dynamic URLs
    wp_localize_script( 'touchie-main-js', 'touchieData', array(
        'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
        'nonce'     => wp_create_nonce( 'touchie_order_nonce' ),
        'themeUrl'  => TOUCHIE_URI,
        'siteUrl'   => home_url( '/' ),
        'isWc'      => class_exists( 'WooCommerce' ),
        'currency'  => '₫',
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
 * Default Boutique Products Data
 */
function touchie_get_default_products() {
    return array(
        'warm-orange' => array(
            'id'          => 'warm-orange',
            'name'        => 'Warm Orange',
            'sub_title'   => 'Hũ Thủy Tinh Hổ Phách 100gr',
            'category'    => 'Citrus & Wood',
            'badge'       => 'Bestseller',
            'price'       => 149000,
            'regular_price' => 199000,
            'image'       => touchie_img( 'warm-orange.png' ),
            'desc'        => 'Hương cam vàng mọng nước chín đượm, hòa quyện hương thông Siberi thanh mát và hổ phách ấm nồng. Thích hợp xua tan áp lực và làm mới không gian.',
            'top_note'    => 'Cam vàng chín mọng, vỏ quýt sấy khô, tinh dầu bưởi hồng',
            'top_desc'    => 'Mang lại cảm giác sảng khoái, xua tan căng thẳng mệt mỏi ngay tức thì.',
            'heart_note'  => 'Nhựa thông Siberi mộc mạc, quế thanh thoang thoảng',
            'heart_desc'  => 'Tạo chiều sâu ấm cúng, êm dịu lan tỏa khắp căn phòng.',
            'base_note'   => 'Hổ phách vàng ấm nồng, gỗ tuyết tùng trầm ấm',
            'base_desc'   => 'Lưu giữ dư vị bình yên bền bỉ nhiều giờ sau khi tắt nến.',
            'burn_time'   => '15 giờ liên tục',
            'room_size'   => '20 - 30m²',
            'scent_strength' => '4/5',
            'tag'         => 'Ấm áp & Tươi mới',
            'mood_key'    => 'Cần Xua Tan Áp Lực',
            'mood_icon'   => '🍊',
        ),
        'creamy-butter' => array(
            'id'          => 'creamy-butter',
            'name'        => 'Creamy Butter',
            'sub_title'   => 'Hũ Thủy Tinh Hổ Phách 100gr',
            'category'    => 'Gourmand & Vanilla',
            'badge'       => 'Ngọt Dịu',
            'price'       => 149000,
            'regular_price' => 199000,
            'image'       => touchie_img( 'creamy-butter.png' ),
            'desc'        => 'Vị béo ngậy ngọt dịu của bơ hạt mỡ kết hợp vani Madagascar và hạnh nhân nướng. Êm ái, ấm cúng và vỗ về cảm xúc như bước vào tiệm bánh.',
            'top_note'    => 'Sữa tươi ấm, hạnh nhân nướng giòn',
            'top_desc'    => 'Cảm giác êm ái, thân thuộc như bước vào một tiệm bánh ngọt châu Âu.',
            'heart_note'  => 'Bơ hạt mỡ béo mịn, vỏ bánh nướng thơm lừng',
            'heart_desc'  => 'Vỗ về cảm xúc, thích hợp đốt vào những buổi tối mát mẻ hoặc ngày mưa.',
            'base_note'   => 'Vani hạt Madagascar, đường nâu caramel dịu nhẹ',
            'base_desc'   => 'Dư vị ngọt ngào êm ái ru bạn vào giấc ngủ ngon sâu.',
            'burn_time'   => '15 giờ liên tục',
            'room_size'   => '25 - 35m²',
            'scent_strength' => '5/5',
            'tag'         => 'Ngọt ngào & Vỗ về',
            'mood_key'    => 'Cần Vỗ Về Ngọt Ngào',
            'mood_icon'   => '🧁',
        ),
        'orchid-veil' => array(
            'id'          => 'orchid-veil',
            'name'        => 'Orchid Veil',
            'sub_title'   => 'Hũ Thủy Tinh Hổ Phách 100gr',
            'category'    => 'Floral & Sandalwood',
            'badge'       => 'Thư Giãn',
            'price'       => 149000,
            'regular_price' => 199000,
            'image'       => touchie_img( 'orchid-veil.png' ),
            'desc'        => 'Hương phong lan dại thanh khiết, quả lê tươi mọng kết hợp gỗ đàn hương Mysore trầm lắng. Tinh tế, thanh lọc tâm trí và thích hợp cho góc thiền/làm việc.',
            'top_note'    => 'Quả lê xanh mọng nước, sương mai buổi sớm',
            'top_desc'    => 'Gợi mở không gian tươi mát, thanh lọc khứu giác nhẹ nhàng.',
            'heart_note'  => 'Hoa phong lan dại, linh lan trắng thuần khiết',
            'heart_desc'  => 'Mang lại vẻ quý phái sang trọng, giúp đầu óc thư thái và tập trung.',
            'base_note'   => 'Gỗ đàn hương Mysore cổ thụ, xạ hương sạch',
            'base_desc'   => 'Nốt gỗ tĩnh tại, hoàn hảo cho góc thiền định, đọc sách hoặc yoga.',
            'burn_time'   => '15 giờ liên tục',
            'room_size'   => '20 - 28m²',
            'scent_strength' => '4/5',
            'tag'         => 'Thanh khiết & Tĩnh tại',
            'mood_key'    => 'Cần Tĩnh Lặng & Tập Trung',
            'mood_icon'   => '🪻',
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

    if ( empty( $name ) || empty( $phone ) || empty( $address ) ) {
        wp_send_json_error( array( 'message' => 'Vui lòng cung cấp đầy đủ thông tin giao hàng.' ) );
    }

    $order_id = 'TC' . wp_rand( 1000, 9999 );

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
            $wc_order->set_customer_note( $note );
            $wc_order->set_payment_method( $method === 'vietqr' ? 'bacs' : 'cod' );
            $wc_order->set_payment_method_title( $method === 'vietqr' ? 'Chuyển khoản VietQR' : 'Thanh toán COD' );
            $wc_order->set_total( $total );
            $wc_order->calculate_totals();
            $wc_order->update_status( 'processing', __( 'Khách đặt đơn nhanh từ theme Touchie Vietnam', 'touchie-theme' ) );
            $order_id = 'TC' . $wc_order->get_id();
        } catch ( Exception $e ) {
            // Fallback gracefully
        }
    }

    wp_send_json_success( array(
        'order_id' => $order_id,
        'message'  => 'Đặt hàng thành công! Đội ngũ Touchie sẽ liên hệ với bạn trong ít phút.',
    ) );
}
add_action( 'wp_ajax_touchie_submit_order', 'touchie_ajax_submit_order' );
add_action( 'wp_ajax_nopriv_touchie_submit_order', 'touchie_ajax_submit_order' );
