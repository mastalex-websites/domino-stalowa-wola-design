<?php
/**
 * Template Name: Kontakt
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
			<span aria-current="page">Kontakt</span>
		</nav>
	</div>

	<header class="sub-title"><h1>Kontakt</h1></header>

	<section class="form-layout" id="zapytanie">
		<div class="form-introduction">
			<div class="prose">
				<p>Biuro Nieruchomości DOMINO, al. Jana Pawła II 25/2 (budynek TKB, parter), 37-450 Stalowa Wola.</p>
				<p>
					<a href="tel:+48509026303">509 026 303</a> ·
					<a href="tel:+48535026333">535 026 333</a> ·
					<a href="tel:+48153070360">15 30 70 360</a> ·
					<a href="mailto:domino@nieruchomosci-stw.pl">domino@nieruchomosci-stw.pl</a>
				</p>
				<p><a href="https://www.google.com/maps?cid=16016952406225005000" rel="noopener" target="_blank">Zobacz biuro w Mapach Google</a></p>
			</div>
			<img alt="Nieruchomości DOMINO" loading="lazy" src="<?php echo esc_url( $assets . '/domino-detail.jpg' ); ?>"/>
		</div>

		<div class="form-panel">
			<?php if ( isset( $_GET['domino_sent'] ) && '1' === $_GET['domino_sent'] ) : ?>
				<p style="margin:0 0 18px;font-weight:600;color:#1e4620;">Dziękujemy! Wiadomość została wysłana.</p>
			<?php endif; ?>
			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="message-form" method="post">
				<input name="action" type="hidden" value="domino_contact"/>
				<input name="domino_subject" type="hidden" value="Zapytanie ze strony – Kontakt"/>
				<?php wp_nonce_field( 'domino_contact_form', 'domino_nonce' ); ?>
				<input aria-hidden="true" autocomplete="off" name="website_url" style="display:none" tabindex="-1" type="text"/>
				<label>Imię<input name="Imię" placeholder="Wpisz swoje imię" required="" type="text"/></label>
				<label>E-mail<input name="E-mail" placeholder="Wpisz swój e-mail" required="" type="email"/></label>
				<label>Telefon<input name="Telefon" placeholder="Wpisz nr telefonu" required="" type="tel"/></label>
				<label>Wiadomość<textarea name="Wiadomość" placeholder="Wiadomość" required="" rows="5"></textarea></label>
				<label class="f-check"><input required="" type="checkbox"/><span>Potwierdzam zapoznanie się z informacją o przetwarzaniu danych osobowych.</span></label>
				<details class="privacy-details">
					<summary>Informacja o przetwarzaniu danych</summary>
					<p>Administratorem danych jest Biuro Nieruchomości DOMINO, al. Jana Pawła II 25/2, 37-450 Stalowa Wola, e-mail: domino@nieruchomosci-stw.pl. Dane przetwarzamy w celu odpowiedzi na zapytanie i podjęcia działań przed zawarciem umowy (art. 6 ust. 1 lit. b i f RODO).</p>
				</details>
				<button class="btn btn-dark" type="submit">Wyślij</button>
			</form>
		</div>
	</section>
</main>
<?php get_footer(); ?>
