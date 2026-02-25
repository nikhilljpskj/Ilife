<?php
/**
 * footer.php
 *
 * The template for displaying the footer.
 */
$footer = '';
?>



<?php
if (defined('FW')) {
    $footer = fw_get_db_settings_option('footer');
    $logo = fw_get_db_settings_option('footer_logo');
    $socials = fw_get_db_settings_option('socials');

    if ($footer['footer_style'] == 'footer-1') :
        ?>
        <?php
        $footer_text = $footer['footer-1'];
        $footer_link = $footer['footer-1']['link']
        ?>
        <footer class="sections footer">
            <div class="container">
                <div class="row">

                    <div class="footer-details">
                        <div class="col-sm-12 text-center">
                            <?php if (!empty($logo)): ?>
                                <img src = "<?php echo esc_url($logo['url']); ?>" alt="logo" class="footer-logo">
                            <?php endif; ?>
                            <p class="padding-twenty"><?php echo esc_attr($footer_text['footer_heading']); ?></p>
                        </div>

                        <ul class="list-inline text-center">
                            <?php foreach ($footer_link as $link): ?>
                                <li> <a href="<?php echo esc_url($link['link']); ?>" class="colorstext"> <?php echo esc_attr($link['title']); ?> </a> </li>  
                            <?php endforeach; ?>

                        </ul>

                        <ul class="list-inline social-icon text-center">
                            <?php foreach ($socials as $social): ?>
                                <li><a href="<?php echo esc_url($social['social-link']); ?>"><i class="<?php echo esc_attr($social['icon_class']); ?>"></i></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
    <?php elseif ($footer['footer_style'] == 'footer-2') : ?>
        <?php
        $footer_text = $footer['footer-2']
        ?>
        <footer id="footer" class="footer">
            <div class="footer-1-light">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6 col-md-offset-3 text-center social">
                            <?php if (!empty($logo)): ?>
                                <img src = "<?php echo esc_url($logo['url']); ?>" alt="logo" class="footer-logo">
                            <?php endif; ?>
                            <h2><?php echo esc_attr($footer_text['footer_heading']); ?></h2>
                            <span><?php echo esc_attr($footer_text['subtitle']); ?></span><br>
                            <?php foreach ($socials as $social): ?>
                                <a href="<?php echo esc_url($social['social-link']); ?>"><span class="<?php echo esc_attr($social['icon_class']); ?>"></span></a>
                            <?php endforeach; ?>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div>
            </div>
        </footer>
    <?php elseif ($footer['footer_style'] == 'footer-5') : ?>
        <?php
        $footer_text = $footer['footer-5'];
        $footer_link = $footer['footer-1']['link']
        ?>
        <footer id="footer" class="footer-3 footer">
            <div class="container">
                <div class="row v-center">
                    <div class="col-sm-2">
                        <?php if (!empty($logo)): ?>
                            <img src = "<?php echo esc_url($logo['url']); ?>" alt="logo">
                        <?php endif; ?>

                    </div>
                    <div class="col-sm-7">
                        <div class="additional-links text-center  editContent">
                            <?php echo esc_attr($footer_text['footer_heading']); ?>
                        </div>
                    </div>
                    <div class="col-sm-3  ">
                        <h6 class="editContent"><?php echo esc_attr($footer_text['footer_add_heading']); ?></h6>
                        <div class="address editContent">
                            <?php echo esc_attr($footer_text['footer_addrs']); ?>
                            <br><?php echo esc_attr($footer_text['footer_addrs2']); ?>

                        </div>
                        <div class="social-btns">
                            <?php foreach ($socials as $social): ?>
                                <a href="<?php echo esc_url($social['social-link']); ?>"><i class="<?php echo esc_attr($social['icon_class']); ?>"></i></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <?php
    endif;
} else {
    ?>

    <footer id="footer" class="footer colorsbg">
        <div class="footer-1-light">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-md-offset-3 text-center social">

                        <h2>We are wow wordpress theme</h2>

                        <span>We're social, come meet and meet us:</span><br>
                        <a href="#"><span class="fa fa-facebook-square"></span></a>
                        <a href="#"><span class="fa fa-twitter-square"></span></a>
                        <a href="#"><span class="fa fa-linkedin-square"></span></a>
                        <a href="#"><span class="fa fa-github-square"></span></a>
                        <a href="#"><span class="fa fa-google-plus-square"></span></a>
                        <a href="#"><span class="fa fa-pinterest-square"></span></a>
                        <a href="#"><span class="fa fa-reddit-square"></span></a>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div>
        </div>

    </footer>
<?php } ?>
<?php wp_footer(); ?>
</body>
</html>