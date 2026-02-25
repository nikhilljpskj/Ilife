<?php if (!defined('FW')) die('Forbidden'); ?>

<?php
//fw_print($atts);
//fw_print();
$percent = $atts['skills_percent'];
$name = $atts['skill_name'];
?>

<div class="skills">
    <div class="text-center">
        <div class="chart" data-percent="<?php echo esc_attr($percent); ?>">
            <span class="percent"></span>
        </div>
        <div class="skills-text"><?php echo esc_attr($name); ?></div>
    </div>
</div>

