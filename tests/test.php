<?php
/**
 * Behaviour tests for arrobo-core.php on a real WordPress. Run with tests/run.sh.
 */

$site = getenv( 'ARROBO_TEST_SITE' );
$url  = getenv( 'ARROBO_TEST_URL' );
$root = getenv( 'ARROBO_TEST_ROOT' );
$mu   = $site . '/wp-content/mu-plugins';

if ( isset( $argv[1] ) && 'install' === $argv[1] ) {
	$config = "<?php\nforeach(['DB_NAME','DB_USER','DB_PASSWORD','DB_HOST','AUTH_KEY','SECURE_AUTH_KEY','LOGGED_IN_KEY','NONCE_KEY','AUTH_SALT','SECURE_AUTH_SALT','LOGGED_IN_SALT','NONCE_SALT'] as \$k) define(\$k,\$k.'x');\n"
		. "define('DB_CHARSET','utf8');define('DB_COLLATE','');\$table_prefix='wp_';\n"
		. "error_reporting(E_ALL);define('WP_DEBUG',true);define('WP_DEBUG_DISPLAY',false);define('WP_DEBUG_LOG',__DIR__.'/debug.log');define('DISABLE_WP_CRON',true);define('AUTOMATIC_UPDATER_DISABLED',true);\n"
		. "define('WP_HOME','$url');define('WP_SITEURL','$url');\n"
		. "if(is_file(__DIR__.'/extra.php')) require __DIR__.'/extra.php';\n"
		. "if(!defined('ABSPATH'))define('ABSPATH',__DIR__.'/');require_once ABSPATH.'wp-settings.php';\n";
	file_put_contents( "$site/wp-config.php", $config );
	@mkdir( $mu );
	copy( "$root/tests/mu-plugin.php", "$mu/aaa-test.php" );
	$_SERVER['HTTP_HOST']   = parse_url( $url, PHP_URL_HOST ) . ':' . parse_url( $url, PHP_URL_PORT );
	$_SERVER['REQUEST_URI'] = '/';
	define( 'WP_INSTALLING', true );
	require "$site/wp-load.php";
	require ABSPATH . 'wp-admin/includes/upgrade.php';
	wp_install( 'Prueba & "Co"', 'loginsecreto', 'admin@example.com', true, '', 'clave-de-prueba' );
	update_option( 'permalink_structure', '/%postname%/' );
	flush_rewrite_rules( false );
	exit;
}

$failures = 0;
$total    = 0;

function check( $name, $ok, $got = null ) {
	global $failures, $total;
	++$total;
	if ( ! $ok ) {
		++$failures;
		echo "FALLA  $name", null === $got ? '' : '  => ' . substr( json_encode( $got, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE ), 0, 600 ), "\n";
	} elseif ( getenv( 'VERBOSE' ) ) {
		echo "ok     $name\n";
	}
}

/** Reset the site: fresh core file, given constants and test-double settings. */
function setup( $constants = array(), $double = array() ) {
	global $mu, $root;
	copy( "$root/arrobo-core.php", "$mu/arrobo-core.php" );
	@unlink( "$mu/arrobo-core.php.bak" );
	$php = "<?php\n";
	foreach ( $constants as $name => $value ) {
		$php .= "define('ARROBO_CO_$name'," . var_export( $value, true ) . ");\n";
	}
	file_put_contents( "$mu/arrobo-config.php", $php );
	file_put_contents( "$mu/test.json", json_encode( $double ) );
}

/** Run code inside WordPress in a new process and return its value. */
function in_wp( $code, $before = '' ) {
	global $site, $url;
	$file = tempnam( sys_get_temp_dir(), 'arrobo' );
	file_put_contents(
		$file,
		'<?php $_SERVER["HTTP_HOST"]=' . var_export( substr( $url, 7 ), true ) . ';$_SERVER["REQUEST_URI"]="/";$_SERVER["REQUEST_METHOD"]="GET";' . $before
		. 'require ' . var_export( "$site/wp-load.php", true ) . ';$r=(function(){' . $code . '})();echo "\n@@@".json_encode($r);'
	);
	$out = (string) shell_exec( escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( $file ) . ' 2>&1' );
	unlink( $file );
	$parts = explode( "\n@@@", $out );
	return isset( $parts[1] ) ? json_decode( $parts[1], true ) : array( 'fatal' => $out );
}

