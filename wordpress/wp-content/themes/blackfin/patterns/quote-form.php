<?php
/**
 * Title: Blackfin quote form
 * Slug: blackfin/quote-form
 * Categories: contact
 * Description: Display Blackfin's existing quote form on a page.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"request-a-quote","className":"bf-quote-section","layout":{"type":"default"}} -->
<section id="request-a-quote" class="wp-block-group bf-quote-section">
	<!-- wp:group {"className":"container","layout":{"type":"default"}} -->
	<div class="wp-block-group container">
		<!-- wp:heading {"className":"bf-quote-title"} -->
		<h2 class="wp-block-heading bf-quote-title">Request a Free Quote</h2>
		<!-- /wp:heading -->
		<!-- wp:group {"className":"bf-quote-formPanel","layout":{"type":"default"}} -->
		<div class="wp-block-group bf-quote-formPanel">
			<!-- wp:shortcode -->
			[blackfin_quote_form]
			<!-- /wp:shortcode -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
