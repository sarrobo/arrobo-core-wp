<?php
/**
 * Plugin Name: Arrobo & Co Core
 * Description: MU-Plugin modular — Branding, seguridad y optimización WP by Arrobo & Co
 * Version:     2.1.0
 * Author:      Arrobo & Co
 * Author URI:  https://arrobo.ec
 *
 * Requires PHP: 7.4
 * Requires at least: 6.0
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Emergency switch: an MU-plugin cannot be deactivated from the dashboard.
// Add define( 'ARROBO_CO_DISABLED', true ); to wp-config.php to bypass this file.
if ( defined( 'ARROBO_CO_DISABLED' ) && ARROBO_CO_DISABLED ) {
	return;
}

// ========================
// VERSION
// ========================

define( 'ARROBO_CO_VERSION', '2.1.0' );

// ========================
// OPTIONS
// ========================
//
// Single source for every option: its default here, the table in Tools → Arrobo
// Core → Estado y opciones, and the test that keeps samples/arrobo-config.php complete.
// Options arrive with a safe default, so existing sites never need to edit
// arrobo-config.php: that file only holds exceptions.

/**
 * Every option: constant suffix => array( default, description ).
 * A null default means the option is not defined unless the site sets it.
 *
 * @return array
 */
function arrobo_co_options() {
	return array(
		'Módulos'               => array(
			'LOGIN_BRANDING'    => array( true, 'Marca del sitio en la página de ingreso.' ),
			'CLEAN_ADMIN_BAR'   => array( true, 'Quita accesos sobrantes de la barra superior.' ),
			'ADMIN_FOOTER'      => array( true, 'Firma de Arrobo & Co en el pie del panel.' ),
			'DYNAMIC_EMAIL'     => array( true, 'Remitente noreply@ con el nombre del sitio.' ),
			'SECURITY'          => array( true, 'Protecciones de seguridad.' ),
			'WP_CLEANUP'        => array( true, 'Limpieza del encabezado de las páginas.' ),
			'DISABLE_GUTENBERG' => array( true, 'Editor clásico en lugar del editor de bloques.' ),
			'DISABLE_COMMENTS'  => array( true, 'Cierra los comentarios.' ),
			'WP_PERFORMANCE'    => array( true, 'Heartbeat, revisiones y guardado automático.' ),
			'SELF_UPDATE'       => array( true, 'Actualizaciones automáticas de Arrobo Core.' ),
			'EMAIL_DELIVERY'    => array( true, 'Envío con Resend cuando hay clave.' ),
			'MAIL_LOG'          => array( true, 'Registro de correos enviados.' ),
			'CHECKLIST'         => array( true, 'Checklist de seguridad y optimización.' ),
		),
		'Seguridad'             => array(
			'SEC_HIDE_USERS'      => array( true, 'Oculta el usuario de ingreso en la API, el RSS, oEmbed, el mapa del sitio y los errores.' ),
			'SEC_XMLRPC'          => array( true, 'Cierra XML-RPC, salvo con Jetpack o WooPayments.' ),
			'SEC_HIDE_VERSION'    => array( true, 'Oculta la versión de WordPress.' ),
			'SEC_FILE_EDIT'       => array( true, 'Desactiva el editor de archivos del panel.' ),
			'SEC_APP_PASSWORDS'   => array( true, 'Desactiva las contraseñas de aplicación. Usa false si un servicio las necesita.' ),
			'SEC_HEADERS'         => array( true, 'Cabeceras de seguridad.' ),
			'SEC_UPLOADS'         => array( true, 'Bloquea PHP en la carpeta uploads (Apache y LiteSpeed).' ),
			// Off by default because some blogs need these pages.
			'SEC_AUTHOR_ARCHIVES' => array( false, 'Redirige las páginas de autor a la portada.' ),
			'HSTS_MAX_AGE'        => array( 30 * DAY_IN_SECONDS, 'Segundos que el navegador recuerda usar solo HTTPS. 0 lo olvida; false lo deja en manos del hosting.' ),
		),
		'Correo'                => array(
			// Per-site secret: never give it a default, this file is public.
			'RESEND_API_KEY'      => array( null, 'Clave de Resend. Sin ella, el correo sale por el hosting.' ),
			'RESEND_SMTP_PORT'    => array( 587, 'Puerto de Resend: 587, 2587, 465 o 2465.' ),
			'MAIL_FROM_DOMAIN'    => array( null, 'Dominio verificado en Resend. Obligatorio si hay clave.' ),
			'MAIL_FROM_POLICY'    => array( 'strict', 'strict: siempre noreply@. woo: respeta el remitente de WooCommerce y otros plugins.' ),
			'MAIL_REPLY_TO'       => array( null, 'Dirección de respuesta para los mensajes que no traen una.' ),
			'MAIL_REPLY_TO_FORCE' => array( false, 'Usa esa dirección de respuesta en todos los mensajes.' ),
			'MAIL_LOG_MAX'        => array( 100, 'Correos que guarda el registro, entre 10 y 1000.' ),
			// The log holds personal data: recipients and subjects.
			'MAIL_LOG_DAYS'       => array( 30, 'Días que se guarda cada correo en el registro.' ),
		),
		'Marca'                 => array(
			'FOOTER_URL'            => array( 'https://arrobo.ec', 'Enlace de Arrobo & Co en el pie.' ),
			'HOSTING'               => array( 'kinsta', 'Hosting que se menciona en el pie: kinsta, hostinger, siteground, none u otro nombre.' ),
			'HOSTING_URL'           => array( '', 'Enlace del hosting cuando es otro.' ),
			'LOGIN_COLOR_PRIMARY'   => array( '#1F123F', 'Fondo de la página de ingreso.' ),
			'LOGIN_COLOR_SECONDARY' => array( '#1E293B', 'Fondo del formulario de ingreso.' ),
			'LOGIN_COLOR_ACCENT'    => array( '#E40046', 'Color del botón de ingreso.' ),
		),
		'Contenido y rendimiento' => array(
			'COMMENTS_KEEP_ON'    => array( 'product', 'Tipos de contenido que conservan comentarios, separados por comas. product: reseñas de WooCommerce.' ),
			'HEARTBEAT_BEHAVIOR'  => array( 'only_editing', 'only_editing, disable o default.' ),
			'HEARTBEAT_FREQUENCY' => array( 60, 'Segundos entre consultas en el editor.' ),
			'POST_REVISIONS'      => array( 3, 'Revisiones que se guardan de cada contenido.' ),
			'AUTOSAVE_INTERVAL'   => array( 300, 'Segundos entre guardados automáticos.' ),
		),
		'Actualizaciones'       => array(
			'UPDATE_FREQUENCY' => array( 1, 'Días entre búsquedas de actualizaciones.' ),
			'UPDATE_URL'       => array( 'https://arrobo.ec/agency/update.json', 'Dirección que anuncia las versiones.' ),
		),
	);
}

/**
 * Apply defaults to the options the site has not set.
 *
 * @return array Constants set by the site, before defaults.
 */
function arrobo_co_site_options() {
	static $set = null;
	if ( null === $set ) {
		$set = array();
		foreach ( arrobo_co_options() as $options ) {
			foreach ( $options as $suffix => $option ) {
				if ( defined( 'ARROBO_CO_' . $suffix ) ) {
					$set[] = 'ARROBO_CO_' . $suffix;
				} elseif ( null !== $option[0] ) {
					define( 'ARROBO_CO_' . $suffix, $option[0] );
				}
			}
		}
	}
	return $set;
}

arrobo_co_site_options();

// ========================
// HELPERS
// ========================

/**
 * Check if Perfmatters plugin is active.
 *
 * @return bool
 */
function arrobo_co_perfmatters_active() {
	return defined( 'PERFMATTERS_VERSION' );
}

/**
 * Whether public author data gives away the login name.
 *
 * WordPress derives both the author slug and the display name from the
 * login when an account is created.
 *
 * @param WP_User|object $user User object.
 * @return bool
 */
function arrobo_co_reveals_login( $user ) {
	return sanitize_title( $user->user_login ) === $user->user_nicename
		|| strtolower( $user->user_login ) === strtolower( $user->display_name );
}

/**
 * Site title as plain text (WordPress stores it HTML-escaped).
 *
 * @return string
 */
function arrobo_co_site_name() {
	return wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
}

/**
 * Whether the configured site address is HTTPS. home_url() cannot tell: it
 * adopts the scheme of the current request.
 *
 * @return bool
 */
function arrobo_co_uses_https() {
	return 'https' === wp_parse_url( get_option( 'home' ), PHP_URL_SCHEME );
}

/**
 * Write a file through a temporary sibling and rename(), so a reader never
 * sees a truncated file and a full disk cannot destroy the original.
 *
 * @param string $path    Target path.
 * @param string $content File content.
 * @return bool
 */
function arrobo_co_write_file( $path, $content ) {
	$tmp = $path . '.tmp-' . wp_generate_password( 8, false );

	// phpcs:disable WordPress.WP.AlternativeFunctions, WordPress.PHP.NoSilencedErrors
	if ( strlen( $content ) !== @file_put_contents( $tmp, $content ) ) {
		@unlink( $tmp );
		return false;
	}
	$perms = file_exists( $path ) ? @fileperms( $path ) : false;
	@chmod( $tmp, $perms ? $perms & 0777 : 0644 );
	if ( ! @rename( $tmp, $path ) ) {
		@unlink( $tmp );
		return false;
	}
	// phpcs:enable
	return true;
}

/**
 * Keep a recurring cron event registered with the expected interval.
 *
 * @param string $hook     Event hook.
 * @param string $schedule Schedule name.
 * @param int    $interval Expected interval in seconds.
 */
function arrobo_co_ensure_event( $hook, $schedule, $interval ) {
	$event = wp_get_scheduled_event( $hook );
	if ( $event && isset( $event->interval ) && (int) $event->interval === (int) $interval ) {
		return;
	}
	wp_clear_scheduled_hook( $hook );
	// Random offset: spreads the load when many sites are updated together.
	wp_schedule_event( time() + wp_rand( MINUTE_IN_SECONDS, HOUR_IN_SECONDS ), $schedule, $hook );
}

/**
 * Validate a hex color or fall back to a safe default.
 *
 * Login styles inject these into a CSS context, where esc_attr would not catch
 * a malformed value that breaks out of the declaration.
 *
 * @param mixed  $value    Candidate color string.
 * @param string $fallback Fallback hex color (must itself be valid).
 * @return string
 */
function arrobo_co_sanitize_hex_color( $value, $fallback ) {
	if ( is_string( $value ) && preg_match( '/^#(?:[0-9a-f]{3}|[0-9a-f]{4}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $value ) ) {
		return $value;
	}
	return $fallback;
}

/**
 * Get hosting provider name and URL from presets or custom config.
 *
 * @return array{name: string, url: string}|false False if hosting is 'none'.
 */
function arrobo_co_get_hosting() {
	$hosting = strtolower( trim( ARROBO_CO_HOSTING ) );

	if ( 'none' === $hosting ) {
		return false;
	}

	$presets = array(
		'kinsta'     => array(
			'name' => 'Kinsta',
			'url'  => 'https://kinsta.com/pricing/?kaid=IZVRWVGIWNZT',
		),
		'hostinger'  => array(
			'name' => 'Hostinger',
			'url'  => 'https://www.hostg.xyz/aff_c?offer_id=815&aff_id=207603',
		),
		'siteground' => array(
			'name' => 'SiteGround',
			'url'  => 'https://www.siteground.com/go/ftrpx8e00g',
		),
	);

	if ( isset( $presets[ $hosting ] ) ) {
		return $presets[ $hosting ];
	}

	// Custom hosting: use ARROBO_CO_HOSTING as name, ARROBO_CO_HOSTING_URL as link.
	return array(
		'name' => ARROBO_CO_HOSTING,
		'url'  => ARROBO_CO_HOSTING_URL,
	);
}

// ========================
// MODULE 1: LOGIN BRANDING & STYLING
// ========================

if ( ARROBO_CO_LOGIN_BRANDING ) {

	/**
	 * Enqueue custom login styles with branding.
	 */
	add_action( 'login_enqueue_scripts', 'arrobo_co_login_styles' );

	function arrobo_co_login_styles() {
		$logo_url       = '';
		$custom_logo_id = get_theme_mod( 'custom_logo' );

		if ( $custom_logo_id ) {
			$logo_image = wp_get_attachment_image_url( $custom_logo_id, 'medium' );
			if ( $logo_image ) {
				$logo_url = $logo_image;
			}
		}

		$color_primary   = arrobo_co_sanitize_hex_color( ARROBO_CO_LOGIN_COLOR_PRIMARY, '#1F123F' );
		$color_secondary = arrobo_co_sanitize_hex_color( ARROBO_CO_LOGIN_COLOR_SECONDARY, '#1E293B' );
		$color_accent    = arrobo_co_sanitize_hex_color( ARROBO_CO_LOGIN_COLOR_ACCENT, '#E40046' );

		?>
		<style>
			:root {
				--arrobo-primary: <?php echo $color_primary; ?>;
				--arrobo-secondary: <?php echo $color_secondary; ?>;
				--arrobo-accent: <?php echo $color_accent; ?>;
			}

			body.login {
				background-color: var(--arrobo-primary);
				font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
			}

			#login h1 a {
				<?php if ( $logo_url ) : ?>
				background-image: url('<?php echo esc_url( $logo_url ); ?>');
				background-size: contain;
				background-repeat: no-repeat;
				background-position: center;
				width: 100%;
				height: 80px;
				<?php else : ?>
				display: none;
				<?php endif; ?>
			}

			#login form {
				background: var(--arrobo-secondary);
				border: none;
				border-radius: 15px;
				padding: 26px 24px;
				box-shadow: 0 4px 24px rgba(0, 0, 0, 0.25);
			}

			#login form label {
				color: #e2e8f0;
				font-weight: 500;
			}

			#login form .description,
			#login form .indicator-hint,
			#login form #reg_passmail,
			#login form .wp-hide-pw {
				color: #cbd5e1;
			}

			#login form input[type="text"],
			#login form input[type="email"],
			#login form input[type="password"] {
				padding: 12px;
				border-radius: 8px;
				border: 1px solid rgba(255, 255, 255, 0.15);
				background: rgba(255, 255, 255, 0.08);
				color: #f1f5f9;
				font-size: 14px;
				transition: border-color 0.2s ease;
			}

			#login form input[type="text"]:focus,
			#login form input[type="email"]:focus,
			#login form input[type="password"]:focus {
				border-color: var(--arrobo-accent);
				box-shadow: 0 0 0 1px var(--arrobo-accent);
				outline: none;
				background: rgba(255, 255, 255, 0.12);
			}

			#wp-submit {
				background: var(--arrobo-accent);
				border: none;
				border-radius: 8px;
				color: #ffffff;
				font-size: 14px;
				font-weight: 600;
				padding: 10px 24px;
				min-height: 0;
				line-height: 1.5;
				cursor: pointer;
				transition: opacity 0.2s ease, transform 0.1s ease;
				text-shadow: none;
			}

			#wp-submit:hover {
				opacity: 0.9;
				transform: translateY(-1px);
			}

			#wp-submit:active {
				transform: translateY(0);
			}

			.login #nav,
			.login #backtoblog {
				text-align: center;
			}

			body.login #nav a,
			body.login #backtoblog a {
				color: rgba(255, 255, 255, 0.75);
				text-decoration: none;
				transition: color 0.2s ease;
			}

			body.login #nav a:hover,
			body.login #backtoblog a:hover {
				color: #ffffff;
			}

			.login .message,
			.login .success {
				border-left-color: var(--arrobo-accent);
				background: rgba(255, 255, 255, 0.06);
				color: #e2e8f0;
				border-radius: 8px;
			}

			#login_error {
				border-left-color: #ef4444;
				background: rgba(239, 68, 68, 0.1);
				color: #fca5a5;
				border-radius: 8px;
			}

			#login_error a {
				color: #fca5a5;
			}

			.login input[type="checkbox"] {
				accent-color: var(--arrobo-accent);
			}

			.login .forgetmenot label {
				color: rgba(255, 255, 255, 0.65);
			}

			.privacy-policy-page-link a {
				color: rgba(255, 255, 255, 0.5) !important;
			}
		</style>
		<?php
	}

	/**
	 * Point login logo link to site home.
	 */
	add_filter( 'login_headerurl', 'arrobo_co_login_headerurl' );

	function arrobo_co_login_headerurl() {
		return esc_url( home_url( '/' ) );
	}

	/**
	 * Set login logo alt text to site name.
	 */
	add_filter( 'login_headertext', 'arrobo_co_login_headertext' );

	function arrobo_co_login_headertext() {
		return esc_html( get_bloginfo( 'name' ) );
	}
}

