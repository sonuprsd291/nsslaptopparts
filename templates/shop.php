<?php
/**
 * Template for the main shop page.
 * Selected automatically by inc/shop-page.php (nss_shop_template).
 *
 * @package nss-laptop-parts
 */
if ( ! defined( 'ABSPATH' ) ) exit;
nss_sp_open();
?>
<main id="primary" class="site-main nss-cat-main">
    <?php nss_shop_render(); ?>
</main>
<?php
nss_sp_close();
