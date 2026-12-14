<?php
/**
 * Title: Z bloga (3 ostatnie wpisy)
 * Slug: kavvusia/z-bloga
 * Categories: kavvusia-sekcje
 * Keywords: blog, wpisy, artykuły
 * Viewport Width: 1400
 */

defined('ABSPATH') || exit;
?>
<!-- wp:group {"align":"full","className":"is-style-kv-sekcja-biala","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-kv-sekcja-biala"><!-- wp:group {"align":"wide","className":"kv-sec-head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide kv-sec-head"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Z bloga</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-kv-lead"} -->
<p class="is-style-kv-lead">Przepisy, porady i trochę życia palarni.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/blog/">Wszystkie wpisy</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:query {"queryId":11,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"kv-posts"} -->
<div class="wp-block-query alignwide kv-posts"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"is-style-kv-karta"} -->
<div class="wp-block-group is-style-kv-karta"><!-- wp:post-featured-image {"isLink":true,"className":"kv-karta__cover"} /-->
<!-- wp:group {"className":"kv-karta__body"} -->
<div class="wp-block-group kv-karta__body"><!-- wp:post-terms {"term":"category","className":"kv-post-meta"} /-->
<!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- wp:post-excerpt {"moreText":"Czytaj →","excerptLength":18} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
