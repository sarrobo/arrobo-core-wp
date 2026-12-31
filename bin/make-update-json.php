<?php
/**
 * Prints update.json for the current arrobo-core.php, so that version, link and
 * sha256 always come from the same file.
 *
 * Usage: php bin/make-update-json.php [expected-version] > update.json
 */

$root = dirname( __DIR__ );
$code = file_get_contents( "$root/arrobo-core.php" );
$fail = function ( $message ) {
	fwrite( STDERR, "$message\n" );
	exit( 1 );
};

preg_match( '/^ \* Version:\s+(\S+)$/m', $code, $header );
preg_match( "/define\( 'ARROBO_CO_VERSION', '([^']+)' \);/", $code, $constant );
preg_match( '/^ \* Requires PHP:\s+(\S+)$/m', $code, $php );
preg_match( '/^ \* Requires at least:\s+(\S+)$/m', $code, $wp );
if ( ! $header || ! $constant || ! $php || ! $wp || $header[1] !== $constant[1] ) {
	$fail( 'La cabecera y ARROBO_CO_VERSION no coinciden.' );
}
$version = $constant[1];
if ( isset( $argv[1] ) && $argv[1] !== $version ) {
	$fail( "Se esperaba {$argv[1]}, pero arrobo-core.php es $version." );
}
if ( ! preg_match( '/^## ' . preg_quote( $version, '/' ) . "\n(.*?)(?=^## |\z)/ms", file_get_contents( "$root/CHANGELOG.md" ), $changes ) ) {
	$fail( "Falta la sección $version en CHANGELOG.md." );
}

echo json_encode(
	array(
		'version'      => $version,
		'download_url' => "https://github.com/sarrobo/arrobo-core-wp/releases/download/v$version/arrobo-core.php",
		'sha256'       => hash( 'sha256', $code ),
		'requires_php' => $php[1],
		'requires_wp'  => $wp[1],
		'changelog'    => trim( $changes[1] ),
	),
	JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
), "\n";
