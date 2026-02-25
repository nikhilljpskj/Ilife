<?php
if (!defined('ABSPATH'))
    die('Direct access forbidden.');
/** --------------------------------------
 * ** REGISTERING THEME ASSETS
 * ** ------------------------------------ */

/**
 * Enqueue scripts.
 */
function _action_xs_scripts() {

    if (!is_admin()) {
        // wp_enqueue_script() syntax, $handle, $src, $deps, $version, $in_footer(boolean)
        // load Modernizr
        wp_enqueue_script('xs-modernizr.min.js', XS_SCRIPTS . '/vendor/modernizr-2.6.2.min.js', array('jquery'), XS_VERSION, true);

        // load wordpress jquery
        wp_enqueue_script('jquery');
        wp_enqueue_script('xs-bootstrap.min.js', XS_SCRIPTS . '/bootstrap.min.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-jquery-contact.js', XS_SCRIPTS . '/jquery-contact.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-jquery-one-page-nav.js', XS_SCRIPTS . '/jquery-one-page-nav.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-jquery.ajaxchimp.min.js', XS_SCRIPTS . '/jquery.ajaxchimp.min.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-jquery.fitvids.js', XS_SCRIPTS . '/jquery.fitvids.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-jquery.localScroll.min.js', XS_SCRIPTS . '/jquery.localScroll.min.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-jquery.mb.YTPlayer.min.js', XS_SCRIPTS . '/jquery.mb.YTPlayer.min.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-jquery.parallax-1.1.3.js', XS_SCRIPTS . '/jquery.parallax-1.1.3.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-jquery.scrollTo.min.js', XS_SCRIPTS . '/jquery.scrollTo.min.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-jquery.share.js', XS_SCRIPTS . '/jquery.share.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-jquery.wow.min.js', XS_SCRIPTS . '/jquery.wow.min.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-nivo-lightbox.min.js', XS_SCRIPTS . '/nivo-lightbox.min.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-owl.carousel.min.js', XS_SCRIPTS . '/owl.carousel.min.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-plugins.js', XS_SCRIPTS . '/plugins.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-easypiechart.js', XS_SCRIPTS . '/jquery.easypiechart.min.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-appear.js', XS_SCRIPTS . '/jquery.appear.js', array('xs-easypiechart.js'), XS_VERSION, true);
        wp_enqueue_script('xs-easing.js', XS_SCRIPTS . '/jquery.easing.min.js', array('xs-easypiechart.js'), XS_VERSION, true);
        wp_enqueue_script('xs-counterup.js', XS_SCRIPTS . '/jquery.counterup.min.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-waypoints.js', XS_SCRIPTS . '/waypoints.min.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-smoothscroll.js', XS_SCRIPTS . '/smoothscroll.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-countdown.js', XS_SCRIPTS . '/jquery.countdown.min.js', array('jquery'), XS_VERSION, true);
        wp_enqueue_script('xs-form-helpers.js', XS_SCRIPTS . '/fw-form-helpers.js', array('jquery'), XS_VERSION, true);
        if (defined('FW')) {
            $home_bg = fw_get_db_settings_option('homepage_bg');
            $canvas = $home_bg['canvas']['canvas_style'];
            $surface_style = $home_bg['surface']['surface_style'];
            //added for slider
            $homepage_style_settings = fw_get_db_settings_option('homepage_style_settings');
            $homepage_style = $homepage_style_settings['homepage_style'];

            if ($home_bg['bg_style'] == 'canvas' && $canvas == 'box' && $homepage_style != 'slider' && $homepage_style != 'home-5') {
                wp_enqueue_script('xs-canvas1.js', XS_SCRIPTS . '/canvas/canvas1.js', array('jquery'), XS_VERSION, true);
            }
            if ($home_bg['bg_style'] == 'canvas' && $canvas == 'particle' && $homepage_style != 'slider' && $homepage_style != 'home-5') {
                wp_enqueue_script('xs-canvas2.js', XS_SCRIPTS . '/canvas/canvas2.js', array('jquery'), XS_VERSION, true);
            }
            if ($home_bg['bg_style'] == 'canvas' && $canvas == 'bubble' && $homepage_style != 'slider' && $homepage_style != 'home-5') {
                wp_enqueue_script('xs-canvas3.js', XS_SCRIPTS . '/canvas/canvas3.js', array('jquery'), XS_VERSION, true);
            }
            if ($home_bg['bg_style'] == 'surface' && $surface_style == 'blue' && $homepage_style != 'slider' && $homepage_style != 'home-5') {
                wp_enqueue_script('xs-surface.js', XS_SCRIPTS . '/canvas/surface.js', array('jquery'), XS_VERSION, true);
                wp_enqueue_script('xs-surface1.js', XS_SCRIPTS . '/canvas/surface1.js', array('jquery'), XS_VERSION, true);
            }
            if ($home_bg['bg_style'] == 'surface' && $surface_style == 'red' && $homepage_style != 'slider' && $homepage_style != 'home-5') {
                wp_enqueue_script('xs-surface.js', XS_SCRIPTS . '/canvas/surface.js', array('jquery'), XS_VERSION, true);
                wp_enqueue_script('xs-surface2.js', XS_SCRIPTS . '/canvas/surface2.js', array('jquery'), XS_VERSION, true);
            }
            wp_enqueue_script('xs-main.js', XS_SCRIPTS . '/main.js', array('jquery'), XS_VERSION, true);
        }
        // Load Wordpress Comment js
        if (is_singular() && comments_open() && get_option('thread_comments')) {
            wp_enqueue_script('comment-reply');
        }
    }
}

