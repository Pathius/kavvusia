<?php
namespace Kavvusia\Punkty;

defined('ABSPATH') || exit;

/**
 * Księga punktów. Każda zmiana to osobny wiersz w tabeli {prefiks}kavvusia_points,
 * a saldo klienta to suma jego wpisów – nic nie nadpisujemy, więc historia zawsze się zgadza.
 */
class Ledger {

    public const DB_VERSION = '1';

    public const REASONS = [
        'order'   => 'Zamówienie',
        'refund'  => 'Zwrot',
        'cancel'  => 'Anulowanie',
        'reward'  => 'Wymiana na kod',
        'manual'  => 'Korekta',
    ];

    public static function table(): string {
        global $wpdb;
        return $wpdb->prefix . 'kavvusia_points';
    }

    public static function install(): void {
        global $wpdb;
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        $table   = self::table();
        $collate = $wpdb->get_charset_collate();
        dbDelta("CREATE TABLE {$table} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            user_id bigint(20) unsigned NOT NULL,
            points int(11) NOT NULL,
            reason varchar(20) NOT NULL,
            note varchar(255) NOT NULL DEFAULT '',
            order_id bigint(20) unsigned NOT NULL DEFAULT 0,
            coupon varchar(40) NOT NULL DEFAULT '',
            created_by bigint(20) unsigned NOT NULL DEFAULT 0,
            created_at datetime NOT NULL,
            PRIMARY KEY  (id),
            KEY user_id (user_id),
            KEY order_id (order_id)
        ) {$collate};");
        update_option('kvp_db_version', self::DB_VERSION);
    }

    public static function maybe_upgrade(): void {
        if (get_option('kvp_db_version') !== self::DB_VERSION) {
            self::install();
        }
    }

    public static function add(int $user_id, int $points, string $reason, array $extra = []): int {
        global $wpdb;
        if (!$user_id || !$points || !isset(self::REASONS[$reason])) {
            return 0;
        }
        $wpdb->insert(self::table(), [
            'user_id'    => $user_id,
            'points'     => $points,
            'reason'     => $reason,
            'note'       => mb_substr(sanitize_text_field($extra['note'] ?? ''), 0, 255),
            'order_id'   => (int) ($extra['order_id'] ?? 0),
            'coupon'     => sanitize_text_field($extra['coupon'] ?? ''),
            'created_by' => (int) ($extra['created_by'] ?? 0),
            'created_at' => current_time('mysql', true),
        ], ['%d', '%d', '%s', '%s', '%d', '%s', '%d', '%s']);
        do_action('kvp_points_changed', $user_id, $points, $reason, $extra);
        return (int) $wpdb->insert_id;
    }

    public static function balance(int $user_id): int {
        global $wpdb;
        return (int) $wpdb->get_var($wpdb->prepare('SELECT COALESCE(SUM(points),0) FROM ' . self::table() . ' WHERE user_id = %d', $user_id));
    }

    public static function history(int $user_id, int $limit = 50): array {
        global $wpdb;
        return $wpdb->get_results($wpdb->prepare('SELECT * FROM ' . self::table() . ' WHERE user_id = %d ORDER BY id DESC LIMIT %d', $user_id, $limit), ARRAY_A) ?: [];
    }

    /** Suma punktów danego rodzaju dla zamówienia (np. ile przyznano i ile już cofnięto). */
    public static function order_sum(int $order_id, array $reasons): int {
        global $wpdb;
        $in = implode(',', array_fill(0, count($reasons), '%s'));
        return (int) $wpdb->get_var($wpdb->prepare('SELECT COALESCE(SUM(points),0) FROM ' . self::table() . " WHERE order_id = %d AND reason IN ($in)", $order_id, ...$reasons));
    }

    /** Klienci z saldem – do tabeli w panelu. */
    public static function top_balances(int $limit = 20): array {
        global $wpdb;
        return $wpdb->get_results($wpdb->prepare('SELECT user_id, SUM(points) AS balance, MAX(created_at) AS last FROM ' . self::table() . ' GROUP BY user_id ORDER BY balance DESC LIMIT %d', $limit), ARRAY_A) ?: [];
    }

    public static function delete_user(int $user_id): int {
        global $wpdb;
        return (int) $wpdb->delete(self::table(), ['user_id' => $user_id], ['%d']);
    }

    /**
     * Blokada na czas operacji na punktach jednego klienta (MySQL GET_LOCK),
     * żeby dwa szybkie kliknięcia albo dwie karty nie wydały tych samych punktów dwa razy.
     */
    public static function lock(int $user_id): bool {
        global $wpdb;
        return (int) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 5)', 'kvp_user_' . $user_id)) === 1;
    }

    public static function unlock(int $user_id): void {
        global $wpdb;
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', 'kvp_user_' . $user_id));
    }

    public static function label(string $reason): string {
        return self::REASONS[$reason] ?? $reason;
    }

    public static function format(int $points, bool $sign = false): string {
        $n = number_format_i18n(abs($points));
        $prefix = $sign ? ($points > 0 ? '+' : ($points < 0 ? '−' : '')) : ($points < 0 ? '−' : '');
        return $prefix . $n . ' pkt';
    }
}
