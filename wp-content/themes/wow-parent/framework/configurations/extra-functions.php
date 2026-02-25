<?php

/**
 * Custom functions that act independently of the theme templates
 *
 * Eventually, some of the functionality here could be replaced by core features
 *
 * @package _xs
 */
function xs_main($id, $name = true) {
    if (function_exists('icl_object_id')) {
        $id = icl_object_id($id, 'page', true, 'en');
    }

    if ($name === true) {
        $post = get_post($id);
        return $post->post_name;
    } else {
        return $id;
    }
}

function xs_get_post_meta($id, $needle) {
    $data = get_post_meta($id, 'fw_options');
    if (is_array($data) && isset($data[0]['page_sections'])) {
        $data = $data[0]['page_sections'];

        if (is_array($data)) {
            return seekKey($data, $needle);
        }
    }
}

function seekKey($haystack, $needle) {
    foreach ($haystack as $key => $value) {

        if ($key == $needle) {
            return $value;
        } elseif (is_array($value)) {
            return seekKey($value, $needle);
        }
    }
}

//btn function

if (!function_exists('fw_theme_button_class')) :

    function fw_theme_button_class($style) {
        /**
         * Display specific class for buttons - depends on theme
         */
        if ($style == 'default') {
            echo 'default';
        } elseif ($style == 'primary') {
            echo 'primary';
        } elseif ($style == 'download') {
            echo 'default download-btn';
        } else {
            echo 'default';
        }
    }

endif;



//wpml compatitible 
if (!function_exists('fw_theme_translate')) :

    function fw_theme_translate($content) {
        /**
         * Return the content for translations plugins
         * @param string $content
         */
        $content = html_entity_decode($content, ENT_QUOTES, 'UTF-8');

        if (function_exists('icl_object_id') && strpos($content, 'wpml_translate') == true) {
            $content = do_shortcode($content);
        } elseif (function_exists('qtrans_useCurrentLanguageIfNotFoundUseDefaultLanguage')) {
            $content = qtrans_useCurrentLanguageIfNotFoundUseDefaultLanguage($content);
        }

        return $content;
    }

endif;




// term
if (!function_exists('fw_get_category_term_list')) :

    function fw_get_category_term_list() {
        /**
         * Return array of categories
         */
        $taxonomy = 'category';
        $args = array(
            'hide_empty' => true,
        );

        $terms = get_terms($taxonomy, $args);
        $result = array();
        $result[0] = __('All Categories', 'fw');

        if (!empty($terms))
            foreach ($terms as $term) {
                $result[$term->term_id] = $term->name;
            }
        return $result;
    }

endif;