function http( $path, $post = null, $headers = array(), $cookies = '' ) {
	global $url;
	$curl = curl_init( $url . $path );
	curl_setopt_array( $curl, array( CURLOPT_RETURNTRANSFER => true, CURLOPT_HEADER => true, CURLOPT_TIMEOUT => 60, CURLOPT_PROXY => '', CURLOPT_HTTPHEADER => $headers, CURLOPT_COOKIE => $cookies ) );
	if ( null !== $post ) {
		curl_setopt( $curl, CURLOPT_POSTFIELDS, is_array( $post ) ? http_build_query( $post ) : $post );
	}
	$raw  = (string) curl_exec( $curl );
	$size = curl_getinfo( $curl, CURLINFO_HEADER_SIZE );
	return array( 'code' => curl_getinfo( $curl, CURLINFO_RESPONSE_CODE ), 'head' => substr( $raw, 0, $size ), 'body' => substr( $raw, $size ), 'to' => (string) curl_getinfo( $curl, CURLINFO_REDIRECT_URL ) );
}

/** Log in and return the Cookie header value. */
function login() {
	$r = http( '/wp-login.php', array( 'log' => 'loginsecreto', 'pwd' => 'clave-de-prueba', 'testcookie' => '1' ), array(), 'wordpress_test_cookie=WP%20Cookie%20check' );
	preg_match_all( '/^set-cookie:\s*([^;]+)/mi', $r['head'], $m );
	return implode( '; ', $m[1] );
}

function has( $text, $needle ) {
	return false !== strpos( $text, $needle );
}

// ------------------------------------------------------------------ Usuarios
setup();
foreach ( array( '/?author=1', '/?author=1,', '/?author=1abc' ) as $path ) {
	$r = http( $path );
	check( "usuario oculto en $path", ! has( $r['head'] . $r['body'], 'loginsecreto' ) && $r['to'] === $url . '/', $r['head'] );
}
check( 'página de autor disponible por defecto', 200 === http( '/author/loginsecreto/' )['code'] );
check( 'sin mapa de usuarios', ! has( http( '/wp-sitemap-users-1.xml' )['body'], 'loginsecreto' ) );
check( 'resto del mapa del sitio disponible', has( http( '/wp-sitemap.xml' )['body'], 'wp-sitemap-posts-post-1.xml' ) );
check( 'API de usuarios oculta a visitantes', 404 === http( '/wp-json/wp/v2/users' )['code'] && 404 === http( '/wp-json/wp/v2/users/1' )['code'] );
$post = '/wp-json/oembed/1.0/embed?url=' . rawurlencode( "$url/hello-world/" );
foreach ( array( '', '&format=xml' ) as $format ) {
	$r = http( $post . $format );
	check( "oEmbed sin usuario $format", 200 === $r['code'] && has( $r['body'], 'author_name' ) && ! has( $r['body'], 'loginsecreto' ), $r['body'] );
}
$feed = http( '/feed/' )['body'];
check( 'RSS sin usuario', has( $feed, '<dc:creator><![CDATA[Prueba & "Co"]]>' ) && ! has( $feed, 'loginsecreto' ) );
check( 'API de usuarios para editores', 200 === in_wp( 'wp_set_current_user(1);return rest_do_request(new WP_REST_Request("GET","/wp/v2/users"))->get_status();' ) );
in_wp( 'wp_update_user(["ID"=>1,"display_name"=>"Ana Pública"]);' );
check( 'RSS conserva a los autores reales', has( http( '/feed/' )['body'], 'Ana Pública' ) );

