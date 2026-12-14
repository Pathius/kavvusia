<?php
/**
 * When the theme is activated, set the logo and site icon from the theme files
 * so the shop looks right straight away. Anything already set by hand is left alone.
 */

defined('ABSPATH') || exit;

add_action('after_switch_theme', 'kavvusia_default_branding');

function kavvusia_default_branding(): void {
    if (!get_option('site_logo')) {
        $logo = kavvusia_import_image('logo-poziome.png', 'Logo Kavvusia');
        if ($logo) {
            update_option('site_logo', $logo);
        }
    }

    if (!get_option('site_icon')) {
        $icon = kavvusia_import_image('ikona.png', 'Ikona Kavvusia');
        if ($icon) {
            update_option('site_icon', $icon);
        }
    }
}

/**
 * Copies an image from assets/images into the media library and returns its ID.
 * If it was imported before (tracked with the _kv_source meta), returns the existing one.
 */
function kavvusia_import_image(string $file, string $title): int {
    $existing = get_posts([
        'post_type'   => 'attachment',
        'meta_key'    => '_kv_source',
        'meta_value'  => $file,
        'numberposts' => 1,
        'fields'      => 'ids',
    ]);

    if ($existing) {
        return (int) $existing[0];
    }

    // The upload functions are only loaded in wp-admin, so include them manually.
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    // media_handle_sideload moves the file, so give it a copy instead of the theme original.
    $tmp = wp_tempnam($file);
    copy(get_theme_file_path('assets/images/' . $file), $tmp);

    $id = media_handle_sideload(['name' => $file, 'tmp_name' => $tmp], 0, $title);

    if (is_wp_error($id)) {
        return 0;
    }

    update_post_meta($id, '_kv_source', $file);
    update_post_meta($id, '_wp_attachment_image_alt', 'Kavvusia');

    return (int) $id;
}
