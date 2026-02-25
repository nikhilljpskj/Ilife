<?php
if (!defined('FW')) {
    die('Forbidden');
}

/**
 * @var array $atts
 */
if (empty($atts['image'])) {
    return;
}

    $image = $atts['image']['url'];


$image_size = $atts['image_size']; 
if ($image_size['select_size'] == 'custom') {
    $style = 'style="width: ' . (int) $image_size['custom']['width'] . 'px;"';
    $attr = array('width' => (int) $image_size['custom']['width']);
    $position = $image_size['custom']['position'];
} else {
    $style = $position = '';
    $attr = array();
}



?>
<div class="fw-single-image <?php echo esc_attr($position); ?>" <?php echo  $style; ?>>
    <?php if (empty($atts['link'])) : ?>
    <img src="<?php echo esc_url($image); ?>" class="img-responsive" alt="<?php echo  $image ?>"  />
    <?php else : ?>
        <a href="<?php echo esc_url($atts['link']); ?>" target="<?php echo  $atts['target'] ?>">
            <img src="<?php echo esc_url($image) ?>" class="img-responsive" alt="<?php echo esc_atts($image) ?>"  />
        </a>
    <?php endif ?>
</div>