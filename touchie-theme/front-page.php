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
$zalo_url    = ! empty( $social_urls['zalo'] ) ? $social_urls['zalo'] : 'https://zalo.me/0385315581';
$is_xmas     = function_exists( 'touchie_is_christmas_mode' ) && touchie_is_christmas_mode();
$xmas_cfg    = ( $is_xmas && function_exists( 'touchie_get_seasonal_config' ) ) ? touchie_get_seasonal_config() : array();
$xmas_night  = ! empty( $xmas_cfg['defaultNight'] );
$xmas_badges = array(
    'warm-orange'   => '★ Quà Noel Ấm Áp',
    'creamy-butter' => 'Tặng Người Yêu',
    'orchid-veil'   => 'Tặng Đồng Nghiệp',
);
$xmas_moods  = array(
    'warm-orange'   => 'Hương Cam Gỗ Đêm Đông',
    'creamy-butter' => 'Hương Bánh Quy Bơ Ấm Áp',
    'orchid-veil'   => 'Hương Đêm Đông Tĩnh Lặng',
);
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

        <?php if ( $is_xmas ) : ?>
        <!-- HOLIDAY EDITION: Lush Top Pine Garland + Warm Bokeh Lights + Curled Ribbons + Centered Twin Golden Bells -->
        <div class="touchie-xmas-garland-wrap" aria-hidden="true">
            <svg class="touchie-xmas-garland-svg" viewBox="0 0 1440 175" preserveAspectRatio="xMidYMin slice">
                <defs>
                    <radialGradient id="touchieBokehGold" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#FFFBE0" stop-opacity="1"/>
                        <stop offset="40%" stop-color="#F7C955" stop-opacity="0.88"/>
                        <stop offset="100%" stop-color="#E59A28" stop-opacity="0"/>
                    </radialGradient>
                    <linearGradient id="touchieBellMetal" x1="15%" y1="0%" x2="85%" y2="100%">
                        <stop offset="0%" stop-color="#FFF1BE"/>
                        <stop offset="32%" stop-color="#E5B754"/>
                        <stop offset="72%" stop-color="#A67423"/>
                        <stop offset="100%" stop-color="#6B4610"/>
                    </linearGradient>
                    <linearGradient id="touchieRibbonGold" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#F5DF9D"/>
                        <stop offset="50%" stop-color="#C9963D"/>
                        <stop offset="100%" stop-color="#8A611E"/>
                    </linearGradient>
                    <linearGradient id="touchieRibbonCream" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#FFFFFF"/>
                        <stop offset="55%" stop-color="#E8DFD2"/>
                        <stop offset="100%" stop-color="#BCAE9B"/>
                    </linearGradient>
                    <linearGradient id="touchieVelvetRed" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#C73832"/>
                        <stop offset="55%" stop-color="#8F1F1D"/>
                        <stop offset="100%" stop-color="#5B1110"/>
                    </linearGradient>
                    <filter id="touchieSoftDrop" x="-20%" y="-20%" width="140%" height="140%">
                        <feDropShadow dx="0" dy="5" stdDeviation="4" flood-color="#111814" flood-opacity="0.28"/>
                    </filter>
                </defs>

                <!-- Curled Champagne/Cream Ribbons & Hanging Stars -->
                <g opacity="0.92">
                    <path d="M116 42 C102 56, 128 64, 114 78 C100 92, 126 100, 113 114" fill="none" stroke="url(#touchieRibbonCream)" stroke-width="6.5" stroke-linecap="round"/>
                    <path d="M372 30 C358 44, 384 52, 370 66 C356 80, 382 88, 369 102" fill="none" stroke="url(#touchieRibbonGold)" stroke-width="6" stroke-linecap="round"/>
                    <path d="M1066 30 C1080 44, 1054 52, 1068 66 C1082 80, 1056 88, 1069 102" fill="none" stroke="url(#touchieRibbonCream)" stroke-width="6" stroke-linecap="round"/>
                    <path d="M1324 42 C1338 56, 1312 64, 1326 78 C1340 92, 1314 100, 1327 114" fill="none" stroke="url(#touchieRibbonGold)" stroke-width="6.5" stroke-linecap="round"/>
                    <g stroke="#D9A84C" stroke-width="1">
                        <line x1="238" y1="30" x2="238" y2="86"/>
                        <line x1="518" y1="16" x2="518" y2="62"/>
                        <line x1="922" y1="16" x2="922" y2="62"/>
                        <line x1="1202" y1="30" x2="1202" y2="86"/>
                    </g>
                    <polygon points="238,78 241,85 248,85 242.5,89.5 244.5,96 238,92 231.5,96 233.5,89.5 228,85 235,85" fill="url(#touchieBellMetal)"/>
                    <polygon points="518,55 520.3,60.5 526,60.5 521.4,64 523,69.5 518,66.2 513,69.5 514.6,64 510,60.5 515.7,60.5" fill="url(#touchieBellMetal)"/>
                    <polygon points="922,55 924.3,60.5 930,60.5 925.4,64 927,69.5 922,66.2 917,69.5 918.6,64 914,60.5 919.7,60.5" fill="url(#touchieBellMetal)"/>
                    <polygon points="1202,78 1205,85 1212,85 1206.5,89.5 1208.5,96 1202,92 1195.5,96 1197.5,89.5 1192,85 1199,85" fill="url(#touchieBellMetal)"/>
                </g>

                <!-- Procedural Pine Needles & Glowing Bokeh Lights populated by assets/js/christmas.js -->
                <g id="touchie-pine-needles" filter="url(#touchieSoftDrop)"></g>
                <g id="touchie-pine-bokeh"></g>

                <!-- Centered Twin Golden Bells with Velvet Red Bow -->
                <g transform="translate(720, 2) scale(1.18)" filter="url(#touchieSoftDrop)">
                    <g class="touchie-hanging-bell-group">
                        <g transform="translate(-14, 24) rotate(22)">
                            <path d="M-11 0 C-11 -10, 11 -10, 11 0 L17 24 C18 28, -18 28, -17 24 Z" fill="url(#touchieBellMetal)"/>
                            <ellipse cx="0" cy="25" rx="17" ry="4.5" fill="#7C5315"/>
                            <path d="M-6 2 L-9 20" stroke="#FFF7D6" stroke-width="2" stroke-linecap="round" opacity="0.65"/>
                            <circle cx="0" cy="27" r="4.2" fill="#E8BE5E"/>
                        </g>
                        <g transform="translate(14, 24) rotate(-22)">
                            <path d="M-11 0 C-11 -10, 11 -10, 11 0 L17 24 C18 28, -18 28, -17 24 Z" fill="url(#touchieBellMetal)"/>
                            <ellipse cx="0" cy="25" rx="17" ry="4.5" fill="#7C5315"/>
                            <path d="M6 2 L9 20" stroke="#FFF7D6" stroke-width="2" stroke-linecap="round" opacity="0.65"/>
                            <circle cx="0" cy="27" r="4.2" fill="#E8BE5E"/>
                        </g>
                        <path d="M-24 14 Q-12 6 0 14 Q12 6 24 14 Q10 22 0 18 Q-10 22 -24 14 Z" fill="#1F4D34"/>
                        <path d="M-3 18 L-16 38 L-9 35 L-5 40 L0 21 Z" fill="url(#touchieVelvetRed)"/>
                        <path d="M3 18 L16 38 L9 35 L5 40 L0 21 Z" fill="url(#touchieVelvetRed)"/>
                        <path d="M0 15 C-14 2, -28 8, -22 20 C-16 27, -5 21, 0 16 Z" fill="url(#touchieVelvetRed)"/>
                        <path d="M0 15 C14 2, 28 8, 22 20 C16 27, 5 21, 0 16 Z" fill="url(#touchieVelvetRed)"/>
                        <circle cx="0" cy="16" r="5" fill="#A62522"/>
                        <circle cx="-4" cy="21" r="2.7" fill="#D93832"/>
                        <circle cx="4" cy="21" r="2.7" fill="#D93832"/>
                        <circle cx="0" cy="23.5" r="2.9" fill="#B82420"/>
                    </g>
                </g>
            </svg>
        </div>

        <!-- Left Outer Margin Hanging Stocking (Gingerbread Man + Cinnamon Sticks — Desktop >= 1220px) -->
        <svg class="touchie-outer-stocking left" viewBox="0 0 130 295" aria-hidden="true">
            <defs>
                <linearGradient id="touchieSockRed" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#D13B34"/>
                    <stop offset="55%" stop-color="#9B1F1D"/>
                    <stop offset="100%" stop-color="#651110"/>
                </linearGradient>
                <linearGradient id="touchieCuffCream" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#FFFFFF"/>
                    <stop offset="100%" stop-color="#E7DDD0"/>
                </linearGradient>
                <linearGradient id="touchieGingerGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#C98344"/>
                    <stop offset="100%" stop-color="#8A4E20"/>
                </linearGradient>
            </defs>
            <rect x="64" y="0" width="4" height="128" fill="#9B1F1D"/>
            <g transform="translate(36, 130) rotate(-32)" stroke="#235438" stroke-width="2.2" stroke-linecap="round">
                <line x1="0" y1="22" x2="0" y2="-16"/>
                <line x1="0" y1="10" x2="-9" y2="2"/>
                <line x1="0" y1="10" x2="9" y2="2"/>
                <line x1="0" y1="0" x2="-10" y2="-8"/>
                <line x1="0" y1="0" x2="10" y2="-8"/>
                <line x1="0" y1="-8" x2="-7" y2="-15"/>
                <line x1="0" y1="-8" x2="7" y2="-15"/>
            </g>
            <g transform="translate(76, 118) rotate(14)">
                <rect x="0" y="0" width="9" height="44" rx="4" fill="#7D4320"/>
                <rect x="2" y="2" width="2" height="38" rx="1" fill="#A66135" opacity="0.6"/>
                <rect x="10" y="3" width="9" height="42" rx="4" fill="#633316"/>
                <rect x="12" y="5" width="2" height="36" rx="1" fill="#96562E" opacity="0.5"/>
            </g>
            <g transform="translate(56, 116) rotate(-10)">
                <circle cx="0" cy="-12" r="16" fill="url(#touchieGingerGrad)"/>
                <circle cx="-5.5" cy="-14" r="2.2" fill="#FFFDF8"/>
                <circle cx="5.5" cy="-14" r="2.2" fill="#FFFDF8"/>
                <circle cx="-5.5" cy="-14" r="1" fill="#3D2B1F"/>
                <circle cx="5.5" cy="-14" r="1" fill="#3D2B1F"/>
                <path d="M-6 -7 Q0 -1 6 -7" fill="none" stroke="#FFFDF8" stroke-width="2" stroke-linecap="round"/>
                <rect x="-24" y="2" width="48" height="11" rx="5.5" fill="url(#touchieGingerGrad)"/>
                <rect x="-14" y="1" width="28" height="34" rx="10" fill="url(#touchieGingerGrad)"/>
                <rect x="-12" y="3" width="24" height="5" rx="2.5" fill="#B52B27"/>
                <circle cx="0" cy="14" r="2.4" fill="#FFFDF8"/>
                <circle cx="0" cy="22" r="2.4" fill="#D93832"/>
                <path d="M-19 3 Q-17 7 -19 11 M19 3 Q17 7 19 11" stroke="#FFFDF8" stroke-width="1.6" fill="none"/>
            </g>
            <g transform="translate(65, 200) rotate(-14)">
                <path d="M-24 -54 L26 -54 L26 24 C26 42, 16 54, -2 58 L-24 64 C-46 68, -56 50, -48 34 C-42 22, -24 20, -24 8 Z" fill="url(#touchieSockRed)"/>
                <path d="M26 8 C12 10, 8 24, 16 38 C23 32, 26 22, 26 8 Z" fill="#EFE6D9" opacity="0.95"/>
                <path d="M-40 28 C-52 34, -54 54, -38 62 C-31 50, -31 36, -40 28 Z" fill="#EFE6D9" opacity="0.95"/>
                <rect x="-29" y="-68" width="60" height="22" rx="10" fill="url(#touchieCuffCream)"/>
                <line x1="-22" y1="-49" x2="24" y2="-49" stroke="#D1C3B0" stroke-width="1.2" stroke-dasharray="3 3"/>
                <path d="M-17 -38 L-17 6" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" opacity="0.2"/>
            </g>
        </svg>

        <!-- Right Outer Margin Hanging Stocking (Candy Canes + Peppermint + Holly — Desktop >= 1220px) -->
        <svg class="touchie-outer-stocking right" viewBox="0 0 130 305" aria-hidden="true">
            <defs>
                <pattern id="touchieCandyStripe" width="10" height="10" patternUnits="userSpaceOnUse" patternTransform="rotate(42)">
                    <rect width="10" height="10" fill="#FFFDF9"/>
                    <rect width="5" height="10" fill="#C42C29"/>
                </pattern>
            </defs>
            <rect x="64" y="0" width="4" height="142" fill="#9B1F1D"/>
            <path d="M46 158 L35 124 C30 108, 12 112, 16 126" fill="none" stroke="url(#touchieCandyStripe)" stroke-width="9" stroke-linecap="round"/>
            <path d="M76 158 L87 122 C92 106, 110 110, 106 124" fill="none" stroke="url(#touchieCandyStripe)" stroke-width="9" stroke-linecap="round"/>
            <g transform="translate(61, 116)">
                <circle cx="0" cy="0" r="15" fill="#FFFDF9" stroke="#C42C29" stroke-width="2"/>
                <path d="M0 0 C5 -8, 13 -6, 13 0 M0 0 C8 5, 6 13, 0 13 M0 0 C-5 8, -13 6, -13 0 M0 0 C-8 -5, -6 -13, 0 -13" fill="none" stroke="#C42C29" stroke-width="3" stroke-linecap="round"/>
            </g>
            <g transform="translate(62, 146)">
                <path d="M0 0 C-10 -14, -22 -10, -18 2 C-12 4, -4 4, 0 0 Z" fill="#235438"/>
                <path d="M0 0 C10 -14, 22 -10, 18 2 C12 4, 4 4, 0 0 Z" fill="#1B432C"/>
                <circle cx="-4" cy="-2" r="3.4" fill="#D93832"/>
                <circle cx="4" cy="-2" r="3.4" fill="#D93832"/>
                <circle cx="0" cy="1.5" r="3.6" fill="#B5221E"/>
            </g>
            <g transform="translate(64, 214) rotate(12)">
                <path d="M-26 -54 L24 -54 L24 8 C24 20, 42 22, 48 34 C56 50, 46 68, 24 64 L2 58 C-16 54, -26 42, -26 24 Z" fill="url(#touchieSockRed)"/>
                <path d="M-26 8 C-12 10, -8 24, -16 38 C-23 32, -26 22, -26 8 Z" fill="#EFE6D9" opacity="0.95"/>
                <path d="M40 28 C52 34, 54 54, 38 62 C31 50, 31 36, 40 28 Z" fill="#EFE6D9" opacity="0.95"/>
                <rect x="-31" y="-68" width="60" height="22" rx="10" fill="url(#touchieCuffCream)"/>
                <line x1="-24" y1="-49" x2="22" y2="-49" stroke="#D1C3B0" stroke-width="1.2" stroke-dasharray="3 3"/>
                <path d="M17 -38 L17 6" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" opacity="0.2"/>
            </g>
        </svg>
        <?php endif; ?>

        <!-- Living Chromatic Candlelight Aura Stage -->
        <div id="hero-ambient-aura" class="touchie-ambient-aura absolute -top-24 right-1/4 w-[28rem] h-[28rem] rounded-full"></div>

        <div class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center relative z-10">
            
            <!-- Cột Trái: Text Typography Sang Trọng -->
            <div class="lg:col-span-7 text-center lg:text-left space-y-5 lux-reveal is-visible">
                <div class="inline-flex flex-wrap items-center justify-center lg:justify-start gap-2.5">
                    <?php if ( $is_xmas ) : ?>
                    <span class="touchie-xmas-edition-pill">✦ Holiday Edition 2026</span>
                    <?php endif; ?>
                    <button type="button" onclick="TouchieApp.toggleCandlelightMode()" class="candlelight-toggle-btn inline-flex items-center gap-1.5 px-3.5 py-1 bg-white hover:border-[#C85A17] rounded-full border border-[#F2ECE4] text-[11px] font-medium tracking-wider text-[#3D2B1F] transition-all shadow-sm">
                        <span class="touchie-flame-badge"><?php echo ( $is_xmas && $xmas_night ) ? '☀️' : '🕯️'; ?></span>
                        <span class="candlelight-label"><?php echo $is_xmas ? ( $xmas_night ? 'Bật Sáng Ban Ngày' : 'Đêm Nến Giáng Sinh' ) : 'Trải Nghiệm Thắp Nến Đêm'; ?></span>
                    </button>
                </div>

                <?php if ( $is_xmas ) : ?>
                <!-- Brush Script "Merry Christmas" + Golden Sparkles + Mini Bell -->
                <div class="flex justify-center lg:justify-start">
                    <div class="touchie-merry-script-row">
                        <svg class="touchie-sparkle-svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 1l2.4 8.6L23 12l-8.6 2.4L12 23l-2.4-8.6L1 12l8.6-2.4z"/></svg>
                        <span class="touchie-merry-script"><?php echo ( isset( $xmas_cfg['mode'] ) && 'newyear' === $xmas_cfg['mode'] ) ? 'Happy New Year' : 'Merry Christmas'; ?></span>
                        <svg class="touchie-sparkle-svg" style="width:13px;height:13px;margin-top:-12px;" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 1l2.4 8.6L23 12l-8.6 2.4L12 23l-2.4-8.6L1 12l8.6-2.4z"/></svg>
                        <svg class="touchie-mini-bell-inline" viewBox="0 0 40 40" aria-hidden="true">
                            <path d="M12 12 C12 4, 28 4, 28 12 L33 29 C34 32, 6 32, 7 29 Z" fill="url(#touchieBellMetal)"/>
                            <ellipse cx="20" cy="30" rx="13" ry="3.5" fill="#7C5315"/>
                            <circle cx="20" cy="32" r="3.2" fill="#E8BE5E"/>
                            <path d="M20 9 C13 2, 7 6, 10 12 C13 15, 18 12, 20 9 Z" fill="#B52B27"/>
                            <path d="M20 9 C27 2, 33 6, 30 12 C27 15, 22 12, 20 9 Z" fill="#B52B27"/>
                            <circle cx="20" cy="10" r="2.8" fill="#8A1C1A"/>
                        </svg>
                    </div>
                </div>

                <h1 class="text-4xl sm:text-5xl md:text-6xl font-luxury font-black text-[#3D2B1F] leading-[1.09] tracking-tight" style="font-family: 'Montserrat', sans-serif !important; font-weight: 900 !important;">
                    Thắp ấm đêm đông,<br><span class="xmas-accent-span font-extrabold text-[#C85A17]">trao trọn bình yên</span>.
                </h1>

                <p class="text-sm md:text-base text-[#6B5344] max-w-xl mx-auto lg:mx-0 font-light leading-relaxed">
                    100% sáp cọ và sáp đậu nành thực vật, hòa quyện hương cam chín, gỗ ấm và hổ phách dịu êm. Gói sẵn hộp quà cứng thắt ruy băng thủ công — gửi trao hơi ấm dịp Giáng Sinh 2026.
                </p>

                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2 pt-1">
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white border border-[#E8DFD5] shadow-xs text-xs font-normal text-[#3D2B1F]">
                        <span>🌿</span><span>100% Sáp Cọ &amp; Đậu Nành</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white border border-[#E8DFD5] shadow-xs text-xs font-normal text-[#3D2B1F]">
                        <span>🔥</span><span>~15 Giờ Thắp Sáng</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white border border-[#E8DFD5] shadow-xs text-xs font-normal text-[#3D2B1F]">
                        <span>🎁</span><span>Miễn Phí Thiệp Noel Viết Tay</span>
                    </span>
                </div>

                <div class="pt-3 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#giftsets" class="touchie-xmas-btn-primary inline-flex items-center justify-center bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs uppercase tracking-[0.2em] font-semibold px-8 py-4 transition-all duration-300 shadow-md hover:shadow-lg rounded-full">
                        Chọn Quà Giáng Sinh &rarr;
                    </a>
                    <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="touchie-xmas-btn-outline inline-flex items-center justify-center border border-[#1C1917]/40 hover:border-[#C85A17] bg-white/60 hover:bg-white text-[#1C1917] text-xs uppercase tracking-[0.2em] font-semibold px-8 py-4 transition-all duration-300 rounded-full">
                        Khám Phá 3 Mùi Hương
                    </a>
                </div>

                <div class="pt-1 flex flex-wrap items-center justify-center lg:justify-start gap-3 text-[11.5px] text-[#6B5344]">
                    <span>🚚 Freeship toàn quốc set 324k</span>
                    <span class="touchie-xmas-footnote-sep">•</span>
                    <span>📦 Đơn tỉnh trước <strong>20/12</strong> • Hỏa tốc HN đến <strong>24/12</strong></span>
                </div>
                <?php else : ?>
                <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-luxury font-black text-[#3D2B1F] leading-[1.08] tracking-tight" style="font-family: 'Montserrat', sans-serif !important; font-weight: 900 !important;">
                    Chạm vào bình yên <span class="font-extrabold text-[#C85A17]">sau một ngày dài</span>.
                </h1>

                <p class="text-sm md:text-base text-[#6B5344] max-w-xl mx-auto lg:mx-0 font-light leading-relaxed">
                    Được làm từ sáp cọ và sáp đậu nành thiên nhiên, Touchie là sự hòa quyện tinh tế giữa tinh dầu cao cấp và bao bì trẻ trung — vừa giúp trang trí vừa mang lại trải nghiệm thư giãn cho không gian sống của bạn.
                </p>

                <!-- 3 Thẻ cam kết nhanh (Pill Tags) chuẩn 100% ảnh tham khảo & Brief khách hàng -->
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2 pt-2">
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white border border-[#E8DFD5] shadow-xs text-xs font-normal text-[#3D2B1F] hover:border-[#C85A17] hover:bg-[#FAF7F2] transition-all duration-300">
                        <span>🌿</span>
                        <span>100% Sáp Cọ &amp; Đậu Nành</span>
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
                <?php endif; ?>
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
                                <img id="hero-showcase-img" src="<?php echo esc_url( touchie_img( 'warm-orange.png' ) ); ?>" alt="Touchie Signature Candle" width="900" height="900" fetchpriority="high" decoding="async" class="w-full h-full object-cover filter contrast-[1.02] transition-all duration-700 group-hover:scale-105">
                            </a>
                            
                            <span id="hero-showcase-badge" class="absolute top-3 left-3 bg-[#1C1917]/90 text-white text-[9px] tracking-widest uppercase px-3 py-1 font-medium rounded-full shadow-sm pointer-events-none">
                                <?php echo $is_xmas ? '★ Mùi Hương Noel' : 'Signature Scent'; ?>
                            </span>
                        </div>

                        <!-- Nhãn chú thích bên dưới ảnh (Bấm vào tên dẫn tới sản phẩm đang bán) -->
                        <div class="pt-4 flex items-center justify-between border-b border-[#F2ECE4] pb-3">
                            <div>
                                <p class="text-[10px] tracking-widest uppercase text-[#6B5344]">Hũ Thủy Tinh Hổ Phách 100gr</p>
                                <a id="hero-showcase-title-link" href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="hover:text-[#C85A17] transition-colors inline-flex items-center gap-1.5">
                                    <span id="hero-showcase-title" class="font-luxury text-2xl font-bold text-[#3D2B1F] hover:text-[#C85A17]">Warm Orange</span>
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
                            <span id="hero-showcase-notes" class="font-serif font-medium text-[#1C1917]">Cam Chín • Gỗ Ấm • Hổ Phách</span>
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
                <h2 class="text-2xl md:text-4xl font-luxury font-extrabold text-[#3D2B1F] tracking-tight" style="font-family: 'Montserrat', sans-serif !important; font-weight: 800 !important;">NẾN TOUCHIE MANG LẠI ĐIỀU GÌ?</h2>
                <p class="text-xs md:text-sm text-[#6B5344] font-light mt-2 leading-relaxed">
                    Mỗi hũ nến Touchie là sự kết tinh giữa nguồn sáp cọ tự nhiên và mùi hương được lựa chọn tỉ mỉ, sáng tạo theo mùa — mang trọn xúc cảm ấm áp.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Trụ Cột 1: 100% SÁP THỰC VẬT -->
                <div class="lux-reveal lux-stagger-1 lux-card-glow bg-[#FAF7F2]/60 p-7 sm:p-8 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <div class="w-12 h-12 rounded-full bg-[#F2ECE4] flex items-center justify-center text-[#C85A17] mb-5">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <h3 class="font-luxury text-xl sm:text-2xl text-[#3D2B1F] font-bold">100% SÁP THỰC VẬT</h3>
                        <p class="text-xs sm:text-[13px] text-[#6B5344] font-light mt-3 leading-relaxed">Sáp cọ & sáp đậu nành thuần khiết. Không pha paraffin, không muội than hay benzen độc hại khi thắp.</p>
                    </div>
                </div>

                <!-- Trụ Cột 2: 15 GIỜ THẮP SÁNG LIÊN TỤC -->
                <div class="lux-reveal lux-stagger-2 lux-card-glow bg-[#FAF7F2]/60 p-7 sm:p-8 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <div class="w-12 h-12 rounded-full bg-[#F2ECE4] flex items-center justify-center text-[#C85A17] mb-5">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="font-luxury text-xl sm:text-2xl text-[#3D2B1F] font-bold">15 GIỜ THẮP SÁNG LIÊN TỤC</h3>
                        <p class="text-xs sm:text-[13px] text-[#6B5344] font-light mt-3 leading-relaxed">Bấc cotton dệt sợi tự nhiên giúp ngọn lửa êm dịu, sáp tan chảy phẳng phiu không bao giờ bị lõm hố.</p>
                    </div>
                </div>

                <!-- Trụ Cột 3: HƯƠNG THƠM ĐƯỢC CHỌN LỰA TỈ MỈ -->
                <div class="lux-reveal lux-stagger-3 lux-card-glow bg-[#FAF7F2]/60 p-7 sm:p-8 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <div class="w-12 h-12 rounded-full bg-[#F2ECE4] flex items-center justify-center text-[#C85A17] mb-5">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="font-luxury text-xl sm:text-2xl text-[#3D2B1F] font-bold">HƯƠNG THƠM ĐƯỢC CHỌN LỰA TỈ MỈ</h3>
                        <p class="text-xs sm:text-[13px] text-[#6B5344] font-light mt-3 leading-relaxed">Mỗi mùi hương đều mang những đặc điểm riêng, phù hợp với những khách hàng “khó tính” và “có gu” nhất.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <?php if ( $is_xmas ) : ?>
    <!-- 4B. SECRET SANTA / CHỌN QUÀ NOEL THEO NGÂN SÁCH -->
    <section id="xmas-budget" class="touchie-budget-section">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-3">
                <div>
                    <span class="text-[10.5px] font-bold uppercase tracking-[0.18em] text-[#C85A17] block mb-1">✦ Gợi Ý Chọn Quà Nhanh • Secret Santa</span>
                    <h2 class="text-2xl md:text-4xl font-luxury font-extrabold text-[#3D2B1F] tracking-tight">Chọn Quà Noel Theo Ngân Sách</h2>
                </div>
                <span class="text-xs text-[#6B5344]">Bấm chọn để nhảy nhanh tới gói phù hợp &darr;</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="#products" class="touchie-budget-card">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#C85A17] block">Secret Santa • Bạn Bè</span>
                        <p class="font-luxury text-xl font-black text-[#3D2B1F] mt-0.5">Dưới 150.000₫</p>
                        <p class="text-xs text-[#6B5344] mt-0.5">Hũ đơn 100gr (120k) • Phụ kiện 3 món (129k)</p>
                    </div>
                    <span class="touchie-budget-arrow">&rarr;</span>
                </a>
                <a href="<?php echo esc_url( home_url( '/san-pham/combo-2-hu-tu-chon/' ) ); ?>" class="touchie-budget-card">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#C85A17] block">Đôi Bạn Thân • Người Thương</span>
                        <p class="font-luxury text-xl font-black text-[#3D2B1F] mt-0.5">Khoảng 220.000₫</p>
                        <p class="text-xs text-[#6B5344] mt-0.5">Combo 2 hũ tự chọn — <strong>216.000₫</strong> (-24k)</p>
                    </div>
                    <span class="touchie-budget-arrow">&rarr;</span>
                </a>
                <a href="#giftsets" class="touchie-budget-card is-featured">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#C85A17] block">★ Bán Chạy Nhất • Sếp / Đối Tác</span>
                        <p class="font-luxury text-xl font-black text-[#3D2B1F] mt-0.5">324.000₫ (Freeship)</p>
                        <p class="text-xs text-[#6B5344] mt-0.5">Hộp quà Trio 3 mùi + Diêm dài + Thiệp Noel</p>
                    </div>
                    <span class="touchie-budget-arrow">&rarr;</span>
                </a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- 5. DANH MỤC SẢN PHẨM CHỦ LỰC (THE SIGNATURE COLLECTION) -->
    <section id="products" class="py-20 max-w-7xl mx-auto px-6 scroll-mt-20">
        <div id="collections"></div>
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 border-b border-[#F2ECE4] pb-6 lux-reveal">
            <div>
                <h2 class="text-3xl md:text-5xl font-luxury font-extrabold text-[#3D2B1F] tracking-tight" style="font-family: 'Montserrat', sans-serif !important; font-weight: 800 !important;">BỘ SƯU TẬP MINI 100GR</h2>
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
                            <?php echo esc_html( ( $is_xmas && isset( $xmas_badges[ $key ] ) ) ? $xmas_badges[ $key ] : $prod['badge'] ); ?>
                        </span>

                        <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="w-full h-full block" title="<?php echo esc_attr( $prod['name'] ); ?>">
                            <img src="<?php echo esc_url( $prod['image'] ); ?>" alt="<?php echo esc_attr( $prod['name'] ); ?>" width="900" height="900" loading="lazy" decoding="async" class="w-full h-full object-cover transition-all duration-700 group-hover:scale-105">
                        </a>

                        <!-- Quick View Button Overlay -->
                        <button onclick="TouchieApp.openQuickView('<?php echo esc_attr( $key ); ?>')" class="absolute bottom-3 left-3 right-3 bg-white/95 backdrop-blur-sm text-[#1C1917] text-[11px] uppercase tracking-wider font-medium py-2.5 opacity-0 group-hover:opacity-100 transition-opacity duration-300 border border-[#F2ECE4] hover:bg-[#1C1917] hover:text-white rounded-full shadow-sm">
                            Xem Nhanh Mùi Hương
                        </button>
                    </div>

                    <!-- Product Details -->
                    <div class="mt-5 text-center flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] uppercase tracking-[0.25em] text-[#C85A17] font-medium"><?php echo esc_html( ( $is_xmas && isset( $xmas_moods[ $key ] ) ) ? $xmas_moods[ $key ] : $prod['category'] ); ?></span>
                            <h3 class="font-luxury text-2xl text-[#3D2B1F] mt-1 font-bold">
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
            <div class="text-center max-w-3xl mx-auto mb-16 lux-reveal">
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-luxury font-extrabold text-[#3D2B1F] tracking-tight whitespace-nowrap" style="font-family: 'Montserrat', sans-serif !important; font-weight: 800 !important; font-size: clamp(1rem, 4.8vw, 2.75rem) !important; letter-spacing: -0.025em !important; white-space: nowrap !important;">THÁP 3 TẦNG HƯƠNG CHI TIẾT</h2>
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
                                <h3 class="font-luxury text-2xl text-[#3D2B1F] font-bold">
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

    <!-- 8. SET QUÀ TẶNG CAO CẤP (THE TRIO GIFTSET SOLUTION) -->
    <section id="giftsets" class="py-20 bg-white border-b border-[#F2ECE4]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Cột Trái: Trực quan Hộp Quà The Signature Trio (Bo tròn [28px]) -->
                <div class="lg:col-span-6 bg-[#FAF7F2] p-8 sm:p-12 border border-[#F2ECE4] shadow-lg text-center relative group lux-reveal rounded-[28px]">
                    <div class="absolute top-4 left-4 bg-[#C85A17] text-white text-[9px] uppercase tracking-widest px-3.5 py-1.5 font-medium rounded-full shadow-sm">
                        <?php echo $is_xmas ? 'Quà Noel Đẹp Nhất 2026' : 'Best Gift Idea'; ?>
                    </div>

                    <!-- Mockup Hộp Quà Sang Trọng (Bo tròn 2xl) -->
                    <div class="py-8 flex flex-col items-center">
                        <div class="relative w-full max-w-sm bg-white p-6 shadow-xl border border-[#F2ECE4] lux-card-glow rounded-2xl">
                            <!-- Nắp hộp có ruy băng + Tem sáp vàng đồng mùa Giáng Sinh -->
                            <div class="touchie-gift-ribbon w-full h-2 bg-[#C85A17] mb-4 rounded-full">
                                <?php if ( $is_xmas ) : ?>
                                <svg class="touchie-wax-seal" viewBox="0 0 64 64" aria-label="Tem sáp vàng đồng Touchie">
                                    <defs>
                                        <radialGradient id="touchieWaxGold" cx="35%" cy="30%" r="70%">
                                            <stop offset="0%" stop-color="#F6E3B8"/>
                                            <stop offset="45%" stop-color="#C8A262"/>
                                            <stop offset="100%" stop-color="#7E5E2D"/>
                                        </radialGradient>
                                    </defs>
                                    <path d="M32 3 C37 2,42 6,47 7 C52 9,55 14,58 19 C60 24,61 30,60 35 C59 41,56 46,52 50 C48 54,43 58,37 60 C31 61,25 60,20 57 C14 54,10 50,7 45 C4 39,3 33,4 27 C5 21,8 16,12 11 C16 7,22 4,27 3 Z" fill="url(#touchieWaxGold)"/>
                                    <circle cx="32" cy="32" r="21" fill="none" stroke="#F8EACA" stroke-width="1.4" opacity="0.8"/>
                                    <text x="32" y="39" text-anchor="middle" font-family="Cormorant Garamond, Georgia, serif" font-style="italic" font-weight="700" font-size="25" fill="#4B3412">T</text>
                                </svg>
                                <?php endif; ?>
                            </div>
                            
                            <div class="grid grid-cols-3 gap-2 py-4 border-y border-[#F2ECE4]/60">
                                <a href="<?php echo esc_url( home_url( '/san-pham/warm-orange/' ) ); ?>" class="text-center group/item block">
                                    <div class="w-16 h-16 mx-auto rounded-xl overflow-hidden border border-[#F2ECE4] group-hover/item:border-[#C85A17] shadow-sm mb-1.5 transition-colors">
                                        <img src="<?php echo esc_url( touchie_img( 'warm-orange.png' ) ); ?>" alt="Warm Orange" width="64" height="64" loading="lazy" decoding="async" class="w-full h-full object-cover">
                                    </div>
                                    <p class="text-[9px] font-medium text-[#1C1917] group-hover/item:text-[#C85A17]">Warm Orange</p>
                                </a>
                                <a href="<?php echo esc_url( home_url( '/san-pham/creamy-butter/' ) ); ?>" class="text-center border-x border-[#F2ECE4]/60 px-1 group/item block">
                                    <div class="w-16 h-16 mx-auto rounded-xl overflow-hidden border border-[#F2ECE4] group-hover/item:border-[#C85A17] shadow-sm mb-1.5 transition-colors">
                                        <img src="<?php echo esc_url( touchie_img( 'creamy-butter.png' ) ); ?>" alt="Creamy Butter" width="64" height="64" loading="lazy" decoding="async" class="w-full h-full object-cover">
                                    </div>
                                    <p class="text-[9px] font-medium text-[#1C1917] group-hover/item:text-[#C85A17]">Creamy Butter</p>
                                </a>
                                <a href="<?php echo esc_url( home_url( '/san-pham/orchid-veil/' ) ); ?>" class="text-center group/item block">
                                    <div class="w-16 h-16 mx-auto rounded-xl overflow-hidden border border-[#F2ECE4] group-hover/item:border-[#C85A17] shadow-sm mb-1.5 transition-colors">
                                        <img src="<?php echo esc_url( touchie_img( 'orchid-veil.png' ) ); ?>" alt="Orchid Veil" width="64" height="64" loading="lazy" decoding="async" class="w-full h-full object-cover">
                                    </div>
                                    <p class="text-[9px] font-medium text-[#1C1917] group-hover/item:text-[#C85A17]">Orchid Veil</p>
                                </a>
                            </div>

                            <div class="mt-4 flex items-center justify-between text-[10px] text-[#6B5344]">
                                <span>+ Que diêm dài vintage</span>
                                <span><?php echo $is_xmas ? '+ Thiệp Noel &amp; Ruy băng' : '+ Thiệp thảo mộc'; ?></span>
                            </div>
                        </div>

                        <h3 class="font-luxury text-3xl text-[#3D2B1F] mt-6 font-bold">
                            <a href="<?php echo esc_url( home_url( '/san-pham/giftset-trio/' ) ); ?>" class="hover:text-[#C85A17] transition-colors">
                                Set quà Combo 3 mùi hương
                            </a>
                        </h3>
                        <p class="text-xs text-[#6B5344] mt-1 font-light max-w-md">
                            Hộp cứng nắp gập cao cấp, thắt ruy băng thủ công, trao gửi trọn vẹn 3 sắc thái khứu giác tinh tế.
                        </p>
                    </div>
                </div>

                <!-- Cột Phải: Thông điệp Quà Tặng Doanh Nghiệp & Cá Nhân -->
                <div class="lg:col-span-6 space-y-6 lux-reveal lux-stagger-2">
                    <h2 class="text-3xl md:text-5xl font-luxury font-bold text-[#3D2B1F] leading-tight tracking-tight" style="font-family: 'Montserrat', sans-serif !important; font-weight: 700 !important;">
                        <?php echo $is_xmas ? 'Hộp quà Giáng Sinh tinh tế cho người thương &amp; đối tác.' : 'Giải pháp quà tặng tinh tế cho cá nhân &amp; doanh nghiệp.'; ?>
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

                    <?php if ( $is_xmas ) : ?>
                    <div class="touchie-b2b-callout text-xs">
                        <div>
                            <strong class="block text-[#3D2B1F] font-bold">🏢 Quà Tặng Doanh Nghiệp / Nhóm Bạn (từ 10 set)</strong>
                            <span class="text-[#6B5344]">Chiết khấu riêng cuối năm • In logo lên thiệp • Giao đúng lịch tiệc</span>
                        </div>
                        <a href="<?php echo esc_url( $zalo_url ); ?>" target="_blank" rel="noopener noreferrer" class="shrink-0 px-3.5 py-2 rounded-full border border-[#C85A17] text-[#C85A17] font-bold text-[11px] hover:bg-[#C85A17] hover:text-white transition-colors">
                            Báo Giá Zalo
                        </a>
                    </div>
                    <?php endif; ?>

                    <!-- Giá & Nút Chốt Combo (Nút bo tròn) -->
                    <div class="pt-6 border-t border-[#F2ECE4] flex flex-col sm:flex-row sm:items-center gap-6">
                        <div>
                            <p class="text-[11px] text-[#6B5344] uppercase tracking-wider">Giá ưu đãi trọn set quà</p>
                            <div class="flex items-baseline gap-2">
                                <span class="font-luxury text-4xl font-extrabold text-[#3D2B1F]">324.000₫</span>
                                <span class="text-xs text-[#6B5344] line-through">499.000₫</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button onclick="TouchieApp.addToCart('Set quà Combo 3 mùi hương', 324000, '<?php echo esc_url( touchie_img( 'warm-orange.png' ) ); ?>')" class="bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs uppercase tracking-[0.2em] px-7 py-4 font-medium transition-colors shadow-md rounded-full hover:shadow-lg">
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
                <h2 class="text-3xl md:text-5xl font-luxury font-extrabold text-[#3D2B1F] tracking-tight" style="font-family: 'Montserrat', sans-serif !important; font-weight: 800 !important;">Nghệ Thuật Chăm Sóc Nến</h2>
                <p class="text-xs md:text-sm text-[#6B5344] mt-2 font-light">
                    Để hũ nến luôn tỏa hương thơm thuần khiết và kéo dài tuổi thọ đốt đến giọt sáp cuối cùng.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
                
                <div class="lux-reveal lux-stagger-1 lux-card-glow bg-white p-6 sm:p-7 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <span class="font-luxury text-3xl text-[#C85A17]">01</span>
                        <h3 class="font-luxury text-lg text-[#3D2B1F] mt-2 font-bold">Cắt Ngắn Bấc Nến</h3>
                        <p class="text-xs text-[#6B5344] font-light mt-2 leading-relaxed">
                            Trước mỗi lần thắp, hãy cắt bấc nến còn khoảng 0.5cm để ngọn lửa cháy êm, không tỏa khói đen và giữ sáp sạch sẽ.
                        </p>
                    </div>
                </div>

                <div class="lux-reveal lux-stagger-2 lux-card-glow bg-white p-6 sm:p-7 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <span class="font-luxury text-3xl text-[#C85A17]">02</span>
                        <h3 class="font-luxury text-lg text-[#3D2B1F] mt-2 font-bold">Đốt Đủ 1 - 2 Tiếng</h3>
                        <p class="text-xs text-[#6B5344] font-light mt-2 leading-relaxed">
                            Ở lần đốt đầu tiên, hãy giữ nến cháy tối thiểu 1 tiếng để lớp sáp bề mặt tan đều tới thành cốc, chống hiện tượng tạo hố (tunneling).
                        </p>
                    </div>
                </div>

                <div class="lux-reveal lux-stagger-3 lux-card-glow bg-white p-6 sm:p-7 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <span class="font-luxury text-3xl text-[#C85A17]">03</span>
                        <h3 class="font-luxury text-lg text-[#3D2B1F] mt-2 font-bold">Đậy Nắp Tắt Lửa</h3>
                        <p class="text-xs text-[#6B5344] font-light mt-2 leading-relaxed">
                            Tránh thổi trực tiếp làm bay tàn bấc vào sáp. Hãy dùng chuông dập hoặc đậy nắp hũ lại để ngọn lửa tự tắt nhẹ nhàng.
                        </p>
                    </div>
                </div>

                <div class="lux-reveal lux-stagger-4 lux-card-glow bg-white p-6 sm:p-7 border border-[#F2ECE4] flex flex-col justify-between h-full rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <span class="font-luxury text-3xl text-[#C85A17]">04</span>
                        <h3 class="font-luxury text-lg text-[#3D2B1F] mt-2 font-bold">Bảo Quản Hổ Phách</h3>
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
            <h2 class="touchie-quote-h2 font-luxury font-extrabold text-[#3D2B1F] mt-2 mb-6 tracking-tight text-center" style="font-family: 'Montserrat', sans-serif !important; font-weight: 800 !important; font-size: clamp(0.95rem, 1.85vw, 1.55rem) !important; letter-spacing: -0.02em !important; white-space: nowrap !important; line-height: 1.35 !important;">
                <span style="white-space: nowrap !important; display: inline-block !important;">"Mỗi ngọn lửa thắp lên là một lời chào bình yên"</span>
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

    <?php if ( $is_xmas ) : ?>
    <!-- 10B. COZY TWILIGHT SANTA SLEIGH & BILINGUAL QUOTE BANNER (ABOVE FOOTER) -->
    <section id="holiday-wish" class="touchie-santa-banner">
        <svg class="absolute inset-0 w-full h-full pointer-events-none opacity-80" viewBox="0 0 1440 420" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <g fill="#FFF4D4">
                <circle cx="88" cy="64" r="1.6" opacity="0.7"/>
                <circle cx="214" cy="120" r="1.2" opacity="0.5"/>
                <circle cx="380" cy="48" r="1.8" opacity="0.8"/>
                <circle cx="540" cy="86" r="1.1" opacity="0.5"/>
                <circle cx="670" cy="42" r="1.5" opacity="0.7"/>
                <circle cx="842" cy="70" r="1.4" opacity="0.6"/>
                <circle cx="998" cy="38" r="1.9" opacity="0.75"/>
                <circle cx="1170" cy="92" r="1.3" opacity="0.6"/>
                <circle cx="1310" cy="54" r="1.7" opacity="0.8"/>
                <circle cx="1380" cy="148" r="1.2" opacity="0.5"/>
                <circle cx="145" cy="245" r="1.3" opacity="0.5"/>
                <circle cx="765" cy="190" r="1.4" opacity="0.45"/>
            </g>
            <g fill="#F0B85A">
                <path d="M162 84 l2 7 7 2 -7 2 -2 7 -2-7 -7-2 7-2z" opacity="0.85"/>
                <path d="M624 114 l1.6 5.5 5.5 1.6 -5.5 1.6 -1.6 5.5 -1.6-5.5 -5.5-1.6 5.5-1.6z" opacity="0.75"/>
                <path d="M1260 112 l2.2 7.5 7.5 2.2 -7.5 2.2 -2.2 7.5 -2.2-7.5 -7.5-2.2 7.5-2.2z" opacity="0.8"/>
                <path d="M812 136 l1.4 4.8 4.8 1.4 -4.8 1.4 -1.4 4.8 -1.4-4.8 -4.8-1.4 4.8-1.4z" opacity="0.7"/>
            </g>
        </svg>

        <div class="max-w-7xl mx-auto px-6 pb-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
            <div class="lg:col-span-6 space-y-4">
                <span class="inline-flex items-center gap-2 text-[10.5px] font-bold tracking-[0.2em] uppercase text-[#E8D5B7]">✦ Touchie Vietnam Wishes You ✦</span>
                <div>
                    <div class="touchie-santa-script">
                        <span><?php echo ( isset( $xmas_cfg['mode'] ) && 'newyear' === $xmas_cfg['mode'] ) ? 'Happy New Year' : 'Merry Christmas'; ?></span>
                        <svg style="width:34px;height:34px;transform:rotate(14deg);" viewBox="0 0 40 40" aria-hidden="true">
                            <path d="M12 12 C12 4, 28 4, 28 12 L33 29 C34 32, 6 32, 7 29 Z" fill="url(#touchieBellMetal)"/>
                            <ellipse cx="20" cy="30" rx="13" ry="3.5" fill="#7C5315"/>
                            <circle cx="20" cy="32" r="3.2" fill="#E8BE5E"/>
                            <path d="M20 9 C13 2, 7 6, 10 12 C13 15, 18 12, 20 9 Z" fill="#C9332E"/>
                            <path d="M20 9 C27 2, 33 6, 30 12 C27 15, 22 12, 20 9 Z" fill="#C9332E"/>
                        </svg>
                    </div>
                </div>
                <p class="touchie-santa-quote-en">Christmas is the day that holds all time together.</p>
                <p class="touchie-santa-quote-vi">“Giáng Sinh là ngày gói trọn mọi khoảnh khắc bên nhau.”</p>
                <div class="flex flex-wrap justify-center lg:justify-start gap-2.5 pt-1">
                    <span class="touchie-santa-pill">🛷 Giao tỉnh kịp Noel: đặt trước <strong>20/12</strong></span>
                    <span class="touchie-santa-pill">⚡ Hỏa tốc Hà Nội đến <strong>24/12</strong></span>
                </div>
                <div class="pt-2">
                    <button type="button" onclick="TouchieApp.addToCart('Set quà Combo 3 mùi hương', 324000, '<?php echo esc_url( touchie_img( 'warm-orange.png' ) ); ?>')" class="touchie-santa-cta">
                        Gửi Quà Kịp Đêm Noel &rarr;
                    </button>
                </div>
            </div>

            <div class="lg:col-span-6">
                <svg class="touchie-sleigh-art" viewBox="0 0 520 270" role="img" aria-label="Ông già Noel Touchie chở túi quà Giáng Sinh">
                    <defs>
                        <radialGradient id="touchieLampGlow" cx="50%" cy="50%" r="50%">
                            <stop offset="0%" stop-color="#FFEBA8" stop-opacity="0.95"/>
                            <stop offset="42%" stop-color="#F29E38" stop-opacity="0.42"/>
                            <stop offset="100%" stop-color="#F29E38" stop-opacity="0"/>
                        </radialGradient>
                        <linearGradient id="touchieSleighRed" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#C93A32"/>
                            <stop offset="60%" stop-color="#8B1F1D"/>
                            <stop offset="100%" stop-color="#5B1211"/>
                        </linearGradient>
                        <linearGradient id="touchieSleighGold" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#FCE8B2"/>
                            <stop offset="50%" stop-color="#D7A449"/>
                            <stop offset="100%" stop-color="#8E631D"/>
                        </linearGradient>
                        <linearGradient id="touchieSackBrown" x1="15%" y1="0%" x2="85%" y2="100%">
                            <stop offset="0%" stop-color="#A86B43"/>
                            <stop offset="55%" stop-color="#7B4628"/>
                            <stop offset="100%" stop-color="#4F2B17"/>
                        </linearGradient>
                        <linearGradient id="touchieCloudGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#523C59" stop-opacity="0.72"/>
                            <stop offset="100%" stop-color="#271D2E" stop-opacity="0.95"/>
                        </linearGradient>
                        <linearGradient id="touchieSpeedGlow" x1="0%" y1="50%" x2="100%" y2="50%">
                            <stop offset="0%" stop-color="#FFE7A1" stop-opacity="0.95"/>
                            <stop offset="45%" stop-color="#F09436" stop-opacity="0.65"/>
                            <stop offset="100%" stop-color="#F09436" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path d="M24 226 C24 198, 56 184, 82 194 C98 170, 146 168, 168 190 C192 178, 228 194, 232 218 L24 226 Z" fill="url(#touchieCloudGrad)"/>
                    <path d="M312 222 C320 192, 358 176, 392 188 C416 158, 472 162, 492 194 C506 196, 514 210, 514 226 Z" fill="url(#touchieCloudGrad)"/>
                    <circle cx="118" cy="182" r="56" fill="url(#touchieLampGlow)"/>
                    <path d="M378 175 L488 158 L466 176 L496 186 L458 192 L474 206 L376 196 Z" fill="url(#touchieSpeedGlow)" opacity="0.88"/>
                    <line x1="395" y1="145" x2="464" y2="145" stroke="#F6D58E" stroke-width="2" stroke-linecap="round" opacity="0.45"/>
                    <line x1="408" y1="216" x2="482" y2="216" stroke="#F6D58E" stroke-width="2" stroke-linecap="round" opacity="0.4"/>
                    <circle cx="446" cy="162" r="2.5" fill="#FFF3C4" opacity="0.9"/>
                    <circle cx="472" cy="196" r="2" fill="#FFF3C4" opacity="0.75"/>
                    <g transform="translate(298, 108)">
                        <path d="M-54 68 C-62 20, -40 -28, 4 -34 C46 -38, 72 4, 68 58 C64 78, -46 82, -54 68 Z" fill="url(#touchieSackBrown)"/>
                        <path d="M-12 -32 C-24 -52, 0 -64, 14 -56 C28 -62, 36 -44, 18 -30 Z" fill="#925835"/>
                        <path d="M-10 -31 Q6 -25 20 -31" stroke="#E5B754" stroke-width="5" stroke-linecap="round" fill="none"/>
                        <rect x="-26" y="4" width="26" height="22" rx="4" transform="rotate(-12 -13 15)" fill="#5C311B" stroke="#E8D5B7" stroke-width="1.2" stroke-dasharray="3 2.5" opacity="0.85"/>
                        <circle cx="28" cy="16" r="11" fill="#E8D5B7" opacity="0.9"/>
                        <text x="28" y="21" text-anchor="middle" font-family="Cormorant Garamond, serif" font-style="italic" font-weight="700" font-size="14" fill="#5B2618">T</text>
                    </g>
                    <g transform="translate(256, 72) rotate(-14)">
                        <ellipse cx="0" cy="10" rx="14" ry="18" fill="#232D3F"/>
                        <ellipse cx="0" cy="13" rx="9" ry="13" fill="#FAF7F2"/>
                        <circle cx="-4" cy="4" r="2" fill="#141923"/>
                        <circle cx="4" cy="4" r="2" fill="#141923"/>
                        <polygon points="-3,8 3,8 0,13" fill="#F09B38"/>
                        <path d="M-10 14 Q0 18 10 14" stroke="#C93A32" stroke-width="4" stroke-linecap="round" fill="none"/>
                        <path d="M-11 -2 C-8 -15, 8 -15, 11 -2 Z" fill="#C93A32"/>
                        <circle cx="0" cy="-14" r="3.5" fill="#FFFDF8"/>
                    </g>
                    <g transform="translate(198, 114)">
                        <path d="M-24 62 C-28 24, -10 4, 16 4 C40 4, 52 28, 48 64 Z" fill="url(#touchieSleighRed)"/>
                        <circle cx="2" cy="-10" r="21" fill="#F7C9A8"/>
                        <circle cx="-11" cy="-9" r="5" fill="#E67968"/>
                        <path d="M-4 -16 Q0 -20 4 -16" fill="none" stroke="#4D2F20" stroke-width="2.2" stroke-linecap="round"/>
                        <path d="M-18 -2 C-24 22, -4 40, 18 32 C34 26, 30 4, 16 -2 C8 4, -8 4, -18 -2 Z" fill="#FAF7F2"/>
                        <path d="M-20 -4 C-12 -10, -2 -4, 4 -6 C0 4, -12 5, -20 -4 Z" fill="#FFFFFF"/>
                        <path d="M-18 -24 C-14 -48, 22 -54, 40 -34 C32 -24, 18 -22, 16 -22 Z" fill="url(#touchieSleighRed)"/>
                        <rect x="-21" y="-29" width="44" height="10" rx="5" fill="#FAF7F2" transform="rotate(-6)"/>
                        <circle cx="41" cy="-31" r="6.5" fill="#FAF7F2"/>
                        <path d="M8 24 C-10 30, -28 32, -38 28" stroke="#A62522" stroke-width="15" stroke-linecap="round" fill="none"/>
                        <circle cx="-40" cy="27" r="7.5" fill="#FAF7F2"/>
                        <circle cx="-46" cy="27" r="6.5" fill="#5E2A1E"/>
                    </g>
                    <g>
                        <path d="M84 198 C66 202, 66 228, 92 228 L374 228 C396 228, 404 214, 396 206" fill="none" stroke="url(#touchieSleighGold)" stroke-width="7.5" stroke-linecap="round"/>
                        <circle cx="88" cy="201" r="5" fill="#FCE8B2"/>
                        <line x1="160" y1="205" x2="152" y2="226" stroke="url(#touchieSleighGold)" stroke-width="5.5"/>
                        <line x1="252" y1="208" x2="252" y2="226" stroke="url(#touchieSleighGold)" stroke-width="5.5"/>
                        <line x1="340" y1="204" x2="348" y2="226" stroke="url(#touchieSleighGold)" stroke-width="5.5"/>
                        <path d="M364 166 L386 160 L386 202 L362 198 Z" fill="url(#touchieSleighGold)"/>
                        <ellipse cx="386" cy="181" rx="5" ry="18" fill="#FFE699"/>
                        <path d="M126 144 C112 144, 108 164, 124 176 C134 184, 138 212, 168 212 L348 212 C372 212, 382 184, 376 146 L354 146 C348 164, 326 168, 290 166 L192 166 C166 166, 152 144, 126 144 Z" fill="url(#touchieSleighRed)" stroke="url(#touchieSleighGold)" stroke-width="6.5" stroke-linejoin="round"/>
                        <path d="M168 194 C205 180, 240 202, 286 190 C316 182, 336 196, 352 186" fill="none" stroke="#F2D082" stroke-width="2.2" stroke-linecap="round" opacity="0.8"/>
                        <circle cx="128" cy="158" r="8" fill="#FFEBA8" stroke="#C9963D" stroke-width="2.5"/>
                    </g>
                    <ellipse cx="228" cy="236" rx="135" ry="12" fill="#46334E" opacity="0.5"/>
                    <ellipse cx="366" cy="232" rx="90" ry="10" fill="#E89E4A" opacity="0.16"/>
                </svg>
            </div>
        </div>

        <svg class="touchie-santa-clouds" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 60 L0 36 Q120 12 260 32 T560 28 T880 34 T1180 22 T1440 36 L1440 60 Z" fill="var(--xmas-footer-bg, #0C0F14)"/>
        </svg>
    </section>
    <?php endif; ?>

</main>

<?php
get_footer();
