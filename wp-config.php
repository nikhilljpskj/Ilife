<?php
define('WP_CACHE', TRUE);
/**
 * The base configurations of the WordPress.
 *
 * This file has the following configurations: MySQL settings, Table Prefix,
 * Secret Keys, and ABSPATH. You can find more information by visiting
 * {@link https://codex.wordpress.org/Editing_wp-config.php Editing wp-config.php}
 * Codex page. You can get the MySQL settings from your web host.
 *
 * This file is used by the wp-config.php creation script during the
 * installation. You don't have to use the web site, you can just copy this file
 * to "wp-config.php" and fill in the values.
 *
 * @package WordPress
 */
// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'wp_suocr');
/** MySQL database username */
define('DB_USER', 'root');
/** MySQL database password */
define('DB_PASSWORD', '');
/** MySQL hostname */
define('DB_HOST', 'localhost');
/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');
/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');
/** Disable Automatic Updates. */
define( 'AUTOMATIC_UPDATER_DISABLED', true );
/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         '*O!=DJhZ]#@e+J}7+j%*FfF)HG_;ucQ$s^G6s4pq^`(6G%Gq@&YDF-.m,+2<l;/M');
define('SECURE_AUTH_KEY',  '^[u$V1TX^g)k`flR]s!/E}#$;j:SMLSB@38E~9?j`2N<aA-=MW6o%`b6[Vl.]qPX');
define('LOGGED_IN_KEY',    '|8S`2,=b#eS;E7A3}4+$>-)-#.7|rAp5-C7a$z4#&:2V#1UIla9g4p_<A5p 9/,M');
define('NONCE_KEY',        '8lysiXv_oMDcGR@|8QZL.pIq- rT0qC|0Px:(g+U|]i@PrL`u2{#>uK-Z^zbsPX{');
define('AUTH_SALT',        '0Oc-#+Rtwx##_e>8]%h(u5`-?TAcm$!PNq%JR}wCnJ!{a{GMX6%N*-41|{-aO |;');
define('SECURE_AUTH_SALT', '*z-MEFbUx%Kv= o+*/%VhL)ZBLbA3vH2ODtY?N-U}K+@:BrA>b9S#|G<|g|bkiyO');
define('LOGGED_IN_SALT',   'vNEu|tF&`s%Op?Qt(02vw[-jzz++Z#H?;C@]!X+?NN>1%*wij]>cTf!3nt1:7qFP');
define('NONCE_SALT',       'RlC~q_wcn* +#wm|-^keZ9mc2F,2T{PTtjL.k9L|63m6OAjt]s>+}-bp2~^Y}!TT');
/**#@-*/
/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each a unique
 * prefix. Only numbers, letters, and underscores please!
 */
$table_prefix  = 'im_';
/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 */
 
// define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', true);
define('WP_DEBUG', true);
/* That's all, stop editing! Happy blogging. */
/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');
/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
