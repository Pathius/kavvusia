<?php
namespace Kavvusia\Punkty;

defined('ABSPATH') || exit;

/**
 * Punkty w natywnym eksporcie i usuwaniu danych osobowych WordPressa (Narzędzia → Eksport/Usuń dane).
 */
class Privacy {

    public static function init(): void {
        add_filter('wp_privacy_personal_data_exporters', [__CLASS__, 'exporters']);
        add_filter('wp_privacy_personal_data_erasers', [__CLASS__, 'erasers']);
        add_action('deleted_user', fn($user_id) => Ledger::delete_user((int) $user_id));
    }

    public static function exporters(array $list): array {
        $list['kavvusia-punkty'] = ['exporter_friendly_name' => 'Punkty lojalnościowe', 'callback' => [__CLASS__, 'export']];
        return $list;
    }

    public static function erasers(array $list): array {
        $list['kavvusia-punkty'] = ['eraser_friendly_name' => 'Punkty lojalnościowe', 'callback' => [__CLASS__, 'erase']];
        return $list;
    }

    public static function export(string $email): array {
        $user = get_user_by('email', $email);
        $data = [];
        if ($user) {
            foreach (Ledger::history($user->ID, 1000) as $h) {
                $data[] = [
                    'group_id'    => 'kavvusia-punkty',
                    'group_label' => 'Punkty lojalnościowe',
                    'item_id'     => 'kvp-' . $h['id'],
                    'data'        => [
                        ['name' => 'Data', 'value' => $h['created_at']],
                        ['name' => 'Rodzaj', 'value' => Ledger::label($h['reason'])],
                        ['name' => 'Punkty', 'value' => (string) $h['points']],
                        ['name' => 'Opis', 'value' => $h['note']],
                    ],
                ];
            }
        }
        return ['data' => $data, 'done' => true];
    }

    public static function erase(string $email): array {
        $user = get_user_by('email', $email);
        $n = $user ? Ledger::delete_user($user->ID) : 0;
        return ['items_removed' => $n > 0, 'items_retained' => false, 'messages' => [], 'done' => true];
    }
}
