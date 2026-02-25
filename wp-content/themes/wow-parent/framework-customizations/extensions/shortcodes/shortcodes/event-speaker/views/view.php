<?php
if (!defined('FW')) {
    die('Forbidden');
}

if (empty($atts['tabs'])) {
    return;
}
$id = uniqid('accordion-');
$count = 0;
$active_tab = false;
?>

<div class="events-schedule">
    <div class="schedule-day wow fadeIn animated" data-wow-offset="120" data-wow-duration="1.5s">
        <div class="schedule-heading text-center">
            <h2><?php echo esc_attr($atts['day']); ?></h2>
            <h5><?php echo esc_attr($atts['date']); ?></h5>
        </div>
        <div class="panel-group <?php echo esc_attr($atts['class']); ?>" id="<?php echo  $id; ?>" role="tablist" >



            <?php foreach ($atts['tabs'] as $tab) : $count++; ?>
                <?php
                $panel_class = $icon = '';
                $collapsed = 'class="collapsed"';
                $aria_expanded = 'false';
                if ($tab['opened'] == 'opened' && !$active_tab) {
                    $panel_class = 'in';
                    $collapsed = '';
                    $aria_expanded = 'true';
                    $active_tab = true;
                }
                $image = '';
                if ($tab['image']) {
                    $image = $tab['image']['url'];
                }
                ?> 
                <div class="describe-panel">
                    <div class="panel">
                        <div class="panel-heading" role="tab" id="acc-heading-<?php echo  $count; ?>">
                            <a class="panel-heading <?php echo  $collapsed; ?> collapsed" data-toggle="collapse"  data-parent="#<?php echo  $id; ?>"  href="#acc-tab-<?php echo  $id . '-' . $count; ?>" aria-expanded="<?php echo  $aria_expanded; ?>" aria-controls="acc-tab-<?php echo  $id . '-' . $count; ?>">
                                <img class="pull-right img-circle" src="<?php echo esc_url($image); ?>" width="60" height="60" alt="avatar">
                                <div class="event-time"><i class="fa fa-clock-o"></i><?php echo  $tab['time']; ?> </div>
                                <div class="event-title"><?php echo fw_theme_translate(esc_attr($tab['title'])); ?></div>
                            </a>
                        </div>
                        <div id="acc-tab-<?php echo  $id . '-' . $count; ?>" class="panel-collapse collapse <?php echo  $panel_class; ?>" role="tabpanel" aria-labelledby="acc-heading-<?php echo  $count; ?>">
                            <div class="panel-body editContent">
                                <?php echo do_shortcode(fw_theme_translate(esc_textarea($tab['content']))); ?>
                                <p class="author"><strong><i class="fa fa-microphone"></i><?php echo  $tab['name']; ?></strong> - <?php echo  $tab['position']; ?></p>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="clear"></div>
</div>

