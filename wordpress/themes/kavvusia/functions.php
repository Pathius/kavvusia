<?php
/**
 * Kavvusia theme
 *
 * This file only loads the rest. Each file in inc/ handles one thing.
 */

defined('ABSPATH') || exit;

$kavvusia_inc = get_template_directory() . '/inc/';

require $kavvusia_inc . 'setup.php';        // theme supports, pattern categories
require $kavvusia_inc . 'assets.php';       // CSS files
require $kavvusia_inc . 'block-styles.php'; // extra block styles for the editor
require $kavvusia_inc . 'woocommerce.php';  // small WooCommerce tweaks
require $kavvusia_inc . 'branding.php';     // default logo and site icon
require $kavvusia_inc . 'helpers.php';      // functions used in patterns
require $kavvusia_inc . 'urls.php';         // links and images when WordPress is in a subfolder
