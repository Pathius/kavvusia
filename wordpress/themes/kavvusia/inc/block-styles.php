<?php
/**
 * Block styles the editor can pick in the "Styles" panel.
 * Each style is styled in CSS under the is-style-<name> class.
 */

defined('ABSPATH') || exit;

add_action('init', 'kavvusia_block_styles');

function kavvusia_block_styles(): void {
    $styles = [
        'core/image' => [
            'kv-plamy-szalwia' => 'Plamy: szałwia + lawenda',
            'kv-plamy-maslo'   => 'Plamy: masło + łosoś',
            'kv-plamy-losos'   => 'Plamy: łosoś + lawenda',
            'kv-plamy-mieta'   => 'Plamy: mięta + masło',
            'kv-plamy-lawenda' => 'Plamy: lawenda + masło',
            'kv-plamy-trzy'    => 'Plamy: trzy kolory (hero)',
            'kv-plama-jedna'   => 'Jedna plama (kafelek)',
        ],
        'core/group' => [
            'kv-panel'        => 'Panel (biały, ramka)',
            'kv-panel-peach'  => 'Panel brzoskwiniowy',
            'kv-sekcja'       => 'Sekcja (duże odstępy)',
            'kv-sekcja-biala' => 'Sekcja biała z liniami',
            'kv-plama'        => 'Pomarańczowa plama (boks)',
            'kv-karta'        => 'Karta wpisu (blog)',
        ],
        'core/button' => [
            'kv-chip'      => 'Chip (mały, w ramce)',
            'kv-pomarancz' => 'Pomarańczowy',
        ],
        'core/paragraph' => [
            'kv-num'    => 'Etykieta (czarna pigułka)',
            'kv-notka'  => 'Notka (żółta ramka)',
            'kv-lead'   => 'Wstęp (większy)',
            'kv-avatar' => 'Awatar (kółko z literą)',
        ],
        'core/table'      => ['kv-sciaga' => 'Ściąga (bez ramek)'],
        'core/columns'    => ['kv-odwrocone' => 'Obraz po prawej (na komputerze)'],
        'core/categories' => ['kv-chipy' => 'Chipy'],
    ];

    foreach ($styles as $block => $list) {
        foreach ($list as $name => $label) {
            register_block_style($block, ['name' => $name, 'label' => $label]);
        }
    }
}
