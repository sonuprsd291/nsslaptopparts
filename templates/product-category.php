<?php
/**
 * Template for product categories in the "Laptop Parts" tree.
 * Selected automatically by inc/category-pages.php (nss_cat_template).
 *
 * @package nss-laptop-parts
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<main id="primary" class="site-main nss-cat-main">
    <?php nss_cat_render( get_queried_object() ); ?>
</main>
<?php
get_footer();
