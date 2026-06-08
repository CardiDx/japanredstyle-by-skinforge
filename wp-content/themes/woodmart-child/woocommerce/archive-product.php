<?php
/**
 * WooCommerce archive-product.php — Cyberskins shop template
 * Works for both /shop/ (is_shop) and /product-category/… (is_product_category).
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

// ── Current filter state ────────────────────────────────────────────────────
$min_price  = isset( $_GET['min_price'] )      ? max( 0, (int) $_GET['min_price'] )              : 0;
$max_price  = isset( $_GET['max_price'] )       ? min( 9999, (int) $_GET['max_price'] )           : 2000;
$filter_ext = isset( $_GET['filter_exterior'] ) ? sanitize_text_field( $_GET['filter_exterior'] ) : '';
$s_query    = get_search_query();

// ── URLs & taxonomy data ────────────────────────────────────────────────────
$shop_url    = wc_get_page_permalink( 'shop' );
$current_cat = is_product_category() ? get_queried_object() : null;

$cat_terms = get_terms( [
	'taxonomy'   => 'product_cat',
	'hide_empty' => true,
	'parent'     => 0,
	'orderby'    => 'name',
	'exclude'    => (int) get_option( 'default_product_cat' ),
] );

$ext_terms = taxonomy_exists( 'pa_exterior' )
	? get_terms( [ 'taxonomy' => 'pa_exterior', 'hide_empty' => true, 'orderby' => 'name' ] )
	: [];

$filter_action = ( $current_cat && ! is_wp_error( $current_cat ) )
	? get_term_link( $current_cat )
	: $shop_url;

// ── Rarity options ──────────────────────────────────────────────────────────
$rarity_options = [
	'ancient'     => [ 'label' => 'Ancient',          'color' => '#E30446' ],
	'uncommon'    => [ 'label' => 'Uncommon',         'color' => '#02C5FF' ],
	'legendary'   => [ 'label' => 'Legendary',        'color' => '#BD00FF' ],
	'immortal'    => [ 'label' => 'Immortal',         'color' => '#FFDF34' ],
	'rare'        => [ 'label' => 'Rare',             'color' => '#0679E4' ],
	'common'      => [ 'label' => 'Common',           'color' => '#899DEE' ],
	'exceedingly' => [ 'label' => 'Exceedingly Rare', 'color' => '#FF6E34' ],
];
?>

<main class="shop-page">

<!-- ═══════════════════════════════ HERO ════════════════════════════════════ -->
<section class="shop-hero" aria-label="Shop">
	<div class="container shop-hero__inner">
		<h1 class="shop-hero__heading">CS2 <em>Skins</em> Store</h1>
		<p class="shop-hero__sub">Browse CS2 skins — filter by category, rarity, exterior and price.</p>
	</div>
</section>

<!-- ═══════════════════════════ SHOP SECTION ════════════════════════════════ -->
<section class="shop-section">
<div class="container">

	<!-- TOP BAR ─────────────────────────────────────────────────────────── -->
	<div class="shop-topbar">

		<div class="shop-search">
			<form method="get" action="<?php echo esc_url( $shop_url ); ?>" role="search">
				<input
					type="search"
					id="shopSearchInput"
					class="shop-search__input"
					name="s"
					placeholder="Search skins…"
					value="<?php echo esc_attr( $s_query ); ?>"
					autocomplete="off"
					aria-label="Search skins"
				>
				<button type="submit" class="shop-search__icon-btn" aria-label="Search">
					<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
				</button>
			</form>
			<div class="shop-search__suggestions" id="shopSuggestions" aria-live="polite"></div>
		</div>

		<div class="shop-topbar__right">
			<button class="shop-filter-toggle" id="shopFilterToggle" type="button"
			        aria-expanded="false" aria-controls="filterSheet">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
				Filters
			</button>
			<div class="shop-sort">
				<?php if ( woocommerce_products_will_display() ) woocommerce_catalog_ordering(); ?>
			</div>
			<div class="shop-toolbar__count">
				<?php woocommerce_result_count(); ?>
			</div>
		</div>

	</div><!-- /shop-topbar -->

	<!-- FILTER BAR ───────────────────────────────────────────────────────── -->
	<nav class="shop-filterbar" id="shopFilterbar" aria-label="Product filters">

		<!-- Row 1: Category tabs -->
		<div class="sfb-row sfb-row--cats">
			<a href="<?php echo esc_url( $shop_url ); ?>"
			   class="sfb-cat<?php echo ! $current_cat ? ' is-active' : ''; ?>">All</a>
			<?php foreach ( (array) $cat_terms as $cat ) : ?>
			<a href="<?php echo esc_url( get_term_link( $cat ) ); ?>"
			   class="sfb-cat<?php echo ( $current_cat && $current_cat->term_id === $cat->term_id ) ? ' is-active' : ''; ?>">
				<?php echo esc_html( $cat->name ); ?>
			</a>
			<?php endforeach; ?>
		</div>

		<!-- Row 2: Rarity | Price | Exterior | Reset -->
		<div class="sfb-row sfb-row--chips">

			<!-- Rarity chips -->
			<div class="sfb-chips" id="sfbRarity">
				<?php foreach ( $rarity_options as $slug => $opt ) : ?>
				<button type="button" class="sfb-chip"
				        data-rarity="<?php echo esc_attr( $slug ); ?>"
				        style="--chip-color:<?php echo esc_attr( $opt['color'] ); ?>">
					<span class="sfb-chip__dot"></span>
					<?php echo esc_html( $opt['label'] ); ?>
				</button>
				<?php endforeach; ?>
			</div>

			<span class="sfb-sep sfb-sep--v"></span>

			<!-- Price dropdown -->
			<div class="sfb-price" id="sfbPrice">
				<button type="button" class="sfb-price__btn" id="sfbPriceBtn">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
					Price: <span id="sfbPriceLabel">Any</span>
					<svg class="sfb-price__arrow" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
				</button>
				<div class="sfb-price__panel" id="sfbPricePanel">
					<div class="price-range">
						<div class="price-range__track-wrap">
							<div class="price-range__track">
								<div class="price-range__fill" id="priceRangeFill"></div>
							</div>
							<input type="range" class="price-range__input" id="priceMin"
							       min="0" max="2000" step="10"
							       value="<?php echo (int) $min_price; ?>">
							<input type="range" class="price-range__input" id="priceMax"
							       min="0" max="2000" step="10"
							       value="<?php echo (int) $max_price; ?>">
						</div>
						<div class="price-range__values">
							<span class="price-range__val" id="priceValMin">$<?php echo number_format( $min_price ); ?></span>
							<span class="price-range__sep">—</span>
							<span class="price-range__val" id="priceValMax">$<?php echo number_format( $max_price ); ?></span>
						</div>
					</div>
				</div>
			</div>

			<?php if ( ! empty( $ext_terms ) && ! is_wp_error( $ext_terms ) ) : ?>
			<span class="sfb-sep sfb-sep--v"></span>

			<!-- Exterior chips -->
			<div class="sfb-chips sfb-chips--ext" id="sfbExterior">
				<?php foreach ( $ext_terms as $ext ) : ?>
				<button type="button" class="sfb-chip sfb-chip--ext"
				        data-exterior="<?php echo esc_attr( $ext->slug ); ?>">
					<?php echo esc_html( $ext->name ); ?>
				</button>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>

			<a href="<?php echo esc_url( $filter_action ); ?>" class="sfb-reset">
				<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
				Reset
			</a>

		</div><!-- /sfb-row--chips -->

	</nav><!-- /shop-filterbar -->

	<!-- PRODUCT GRID ─────────────────────────────────────────────────────── -->
	<?php if ( woocommerce_product_loop() ) : ?>

	<div class="shop-grid" id="shopGrid">

		<?php while ( have_posts() ) : the_post(); ?>
		<?php
		$product = wc_get_product( get_the_ID() );
		if ( ! $product || ! $product->is_visible() ) continue;

		// Exterior
		$ext_slug = '';
		if ( taxonomy_exists( 'pa_exterior' ) ) {
			$ext_terms_p = wp_get_post_terms( get_the_ID(), 'pa_exterior', [ 'fields' => 'slugs' ] );
			$ext_slug    = ( is_array( $ext_terms_p ) && ! empty( $ext_terms_p ) ) ? $ext_terms_p[0] : '';
		}

		// Category
		$cats           = wp_get_post_terms( get_the_ID(), 'product_cat', [ 'fields' => 'slugs' ] );
		$first_cat_slug = ( is_array( $cats ) && ! empty( $cats ) ) ? $cats[0] : 'all';

		// Weapon type
		$weapon_type = get_post_meta( get_the_ID(), '_weapon_type', true );
		if ( ! $weapon_type ) {
			$weapon_cats = get_the_terms( get_the_ID(), 'product_cat' );
			$weapon_type = ( $weapon_cats && ! is_wp_error( $weapon_cats ) ) ? $weapon_cats[0]->name : '';
		}

		// Thumbnail
		$thumb_id  = $product->get_image_id();
		$thumb_url = $thumb_id
			? wp_get_attachment_image_url( $thumb_id, 'woocommerce_thumbnail' )
			: wc_placeholder_img_src( 'woocommerce_thumbnail' );

		// Discount
		$discount = 0;
		if ( $product->is_on_sale() ) {
			$regular  = (float) $product->get_regular_price();
			$sale     = (float) $product->get_sale_price();
			$discount = $regular > 0 ? round( ( $regular - $sale ) / $regular * 100 ) : 0;
		}

		// Buy button
		$buy_btn = sprintf(
			'<a href="%s" class="btn-prod-buy" data-product-id="%d">BUY</a>',
			esc_url( $product->add_to_cart_url() ),
			(int) get_the_ID()
		);

		// Misc
		$price_num = (float) $product->get_price();
		$is_sale   = $product->is_on_sale() ? 'true' : 'false';
		$date_obj  = $product->get_date_created();
		$is_new    = ( $date_obj && ( time() - $date_obj->getTimestamp() < 30 * DAY_IN_SECONDS ) ) ? '1' : '0';

		// Rarity
		$rarity_class = function_exists( 'cs_get_rarity_class' ) ? cs_get_rarity_class( $product ) : '';
		$rarity_slug  = str_replace( 'pc-', '', $rarity_class );
		?>

		<article class="prod-card <?php echo esc_attr( $rarity_class ); ?>"
		         data-price="<?php echo esc_attr( $price_num ); ?>"
		         data-rarity="<?php echo esc_attr( $rarity_slug ); ?>"
		         data-category="<?php echo esc_attr( $first_cat_slug ); ?>"
		         data-exterior="<?php echo esc_attr( $ext_slug ); ?>"
		         data-name="<?php echo esc_attr( strtolower( get_the_title() ) ); ?>"
		         data-sale="<?php echo $is_sale; ?>"
		         data-isnew="<?php echo $is_new; ?>">

			<a href="<?php echo esc_url( get_permalink() ); ?>" class="prod-img"
			   aria-label="<?php echo esc_attr( get_the_title() ); ?>">
				<div class="prod-img-bg"></div>
				<div class="prod-hex"></div>
				<div class="prod-hex-glow"></div>
				<img class="prod-weapon-icon"
				     src="<?php echo esc_url( $thumb_url ); ?>"
				     alt="<?php echo esc_attr( get_the_title() ); ?>"
				     loading="lazy"
				     decoding="async">
				<?php if ( $product->is_on_sale() ) : ?>
					<span class="prod-sale-badge">SALE</span>
				<?php endif; ?>
			</a>

			<button class="prod-fav" type="button" aria-label="Add to wishlist" data-product-id="<?php echo (int) get_the_ID(); ?>">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
			</button>

			<div class="prod-body">
				<div class="prod-skin-name"><?php the_title(); ?></div>
				<?php if ( $weapon_type ) : ?>
					<div class="prod-weapon-type"><?php echo esc_html( $weapon_type ); ?></div>
				<?php endif; ?>
				<div class="prod-price-row">
					<span class="prod-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
					<?php echo $buy_btn; ?>
				</div>
			</div>

		</article>

		<?php endwhile; ?>

		<div class="shop-empty" id="shopEmpty" aria-live="polite">
			<div class="shop-empty__icon" aria-hidden="true">🔍</div>
			<div class="shop-empty__title">No Skins Found</div>
			<p class="shop-empty__sub">Try adjusting your filters or search query.</p>
			<button class="btn-cs-ghost shop-empty__reset" type="button" onclick="resetFilters()">Reset Filters</button>
		</div>

	</div><!-- /shopGrid -->

	<?php else : ?>

	<div class="shop-empty is-visible">
		<div class="shop-empty__icon" aria-hidden="true">🔍</div>
		<div class="shop-empty__title">No Skins Found</div>
		<p class="shop-empty__sub">Try a different search or clear the filters.</p>
		<a href="<?php echo esc_url( $shop_url ); ?>" class="btn-cs-ghost">Browse All Skins</a>
	</div>

	<?php endif; ?>

	<div class="shop-pagination">
		<?php woocommerce_pagination(); ?>
	</div>

</div><!-- /container -->
</section><!-- /shop-section -->

<!-- ═══════════════════════ MOBILE FILTER SHEET ══════════════════════════════ -->
<div class="filter-sheet" id="filterSheet" role="dialog" aria-modal="true" aria-label="Filters">
	<div class="filter-sheet__backdrop" id="filterSheetBackdrop"></div>
	<div class="filter-sheet__panel">

		<div class="filter-sheet__handle">
			<span class="filter-sheet__handle-bar"></span>
		</div>

		<div class="filter-sheet__header">
			<span class="filter-sheet__title">Filters</span>
			<button class="filter-sheet__close" id="filterSheetClose" aria-label="Close" type="button">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
			</button>
		</div>

		<!-- Categories -->
		<div class="filter-sheet-cats">
			<a href="<?php echo esc_url( $shop_url ); ?>"
			   class="filter-sheet-cat<?php echo ! $current_cat ? ' is-active' : ''; ?>">All</a>
			<?php foreach ( (array) $cat_terms as $cat ) : ?>
			<a href="<?php echo esc_url( get_term_link( $cat ) ); ?>"
			   class="filter-sheet-cat<?php echo ( $current_cat && $current_cat->term_id === $cat->term_id ) ? ' is-active' : ''; ?>">
				<?php echo esc_html( $cat->name ); ?>
			</a>
			<?php endforeach; ?>
		</div>

		<!-- Rarity checkboxes (for mobile filtering) -->
		<div class="filter-section">
			<div class="filter-section__title">Rarity</div>
			<div class="filter-section__body">
				<ul class="filter-list">
					<?php foreach ( $rarity_options as $slug => $opt ) : ?>
					<li>
						<label class="filter-check" data-rarity="<?php echo esc_attr( $slug ); ?>">
							<input type="checkbox" value="<?php echo esc_attr( $slug ); ?>">
							<span class="filter-check__box"></span>
							<span class="filter-check__dot" style="background:<?php echo esc_attr( $opt['color'] ); ?>"></span>
							<span class="filter-check__label"><?php echo esc_html( $opt['label'] ); ?></span>
						</label>
					</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>

		<!-- Price + Exterior form -->
		<form id="shopFilterFormMobile" method="get" action="<?php echo esc_url( $filter_action ); ?>">

			<div class="filter-section">
				<div class="filter-section__title">Price Range</div>
				<div class="filter-section__body">
					<div class="price-range">
						<div class="price-range__track-wrap">
							<div class="price-range__track">
								<div class="price-range__fill" id="priceRangeFillMob"></div>
							</div>
							<input type="range" class="price-range__input" id="priceMinMob"
							       name="min_price" min="0" max="2000" step="10"
							       value="<?php echo (int) $min_price; ?>">
							<input type="range" class="price-range__input" id="priceMaxMob"
							       name="max_price" min="0" max="2000" step="10"
							       value="<?php echo (int) $max_price; ?>">
						</div>
						<div class="price-range__values">
							<span class="price-range__val" id="priceValMinMob">$<?php echo number_format( $min_price ); ?></span>
							<span class="price-range__sep">—</span>
							<span class="price-range__val" id="priceValMaxMob">$<?php echo number_format( $max_price ); ?></span>
						</div>
					</div>
				</div>
			</div>

			<?php if ( ! empty( $ext_terms ) && ! is_wp_error( $ext_terms ) ) : ?>
			<div class="filter-section">
				<div class="filter-section__title">Exterior</div>
				<div class="filter-section__body">
					<ul class="filter-list">
						<?php foreach ( $ext_terms as $ext ) : ?>
						<li>
							<label class="filter-check" data-exterior="<?php echo esc_attr( $ext->slug ); ?>">
								<input type="checkbox"
								       name="filter_exterior"
								       value="<?php echo esc_attr( $ext->slug ); ?>"
								       <?php checked( $filter_ext, $ext->slug ); ?>>
								<span class="filter-check__box"></span>
								<span class="filter-check__label"><?php echo esc_html( $ext->name ); ?></span>
							</label>
						</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
			<?php endif; ?>

		</form>

		<div class="filter-sheet__footer">
			<a href="<?php echo esc_url( $filter_action ); ?>" class="filter-sheet__reset-btn">Reset</a>
		</div>

	</div><!-- /filter-sheet__panel -->
</div><!-- /filterSheet -->

</main><!-- /shop-page -->

<?php get_footer(); ?>
