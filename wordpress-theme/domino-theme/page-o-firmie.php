<?php
/**
 * Template Name: O firmie
 */
get_header();
$assets = get_template_directory_uri() . '/assets';
?>
<main class="subpage-main" id="tresc">
	<div class="sub-navigation">
		<button class="back-link" data-back="" type="button">← Wróć</button>
		<nav aria-label="Okruszki" class="crumbs">
			<a data-home-link="" href="<?php echo esc_url( home_url( '/' ) ); ?>">Strona główna</a>
			<span>/</span>
			<span aria-current="page">O firmie</span>
		</nav>
	</div>

	<header class="sub-title"><h1>O firmie</h1></header>

	<section class="about-company">
		<figure>
			<img alt="Marta Świątek i Justyna Dzięgiel-Czerwiak" loading="lazy" src="<?php echo esc_url( $assets . '/section-photo-12.jpeg' ); ?>"/>
		</figure>
		<div class="prose">
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
				<?php if ( trim( get_the_content() ) ) : ?>
					<?php the_content(); ?>
				<?php else : ?>
					<p>W Biurze Nieruchomości DOMINO kompleksowo prowadzimy proces sprzedaży i zakupu nieruchomości – od opracowania strategii i profesjonalnego przygotowania oferty po bezpieczne sfinalizowanie transakcji. Każdą nieruchomość traktujemy indywidualnie, opierając działania na znajomości rynku, doświadczeniu oraz skutecznych rozwiązaniach marketingowych.</p>
					<p>Współpracujemy ze sprawdzonymi kancelariami notarialnymi, rzeczoznawcami oraz partnerami finansowymi, zapewniając pełne bezpieczeństwo formalne i sprawny przebieg całego procesu, również w zakresie finansowania zakupu nieruchomości.</p>
					<p>Od 2012 roku budujemy silną pozycję na rynku nieruchomości, łącząc wysokie standardy obsługi z realną skutecznością działania.</p>
					<p>Z wyrazami szacunku<br/>Marta Świątek, Justyna Dzięgiel-Czerwiak</p>
				<?php endif; ?>
			<?php endwhile; endif; ?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
