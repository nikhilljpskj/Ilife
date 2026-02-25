<?php if (!defined('FW')) die('Forbidden'); ?>


<?php
$portfolio_title = $atts['portfolio_title'];
$portfolio_style = $atts['portfolio_style'];
$portfolio_image = $atts['portfolio_image'];
$portfolio_hover = $atts['portfolio_hover'];
$round = $portfolio_target ='';
if ($portfolio_style == 'circle') {
    $round = 'circle';
}
if ($portfolio_hover['hover'] == 'image') {
    $portfolio = $portfolio_hover['image']['image_upload']['url'];
    $icon = 'search-plus';
}
if ($portfolio_hover['hover'] == 'link') {
    $portfolio = $portfolio_hover['link']['portfolio_link'];
    $portfolio_target = $portfolio_hover['link']['portfolio_target'];
    $icon = 'link';
}
?>
<div class="portfolio">
    <a href="<?php echo esc_url($portfolio); ?>" class="over <?php echo  $round; ?>" target="<?php echo  $portfolio_target; ?>" data-lightbox-gallery="portfolio">
        <img src="<?php echo esc_url($portfolio_image['url']); ?>" class="img-<?php echo  $portfolio_style; ?> width-100" alt="">
        <span class="portfolio-overlay img-circle"><span class="fa fa-<?php echo  $icon; ?>"></span><span class="portfolio-hover-text"><?php echo esc_attr($portfolio_title); ?></span></span>
    </a>
</div>