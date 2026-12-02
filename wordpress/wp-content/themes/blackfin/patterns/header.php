<?php
/**
 * Title: Blackfin header
 * Slug: blackfin/header
 * Inserter: no
 */
$menu = (int) get_option( 'blackfin_navigation_id' );
$quote = blackfin_quote_url();
$home_link = blackfin_review_home_url();
$center_badge = 1 === blackfin_review_variant();
?>
<!-- wp:group {"className":"bf-nav-header","layout":{"type":"default"}} -->
<div class="wp-block-group bf-nav-header">
	<!-- wp:group {"className":"bf-nav-inner","layout":{"type":"default"}} -->
	<div class="wp-block-group bf-nav-inner">
		<?php if ( ! $center_badge ) : ?>
		<!-- wp:html -->
		<a class="bf-nav-logo bf-nav-brandLink" href="<?php echo esc_url( $home_link ); ?>" aria-label="Blackfin Construction &amp; Painting home"><?php echo blackfin_horizontal_logo( true ); ?></a>
		<!-- /wp:html -->
		<?php endif; ?>
		<!-- wp:html -->
		<button type="button" class="bf-nav-hamburger" data-menu-toggle aria-controls="blackfin-primary-nav" aria-expanded="false" aria-label="Open menu"><?php echo blackfin_icon( 'menu', 24 ) . blackfin_icon( 'close', 24 ); ?></button>
		<!-- /wp:html -->
		<!-- wp:group {"className":"bf-nav-menuWrap","anchor":"blackfin-primary-nav","layout":{"type":"default"}} -->
		<div id="blackfin-primary-nav" class="wp-block-group bf-nav-menuWrap">
			<!-- wp:navigation <?php echo serialize_block_attributes( array( 'ref' => $menu, 'overlayMenu' => 'never', 'className' => 'bf-menu bf-nav-desktopNav', 'ariaLabel' => 'Main menu' ) ); ?> /-->
			<!-- wp:html -->
			<div class="bf-nav-mobileActions"><?php echo blackfin_phone_link( 'bf-nav-mobilePhone', 16 ); ?><a class="bf-button-btn bf-button-primary bf-button-sm bf-button-fullWidth" href="<?php echo esc_url( $quote ); ?>">Free Quote</a></div>
			<!-- /wp:html -->
		</div>
		<!-- /wp:group -->
		<?php if ( $center_badge ) : ?>
		<!-- wp:html -->
		<a class="bf-nav-logo bf-nav-brandLink" href="<?php echo esc_url( $home_link ); ?>" aria-label="Blackfin Construction &amp; Painting home"><?php echo blackfin_badge_logo(); ?></a>
		<!-- /wp:html -->
		<?php endif; ?>
		<!-- wp:html -->
		<div class="bf-nav-desktopActions"><?php echo blackfin_phone_link( 'bf-nav-phoneLink', 14 ); ?><a class="bf-button-btn bf-button-primary bf-button-sm" href="<?php echo esc_url( $quote ); ?>">Free Quote</a></div>
		<!-- /wp:html -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

