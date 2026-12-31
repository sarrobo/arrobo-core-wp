<?php
// Test double: canned HTTP responses, a mail transport that never connects, and
// stand-ins for third-party plugins. Loaded before arrobo-core.php.
if ( isset( $_SERVER['HTTP_X_TEST_HTTPS'] ) ) {
	$_SERVER['HTTPS'] = 'on';
	if ( 'https' === $_SERVER['HTTP_X_TEST_HTTPS'] ) {
		add_filter(
			'option_home',
			function ( $url ) {
				return str_replace( 'http://', 'https://', $url );
			},
			20
		);
	}
}
$arrobo_test = json_decode( (string) @file_get_contents( __DIR__ . '/test.json' ), true );

add_filter(
	'pre_http_request',
	function ( $pre, $args, $url ) use ( $arrobo_test ) {
		if ( 0 === strpos( $url, home_url() ) ) {
			return empty( $arrobo_test['no_loopback'] ) ? $pre : new WP_Error( 'http', 'loopback bloqueado' );
		}
		if ( ! isset( $arrobo_test['http'][ $url ] ) ) {
			return new WP_Error( 'http', 'sin red: ' . $url );
		}
		list( $code, $body ) = $arrobo_test['http'][ $url ];
		return array( 'headers' => array(), 'body' => $body, 'response' => array( 'code' => $code, 'message' => '' ), 'cookies' => array(), 'filename' => null );
	},
	10,
	3
);
add_action(
	'phpmailer_init',
	function ( $mailer ) use ( $arrobo_test ) {
		$GLOBALS['arrobo_mail'] = array( 'from' => $mailer->From, 'name' => $mailer->FromName, 'reply' => array_column( array_values( $mailer->getReplyToAddresses() ), 0 ), 'host' => $mailer->Host, 'timeout' => $mailer->Timeout );
		if ( empty( $arrobo_test['mail_fails'] ) ) {
			$mailer->Mailer   = 'sendmail';
			$mailer->Sendmail = '/bin/true';
		} else {
			$mailer->isSMTP();
			$mailer->Host    = '127.0.0.1';
			$mailer->Port    = 1;
			$mailer->Timeout = 2;
		}
	},
	9000
);
if ( ! empty( $arrobo_test['ottokit'] ) ) {
	add_filter(
		'option_active_plugins',
		function ( $plugins ) {
			return array_merge( (array) $plugins, array( 'suretriggers/suretriggers.php' ) );
		}
	);
	add_action(
		'rest_api_init',
		function () {
			register_rest_route( 'sure-triggers/v1', '/api-test', array( 'methods' => 'GET', 'callback' => '__return_true', 'permission_callback' => '__return_true' ) );
		}
	);
}
if ( ! empty( $arrobo_test['rest_blocked'] ) ) {
	add_filter(
		'rest_authentication_errors',
		function ( $result ) {
			return is_user_logged_in() ? $result : new WP_Error( 'rest_authentication_error', '', array( 'status' => 401 ) );
		}
	);
}
add_action(
	'plugins_loaded',
	function () use ( $arrobo_test ) {
		if ( ! empty( $arrobo_test['perfmatters'] ) ) {
			define( 'PERFMATTERS_VERSION', '1' );
		}
		if ( ! empty( $arrobo_test['jetpack'] ) ) {
			define( 'JETPACK__VERSION', '1' );
		}
	},
	-1
);
add_action(
	'init',
	function () {
		register_post_type( 'product', array( 'public' => true, 'supports' => array( 'title', 'comments' ) ) );
	}
);
