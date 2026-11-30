<?php
/**
 * Frontend assets, site navigation and the shared quote form.
 */

require_once __DIR__ . '/icons.php';
require_once __DIR__ . '/quote.php';
require_once __DIR__ . '/design-review.php';
require_once __DIR__ . '/review-routes.php';

function blackfin_horizontal_logo( $on_dark = false ) {
	$file = $on_dark ? 'logo_blackfin-horizontal-white.svg' : 'logo_blackfin-horizontal.svg';
	return sprintf( '<img src="%s" width="184" height="50" alt="Blackfin Construction &amp; Painting">', esc_url( get_theme_file_uri( 'assets/' . $file ) ) );
}
if ( is_admin() ) {
	require_once __DIR__ . '/design-review-admin.php';
}

add_filter( 'render_block_core/group', static function ( $html, $block ) {
	if ( ! in_array( 'bf-hero-section', wp_parse_list( $block['attrs']['className'] ?? '' ), true )
		|| is_front_page() || ! is_page( array( 'residential', 'commercial' ) ) ) {
		return $html;
	}
	// Preserve WordPress's responsive image markup and native no-script first slide.
	$tags = new WP_HTML_Tag_Processor( $html );
	$first = true;
	while ( $tags->next_tag( array( 'tag_name' => 'FIGURE', 'class_name' => 'bf-hero-bgImg' ) ) && $tags->next_tag( 'IMG' ) ) {
		$tags->set_attribute( 'loading', $first ? 'eager' : 'lazy' );
		if ( $first ) {
			$tags->set_attribute( 'fetchpriority', 'high' );
		} else {
			$tags->remove_attribute( 'fetchpriority' );
		}
		$first = false;
	}
	return $tags->get_updated_html();
}, 10, 2 );

add_filter( 'render_block_core/image', static function ( $html, $block ) {
	$class = $block['attrs']['className'] ?? '';
	if ( ! in_array( $class, array( 'bf-project-lead-photo', 'bf-project-work-photo' ), true ) ) {
		return $html;
	}
	$image = new WP_HTML_Tag_Processor( $html );
	if ( $image->next_tag( 'IMG' ) ) {
		$lead = 'bf-project-lead-photo' === $class;
		$image->set_attribute( 'loading', $lead ? 'eager' : 'lazy' );
		if ( $lead ) {
			$image->set_attribute( 'fetchpriority', 'high' );
		}
	}
	return $image->get_updated_html();
}, 10, 2 );

function blackfin_service_areas() {
	return array( 'Tampa', 'St. Pete', 'Dunedin', 'Largo', 'Palm Harbor', 'Tarpon Springs', 'Clearwater', 'Belleaire', 'Wesley Chapel', 'Lutz', 'Sarasota', 'Bradenton' );
}

function blackfin_phone_link( $class, $icon_size = 0 ) {
	if ( get_option( 'blackfin_phone_pending', true ) ) {
		return '';
	}
	return sprintf( '<a class="%s" href="tel:+17273306041">%s(727) 330-6041</a>',
		esc_attr( $class ), $icon_size ? blackfin_icon( 'phone', $icon_size ) . ' ' : '' );
}

// Fill the existing navigation slots at render time so a saved header never stores the demo number.
add_filter( 'render_block_core/html', static function ( $html ) {
	if ( ! str_contains( $html, 'bf-nav-' ) || str_contains( $html, 'tel:' )
		|| ! get_option( 'blackfin_phone_pending', true )
		|| ! blackfin_review_environment() ) {
		return $html;
	}
	$slots = array(
		'bf-nav-mobileActions'  => array( 'bf-nav-mobilePhone', 16 ),
		'bf-nav-desktopActions' => array( 'bf-nav-phoneLink', 14 ),
	);
	foreach ( $slots as $container => list( $class, $size ) ) {
		$opening = '<div class="' . $container . '">';
		if ( str_contains( $html, $opening ) ) {
			$link = sprintf( '<a class="%s" href="tel:+17275550142" title="Development preview number">%s (727) 555-0142</a>', esc_attr( $class ), blackfin_icon( 'phone', $size ) );
			$html = str_replace( $opening, $opening . $link, $html );
		}
	}
	return $html;
} );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/site.css' );
	add_editor_style( 'assets/project-home.css' );
	add_editor_style( 'assets/design-chooser.css' );
} );

function blackfin_is_project_review_page() {
	return is_page() && 2 === blackfin_review_variant()
		&& ! is_page_template( array( 'project-home', 'project-home.html' ) );
}

function blackfin_is_interiors() {
	return 3 === blackfin_review_variant() || is_page_template( array( 'interiors-home', 'interiors-home.html' ) );
}

