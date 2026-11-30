<?php
/** Keep a visitor in the chosen design while WordPress renders ordinary, shared page records. */

function blackfin_review_variant() {
	global $wp;
	if ( ! blackfin_review_active() || is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return 0;
	}
	if ( ! empty( $wp->query_vars['_blackfin_review_variant'] ) ) {
		return (int) $wp->query_vars['_blackfin_review_variant'];
	}
	$review = get_option( 'blackfin_design_review' );
	$id = get_queried_object_id();
	foreach ( blackfin_review_designs() as $number => $design ) {
		if ( ! empty( $review[ $design['role'] ] ) && $id === (int) $review[ $design['role'] ] ) {
			return $number;
		}
	}
	return 0;
}

function blackfin_review_home_url() {
	$variant = blackfin_review_variant();
	$review = get_option( 'blackfin_design_review', array() );
	return $variant ? get_permalink( $review[ blackfin_review_designs()[ $variant ]['role'] ] ) : home_url( '/' );
}

function blackfin_review_target_page( $path ) {
	if ( preg_match( '~^(?:template-[0-9]+|wp-admin|wp-content|wp-includes|wp-json|wp-login\.php|index\.php|feed)(?:/|$)~i', $path ) ) {
		return null;
	}
	$page = get_page_by_path( $path, OBJECT, array( 'page' ) );
	if ( ( ! $page || 'publish' !== $page->post_status ) && in_array( $path, array( 'contact', 'home-page/contact' ), true ) ) {
		$page = blackfin_contact_page();
	}
	return $page && 'publish' === $page->post_status ? $page : null;
}

// parse_request already removed the site's install directory and parsed query parameters.
// Add only private query state here; a visitor cannot select a design via a shared cookie or query variable.
add_action( 'parse_request', function ( $request ) {
	$path = preg_replace( '~^index\.php/~', '', $request->request );
	if ( ! preg_match( '~^template-([1-9][0-9]*)/(.+?)/?$~', $path, $matches ) || ! blackfin_review_active()
		|| isset( $request->query_vars['rest_route'] ) || is_admin() ) {
		return;
	}
	$variant = (int) $matches[1];
	$review = get_option( 'blackfin_design_review' );
	$role = blackfin_review_designs()[ $variant ]['role'] ?? '';
	if ( ! $role || empty( $review[ $role ] ) ) {
		return;
	}
	// An existing page inside the branch, including its real Home, keeps WordPress's normal query.
	$native = get_page_by_path( $path, OBJECT, array( 'page' ) );
	if ( $native ) {
		if ( 'publish' === $native->post_status ) {
			$request->query_vars['_blackfin_review_variant'] = $variant;
		}
		return;
	}
	$page = blackfin_review_target_page( $matches[2] );
	if ( ! $page || (int) $review['chooser'] === $page->ID ) {
		// Avoid WordPress guessing an unrelated canonical page for a missing review URL.
		$request->query_vars['_blackfin_review_missing'] = true;
		return;
	}
	$id = (int) $review['source'] === $page->ID ? (int) $review[ $role ] : $page->ID;
	unset( $request->query_vars['error'], $request->query_vars['pagename'], $request->query_vars['name'], $request->query_vars['attachment'], $request->query_vars['attachment_id'], $request->query_vars['p'] );
	$request->query_vars['page_id'] = $id;
	$request->query_vars['_blackfin_review_variant'] = $variant;
	$request->query_vars['_blackfin_review_alias'] = true;
}, 1 );

add_filter( 'redirect_canonical', function ( $redirect ) {
	global $wp;
	return ! empty( $wp->query_vars['_blackfin_review_alias'] ) || ! empty( $wp->query_vars['_blackfin_review_missing'] ) ? false : $redirect;
} );

add_filter( 'get_canonical_url', function ( $url, $post ) {
	global $wp;
	return ! empty( $wp->query_vars['_blackfin_review_alias'] ) && get_queried_object_id() === $post->ID ? blackfin_review_url( $url ) : $url;
}, 10, 2 );

