<?php if (!defined('FW')) die('Forbidden'); ?>

<?php

 $feature_left = $atts['feature_left'];
    $feature_right = $atts['feature_right'];
?>

<?php
if ($atts['feature']['feature_style'] == 'feature-1'):
   if ($atts['feature']['feature-1']['phone_image'] != '') {
        $image = $atts['feature']['feature-1']['phone_image']['url'];
    }
    
    ?>
    <div class="features">
        <!-- FEATURES LEFT SIDE -->
        <div class="col-sm-4 features-left wow fadeInLeft animated animated" data-wow-offset="10" data-wow-duration="1.5s">
            <?php foreach ($feature_left as $left) : ?>
                <div class="feature-items">
                    <div class="icon-container hidden-sm"><i class="features-icon <?php echo esc_attr($left['icon']); ?>"></i></div>
                    <div class="text-right">
                        <h4 class="main-color"><?php echo esc_attr($left['title']); ?></h4>
                        <p><?php echo esc_attr($left['message']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="col-sm-4">
            <div class="features-img wow bounceInUp animated" data-wow-offset="120" data-wow-duration="1.5s" >
                <img src="<?php echo esc_url($image); ?>" alt="Feature">
            </div>
        </div>

        <!-- FEATURES RIGHT -->
        <div class="col-sm-4 features-right wow fadeInRight animated animated" data-wow-offset="10" data-wow-duration="1.5s" >
            <?php foreach ($feature_right as $right) : ?>
                <!-- FEATURE -->
                <div class="feature-items">
                    <div class="icon-container hidden-sm"><i class="features-icon <?php echo esc_attr($right['icon']); ?>"></i></div>
                    <div class="fetaure-right">
                        <h4 class="main-color"><?php echo esc_attr($right['title']); ?></h4>
                        <p><?php echo esc_attr($right['message']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
endif;
if ($atts['feature']['feature_style'] == 'feature-2'):

    if ($atts['feature']['feature-2']['phone_image'] != '') {
        $image = $atts['feature']['feature-2']['phone_image']['url'];
    }
    ?>
    <div class="featuers-lists">
        <!-- FEATURES LEFT -->
        <div class="col-sm-4">
            <ul class="features-list text-right wow fadeInLeft animated" data-wow-duration="1s" style="visibility: visible; -webkit-animation: fadeInLeft 1s;">
                <?php foreach ($feature_left as $left) : ?>
                    <li class="features-list-item">
                        <h4><?php echo esc_attr($left['title']); ?></h4>
                        <p><?php echo esc_attr($left['message']); ?></p>
                    </li>
                <?php endforeach; ?>

            </ul>
        </div>

        <!-- PHONE IMAGE -->
        <div class="col-sm-4 text-center">
            <div class="features-img wow bounceIn animated animated" data-wow-offset="120" data-wow-duration="1.5s" style="visibility: visible;-webkit-animation-duration: 1.5s; -moz-animation-duration: 1.5s; animation-duration: 1.5s;">
                <img src="<?php echo esc_url($image); ?>" alt="Feature">
            </div>
        </div>

        <!-- FEATURES RIGHT -->
        <div class="col-sm-4">
            <ul class="features-list wow fadeInRight animated" data-wow-duration="1s" style="visibility: visible; -webkit-animation: fadeInRight 1s;">
                <?php foreach ($feature_right as $right) : ?>
                    <li class="features-list-item">
                        <h4><?php echo esc_attr($right['title']); ?></h4>
                        <p><?php echo esc_attr($right['message']); ?></p>
                    </li>
                <?php endforeach; ?>


            </ul>
        </div>


    </div>
    <?php
endif;
if ($atts['feature']['feature_style'] == 'feature-3'):
    ?>


    <div class="col-sm-6 wow fadeInLeft animated" data-wow-offset="120" data-wow-duration="1.5s">
        <div class="row">
            <?php foreach ($feature_left as $left) : ?>
                <div class="feature-item text-right ">
                    <div class="col-sm-2 col-sm-push-10">
                        <div class="feature-icon2">
                            <i class="<?php echo esc_attr($left['icon']); ?>"></i>
                        </div>
                    </div>
                    <div class="col-sm-10 col-sm-pull-2 feature-text2">
                        <h4><?php echo esc_attr($left['title']); ?></h4>
                        <p><?php echo esc_attr($left['message']); ?></p>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="col-sm-6 wow fadeInRight animated" data-wow-offset="120" data-wow-duration="1.5s">
        <div class="row">
            <?php foreach ($feature_right as $right) : ?>
                <div class="feature-item">
                    <div class="col-sm-2">
                        <div class="feature-icon2">
                            <i class="<?php echo esc_attr($right['icon']); ?>"></i>
                        </div>
                    </div>
                    <div class="col-sm-10 feature-text2">
                        <h4><?php echo esc_attr($right['title']); ?></h4>
                        <p><?php echo esc_attr($right['message']); ?></p>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    </div>


    <?php
endif;
if ($atts['feature']['feature_style'] == 'feature-4'):

    ?>
    <div class="col-md-6 wow fadeIn animated" data-wow-offset="120" data-wow-duration="1.5s">
        <?php foreach ($feature_left as $left) : ?>
            <div class="feature-4-min text-right margin-bottom-twenty margin-top-twenty">
                <div class="feature-icon text-right">
                    <i class="<?php echo esc_attr($left['icon']); ?>"></i>
                </div>
                <h4><?php echo esc_attr($left['title']); ?></h4>
                <p><?php echo esc_attr($left['message']); ?></p>
            </div>
            <div class="clear"></div>
        <?php endforeach; ?>
    </div>
    <div class="col-md-6 wow fadeInRight animated" data-wow-offset="120" data-wow-duration="1.5s">
        <?php foreach ($feature_right as $right) : ?>
            <div class="feature-4-min margin-bottom-twenty margin-top-twenty">
                <div class="feature-icon ">
                    <i class="<?php echo esc_attr($right['icon']); ?>"></i>
                </div>
                <h4><?php echo esc_attr($right['title']); ?></h4>
                <p><?php echo esc_attr($right['message']); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>