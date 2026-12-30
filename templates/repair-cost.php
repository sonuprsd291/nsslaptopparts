<?php
/**
 * Template for brand repair-cost pages and the repair-cost hub.
 * Selected automatically by inc/repair-cost.php (nss_rc_template).
 *
 * @package nss-laptop-parts
 */
if ( ! defined( 'ABSPATH' ) ) exit;
nss_sp_open();
?>
<main id="primary" class="site-main nss-rc-main">
    <?php nss_rc_render( nss_rc_current_key() ); ?>
</main>
<?php
nss_sp_close();
