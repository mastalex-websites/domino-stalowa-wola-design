<?php
/**
 * Generic Page template
 */
get_header();

while ( have_posts() ) :
	the_post();
	?>
<main class="subpage-main" id="tresc">
	<div class="sub-navigation">
		<button class="back-link" data-back="" type="button">← Wróć</button>
		<nav aria-label="Okruszki" class="crumbs">
			<a data-home-link="" href="<?php echo esc_url( home_url( '/' ) ); ?>">Strona główna</a>
			<span>/</span>
			<span aria-current="page"><?php the_title(); ?></span>
		</nav>
	</div>

	<header class="sub-title">
		<h1><?php the_title(); ?></h1>
	</header>

	<article class="prose" style="max-width:820px;margin:0 auto;">
		<?php the_content(); ?>
	</article>
</main>
	<?php
endwhile;
get_footer();
