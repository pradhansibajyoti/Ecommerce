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
define( 'AUTH_KEY',          '$czoD0.n6=M)!})d6;9lR6X,vU ]0KA*n=lRDk7UmXQe8NBP}Sc#lf|wSI7RaJ)+' );
define( 'SECURE_AUTH_KEY',   'ig(!Q ASKlHTQfUM^%;KI*WN+`iCbc(d*!VvC[ptjBI5G(v=Niele}1rmE*+Yt:0' );
define( 'LOGGED_IN_KEY',     'IA^[E}M>pEa>qQt,(+V8M:UtW.Q4f *F.tVUDt3q28TFBxxw(/ &WHGt{z[60ja3' );
define( 'NONCE_KEY',         'D@_i la1.<YmMxc6XUyQT_VM;|,Gv(l}$gg62Jk..qj*>-EFM4]F-q$&n:q5m ,O' );
define( 'AUTH_SALT',         '8.nDUj OH:,QJmrmSnAr4,~@+h%V@C=, <j^h1ACt@Mj<MOS,GL2h=@vr;z&.ube' );
define( 'SECURE_AUTH_SALT',  'q0IC9!-iuxq0_;=L(6Yo2j7$OUo]}ht[<a^6!+Al=x=RT@I~2T`7`&0,:ky%76<Z' );
define( 'LOGGED_IN_SALT',    'faBR[6 9W}tMX5aBGv[m#Am}ZhxIjDuJZr4uj8Z~UXi_L; C9,T+Q,;vf9O4@Svs' );
define( 'NONCE_SALT',        'Af_$[Ur8p2do+z+n(AI[R[}(>!UOpg:>^ydiojK#oxP2-gvok}bU)eFD2np6eSqK' );
define( 'WP_CACHE_KEY_SALT', 'B_%bRX>2RVbHb1(n`60n_Up0y{7pDi5sNGLc.bBtV] 1Opea,.nW}^sGro4H- ua' );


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