$unknown = http( '/wp-login.php', array( 'log' => 'noexiste', 'pwd' => 'x' ) );
$known   = http( '/wp-login.php', array( 'log' => 'loginsecreto', 'pwd' => 'x' ) );
preg_match( '/id="login_error"[^>]*>(.*?)<\/div>/s', $unknown['body'], $a );
preg_match( '/id="login_error"[^>]*>(.*?)<\/div>/s', $known['body'], $b );
check( 'mismo error de ingreso exista o no el usuario', $a && $b && $a[1] === $b[1], array( $a, $b ) );
$r = http( '/wp-login.php?action=lostpassword', array( 'user_login' => 'noexiste' ) );
check( 'clave olvidada no confirma usuarios', has( $r['to'], 'checkemail=confirm' ), $r['head'] );
$r = http( '/wp-login.php?action=lostpassword', array( 'user_login' => '' ) );
check( 'clave olvidada pide el usuario si falta', 200 === $r['code'] && has( $r['body'], 'login_error' ) );
check( 'el ingreso correcto funciona', has( login(), 'wordpress_logged_in' ) );

setup( array( 'SEC_AUTHOR_ARCHIVES' => true ) );
check( 'páginas de autor cerradas si se pide', $url . '/' === http( '/author/loginsecreto/' )['to'] );
setup( array( 'SEC_HIDE_USERS' => false ) );
check( 'interruptor SEC_HIDE_USERS', 200 === http( '/wp-json/wp/v2/users' )['code'] );

// ------------------------------------------------------------------ XML-RPC, versión, cabeceras
$list = '<?xml version="1.0"?><methodCall><methodName>system.listMethods</methodName></methodCall>';
setup();
check( 'XML-RPC cerrado', 403 === http( '/xmlrpc.php', $list )['code'] );
$home = http( '/' );
$ver  = in_wp( 'return get_bloginfo("version");' );
check( 'versión oculta en portada y RSS', 200 === $home['code'] && ! preg_match( '/content="WordPress|ver=' . preg_quote( $ver, '/' ) . '(?![\w.\-])/', $home['body'] ) && ! has( http( '/feed/' )['body'], 'wordpress.org/?v=' ) );
check( 'la versión de otros plugins no se toca', "/a.js?ver=$ver.4" === in_wp( "return arrobo_co_remove_wp_version_strings('/a.js?ver=$ver.4');" ) );
check( 'los archivos de WordPress cambian de URL al actualizar', 1 === preg_match( '#^/a\.js\?ver=[0-9a-f]{8}$#', in_wp( "return arrobo_co_remove_wp_version_strings('/a.js?ver=$ver');" ) ) );
check( 'encabezado limpio', ! preg_match( '/wp-emoji|EditURI|rel=.shortlink/', $home['body'] ) );
check( 'cabeceras de seguridad, sin HSTS en HTTP', has( $home['head'], 'X-Frame-Options: SAMEORIGIN' ) && ! has( $home['head'], 'Strict-Transport' ) );
$hsts = function ( $value ) {
	return http( '/', null, array( "X-Test-Https: $value" ) )['head'];
};
check( 'HSTS activo por defecto en HTTPS', has( $hsts( 'https' ), 'Strict-Transport-Security: max-age=2592000' ), $hsts( 'https' ) );
check( 'sin HSTS si la dirección del sitio es http', ! has( $hsts( 'http' ), 'Strict-Transport' ) );
setup( array( 'HSTS_MAX_AGE' => 31536000 ) );
check( 'HSTS con otra duración', has( $hsts( 'https' ), 'max-age=31536000' ) );
setup( array( 'HSTS_MAX_AGE' => 0 ) );
check( 'HSTS en 0 se olvida', has( $hsts( 'https' ), 'max-age=0' ) );
setup( array( 'HSTS_MAX_AGE' => false ) );
check( 'HSTS en false no se envía', ! has( $hsts( 'https' ), 'Strict-Transport' ) );
setup( array(), array( 'jetpack' => true ) );
$r = http( '/xmlrpc.php', $list );
check( 'XML-RPC abierto para Jetpack, sin pingback', 200 === $r['code'] && has( $r['body'], 'system.multicall' ) && ! has( $r['body'], 'pingback.ping' ) );
setup( array(), array( 'perfmatters' => true ) );
$home = http( '/' )['body'];
check( 'con Perfmatters no interviene', has( $home, 'content="WordPress' ) && has( $home, 'EditURI' ) );
setup( array( 'SEC_APP_PASSWORDS' => false ) );
check( 'interruptor SEC_APP_PASSWORDS', false === in_wp( 'return has_filter("wp_is_application_passwords_available","__return_false");' ) );

