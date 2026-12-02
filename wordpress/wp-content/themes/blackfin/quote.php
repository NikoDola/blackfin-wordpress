<?php
/** Resolve quote links on installations with either of Blackfin's contact permalinks. */

// WordPress loads active plugins before the theme.
if ( ! function_exists( 'blackfin_quote_url' ) ) {
	require_once __DIR__ . '/legacy-quote.php';
}

// Published block content can retain a quote URL from either permalink layout.
add_filter( 'render_block_core/button', function ( $content ) {
	if ( ! str_contains( $content, '#request-a-quote' ) ) {
		return $content;
	}
	$tags = new WP_HTML_Tag_Processor( $content );
	if ( ! $tags->next_tag( 'a' ) ) {
		return $content;
	}
	$href = $tags->get_attribute( 'href' );
	if ( ! is_string( $href ) || ! str_ends_with( $href, '#request-a-quote' ) ) {
		return $content;
	}
	$base = explode( '?', substr( $href, 0, -strlen( '#request-a-quote' ) ), 2 );
	$paths = array( home_url( '/contact' ), home_url( '/home-page/contact' ) );
	$allowed = array_merge( $paths, array_map( 'wp_make_link_relative', $paths ) );
	if ( ! in_array( untrailingslashit( $base[0] ), $allowed, true ) ) {
		return $content;
	}
	wp_parse_str( $base[1] ?? '', $query );
	$project = $query['your-subject'] ?? '';
	if ( ! is_string( $project ) || array_diff( array_keys( $query ), array( 'your-subject' ) ) ) {
		return $content;
	}
	$tags->set_attribute( 'href', blackfin_quote_url( $project ) );
	return $tags->get_updated_html();
} );

add_action( 'template_redirect', function () {
	global $wp;
	$path = trim( $wp->request, '/' );
	if ( ! is_404() || ! in_array( $path, array( 'contact', 'home-page/contact' ), true ) ) {
		return;
	}
	$contact = blackfin_contact_page();
	if ( ! $contact || get_page_uri( $contact ) === $path ) {
		return;
	}
	$url = get_permalink( $contact );
	if ( isset( $_GET['your-subject'] ) && is_string( $_GET['your-subject'] ) ) {
		$url = blackfin_quote_url( sanitize_text_field( wp_unslash( $_GET['your-subject'] ) ) );
	}
	wp_safe_redirect( $url, 'home-page/contact' === $path ? 301 : 302 );
	exit;
}, 1 );

add_shortcode( 'blackfin_quote_phone', function () {
	$phone = blackfin_phone_link( 'bf-quote-phone' );
	return $phone ? '<p class="bf-quote-intro">Prefer to call? ' . $phone . '</p>' : '';
} );

// Put the contact links before the form in the Editorial layout's reading and tab order.
add_filter( 'render_block_data', static function ( $block ) {
	if ( 'core/group' !== $block['blockName']
		|| ! in_array( 'bf-quote-layout', wp_parse_list( $block['attrs']['className'] ?? '' ), true )
		|| ! blackfin_is_interiors() ) {
		return $block;
	}
	$children = $block['innerBlocks'];
	if ( 2 === count( $children )
		&& in_array( 'bf-quote-formPanel', wp_parse_list( $children[0]['attrs']['className'] ?? '' ), true )
		&& in_array( 'bf-quote-infoCards', wp_parse_list( $children[1]['attrs']['className'] ?? '' ), true ) ) {
		$block['innerBlocks'] = array_reverse( $children );
	}
	return $block;
} );

// Earlier synced quote sections store the telephone as a static paragraph.
add_filter( 'render_block_core/paragraph', function ( $content, $block ) {
	if ( 'bf-quote-intro' === ( $block['attrs']['className'] ?? '' )
		&& str_contains( $content, 'tel:+17273306041' ) ) {
		return do_shortcode( '[blackfin_quote_phone]' );
	}
	return $content;
}, 10, 2 );

