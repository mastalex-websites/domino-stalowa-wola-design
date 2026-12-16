<?php
/**
 * Single Blog Post template
 */
get_header();

while ( have_posts() ) :
	the_post();
	$cover = get_the_post_thumbnail_url( get_the_ID(), 'full' );
	?>
<main class="subpage-main" id="tresc">
	<div class="sub-navigation">
		<button class="back-link" data-back="" type="button">← Wróć</button>
		<nav aria-label="Okruszki" class="crumbs">
			<a data-home-link="" href="<?php echo esc_url( home_url( '/' ) ); ?>">Strona główna</a>
			<span>/</span>
			<a href="<?php echo esc_url( home_url( '/kategoria/blog/' ) ); ?>">Blog</a>
			<span>/</span>
			<span aria-current="page"><?php the_title(); ?></span>
		</nav>
	</div>

	<header class="sub-title">
		<h1><?php the_title(); ?></h1>
		<p class="sub-lead"><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time></p>
	</header>

	<?php if ( $cover ) : ?>
		<figure class="editorial-cover">
			<img alt="<?php echo esc_attr( get_the_title() ); ?>" src="<?php echo esc_url( $cover ); ?>"/>
		</figure>
	<?php endif; ?>

	<article class="editorial-body">
		<div class="prose">
			<?php the_content(); ?>
		</div>
		<aside class="editorial-links">
			<a href="<?php echo esc_url( domino_offers_url() ); ?>">Zobacz wszystkie oferty ↗</a>
			<a href="<?php echo esc_url( home_url( '/dodaj-nieruchomosc/' ) ); ?>">Zgłoś nieruchomość ↗</a>
			<a href="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>">Kontakt z biurem ↗</a>
		</aside>
	</article>
</main>
	<?php
endwhile;
get_footer();
