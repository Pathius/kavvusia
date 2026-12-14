<?php
namespace Kavvusia\Punkty;

defined('ABSPATH') || exit;

/**
 * Wymiana punktów na kod rabatowy. Kod to zwykły kupon WooCommerce:
 * kwotowy na koszyk, jednorazowy, tylko dla e-maila właściciela, ważny N dni, nie łączy się z innymi kuponami.
 */
class Rewards {

    public const ACTION = 'kvp_redeem';

    public static function init(): void {
        add_action('template_redirect', [__CLASS__, 'handle']);
    }

    public static function handle(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || ($_POST['action'] ?? '') !== self::ACTION) { // phpcs:ignore
            return;
        }
        $back = wc_get_account_endpoint_url(Account::ENDPOINT);
        if (!is_user_logged_in()) {
            wp_safe_redirect(wc_get_page_permalink('myaccount'));
            exit;
        }
        if (!isset($_POST['_wpnonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), self::ACTION)) {
            wc_add_notice('Sesja wygasła. Odśwież stronę i spróbuj jeszcze raz.', 'error');
            wp_safe_redirect($back);
            exit;
        }
        $user_id = get_current_user_id();
        $points  = absint($_POST['points'] ?? 0);
        $token   = sanitize_key(wp_unslash($_POST['token'] ?? ''));

        $result = self::redeem($user_id, $points, $token);
        if (is_wp_error($result)) {
            wc_add_notice($result->get_error_message(), 'error');
        } elseif ($result === '') {
            // ten sam formularz wysłany drugi raz (podwójne kliknięcie) – kod już powstał, nic nie robimy
        } else {
            wc_add_notice(sprintf('Gotowe! Twój kod rabatowy: <strong>%s</strong>. Wpisz go w koszyku albo przy zamówieniu.', esc_html($result)), 'success');
        }
        wp_safe_redirect($back);
        exit;
    }

    /**
     * @return string|\WP_Error kod kuponu, pusty tekst przy powtórzonym żądaniu albo błąd
     */
    public static function redeem(int $user_id, int $points, string $token = '') {
        $reward = null;
        foreach (Settings::rewards() as $r) {
            if ($r['points'] === $points) {
                $reward = $r;
            }
        }
        if (!$reward) {
            return new \WP_Error('kvp_reward', 'Nie ma takiej nagrody.');
        }
        $user = get_userdata($user_id);
        if (!$user || !$user->user_email) {
            return new \WP_Error('kvp_user', 'Nie znaleźliśmy Twojego konta.');
        }
        if (!Ledger::lock($user_id)) {
            return new \WP_Error('kvp_busy', 'Właśnie przetwarzamy poprzednią wymianę. Spróbuj za chwilę.');
        }
        try {
            if ($token !== '') {
                $seen = (array) get_user_meta($user_id, '_kvp_tokens', true);
                if (in_array($token, $seen, true)) {
                    return '';
                }
            }
            $balance = Ledger::balance($user_id);
            if ($balance < 0) {
                return new \WP_Error('kvp_negative', 'Saldo punktów jest ujemne po zwrocie zamówienia. Wymiana będzie możliwa, gdy saldo wróci powyżej zera.');
            }
            if ($balance < $reward['points']) {
                return new \WP_Error('kvp_low', sprintf('Masz %s, a ta nagroda kosztuje %s.', Ledger::format($balance), Ledger::format($reward['points'])));
            }
            $code = self::create_coupon($user, $reward);
            if (is_wp_error($code)) {
                return $code;
            }
            Ledger::add($user_id, -$reward['points'], 'reward', [
                'coupon' => $code,
                'note'   => sprintf('Kod %s na %s', $code, html_entity_decode(wp_strip_all_tags(wc_price($reward['value'])))),
            ]);
            if ($token !== '') {
                $seen[] = $token;
                update_user_meta($user_id, '_kvp_tokens', array_slice(array_filter($seen), -20));
            }
        } finally {
            Ledger::unlock($user_id);
        }
        Account::mail_coupon($user_id, $code, $reward);
        return $code;
    }

    /** @return string|\WP_Error */
    private static function create_coupon(\WP_User $user, array $reward) {
        do {
            $code = 'KVP-' . strtoupper(wp_generate_password(6, false, false));
        } while (wc_get_coupon_id_by_code($code));

        $coupon = new \WC_Coupon();
        $coupon->set_code($code);
        $coupon->set_description(sprintf('Kavvusia Punkty: %d pkt, klient #%d', $reward['points'], $user->ID));
        $coupon->set_discount_type('fixed_cart');
        $coupon->set_amount($reward['value']);
        $coupon->set_individual_use(true);           // nie łączy się z innymi kuponami
        $coupon->set_usage_limit(1);
        $coupon->set_usage_limit_per_user(1);
        $coupon->set_email_restrictions([$user->user_email]);
        $coupon->set_date_expires(time() + Settings::coupon_days() * DAY_IN_SECONDS);
        $coupon->update_meta_data('_kvp_user', $user->ID);
        $coupon->update_meta_data('_kvp_points', $reward['points']);
        $id = $coupon->save();
        return $id ? $code : new \WP_Error('kvp_coupon', 'Nie udało się utworzyć kodu. Punkty nie zostały pobrane.');
    }

    /** Kupony klienta z programu punktowego. */
    public static function coupons(int $user_id): array {
        $ids = get_posts([
            'post_type'   => 'shop_coupon',
            'post_status' => 'publish',
            'numberposts' => 20,
            'fields'      => 'ids',
            'meta_key'    => '_kvp_user', // phpcs:ignore
            'meta_value'  => $user_id,    // phpcs:ignore
            'orderby'     => 'ID',
            'order'       => 'DESC',
        ]);
        $out = [];
        foreach ($ids as $id) {
            $c = new \WC_Coupon($id);
            $expires = $c->get_date_expires();
            $used    = $c->get_usage_count() >= max(1, (int) $c->get_usage_limit());
            $expired = $expires && $expires->getTimestamp() < time();
            $out[] = [
                'code'    => $c->get_code(),
                'amount'  => (float) $c->get_amount(),
                'expires' => $expires,
                'status'  => $used ? 'used' : ($expired ? 'expired' : 'active'),
            ];
        }
        return $out;
    }
}
