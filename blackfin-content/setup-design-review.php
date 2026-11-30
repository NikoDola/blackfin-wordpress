<?php
/** Run with wp eval-file blackfin-content/setup-design-review.php [restore]. */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	return;
}
if ( ! function_exists( 'blackfin_setup_design_review' ) ) {
	WP_CLI::error( 'Activate the Blackfin theme with the design review feature first.' );
}
$action = $args[0] ?? 'setup';
if ( ! in_array( $action, array( 'setup', 'restore' ), true ) ) {
	WP_CLI::error( 'Use setup or restore.' );
}
$review = 'restore' === $action ? blackfin_restore_design_review() : blackfin_setup_design_review();
if ( is_wp_error( $review ) ) {
	WP_CLI::error( $review->get_error_message() );
}
WP_CLI::success( sprintf( 'Reading homepage ID %d. Original source ID %d. Chooser ID %d.', get_option( 'page_on_front' ), $review['source'], $review['chooser'] ) );
foreach ( blackfin_review_designs() as $number => $design ) {
	if ( ! empty( $review[ $design['role'] ] ) ) {
		WP_CLI::log( sprintf( 'Template %d: %s', $number, get_permalink( $review[ $design['role'] ] ) ) );
	}
}
