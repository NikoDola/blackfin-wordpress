<?php
/**
 * Title: Blackfin footer
 * Slug: blackfin/footer
 * Inserter: no
 */
$menu = (int) get_option( 'blackfin_navigation_id' );
$locations = blackfin_service_areas();
$contact_under_areas = 1 === blackfin_review_variant();
$render_contact_links = static function () {
	?>
	<!-- wp:html -->
	<div class="bf-footer-socialRow">
		<div class="bf-footer-socialProfiles">
			<a class="bf-footer-socialLink" href="https://www.instagram.com/blackfincon/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><?php echo blackfin_icon( 'instagram', 20 ); ?></a>
			<a class="bf-footer-socialLink" href="https://www.facebook.com/p/Blackfin-Construction-Painting-61580134460102/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><?php echo blackfin_icon( 'facebook', 20 ); ?></a>
		</div>
		<?php echo blackfin_phone_link( 'bf-footer-socialLink', 16 ); ?>
	</div>
	<!-- /wp:html -->
	<?php
};
$privacy_url = get_privacy_policy_url() ?: home_url( '/privacy-policy/' );
$columns = array();
if ( blackfin_is_welcome() && $menu && 'wp_navigation' === get_post_type( $menu ) && 'publish' === get_post_status( $menu ) ) {
	$items = parse_blocks( get_post_field( 'post_content', $menu, 'raw' ) );
	foreach ( $items as $index => $item ) {
		if ( 'core/navigation-submenu' !== $item['blockName'] || empty( $item['innerBlocks'] ) ) {
			continue;
		}
		$label = wp_strip_all_tags( $item['attrs']['label'] ?? '' );
		$url = $item['attrs']['url'] ?? '';
		if ( 'blackfin-services' !== wp_parse_url( $url, PHP_URL_FRAGMENT ) && 0 !== strcasecmp( $label, 'Services' ) ) {
			continue;
		}
		unset( $items[ $index ] );
		$privacy_link = get_comment_delimited_block_content( 'core/navigation-link', array( 'label' => 'Privacy Policy', 'url' => $privacy_url ), '' );
		$columns = array(
			array( 'title' => 'Pages', 'url' => '', 'links' => serialize_blocks( $items ) . $privacy_link ),
			array( 'title' => $label ?: 'Services', 'url' => $url, 'links' => serialize_blocks( $item['innerBlocks'] ) ),
		);
		break;
	}
}
?>
<!-- wp:group {"className":"bf-footer-footer","layout":{"type":"default"}} -->
<div class="wp-block-group bf-footer-footer">
	<!-- wp:group {"className":"bf-footer-inner","layout":{"type":"default"}} -->
	<div class="wp-block-group bf-footer-inner">
		<!-- wp:group {"className":"bf-footer-grid","layout":{"type":"default"}} -->
		<div class="wp-block-group bf-footer-grid">
			<!-- wp:group {"className":"bf-footer-brand","layout":{"type":"default"}} -->
			<div class="wp-block-group bf-footer-brand">
				<!-- wp:group {"className":"bf-footer-brandRow","layout":{"type":"default"}} -->
				<div class="wp-block-group bf-footer-brandRow">
					<!-- wp:html --><a href="<?php echo esc_url( blackfin_review_home_url() ); ?>" aria-label="Blackfin Construction &amp; Painting home"><?php echo blackfin_badge_logo(); ?></a><!-- /wp:html -->
				</div>
				<!-- /wp:group -->
				<!-- wp:paragraph {"className":"bf-footer-brandDesc"} -->
				<p class="bf-footer-brandDesc">Tampa Bay's finest painting and remodeling contractor. Leverage our years of proven experience to make your project the best it can be.</p>
				<!-- /wp:paragraph -->
				<?php if ( ! $contact_under_areas ) { $render_contact_links(); } ?>
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"className":"bf-footer-pages","layout":{"type":"default"}} -->
			<div class="wp-block-group bf-footer-pages">
				<?php if ( $columns ) : ?>
				<!-- wp:group {"className":"welcome-footer-columns","layout":{"type":"default"}} -->
				<div class="wp-block-group welcome-footer-columns">
					<?php foreach ( $columns as $column ) :
						$heading = esc_html( $column['title'] );
						if ( $column['url'] ) {
							$heading = sprintf( '<a href="%s">%s</a>', esc_url( $column['url'] ), $heading );
						}
					?>
					<!-- wp:group {"layout":{"type":"default"}} -->
					<div class="wp-block-group">
						<!-- wp:heading {"level":3,"className":"bf-footer-colTitle"} -->
						<h3 class="wp-block-heading bf-footer-colTitle"><?php echo $heading; ?></h3>
						<!-- /wp:heading -->
						<?php echo get_comment_delimited_block_content( 'core/navigation', array(
							'overlayMenu' => 'never', 'className' => 'bf-footer-linkList',
							'layout' => array( 'type' => 'flex', 'orientation' => 'vertical' ),
							'ariaLabel' => 'Footer ' . $column['title'],
						), $column['links'] ); ?>
					</div>
					<!-- /wp:group -->
					<?php endforeach; ?>
				</div>
				<!-- /wp:group -->
				<?php else : ?>
				<!-- wp:heading {"level":3,"className":"bf-footer-colTitle"} --><h3 class="wp-block-heading bf-footer-colTitle">Pages</h3><!-- /wp:heading -->
				<!-- wp:navigation <?php echo serialize_block_attributes( array( 'ref' => $menu, 'overlayMenu' => 'never', 'className' => 'bf-menu bf-footer-linkList', 'layout' => array( 'type' => 'flex', 'orientation' => 'vertical' ), 'ariaLabel' => 'Footer menu' ) ); ?> /-->
				<!-- wp:paragraph {"className":"bf-footer-privacy"} -->
				<p class="bf-footer-privacy"><a class="bf-footer-footerLink" href="<?php echo esc_url( $privacy_url ); ?>">Privacy Policy</a></p>
				<!-- /wp:paragraph -->
				<?php endif; ?>
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"className":"bf-footer-areas","layout":{"type":"default"}} -->
			<div class="wp-block-group bf-footer-areas">
				<!-- wp:html --><h3 class="bf-footer-colTitle"><?php echo blackfin_icon( 'pin', 12 ); ?> Service Area</h3><!-- /wp:html -->
				<!-- wp:paragraph {"className":"bf-footer-serviceAreaDesc"} --><p class="bf-footer-serviceAreaDesc">Serving the Entire Tampa Bay Region</p><!-- /wp:paragraph -->
				<!-- wp:group {"className":"bf-footer-tagList","layout":{"type":"default"}} -->
				<div class="wp-block-group bf-footer-tagList">
					<?php foreach ( $locations as $location ) : ?>
						<!-- wp:paragraph {"className":"bf-footer-tag"} --><p class="bf-footer-tag"><?php echo esc_html( $location ); ?></p><!-- /wp:paragraph -->
					<?php endforeach; ?>
				</div>
				<!-- /wp:group -->
				<?php if ( $contact_under_areas ) { $render_contact_links(); } ?>
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"className":"bf-footer-bottomBar","layout":{"type":"default"}} -->
	<div class="wp-block-group bf-footer-bottomBar">
		<!-- wp:group {"className":"bf-footer-bottomInner","layout":{"type":"default"}} -->
		<div class="wp-block-group bf-footer-bottomInner">
			<!-- wp:paragraph {"className":"bf-footer-copyright"} --><p class="bf-footer-copyright">© <?php echo esc_html( wp_date( 'Y' ) ); ?> Blackfin Construction &amp; Painting. All rights reserved.</p><!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"bf-footer-copyright"} --><p class="bf-footer-copyright">Tampa Bay, Florida</p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