// ========================
// MODULE 2: CLEAN ADMIN BAR
// ========================

if ( ARROBO_CO_CLEAN_ADMIN_BAR ) {

	/**
	 * Remove WordPress branding and quick-action nodes from the admin bar.
	 *
	 * JetPlugins is matched by its visible title because its node ID is not a
	 * public contract.
	 *
	 * @param WP_Admin_Bar $wp_admin_bar Admin bar instance.
	 */
	function arrobo_co_clean_admin_bar( $wp_admin_bar ) {
		$wp_admin_bar->remove_node( 'wp-logo' );
		$wp_admin_bar->remove_node( 'new-content' );
		$wp_admin_bar->remove_node( 'elementor_edit_page' );

		foreach ( (array) $wp_admin_bar->get_nodes() as $node ) {
			if ( is_string( $node->title ) && false !== stripos( wp_strip_all_tags( $node->title ), 'JetPlugins' ) ) {
				$wp_admin_bar->remove_node( $node->id );
			}
		}
	}

	add_action( 'admin_bar_menu', 'arrobo_co_clean_admin_bar', PHP_INT_MAX );

	/**
	 * Elementor can also build its node in the browser from this config.
	 *
	 * @param array $settings Elementor admin bar config.
	 * @return array
	 */
	function arrobo_co_clean_elementor_admin_bar( $settings ) {
		if ( is_array( $settings ) ) {
			unset( $settings['elementor_edit_page'] );
		}
		return $settings;
	}

	add_filter( 'elementor/frontend/admin_bar/settings', 'arrobo_co_clean_elementor_admin_bar', PHP_INT_MAX );
}

// ========================
// MODULE 3: ADMIN FOOTER BRANDING
// ========================

if ( ARROBO_CO_ADMIN_FOOTER ) {

	/**
	 * Replace admin footer text with custom branding.
	 *
	 * @return string
	 */
	add_filter( 'admin_footer_text', 'arrobo_co_admin_footer_text', 9999 );

	function arrobo_co_admin_footer_text() {
		$text = sprintf(
			'Gracias por elegir <a href="%s" target="_blank" rel="noopener">Arrobo &amp; Co</a>',
			esc_url( ARROBO_CO_FOOTER_URL )
		);

		$hosting = arrobo_co_get_hosting();

		if ( $hosting ) {
			$hosting_name = esc_html( $hosting['name'] );

			if ( ! empty( $hosting['url'] ) ) {
				$text .= sprintf(
					' y por alojar tu sitio web con <a href="%s" target="_blank" rel="noopener">%s</a>',
					esc_url( $hosting['url'] ),
					$hosting_name
				);
			} else {
				$text .= sprintf(
					' y por alojar tu sitio web con %s',
					$hosting_name
				);
			}
		}

		return $text;
	}
}

// ========================
// MODULE 4: DYNAMIC EMAIL SENDER
// ========================

if ( ARROBO_CO_DYNAMIC_EMAIL ) {

	/**
	 * Sending domain configured for this site, or '' when it is missing,
	 * malformed, or still the sample value from the config template.
	 *
	 * @return string
	 */
	function arrobo_co_mail_domain() {
		if ( ! defined( 'ARROBO_CO_MAIL_FROM_DOMAIN' ) || ! is_string( ARROBO_CO_MAIL_FROM_DOMAIN ) ) {
			return '';
		}
		$domain = strtolower( trim( ARROBO_CO_MAIL_FROM_DOMAIN ) );
		if ( 'updates.cliente.com' === $domain || ! is_email( 'noreply@' . $domain ) ) {
			return '';
		}
		return $domain;
	}

	/**
	 * Build the "noreply@" From address: the configured sending domain, or the
	 * site host without www.
	 *
	 * @return string
	 */
	function arrobo_co_mail_from() {
		$domain = arrobo_co_mail_domain();
		if ( ! $domain ) {
			$domain = (string) wp_parse_url( network_home_url(), PHP_URL_HOST );
			$domain = preg_replace( '/^www\./', '', $domain );
		}
		return 'noreply@' . ( $domain ? $domain : 'localhost' );
	}

	/**
	 * Set the "From" name to the site title.
	 *
	 * @return string
	 */
	function arrobo_co_mail_from_name() {
		return arrobo_co_site_name();
	}

	/**
	 * Add the configured Reply-To when the message has none, so replying to a
	 * form notification still reaches the person who filled it in.
	 * ARROBO_CO_MAIL_REPLY_TO_FORCE replaces any existing one instead.
	 *
	 * @param array $atts wp_mail() attributes (to, subject, message, headers, attachments).
	 * @return array
	 */
	function arrobo_co_apply_reply_to_header( $atts ) {
		$reply_to = sanitize_email( ARROBO_CO_MAIL_REPLY_TO );
		if ( ! $reply_to ) {
			return $atts;
		}

		$headers = isset( $atts['headers'] ) ? $atts['headers'] : array();
		if ( ! is_array( $headers ) ) {
			$headers = preg_split( "/\r?\n/", (string) $headers );
		}

		$others = array();
		foreach ( $headers as $header ) {
			if ( ! is_string( $header ) || ! preg_match( '/^\s*reply-to\s*:\s*(.*)$/is', $header, $match ) ) {
				$others[] = $header;
				continue;
			}
			if ( ! ARROBO_CO_MAIL_REPLY_TO_FORCE && '' !== trim( $match[1] ) ) {
				return $atts;
			}
		}

		$others[]        = 'Reply-To: ' . $reply_to;
		$atts['headers'] = $others;
		return $atts;
	}

	/**
	 * Register sender filters based on the From-address policy.
	 *
	 * Both policies register the filter — they only differ in PRIORITY,
	 * which determines whether we win or lose against other plugins.
	 *
	 *   'strict' (default): priority 9999. We override WooCommerce, contact
	 *      form plugins, themes — anything that registers a wp_mail_from
	 *      filter. Agency policy is enforced. Single source of truth.
	 *
	 *   'woo': priority 1. We act as the LOW-PRIORITY DEFAULT. Other plugins
	 *      (notably WooCommerce, which adds its filter inside WC_Email::send()
	 *      at default priority 10) override us for the emails they control.
	 *      But for emails NOBODY ELSE filters — WordPress core's password
	 *      reset, password-change confirmation, comment notifications, etc. —
	 *      our filter is the last one to run, so they get noreply@<domain>
	 *      instead of WordPress's wordpress@<domain> default. This eliminates
	 *      the silent fallback that breaks providers requiring a verified
	 *      sender domain (Resend, SES, Postmark, etc.).
	 *
	 * Reply-To is independent and applies whenever ARROBO_CO_MAIL_REPLY_TO
	 * is defined, regardless of From policy.
	 *
	 * Registered on plugins_loaded only to match the historical hook point;
	 * the actual priority decision is policy-driven, not Woo-detection-driven.
	 */
	add_action( 'plugins_loaded', 'arrobo_co_maybe_set_mail_sender', 0 );

	function arrobo_co_maybe_set_mail_sender() {
		$policy   = defined( 'ARROBO_CO_MAIL_FROM_POLICY' ) ? ARROBO_CO_MAIL_FROM_POLICY : 'strict';
		$priority = ( 'woo' === $policy ) ? 1 : 9999;

		add_filter( 'wp_mail_from', 'arrobo_co_mail_from', $priority );
		add_filter( 'wp_mail_from_name', 'arrobo_co_mail_from_name', $priority );

		// Reply-To is orthogonal to From; applies independently.
		if ( defined( 'ARROBO_CO_MAIL_REPLY_TO' ) && ARROBO_CO_MAIL_REPLY_TO ) {
			add_filter( 'wp_mail', 'arrobo_co_apply_reply_to_header', 9999 );
		}
	}
}

// ========================
// MODULE 5: SECURITY
// ========================

