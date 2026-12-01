<?php
/**
 * Title: Welcome Home header
 * Slug: blackfin/welcome-header
 * Inserter: no
 */
$menu = (int) get_option( 'blackfin_navigation_id' );
$home_url = blackfin_review_home_url();
?>
<!-- wp:group {"className":"bf-nav-header welcome-header","layout":{"type":"default"}} -->
<div class="wp-block-group bf-nav-header welcome-header">
	<!-- wp:html -->
	<nav class="welcome-contact-nav" aria-label="Phone and quotes">
		<?php echo blackfin_phone_link( 'welcome-call', 15 ); ?>
		<a class="welcome-quote-link" href="<?php echo esc_url( $home_url . '#request-a-quote' ); ?>">Request a quote <?php echo blackfin_icon( 'arrow', 16 ); ?></a>
	</nav>
	<!-- /wp:html -->
	<!-- wp:group {"className":"welcome-main-bar","layout":{"type":"default"}} -->
	<div class="wp-block-group welcome-main-bar">
		<!-- wp:html -->
		<a class="bf-nav-logo bf-nav-brandLink" href="<?php echo esc_url( $home_url ); ?>" aria-label="Blackfin Construction &amp; Painting home"><?php echo blackfin_horizontal_logo(); ?></a>
		<button type="button" class="bf-nav-hamburger welcome-menu-button" data-menu-toggle aria-controls="welcome-primary-nav" aria-expanded="false" aria-label="Open menu">Menu <?php echo blackfin_icon( 'menu', 20 ) . blackfin_icon( 'close', 20 ); ?></button>
		<!-- /wp:html -->
		<!-- wp:group {"className":"bf-nav-menuWrap","anchor":"welcome-primary-nav","layout":{"type":"default"}} -->
		<div id="welcome-primary-nav" class="wp-block-group bf-nav-menuWrap">
			<!-- wp:navigation <?php echo serialize_block_attributes( array( 'ref' => $menu, 'overlayMenu' => 'never', 'className' => 'bf-menu bf-nav-desktopNav', 'ariaLabel' => 'Main menu' ) ); ?> /-->
			<?php if ( blackfin_review_active() ) : ?>
			<!-- wp:html --><a class="bf-nav-compare" href="<?php echo esc_url( home_url( '/' ) ); ?>">Compare designs</a><!-- /wp:html -->
			<?php endif; ?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