// Adapt the saved homepage blocks without duplicating service copy or project photos.
add_filter( 'render_block_core/group', static function ( $html, $block ) {
	$classes = wp_parse_list( $block['attrs']['className'] ?? '' );
	if ( ! is_page_template( array( 'interiors-home', 'interiors-home.html' ) ) ) {
		return $html;
	}
	if ( in_array( 'bf-gallery-featured', $classes, true ) ) {
		$section = new WP_HTML_Tag_Processor( $html );
		if ( $section->next_tag( 'section' ) && ! $section->get_attribute( 'id' ) ) {
			$section->set_attribute( 'id', 'selected-work' );
		}
		return $section->get_updated_html();
	}
	if ( ! in_array( 'bf-directory-card', $classes, true ) ) {
		return $html;
	}
	$link = new WP_HTML_Tag_Processor( $html );
	if ( ! $link->next_tag( 'a' ) ) {
		return $html;
	}
	$slug = basename( untrailingslashit( (string) wp_parse_url( $link->get_attribute( 'href' ), PHP_URL_PATH ) ) );
	$icons = array( 'new-construction-and-additions' => 'plan', 'remodeling' => 'joinery', 'interior-painting' => 'swatches', 'exterior-painting' => 'facade' );
	return preg_replace( '~<figure\b[^>]*class="[^"]*\bbf-directory-photo\b[^"]*"[^>]*>.*?</figure>~s', blackfin_icon( $icons[ $slug ] ?? 'plan', 32 ), $html, 1 );
}, 20, 2 );

add_filter( 'render_block_data', static function ( $block ) {
	if ( 'core/template-part' === $block['blockName'] && blackfin_is_interiors()
		&& in_array( $block['attrs']['slug'] ?? '', array( 'header', 'footer' ), true ) ) {
		$block['attrs']['slug'] = 'interiors-' . $block['attrs']['slug'];
	}
	return $block;
} );

add_filter( 'body_class', static function ( $classes ) {
	if ( blackfin_is_interiors() ) {
		$classes[] = 'bf-interiors';
	}
	if ( blackfin_is_project_review_page() ) {
		$classes[] = 'bf-review-project-page';
	}
	return $classes;
} );

add_action( 'wp_enqueue_scripts', function () {
	$theme = get_stylesheet_directory();
	wp_enqueue_style( 'blackfin', get_theme_file_uri( 'assets/site.css' ), array(), filemtime( $theme . '/assets/site.css' ) );
	if ( blackfin_is_interiors() ) {
		wp_enqueue_style( 'blackfin-interiors', get_theme_file_uri( 'assets/interiors.css' ), array( 'blackfin' ), filemtime( $theme . '/assets/interiors.css' ) );
		wp_enqueue_script( 'blackfin-interiors', get_theme_file_uri( 'assets/interiors.js' ), array(), filemtime( $theme . '/assets/interiors.js' ), true );
	}
	if ( is_page_template( array( 'project-home', 'project-home.html' ) ) ) {
		wp_enqueue_style( 'blackfin-project-home', get_theme_file_uri( 'assets/project-home.css' ), array( 'blackfin' ), filemtime( $theme . '/assets/project-home.css' ) );
	}
	if ( blackfin_is_project_review_page() ) {
		wp_enqueue_style( 'blackfin-project-pages', get_theme_file_uri( 'assets/project-pages.css' ), array( 'blackfin' ), filemtime( $theme . '/assets/project-pages.css' ) );
	}
	if ( is_page_template( array( 'design-chooser', 'design-chooser.html' ) ) ) {
		wp_enqueue_style( 'blackfin-design-chooser', get_theme_file_uri( 'assets/design-chooser.css' ), array( 'blackfin' ), filemtime( $theme . '/assets/design-chooser.css' ) );
	}
	wp_enqueue_script( 'blackfin', get_theme_file_uri( 'assets/site.js' ), array(), filemtime( $theme . '/assets/site.js' ), true );
} );

add_filter( 'render_block_data', function ( $block ) {
	if ( 'core/navigation' === $block['blockName'] && empty( $block['attrs']['ref'] ) ) {
		$classes = explode( ' ', $block['attrs']['className'] ?? '' );
		$menu = (int) get_option( 'blackfin_navigation_id' );
		if ( in_array( 'bf-menu', $classes, true ) && 'wp_navigation' === get_post_type( $menu ) ) {
			$block['attrs']['ref'] = $menu;
		}
	}
	return $block;
} );

