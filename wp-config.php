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
define( 'DB_NAME', 'skinforge' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         'xL:}CpL<TTqI6ZgfO)gB/5,Z-]n`bK/_bq7HeO6Dlu)spG*}tlG~r.4W_<+)zk!a' );
define( 'SECURE_AUTH_KEY',  'N^{[6mx]98|kOORv3sVIJykADY-f8hZ-(Q;rB%c^[te@$!}yfhdA.R<6d!dauowg' );
define( 'LOGGED_IN_KEY',    'Op)w9V<D@?f_)Sz.8xl{+x/4OyH)nO&n2@]sS`7ns.=[=bMk+fnKH2*%Oa}mW D=' );
define( 'NONCE_KEY',        'g(NB:i^C}pp#!RqZ#*%a<k~dPK|E&a3:L2AkAgjQiLM9=I5fdV67 h$4k]q;d2~w' );
define( 'AUTH_SALT',        '@VCM2X.!fF}T+<4`(PTG]TqVh:|uF[^uzjlZi[K/d4B#jX>%X<w6rqPfh,W^`|.)' );
define( 'SECURE_AUTH_SALT', 'RT< RNLoT~`vINejC)X|t%8nO^MtAM^Pn%P8JF$& wXc{~y8~XEQE@,YUSEag&TA' );
define( 'LOGGED_IN_SALT',   'Mps`aN!#4w&)F&VhQ-S9r|;RR^%F11=>]N|M}}IbW%yauw$Cv~.Ij[Gp^~1l:C(y' );
define( 'NONCE_SALT',       ':wfR$dn:/fsksJ*{`WJ}Kq7L`u]J{pW?<KMgS]1{j9>H:7cs&*E# l6Z:1FsYeED' );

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

define( 'WPLANG', '' );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
