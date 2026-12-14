<?php
/**
 * Theme CSS.
 *
 * Colours, fonts and spacing are defined in theme.json. These files cover what theme.json can't.
 * Order matters: a later file can override an earlier one.
 */

defined('ABSPATH') || exit;

function kavvusia_css_files(): array {
    return [
        'assets/css/01-base.css',
        'assets/css/02-header.css',
        'assets/css/03-footer.css',
        'assets/css/04-typography.css',
        'assets/css/05-sections.css',
        'assets/css/06-blog.css',
        'assets/css/07-cart-account.css',
        'assets/css/08-contact.css',
        'assets/css/09-blobs.css',
        'assets/css/10-shop.css',
        'assets/css/11-pages.css',
        'assets/css/12-mobile.css',
    ];
}

add_action('wp_enqueue_scripts', 'kavvusia_enqueue_styles');

function kavvusia_enqueue_styles(): void {
    foreach (kavvusia_css_files() as $file) {
        $handle = 'kavvusia-' . basename($file, '.css');

        // Use the file's modification time as the version, so browsers never keep a stale copy.
        $version = (string) filemtime(get_theme_file_path($file));

        wp_enqueue_style($handle, get_theme_file_uri($file), [], $version);
    }
}
