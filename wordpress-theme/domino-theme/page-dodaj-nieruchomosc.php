<?php
/**
 * Template Name: Zgłoś nieruchomość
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
			<span aria-current="page">Zgłoś nieruchomość</span>
		</nav>
	</div>

	<header class="sub-title"><h1>Posiadasz nieruchomość? Sprzedaj / wynajmij ją z nami!</h1></header>

	<section class="form-layout" id="zapytanie">
		<div class="form-introduction">
			<div class="prose intro">
				<p>Chcesz sprzedać albo wynająć mieszkanie, dom, działkę lub lokal w Stalowej Woli lub okolicy? Wypełnij formularz albo zadzwoń: <a href="tel:+48509026303">509 026 303</a>, <a href="tel:+48535026333">535 026 333</a>.</p>
				<p>Najpierw poznajemy nieruchomość i ustalamy plan sprzedaży. Potem przygotowujemy ofertę, publikujemy ją w internecie i organizujemy prezentacje dla kupujących. Na końcu pomagamy skompletować dokumenty i doprowadzamy sprawę do aktu notarialnego.</p>
				<p>Standardowa prowizja za pośrednictwo wynosi 2%, a warunki ustalamy na samym początku współpracy.</p>
			</div>
			<img alt="Nieruchomości DOMINO" loading="lazy" src="<?php echo esc_url( $assets . '/domino-detail.jpg' ); ?>"/>
		</div>

		<div class="form-panel">
			<?php if ( isset( $_GET['domino_sent'] ) && '1' === $_GET['domino_sent'] ) : ?>
				<p style="margin:0 0 18px;font-weight:600;color:#1e4620;">Dziękujemy! Zgłoszenie nieruchomości zostało wysłane.</p>
			<?php endif; ?>
			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="message-form" method="post">
				<input name="action" type="hidden" value="domino_contact"/>
				<input name="domino_subject" type="hidden" value="Zgłoszenie nieruchomości ze strony"/>
				<?php wp_nonce_field( 'domino_contact_form', 'domino_nonce' ); ?>
				<input aria-hidden="true" autocomplete="off" name="website_url" style="display:none" tabindex="-1" type="text"/>
				<label>Rodzaj *
					<select name="Rodzaj" required="">
						<option value="">Rodzaj nieruchomości</option>
						<option>Sprzedam mieszkanie</option>
						<option>Wynajmę mieszkanie</option>
						<option>Sprzedam dom</option>
						<option>Wynajmę dom</option>
						<option>Sprzedam lokal</option>
						<option>Wynajmę lokal</option>
						<option>Sprzedam działkę</option>
					</select>
				</label>
				<label>Lokalizacja *
					<select name="Lokalizacja" required="">
						<option value="">Lokalizacja</option>
						<option>Stalowa Wola</option>
						<option>Nisko</option>
						<option>Pysznica</option>
						<option>Jastkowice</option>
						<option>Pilchów</option>
						<option>Agatówka</option>
						<option>inna lokalizacja</option>
					</select>
				</label>
				<label>Powierzchnia<input name="Powierzchnia" placeholder="Powierzchnia" type="number"/></label>
				<label>Pokoje<input name="Pokoje" placeholder="Pokoje" type="number"/></label>
				<label>Cena<input name="Cena" placeholder="Cena" type="number"/></label>
				<label class="w2">Opis<textarea name="Opis" placeholder="Opis nieruchomości..." rows="5"></textarea></label>
				<label>Imię *<input name="Imię" placeholder="Imię" required="" type="text"/></label>
				<label>Telefon *<input name="Telefon" placeholder="Telefon" required="" type="tel"/></label>
				<label>Email<input name="Email" placeholder="E-mail" type="email"/></label>
				<label class="f-check w2"><input required="" type="checkbox"/><span>Potwierdzam zapoznanie się z informacją o przetwarzaniu danych osobowych.</span></label>
				<details class="privacy-details">
					<summary>Informacja o przetwarzaniu danych</summary>
					<p>Administratorem danych jest Biuro Nieruchomości DOMINO, al. Jana Pawła II 25/2, 37-450 Stalowa Wola, e-mail: domino@nieruchomosci-stw.pl. Dane przetwarzamy w celu odpowiedzi na zapytanie i podjęcia działań przed zawarciem umowy (art. 6 ust. 1 lit. b i f RODO).</p>
				</details>
				<button class="btn btn-dark w2" type="submit">Wyślij</button>
			</form>
		</div>
	</section>
</main>
<?php get_footer(); ?>
