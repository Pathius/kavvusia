<?php
namespace Kavvusia\Punkty;

defined('ABSPATH') || exit;

/**
 * Zakładka „Punkty” w „Moim koncie” oraz dwa maile (naliczenie punktów, nowy kod).
 */
class Account {

    public const ENDPOINT = 'punkty';

    public static function init(): void {
        add_action('init', [__CLASS__, 'add_endpoint']);
        add_filter('woocommerce_get_query_vars', fn($vars) => $vars + [self::ENDPOINT => self::ENDPOINT]);
        add_filter('woocommerce_account_menu_items', [__CLASS__, 'menu']);
        add_filter('woocommerce_endpoint_' . self::ENDPOINT . '_title', fn() => 'Punkty');
        add_action('woocommerce_account_' . self::ENDPOINT . '_endpoint', [__CLASS__, 'render']);
        add_action('wp_enqueue_scripts', [__CLASS__, 'assets']);
    }

    public static function add_endpoint(): void {
        add_rewrite_endpoint(self::ENDPOINT, EP_ROOT | EP_PAGES);
    }

    public static function menu(array $items): array {
        $out = [];
        foreach ($items as $key => $label) {
            $out[$key] = $label;
            if ($key === 'orders') {
                $out[self::ENDPOINT] = 'Punkty';
            }
        }
        return isset($out[self::ENDPOINT]) ? $out : $out + [self::ENDPOINT => 'Punkty'];
    }

    public static function assets(): void {
        if (is_account_page() || is_product()) {
            wp_enqueue_style('kavvusia-punkty', KVP_URL . 'assets/punkty.css', [], (string) filemtime(KVP_DIR . 'assets/punkty.css'));
        }
    }

    public static function render(): void {
        $user_id = get_current_user_id();
        $balance = Ledger::balance($user_id);
        $rewards = Settings::rewards();
        $next    = null;
        foreach ($rewards as $r) {
            if ($r['points'] > $balance) {
                $next = $r;
                break;
            }
        }
        echo '<div class="kvp">';

        echo '<div class="kvp-balance"><span class="kvp-balance__label">Twoje saldo</span><strong class="kvp-balance__num' . ($balance < 0 ? ' is-negative' : '') . '">' . esc_html(Ledger::format($balance)) . '</strong>';
        echo '<p class="kvp-balance__how">' . esc_html(sprintf('Za każdą wydaną złotówkę dostajesz %s pkt. Punkty dopisujemy, gdy zamówienie zostanie zrealizowane.', wc_format_localized_decimal(Settings::rate()))) . '</p>';
        if ($balance < 0) {
            echo '<p class="kvp-alert">Saldo jest ujemne, bo zwróciłeś zamówienie, za które punkty były już wydane. Wymiana wróci, gdy saldo będzie dodatnie.</p>';
        } elseif ($next) {
            $pct = $next['points'] ? min(100, max(0, round($balance / $next['points'] * 100))) : 0;
            echo '<div class="kvp-progress" role="img" aria-label="' . esc_attr(sprintf('%d%% drogi do nagrody', $pct)) . '"><span style="width:' . (int) $pct . '%"></span></div>';
            echo '<p class="kvp-progress__txt">' . esc_html(sprintf('Brakuje %s do kodu na %s.', Ledger::format($next['points'] - $balance), html_entity_decode(wp_strip_all_tags(wc_price($next['value']))))) . '</p>';
        }
        echo '</div>';

        echo '<h2 class="kvp-h">Nagrody</h2><div class="kvp-rewards">';
        $token = wp_generate_password(12, false, false);
        foreach ($rewards as $r) {
            $can = $balance >= $r['points'];
            echo '<form method="post" class="kvp-reward' . ($can ? ' is-available' : '') . '">';
            echo '<strong class="kvp-reward__value">' . wp_kses_post(wc_price($r['value'])) . '</strong>';
            echo '<span class="kvp-reward__cost">' . esc_html(Ledger::format($r['points'])) . '</span>';
            wp_nonce_field(Rewards::ACTION);
            echo '<input type="hidden" name="action" value="' . esc_attr(Rewards::ACTION) . '"><input type="hidden" name="points" value="' . (int) $r['points'] . '"><input type="hidden" name="token" value="' . esc_attr(strtolower($token . $r['points'])) . '">';
            echo '<button type="submit" class="wp-element-button kvp-reward__btn"' . ($can ? '' : ' disabled') . '>' . ($can ? 'Wymień' : 'Za mało punktów') . '</button>';
            echo '</form>';
        }
        echo '</div>';
        echo '<p class="kvp-note">Kod jest jednorazowy, ważny ' . (int) Settings::coupon_days() . ' dni, działa tylko na Twoim koncie i nie łączy się z innymi kodami. To sklep demonstracyjny – punkty i kody działają tylko w nim.</p>';

        $coupons = Rewards::coupons($user_id);
        if ($coupons) {
            $labels = ['active' => 'aktywny', 'used' => 'wykorzystany', 'expired' => 'wygasł'];
            echo '<h2 class="kvp-h">Twoje kody</h2><table class="kvp-table shop_table"><thead><tr><th>Kod</th><th>Wartość</th><th>Ważny do</th><th>Status</th></tr></thead><tbody>';
            foreach ($coupons as $c) {
                echo '<tr><td><code>' . esc_html(strtoupper($c['code'])) . '</code></td><td>' . wp_kses_post(wc_price($c['amount'])) . '</td><td>' . esc_html($c['expires'] ? wc_format_datetime($c['expires']) : '—') . '</td><td><span class="kvp-status kvp-status--' . esc_attr($c['status']) . '">' . esc_html($labels[$c['status']]) . '</span></td></tr>';
            }
            echo '</tbody></table>';
        }

        $history = Ledger::history($user_id);
        echo '<h2 class="kvp-h">Historia</h2>';
        if (!$history) {
            echo '<p>Na razie pusto. Punkty pojawią się po pierwszym zrealizowanym zamówieniu.</p>';
        } else {
            echo '<table class="kvp-table shop_table"><thead><tr><th>Data</th><th>Co</th><th>Punkty</th></tr></thead><tbody>';
            foreach ($history as $h) {
                $date = get_date_from_gmt($h['created_at'], get_option('date_format'));
                echo '<tr><td>' . esc_html($date) . '</td><td>' . esc_html(Ledger::label($h['reason'])) . ($h['note'] ? '<br><small>' . esc_html($h['note']) . '</small>' : '') . '</td><td class="' . ((int) $h['points'] < 0 ? 'is-minus' : 'is-plus') . '">' . esc_html(Ledger::format((int) $h['points'], true)) . '</td></tr>';
            }
            echo '</tbody></table>';
        }
        echo '</div>';
    }

