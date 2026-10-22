<?php
/**
 * Touchie Vietnam Page Template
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
                    <span class="text-[10px] uppercase tracking-[0.25em] text-[#C85A17] font-medium">Touchie Vietnam</span>
                    <h1 class="entry-title font-luxury text-3xl sm:text-5xl text-[#1C1917] mt-2">
                        <?php the_title(); ?>
                    </h1>
                </header>

                <div class="entry-content touchie-prose text-sm md:text-base text-[#3D2B1F] leading-relaxed space-y-6">
                    <?php
                    the_content();

                    wp_link_pages( array(
                        'before' => '<div class="page-links mt-6 pt-4 border-t border-[#F2ECE4]">' . esc_html__( 'Trang:', 'touchie-theme' ),
                        'after'  => '</div>',
                    ) );
                    ?>
                </div>
            </article>
            <?php
        endwhile;
        ?>

    </div>
</main>

<?php
get_footer();
