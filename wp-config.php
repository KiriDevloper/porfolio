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
define( 'DB_NAME', 'portfolio' );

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
define( 'AUTH_KEY',         'ixBh%%gX[!:~TLX)IsBS+Bi).EOZJ5=r 3Pk)Omd,Zt24`TY&{kuV{N/Qe~LYT@u' );
define( 'SECURE_AUTH_KEY',  '3#t=|R,hX~9Q02?Z!]Capf@dS,Q~jsNo::eqM:oLEY-$0f}hau!)Jzv0H;KrfD_{' );
define( 'LOGGED_IN_KEY',    '(x=1<^~>%CG .l=ZBGY$mMhLcPJ{A)Bx$ar*_0E[`OYdM|l_ `k ^nfD%l5N>D^h' );
define( 'NONCE_KEY',        '-a?AdSQg8pY`OdujX}.tn%?g<SI5!l;)36=>J#E[(3[UffJXEidlCsQQ6VT>q~$4' );
define( 'AUTH_SALT',        'r`VNZuP3e.yXhm3$.`:z{QF-T)zy?~E6;)ft~ty?#=Jo*2nBWd*UQuK,V$JHNK!t' );
define( 'SECURE_AUTH_SALT', '#n)&kB+VLmvS-AxT:7bv@?rYE%83^7qu0$0hQ(xFS~xnjnH`!7ArHBi%CZb7LNU#' );
define( 'LOGGED_IN_SALT',   'ObbIT>Lh(Q7H7[?v+Fj1OWcqs&$Cv?G0+es7y?D6!T_|<[>ql-RZsD:>d6l[x?2]' );
define( 'NONCE_SALT',       '<y!=Eqi_.V=C-ya#?9F|j|a?_qA!(Bpj?i&(gP3Ss_yKw-:.]yUoxqYPZ/UMgkWW' );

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
