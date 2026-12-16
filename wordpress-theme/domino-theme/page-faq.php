<?php
/**
 * Template Name: FAQ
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
			<span aria-current="page">Najczęstsze pytania</span>
		</nav>
	</div>

	<header class="sub-title"><h1>Najczęstsze pytania</h1></header>

	<section class="faq-layout">
		<div class="faq-photo">
			<img alt="Zabudowa mieszkaniowa" loading="lazy" src="<?php echo esc_url( $assets . '/domino-detail.jpg' ); ?>"/>
		</div>
		<div class="faq-answers">
			<details open="">
				<summary>Ile wynosi prowizja biura nieruchomości DOMINO?<span aria-hidden="true">+</span></summary>
				<p>Standardowa prowizja za pośrednictwo wynosi 2%. Warunki współpracy ustalamy na samym początku, zanim zaczniemy działać.</p>
			</details>
			<details>
				<summary>Jak wygląda sprzedaż mieszkania z DOMINO?<span aria-hidden="true">+</span></summary>
				<p>Najpierw poznajemy nieruchomość i ustalamy plan sprzedaży. Potem przygotowujemy ofertę, publikujemy ogłoszenia w internecie i organizujemy spotkania z kupującymi. Na końcu pomagamy skompletować dokumenty i doprowadzamy sprawę do aktu notarialnego.</p>
			</details>
			<details>
				<summary>Czy pomagacie w uzyskaniu kredytu?<span aria-hidden="true">+</span></summary>
				<p>Tak. Współpracujemy z partnerami finansowymi, którzy pomagają przy kredycie na zakup nieruchomości, a także z kancelariami notarialnymi i rzeczoznawcami majątkowymi.</p>
			</details>
			<details>
				<summary>Czy mogę kupić mieszkanie za pieniądze ze sprzedaży innej nieruchomości?<span aria-hidden="true">+</span></summary>
				<p>Tak. Jeśli chcesz sfinansować zakup ze sprzedaży innej nieruchomości, pomagamy na każdym etapie obu transakcji.</p>
			</details>
			<details>
				<summary>Dlaczego przy prezentacji trzeba okazać dowód osobisty?<span aria-hidden="true">+</span></summary>
				<p>Ze względów bezpieczeństwa prezentacja nieruchomości wiąże się z podaniem swoich danych i okazaniem dokumentu tożsamości.</p>
			</details>
		</div>
	</section>
</main>
<?php get_footer(); ?>
