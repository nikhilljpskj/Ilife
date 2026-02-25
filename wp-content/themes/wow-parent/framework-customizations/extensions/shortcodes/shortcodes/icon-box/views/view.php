<?php
if (!defined('FW')) {
    die('Forbidden');
}
/**
 * @var array $atts
 */
?>
<?php
/*
 * `.fw-iconbox` supports 3 styles:
 * `fw-iconbox-1`, `fw-iconbox-2` and `fw-iconbox-3`
 */
$btn = $atts['icon_box_btn'];
?>

<div class=" fw-iconbox clearfix feature <?php echo esc_attr($atts['iconbox']); ?>  wow fadeInLeft animated" data-wow-offset="120" data-wow-duration="1.5s">
    <div class="fw-iconbox-image">
        <i class="<?php echo esc_attr($atts['icon']); ?>"></i>
    </div>
    <div class="fw-iconbox-aside">
        <div class="fw-iconbox-title">
            <h4><?php echo esc_attr($atts['title']); ?></h4>
        </div>
        <div class="fw-iconbox-text">
            <p><?php echo esc_textarea($atts['content']); ?></p>
        </div>
<?php if ($btn['show_bnt'] == 'yes'): ?>
            <?php
            $icon_position = $btn['yes']['icon_position'];
            $icon = '<span class="' . $btn['yes']['icon_position'] . ' ' . $btn['yes']['icon'] . '"></span> ';
            ?>
            <div class="fw-iconbox-btn <?php echo esc_attr($btn['yes']['btn_alignment']); ?>">
                <a href="<?php echo esc_url($btn['yes']['link']); ?>"
                   target="<?php echo esc_attr($btn['yes']['target']); ?>"
                   class=" fw-btn btn <?php echo esc_attr($btn['yes']['full_width']); ?> btn-<?php fw_theme_button_class($btn['yes']['style']); ?> <?php echo esc_attr($btn['yes']['size']); ?>">
                    <?php echo  $icon; ?> 
                        <?php echo esc_attr($btn['yes']['label']); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>