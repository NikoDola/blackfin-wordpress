<?php
/** Development-site review pages and their links. */

function blackfin_review_designs() {
	return array(
		1 => array( 'role' => 'original', 'title' => 'Original Home', 'template' => '', 'description' => 'A full-width slideshow introduces Blackfin’s services.' ),
		2 => array( 'role' => 'project', 'title' => 'Project Home', 'template' => 'project-home', 'description' => 'A finished kitchen opens the page, followed by a gallery of Blackfin’s work.' ),
		3 => array( 'role' => 'interiors', 'title' => 'Editorial Home', 'template' => 'interiors-home', 'description' => 'Blackfin’s construction and painting work with full-screen photography and an editorial layout.' ),
		4 => array( 'role' => 'welcome', 'title' => 'Welcome Home', 'template' => 'welcome-home', 'description' => 'A navy and tan design with a split-screen opening, illustrated service cards and a project enquiry form.' ),
	);
}

function blackfin_review_environment() {
	$host = strtolower( trim( (string) wp_parse_url( home_url(), PHP_URL_HOST ), '[].' ) );
	if ( in_array( $host, array( 'blackfincon.com', 'www.blackfincon.com' ), true ) ) {
		return false;
	}
	return in_array( $host, array( 'dev.blackfincon.com', 'localhost', '127.0.0.1', '::1' ), true )
		|| in_array( wp_get_environment_type(), array( 'local', 'development', 'staging' ), true );
}

function blackfin_review_active() {
	$review = get_option( 'blackfin_design_review', array() );
	return ! empty( $review['chooser'] ) && blackfin_review_environment()
		&& 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === (int) $review['chooser'];
}

add_action( 'wp_footer', static function () {
	if ( ! blackfin_review_active() || is_front_page() ) {
		return;
	}
	$variant = blackfin_review_variant();
	?>
	<a class="bf-review-compare" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-labelledby="bf-compare-label"<?php if ( $variant ) : ?> aria-describedby="bf-compare-template"<?php endif; ?>>
		<?php echo blackfin_icon( 'columns', 18 ); ?>
		<span>
			<span id="bf-compare-label">Compare designs</span>
			<?php if ( $variant ) : ?>
				<small id="bf-compare-template">You are on template <?php echo (int) $variant; ?></small>
			<?php endif; ?>
		</span>
	</a>
	<?php
} );

add_filter( 'document_title_parts', function ( $parts ) {
	if ( ! blackfin_review_active() ) {
		return $parts;
	}
	$review = get_option( 'blackfin_design_review' );
	$titles = array( $review['chooser'] => 'Website design chooser' );
	foreach ( blackfin_review_designs() as $number => $design ) {
		if ( ! empty( $review[ $design['role'] ] ) ) {
			$titles[ $review[ $design['role'] ] ] = sprintf( 'Template %d · %s', $number, $design['title'] );
		}
	}
	$id = get_queried_object_id();
	if ( isset( $titles[ $id ] ) ) {
		$parts['title'] = $titles[ $id ];
		$parts['site'] = get_bloginfo( 'name', 'display' );
		unset( $parts['tagline'] );
	} elseif ( blackfin_review_variant() && is_page() ) {
		$parts['title'] = sprintf( 'Template %d · %s', blackfin_review_variant(), get_the_title( $id ) );
	}
	return $parts;
} );

// The reference page reads the saved Home blocks (including synced patterns) under their own post context.
add_shortcode( 'blackfin_original_home', function () {
	global $post;
	static $rendering = false;
	$review = get_option( 'blackfin_design_review', array() );
	$homes = array_map( 'intval', array_intersect_key( $review, array_flip( array( 'original', 'interiors', 'welcome' ) ) ) );
	if ( $rendering || ! in_array( get_queried_object_id(), $homes, true ) ) {
		return '';
	}
	$source = get_post( (int) $review['source'] );
	if ( ! $source || 'page' !== $source->post_type || 'publish' !== $source->post_status || '' !== $source->post_password ) {
		return '';
	}
	$previous = $post;
	$rendering = true;
	try {
		$post = $source;
		setup_postdata( $source );
		return apply_filters( 'the_content', get_the_content( null, false, $source ) );
	} finally {
		$post = $previous;
		if ( $previous instanceof WP_Post ) {
			setup_postdata( $previous );
		}
		$rendering = false;
	}
} );


