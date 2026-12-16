<?php
/**
 * Property Catalog Archive (used by archive-property, taxonomy-property-status, taxonomy-property-city, page-oferty)
 */
get_header();

$assets           = get_template_directory_uri() . '/assets';
$queried          = get_queried_object();
$context          = 'all';
$default_category = '';
$default_city     = '';
$page_heading     = 'Wszystkie oferty';

if ( is_tax( 'property-status' ) && $queried instanceof WP_Term ) {
	$context          = 'category';
	$default_category = $queried->slug;
	$page_heading     = $queried->name;
} elseif ( is_tax( 'property-city' ) && $queried instanceof WP_Term ) {
	$context      = 'city';
	$default_city = $queried->name;
	$page_heading = 'Nieruchomości: ' . $queried->name;
}

$statuses = get_terms( array( 'taxonomy' => 'property-status', 'hide_empty' => true ) );
$cities   = get_terms( array( 'taxonomy' => 'property-city', 'hide_empty' => true ) );

$query_args = array(
	'post_type'      => 'property',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
);
if ( 'category' === $context && $default_category ) {
	$query_args['tax_query'] = array(
		array(
			'taxonomy' => 'property-status',
			'field'    => 'slug',
			'terms'    => $default_category,
		),
	);
} elseif ( 'city' === $context && $queried instanceof WP_Term ) {
	$query_args['tax_query'] = array(
		array(
			'taxonomy' => 'property-city',
			'field'    => 'term_id',
			'terms'    => $queried->term_id,
		),
	);
}

$catalog = new WP_Query( $query_args );
?>
<main class="subpage-main" id="tresc">
	<div class="sub-navigation">
		<button class="back-link" data-back="" type="button">← Wróć</button>
		<nav aria-label="Okruszki" class="crumbs">
			<a data-home-link="" href="<?php echo esc_url( home_url( '/' ) ); ?>">Strona główna</a>
			<span>/</span>
			<span aria-current="page"><?php echo esc_html( $page_heading ); ?></span>
		</nav>
	</div>

	<header class="catalog-cover">
		<img alt="" src="<?php echo esc_url( $assets . '/domino-hero.jpg' ); ?>"/>
		<div><h1><?php echo esc_html( $page_heading ); ?></h1></div>
	</header>

	<div class="catalog-layout">
		<aside class="filter-column">
			<details class="filter-drawer" open="">
				<summary>Filtry</summary>
				<form class="catalog-filters" data-context="<?php echo esc_attr( $context ); ?>" data-default-category="<?php echo esc_attr( $default_category ); ?>" data-default-city="<?php echo esc_attr( $default_city ); ?>" data-filters="">
					<label>Kategoria nieruchomości
						<select data-f="cat">
							<option value="">Wybierz</option>
							<?php if ( ! is_wp_error( $statuses ) ) : ?>
								<?php foreach ( $statuses as $term ) : ?>
									<option value="<?php echo esc_attr( $term->slug ); ?>"<?php selected( $default_category, $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
					</label>
					<label>Lokalizacja
						<select data-f="city">
							<option value="">Wybierz</option>
							<?php if ( ! is_wp_error( $cities ) ) : ?>
								<?php foreach ( $cities as $term ) : ?>
									<option value="<?php echo esc_attr( $term->name ); ?>"<?php selected( $default_city, $term->name ); ?>><?php echo esc_html( $term->name ); ?></option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
					</label>
					<details class="filters-more" data-rd="" open="">
						<summary>Więcej opcji</summary>
						<div>
							<label>Powierzchnia od (m²)<input data-f="amin" min="0" type="number"/></label>
							<label>Powierzchnia do (m²)<input data-f="amax" min="0" type="number"/></label>
							<label>Cena od<input data-f="pmin" min="0" type="number"/></label>
							<label>Cena do<input data-f="pmax" min="0" type="number"/></label>
						</div>
					</details>
					<button class="btn btn-dark" type="submit">Szukaj</button>
				</form>
			</details>

			<?php if ( ! is_wp_error( $statuses ) && ! empty( $statuses ) ) : ?>
				<div class="category-directory">
					<h2>Oferta:</h2>
					<?php foreach ( $statuses as $term ) : ?>
						<a class="cat-pill" href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</aside>

		<section aria-label="Oferty nieruchomości" class="catalog-results">
			<p aria-live="polite" class="result-count" data-result-count=""></p>
			<div class="catalog-grid" data-catalog="">
				<?php
				if ( $catalog->have_posts() ) :
					while ( $catalog->have_posts() ) :
						$catalog->the_post();
						$pdata   = domino_get_property_data( get_the_ID() );
						$thumb   = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' ) ?: domino_get_property_gallery( get_the_ID() )[0];
						?>
						<a class="catalog-card"
							data-area="<?php echo esc_attr( (string) round( $pdata['area_num'] ) ); ?>"
							data-cats="<?php echo esc_attr( implode( ' ', $pdata['cat_slugs'] ) ); ?>"
							data-city="<?php echo esc_attr( $pdata['city'] ); ?>"
							data-price="<?php echo esc_attr( (string) round( $pdata['price_num'] ) ); ?>"
							href="<?php the_permalink(); ?>">
							<div class="catalog-photo">
								<img alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" src="<?php echo esc_url( $thumb ); ?>"/>
								<span aria-hidden="true">↗</span>
							</div>
							<div class="catalog-caption">
								<h2><?php the_title(); ?></h2>
								<div class="catalog-meta">
									<?php if ( $pdata['bedrooms'] ) : ?><span>Pokoje <?php echo esc_html( $pdata['bedrooms'] ); ?></span><?php endif; ?>
									<?php if ( $pdata['bathrooms'] ) : ?><span>Łazienki <?php echo esc_html( $pdata['bathrooms'] ); ?></span><?php endif; ?>
									<?php if ( $pdata['size'] ) : ?><span>Powierzchnia <?php echo esc_html( $pdata['size'] ); ?></span><?php endif; ?>
									<?php if ( $pdata['lot'] ) : ?><span>Działka <?php echo esc_html( $pdata['lot'] ); ?></span><?php endif; ?>
								</div>
								<strong><?php echo esc_html( $pdata['price_label'] ); ?></strong>
								<span class="card-action">Zobacz nieruchomość ↗</span>
							</div>
						</a>
						<?php
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
			<p class="empty-results" data-empty="" hidden="">Brak ofert spełniających wybrane kryteria.</p>
			<button class="pill load-catalog" data-load-more="" hidden="" type="button">Pokaż więcej ofert ↓</button>
		</section>
	</div>
</main>
<?php get_footer(); ?>
