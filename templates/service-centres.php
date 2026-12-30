<?php
/**
 * Template for the NSS Laptop Service Centres page.
 * Selected automatically by inc/service-centres.php (nss_sc_template).
 *
 * @package nss-laptop-parts
 */
if ( ! defined( 'ABSPATH' ) ) exit;
nss_sp_open();
?>
<main id="primary" class="site-main nss-sc-main">
    <?php nss_sc_render(); ?>
</main>
<?php
nss_sp_close();
