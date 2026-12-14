<?php
/**
 * Title: Hero strony głównej
 * Slug: kavvusia/hero-glowna
 * Categories: kavvusia-sekcje
 * Keywords: hero, baner, nagłówek, start
 * Description: Duży tytuł, wstęp, dwa przyciski i ilustracja na plamach.
 * Viewport Width: 1400
 */

defined('ABSPATH') || exit;
?>
<!-- wp:group {"align":"full","className":"kv-hero kv-hero--home","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kv-hero kv-hero--home"><!-- wp:columns {"verticalAlignment":"center","align":"wide"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"level":1,"className":"kv-hero__title","fontSize":"display"} -->
<h1 class="wp-block-heading kv-hero__title has-display-font-size">Dobra kawa.<br>Zero spiny.</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-kv-lead"} -->
<p class="is-style-kv-lead">Mała palarnia dla tych, co parzą w domu. Palimy w piątek, wysyłamy w poniedziałek, a w kubku ląduje u Ciebie w środę.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/sklep/">Do sklepu</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/poradnik/">Dopiero zaczynam</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","className":"kv-hero__art"} -->
<div class="wp-block-column is-vertically-aligned-center kv-hero__art"><!-- wp:image {"sizeSlug":"full","className":"is-style-kv-plamy-trzy"} -->
<figure class="wp-block-image size-full is-style-kv-plamy-trzy"><img src="<?php echo kavvusia_img('hero.png'); ?>" alt="Dłoń zalewa kawę w dripperze V60"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
