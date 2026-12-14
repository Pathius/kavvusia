<?php
namespace Kavvusia\Punkty;

defined('ABSPATH') || exit;

/**
 * Panel: ustawienia programu, salda klientów, punkty przy użytkowniku (z ręczną korektą) i przy zamówieniu.
 * Dostęp: uprawnienie manage_woocommerce (Administrator i Kierownik sklepu).
 */
class Admin {

    public const CAP = 'manage_woocommerce';

    public static function init(): void {
        add_action('admin_menu', [__CLASS__, 'menu'], 60);
        add_action('show_user_profile', [__CLASS__, 'user_box']);
        add_action('edit_user_profile', [__CLASS__, 'user_box']);
        add_action('personal_options_update', [__CLASS__, 'user_save']);
        add_action('edit_user_profile_update', [__CLASS__, 'user_save']);
        add_action('add_meta_boxes', [__CLASS__, 'order_box']);
        add_filter('manage_users_columns', [__CLASS__, 'users_column']);
        add_filter('manage_users_custom_column', [__CLASS__, 'users_column_value'], 10, 3);
        add_filter('option_page_capability_kvp_settings', fn() => self::CAP);
    }

    public static function menu(): void {
        add_submenu_page('woocommerce', 'Punkty lojalnościowe', 'Punkty lojalnościowe', self::CAP, 'kavvusia-punkty', [__CLASS__, 'page']);
    }

    public static function page(): void {
        if (!current_user_can(self::CAP)) {
            wp_die('Brak uprawnień.');
        }
        $s = Settings::all();
        echo '<div class="wrap"><h1>Punkty lojalnościowe</h1>';
        settings_errors(Settings::OPTION);
        echo '<form method="post" action="options.php">';
        settings_fields('kvp_settings');
        $name = Settings::OPTION;
        echo '<table class="form-table" role="presentation"><tbody>';
        echo '<tr><th scope="row">Program</th><td><label><input type="checkbox" name="' . esc_attr($name) . '[enabled]" value="1"' . checked($s['enabled'], 'yes', false) . '> Włączony</label><p class="description">Po wyłączeniu punkty i kody zostają w bazie, ale klient ich nie widzi i nie zbiera nowych.</p></td></tr>';
        echo '<tr><th scope="row"><label for="kvp-rate">Punkty za 1 zł</label></th><td><input id="kvp-rate" type="number" min="0" max="100" step="0.01" name="' . esc_attr($name) . '[rate]" value="' . esc_attr($s['rate']) . '" class="small-text"><p class="description">Liczone od wartości produktów po rabatach, bez wysyłki. Zaokrąglamy w dół.</p></td></tr>';
        echo '<tr><th scope="row"><label for="kvp-rewards">Nagrody</label></th><td><textarea id="kvp-rewards" rows="5" cols="30" name="' . esc_attr($name) . '[rewards]">' . esc_textarea($s['rewards']) . '</textarea><p class="description">Jedna nagroda w wierszu: <code>punkty:zł</code>, np. <code>100:10</code> = 100 punktów za kod na 10 zł.</p></td></tr>';
        echo '<tr><th scope="row"><label for="kvp-days">Ważność kodu (dni)</label></th><td><input id="kvp-days" type="number" min="1" max="365" name="' . esc_attr($name) . '[coupon_days]" value="' . esc_attr($s['coupon_days']) . '" class="small-text"></td></tr>';
        echo '</tbody></table>';
        submit_button('Zapisz ustawienia');
        echo '</form>';

        echo '<h2>Salda klientów</h2>';
        $rows = Ledger::top_balances(50);
        if (!$rows) {
            echo '<p>Nikt jeszcze nie ma punktów.</p>';
        } else {
            echo '<table class="widefat striped" style="max-width:720px"><thead><tr><th>Klient</th><th>Saldo</th><th>Ostatnia zmiana</th></tr></thead><tbody>';
            foreach ($rows as $r) {
                $u = get_userdata((int) $r['user_id']);
                $name = $u ? $u->display_name . ' (' . $u->user_email . ')' : '#' . (int) $r['user_id'];
                echo '<tr><td><a href="' . esc_url(get_edit_user_link((int) $r['user_id']) . '#kvp') . '">' . esc_html($name) . '</a></td><td><strong>' . esc_html(Ledger::format((int) $r['balance'])) . '</strong></td><td>' . esc_html(get_date_from_gmt($r['last'], 'Y-m-d H:i')) . '</td></tr>';
            }
            echo '</tbody></table>';
        }
        echo '</div>';
    }

    /* ── profil użytkownika ── */

