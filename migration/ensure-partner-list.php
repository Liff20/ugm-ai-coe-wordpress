<?php
/**
 * Append the additional partners to the stored Customizer partner list.
 * Run with: wp eval-file /migration/ensure-partner-list.php
 *
 * @package UGM_AI_CoE
 */

$required = array( 'Positive Technologies', 'Indosat Ooredoo Hutchison', 'Indomobil', 'MIT', 'State of Qatar', 'AI4Development', 'NTU Singapore', 'SIT Singapore' );
$base     = array( 'Komdigi', 'NVIDIA', 'Telkom', 'Microsoft', 'Google Gemini', 'UGM AI Society' );

$current = get_theme_mod( 'partners' );
$names   = array_values( array_filter( array_map( 'trim', explode( ',', (string) $current ) ) ) );
if ( empty( $names ) ) {
	$names = $base;
}

$existing = array_map( 'strtolower', $names );
$changed  = false;
foreach ( $required as $name ) {
	if ( ! in_array( strtolower( $name ), $existing, true ) ) {
		$names[] = $name;
		$changed = true;
	}
}

if ( $changed ) {
	set_theme_mod( 'partners', implode( ', ', $names ) );
	WP_CLI::log( 'Partner list updated: ' . implode( ', ', $names ) );
} else {
	WP_CLI::log( 'Partner list already includes all new partners.' );
}
