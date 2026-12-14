<?php
/**
 * Title: Dobierz kawę (3 kroki do filtrów sklepu)
 * Slug: kavvusia/strona-dobierz
 * Categories: kavvusia-strony
 * Keywords: strona, układ
 * Description: Nagłówek i trzy pytania, każde prowadzi do sklepu z ustawionym filtrem.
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
<h1 class="wp-block-heading has-display-font-size">Dobierz kawę</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-kv-lead"} -->
<p class="is-style-kv-lead">Odpowiedz na jedno z trzech pytań – pokażemy kawy, które do Ciebie pasują. Bez znajomości krajów i odmian.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","className":"kv-hero__art"} -->
<div class="wp-block-column is-vertically-aligned-center kv-hero__art"><!-- wp:image {"sizeSlug":"full","className":"is-style-kv-plamy-mieta"} -->
<figure class="wp-block-image size-full is-style-kv-plamy-mieta"><img src="<?php echo kavvusia_img('szukam.png'); ?>" alt="Baristka z latarką szuka idealnej kawy"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","className":"kv-section-tail","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kv-section-tail"><!-- wp:group {"align":"wide","className":"kv-dobierz","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alignwide kv-dobierz"><!-- wp:group {"className":"is-style-kv-panel kv-dobierz__krok","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-kv-panel kv-dobierz__krok"><!-- wp:paragraph {"className":"is-style-kv-num"} -->
<p class="is-style-kv-num">1</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Czym parzysz?</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Każda metoda lubi trochę inną kawę.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"kv-dobierz__opcje"} -->
<div class="wp-block-buttons kv-dobierz__opcje"><!-- wp:button {"className":"is-style-kv-chip"} -->
<div class="wp-block-button is-style-kv-chip"><a class="wp-block-button__link wp-element-button" href="/sklep/?filter_metoda=przelew">Przelew</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-kv-chip"} -->
<div class="wp-block-button is-style-kv-chip"><a class="wp-block-button__link wp-element-button" href="/sklep/?filter_metoda=kawiarka">Kawiarka</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-kv-chip"} -->
<div class="wp-block-button is-style-kv-chip"><a class="wp-block-button__link wp-element-button" href="/sklep/?filter_metoda=espresso">Espresso</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-kv-chip"} -->
<div class="wp-block-button is-style-kv-chip"><a class="wp-block-button__link wp-element-button" href="/sklep/?filter_metoda=french">French press</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-kv-panel kv-dobierz__krok","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-kv-panel kv-dobierz__krok"><!-- wp:paragraph {"className":"is-style-kv-num"} -->
<p class="is-style-kv-num">2</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Jaki smak lubisz?</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Owocowe są jaśniejsze i rześkie, czekoladowe i orzechowe – słodsze i pełniejsze.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"kv-dobierz__opcje"} -->
<div class="wp-block-buttons kv-dobierz__opcje"><!-- wp:button {"className":"is-style-kv-chip"} -->
<div class="wp-block-button is-style-kv-chip"><a class="wp-block-button__link wp-element-button" href="/sklep/?filter_smak=owocowe">Owocowy</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-kv-chip"} -->
<div class="wp-block-button is-style-kv-chip"><a class="wp-block-button__link wp-element-button" href="/sklep/?filter_smak=czekoladowe">Czekoladowy</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-kv-chip"} -->
<div class="wp-block-button is-style-kv-chip"><a class="wp-block-button__link wp-element-button" href="/sklep/?filter_smak=orzechowe">Orzechowy</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-kv-chip"} -->
<div class="wp-block-button is-style-kv-chip"><a class="wp-block-button__link wp-element-button" href="/sklep/?filter_smak=kwiatowe">Kwiatowy</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-kv-panel kv-dobierz__krok","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-kv-panel kv-dobierz__krok"><!-- wp:paragraph {"className":"is-style-kv-num"} -->
<p class="is-style-kv-num">3</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Delikatniej czy mocniej?</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Jasne palenie to więcej smaku owocu, ciemne – więcej goryczki i czekolady.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"kv-dobierz__opcje"} -->
<div class="wp-block-buttons kv-dobierz__opcje"><!-- wp:button {"className":"is-style-kv-chip"} -->
<div class="wp-block-button is-style-kv-chip"><a class="wp-block-button__link wp-element-button" href="/sklep/?filter_palenie=jasne">Jasne</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-kv-chip"} -->
<div class="wp-block-button is-style-kv-chip"><a class="wp-block-button__link wp-element-button" href="/sklep/?filter_palenie=srednie">Średnie</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-kv-chip"} -->
<div class="wp-block-button is-style-kv-chip"><a class="wp-block-button__link wp-element-button" href="/sklep/?filter_palenie=ciemne">Ciemne</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"align":"center","className":"kv-mt"} -->
<p class="has-text-align-center kv-mt">W sklepie możesz łączyć te filtry, np. kawiarka + czekoladowa. <a href="/poradnik/">Nie wiesz, czym parzysz? Zajrzyj do poradnika.</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
