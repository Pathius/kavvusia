<?php
/**
 * Title: Śledzenie zamówienia
 * Slug: kavvusia/strona-sledzenie
 * Categories: kavvusia-strony
 * Keywords: strona, układ
 * Description: Formularz śledzenia z osią etapów zamówienia.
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
<h1 class="wp-block-heading has-display-font-size">Gdzie jest moja kawa?</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-kv-lead"} -->
<p class="is-style-kv-lead">Wpisz numer zamówienia i e-mail podany przy zakupie – pokażemy status zamówienia. Klienci z kontem widzą swoje zamówienia w „Moim koncie”.</p>
<!-- /wp:paragraph -->
<!-- wp:shortcode -->
[woocommerce_order_tracking]
<!-- /wp:shortcode -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","className":"kv-hero__art"} -->
<div class="wp-block-column is-vertically-aligned-center kv-hero__art"><!-- wp:image {"sizeSlug":"full","className":"is-style-kv-plamy-lawenda"} -->
<figure class="wp-block-image size-full is-style-kv-plamy-lawenda"><img src="<?php echo kavvusia_img('w-drodze.png'); ?>" alt="Kurier na rowerze wiezie paczkę z kawą"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
