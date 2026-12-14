<?php
/**
 * Small WooCommerce tweaks. The shop itself is built from standard WooCommerce blocks,
 * this file only changes some labels and the breadcrumbs.
 * The loyalty programme lives in the separate Kavvusia Punkty plugin.
 */

defined('ABSPATH') || exit;

add_filter('woocommerce_product_add_to_cart_text', 'kavvusia_add_to_cart_text', 10, 2);

/**
 * Shorter button labels on product cards.
 * Coffee has variations (weight, grind), so the customer has to pick them first.
 */
function kavvusia_add_to_cart_text(string $text, $product): string {
    if (!$product) {
        return $text;
    }

    if ($product->is_type('variable')) {
        return 'Wybierz';
    }

    if ($product->is_purchasable() && $product->is_in_stock()) {
        return 'Do koszyka';
    }

    return $text;
}

add_filter('woocommerce_breadcrumb_defaults', 'kavvusia_breadcrumbs');

/**
 * Breadcrumbs like "Start / Sklep / Kawy".
 */
function kavvusia_breadcrumbs(array $args): array {
    $args['home']        = 'Start';
    $args['delimiter']   = '<span class="kv-crumbs__sep">/</span>';
    $args['wrap_before'] = '<nav class="woocommerce-breadcrumb kv-crumbs" aria-label="Okruszki">';

    return $args;
}
