<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'donacion' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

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
define( 'AUTH_KEY',         '.)bLMEoG,W[Yb,t6D;:CMiBD=YBUB?EvLNz8s)JW^rd|vH#6uug^)fi=G=s$MfNT' );
define( 'SECURE_AUTH_KEY',  'vmV?g$V8?%Bl*T7Wo7,{L_u$;Z8{36%=/A!vU!uedH7Z%ReWuKVG*pc|2LS7|di?' );
define( 'LOGGED_IN_KEY',    'Qe&eA&xD|!iKTa@K146@FPT9zmQB(~`PwHxMiJ,j@N3!ZHh2H7_D)Brjp8aA.:z1' );
define( 'NONCE_KEY',        'K6glMv+V@di&Ov4fftfrTMi(:(KgTkdsD79U4E[+>pfY9 g,ut`h8/xSA0oOB{0W' );
define( 'AUTH_SALT',        '7g]u5pe^[]+u4WLY,GJ9;XrK)d!+_[gwda]A?MzD*/bB8D0w3R[;JRR6:HTy[5iq' );
define( 'SECURE_AUTH_SALT', 'InViCNxw)<H3(dLmsV2u/I=-yBgdTO.;wxB*a_[[<Gne}Wxk&qdm)CKE!>SrG3mg' );
define( 'LOGGED_IN_SALT',   'Q=pFYT7:r*18dx(YG%!(:SuZGQ>1n-/ j^*(Z?uf0R@{oi.+w?Hfugp?N-}h-5h%' );
define( 'NONCE_SALT',       '/P|!g/f2xi%w#Zz4,a-Obr/_TU*k6Ra;d,Ng1F9Q!J/R2gUIRH`-O.7<iZvW^`<H' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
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
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
