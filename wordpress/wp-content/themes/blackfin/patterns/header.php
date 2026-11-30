<?php
/**
 * Title: Blackfin header
 * Slug: blackfin/header
 * Inserter: no
 */
$menu = (int) get_option( 'blackfin_navigation_id' );
$quote = blackfin_quote_url();
$home_link = blackfin_review_home_url();
?>
<!-- wp:group {"className":"bf-nav-header","layout":{"type":"default"}} -->
<div class="wp-block-group bf-nav-header">
	<!-- wp:group {"className":"bf-nav-inner","layout":{"type":"default"}} -->
	<div class="wp-block-group bf-nav-inner">
		<!-- wp:html -->
		<a class="bf-nav-logo bf-nav-brandLink" href="<?php echo esc_url( $home_link ); ?>" aria-label="Blackfin Construction &amp; Painting home"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/logo_blackfin-horizontal.svg' ) ); ?>" width="1393" height="379" alt="Blackfin Construction &amp; Painting"></a>
		<!-- /wp:html -->
		<!-- wp:html -->
		<button type="button" class="bf-nav-hamburger" data-menu-toggle aria-controls="blackfin-primary-nav" aria-expanded="false" aria-label="Open menu"><?php echo blackfin_icon( 'menu', 24 ) . blackfin_icon( 'close', 24 ); ?></button>
		<!-- /wp:html -->
		<!-- wp:group {"className":"bf-nav-menuWrap","anchor":"blackfin-primary-nav","layout":{"type":"default"}} -->
		<div id="blackfin-primary-nav" class="wp-block-group bf-nav-menuWrap">
			<!-- wp:navigation <?php echo serialize_block_attributes( array( 'ref' => $menu, 'overlayMenu' => 'never', 'className' => 'bf-menu bf-nav-desktopNav', 'ariaLabel' => 'Main menu' ) ); ?> /-->
			<?php if ( blackfin_review_active() ) : ?>
				<!-- wp:html -->
				<a class="bf-nav-compare" href="<?php echo esc_url( home_url( '/' ) ); ?>">Compare designs</a>
				<!-- /wp:html -->
			<?php endif; ?>
			<!-- wp:html -->
			<div class="bf-nav-mobileActions"><?php echo blackfin_phone_link( 'bf-nav-mobilePhone', 16 ); ?><a class="bf-button-btn bf-button-primary bf-button-sm bf-button-fullWidth" href="<?php echo esc_url( $quote ); ?>">Free Quote</a></div>
			<!-- /wp:html -->
		</div>
		<!-- /wp:group -->
		<!-- wp:html -->
		<div class="bf-nav-desktopActions"><?php echo blackfin_phone_link( 'bf-nav-phoneLink', 14 ); ?><a class="bf-button-btn bf-button-primary bf-button-sm" href="<?php echo esc_url( $quote ); ?>">Free Quote</a></div>
		<!-- /wp:html -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

