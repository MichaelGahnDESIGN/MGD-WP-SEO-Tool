<?php
/** Test der Admin-Seite: Inhalt da, Shortcode drin, keine Farben ausser Variablen, Menü-Eintrag im Hauptfile. */
define( 'ABSPATH', __DIR__ );
function esc_html( $v ) { return htmlspecialchars( (string) $v, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $v ) { return esc_html( $v ); }
function current_user_can( $c ) { return true; }
require dirname( __DIR__ ) . '/includes/class-mgd-wp-seo-admin.php';

$html = ( new MGD_WP_SEO_Admin() )->html();
$main = file_get_contents( dirname( __DIR__ ) . '/mgd-wp-seo-tool.php' );
$checks = array(
	'Shortcode steht drin'        => str_contains( $html, 'value="[mgd_wp_seo_tool]"' ),
	'Shortcode mit url'           => str_contains( $html, 'url=&quot;https://deine-seite.de/&quot;' ),
	'drei Abschnitte'             => 3 === substr_count( $html, '<section ' ),
	'keine festen Farben'         => 0 === preg_match( '/#[0-9a-fA-F]{3,6}\b|rgb\(/', $html ),
	'kein Streifen links'         => ! str_contains( $html, 'border-left' ),
	'Seite im Hauptfile'          => str_contains( $main, "'frame' => true" ) && str_contains( $main, 'Hier stellst du WP-SEO-Tool ein.' ),
	'Version gleich'              => 1 === preg_match( '/Version: 2\.5\.11/', $main ) && str_contains( $main, "'MGD_WP_SEO_TOOL_VERSION', '2.5.11'" ),
);
$fail = 0;
foreach ( $checks as $name => $ok ) {
	echo ( $ok ? 'ok     ' : 'FEHLER ' ) . $name . PHP_EOL;
	$fail += $ok ? 0 : 1;
}
exit( $fail ? 1 : 0 );
