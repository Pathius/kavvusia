<?php
namespace Kavvusia\Punkty;

defined('ABSPATH') || exit;

/**
 * Naliczanie i cofanie punktów na podstawie statusów zamówień WooCommerce.
 *
 * - „Zrealizowane” → klient z kontem dostaje punkty od wartości produktów po rabatach (bez wysyłki), raz na zamówienie.
 * - zwrot częściowy → odejmujemy punkty od zwróconej kwoty produktów,
 * - „Zwrócone” albo „Anulowane” → odejmujemy wszystko, co jeszcze zostało z tego zamówienia.
 * Saldo może zejść poniżej zera (gdy klient zdążył wydać punkty) – wtedy wymiana jest zablokowana do wyrównania.
 */
class Earning {

    public static function init(): void {
        add_action('woocommerce_order_status_completed', [__CLASS__, 'award']);
        add_action('woocommerce_order_refunded', [__CLASS__, 'partial_refund'], 10, 2);
        add_action('woocommerce_order_status_refunded', [__CLASS__, 'revoke_refunded']);
        add_action('woocommerce_order_status_cancelled', [__CLASS__, 'revoke_cancelled']);
    }

    /** Kwota, od której liczymy punkty: produkty po rabatach, bez wysyłki i podatku. */
    public static function base_amount(\WC_Order $order): float {
        $sum = 0.0;
        foreach ($order->get_items('line_item') as $item) {
            $sum += (float) $item->get_total();
        }
        return max(0, $sum);
    }

    public static function points_for_order(\WC_Order $order): int {
        return Settings::points_for(self::base_amount($order));
    }

    public static function award(int $order_id): void {
        $order = wc_get_order($order_id);
        if (!$order || !$order->get_customer_id() || $order instanceof \WC_Order_Refund) {
            return;
        }
        $user_id = (int) $order->get_customer_id();
        if (!Ledger::lock($user_id)) {
            return;
        }
        try {
            // raz na zamówienie – nawet gdy status zmieni się kilka razy tam i z powrotem
            if (Ledger::order_sum($order_id, ['order']) !== 0) {
                return;
            }
            $points = self::points_for_order($order);
            if ($points <= 0) {
                return;
            }
            Ledger::add($user_id, $points, 'order', ['order_id' => $order_id, 'note' => 'Zamówienie ' . $order->get_order_number()]);
            $order->add_order_note(sprintf('Kavvusia Punkty: naliczono %s.', Ledger::format($points)));
        } finally {
            Ledger::unlock($user_id);
        }
        Account::mail_awarded($user_id, $points, $order);
    }

    /** Ile jeszcze można cofnąć z tego zamówienia (przyznane minus już cofnięte). */
    private static function remaining(int $order_id): int {
        return max(0, Ledger::order_sum($order_id, ['order']) + Ledger::order_sum($order_id, ['refund', 'cancel']));
    }

    public static function partial_refund(int $order_id, int $refund_id): void {
        $order  = wc_get_order($order_id);
        $refund = wc_get_order($refund_id);
        if (!$order || !$refund || !$order->get_customer_id()) {
            return;
        }
        if ($order->get_status() === 'refunded') {
            return; // pełny zwrot obsłuży revoke_refunded()
        }
        $amount = 0.0;
        foreach ($refund->get_items('line_item') as $item) {
            $amount += abs((float) $item->get_total());
        }
        if ($amount <= 0) {
            // zwrot „kwotowy” bez wskazania produktów: proporcjonalnie do wartości produktów w zamówieniu
            $total = (float) $order->get_total();
            $amount = $total > 0 ? abs((float) $refund->get_amount()) * self::base_amount($order) / $total : 0;
        }
        self::revoke($order, min(self::remaining($order_id), Settings::points_for($amount)), 'refund', 'Częściowy zwrot');
    }

    public static function revoke_refunded(int $order_id): void {
        $order = wc_get_order($order_id);
        if ($order) {
            self::revoke($order, self::remaining($order_id), 'refund', 'Zwrot zamówienia');
        }
    }

    public static function revoke_cancelled(int $order_id): void {
        $order = wc_get_order($order_id);
        if ($order) {
            self::revoke($order, self::remaining($order_id), 'cancel', 'Anulowanie zamówienia');
        }
    }

    private static function revoke(\WC_Order $order, int $points, string $reason, string $label): void {
        $user_id = (int) $order->get_customer_id();
        if (!$user_id || $points <= 0 || !Ledger::lock($user_id)) {
            return;
        }
        try {
            $points = min($points, self::remaining($order->get_id())); // ponownie, już pod blokadą
            if ($points <= 0) {
                return;
            }
            Ledger::add($user_id, -$points, $reason, ['order_id' => $order->get_id(), 'note' => $label . ' ' . $order->get_order_number()]);
            $order->add_order_note(sprintf('Kavvusia Punkty: odjęto %s (%s).', Ledger::format($points), mb_strtolower($label)));
        } finally {
            Ledger::unlock($user_id);
        }
    }
}
