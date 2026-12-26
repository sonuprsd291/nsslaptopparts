<?php
/**
 * Template for product search results.
 * Selected automatically by inc/part-search.php (nss_search_template).
 *
 * @package nss-laptop-parts
 */
if ( ! defined( 'ABSPATH' ) ) exit;
nss_sp_open();
?>
<main id="primary" class="site-main nss-home-main">
    <?php nss_search_render(); ?>
</main>
<?php
nss_sp_close();
