<?php
/**
 * Touchie Vietnam - Luxury Boutique Store Coming Soon / Private Mode Template
 *
 * Rendered when guests visit shop/product pages while store is under construction.
 *
 * @package Touchie_Theme
 * @version 1.0.4
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?><!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php esc_html_e( 'Cửa Hàng Đang Hoàn Thiện | Touchie Vietnam', 'touchie-theme' ); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAF7F2;
            color: #1C1917;
        }
        .font-luxury {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between selection:bg-[#C5A880] selection:text-white">

    <!-- Top Minimal Bar -->
    <header class="py-6 px-6 border-b border-[#F2ECE4]">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center">
                <img src="<?php echo esc_url( touchie_img( 'touchie-logo-dark.png' ) ); ?>" alt="Touchie Vietnam" class="h-9 sm:h-11 w-auto object-contain">
            </a>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-xs uppercase tracking-widest text-[#6B5344] hover:text-[#C85A17] transition-colors">
                &larr; Về Trang Chủ
            </a>
        </div>
    </header>

    <!-- Main Message Box -->
    <main class="flex-1 flex items-center justify-center px-6 py-16">
        <div class="max-w-xl w-full text-center space-y-8 bg-white border border-[#F2ECE4] p-8 sm:p-14 shadow-sm relative">
            <!-- Decorative Accent -->
            <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-[#1C1917] text-white text-[10px] tracking-[0.25em] uppercase px-4 py-1 rounded-full">
                Boutique In Progress
            </div>

            <div class="space-y-4">
                <span class="text-xs uppercase tracking-[0.25em] text-[#C85A17] font-medium">
                    ✦ Touchie Vietnam ✦
                </span>
                <h1 class="font-luxury text-3xl sm:text-5xl text-[#1C1917] font-light leading-tight">
                    Gian hàng đang trong giai đoạn <span class="italic font-normal text-[#C85A17]">tinh chỉnh</span>.
                </h1>
                <p class="text-sm sm:text-base text-[#6B5344] font-light leading-relaxed max-w-md mx-auto pt-2">
                    Chúng tôi đang hoàn tất các khâu kiểm thử và tinh chỉnh cuối cùng để mang lại trải nghiệm mua sắm nến thơm thực vật chỉn chu nhất cho bạn.
                </p>
            </div>

            <!-- Pre-order & Consultation Card -->
            <div class="bg-[#FAF7F2] border border-[#F2ECE4] p-6 rounded-sm text-left space-y-2">
                <p class="text-xs font-semibold text-[#1C1917] uppercase tracking-wider">
                    Bạn cần đặt hàng trước hoặc tư vấn mùi hương?
                </p>
                <p class="text-xs text-[#6B5344] leading-relaxed">
                    Đội ngũ Touchie luôn sẵn sàng hỗ trợ trực tiếp qua Hotline hoặc Zalo:
                </p>
                <div class="pt-2 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs">
                    <div>
                        <span class="text-[#6B5344]">Hotline / Zalo:</span>
                        <a href="tel:0912345678" class="font-semibold text-[#C85A17] hover:underline ml-1">0912 345 678</a>
                    </div>
                    <div>
                        <span class="text-[#6B5344]">Email:</span>
                        <a href="mailto:boutique@touchievietnam.com" class="font-medium text-[#1C1917] hover:underline ml-1">boutique@touchievietnam.com</a>
                    </div>
                </div>
            </div>

            <!-- Action Navigation -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-2">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="w-full sm:w-auto inline-flex items-center justify-center bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs uppercase tracking-[0.2em] font-medium px-8 py-3.5 transition-all duration-300 shadow-sm rounded-sm">
                    Khám Phá Trang Chủ
                </a>
                <a href="<?php echo esc_url( home_url( '/ve-touchie/' ) ); ?>" class="w-full sm:w-auto inline-flex items-center justify-center border border-[#1C1917]/30 hover:border-[#1C1917] bg-white text-[#1C1917] text-xs uppercase tracking-[0.2em] font-medium px-8 py-3.5 transition-all duration-300 rounded-sm">
                    Về Touchie Vietnam
                </a>
            </div>

            <!-- Admin Notice -->
            <div class="pt-6 border-t border-[#F2ECE4] text-[11px] text-[#6B5344]/70">
                <span>Quản trị viên? </span>
                <a href="<?php echo esc_url( wp_login_url( home_url( '/cua-hang/' ) ) ); ?>" class="text-[#1C1917] underline hover:text-[#C85A17]">Đăng nhập</a>
                <span> để xem trước toàn bộ cửa hàng.</span>
            </div>
        </div>
    </main>

    <!-- Footer Simple -->
    <footer class="py-6 px-6 text-center text-xs text-[#6B5344]/80 border-t border-[#F2ECE4]">
        <p>&copy; <?php echo date('Y'); ?> Touchie Vietnam. Artisanal Botanical Candles Handcrafted in Vietnam.</p>
    </footer>

</body>
</html>
