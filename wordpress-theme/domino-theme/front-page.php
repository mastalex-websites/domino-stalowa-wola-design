<?php
/**
 * Homepage template — Biuro Nieruchomości DOMINO
 */
get_header();
$assets = get_template_directory_uri() . '/assets';

// Query up to 6 latest properties for "Polecane oferty"
$featured_offers = new WP_Query(
	array(
		'post_type'      => 'property',
		'posts_per_page' => 6,
		'post_status'    => 'publish',
	)
);

// Query 3 latest blog posts
$latest_posts = new WP_Query(
	array(
		'post_type'      => 'post',
		'posts_per_page' => 3,
		'post_status'    => 'publish',
	)
);

$cities = get_terms(
	array(
		'taxonomy'   => 'property-city',
		'hide_empty' => true,
	)
);
$statuses = get_terms(
	array(
		'taxonomy'   => 'property-status',
		'hide_empty' => true,
	)
);
?>
<header class="hero" id="start">
	<div aria-label="Wizualizacja budynków mieszkalnych DOMINO" class="hero-visual" role="img"></div>
	<nav aria-label="Nawigacja główna" class="nav">
		<a aria-label="DOMINO, strona główna" class="brand" href="#start">DOMINO<span>NIERUCHOMOŚCI</span></a>
		<div class="nav-links">
			<a aria-current="page" href="<?php echo esc_url( home_url( '/' ) ); ?>">Strona główna</a>
			<a href="<?php echo esc_url( domino_offers_url() ); ?>">Oferty</a>
			<a href="<?php echo esc_url( home_url( '/o-firmie/' ) ); ?>">O firmie</a>
			<a href="<?php echo esc_url( home_url( '/kalkulator-oplat/' ) ); ?>">Kalkulator opłat</a>
			<a href="<?php echo esc_url( home_url( '/kategoria/blog/' ) ); ?>">Blog</a>
			<a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">FAQ</a>
			<a href="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>">Kontakt</a>
		</div>
		<a class="nav-submit" href="<?php echo esc_url( home_url( '/dodaj-nieruchomosc/' ) ); ?>">Zgłoś nieruchomość <span aria-hidden="true">↗</span></a>
		<details class="mobile-nav">
			<summary aria-label="Otwórz menu"><span></span><span></span></summary>
			<div class="dropdown-links">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Strona główna</a>
				<a href="<?php echo esc_url( domino_offers_url() ); ?>">Oferty</a>
				<a href="<?php echo esc_url( home_url( '/o-firmie/' ) ); ?>">O firmie</a>
				<a href="<?php echo esc_url( home_url( '/kalkulator-oplat/' ) ); ?>">Kalkulator opłat</a>
				<a href="<?php echo esc_url( home_url( '/kategoria/blog/' ) ); ?>">Blog</a>
				<a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">FAQ</a>
				<a href="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>">Kontakt</a>
				<a href="<?php echo esc_url( home_url( '/dodaj-nieruchomosc/' ) ); ?>">Zgłoś nieruchomość</a>
			</div>
		</details>
	</nav>
	<div class="hero-content">
		<h1>Doświadczenie, <br/>które prowadzi <br/><span>do dobrych decyzji.</span></h1>
		<p class="hero-description">Biuro Nieruchomości DOMINO w Stalowej Woli. Od 2012 roku sprzedaż, zakup i wynajem mieszkań, domów, lokali i działek, z pełnym wsparciem przy formalnościach.</p>
		<div class="hero-actions">
			<a class="button button-dark" href="#oferty">Zobacz oferty <span aria-hidden="true">↗</span></a>
			<a class="secondary-link" href="<?php echo esc_url( home_url( '/dodaj-nieruchomosc/' ) ); ?>">Zgłoś nieruchomość <span aria-hidden="true">↗</span></a>
		</div>
	</div>
	<div class="hero-bottom">
		<div aria-label="Informacje o biurze" class="hero-facts">
			<div><strong>2012</strong><span>od tego roku<br/>na lokalnym rynku</span></div>
			<div><strong>2<span>%</span></strong><span>standardowa prowizja<br/>za pośrednictwo</span></div>
		</div>
		<form action="<?php echo esc_url( domino_offers_url() ); ?>" aria-label="Wyszukiwarka nieruchomości" class="hero-search" id="hero-search" method="get">
			<label class="hero-search-field"><span>Kategoria</span>
				<select name="cat">
					<option value="">Wszystkie kategorie</option>
					<?php if ( ! is_wp_error( $statuses ) && ! empty( $statuses ) ) : ?>
						<?php foreach ( $statuses as $term ) : ?>
							<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></option>
						<?php endforeach; ?>
					<?php else : ?>
						<option value="mieszkania-sprzedaz">Mieszkania sprzedaż</option>
						<option value="mieszkania-wynajem">Mieszkania wynajem</option>
						<option value="domy-sprzedaz">Domy sprzedaż</option>
						<option value="domy-wynajem">Domy wynajem</option>
						<option value="dzialki-sprzedaz">Działki sprzedaż</option>
						<option value="inwestycje-deweloperskie">Inwestycje deweloperskie</option>
						<option value="lokale-sprzedaz">Lokale sprzedaż</option>
						<option value="lokale-wynajem">Lokale wynajem</option>
					<?php endif; ?>
				</select>
			</label>
			<label class="hero-search-field"><span>Lokalizacja</span>
				<select name="city">
					<option value="">Cały region</option>
					<?php if ( ! is_wp_error( $cities ) && ! empty( $cities ) ) : ?>
						<?php foreach ( $cities as $term ) : ?>
							<option value="<?php echo esc_attr( $term->name ); ?>"><?php echo esc_html( $term->name ); ?></option>
						<?php endforeach; ?>
					<?php else : ?>
						<option>Stalowa Wola</option>
						<option>Nisko</option>
						<option>Pysznica</option>
						<option>Rozwadów</option>
						<option>Ruda</option>
						<option>Jastkowice</option>
					<?php endif; ?>
				</select>
			</label>
			<label class="hero-search-field"><span>Powierzchnia od (m²)</span>
				<input inputmode="numeric" min="0" name="amin" placeholder="np. 50" type="number"/>
			</label>
			<label class="hero-search-field"><span>Cena do (zł)</span>
				<input inputmode="numeric" min="0" name="pmax" placeholder="np. 600 000" type="number"/>
			</label>
			<button class="hero-search-submit" type="submit">Szukaj <span aria-hidden="true">↗</span></button>
		</form>
	</div>
