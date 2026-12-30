<?php
/**
 * Template for About us and Contact us.
 * Selected automatically by inc/company-pages.php (nss_co_template).
 *
 * @package nss-laptop-parts
 */
if ( ! defined( 'ABSPATH' ) ) exit;
nss_sp_open();
?>
<main id="primary" class="site-main nss-co-main">
    <?php
    if ( 'about' === nss_co_page() ) {
        nss_co_render_about();
    } else {
        nss_co_render_contact();
    }
    ?>
</main>
<?php
nss_sp_close();
