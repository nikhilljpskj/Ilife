<?php if (!defined('FW')) die('Forbidden'); ?>

<?php
$large_images = $small_images = '';

$slides = $atts['screenshot_images'];

if (!empty($slide['large_images'])) {
    $large_images = $slide['large_images']['url'];
}
if (!empty($slide['small_images'])) {
    $small_images = $slide['small_images']['url'];
}
?>


<div class="screenshots wow fadeInUp animated" data-wow-offset="120" data-wow-duration="1.5s">
    <?php foreach ($slides as $slide) : ?>
        <div class="screenshot-list">
            <a href="<?php echo esc_url($large_images); ?>"  data-lightbox-gallery="screenshots">
                <img src="<?php echo esc_url($small_images); ?>" alt="Screenshot">
            </a>
        </div>
    <?php endforeach; ?>
</div>