// ------------------------------------------------------------------ uploads
setup();
$r = in_wp(
	'$f=wp_upload_dir()["basedir"]."/.htaccess";wp_mkdir_p(dirname($f));
	file_put_contents($f,"# otra regla\n\n# Arrobo & Co — Deny PHP execution in uploads\n<Files *.php>\ndeny from all\n</Files>\n");
	arrobo_co_protect_uploads_dir();$a=file_get_contents($f);arrobo_co_protect_uploads_dir();$b=file_get_contents($f);unlink($f);return [$a,$b];'
);
check( '.htaccess de uploads migra y conserva reglas ajenas', isset( $r[1] ) && $r[0] === $r[1] && has( $r[0], '# otra regla' ) && ! has( $r[0], '<Files *.php>' ) && 1 === substr_count( $r[0], '# BEGIN Arrobo & Co' ), $r );

// ------------------------------------------------------------------ Comentarios, rendimiento
$code = '$p=wp_insert_post(["post_type"=>"product","post_title"=>"P","post_status"=>"publish","comment_status"=>"open"]);$e=wp_insert_post(["post_title"=>"E","post_status"=>"publish","comment_status"=>"open"]);$r=[comments_open($p),comments_open($e)];wp_delete_post($p,true);wp_delete_post($e,true);return $r;';
check( 'reseñas abiertas, comentarios cerrados', array( true, false ) === in_wp( $code ) );
setup( array( 'COMMENTS_KEEP_ON' => '' ) );
check( 'reseñas cerradas si se pide', array( false, false ) === in_wp( $code ) );
setup();
check( 'medidor de contraseñas no se carga', false === in_wp( 'wp_enqueue_script("wc-password-strength-meter","/m.js",["password-strength-meter"],"1");arrobo_co_disable_password_strength_meter();ob_start();wp_print_scripts();return strpos(ob_get_clean(),"password-strength-meter");' ) );
check( 'heartbeat lento en el panel y configurado en el editor', array( 120, 60 ) === in_wp( '$GLOBALS["pagenow"]="index.php";$a=arrobo_co_heartbeat_frequency([]);$GLOBALS["pagenow"]="post.php";$b=arrobo_co_heartbeat_frequency([]);return [$a["interval"],$b["interval"]];' ) );
check( 'aviso de sesión expirada disponible en el panel', true === in_wp( 'return wp_script_is("heartbeat","registered") && (bool)has_action("admin_enqueue_scripts","wp_auth_check_load");', 'define("WP_ADMIN",true);' ) );
check( 'límite de revisiones', 3 === in_wp( 'return WP_POST_REVISIONS;' ) );

// ------------------------------------------------------------------ Correo
$send = 'global $arrobo_mail;wp_mail("x@example.com","a","b",%s);return $arrobo_mail+["log"=>array_slice(arrobo_co_mail_log_get(),-1)[0]];';
$form = '["From: Form <dev@otro.com>","Reply-To: cliente@example.com"]';
setup( array( 'MAIL_REPLY_TO' => 'agencia@example.com', 'MAIL_FROM_DOMAIN' => 'updates.example.com', 'RESEND_API_KEY' => 're_x' ) );
$r = in_wp( sprintf( $send, $form ) );
check( 'remitente y nombre', 'noreply@updates.example.com' === $r['from'] && 'Prueba & "Co"' === $r['name'], $r );
check( 'Reply-To del formulario intacto', array( 'cliente@example.com' ) === $r['reply'], $r );
check( 'Resend con espera limitada', 'smtp.resend.com' === $r['host'] && 20 === $r['timeout'], $r );
check( 'registro con datos reales', 'noreply@updates.example.com' === $r['log']['from'] && 'cliente@example.com' === $r['log']['reply_to'] && 'sent' === $r['log']['status'], $r );
check( 'Reply-To propio si falta', array( 'agencia@example.com' ) === in_wp( sprintf( $send, '"X-A: 1\r\nX-B: 2"' ) )['reply'] );
setup( array( 'MAIL_REPLY_TO' => 'agencia@example.com', 'MAIL_REPLY_TO_FORCE' => true ) );
check( 'Reply-To forzado', array( 'agencia@example.com' ) === in_wp( sprintf( $send, $form ) )['reply'] );
$r = in_wp( 'update_option("arrobo_co_mail_log",[["id"=>"v","time"=>time()-31*DAY_IN_SECONDS],["id"=>"n","time"=>time()]]);do_action("arrobo_co_daily");return array_column(get_option("arrobo_co_mail_log"),"id");' );
check( 'el registro caduca', array( 'n' ) === $r, $r );