if ( ARROBO_CO_SECURITY ) {

	// TODO: Add Ottokit (SureTriggers) detection here if future security
	// hardening requires REST API exceptions. Detection example:
	// For Ottokit: check for 'suretriggers/suretriggers.php' in active plugins.

	// ----------------------------------------
	// 5.1 — Hide Login Names
	// ----------------------------------------

	if ( ARROBO_CO_SEC_HIDE_USERS ) {

		/**
		 * Hide /wp/v2/users from visitors and customers. Editors keep it: author
		 * selectors in the block editor and page builders depend on it.
		 *
		 * @param array $endpoints Registered REST endpoints.
		 * @return array
		 */
		function arrobo_co_disable_rest_users( $endpoints ) {
			if ( ! current_user_can( 'edit_posts' ) ) {
				unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
			}
			return $endpoints;
		}

		add_filter( 'rest_endpoints', 'arrobo_co_disable_rest_users' );

		/**
		 * Redirect ?author=N to home. Priority 0: redirect_canonical() runs at 10
		 * and would answer first with /author/<login>/.
		 */
		function arrobo_co_block_author_enumeration() {
			// phpcs:ignore WordPress.Security.NonceVerification
			$requested = isset( $_GET['author'] ) || isset( $_POST['author'] );
			if ( ( $requested && is_author() ) || ( ARROBO_CO_SEC_AUTHOR_ARCHIVES && is_author() ) ) {
				wp_safe_redirect( home_url( '/' ), 301 );
				exit;
			}
		}

		add_action( 'template_redirect', 'arrobo_co_block_author_enumeration', 0 );

		/**
		 * Remove the users sitemap, which lists every author slug.
		 *
		 * @param WP_Sitemaps_Provider|false $provider Sitemap provider.
		 * @param string                     $name     Provider name.
		 * @return WP_Sitemaps_Provider|false
		 */
		function arrobo_co_disable_users_sitemap( $provider, $name ) {
			return 'users' === $name ? false : $provider;
		}

		add_filter( 'wp_sitemaps_add_provider', 'arrobo_co_disable_users_sitemap', 10, 2 );

		/**
		 * oEmbed: credit the site instead of the author (core does the same for
		 * content without an author).
		 *
		 * @param array $data oEmbed response data.
		 * @return array
		 */
		function arrobo_co_oembed_hide_author( $data ) {
			$data['author_name'] = get_bloginfo( 'name' );
			$data['author_url']  = home_url();
			return $data;
		}

		add_filter( 'oembed_response_data', 'arrobo_co_oembed_hide_author', 20 );

		/**
		 * Feeds: replace the author only when the public name is the login, so
		 * sites with real bylines keep them.
		 *
		 * @param string $name Author display name.
		 * @return string
		 */
		function arrobo_co_feed_hide_login( $name ) {
			global $authordata;
			if ( is_feed() && is_object( $authordata ) && strtolower( $authordata->user_login ) === strtolower( (string) $name ) ) {
				return arrobo_co_site_name();
			}
			return $name;
		}

		add_filter( 'the_author', 'arrobo_co_feed_hide_login' );

		/**
		 * Same answer for "unknown user" and "wrong password", on every login
		 * form. Errors from other plugins (lockouts, 2FA) pass through.
		 *
		 * @param WP_User|WP_Error|null $user Authentication result.
		 * @return WP_User|WP_Error|null
		 */
		function arrobo_co_generic_login_error( $user ) {
			$codes = array( 'invalid_username', 'invalid_email', 'incorrect_password' );
			if ( is_wp_error( $user ) && in_array( $user->get_error_code(), $codes, true ) ) {
				// phpcs:ignore WordPress.WP.I18n.MissingArgDomain
				return new WP_Error( 'incorrect_password', __( '<strong>Error:</strong> Invalid username, email address or incorrect password.' ) );
			}
			return $user;
		}

		add_filter( 'authenticate', 'arrobo_co_generic_login_error', 1000 );

		/**
		 * Lost password: an unknown account gets the same "check your email" screen.
		 *
		 * @param WP_Error      $errors    Errors so far.
		 * @param WP_User|false $user_data User found, or false.
		 */
		function arrobo_co_generic_lost_password( $errors, $user_data = false ) {
			global $pagenow;
			if ( 'wp-login.php' !== $pagenow || $user_data ) {
				return;
			}
			if ( array_diff( $errors->get_error_codes(), array( 'invalid_email', 'invalidcombo' ) ) ) {
				return;
			}
			wp_safe_redirect( add_query_arg( 'checkemail', 'confirm', wp_login_url() ) );
			exit;
		}

		add_action( 'lostpassword_post', 'arrobo_co_generic_lost_password', 1000, 2 );
	}

	// ----------------------------------------
	// 5.2 — Disable XML-RPC
	// ----------------------------------------

	if ( ARROBO_CO_SEC_XMLRPC ) {

		add_filter( 'xmlrpc_enabled', '__return_false' );

		/**
		 * @param array $headers HTTP headers.
		 * @return array
		 */
		function arrobo_co_remove_x_pingback( $headers ) {
			unset( $headers['X-Pingback'] );
			return $headers;
		}

		add_filter( 'wp_headers', 'arrobo_co_remove_x_pingback' );

		/**
		 * xmlrpc_enabled only covers methods with login; pingbacks stay open.
		 *
		 * @param array $methods XML-RPC methods.
		 * @return array
		 */
		function arrobo_co_remove_pingback_methods( $methods ) {
			unset( $methods['pingback.ping'], $methods['pingback.extensions.getPingbacks'] );
			return $methods;
		}

		add_filter( 'xmlrpc_methods', 'arrobo_co_remove_pingback_methods' );

		/**
		 * Close the endpoint, unless Jetpack's connection (also used by
		 * WooPayments) is present: it talks to WordPress.com through it.
		 */
		function arrobo_co_close_xmlrpc() {
			if ( ! defined( 'XMLRPC_REQUEST' ) || ! XMLRPC_REQUEST ) {
				return;
			}
			if ( defined( 'JETPACK__VERSION' ) || class_exists( 'Automattic\Jetpack\Connection\Manager' ) ) {
				return;
			}
			status_header( 403 );
			nocache_headers();
			exit;
		}

		add_action( 'init', 'arrobo_co_close_xmlrpc', 0 );
	}

	// ----------------------------------------
	// 5.3 — Remove WP Version
	// (Delegated to Perfmatters when it is active)
	// ----------------------------------------

	if ( ARROBO_CO_SEC_HIDE_VERSION ) {

		/**
		 * Replace the WordPress version in asset URLs with an opaque value. It
		 * still changes on every core update, so browsers refresh their cache.
		 *
		 * @param string $src Asset source URL.
		 * @return string
		 */
		function arrobo_co_remove_wp_version_strings( $src ) {
			$version = get_bloginfo( 'version' );
			if ( is_string( $src ) && preg_match( '/[?&]ver=' . preg_quote( $version, '/' ) . '(?=&|#|$)/', $src ) ) {
				$src = add_query_arg( 'ver', substr( wp_hash( $version ), 0, 8 ), $src );
			}
			return $src;
		}

		function arrobo_co_maybe_remove_wp_version() {
			if ( arrobo_co_perfmatters_active() ) {
				return;
			}
			remove_action( 'wp_head', 'wp_generator' );
			add_filter( 'the_generator', '__return_empty_string' );
			add_filter( 'script_loader_src', 'arrobo_co_remove_wp_version_strings' );
			add_filter( 'style_loader_src', 'arrobo_co_remove_wp_version_strings' );
			add_filter( 'script_module_loader_src', 'arrobo_co_remove_wp_version_strings' );
		}

		add_action( 'plugins_loaded', 'arrobo_co_maybe_remove_wp_version', 0 );
	}

	// ----------------------------------------
	// 5.4 — Disable File Editing
	// ----------------------------------------

	if ( ARROBO_CO_SEC_FILE_EDIT && ! defined( 'DISALLOW_FILE_EDIT' ) ) {
		define( 'DISALLOW_FILE_EDIT', true );
	}

	// ============================================
	// 5.5 — DISABLE APPLICATION PASSWORDS
	// Si Ottokit u otro servicio los requiere, define
	// ARROBO_CO_SEC_APP_PASSWORDS en false en arrobo-config.php.
	// ============================================

	if ( ARROBO_CO_SEC_APP_PASSWORDS ) {
		add_filter( 'wp_is_application_passwords_available', '__return_false' );
	}

	// ----------------------------------------
	// 5.6 — Security Headers
	// ----------------------------------------

	/**
	 * Send security headers. HSTS needs the site address itself to be HTTPS:
	 * otherwise WordPress would redirect to HTTP and the browser back to HTTPS.
	 */
	function arrobo_co_security_headers() {
		if ( headers_sent() ) {
			return;
		}
		if ( ARROBO_CO_SEC_HEADERS ) {
			header( 'X-Content-Type-Options: nosniff' );
			header( 'X-Frame-Options: SAMEORIGIN' );
			header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		}
		if ( false !== ARROBO_CO_HSTS_MAX_AGE && is_ssl() && arrobo_co_uses_https() ) {
			header( 'Strict-Transport-Security: max-age=' . max( 0, (int) ARROBO_CO_HSTS_MAX_AGE ) );
		}
	}

	add_action( 'send_headers', 'arrobo_co_security_headers' );

	// ----------------------------------------
	// 5.7 — Disable PHP Execution in Uploads
	// (Apache/LiteSpeed only — Nginx like Kinsta
	//  handles this at server config level)
	// ----------------------------------------

	if ( ARROBO_CO_SEC_UPLOADS ) {

		/**
		 * Keep our deny rules in uploads/.htaccess, preserving everyone else's.
		 */
		function arrobo_co_protect_uploads_dir() {
			$upload_dir = wp_upload_dir( null, false );
			if ( ! empty( $upload_dir['error'] ) || ! is_dir( $upload_dir['basedir'] ) ) {
				return;
			}
			$htaccess = trailingslashit( $upload_dir['basedir'] ) . '.htaccess';

			$block = implode(
				"\n",
				array(
					'# BEGIN Arrobo & Co',
					'<FilesMatch "\.([Pp][Hh][Pp][0-9]?|[Pp][Hh][Tt][Mm]?[Ll]?|[Pp][Hh][Aa][Rr]|[Pp][Hh][Pp][Ss])(\.|$)">',
					'<IfModule mod_authz_core.c>',
					'Require all denied',
					'</IfModule>',
					'<IfModule !mod_authz_core.c>',
					'Order allow,deny',
					'Deny from all',
					'</IfModule>',
					'</FilesMatch>',
					'# END Arrobo & Co',
				)
			);

			// phpcs:ignore WordPress.WP.AlternativeFunctions, WordPress.PHP.NoSilencedErrors
			$existing = file_exists( $htaccess ) ? @file_get_contents( $htaccess ) : '';
			if ( false === $existing || false !== strpos( $existing, $block ) ) {
				return;
			}

			// Drop our previous blocks: 2.0.x had no end marker.
			$others = preg_replace( '/# BEGIN Arrobo & Co\n.*?# END Arrobo & Co\n?/s', '', $existing );
			$others = str_replace( "# Arrobo & Co — Deny PHP execution in uploads\n<Files *.php>\ndeny from all\n</Files>\n", '', (string) $others );
			$others = trim( $others );

			arrobo_co_write_file( $htaccess, ( '' !== $others ? $others . "\n\n" : '' ) . $block . "\n" );
		}

		add_action( 'admin_init', 'arrobo_co_protect_uploads_dir' );
	}
}

// ========================
// MODULE 6: WP CLEANUP
// ========================

if ( ARROBO_CO_WP_CLEANUP ) {

	// ----------------------------------------
	// 6.1 — Disable Emojis
	// ----------------------------------------

	/**
	 * Remove WordPress emoji scripts and styles.
	 */
	function arrobo_co_disable_emojis() {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

		add_filter( 'tiny_mce_plugins', 'arrobo_co_disable_emojis_tinymce' );
		add_filter( 'wp_resource_hints', 'arrobo_co_disable_emojis_dns_prefetch', 10, 2 );
	}

	/**
	 * Remove wpemoji from TinyMCE plugins.
	 *
	 * @param array $plugins TinyMCE plugins.
	 * @return array
	 */
	function arrobo_co_disable_emojis_tinymce( $plugins ) {
		if ( is_array( $plugins ) ) {
			return array_diff( $plugins, array( 'wpemoji' ) );
		}
		return array();
	}

	/**
	 * Remove emoji DNS prefetch.
	 *
	 * @param array  $urls          URLs to prefetch.
	 * @param string $relation_type Relation type.
	 * @return array
	 */
	function arrobo_co_disable_emojis_dns_prefetch( $urls, $relation_type ) {
		if ( 'dns-prefetch' === $relation_type ) {
			$emoji_svg_url = apply_filters( 'emoji_svg_url', 'https://s.w.org/images/core/emoji/2/svg/' );
			$urls          = array_diff( $urls, array( $emoji_svg_url ) );
		}
		return $urls;
	}

	// ----------------------------------------
	// 6.2 — Remove oEmbed
	// ----------------------------------------

	/**
	 * Remove oEmbed-related actions and scripts.
	 */
	function arrobo_co_disable_oembed() {
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'wp_oembed_add_host_js' );
	}

	function arrobo_co_dequeue_embed_script() {
		wp_dequeue_script( 'wp-embed' );
	}

	// ----------------------------------------
	// Register cleanup hooks after plugins load (Perfmatters detection).
	// ----------------------------------------

	add_action( 'plugins_loaded', 'arrobo_co_maybe_wp_cleanup', 0 );

	function arrobo_co_maybe_wp_cleanup() {
		if ( arrobo_co_perfmatters_active() ) {
			return;
		}

		// 6.1 — Disable Emojis.
		add_action( 'init', 'arrobo_co_disable_emojis' );

		// 6.2 — Remove oEmbed.
		add_action( 'init', 'arrobo_co_disable_oembed', 9999 );
		add_action( 'wp_footer', 'arrobo_co_dequeue_embed_script' );

		// 6.3 — Clean wp_head.
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
		remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
		remove_action( 'wp_head', 'feed_links_extra', 3 );
	}
}

// ========================
// MODULE 7: DISABLE GUTENBERG
// ========================

if ( ARROBO_CO_DISABLE_GUTENBERG ) {

	/**
	 * Dequeue Gutenberg block styles from the frontend.
	 */
	function arrobo_co_dequeue_block_styles() {
		// Block content (e.g. the WooCommerce cart/checkout blocks) and block
		// themes are unusable without these styles.
		if ( wp_is_block_theme() || ( is_singular() && has_blocks( get_queried_object_id() ) ) ) {
			return;
		}
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}

	// Editor disabling: always applied. Perfmatters does not provide this feature.
	add_filter( 'use_block_editor_for_post', '__return_false' );
	add_filter( 'use_widgets_block_editor', '__return_false' );

	// Block library style dequeue: skip if Perfmatters is active (it handles this).
	add_action( 'plugins_loaded', 'arrobo_co_maybe_dequeue_block_styles', 0 );

	function arrobo_co_maybe_dequeue_block_styles() {
		if ( arrobo_co_perfmatters_active() ) {
			return;
		}
		add_action( 'wp_enqueue_scripts', 'arrobo_co_dequeue_block_styles', 20 );
	}
}

// ========================
// MODULE 8: DISABLE COMMENTS
// ========================

if ( ARROBO_CO_DISABLE_COMMENTS ) {

	/**
	 * Whether a post type keeps its comments (WooCommerce reviews by default).
	 *
	 * @param string|false $post_type Post type name.
	 * @return bool
	 */
	function arrobo_co_comments_kept( $post_type ) {
		$kept = array_filter( array_map( 'trim', explode( ',', (string) ARROBO_CO_COMMENTS_KEEP_ON ) ) );
		return in_array( $post_type, $kept, true );
	}

	/**
	 * @param bool $open    Whether comments are open.
	 * @param int  $post_id Post ID.
	 * @return bool
	 */
	function arrobo_co_disable_comments_open( $open, $post_id ) {
		return arrobo_co_comments_kept( get_post_type( $post_id ) ) ? $open : false;
	}

	/**
	 * Disable comment support on all post types and remove admin UI elements.
	 */
	function arrobo_co_disable_comments_admin() {
		$post_types = get_post_types( array(), 'names' );
		foreach ( $post_types as $post_type ) {
			if ( post_type_supports( $post_type, 'comments' ) && ! arrobo_co_comments_kept( $post_type ) ) {
				remove_post_type_support( $post_type, 'comments' );
				remove_post_type_support( $post_type, 'trackbacks' );
			}
		}
		remove_meta_box( 'dashboard_recent_comments', 'dashboard', 'normal' );
	}

	function arrobo_co_disable_comments_menu() {
		remove_menu_page( 'edit-comments.php' );
	}

	/**
	 * @param WP_Admin_Bar $wp_admin_bar Admin bar instance.
	 */
	function arrobo_co_disable_comments_admin_bar( $wp_admin_bar ) {
		$wp_admin_bar->remove_node( 'comments' );
	}

	function arrobo_co_disable_comments_hide_existing( $comments, $post_id ) {
		return arrobo_co_comments_kept( get_post_type( $post_id ) ) ? $comments : array();
	}

	function arrobo_co_disable_comments_remove_url_field( $fields ) {
		unset( $fields['url'] );
		return $fields;
	}

	function arrobo_co_disable_comments_dequeue_reply() {
		if ( ! is_singular() || ! arrobo_co_comments_kept( get_post_type() ) ) {
			wp_dequeue_script( 'comment-reply' );
		}
	}

	function arrobo_co_disable_comments_redirect() {
		global $pagenow;
		if ( 'edit-comments.php' === $pagenow ) {
			wp_safe_redirect( admin_url() );
			exit;
		}
	}

	add_action( 'plugins_loaded', 'arrobo_co_maybe_disable_comments', 0 );

	function arrobo_co_maybe_disable_comments() {
		if ( arrobo_co_perfmatters_active() ) {
			return;
		}
		add_action( 'admin_init', 'arrobo_co_disable_comments_admin' );
		add_action( 'admin_menu', 'arrobo_co_disable_comments_menu' );
		add_action( 'admin_bar_menu', 'arrobo_co_disable_comments_admin_bar', 999 );
		add_filter( 'comments_open', 'arrobo_co_disable_comments_open', 20, 2 );
		add_filter( 'pings_open', '__return_false', 20 );
		add_filter( 'comments_array', 'arrobo_co_disable_comments_hide_existing', 10, 2 );
		add_filter( 'comment_form_default_fields', 'arrobo_co_disable_comments_remove_url_field' );
		add_action( 'wp_enqueue_scripts', 'arrobo_co_disable_comments_dequeue_reply', 20 );
		add_action( 'admin_init', 'arrobo_co_disable_comments_redirect' );
	}
}

// ========================
// MODULE 9: WP PERFORMANCE
// ========================