add_action( 'template_redirect', function () {
	if ( ! is_page() || ! blackfin_review_active() ) {
		return;
	}
	$review = get_option( 'blackfin_design_review' );
	$current = get_queried_object_id();
	foreach ( blackfin_review_designs() as $design ) {
		$role = $design['role'];
		if ( ! empty( $review[ $role . '_parent' ] ) && $current === (int) $review[ $role . '_parent' ] ) {
			wp_safe_redirect( get_permalink( $review[ $role ] ), 302 );
			exit;
		}
	}
}, 5 );

/** Serialize explicit setup and restoration; never select the chooser before all its destinations exist. */
function blackfin_setup_design_review() {
	if ( ! blackfin_review_environment() || 'blackfin' !== get_template() ) {
		return new WP_Error( 'review_environment', 'Use the active Blackfin theme on the development site or a local copy.' );
	}
	if ( ! get_option( 'permalink_structure' ) ) {
		return new WP_Error( 'review_permalinks', 'The template preview addresses require pretty permalinks.' );
	}
	require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
	if ( ! WP_Upgrader::create_lock( 'blackfin_design_review_setup', 120 ) ) {
		return new WP_Error( 'review_busy', 'Another preview update is in progress. Retry when it finishes.' );
	}
	try {
		return blackfin_prepare_design_pages();
	} finally {
		WP_Upgrader::release_lock( 'blackfin_design_review_setup' );
	}
}

function blackfin_prepare_design_pages() {
	$review = get_option( 'blackfin_design_review', array() );
	$front = (int) get_option( 'page_on_front' );
	$mode = get_option( 'show_on_front' );
	if ( ! $review ) {
		if ( 'page' !== $mode || ! $front ) {
			return new WP_Error( 'review_source', 'Select the existing editable Home page as the static homepage before creating its review copy.' );
		}
		$review = array( 'source' => $front, 'previous_page_on_front' => $front, 'previous_show_on_front' => $mode );
	} elseif ( ! blackfin_review_active() && ( $front !== (int) $review['previous_page_on_front'] || $mode !== $review['previous_show_on_front'] ) ) {
		return new WP_Error( 'review_reading_changed', 'The Reading settings have changed since setup. The newer homepage choice has been preserved.' );
	}
	$source = get_post( (int) $review['source'] );
	if ( ! $source || 'publish' !== $source->post_status || 'page' !== $source->post_type || '' !== $source->post_password || get_post_meta( $source->ID, '_blackfin_review_role', true ) ) {
		return new WP_Error( 'review_source', 'The original Home record must be a published, public WordPress page.' );
	}

	$pages = array();
	foreach ( blackfin_review_designs() as $number => $design ) {
		$role = $design['role'];
		$slug = 'template-' . $number;
		$pages[ $role . '_parent' ] = array( $slug, 'Template ' . $number, '', '', '' );
		$content = 'original' === $role ? '<!-- wp:shortcode -->[blackfin_original_home]<!-- /wp:shortcode -->' : '';
		$pages[ $role ] = array( $slug . '/home', 'Home', $role . '_parent', $design['template'], $content );
	}
	$pages['chooser'] = array( 'design-review', 'Choose a homepage design', '', 'design-chooser', '' );
	// Validate every requested address first, including pages from an interrupted earlier run.
	foreach ( $pages as $role => list( $path, $title, $parent, $template ) ) {
		$page = get_page_by_path( $path, OBJECT, array( 'page', 'attachment' ) );
		if ( ! empty( $review[ $role ] ) && ( ! $page || (int) $review[ $role ] !== $page->ID ) ) {
			return new WP_Error( 'review_page_changed', sprintf( 'The saved review page at /%s/ has changed. Its existing record was preserved.', $path ) );
		}
		if ( $page && ( 'page' !== $page->post_type || 'publish' !== $page->post_status || $role !== get_post_meta( $page->ID, '_blackfin_review_role', true ) ) ) {
			return new WP_Error( 'review_collision', sprintf( 'The address /%s/ already belongs to an existing record. Choose another address or move that record first.', $path ) );
		}
		if ( $template && ! is_file( get_theme_file_path( 'templates/' . $template . '.html' ) ) ) {
			return new WP_Error( 'review_template', sprintf( 'The theme is missing the %s page template.', $template ) );
		}
		if ( $page ) {
			if ( (string) get_page_template_slug( $page ) !== $template ) {
				return new WP_Error( 'review_template_changed', sprintf( 'The template assigned to /%s/ has been changed in WordPress. Its selection was preserved.', $path ) );
			}
			$review[ $role ] = $page->ID;
		}
	}
	foreach ( $pages as $role => list( $path, $title, $parent, $template, $content ) ) {
		if ( ! empty( $review[ $role ] ) ) {
			continue;
		}
		$id = wp_insert_post( wp_slash( array(
			'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => basename( $path ),
			'post_parent' => $parent ? $review[ $parent ] : 0, 'post_content' => $content,
			'meta_input' => array( '_blackfin_review_role' => $role, '_wp_page_template' => $template ?: 'default' ),
		) ), true );
		if ( is_wp_error( $id ) ) {
			return $id;
		}
		if ( get_page_uri( $id ) !== $path ) {
			// Another writer may have claimed the slug after the preflight. Discard only our newly created page.
			wp_trash_post( $id );
			return new WP_Error( 'review_slug', sprintf( 'WordPress could not allocate /%s/. The homepage selection was preserved.', $path ) );
		}
		if ( $role !== get_post_meta( $id, '_blackfin_review_role', true ) || $template !== (string) get_page_template_slug( $id ) ) {
			wp_trash_post( $id );
			return new WP_Error( 'review_page_save', sprintf( 'WordPress could not save the preview details for /%s/. The homepage selection was preserved.', $path ) );
		}
		$review[ $role ] = (int) $id;
	}
	if ( $front !== (int) get_option( 'page_on_front' ) || $mode !== get_option( 'show_on_front' ) ) {
		return new WP_Error( 'review_reading_changed', 'The Reading settings changed during setup. The newer homepage choice was preserved.' );
	}
	update_option( 'blackfin_design_review', $review );
	if ( $review !== get_option( 'blackfin_design_review' ) ) {
		return new WP_Error( 'review_save', 'WordPress could not save the review page identities.' );
	}
	update_option( 'page_on_front', $review['chooser'] );
	return blackfin_review_active() ? $review : new WP_Error( 'review_frontpage', 'WordPress could not select the design chooser as its homepage.' );
}