$domain = 'return arrobo_co_check_domain()["status"];';
foreach ( array( '' => 'pending', 'updates.cliente.com' => 'pending', 'no valido' => 'pending', 'updates.example.com' => 'ok', 'example.com' => 'ok', 'otro-dominio.ec' => 'ok' ) as $value => $expected ) {
	setup( array( 'RESEND_API_KEY' => 're_x', 'MAIL_FROM_DOMAIN' => $value ) );
	check( "aviso de dominio con '$value'", $expected === in_wp( $domain ) );
}
setup( array( 'RESEND_API_KEY' => 're_x' ) );
check( 'aviso de dominio sin definir', 'pending' === in_wp( $domain ) );
setup();
check( 'sin Resend no hay aviso', 'ok' === in_wp( $domain ) );

$mail = '$t=arrobo_co_send_test_mail("x@example.com");$c=arrobo_co_check_mail();return [$t["ok"],$t["error"],$c["status"]];';
$r    = in_wp( $mail );
check( 'prueba de correo aceptada', array( true, '', 'ok' ) === $r, $r );
setup( array( 'MAIL_FROM_DOMAIN' => 'otro.example.com' ) );
check( 'cambiar la configuración pide otra prueba', 'pending' === in_wp( 'return arrobo_co_check_mail()["status"];' ) );
setup( array(), array( 'mail_fails' => true ) );
$r = in_wp( $mail );
check( 'prueba de correo fallida, con su causa', false === $r[0] && '' !== $r[1] && 'pending' === $r[2], $r );

// ------------------------------------------------------------------ Actualizador
$source = file_get_contents( "$root/arrobo-core.php" );
preg_match( "/ARROBO_CO_VERSION', '([^']+)'/", $source, $m );
$now  = $m[1];
$next = '9.0.0';
$good = str_replace( array( "Version:     $now", "'$now'" ), array( "Version:     $next", "'$next'" ), $source );

function release( $code, $manifest = array(), $double = array(), $manual = 'false', $constants = array(), $before = '' ) {
	global $mu, $next;
	$manifest += array( 'version' => $next, 'download_url' => "https://github.com/sarrobo/arrobo-core-wp/releases/download/v$next/arrobo-core.php", 'sha256' => hash( 'sha256', $code ), 'requires_php' => '7.4', 'requires_wp' => '6.0' );
	setup( $constants, $double + array( 'http' => array( 'https://arrobo.ec/agency/update.json' => array( 200, json_encode( $manifest ) ), $manifest['download_url'] => array( 200, $code ) ) ) );
	$status = in_wp( $before . 'arrobo_co_run_update_check(' . $manual . ');return get_option("arrobo_co_update_status");' );
	preg_match( "/ARROBO_CO_VERSION', '([^']+)'/", file_get_contents( "$mu/arrobo-core.php" ), $m );
	return array( 'status' => $status, 'installed' => $m[1], 'site' => http( '/' )['code'], 'left' => count( glob( "$mu/*.tmp-*" ) ) );
}

$r = release( $good );
check( 'actualiza y verifica', 'updated' === $r['status']['result'] && $next === $r['installed'] && 200 === $r['site'] && has( $r['status']['message'], 'verificada' ) && 0 === $r['left'], $r );
check( 'guarda copia', $source === file_get_contents( "$mu/arrobo-core.php.bak" ) );

