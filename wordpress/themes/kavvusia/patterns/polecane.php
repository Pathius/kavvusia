<?php
/**
 * Title: Najczęściej wybierane (siatka kaw)
 * Slug: kavvusia/polecane
 * Categories: kavvusia-sekcje
 * Keywords: produkty, bestsellery, polecane
 * Viewport Width: 1400
 */

defined('ABSPATH') || exit;
?>
<!-- wp:group {"align":"full","className":"is-style-kv-sekcja-biala","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-kv-sekcja-biala"><!-- wp:group {"align":"wide","className":"kv-sec-head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide kv-sec-head"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Najczęściej wybierane</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-kv-lead"} -->
<p class="is-style-kv-lead">Kawy, do których wracacie najczęściej.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/sklep/">Wszystkie kawy</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:woocommerce/product-collection {"queryId":4,"query":{"perPage":4,"pages":1,"offset":0,"postType":"product","order":"asc","orderBy":"menu_order","search":"","exclude":[],"inherit":false,"taxQuery":[],"isProductCollectionBlock":true,"featured":true,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[]},"tagName":"div","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"collection":"woocommerce/product-collection/featured","hideControls":["inherit","featured"],"queryContextIncludes":["collection"],"align":"wide","className":"kv-polecane"} -->
<div class="wp-block-woocommerce-product-collection alignwide kv-polecane"><!-- wp:woocommerce/product-template {"className":"kv-grid"} -->
<!-- wp:woocommerce/product-image {"showSaleBadge":false,"isDescendentOfQueryLoop":true,"className":"kv-card__img"} /-->

<!-- wp:group {"className":"kv-card__body","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group kv-card__body"><!-- wp:post-terms {"term":"product_tag","className":"kv-card__tag"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"kv-card__title","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->

<!-- wp:post-excerpt {"excerptLength":14,"className":"kv-card__notes","__woocommerceNamespace":"woocommerce/product-collection/product-summary"} /-->

<!-- wp:group {"className":"kv-card__buy","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group kv-card__buy"><!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"className":"kv-card__price"} /-->

<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true,"className":"kv-card__btn"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection -->
</div>
<!-- /wp:group -->