if ( ARROBO_CO_WP_PERFORMANCE ) {

	// ----------------------------------------
	// 9.1 — Disable Password Strength Meter
	// (Saves ~400KB JS where no password is being chosen)
	// ----------------------------------------

	function arrobo_co_disable_password_strength_meter() {
		// WooCommerce accounts: customers do choose passwords there.
		if ( function_exists( 'is_account_page' ) && is_account_page() ) {
			return;
		}
		// The WooCommerce handle depends on the core one: leaving it queued
		// would load the whole library anyway.
		wp_dequeue_script( 'wc-password-strength-meter' );
		wp_dequeue_script( 'password-strength-meter' );
		wp_dequeue_script( 'zxcvbn-async' );
	}

	// ----------------------------------------
	// 9.2 — Heartbeat API Control
	// ----------------------------------------

	/**
	 * @return bool Whether the current screen is the post editor.
	 */
	function arrobo_co_is_editing() {
		global $pagenow;
		return in_array( $pagenow, array( 'post.php', 'post-new.php' ), true );
	}

	function arrobo_co_heartbeat_control() {
		if ( 'disable' === ARROBO_CO_HEARTBEAT_BEHAVIOR ) {
			// The session-expired dialog depends on heartbeat.
			remove_action( 'admin_enqueue_scripts', 'wp_auth_check_load' );
			wp_deregister_script( 'heartbeat' );
		} elseif ( 'only_editing' === ARROBO_CO_HEARTBEAT_BEHAVIOR && ! is_admin() ) {
			wp_deregister_script( 'heartbeat' );
		}
	}

	/**
	 * Set the heartbeat frequency.
	 *
	 * With 'only_editing', the rest of the dashboard slows down to 120 s instead
	 * of losing heartbeat: the session-expired dialog and the WooCommerce order
	 * lock (150 s) need it.
	 *
	 * @param array $settings Heartbeat settings.
	 * @return array
	 */
	function arrobo_co_heartbeat_frequency( $settings ) {
		if ( 'default' === ARROBO_CO_HEARTBEAT_BEHAVIOR ) {
			return $settings;
		}
		$settings['interval'] = arrobo_co_is_editing() ? max( 15, (int) ARROBO_CO_HEARTBEAT_FREQUENCY ) : 120;
		return $settings;
	}

	// ----------------------------------------
	// Register performance hooks after plugins load (Perfmatters detection).
	// ----------------------------------------

	add_action( 'plugins_loaded', 'arrobo_co_maybe_wp_performance', 0 );

	function arrobo_co_maybe_wp_performance() {
		if ( arrobo_co_perfmatters_active() ) {
			return;
		}

		// 9.1 — Disable Password Strength Meter.
		add_action( 'wp_enqueue_scripts', 'arrobo_co_disable_password_strength_meter', 100 );

		// 9.2 — Heartbeat API Control.
		add_action( 'init', 'arrobo_co_heartbeat_control', 1 );
		add_filter( 'heartbeat_settings', 'arrobo_co_heartbeat_frequency' );

		// 9.3 — Limit Post Revisions.
		if ( ! defined( 'WP_POST_REVISIONS' ) ) {
			define( 'WP_POST_REVISIONS', (int) ARROBO_CO_POST_REVISIONS );
		}

		// 9.4 — Autosave Interval.
		if ( ! defined( 'AUTOSAVE_INTERVAL' ) ) {
			define( 'AUTOSAVE_INTERVAL', (int) ARROBO_CO_AUTOSAVE_INTERVAL );
		}
	}
}

// ========================
// MODULE 10: SELF-UPDATER
// ========================
//
// This file is an MU-plugin: a broken release takes the site down and cannot be
// deactivated from the dashboard. Every step fails closed and leaves its reason
// in the 'arrobo_co_update_status' option, shown in Tools → Arrobo Core.

/**
 * Answer the post-update health check. Outside the module switch so that any
 * release can be verified. Needs the one-time token of an update in progress.
 */
function arrobo_co_answer_ping() {
	// phpcs:disable WordPress.Security.NonceVerification
	if ( ! isset( $_GET['arrobo_co_ping'] ) || ! is_string( $_GET['arrobo_co_ping'] ) ) {
		return;
	}
	$token = get_transient( 'arrobo_co_ping_token' );
	if ( ! is_string( $token ) || ! hash_equals( $token, sanitize_key( $_GET['arrobo_co_ping'] ) ) ) {
		return;
	}
	// phpcs:enable
	nocache_headers();
	header( 'Content-Type: text/plain' );
	echo 'arrobo-core:' . esc_html( ARROBO_CO_VERSION );
	exit;
}

add_action( 'wp_loaded', 'arrobo_co_answer_ping', PHP_INT_MAX );

if ( ARROBO_CO_SELF_UPDATE ) {

	/**
	 * @return int Seconds between update checks.
	 */
	function arrobo_co_update_interval() {
		return max( 1, (int) ARROBO_CO_UPDATE_FREQUENCY ) * DAY_IN_SECONDS;
	}

	/**
	 * Register custom cron schedule based on ARROBO_CO_UPDATE_FREQUENCY.
	 *
	 * @param array $schedules Existing cron schedules.
	 * @return array
	 */
	function arrobo_co_update_cron_schedule( $schedules ) {
		$schedules['arrobo_co_update_interval'] = array(
			'interval' => arrobo_co_update_interval(),
			'display'  => 'Arrobo & Co Core',
		);
		return $schedules;
	}

	add_filter( 'cron_schedules', 'arrobo_co_update_cron_schedule' );

	/**
	 * Schedule the check, and reschedule it when the configured frequency changes.
	 */
	function arrobo_co_schedule_update_check() {
		arrobo_co_ensure_event( 'arrobo_co_update_check', 'arrobo_co_update_interval', arrobo_co_update_interval() );
	}

	add_action( 'init', 'arrobo_co_schedule_update_check' );

	/**
	 * Validate the remote manifest.
	 *
	 * @param mixed $data Decoded JSON.
	 * @return string Problem found, or '' when valid.
	 */
	function arrobo_co_manifest_problem( $data ) {
		foreach ( array( 'version', 'download_url', 'sha256', 'requires_php', 'requires_wp' ) as $key ) {
			if ( ! is_array( $data ) || empty( $data[ $key ] ) || ! is_string( $data[ $key ] ) ) {
				return sprintf( 'update.json no es válido: falta "%s".', $key );
			}
		}
		if ( ! preg_match( '/^\d+\.\d+\.\d+$/', $data['version'] ) ) {
			return 'update.json no es válido: la versión debe tener la forma 1.2.3.';
		}
		if ( ! preg_match( '/^[a-f0-9]{64}$/i', $data['sha256'] ) ) {
			return 'update.json no es válido: el sha256 está mal formado.';
		}
		$expected = 'https://github.com/sarrobo/arrobo-core-wp/releases/download/v' . $data['version'] . '/arrobo-core.php';
		if ( $expected !== $data['download_url'] ) {
			return sprintf( 'update.json anuncia la versión %s, pero su enlace apunta a otro archivo.', $data['version'] );
		}
		return '';
	}

	/**
	 * Validate the downloaded file before it can replace this one.
	 *
	 * @param string $code File content.
	 * @param array  $data Validated manifest.
	 * @return string Problem found, or '' when valid.
	 */
	function arrobo_co_release_problem( $code, $data ) {
		if ( ! hash_equals( strtolower( $data['sha256'] ), hash( 'sha256', $code ) ) ) {
			return 'El archivo descargado no coincide con el sha256 de update.json.';
		}
		if ( 0 !== strpos( $code, '<?php' ) || false === strpos( $code, 'Plugin Name: Arrobo & Co Core' ) ) {
			return 'El archivo descargado no es Arrobo & Co Core.';
		}
		if ( ! preg_match( "/define\( 'ARROBO_CO_VERSION', '([^']+)' \);/", $code, $match ) || $match[1] !== $data['version'] ) {
			return 'La versión del archivo descargado no coincide con la anunciada.';
		}
		if ( ! function_exists( 'token_get_all' ) ) {
			return 'El servidor no tiene la extensión tokenizer de PHP, necesaria para validar el archivo.';
		}
		try {
			token_get_all( $code, TOKEN_PARSE );
		} catch ( ParseError $e ) {
			return sprintf( 'El archivo descargado tiene un error de sintaxis en la línea %d.', $e->getLine() );
		}
		return '';
	}

	/**
	 * Load the site from outside and return what this plugin answers.
	 *
	 * @return string 'ok', 'broken' or 'unreachable'.
	 */
	function arrobo_co_site_health() {
		$token = strtolower( wp_generate_password( 32, false ) );
		set_transient( 'arrobo_co_ping_token', $token, 5 * MINUTE_IN_SECONDS );
		$response = wp_remote_get(
			add_query_arg( 'arrobo_co_ping', $token, home_url( '/' ) ),
			array(
				'timeout'   => 15,
				// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
				'sslverify' => apply_filters( 'https_local_ssl_verify', false ),
			)
		);
		delete_transient( 'arrobo_co_ping_token' );

		if ( is_wp_error( $response ) ) {
			return 'unreachable';
		}
		return 0 === strpos( wp_remote_retrieve_body( $response ), 'arrobo-core:' ) ? 'ok' : 'broken';
	}

	/**
	 * Make PHP load the new file instead of the cached one.
	 */
	function arrobo_co_flush_opcache() {
		if ( function_exists( 'opcache_invalidate' ) ) {
			// phpcs:ignore WordPress.PHP.NoSilencedErrors
			@opcache_invalidate( __FILE__, true );
		}
	}

	/**
	 * One update attempt.
	 *
	 * @param array $previous Previous status, to skip a release already reverted.
	 * @param bool  $manual   Requested from the dashboard: retries that release.
	 * @return array{result: string, message: string, version: string, reverted?: string}
	 */
	function arrobo_co_update_attempt( $previous, $manual ) {
		$fail = function ( $message, $extra = array() ) {
			return array_merge(
				array(
					'result'  => 'error',
					'message' => $message,
					'version' => ARROBO_CO_VERSION,
				),
				$extra
			);
		};

		if ( 'https' !== wp_parse_url( ARROBO_CO_UPDATE_URL, PHP_URL_SCHEME ) ) {
			return $fail( 'ARROBO_CO_UPDATE_URL debe empezar con https://.' );
		}

		$response = wp_remote_get(
			ARROBO_CO_UPDATE_URL,
			array(
				'timeout'             => 15,
				'sslverify'           => true,
				'redirection'         => 0,
				'limit_response_size' => 64 * KB_IN_BYTES,
			)
		);
		if ( is_wp_error( $response ) ) {
			return $fail( 'No se pudo leer update.json: ' . $response->get_error_message() );
		}
		if ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
			return $fail( sprintf( 'No se pudo leer update.json: el servidor respondió %d.', wp_remote_retrieve_response_code( $response ) ) );
		}

		$data    = json_decode( wp_remote_retrieve_body( $response ), true );
		$problem = arrobo_co_manifest_problem( $data );
		if ( $problem ) {
			return $fail( $problem );
		}

		if ( version_compare( $data['version'], ARROBO_CO_VERSION, '<=' ) ) {
			return array(
				'result'  => 'current',
				'message' => 'Tienes la última versión publicada.',
				'version' => ARROBO_CO_VERSION,
			);
		}

		$reverted = isset( $previous['reverted'] ) ? $previous['reverted'] : '';
		if ( ! $manual && $reverted === $data['sha256'] ) {
			return $fail( sprintf( 'La versión %s falló en este sitio y se revirtió. No se reintenta sola.', $data['version'] ), array( 'reverted' => $reverted ) );
		}
		if ( ! is_php_version_compatible( $data['requires_php'] ) ) {
			return $fail( sprintf( 'La versión %1$s necesita PHP %2$s o superior.', $data['version'], $data['requires_php'] ) );
		}
		if ( ! is_wp_version_compatible( $data['requires_wp'] ) ) {
			return $fail( sprintf( 'La versión %1$s necesita WordPress %2$s o superior.', $data['version'], $data['requires_wp'] ) );
		}
		if ( 'arrobo-core.php' !== basename( __FILE__ ) ) {
			return $fail( 'El plugin debe llamarse arrobo-core.php para poder actualizarse.' );
		}

		$response = wp_remote_get(
			$data['download_url'],
			array(
				'timeout'             => 15,
				'sslverify'           => true,
				'limit_response_size' => 2 * MB_IN_BYTES,
			)
		);
		if ( is_wp_error( $response ) ) {
			return $fail( 'No se pudo descargar la actualización: ' . $response->get_error_message() );
		}
		if ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
			return $fail( sprintf( 'No se pudo descargar la actualización: el servidor respondió %d.', wp_remote_retrieve_response_code( $response ) ) );
		}

		$code    = wp_remote_retrieve_body( $response );
		$problem = arrobo_co_release_problem( $code, $data );
		if ( $problem ) {
			return $fail( $problem );
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions, WordPress.PHP.NoSilencedErrors
		$current = @file_get_contents( __FILE__ );
		if ( ! $current || ! arrobo_co_write_file( __FILE__ . '.bak', $current ) ) {
			return $fail( 'No se pudo guardar la copia de seguridad: revisa los permisos de mu-plugins.' );
		}

		$verifiable = 'ok' === arrobo_co_site_health();

		if ( ! arrobo_co_write_file( __FILE__, $code ) ) {
			return $fail( 'No se pudo escribir la actualización: revisa los permisos de mu-plugins.' );
		}
		arrobo_co_flush_opcache();

		// The site answered before the change, so it must answer after it.
		if ( $verifiable && 'ok' !== arrobo_co_site_health() ) {
			sleep( 2 );
			if ( 'ok' !== arrobo_co_site_health() ) {
				$restored = arrobo_co_write_file( __FILE__, $current );
				arrobo_co_flush_opcache();
				return $fail(
					$restored
						? sprintf( 'El sitio dejó de responder con la versión %1$s. Se restauró la %2$s.', $data['version'], ARROBO_CO_VERSION )
						: 'El sitio dejó de responder y no se pudo restaurar. Reemplaza arrobo-core.php por arrobo-core.php.bak.',
					array( 'reverted' => $data['sha256'] )
				);
			}
		}

		return array(
			'result'  => 'updated',
			'message' => $verifiable ? 'Actualización instalada y verificada.' : 'Actualización instalada. El hosting no permitió verificarla automáticamente.',
			'version' => $data['version'],
		);
	}

	/**
	 * Run an update attempt under a lock and record its result.
	 *
	 * @param bool $manual Requested from the dashboard.
	 */
	function arrobo_co_run_update_check( $manual = false ) {
		$lock = (int) get_option( 'arrobo_co_update_lock' );
		if ( $lock && $lock < time() - 10 * MINUTE_IN_SECONDS ) {
			delete_option( 'arrobo_co_update_lock' );
		}
		// add_option() is atomic: only one process gets the lock.
		if ( ! add_option( 'arrobo_co_update_lock', time(), '', false ) ) {
			return;
		}

		$previous = get_option( 'arrobo_co_update_status', array() );
		$previous = is_array( $previous ) ? $previous : array();
		$status   = arrobo_co_update_attempt( $previous, (bool) $manual );

		$status['time']  = time();
		$status['since'] = $status['time'];
		if ( 'error' === $status['result'] && isset( $previous['result'], $previous['since'] ) && 'error' === $previous['result'] ) {
			$status['since'] = $previous['since'];
		}
		update_option( 'arrobo_co_update_status', $status, false );
		if ( 'updated' === $status['result'] ) {
			set_transient( 'arrobo_co_updated', $status['version'], WEEK_IN_SECONDS );
		}
		delete_option( 'arrobo_co_update_lock' );
	}

	add_action( 'arrobo_co_update_check', 'arrobo_co_run_update_check' );

	/**
	 * Show admin notice after successful update (once).
	 */
	function arrobo_co_update_admin_notice() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$updated_version = get_transient( 'arrobo_co_updated' );
		if ( ! $updated_version ) {
			return;
		}
		delete_transient( 'arrobo_co_updated' );
		printf(
			'<div class="notice notice-success is-dismissible"><p><strong>Arrobo &amp; Co Core</strong> actualizado a v%s.</p></div>',
			esc_html( $updated_version )
		);
	}

	add_action( 'admin_notices', 'arrobo_co_update_admin_notice' );

} else {

	// Clean up cron event if self-update module is disabled.
	add_action(
		'init',
		function () {
			if ( wp_next_scheduled( 'arrobo_co_update_check' ) ) {
				wp_clear_scheduled_hook( 'arrobo_co_update_check' );
			}
		}
	);
}

