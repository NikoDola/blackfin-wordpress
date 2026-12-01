<?php
/** Reviews and social posts shared by the home designs. */

function blackfin_reviews_section( $attrs = array(), $content = null, $tag = 'blackfin_reviews' ) {
	$archive = 'blackfin_all_reviews' === $tag;
	$id = (int) get_option( 'blackfin_reviews_pattern_id' );
	$pattern = $id ? get_post( $id ) : null;
	if ( ! $pattern || 'wp_block' !== $pattern->post_type || 'publish' !== $pattern->post_status || $pattern->post_password ) {
		return '';
	}
	// WordPress can save both classic quotes and quotes with nested Paragraph blocks.
	$html = do_blocks( $pattern->post_content );
	preg_match_all( '~<blockquote\b[^>]*>(.*?)</blockquote>~is', $html, $quotes );
	$reviews = array();
	$text = static function ( $fragment ) {
		$fragment = preg_replace( '~</p>|<br\s*/?>~i', ' ', $fragment );
		return trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $fragment ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
	};
	foreach ( $quotes[1] as $quote ) {
		if ( ! preg_match( '~<cite\b[^>]*>(.*?)</cite>~is', $quote, $citation ) ) {
			continue;
		}
		$body_html = str_replace( $citation[0], '', $quote );
		$body = $text( $body_html );
		$name = $text( $citation[1] );
		if ( '' !== $body && '' !== $name ) {
			$key = $name . "\n" . $body;
			if ( ! isset( $reviews[ $key ] ) ) {
				$author = $text( preg_replace( '~\s*·?\s*<a\b[^>]*>Full review on Google</a>\s*$~i', '', $citation[1] ) );
				$reviews[ $key ] = array( wp_kses_post( $body_html ), wp_kses_post( $citation[1] ), $author ?: $name );
			}
		}
	}
	if ( ! $reviews ) {
		return '';
	}
	$archive_url = '';
	$designs = get_option( 'blackfin_design_review', array() );
	if ( ! $archive && ( is_front_page() || ( ! empty( $designs['original'] ) && is_page( (int) $designs['original'] ) )
		|| is_page_template( array( 'project-home', 'project-home.html', 'interiors-home', 'interiors-home.html', 'welcome-home', 'welcome-home.html' ) ) ) ) {
		$page = get_page_by_path( 'reviews', OBJECT, array( 'page' ) );
		if ( $page && 'publish' === $page->post_status && ! $page->post_password && has_shortcode( $page->post_content, 'blackfin_all_reviews' ) ) {
			$archive_url = blackfin_review_url( get_permalink( $page ) );
		}
	}
	$cards = $archive_url ? array_slice( $reviews, 0, 3, true ) : $reviews;
	static $instances = 0;
	++$instances;
	$section_id = 1 === $instances ? 'google-reviews' : 'google-reviews-' . $instances;
	ob_start();
	?>
	<section class="bf-detail-section bf-reviews<?php echo $archive ? ' bf-review-archive' : ''; ?>" id="<?php echo esc_attr( $section_id ); ?>" aria-labelledby="<?php echo esc_attr( $section_id . '-title' ); ?>">
		<div class="bf-detail-wrap">
			<div class="bf-review-heading">
				<?php if ( $archive ) : ?>
					<h1 class="bf-detail-heading" id="<?php echo esc_attr( $section_id . '-title' ); ?>">Customer reviews</h1>
				<?php else : ?>
					<h2 class="bf-detail-heading" id="<?php echo esc_attr( $section_id . '-title' ); ?>">What our clients say</h2>
				<?php endif; ?>
			</div>
			<div class="bf-review-grid">
				<?php foreach ( $cards as $key => list( $body_html, $credit_html, $author ) ) :
					$card_id = 'review-' . substr( md5( $key ), 0, 12 );
					?>
					<figure class="bf-review-card"<?php if ( $archive ) : ?> id="<?php echo esc_attr( $card_id ); ?>"<?php endif; ?>>
						<blockquote><?php echo $body_html; ?></blockquote>
						<figcaption>
							<?php if ( $archive_url ) : ?>
								<a class="bf-review-to-card" href="<?php echo esc_url( $archive_url . '#' . $card_id ); ?>" aria-label="<?php echo esc_attr( sprintf( 'Read the review from %s', $author ) ); ?>"><?php echo esc_html( $author ); ?></a>
							<?php else : ?>
								<?php echo $credit_html; ?>
							<?php endif; ?>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
			<?php if ( $archive_url ) : ?>
				<a class="bf-review-all" href="<?php echo esc_url( $archive_url ); ?>">View all <?php echo esc_html( number_format_i18n( count( $reviews ) ) ); ?> reviews <span aria-hidden="true">→</span></a>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'blackfin_reviews', 'blackfin_reviews_section' );
add_shortcode( 'blackfin_all_reviews', 'blackfin_reviews_section' );

function blackfin_home_feed( $attrs ) {
	$attrs = shortcode_atts( array( 'feed' => 0 ), $attrs );
	$id = absint( get_option( 'blackfin_instagram_feed_id' ) ) ?: absint( $attrs['feed'] );
	if ( ! $id || ! shortcode_exists( 'instagram-feed' ) ) {
		return '';
	}
	$feed = do_shortcode( sprintf( '[instagram-feed feed="%d"]', $id ) );
	if ( '' === trim( $feed ) ) {
		return '';
	}
	return '<section class="bf-detail-band bf-instagram bf-home-feed"><div class="bf-detail-wrap"><h2 class="bf-detail-heading">Blackfin on Instagram</h2>' . $feed
		. '<p class="bf-detail-link"><a href="https://www.instagram.com/blackfincon/">See project updates on Instagram</a></p></div></section>';
}
add_shortcode( 'blackfin_instagram', 'blackfin_home_feed' );
add_shortcode( 'blackfin_home_feed', 'blackfin_home_feed' );

add_action( 'admin_init', static function () {
	register_setting( 'reading', 'blackfin_instagram_feed_id', array( 'sanitize_callback' => 'absint' ) );
	add_settings_field( 'blackfin_instagram_feed_id', 'Blackfin Instagram feed', static function () {
		?>
		<label>Smash Balloon feed ID <input type="number" min="0" name="blackfin_instagram_feed_id" value="<?php echo esc_attr( get_option( 'blackfin_instagram_feed_id', '' ) ); ?>"></label>
		<p class="description">Use the ID of the connected timeline you want on all three homepages.</p>
		<?php
	}, 'reading' );
} );