add_action( 'wp_head', function () {
	if ( ! is_page() ) {
		return;
	}
	$description = get_post_meta( get_queried_object_id(), '_blackfin_description', true );
	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}
	if ( is_front_page() && ! blackfin_review_active() ) {
		$business = array(
			'@context' => 'https://schema.org',
			'@type' => 'GeneralContractor',
			'@id' => home_url( '/#blackfin' ),
			'name' => get_bloginfo( 'name' ),
			'url' => home_url( '/' ),
			'areaServed' => blackfin_service_areas(),
			'sameAs' => array( 'https://www.instagram.com/blackfincon/' ),
		);
		if ( ! get_option( 'blackfin_phone_pending', true ) ) {
			$business['telephone'] = '+1-727-330-6041';
		}
		printf( '<script type="application/ld+json">%s</script>' . "\n", wp_json_encode( $business, JSON_HEX_TAG | JSON_HEX_AMP ) );
	}
} );

add_shortcode( 'blackfin_reviews', function () {
	$pattern = get_post( (int) get_option( 'blackfin_reviews_pattern_id' ) );
	if ( ! $pattern || 'wp_block' !== $pattern->post_type || 'publish' !== $pattern->post_status || ! trim( wp_strip_all_tags( $pattern->post_content ) ) ) {
		return '';
	}
	return '<section class="bf-detail-section bf-reviews"><div class="bf-detail-wrap"><h2 class="bf-detail-heading">Google reviews</h2>'
		. do_blocks( $pattern->post_content ) . '</div></section>';
} );

// Template parts can render Shortcode blocks outside the normal page-content filters.
add_filter( 'render_block_core/shortcode', static function ( $html, $block ) {
	$shortcode = trim( $block['innerHTML'] ?? '' );
	if ( '[blackfin_reviews]' === $shortcode || ( '[blackfin_original_home]' === $shortcode && is_page_template( array( 'interiors-home', 'interiors-home.html' ) ) ) ) {
		return do_shortcode( $shortcode );
	}
	return $html;
}, 10, 2 );

add_shortcode( 'blackfin_instagram', function ( $attrs ) {
	$attrs = shortcode_atts( array( 'feed' => 0 ), $attrs );
	$id = absint( $attrs['feed'] );
	if ( ! $id || ! shortcode_exists( 'instagram-feed' ) ) {
		return '';
	}
	$feed = do_shortcode( sprintf( '[instagram-feed feed="%d"]', $id ) );
	return '<section class="bf-detail-band bf-instagram"><div class="bf-detail-wrap"><h2 class="bf-detail-heading">Blackfin on Instagram</h2>'
		. $feed . '<p class="bf-detail-link"><a href="https://www.instagram.com/blackfincon/">See project updates on Instagram</a></p></div></section>';
} );

add_shortcode( 'blackfin_quote_form', function ( $attrs ) {
	if ( shortcode_exists( 'ninja_form' ) && function_exists( 'Ninja_Forms' ) ) {
		$attrs = shortcode_atts( array( 'ninja_id' => '' ), $attrs );
		// Match the audited form by name so a different site's form 2 cannot receive leads by accident.
		$forms = (array) Ninja_Forms()->form()->get_forms();
		$matches = array_filter( $forms, static function ( $form ) use ( $attrs ) {
			return '' === $attrs['ninja_id']
				? 'Contact Me - 05152026' === $form->get_setting( 'title' )
				: (int) $form->get_id() === absint( $attrs['ninja_id'] );
		} );
		if ( 1 === count( $matches ) ) {
			$id = reset( $matches )->get_id();
			return '<div class="bf-quote-ninja">' . do_shortcode( sprintf( '[ninja_form id="%d"]', $id ) ) . '</div>';
		}
	}
	$form_id = (int) get_option( 'blackfin_quote_form_id' );
	if ( ! $form_id || 'wpcf7_contact_form' !== get_post_type( $form_id ) || ! shortcode_exists( 'contact-form-7' ) ) {
		$phone = blackfin_phone_link( 'bf-quote-phone' );
		$help = $phone ? ' Please call ' . $phone . '.' : ' Please email <a href="mailto:info@blackfincon.com">info@blackfincon.com</a>.';
		return '<p>The quote form is currently unavailable.' . $help . '</p>';
	}
	return do_shortcode( sprintf( '[contact-form-7 id="%d"]', $form_id ) );
} );

add_filter( 'wpcf7_autop_or_not', function ( $enabled, $options ) {
	$form = WPCF7_ContactForm::get_current();
	if ( $form && (int) $form->id() === (int) get_option( 'blackfin_quote_form_id' ) && 'mail' !== ( $options['for'] ?? '' ) ) {
		return false;
	}
	return $enabled;
}, 10, 2 );

