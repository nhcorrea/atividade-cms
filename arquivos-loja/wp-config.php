<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'woocommerce_db' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',          'r0%N~TJY;k/cQ~G!qk}@E}m^8TX[#:e?<a4L58?Dg`Y<$MxZ~:{e27m+r34.J2-[' );
define( 'SECURE_AUTH_KEY',   'L6Ln(!L7dB[H-C>T` foMH*b++FYL!?m3E9_.gfhuDvSDOfCr3&Jk2u=(kx; S^d' );
define( 'LOGGED_IN_KEY',     '2@}+4jBWnx9<#:H] 29[D7}&g3]#0Z1S;*LZAgD7tsTK%K.TQKO}P6Vbf7S$hYG!' );
define( 'NONCE_KEY',         'V`jKd0E$VR&Fba%clPg<Ck_|23aBq8yUkL d2/y@$$Q`>(vG%W@=EzOHMyJ :p5J' );
define( 'AUTH_SALT',         '@Y/-l6^LzTS[ttA+gQ%WxTM {L!DLB$]9obo1y<$dq5=|G=^Z7Ve;$#{:mx[>I<,' );
define( 'SECURE_AUTH_SALT',  'tV~q%)GPL1QF/8gN9!@u7m2e5Ljg^Gi00:q,SjS8waB^$.Yujl@S-8r-&|*o^{1g' );
define( 'LOGGED_IN_SALT',    '5XtY(OQmMCe}Oe}6R#A4:IH}jwjLu8q}-.x}dc2mtU3.IsFT>Tx-Xf&(kLNX[et;' );
define( 'NONCE_SALT',        'KTVvVhoey2onYr Nn3p>5v`<r<HE|^OI5!OW.Xw;#<SC3ZTM]I>E-[)%pd)Fk$[7' );
define( 'WP_CACHE_KEY_SALT', 'M(;G0M5Wd:js5@LTQdJxr?uYG2NWb-h{J-,BbrfJP%;pZ7ojpMVpvgqn;0Gt(U/8' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
