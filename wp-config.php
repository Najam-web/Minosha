<?php
define( 'WP_CACHE', false /* Modified by NitroPack */ );
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */
// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'minosha' );
/** Database username */
define( 'DB_USER', 'minosha' );
/** Database password */
define( 'DB_PASSWORD', 'ccxJ&VJGhq*~' );
/** Database hostname */
define( 'DB_HOST', 'localhost' );
/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );
/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );
define('WP_MEMORY_LIMIT', '2048M');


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
define( 'AUTH_KEY',         'Bi<N@}7VJ[}XHdyIj]J[^P(_1 3)zQFi<kgjJT YKks:BfF$o2[nI-{crRbeKIU6' );
define( 'SECURE_AUTH_KEY',  '2V{twfHB%r{3YzirH<!^D`gMl@,K=F5]LtpVQmCvQPi4=Z0*0%t)lbT6~#zgr]}Q' );
define( 'LOGGED_IN_KEY',    'cC`~)^pV ;,H{,e}E-z9O#Qu$!VQH{G2o@*7p3LWiu?f/dx)Q*ggGBt,iI;Ef82c' );
define( 'NONCE_KEY',        'TU-Do]3cJrv09&2VhDLS2E+>^vX|;jBBE~fC/r5O2?}e{K&,S$4NoN_p|T@bAf $' );
define( 'AUTH_SALT',        '{*p<Pvf26puK?sER=5j-e7AE4e;xWpl5R4.Uw`BgQ5i>C0MDnkP2hU.t6~&f>MVU' );
define( 'SECURE_AUTH_SALT', 'ziL/BOTql*S_ooS^wftz#GYXLpwQy+C<K5Y)]HQfDWf?}5S|U!9EpHv{iFGy)uq;' );
define( 'LOGGED_IN_SALT',   'P&`)j0X4rQU88A}0_mzx%C]>-tDl6XMx?/_DW35^tHI].FZWuXxHmfA&pT;>x<G|' );
define( 'NONCE_SALT',       '*30J;[=)$vI[6DjCbl{WyVu5}u.8H-M]~Rj:Vq1mcF2/%vu:ziJw$4n9?N&){@_k' );
/**#@-*/
/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'mi_';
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
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
define('WP_MEMORY_LIMIT', '1024M');
define('WP_MAX_MEMORY_LIMIT', '1024M');


/* Add any custom values between this line and the "stop editing" line. */
/* That's all, stop editing! Happy publishing. */
/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';