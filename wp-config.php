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
define( 'DB_NAME', 'wptest' );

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
define( 'AUTH_KEY',         '?[=(]F,4Rpl~E-$>WZHuRdM~1/A=tXbMOMN)|8.vJs:a .$FR!c&vVKOiAn#;hp4' );
define( 'SECURE_AUTH_KEY',  'WDpP&7T7gi=vv}zu{Y(}l#g2.L<S^D4R&*Tc~!9zN4,s4:&C(sBR3[g?Gb*M_&A-' );
define( 'LOGGED_IN_KEY',    'uevdG2#eBLSCAwMmDhdv{W.vOp{(*,CO]!a;;KxM!?nPR)9`>V!@(8)n,pdO,:Id' );
define( 'NONCE_KEY',        'if4&x{Ca6yuU1(HsxnR^w!-VF$@%3H~l2i@.1~Ez ^vg/HAIpD4;hV73EW%:>#{e' );
define( 'AUTH_SALT',        'xFe vzx6|9:A_%p9V;eQYIR%m[<rm$:#BVy+%Li ^B}`5LDT_DYW_haj8^*Dwr n' );
define( 'SECURE_AUTH_SALT', '<xhZ_Z[/`D7vE&hgq68wfifBB`MG9D6Wx05t%tA$Hj!P9|`?vx7;%AgjpB{v&yq}' );
define( 'LOGGED_IN_SALT',   '9OO*BL;8]}8.]492|<BLu#*;g8Wz7yU-Kc24{9DLe@x>3s/;h:*>&vct63ZCOr|8' );
define( 'NONCE_SALT',       '=1/koC,;D=&-9{$PzBDY?U?r:x@&ta$T6%5S}ly>9a4Ldr/z;vYs^I%<{hHt[GI4' );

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
