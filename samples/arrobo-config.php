<?php
/**
 * Arrobo & Co — Site Configuration
 *
 * Client:  CLIENT_NAME
 * Created: YYYY-MM-DD
 *
 * Instrucciones:
 * 1. Copia este archivo a /wp-content/mu-plugins/arrobo-config.php, con ese
 *    nombre exacto. No subas la carpeta samples ni otra copia: WordPress carga
 *    todos los .php de mu-plugins y las constantes chocarían.
 * 2. Quita las // solo en lo que cambie en este sitio.
 * 3. Las actualizaciones automáticas nunca tocan este archivo, y no hace falta
 *    ponerlo al día: las opciones nuevas llegan con un valor por defecto seguro.
 *    La lista vigente está en Herramientas → Arrobo Core → Estado y opciones.
 *
 * Emergencia: si Arrobo Core impide entrar al sitio, agrega a wp-config.php
 *     define( 'ARROBO_CO_DISABLED', true );
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ========================
// MODULE SWITCHES
// ========================
// Set to false to disable a module for this site.
// All modules default to true in arrobo-core.php.

// define( 'ARROBO_CO_LOGIN_BRANDING', true );
// define( 'ARROBO_CO_CLEAN_ADMIN_BAR', true );
// define( 'ARROBO_CO_ADMIN_FOOTER', true );
// define( 'ARROBO_CO_DYNAMIC_EMAIL', true );
// define( 'ARROBO_CO_SECURITY', true );
// define( 'ARROBO_CO_WP_CLEANUP', true );
// define( 'ARROBO_CO_DISABLE_GUTENBERG', true );
// define( 'ARROBO_CO_DISABLE_COMMENTS', true );
// define( 'ARROBO_CO_WP_PERFORMANCE', true );
// define( 'ARROBO_CO_SELF_UPDATE', true );
// define( 'ARROBO_CO_EMAIL_DELIVERY', true );
// define( 'ARROBO_CO_MAIL_LOG', true );
// define( 'ARROBO_CO_CHECKLIST', true );

// ========================
// SECURITY (each protection has its own switch)
// ========================

// define( 'ARROBO_CO_SEC_HIDE_USERS', true );    // Login names: REST, ?author=, sitemap, RSS, oEmbed, login errors.
// define( 'ARROBO_CO_SEC_XMLRPC', true );        // Closes xmlrpc.php (stays open for Jetpack / WooPayments).
// define( 'ARROBO_CO_SEC_HIDE_VERSION', true );
// define( 'ARROBO_CO_SEC_FILE_EDIT', true );     // Disables the theme/plugin file editor.
// define( 'ARROBO_CO_SEC_APP_PASSWORDS', true ); // Set to false if a service needs Application Passwords.
// define( 'ARROBO_CO_SEC_HEADERS', true );
// define( 'ARROBO_CO_SEC_UPLOADS', true );       // Blocks PHP in uploads (Apache / LiteSpeed).

// Off by default. true redirects /author/<name>/ to the home page.
// define( 'ARROBO_CO_SEC_AUTHOR_ARCHIVES', true );

// HTTPS only (HSTS). On by default for sites whose address is https://, for 30
// days renewed on every visit. Change it only to extend it (31536000 = a year), to
// turn it off (0, browsers forget it) or to leave it to the hosting (false).
// define( 'ARROBO_CO_HSTS_MAX_AGE', 2592000 );

// ========================
// COMMENTS
// ========================
// Comma-separated post types that keep comments. Products: WooCommerce reviews.

// define( 'ARROBO_CO_COMMENTS_KEEP_ON', 'product' );

// ========================
// HOSTING
// ========================
// Presets: 'kinsta', 'hostinger', 'siteground', 'none'
// For custom hosting, set ARROBO_CO_HOSTING to the provider name
// and ARROBO_CO_HOSTING_URL to the affiliate/referral link.

// define( 'ARROBO_CO_HOSTING', 'kinsta' );
// define( 'ARROBO_CO_HOSTING_URL', '' );

// ========================
// LOGIN COLORS
// ========================

// define( 'ARROBO_CO_LOGIN_COLOR_PRIMARY', '#1F123F' );
// define( 'ARROBO_CO_LOGIN_COLOR_SECONDARY', '#1E293B' );
// define( 'ARROBO_CO_LOGIN_COLOR_ACCENT', '#E40046' );

// ========================
// BRANDING
// ========================

// define( 'ARROBO_CO_FOOTER_URL', 'https://arrobo.ec' );

// ========================
// PERFORMANCE
// ========================
// Heartbeat behavior:
//   'only_editing' (default)  normal in the editor, every 120 s in the rest of
//                             the dashboard, off for visitors.
//   'disable'                 off everywhere: also removes the session-expired
//                             notice and post locking.
//   'default'                 WordPress behavior.

// define( 'ARROBO_CO_HEARTBEAT_BEHAVIOR', 'only_editing' );
// define( 'ARROBO_CO_HEARTBEAT_FREQUENCY', 60 );
// define( 'ARROBO_CO_POST_REVISIONS', 3 );
// define( 'ARROBO_CO_AUTOSAVE_INTERVAL', 300 );

// ========================
// SELF-UPDATER
// ========================

// define( 'ARROBO_CO_UPDATE_URL', 'https://arrobo.ec/agency/update.json' );
// Days between checks.
// define( 'ARROBO_CO_UPDATE_FREQUENCY', 1 );

// ========================
// EMAIL DELIVERY (RESEND SMTP)
// ========================
// Routes all wp_mail() — including every WooCommerce transactional email —
// through Resend's SMTP service.
//
// Requirements before this works:
//   1. Create a Resend account and verify this site's sending domain
//      (add the SPF/DKIM DNS records Resend provides).
//   2. Generate an API key and paste it below.
//
// The module stays inert (default wp_mail) until ARROBO_CO_RESEND_API_KEY
// is defined. It also stands down automatically if a dedicated SMTP plugin
// (WP Mail SMTP, FluentSMTP, Post SMTP, etc.) is active on the site.
//
// SECURITY: the API key is a per-site secret. Define it ONLY here — never
// in arrobo-core.php, which is public on GitHub and auto-updated.

// define( 'ARROBO_CO_RESEND_API_KEY', 're_xxxxxxxxxxxxxxxxxxxxxxxxxx' );

// SMTP port: 587 or 2587 (TLS), 465 or 2465 (SSL). Default 587.
// define( 'ARROBO_CO_RESEND_SMTP_PORT', 587 );

// ========================
// EMAIL POLICY (FROM / REPLY-TO)
// ========================
// From-address policy for Module 4:
//
//   'strict' (default)
//     Force noreply@<domain> on every email with priority 9999. Agency
//     policy wins over WooCommerce, plugins, themes — single source of
//     truth. Recommended for most sites.
//
//   'woo'
//     Register the same filter at priority 1 (low). Plugins that filter
//     wp_mail_from at default priority (10), including WooCommerce inside
//     WC_Email::send(), override us for the emails they control. But for
//     emails nobody else filters (WP core password reset, comment notices,
//     etc.) our filter is the fallback default — preventing the silent
//     wordpress@<domain> default that breaks providers requiring a
//     verified sender domain (Resend, SES, Postmark).
//
// define( 'ARROBO_CO_MAIL_FROM_POLICY', 'strict' );

// Domain verified in Resend. Required when ARROBO_CO_RESEND_API_KEY is set: the
// checklist shows a critical notice until it is filled in.
//
// Agency standard: 'updates.<client domain>', which isolates the reputation of
// the main domain. Any other domain verified in Resend is also valid.

define( 'ARROBO_CO_MAIL_FROM_DOMAIN', '' );

// Optional Reply-To for messages that do not carry one. Contact forms keep the
// visitor's address. WooCommerce sets its own on most emails.
// define( 'ARROBO_CO_MAIL_REPLY_TO', 'contacto@cliente.com' );
//
// Use it on every email, replacing the existing one.
// define( 'ARROBO_CO_MAIL_REPLY_TO_FORCE', true );

// ========================
// MAIL LOG (OBSERVABILITY)
// ========================
// Captures every wp_mail() attempt (metadata only — no message body or
// attachments) as a rolling buffer. Visible at:
//   Tools → Arrobo Core → Correo
//
// Independent of host log retention. Critical for diagnosing mail issues
// on hosts that don't persist PHP error logs (Hostinger Shared, etc.).

// define( 'ARROBO_CO_MAIL_LOG_MAX', 100 );

// Days each entry is kept. It holds personal data (recipients and subjects).
// define( 'ARROBO_CO_MAIL_LOG_DAYS', 30 );
