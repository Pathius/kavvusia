<?php
/**
 * Title: O nas
 * Slug: kavvusia/strona-o-nas
 * Categories: kavvusia-strony
 * Keywords: strona, układ
 * Description: Nagłówek, wartości, tydzień w palarni i zespół.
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
<h1 class="wp-block-heading has-display-font-size">Jesteśmy Kavvusia.</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-kv-lead"} -->
<p class="is-style-kv-lead">Mała palarnia, która chce, żeby dobra kawa była normalna – nie snobistyczna. Palimy w piątek, wysyłamy w poniedziałek.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","className":"kv-hero__art"} -->
<div class="wp-block-column is-vertically-aligned-center kv-hero__art"><!-- wp:image {"sizeSlug":"full","className":"is-style-kv-plamy-maslo"} -->
<figure class="wp-block-image size-full is-style-kv-plamy-maslo"><img src="<?php echo kavvusia_img('o-nas.png'); ?>" alt="Zespół palarni z kubkami kawy"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
<?php kavvusia_section('wartosci'); ?>
<?php kavvusia_section('tydzien-palarni'); ?>
<?php kavvusia_section('zespol'); ?>
