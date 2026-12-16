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

	<header class="sub-title"><h1>Kalkulator opłat</h1></header>

	<section class="calculator-layout">
		<form class="calculator-form" data-calculator="">
			<fieldset>
				<legend>Rodzaj opłaty:</legend>
				<label class="radio-label"><input name="propertyType" type="radio" value="apartment"/>Mieszkanie spółdzielcze – własnościowe, mieszkanie stanowiące odrębną nieruchomość</label>
				<label class="radio-label"><input checked="" name="propertyType" type="radio" value="property"/>Nieruchomość (dom, działka)</label>
				<label class="radio-label"><input name="landRegister" type="checkbox"/>z księgą wieczystą</label>
			</fieldset>
			<label>Cena nieruchomości: <span>PLN</span><input min="0" name="price" required="" step="1000" type="number" value="0"/></label>
			<label>Podatek od czynności cywilnoprawnych
				<select name="tax">
					<option value="2">2%</option>
					<option value="0">0%</option>
				</select>
			</label>
			<label>Wynagrodzenie Agencji Nieruchomości(%):
				<select name="commission">
					<option value="0">0</option>
					<option value="1.0">1</option>
					<option value="1.5">1.5</option>
					<option selected="" value="2.0">2</option>
					<option value="2.5">2.5</option>
					<option value="3.0">3</option>
				</select>
			</label>
			<button class="pill" type="submit">Oblicz ↗</button>
			<p class="calculator-note">Kalkulator pozwala zapoznać się z orientacyjnymi kosztami zakupu nieruchomości.</p>
		</form>

		<div class="calculator-results">
			<h2>Opłaty przy zakupie</h2>
			<dl aria-live="polite">
				<div class="calculation-row"><dt>Podatek od czynności cywilnoprawnych</dt><dd><output data-cost="pcc">0,00 zł</output></dd></div>
				<div class="calculation-row"><dt>Taksa notarialna:</dt><dd><output data-cost="notary">0,00 zł</output></dd></div>
				<div class="calculation-row"><dt>VAT od taksy notarialnej (23%):</dt><dd><output data-cost="vat">0,00 zł</output></dd></div>
				<div class="calculation-row"><dt>Wynagrodzenie Agencji:</dt><dd><output data-cost="agency">0,00 zł</output></dd></div>
				<div class="calculation-row"><dt>Koszty sądowe:</dt><dd><output data-cost="court">0,00 zł</output></dd></div>
				<div class="calculation-row"><dt>Wypisy aktu notarialnego (średnio z VAT-em):</dt><dd><output data-cost="copies">0,00 zł</output></dd></div>
				<div class="calculation-row"><dt>Taksa notarialna za wniosek do sądu (łącznie z VAT-em):</dt><dd><output data-cost="application">0,00 zł</output></dd></div>
				<div class="calculation-row calculation-total"><dt>Suma opłat:</dt><dd><output data-cost="fees">0,00 zł</output></dd></div>
				<div class="calculation-row calculation-total"><dt>Całkowity koszt transakcji:</dt><dd><output data-cost="total">0,00 zł</output></dd></div>
			</dl>
		</div>
	</section>
</main>
<?php get_footer(); ?>
