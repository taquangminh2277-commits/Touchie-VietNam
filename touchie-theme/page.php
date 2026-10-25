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
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-white border border-[#F2ECE4] p-6 sm:p-12 shadow-sm' ); ?>>
                <header class="entry-header mb-8 pb-6 border-b border-[#F2ECE4] text-center">
                    <span class="text-[10px] uppercase tracking-[0.25em] text-[#C85A17] font-medium">Touchie Vietnam Boutique</span>
                    <h1 class="entry-title font-luxury text-3xl sm:text-5xl text-[#1C1917] mt-2">
                        <?php the_title(); ?>
                    </h1>
                </header>

                <!-- 1. TRANG QUẦY CHỌN HƯƠNG TƯƠNG TÁC (/quay-chon-huong/) -->
                <?php if ( $page_slug === 'quay-chon-huong' ) : ?>
                    <div class="space-y-10">
                        <p class="text-center text-sm text-[#6B5344] font-light max-w-2xl mx-auto leading-relaxed">
                            Mỗi mùi hương tại Touchie Vietnam được chế tác như một liệu pháp vỗ về cảm xúc. Hãy bấm chọn trạng thái tâm trí của bạn ngay lúc này để chuyên viên mùi hương gợi ý hũ nến phù hợp nhất:
                        </p>

                        <!-- 3 Lựa chọn tâm trạng 1 chạm -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
                            <div onclick="TouchieApp.selectMood('warm-orange')" id="mood-card-1" class="mood-card cursor-pointer bg-[#FAF7F2] p-6 border-2 border-[#F2ECE4] hover:border-[#C85A17] transition-all shadow-sm flex flex-col justify-between h-full">
                                <div>
                                    <div class="text-3xl mb-3">🍊</div>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Cần Xua Tan Áp Lực</h3>
                                    <p class="text-xs text-[#6B5344] mt-1.5 font-light leading-relaxed">Sau một ngày dài mệt mỏi, cần năng lượng ấm áp, sảng khoái và làm mới tinh thần.</p>
                                </div>
                                <div class="mt-5 pt-3 border-t border-[#F2ECE4] flex items-center justify-between text-xs">
                                    <span class="text-[#C85A17] font-semibold">Bấm chọn Warm Orange</span>
                                    <span class="text-[#1C1917]">&rarr;</span>
                                </div>
                            </div>

                            <div onclick="TouchieApp.selectMood('creamy-butter')" id="mood-card-2" class="mood-card cursor-pointer bg-[#FAF7F2] p-6 border-2 border-[#F2ECE4] hover:border-[#D9822B] transition-all shadow-sm flex flex-col justify-between h-full">
                                <div>
                                    <div class="text-3xl mb-3">🧁</div>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Cần Vỗ Về Ngọt Ngào</h3>
                                    <p class="text-xs text-[#6B5344] mt-1.5 font-light leading-relaxed">Muốn một góc phòng êm ái, hương bơ vani bánh nướng ngậy thơm chuẩn bị giấc ngủ sâu.</p>
                                </div>
                                <div class="mt-5 pt-3 border-t border-[#F2ECE4] flex items-center justify-between text-xs">
                                    <span class="text-[#D9822B] font-semibold">Bấm chọn Creamy Butter</span>
                                    <span class="text-[#1C1917]">&rarr;</span>
                                </div>
                            </div>

                            <div onclick="TouchieApp.selectMood('orchid-veil')" id="mood-card-3" class="mood-card cursor-pointer bg-[#FAF7F2] p-6 border-2 border-[#F2ECE4] hover:border-[#8E7C93] transition-all shadow-sm flex flex-col justify-between h-full">
                                <div>
                                    <div class="text-3xl mb-3">🪻</div>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Cần Tĩnh Lặng & Tập Trung</h3>
                                    <p class="text-xs text-[#6B5344] mt-1.5 font-light leading-relaxed">Không gian đọc sách, thiền định hoặc làm việc sâu đòi hỏi nốt hương hoa lan & đàn hương thanh sạch.</p>
                                </div>
                                <div class="mt-5 pt-3 border-t border-[#F2ECE4] flex items-center justify-between text-xs">
                                    <span class="text-[#8E7C93] font-semibold">Bấm chọn Orchid Veil</span>
                                    <span class="text-[#1C1917]">&rarr;</span>
                                </div>
                            </div>
                        </div>

                        <!-- Khối hiển thị kết quả tư vấn -->
                        <div id="mood-result-box" class="bg-[#FAF7F2] p-6 sm:p-8 border-2 border-[#C85A17] shadow-md max-w-2xl mx-auto text-left">
                            <div class="flex items-center gap-5">
                                <div class="text-4xl sm:text-5xl" id="mood-res-icon">🍊</div>
                                <div class="flex-1">
                                    <p class="text-[10px] uppercase tracking-widest text-[#C85A17] font-semibold">Khuyến nghị dành riêng cho tâm trạng của bạn:</p>
                                    <h4 class="font-luxury text-2xl text-[#1C1917] font-medium mt-0.5" id="mood-res-title">Nến Thơm Warm Orange (100gr)</h4>
                                    <p class="text-xs text-[#6B5344] mt-1 leading-relaxed" id="mood-res-desc">Hương cam chín mọng kết hợp nhựa thông Siberi và hổ phách ấm giúp cân bằng cảm xúc và nạp lại năng lượng tích cực.</p>
                                </div>
                            </div>
                            <div class="mt-6 pt-5 border-t border-[#F2ECE4] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div>
                                    <span class="font-luxury text-3xl font-bold text-[#1C1917]" id="mood-res-price">149.000₫</span>
                                    <span class="text-xs text-[#6B5344] ml-2">Hũ thủy tinh hổ phách • Đốt 15 giờ</span>
                                </div>
                                <button id="mood-res-btn" type="button" onclick="TouchieApp.addSelectedMoodToCart()" class="bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs uppercase tracking-widest px-8 py-3.5 transition-colors font-medium">
                                    Thêm Vào Giỏ Hàng Ngay
                                </button>
                            </div>
                        </div>

                        <!-- Bảng so sánh nhanh 3 mùi hương -->
                        <div class="pt-6 border-t border-[#F2ECE4]">
                            <h2 class="font-luxury text-2xl text-[#1C1917] text-center mb-6">Bảng Đối Chiếu 3 Tầng Hương Signature</h2>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <?php foreach ( $products as $key => $prod ) : ?>
                                    <div class="border border-[#F2ECE4] p-5 bg-[#FAF7F2]/50 flex flex-col justify-between">
                                        <div class="space-y-2 text-xs">
                                            <span class="text-[10px] uppercase tracking-wider text-[#C85A17] font-semibold"><?php echo esc_html( $prod['category'] ); ?></span>
                                            <h3 class="font-luxury text-2xl text-[#1C1917] font-medium">
                                                <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="hover:text-[#C85A17]"><?php echo esc_html( $prod['short_name'] ); ?></a>
                                            </h3>
                                            <p class="text-[#6B5344] font-light"><b>Hương đầu:</b> <?php echo esc_html( $prod['top_note'] ); ?></p>
                                            <p class="text-[#6B5344] font-light"><b>Hương giữa:</b> <?php echo esc_html( $prod['heart_note'] ); ?></p>
                                            <p class="text-[#6B5344] font-light"><b>Hương cuối:</b> <?php echo esc_html( $prod['base_note'] ); ?></p>
                                        </div>
                                        <div class="mt-4 pt-3 border-t border-[#F2ECE4] flex items-center justify-between">
                                            <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="text-xs text-[#6B5344] hover:text-[#1C1917]">Chi tiết &rarr;</a>
                                            <button type="button" onclick="TouchieApp.addToCart('<?php echo esc_js( $prod['name'] ); ?>', <?php echo esc_js( $prod['price'] ); ?>, '<?php echo esc_url( $prod['image'] ); ?>')" class="bg-[#1C1917] hover:bg-[#C85A17] text-white text-[11px] uppercase tracking-wider px-4 py-2 transition-colors">
                                                + Chọn Mùi Này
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
                        <p class="text-center text-sm text-[#6B5344] font-light leading-relaxed">
                            Nhập <b>Mã đơn hàng</b> (ví dụ: <code class="bg-[#FAF7F2] px-1.5 py-0.5 border border-[#F2ECE4] text-[#C85A17]">TC2026</code>) hoặc <b>Số điện thoại nhận hàng</b> của bạn để kiểm tra tiến trình đóng gói và vận chuyển theo thời gian thực:
                        </p>

                        <form onsubmit="event.preventDefault(); TouchieApp.trackOrder();" class="bg-[#FAF7F2] p-6 sm:p-8 border border-[#F2ECE4] space-y-4">
                            <label for="tracking-query-input" class="block text-xs uppercase tracking-widest font-semibold text-[#1C1917]">
                                Mã đơn hàng hoặc Số điện thoại *
                            </label>
                            <div class="flex flex-col sm:flex-row gap-3">
                                <input id="tracking-query-input" type="text" required placeholder="Nhập mã đơn (VD: TC2026) hoặc SĐT (VD: 0385315581)..." class="flex-1 border border-[#F2ECE4] bg-white p-3.5 text-xs text-[#1C1917] focus:outline-none focus:border-[#C85A17]">
                                <button type="submit" id="tracking-submit-btn" class="bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs uppercase tracking-[0.2em] font-medium px-8 py-3.5 transition-colors">
                                    Tra Cứu Ngay
                                </button>
                            </div>
                            <p class="text-[11px] text-[#6B5344] font-light">
                                ✦ Mẹo: Bạn có thể nhập thử mã <button type="button" onclick="document.getElementById('tracking-query-input').value='TC2026'; TouchieApp.trackOrder();" class="underline text-[#C85A17] font-medium">TC2026</button> để xem minh họa trạng thái đơn hàng.
                            </p>
                        </form>

                        <!-- Khung kết quả tra cứu -->
                        <div id="tracking-result-box" class="hidden bg-white border-2 border-[#C85A17] p-6 sm:p-8 space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-[#F2ECE4]">
                                <div>
                                    <span class="text-[10px] uppercase tracking-widest text-[#6B5344]">Mã đơn hàng</span>
                                    <h3 id="track-res-id" class="font-luxury text-2xl font-bold text-[#1C1917]">TC2026</h3>
                                </div>
                                <span id="track-res-status" class="bg-[#C85A17]/10 text-[#C85A17] text-xs font-semibold px-3.5 py-1.5 rounded-full">
                                    Đang vận chuyển
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs text-[#3D2B1F]">
                                <div>
                                    <p class="text-[#6B5344]">Người nhận:</p>
                                    <p id="track-res-name" class="font-semibold text-[#1C1917] mt-0.5">—</p>
                                </div>
                                <div>
                                    <p class="text-[#6B5344]">Thời gian đặt:</p>
                                    <p id="track-res-date" class="font-semibold text-[#1C1917] mt-0.5">—</p>
                                </div>
                                <div class="sm:col-span-2">
                                    <p class="text-[#6B5344]">Sản phẩm trong đơn:</p>
                                    <p id="track-res-items" class="font-medium text-[#1C1917] mt-0.5">—</p>
                                </div>
                                <div>
                                    <p class="text-[#6B5344]">Phương thức thanh toán:</p>
                                    <p id="track-res-method" class="font-medium text-[#1C1917] mt-0.5">—</p>
                                </div>
                                <div>
                                    <p class="text-[#6B5344]">Tổng thanh toán:</p>
                                    <p id="track-res-total" class="font-luxury text-xl font-bold text-[#C85A17] mt-0.5">—</p>
                                </div>
                            </div>
                        </div>

                        <div id="tracking-error-box" class="hidden bg-[#FAF7F2] border border-red-300 p-5 text-xs text-red-800 text-center"></div>

                        <div class="pt-6 border-t border-[#F2ECE4] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#6B5344]">
                            <span>Cần hỗ trợ thay đổi địa chỉ hoặc giao hỏa tốc 2H?</span>
                            <a href="https://zalo.me/0385315581" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-[#FAF7F2] hover:bg-[#1C1917] text-[#1C1917] hover:text-white border border-[#F2ECE4] px-5 py-2.5 font-medium transition-colors">
                                Nhắn Zalo Hỗ Trợ: 0385 315 581 &rarr;
                            </a>
                        </div>
                    </div>

                <!-- 3. TRANG HOÀN TẤT ĐƠN HÀNG & MÃ VIETQR (/hoan-tat-don-hang/) -->
                <?php elseif ( $page_slug === 'hoan-tat-don-hang' ) : ?>
                    <?php
                    $ord_id  = isset( $_GET['order_id'] ) ? sanitize_text_field( $_GET['order_id'] ) : 'TC2026';
                    $amount  = isset( $_GET['amount'] ) ? intval( $_GET['amount'] ) : 399000;
                    $method  = isset( $_GET['method'] ) ? sanitize_text_field( $_GET['method'] ) : 'vietqr';
                    $qr_memo = rawurlencode( 'TOUCHIE ' . $ord_id );
                    $qr_src  = "https://img.vietqr.io/image/MB-0385315581-compact.png?amount={$amount}&addInfo={$qr_memo}&accountName=TOUCHIE%20VIETNAM";
                    ?>
                    <div class="max-w-xl mx-auto text-center space-y-6">
                        <div class="w-14 h-14 rounded-full bg-[#C85A17]/10 text-[#C85A17] flex items-center justify-center mx-auto text-2xl font-bold">
                            ✓
                        </div>
                        <div>
                            <span class="text-[11px] uppercase tracking-widest text-[#C85A17] font-semibold">Đặt Hàng Thành Công</span>
                            <h2 class="font-luxury text-3xl text-[#1C1917] mt-1">Cảm Ơn Bạn Đã Chọn Touchie Vietnam!</h2>
                            <p class="text-xs text-[#6B5344] mt-2">
                                Mã đơn hàng của bạn: <b id="thankyou-order-id" class="text-[#1C1917] bg-[#FAF7F2] px-2.5 py-1 border border-[#F2ECE4]"><?php echo esc_html( $ord_id ); ?></b>
                            </p>
                        </div>

                        <?php if ( $method !== 'cod' ) : ?>
                            <div class="bg-[#FAF7F2] p-6 border border-[#F2ECE4] space-y-3">
                                <p class="text-xs text-[#3D2B1F] font-medium">Quét mã VietQR tự động bằng ứng dụng Ngân hàng:</p>
                                <img id="thankyou-qr-img" src="<?php echo esc_url( $qr_src ); ?>" alt="Mã thanh toán VietQR" class="w-56 h-56 mx-auto bg-white p-2 border border-[#F2ECE4] shadow-sm object-contain">
                                <p class="font-luxury text-3xl font-bold text-[#C85A17]"><?php echo number_format( $amount, 0, ',', '.' ); ?>₫</p>
                                <p class="text-[11px] text-[#6B5344]">Nội dung chuyển khoản tự động: <b>TOUCHIE <?php echo esc_html( $ord_id ); ?></b></p>
                            </div>
                        <?php endif; ?>

                        <div class="bg-white border border-[#F2ECE4] p-5 text-left text-xs text-[#3D2B1F] space-y-2">
                            <p>✦ <b>Thời gian giao dự kiến:</b> Nội thành Hà Nội (2H - 24H) • Toàn quốc (2 - 3 ngày làm việc).</p>
                            <p>✦ <b>Cam kết bảo hành:</b> Đổi mới 100% miễn phí nếu hũ nến bị nứt vỡ trong quá trình vận chuyển.</p>
                            <p>✦ <b>Hotline / Zalo hỗ trợ 24/7:</b> <a href="tel:0385315581" class="text-[#C85A17] font-semibold">0385 315 581</a></p>
                        </div>

                        <div class="flex flex-col sm:flex-row justify-center gap-3 pt-2">
                            <a href="<?php echo esc_url( home_url( '/tra-cuu-don-hang/' ) ); ?>" class="border border-[#1C1917] text-[#1C1917] hover:bg-[#1C1917] hover:text-white text-xs uppercase tracking-widest px-6 py-3.5 transition-colors font-medium">
                                Tra Cứu Đơn Hàng
                            </a>
                            <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="bg-[#C85A17] hover:bg-[#AF4B0E] text-white text-xs uppercase tracking-widest px-6 py-3.5 transition-colors font-medium">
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
                                    <span class="inline-flex items-center gap-2 px-3 py-1 bg-white rounded-full border border-[#F2ECE4] text-[10px] uppercase tracking-[0.22em] text-[#C85A17] font-semibold">
                                        ✦ Chương 01 • Triết Lý "Touch of Warmth"
                                    </span>
                                    <h2 class="font-luxury text-3xl sm:text-4xl text-[#1C1917] leading-tight">
                                        Giữa phố thị vội vã, một ngọn lửa nhỏ đủ làm dịu cả ngày dài.
                                    </h2>
                                    <p class="text-xs sm:text-sm text-[#6B5344] font-light leading-relaxed">
                                        <b>Touchie Vietnam</b> khởi nguồn từ một xưởng thủ công nhỏ tại Minh Khai, Hai Bà Trưng, Hà Nội với niềm tin giản dị: hương thơm không cần phải xa xỉ mới có thể thuần khiết. Mỗi hũ nến Touchie được tạo ra như một "cái chạm ấm áp" — giúp bạn khép lại những ồn ào ngoài cánh cửa để trở về với sự tĩnh tại của riêng mình.
                                    </p>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2 text-center">
                                        <div class="bg-white p-3 rounded-2xl border border-[#F2ECE4]">
                                            <span class="font-luxury text-2xl font-bold text-[#C85A17]">100%</span>
                                            <p class="text-[10px] text-[#1C1917] font-medium mt-0.5">Sáp Thực Vật</p>
                                        </div>
                                        <div class="bg-white p-3 rounded-2xl border border-[#F2ECE4]">
                                            <span class="font-luxury text-2xl font-bold text-[#C85A17]">15 Giờ</span>
                                            <p class="text-[10px] text-[#1C1917] font-medium mt-0.5">Thắp Sáng Êm</p>
                                        </div>
                                        <div class="bg-white p-3 rounded-2xl border border-[#F2ECE4]">
                                            <span class="font-luxury text-2xl font-bold text-[#C85A17]">0%</span>
                                            <p class="text-[10px] text-[#1C1917] font-medium mt-0.5">Paraffin &amp; Chì</p>
                                        </div>
                                        <div class="bg-white p-3 rounded-2xl border border-[#F2ECE4]">
                                            <span class="font-luxury text-2xl font-bold text-[#C85A17]">Thủ Công</span>
                                            <p class="text-[10px] text-[#1C1917] font-medium mt-0.5">Đổ Tay Hà Nội</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="lg:col-span-5">
                                    <div class="bg-white p-4 rounded-2xl border border-[#F2ECE4] shadow-md text-center">
                                        <div class="aspect-square rounded-xl overflow-hidden bg-[#FAF7F2]">
                                            <img src="<?php echo esc_url( touchie_img( 'warm-orange.png' ) ); ?>" alt="Touchie Artisanal Candle" class="w-full h-full object-cover">
                                        </div>
                                        <p class="font-luxury italic text-base text-[#1C1917] mt-3">“Nến thơm và quà tặng ấm áp từ thiên nhiên”</p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- CHƯƠNG 2: NGHỆ THUẬT CHẾ TÁC MẺ NHỎ (4 CÔNG ĐOẠN ĐỔ TAY THỦ CÔNG) -->
                        <section id="craftsmanship" class="scroll-mt-24 space-y-6">
                            <div class="text-center max-w-2xl mx-auto">
                                <span class="text-[10px] uppercase tracking-[0.25em] text-[#C85A17] font-semibold">✦ Chương 02 • Small-Batch Craftsmanship</span>
                                <h2 class="font-luxury text-2xl sm:text-4xl text-[#1C1917] mt-1">4 Công Đoạn Chế Tác Thủ Công</h2>
                                <p class="text-xs sm:text-sm text-[#6B5344] font-light mt-1.5">
                                    Chúng tôi không sản xuất đại trà công nghiệp. Từng mẻ nến nhỏ được đổ tay và kiểm định khắt khe qua 4 bước:
                                </p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 text-xs">
                                <div class="bg-[#FAF7F2] p-6 border border-[#F2ECE4] rounded-2xl space-y-2">
                                    <span class="font-luxury text-3xl text-[#C85A17] font-semibold">01</span>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Phối Sáp Thực Vật</h3>
                                    <p class="text-[#6B5344] font-light leading-relaxed">
                                        Kết hợp sáp cọ và sáp đậu nành tự nhiên giúp bề mặt nến đông đặc mịn màng, cháy lâu và tan phẳng đều tới thành cốc.
                                    </p>
                                </div>
                                <div class="bg-[#FAF7F2] p-6 border border-[#F2ECE4] rounded-2xl space-y-2">
                                    <span class="font-luxury text-3xl text-[#C85A17] font-semibold">02</span>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Pha Tinh Dầu 68°C</h3>
                                    <p class="text-[#6B5344] font-light leading-relaxed">
                                        Tinh dầu nhập khẩu được hòa quyện ở đúng ngưỡng nhiệt vàng 65°C – 70°C để bảo toàn trọn vẹn 3 tầng hương đầu, giữa và cuối.
                                    </p>
                                </div>
                                <div class="bg-[#FAF7F2] p-6 border border-[#F2ECE4] rounded-2xl space-y-2">
                                    <span class="font-luxury text-3xl text-[#C85A17] font-semibold">03</span>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Bấc Cotton Thuần Khiết</h3>
                                    <p class="text-[#6B5344] font-light leading-relaxed">
                                        100% bấc sợi bông tự nhiên không lõi chì được căn chỉnh chính tâm bằng tay, đảm bảo ngọn lửa cháy êm và không tỏa khói đen.
                                    </p>
                                </div>
                                <div class="bg-[#FAF7F2] p-6 border border-[#F2ECE4] rounded-2xl space-y-2">
                                    <span class="font-luxury text-3xl text-[#C85A17] font-semibold">04</span>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">Ủ Hương Hũ Hổ Phách</h3>
                                    <p class="text-[#6B5344] font-light leading-relaxed">
                                        Nến sau khi rót được ủ tĩnh trong hũ thủy tinh nâu hổ phách dày dặn giúp chống tia UV và khóa chặt hương thơm bền bỉ.
                                    </p>
                                </div>
                            </div>
                        </section>

                        <!-- CHƯƠNG 3: BẢNG ĐỐI CHIẾU MINH BẠCH (SÁP THỰC VẬT VS PARAFFIN) -->
                        <section id="clean-promise" class="scroll-mt-24 space-y-6">
                            <div class="text-center max-w-2xl mx-auto">
                                <span class="text-[10px] uppercase tracking-[0.25em] text-[#C85A17] font-semibold">✦ Chương 03 • Clean Botanical Standard</span>
                                <h2 class="font-luxury text-2xl sm:text-4xl text-[#1C1917] mt-1">Vì Sao Touchie Nói Không Với Sáp Paraffin?</h2>
                                <p class="text-xs sm:text-sm text-[#6B5344] font-light mt-1.5">
                                    Sự khác biệt rõ rệt giữa một hũ nến thực vật thủ công lành tính và nến công nghiệp giá rẻ trên thị trường:
                                </p>
                            </div>

                            <div class="overflow-x-auto border border-[#F2ECE4] rounded-2xl">
                                <table class="w-full text-left border-collapse text-xs">
                                    <thead>
                                        <tr class="bg-[#1C1917] text-white">
                                            <th class="p-4 font-semibold uppercase tracking-wider">Tiêu Chí Đối Chiếu</th>
                                            <th class="p-4 font-semibold uppercase tracking-wider text-[#D9822B]">🌿 Nến Thực Vật Touchie Vietnam</th>
                                            <th class="p-4 font-semibold uppercase tracking-wider text-white/60">⚠️ Nến Sáp Paraffin Công Nghiệp</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#F2ECE4]">
                                        <tr class="bg-white">
                                            <td class="p-4 font-semibold text-[#1C1917]">Nguồn gốc sáp</td>
                                            <td class="p-4 text-[#1C1917] font-medium bg-[#FAF7F2]/60">✓ 100% Sáp cọ &amp; Sáp đậu nành thực vật tự nhiên</td>
                                            <td class="p-4 text-[#6B5344]">✕ Phụ phẩm từ quá trình lọc dầu mỏ</td>
                                        </tr>
                                        <tr class="bg-white">
                                            <td class="p-4 font-semibold text-[#1C1917]">Độ an toàn hô hấp</td>
                                            <td class="p-4 text-[#1C1917] font-medium bg-[#FAF7F2]/60">✓ Khói sạch, êm dịu, an toàn trong phòng ngủ &amp; máy lạnh</td>
                                            <td class="p-4 text-[#6B5344]">✕ Dễ sinh muội than đen bám tường và gây cay mắt</td>
                                        </tr>
                                        <tr class="bg-white">
                                            <td class="p-4 font-semibold text-[#1C1917]">Cảm nhận mùi hương</td>
                                            <td class="p-4 text-[#1C1917] font-medium bg-[#FAF7F2]/60">✓ Tỏa hương 3 tầng tinh tế, thư giãn sâu không đau đầu</td>
                                            <td class="p-4 text-[#6B5344]">✕ Mùi hương liệu tổng hợp nồng gắt khi đốt lâu</td>
                                        </tr>
                                        <tr class="bg-white">
                                            <td class="p-4 font-semibold text-[#1C1917]">Thời gian thắp sáng</td>
                                            <td class="p-4 text-[#1C1917] font-medium bg-[#FAF7F2]/60">✓ Nhiệt độ nóng chảy thấp, cháy bền bỉ ~15 giờ / hũ 100gr</td>
                                            <td class="p-4 text-[#6B5344]">✕ Cháy hao nhanh, dễ bị lõm sâu quanh tim nến</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <!-- CHƯƠNG 4: BA TÂM HỒN MÙI HƯƠNG (GẮN LINK TRỰC TIẾP TỚI SẢN PHẨM ĐANG BÁN) -->
                        <section id="olfactory-souls" class="scroll-mt-24 space-y-6">
                            <div class="text-center max-w-2xl mx-auto">
                                <span class="text-[10px] uppercase tracking-[0.25em] text-[#C85A17] font-semibold">✦ Chương 04 • The Signature Trio</span>
                                <h2 class="font-luxury text-2xl sm:text-4xl text-[#1C1917] mt-1">Ba Tâm Hồn Mùi Hương Chủ Đạo</h2>
                                <p class="text-xs sm:text-sm text-[#6B5344] font-light mt-1.5">
                                    Mỗi mùi hương là một bức tranh ký ức được đóng gói trong chiếc hũ hổ phách 100gr. Bấm vào mùi hương bạn yêu thích để đặt mua ngay:
                                </p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <?php foreach ( $products as $key => $prod ) : ?>
                                    <div class="bg-[#FAF7F2] border border-[#F2ECE4] p-5 rounded-2xl flex flex-col justify-between hover:border-[#C85A17] transition-all">
                                        <div>
                                            <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="block aspect-square rounded-xl overflow-hidden bg-white border border-[#F2ECE4] mb-4">
                                                <img src="<?php echo esc_url( $prod['image'] ); ?>" alt="<?php echo esc_attr( $prod['name'] ); ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                                            </a>
                                            <span class="text-[10px] uppercase tracking-widest text-[#C85A17] font-semibold"><?php echo esc_html( $prod['category'] ); ?></span>
                                            <h3 class="font-luxury text-2xl text-[#1C1917] font-medium mt-0.5">
                                                <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="hover:text-[#C85A17]">
                                                    <?php echo esc_html( $prod['short_name'] ); ?>
                                                </a>
                                            </h3>
                                            <p class="text-xs text-[#6B5344] font-light mt-1.5 leading-relaxed">
                                                <?php echo esc_html( $prod['desc'] ); ?>
                                            </p>
                                            <p class="text-[11px] text-[#1C1917] font-medium mt-3 pt-2 border-t border-[#F2ECE4]">
                                                ✦ <?php echo esc_html( $prod['tag'] ); ?>
                                            </p>
                                        </div>

                                        <div class="mt-4 pt-3 border-t border-[#F2ECE4] space-y-2">
                                            <div class="flex items-center justify-between">
                                                <span class="font-luxury text-xl font-bold text-[#1C1917]"><?php echo number_format( $prod['price'], 0, ',', '.' ); ?>₫</span>
                                                <a href="<?php echo esc_url( home_url( '/san-pham/' . $key . '/' ) ); ?>" class="text-xs font-semibold text-[#C85A17] hover:underline">
                                                    Xem &amp; Đặt Mua &rarr;
                                                </a>
                                            </div>
                                            <a href="<?php echo esc_url( $shopee_link ); ?>" target="_blank" rel="noopener noreferrer" class="block w-full text-center py-2 px-3 rounded-full bg-[#C85A17] hover:bg-[#B34D10] text-white text-[11px] font-semibold transition-colors">
                                                🛍️ Mua Trên Gian Hàng Shopee
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </section>

                        <!-- CHƯƠNG 5: TÁI SINH HŨ HỔ PHÁCH (SỐNG XANH CÙNG TOUCHIE) -->
                        <section id="second-life" class="scroll-mt-24 bg-[#FAF7F2] border border-[#F2ECE4] p-6 sm:p-10 rounded-3xl space-y-6">
                            <div class="text-center max-w-2xl mx-auto">
                                <span class="text-[10px] uppercase tracking-[0.25em] text-[#C85A17] font-semibold">✦ Chương 05 • Sustainable Second Life</span>
                                <h2 class="font-luxury text-2xl sm:text-4xl text-[#1C1917] mt-1">Hành Trình Tái Sinh Của Hũ Thủy Tinh Hổ Phách</h2>
                                <p class="text-xs sm:text-sm text-[#6B5344] font-light mt-1.5">
                                    Khi giọt sáp cuối cùng tan hết, chiếc hũ hổ phách Touchie vẫn tiếp tục đồng hành cùng góc sống xanh của bạn. Chỉ cần tráng nước ấm pha chút xà phòng để làm sạch lớp sáp dư:
                                </p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 text-xs">
                                <div class="bg-white p-5 rounded-2xl border border-[#F2ECE4] space-y-2">
                                    <span class="text-2xl block">🌱</span>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">1. Chậu Sen Đá Mini</h3>
                                    <p class="text-[#6B5344] font-light leading-relaxed">
                                        Ươm một nhành sen đá hoặc xương rồng nhỏ trên bàn làm việc — sắc nâu hổ phách tôn lên màu xanh mướt cực kỳ ấm mắt.
                                    </p>
                                </div>
                                <div class="bg-white p-5 rounded-2xl border border-[#F2ECE4] space-y-2">
                                    <span class="text-2xl block">✨</span>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">2. Lọ Đựng Cọ &amp; Diêm Gỗ</h3>
                                    <p class="text-[#6B5344] font-light leading-relaxed">
                                        Biến thành chiếc lọ đựng cọ trang điểm, bút ký hoặc que diêm dài vintage gọn gàng trên bàn phấn.
                                    </p>
                                </div>
                                <div class="bg-white p-5 rounded-2xl border border-[#F2ECE4] space-y-2">
                                    <span class="text-2xl block">🍵</span>
                                    <h3 class="font-luxury text-xl text-[#1C1917] font-medium">3. Hũ Bảo Quản Trà Hoa</h3>
                                    <p class="text-[#6B5344] font-light leading-relaxed">
                                        Nắp nhôm đen vặn kín cùng thủy tinh chống nắng giúp bảo quản nụ hoa hồng, hoa cúc sấy khô hoặc hạt cà phê thơm lâu.
                                    </p>
                                </div>
                            </div>
                        </section>

                        <!-- CHƯƠNG 6: ĐIỂM CHẠM THỰC TẾ & LỜI MỜI KẾT NỐI -->
                        <section class="bg-[#1C1917] text-white p-8 sm:p-12 rounded-3xl text-center space-y-6">
                            <span class="text-[10px] uppercase tracking-[0.25em] text-[#D9822B] font-semibold">✦ Chương 06 • Connect With Touchie Vietnam</span>
                            <h2 class="font-luxury text-3xl sm:text-5xl text-white font-light">
                                Sẵn sàng tìm kiếm mùi hương dành riêng cho bạn?
                            </h2>
                            <p class="text-xs sm:text-sm text-white/75 max-w-xl mx-auto font-light leading-relaxed">
                                Ghé thăm cửa hàng trực tuyến, đặt mua trên Shopee hoặc liên hệ trực tiếp với xưởng chế tác Touchie Vietnam tại Minh Khai, Hai Bà Trưng, Hà Nội (Hotline/Zalo: <b class="text-white">0385 315 581</b>).
                            </p>
                            <div class="flex flex-wrap items-center justify-center gap-3 pt-2 text-xs">
                                <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="bg-white text-[#1C1917] hover:bg-[#C85A17] hover:text-white uppercase tracking-widest font-semibold px-7 py-3.5 rounded-full transition-colors">
                                    🕯️ Khám Phá Cửa Hàng
                                </a>
                                <a href="<?php echo esc_url( $shopee_link ); ?>" target="_blank" rel="noopener noreferrer" class="bg-[#C85A17] hover:bg-[#B34D10] text-white uppercase tracking-widest font-semibold px-7 py-3.5 rounded-full transition-colors">
                                    🛍️ Gian Hàng Shopee
                                </a>
                                <a href="<?php echo esc_url( $fb_link ); ?>" target="_blank" rel="noopener noreferrer" class="border border-white/25 hover:border-white text-white uppercase tracking-widest font-medium px-6 py-3.5 rounded-full transition-colors">
                                    Facebook Fanpage
                                </a>
                                <a href="<?php echo esc_url( home_url( '/qua-tang-doanh-nghiep/' ) ); ?>" class="border border-white/25 hover:border-white text-white uppercase tracking-widest font-medium px-6 py-3.5 rounded-full transition-colors">
                                    🎁 Quà Tặng B2B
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
                            <div class="bg-[#FAF7F2] border border-[#F2ECE4] p-6 sm:p-10">
                                <div class="text-center max-w-xl mx-auto mb-8">
                                    <span class="text-[10px] uppercase tracking-[0.25em] text-[#C85A17] font-semibold">Corporate Gifting Concierge</span>
                                    <h2 class="font-luxury text-2xl sm:text-4xl text-[#1C1917] mt-1">Đăng Ký Nhận Mẫu Thử & Báo Giá Trong 2 Giờ</h2>
                                    <p class="text-xs text-[#6B5344] mt-2 font-light">
                                        Miễn phí thiết kế nhãn khắc logo riêng, tùy chọn mùi hương độc quyền & chiết khấu lên tới 30% cho doanh nghiệp.
                                    </p>
                                </div>

                                <form id="b2b-quote-form" onsubmit="event.preventDefault(); TouchieApp.submitInquiry('b2b');" class="space-y-4 text-xs">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <input type="text" id="b2b-name" required placeholder="Họ và tên người liên hệ *" class="w-full border border-[#F2ECE4] bg-white p-3.5 focus:outline-none focus:border-[#C85A17]">
                                        <input type="tel" id="b2b-phone" required placeholder="Số điện thoại / Zalo nhận báo giá *" class="w-full border border-[#F2ECE4] bg-white p-3.5 focus:outline-none focus:border-[#C85A17]">
                                        <input type="text" id="b2b-company" placeholder="Tên Doanh nghiệp / Tổ chức" class="w-full border border-[#F2ECE4] bg-white p-3.5 focus:outline-none focus:border-[#C85A17]">
                                        <select id="b2b-qty" class="w-full border border-[#F2ECE4] bg-white p-3.5 text-[#3D2B1F] focus:outline-none focus:border-[#C85A17]">
                                            <option value="20 - 50 set (Chiết khấu 15%)">Số lượng: 20 – 50 set (Chiết khấu 15%)</option>
                                            <option value="50 - 100 set (Chiết khấu 22%)">Số lượng: 50 – 100 set (Chiết khấu 22%)</option>
                                            <option value="Trên 100 set (Chiết khấu 30% + Khắc logo riêng)">Số lượng: Trên 100 set (Chiết khấu 30% + Khắc logo)</option>
                                        </select>
                                    </div>
                                    <textarea id="b2b-message" rows="3" placeholder="Yêu cầu chi tiết (Dịp tặng quà, ngân sách dự kiến, yêu cầu in ấn logo/thiệp)..." class="w-full border border-[#F2ECE4] bg-white p-3.5 focus:outline-none focus:border-[#C85A17]"></textarea>
                                    <button type="submit" class="w-full bg-[#1C1917] hover:bg-[#C85A17] text-white uppercase tracking-[0.2em] py-4 font-medium transition-colors">
                                        Gửi Yêu Cầu Nhận Mẫu Thử & Báo Giá B2B
                                    </button>
                                    <div id="b2b-form-feedback" class="hidden p-4 bg-white border border-[#C85A17] text-[#1C1917] text-center font-medium"></div>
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
                                        <span class="text-[10px] uppercase tracking-widest text-[#6B5344]">Fanpage Chính Thức</span>
                                        <h3 class="font-luxury text-xl text-[#1C1917] font-medium mt-0.5">Facebook Touchie Vietnam</h3>
                                        <p class="text-[11px] text-[#6B5344] mt-0.5">facebook.com/touchievietnam</p>
                                    </div>
                                    <span class="text-[#C85A17] font-semibold">&rarr;</span>
                                </a>
                                <a href="<?php echo esc_url( ! empty( $contact_social['shopee'] ) ? $contact_social['shopee'] : 'https://shopee.vn/touchie.vn?categoryId=100636&entryPoint=ShopByPDP&itemId=52318657722&is_from_login=true' ); ?>" target="_blank" rel="noopener noreferrer" class="p-5 bg-[#FAF7F2] border border-[#C85A17]/40 hover:border-[#C85A17] rounded-2xl flex items-center justify-between transition-all shadow-xs">
                                    <div>
                                        <span class="text-[10px] uppercase tracking-widest text-[#C85A17] font-semibold">Gian Hàng Đang Mở Bán</span>
                                        <h3 class="font-luxury text-xl text-[#1C1917] font-medium mt-0.5">Shopee Touchie.vn</h3>
                                        <p class="text-[11px] text-[#6B5344] mt-0.5">Đặt hàng nhanh kèm ưu đãi voucher Shopee</p>
                                    </div>
                                    <span class="bg-[#C85A17] text-white px-3 py-1.5 rounded-full text-[11px] font-semibold">Mở Shopee &rarr;</span>
                                </a>
                            </div>

                            <div class="bg-[#FAF7F2] border border-[#F2ECE4] p-6 sm:p-10 rounded-2xl">
                                <div class="text-center max-w-xl mx-auto mb-8">
                                    <span class="text-[10px] uppercase tracking-[0.25em] text-[#C85A17] font-semibold">Direct Customer Care</span>
                                    <h2 class="font-luxury text-2xl sm:text-4xl text-[#1C1917] mt-1">Gửi Tin Nhắn Cho Touchie Vietnam</h2>
                                    <p class="text-xs text-[#6B5344] mt-2 font-light">
                                        Cam kết phản hồi dưới 15 phút trong khung giờ 08:30 – 22:00 tất cả các ngày trong tuần.
                                    </p>
                                </div>

                                <form id="contact-direct-form" onsubmit="event.preventDefault(); TouchieApp.submitInquiry('contact');" class="space-y-4 text-xs">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <input type="text" id="contact-name" required placeholder="Họ và tên của bạn *" class="w-full border border-[#F2ECE4] bg-white p-3.5 focus:outline-none focus:border-[#C85A17]">
                                        <input type="tel" id="contact-phone" required placeholder="Số điện thoại / Zalo liên hệ *" class="w-full border border-[#F2ECE4] bg-white p-3.5 focus:outline-none focus:border-[#C85A17]">
                                    </div>
                                    <input type="email" id="contact-email" placeholder="Địa chỉ Email (Không bắt buộc)" class="w-full border border-[#F2ECE4] bg-white p-3.5 focus:outline-none focus:border-[#C85A17]">
                                    <textarea id="contact-message" required rows="3" placeholder="Nội dung cần tư vấn (Mùi hương, đơn hàng, đổi trả bảo hành)..." class="w-full border border-[#F2ECE4] bg-white p-3.5 focus:outline-none focus:border-[#C85A17]"></textarea>
                                    <button type="submit" class="w-full bg-[#1C1917] hover:bg-[#C85A17] text-white uppercase tracking-[0.2em] py-4 font-medium transition-colors">
                                        Gửi Tin Nhắn Ngay
                                    </button>
                                    <div id="contact-form-feedback" class="hidden p-4 bg-white border border-[#C85A17] text-[#1C1917] text-center font-medium"></div>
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
