<?php
/**
 * Template for the homepage.
 * Selected automatically by inc/home-page.php (nss_home_template).
 *
 * @package nss-laptop-parts
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<main id="primary" class="site-main nss-home-main">
    <?php nss_home_render(); ?>
</main>
<?php
get_footer();