$bad = array(
	'sintaxis rota'            => array( $good . "\nfunction x( {", array() ),
	'archivo de otra versión'  => array( $source, array() ),
	'archivo ajeno'            => array( "<?php\n// otra cosa", array() ),
	'sha256 distinto'          => array( $good, array( 'sha256' => str_repeat( 'a', 64 ) ) ),
	'enlace de otra versión'   => array( $good, array( 'download_url' => 'https://github.com/sarrobo/arrobo-core-wp/releases/download/v8.0.0/arrobo-core.php' ) ),
	'enlace a otro repositorio' => array( $good, array( 'download_url' => "https://github.com/otro/repo/releases/download/v$next/arrobo-core.php" ) ),
	'PHP insuficiente'         => array( $good, array( 'requires_php' => '99.0' ) ),
	'WordPress insuficiente'   => array( $good, array( 'requires_wp' => '99.0' ) ),
);
foreach ( $bad as $name => $case ) {
	$r = release( $case[0], $case[1] );
	check( "rechaza: $name", 'error' === $r['status']['result'] && $now === $r['installed'] && 200 === $r['site'] && 0 === $r['left'], $r );
}

$crash = $good . "\nadd_action( 'init', function () { arrobo_no_existe(); } );\n";
$r     = release( $crash );
check( 'revierte una versión que rompe el sitio', 'error' === $r['status']['result'] && $now === $r['installed'] && 200 === $r['site'] && ! empty( $r['status']['reverted'] ), $r );
$r = release( $crash );
check( 'no reintenta la versión revertida', has( $r['status']['message'], 'No se reintenta' ) && $now === $r['installed'], $r );
$r = release( $good, array(), array( 'no_loopback' => true ) );
check( 'instala sin verificar si el hosting bloquea la conexión', 'updated' === $r['status']['result'] && $next === $r['installed'] && has( $r['status']['message'], 'no permitió' ), $r );
$r = release( $good, array(), array(), 'false', array(), 'add_option("arrobo_co_update_lock",time());' );
check( 'una sola actualización a la vez', $now === $r['installed'], $r );
in_wp( 'delete_option("arrobo_co_update_lock");' );
if ( function_exists( 'posix_geteuid' ) && 0 !== posix_geteuid() ) {
	chmod( $mu, 0555 );
	in_wp( 'arrobo_co_run_update_check(true);' );
	check( 'sin permisos no rompe nada', $now === in_wp( 'return ARROBO_CO_VERSION;' ) && 'error' === in_wp( 'return get_option("arrobo_co_update_status")["result"];' ) );
	chmod( $mu, 0755 );
}
setup();
$r = in_wp( 'wp_clear_scheduled_hook("arrobo_co_update_check");wp_schedule_event(time()+999999,"daily","arrobo_co_update_check");$c=_get_cron_array();foreach($c as &$h)if(isset($h["arrobo_co_update_check"]))foreach($h["arrobo_co_update_check"] as &$e)$e["interval"]=30*DAY_IN_SECONDS;_set_cron_array($c);arrobo_co_schedule_update_check();$e=wp_get_scheduled_event("arrobo_co_update_check");return [$e->interval,$e->timestamp<time()+4000];' );
check( 'los 30 días pasan a uno', array( 86400, true ) === $r, $r );
check( 'la comprobación de salud no responde sin ficha', ! has( http( '/?arrobo_co_ping=x' )['body'], 'arrobo-core:' ) );
setup();
file_put_contents( "$site/extra.php", "<?php define('ARROBO_CO_DISABLED',true);" );
check( 'interruptor de emergencia', false === in_wp( 'return defined("ARROBO_CO_VERSION");' ) && 200 === http( '/' )['code'] );
unlink( "$site/extra.php" );

