<?php

/**
 * Adding hook styles.
 */
add_action('wp_head', '_action_xs_hook_css', 100);

function _action_xs_hook_css() {
    $blog_hero = XS_IMAGES . '/home.jpg';
    $bg_img = $bg_overlay = $hero_overlay = $page_hero = $page_hero_overlay = $footer_bg = $footer_color = $main_color = $preloader = $title_size = $title_line_height = $title_family = $title_style = $title_color = $title_font_style = $title_font_weight = $subtitle_size = $subtitle_family = $subtitle_line_height = $subtitle_style = $subtitle_color = $subtitle_font_style = $subtitle_font_weight = '';
    $global_title_family = $global_title_style = $global_title_font_style = $global_title_font_weight = $global_subtitle_family = $global_subtitle_style = $global_subtitle_font_style = $global_subtitle_font_weight = $global_body_font_family = $global_body_font_style = $global_body_font_font_style = $global_body_font_font_weight = $custom_css = '';
    if (defined('FW')) {

        function _filter_theme_add_hind_google_font($fonts) {
            $fonts['Hind'] = array(
                'family' => 'Hind',
                'variants' => array(
                    300, 400, 500, 600, 700
                ),
            );
            //ksort($fonts);
            return $fonts;
        }

        add_filter('fw_google_fonts', '_filter_theme_add_hind_google_font');

        $styling_group = fw_get_db_settings_option('general_styling_header');
        $main_color = $styling_group['main_color'];

        //home title style
        $home_title_h1 = fw_get_db_settings_option('home_title_h1');
        if ($home_title_h1 != '') {
            $title_size = $home_title_h1['size'];
            $title_line_height = $title_size + 20;
            $title_family = $home_title_h1['family'];
            $title_color = $home_title_h1['color'];
            $title_style = $home_title_h1['style'];

            if ($title_style === 'regular') {
                $title_style = '400';
            }
            if ($title_style == 'italic') {
                $title_style = '400italic';
            }
            $title_font_style = ( strpos($title_style, 'italic') ) ? 'font-style: italic;' : '';
            $title_font_weight = 'font-weight: ' . intval($title_style) . '! important;';
        }
        //home subtitle style
        $home_title_h3 = fw_get_db_settings_option('home_title_h3');
        if ($home_title_h3 != '') {
            $subtitle_size = $home_title_h3['size'];
            $subtitle_line_height = $subtitle_size + 10;
            $subtitle_family = $home_title_h3['family'];
            $subtitle_style = $home_title_h3['style'];
            $subtitle_color = $home_title_h3['color'];

            if ($subtitle_style === 'regular') {
                $subtitle_style = '400';
            }
            if ($subtitle_style == 'italic') {
                $subtitle_style = '400italic';
            }
            $subtitle_font_style = ( strpos($subtitle_style, 'italic') ) ? 'font-style: italic;' : '';
            $subtitle_font_weight = 'font-weight: ' . intval($subtitle_style) . '! important;';
        }



        $home_bg = fw_get_db_settings_option('homepage_bg');
        $bg_overlay = fw_get_db_settings_option('home_overlay');
        $hero_heading = fw_get_db_settings_option('general_posts_header');
        $hero_overlay = $hero_heading['header_overlay_color'];
        $page_hero_heading = fw_get_db_settings_option('general_page_header');
        $page_hero_overlay = $page_hero_heading['header_overlay_color'];

        if ($home_bg['bg_style'] == 'image' && $home_bg['image']['bg_image'] != '') {
            $bg_img = esc_url($home_bg['image']['bg_image']['url']);
        }
        if ($home_bg['bg_style'] == 'canvas' && $home_bg['canvas']['bg_image'] != '') {
            $bg_img = esc_url($home_bg['canvas']['bg_image']['url']);
        }
        if ($home_bg['bg_style'] == 'video' && $home_bg['video']['video_image'] != '') {
            $bg_img = esc_url($home_bg['video']['video_image']['url']);
        }

        if ($hero_heading['header_image'] != '') {
            $blog_hero = esc_url($hero_heading['header_image']['url']);
        }
        if ($page_hero_heading['header_image'] != '') {
            $page_hero = esc_url($page_hero_heading['header_image']['url']);
        }


        //preloader
        $loader = fw_get_db_settings_option('loader');
        if ($loader != '') {
            $preloader = $loader['url'];
        } else {
            $preloader = XS_IMAGES . '/loading.gif';
        }


        //global font
        $global_title = fw_get_db_settings_option('heading_title');
        if ($global_title != '') {
            $global_title_family = $global_title['family'];
            $global_title_style = $global_title['style'];

            if ($global_title_style === 'regular') {
                $global_title_style = '400';
            }
            if ($global_title_style == 'italic') {
                $global_title_style = '400italic';
            }
            $global_title_font_style = ( strpos($global_title_style, 'italic') ) ? 'font-style: italic;' : '';
            $global_title_font_weight = 'font-weight: ' . intval($global_title_style) . ';';
        }


        $global_subtitle = fw_get_db_settings_option('heading_subtitle');
        //fw_print($global);
        if ($global_subtitle != '') {
            $global_subtitle_family = $global_subtitle['family'];
            $global_subtitle_style = $global_subtitle['style'];

            if ($global_subtitle_style === 'regular') {
                $global_subtitle_style = '400';
            }
            if ($global_subtitle_style == 'italic') {
                $global_subtitle_style = '400italic';
            }
            $global_subtitle_font_style = ( strpos($global_subtitle_style, 'italic') ) ? 'font-style: italic;' : '';
            $global_subtitle_font_weight = 'font-weight: ' . intval($global_subtitle_style) . ';';
        }

        $global_body_font = fw_get_db_settings_option('body_font');

        if ($global_body_font != '') {
            $global_body_font_family = $global_body_font['family'];
            $global_body_font_style = $global_body_font['style'];

            if ($global_body_font_style === 'regular') {
                $global_body_font_style = '400';
            }
            if ($global_body_font_style == 'italic') {
                $global_body_font_style = '400italic';
            }
            $global_body_font_font_style = ( strpos($global_body_font_style, 'italic') ) ? 'font-style: italic;' : '';
            $global_body_font_font_weight = 'font-weight: ' . intval($global_body_font_style) . ';';
        }
        //
        //Footer
        $footer_bg = fw_get_db_settings_option('bg_color');
        $footer_color = fw_get_db_settings_option('text_color');


        //custom css
        $custom_css = fw_get_db_settings_option('custom_css');
    }
//a, a:hover, a:active, a:focus {color: $main_color;}
    $output = "<style type='text/css'>"
            . ".home-style {background: url($bg_img) no-repeat center top fixed;-moz-background-size:cover;-moz-background-size:cover;-webkit-background-size:cover;-o-background-size:cover;background-size:cover;width:100%;overflow: hidden;}"
            . ".blog-hero-bg {background: url($blog_hero) no-repeat center center fixed;-moz-background-size:cover;-moz-background-size:cover;-webkit-background-size:cover;-o-background-size:cover;background-size:cover;width:100%;overflow: hidden;}"
            . ".page-hero-bg {background: url($page_hero) no-repeat center center fixed;-moz-background-size:cover;-moz-background-size:cover;-webkit-background-size:cover;-o-background-size:cover;background-size:cover;width:100%;overflow: hidden;}"
            . ".canvas-overlay, .overlay-startup {background-color: $bg_overlay;}"
            . ".blog-hero {background: $hero_overlay;width: 100%;} .page-hero {background: $page_hero_overlay;width: 100%;}"
            . ".home-intro h1, .home-intro-subscribe h1, .home-intro-block h1, .home-intro-app-block  h1, .home-intro-half h1, .home-intro-half-try  h1, #carousel-slider .slider-content h2, .events-countdown h1{ font-family: '$title_family';font-size: $title_size" . "px;color: $title_color;   line-height: $title_line_height" . "px; $title_font_style $title_font_weight}"
            . ".home-intro h3, .home-intro-subscribe h3, .home-intro-block  h3, .home-intro-half h3, .home-intro-app-block  h3, .home-intro-half-try  p, #carousel-slider .slider-content h4, .home-comming-soon h3{font-family: '$subtitle_family';  font-size: $subtitle_size" . "px;color: $subtitle_color;   line-height: $subtitle_line_height" . "px; $subtitle_font_style $subtitle_font_weight}"
            . ".fw-heading h1, .fw-heading h2, .fw-heading h3, .fw-heading h4, .fw-heading h5, .fw-heading h6, h1, h2, h3, h4, h5, h6{font-family: '$global_title_family'; $global_title_font_style $global_title_font_weight}"
            . ".fw-special-subtitle-half, .fw-special-subtitle, .fw-contact-form-description{font-family: '$global_subtitle_family'; $global_subtitle_font_style $global_subtitle_font_weight}"
            . "body{font-family: '$global_body_font_family'; $global_body_font_font_style $global_body_font_font_weight}"
            . ".footer {background: $footer_bg;color: $footer_color} .separator2, .fw-testimonials-title:after{border: 2px solid $main_color;}"
            . ".social-icon li a i {  border: 1px solid $footer_color;color: $footer_color}"
            . ".loaded{width:80px;height:80px;position:absolute;left:50%;top:50%;background-image:url($preloader);background-repeat:no-repeat;background-position:center;-moz-background-size:cover;background-size:cover;margin:-20px 0 0 -20px;}"
            . " a:hover, .fw-divider-special .fw-divider-inner, .fw-quote small a, .fw-shortcode-calendar-wrapper .page-header h3  {color: $main_color;} nav ul li .dropdown-menu li.active a, nav ul li .dropdown-menu li.active a:hover{background: $main_color;}"
            . ".colorstext, nav ul li .dropdown-menu li a:hover, .tweet a:hover,a:hover, a i:hover, .home-social  .list-inline a:hover, .entry-header h1 a, .entry-header h1 {color: $main_color;}
.colorsbg, .separator_wrap::after, .separator_wrap::before, .separator_wrap-left::after,.separator_wrap-left::before{background: $main_color ! important;}.color-overlay-img{background: rgba(26, 198, 255, 0.7);}#carousel-slider .carousel-control i:hover, .separator, .separator-left, .separator-min-height, .home-intro-half-try  p i{background: $main_color;}.btn-primary {background-color: $main_color;border-color: $main_color;} .btn-primary:hover, .btn-primary:focus, .btn-primary.focus, .btn-primary:active, .btn-primary.active, .open>.dropdown-toggle.btn-primary, .btn-primary.disabled , btn-default:hover{color: $main_color;border-color: $main_color; background:transparent;}.btn-default:hover {color: $main_color;background-color: #FFFFFF;border: 1px solid $main_color;}
.nav-light.custom-nav .navbar-nav>.active>a, .nav-light.custom-nav .navbar-nav>.active>a:hover, .nav-light.custom-nav .navbar-nav>.active>a:focus{color:$main_color;}.nav-light.scroll-nav  .navbar-nav>li>a:hover, .nav-light.scroll-nav  .navbar-nav>li>a:focus,.nav-light.custom-nav .navbar-nav>li>a:hover, .nav-light.custom-nav .navbar-nav>li>a:focus{color:$main_color;}.nav-light.scroll-nav .navbar-nav>.active>a, .nav-light.scroll-nav .navbar-nav>.active>a:hover, .nav-light.scroll-nav .navbar-nav>.active>a:focus{color:$main_color;}.nav-dark.custom-nav .navbar-nav>.active>a, .nav-dark.custom-nav .navbar-nav>.active>a:hover, .nav-dark.custom-nav .navbar-nav>.active>a:focus,.nav-dark.scroll-nav .navbar-nav>.active>a, .nav-dark.scroll-nav .navbar-nav>.active>a:hover, .nav-light.scroll-nav .navbar-nav>.active>cuscus{color:$main_color;}.nav-dark.custom-nav .navbar-nav>li>a:hover, .nav-dark.custom-nav .navbar-nav>li>a:focus,.nav-dark.scroll-nav  .navbar-nav>li>a:hover, .nav-dark.scroll-nav  .navbar-nav>li>a:focus{color:$main_color;}.hide-nav-light.navbar .navbar-nav>.active>a, .hide-nav-light.navbar .navbar-nav>.active>a:hover, .hide-nav-light.navbar .navbar-nav>.active>a:focus,.hide-nav-light.navbar .navbar-nav>li>a:hover, .hide-nav-light.navbar  .navbar-nav>li>a:focus{color:$main_color;}.hide-nav-dark.navbar .navbar-nav>.active>a, .hide-nav-dark.navbar .navbar-nav>.active>a:hover, .hide-nav-dark.navbar .navbar-nav>.active>a:focus,.hide-nav-dark.navbar .navbar-nav>li>a:hover, .hide-nav-dark.navbar  .navbar-nav>li>a:focus{color:$main_color;}.fixed-nav.navbar .navbar-nav>.active>a, .fixed-nav.navbar .navbar-nav>.active>a:hover, .fixed-nav.navbar .navbar-nav>.active>a:focus,.fixed-nav.navbar .navbar-nav>li>a:hover, .fixed-nav.navbar  .navbar-nav>li>a:focus{color:$main_color;}.fixed-nav-dark.navbar .navbar-nav>.active>a, .fixed-nav-dark.navbar .navbar-nav>.active>a:hover, .fixed-nav-dark.navbar .navbar-nav>.active>a:focus,.fixed-nav-dark.navbar .navbar-nav>li>a:hover, .fixed-nav-dark.navbar  .navbar-nav>li>a:focus{color:$main_color;}.download-btn:hover {background: rgba(255, 255, 255, 0.95);color: $main_color !important;}
.home-intro-2nd-half-try .try-registration-form input{border-left: 3px solid $main_color}.home-intro-2nd-half-try .try-registration-form input:focus{border:1px solid  $main_color;border-left: 3px solid $main_color;}.home-intro-2nd-half-try .try-registration-form textarea{border-left: 3px solid $main_color;}.home-intro-2nd-half-try .try-registration-form textarea:focus{border:1px solid  $main_color;border-left: 3px solid $main_color;}.service span i, .feature i, .feature-icon i, .event-info-1 i, .event-info-2 i, .events-schedule .event-title, .describe-panel .panel-default>.panel-heading .indicator, .describe-list li i {color: $main_color;}.service:hover span, .feature-icon2 i, .panel-default>.panel-heading, .faqs2.faqs .panel .panel-heading {background: $main_color;}.feature-item:hover .feature-icon2 i{color: $main_color;border: 2px solid $main_color;}.features .feature-items .icon-container i{background: $main_color;box-shadow: 0 0 0 3px $main_color;}.features .feature-items:hover .icon-container i{border: 1px solid $main_color;background: $main_color;}.buy-form .form-control {border-left: 3px solid $main_color;}.subscribe-form3 i {color: $main_color;}.subscribe-form2{background: $main_color ! important;}.price-1 .plan {border: 1px solid $main_color;}.price-1 .plan .title {color: $main_color;}.price-1 .plan .description {border-top: 1px solid $main_color;}.price-2 .plan li.plan-name {background: $main_color;}.price-2  .plan li > strong {color: $main_color;}.pricing2 .top {background: $main_color;}.pricing2 .bottom ul li > span {color: $main_color;}.team-member h5 {color: $main_color;}
.contact-4 i{color: $main_color;}.footer-1 a span:hover,.footer-1-light a span:hover, .fw-shortcode-calendar-wrapper .page-header h3, .btn-group button[data-calendar-nav], .btn-group button[data-calendar-nav*='today'] {color: $main_color !important;}.call-to-action {background: $main_color ! important;}.owl-theme .owl-dots .owl-dot.active span, .owl-theme .owl-dots .owl-dot:hover span {background: $main_color;}.social-btns > a {color: $main_color;}.social-icon li a i:hover {background: $main_color;}.fw-tabs-minimal .nav-tabs > li > a:hover {color: $main_color;}.fw-tabs-minimal .nav-tabs > li.active > a,.fw-tabs-minimal .nav-tabs > li.active > a:hover,.fw-tabs-minimal .nav-tabs > li.active > a:focus {border-bottom: 2px solid $main_color;color: $main_color;}.fw-tabs-left.fw-tabs-minimal .nav-tabs > li.active > a,.fw-tabs-left.fw-tabs-minimal .nav-tabs > li.active > a:hover,.fw-tabs-left.fw-tabs-minimal .nav-tabs > li.active > a:focus {border: none;border-right: 2px solid $main_color;}.fw-team .fw-team-socials a:hover {opacity: 1;color: $main_color;}.fw-testimonials .fw-testimonials-pagination a:hover, .fw-testimonials .fw-testimonials-pagination a.selected {background-color: $main_color;}.fw-testimonials-1 .prev:hover,.fw-testimonials-1 .next:hover {color: $main_color;border-color: $main_color;}.entry-header h1 a{color: $main_color;}.widget_search .search-form input[type='submit'], .widget_search input[type='submit'] {background-color:$main_color;}#sidebar  a:hover, #cal-slide-content a.event-item {color:  $main_color !important;}.reply a {color: $main_color;}.search-forms .search-submit{background-color:$main_color;}
a.button.add_to_cart_button.product_type_simple, .pricing2 .top2 {background: $main_color;}.woocommerce-cart .wc-proceed-to-checkout a.checkout-button, .woocommerce button.button.alt, .woocommerce .cart .button, .woocommerce .cart input.button,.woocommerce input.button, .woocommerce input.button.alt{background: $main_color;}.woocommerce-cart .wc-proceed-to-checkout a:hover.checkout-button, .woocommerce button.button.alt:hover, .woocommerce input.button.alt:hover{background: $main_color;}.woocommerce span.onsale {background-color: $main_color;}.woocommerce div.product p.price, .woocommerce div.product span.price {color: $main_color;}.woocommerce .woocommerce-message, .woocommerce .woocommerce-info {border-top-color: $main_color;}.woocommerce .woocommerce-message:before {color: $main_color;}.woocommerce #respond input#submit, .fw-shortcode-calendar .day-highlight {background: $main_color;}.widget_product_search .search-form input[type='submit'], .widget_product_search input[type='submit'] {background-color:$main_color;}#sidebar .buttons a{background-color:$main_color;}#sidebar .buttons a:hover, .cal-row-fluid.cal-row-head [class*='cal-cell']:hover span{ color:#fff ! important}.cal-day-today, .cal-day-today.event-day {background-color: $main_color ! important; opacity:.6} .cal-month-day.event-day {background: $main_color ! important;color: #fff ! important;}.cal-month-day.event-day span, .cal-month-day.event-day .list-events, .fw-shortcode-calendar .day-highlight a, .cal-week-box .cal-day-today span[data-cal-date], .cal-week-box .cal-day-today.event-day span[data-cal-date]{color: #fff ! important;}[class*='cal-cell']:hover {background-color: $main_color ! important; color: #fff ! important;}.fw-shortcode-calendar .day-highlight{background: $main_color  ! important;}
"
            . "$custom_css"
            . "</style>";
    echo $output;
}

