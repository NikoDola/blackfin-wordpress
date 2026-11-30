<?php
/** Switch the development homepage between the design chooser and the original page. */

add_action( 'admin_menu', static function () {
	if ( blackfin_review_environment() ) {
		add_theme_page( 'Design previews', 'Design previews', 'manage_options', 'blackfin-design-previews', 'blackfin_design_review_screen' );
	}
} );

function blackfin_design_review_screen() {
	$active = blackfin_review_active();
	$review = get_option( 'blackfin_design_review', array() );
	?>
	<div class="wrap">
		<h1>Design previews</h1>
		<?php if ( $active ) : ?>
			<p>The development homepage lets visitors choose between two designs.</p>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Open the homepage chooser</a></li>
				<li><a href="<?php echo esc_url( get_permalink( $review['original'] ) ); ?>">Preview Template 1 · Original Home</a></li>
				<li><a href="<?php echo esc_url( get_permalink( $review['project'] ) ); ?>">Preview Template 2 · Project Home</a></li>
			</ul>
		<?php else : ?>
			<p>Let visitors choose Original Home or Project Home. Each preview keeps its design through the service pages and quote form. Edit the page content once for both previews.</p>
		<?php endif; ?>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="blackfin_change_design_review">
			<input type="hidden" name="review_mode" value="<?php echo $active ? 'restore' : 'enable'; ?>">
			<?php wp_nonce_field( 'blackfin_change_design_review' ); ?>
			<?php submit_button( $active ? 'Restore previous homepage' : 'Enable homepage chooser' ); ?>
		</form>
	</div>
	<?php
}

add_action( 'admin_post_blackfin_change_design_review', static function () {
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'publish_pages' ) || ! blackfin_review_environment() ) {
		wp_die( 'A development site administrator is required.', '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'blackfin_change_design_review' );
	$mode = $_POST['review_mode'] ?? '';
	if ( ! in_array( $mode, array( 'enable', 'restore' ), true ) ) {
		wp_die( 'Choose an action from the Design previews screen.', '', array( 'response' => 400 ) );
	}
	$result = 'enable' === $mode ? blackfin_setup_design_review() : blackfin_restore_design_review();
	if ( is_wp_error( $result ) ) {
		wp_die( esc_html( $result->get_error_message() ), 'Design previews', array( 'back_link' => true ) );
	}
	wp_safe_redirect( admin_url( 'themes.php?page=blackfin-design-previews' ) );
	exit;
} );
