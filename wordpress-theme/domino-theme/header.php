<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<meta name="theme-color" content="#e9edeb"/>
<meta name="site-base" content="<?php echo esc_url( home_url( '/' ) ); ?>"/>
<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/favicon.svg' ); ?>" type="image/svg+xml"/>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#tresc">Przejdź do treści</a>
<div class="page-shell">
<?php if ( ! is_front_page() ) : ?>
<header class="site-header">
	<nav aria-label="Nawigacja główna" class="nav">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">DOMINO<span>NIERUCHOMOŚCI</span></a>
		<div class="nav-links">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Strona główna</a>
			<a href="<?php echo esc_url( domino_offers_url() ); ?>"<?php echo ( is_post_type_archive( 'property' ) || is_tax( array( 'property-status', 'property-city' ) ) || is_page( 'oferty' ) ) ? ' aria-current="page"' : ''; ?>>Oferty</a>
			<a href="<?php echo esc_url( home_url( '/o-firmie/' ) ); ?>"<?php echo is_page( 'o-firmie' ) ? ' aria-current="page"' : ''; ?>>O firmie</a>
			<a href="<?php echo esc_url( home_url( '/kalkulator-oplat/' ) ); ?>"<?php echo is_page( 'kalkulator-oplat' ) ? ' aria-current="page"' : ''; ?>>Kalkulator opłat</a>
			<a href="<?php echo esc_url( home_url( '/kategoria/blog/' ) ); ?>"<?php echo ( is_home() || is_category() || is_singular( 'post' ) ) ? ' aria-current="page"' : ''; ?>>Blog</a>
			<a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>"<?php echo is_page( 'faq' ) ? ' aria-current="page"' : ''; ?>>FAQ</a>
			<a href="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>"<?php echo is_page( 'kontakt' ) ? ' aria-current="page"' : ''; ?>>Kontakt</a>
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
</header>
<?php endif; ?>
