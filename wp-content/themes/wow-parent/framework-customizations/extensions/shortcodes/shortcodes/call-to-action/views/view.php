<?php
if (!defined('FW')) {
    die('Forbidden');
}
?>
<?php
$action = $atts['action_style'];
if ($action == 'action_one') :
    ?>
    <div class="fw-call-to-action" style="background-color: <?php echo  $atts['color']; ?>; color: <?php echo  $atts['text_color']; ?>">
        <div class="fw-action-content">
            <?php if (!empty($atts['title'])): ?>
                <h2><?php echo esc_attr($atts['title']); ?></h2>
    <?php endif; ?>
            <p><?php echo esc_textarea($atts['message']); ?></p>
        </div>

        <div class="fw-action-btn">
            <a href="<?php echo esc_url($atts['button_link']); ?>" class="btn btn-<?php fw_theme_button_class($atts['style']); ?> btn-lg" target="<?php echo esc_attr($atts['button_target']); ?>">
    <?php echo esc_attr($atts['button_label']); ?>
            </a>
        </div>
    </div>

<?php
endif;
if ($action == 'action_two') :
    ?>
    <div class=" fw-call-to-action call-to-action2" style="background-color: <?php echo  $atts['color']; ?>; color: <?php echo  $atts['text_color']; ?>">
        <?php if (!empty($atts['title'])): ?>
            <h2 class="text-center"><?php echo esc_attr($atts['title']); ?></h2>
    <?php endif; ?>
        <p class="text-center"><?php echo esc_textarea($atts['message']); ?></p>
        <a href="<?php echo esc_url($atts['button_link']); ?>" target="<?php echo esc_attr($atts['button_target']); ?>">
            <button class="btn btn-<?php fw_theme_button_class($atts['style']); ?> btn-lg  text-center" type="submit">
                Lets Talk
            </button>
        </a>
    </div>
<?php endif; ?>