    public static function user_box(\WP_User $user): void {
        if (!current_user_can(self::CAP)) {
            return;
        }
        echo '<h2 id="kvp">Punkty lojalnościowe</h2><table class="form-table" role="presentation"><tbody>';
        echo '<tr><th>Saldo</th><td><strong style="font-size:16px">' . esc_html(Ledger::format(Ledger::balance($user->ID))) . '</strong></td></tr>';
        echo '<tr><th><label for="kvp-adjust">Korekta</label></th><td>';
        wp_nonce_field('kvp_adjust_' . $user->ID, 'kvp_adjust_nonce');
        echo '<input id="kvp-adjust" type="number" step="1" name="kvp_adjust" class="small-text" placeholder="np. 50 albo -20"> ';
        echo '<input type="text" name="kvp_adjust_note" class="regular-text" placeholder="Powód (wymagany)" maxlength="200">';
        echo '<p class="description">Dodatnia liczba dodaje punkty, ujemna odejmuje. Zapisujemy, kto i dlaczego zrobił korektę.</p></td></tr>';
        $history = Ledger::history($user->ID, 20);
        if ($history) {
            echo '<tr><th>Historia</th><td><table class="widefat striped" style="max-width:720px"><thead><tr><th>Data</th><th>Co</th><th>Punkty</th><th>Kto</th></tr></thead><tbody>';
            foreach ($history as $h) {
                $by = (int) $h['created_by'] ? get_userdata((int) $h['created_by']) : null;
                echo '<tr><td>' . esc_html(get_date_from_gmt($h['created_at'], 'Y-m-d H:i')) . '</td><td>' . esc_html(Ledger::label($h['reason']) . ($h['note'] ? ': ' . $h['note'] : '')) . '</td><td>' . esc_html(Ledger::format((int) $h['points'], true)) . '</td><td>' . esc_html($by ? $by->display_name : 'system') . '</td></tr>';
            }
            echo '</tbody></table></td></tr>';
        }
        echo '</tbody></table>';
    }

    public static function user_save(int $user_id): void {
        if (!current_user_can(self::CAP) || empty($_POST['kvp_adjust'])) { // phpcs:ignore
            return;
        }
        if (!isset($_POST['kvp_adjust_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['kvp_adjust_nonce'])), 'kvp_adjust_' . $user_id)) {
            return;
        }
        $points = (int) $_POST['kvp_adjust'];
        $note   = sanitize_text_field(wp_unslash($_POST['kvp_adjust_note'] ?? ''));
        if (!$points || $note === '' || abs($points) > 100000) {
            add_action('user_profile_update_errors', function (\WP_Error $errors) {
                $errors->add('kvp_adjust', '<strong>Punkty:</strong> korekta wymaga liczby różnej od zera i powodu. Punkty nie zostały zmienione.');
            });
            return;
        }
        if (Ledger::lock($user_id)) {
            Ledger::add($user_id, $points, 'manual', ['note' => $note, 'created_by' => get_current_user_id()]);
            Ledger::unlock($user_id);
        }
    }

    public static function users_column(array $cols): array {
        if (current_user_can(self::CAP)) {
            $cols['kvp_points'] = 'Punkty';
        }
        return $cols;
    }

    public static function users_column_value($value, string $col, int $user_id) {
        return $col === 'kvp_points' ? esc_html(Ledger::format(Ledger::balance($user_id))) : $value;
    }

    /* ── zamówienie ── */

    public static function order_box(): void {
        $screen = function_exists('wc_get_page_screen_id') ? wc_get_page_screen_id('shop-order') : 'shop_order';
        add_meta_box('kvp-order', 'Punkty lojalnościowe', [__CLASS__, 'order_box_render'], $screen, 'side', 'default');
    }

    public static function order_box_render($post_or_order): void {
        $order = $post_or_order instanceof \WC_Order ? $post_or_order : wc_get_order($post_or_order->ID);
        if (!$order) {
            return;
        }
        if (!$order->get_customer_id()) {
            echo '<p>Zamówienie gościa – bez punktów.</p>';
            return;
        }
        $given   = Ledger::order_sum($order->get_id(), ['order']);
        $revoked = Ledger::order_sum($order->get_id(), ['refund', 'cancel']);
        if ($given) {
            echo '<p>Naliczono: <strong>' . esc_html(Ledger::format($given)) . '</strong></p>';
            if ($revoked) {
                echo '<p>Cofnięto: <strong>' . esc_html(Ledger::format(abs($revoked))) . '</strong></p>';
            }
        } else {
            echo '<p>Po zmianie statusu na „Zrealizowane” klient dostanie <strong>' . esc_html(Ledger::format(Earning::points_for_order($order))) . '</strong>.</p>';
        }
        echo '<p><a href="' . esc_url(get_edit_user_link($order->get_customer_id()) . '#kvp') . '">Saldo klienta: ' . esc_html(Ledger::format(Ledger::balance($order->get_customer_id()))) . '</a></p>';
    }
}