function blackfin_review_url( $url ) {
	global $wp;
	$variant = blackfin_review_variant();
	if ( ! $variant || ! is_string( $url ) || '' === $url || '#' === $url[0] ) {
		return $url;
	}
	$address = $url;
	if ( '?' === $url[0] ) {
		if ( ! preg_match( '/[?&]page_id=[0-9]+(?:[&#]|$)/', $url ) ) {
			return $url;
		}
		$address = home_url( '/' ) . $url;
	}
	$review = get_option( 'blackfin_design_review' );
	$home = home_url( '/' );
	$role = blackfin_review_designs()[ $variant ]['role'];
	$parsed = wp_parse_url( $address );
	if ( ! $parsed || ( isset( $parsed['scheme'] ) && ! in_array( strtolower( $parsed['scheme'] ), array( 'https', 'http' ), true ) ) ) {
		return $url;
	}
	if ( ! isset( $parsed['host'] ) && '/' !== $url[0] ) {
		// Resolve relative links against the source page's normal permalink, as on the original site.
		$current = get_queried_object_id();
		$base = $current === (int) $review[ $role ] ? $home : get_permalink( $current );
		$parsed = wp_parse_url( WP_Http::make_absolute_url( $url, $base ) );
	}
	$origin = wp_parse_url( $home );
	$scheme = strtolower( $parsed['scheme'] ?? $origin['scheme'] );
	$default_port = 'https' === $scheme ? 443 : 80;
	if ( isset( $parsed['user'] ) || isset( $parsed['pass'] ) || ( isset( $parsed['host'] ) &&
		( 0 !== strcasecmp( $parsed['host'], $origin['host'] ) || $scheme !== $origin['scheme']
			|| ( $parsed['port'] ?? $default_port ) !== ( $origin['port'] ?? $default_port ) ) ) ) {
		return $url;
	}
	$home_path = untrailingslashit( $origin['path'] ?? '' );
	$path = $parsed['path'] ?? '/';
	if ( $home_path && $path !== $home_path && ! str_starts_with( $path, $home_path . '/' ) ) {
		return $url;
	}
	$path = trim( substr( $path, strlen( $home_path ) ), '/' );
	$path = preg_replace( '~^index\.php(?:/|$)~', '', $path );
	// Administrative, search, feed and REST query endpoints keep their original handlers.
	wp_parse_str( $parsed['query'] ?? '', $query );
	if ( array_intersect( array_keys( $query ), array( 'rest_route', '_wpnonce', 'preview', 'action', 's', 'feed', 'wc-ajax', 'attachment_id', 'post_type', 'p' ) ) ) {
		return $url;
	}
	if ( '' === $path && array_intersect( array_keys( $query ), array_diff( $wp->public_query_vars, array( 'page_id' ) ) ) ) {
		return $url;
	}
	$page = null;
	if ( isset( $query['page_id'] ) ) {
		if ( '' !== $path || ! is_scalar( $query['page_id'] ) || ! ctype_digit( (string) $query['page_id'] ) ) {
			return $url;
		}
		$page = get_post( (int) $query['page_id'] );
		if ( ! $page || 'page' !== $page->post_type || 'publish' !== $page->post_status ) {
			return $url;
		}
		$parsed = wp_parse_url( remove_query_arg( 'page_id', $address ) );
	} elseif ( '' !== $path ) {
		$page = blackfin_review_target_page( $path );
		if ( ! $page || (int) $review['chooser'] === $page->ID ) {
			return $url;
		}
	}

	if ( ! $page || in_array( $page->ID, array( (int) $review['source'], (int) $review['chooser'] ), true ) ) {
		$target = get_permalink( $review[ $role ] );
	} elseif ( 'project-home-preview' === $page->post_name && in_array( get_page_template_slug( $page ), array( 'project-home', 'project-home.html' ), true ) ) {
		$target = get_permalink( $review['project'] );
	} elseif ( get_post_meta( $page->ID, '_blackfin_review_role', true ) ) {
		$target = get_permalink( $page );
	} else {
		$target = trailingslashit( get_permalink( $review[ $role . '_parent' ] ) ) . user_trailingslashit( get_page_uri( $page ), 'page' );
	}
	return $target . ( isset( $parsed['query'] ) && '' !== $parsed['query'] ? '?' . $parsed['query'] : '' )
		. ( isset( $parsed['fragment'] ) ? '#' . $parsed['fragment'] : '' );
}

function blackfin_review_links( $html ) {
	if ( ! blackfin_review_active() || ( ! str_contains( $html, '<a' ) && ! str_contains( $html, '<form' ) ) ) {
		return $html;
	}
	$variant = blackfin_review_variant();
	$review = get_option( 'blackfin_design_review' );
	$root = home_url( '/' );
	$source = get_permalink( $review['source'] );
	$bases = array_map( 'trailingslashit', array( $root, $source, wp_make_link_relative( $root ), wp_make_link_relative( $source ) ) );
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag() ) {
		$tag = $tags->get_tag();
		if ( ! in_array( $tag, array( 'A', 'FORM' ), true ) || $tags->has_class( 'bf-nav-compare' ) ) {
			continue;
		}
		$attribute = 'FORM' === $tag ? 'action' : 'href';
		$url = $tags->get_attribute( $attribute );
		if ( ! is_string( $url ) || '' === $url ) {
			continue;
		}
		$target = $url;
		if ( $variant ) {
			$target = blackfin_review_url( $url );
		} elseif ( 'A' === $tag ) {
			// On a shared page Home opens the chooser; its Services entry still has a real section.
			$parts = explode( '#', $url, 2 );
			if ( in_array( trailingslashit( $parts[0] ), $bases, true ) ) {
				if ( 'blackfin-services' === ( $parts[1] ?? null ) ) {
					$target = get_permalink( $review['original'] ) . '#blackfin-services';
				} elseif ( ! isset( $parts[1] ) ) {
					$target = $root;
				}
			}
		}
		if ( $target !== $url ) {
			$tags->set_attribute( $attribute, $target );
		}
	}
	return $tags->get_updated_html();
}

add_filter( 'render_block_core/template-part', 'blackfin_review_links', 30 );
add_filter( 'render_block_core/navigation', 'blackfin_review_links', 30 );
add_filter( 'render_block_core/group', function ( $html, $block ) {
	return 'main' === ( $block['attrs']['tagName'] ?? '' ) ? blackfin_review_links( $html ) : $html;
}, 30, 2 );
add_filter( 'the_content', 'blackfin_review_links', 35 );

add_action( 'template_redirect', function () {
	if ( blackfin_review_active() && is_page( 'project-home-preview' ) && is_page_template( array( 'project-home', 'project-home.html' ) ) ) {
		$review = get_option( 'blackfin_design_review' );
		$target = get_permalink( $review['project'] );
		$query = wp_unslash( $_SERVER['QUERY_STRING'] ?? '' );
		if ( '' !== $query ) {
			// Keep ordinary bookmark parameters without carrying the previous page selector to its successor.
			$target = remove_query_arg( array( 'page_id', 'p', 'pagename', 'name', 'preview', 'preview_id', 'preview_nonce' ), $target . '?' . $query );
		}
		wp_safe_redirect( $target, 302 );
		exit;
	}
}, 4 );
