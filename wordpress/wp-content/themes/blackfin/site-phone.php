<?php
/** Use the site's saved display number and dial destination together. */

function blackfin_site_phone() {
	$phone = get_option( 'blackfin_site_phone', array() );
	if ( ! empty( $phone['label'] ) && ! empty( $phone['href'] ) && str_starts_with( $phone['href'], 'tel:' ) ) {
		return $phone;
	}
	// A Site Editor change to the main header takes precedence over the theme's original number.
	static $header_phone;
	if ( null === $header_phone ) {
		$header_phone = array();
		$headers = get_posts( array(
			'name' => 'header', 'post_type' => 'wp_template_part', 'post_status' => 'publish', 'numberposts' => 1,
			'tax_query' => array( array( 'taxonomy' => 'wp_theme', 'field' => 'name', 'terms' => get_stylesheet() ) ),
		) );
		if ( $headers ) {
			preg_match_all( '~<a\b[^>]*>(.*?)</a>~is', $headers[0]->post_content, $links, PREG_SET_ORDER );
			foreach ( $links as $link ) {
				$tag = new WP_HTML_Tag_Processor( $link[0] );
				$tag->next_tag( 'A' );
				$href = (string) $tag->get_attribute( 'href' );
				$label = trim( html_entity_decode( wp_strip_all_tags( preg_replace( '~<svg\b.*?</svg>~is', '', $link[1] ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
				if ( str_starts_with( $href, 'tel:' ) && preg_match( '/\d/', $label ) ) {
					if ( ! $header_phone || ! in_array( $href, array( 'tel:+17273306041', 'tel:+17275550142' ), true ) ) {
						$header_phone = array( 'href' => $href, 'label' => $label );
					}
				}
			}
		}
	}
	if ( $header_phone ) {
		return $header_phone;
	}
	if ( get_option( 'blackfin_phone_pending', true ) ) {
		// All three previews inherit the dial link verified on the hosted 1.5.0 header.
		return blackfin_review_active() ? array( 'href' => 'tel:+17275550142', 'label' => '(727) 555-0142' ) : array();
	}
	return array( 'href' => 'tel:+17273306041', 'label' => '(727) 330-6041' );
}

function blackfin_phone_link( $class, $icon_size = 0 ) {
	$phone = blackfin_site_phone();
	if ( ! $phone ) {
		return '';
	}
	return sprintf( '<a class="%s" href="%s">%s%s</a>', esc_attr( $class ), esc_attr( $phone['href'] ),
		$icon_size ? blackfin_icon( 'phone', $icon_size ) . ' ' : '', esc_html( $phone['label'] ) );
}

add_action( 'admin_init', static function () {
	register_setting( 'reading', 'blackfin_site_phone', array( 'sanitize_callback' => static function ( $input ) {
		$label = sanitize_text_field( $input['label'] ?? '' );
		$href = trim( $input['href'] ?? '' );
		if ( '' === $label && '' === $href ) {
			return array();
		}
		if ( '' === $label || ! preg_match( '/^tel:[+0-9][0-9(). +*#,;=a-z-]*$/iD', $href ) || ! str_starts_with( $href, 'tel:' ) ) {
			add_settings_error( 'blackfin_site_phone', 'invalid_phone', 'Enter both the displayed number and its existing tel: link.' );
			return get_option( 'blackfin_site_phone', array() );
		}
		return array( 'label' => $label, 'href' => $href );
	} ) );
	add_settings_field( 'blackfin_site_phone', 'Blackfin phone link', static function () {
		$phone = get_option( 'blackfin_site_phone', array() );
		?>
		<label>Displayed number <input name="blackfin_site_phone[label]" value="<?php echo esc_attr( $phone['label'] ?? '' ); ?>"></label>
		<label>Click-to-call destination <input name="blackfin_site_phone[href]" value="<?php echo esc_attr( $phone['href'] ?? '' ); ?>"></label>
		<p class="description">Leave both blank to use the number and link saved in the Blackfin header.</p>
		<?php
	}, 'reading' );
} );
