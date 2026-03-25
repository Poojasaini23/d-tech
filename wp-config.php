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
define( 'DB_NAME', 'sql_staging_d_te' );

/** Database username */
define( 'DB_USER', 'sql_staging_d_te' );

/** Database password */
define( 'DB_PASSWORD', '4eb28e0c036e6' );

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
define( 'AUTH_KEY',         'Bzpl!WQ.W.aW8EZlT&}|%oPqP42vqdJJ2Vr%MAbnp%1|iIEC_oHr9JY/vQYqw+ie' );
define( 'SECURE_AUTH_KEY',  'va2y{`3N<57)HxCs_FQ}@:$WeGnq|[(iQ%Ww6-)ki:zkeQs jUH^Q)EeeD#k}ZR$' );
define( 'LOGGED_IN_KEY',    '[ ?#g74~q[Wtoi_Qk!3mgK^h>Um%.-;^%keZjt~-o91sibSH<+ jw<X%Ll}OXFDR' );
define( 'NONCE_KEY',        '=NnFYX{/6;zoHbc9*uHQV9GO(bLr>ls8z_Nb7w[epUIz 2(O#|_uZYs+yuul,kR^' );
define( 'AUTH_SALT',        'M5F!]r~cLU;m4xH|yTS<t|S%GgQdI.,r~Tn(iK6[;*2q4LL9b1)lQ<I )TS|ei^H' );
define( 'SECURE_AUTH_SALT', 'NW0kV5fDc$zGWLII<:Xw_)s3~Tz~--`MTT ]sIuGX51?0e2QlF|^58}ggid(<T<x' );
define( 'LOGGED_IN_SALT',   'uMO*C`pH+M^G*AAmUn5BfG{xR.4wkn;|Hqi;fzlE}[@MjO;iRlb|Or>|%yyJs9pv' );
define( 'NONCE_SALT',       '~{>d]1,$q8$/oqYb[9}SW(BAX#dNiGPb2ur&2/=&S{HS%P1:w!8.* r35@<4I~hF' );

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
$table_prefix = 'aso_';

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
