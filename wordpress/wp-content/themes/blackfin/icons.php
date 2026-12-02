<?php
/** Lucide line icons used in the Blackfin reference. */

function blackfin_icon( $name, $size ) {
	$icons = array(
		'columns' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M12 3v18"/>',
		'plan' => '<path d="M3 3h18v18H3zM3 13h7V3m0 10v3m4-3h7M7 21v-3"/><path d="M14 3v5h7"/>',
		'joinery' => '<path d="M3 5h18v15H3zM3 10h18M12 10v10m-4-7v3m8-3v3M3 5V3m18 2V3"/>',
		'swatches' => '<path d="M4 3h6v16a3 3 0 0 1-6 0zM10 10l5-5 4 4-9 9m3-3h8v6H8M4 9h6m-6 5h6"/><circle cx="7" cy="18.5" r=".6"/>',
		'facade' => '<path d="m2 10 10-7 10 7M4 9v12h16V9M8 21v-7h4v7m3-9h3v4h-3zM2 21h20"/>',
		'diagonal' => '<path d="M5 19 19 5M6 5h13v13"/>',
		'phone' => '<path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/>',
		'instagram' => '<rect width="20" height="20" x="2" y="2" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><path d="M17.5 6.5h.01"/>',
		'facebook' => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
		'pin' => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
		'mail' => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
		'check' => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
		'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
		'close' => '<path d="m18 6-12 12M6 6l12 12"/>',
		'left' => '<path d="m15 18-6-6 6-6"/>',
		'right' => '<path d="m9 18 6-6-6-6"/>',
		'arrow' => '<path d="M5 12h14m-7-7 7 7-7 7"/>',
		'pause' => '<path d="M9 5v14m6-14v14"/>',
		'play' => '<path d="m9 5 12 7-12 7z"/>',
	);
	return sprintf( '<svg xmlns="http://www.w3.org/2000/svg" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%2$s</svg>', $size, $icons[ $name ] );
}

