<?php
/**
 * Functions used inside patterns/.
 */

defined('ABSPATH') || exit;

/**
 * Includes one pattern inside another, so a section like "Ściąga" lives in one file
 * but can show up both on the brewing guide page and on its own.
 */
function kavvusia_section(string $name): void {
    $path = get_theme_file_path('patterns/' . $name . '.php');

    if (file_exists($path)) {
        include $path;
    }
}

/**
 * URL of an image in the theme's assets/images folder.
 */
function kavvusia_img(string $file): string {
    return esc_url(get_theme_file_uri('assets/images/' . $file));
}