function blackfin_restore_design_review() {
	if ( ! blackfin_review_environment() ) {
		return new WP_Error( 'review_environment', 'Restore these review settings only on the development site or a local copy.' );
	}
	require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
	if ( ! WP_Upgrader::create_lock( 'blackfin_design_review_setup', 120 ) ) {
		return new WP_Error( 'review_busy', 'Another preview update is in progress. Retry when it finishes.' );
	}
	try {
		$review = get_option( 'blackfin_design_review', array() );
		if ( empty( $review['chooser'] ) ) {
			return new WP_Error( 'review_missing', 'No previous homepage was recorded by the design review.' );
		}
		if ( ! blackfin_review_active() ) {
			if ( (int) get_option( 'page_on_front' ) === (int) $review['previous_page_on_front'] && get_option( 'show_on_front' ) === $review['previous_show_on_front'] ) {
				return $review;
			}
			return new WP_Error( 'review_reading_changed', 'The Reading settings already select another homepage. That choice was preserved.' );
		}
		$previous = get_post( (int) $review['previous_page_on_front'] );
		if ( ! $previous || 'publish' !== $previous->post_status || '' !== $previous->post_password ) {
			return new WP_Error( 'review_source', 'The previous Home page is no longer public. Choose its replacement under Settings → Reading.' );
		}
		update_option( 'page_on_front', $previous->ID );
		update_option( 'show_on_front', $review['previous_show_on_front'] );
		return (int) get_option( 'page_on_front' ) === $previous->ID ? $review : new WP_Error( 'review_restore', 'WordPress could not restore the previous homepage.' );
	} finally {
		WP_Upgrader::release_lock( 'blackfin_design_review_setup' );
	}
}