</header>

<main>
	<section aria-label="Dlaczego DOMINO" class="story" id="tresc">
		<p>Kupno albo sprzedaż domu to jedna z najważniejszych decyzji w życiu. Od 2012 roku prowadzimy przez nią klientów ze Stalowej Woli i okolic, od pierwszej rozmowy aż po akt notarialny.</p>
	</section>

	<section aria-label="Poznaj DOMINO" class="approach" id="podejscie">
		<div aria-label="Poznaj DOMINO" class="approach-tabs" role="tablist">
			<button aria-controls="indywidualnie" aria-selected="true" id="tab-indywidualnie" role="tab" tabindex="0" type="button">Nasze podejście</button>
			<button aria-controls="jak-dzialamy" aria-selected="false" id="tab-jak-dzialamy" role="tab" tabindex="-1" type="button">Zasady współpracy</button>
			<button aria-controls="opinie" aria-selected="false" id="tab-opinie" role="tab" tabindex="-1" type="button">Za co nas cenią</button>
		</div>
		<div aria-labelledby="tab-indywidualnie" class="approach-panel" id="indywidualnie" role="tabpanel" tabindex="0">
			<div class="approach-text">
				<h2>Żadna nieruchomość nie jest taka sama.</h2>
				<p>Dlatego do każdej podchodzimy osobno. Analizujemy rynek, dobieramy strategię i docieramy do osób, które naprawdę szukają takiego miejsca.</p>
			</div>
			<figure class="approach-panel-photo"><img alt="Wizualizacja nowych domów" loading="lazy" src="<?php echo esc_url( $assets . '/section-photo-05.jpg' ); ?>"/></figure>
		</div>
		<div aria-labelledby="tab-jak-dzialamy" class="approach-panel" hidden="" id="jak-dzialamy" role="tabpanel" tabindex="0">
			<div class="approach-text">
				<h2>Jasne zasady od początku do końca.</h2>
				<div class="commission"><strong>2%</strong><p>Tyle wynosi standardowa prowizja za pośrednictwo. Warunki ustalamy na samym początku współpracy.</p></div>
				<ul class="process-list">
					<li><div><h4>Strategia i oferta</h4><p>Poznajemy nieruchomość, ustalamy plan sprzedaży i przygotowujemy ofertę.</p></div></li>
					<li><div><h4>Promocja i prezentacje</h4><p>Publikujemy ogłoszenia w internecie i organizujemy spotkania z kupującymi.</p></div></li>
					<li><div><h4>Bezpieczna transakcja</h4><p>Pomagamy skompletować dokumenty i doprowadzamy sprawę do aktu notarialnego.</p></div></li>
				</ul>
				<a class="text-action" href="<?php echo esc_url( home_url( '/kalkulator-oplat/' ) ); ?>">Kalkulator opłat <span aria-hidden="true">↗</span></a>
			</div>
			<figure class="approach-panel-photo"><img alt="Wizualizacja nowych domów" loading="lazy" src="<?php echo esc_url( $assets . '/section-photo-05.jpg' ); ?>"/></figure>
		</div>
		<div aria-labelledby="tab-opinie" class="approach-panel" hidden="" id="opinie" role="tabpanel" tabindex="0">
			<div class="approach-text">
				<h2>Za co cenią nas klienci.</h2>
				<div aria-hidden="true" class="stars">★★★★★</div>
				<ul class="quality-list">
					<li><h4>Indywidualne podejście</h4><p>Każdy klient, prywatny czy firmowy, dostaje rozwiązanie dopasowane do siebie.</p></li>
					<li><h4>Sprawna obsługa</h4><p>Szybkie działanie i dobry kontakt na każdym etapie sprawy.</p></li>
					<li><h4>Pomoc w formalnościach</h4><p>Konkretne wskazówki i odpowiedzi na wszystkie pytania.</p></li>
					<li><h4>Współpraca na lata</h4><p>Klienci wracają do nas przy kolejnym kupnie, sprzedaży i najmie.</p></li>
				</ul>
			</div>
			<figure class="approach-panel-photo"><img alt="Marta Świątek i Justyna Dzięgiel-Czerwiak" loading="lazy" src="<?php echo esc_url( $assets . '/section-photo-12.jpeg' ); ?>"/></figure>
		</div>
	</section>

	<section aria-labelledby="projects-title" class="projects" id="oferty">
		<div class="project-intro">
			<h2 id="projects-title">Polecane oferty</h2>
			<div aria-label="Filtruj oferty" class="offer-filters" role="group">
				<button aria-pressed="true" data-filter="all" type="button">Wszystkie</button>
				<button aria-pressed="false" data-filter="mieszkanie" type="button">Mieszkania</button>
				<button aria-pressed="false" data-filter="dom" type="button">Domy</button>
				<button aria-pressed="false" data-filter="inwestycja" type="button">Inwestycje</button>
			</div>
			<a class="text-action" href="<?php echo esc_url( domino_offers_url() ); ?>">Wszystkie oferty <span aria-hidden="true">↗</span></a>
		</div>
		<div class="project-gallery">
			<div class="offer-stack">
				<?php
				if ( $featured_offers->have_posts() ) :
					while ( $featured_offers->have_posts() ) :
						$featured_offers->the_post();
						$pdata   = domino_get_property_data( get_the_ID() );
						$gallery = domino_get_property_gallery( get_the_ID() );
						$cats    = array();
						foreach ( $pdata['cat_slugs'] as $slug ) {
							if ( false !== strpos( $slug, 'mieszkan' ) ) {
								$cats[] = 'mieszkanie';
							}
							if ( false !== strpos( $slug, 'dom' ) ) {
								$cats[] = 'dom';
							}
							if ( false !== strpos( $slug, 'inwestyc' ) ) {
								$cats[] = 'inwestycja';
							}
						}
						if ( empty( $cats ) ) {
							$cats[] = 'all';
						}
						$meta_parts = array_filter(
							array(
								$pdata['city'],
								$pdata['size'] ? $pdata['size'] . ' m²' : '',
								$pdata['bedrooms'] ? $pdata['bedrooms'] . ' pok.' : '',
							)
						);
						?>
						<article class="offer-slide" data-category="<?php echo esc_attr( implode( ' ', array_unique( $cats ) ) ); ?>" hidden="">
							<a href="<?php the_permalink(); ?>">
								<img alt="<?php echo esc_attr( get_the_title() ); ?>" loading="eager" src="<?php echo esc_url( $gallery[0] ); ?>"/>
								<div class="offer-caption">
									<h3><?php the_title(); ?></h3>
									<?php if ( ! empty( $meta_parts ) ) : ?>
										<p><?php echo esc_html( implode( ' · ', $meta_parts ) ); ?></p>
									<?php endif; ?>
									<strong><?php echo esc_html( $pdata['price_label'] ); ?></strong>
									<span aria-hidden="true" class="offer-arrow">↗</span>
								</div>
							</a>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
			<div class="gallery-controls">
				<div>
					<button aria-label="Poprzednia oferta" id="previous-offer" type="button">←</button>
					<button aria-label="Następna oferta" id="next-offer" type="button">→</button>
				</div>
				<p aria-live="polite" id="offers-status"></p>
			</div>
		</div>
	</section>

	<section aria-labelledby="services-title" class="services-panel" id="uslugi">
		<div aria-hidden="true" class="services-backdrop"></div>
		<h2 id="services-title">Jak możemy pomóc</h2>
		<div class="service-cards">
			<a class="service-card" href="<?php echo esc_url( home_url( '/dodaj-nieruchomosc/' ) ); ?>">
				<h3>Sprzedaj</h3>
				<p>Przygotujemy ofertę, wypromujemy ją w internecie i zorganizujemy prezentacje dla kupujących.</p>
				<span aria-hidden="true" class="service-arrow">↗</span>
			</a>
			<a class="service-card" href="<?php echo esc_url( home_url( '/oferta/mieszkania-sprzedaz/' ) ); ?>">
				<h3>Kup</h3>
				<p>Znajdziemy mieszkanie, dom, lokal lub działkę i pomożemy w finansowaniu zakupu.</p>
				<span aria-hidden="true" class="service-arrow">↗</span>
			</a>
			<a class="service-card" href="<?php echo esc_url( home_url( '/oferta/mieszkania-wynajem/' ) ); ?>">
				<h3>Wynajmij</h3>
				<p>Mieszkania, domy i lokale na wynajem w Stalowej Woli oraz okolicach.</p>
				<span aria-hidden="true" class="service-arrow">↗</span>
			</a>
		</div>
	</section>

	<section aria-labelledby="partners-title" class="partners" id="partnerzy">
		<div class="partner-heading">
			<h2 id="partners-title">Sprawdzeni partnerzy</h2>
			<p>Współpracujemy z kancelariami notarialnymi, rzeczoznawcami i partnerami finansowymi, żeby cały proces był formalnie bezpieczny.</p>
		</div>
		<div class="partner-mosaic">
			<article class="partner-tile partner-tile-1">
				<img alt="Przygotowanie dokumentów do transakcji" loading="lazy" src="<?php echo esc_url( $assets . '/section-photo-03.jpeg' ); ?>"/>
				<div><h3>Kancelarie notarialne</h3><p>Dopilnujemy dokumentów i terminu aktu.</p></div>
			</article>
			<article class="partner-tile partner-tile-2">
				<img alt="Zabudowa mieszkaniowa" loading="lazy" src="<?php echo esc_url( $assets . '/section-photo-05.jpg' ); ?>"/>
				<div><h3>Rzeczoznawcy majątkowi</h3><p>Rzetelna ocena wartości nieruchomości.</p></div>
			</article>
			<article class="partner-tile partner-tile-3">
				<img alt="Analiza dokumentów finansowych" loading="lazy" src="<?php echo esc_url( $assets . '/section-photo-15.jpg' ); ?>"/>
				<div><h3>Finansowanie zakupu</h3><p>Wsparcie partnerów finansowych przy kredycie.</p></div>
			</article>
		</div>
	</section>

	<section aria-labelledby="journal-title" class="journal" id="blog">
		<div class="journal-heading">
			<h2 id="journal-title">Blog</h2>
			<p>Aktualności z biura i praktyczne informacje z rynku nieruchomości.</p>
		</div>
		<div class="journal-cards">
			<?php
			if ( $latest_posts->have_posts() ) :
				while ( $latest_posts->have_posts() ) :
					$latest_posts->the_post();
					$post_img = get_the_post_thumbnail_url( get_the_ID(), 'large' ) ?: ( $assets . '/section-photo-02.jpg' );
					?>
					<a class="journal-card" href="<?php the_permalink(); ?>">
						<img alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" src="<?php echo esc_url( $post_img ); ?>"/>
						<div>
							<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
							<h3><?php the_title(); ?></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '…' ) ); ?></p>
							<span aria-hidden="true">↗</span>
						</div>
					</a>
					<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
		<a class="text-action journal-all" href="<?php echo esc_url( home_url( '/kategoria/blog/' ) ); ?>">Wszystkie wpisy ↗</a>
	</section>

	<section aria-labelledby="conversation-title" class="conversation">
		<p>Planujesz sprzedaż lub zakup?</p>
		<h2 id="conversation-title">Porozmawiajmy</h2>
		<div class="calls">
			<a class="pill" href="tel:+48509026303">Zadzwoń: 509 026 303 <span aria-hidden="true">↗</span></a>
			<a class="pill" href="tel:+48535026333">Zadzwoń: 535 026 333 <span aria-hidden="true">↗</span></a>
		</div>
	</section>
</main>
<?php get_footer(); ?>
