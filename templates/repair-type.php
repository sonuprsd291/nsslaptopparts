<?php
/**
 * Template for repair-by-problem price pages (/laptop-hinge/, /laptop-fan/ ...).
 * Selected automatically by inc/repair-types.php (nss_rt_template).
 *
 * @package nss-laptop-parts
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<main id="primary" class="site-main nss-rc-main">
    <?php nss_rt_render( get_queried_object() ); ?>
</main>
<?php
get_footer();
