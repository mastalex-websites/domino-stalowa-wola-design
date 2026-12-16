<?php
/**
 * Single Property Detail Template — 2-Column Editorial Layout with Sticky Sidebar
 */
get_header();

while ( have_posts() ) :
	the_post();
	$post_id = get_the_ID();
	$pdata   = domino_get_property_data( $post_id );
	$gallery = domino_get_property_gallery( $post_id );

	$primary_term = null;
	$status_terms = get_the_terms( $post_id, 'property-status' );
	if ( is_array( $status_terms ) && ! empty( $status_terms ) ) {
		$primary_term = $status_terms[0];
	}

	$facts = array_filter(
		array(
			'Pokoje'       => $pdata['bedrooms'],
			'Łazienki'     => $pdata['bathrooms'],
			'Piętro'       => $pdata['floor'],
			'Powierzchnia' => $pdata['size'] ? $pdata['size'] . ' m²' : '',
			'Rok budowy'   => $pdata['year_built'],
			'Działka'      => $pdata['lot'],
		)
	);
	?>
<main class="subpage-main" id="tresc">
	<div class="sub-navigation">
		<button class="back-link" data-back="" type="button">← Wróć</button>
		<nav aria-label="Okruszki" class="crumbs">
			<a data-home-link="" href="<?php echo esc_url( home_url( '/' ) ); ?>">Strona główna</a>
			<span>/</span>
			<?php if ( $primary_term ) : ?>
				<a href="<?php echo esc_url( get_term_link( $primary_term ) ); ?>"><?php echo esc_html( $primary_term->name ); ?></a>
				<span>/</span>
			<?php endif; ?>
			<span aria-current="page"><?php the_title(); ?></span>
		</nav>
	</div>

	<section class="property-showcase">
		<button aria-label="Powiększ zdjęcie" class="property-main-photo" type="button">
			<img alt="<?php echo esc_attr( get_the_title() ); ?>" src="<?php echo esc_url( $gallery[0] ); ?>"/>
		</button>
		<div class="property-title">
			<div>
				<h1><?php the_title(); ?></h1>
				<?php if ( $pdata['property_id'] ) : ?>
					<p>Nr oferty : <?php echo esc_html( $pdata['property_id'] ); ?></p>
				<?php endif; ?>
			</div>
			<strong><?php echo esc_html( $pdata['price_label'] ); ?></strong>
		</div>
	</section>

	<?php if ( count( $gallery ) > 1 ) : ?>
		<div aria-label="Zdjęcia nieruchomości" class="property-thumbnails">
			<?php foreach ( $gallery as $idx => $photo_url ) : ?>
				<button aria-label="Zdjęcie <?php echo esc_attr( (string) ( $idx + 1 ) ); ?>" aria-pressed="<?php echo 0 === $idx ? 'true' : 'false'; ?>" data-photo="<?php echo esc_url( $photo_url ); ?>" type="button">
					<img alt="<?php echo esc_attr( get_the_title() . ' – zdjęcie ' . ( $idx + 1 ) ); ?>" loading="lazy" src="<?php echo esc_url( $photo_url ); ?>"/>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $facts ) ) : ?>
		<dl class="property-facts property-facts-strip">
			<?php foreach ( $facts as $label => $value ) : ?>
				<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
	<?php endif; ?>

	<div class="property-information" id="property-information">
		<section class="description-block">
			<h2>Opis nieruchomości</h2>
			<div class="description-copy">
				<?php the_content(); ?>
			</div>
		</section>
	</div>

	<section class="inquiry-panel" id="zapytanie">
		<div>
			<h2>Kontakt</h2>
			<p class="side-c">
				<span>Biuro :</span> <a href="tel:+48153070360">15 30 70 360</a><br/>
				<a href="tel:+48509026303">509 026 303</a> · <a href="tel:+48535026333">535 026 333</a><br/>
				<a href="mailto:domino@nieruchomosci-stw.pl">domino@nieruchomosci-stw.pl</a>
			</p>
		</div>
		<?php if ( isset( $_GET['domino_sent'] ) && '1' === $_GET['domino_sent'] ) : ?>
			<div class="form-feedback"><strong>Dziękujemy!</strong> Twoja wiadomość została wysłana do Biura Nieruchomości DOMINO.</div>
		<?php endif; ?>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="message-form" method="post">
			<input name="action" type="hidden" value="domino_contact"/>
			<input name="domino_subject" type="hidden" value="<?php echo esc_attr( 'Zapytanie o ofertę: ' . get_the_title() ); ?>"/>
			<?php wp_nonce_field( 'domino_contact_form', 'domino_nonce' ); ?>
			<input aria-hidden="true" autocomplete="off" name="website_url" style="display:none" tabindex="-1" type="text"/>
			<label>Imię<input name="Imię" placeholder="Wpisz swoje imię" required="" type="text"/></label>
			<label>E-mail<input name="E-mail" placeholder="Wpisz swój e-mail" required="" type="email"/></label>
			<label>Telefon<input name="Telefon" placeholder="Wpisz nr telefonu" required="" type="tel"/></label>
			<label>Wiadomość<textarea name="Wiadomość" placeholder="Wiadomość" required="" rows="5"></textarea></label>
			<label class="f-check"><input required="" type="checkbox"/><span>Potwierdzam zapoznanie się z informacją o przetwarzaniu danych osobowych.</span></label>
			<details class="privacy-details">
				<summary>Informacja o przetwarzaniu danych</summary>
				<p>Administratorem danych jest Biuro Nieruchomości DOMINO, al. Jana Pawła II 25/2, 37-450 Stalowa Wola, e-mail: domino@nieruchomosci-stw.pl. Dane przetwarzamy w celu odpowiedzi na zapytanie i podjęcia działań przed zawarciem umowy (art. 6 ust. 1 lit. b i f RODO), przez czas potrzebny do obsługi zapytania, a następnie do upływu okresu przedawnienia roszczeń.</p>
			</details>
			<button class="btn btn-dark" type="submit">Wyślij</button>
		</form>
	</section>

	<?php
	$related_args = array(
		'post_type'      => 'property',
		'posts_per_page' => 3,
		'post__not_in'   => array( $post_id ),
		'post_status'    => 'publish',
	);
	if ( $primary_term ) {
		$related_args['tax_query'] = array(
			array(
				'taxonomy' => 'property-status',
				'field'    => 'term_id',
				'terms'    => $primary_term->term_id,
			),
		);
	}
	$related = new WP_Query( $related_args );
	if ( $related->have_posts() ) :
		?>
		<section class="related-properties">
			<h2><?php echo esc_html( $primary_term ? $primary_term->name : 'Podobne oferty' ); ?></h2>
			<div class="related-grid">
				<?php
				while ( $related->have_posts() ) :
					$related->the_post();
					$rdata  = domino_get_property_data( get_the_ID() );
					$rthumb = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' ) ?: domino_get_property_gallery( get_the_ID() )[0];
					?>
					<a class="catalog-card" href="<?php the_permalink(); ?>">
						<div class="catalog-photo">
							<img alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" src="<?php echo esc_url( $rthumb ); ?>"/>
							<span aria-hidden="true">↗</span>
						</div>
						<div class="catalog-caption">
							<h2><?php the_title(); ?></h2>
							<div class="catalog-meta">
								<?php if ( $rdata['bedrooms'] ) : ?><span>Pokoje <?php echo esc_html( $rdata['bedrooms'] ); ?></span><?php endif; ?>
								<?php if ( $rdata['size'] ) : ?><span>Powierzchnia <?php echo esc_html( $rdata['size'] ); ?></span><?php endif; ?>
							</div>
							<strong><?php echo esc_html( $rdata['price_label'] ); ?></strong>
							<span class="card-action">Zobacz nieruchomość ↗</span>
						</div>
					</a>
				<?php endwhile; ?>
			</div>
		</section>
		<?php
		wp_reset_postdata();
	endif;
	?>
</main>
	<?php
endwhile;
get_footer();
