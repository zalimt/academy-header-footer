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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',          'HR4gIe;Ec5p&z:gdDpE4Kw3xpW`pT9T-GF*n6aI}*im1)0pbtpLO^!-e29u3kj%U' );
define( 'SECURE_AUTH_KEY',   '4e_`+8()/@y,#Rxt.AN:$cxq0V_Q(im@tm0%Tq,g00qA+X~>.f]O;Yg_b.u0KY-g' );
define( 'LOGGED_IN_KEY',     'm Mj?ox:7%^1l5K4|vP3{6{L:x1ObF7c89[=_%h,d&Sf*=6j,%eZ4@])2H}_Jfz9' );
define( 'NONCE_KEY',         'Y-3YB1rJWg&8>xN$EM%7tf12{ABAGiSdyk`N4# 0a,so^(g)AQ!(DQ,x/N%!Bl$h' );
define( 'AUTH_SALT',         'V?Nn4d/a`P`<Qhq6VupA~To[{5157W9#;R7oFWT1xn2K>D=Q(Y}i?YW@s 1:7Wt>' );
define( 'SECURE_AUTH_SALT',  'Q`Fcv%Td<d$x!|[J/^5h<CVk9NwM>v}jI=ijQ;LK},un9O&V4xXS+twZJ,.WLKQP' );
define( 'LOGGED_IN_SALT',    'DNxNJ,)zyd1ISp67Zm2ysv+?+)P|+>CDix)58#C56qa[hhK=MnHMtW4ZdDRN@XBZ' );
define( 'NONCE_SALT',        'mH3*}t$41ECqv#BQ*,vO>t%4 >DNLz_HCPO>q0.E5dQZq^w4Y~(ygEvJyzQQ}}Qw' );
define( 'WP_CACHE_KEY_SALT', '!.}!I~11 y[Ps#&HN3 Q)~Gzflxi,HoS@299bY%er9F9&u5NW@6<oF.J(2^1pQfu' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
