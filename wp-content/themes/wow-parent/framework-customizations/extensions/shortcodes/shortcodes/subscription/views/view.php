<?php if (!defined('FW')) die('Forbidden'); ?>

<?php



if ($atts['subscription_style'] == 'subscription-1') :
    ?>
    <div class="subscribe-form2">
        <form id="mailchimp-body" class="wow fadeInRight animated" data-wow-offset="10" data-wow-duration="1.5s" role="form">
            <div class="col-sm-8">
                <h6 class="subscription-success"></h6>
                <h6 class="subscription-error"></h6>
                <input type="email"  name="email" id="subscriber-email" placeholder="<?php echo __('Enter Your Email', 'fw'); ?>"/>
            </div>
            <div class="col-sm-4">
                <button class="btn btn-primary download-btn btn-lg" id="subscribe-button" type="submit"><?php echo __('Subscribe now', 'fw'); ?></button>
            </div>
        </form>
    </div>
<?php else :
    ?>
    <div class="subscription">
        <div class="subscribtion-form center-block wow bounceIn animated" data-wow-offset="120" data-wow-duration="1.5s">
            <form id="mailchimp-body2" class=" mailchimp form-inline" role="form" >

                <h6 class="subscription-success"></h6>
                <h6 class="subscription-error"></h6>
                <input type="email" name="EMAIL" id="subscriber-email" placeholder="<?php _e('Enter Your Email', 'fw'); ?>" class="form-control subscribe-input input-lg">
                <!-- SUBSCRIBE BUTTON -->
                <button id="subscribe-button" class="btn btn-primary btn-lg" type="submit"><?php _e('Subscribe Now', 'fw'); ?></button>

            </form>
        </div>
    </div>
<?php endif;?>

