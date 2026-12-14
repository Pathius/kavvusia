<?php
namespace Kavvusia\Punkty;

defined('ABSPATH') || exit;

/**
 * Ustawienia programu (WooCommerce → Punkty lojalnościowe).
 */
class Settings {

    public const OPTION = 'kvp_settings';

    public const DEFAULTS = [
        'enabled'     => 'yes',
        'rate'        => '1',                 // punkty za każdą wydaną złotówkę
        'rewards'     => "100:10\n200:20\n400:45", // punkty:zł, jedna nagroda w wierszu
        'coupon_days' => '30',
    ];

    public static function init(): void {
        add_action('admin_init', [__CLASS__, 'register']);
    }

    public static function all(): array {
        $saved = get_option(self::OPTION, []);
        return wp_parse_args(is_array($saved) ? $saved : [], self::DEFAULTS);
    }

    public static function get(string $key): string {
        return (string) (self::all()[$key] ?? '');
    }

    public static function enabled(): bool {
        return self::get('enabled') === 'yes';
    }

    public static function rate(): float {
        return max(0, (float) str_replace(',', '.', self::get('rate')));
    }

    public static function coupon_days(): int {
        return max(1, (int) self::get('coupon_days'));
    }

    /** Nagrody posortowane rosnąco: [ ['points' => 100, 'value' => 10.0], … ] */
    public static function rewards(): array {
        $out = [];
        foreach (preg_split('/\R/', self::get('rewards')) as $line) {
            if (preg_match('/^\s*(\d+)\s*[:=]\s*(\d+(?:[.,]\d{1,2})?)\s*$/', $line, $m)) {
                $out[(int) $m[1]] = ['points' => (int) $m[1], 'value' => (float) str_replace(',', '.', $m[2])];
            }
        }
        ksort($out);
        return array_values(array_filter($out, fn($r) => $r['points'] > 0 && $r['value'] > 0));
    }

    /** Ile punktów da kwota (zaokrąglenie w dół do pełnego punktu). */
    public static function points_for(float $amount): int {
        return (int) floor(max(0, $amount) * self::rate() + 1e-9);
    }

    public static function register(): void {
        register_setting('kvp_settings', self::OPTION, [
            'type'              => 'array',
            'sanitize_callback' => [__CLASS__, 'sanitize'],
            'default'           => self::DEFAULTS,
        ]);
    }

    public static function sanitize($input): array {
        $input = is_array($input) ? $input : [];
        $rate  = (float) str_replace(',', '.', (string) ($input['rate'] ?? '1'));
        $lines = [];
        foreach (preg_split('/\R/', (string) ($input['rewards'] ?? '')) as $line) {
            if (preg_match('/^\s*(\d+)\s*[:=]\s*(\d+(?:[.,]\d{1,2})?)\s*$/', $line, $m) && (int) $m[1] > 0) {
                $lines[] = (int) $m[1] . ':' . str_replace(',', '.', $m[2]);
            }
        }
        if (!$lines) {
            add_settings_error(self::OPTION, 'kvp_rewards', 'Podaj co najmniej jedną nagrodę w formacie „punkty:zł”, np. 100:10. Zostawiono poprzednie nagrody.');
            $lines = preg_split('/\R/', self::get('rewards'));
        }
        return [
            'enabled'     => !empty($input['enabled']) ? 'yes' : 'no',
            'rate'        => (string) max(0, min(100, round($rate, 2))),
            'rewards'     => implode("\n", $lines),
            'coupon_days' => (string) max(1, min(365, (int) ($input['coupon_days'] ?? 30))),
        ];
    }
}
