<?php
if (!defined('FW')) {
    die('Forbidden');
}

/**
 * @var array $atts
 */
$class_width = 'fw-col-sm-' . ceil(12 / count($atts['table']['cols']));
?>
<div class="fw-pricing">
    <?php foreach ($atts['table']['cols'] as $col_key => $col): ?>
        <div class="fw-package-wrap <?php echo  $class_width . ' ' . $col['name']; ?> ">
            <div class="pricing2">
                <?php foreach ($atts['table']['rows'] as $row_key => $row): ?>
                    <?php if ($row['name'] === 'heading-row'): ?>
                        <div class="top">
                            <?php $value = $atts['table']['content'][$row_key][$col_key]['textarea']; ?>
                            <h2>
                                <?php echo (empty($value) && $col['name'] === 'desc-col') ? '&nbps;' : $value; ?>
                            </h2>
                        </div>
                    <?php elseif ($row['name'] === 'pricing-row'): ?>
                        <div class="top2 ">
                            <div class="price">
                                <?php $amount = $atts['table']['content'][$row_key][$col_key]['amount'] ?>
                                <?php $desc = $atts['table']['content'][$row_key][$col_key]['description']; ?>
                                <span>
                                    <?php echo (empty($value) && $col['name'] === 'desc-col') ? '&nbps;' : $amount; ?>
                                </span>
                                <span class="month">
                                    <?php echo (empty($value) && $col['name'] === 'desc-col') ? '&nbps;' : $desc; ?>
                                </span>
                            </div>
                        </div>

                    <?php elseif ($row['name'] == 'button-row') : ?>
                        <?php $button = fw_ext('shortcodes')->get_shortcode('button'); ?>
                        <div class="button">
                            <?php if (false === empty($atts['table']['content'][$row_key][$col_key]['button']) and false === empty($button)) : ?>
                                <?php echo  $button->render($atts['table']['content'][$row_key][$col_key]['button']); ?>
                            <?php else : ?>
                                <span>&nbsp;</span>
                            <?php endif; ?>
                        </div>
                    <?php elseif ($row['name'] === 'switch-row') : ?>
                        <div class="fw-switch-row">
                            <?php $value = $atts['table']['content'][$row_key][$col_key]['switch']; ?>
                            <span>
                                <i class="fa fw-price-icon-<?php echo  $value ?>"></i>
                            </span>
                        </div>
                    <?php elseif ($row['name'] === 'default-row') : ?>
                        <div class="bottom">
                            <span>
                                <?php $value = $atts['table']['content'][$row_key][$col_key]['textarea']; ?>
                                <?php echo  $value ?>
                            </span>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>