<?php
/**
 * The template used for displaying page content in page.php
 *
 * @package _spx
 */
?>

<?php
if (defined('FW')) {
    $title = fw_get_db_settings_option('home_title');
    $subtitle = fw_get_db_settings_option('home_subtitle');
    $home_logo = fw_get_db_settings_option('home_logo');
    $home_button = fw_get_db_settings_option('home_button');
    $home_bg = fw_get_db_settings_option('homepage_bg');
    $bg_img = $bgimg = $surface_style = $canvas = $video_link = $icon = '';

    if ($home_bg['bg_style'] == 'video') :
        $video_link = $home_bg['video']['video_link'];
    endif;


    $homepage_style_settings = fw_get_db_settings_option('homepage_style_settings');
    $homepage_style = $homepage_style_settings['homepage_style'];




    if ($home_bg['bg_style'] == 'surface') {
        $home_class = 'surface';
        $display_canvas = '<div id="surface"></div>';
        $overlay_class = 'surface-overlay';
    } elseif ($home_bg['bg_style'] == 'canvas') {
        $home_class = 'home-style';
        $display_canvas = '<canvas id="canvas"></canvas>';
        $overlay_class = 'canvas-overlay';
    } else {
        $home_class = 'home-style';
        $display_canvas = '';
        $overlay_class = 'overlay-startup';
    }


    if ($video_link):
        ?>
        <div id="P1" class="player" 
             data-property="{videoURL:'<?php echo esc_url($video_link) ?>',containment:'.home-style',startAt:0,mute:true,autoPlay:true,loop:true,opacity:1, showControls:false, optimizeDisplay:true}">
        </div>
    <?php endif; ?>
    <?php if ($homepage_style == 'home-1'): ?>

        <section id="home" class="<?php echo  $home_class; ?>"  >

            <?php echo  $display_canvas; ?>
            <div class="<?php echo  $overlay_class; ?>">

                <div class="container">
                    <div class="row">
                        <div class="col-md-10 col-md-offset-1">
                            <div class="home-intro-subscribe">
                                <!--Header text -->
                                <?php if ($title): ?>
                                    <h1><?php echo sprintf(__(esc_attr($title), 'fw'), '<strong>', '</strong>') ?></h1>
                                    <?php
                                endif;
                                if ($subtitle) :
                                    ?>
                                    <h3><?php echo esc_attr($subtitle); ?></h3>
                                <?php endif; ?>

                                <div class=" home-subscribe center-block">
                                    <form id="mailchimp-home" class="subscription-form mailchimp form-inline" role="form" >
                                        <h6 class="subscription-success"></h6>
                                        <h6 class="subscription-error"></h6>
                                        <input type="email" name="email" id="subscriber-email" placeholder="Your Email" class="form-control subscribe-input input-lg">
                                        <button type="submit" id="subscribe-button" class="btn btn-primary btn-lg"><?php _e('GET STARTED', 'fw') ?></button>
                                    </form>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="clear"></div>
        </section>

    <?php elseif ($homepage_style == 'home-2'): ?>

        <section id="home" class="<?php echo  $home_class; ?>">

            <?php echo  $display_canvas; ?>
            <div class="<?php echo  $overlay_class; ?>">

                <div class="container">
                    <div class="row">
                        <div class ="col-sm-6">
                            <div class="home-intro-half st-2nd-half">


                                <?php if (!empty($home_logo)): ?>
                                    <div class="body-logo">
                                        <img src="<?php echo esc_url($home_logo['url']) ?>" alt="<?php bloginfo('name') ?>">
                                    </div>
                                <?php endif; ?>

                                <!--Header text -->
                                <?php if ($title): ?>
                                    <h1><?php echo sprintf(__(esc_attr($title), 'fw'), '<strong>', '</strong>') ?></h1>
                                    <?php
                                endif;
                                if ($subtitle) :
                                    ?>
                                    <h3><?php echo esc_attr($subtitle); ?></h3>
                                <?php endif; ?>
                                </h3>

                                <!--DOWNLOAD BUTTON -->
                                <div class="download-button">
                                    <?php
                                    foreach ($home_button as $btn) :
                                        if ($btn['icon'] != '') {
                                            $icon_position = $btn['icon_position'];
                                            $icon = '<i class="' . $icon_position . ' ' . esc_attr($btn['icon']) . '"></i>';
                                        }
                                        ?>
                                        <a href="<?php echo esc_url($btn['btn_link']); ?>" target="<?php echo esc_attr($btn['btn_target']); ?>"  title="<?php echo esc_attr($btn['btn_label']); ?>">
                                            <div  class="btn btn-<?php fw_theme_button_class($btn['btn_style']); ?> btn-lg "><?php echo  $icon; ?> <?php echo esc_attr($btn['btn_label']); ?></div>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                        </div>
                        <div class = "col-sm-6">
                            <div class="home-intro-2nd-half st-half">
                                <?php
                                $side_image = $homepage_style_settings['home-2']['side_image'];
                                if (!empty($side_image)) :
                                    ?>
                                    <img src="<?php echo esc_url($side_image['url']); ?>" alt = "<?php bloginfo('name') ?>" />
                                <?php endif; ?>
                            </div>
                        </div>


                    </div>
                </div>
            </div>



        </section>
    <?php elseif ($homepage_style == 'home-3'): ?>
        <section id="home" class="<?php echo  $home_class; ?>">

            <?php echo  $display_canvas; ?>
            <div class="<?php echo  $overlay_class; ?>">

                <div class="container">
                    <div class="row">

                        <div class="col-md-10 col-md-offset-1">
                            <div class="home-intro-block logo-intro">
                                <!--Header logo-->
                                <div class="body-logo">
                                    <?php if ($home_logo): ?>
                                        <img src="<?php echo esc_url($home_logo['url']) ?>" alt="<?php bloginfo('name') ?>">
                                    <?php endif; ?>
                                </div>

                                <?php if ($title): ?>
                                    <h1><?php echo sprintf(__(esc_attr($title), 'fw'), '<strong>', '</strong>') ?></h1>
                                    <?php
                                endif;
                                if ($subtitle) :
                                    ?>
                                    <h3><?php echo esc_attr($subtitle); ?></h3>
                                <?php endif; ?>


                                <!--DOWNLOAD BUTTON -->
                                <div class="download-button">
                                    <?php
                                    foreach ($home_button as $btn) :
                                        if ($btn['icon'] != '') {
                                            $icon_position = $btn['icon_position'];
                                            $icon = '<i class="' . $icon_position . ' ' . esc_attr($btn['icon']) . '"></i>';
                                        }
                                        ?>
                                        <a href="<?php echo esc_url($btn['btn_link']); ?>" target="<?php echo esc_attr($btn['btn_target']); ?>"  title="<?php echo esc_attr($btn['btn_label']); ?>">
                                            <div  class="btn btn-<?php fw_theme_button_class($btn['btn_style']); ?> btn-lg "><?php echo  $icon; ?> <?php echo esc_attr($btn['btn_label']); ?></div>
                                        </a>
                                    <?php endforeach; ?>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>


    <?php elseif ($homepage_style == 'home-4'): ?>
        <section id="home" class="<?php echo  $home_class; ?>">

            <?php echo  $display_canvas; ?>
            <div class="<?php echo  $overlay_class; ?>">

                <div class="container">
                    <div class="row">
                        <div class="col-sm-7">
                            <div class="home-intro-half-try">

                                <div class="body-logo">
                                    <?php if ($home_logo): ?>
                                        <img src="<?php echo esc_url($home_logo['url']) ?>" alt="<?php bloginfo('name') ?>">
                                    <?php endif; ?>
                                </div>
                                <!--Header text -->
                                <?php if ($title): ?>
                                    <h1><?php echo sprintf(__(esc_attr($title), 'fw'), '<strong>', '</strong>') ?></h1>
                                    <?php
                                endif;
                                if ($subtitle) :
                                    ?>
                                    <p><?php echo esc_attr($subtitle); ?></p>
                                <?php endif; ?>
                                <!--DOWNLOAD BUTTON -->
                                <div class="download-button">
                                    <?php
                                    foreach ($home_button as $btn) :
                                        if ($btn['icon'] != '') {
                                            $icon_position = $btn['icon_position'];
                                            $icon = '<i class="' . $icon_position . ' ' . esc_attr($btn['icon']) . '"></i>';
                                        }
                                        ?>
                                        <a href="<?php echo esc_url($btn['btn_link']); ?>" target="<?php echo esc_attr($btn['btn_target']); ?>"  title="<?php echo esc_attr($btn['btn_label']); ?>">
                                            <div  class="btn btn-<?php fw_theme_button_class($btn['btn_style']); ?> btn-lg "><?php echo  $icon; ?> <?php echo esc_attr($btn['btn_label']); ?></div>
                                        </a>
                                    <?php endforeach; ?>

                                </div>

                            </div>
                        </div>
                        <?php $form = $homepage_style_settings['home-4']; ?>
                        <div class="col-sm-5">
                            <div class="home-intro-2nd-half-try">
                                <div class="try-registration-form">

                                    <h3><?php echo  $form['title'] ?></h3>

                                    <div id="message"></div>

                                    <form method="post" action="<?php echo XS_SCRIPTSPHP . '/callback.php' ?>" class="try-form" id="register" role="form">
                                        <input class="form-control" id="name" type="text" name="name" placeholder="<?php _e('Your Name', 'fw') ?>">
                                        <input class="form-control" id="email" type="email" name="email" placeholder="<?php _e('Your Email', 'fw') ?>">
                                        <input class="form-control" id="number" type="number" name="number" placeholder="<?php _e('Phone Number', 'fw') ?>">
                                        <button class="btn btn-primary btn-lg center-block" type="submit" id="submit" name="submit" data-loading-text="Loading..." ><?php echo  $form['button_text'] ?></button>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php elseif ($homepage_style == 'home-5'): ?>
        <section id="home" class="home-style">
            <div class="overlay-startup">
                <div class="container">
                    <div class="row">
                        <div class="col-md-10 col-md-offset-1">
                            <div class="home-intro-app-block">
                                <!--Header text -->
                                <div class="body-logo">
                                    <?php if ($home_logo): ?>
                                        <img src="<?php echo esc_url($home_logo['url']) ?>" alt="<?php bloginfo('name') ?>">
                                    <?php endif; ?>
                                </div>
                                <?php if ($title): ?>
                                    <h1><?php echo sprintf(__(esc_attr($title), 'fw'), '<strong>', '</strong>') ?></h1>
                                    <?php
                                endif;
                                if ($subtitle) :
                                    ?>
                                    <h3><?php echo esc_attr($subtitle); ?></h3>
                                <?php endif; ?>

                                <!--DOWNLOAD BUTTON -->
                                <div class="download-button">
                                    <?php
                                    foreach ($home_button as $btn) :
                                        if ($btn['icon'] != '') {
                                            $icon_position = $btn['icon_position'];
                                            $icon = '<i class="' . $icon_position . ' ' . esc_attr($btn['icon']) . '"></i>';
                                        }
                                        ?>
                                        <a href="<?php echo esc_url($btn['btn_link']); ?>" target="<?php echo esc_attr($btn['btn_target']); ?>"  title="<?php echo esc_attr($btn['btn_label']); ?>">
                                            <div  class="btn btn-<?php fw_theme_button_class($btn['btn_style']); ?> btn-lg "><?php echo  $icon; ?> <?php echo esc_attr($btn['btn_label']); ?></div>
                                        </a>
                                    <?php endforeach; ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="container">
                    <?php
                    $bottom_image = $homepage_style_settings['home-5']['bottom_image'];
                    if ($bottom_image) :
                        ?>
                        <img src="<?php echo  $bottom_image['url'] ?>" class=" img-responsive startup-image-block" alt="<?php bloginfo('name') ?>" />
                    <?php endif; ?>

                </div>
            </div>
        </section>

    <?php elseif ($homepage_style == 'home-6'): ?>
        <section id="home" class="<?php echo  $home_class; ?>">

            <?php echo  $display_canvas; ?>
            <div class="<?php echo  $overlay_class; ?>">

                <div class="container">
                    <div class="row">
                        <div class="home-intro-half">
                            <div class="col-sm-6">
                                <div class="body-logo">
                                    <?php if ($home_logo): ?>
                                        <img src="<?php echo esc_url($home_logo['url']) ?>" alt="<?php bloginfo('name') ?>">
                                    <?php endif; ?>
                                </div>
                                <!--Header text -->
                                <?php if ($title): ?>
                                    <h1><?php echo sprintf(__(esc_attr($title), 'fw'), '<strong>', '</strong>') ?></h1>
                                    <?php
                                endif;
                                if ($subtitle) :
                                    ?>
                                    <h3><?php echo esc_attr($subtitle); ?></h3>
                                <?php endif; ?>

                                <div class="download-button">

                                    <?php
                                    foreach ($home_button as $btn) :
                                        if ($btn['icon'] != '') {
                                            $icon_position = $btn['icon_position'];
                                            $icon = '<i class="' . $icon_position . ' ' . esc_attr($btn['icon']) . '"></i>';
                                        }
                                        ?>
                                        <a href="<?php echo esc_url($btn['btn_link']); ?>" target="<?php echo esc_attr($btn['btn_target']); ?>"  title="<?php echo esc_attr($btn['btn_label']); ?>">
                                            <div  class="btn btn-<?php fw_theme_button_class($btn['btn_style']); ?> btn-lg "><?php echo  $icon; ?> <?php echo esc_attr($btn['btn_label']); ?></div>
                                        </a>
                                    <?php endforeach; ?>

                                </div>


                            </div>
                            <div class="col-sm-6">
                                <div class="margin-top-twenty describe-video">
                                    <?php
                                    $video_link = $homepage_style_settings['home-6']['right_video_link'];
                                    if ($video_link):
                                        ?>
                                        <iframe src="<?php echo  $video_link ?>" width="600" height="350" style="border:medium solid #ffffff" allowfullscreen></iframe>
                                    <?php endif; ?>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php elseif ($homepage_style == 'home-7'): ?> 
        <section id="home" class="<?php echo  $home_class; ?>">

            <?php echo  $display_canvas; ?>
            <div class="<?php echo  $overlay_class; ?>">

                <div class="container">
                    <div class="row">
                        <div class="col-md-10 col-md-offset-1">
                            <div class="home-comming-soon events-countdown">
                                <?php if ($title): ?>
                                    <h1><?php echo sprintf(__(esc_attr($title), 'fw'), '<strong>', '</strong>') ?></h1>
                                    <?php
                                endif;
                                if ($subtitle) :
                                    ?>
                                    <h3><?php echo esc_attr($subtitle); ?></h3>
                                    <?php
                                endif;
                                $date = $homepage_style_settings['home-7']['date'];
                                if ($date):
                                    ?>
                                    <span class="event-date white-text"><?php echo esc_attr($date); ?></span>
                                    <?php
                                endif;
                                $date = $homepage_style_settings['home-7']['event'];
                                $timestamp = strtotime($date);
                                $event_date = date('Y/m/d', $timestamp);
                                ?>
                                <div class="countdown" data-date="<?php echo  $event_date; ?>"></div>
                                <!--subscribe form -->


                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </section>
    <?php elseif ($homepage_style == 'home-8'): ?> 
        <section id="home" class="<?php echo  $home_class; ?>">

            <?php echo  $display_canvas; ?>
            <div class="<?php echo  $overlay_class; ?>">

                <div class="container">
                    <div class="row">
                        <div class="col-md-10 col-md-offset-1">
                            <div class="home-comming-soon events-countdown coming-soon">
                                <?php if ($title): ?>
                                    <h1><?php echo sprintf(__(esc_attr($title), 'fw'), '<strong>', '</strong>') ?></h1>
                                    <?php
                                endif;
                                if ($subtitle) :
                                    ?>
                                    <h3><?php echo esc_attr($subtitle); ?></h3>
                                    <?php
                                endif;
                                $date = $homepage_style_settings['home-8']['event'];
                                $timestamp = strtotime($date);
                                $event_date = date('Y/m/d', $timestamp);
                                ?>
                                <div class="countdown" data-date="<?php echo  $event_date; ?>"></div>
                                <?php
                                $subscribe_text = $homepage_style_settings['home-8']['subscribe'];
                                if ($subscribe_text):
                                    ?>
                                    <h4><?php echo esc_attr($subscribe_text); ?> </h4>
                                <?php endif;
                                ?>

                                <div class="col-md-8 col-md-offset-2">
                                    <div id="mailchimp" class="home-subscribe comming-soon center-block">

                                        <form class="subscription-form mailchimp form-inline" role="form" >

                                            <!-- SUBSCRIPTION SUCCESSFUL OR ERROR MESSAGES -->
                                            <h6 class="subscription-success"></h6>
                                            <h6 class="subscription-error"></h6>
                                            <input type="email" name="EMAIL" id="subscriber-email1" placeholder="<?php _e('Your Email', 'fw') ?>" class="form-control subscribe-input input-lg">
                                            <!-- SUBSCRIBE BUTTON -->
                                            <button type="submit" id="subscribe-button1" class="btn btn-primary btn-lg"><?php _e('Subscribe Now', 'fw') ?></button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </section>
    <?php elseif ($homepage_style == 'slider'): ?> 
        <div id="home">

            <!-- Carousel Slider-->   <!--data-ride="carousel" data-interval="5000"-->
            <div id="carousel-slider" class="carousel slide" data-interval="false">

                <!-- Carousel inner -->
                <div class="carousel-inner">

                    <?php
                    $slider_home = $homepage_style_settings['slider']['slider_style'];


                    foreach ($slider_home as $slider) :
                        if ($slider['slider_image'] != '') {
                            $img = $slider['slider_image']['url'];
                        }
                        ?>
                        <div class="item">
                            <img class="img-responsive" src="<?php echo esc_url($img); ?>" alt="slider">
                            <div class="slider-overlay">
                                <div class="slider-content">
                                    <div class="col-md-10 col-md-offset-1 text-center">

                                        <h2 class="animate-two">
                                            <?php echo sprintf(__(esc_attr($slider['slider_title']), 'fw'), '<strong>', '</strong>') ?>
                                        </h2>
                                        <h4 class="animate-three">
                                            <?php echo sprintf(__(esc_attr($slider['slider_subtitle']), 'fw'), '<strong>', '</strong>') ?>
                                        </h4>
                                        <p class="slider-btn animate-four">
                                            <?php
                                            $slider_button = $slider['slider_button'];

                                            foreach ($slider_button as $btn) :
                                                if ($btn['icon'] != '') {
                                                    $icon_position = $btn['icon_position'];
                                                    $icon = '<i class="' . $icon_position . ' ' . $btn['icon'] . '"></i>';
                                                }
                                                ?>
                                                <a href="<?php echo esc_url($btn['btn_link']); ?>" target="<?php echo  $btn['btn_target']; ?>"  title="<?php echo esc_atts($btn['btn_label']); ?>">
                                                    <div class="btn btn-<?php fw_theme_button_class($btn['btn_style']); ?> btn-lg "><?php echo  $icon; ?> <?php echo  $btn['btn_label']; ?></div>
                                                </a>
                                            <?php endforeach; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div><!--/ Carousel item end -->
                    <?php endforeach; ?>
                </div><!-- Carousel inner end-->

                <!-- Slider Controls -->
                <a class="left carousel-control" href="#carousel-slider" data-slide="prev">
                    <i class="fa fa-angle-left"></i>
                </a>
                <a class="right carousel-control" href="#carousel-slider" data-slide="next">
                    <i class="fa fa-angle-right"></i>
                </a>
            </div>

            <!--/ Carousel Slider end -->
        </div>
        <?php
    endif;
}
?>