<?php
/**
 * Title: Do pobrania (repozytorium plików)
 * Slug: kavvusia/strona-do-pobrania
 * Categories: kavvusia-strony
 * Keywords: strona, układ
 * Description: Lista plików do pobrania z Download Monitor.
 * Block Types: core/post-content
 * Viewport Width: 1400
 */

defined('ABSPATH') || exit;
?>
<!-- wp:group {"align":"full","className":"kv-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kv-hero"><!-- wp:columns {"verticalAlignment":"center","align":"wide"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%"><!-- wp:woocommerce/breadcrumbs /-->
<!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size">Do pobrania</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-kv-lead"} -->
<p class="is-style-kv-lead">Ściągi, przepisy i karty do wydrukowania. Część materiałów jest dostępna po zalogowaniu na konto klienta.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","className":"kv-hero__art"} -->
<div class="wp-block-column is-vertically-aligned-center kv-hero__art"><!-- wp:image {"sizeSlug":"full","className":"is-style-kv-plamy-szalwia"} -->
<figure class="wp-block-image size-full is-style-kv-plamy-szalwia"><img src="<?php echo kavvusia_img('paczka.png'); ?>" alt="Paczka z kawą"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","className":"kv-section-tail","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kv-section-tail"><!-- wp:group {"align":"wide","className":"kv-downloads","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide kv-downloads"><!-- wp:shortcode -->
[downloads category="przepisy-i-sciagi" template="box" orderby="title" order="DESC"]
<!-- /wp:shortcode --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
