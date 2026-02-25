<?php if (!defined('FW')) die('Forbidden'); ?>

<?php

?>

<?php if ($atts['style'] == 'style-1'): ?>
    <div class="event-info-1 wow fadeIn animated" data-wow-offset="120" data-wow-duration="1.5s">
        <div class="events-details">
            <i class="<?php echo esc_attr($atts['icon']); ?>"></i>
            <div class="info">
                <h3><?php echo esc_attr($atts['title']); ?></h3>
                <span><?php echo esc_attr($atts['details']); ?></span>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="event-info-2 wow fadeIn animated" data-wow-offset="120" data-wow-duration="1.5s">
        <div class="events-details">
            <i class="<?php echo esc_attr($atts['icon']); ?>"></i>
            <div class="info">
                <h3><?php echo esc_attr($atts['title']); ?></h3>
                <span><?php echo esc_attr($atts['details']); ?></span>
            </div>
        </div>
    </div>
<?php endif; ?>