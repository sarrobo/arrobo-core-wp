#!/usr/bin/env bash
# Checks the uploads rules on a real Apache. Needs docker.
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
DIR="$(mktemp -d)"
NAME="arrobo-htaccess-$$"
trap 'docker rm -f "$NAME" >/dev/null 2>&1 || true; rm -rf "$DIR"' EXIT

php -r '
	preg_match_all( "/\x27(.*)\x27,$/m", strstr( strstr( file_get_contents( $argv[1] ), "\x27# BEGIN Arrobo" ), "\n\t\t\t\t)", true ) , $m );
	file_put_contents( $argv[2] . "/.htaccess", implode( "\n", $m[1] ) . "\n" );
' "$ROOT/arrobo-core.php" "$DIR"
grep -q '^# END Arrobo' "$DIR/.htaccess"
for f in a.php a.PHP a.phtml a.phar a.php7 a.php.jpg; do echo '<?php echo 6*7;' > "$DIR/$f"; done
echo ok > "$DIR/foto.txt"; echo ok > "$DIR/graphs.txt"
chmod -R a+rX "$DIR"
docker run -d --name "$NAME" -v "$DIR:/var/www/html:ro" php:8.3-apache >/dev/null
sleep 3
code() { docker exec "$NAME" curl -s -o /dev/null -w '%{http_code}' "http://localhost/$1"; }
for f in a.php a.PHP a.phtml a.phar a.php7 a.php.jpg; do [ "$(code $f)" = 403 ] || { echo "FALLA $f: $(code $f)"; exit 1; }; done
for f in foto.txt graphs.txt; do [ "$(code $f)" = 200 ] || { echo "FALLA $f: $(code $f)"; exit 1; }; done
echo "Apache: reglas de uploads correctas"
