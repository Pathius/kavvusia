<?php
/**
 * Basic theme setup.
 */

defined('ABSPATH') || exit;

add_action('after_setup_theme', 'kavvusia_setup');

function kavvusia_setup(): void {
    // Without this WooCommerce treats the theme as unsupported and falls back to its own templates.
    add_theme_support('woocommerce');

    // Load the same CSS in the editor so it looks like the real site.
    add_theme_support('editor-styles');
    add_editor_style(kavvusia_css_files());

    // Hide the core WordPress patterns, editors only see ours.
    remove_theme_support('core-block-patterns');
}

add_action('init', 'kavvusia_pattern_categories');

function kavvusia_pattern_categories(): void {
    register_block_pattern_category('kavvusia-sekcje', [
        'label'       => 'Kavvusia: sekcje',
        'description' => 'Gotowe sekcje do wstawienia na dowolną stronę.',
    ]);

    register_block_pattern_category('kavvusia-strony', [
        'label'       => 'Kavvusia: całe strony',
        'description' => 'Kompletne układy stron sklepu.',
    ]);
}