// ========================
// MODULE 11: EMAIL DELIVERY (RESEND SMTP)
// ========================

/**
 * Detect a dedicated SMTP/mail plugin so we can stand down.
 *
 * If the client installs WP Mail SMTP, FluentSMTP, Post SMTP, etc., that
 * plugin owns mail delivery. Running our phpmailer_init alongside it would
 * fight over PHPMailer config. Deferring keeps each site's choice intact.
 *
 * @return bool
 */
function arrobo_co_smtp_plugin_active() {
	return (
		defined( 'WPMS_PLUGIN_VER' )        // WP Mail SMTP.
		|| defined( 'FLUENTMAIL_PLUGIN_VERSION' ) // FluentSMTP.
		|| class_exists( 'PostmanOptions' )       // Post SMTP.
		|| defined( 'MAIL_BANK_VERSION' )         // WP Mail Bank.
		|| class_exists( 'Easy_WP_SMTP' )         // Easy WP SMTP.
	);
}

/**
 * Whether the Resend transport is configured and clear to run.
 *
 * @return bool
 */
function arrobo_co_resend_ready() {
	if ( ! ARROBO_CO_EMAIL_DELIVERY || ! defined( 'ARROBO_CO_RESEND_API_KEY' ) || ! ARROBO_CO_RESEND_API_KEY ) {
		return false;
	}
	return ! arrobo_co_smtp_plugin_active();
}

if ( ARROBO_CO_EMAIL_DELIVERY ) {

	/**
	 * Route all wp_mail() through Resend's SMTP service.
	 *
	 * WordPress and WooCommerce build the full message (HTML, multipart,
	 * headers, attachments); we only swap the transport. Resend logs SMTP
	 * sends in its dashboard just like API sends.
	 *
	 * @param PHPMailer\PHPMailer\PHPMailer $phpmailer PHPMailer instance (by reference).
	 */
	function arrobo_co_resend_phpmailer_init( $phpmailer ) {
		if ( ! arrobo_co_resend_ready() ) {
			return;
		}

		$port = (int) ARROBO_CO_RESEND_SMTP_PORT;
		if ( ! in_array( $port, array( 465, 587, 2465, 2587 ), true ) ) {
			$port = 587;
		}

		$phpmailer->isSMTP();
		$phpmailer->Host        = 'smtp.resend.com';
		$phpmailer->SMTPAuth    = true;
		$phpmailer->Username    = 'resend';
		$phpmailer->Password    = ARROBO_CO_RESEND_API_KEY;
		$phpmailer->Port        = $port;
		$phpmailer->SMTPSecure  = ( 465 === $port || 2465 === $port ) ? 'ssl' : 'tls';
		$phpmailer->SMTPAutoTLS = true;
		// PHPMailer waits 300 s by default: a blocked port would freeze a checkout.
		$phpmailer->Timeout = 20;
	}

	add_action( 'phpmailer_init', 'arrobo_co_resend_phpmailer_init' );

	/**
	 * Log mail failures. Critical for stores: a silent failure means a
	 * customer never gets their order confirmation.
	 *
	 * @param WP_Error $error Mail error.
	 */
	function arrobo_co_resend_log_failure( $error ) {
		if ( ! arrobo_co_resend_ready() ) {
			return;
		}
		// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		error_log( 'Arrobo & Co — Resend mail failure: ' . $error->get_error_message() );
	}

	add_action( 'wp_mail_failed', 'arrobo_co_resend_log_failure' );
}

// ========================
// MODULE 12: MAIL LOG (OBSERVABILITY)
// ========================
//
// Captures every wp_mail() attempt as a metadata-only entry into a rolling
// buffer. Stored as a WP option (autoload=false). Visible at:
//   Tools → Arrobo Core → Correo
//
// Designed for hosts that don't persist PHP error logs (Hostinger Shared,
// some Kinsta tiers under certain configs). We do NOT log the message body
// or attachments — password reset keys, order details, and other PII stay
// out of the database. Entries expire after ARROBO_CO_MAIL_LOG_DAYS.

/**
 * Current log, without expired entries.
 *
 * @return array
 */
function arrobo_co_mail_log_get() {
	$log   = get_option( 'arrobo_co_mail_log', array() );
	$limit = time() - max( 1, (int) ARROBO_CO_MAIL_LOG_DAYS ) * DAY_IN_SECONDS;
	return array_values(
		array_filter(
			is_array( $log ) ? $log : array(),
			function ( $entry ) use ( $limit ) {
				return isset( $entry['time'] ) && $entry['time'] >= $limit;
			}
		)
	);
}

/**
 * Daily cleanup: a site that sends no mail must still forget old entries.
 */
function arrobo_co_mail_log_purge() {
	if ( ! ARROBO_CO_MAIL_LOG ) {
		delete_option( 'arrobo_co_mail_log' );
	} elseif ( get_option( 'arrobo_co_mail_log' ) ) {
		update_option( 'arrobo_co_mail_log', arrobo_co_mail_log_get(), false );
	}
}

add_action( 'arrobo_co_daily', 'arrobo_co_mail_log_purge' );

if ( ARROBO_CO_MAIL_LOG ) {

	/**
	 * Entry of the wp_mail() call in progress in this request.
	 *
	 * @param array|null $set Entry to store, or null to read.
	 * @return array
	 */
	function arrobo_co_mail_log_current( $set = null ) {
		static $entry = array();
		if ( null !== $set ) {
			$entry = $set;
		}
		return $entry;
	}

	/**
	 * @return int
	 */
	function arrobo_co_mail_log_max() {
		return max( 10, min( 1000, (int) ARROBO_CO_MAIL_LOG_MAX ) );
	}

	/**
	 * Insert or replace an entry by ID.
	 *
	 * @param array $entry Log entry.
	 */
	function arrobo_co_mail_log_store( $entry ) {
		// Sending takes seconds: reread, or entries from other requests are lost.
		wp_cache_delete( 'arrobo_co_mail_log', 'options' );
		$log = array_column( arrobo_co_mail_log_get(), null, 'id' );

		$log[ $entry['id'] ] = $entry;
		update_option( 'arrobo_co_mail_log', array_slice( array_values( $log ), -arrobo_co_mail_log_max() ), false );
	}

	/**
	 * Record the attempt as 'pending', so it is visible even if the request dies.
	 *
	 * @param array $atts wp_mail() attributes.
	 * @return array
	 */
	function arrobo_co_mail_log_capture( $atts ) {
		$to    = isset( $atts['to'] ) ? $atts['to'] : '';
		$entry = array(
			'id'       => uniqid( 'm', true ),
			'time'     => time(),
			'to'       => mb_substr( is_array( $to ) ? implode( ', ', $to ) : (string) $to, 0, 200 ),
			'from'     => '',
			'reply_to' => '',
			'subject'  => mb_substr( isset( $atts['subject'] ) ? (string) $atts['subject'] : '', 0, 200 ),
			'status'   => 'pending',
			'error'    => '',
		);
		arrobo_co_mail_log_store( $entry );
		arrobo_co_mail_log_current( $entry );
		return $atts;
	}

	/**
	 * Read sender and Reply-To from PHPMailer: after every filter, it holds
	 * what is really sent.
	 *
	 * @param PHPMailer\PHPMailer\PHPMailer $phpmailer PHPMailer instance.
	 */
	function arrobo_co_mail_log_sender( $phpmailer ) {
		$entry = arrobo_co_mail_log_current();
		if ( ! $entry ) {
			return;
		}
		$reply_to          = array_column( array_values( $phpmailer->getReplyToAddresses() ), 0 );
		$entry['from']     = mb_substr( $phpmailer->From, 0, 200 );
		$entry['reply_to'] = mb_substr( implode( ', ', $reply_to ), 0, 200 );
		arrobo_co_mail_log_current( $entry );
	}

	/**
	 * Close the entry in progress.
	 *
	 * @param WP_Error|array $result WP_Error from wp_mail_failed, or mail data.
	 */
	function arrobo_co_mail_log_finish( $result ) {
		$entry = arrobo_co_mail_log_current();
		if ( ! $entry ) {
			return;
		}
		$entry['status'] = is_wp_error( $result ) ? 'failed' : 'sent';
		$entry['error']  = is_wp_error( $result ) ? mb_substr( $result->get_error_message(), 0, 500 ) : '';
		arrobo_co_mail_log_store( $entry );
		arrobo_co_mail_log_current( array() );
	}

	add_filter( 'wp_mail', 'arrobo_co_mail_log_capture', PHP_INT_MAX );
	add_action( 'phpmailer_init', 'arrobo_co_mail_log_sender', PHP_INT_MAX );
	add_action( 'wp_mail_succeeded', 'arrobo_co_mail_log_finish' );
	add_action( 'wp_mail_failed', 'arrobo_co_mail_log_finish' );
}

/**
 * Identify the mail setup, so a test stops counting when the setup changes.
 *
 * @return string
 */
function arrobo_co_mail_signature() {
	$parts = array( arrobo_co_resend_ready(), arrobo_co_smtp_plugin_active(), ARROBO_CO_DYNAMIC_EMAIL, ARROBO_CO_MAIL_FROM_POLICY );
	foreach ( array( 'ARROBO_CO_RESEND_API_KEY', 'ARROBO_CO_MAIL_FROM_DOMAIN' ) as $name ) {
		$parts[] = defined( $name ) ? constant( $name ) : '';
	}
	return wp_hash( (string) wp_json_encode( $parts ) );
}

/**
 * Send a test email and remember the result.
 *
 * @param string $to Recipient.
 * @return array{ok: bool, error: string, from: string, to: string, time: int, signature: string}
 */
function arrobo_co_send_test_mail( $to ) {
	$test   = array(
		'ok'        => false,
		'error'     => '',
		'from'      => '',
		'to'        => $to,
		'time'      => time(),
		'signature' => arrobo_co_mail_signature(),
	);
	$sender = function ( $phpmailer ) use ( &$test ) {
		$test['from'] = $phpmailer->From;
	};
	$failed = function ( $error ) use ( &$test ) {
		$test['error'] = mb_substr( $error->get_error_message(), 0, 500 );
	};

	add_action( 'phpmailer_init', $sender, PHP_INT_MAX );
	add_action( 'wp_mail_failed', $failed );
	$test['ok'] = (bool) wp_mail(
		$to,
		sprintf( 'Correo de prueba de %s', arrobo_co_site_name() ),
		sprintf( "Este es un correo de prueba enviado desde %s.\n\nSi lo recibiste, el envío de correos funciona.", home_url() )
	);
	remove_action( 'phpmailer_init', $sender, PHP_INT_MAX );
	remove_action( 'wp_mail_failed', $failed );

	if ( ! $test['ok'] && ! $test['error'] ) {
		$test['error'] = 'WordPress no pudo enviar el correo y no informó la causa.';
	}
	update_option( 'arrobo_co_mail_test', $test, false );
	return $test;
}

// ========================
// MODULE 13: CHECKLIST
// ========================
//
// Every item is verified by its effect on the site, never by a manual tick or by
// reading another plugin's settings: it does not matter who solves it, only that
// it is solved. An item that breaks again returns to the list by itself.
//
// Results: 'ok', 'pending' or 'unknown'. An item that cannot be verified is
// 'unknown', never 'ok'.

