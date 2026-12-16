<?php
/**
 * 404 Not Found template
 */
get_header();
?>
<main class="subpage-main" id="tresc">
	<section class="missing-page">
		<p>404</p>
		<h1>Nie znaleziono strony</h1>
		<p style="margin:24px auto 34px;max-width:480px;color:#aeb8af;">Szukana oferta mogła zostać już sprzedana lub adres uległ zmianie.</p>
		<a class="pill" href="<?php echo esc_url( domino_offers_url() ); ?>">Zobacz aktualne oferty ↗</a>
	</section>
</main>
<?php get_footer(); ?>
