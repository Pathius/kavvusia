<?php
/**
 * Title: Katalog sklepu (filtry + produkty)
 * Slug: kavvusia/sklep-katalog
 * Categories: kavvusia-sekcje
 * Inserter: false
 * Description: Natywne bloki WooCommerce: Kolekcja produktów + Filtry produktów (kategoria, metoda parzenia, stopień palenia, smak, pochodzenie, cena), sortowanie i paginacja.
 */
?>
<!-- wp:woocommerce/product-collection {"queryId":1,"query":{"perPage":12,"pages":0,"offset":0,"postType":"product","order":"asc","orderBy":"menu_order","search":"","exclude":[],"inherit":true,"taxQuery":[],"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[]},"tagName":"div","displayLayout":{"type":"flex","columns":3,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"align":"wide","className":"kv-katalog"} -->
<div class="wp-block-woocommerce-product-collection alignwide kv-katalog"><!-- wp:columns {"className":"kv-katalog__cols"} -->
<div class="wp-block-columns kv-katalog__cols"><!-- wp:column {"width":"270px","className":"kv-katalog__side"} -->
<div class="wp-block-column kv-katalog__side" style="flex-basis:270px"><!-- wp:woocommerce/product-filters {"className":"kv-filters"} -->
<div class="wp-block-woocommerce-product-filters kv-filters"><!-- wp:woocommerce/product-filter-active -->
<div class="wp-block-woocommerce-product-filter-active"><!-- wp:heading {"level":3,"className":"kv-filters__h"} -->
<h3 class="wp-block-heading kv-filters__h">Wybrane</h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-removable-chips -->
<div class="wp-block-woocommerce-product-filter-removable-chips wc-block-product-filter-removable-chips"></div>
<!-- /wp:woocommerce/product-filter-removable-chips -->

<!-- wp:woocommerce/product-filter-clear-button -->
<div class="wp-block-woocommerce-product-filter-clear-button"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"wc-block-product-filter-clear-button is-style-outline kv-filters__clear"} -->
<div class="wp-block-button wc-block-product-filter-clear-button is-style-outline kv-filters__clear"><a class="wp-block-button__link wp-element-button">Wyczyść filtry</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:woocommerce/product-filter-clear-button --></div>
<!-- /wp:woocommerce/product-filter-active -->

<!-- wp:woocommerce/product-filter-taxonomy {"taxonomy":"product_cat","sortOrder":"name-asc","displayStyle":"woocommerce/product-filter-chips"} -->
<div class="wp-block-woocommerce-product-filter-taxonomy"><!-- wp:heading {"level":3,"className":"kv-filters__h"} -->
<h3 class="wp-block-heading kv-filters__h">Kategoria</h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-chips -->
<div class="wp-block-woocommerce-product-filter-chips wc-block-product-filter-chips"></div>
<!-- /wp:woocommerce/product-filter-chips --></div>
<!-- /wp:woocommerce/product-filter-taxonomy -->

<!-- wp:woocommerce/product-filter-attribute {"attributeId":3,"sortOrder":"menu_order-asc","displayStyle":"woocommerce/product-filter-chips","queryType":"or"} -->
<div class="wp-block-woocommerce-product-filter-attribute"><!-- wp:heading {"level":3,"className":"kv-filters__h"} -->
<h3 class="wp-block-heading kv-filters__h">Czym parzysz</h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-chips -->
<div class="wp-block-woocommerce-product-filter-chips wc-block-product-filter-chips"></div>
<!-- /wp:woocommerce/product-filter-chips --></div>
<!-- /wp:woocommerce/product-filter-attribute -->

<!-- wp:woocommerce/product-filter-attribute {"attributeId":6,"sortOrder":"menu_order-asc","displayStyle":"woocommerce/product-filter-chips","queryType":"or"} -->
<div class="wp-block-woocommerce-product-filter-attribute"><!-- wp:heading {"level":3,"className":"kv-filters__h"} -->
<h3 class="wp-block-heading kv-filters__h">Stopień palenia</h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-chips -->
<div class="wp-block-woocommerce-product-filter-chips wc-block-product-filter-chips"></div>
<!-- /wp:woocommerce/product-filter-chips --></div>
<!-- /wp:woocommerce/product-filter-attribute -->

<!-- wp:woocommerce/product-filter-attribute {"attributeId":4,"sortOrder":"menu_order-asc","displayStyle":"woocommerce/product-filter-chips","queryType":"or"} -->
<div class="wp-block-woocommerce-product-filter-attribute"><!-- wp:heading {"level":3,"className":"kv-filters__h"} -->
<h3 class="wp-block-heading kv-filters__h">Smak</h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-chips -->
<div class="wp-block-woocommerce-product-filter-chips wc-block-product-filter-chips"></div>
<!-- /wp:woocommerce/product-filter-chips --></div>
<!-- /wp:woocommerce/product-filter-attribute -->

<!-- wp:woocommerce/product-filter-attribute {"attributeId":5,"sortOrder":"name-asc","queryType":"or","showCounts":true} -->
<div class="wp-block-woocommerce-product-filter-attribute"><!-- wp:heading {"level":3,"className":"kv-filters__h"} -->
<h3 class="wp-block-heading kv-filters__h">Pochodzenie</h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-attribute -->

<!-- wp:woocommerce/product-filter-price -->
<div class="wp-block-woocommerce-product-filter-price"><!-- wp:heading {"level":3,"className":"kv-filters__h"} -->
<h3 class="wp-block-heading kv-filters__h">Cena</h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-price-slider {"showInputFields":false} -->
<div class="wp-block-woocommerce-product-filter-price-slider wc-block-product-filter-price-slider"></div>
<!-- /wp:woocommerce/product-filter-price-slider --></div>
<!-- /wp:woocommerce/product-filter-price --></div>
<!-- /wp:woocommerce/product-filters --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"kv-katalog__main"} -->
<div class="wp-block-column kv-katalog__main"><!-- wp:group {"className":"kv-toolbar","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group kv-toolbar"><!-- wp:woocommerce/product-results-count /-->

<!-- wp:woocommerce/catalog-sorting /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-template {"className":"kv-grid"} -->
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
<!-- /wp:woocommerce/product-template -->

<!-- wp:query-pagination {"className":"kv-pagination","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous {"label":"Poprzednia"} /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next {"label":"Następna"} /-->
<!-- /wp:query-pagination -->

<!-- wp:woocommerce/product-collection-no-results -->
<!-- wp:group {"className":"kv-empty","layout":{"type":"constrained"}} -->
<div class="wp-block-group kv-empty"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Hmm, pusta torebka.</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Nic nie pasuje do tych filtrów. Odznacz któryś albo <a href="/sklep/">zobacz wszystkie kawy</a>.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-collection-no-results --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:woocommerce/product-collection -->
