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
define( 'DB_NAME', 'woocommerce_db' );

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
define( 'AUTH_KEY',         '/6_j;,Y{7knm5QZW9q1Ri:<@cqK2;OVJX2&#/7%.*elYE@)0kFnI!>]E$r $YT$S' );
define( 'SECURE_AUTH_KEY',  'u77(s1CXN+DrqD8D`h`*tw?4U&-b/.?l>R:#CKVf*F~dg[E w1hQR?8~>`v37SMK' );
define( 'LOGGED_IN_KEY',    'oqmQ{>y,]IiJ=r/)QixE)jx78-}!fk3)G0lbu!Y}T&#$ I};s?>YPBdi6O7hwZlw' );
define( 'NONCE_KEY',        'mnB(wy59$W~9T3CrIX:C3JGSW*odoqM`8`)Vy_0c8ZX,.B%pdHF(L~2b?hgVY^O[' );
define( 'AUTH_SALT',        'seO]/D3nm}<K69k<-`U@z)Fg.ko+u N$41&GV|PK3;gu|FrlkHzb7ag]|!G,Ie2q' );
define( 'SECURE_AUTH_SALT', '~CwPrSO-d8cgkxtwDK$ASv(maSETy{BLGSZ7)wBBJFn7H^jI52EJxA]^vmxf2S5e' );
define( 'LOGGED_IN_SALT',   'Zqo]GW{^lhW1s+G$9T=I122UihDNVA?V;)X%v2e0F4ywA65 1#^~D<vt-,Z)~s$d' );
define( 'NONCE_SALT',       '.B j7B3jx#Xq[eDLT%nd}XQx=#BU_)Z_kb0I1mL1}c&=0,n(vt~r3[eUMht|5k4m' );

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
