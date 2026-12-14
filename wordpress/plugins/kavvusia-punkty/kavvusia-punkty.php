<?php
/**
 * Plugin Name:       Kavvusia Punkty
 * Description:       Program lojalnościowy dla WooCommerce: punkty za zrealizowane zamówienia, wymiana na jednorazowy kod rabatowy, saldo i historia w „Moim koncie”, ustawienia i ręczna korekta w panelu.
 * Version:           1.0.0
 * Requires at least: 6.6
 * Requires PHP:      8.0
 * Requires Plugins:  woocommerce
 * Author:            Zespół Kavvusia (PJATK, Zarządzanie Treścią)
 * License:           GPL-2.0-or-later
 * Text Domain:       kavvusia-punkty
 */

defined('ABSPATH') || exit;

define('KVP_VERSION', '1.0.0');
define('KVP_FILE', __FILE__);
define('KVP_DIR', plugin_dir_path(__FILE__));
define('KVP_URL', plugin_dir_url(__FILE__));

require_once KVP_DIR . 'includes/class-settings.php';
require_once KVP_DIR . 'includes/class-ledger.php';
require_once KVP_DIR . 'includes/class-earning.php';
require_once KVP_DIR . 'includes/class-rewards.php';
require_once KVP_DIR . 'includes/class-account.php';
require_once KVP_DIR . 'includes/class-admin.php';
require_once KVP_DIR . 'includes/class-frontend.php';
require_once KVP_DIR . 'includes/class-privacy.php';

add_action('plugins_loaded', function () {
    if (!class_exists('WooCommerce')) {
        add_action('admin_notices', function () {
            echo '<div class="notice notice-error"><p><strong>Kavvusia Punkty</strong> wymaga włączonej wtyczki WooCommerce.</p></div>';
        });
        return;
    }
    Kavvusia\Punkty\Ledger::maybe_upgrade();
    Kavvusia\Punkty\Settings::init();
    Kavvusia\Punkty\Admin::init();
    Kavvusia\Punkty\Privacy::init();
    if (!Kavvusia\Punkty\Settings::enabled()) {
        return; // program wyłączony: dane zostają, ale sklep działa bez punktów
    }
    Kavvusia\Punkty\Earning::init();
    Kavvusia\Punkty\Rewards::init();
    Kavvusia\Punkty\Account::init();
    Kavvusia\Punkty\Frontend::init();
});

register_activation_hook(__FILE__, function () {
    Kavvusia\Punkty\Ledger::install();
    Kavvusia\Punkty\Account::add_endpoint();
    flush_rewrite_rules();
});

register_deactivation_hook(__FILE__, function () {
    flush_rewrite_rules();
});

/* Zgodność z HPOS (nowa tabela zamówień) i blokowym koszykiem/kasą. */
add_action('before_woocommerce_init', function () {
    if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('cart_checkout_blocks', __FILE__, true);
    }
});
