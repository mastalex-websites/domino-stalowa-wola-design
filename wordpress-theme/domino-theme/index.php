<?php
/**
 * Main index / Blog archive template
 */
get_header();
$assets  = get_template_directory_uri() . '/assets';
$heading = is_category() ? single_cat_title( '', false ) : 'Blog';
?>
<main class="subpage-main" id="tresc">
	<div class="sub-navigation">
		<button class="back-link" data-back="" type="button">← Wróć</button>
		<nav aria-label="Okruszki" class="crumbs">
			<a data-home-link="" href="<?php echo esc_url( home_url( '/' ) ); ?>">Strona główna</a>
			<span>/</span>
			<span aria-current="page"><?php echo esc_html( $heading ); ?></span>
		</nav>
	</div>

	<header class="sub-title">
		<h1><?php echo esc_html( $heading ); ?></h1>
		<p class="sub-lead">Aktualności z biura i praktyczne informacje z rynku nieruchomości.</p>
	</header>

	<section class="blog-archive">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				$thumb = get_the_post_thumbnail_url( get_the_ID(), 'large' ) ?: ( $assets . '/section-photo-02.jpg' );
				?>
				<a class="archive-card" href="<?php the_permalink(); ?>">
					<img alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" src="<?php echo esc_url( $thumb ); ?>"/>
					<div>
						<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
						<h2><?php the_title(); ?></h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '…' ) ); ?></p>
						<span>Czytaj wpis ↗</span>
					</div>
				</a>
				<?php
			endwhile;
		else :
			?>
			<p class="empty-results">Brak wpisów do wyświetlenia.</p>
		<?php endif; ?>
	</section>
</main>
<?php get_footer(); ?>
