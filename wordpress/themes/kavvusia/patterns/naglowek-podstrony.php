<?php
/**
 * Title: Nagłówek podstrony (tytuł + ilustracja)
 * Slug: kavvusia/naglowek-podstrony
 * Categories: kavvusia-sekcje
 * Keywords: hero, nagłówek, tytuł
 * Viewport Width: 1400
 */

defined('ABSPATH') || exit;
?>
<!-- wp:group {"align":"full","className":"kv-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kv-hero"><!-- wp:columns {"verticalAlignment":"center","align":"wide"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%"><!-- wp:woocommerce/breadcrumbs /-->
<!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size">Tytuł strony</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-kv-lead"} -->
<p class="is-style-kv-lead">Krótki wstęp – jedno, dwa zdania o tym, co tu znajdziesz.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","className":"kv-hero__art"} -->
<div class="wp-block-column is-vertically-aligned-center kv-hero__art"><!-- wp:image {"sizeSlug":"full","className":"is-style-kv-plamy-losos"} -->
<figure class="wp-block-image size-full is-style-kv-plamy-losos"><img src="<?php echo kavvusia_img('kubki.png'); ?>" alt="Dwie dłonie stukają się kubkami kawy"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
