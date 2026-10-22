<?php
/**
 * Touchie Vietnam Single Post Template
 *
 * @package Touchie_Theme
 * @version 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main py-16">
    <div class="max-w-4xl mx-auto px-6">
        
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-white border border-[#F2ECE4] p-8 sm:p-14 shadow-sm' ); ?>>
                <header class="entry-header mb-8 pb-6 border-b border-[#F2ECE4] text-center">
                    <div class="text-[10px] uppercase tracking-[0.25em] text-[#C85A17] font-medium mb-2">
                        <?php the_category( ', ' ); ?>
                    </div>
                    <h1 class="entry-title font-luxury text-3xl sm:text-5xl text-[#1C1917] mt-2 leading-tight">
                        <?php the_title(); ?>
                    </h1>
                    <div class="entry-meta mt-4 text-xs text-[#6B5344] font-light flex items-center justify-center gap-4">
                        <span>Đăng ngày: <?php the_time( get_option( 'date_format' ) ); ?></span>
                        <span>•</span>
                        <span>Tác giả: <?php the_author(); ?></span>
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

                <footer class="entry-footer mt-10 pt-6 border-t border-[#F2ECE4] flex flex-col sm:flex-row items-center justify-between text-xs text-[#6B5344] gap-4">
                    <div class="tags-links">
                        <?php the_tags( '<span class="font-medium text-[#1C1917]">Thẻ: </span>', ', ', '' ); ?>
                    </div>
                    <div class="post-nav flex items-center gap-6">
                        <?php previous_post_link( '%link', '&larr; Bài trước' ); ?>
                        <?php next_post_link( '%link', 'Bài sau &rarr;' ); ?>
                    </div>
                </footer>

                <?php
                if ( comments_open() || get_comments_number() ) :
                    comments_template();
                endif;
                ?>
            </article>
            <?php
        endwhile;
        ?>

    </div>
</main>

<?php
get_footer();
