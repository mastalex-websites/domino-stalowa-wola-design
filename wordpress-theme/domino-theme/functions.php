<?php
/**
 * DOMINO Nieruchomości — WordPress Theme Functions
 * Compatible with RealHomes / Easy Real Estate CPT (`property`) & taxonomies (`property-status`, `property-city`).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DOMINO_THEME_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function domino_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Nawigacja główna', 'domino-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'domino_theme_setup' );

/**
 * Fallback registration of `property` CPT & taxonomies ONLY if Easy Real Estate plugin is not active.
 * When Easy Real Estate IS active (standard on nieruchomosci-stw.pl), its existing definitions are preserved untouched.
 */
function domino_register_fallback_property_types() {
	if ( ! post_type_exists( 'property' ) ) {
		register_post_type(
			'property',
			array(
				'labels'       => array(
					'name'          => 'Nieruchomości',
					'singular_name' => 'Nieruchomość',
				),
				'public'       => true,
				'has_archive'  => 'oferty',
				'rewrite'      => array( 'slug' => 'nieruchomosc', 'with_front' => false ),
				'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
				'menu_icon'    => 'dashicons-building',
				'show_in_rest' => true,
			)
		);
	}

	if ( ! taxonomy_exists( 'property-status' ) ) {
		register_taxonomy(
			'property-status',
			array( 'property' ),
			array(
				'label'        => 'Kategorie ofert',
				'hierarchical' => true,
				'rewrite'      => array( 'slug' => 'oferta', 'with_front' => false ),
				'show_in_rest' => true,
			)
		);
	}

	if ( ! taxonomy_exists( 'property-city' ) ) {
		register_taxonomy(
			'property-city',
			array( 'property' ),
			array(
				'label'        => 'Lokalizacje',
				'hierarchical' => true,
				'rewrite'      => array( 'slug' => 'property-city', 'with_front' => false ),
				'show_in_rest' => true,
			)
		);
	}
}
add_action( 'init', 'domino_register_fallback_property_types', 20 );

/**
 * Enqueue Google Fonts, CSS, and ES Module scripts.
 */
