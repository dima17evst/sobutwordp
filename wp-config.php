<?php
//Begin Really Simple Security session cookie settings
@ini_set('session.cookie_httponly', true);
@ini_set('session.cookie_secure', true);
@ini_set('session.use_only_cookies', true);
//END Really Simple Security cookie settings
//Begin Really Simple Security key
define('RSSSL_KEY', 'urvUb1sE6AOnZT1EkD2AhT4FKctsGQaCpZ8jKj79e0k0dqUmxJEtkkhtJ8mCjCio');
//END Really Simple Security key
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
define( 'DB_NAME', 'sobutilniki-db' );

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
define( 'AUTH_KEY',         'a`MEkt94;xUC$j(zbY+XgY3cjhl6M<0%}XxXGkin.JN.JZvL:Fs{ws9rCW=.D8R]' );
define( 'SECURE_AUTH_KEY',  '__Hqw =j?|-yxj~|f<pC$kY$w~o:QQ}JX )sa9<3WDF?hBqg>:K}$/w?coBL^>I?' );
define( 'LOGGED_IN_KEY',    'kwNP;!PL4_EI5 B{Bp(EBoF3iQ. @H*;}Lb{h#{/G2|r:Q#Lr1SC=/_9miN@#CnH' );
define( 'NONCE_KEY',        '?11<`j%>&txqrCEAm!> 3>q8NO&n4%u !md!eA=Z&moY ~@r#<i}is?V$qsFah5D' );
define( 'AUTH_SALT',        'jkP4@,(8VB$kJ=96=9b[,kZv^OPflfVgDURuGrqkOsm>ijvh3UiN/c&|CmrdV<q~' );
define( 'SECURE_AUTH_SALT', 'wi9Or,Qe**LH4poUt7@rJbLO:wsd;$<JFw<ZJoR1f}Xa!c^:F<x~<C8#o2~LA#{e' );
define( 'LOGGED_IN_SALT',   'oFSA;/Z2kK2cLB-7-8&u]DoOQgmHiX*AWTnF9Vn7yR{YdcUAS8U|lNWOqJgSJ[-j' );
define( 'NONCE_SALT',       ',xufww!;QgRVa7$8bbM7YWZ,.tw3X5eANMw7vqZxM2.b/uWK.BWfy!{,H/Mb]@*6' );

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
