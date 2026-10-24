<?php
/**
 * Touchie Vietnam - Luxury Boutique Coming Soon Template
 * Includes $10k Luxury Lighting, Candlelight Mode & Floating Embers
 *
 * @package Touchie_Theme
 * @version 1.4.0
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo( 'name' ); ?> — Sắp Ra Mắt | Artisanal Botanical Candles</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Branded Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo esc_url( get_template_directory_uri() . '/favicon.ico?v=2' ); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/apple-touch-icon.png?v=2' ); ?>">

    <!-- Compiled Static Tailwind CSS & Luxury Lighting Styles -->
    <link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() . '/assets/css/tailwind.min.css?v=' . TOUCHIE_VERSION ); ?>">
    <link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() . '/assets/css/main.css?v=' . TOUCHIE_VERSION ); ?>">
</head>
<body class="touchie-body touchie-cursor-stage min-h-screen flex flex-col justify-between selection:bg-[#C5A880] selection:text-white">

    <!-- Top Announcement Bar -->
    <header class="bg-[#1C1917] text-[#FAF7F2] py-2.5 px-4 text-center text-[11px] font-light tracking-[0.2em] uppercase">
        <span>✦ TOUCHIE VIETNAM • ARTISANAL BOTANICAL CANDLES BOUTIQUE ✦</span>
    </header>

    <!-- Main Content -->
    <main class="flex-1 flex items-center justify-center py-12 px-6 relative overflow-hidden">
        <!-- Living Chromatic Candlelight Aura Stage -->
        <div class="touchie-ambient-aura absolute top-1/4 right-1/4 w-[28rem] h-[28rem] rounded-full"></div>

        <div class="max-w-4xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center relative z-10">
            
            <!-- Left: Brand Message -->
            <div class="lg:col-span-7 text-center lg:text-left space-y-6 lux-reveal is-visible">
                
                <!-- Logo & Candlelight Toggle -->
                <div class="flex flex-wrap items-center justify-center lg:justify-between gap-4">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/touchie-logo-dark.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="h-11 sm:h-12 w-auto object-contain">
                    <button type="button" onclick="TouchieApp.toggleCandlelightMode()" class="candlelight-toggle-btn inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-white hover:border-[#C85A17] rounded-full border border-[#F2ECE4] text-[11px] font-medium tracking-wider text-[#3D2B1F] transition-all shadow-sm">
                        <span class="touchie-flame-badge">🕯️</span>
                        <span class="candlelight-label">Thắp Nến Đêm</span>
                    </button>
                </div>

                <!-- Coming Soon Pill -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1 bg-[#F2ECE4] rounded-full border border-[#F2ECE4] text-[11px] font-medium tracking-[0.25em] uppercase text-[#C85A17]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#C85A17] animate-ping"></span>
                    Chế độ sắp ra mắt • Coming Soon
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-luxury font-light text-[#1C1917] leading-[1.12]">
                    Chạm vào bình yên <span class="italic font-normal text-[#C85A17]">sau một ngày dài</span>.
                </h1>

                <p class="text-sm md:text-base text-[#6B5344] font-light leading-relaxed max-w-lg mx-auto lg:mx-0">
                    Không gian mua sắm và thưởng thức nến thơm thực vật cao cấp Touchie Vietnam đang được chăm chút những khâu cuối cùng. Chúng tôi sẽ chính thức mở cửa để phục vụ bạn trong thời gian rất sớm.
                </p>

                <!-- Value Props Micro-Ribbon -->
                <div class="pt-4 border-t border-[#F2ECE4] flex flex-wrap items-center justify-center lg:justify-start gap-4 text-xs text-[#6B5344]">
                    <span class="flex items-center gap-1.5">✦ <b>100%</b> Sáp Thực Vật</span>
                    <span class="flex items-center gap-1.5">✦ <b>Bấc Cotton</b> Không Khói Độc</span>
                    <span class="flex items-center gap-1.5">✦ Đổ Tay Tại Việt Nam</span>
                </div>

                <!-- Newsletter / Early Access Box -->
                <div class="pt-4 bg-white p-5 sm:p-6 border border-[#F2ECE4] shadow-sm rounded-2xl lux-card-glow">
                    <p class="text-xs uppercase tracking-wider text-[#1C1917] font-medium mb-2">Nhận thông báo khi mở bán & quà tặng khai trương</p>
                    <p class="text-[11px] text-[#6B5344] mb-3">Tặng kèm diêm vintage và thiệp thảo mộc viết tay cho 100 đơn hàng đầu tiên.</p>
                    
                    <form onsubmit="event.preventDefault(); alert('Cảm ơn bạn! Touchie Vietnam sẽ gửi thông báo và mã ưu đãi ngay khi mở bán.'); this.reset();" class="flex flex-col sm:flex-row gap-2">
                        <input type="text" required placeholder="Nhập số điện thoại hoặc email của bạn..." class="flex-1 bg-[#FAF7F2] border border-[#F2ECE4] px-4 py-3 text-xs text-[#1C1917] focus:outline-none focus:border-[#1C1917] rounded-full">
                        <button type="submit" class="bg-[#1C1917] hover:bg-[#C85A17] text-white px-6 py-3 text-xs uppercase tracking-widest font-medium transition-colors whitespace-nowrap rounded-full">
                            Đăng Ký
                        </button>
                    </form>
                </div>

            </div>

            <!-- Right: Signature Candle Visual + Embers -->
            <div class="lg:col-span-5 flex justify-center relative">
                <div class="relative max-w-xs sm:max-w-sm w-full">
                    <div class="touchie-ambient-aura absolute -inset-6 rounded-full"></div>
                    <span class="touchie-ember" style="left: 25%; bottom: 40%; --ember-duration: 5.8s; --ember-delay: 0s; --ember-drift: -14px;"></span>
                    <span class="touchie-ember" style="left: 55%; bottom: 45%; --ember-duration: 7.0s; --ember-delay: 1.5s; --ember-drift: 16px;"></span>
                    <span class="touchie-ember" style="left: 72%; bottom: 38%; --ember-duration: 6.2s; --ember-delay: 2.5s; --ember-drift: -10px;"></span>

                    <div class="lux-card-glow relative bg-white p-4 shadow-xl border border-[#F2ECE4]">
                        <div class="aspect-square bg-[#FAF7F2] overflow-hidden flex items-center justify-center relative">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/warm-orange.png' ); ?>" alt="Touchie Warm Orange Candle" class="w-full h-full object-cover">
                            <span class="absolute top-3 left-3 bg-[#1C1917] text-white text-[9px] uppercase tracking-widest px-2.5 py-1">
                                Signature Candle
                            </span>
                        </div>

                        <div class="pt-4 text-center">
                            <p class="text-[10px] tracking-widest uppercase text-[#C85A17] font-medium">Hũ Thủy Tinh Hổ Phách 100gr</p>
                            <h2 class="font-luxury text-2xl text-[#1C1917] mt-0.5">Warm Orange</h2>
                            <p class="text-xs font-serif text-[#6B5344] mt-1">Cam Chín • Nhựa Thông • Hổ Phách</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-[#F2ECE4] bg-white py-6 px-6 text-center text-xs text-[#6B5344] relative z-10">
        <div class="max-w-4xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px]">
            <p>Hotline / Zalo hỗ trợ: <a href="tel:0385315581" class="font-medium text-[#1C1917] hover:underline">0385 315 581</a> • Email: <a href="mailto:touchie.vn@gmail.com" class="hover:underline">touchie.vn@gmail.com</a></p>
            <a href="<?php echo esc_url( wp_login_url() ); ?>" class="text-[#6B5344] hover:text-[#1C1917] transition-colors underline">
                Đăng nhập quản trị viên &rarr;
            </a>
        </div>
    </footer>

    <script src="<?php echo esc_url( get_template_directory_uri() . '/assets/js/main.js?v=' . TOUCHIE_VERSION ); ?>"></script>
</body>
</html>
