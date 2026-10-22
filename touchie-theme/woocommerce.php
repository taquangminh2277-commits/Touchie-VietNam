<?php
/**
 * Touchie Vietnam WooCommerce Template
 *
 * @package Touchie_Theme
 * @version 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main py-12">
    <div class="max-w-7xl mx-auto px-6">
        <div class="touchie-woocommerce-container bg-white border border-[#F2ECE4] p-6 sm:p-10 shadow-sm">
            <?php
            if ( function_exists( 'woocommerce_content' ) ) {
                woocommerce_content();
            } else {
                the_content();
            }
            ?>
        </div>
    </div>
</main>

<?php
get_footer();