    /* ── maile (wygląd maili WooCommerce) ── */

    private static function send(int $user_id, string $subject, string $heading, string $body): void {
        $user = get_userdata($user_id);
        if (!$user || !function_exists('WC') || !WC()->mailer()) {
            return;
        }
        $mailer = WC()->mailer();
        $mailer->send($user->user_email, $subject, $mailer->wrap_message($heading, $body));
    }

    public static function mail_awarded(int $user_id, int $points, \WC_Order $order): void {
        $balance = Ledger::balance($user_id);
        $body  = '<p>' . esc_html(sprintf('Za zamówienie %s dopisaliśmy Ci %s. Masz teraz %s.', $order->get_order_number(), Ledger::format($points), Ledger::format($balance))) . '</p>';
        $body .= '<p><a href="' . esc_url(wc_get_account_endpoint_url(self::ENDPOINT)) . '">Zobacz punkty i nagrody</a></p>';
        $body .= '<p><small>Kavvusia to sklep demonstracyjny – punkty działają tylko w nim.</small></p>';
        self::send($user_id, sprintf('Masz %s za zamówienie %s', Ledger::format($points), $order->get_order_number()), 'Nowe punkty', $body);
    }

    public static function mail_coupon(int $user_id, string $code, array $reward): void {
        $value = html_entity_decode(wp_strip_all_tags(wc_price($reward['value'])));
        $body  = '<p>' . esc_html(sprintf('Wymieniłeś %s na kod rabatowy o wartości %s.', Ledger::format($reward['points']), $value)) . '</p>';
        $body .= '<p style="font-size:22px"><strong>' . esc_html($code) . '</strong></p>';
        $body .= '<p>' . esc_html(sprintf('Kod jest jednorazowy i ważny %d dni. Wpisz go w koszyku albo przy zamówieniu.', Settings::coupon_days())) . '</p>';
        self::send($user_id, 'Twój kod rabatowy: ' . $code, 'Kod rabatowy za punkty', $body);
    }
}