if (!function_exists('blog_hero_heading')) :

    function blog_hero_heading() {
        $heading = '';
        if (defined('FW')) {
            $hero_heading = fw_get_db_settings_option('general_posts_header');
            $heading = $hero_heading['header_title'];
        }
        ?>
        <div class="blog-hero-bg">
            <div class="blog-hero">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-8 col-sm-offset-2">
                            <h1 class="text-center  white-text"><?php echo esc_attr($heading); ?></h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

endif;

if (!function_exists('page_hero_heading')) :

    function page_hero_heading() {
        $heading = '';
        if (defined('FW')) {
            $hero_heading = fw_get_db_settings_option('general_page_header');
            $heading = $hero_heading['header_title'];
        }
        ?>
        <div class="blog-hero-bg">
            <div class="blog-hero">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-8 col-sm-offset-2">
                            <h1 class="text-center  white-text"><?php echo esc_attr($heading); ?></h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

endif;

//google font
if (!function_exists('_action_theme_process_google_fonts')) {

    function _action_theme_process_google_fonts() {
        $include_from_google = array();
        $google_fonts = fw_get_google_fonts();

        $home_title_h1 = fw_get_db_settings_option('home_title_h1');
        $home_title_h3 = fw_get_db_settings_option('home_title_h3');
        $heading_title = fw_get_db_settings_option('heading_title');
        $heading_subtitle = fw_get_db_settings_option('heading_subtitle');
        $body_font = fw_get_db_settings_option('body_font');

        // if is google font
        if (isset($google_fonts[$home_title_h1['family']])) {
            $include_from_google[$home_title_h1['family']] = $google_fonts[$home_title_h1['family']];
        }

        if (isset($google_fonts[$home_title_h3['family']])) {
            $include_from_google[$home_title_h3['family']] = $google_fonts[$home_title_h3['family']];
        }
        if (isset($google_fonts[$heading_title['family']])) {
            $include_from_google[$heading_title['family']] = $google_fonts[$heading_title['family']];
        }
        if (isset($google_fonts[$heading_subtitle['family']])) {
            $include_from_google[$heading_subtitle['family']] = $google_fonts[$heading_subtitle['family']];
        }
        if (isset($google_fonts[$body_font['family']])) {
            $include_from_google[$body_font['family']] = $google_fonts[$body_font['family']];
        }

        $google_fonts_links = fw_theme_get_remote_fonts($include_from_google);
        // set a option in db for save google fonts link
        update_option('fw_theme_google_fonts_link', $google_fonts_links);
    }

    add_action('fw_settings_form_saved', '_action_theme_process_google_fonts', 999, 2);
}

if (!function_exists('fw_theme_get_remote_fonts')) :

    function fw_theme_get_remote_fonts($include_from_google) {
        /**
         * Get remote fonts
         * @param array $include_from_google
         */
        if (!sizeof($include_from_google)) {
            return '';
        }

        $html = "<link href='https://fonts.googleapis.com/css?family=";

        foreach ($include_from_google as $font => $styles) {
            $html .= str_replace(' ', '+', $font) . ':' . implode(',', $styles['variants']) . '|';
        }

        $html = substr($html, 0, - 1);
        $html .= "' rel='stylesheet' type='text/css'>";

        return $html;
    }

endif;

if (!function_exists('_action_theme_print_google_fonts_link')) :

    function _action_theme_print_google_fonts_link() {
        /**
         * Print google fonts link
         */
        $google_fonts_link = get_option('fw_theme_google_fonts_link', '');
        if ($google_fonts_link != '') {
            echo $google_fonts_link;
        }
    }

    add_action('wp_head', '_action_theme_print_google_fonts_link');
endif;

//end goole font
//last menu 

if (class_exists('woocommerce')) {

    function add_last_nav_item($items) {

        return $items .= '<li class="visible-md visible-lg">
                        <a href="' . esc_url(WC()->cart->get_cart_url()) . '"><i class=" fa fa-shopping-cart"></i></a>

                </li>';
    }

    add_filter('wp_nav_menu_items', 'add_last_nav_item');
}


if (!function_exists('fw_favicon')) :

    function fw_favicon($return = false) {
        /**
         * Display theme favicon
         */
        if (!defined('FW')) {
            return;
        }

        $favicon = fw_get_db_settings_option('favicon');
        if ($return) {
            return $favicon['url'];
        } else {
            if (!empty($favicon)) :
                ?>
                <link rel="icon" type="image/png" href="<?php echo esc_url($favicon['url']); ?>">
                <?php
            endif;
        }
    }

endif;
if (!function_exists('fw_prerloader')) :

    function fw_prerloader() {
        if (defined("FW")):
            ?>
            <div class="preloader">
                <div class="loaded">&nbsp;</div>
            </div>
            <?php
        endif;
    }

endif;


if (!function_exists('fw_menu_class')) :

    function fw_menu_class() {

        $menu_style = fw_get_db_settings_option('menu_style');
        if (fw_get_db_settings_option('theme_layout') == 'layout-1'):
            if ($menu_style == 'menu-1'):
                $menu_class = 'navbar navbar-1 nav-light navbar-default navbar-fixed-top custom-nav';
            elseif ($menu_style == 'menu-2') :
                $menu_class = 'navbar fixed-nav navbar-default  navbar-fixed-top';
            elseif ($menu_style == 'menu-3') :
                $menu_class = 'navbar fixed-nav hide-scroll-nav navbar-default  navbar-fixed-top';
            elseif ($menu_style == 'menu-4') :
                $menu_class = 'navbar fixed-nav hide-nav navbar-default  navbar-fixed-top';

            endif;
        else:
            if ($menu_style == 'menu-1'):
                $menu_class = 'navbar navbar-1 nav-dark navbar-inverse navbar-fixed-top custom-nav';
            elseif ($menu_style == 'menu-2') :
                $menu_class = 'navbar fixed-nav-dark navbar-inverse  navbar-fixed-top';
            elseif ($menu_style == 'menu-3') :
                $menu_class = 'navbar hide-scroll-nav fixed-nav-dark navbar-inverse  navbar-fixed-top';
            elseif ($menu_style == 'menu-3') :
                $menu_class = 'navbar hide-nav fixed-nav-dark navbar-inverse  navbar-fixed-top';

            endif;
        endif;
        return $menu_class;
    }



endif;