// ------------------------------------------------------------------ Checklist
$run = 'arrobo_co_checklist_run();$r=[];foreach(arrobo_co_checklist_state() as $id=>$i)$r[$id]=[$i["status"],$i["detail"],$i["fix"],!empty($i["solved"])];return $r;';
setup( array( 'SEC_AUTHOR_ARCHIVES' => true ) );
$r = in_wp( $run );
foreach ( array( 'users', 'version', 'xmlrpc', 'emojis', 'head_links', 'revisions', 'heartbeat', 'template' ) as $id ) {
	check( "checklist resuelto: $id", 'ok' === $r[ $id ][0], $r[ $id ] );
}
check( 'checklist: PHP en uploads detectado', 'pending' === $r['uploads'][0], $r['uploads'] );
check( 'checklist: no deja archivos de prueba', array() === in_wp( 'return glob(wp_upload_dir()["basedir"]."/arrobo-co-check-*");' ) );
setup( array(), array( 'perfmatters' => true ) );
$r = in_wp( $run );
foreach ( array( 'version', 'emojis', 'head_links', 'heartbeat' ) as $id ) {
	check( "checklist delega en Perfmatters y marca recaída: $id", 'pending' === $r[ $id ][0] && has( $r[ $id ][2], 'Perfmatters' ) && $r[ $id ][3], $r[ $id ] );
}
check( 'checklist: página de autor', 'pending' === $r['users'][0] && has( $r['users'][1], 'la página de autor.' ), $r['users'] );
setup( array( 'SECURITY' => false ) );
$r = in_wp( $run );
check( 'checklist sin módulo de seguridad', 'pending' === $r['users'][0] && has( $r['users'][1], 'API' ) && has( $r['users'][1], '?author=' ) && has( $r['users'][1], 'mapa' ) && 'pending' === $r['xmlrpc'][0], array( $r['users'], $r['xmlrpc'] ) );
foreach ( array( 'sin bloqueo' => array( 'ottokit' => true ), 'nadie la usa' => array( 'rest_blocked' => true ) ) as $name => $double ) {
	setup( array(), $double );
	check( "checklist: API REST, $name", 'ok' === in_wp( 'return arrobo_co_check_rest()["status"];' ) );
}
setup( array(), array( 'ottokit' => true, 'rest_blocked' => true, 'perfmatters' => true ) );
$r = in_wp( 'return arrobo_co_check_rest();' );
check( 'checklist: API REST bloqueada para Ottokit', 'pending' === $r['status'] && has( $r['detail'], 'Ottokit' ) && has( $r['fix'], 'Perfmatters' ), $r );
setup( array(), array( 'no_loopback' => true ) );
$r = in_wp( $run );
check( 'checklist: lo no comprobable nunca es "resuelto"', 'unknown' === $r['version'][0] && 'unknown' === $r['uploads'][0] && 'unknown' === $r['users'][0], $r );
file_put_contents( "$mu/arrobo-config-template.php", '<?php' );
check( 'checklist: plantilla cargada', 'pending' === in_wp( 'return arrobo_co_check_template()["status"];' ) );
unlink( "$mu/arrobo-config-template.php" );

// ------------------------------------------------------------------ Panel
setup( array( 'RESEND_API_KEY' => 're_x' ) );
in_wp( 'arrobo_co_checklist_run();' );
$cookie = login();
$r      = http( '/wp-admin/index.php', null, array(), $cookie );
check( 'aviso crítico en el escritorio', 200 === $r['code'] && has( $r['body'], 'Hay clave de Resend' ) );
$tabs = array( '' => 'Pendientes (', '&tab=mail' => 'Correo de prueba', '&tab=status' => 'ARROBO_CO_HSTS_MAX_AGE' );
foreach ( $tabs as $tab => $text ) {
	$r = http( "/wp-admin/tools.php?page=arrobo-core$tab", null, array(), $cookie );
	check( "página$tab", 200 === $r['code'] && has( $r['body'], $text ) && has( $r['body'], '</html>' ) );
}
$status = http( '/wp-admin/tools.php?page=arrobo-core&tab=status', null, array(), $cookie )['body'];
check( 'las opciones no muestran la clave', ! has( $status, 're_x' ) && 1 === substr_count( $status, 'Fijado en este sitio' ) );

