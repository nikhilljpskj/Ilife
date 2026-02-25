<?php

// Enqueue the child theme stylesheet
function wow_child_enqueue_scripts() {
    wp_enqueue_style(
        'childstyle',
        get_stylesheet_directory_uri() . '/style.css',
        array(),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'wow_child_enqueue_scripts', 11);


// Force all Google Fonts to use HTTPS
function fix_google_fonts_https($url) {
    if (strpos($url, 'fonts.googleapis.com') !== false) {
        $url = str_replace('http://', 'https://', $url);
    }
    return $url;
}
add_filter('style_loader_src', 'fix_google_fonts_https');
add_filter('script_loader_src', 'fix_google_fonts_https');
