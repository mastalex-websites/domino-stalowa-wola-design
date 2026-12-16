# Instrukcja wdrożenia motywu WordPress — Biuro Nieruchomości DOMINO

Pakiet zawiera gotowy, samodzielny motyw WordPress (`domino-theme.zip`) zaprojektowany specjalnie dla **nieruchomosci-stw.pl** i w pełni kompatybilny z istniejącą bazą ofert (**RealHomes / Easy Real Estate**).

---

## Co pozostaje bez zmian (zero utraty danych)

Motyw korzysta bezpośrednio z obecnej bazy WordPress:
- Typ wpisu ofert: **`property`** (wszystkie istniejące mieszkania, domy, działki i lokale wyświetlą się automatycznie).
- Taksonomie: **`property-status`** (`/oferta/...`) oraz **`property-city`** (`/property-city/...`).
- Pola meta RealHomes: `REAL_HOMES_property_price`, `REAL_HOMES_property_size`, `REAL_HOMES_property_lot_size`, `REAL_HOMES_property_bedrooms`, `REAL_HOMES_property_bathrooms`, `REAL_HOMES_property_year_built`, `REAL_HOMES_property_id`, `REAL_HOMES_property_images`, `REAL_HOMES_additional_details_list`.
- Wpisy blogowe (`post`) oraz załączniki w Bibliotece Mediów.

> **Ważne:** Wtyczkę **Easy Real Estate** należy pozostawić aktywną (zapewnia panel edycji ofert w WP-Admin). Motyw posiada również bezpieczny fallback rejestracji typów wpisów, gdyby wtyczka była wyłączona.

---

## Instrukcja instalacji (5 minut)

1. **Kopia zapasowa:** Przed zmianą zalecamy standardowy backup bazy i plików (np. UpdraftPlus lub snapshot na hostingu).
2. **Wgranie motywu:**
   - W panelu WP-Admin przejdź do: **Wygląd → Motywy → Dodaj nowy → Wyślij motyw na serwer**.
   - Wybierz plik **`domino-theme.zip`** i kliknij **Zainstaluj teraz**.
   - Kliknij **Włącz** (Aktywuj).
3. **Odświeżenie adresów URL (Permalinks):**
   - Przejdź do: **Ustawienia → Bezpośrednie odnośniki** i kliknij **Zapisz zmiany** (bez zmiany ustawień — odświeży reguły przepisywania URL).
4. **Sprawdzenie stron i szablonów:**
   - **Ustawienia → Czytanie:** ustaw stronę główną jako statyczną (motyw automatycznie użyje `front-page.php`).
   - Podstrony ze slugami `/oferty/`, `/o-firmie/`, `/faq/`, `/kontakt/`, `/dodaj-nieruchomosc/`, `/kalkulator-oplat/`, `/properties-search/` automatycznie podpinają odpowiednie szablony (`page-*.php`). Jeśli któraś strona ma inny slug, wybierz odpowiedni szablon w prawym panelu edycji strony (**Atrybuty strony → Szablon**).
5. **Formularze kontaktowe (e-mail):**
   - Wszystkie formularze (*Kontakt*, *Zgłoś nieruchomość*, *Zapytanie o ofertę*) wysyłają wiadomości natywnie przez `wp_mail()` z zabezpieczeniem CSRF (`wp_nonce`) i polem antyspamowym (honeypot).
   - Domyślny adresat to adres administratora z **Ustawienia → Ogólne → Adres e-mail administracji** (można go też nadpisać filtrem `domino_contact_recipient` w `functions.php`).

---

## Bezpieczny powrót do starej wersji (Rollback)

W dowolnym momencie można wrócić do poprzedniego wyglądu w 10 sekund:
**Wygląd → Motywy → aktywuj z powrotem `RealHomes Child`**. Żadne dane w bazie nie są modyfikowane.

---

## Zawartość motywu `domino-theme`

- `style.css` — nagłówek motywu WordPress
- `functions.php` — ładowanie zasobów, odczyt pól `REAL_HOMES_*`, obsługa formularzy `wp_mail()`
- `header.php`, `footer.php` — stały pasek nawigacji (przezroczysty nad Hero, stały przy przewijaniu), wyśrodkowane menu mobilne, stopka
- `front-page.php` — strona główna z wyszukiwarką Hero, zakładkami podejścia, dynamiczną karuzelą polecanych ofert, usługami, partnerami i blogiem
- `archive-property.php`, `taxonomy-property-status.php`, `taxonomy-property-city.php`, `page-oferty.php`, `page-properties-search.php` — katalog ofert z filtrami na żywo i stylowanymi listami rozwijanymi
- `single-property.php` — karta oferty w układzie dwukolumnowym z galerią, przypiętym podsumowaniem ceny/kontaktu i formularzem
- `index.php`, `single.php`, `page.php`, `404.php` — blog, pojedynczy wpis, strony ogólne, 404
- `page-o-firmie.php`, `page-faq.php`, `page-kontakt.php`, `page-dodaj-nieruchomosc.php`, `page-kalkulator-oplat.php` — dedykowane podstrony
- `assets/` — style (`styles.css`, `pages.css`), skrypty (`site.js`, `pages.js`, `navigation.js`, `costs.mjs`) i grafiki
