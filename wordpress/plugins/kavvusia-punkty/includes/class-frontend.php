<?php
namespace Kavvusia\Punkty;

defined('ABSPATH') || exit;

/**
 * Informacja o punktach na karcie produktu i na stronie potwierdzenia zamówienia.
 */
class Frontend {

    public static function init(): void {
        add_filter('render_block_woocommerce/add-to-cart-with-options', [__CLASS__, 'product_info'], 10, 2);
        add_filter('render_block_woocommerce/add-to-cart-form', [__CLASS__, 'product_info'], 10, 2);
        add_filter('render_block_woocommerce/order-confirmation-status', [__CLASS__, 'order_info'], 10, 2);
    }

    public static function product_info(string $html, array $block): string {
        $product = wc_get_product(get_the_ID());
        if (!$product || !$product->is_purchasable()) {
            return $html;
        }
        $price  = (float) wc_get_price_to_display($product, ['price' => $product->is_type('variable') ? $product->get_variation_price('min') : $product->get_price()]);
        $points = Settings::points_for($price);
        if ($points <= 0) {
            return $html;
        }
        if (is_user_logged_in()) {
            $txt = sprintf('%s%s do Twojego konta za ten produkt.', $product->is_type('variable') ? 'Od ' : '', Ledger::format($points));
            $txt = '<strong>' . esc_html($txt) . '</strong> <a href="' . esc_url(wc_get_account_endpoint_url(Account::ENDPOINT)) . '">Twoje punkty</a>';
        } else {
            $txt = esc_html(sprintf('Z kontem dostaniesz %s%s za ten produkt i wymienisz je na kod rabatowy.', $product->is_type('variable') ? 'od ' : '', Ledger::format($points)))
                . ' <a href="' . esc_url(wc_get_page_permalink('myaccount')) . '">Załóż konto</a>';
        }
        return $html . '<p class="kvp-info">' . $txt . '</p>';
    }

    public static function order_info(string $html, array $block): string {
        global $wp;
        $order_id = absint($wp->query_vars['order-received'] ?? 0);
        $order    = $order_id ? wc_get_order($order_id) : null;
        if (!$order || !$order->get_customer_id() || $order->get_customer_id() !== get_current_user_id()) {
            return $html;
        }
        $points = Earning::points_for_order($order);
        if ($points <= 0) {
            return $html;
        }
        return $html . '<p class="kvp-info">' . esc_html(sprintf('Za to zamówienie dostaniesz %s, gdy je zrealizujemy.', Ledger::format($points))) . '</p>';
    }
}
