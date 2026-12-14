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
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'i8480162_wp11' );

/** Database username */
define( 'DB_USER', 'i8480162_wp11' );

/** Database password */
define( 'DB_PASSWORD', 'F.sIfvPZhBqtlV2KbPK75' );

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
define('AUTH_KEY',         'I6aviBFwlbsZy3BEKYh4OQuAkb7pG455gTj4jbouUONeDU86I7bL8ks9mTMGDupG');
define('SECURE_AUTH_KEY',  '8PQT5FysMrRFRLytEiA4D3j4V6hxSvN6IJmynC0HT2SA4rBOHdp7iFJxRhhYgB62');
define('LOGGED_IN_KEY',    'rsnl3yRHhjko6IQwFMCECXaxB6iUyLe35FlK4tsDyIUSdT8XTbWQUgT9yjZ7GAkL');
define('NONCE_KEY',        'EHjY3xPLwZgD2USbrdo6D4HCeM5maTYNpBBQbxtjxS2O1c5UXZyoMAIPczPs8OD2');
define('AUTH_SALT',        'GLmDAdPCDTyVNOvGYiMwZ29awH9Z2SsShsmVs3dFRbQKq5sqPyFJ3srHSmQZqy03');
define('SECURE_AUTH_SALT', 'OPOWd3HXMtVRPIKbM9t8YhSaty7b2zUsNvDopaiNemQgdnEVU7JlJyLspXCO8eNa');
define('LOGGED_IN_SALT',   'GbpHLfrFBE5AyD7pE7rKWobDFz6NBwIyOUrZUbRsUG8tIPEVzbO0J0Lzg1k0cttg');
define('NONCE_SALT',       'peXYJJi2Bf3kZvK20TWdLazHYh0tMgR7cDU8NTCZdUbKvsuylravcHYjDK5cnHsI');

/**
 * Other customizations.
 */
define('FS_METHOD','direct');
define('FS_CHMOD_DIR',0755);
define('FS_CHMOD_FILE',0644);
define('WP_TEMP_DIR',dirname(__FILE__).'/wp-content/uploads');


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
  define('WP_HTTP_BLOCK_EXTERNAL', false);

  define('DISABLE_WP_CRON', true); 
  define('WP_MEMORY_LIMIT', '256M');
  define( 'WP_CACHE', true );
  define('WP_ALLOW_REPAIR', true);
  require_once(ABSPATH . 'wp-settings.php');
  add_filter( 'auto_update_plugin', '__return_false' ); 
  add_filter( 'auto_update_theme', '__return_false' ); 
  define( 'WP_AUTO_UPDATE_CORE', 'major' );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
