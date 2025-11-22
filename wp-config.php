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
define( 'DB_NAME', 'custom_aura' );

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
define( 'AUTH_KEY',         'A}`Ji*c=|DrI1}WV%N,a5(HYXmCwXrNKB<D{!ll]Dn8j{$t6_<ep(Sp2czM#b,oN' );
define( 'SECURE_AUTH_KEY',  'i$@j&nq7&,p56 =j+@N$70KXi2ogRE}ipQx~OS]N~mtd12!|=e|HJz#b=Xr|i=ms' );
define( 'LOGGED_IN_KEY',    '.D#+^wJCKy{0%2>W[eAZr[VF{D>N}TV= Xw8=CTrN~v+@X)m[Mi5ySPK+d1W82,3' );
define( 'NONCE_KEY',        '=)dha04-X$>W!s?yWtPe.p},oUGm5x#y/^n[vL]h]M).P`c57v|o<5RTzsuj+eCx' );
define( 'AUTH_SALT',        'U(H:Pt.kJYc+I^zdk~FO98^NL],yJV&:Z@nqaLd`@3qc19|KA} j&H[3xgVNDDEQ' );
define( 'SECURE_AUTH_SALT', '=WT.-IGf%H`thF3G0vLJv?BZ}eY^u5o_ueFhwo9%&Gj?T!lw4l)*h|6t:&139^qH' );
define( 'LOGGED_IN_SALT',   'v@eT!-eqlK{^rdU7,Y7G<A>~< -Jb24~U;9v>C| 8G]?ouoJv:~&|BwLITgA.]b6' );
define( 'NONCE_SALT',       '$^kUW;:,!_}IGf@_h!%%(?>/D]CPb3F+-}peGf!h<^*#nI+,3kq.ilwoaqRmVIJb' );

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
