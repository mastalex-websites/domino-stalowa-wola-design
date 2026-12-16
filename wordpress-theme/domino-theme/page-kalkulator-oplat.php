<?php
/**
 * Template Name: Kalkulator opłat
 */
get_header();
?>
<main class="subpage-main" id="tresc">
	<div class="sub-navigation">
		<button class="back-link" data-back="" type="button">← Wróć</button>
		<nav aria-label="Okruszki" class="crumbs">
			<a data-home-link="" href="<?php echo esc_url( home_url( '/' ) ); ?>">Strona główna</a>
			<span>/</span>
			<span aria-current="page">Kalkulator opłat</span>
		</nav>
	</div>

	<header class="sub-title">
		<h1>Kalkulator opłat</h1>
		<p class="sub-lead">Wpisz cenę nieruchomości, aby od razu sprawdzić orientacyjne koszty notarialne, podatek PCC, opłaty sądowe oraz prowizję przy zakupie.</p>
	</header>

	<section class="calculator-layout">
		<form class="calculator-form" data-calculator="">
			<fieldset>
				<legend>Wybierz typ nieruchomości</legend>
				<label class="radio-label"><input checked="" name="propertyType" type="radio" value="apartment"/>Mieszkanie (spółdzielcze własnościowe lub odrębna własność)</label>
				<label class="radio-label"><input name="propertyType" type="radio" value="property"/>Dom lub działka</label>
				<label class="radio-label"><input name="landRegister" type="checkbox"/>Założenie nowej księgi wieczystej (+ opłata sądowa)</label>
			</fieldset>
			<label>Cena nieruchomości (zł)<input min="0" name="price" placeholder="np. 450 000" required="" step="1000" type="number" value="450000"/></label>
			<label>Podatek od zakupu (PCC)
				<select name="tax">
					<option selected="" value="2">2% — rynek wtórny</option>
					<option value="0">0% — rynek pierwotny lub pierwsze mieszkanie</option>
				</select>
			</label>
			<label>Prowizja biura (%)
				<select name="commission">
					<option value="0">0%</option>
					<option value="1.0">1%</option>
					<option value="1.5">1,5%</option>
					<option selected="" value="2.0">2% (standardowa w DOMINO)</option>
					<option value="2.5">2,5%</option>
					<option value="3.0">3%</option>
				</select>
			</label>
			<p class="calculator-note">Kwoty przeliczają się automatycznie. Wyliczenia mają charakter orientacyjny i pomagają oszacować pełny budżet potrzebny przy zakupie.</p>
		</form>

		<div class="calculator-results">
			<h2>Szacunkowe koszty zakupu</h2>
			<dl aria-live="polite">
				<div class="calculation-row"><dt>Podatek PCC</dt><dd><output data-cost="pcc">0,00 zł</output></dd></div>
				<div class="calculation-row"><dt>Taksa notarialna</dt><dd><output data-cost="notary">0,00 zł</output></dd></div>
				<div class="calculation-row"><dt>VAT od taksy notarialnej (23%)</dt><dd><output data-cost="vat">0,00 zł</output></dd></div>
				<div class="calculation-row"><dt>Wynagrodzenie biura</dt><dd><output data-cost="agency">0,00 zł</output></dd></div>
				<div class="calculation-row"><dt>Opłaty sądowe</dt><dd><output data-cost="court">0,00 zł</output></dd></div>
				<div class="calculation-row"><dt>Wypisy aktu notarialnego (szacunkowo)</dt><dd><output data-cost="copies">0,00 zł</output></dd></div>
				<div class="calculation-row"><dt>Wniosek do sądu (taksa z VAT)</dt><dd><output data-cost="application">0,00 zł</output></dd></div>
				<div class="calculation-row calculation-total"><dt>Suma opłat dodatkowych</dt><dd><output data-cost="fees">0,00 zł</output></dd></div>
				<div class="calculation-row calculation-total"><dt>Łączny koszt z ceną nieruchomości</dt><dd><output data-cost="total">0,00 zł</output></dd></div>
			</dl>
		</div>
	</section>
</main>
<?php get_footer(); ?>
