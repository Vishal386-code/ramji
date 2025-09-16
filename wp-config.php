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
define( 'DB_NAME', 'ramji' );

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
define( 'AUTH_KEY',         'r70;2OuKt.a Al7DJfi=xM%ZrCGzv(F*`LNA++o,BL%:a[6I4 aM{<ru<r#eTjzE' );
define( 'SECURE_AUTH_KEY',  '&%_8MitR.AuCrmaNcJ3.(i]^]?U;^l+r6ZNA!6le-~;qt~352=*&;~g4A00P6Zzd' );
define( 'LOGGED_IN_KEY',    'tH7pS=1_Lo`tE5pbvx*P2VZ!d$U)S*A1!}!dCQ?>p a`1z|@Hr5qQ?*xKHulI1J]' );
define( 'NONCE_KEY',        '#]l}im}B5%y(q0jof.Y/&};1-)][f[ma+JbklX7.qQcKfLFmVP?;sU_ZlHfPeRVg' );
define( 'AUTH_SALT',        't}~aQ|*i!IKHF^Z}E&Tyy?iIEE(BKjllIDo-ToUN[Y4HHM7rnA%TZGw0b 8G=MD7' );
define( 'SECURE_AUTH_SALT', '&k$K{q6L8HeJk;20s#7:A3.;wbVHkH,nu+Rf+@:@VNArKXEsN]M=(6X_-~*;c%ua' );
define( 'LOGGED_IN_SALT',   'h`Q%eug{89u0L7p*#NfAD?G9b(N|]<Q-@Aa?=-BJ}9NjE <Q+(:#@7XccI`-JSOh' );
define( 'NONCE_SALT',       'eve#o=q3nzg7{Q +Qax}}iBGMIbvt]222ef`mvE48X$6D7nZ)Dxk7_mYR%o?}25c' );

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
