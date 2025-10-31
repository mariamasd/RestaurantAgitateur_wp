<?php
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
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          's}ETmEc1oZvVKM;[=u_p2Zj01eWbKVT)fSa*^7POH_L6LU?#)6/Z[gJl!bO@I$es' );
define( 'SECURE_AUTH_KEY',   'z~BBH0q 3u|0*gUK)ejDl3!0k(iD(*(+g^<lipCY4Hp&_<Z69cUKpW-CI:e`]>S;' );
define( 'LOGGED_IN_KEY',     'kM_;!0BU9%{%cK<;a3kXD6}nZBH8,<QEEc-&XRMLyX<S76@HI=2*RI??%uU21Ln[' );
define( 'NONCE_KEY',         'OkJ-Eh*ARG]&N)Y#VRWc3M6!wIimxKJ]IJO.vEyeXOAqDYM{f,E!p9Db>Q^0/KzX' );
define( 'AUTH_SALT',         '^mNq8c,Z1%`c3n7gnbEp5-M,r6}pMzBMhnNJ+ii*y-U2Fdy|8S|[o3x-p|9A@)V ' );
define( 'SECURE_AUTH_SALT',  'ah^pN&/?C<rez1GKfQV1mfmgw`{t#wI%gK^)-X}L6[YnQ>A6s~=]RK.2#&23&aTB' );
define( 'LOGGED_IN_SALT',    '$/4A*|%Vb?<V+nqBH8(}7X7HD;[,pl{*KveG7<G%R!NoEX:%xLb2a%wUDdzOg-3h' );
define( 'NONCE_SALT',        'QU_ndXOZCqni4&@qG_H}$3yZdzQ]:s{TGz[{y=^/y)0P[#nv:cT6<NA~*b`I^~La' );
define( 'WP_CACHE_KEY_SALT', ' 8@ioIo|xi,=[<D#*S/I{}t1){<i&yQ2Ks#+,pfDz.`O0Wx^|!,eHt&i$LZ~MVy9' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
