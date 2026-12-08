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
define( 'DB_NAME', 'gwalter_fernandes' );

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
define( 'AUTH_KEY',         'Z:yO3,|gRkRfS*VV`Kk8c(%rf57<eQ_A>LSs1:.;juCZ7C0GQq:Lj1/-I[ayva(3' );
define( 'SECURE_AUTH_KEY',  'Yr(O3Bj,dk{v}9hw%AsunP7 9?*eR-j7W%`gzVpg5LaD8?1N_w,iFaM/4rE-_~}z' );
define( 'LOGGED_IN_KEY',    '16gc&1sSUHQ1X)/.H;RSKJ!pP)(Jh55It:;?!^ZR#3Tbj Vlpu%(5W@MvpRo1qoG' );
define( 'NONCE_KEY',        '9oFpSr[$BMXg`:G:qJ&9L:3K(]71%|h~}5Pz|6pY~eCn8b`!c|~Z2-UJRCuWR^5z' );
define( 'AUTH_SALT',        'WXLL2NS5kQrwOaQCi8Xi+#W@Xj6Ae)LV/ljaxWH56U{bd|Jo4G@*:mBKnY$#w|GM' );
define( 'SECURE_AUTH_SALT', 'V 79bdHz_V{mX3gWuv8a)GNRQ(GMPy3O`Q8Pq3l{VGK<.a*D/q]OuhZtmaq<dxxQ' );
define( 'LOGGED_IN_SALT',   'UxWxQ#FmY{{E1ff-~C,#3woA+X-u5DB;n9asY3GY*u/_mi!S~3*nd|CPKto25CuE' );
define( 'NONCE_SALT',       'SW=_lVfwNmCsN&!?2FHkRa,TF-!P (Lb@8Pt8M09FLwH7#.If5S=XK $T7vx3)sG' );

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
