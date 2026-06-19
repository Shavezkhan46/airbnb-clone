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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3307' );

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
define( 'AUTH_KEY',         'oULB=iD#xO_%`!cc0]gx,fh93zqfYzKTBs{%1-kGI@DD:g[c.7IY*M6Up:nS0 iX' );
define( 'SECURE_AUTH_KEY',  'Ni+|+%-eVTocSL$p!,g0`%VJ`rtW+/_BNnZX j?ihjt^Yj%vGw2o<#fZr09t:=*I' );
define( 'LOGGED_IN_KEY',    'ij}`vu_sAP%Fspf%9w@dy|!-eJAyM|FK4T[-KeE`+>}2g:#S3`[l];R!xH.e;F|~' );
define( 'NONCE_KEY',        '`o`WZspfGb*wakIFUW8 a/Oc<?r5u{qx>+*FsxkPH{ nr8i`Q9E}[F}eM=v$o?CN' );
define( 'AUTH_SALT',        'NvuBroV*0O E.z7q*wl!Q3T<lYdIqLrC2aar/aBTWCOqH4:vGu:B#m8PX?GG5:U<' );
define( 'SECURE_AUTH_SALT', 'H5 A8bOi%`YR1gE%9gXz2UHc7M3h&J>)hJ[TXhXD|_VEJ@NCmTz;T}SYB`84u6 n' );
define( 'LOGGED_IN_SALT',   'sk` a~;UIdN0.1TOF/$^}MR-vz&6]c+23x3_5A`IyU=;nq:p*gKP^{)[zuMF.voz' );
define( 'NONCE_SALT',       'nMS+ig<[@eIAie5hX>9/-FSuki/k8;(;9)H`6fclUi$1/M10!Lsi?.}I{6^)LNop' );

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
