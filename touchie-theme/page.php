<?php
/**
 * Touchie Vietnam Boutique Page Template
 * Includes specialized interactive templates for Sitemap pages:
 * - /quay-chon-huong/ (Interactive Mood Matcher)
 * - /tra-cuu-don-hang/ (Real-time Order Tracking)
 * - /hoan-tat-don-hang/ (Order Received & Express VietQR)
 * - /qua-tang-doanh-nghiep/ (B2B Corporate Gifting + Quote Form)
 * - /lien-he/ (Contact Us + Live Inquiry Form)
 *
 * @package Touchie_Theme
 * @version 1.3.0
 */

get_header();

$products = touchie_get_default_products();
?>

<main id="primary" class="site-main py-12 md:py-16 bg-[#FAF7F2]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
        
        <?php
        while ( have_posts() ) :
            the_post();
            $page_slug = get_post_field( 'post_name', get_the_ID() );
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-white border border-[#F2ECE4] p-6 sm:p-12 shadow-sm rounded-3xl' ); ?>>
                <header class="entry-header mb-8 pb-6 border-b border-[#F2ECE4] text-center">
                    <span class="text-xs tracking-wide text-[#C85A17] font-semibold">🕯️ Ngôi nhà nhỏ Touchie Vietnam</span>
                    <h1 class="entry-title font-luxury text-3xl sm:text-5xl text-[#1C1917] mt-2">
                        <?php the_title(); ?>
                    </h1>
                </header>

                <!-- 1. TRANG QUẦY CHỌN HƯƠNG TƯƠNG TÁC (/quay-chon-huong/) -->
                <?php if ( $page_slug === 'quay-chon-huong' ) : ?>
                    <div class="space-y-10">
                        <p class="text-center text-sm text-[#6B5344] font-normal max-w-2xl mx-auto leading-relaxed">
                            Mỗi hũ nến nhỏ của tụi mình được tạo nên để ôm ấp cảm xúc của bạn. Chạm nhẹ vào điều bạn đang mong mỏi lúc này để Touchie chọn giúp bạn mùi hương hợp gu nhất tối nay nhé:
                        </p>

                        <!-- 3 Lựa chọn tâm trạng 1 chạm -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
                            <div onclick="TouchieApp.selectMood('warm-orange')" id="mood-card-1" class="mood-card cursor-pointer bg-[#FAF7F2] p-6 border-2 border-[#F2ECE4] hover:border-[#C85A17] transition-all shadow-sm flex flex-col justify-between h-full rounded-2xl">
                                <div>
                                    <div class="text-3xl mb-3">🍊</div>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Hôm nay hơi đuối sức...</h3>
                                    <p class="text-xs text-[#6B5344] mt-1.5 font-normal leading-relaxed">Cần chút năng lượng cam ấm áp, tươi vui để xua tan hết mệt mỏi sau một ngày dài chăm chỉ!</p>
                                </div>
                                <div class="mt-5 pt-3 border-t border-[#F2ECE4] flex items-center justify-between text-xs">
                                    <span class="text-[#C85A17] font-semibold">Gợi ý bé: Warm Orange</span>
                                    <span class="text-[#1C1917]">&rarr;</span>
                                </div>
                            </div>

                            <div onclick="TouchieApp.selectMood('creamy-butter')" id="mood-card-2" class="mood-card cursor-pointer bg-[#FAF7F2] p-6 border-2 border-[#F2ECE4] hover:border-[#D9822B] transition-all shadow-sm flex flex-col justify-between h-full rounded-2xl">
                                <div>
                                    <div class="text-3xl mb-3">🧁</div>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Muốn được vỗ về ngọt ngào...</h3>
                                    <p class="text-xs text-[#6B5344] mt-1.5 font-normal leading-relaxed">Thèm cảm giác cuộn tròn trong chăn ấm, hít hà hương bánh bơ vani thơm lừng và ngủ thật sâu.</p>
                                </div>
                                <div class="mt-5 pt-3 border-t border-[#F2ECE4] flex items-center justify-between text-xs">
                                    <span class="text-[#D9822B] font-semibold">Gợi ý bé: Creamy Butter</span>
                                    <span class="text-[#1C1917]">&rarr;</span>
                                </div>
                            </div>

                            <div onclick="TouchieApp.selectMood('orchid-veil')" id="mood-card-3" class="mood-card cursor-pointer bg-[#FAF7F2] p-6 border-2 border-[#F2ECE4] hover:border-[#8E7C93] transition-all shadow-sm flex flex-col justify-between h-full rounded-2xl">
                                <div>
                                    <div class="text-3xl mb-3">🪻</div>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Chỉ muốn một góc thật yên tĩnh...</h3>
                                    <p class="text-xs text-[#6B5344] mt-1.5 font-normal leading-relaxed">Cần bầu không khí trong trẻo mùi hoa lan và gỗ đàn hương để thở phào nhẹ nhõm, đọc sách hay tập trung.</p>
                                </div>
                                <div class="mt-5 pt-3 border-t border-[#F2ECE4] flex items-center justify-between text-xs">
                                    <span class="text-[#8E7C93] font-semibold">Gợi ý bé: Orchid Veil</span>
                                    <span class="text-[#1C1917]">&rarr;</span>
                                </div>
                            </div>
                        </div>

                        <!-- Khối hiển thị kết quả tư vấn -->
                        <div id="mood-result-box" class="bg-[#FAF7F2] p-6 sm:p-8 border-2 border-[#C85A17] shadow-md max-w-2xl mx-auto text-left rounded-2xl">
                            <div class="flex items-center gap-5">
                                <div class="text-4xl sm:text-5xl" id="mood-res-icon">🍊</div>
                                <div class="flex-1">
                                    <p class="text-xs text-[#C85A17] font-semibold">💌 Hũ nến Touchie chọn riêng cho bạn tối nay:</p>
                                    <h4 class="font-luxury text-2xl text-[#1C1917] font-medium mt-0.5" id="mood-res-title">Nến Thơm Warm Orange (100gr)</h4>
                                    <p class="text-xs text-[#6B5344] mt-1 leading-relaxed" id="mood-res-desc">Thơm mùi cam chín mọng vừa bóc vỏ, quyện chút gỗ thông và hổ phách ấm sực giúp vỗ về cảm xúc.</p>
                                </div>
                            </div>
                            <div class="mt-6 pt-5 border-t border-[#F2ECE4] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div>
                                    <span class="font-luxury text-3xl font-bold text-[#1C1917]" id="mood-res-price">120.000₫</span>
                                    <span class="text-xs text-[#6B5344] ml-2">Hũ thủy tinh hổ phách • Thắp ấm 15 giờ</span>
                                </div>
                                <button id="mood-res-btn" type="button" onclick="TouchieApp.addSelectedMoodToCart()" class="bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs tracking-wide px-8 py-3.5 transition-colors font-semibold rounded-full">
                                    🛒 Bỏ vào giỏ nhỏ ngay
                                </button>
                            </div>
                        </div>

                        <!-- Bảng so sánh nhanh 3 mùi hương -->
                        <div class="pt-6 border-t border-[#F2ECE4]">
                            <h2 class="font-luxury text-2xl text-[#1C1917] text-center mb-6">🌸 Ngắm Nhanh 3 Tầng Hương Của Tụi Mình</h2>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <?php foreach ( $products as $key => $prod ) : ?>
                                    <div class="border border-[#F2ECE4] p-5 bg-[#FAF7F2]/50 flex flex-col justify-between rounded-2xl">
                                        <div class="space-y-2 text-xs">
                                            <span class="text-[11px] tracking-wide text-[#C85A17] font-semibold"><?php echo esc_html( $prod['category'] ); ?></span>
                                            <h3 class="font-luxury text-2xl text-[#1C1917] font-medium">
                                                <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="hover:text-[#C85A17]"><?php echo esc_html( $prod['short_name'] ); ?></a>
                                            </h3>
                                            <p class="text-[#6B5344] font-normal"><b>✨ Chào đón:</b> <?php echo esc_html( $prod['top_note'] ); ?></p>
                                            <p class="text-[#6B5344] font-normal"><b>💛 Ôm ấp:</b> <?php echo esc_html( $prod['heart_note'] ); ?></p>
                                            <p class="text-[#6B5344] font-normal"><b>🌙 Vương vấn:</b> <?php echo esc_html( $prod['base_note'] ); ?></p>
                                        </div>
                                        <div class="mt-4 pt-3 border-t border-[#F2ECE4] flex items-center justify-between">
                                            <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="text-xs font-semibold text-[#6B5344] hover:text-[#1C1917]">Xem kỹ &rarr;</a>
                                            <button type="button" onclick="TouchieApp.addToCart('<?php echo esc_js( $prod['name'] ); ?>', <?php echo esc_js( $prod['price'] ); ?>, '<?php echo esc_url( $prod['image'] ); ?>')" class="bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs font-semibold px-4 py-2 transition-colors rounded-full">
                                                + Bỏ vào giỏ
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                <!-- 2. TRANG TRA CỨU ĐƠN HÀNG (/tra-cuu-don-hang/) -->
                <?php elseif ( $page_slug === 'tra-cuu-don-hang' ) : ?>
                    <div class="max-w-2xl mx-auto space-y-8">
                        <p class="text-center text-sm text-[#6B5344] font-normal leading-relaxed">
                            Bạn nhập <b>Mã đơn nhỏ</b> (ví dụ: <code class="bg-[#FAF7F2] px-1.5 py-0.5 border border-[#F2ECE4] text-[#C85A17] rounded">TC2026</code>) hoặc <b>Số điện thoại nhận nến</b> của bạn để xem các bé nến đang đi tới đâu rồi nhé:
                        </p>

                        <form onsubmit="event.preventDefault(); TouchieApp.trackOrder();" class="bg-[#FAF7F2] p-6 sm:p-8 border border-[#F2ECE4] space-y-4 rounded-2xl">
                            <label for="tracking-query-input" class="block text-xs font-semibold text-[#1C1917]">
                                📦 Mã đơn hàng hoặc Số điện thoại của bạn *
                            </label>
                            <div class="flex flex-col sm:flex-row gap-3">
                                <input id="tracking-query-input" type="text" required placeholder="Nhập mã đơn (VD: TC2026) hoặc SĐT (VD: 0385315581)..." class="flex-1 border border-[#F2ECE4] bg-white p-3.5 text-xs text-[#1C1917] rounded-xl focus:outline-none focus:border-[#C85A17]">
                                <button type="submit" id="tracking-submit-btn" class="bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs tracking-wide font-semibold px-8 py-3.5 transition-colors rounded-full">
                                    🔍 Xem Đơn Ngay
                                </button>
                            </div>
                            <p class="text-[11px] text-[#6B5344] font-normal">
                                💛 Mẹo nhỏ: Bạn có thể bấm thử mã <button type="button" onclick="document.getElementById('tracking-query-input').value='TC2026'; TouchieApp.trackOrder();" class="underline text-[#C85A17] font-semibold">TC2026</button> để xem minh họa hành trình đơn nến nhé!
                            </p>
                        </form>

                        <!-- Khung kết quả tra cứu -->
                        <div id="tracking-result-box" class="hidden bg-white border-2 border-[#C85A17] p-6 sm:p-8 space-y-4 rounded-2xl">
                            <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-[#F2ECE4]">
                                <div>
                                    <span class="text-xs text-[#6B5344]">Mã đơn nhỏ của bạn</span>
                                    <h3 id="track-res-id" class="font-luxury text-2xl font-bold text-[#1C1917]">TC2026</h3>
                                </div>
                                <span id="track-res-status" class="bg-[#C85A17]/10 text-[#C85A17] text-xs font-semibold px-3.5 py-1.5 rounded-full">
                                    Đang trên đường tới bạn
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs text-[#3D2B1F]">
                                <div>
                                    <p class="text-[#6B5344]">Người thương nhận nến:</p>
                                    <p id="track-res-name" class="font-semibold text-[#1C1917] mt-0.5">—</p>
                                </div>
                                <div>
                                    <p class="text-[#6B5344]">Ngày đặt:</p>
                                    <p id="track-res-date" class="font-semibold text-[#1C1917] mt-0.5">—</p>
                                </div>
                                <div class="sm:col-span-2">
                                    <p class="text-[#6B5344]">Các món trong hộp:</p>
                                    <p id="track-res-items" class="font-medium text-[#1C1917] mt-0.5">—</p>
                                </div>
                                <div>
                                    <p class="text-[#6B5344]">Cách thanh toán:</p>
                                    <p id="track-res-method" class="font-medium text-[#1C1917] mt-0.5">—</p>
                                </div>
                                <div>
                                    <p class="text-[#6B5344]">Tổng cộng:</p>
                                    <p id="track-res-total" class="font-luxury text-xl font-bold text-[#C85A17] mt-0.5">—</p>
                                </div>
                            </div>
                        </div>

                        <div id="tracking-error-box" class="hidden bg-[#FAF7F2] border border-red-300 p-5 text-xs text-red-800 text-center rounded-2xl"></div>

                        <div class="pt-6 border-t border-[#F2ECE4] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#6B5344]">
                            <span>Bạn cần đổi địa chỉ nhận hoặc muốn ship hỏa tốc 2H tại Hà Nội?</span>
                            <a href="https://zalo.me/0385315581" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-[#FAF7F2] hover:bg-[#1C1917] text-[#1C1917] hover:text-white border border-[#F2ECE4] px-5 py-2.5 font-semibold transition-colors rounded-full">
                                💬 Nhắn Zalo Cho Tụi Mình: 0385 315 581 &rarr;
                            </a>
                        </div>
                    </div>

                <!-- 3. TRANG HOÀN TẤT ĐƠN HÀNG & MÃ VIETQR (/hoan-tat-don-hang/) -->
                <?php elseif ( $page_slug === 'hoan-tat-don-hang' ) : ?>
                    <?php
                    $ord_id  = isset( $_GET['order_id'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_GET['order_id'] ) ) ) : 'TC2026';
                    $amount  = isset( $_GET['amount'] ) ? intval( $_GET['amount'] ) : 324000;
                    $method  = isset( $_GET['method'] ) ? sanitize_text_field( wp_unslash( $_GET['method'] ) ) : 'vietqr';

                    $saved_orders = get_option( 'touchie_express_orders', array() );
                    if ( is_array( $saved_orders ) && isset( $saved_orders[ $ord_id ] ) ) {
                        $saved_order = $saved_orders[ $ord_id ];
                        if ( ! empty( $saved_order['total'] ) ) {
                            $amount = intval( $saved_order['total'] );
                        }
                        if ( ! empty( $saved_order['method'] ) ) {
                            $method = ( strpos( strtolower( $saved_order['method'] ), 'cod' ) !== false ) ? 'cod' : 'vietqr';
                        }
                    }

                    $amount  = max( 10000, min( 50000000, $amount ) );
                    $qr_memo = rawurlencode( 'TOUCHIE ' . $ord_id );
                    $qr_src  = "https://img.vietqr.io/image/ACB-27258741-compact.png?amount={$amount}&addInfo={$qr_memo}&accountName=DOAN%20NGOC%20MINH%20CHAU";
                    ?>
                    <div class="max-w-xl mx-auto text-center space-y-6">
                        <div class="w-14 h-14 rounded-full bg-[#C85A17]/10 text-[#C85A17] flex items-center justify-center mx-auto text-2xl font-bold">
                            💌
                        </div>
                        <div>
                            <span class="text-xs tracking-wide text-[#C85A17] font-semibold">✦ ĐẶT HÀNG THÀNH CÔNG ✦</span>
                            <h2 class="font-luxury text-3xl text-[#1C1917] mt-1">Cảm Ơn Quý Khách Đã Đặt Hàng Tại Touchie Vietnam</h2>
                            <p class="text-xs text-[#6B5344] mt-2">
                                Mã đơn hàng của quý khách: <b id="thankyou-order-id" class="text-[#1C1917] bg-[#FAF7F2] px-2.5 py-1 border border-[#F2ECE4] rounded-lg"><?php echo esc_html( $ord_id ); ?></b>
                            </p>
                        </div>

                        <?php if ( $method !== 'cod' ) : ?>
                            <div class="bg-[#FAF7F2] p-6 border border-[#F2ECE4] space-y-3 rounded-2xl">
                                <p class="text-xs text-[#3D2B1F] font-semibold">Bạn mở ứng dụng ngân hàng quét mã VietQR dưới đây nhé:</p>
                                <img id="thankyou-qr-img" src="<?php echo esc_url( $qr_src ); ?>" alt="Mã thanh toán VietQR" class="w-56 h-56 mx-auto bg-white p-2 border border-[#F2ECE4] shadow-sm object-contain rounded-xl">
                                <p class="font-luxury text-3xl font-bold text-[#C85A17]"><?php echo number_format( $amount, 0, ',', '.' ); ?>₫</p>
                                <p class="text-[11px] text-[#6B5344]">Nội dung chuyển khoản tự động: <b>TOUCHIE <?php echo esc_html( $ord_id ); ?></b></p>
                                <div class="pt-3 border-t border-[#F2ECE4] text-xs text-[#3D2B1F] space-y-1">
                                    <p>🏦 Ngân hàng: <b>ACB (Ngân hàng Á Châu)</b></p>
                                    <p>💳 Số tài khoản: <b class="text-[#C85A17] tracking-wider font-mono text-sm">27258741</b></p>
                                    <p>👤 Chủ tài khoản: <b>DOAN NGOC MINH CHAU</b></p>
                                </div>
                                <div class="bg-[#FFF8E5] p-3 rounded-xl border border-[#FFE082] text-[11px] text-[#5D4037] text-left">
                                    📸 <b>Mẹo nhỏ:</b> Bạn nhớ chụp lại biên lai chuyển khoản nhé. Ngay khi ngân hàng ACB xác nhận tiền về tài khoản, Touchie sẽ đóng gói nến gửi tới bạn ngay!
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="bg-white border border-[#F2ECE4] p-5 text-left text-xs text-[#3D2B1F] space-y-2 rounded-2xl">
                            <p>🚚 <b>Thời gian nến tới tay bạn:</b> Nội thành Hà Nội (2H - 24H) • Các tỉnh thành khác (2 - 3 ngày).</p>
                            <p>💛 <b>Lời hứa từ Touchie:</b> Tụi mình đổi mới 100% miễn phí nếu hũ nến chẳng may bị nứt vỡ khi đi đường.</p>
                            <p>💬 <b>Hotline / Zalo tụi mình trực 24/7:</b> <a href="tel:0385315581" class="text-[#C85A17] font-semibold">0385 315 581</a></p>
                        </div>

                        <div class="flex flex-col sm:flex-row justify-center gap-3 pt-2">
                            <a href="<?php echo esc_url( home_url( '/tra-cuu-don-hang/' ) ); ?>" class="border border-[#1C1917] text-[#1C1917] hover:bg-[#1C1917] hover:text-white text-xs tracking-wide px-6 py-3.5 transition-colors font-semibold rounded-full">
                                Tra Cứu Đơn Hàng
                            </a>
                            <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="bg-[#C85A17] hover:bg-[#AF4B0E] text-white text-xs tracking-wide px-6 py-3.5 transition-colors font-semibold rounded-full">
                                Tiếp Tục Mua Sắm &rarr;
                            </a>
                        </div>
                    </div>

                <!-- 4. TRANG VỀ CHÚNG TÔI — CÂU CHUYỆN THƯƠNG HIỆU 6 CHƯƠNG (/ve-touchie/ & /cau-chuyen-thuong-hieu/) -->
                <?php elseif ( in_array( $page_slug, array( 've-touchie', 'cau-chuyen-thuong-hieu', 've-chung-toi' ), true ) ) : ?>
                    <?php
                    $about_social = function_exists( 'touchie_get_social_links' ) ? touchie_get_social_links() : array();
                    $shopee_link  = ! empty( $about_social['shopee'] ) ? $about_social['shopee'] : 'https://shopee.vn/touchie.vn?categoryId=100636&entryPoint=ShopByPDP&itemId=52318657722&is_from_login=true';
                    $fb_link      = ! empty( $about_social['facebook'] ) ? $about_social['facebook'] : 'https://www.facebook.com/touchievietnam';
                    ?>
                    <div class="space-y-16 text-[#3D2B1F]">

                        <!-- CHƯƠNG 1: TUYÊN NGÔN THƯƠNG HIỆU & EDITORIAL HERO -->
                        <section class="relative bg-[#FAF7F2] border border-[#F2ECE4] p-6 sm:p-10 rounded-3xl overflow-hidden">
                            <div class="touchie-ambient-aura absolute -top-16 right-10 w-72 h-72 rounded-full"></div>
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                                <div class="lg:col-span-7 space-y-4">
                                    <span class="inline-flex items-center gap-2 px-3 py-1 bg-white rounded-full border border-[#F2ECE4] text-xs tracking-wide text-[#C85A17] font-semibold">
                                        💛 Chương 01 • Chuyện Nhỏ Nhà Touchie
                                    </span>
                                    <h2 class="font-luxury text-3xl sm:text-4xl text-[#1C1917] leading-tight">
                                        Giữa phố thị vội vã, một ngọn lửa nhỏ cũng đủ ôm ấp cả ngày dài của bạn.
                                    </h2>
                                    <p class="text-xs sm:text-sm text-[#6B5344] font-normal leading-relaxed">
                                        <b>Touchie Vietnam</b> bắt đầu từ một góc xưởng thủ công nhỏ ấm cúng tại Minh Khai, Hai Bà Trưng, Hà Nội với một mong ước thật giản dị: gửi tới bạn một "cái chạm ấm áp" mỗi tối về nhà. Tụi mình tin rằng bạn xứng đáng có một khoảng lặng thơm dịu, lành tính để gác lại hết những lo toan ngoài cánh cửa.
                                    </p>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2 text-center">
                                        <div class="bg-white p-3 rounded-2xl border border-[#F2ECE4]">
                                            <span class="font-luxury text-2xl font-bold text-[#C85A17]">100%</span>
                                            <p class="text-[11px] text-[#1C1917] font-semibold mt-0.5">Sáp Thực Vật</p>
                                        </div>
                                        <div class="bg-white p-3 rounded-2xl border border-[#F2ECE4]">
                                            <span class="font-luxury text-2xl font-bold text-[#C85A17]">15 Giờ</span>
                                            <p class="text-[11px] text-[#1C1917] font-semibold mt-0.5">Thắp Ấm Dịu Êm</p>
                                        </div>
                                        <div class="bg-white p-3 rounded-2xl border border-[#F2ECE4]">
                                            <span class="font-luxury text-2xl font-bold text-[#C85A17]">0%</span>
                                            <p class="text-[11px] text-[#1C1917] font-semibold mt-0.5">Paraffin &amp; Chì</p>
                                        </div>
                                        <div class="bg-white p-3 rounded-2xl border border-[#F2ECE4]">
                                            <span class="font-luxury text-2xl font-bold text-[#C85A17]">Đổ Tay</span>
                                            <p class="text-[11px] text-[#1C1917] font-semibold mt-0.5">Tỉ Mẩn Tại Hà Nội</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="lg:col-span-5">
                                    <div class="bg-white p-4 rounded-2xl border border-[#F2ECE4] shadow-md text-center">
                                        <div class="aspect-square rounded-xl overflow-hidden bg-[#FAF7F2]">
                                            <img src="<?php echo esc_url( touchie_img( 'warm-orange.png' ) ); ?>" alt="Touchie Artisanal Candle" class="w-full h-full object-cover">
                                        </div>
                                        <p class="font-luxury italic text-base text-[#1C1917] mt-3">“Nến thơm và quà tặng ấm áp từ tụi mình gửi bạn”</p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- CHƯƠNG 2: NGHỆ THUẬT CHẾ TÁC MẺ NHỎ (4 CÔNG ĐOẠN ĐỔ TAY THỦ CÔNG) -->
                        <section id="craftsmanship" class="scroll-mt-24 space-y-6">
                            <div class="text-center max-w-2xl mx-auto">
                                <span class="text-xs tracking-wide text-[#C85A17] font-semibold">🕯️ Chương 02 • Tụi Mình Đổ Nến Thế Nào?</span>
                                <h2 class="font-luxury text-2xl sm:text-4xl text-[#1C1917] mt-1">4 Bước Tỉ Mẩn Cho Một Hũ Nến Ngoan</h2>
                                <p class="text-xs sm:text-sm text-[#6B5344] font-normal mt-1.5">
                                    Tụi mình không làm công nghiệp hàng loạt đâu. Từng mẻ nến nhỏ đều được tụi mình tự tay chăm chút qua 4 bước:
                                </p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 text-xs">
                                <div class="bg-[#FAF7F2] p-6 border border-[#F2ECE4] rounded-2xl space-y-2">
                                    <span class="font-luxury text-3xl text-[#C85A17] font-semibold">01</span>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Nấu Sáp Thực Vật</h3>
                                    <p class="text-[#6B5344] font-normal leading-relaxed">
                                        Phối trộn sáp cọ và sáp đậu nành lành tính để mặt nến đông lại mịn mượt như kem và cháy phẳng đều.
                                    </p>
                                </div>
                                <div class="bg-[#FAF7F2] p-6 border border-[#F2ECE4] rounded-2xl space-y-2">
                                    <span class="font-luxury text-3xl text-[#C85A17] font-semibold">02</span>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Hoà Hương Ở 68°C</h3>
                                    <p class="text-[#6B5344] font-normal leading-relaxed">
                                        Đợi sáp dịu xuống đúng nhiệt độ vàng 68°C rồi mới nhẹ nhàng khuấy tinh dầu để giữ trọn cả 3 tầng hương.
                                    </p>
                                </div>
                                <div class="bg-[#FAF7F2] p-6 border border-[#F2ECE4] rounded-2xl space-y-2">
                                    <span class="font-luxury text-3xl text-[#C85A17] font-semibold">03</span>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Đặt Bấc Bông Sạch</h3>
                                    <p class="text-[#6B5344] font-normal leading-relaxed">
                                        Dùng 100% bấc sợi bông tự nhiên không chì, căn ngay ngắn giữa hũ để ngọn lửa cháy xinh và không có khói đen.
                                    </p>
                                </div>
                                <div class="bg-[#FAF7F2] p-6 border border-[#F2ECE4] rounded-2xl space-y-2">
                                    <span class="font-luxury text-3xl text-[#C85A17] font-semibold">04</span>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Ủ Hương Trong Hũ Nâu</h3>
                                    <p class="text-[#6B5344] font-normal leading-relaxed">
                                        Cho nến "nghỉ ngơi" đủ 48 giờ trong chiếc hũ thủy tinh hổ phách dày dặn để sáp ngậm no hương thơm trước khi tới tay bạn.
                                    </p>
                                </div>
                            </div>
                        </section>

                        <!-- CHƯƠNG 3: BẢNG ĐỐI CHIẾU MINH BẠCH (SÁP THỰC VẬT VS PARAFFIN) -->
                        <section id="clean-promise" class="scroll-mt-24 space-y-6">
                            <div class="text-center max-w-2xl mx-auto">
                                <span class="text-xs tracking-wide text-[#C85A17] font-semibold">🌿 Chương 03 • Lành Tính Cho Hơi Thở Của Bạn</span>
                                <h2 class="font-luxury text-2xl sm:text-4xl text-[#1C1917] mt-1">Vì Sao Tụi Mình Chỉ Chọn Sáp Thực Vật?</h2>
                                <p class="text-xs sm:text-sm text-[#6B5344] font-normal mt-1.5">
                                    Để bạn yên tâm thắp nến trong phòng ngủ hay phòng máy lạnh mỗi tối mà không bao giờ bị cay mắt hay nhức đầu:
                                </p>
                            </div>

                            <div class="overflow-x-auto border border-[#F2ECE4] rounded-2xl">
                                <table class="w-full text-left border-collapse text-xs">
                                    <thead>
                                        <tr class="bg-[#1C1917] text-white">
                                            <th class="p-4 font-semibold">Điều Bạn Quan Tâm</th>
                                            <th class="p-4 font-semibold text-[#D9822B]">🌿 Hũ Nến Nhỏ Touchie Vietnam</th>
                                            <th class="p-4 font-semibold text-white/60">⚠️ Nến Sáp Paraffin Giá Rẻ</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#F2ECE4]">
                                        <tr class="bg-white">
                                            <td class="p-4 font-semibold text-[#1C1917]">Chất sáp</td>
                                            <td class="p-4 text-[#1C1917] font-semibold bg-[#FAF7F2]/60">💛 100% Sáp cọ &amp; Sáp đậu nành từ thiên nhiên</td>
                                            <td class="p-4 text-[#6B5344]">✕ Sáp tổng hợp từ phụ phẩm lọc dầu mỏ</td>
                                        </tr>
                                        <tr class="bg-white">
                                            <td class="p-4 font-semibold text-[#1C1917]">Khi thắp trong phòng</td>
                                            <td class="p-4 text-[#1C1917] font-semibold bg-[#FAF7F2]/60">💛 Khói sạch êm ru, dễ thở cả trong phòng kín</td>
                                            <td class="p-4 text-[#6B5344]">✕ Dễ bốc khói đen và làm cay mắt</td>
                                        </tr>
                                        <tr class="bg-white">
                                            <td class="p-4 font-semibold text-[#1C1917]">Mùi hương</td>
                                            <td class="p-4 text-[#1C1917] font-semibold bg-[#FAF7F2]/60">💛 Thơm thoang thoảng 3 tầng, càng ngửi càng thư giãn</td>
                                            <td class="p-4 text-[#6B5344]">✕ Hương hóa học nồng gắt dễ gây đau đầu</td>
                                        </tr>
                                        <tr class="bg-white">
                                            <td class="p-4 font-semibold text-[#1C1917]">Độ bền khi đốt</td>
                                            <td class="p-4 text-[#1C1917] font-semibold bg-[#FAF7F2]/60">💛 Sáp tan chậm, thắp ấm suốt ~15 giờ liền</td>
                                            <td class="p-4 text-[#6B5344]">✕ Cháy hao rất nhanh và hay bị lõm ở giữa</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <!-- CHƯƠNG 4: BA TÂM HỒN MÙI HƯƠNG (GẮN LINK TRỰC TIẾP TỚI SẢN PHẨM ĐANG BÁN) -->
                        <section id="olfactory-souls" class="scroll-mt-24 space-y-6">
                            <div class="text-center max-w-2xl mx-auto">
                                <span class="text-xs tracking-wide text-[#C85A17] font-semibold">✨ Chương 04 • Ba Người Bạn Nhỏ Của Touchie</span>
                                <h2 class="font-luxury text-2xl sm:text-4xl text-[#1C1917] mt-1">3 Hũ Nến Mang 3 Cá Tính Đáng Yêu</h2>
                                <p class="text-xs sm:text-sm text-[#6B5344] font-normal mt-1.5">
                                    Mỗi bé nến 100gr là một sắc thái vỗ về riêng. Bạn chạm vào mùi hương mình thích để xem kỹ hơn hoặc rinh về nhé:
                                </p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <?php foreach ( $products as $key => $prod ) : ?>
                                    <div class="bg-[#FAF7F2] border border-[#F2ECE4] p-5 rounded-2xl flex flex-col justify-between hover:border-[#C85A17] transition-all">
                                        <div>
                                            <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="block aspect-square rounded-xl overflow-hidden bg-white border border-[#F2ECE4] mb-4">
                                                <img src="<?php echo esc_url( $prod['image'] ); ?>" alt="<?php echo esc_attr( $prod['name'] ); ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                                            </a>
                                            <span class="text-[11px] tracking-wide text-[#C85A17] font-semibold"><?php echo esc_html( $prod['category'] ); ?></span>
                                            <h3 class="font-luxury text-2xl text-[#1C1917] font-medium mt-0.5">
                                                <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="hover:text-[#C85A17]">
                                                    <?php echo esc_html( $prod['short_name'] ); ?>
                                                </a>
                                            </h3>
                                            <p class="text-xs text-[#6B5344] font-normal mt-1.5 leading-relaxed">
                                                <?php echo esc_html( $prod['desc'] ); ?>
                                            </p>
                                            <p class="text-[11px] text-[#1C1917] font-semibold mt-3 pt-2 border-t border-[#F2ECE4]">
                                                🌸 <?php echo esc_html( $prod['tag'] ); ?>
                                            </p>
                                        </div>

                                        <div class="mt-4 pt-3 border-t border-[#F2ECE4] space-y-2">
                                            <div class="flex items-center justify-between">
                                                <span class="font-luxury text-xl font-bold text-[#1C1917]"><?php echo number_format( $prod['price'], 0, ',', '.' ); ?>₫</span>
                                                <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="text-xs font-semibold text-[#C85A17] hover:underline">
                                                    Xem kỹ mùi này &rarr;
                                                </a>
                                            </div>
                                            <a href="<?php echo esc_url( $shopee_link ); ?>" target="_blank" rel="noopener noreferrer" class="block w-full text-center py-2 px-3 rounded-full bg-[#C85A17] hover:bg-[#B34D10] text-white text-[11px] font-semibold transition-colors">
                                                🛍️ Đặt trên Gian Hàng Shopee
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </section>

                        <!-- CHƯƠNG 5: TÁI SINH HŨ HỔ PHÁCH (SỐNG XANH CÙNG TOUCHIE) -->
                        <section id="second-life" class="scroll-mt-24 bg-[#FAF7F2] border border-[#F2ECE4] p-6 sm:p-10 rounded-3xl space-y-6">
                            <div class="text-center max-w-2xl mx-auto">
                                <span class="text-xs tracking-wide text-[#C85A17] font-semibold">🌱 Chương 05 • Đừng Bỏ Chiếc Hũ Nhỏ Đi Nhé!</span>
                                <h2 class="font-luxury text-2xl sm:text-4xl text-[#1C1917] mt-1">3 Cách Tái Sinh Chiếc Hũ Nâu Xinh Xắn</h2>
                                <p class="text-xs sm:text-sm text-[#6B5344] font-normal mt-1.5">
                                    Khi thắp hết sáp rồi, bạn chỉ cần rót chút nước ấm vào tráng sạch là chiếc hũ thủy tinh hổ phách lại hóa thành món đồ decor siêu cưng trên bàn:
                                </p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 text-xs">
                                <div class="bg-white p-5 rounded-2xl border border-[#F2ECE4] space-y-2">
                                    <span class="text-2xl block">🌱</span>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">1. Chậu Sen Đá Nhỏ Xinh</h3>
                                    <p class="text-[#6B5344] font-normal leading-relaxed">
                                        Trồng một bé sen đá hay xương rồng nhỏ xíu đặt cạnh màn hình máy tính — nhìn lúc nào cũng thấy xanh mát yêu đời.
                                    </p>
                                </div>
                                <div class="bg-white p-5 rounded-2xl border border-[#F2ECE4] space-y-2">
                                    <span class="text-2xl block">🖌️</span>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">2. Lọ Đựng Cọ &amp; Bút Xinh</h3>
                                    <p class="text-[#6B5344] font-normal leading-relaxed">
                                        Dùng cắm cọ trang điểm, bút viết hoặc đựng que diêm gỗ trên bàn học vừa gọn gàng vừa sang.
                                    </p>
                                </div>
                                <div class="bg-white p-5 rounded-2xl border border-[#F2ECE4] space-y-2">
                                    <span class="text-2xl block">🍵</span>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">3. Hũ Đựng Trà Hoa &amp; Kẹo</h3>
                                    <p class="text-[#6B5344] font-normal leading-relaxed">
                                        Nắp nhôm vặn kín cùng lớp thủy tinh nâu tránh nắng giúp giữ trà hoa cúc, nụ hồng khô hay hạt cà phê thơm thật lâu.
                                    </p>
                                </div>
                            </div>
                        </section>

                        <!-- CHƯƠNG 6: ĐIỂM CHẠM THỰC TẾ & LỜI MỜI KẾT NỐI -->
                        <section class="bg-[#1C1917] text-white p-8 sm:p-12 rounded-3xl text-center space-y-6">
                            <span class="text-xs tracking-wide text-[#D9822B] font-semibold">💌 Chương 06 • Làm Bạn Cùng Touchie Nhé</span>
                            <h2 class="font-luxury text-3xl sm:text-5xl text-white font-normal">
                                Cùng Touchie chọn một hũ nến hợp với bạn tối nay nha!
                            </h2>
                            <p class="text-xs sm:text-sm text-white/80 max-w-xl mx-auto font-normal leading-relaxed">
                                Bạn có thể dạo tiệm nến ngay trên web, ghé gian hàng Shopee hoặc nhắn tin tâm sự cùng tụi mình tại xưởng nhỏ Minh Khai, Hai Bà Trưng, Hà Nội (Hotline/Zalo: <b class="text-white">0385 315 581</b>).
                            </p>
                            <div class="flex flex-wrap items-center justify-center gap-3 pt-2 text-xs">
                                <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="bg-white text-[#1C1917] hover:bg-[#C85A17] hover:text-white tracking-wide font-semibold px-7 py-3.5 rounded-full transition-colors">
                                    🕯️ Dạo Tiệm Nến Thơm
                                </a>
                                <a href="<?php echo esc_url( $shopee_link ); ?>" target="_blank" rel="noopener noreferrer" class="bg-[#C85A17] hover:bg-[#B34D10] text-white tracking-wide font-semibold px-7 py-3.5 rounded-full transition-colors">
                                    🛍️ Ghé Gian Hàng Shopee
                                </a>
                                <a href="<?php echo esc_url( $fb_link ); ?>" target="_blank" rel="noopener noreferrer" class="border border-white/25 hover:border-white text-white tracking-wide font-semibold px-6 py-3.5 rounded-full transition-colors">
                                    Facebook Nhà Touchie
                                </a>
                                <a href="<?php echo esc_url( home_url( '/qua-tang-doanh-nghiep/' ) ); ?>" class="border border-white/25 hover:border-white text-white tracking-wide font-semibold px-6 py-3.5 rounded-full transition-colors">
                                    🎁 Đặt Quà Doanh Nghiệp
                                </a>
                            </div>
                        </section>

                    </div>

                <!-- 5. CÁC TRANG NỘI DUNG TIÊU CHUẨN + FORM B2B / LIÊN HỆ -->
                <?php else : ?>
                    <div class="entry-content touchie-prose text-sm md:text-base text-[#3D2B1F] leading-relaxed space-y-6">
                        <?php
                        the_content();

                        wp_link_pages( array(
                            'before' => '<div class="page-links mt-6 pt-4 border-t border-[#F2ECE4]">' . esc_html__( 'Trang:', 'touchie-theme' ),
                            'after'  => '</div>',
                        ) );
                        ?>
                    </div>

                    <!-- FORM ĐĂNG KÝ NHẬN MẪU THỬ & BÁO GIÁ NHANH B2B (/qua-tang-doanh-nghiep/) -->
                    <?php if ( $page_slug === 'qua-tang-doanh-nghiep' ) : ?>
                        <div class="mt-12 pt-10 border-t border-[#F2ECE4]">
                            <div class="bg-[#FAF7F2] border border-[#F2ECE4] p-6 sm:p-10 rounded-3xl">
                                <div class="text-center max-w-xl mx-auto mb-8">
                                    <span class="text-xs tracking-wide text-[#C85A17] font-semibold">🎁 Góc Quà Tặng Doanh Nghiệp Thương Mến</span>
                                    <h2 class="font-luxury text-2xl sm:text-4xl text-[#1C1917] mt-1">Nhắn Tụi Mình Gửi Mẫu Thử &amp; Báo Giá Trong 2 Giờ Nhé!</h2>
                                    <p class="text-xs text-[#6B5344] mt-2 font-normal">
                                        Tụi mình hỗ trợ thiết kế nhãn in logo riêng miễn phí, viết thiệp theo yêu cầu và ưu đãi chiết khấu tới 30%.
                                    </p>
                                </div>

                                <form id="b2b-quote-form" onsubmit="event.preventDefault(); TouchieApp.submitInquiry('b2b');" class="space-y-4 text-xs">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <input type="text" id="b2b-name" required placeholder="Tên của bạn *" class="w-full border border-[#F2ECE4] bg-white p-3.5 rounded-xl focus:outline-none focus:border-[#C85A17]">
                                        <input type="tel" id="b2b-phone" required placeholder="Số điện thoại / Zalo nhận báo giá *" class="w-full border border-[#F2ECE4] bg-white p-3.5 rounded-xl focus:outline-none focus:border-[#C85A17]">
                                        <input type="text" id="b2b-company" placeholder="Tên Công ty / Tổ chức của bạn" class="w-full border border-[#F2ECE4] bg-white p-3.5 rounded-xl focus:outline-none focus:border-[#C85A17]">
                                        <select id="b2b-qty" class="w-full border border-[#F2ECE4] bg-white p-3.5 rounded-xl text-[#3D2B1F] focus:outline-none focus:border-[#C85A17]">
                                            <option value="20 - 50 set (Ưu đãi 15%)">Số lượng: 20 – 50 set (Ưu đãi 15%)</option>
                                            <option value="50 - 100 set (Ưu đãi 22%)">Số lượng: 50 – 100 set (Ưu đãi 22%)</option>
                                            <option value="Trên 100 set (Ưu đãi 30% + In logo riêng)">Số lượng: Trên 100 set (Ưu đãi 30% + In logo riêng)</option>
                                        </select>
                                    </div>
                                    <textarea id="b2b-message" rows="3" placeholder="Bạn nhắn thêm cho tụi mình về dịp tặng quà, ngân sách dự kiến hoặc mong muốn in ấn nhé..." class="w-full border border-[#F2ECE4] bg-white p-3.5 rounded-xl focus:outline-none focus:border-[#C85A17]"></textarea>
                                    <button type="submit" class="w-full bg-[#1C1917] hover:bg-[#C85A17] text-white tracking-wide py-4 font-semibold rounded-full transition-colors">
                                        💌 Gửi Yêu Cầu Nhận Mẫu Thử &amp; Báo Giá
                                    </button>
                                    <div id="b2b-form-feedback" class="hidden p-4 bg-white border border-[#C85A17] text-[#1C1917] text-center font-semibold rounded-xl"></div>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- FORM LIÊN HỆ TRỰC TIẾP (/lien-he/) -->
                    <?php if ( $page_slug === 'lien-he' ) : ?>
                        <?php $contact_social = function_exists( 'touchie_get_social_links' ) ? touchie_get_social_links() : array(); ?>
                        <div class="mt-10 pt-8 border-t border-[#F2ECE4]">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-10 text-xs">
                                <a href="<?php echo esc_url( ! empty( $contact_social['facebook'] ) ? $contact_social['facebook'] : 'https://www.facebook.com/touchievietnam' ); ?>" target="_blank" rel="noopener noreferrer" class="p-5 bg-[#FAF7F2] border border-[#F2ECE4] hover:border-[#C85A17] rounded-2xl flex items-center justify-between transition-all shadow-xs">
                                    <div>
                                        <span class="text-[11px] text-[#6B5344]">Ghé chơi Fanpage tụi mình</span>
                                        <h3 class="font-luxury text-xl text-[#1C1917] font-medium mt-0.5">Facebook Touchie Vietnam</h3>
                                        <p class="text-[11px] text-[#6B5344] mt-0.5">facebook.com/touchievietnam</p>
                                    </div>
                                    <span class="text-[#C85A17] font-semibold">&rarr;</span>
                                </a>
                                <a href="<?php echo esc_url( ! empty( $contact_social['shopee'] ) ? $contact_social['shopee'] : 'https://shopee.vn/touchie.vn?categoryId=100636&entryPoint=ShopByPDP&itemId=52318657722&is_from_login=true' ); ?>" target="_blank" rel="noopener noreferrer" class="p-5 bg-[#FAF7F2] border border-[#C85A17]/40 hover:border-[#C85A17] rounded-2xl flex items-center justify-between transition-all shadow-xs">
                                    <div>
                                        <span class="text-[11px] text-[#C85A17] font-semibold">Gian hàng đang mở bán</span>
                                        <h3 class="font-luxury text-xl text-[#1C1917] font-medium mt-0.5">Shopee Touchie.vn</h3>
                                        <p class="text-[11px] text-[#6B5344] mt-0.5">Rinh nến nhanh kèm nhiều mã Freeship</p>
                                    </div>
                                    <span class="bg-[#C85A17] text-white px-3 py-1.5 rounded-full text-[11px] font-semibold">Ghé Shopee &rarr;</span>
                                </a>
                            </div>

                            <div class="bg-[#FAF7F2] border border-[#F2ECE4] p-6 sm:p-10 rounded-2xl">
                                <div class="text-center max-w-xl mx-auto mb-8">
                                    <span class="text-xs tracking-wide text-[#C85A17] font-semibold">💌 Hòm thư nhỏ nhà Touchie</span>
                                    <h2 class="font-luxury text-2xl sm:text-4xl text-[#1C1917] mt-1">Nhắn Điều Bạn Muốn Tâm Sự Với Tụi Mình Nhé</h2>
                                    <p class="text-xs text-[#6B5344] mt-2 font-normal">
                                        Tụi mình sẽ hồi âm bạn trong vòng 15 phút (từ 08:30 sáng tới 22:00 tối mỗi ngày luôn nha).
                                    </p>
                                </div>

                                <form id="contact-direct-form" onsubmit="event.preventDefault(); TouchieApp.submitInquiry('contact');" class="space-y-4 text-xs">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <input type="text" id="contact-name" required placeholder="Tên thương mến của bạn *" class="w-full border border-[#F2ECE4] bg-white p-3.5 rounded-xl focus:outline-none focus:border-[#C85A17]">
                                        <input type="tel" id="contact-phone" required placeholder="Số điện thoại / Zalo của bạn *" class="w-full border border-[#F2ECE4] bg-white p-3.5 rounded-xl focus:outline-none focus:border-[#C85A17]">
                                    </div>
                                    <input type="email" id="contact-email" placeholder="Địa chỉ Email (Nếu có)" class="w-full border border-[#F2ECE4] bg-white p-3.5 rounded-xl focus:outline-none focus:border-[#C85A17]">
                                    <textarea id="contact-message" required rows="3" placeholder="Bạn muốn tụi mình tư vấn mùi hương, viết thiệp quà tặng hay hỗ trợ đơn hàng nào nè?..." class="w-full border border-[#F2ECE4] bg-white p-3.5 rounded-xl focus:outline-none focus:border-[#C85A17]"></textarea>
                                    <button type="submit" class="w-full bg-[#1C1917] hover:bg-[#C85A17] text-white tracking-wide py-4 font-semibold rounded-full transition-colors">
                                        💌 Gửi Lời Nhắn Cho Touchie
                                    </button>
                                    <div id="contact-form-feedback" class="hidden p-4 bg-white border border-[#C85A17] text-[#1C1917] text-center font-semibold rounded-xl"></div>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>

            </article>
            <?php
        endwhile;
        ?>

    </div>
</main>

<?php
get_footer();