if ( ARROBO_CO_CHECKLIST ) {

	/**
	 * Checklist items.
	 *
	 * severity: 'critical' also shows a notice across the dashboard.
	 * live:     cheap local check, evaluated on every view instead of daily.
	 *
	 * @return array
	 */
	function arrobo_co_checks() {
		return array(
			'template'   => array(
				'group'    => 'Correo y mantenimiento',
				'severity' => 'critical',
				'live'     => true,
				'title'    => 'Archivo de configuración',
				'why'      => 'WordPress carga la plantilla antes que tu configuración, así que sus valores ganan.',
			),
			'domain'     => array(
				'group'    => 'Correo y mantenimiento',
				'severity' => 'critical',
				'live'     => true,
				'title'    => 'Dominio de envío',
				'why'      => 'Resend rechaza los correos que no salen de un dominio verificado.',
			),
			'mail'       => array(
				'group'    => 'Correo y mantenimiento',
				'severity' => 'critical',
				'live'     => true,
				'title'    => 'Envío de correos',
				'why'      => 'Si el correo falla, se pierden formularios, pedidos y claves sin que nadie lo note.',
			),
			'update'     => array(
				'group'    => 'Correo y mantenimiento',
				'severity' => 'critical',
				'live'     => true,
				'title'    => 'Actualizaciones de Arrobo Core',
				'why'      => 'Sin ellas, el sitio no recibe las correcciones de seguridad.',
			),
			'uploads'    => array(
				'group'    => 'Seguridad',
				'severity' => 'critical',
				'title'    => 'PHP en la carpeta uploads',
				'why'      => 'Es la vía habitual para ejecutar un archivo malicioso subido al sitio.',
			),
			'users'      => array(
				'group'    => 'Seguridad',
				'severity' => 'high',
				'title'    => 'Usuario de ingreso',
				'why'      => 'Con el usuario a la vista, a un atacante solo le falta la contraseña.',
			),
			'xmlrpc'     => array(
				'group'    => 'Seguridad',
				'severity' => 'medium',
				'title'    => 'Pingbacks de XML-RPC',
				'why'      => 'Permiten usar el sitio para atacar a otros.',
			),
			'version'    => array(
				'group'    => 'Seguridad',
				'severity' => 'medium',
				'title'    => 'Versión de WordPress',
				'why'      => 'Facilita buscar sitios con fallos conocidos de esa versión.',
			),
			'hsts'       => array(
				'group'    => 'Seguridad',
				'severity' => 'low',
				'title'    => 'HTTPS obligatorio en el navegador (HSTS)',
				'why'      => 'Evita que una visita empiece por HTTP y pueda ser interceptada.',
			),
			'rest'       => array(
				'group'    => 'Correo y mantenimiento',
				'severity' => 'high',
				'title'    => 'API REST disponible para tus plugins',
				'why'      => 'Sin ella, esas funciones dejan de responder sin mostrar ningún error.',
			),
			'emojis'     => array(
				'group'    => 'Optimización',
				'severity' => 'low',
				'title'    => 'Script de emojis',
				'why'      => 'Carga código que los navegadores actuales no necesitan.',
			),
			'head_links' => array(
				'group'    => 'Optimización',
				'severity' => 'low',
				'title'    => 'Enlaces sobrantes del encabezado',
				'why'      => 'Son referencias para programas en desuso.',
			),
			'revisions'  => array(
				'group'    => 'Optimización',
				'severity' => 'low',
				'live'     => true,
				'title'    => 'Revisiones de contenido',
				'why'      => 'Sin límite, la base de datos crece con cada cambio guardado.',
			),
			'heartbeat'  => array(
				'group'    => 'Optimización',
				'severity' => 'low',
				'title'    => 'Heartbeat',
				'why'      => 'Cada pestaña abierta del panel consulta al servidor varias veces por minuto.',
			),
		);
	}

	/**
	 * @param string $status   'ok', 'pending' or 'unknown'.
	 * @param string $detail   What was found.
	 * @param string $fix      Where to fix it.
	 * @param string $severity Overrides the item's severity.
	 * @return array
	 */
	function arrobo_co_check_result( $status, $detail = '', $fix = '', $severity = '' ) {
		return compact( 'status', 'detail', 'fix', 'severity' );
	}

	/**
	 * Where to fix an item owned by one of our modules or by Perfmatters.
	 *
	 * @param bool   $enabled    Whether our own protection is on.
	 * @param string $constant   Its constant.
	 * @param string $perfmatters Perfmatters option, or '' if not delegated.
	 * @return string
	 */
	function arrobo_co_check_fix( $enabled, $constant, $perfmatters = '' ) {
		if ( $perfmatters && arrobo_co_perfmatters_active() ) {
			return sprintf( 'Actívalo en Perfmatters: %s.', $perfmatters );
		}
		if ( ! $enabled ) {
			return sprintf( 'Está desactivado con %s en arrobo-config.php: quita esa línea.', $constant );
		}
		return 'Arrobo Core ya lo aplica: limpia la caché del sitio y del hosting. Si sigue, lo está agregando otro plugin o el tema.';
	}

	/**
	 * Request one of the site's own URLs as an anonymous visitor.
	 *
	 * @param string $url  Absolute URL.
	 * @param array  $args wp_remote_request() overrides.
	 * @return array|WP_Error
	 */
	function arrobo_co_probe( $url, $args = array() ) {
		return wp_remote_request(
			// Unique URL: full-page caches would return an old copy.
			add_query_arg( 'arrobo_co_check', wp_rand(), $url ),
			array_merge(
				array(
					'timeout'     => 8,
					'redirection' => 0,
					'user-agent'  => 'Mozilla/5.0 (compatible; ArroboCore/' . ARROBO_CO_VERSION . ')',
					'headers'     => array( 'Cache-Control' => 'no-cache' ),
					// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
					'sslverify'   => apply_filters( 'https_local_ssl_verify', false ),
				),
				$args
			)
		);
	}

	// ------------------------
	// Local checks
	// ------------------------

	function arrobo_co_check_template() {
		if ( ! file_exists( WPMU_PLUGIN_DIR . '/arrobo-config-template.php' ) ) {
			return arrobo_co_check_result( 'ok' );
		}
		return file_exists( WPMU_PLUGIN_DIR . '/arrobo-config.php' )
			? arrobo_co_check_result( 'pending', 'Existen arrobo-config.php y arrobo-config-template.php a la vez.', 'Pasa a arrobo-config.php lo que falte y borra arrobo-config-template.php de mu-plugins.' )
			: arrobo_co_check_result( 'pending', 'La configuración está en arrobo-config-template.php.', 'Renombra ese archivo a arrobo-config.php en mu-plugins.' );
	}

	function arrobo_co_check_domain() {
		if ( ! arrobo_co_resend_ready() ) {
			return arrobo_co_check_result( 'ok', 'Este sitio no envía con Resend.' );
		}
		if ( ! ARROBO_CO_DYNAMIC_EMAIL ) {
			return arrobo_co_check_result( 'pending', 'El módulo que define el remitente está desactivado.', 'Quita ARROBO_CO_DYNAMIC_EMAIL de arrobo-config.php.' );
		}
		if ( arrobo_co_mail_domain() ) {
			return arrobo_co_check_result( 'ok', sprintf( 'Los correos salen de %s.', arrobo_co_mail_from() ) );
		}
		return arrobo_co_check_result(
			'pending',
			sprintf( 'Hay clave de Resend, pero el dominio falta, no es válido o es el de ejemplo. Se está usando %s.', arrobo_co_mail_from() ),
			'Escribe en ARROBO_CO_MAIL_FROM_DOMAIN, en arrobo-config.php, el dominio verificado en Resend.'
		);
	}

	function arrobo_co_check_mail() {
		$test = get_option( 'arrobo_co_mail_test', array() );
		$test = is_array( $test ) ? $test : array();
		$fix  = 'Envía un correo de prueba en la pestaña Correo.';

		// One failure may be a mistyped recipient; two in a row are the setup.
		$log  = ARROBO_CO_MAIL_LOG ? arrobo_co_mail_log_get() : array();
		$last = array_slice( $log, -2 );
		if ( 2 === count( $last ) && array( 'failed', 'failed' ) === array_column( $last, 'status' ) && ( ! $test || empty( $test['ok'] ) || $last[1]['time'] > $test['time'] ) ) {
			return arrobo_co_check_result( 'pending', 'Los últimos correos fallaron: ' . $last[1]['error'], 'Corrige la causa y envía un correo de prueba en la pestaña Correo.' );
		}
		if ( ! $test || $test['signature'] !== arrobo_co_mail_signature() ) {
			return arrobo_co_check_result( 'pending', $test ? 'La configuración cambió desde la última prueba.' : 'Todavía no se ha enviado un correo de prueba.', $fix, 'medium' );
		}
		if ( ! $test['ok'] ) {
			return arrobo_co_check_result( 'pending', 'La última prueba falló: ' . $test['error'], $fix );
		}
		return arrobo_co_check_result( 'ok', sprintf( 'Prueba aceptada el %s.', wp_date( 'j/m/Y H:i', $test['time'] ) ) );
	}

	function arrobo_co_check_update() {
		if ( ! ARROBO_CO_SELF_UPDATE ) {
			return arrobo_co_check_result( 'pending', 'Las actualizaciones automáticas están desactivadas.', 'Quita ARROBO_CO_SELF_UPDATE de arrobo-config.php, o descártalo si lo actualizas a mano.', 'medium' );
		}
		$status = get_option( 'arrobo_co_update_status', array() );
		if ( empty( $status['time'] ) ) {
			return arrobo_co_check_result( 'unknown', 'Todavía no se ha hecho la primera revisión.', 'Pulsa "Buscar actualización" en la pestaña Estado y opciones.' );
		}
		if ( 'error' === $status['result'] ) {
			// A short outage of the update server is not the site's problem.
			$severe = ! empty( $status['reverted'] ) || $status['since'] < time() - 3 * DAY_IN_SECONDS;
			return arrobo_co_check_result( 'pending', $status['message'], 'Pulsa "Buscar actualización" en la pestaña Estado y opciones cuando esté corregido.', $severe ? '' : 'medium' );
		}
		if ( $status['time'] < time() - 3 * arrobo_co_update_interval() ) {
			return arrobo_co_check_result( 'pending', sprintf( 'La última revisión fue el %s.', wp_date( 'j/m/Y', $status['time'] ) ), 'Las tareas programadas de WordPress no se están ejecutando: revisa WP-Cron en el hosting.' );
		}
		return arrobo_co_check_result( 'ok', $status['message'] );
	}

	function arrobo_co_check_revisions() {
		if ( is_numeric( WP_POST_REVISIONS ) && WP_POST_REVISIONS >= 0 ) {
			return arrobo_co_check_result( 'ok', sprintf( 'Límite: %d.', WP_POST_REVISIONS ) );
		}
		if ( false === WP_POST_REVISIONS ) {
			return arrobo_co_check_result( 'ok', 'Las revisiones están desactivadas.' );
		}
		return arrobo_co_check_result( 'pending', 'WordPress guarda todas las revisiones.', arrobo_co_check_fix( ARROBO_CO_WP_PERFORMANCE, 'ARROBO_CO_WP_PERFORMANCE', 'límite de revisiones' ) );
	}

	function arrobo_co_check_heartbeat() {
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
		$settings = apply_filters( 'heartbeat_settings', array() );
		$interval = isset( $settings['interval'] ) ? (int) $settings['interval'] : 0;
		if ( $interval >= 60 || ! wp_script_is( 'heartbeat', 'registered' ) ) {
			return arrobo_co_check_result( 'ok' );
		}
		return arrobo_co_check_result( 'pending', 'Usa la frecuencia normal de WordPress.', arrobo_co_check_fix( ARROBO_CO_WP_PERFORMANCE, 'ARROBO_CO_WP_PERFORMANCE', 'Heartbeat' ) );
	}

	// ------------------------
	// Checks from outside
	// ------------------------

	/**
	 * @param array $home Home page response.
	 */
	function arrobo_co_check_version( $home ) {
		$version = preg_quote( get_bloginfo( 'version' ), '/' );
		$found   = array();
		$html    = wp_remote_retrieve_body( $home );

		if ( preg_match( '/<meta[^>]+content=["\']WordPress \d/i', $html ) ) {
			$found[] = 'el código de la portada';
		}
		if ( preg_match( '/[?&;]ver=' . $version . '(?![\w.\-])/', $html ) ) {
			$found[] = 'las direcciones de scripts y estilos';
		}
		$feed = arrobo_co_probe( get_feed_link() );
		if ( ! is_wp_error( $feed ) && preg_match( '/<generator>[^<]*wordpress\.org[^<]*v=\d/i', wp_remote_retrieve_body( $feed ) ) ) {
			$found[] = 'el RSS';
		}
		if ( ! $found ) {
			return arrobo_co_check_result( 'ok' );
		}
		return arrobo_co_check_result( 'pending', 'Se ve en ' . implode( ', ', $found ) . '.', arrobo_co_check_fix( ARROBO_CO_SECURITY && ARROBO_CO_SEC_HIDE_VERSION, 'ARROBO_CO_SEC_HIDE_VERSION', 'ocultar la versión de WordPress' ) );
	}

	/**
	 * @param array $home Home page response.
	 */
	function arrobo_co_check_hsts( $home ) {
		if ( ! arrobo_co_uses_https() ) {
			return arrobo_co_check_result( 'pending', 'El sitio no usa HTTPS.', 'Instala un certificado y cambia las direcciones del sitio a https://.', 'high' );
		}
		$header = wp_remote_retrieve_header( $home, 'strict-transport-security' );
		$header = is_array( $header ) ? implode( ',', $header ) : (string) $header;
		if ( preg_match( '/max-age\s*=\s*"?([1-9]\d*)/i', $header ) ) {
			return arrobo_co_check_result( 'ok', $header );
		}
		return arrobo_co_check_result( 'pending', 'El sitio no envía la cabecera.', arrobo_co_check_fix( ARROBO_CO_SECURITY && (int) ARROBO_CO_HSTS_MAX_AGE > 0, ARROBO_CO_SECURITY ? 'ARROBO_CO_HSTS_MAX_AGE' : 'ARROBO_CO_SECURITY' ) );
	}

	/**
	 * @param array $home Home page response.
	 */
	function arrobo_co_check_emojis( $home ) {
		if ( ! preg_match( '/wp-emoji-(release|loader)|_wpemojiSettings/', wp_remote_retrieve_body( $home ) ) ) {
			return arrobo_co_check_result( 'ok' );
		}
		return arrobo_co_check_result( 'pending', 'Se carga en la portada.', arrobo_co_check_fix( ARROBO_CO_WP_CLEANUP, 'ARROBO_CO_WP_CLEANUP', 'desactivar emojis' ) );
	}

	/**
	 * @param array $home Home page response.
	 */
	function arrobo_co_check_head_links( $home ) {
		$found = array();
		$names = array(
			'EditURI'     => 'RSD',
			'wlwmanifest' => 'Windows Live Writer',
			'shortlink'   => 'enlace corto',
		);
		foreach ( $names as $rel => $name ) {
			if ( preg_match( '/<link[^>]+rel=["\']' . $rel . '["\']/i', wp_remote_retrieve_body( $home ) ) ) {
				$found[] = $name;
			}
		}
		if ( ! $found ) {
			return arrobo_co_check_result( 'ok' );
		}
		return arrobo_co_check_result( 'pending', 'Quedan: ' . implode( ', ', $found ) . '.', arrobo_co_check_fix( ARROBO_CO_WP_CLEANUP, 'ARROBO_CO_WP_CLEANUP', 'quitar RSD, wlwmanifest y shortlink' ) );
	}

	function arrobo_co_check_xmlrpc() {
		$response = arrobo_co_probe(
			site_url( 'xmlrpc.php' ),
			array(
				'method' => 'POST',
				'body'   => '<?xml version="1.0"?><methodCall><methodName>system.listMethods</methodName><params></params></methodCall>',
			)
		);
		if ( is_wp_error( $response ) ) {
			return arrobo_co_check_result( 'unknown', $response->get_error_message() );
		}
		if ( false === strpos( wp_remote_retrieve_body( $response ), 'pingback.ping' ) ) {
			return arrobo_co_check_result( 'ok' );
		}
		return arrobo_co_check_result( 'pending', 'El sitio acepta pingbacks.', arrobo_co_check_fix( ARROBO_CO_SECURITY && ARROBO_CO_SEC_XMLRPC, 'ARROBO_CO_SEC_XMLRPC' ) );
	}

	/**
	 * Blocking the REST API for visitors is fine unless an active plugin gets
	 * anonymous calls through it. Each one is tested: blockers keep exceptions.
	 */
	function arrobo_co_check_rest() {
		$plugins = array(
			'suretriggers/'   => array( 'Ottokit', 'sure-triggers/v1' ),
			'complianz-gdpr'  => array( 'Complianz', 'complianz/v1' ),
			'jet-engine/'     => array( 'JetEngine', 'jet-engine/v2' ),
			'woocommerce/'    => array( 'WooCommerce', 'wc/store/v1' ),
			'contact-form-7/' => array( 'Contact Form 7', 'contact-form-7/v1' ),
		);
		$active  = implode( "\n", (array) get_option( 'active_plugins', array() ) );
		$blocked = array();
		foreach ( $plugins as $file => $plugin ) {
			if ( ! preg_match( '/^' . preg_quote( $file, '/' ) . '/m', $active ) ) {
				continue;
			}
			$response = arrobo_co_probe( rest_url( $plugin[1] ) );
			if ( is_wp_error( $response ) ) {
				return arrobo_co_check_result( 'unknown', $response->get_error_message() );
			}
			if ( in_array( wp_remote_retrieve_response_code( $response ), array( 401, 403 ), true ) ) {
				$blocked[] = $plugin[0];
			}
		}
		if ( ! $blocked ) {
			return arrobo_co_check_result( 'ok' );
		}
		return arrobo_co_check_result(
			'pending',
			sprintf( 'Está bloqueada para: %s.', implode( ', ', $blocked ) ),
			arrobo_co_perfmatters_active()
				? 'En Perfmatters, deja "Disable REST API" en su valor por defecto. Arrobo Core ya oculta los usuarios.'
				: 'La bloquea un plugin de seguridad o el hosting: permite el acceso de visitantes a esas rutas.'
		);
	}

	/**
	 * Request a harmless PHP file from uploads and see whether it runs.
	 */
	function arrobo_co_check_uploads() {
		$uploads = wp_upload_dir( null, false );
		$name    = 'arrobo-co-check-' . strtolower( wp_generate_password( 16, false ) ) . '.php';
		$path    = trailingslashit( $uploads['basedir'] ) . $name;

		// phpcs:disable WordPress.WP.AlternativeFunctions, WordPress.PHP.NoSilencedErrors
		// Leftovers from a check interrupted halfway.
		foreach ( (array) glob( trailingslashit( $uploads['basedir'] ) . 'arrobo-co-check-*.php' ) as $old ) {
			@unlink( $old );
		}
		if ( ! empty( $uploads['error'] ) || ! wp_mkdir_p( $uploads['basedir'] ) || ! @file_put_contents( $path, "<?php echo 'arrobo', 6 * 7;\n" ) ) {
			return arrobo_co_check_result( 'unknown', 'No se pudo crear el archivo de prueba en uploads.' );
		}
		$response = arrobo_co_probe( trailingslashit( $uploads['baseurl'] ) . $name );
		@unlink( $path );
		// phpcs:enable

		if ( is_wp_error( $response ) ) {
			return arrobo_co_check_result( 'unknown', $response->get_error_message() );
		}
		if ( false === strpos( wp_remote_retrieve_body( $response ), 'arrobo42' ) ) {
			return arrobo_co_check_result( 'ok' );
		}
		$own = ARROBO_CO_SECURITY && ARROBO_CO_SEC_UPLOADS;
		return arrobo_co_check_result(
			'pending',
			'El servidor ejecutó un archivo PHP de prueba en uploads.',
			$own ? 'El servidor ignora el .htaccess: pide a tu hosting que bloquee PHP en wp-content/uploads.' : 'Está desactivado con ARROBO_CO_SEC_UPLOADS en arrobo-config.php.'
		);
	}

	/**
	 * Look for a login name in the places where WordPress publishes authors.
	 */
	function arrobo_co_check_users() {
		$exposed = null;
		foreach ( get_users( array( 'capability' => 'edit_posts', 'number' => 200 ) ) as $user ) {
			if ( arrobo_co_reveals_login( $user ) ) {
				$exposed = $user;
				// Prefer someone with posts: more places to look at.
				if ( count_user_posts( $user->ID ) ) {
					break;
				}
			}
		}
		if ( ! $exposed ) {
			return arrobo_co_check_result( 'ok', 'Los nombres públicos no coinciden con los de ingreso.' );
		}

		$slug_leaks = sanitize_title( $exposed->user_login ) === $exposed->user_nicename;
		$found      = array();
		$answered   = false;
		$targets    = array(
			'la API de usuarios'   => rest_url( 'wp/v2/users' ),
			'?author='             => add_query_arg( 'author', $exposed->ID, home_url( '/' ) ),
			'el mapa de usuarios'  => home_url( '/wp-sitemap-users-1.xml' ),
			'la página de autor'   => get_author_posts_url( $exposed->ID ),
			'el RSS'               => get_feed_link(),
		);
		foreach ( $targets as $name => $url ) {
			$response = arrobo_co_probe( $url );
			if ( is_wp_error( $response ) ) {
				continue;
			}
			$answered = true;
			$code     = wp_remote_retrieve_response_code( $response );
			$body     = wp_remote_retrieve_body( $response );
			$location = (string) wp_remote_retrieve_header( $response, 'location' );

			if ( 'el RSS' === $name ) {
				$leaks = false !== stripos( $body, '<dc:creator><![CDATA[' . $exposed->user_login . ']]>' );
			} elseif ( 'la página de autor' === $name ) {
				$leaks = $slug_leaks && 200 === $code;
			} else {
				$leaks = $slug_leaks && (
					preg_match( '#/author/' . preg_quote( $exposed->user_nicename, '#' ) . '/#', $location . str_replace( '\/', '/', 400 > $code ? $body : '' ) )
					|| false !== strpos( 400 > $code ? $body : '', '"slug":"' . $exposed->user_nicename . '"' )
				);
			}
			if ( $leaks ) {
				$found[] = $name;
			}
		}
		if ( ! $answered ) {
			return arrobo_co_check_result( 'unknown', 'El sitio no respondió a la comprobación.' );
		}
		if ( ! $found ) {
			return arrobo_co_check_result( 'ok' );
		}
		$detail = sprintf( 'El usuario con ID %d se ve en: %s.', $exposed->ID, implode( ', ', $found ) );
		if ( array( 'la página de autor' ) === $found ) {
			return arrobo_co_check_result(
				'pending',
				$detail,
				sprintf( 'Si no usas páginas de autor, desactívalas en tu plugin de SEO o define ARROBO_CO_SEC_AUTHOR_ARCHIVES como true. Si las usas, cambia la dirección del autor: wp user update %d --user_nicename=otro-nombre.', $exposed->ID ),
				'medium'
			);
		}
		return arrobo_co_check_result( 'pending', $detail, arrobo_co_check_fix( ARROBO_CO_SECURITY && ARROBO_CO_SEC_HIDE_USERS, 'ARROBO_CO_SEC_HIDE_USERS' ) );
	}

	// ------------------------
	// Run and store
	// ------------------------

	/**
	 * Run the non-live checks and store the results.
	 */
	function arrobo_co_checklist_run() {
		$home  = arrobo_co_probe( home_url( '/' ) );
		$error = '';
		if ( is_wp_error( $home ) ) {
			$error = 'El sitio no pudo visitarse a sí mismo: ' . $home->get_error_message();
		} elseif ( 200 !== wp_remote_retrieve_response_code( $home ) ) {
			$error = sprintf( 'La portada respondió %d a la comprobación.', wp_remote_retrieve_response_code( $home ) );
		}

		$stored  = get_option( 'arrobo_co_checklist', array() );
		$results = array();
		foreach ( arrobo_co_checks() as $id => $check ) {
			if ( ! empty( $check['live'] ) ) {
				continue;
			}
			$result = $error && 'heartbeat' !== $id
				? arrobo_co_check_result( 'unknown', $error, 'Pide a tu hosting que permita al sitio conectarse consigo mismo.' )
				: call_user_func( 'arrobo_co_check_' . $id, $home );

			// 'solved' survives until the item is solved again, to flag relapses.
			$before           = isset( $stored['results'][ $id ] ) ? $stored['results'][ $id ] : array();
			$result['solved'] = 'ok' === $result['status'] || ! empty( $before['solved'] );
			$results[ $id ]   = $result;
		}
		update_option(
			'arrobo_co_checklist',
			array(
				'time'    => time(),
				'results' => $results,
			),
			false
		);
	}

	add_action( 'arrobo_co_daily', 'arrobo_co_checklist_run' );

	/**
	 * Current state of every item, sorted by severity.
	 *
	 * @param bool $live_only Skip stored results.
	 * @return array Items with their result and dismissal merged in.
	 */
	function arrobo_co_checklist_state( $live_only = false ) {
		$stored    = $live_only ? array() : get_option( 'arrobo_co_checklist', array() );
		$dismissed = get_option( 'arrobo_co_checklist_dismissed', array() );
		$order     = array_flip( array( 'critical', 'high', 'medium', 'low' ) );
		$items     = array();

		foreach ( arrobo_co_checks() as $id => $check ) {
			if ( ! empty( $check['live'] ) ) {
				$result = call_user_func( 'arrobo_co_check_' . $id );
			} elseif ( $live_only ) {
				continue;
			} elseif ( isset( $stored['results'][ $id ] ) ) {
				$result = $stored['results'][ $id ];
			} else {
				$result = arrobo_co_check_result( 'unknown', 'Todavía no se ha revisado.', 'Pulsa "Revisar ahora".' );
			}
			if ( empty( $result['severity'] ) ) {
				unset( $result['severity'] );
			}
			$items[ $id ] = array_merge( $check, $result );

			if ( 'ok' !== $result['status'] && isset( $dismissed[ $id ] ) ) {
				$items[ $id ]['status']    = 'dismissed';
				$items[ $id ]['dismissal'] = $dismissed[ $id ];
			}
		}
		uasort(
			$items,
			function ( $a, $b ) use ( $order ) {
				return $order[ $a['severity'] ] - $order[ $b['severity'] ];
			}
		);
		return $items;
	}

	/**
	 * Dashboard notice for critical items only.
	 */
	function arrobo_co_checklist_notice() {
		$screen = get_current_screen();
		if ( ! current_user_can( 'manage_options' ) || ( $screen && 'tools_page_arrobo-core' === $screen->id ) ) {
			return;
		}
		$titles = array();
		foreach ( arrobo_co_checklist_state() as $item ) {
			if ( 'pending' === $item['status'] && 'critical' === $item['severity'] ) {
				$titles[] = $item['detail'] ? $item['detail'] : $item['title'];
			}
		}
		if ( ! $titles ) {
			return;
		}
		printf(
			'<div class="notice notice-error"><p><strong>Arrobo Core:</strong> %s <a href="%s">Ver el checklist</a></p></div>',
			esc_html( implode( ' ', $titles ) ),
			esc_url( arrobo_co_page_url() )
		);
	}

	add_action( 'admin_notices', 'arrobo_co_checklist_notice' );
}

