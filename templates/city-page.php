<?php
/**
 * Template for city repair pages and /laptop-repair-service/.
 * Selected automatically by inc/city-pages.php (nss_cp_template).
 *
 * @package nss-laptop-parts
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<main id="primary" class="site-main nss-rc-main">
    <?php nss_cp_render( nss_cp_current_key() ); ?>
</main>
<?php
get_footer();
