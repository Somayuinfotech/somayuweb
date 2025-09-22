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
define( 'DB_NAME', 'somayuinfotech' );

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
define( 'AUTH_KEY',         'FS`xLYe0@Ed](*wb pE);=&2QuBJyvX(3w!/_;c{F:3^(VgwgA(1@>%T?h7N:- g' );
define( 'SECURE_AUTH_KEY',  '3|6Iq!/P,{bN4[QbT?Xg!,M,BkZ=>v`h85PN`$7@Sw+v]i;pYUo.p)q-P3oO{+}n' );
define( 'LOGGED_IN_KEY',    ']^7Y0q*Sg+Lv[J3}-RNM$JFd@p+C8fl-P:VZSz,_*OPLpYxXP*^ rQCFd!f$uEfu' );
define( 'NONCE_KEY',        '+5A9ukon6.,?6.{{4Lt/ESw}P*)Rg:=V/aW^7mj-y_nohA=6|2}(V<Jd%,<w-e+9' );
define( 'AUTH_SALT',        'OO{(Nf;M1<c$+I5@st)P*{-uXt_r}4/-F N=tWqwSP3LFU5>#9Pnt4;pkj}&4w+@' );
define( 'SECURE_AUTH_SALT', 'guw6-0#N)!}y4Ab/*mvJ3Srf$$H0nq3@x>I?x%o7u.6o{ gKW$@gq~p/{nGAnP[:' );
define( 'LOGGED_IN_SALT',   'y%7`Q$mU-[8%@-C T]mT`0hkL6d[V (v~~S.=T]IM_0MkhS|o~I-AZJ$eTudjc;n' );
define( 'NONCE_SALT',       'rp3wu~}I1[/:h&4]tJ<LWp *LRjx;:KV3)+U`+R1aW! MPkuNbqdq `W!&3y/Jl}' );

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
