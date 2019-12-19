<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'playsure' );

/** MySQL database username */
define( 'DB_USER', 'root' );

/** MySQL database password */
define( 'DB_PASSWORD', 'Laurent20!' );

/** MySQL hostname */
define( 'DB_HOST', 'localhost' );

/** Database Charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The Database Collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '1;G@,mZ3vT-jrT,t!LH[wVdRHed]lsVQiQ{::*;zIX:ddy}V`Fha^Dmdy!d{eA,M' );
define( 'SECURE_AUTH_KEY',  '5eqwp<X~H(03h[}6()0y-/UU,dx.Dpf-aF4%EEr6t=_A`oMym)x*@@2UkGtm=caA' );
define( 'LOGGED_IN_KEY',    '^p];n#ofgZF<TF5Y+}4hn^U)ilnZLd}+nMm)+Kmt]l`Tg@~p,WB3Cd>n47pm9 4,' );
define( 'NONCE_KEY',        'u9jC>w~eqwo1!wKc<e-uB;.i]sv,h R+?b[:o{E%9Lz%Qpp__VB+Q&<u*Kw,r*}.' );
define( 'AUTH_SALT',        'L1c8i/Te2_chs/rEzug0)@9v+Qh,bA&RzRpNP`MHdnHIfu&J:Le:jw[N5a-VMsIL' );
define( 'SECURE_AUTH_SALT', ':S<(e3X)c x+n!Kj;0t![MCNuUV|diej6:UsbSzL!SO5P^x0Jt(fYy}}%ml+Z*4I' );
define( 'LOGGED_IN_SALT',   '!b9DNn%i@pYhFol7o^4*z~o 6L,K=2`^p2)W:]>W$tka6z9%4:o@.SsQTbjomY_]' );
define( 'NONCE_SALT',       '(:qN/t_MbEPI+Nc}0Wsws8[=/@X%u:B6KkIq4bZS|S~/nj,~jNL/6p8-pMeC;iQ!' );

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the Codex.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define( 'WP_DEBUG', false );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __FILE__ ) . '/' );
}

/** Sets up WordPress vars and included files. */
require_once( ABSPATH . 'wp-settings.php' );
