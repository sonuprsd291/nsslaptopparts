<?php
/**
 * Template for product search results.
 * Selected automatically by inc/part-search.php (nss_search_template).
 *
 * @package nss-laptop-parts
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<main id="primary" class="site-main nss-home-main">
    <?php nss_search_render(); ?>
</main>
<?php
get_footer();