function domino_enqueue_assets() {
	$theme_uri = get_template_directory_uri();

	wp_enqueue_style(
		'domino-google-fonts',
		'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'domino-styles',
		$theme_uri . '/assets/styles.css',
		array( 'domino-google-fonts' ),
		DOMINO_THEME_VERSION
	);

	if ( is_front_page() ) {
		wp_enqueue_script(
			'domino-site',
			$theme_uri . '/assets/site.js',
			array(),
			DOMINO_THEME_VERSION,
			true
		);
	} else {
		wp_enqueue_style(
			'domino-pages',
			$theme_uri . '/assets/pages.css',
			array( 'domino-styles' ),
			DOMINO_THEME_VERSION
		);

		wp_enqueue_script(
			'domino-pages',
			$theme_uri . '/assets/pages.js',
			array(),
			DOMINO_THEME_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'domino_enqueue_assets' );

/**
 * Mark our ES module scripts with type="module".
 */
function domino_script_type_module( $tag, $handle, $src ) {
	if ( in_array( $handle, array( 'domino-site', 'domino-pages' ), true ) ) {
		return '<script type="module" src="' . esc_url( $src ) . '"></script>' . "\n";
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'domino_script_type_module', 10, 3 );

/**
 * Add body classes matching our CSS architecture.
 */
function domino_body_classes( $classes ) {
	if ( ! is_front_page() ) {
		$classes[] = 'interior-page';
	}
	if ( is_singular( 'property' ) ) {
		$classes[] = 'property-page';
	} elseif ( is_post_type_archive( 'property' ) || is_tax( array( 'property-status', 'property-city', 'property-type' ) ) || is_page_template( 'page-oferty.php' ) ) {
		$classes[] = 'catalog-page';
	} elseif ( is_page_template( 'page-o-firmie.php' ) ) {
		$classes[] = 'company-page';
	} elseif ( is_page_template( 'page-faq.php' ) ) {
		$classes[] = 'faq-page';
	} elseif ( is_page_template( 'page-kalkulator-oplat.php' ) ) {
		$classes[] = 'calculator-page';
	} elseif ( is_page_template( array( 'page-kontakt.php', 'page-dodaj-nieruchomosc.php' ) ) ) {
		$classes[] = 'form-page';
	}
	return $classes;
}
add_filter( 'body_class', 'domino_body_classes' );

/**
 * Helper: Extract structured RealHomes / Easy Real Estate metadata for a property post.
 */
function domino_get_property_data( $post_id ) {
	$raw_price = get_post_meta( $post_id, 'REAL_HOMES_property_price', true );
	$price_num = is_numeric( $raw_price ) ? (float) $raw_price : 0;

	$size_raw     = get_post_meta( $post_id, 'REAL_HOMES_property_size', true );
	$lot_raw      = get_post_meta( $post_id, 'REAL_HOMES_property_lot_size', true );
	$lot_postfix  = get_post_meta( $post_id, 'REAL_HOMES_property_lot_size_postfix', true );
	$bedrooms     = get_post_meta( $post_id, 'REAL_HOMES_property_bedrooms', true );
	$bathrooms    = get_post_meta( $post_id, 'REAL_HOMES_property_bathrooms', true );
	$year_built   = get_post_meta( $post_id, 'REAL_HOMES_property_year_built', true );
	$property_id  = get_post_meta( $post_id, 'REAL_HOMES_property_id', true );
	$floor        = '';

	$extra_details = get_post_meta( $post_id, 'REAL_HOMES_additional_details_list', true );
	if ( is_array( $extra_details ) ) {
		foreach ( $extra_details as $pair ) {
			if ( is_array( $pair ) && count( $pair ) >= 2 ) {
				$k = mb_strtolower( trim( (string) $pair[0] ) );
				if ( false !== strpos( $k, 'piętro' ) || false !== strpos( $k, 'pietro' ) ) {
					$floor = trim( (string) $pair[1] );
				}
			}
		}
	}

	$status_terms = get_the_terms( $post_id, 'property-status' );
	$cat_slugs    = array();
	$cat_names    = array();
	if ( is_array( $status_terms ) ) {
		foreach ( $status_terms as $term ) {
			$cat_slugs[] = $term->slug;
			$cat_names[] = $term->name;
		}
	}

	$city_terms = get_the_terms( $post_id, 'property-city' );
	$city_name  = ( is_array( $city_terms ) && ! empty( $city_terms ) ) ? $city_terms[0]->name : '';

	$area_num = 0;
	if ( preg_match( '/[0-9]+(?:[.,][0-9]+)?/', (string) $size_raw, $m ) ) {
		$area_num = (float) str_replace( ',', '.', $m[0] );
	}

	return array(
		'price_num'   => $price_num,
		'price_label' => $price_num > 0 ? number_format( $price_num, 0, ',', ' ' ) . ' zł' : 'Zapytaj o cenę',
		'size'        => trim( (string) $size_raw ),
		'area_num'    => $area_num,
		'lot'         => trim( trim( (string) $lot_raw ) . ' ' . trim( (string) $lot_postfix ) ),
		'bedrooms'    => trim( (string) $bedrooms ),
		'bathrooms'   => trim( (string) $bathrooms ),
		'floor'       => $floor,
		'year_built'  => trim( (string) $year_built ),
		'property_id' => trim( (string) $property_id ),
		'cat_slugs'   => $cat_slugs,
		'cat_names'   => $cat_names,
		'city'        => $city_name,
	);
}

/**
 * Helper: Get all gallery image URLs for a property (featured + REAL_HOMES_property_images).
 */
function domino_get_property_gallery( $post_id ) {
	$urls = array();

	$thumb_id = get_post_thumbnail_id( $post_id );
	if ( $thumb_id ) {
		$url = wp_get_attachment_image_url( $thumb_id, 'full' );
		if ( $url ) {
			$urls[] = $url;
		}
	}

	$gallery_ids = get_post_meta( $post_id, 'REAL_HOMES_property_images', false );
	if ( is_array( $gallery_ids ) ) {
		foreach ( $gallery_ids as $img_id ) {
			if ( is_array( $img_id ) ) {
				foreach ( $img_id as $nested_id ) {
					$u = wp_get_attachment_image_url( (int) $nested_id, 'full' );
					if ( $u && ! in_array( $u, $urls, true ) ) {
						$urls[] = $u;
					}
				}
			} else {
				$u = wp_get_attachment_image_url( (int) $img_id, 'full' );
				if ( $u && ! in_array( $u, $urls, true ) ) {
					$urls[] = $u;
				}
			}
		}
	}

	if ( empty( $urls ) ) {
		$urls[] = get_template_directory_uri() . '/assets/domino-hero.jpg';
	}

	return $urls;
}

/**
 * Native WordPress form handler (wp_mail) for Kontakt, Zapytanie o ofertę, and Zgłoś nieruchomość.
 */
function domino_handle_contact_form() {
	if ( ! isset( $_POST['domino_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['domino_nonce'] ) ), 'domino_contact_form' ) ) {
		wp_die( 'Nieprawidłowy token bezpieczeństwa. Wróć i spróbuj ponownie.', 403 );
	}

	// Honeypot anti-spam check
	if ( ! empty( $_POST['website_url'] ) ) {
		wp_safe_redirect( wp_get_referer() ?: home_url( '/' ) );
		exit;
	}

	$recipient = apply_filters( 'domino_contact_recipient', get_option( 'admin_email', 'domino@nieruchomosci-stw.pl' ) );
	$subject   = isset( $_POST['domino_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['domino_subject'] ) ) : 'Zapytanie ze strony DOMINO';
	$reply_to  = isset( $_POST['E-mail'] ) ? sanitize_email( wp_unslash( $_POST['E-mail'] ) ) : ( isset( $_POST['Email'] ) ? sanitize_email( wp_unslash( $_POST['Email'] ) ) : '' );

	$skip_keys = array( 'action', 'domino_nonce', 'domino_subject', 'website_url', '_wp_http_referer' );
	$lines     = array();
	foreach ( $_POST as $key => $val ) {
		if ( in_array( $key, $skip_keys, true ) ) {
			continue;
		}
		$clean_val = sanitize_textarea_field( wp_unslash( (string) $val ) );
		if ( '' !== $clean_val ) {
			$lines[] = sanitize_text_field( $key ) . ': ' . $clean_val;
		}
	}
	$referer = wp_get_referer();
	if ( $referer ) {
		$lines[] = 'Strona: ' . esc_url_raw( $referer );
	}

	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( is_email( $reply_to ) ) {
		$headers[] = 'Reply-To: ' . $reply_to;
	}

	$sent = wp_mail( $recipient, $subject, implode( "\n", $lines ), $headers );
	$back = add_query_arg( 'domino_sent', $sent ? '1' : '0', $referer ?: home_url( '/' ) );
	wp_safe_redirect( $back . '#zapytanie' );
	exit;
}
add_action( 'admin_post_domino_contact', 'domino_handle_contact_form' );
add_action( 'admin_post_nopriv_domino_contact', 'domino_handle_contact_form' );

/**
 * Helper: URL for offers archive page.
 */
function domino_offers_url() {
	$archive = get_post_type_archive_link( 'property' );
	return $archive ? $archive : home_url( '/oferty/' );
}