if (defined('FW')) {

    function _filter_theme_add_roboto_google_font($fonts) {
        $fonts['Roboto'] = array(
            'family' => 'Roboto',
            'variants' => array(
                300, 400, 500, 700
            ),
        );
        //ksort($fonts);
        return $fonts;
    }

    add_filter('fw_google_fonts', '_filter_theme_add_roboto_google_font');
}
add_action('wp_footer', '_action_xs_hook_js', 100);

function _action_xs_hook_js() {
    $url = '';
    if (defined('FW')):
        $homepage_style_settings = fw_get_db_settings_option('homepage_style_settings');
        $homepage_style = $homepage_style_settings['homepage_style'];
        $mailchimp = fw_get_db_settings_option('mailchimp');
        if ($mailchimp):
            $url = $mailchimp;
        elseif ($homepage_style == 'home-1'):
            $url = $homepage_style_settings['home-1']['mailchimp'];
        elseif ($homepage_style == 'home-8') :
            $url = $homepage_style_settings['home-8']['mailchimp'];
        else :
            $url = 'http://facebook.us8.list-manage.com/subscribe/post-json?u=85f515a08b87483d03fee7755&id=dff5d2324f';
        endif;


        $styling_group = fw_get_db_settings_option('general_styling_header');
        $main_color = $styling_group['main_color'];

        $return = "var MailChimpUrl = \"" . esc_js($url) . "\";"
                . "var BarColor = \"" . $main_color . "\";";
        echo "<script type='text/javascript'>$return</script>";
    endif;
}
