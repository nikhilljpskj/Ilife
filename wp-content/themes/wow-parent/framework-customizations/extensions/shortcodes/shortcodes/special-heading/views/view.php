<?php
if (!defined('FW'))
    die('Forbidden');
/**
 * @var $atts
 */
$sep = $atts['separator'];
?>

<div class="fw-heading fw-heading-<?php echo  $atts['heading']; ?> <?php echo!empty($atts['centered']) ? 'fw-heading-center' : ''; ?>  <?php echo esc_attr($atts['class']); ?> wow fadeIn animated" data-wow-offset="120" data-wow-duration="1.5s" style=" color:<?php echo esc_attr($atts['color']); ?>">
    <?php $heading = "<{$atts['heading']} class='fw-special-title'>{$atts['title']}</{$atts['heading']}>"; ?>
    <div class="<?php echo empty($atts['centered']) ? 'fw-special-title-half' : ''; ?>"><?php echo  $heading; ?></div>

    <?php if (!empty($atts['subtitle'])): ?>
        <div class="fw-special-subtitle<?php echo empty($atts['centered']) ? '-half' : ''; ?>"><?php echo esc_attr($atts['subtitle']); ?></div>
    <?php endif; ?>

    <?php
    if ($sep['show_separator'] == 'yes') :
        if ($sep['yes']['separator_style'] == 'separator-1'):
            ?>
            <div class="separator<?php echo empty($atts['centered']) ? '-left' : ''; ?>"></div>
        <?php elseif ($sep['yes']['separator_style'] == 'separator-2'):
            ?>
            <div class="separator_wrap<?php echo empty($atts['centered']) ? '-left' : ''; ?>"> <div class="separator2 text-center"></div></div>
            <?php endif; ?>
<?php endif; ?>


</div>