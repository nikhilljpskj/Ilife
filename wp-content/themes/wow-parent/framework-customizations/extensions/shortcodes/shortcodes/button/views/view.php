<?php if (!defined('FW')) die('Forbidden'); ?>



<?php
$icon = $before_btn = $after_btn = '';
if ($atts['icon'] != '') {
    $icon_position = $atts['icon_position'];
    $icon = '<i class="' . $atts['icon_position'] . ' ' . $atts['icon'] . '"></i>';
}

if (isset($atts['btn_alignment']) && $atts['btn_alignment'] != '') {
    $before_btn = '<div class="' . $atts['btn_alignment'] . '">';
    $after_btn = '</div>';
}
?>
<?php echo  $before_btn; ?>
<a href="<?php echo esc_url($atts['link']); ?>" target="<?php echo  $atts['target'] ?>"  title="<?php echo esc_attr($atts['label']); ?>">
    <div  class="btn btn-<?php fw_theme_button_class($atts['style']); ?> btn-<?php echo  $atts['size'] ?> "><?php echo  $icon;  ?> <?php echo esc_attr($atts['label']); ?></div>
</a>
<?php echo  $after_btn; ?>