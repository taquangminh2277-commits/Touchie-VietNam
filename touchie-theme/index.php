<?php
/**
 * Touchie Vietnam Main Index Template
 *
 * @package Touchie_Theme
 * @version 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main py-16">
    <div class="max-w-7xl mx-auto px-6">
        
        <header class="page-header text-center mb-16 pb-8 border-b border-[#F2ECE4]">
            <span class="text-[11px] uppercase tracking-[0.3em] text-[#C85A17] font-medium">Touchie Journal</span>
            <h1 class="page-title text-4xl sm:text-5xl font-luxury text-[#1C1917] mt-2">
                <?php
                if ( is_home() && ! is_front_page() ) {
                    single_post_title();
                } else {
                    esc_html_e( 'Cẩm Nang Hương Thơm & Nghệ Thuật Sống', 'touchie-theme' );
                }
                ?>
            </h1>
            <p class="text-xs md:text-sm text-[#6B5344] max-w-lg mx-auto mt-3 font-light">
                Những câu chuyện về liệu pháp mùi hương, bí quyết thắp nến và góc thư giãn bình yên.
            </p>
        </header>

        <?php if ( have_posts() ) : ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-white border border-[#F2ECE4] p-5 flex flex-col justify-between hover:shadow-xl transition-all duration-300' ); ?>>
                        <div>
                            <?php if ( has_post_thumbnail() ) : ?>
                                <div class="aspect-[16/10] overflow-hidden mb-4 bg-[#FAF7F2]">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail( 'medium_large', array( 'class' => 'w-full h-full object-cover transition-transform duration-500 hover:scale-105' ) ); ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <div class="space-y-2">
                                <div class="text-[10px] uppercase tracking-wider text-[#C85A17]">
                                    <?php the_time( get_option( 'date_format' ) ); ?>
                                </div>
                                <h2 class="font-luxury text-2xl text-[#1C1917] font-medium line-clamp-2">
                                    <a href="<?php the_permalink(); ?>" class="hover:text-[#C85A17] transition-colors">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>
                                <div class="text-xs text-[#6B5344] font-light line-clamp-3 leading-relaxed">
                                    <?php the_excerpt(); ?>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-[#F2ECE4]">
                            <a href="<?php the_permalink(); ?>" class="text-xs uppercase tracking-widest text-[#1C1917] hover:text-[#C85A17] font-medium inline-flex items-center gap-1">
                                Đọc tiếp &rarr;
                            </a>
                        </div>
                    </article>
                    <?php
                endwhile;
                ?>
            </div>

            <div class="touchie-pagination mt-14 text-center">
                <?php
                the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => __( '&larr; Trước', 'touchie-theme' ),
                    'next_text' => __( 'Sau &rarr;', 'touchie-theme' ),
                ) );
                ?>
            </div>

        <?php else : ?>
            <div class="text-center py-16 bg-white border border-[#F2ECE4] max-w-lg mx-auto p-8">
                <span class="text-3xl block mb-3">🕯️</span>
                <h3 class="font-luxury text-2xl text-[#1C1917] font-medium">Chưa có bài viết nào</h3>
                <p class="text-xs text-[#6B5344] mt-2 font-light">Các câu chuyện khứu giác mới nhất đang được Touchie biên tập và sẽ sớm ra mắt bạn đọc.</p>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block mt-6 bg-[#1C1917] hover:bg-[#C85A17] text-white text-xs uppercase tracking-widest px-6 py-3 transition-colors">
                    Về Trang Chủ
                </a>
            </div>
        <?php endif; ?>

    </div>
</main>

<?php
get_footer();
