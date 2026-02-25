<?php
/**
 * functions.php
 *
 * The theme's functions and definitions.
 */
/**
 * 1.0 - Define constants. Current Version number & Theme Name.
 */
define('XS_THEME', 'wow');
define('XS_VERSION', '1.0.0');
define('XS_THEMEROOT', get_template_directory_uri());
define('XS_IMAGES', XS_THEMEROOT . '/assets/images');
define('XS_CSS', XS_THEMEROOT . '/assets/css');
define('XS_SCRIPTS', XS_THEMEROOT . '/assets/js');
define('XS_SCRIPTSPHP', XS_THEMEROOT . '/assets/php');
define('XS_FRAMEWORK', get_template_directory() . '/framework');






/**
 * ----------------------------------------------------------------------------------------
 * 3.0 - Set up the content width value based on the theme's design.
 * ----------------------------------------------------------------------------------------
 */
if (!isset($content_width)) {
    $content_width = 800;
}

/**
 * XS Framework only works in WordPress 4.1 or later.
 */
if (version_compare($GLOBALS['wp_version'], '4.1-alpha', '<')) {
    require get_template_directory() . '/inc/back-compat.php';
}





/**
 * ----------------------------------------------------------------------------------------
 * 4.0 - Set up theme default and register various supported features.
 * ----------------------------------------------------------------------------------------
 */
if (!function_exists('xs_setup')) {

    function xs_setup() {
        /**
         * Make the theme available for translation.
         */
        $lang_dir = XS_THEMEROOT . '/languages';
        load_theme_textdomain('fw', $lang_dir);

        /**
         * Add support for post formats.
         */
        add_theme_support('post-formats', array()
        );

        /**
         * Add support for automatic feed links.
         */
        add_theme_support('automatic-feed-links');

        /*
         * Let WordPress manage the document title.
         * By adding theme support, we declare that this theme does not use a
         * hard-coded <title> tag in the document head, and expect WordPress to
         * provide it for us.
         */
        add_theme_support('title-tag');


        /**
         * Add support for post thumbnails.
         */
        add_theme_support('post-thumbnails');
        set_post_thumbnail_size(770, 335, array('center', 'center')); // Hard crop center center
        add_image_size('blog-thumb', 770, 335, TRUE);
        add_image_size('recent', 360, 200, TRUE);


        /* extra theme supports */
        add_theme_support('custom-header');
        add_editor_style('editor-style.css');

        /**
         * Register nav menus.
         */
        register_nav_menus(
                array(
                    'primary' => __('Main Menu', 'fw')
                )
        );
        /*
         * Switch default core markup for search form, comment form, and comments
         * to output valid HTML5.
         */
        add_theme_support('html5', array(
            'search-form', 'comment-form', 'comment-list', 'gallery', 'caption'
        ));




        // Set up the WordPress core custom background feature.
        add_theme_support('custom-background', apply_filters('xs_custom_background_args', array(
            'default-color' => 'ffffff',
            'default-image' => ''
        )));
        
        // Theme support woocommerce 
        add_theme_support( 'woocommerce' );

    }

    add_action('after_setup_theme', 'xs_setup');
}






/**
 * ----------------------------------------------------------------------------------------
 * 7.0 - Register the widget areas.
 * ----------------------------------------------------------------------------------------
 */
if (!function_exists('xs_widget_init')) {

    function xs_widget_init() {
        if (function_exists('register_sidebar')) {
            register_sidebar(
                    array(
                        'name' => __('Main Widget Area', 'fw'),
                        'id' => 'sidebar-1',
                        'description' => __('Appears on posts and pages.', 'fw'),
                        'before_widget' => '<div id="%1$s" class="widget %2$s">',
                        'after_widget' => '</div> <!-- end widget -->',
                        'before_title' => '<h5 class="widget-title">',
                        'after_title' => '</h5>',
                    )
            );
        
            register_sidebar(
                    array(
                        'name' => __('Woocommerce', 'fw'),
                        'id' => 'sidebar-2',
                        'description' => __('Appears on woocommerce.', 'fw'),
                        'before_widget' => '<div id="%1$s" class="widget %2$s">',
                        'after_widget' => '</div> <!-- end widget -->',
                        'before_title' => '<h5 class="widget-title">',
                        'after_title' => '</h5>',
                    )
            );
            register_sidebar(
                    array(
                        'name' => __('Widget area shortcode', 'fw'),
                        'id' => 'sidebar-3',
                        'description' => __('Appears on Page widget area shortcode.', 'fw'),
                        'before_widget' => '<div id="%1$s" class="widget %2$s">',
                        'after_widget' => '</div> <!-- end widget -->',
                        'before_title' => '<h5 class="widget-title">',
                        'after_title' => '</h5>',
                    )
            );
        }
    }

    add_action('widgets_init', 'xs_widget_init');
}






/**
 * ----------------------------------------------------------------------------------------
 * INCLUDING FRAMEWORK & NECESSARY FILES
 * ----------------------------------------------------------------------------------------
 */
/**
 * Loads Theme Framework ()
 */
require( XS_FRAMEWORK . '/configurations/tgm-required-plugins.php' );


/** ----------------------------------------------------------------------------
 * ** INCLUDING ENQUEUE FILES
 * ** -------------------------------------------------------------------------- */
/**
 * enqueue dynamic inline scripts
 */
require( XS_FRAMEWORK . '/configurations/enqueue.php' );
require( XS_FRAMEWORK . '/configurations/enqueue-inline.php' );


/**
 * WP Walker-menu
 */
require_once( XS_FRAMEWORK . '/components/walker-menu/wp_bootstrap_navwalker.php' );


/**
 * Custom functions that act independently.
 */
require ( XS_FRAMEWORK . '/configurations/extra-functions.php' );


/**
 * Custom functions that act independently.
 */
require ( XS_FRAMEWORK . '/configurations/template-tags.php' );


