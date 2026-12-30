<?php
/**
 * Template for a single product.
 * Selected automatically by inc/product-view.php (nss_pv_template).
 *
 * @package nss-laptop-parts
 */
if ( ! defined( 'ABSPATH' ) ) exit;
nss_sp_open();
?>
<main id="primary" class="site-main nss-prod-main">
    <?php
    while ( have_posts() ) {
        the_post();
        nss_pv_render();
    }
    ?>
</main>
<?php
nss_sp_close();
