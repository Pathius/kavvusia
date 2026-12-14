<?php
/**
 * Templates and patterns are plain block HTML, so links in them are written as "/sklep/"
 * and images as "/wp-content/themes/kavvusia/...". That only works when WordPress sits
 * at the domain root. If it's installed in a subfolder (like on our hosting),
 * prefix those paths with the subfolder when the block is rendered.
 */

defined('ABSPATH') || exit;

add_filter('render_block', 'kavvusia_fix_root_paths');

function kavvusia_fix_root_paths(string $html): string {
    $home = rtrim((string) wp_parse_url(home_url(), PHP_URL_PATH), '/');
    $site = rtrim((string) wp_parse_url(site_url(), PHP_URL_PATH), '/');

    // WordPress is at the root, nothing to do.
    if ($home === '' && $site === '') {
        return $html;
    }

    return preg_replace_callback('#\b(href|src)="(/[^/"][^"]*|/)"#', function ($m) use ($home, $site) {
        $path = $m[2];

        // Already prefixed (inner blocks are rendered before their parents).
        if (($home !== '' && str_starts_with($path, $home . '/')) || ($site !== '' && str_starts_with($path, $site . '/'))) {
            return $m[0];
        }

        // Files from wp-content live under the WordPress folder, pages under the home URL.
        $prefix = str_starts_with($path, '/wp-content/') ? $site : $home;

        return $m[1] . '="' . $prefix . $path . '"';
    }, $html);
}
