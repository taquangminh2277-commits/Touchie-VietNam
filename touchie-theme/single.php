<?php
/**
 * Touchie Vietnam Single Post Template (/cam-nang/<slug>/)
 *
 * @package Touchie_Theme
 * @version 1.3.0
 */

get_header();
?>

<main id="primary" class="site-main py-12 md:py-16 bg-[#FAF7F2]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">

        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="mb-6 text-xs text-[#6B5344] flex flex-wrap items-center gap-2 uppercase tracking-wider">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#C85A17]">Trang Chủ</a>
            <span>/</span>
            <a href="<?php echo esc_url( home_url( '/cam-nang/' ) ); ?>" class="hover:text-[#C85A17]">Cẩm Nang Nến Thơm</a>
            <span>/</span>
            <span class="text-[#1C1917] font-medium"><?php the_title(); ?></span>
        </nav>

        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-white border border-[#F2ECE4] p-6 sm:p-14 shadow-sm' ); ?>>
                <header class="entry-header mb-8 pb-6 border-b border-[#F2ECE4] text-center">
                    <div class="text-[10px] uppercase tracking-[0.25em] text-[#C85A17] font-medium mb-2">
                        Touchie Journal • Cẩm Nang & Phong Cách Sống
                    </div>
                    <h1 class="entry-title font-luxury text-3xl sm:text-5xl text-[#1C1917] mt-2 leading-tight">
                        <?php the_title(); ?>
                    </h1>
                    <div class="entry-meta mt-4 text-xs text-[#6B5344] font-light flex items-center justify-center gap-4">
                        <span>Đăng ngày: <?php the_time( get_option( 'date_format' ) ); ?></span>
                        <span>•</span>
                        <span>Biên tập: Chuyên viên Mùi hương Touchie Vietnam</span>
                    </div>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="entry-thumbnail mb-10 overflow-hidden bg-[#FAF7F2] border border-[#F2ECE4]">
                        <?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto object-cover' ) ); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content touchie-prose text-sm md:text-base text-[#3D2B1F] leading-relaxed space-y-6">
                    <?php
                    the_content();

                    wp_link_pages( array(
                        'before' => '<div class="page-links mt-6 pt-4 border-t border-[#F2ECE4]">' . esc_html__( 'Trang:', 'touchie-theme' ),
                        'after'  => '</div>',
                    ) );
                    ?>
                </div>

                <!-- Khối CTA Gợi ý Sản phẩm cuối bài viết Cẩm nang -->
                <div class="mt-12 p-6 sm:p-8 bg-[#FAF7F2] border border-[#F2ECE4] flex flex-col sm:flex-row items-center justify-between gap-6">
                    <div class="space-y-1.5 text-center sm:text-left">
                        <span class="text-[10px] uppercase tracking-widest text-[#C85A17] font-semibold">Artisanal Botanical Candles</span>
                        <h3 class="font-luxury text-2xl text-[#1C1917] font-medium">Trải Nghiệm Mùi Hương Tự Nhiên Cùng Touchie</h3>
                        <p class="text-xs text-[#6B5344] font-light">100% sáp cọ & đậu nành thực vật, tinh dầu thực vật dịu nhẹ an toàn sức khỏe.</p>
                    </div>
                    <div class="flex flex-wrap justify-center gap-3 shrink-0">
                        <a href="<?php echo esc_url( home_url( '/quay-chon-huong/' ) ); ?>" class="border border-[#1C1917] text-[#1C1917] hover:bg-[#1C1917] hover:text-white text-xs uppercase tracking-wider px-5 py-3 transition-colors font-medium">
                            Chọn Hương Theo Tâm Trạng
                        </a>
                        <a href="<?php echo esc_url( home_url( '/cua-hang/' ) ); ?>" class="bg-[#C85A17] hover:bg-[#AF4B0E] text-white text-xs uppercase tracking-wider px-5 py-3 transition-colors font-medium">
                            Khám Phá Cửa Hàng &rarr;
                        </a>
                    </div>
                </div>

                <footer class="entry-footer mt-10 pt-6 border-t border-[#F2ECE4] flex flex-col sm:flex-row items-center justify-between text-xs text-[#6B5344] gap-4">
                    <a href="<?php echo esc_url( home_url( '/cam-nang/' ) ); ?>" class="text-[#1C1917] hover:text-[#C85A17] font-medium">
                        &larr; Xem tất cả bài viết Cẩm nang
                    </a>
                    <div class="post-nav flex items-center gap-6">
                        <?php previous_post_link( '%link', '&larr; Bài trước' ); ?>
                        <?php next_post_link( '%link', 'Bài tiếp theo &rarr;' ); ?>
                    </div>
                </footer>
            </article>
            <?php
        endwhile;
        ?>

    </div>
</main>

<?php
get_footer();