// ========================
// ADMIN PAGE: Tools → Arrobo Core
// ========================

/**
 * Daily event shared by the checklist and the mail log cleanup.
 */
function arrobo_co_schedule_daily() {
	arrobo_co_ensure_event( 'arrobo_co_daily', 'daily', DAY_IN_SECONDS );
}

add_action( 'init', 'arrobo_co_schedule_daily' );

/**
 * @param string $tab Tab to open.
 * @return string
 */
function arrobo_co_page_url( $tab = '' ) {
	$args = array( 'page' => 'arrobo-core' );
	if ( $tab ) {
		$args['tab'] = $tab;
	}
	return add_query_arg( $args, admin_url( 'tools.php' ) );
}

function arrobo_co_admin_menu() {
	$hook = add_management_page( 'Arrobo Core', 'Arrobo Core', 'manage_options', 'arrobo-core', 'arrobo_co_render_page' );
	add_action( 'admin_print_styles-' . $hook, 'arrobo_co_page_styles' );
}

add_action( 'admin_menu', 'arrobo_co_admin_menu' );

/**
 * Handle every form of the page, then redirect so reloading never repeats it.
 */
function arrobo_co_handle_action() {
	$do = isset( $_POST['do'] ) ? sanitize_key( $_POST['do'] ) : '';
	check_admin_referer( 'arrobo_co_' . $do );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'No tienes permiso para hacer esto.', '', array( 'response' => 403 ) );
	}

	$tab  = '';
	$type = 'success';
	$text = '';
	$item = isset( $_POST['item'] ) ? sanitize_key( $_POST['item'] ) : '';

	switch ( $do ) {
		case 'recheck':
			if ( ARROBO_CO_CHECKLIST ) {
				arrobo_co_checklist_run();
				$text = 'Revisión terminada.';
			}
			break;

		case 'dismiss':
			$reason = isset( $_POST['reason'] ) ? sanitize_text_field( wp_unslash( $_POST['reason'] ) ) : '';
			if ( ! ARROBO_CO_CHECKLIST || ! array_key_exists( $item, arrobo_co_checks() ) || '' === $reason ) {
				$type = 'error';
				$text = 'Escribe el motivo para descartar el punto.';
				break;
			}
			$dismissed          = (array) get_option( 'arrobo_co_checklist_dismissed', array() );
			$dismissed[ $item ] = array(
				'reason' => mb_substr( $reason, 0, 200 ),
				'user'   => get_current_user_id(),
				'time'   => time(),
			);
			update_option( 'arrobo_co_checklist_dismissed', $dismissed );
			$text = 'Punto descartado.';
			break;

		case 'restore':
			$dismissed = (array) get_option( 'arrobo_co_checklist_dismissed', array() );
			unset( $dismissed[ $item ] );
			update_option( 'arrobo_co_checklist_dismissed', $dismissed );
			$text = 'El punto vuelve a la lista.';
			break;

		case 'test_mail':
			$tab = 'mail';
			$to  = isset( $_POST['to'] ) ? sanitize_email( wp_unslash( $_POST['to'] ) ) : '';
			if ( ! is_email( $to ) ) {
				$type = 'error';
				$text = 'Escribe una dirección de correo válida.';
				break;
			}
			$test = arrobo_co_send_test_mail( $to );
			$type = $test['ok'] ? 'success' : 'error';
			$text = $test['ok']
				? sprintf( 'El servidor de correo aceptó el mensaje de %1$s para %2$s. Confirma que llegó a la bandeja de entrada.', $test['from'], $to )
				: sprintf( 'No se pudo enviar: %s', $test['error'] );
			break;

		case 'clear_log':
			$tab = 'mail';
			delete_option( 'arrobo_co_mail_log' );
			$text = 'Registro vacío.';
			break;

		case 'update':
			$tab = 'status';
			if ( ARROBO_CO_SELF_UPDATE ) {
				arrobo_co_run_update_check( true );
				$status = get_option( 'arrobo_co_update_status', array() );
				$type   = isset( $status['result'] ) && 'error' !== $status['result'] ? 'success' : 'error';
				$text   = isset( $status['message'] ) ? $status['message'] : 'Ya hay una revisión en curso. Inténtalo en unos minutos.';
			}
			break;
	}

	set_transient( 'arrobo_co_flash_' . get_current_user_id(), array( $type, $text ), MINUTE_IN_SECONDS );
	wp_safe_redirect( arrobo_co_page_url( $tab ) );
	exit;
}

add_action( 'admin_post_arrobo_co', 'arrobo_co_handle_action' );

/**
 * Open a form that posts to arrobo_co_handle_action().
 *
 * @param string $do    Action name.
 * @param string $class CSS class.
 */
function arrobo_co_form_open( $do, $class = '' ) {
	printf( '<form method="post" action="%s" class="%s">', esc_url( admin_url( 'admin-post.php' ) ), esc_attr( $class ) );
	printf( '<input type="hidden" name="action" value="arrobo_co"><input type="hidden" name="do" value="%s">', esc_attr( $do ) );
	wp_nonce_field( 'arrobo_co_' . $do, '_wpnonce', true );
}

