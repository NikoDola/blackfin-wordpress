<?php
/**
 * Title: Editorial masthead
 * Slug: blackfin/interiors-header
 * Inserter: no
 */
$home = blackfin_review_home_url();
?>
<!-- wp:html -->
<div class="in-mast">
	<a class="in-brand" href="<?php echo esc_url( $home ); ?>" aria-label="Blackfin Construction &amp; Painting home"><?php echo blackfin_horizontal_logo( is_page_template( array( 'interiors-home', 'interiors-home.html' ) ) ); ?></a>
	<button class="in-menu-button" type="button" hidden aria-controls="in-navigation" aria-expanded="false">Menu <?php echo blackfin_icon( 'menu', 18 ); ?></button>
	<nav id="in-navigation" aria-label="Main menu">
		<a href="<?php echo esc_url( $home . '#selected-work' ); ?>">Projects</a>
		<a href="<?php echo esc_url( $home . '#blackfin-services' ); ?>">Services</a>
		<a href="<?php echo esc_url( home_url( '/residential/' ) ); ?>">Residential</a>
		<a href="<?php echo esc_url( home_url( '/commercial/' ) ); ?>">Commercial</a>
		<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About</a>
		<?php if ( blackfin_review_active() ) : ?><a class="bf-nav-compare" href="<?php echo esc_url( home_url( '/' ) ); ?>">Compare designs</a><?php endif; ?>
		<?php echo blackfin_phone_link( 'in-phone' ); ?>
		<a class="in-enquire" href="<?php echo esc_url( $home . '#request-a-quote' ); ?>">Free Quote <?php echo blackfin_icon( 'diagonal', 14 ); ?></a>
	</nav>
</div>
<!-- /wp:html -->
