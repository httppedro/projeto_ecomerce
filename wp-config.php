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
define( 'DB_NAME', 'woommerce_db' );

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
define( 'AUTH_KEY',         'Kw$O<go5tP(#}daq}@c8&xVNo8_E#= ?FMW?#c3is);U4[fw3C>U:3j~2w1L;VpS' );
define( 'SECURE_AUTH_KEY',  'C}$5`-A E}Mw4_^$G:H^p)ARgKVaK[~]T^aEY!$0`{5tzrbDuKo@kVB9;?sXoGI3' );
define( 'LOGGED_IN_KEY',    '[hjEFa5zS_0n56I0Udt=:t?MFKgkQCz;L$HuE{eZ*KxNuz]0aiQFRw&}S2dcuu74' );
define( 'NONCE_KEY',        'Uf*f.,.JR#nQ03PBKHkq93]m2qE,i;L:Da5dDQ|/TeTr~B3hWCn^&saif_~pFC:?' );
define( 'AUTH_SALT',        '{2B/QSY!,0%tZf|,n9z`!Hf)#ZCa)#;=7EPcWquQ$*G5|.%X,>Uf$dQ1Pwh2cY:[' );
define( 'SECURE_AUTH_SALT', '3XrErwb$8@gIP@FtZiBWN:u~byq YQIRHVUz_<3I$NR5^,Rs%Ka5}NZN&L,H!Rj6' );
define( 'LOGGED_IN_SALT',   '5._;9w7xR=J0:{sZpojJUYZnchmuXh6{jp2Wh*OpZV_QZUfj&hJUXC`F4C8#yP=$' );
define( 'NONCE_SALT',       ',[$#.xrS<F58~<u)Efw>DN8?;69%/f6peEFSzK{Z$Uo{I5bD}|~Y,ged}_0<JjYr' );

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