function arrobo_co_page_styles() {
	?>
	<style>
		.arrobo-co { max-width: 960px; }
		.arrobo-co .nav-tab-wrapper { margin-bottom: 20px; }
		.arrobo-co-bar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin: 0 0 16px; }
		.arrobo-co-bar p { margin: 0; }
		.arrobo-co-item { background: #fff; border: 1px solid #c3c4c7; border-left-width: 4px; padding: 14px 18px; margin: 0 0 10px; }
		.arrobo-co-item h3 { margin: 0 0 4px; font-size: 14px; }
		.arrobo-co-item p { margin: 4px 0; }
		.arrobo-co-item.is-critical { border-left-color: #b32d2e; }
		.arrobo-co-item.is-high { border-left-color: #bd5d00; }
		.arrobo-co-item.is-medium { border-left-color: #996800; }
		.arrobo-co-item.is-low, .arrobo-co-item.is-unknown { border-left-color: #787c82; }
		.arrobo-co-meta { color: #50575e; font-size: 12px; }
		.arrobo-co details { margin: 10px 0; }
		.arrobo-co summary { cursor: pointer; }
		.arrobo-co > details > summary { font-size: 14px; font-weight: 600; padding: 6px 0; }
		.arrobo-co-inline { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-top: 8px; }
		.arrobo-co-inline input[type="text"], .arrobo-co-inline input[type="email"] { flex: 1 1 240px; max-width: 420px; }
		.arrobo-co-empty { background: #fff; border: 1px solid #c3c4c7; border-left: 4px solid #007017; padding: 14px 18px; }
		.arrobo-co-scroll { overflow-x: auto; }
		.arrobo-co-scroll table:not(.arrobo-co-options) { min-width: 760px; }
		.arrobo-co-options td:first-child { width: 65%; }
		.arrobo-co td { overflow-wrap: anywhere; }
	</style>
	<?php
}

function arrobo_co_render_page() {
	$tabs = array(
		''       => 'Checklist',
		'mail'   => 'Correo',
		'status' => 'Estado y opciones',
	);
	if ( ! ARROBO_CO_CHECKLIST ) {
		unset( $tabs[''] );
	}
	// phpcs:ignore WordPress.Security.NonceVerification
	$tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : '';
	$tab = isset( $tabs[ $tab ] ) ? $tab : (string) key( $tabs );

	echo '<div class="wrap arrobo-co"><h1>Arrobo Core</h1>';

	$flash = get_transient( 'arrobo_co_flash_' . get_current_user_id() );
	if ( is_array( $flash ) && ! empty( $flash[1] ) ) {
		delete_transient( 'arrobo_co_flash_' . get_current_user_id() );
		printf( '<div class="notice notice-%s"><p>%s</p></div>', esc_attr( $flash[0] ), esc_html( $flash[1] ) );
	}

	echo '<nav class="nav-tab-wrapper" aria-label="Secciones">';
	foreach ( $tabs as $id => $label ) {
		printf(
			'<a href="%s" class="nav-tab%s"%s>%s</a>',
			esc_url( arrobo_co_page_url( $id ) ),
			$id === $tab ? ' nav-tab-active' : '',
			$id === $tab ? ' aria-current="page"' : '',
			esc_html( $label )
		);
	}
	echo '</nav>';

	if ( 'mail' === $tab ) {
		arrobo_co_render_mail();
	} elseif ( 'status' === $tab ) {
		arrobo_co_render_status();
	} else {
		arrobo_co_render_checklist();
	}
	echo '</div>';
}

function arrobo_co_render_checklist() {
	$labels = array(
		'critical' => 'Crítico',
		'high'     => 'Importante',
		'medium'   => 'Medio',
		'low'      => 'Recomendado',
	);
	$groups = array(
		'pending'   => array(),
		'unknown'   => array(),
		'dismissed' => array(),
		'ok'        => array(),
	);
	foreach ( arrobo_co_checklist_state() as $id => $item ) {
		$groups[ $item['status'] ][ $id ] = $item;
	}
	$stored = get_option( 'arrobo_co_checklist', array() );

	echo '<div class="arrobo-co-bar"><p>';
	printf(
		'%s Se revisa sola una vez al día. %s',
		empty( $stored['time'] ) ? 'Todavía no se ha revisado el sitio.' : esc_html( sprintf( 'Última revisión: %s.', wp_date( 'j/m/Y H:i', $stored['time'] ) ) ),
		'Después de corregir algo, limpia la caché y revisa de nuevo.'
	);
	echo '</p>';
	arrobo_co_form_open( 'recheck' );
	echo '<button class="button button-primary">Revisar ahora</button></form></div>';

	printf( '<h2>Pendientes (%d)</h2>', count( $groups['pending'] ) );
	if ( ! $groups['pending'] ) {
		printf( '<p class="arrobo-co-empty">%s</p>', $groups['unknown'] ? 'Nada pendiente entre lo que se pudo comprobar.' : 'Todo resuelto.' );
	}
	foreach ( $groups['pending'] as $id => $item ) {
		$relapse = ! empty( $item['solved'] ) ? ' · Estaba resuelto y volvió a aparecer' : '';
		arrobo_co_render_item( $id, $item, 'is-' . $item['severity'], $labels[ $item['severity'] ] . ' · ' . $item['group'] . $relapse );
	}

	if ( $groups['unknown'] ) {
		printf( '<h2>Sin comprobar (%d)</h2>', count( $groups['unknown'] ) );
		foreach ( $groups['unknown'] as $id => $item ) {
			arrobo_co_render_item( $id, $item, 'is-unknown', $item['group'] );
		}
	}

	if ( $groups['dismissed'] ) {
		printf( '<details><summary>No aplica (%d)</summary>', count( $groups['dismissed'] ) );
		foreach ( $groups['dismissed'] as $id => $item ) {
			$user = get_userdata( $item['dismissal']['user'] );
			echo '<div class="arrobo-co-item">';
			printf( '<h3>%s</h3><p>%s</p>', esc_html( $item['title'] ), esc_html( $item['dismissal']['reason'] ) );
			printf( '<p class="arrobo-co-meta">Descartado por %s el %s.</p>', esc_html( $user ? $user->display_name : 'un usuario eliminado' ), esc_html( wp_date( 'j/m/Y', $item['dismissal']['time'] ) ) );
			arrobo_co_form_open( 'restore' );
			printf( '<input type="hidden" name="item" value="%s"><button class="button">Volver a la lista</button></form></div>', esc_attr( $id ) );
		}
		echo '</details>';
	}

	printf( '<details><summary>Resueltos (%d)</summary><ul class="ul-disc">', count( $groups['ok'] ) );
	foreach ( $groups['ok'] as $item ) {
		printf( '<li>%s <span class="arrobo-co-meta">%s</span></li>', esc_html( $item['title'] ), esc_html( $item['detail'] ) );
	}
	echo '</ul></details>';
}

/**
 * @param string $id    Check ID.
 * @param array  $item  Check with its result.
 * @param string $class CSS class.
 * @param string $meta  Line under the title.
 */
function arrobo_co_render_item( $id, $item, $class, $meta ) {
	printf( '<div class="arrobo-co-item %s"><h3>%s</h3>', esc_attr( $class ), esc_html( $item['title'] ) );
	printf( '<p class="arrobo-co-meta">%s</p>', esc_html( $meta ) );
	printf( '<p>%s %s</p>', esc_html( $item['detail'] ), esc_html( $item['why'] ) );
	if ( $item['fix'] ) {
		printf( '<p><strong>Cómo resolverlo:</strong> %s</p>', esc_html( $item['fix'] ) );
	}
	echo '<details><summary>No aplica en este sitio</summary>';
	arrobo_co_form_open( 'dismiss', 'arrobo-co-inline' );
	printf( '<input type="hidden" name="item" value="%s">', esc_attr( $id ) );
	printf( '<label for="arrobo-co-reason-%1$s">Motivo</label><input type="text" id="arrobo-co-reason-%1$s" name="reason" maxlength="200" required>', esc_attr( $id ) );
	echo '<button class="button">Descartar</button></form></details></div>';
}

function arrobo_co_render_mail() {
	if ( arrobo_co_resend_ready() ) {
		$transport = 'Resend';
	} elseif ( arrobo_co_smtp_plugin_active() ) {
		$transport = 'Un plugin SMTP instalado en el sitio';
	} else {
		$transport = 'El servidor del hosting, sin un servicio de correo';
	}
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
	$from = apply_filters( 'wp_mail_from', 'wordpress@' . preg_replace( '/^www\./', '', (string) wp_parse_url( network_home_url(), PHP_URL_HOST ) ) );

	echo '<h2>Correo de prueba</h2>';
	printf( '<p>Remitente: <strong>%s</strong><br>Envía: <strong>%s</strong></p>', esc_html( $from ), esc_html( $transport ) );
	arrobo_co_form_open( 'test_mail', 'arrobo-co-inline' );
	printf( '<label for="arrobo-co-to">Enviar a</label><input type="email" id="arrobo-co-to" name="to" value="%s" required>', esc_attr( wp_get_current_user()->user_email ) );
	echo '<button class="button button-primary">Enviar prueba</button></form>';

	echo '<h2>Registro</h2>';
	if ( ! ARROBO_CO_MAIL_LOG ) {
		echo '<p>El registro está desactivado con ARROBO_CO_MAIL_LOG en arrobo-config.php.</p>';
		return;
	}
	$log = array_reverse( arrobo_co_mail_log_get() );
	echo '<div class="arrobo-co-bar"><p>';
	printf( 'Guarda hasta %d envíos durante %d días. No guarda el contenido de los mensajes.', (int) arrobo_co_mail_log_max(), (int) max( 1, (int) ARROBO_CO_MAIL_LOG_DAYS ) );
	echo ' "Aceptado" significa que el servidor de correo lo recibió, no que llegó a la bandeja.</p>';
	if ( $log ) {
		arrobo_co_form_open( 'clear_log' );
		echo '<button class="button" onclick="return confirm(\'¿Vaciar todo el registro?\')">Vaciar registro</button></form>';
	}
	echo '</div>';
	if ( ! $log ) {
		echo '<p>Todavía no hay envíos.</p>';
		return;
	}

	$status = array(
		'sent'    => array( 'Aceptado', '#007017' ),
		'failed'  => array( 'Falló', '#b32d2e' ),
		'pending' => array( 'Sin confirmar', '#996800' ),
	);
	echo '<div class="arrobo-co-scroll"><table class="widefat striped"><thead><tr>';
	echo '<th scope="col">Fecha</th><th scope="col">Estado</th><th scope="col">De</th><th scope="col">Para</th><th scope="col">Responder a</th><th scope="col">Asunto</th></tr></thead><tbody>';
	foreach ( $log as $entry ) {
		$entry = array_merge( array_fill_keys( array( 'from', 'to', 'reply_to', 'subject', 'error' ), '' ), $entry );
		$state = isset( $entry['status'], $status[ $entry['status'] ] ) ? $status[ $entry['status'] ] : $status['pending'];
		printf(
			'<tr><td>%s</td><td><strong style="color:%s">%s</strong></td><td>%s</td><td>%s</td><td>%s</td><td>%s%s</td></tr>',
			esc_html( wp_date( 'j/m/Y H:i', (int) $entry['time'] ) ),
			esc_attr( $state[1] ),
			esc_html( $state[0] ),
			esc_html( $entry['from'] ),
			esc_html( $entry['to'] ),
			esc_html( $entry['reply_to'] ),
			esc_html( $entry['subject'] ),
			$entry['error'] ? '<br><span style="color:#b32d2e">' . esc_html( $entry['error'] ) . '</span>' : ''
		);
	}
	echo '</tbody></table></div>';
}

function arrobo_co_render_status() {
	$status = get_option( 'arrobo_co_update_status', array() );

	echo '<h2>Versión</h2><div class="arrobo-co-bar"><p>';
	printf( 'Instalada: <strong>%s</strong><br>', esc_html( ARROBO_CO_VERSION ) );
	if ( ! ARROBO_CO_SELF_UPDATE ) {
		echo 'Las actualizaciones automáticas están desactivadas.</p></div>';
	} else {
		echo empty( $status['time'] )
			? 'Todavía no se han buscado actualizaciones.'
			: esc_html( sprintf( 'Última búsqueda: %1$s. %2$s', wp_date( 'j/m/Y H:i', $status['time'] ), $status['message'] ) );
		echo '</p>';
		arrobo_co_form_open( 'update' );
		echo '<button class="button">Buscar actualización</button></form></div>';
	}

	echo '<h2>Opciones</h2>';
	echo '<p>Todas funcionan sin tocar nada. Para cambiar una solo en este sitio, agrégala a <code>arrobo-config.php</code> con esta forma: <code>define( \'NOMBRE\', valor );</code></p>';

	// What Perfmatters takes over when active.
	$delegated = array(
		'WP_CLEANUP'        => 'Lo gestiona Perfmatters',
		'DISABLE_COMMENTS'  => 'Lo gestiona Perfmatters',
		'WP_PERFORMANCE'    => 'Lo gestiona Perfmatters',
		'SEC_HIDE_VERSION'  => 'Lo gestiona Perfmatters',
		'DISABLE_GUTENBERG' => 'Perfmatters gestiona los estilos de bloques',
	);
	$set       = arrobo_co_site_options();
	foreach ( arrobo_co_options() as $group => $options ) {
		printf( '<h3>%s</h3><div class="arrobo-co-scroll"><table class="widefat striped arrobo-co-options"><thead><tr><th scope="col">Opción</th><th scope="col">Valor</th></tr></thead><tbody>', esc_html( $group ) );
		foreach ( $options as $suffix => $option ) {
			$name  = 'ARROBO_CO_' . $suffix;
			$notes = array();
			if ( in_array( $name, $set, true ) ) {
				$notes[] = 'Fijado en este sitio';
			}
			if ( isset( $delegated[ $suffix ] ) && constant( $name ) && arrobo_co_perfmatters_active() ) {
				$notes[] = $delegated[ $suffix ];
			}
			printf(
				'<tr><td>%s<br><code>%s</code></td><td><strong>%s</strong>%s</td></tr>',
				esc_html( $option[1] ),
				esc_html( $name ),
				esc_html( arrobo_co_option_label( $suffix ) ),
				$notes ? '<br><span class="arrobo-co-meta">' . esc_html( implode( ' · ', $notes ) ) . '</span>' : ''
			);
		}
		echo '</tbody></table></div>';
	}
}

/**
 * Readable current value of an option. Never prints the API key.
 *
 * @param string $suffix Constant suffix.
 * @return string
 */
function arrobo_co_option_label( $suffix ) {
	$value = defined( 'ARROBO_CO_' . $suffix ) ? constant( 'ARROBO_CO_' . $suffix ) : null;
	if ( null === $value || '' === $value ) {
		return 'Sin definir';
	}
	if ( 'RESEND_API_KEY' === $suffix ) {
		return 'Definida';
	}
	if ( is_bool( $value ) ) {
		return $value ? 'Activo' : 'Desactivado';
	}
	return is_scalar( $value ) ? (string) $value : 'No válido';
}
