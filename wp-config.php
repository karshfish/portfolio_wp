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
define('DB_NAME', 'cmsOne');

/** Database username */
define('DB_USER', 'root');

/** Database password */
define('DB_PASSWORD', '');

/** Database hostname */
define('DB_HOST', 'localhost');

/** Database charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');

/** The database collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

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
define('AUTH_KEY',         '=Z!cMjiu)@~$t1u7*41%h>13uf^t%. sCo7lm=4kO1E>5p``u^Pa_s6W-?O79bJ(');
define('SECURE_AUTH_KEY',  ',rh)?[dp1qZc6Fzn[cN7/#cn9lIq2 .tlD@E},$U%8qDJR]MS#7uGxfDl/#b~Q[I');
define('LOGGED_IN_KEY',    'fH+1*bE3h:E8uPVQ_Q3Eon}pqk>)?k%*ca1glGa$nrbh?>zMqKrG3f}7nZs~fn3g');
define('NONCE_KEY',        '/n_z|{e*GH[3:BdacO:kY;f)Ow6nWOqn$2[R`H,Ikd76cu;`OxmR}NPHsiw^/7@8');
define('AUTH_SALT',        'Ul>Vc>TpH?09HAOSE ?Db!)(O /o:w_5>G)S-u(FPP-&PqK~jLr:Pz/3FI}zM9 x');
define('SECURE_AUTH_SALT', '5?sAs#``r5eQ.z4]Vy=.vz|RfsJr!}]P&:#3xk&s#WWk0FyK#13;eFNeZYB>L3E@');
define('LOGGED_IN_SALT',   'CxE6y{:|<G..7}Ts*~^]3*s$T$|8o]9:Gd01%_0~AX)z8qR`If-0VW|GKE(@Ns=V');
define('NONCE_SALT',       'h?Aff+msy7e~_X6GI%0lje^y>:1y@tD@Y%X||FJbV>0t&h6B`3xJ!:)*/AS7R3{h');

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
$table_prefix = 'pf_';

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
define('WP_DEBUG', false);

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if (! defined('ABSPATH')) {
	define('ABSPATH', __DIR__ . '/');
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
// define('WP_ALLOW_REPAIR', true);