add_action('wp_enqueue_scripts', '_action_xs_scripts');

/**
 * Enqueue styles.
 */
function _action_xs_styles() {

    if (!is_admin()) {
        wp_enqueue_style('xs', get_stylesheet_uri());

        wp_enqueue_style('xs-normalize.css', XS_CSS . '/normalize.css', null, XS_VERSION);
        wp_enqueue_style('xs-ytplayer.css', XS_CSS . '/ytplayer.css', null, XS_VERSION);
        wp_enqueue_style('xs-main.css', XS_CSS . '/main.css', null, XS_VERSION);
        wp_enqueue_style('xs-bootstrap.min.css', XS_CSS . '/bootstrap.min.css', null, XS_VERSION);
        wp_enqueue_style('xs-nivo-lightbox.css', XS_CSS . '/nivo-lightbox.css', null, XS_VERSION);
        wp_enqueue_style('xs-nivo-default.css', XS_CSS . '/themes/default/default.css', null, XS_VERSION);
        wp_enqueue_style('xs-animate.min.css', XS_CSS . '/animate.min.css', null, XS_VERSION);
        wp_enqueue_style('xs-font-awesome.min.css', XS_CSS . '/font-awesome.min.css', null, XS_VERSION);
        wp_enqueue_style('xs-owl.carousel.css', XS_CSS . '/owl.carousel.css', null, XS_VERSION);
        wp_enqueue_style('xs-carousel-slider.css', XS_CSS . '/carousel-slider.css', null, XS_VERSION); //is slider
        // wp_enqueue_style('xs-jquery.share.css', XS_CSS . '/jquery.share.css', null, XS_VERSION);
        wp_enqueue_style('xs-blog.css', XS_CSS . '/blog.css', null, XS_VERSION);
        wp_enqueue_style('xs-countdown.css', XS_CSS . '/jquery.countdown.css', null, XS_VERSION);
        wp_enqueue_style('xs-style.css', XS_CSS . '/style.css', null, XS_VERSION);
        if (defined('FW')) {
            if (fw_get_db_settings_option('theme_layout') == 'layout-2'):
                wp_enqueue_style('xs-dark.css', XS_CSS . '/dark.css', null, XS_VERSION);
            endif;
        }
        wp_enqueue_style('xs-responsive.css', XS_CSS . '/responsive.css', null, XS_VERSION);
    }
}

add_action('wp_enqueue_scripts', '_action_xs_styles');

//admin load

function _action_xs_admin_scripts() {
    wp_enqueue_style('xs-theme.css', XS_CSS . '/theme-admin.css', null, XS_VERSION);
}
add_action('admin_enqueue_scripts', '_action_xs_admin_scripts');


