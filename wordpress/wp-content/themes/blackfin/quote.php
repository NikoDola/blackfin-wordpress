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

// Earlier synced quote sections store the telephone as a static paragraph.
add_filter( 'render_block_core/paragraph', function ( $content, $block ) {
	if ( 'bf-quote-intro' === ( $block['attrs']['className'] ?? '' )
		&& str_contains( $content, 'tel:+17273306041' ) && get_option( 'blackfin_phone_pending', true ) ) {
		return '';
	}
	return $content;
}, 10, 2 );

