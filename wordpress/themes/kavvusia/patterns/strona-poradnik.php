<?php
/**
 * Title: Poradnik dla początkujących
 * Slug: kavvusia/strona-poradnik
 * Categories: kavvusia-strony
 * Keywords: strona, układ
 * Description: Nagłówek ze spisem treści, 5 kroków z ilustracjami i ściąga.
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
<h1 class="wp-block-heading has-display-font-size">Kawa dla początkujących</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-kv-lead"} -->
<p class="is-style-kv-lead">Pięć kroków od „jaką kawę wybrać?” do pierwszego naprawdę dobrego kubka. Zero żargonu, obiecujemy.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"kv-toc"} -->
<div class="wp-block-buttons kv-toc"><!-- wp:button {"className":"is-style-kv-chip"} -->
<div class="wp-block-button is-style-kv-chip"><a class="wp-block-button__link wp-element-button" href="#k1">1. Wybierz metodę</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-kv-chip"} -->
<div class="wp-block-button is-style-kv-chip"><a class="wp-block-button__link wp-element-button" href="#k2">2. Wybierz smak, nie kraj</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-kv-chip"} -->
<div class="wp-block-button is-style-kv-chip"><a class="wp-block-button__link wp-element-button" href="#k3">3. Kup ziarna i mielenie</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-kv-chip"} -->
<div class="wp-block-button is-style-kv-chip"><a class="wp-block-button__link wp-element-button" href="#k4">4. Waż i mierz</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-kv-chip"} -->
<div class="wp-block-button is-style-kv-chip"><a class="wp-block-button__link wp-element-button" href="#k5">5. Woda ma znaczenie</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-kv-chip"} -->
<div class="wp-block-button is-style-kv-chip"><a class="wp-block-button__link wp-element-button" href="#sciaga">Ściąga</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","className":"kv-hero__art"} -->
<div class="wp-block-column is-vertically-aligned-center kv-hero__art"><!-- wp:image {"sizeSlug":"full","className":"is-style-kv-plamy-szalwia"} -->
<figure class="wp-block-image size-full is-style-kv-plamy-szalwia"><img src="<?php echo kavvusia_img('poradnik-hero.png'); ?>" alt="Zdezorientowany początkujący wśród sprzętów do kawy"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","className":"kv-step-wrap","layout":{"type":"constrained"},"anchor":"k1"} -->
<div id="k1" class="wp-block-group alignfull kv-step-wrap"><!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"kv-step"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center kv-step"><!-- wp:column {"verticalAlignment":"center","width":"40%","className":"kv-step__art"} -->
<div class="wp-block-column is-vertically-aligned-center kv-step__art" style="flex-basis:40%"><!-- wp:image {"sizeSlug":"full","className":"is-style-kv-plamy-losos"} -->
<figure class="wp-block-image size-full is-style-kv-plamy-losos"><img src="<?php echo kavvusia_img('poradnik-metoda.png'); ?>" alt="Kawiarka, dripper V60, espresso i french press w rzędzie – palec wskazuje V60"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"is-style-kv-num"} -->
<p class="is-style-kv-num">Krok 1</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Wybierz metodę</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Zacznij od tego, co masz w kuchni. Kawiarka? Super. Czajnik i dripper? Też super. Ekspres kolbowy? Jeszcze lepiej. Każda metoda lubi trochę inną kawę.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="/sklep/?filter_metoda=przelew">Przelew</a> · <a href="/sklep/?filter_metoda=kawiarka">Kawiarka</a> · <a href="/sklep/?filter_metoda=espresso">Espresso</a> · <a href="/sklep/?filter_metoda=french">French press</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","className":"kv-step-wrap","layout":{"type":"constrained"},"anchor":"k2"} -->
<div id="k2" class="wp-block-group alignfull kv-step-wrap"><!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"kv-step is-style-kv-odwrocone"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center kv-step is-style-kv-odwrocone"><!-- wp:column {"verticalAlignment":"center","width":"40%","className":"kv-step__art"} -->
<div class="wp-block-column is-vertically-aligned-center kv-step__art" style="flex-basis:40%"><!-- wp:image {"sizeSlug":"full","className":"is-style-kv-plamy-maslo"} -->
<figure class="wp-block-image size-full is-style-kv-plamy-maslo"><img src="<?php echo kavvusia_img('ziarna.png'); ?>" alt="Dłoń trzyma ziarna kawy"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"is-style-kv-num"} -->
<p class="is-style-kv-num">Krok 2</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Wybierz smak, nie kraj</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Nie musisz znać Etiopii od Kenii. Zadaj sobie jedno pytanie: wolę <strong>owocowo i lekko</strong> czy <strong>czekoladowo i mocno</strong>? Owocowe = jasne palenie. Czekoladowe = średnie i ciemne.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="/dobierz-kawe/">Nie wiesz? Zrób quiz „Dobierz kawę” →</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","className":"kv-step-wrap","layout":{"type":"constrained"},"anchor":"k3"} -->
<div id="k3" class="wp-block-group alignfull kv-step-wrap"><!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"kv-step"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center kv-step"><!-- wp:column {"verticalAlignment":"center","width":"40%","className":"kv-step__art"} -->
<div class="wp-block-column is-vertically-aligned-center kv-step__art" style="flex-basis:40%"><!-- wp:image {"sizeSlug":"full","className":"is-style-kv-plamy-mieta"} -->
<figure class="wp-block-image size-full is-style-kv-plamy-mieta"><img src="<?php echo kavvusia_img('poradnik-mlynek.png'); ?>" alt="Dłonie kręcą ręcznym młynkiem do kawy"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"is-style-kv-num"} -->
<p class="is-style-kv-num">Krok 3</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Kup ziarna i mielenie</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Najwięcej smaku daje kawa mielona tuż przed parzeniem. Nie masz młynka? Zmielimy ją za Ciebie – przy produkcie wybierz „Pod przelew”, „Pod kawiarkę” itd.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="/produkt/mlynek-reczny/">Zobacz nasz młynek ręczny →</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","className":"kv-step-wrap","layout":{"type":"constrained"},"anchor":"k4"} -->
<div id="k4" class="wp-block-group alignfull kv-step-wrap"><!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"kv-step is-style-kv-odwrocone"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center kv-step is-style-kv-odwrocone"><!-- wp:column {"verticalAlignment":"center","width":"40%","className":"kv-step__art"} -->
<div class="wp-block-column is-vertically-aligned-center kv-step__art" style="flex-basis:40%"><!-- wp:image {"sizeSlug":"full","className":"is-style-kv-plamy-szalwia"} -->
<figure class="wp-block-image size-full is-style-kv-plamy-szalwia"><img src="<?php echo kavvusia_img('poradnik-waga.png'); ?>" alt="Kawa ważona na wadze kuchennej"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"is-style-kv-num"} -->
<p class="is-style-kv-num">Krok 4</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Waż i mierz</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Kuchenna waga to najlepsze 30 zł, jakie wydasz na kawę. Proporcja na start: <strong>1 g kawy na 16 g wody</strong> do przelewu i french pressa, <strong>1:10</strong> w kawiarce.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","className":"kv-step-wrap","layout":{"type":"constrained"},"anchor":"k5"} -->
<div id="k5" class="wp-block-group alignfull kv-step-wrap"><!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"kv-step"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center kv-step"><!-- wp:column {"verticalAlignment":"center","width":"40%","className":"kv-step__art"} -->
<div class="wp-block-column is-vertically-aligned-center kv-step__art" style="flex-basis:40%"><!-- wp:image {"sizeSlug":"full","className":"is-style-kv-plamy-lawenda"} -->
<figure class="wp-block-image size-full is-style-kv-plamy-lawenda"><img src="<?php echo kavvusia_img('poradnik-woda.png'); ?>" alt="Czajnik z termometrem"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"is-style-kv-num"} -->
<p class="is-style-kv-num">Krok 5</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Woda ma znaczenie</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Najlepsza jest filtrowana, nie prosto z kranu. Temperatura: tuż po zagotowaniu odczekaj 30 sekund (ok. 93°C).</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
<?php kavvusia_section('sciaga'); ?>
