<?php
/** Run with wp --user=<administrator> eval-file path/to/update-residential-photos.php. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}
require_once __DIR__ . '/blocks.php';
require_once __DIR__ . '/residential-photos.php';

$residential = get_page_by_path( 'residential', OBJECT, 'page' );
if ( ! $residential ) {
	WP_CLI::error( 'The Residential page was not found at /residential/.' );
}
if ( ! current_user_can( 'edit_post', $residential->ID ) || ! current_user_can( 'unfiltered_html' ) ) {
	WP_CLI::error( 'Pass --user=<administrator> so WordPress can save the existing editable page and preserve its HTML.' );
}
require_once ABSPATH . 'wp-admin/includes/post.php';
if ( wp_check_post_lock( $residential->ID ) ) {
	WP_CLI::error( 'Another user is editing Residential. Retry after they save and close the editor.' );
}
$pages = json_decode( file_get_contents( __DIR__ . '/pages.json' ), true, 512, JSON_THROW_ON_ERROR );
WP_CLI::success( bf_refine_residential_photos( $residential->ID, $pages['residential'] ) );
