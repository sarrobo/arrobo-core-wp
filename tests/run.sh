#!/usr/bin/env bash
# Installs a throwaway WordPress on SQLite and runs tests/test.php against it.
# Usage: tests/run.sh [wordpress-version]   (needs php with pdo_sqlite, curl, tar)
set -euo pipefail
WP="${1:-7.2}"
SQLITE="${ARROBO_TEST_SQLITE:-v2.2.18}"
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
CACHE="${ARROBO_TEST_CACHE:-/tmp/arrobo-core-cache}"
DIR="$(mktemp -d)"
PORT="${ARROBO_TEST_PORT:-8123}"
trap 'kill "${SERVER:-}" 2>/dev/null || true; rm -rf "$DIR"' EXIT

mkdir -p "$CACHE" "$DIR/site" "$DIR/sqlite"
fetch() { [ -s "$2" ] || { curl -fsSL --retry 3 -o "$2.part" "$1" && mv "$2.part" "$2"; }; }
fetch "https://github.com/WordPress/WordPress/archive/refs/tags/$WP.tar.gz" "$CACHE/wp-$WP.tgz"
fetch "https://github.com/WordPress/sqlite-database-integration/archive/refs/tags/$SQLITE.tar.gz" "$CACHE/sqlite-$SQLITE.tgz"
tar xzf "$CACHE/wp-$WP.tgz" -C "$DIR/site" --strip-components=1
tar xzf "$CACHE/sqlite-$SQLITE.tgz" -C "$DIR/sqlite" --strip-components=1

SRC="$(dirname "$(find "$DIR/sqlite" -name db.copy | head -1)")"
PLUGIN="$DIR/site/wp-content/plugins/sqlite-database-integration"
cp -rL "$SRC" "$PLUGIN"
sed "s#{SQLITE_IMPLEMENTATION_FOLDER_PATH}#$PLUGIN#; s#{SQLITE_PLUGIN}#sqlite-database-integration/load.php#" "$SRC/db.copy" > "$DIR/site/wp-content/db.php"

export ARROBO_TEST_SITE="$DIR/site" ARROBO_TEST_URL="http://127.0.0.1:$PORT" ARROBO_TEST_ROOT="$ROOT"
export no_proxy=127.0.0.1 NO_PROXY=127.0.0.1
php "$ROOT/tests/test.php" install
PHP_CLI_SERVER_WORKERS=6 php -d opcache.enable=0 -S "127.0.0.1:$PORT" -t "$DIR/site" "$ROOT/tests/router.php" > "$DIR/server.log" 2>&1 &
SERVER=$!
sleep 1
php "$ROOT/tests/test.php"
