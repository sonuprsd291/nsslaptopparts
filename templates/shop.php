<?php
/**
 * Template for the main shop page.
 * Selected automatically by inc/shop-page.php (nss_shop_template).
 *
 * @package nss-laptop-parts
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<main id="primary" class="site-main nss-cat-main">
    <?php nss_shop_render(); ?>
</main>
<?php
get_footer();
