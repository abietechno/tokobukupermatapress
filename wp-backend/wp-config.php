<?php
// Tambahkan di PALING ATAS setelah <?php
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $_SERVER['HTTPS'] = 'on';
}

// Pastikan Home & Site URL memaksa HTTPS local dynamic
$schema = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https://' : 'http://';
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
$path = "/permatapress/wp-backend";

if (strpos($host, 'permatapress.test') !== false || strpos($host, 'permatapress.local') !== false) {
    $path = "/wp-backend";
}

define('WP_HOME', $schema . $host . $path);
define('WP_SITEURL', $schema . $host . $path);

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'abih6258_permata' );

/** MySQL database username */
define( 'DB_USER', 'abih6258_permata' );

/** MySQL database password */
define( 'DB_PASSWORD', 'admin8899**' );

/** MySQL hostname */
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
define( 'AUTH_KEY',         ';!f,=!NWmO<JU+3mH!bAPf(G9kF#*6/xhHN0^+F}h&ky+PT1]d8s]tR;0cK^2ejL' );
define( 'SECURE_AUTH_KEY',  'W,iBk^^5P_DkQA950_%CqW2y1Ev(YmfisA1t52gH,l2;-ao.6d5L#814]#RJv_tO' );
define( 'LOGGED_IN_KEY',    '!e;}99bLln4`!a/0i*Y`:JA072z+?LQZg8((T^Mp!mY!<hT7j]{M{_V-p|Q8C5it' );
define( 'NONCE_KEY',        'ZH_3.Dz`@g!<6]9JCRLDgH$ &/AeQ]2-5t=+tglOMYJvcn9WXoe73^NBD60s]00A' );
define( 'AUTH_SALT',        '>~Nbn5X]m`lGwBmp/Vw_SsDVmw|G1.QON[w$WN[YoDpu@*PSBh+ItR&O^EM/qf:H' );
define( 'SECURE_AUTH_SALT', '9}q$1Pr>^QLD^({y|k7@~MMxwz!w}sdypF^PBW(@l:$N=?3%PO$4aFNavmw=ays{' );
define( 'LOGGED_IN_SALT',   'B%SE>zaJ%m15.CnLpF9)Cfn4w)iQ+Bl~,26y0OwH=4&65$JQl&I^ZTxB~&o?YcmN' );
define( 'NONCE_SALT',       '#BO5;&ihAel2}AIbJJH~?Xo).xc~8G37l9_vNG]>R8dQ1!]$|}72W0KlL=O2n2pw' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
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
