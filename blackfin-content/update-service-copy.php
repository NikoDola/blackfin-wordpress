<?php
/** Apply the December service-copy revision to existing editable WordPress pages. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	return;
}
if ( ! current_user_can( 'edit_pages' ) ) {
	WP_CLI::error( 'Specify a WordPress user who can edit the service pages with --user.' );
}
$pages = json_decode( file_get_contents( __DIR__ . '/pages.json' ), true, 512, JSON_THROW_ON_ERROR );
$changes = array(
	'home' => array(
		'HOAs, condos, complexes, and institutions — commercial projects delivered on time and within budget.' => $pages['home']['slides'][2]['subheadline'],
		'HOAs, condominiums, complexes, and institutions trust Blackfin to deliver quality commercial painting and construction services on schedule and within budget across the entire Tampa Bay region.' => $pages['home']['features'][2]['body'],
		'We deliver commercial projects on time and within budget — HOAs, condos, complexes, and institutions across Tampa Bay.' => $pages['home']['services'][1]['description'],
	),
	'residential' => array(
		'Quality Craftsmanship, Every Time' => $pages['residential']['features'][0]['headline'],
		'On-Time Delivery' => $pages['residential']['features'][0]['list'][2],
		'Clean Jobsite Guaranteed' => $pages['residential']['features'][0]['list'][3],
	),
	'commercial' => array(
		'Delivering large-scale projects on time and within budget for HOAs, condos, complexes, and institutions across Tampa Bay.' => $pages['commercial']['slides'][0]['subheadline'],
		'We understand that commercial clients need reliability. Our team delivers every project on schedule with minimal disruption to residents and operations. We work closely with property managers and boards to keep everything running smoothly.' => $pages['commercial']['features'][0]['body'],
		'On-Time, On-Budget Delivery' => $pages['commercial']['features'][0]['list'][0],
		'Minimal Disruption' => $pages['commercial']['features'][0]['list'][1],
	),
);
$review = get_option( 'blackfin_design_review', array() );
foreach ( $changes as $slug => $replacements ) {
	if ( 'home' === $slug ) {
		$id = (int) ( $review['source'] ?? get_option( 'page_on_front' ) );
		$page = $id ? get_post( $id ) : null;
	} else {
		$page = get_page_by_path( $slug, OBJECT, array( 'page' ) );
	}
	if ( ! $page || 'page' !== $page->post_type || ! current_user_can( 'edit_post', $page->ID ) ) {
		WP_CLI::warning( "Skipped unavailable page $slug." );
		continue;
	}
	// Only replace an entire stock text node. Changes elsewhere in the block survive.
	$nodes = array();
	foreach ( $replacements as $old => $new ) {
		$nodes[ '>' . esc_html( $old ) . '<' ] = '>' . esc_html( $new ) . '<';
	}
	$content = strtr( $page->post_content, $nodes );
	if ( $content === $page->post_content ) {
		WP_CLI::log( "No matching stock copy on $slug." );
		continue;
	}
	$result = wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => $content ) ), true );
	if ( is_wp_error( $result ) ) {
		WP_CLI::error( $result->get_error_message() );
	}
	WP_CLI::success( "Updated $slug." );
}
