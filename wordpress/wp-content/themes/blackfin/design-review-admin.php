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
			<p>The development homepage presents the available website designs.</p>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Open the homepage chooser</a></li>
				<?php foreach ( blackfin_review_designs() as $number => $design ) : ?>
					<?php if ( ! empty( $review[ $design['role'] ] ) ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $review[ $design['role'] ] ) ); ?>">Preview Template <?php echo (int) $number; ?> · <?php echo esc_html( $design['title'] ); ?></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p>Let visitors explore the available designs with shared page content and a working quote form.</p>
		<?php endif; ?>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="blackfin_change_design_review">
			<?php wp_nonce_field( 'blackfin_change_design_review' ); ?>
			<?php if ( $active && array_diff( array_column( blackfin_review_designs(), 'role' ), array_keys( $review ) ) ) : ?>
				<button class="button button-primary" name="review_mode" value="enable">Add new design previews</button>
			<?php endif; ?>
			<p class="submit"><button class="button button-primary" name="review_mode" value="<?php echo $active ? 'restore' : 'enable'; ?>"><?php echo $active ? 'Restore previous homepage' : 'Enable homepage chooser'; ?></button></p>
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
