<?php
/**
 * header.php
 *
 * The header for the theme.
 */
?>
<!DOCTYPE html>
<!--[if IE 8]> <html <?php language_attributes(); ?> class="ie8"> <![endif]-->
<!--[if !IE]><!--> <html <?php language_attributes(); ?>> <!--<![endif]-->

    <head>
        <meta charset="<?php bloginfo('charset'); ?>">
        
        <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">
        <!-- Mobile Specific Meta -->
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!--[if lt IE 9]>
                <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
        <![endif]-->
        <?php fw_favicon(); ?>
        <?php wp_head(); ?>
    </head>
    <body <?php body_class(); ?>  data-spy="scroll" data-target="#main-navbar">
        <?php fw_prerloader() ?>
        <header>

            <?php
            if (defined("FW")) {
                $menu_class = fw_menu_class();
            } else {
                $menu_class = 'navbar navbar-1 nav-light navbar-default navbar-fixed-top custom-nav';
            }
            ?>

            <nav class="<?php echo esc_attr($menu_class); ?>" id="main-navbar" role="navigation">

                <div class="container">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-collapse">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <?php
                        if (defined("FW")) :
                            $menu_logo = fw_get_db_settings_option('menu_logo');
                            if (!empty($menu_logo)):
                                ?>
                                <a href="<?php echo home_url('/'); ?>" class="navbar-brand top-logo"><img src="<?php echo esc_url($menu_logo['url']); ?>" alt="logo"></a>
                            <?php endif;
                        else:
                            ?>
                            <a href = "<?php echo home_url('/'); ?>" class = "navbar-brand top-logo"><img src = "<?php echo XS_IMAGES . '/logo.png' ?>" alt = "logo"></a>
                        <?php endif;
                        ?>
                    </div> <!--end navbar-header -->

                    <div class = "collapse navbar-collapse" id = "navbar-collapse">

                        <div class="navbar-<?php
                             if (defined("FW")) {
                                 echo fw_get_db_settings_option('menu_postion');
                             } else {
                                 echo 'right';
                             }
                             ?>">
                                 <?php
                                 wp_nav_menu(array(
                                     'menu' => 'primary',
                                     'theme_location' => 'primary',
                                     'depth' => 2,
                                     'container' => 'ul',
                                     'container_class' => '',
                                     'container_id' => '',
                                     'menu_class' => 'nav navbar-nav',
                                     'fallback_cb' => 'wp_bootstrap_navwalker::fallback',
                                     'walker' => new wp_bootstrap_navwalker())
                                 );
                                 ?>
                        </div>
                    </div>  <!--end collapse -->
                </div>  <!--end container -->
            </nav>
        </header>
        <!-- HEADER -->