// Every option must be documented in the config template, and vice versa.
preg_match_all( '/ARROBO_CO_[A-Z_]+/', file_get_contents( "$root/samples/arrobo-config.php" ), $m );
$sample  = array_diff( array_unique( $m[0] ), array( 'ARROBO_CO_DISABLED' ) );
$options = in_wp( '$n=[];foreach(arrobo_co_options() as $g)foreach($g as $k=>$v)$n[]="ARROBO_CO_".$k;return $n;' );
preg_match_all( '/ARROBO_CO_[A-Z_]+[A-Z]/', $source, $m );
$used = array_diff( array_unique( $m[0] ), array( 'ARROBO_CO_DISABLED', 'ARROBO_CO_VERSION' ) );
check( 'la plantilla de configuración está completa', ! array_diff( $options, $sample ) && ! array_diff( $sample, $options ), array( array_diff( $options, $sample ), array_diff( $sample, $options ) ) );
check( 'no hay opciones sin registrar', ! array_diff( $used, $options ), array_values( array_diff( $used, $options ) ) );

$page = http( '/wp-admin/tools.php?page=arrobo-core', null, array(), $cookie )['body'];

/** Submit one of the page's own forms. */
function submit( $page, $do, $fields, $cookie ) {
	preg_match( '/name="do" value="' . $do . '"><input type="hidden" id="_wpnonce" name="_wpnonce" value="(\w+)"/', $page, $m );
	return http( '/wp-admin/admin-post.php', $fields + array( 'action' => 'arrobo_co', 'do' => $do, '_wpnonce' => isset( $m[1] ) ? $m[1] : '' ), array(), $cookie );
}
submit( $page, 'dismiss', array( 'item' => 'hsts', 'reason' => '' ), $cookie );
check( 'descartar exige motivo', false === in_wp( 'return isset(get_option("arrobo_co_checklist_dismissed",[])["hsts"]);' ) );
submit( $page, 'dismiss', array( 'item' => 'hsts', 'reason' => '<b>Lo pone</b> Cloudflare' ), $cookie );
$page = http( '/wp-admin/tools.php?page=arrobo-core', null, array(), $cookie )['body'];
check( 'descartar guarda motivo y autor', has( $page, 'No aplica (1)' ) && has( $page, 'Lo pone Cloudflare' ) && has( $page, 'Ana Pública' ) );
submit( $page, 'restore', array( 'item' => 'hsts' ), $cookie );
check( 'volver a la lista', ! has( http( '/wp-admin/tools.php?page=arrobo-core', null, array(), $cookie )['body'], 'No aplica (' ) );
$r = http( '/wp-admin/admin-post.php', array( 'action' => 'arrobo_co', 'do' => 'clear_log', '_wpnonce' => 'x' ), array(), $cookie );
check( 'sin nonce no hay acción', 403 === $r['code'], $r['code'] );
in_wp( 'wp_insert_user(["user_login"=>"editora","user_pass"=>"x","role"=>"editor","user_email"=>"e@example.com"]);' );
check( 'solo administradores', 'denegado' === in_wp( 'wp_set_current_user(get_user_by("login","editora")->ID);$_POST["do"]="recheck";$_REQUEST["_wpnonce"]=wp_create_nonce("arrobo_co_recheck");add_filter("wp_die_handler",function(){return function(){echo "\n@@@\"denegado\"";exit;};});arrobo_co_handle_action();return "permitido";' ) );
in_wp( 'require_once ABSPATH."wp-admin/includes/user.php";wp_delete_user(get_user_by("login","editora")->ID);' );

// ------------------------------------------------------------------ Registro de errores
$log = (string) @file_get_contents( "$site/debug.log" );
preg_match_all( '/^.*(?:arrobo-core\.php|arrobo_co_|arrobo-config\.php).*$/m', $log, $m );
$noise = array_filter( $m[0], function ( $line ) {
	return ! preg_match( '/arrobo_no_existe|Resend mail failure|{closure|^  thrown in|^#\d|Stack trace/', $line );
} );
check( 'sin avisos ni errores de PHP del plugin', ! $noise, array_slice( array_values( array_unique( $noise ) ), 0, 5 ) );

printf( "PHP %s, WordPress %s: %d pruebas, %d fallas\n", PHP_VERSION, $ver, $total, $failures );
exit( $failures ? 1 : 0 );
