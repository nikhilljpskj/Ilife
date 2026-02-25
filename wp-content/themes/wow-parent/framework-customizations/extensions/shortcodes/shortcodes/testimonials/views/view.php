<?php
if (!defined('FW')) {
    die('Forbidden');
}

$id = uniqid('testimonials-');
?>
<script>
    jQuery(document).ready(function ($) {
        jQuery('.testimonials').owlCarousel({
            responsiveClass: true,
            autoplay: <?php echo esc_attr($atts['autoplay']); ?>,
            items: 1,
            loop: true,
            dots: <?php echo esc_attr($atts['slide_control']) ?>,
            autoplayHoverPause: true

        });
    });
</script>


<?php if (!empty($atts['title'])): ?>
    <h2 class="fw-testimonials-title text-center"><?php echo esc_attr($atts['title']); ?></h2>
<?php endif; ?>
<div id="<?php echo  $id; ?>" class="testimonials">

    <?php foreach ($atts['testimonials'] as $testimonial): ?>
        <div class="testimonial-item">
            <?php if ($atts['slide_img'] != 'yes'): ?>
                <?php
                $author_image_url = !empty($testimonial['author_avatar']['url']) ? $testimonial['author_avatar']['url'] : fw_get_framework_directory_uri('/static/img/no-image.png');
                ?>
                <div class="testimonial-thumb img-circle">

                    <img class="img-circle" src="<?php echo esc_url($author_image_url); ?>" alt="<?php echo esc_attr($testimonial['author_name']); ?>">

                </div>
    <?php endif; ?>
            <div class="testimonial-msg"><i class="fa fa-quote-left"></i>
            <?php echo esc_attr($testimonial['content']); ?>
                <i class="fa fa-quote-right pull-right"></i>
            </div>

            <!--  INFORMATION -->
            <div class="testimonial-name"><?php echo esc_attr($testimonial['author_name']); ?></div>
            <div class="testimonial-info"><?php echo esc_attr($testimonial['author_job']); ?></div>
        </div>

<?php endforeach; ?>
</div>

