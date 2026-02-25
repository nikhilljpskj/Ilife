<?php

if (!defined('FW')) {
    die('Forbidden');
}

$options = array(
    'styling_settings' => array(
        'title' => __('Styling Settings', 'fw'),
        'type' => 'tab',
        'options' => array(
            'header-styling-box' => array(
                'title' => __('Styling Settings', 'fw'),
                'type' => 'box',
                'options' => array(
                    'theme_layout' => array(
                        'label' => __('Theme Layout', 'fw'),
                        'type' => 'image-picker',
                        'value' => '',
                        'desc' => __('Our theme comes with two default layout lite and dark.', 'fw'),
                        'choices' => array(
                            'layout-1' => array(
                                'small' => array(
                                    'height' => 70,
                                    'src' => XS_IMAGES . '/image-picker/layout1.jpg'
                                ),
                                'large' => array(
                                    'height' => 214,
                                    'src' => XS_IMAGES . '/image-picker/layout1.jpg'
                                ),
                            ),
                            'layout-2' => array(
                                'small' => array(
                                    'height' => 70,
                                    'src' => XS_IMAGES . '/image-picker/layout2.jpg'
                                ),
                                'large' => array(
                                    'height' => 214,
                                    'src' => XS_IMAGES . '/image-picker/layout2.jpg'
                                ),
                            ),
                        ),
                    ),
                    'general_styling_header' => array(
                        'type' => 'multi',
                        'label' => false,
                        'attr' => array(
                            'class' => 'fw-option-type-multi-show-borders',
                        ),
                        'inner-options' => array(
                            'styling_group' => array(
                                'type' => 'group',
                                'options' => array(
                                    'main_color' => array(
                                        'type' => 'color-picker',
                                        'label' => 'Theme Color',
                                        'desc' => 'You can use any color in your theme',
                                        'value' => '#1ac6ff'
                                    ),
                                )
                            ),
                        )
                    ),
                    'typography-global' => array(
                        'title' => __('Global Typography', 'fw'),
                        'type' => 'box',
                        'options' => array(
                            'heading_title' => array(
                                'label' => __('Headling Title ', 'fw'),
                                'type' => 'typography',
                                'value' => array(
                                    'family' => 'Verdana',
                                    'style' => 'normal',
                                ),
                                'components' => array(
                                    'family' => true,
                                    'size' => false,
                                    'color' => false
                                ),
                                'desc' => __('Main Heading Title. you can create heading from shortcode <b>special heading</b>.', 'fw'),
                                
                            ),
                            'heading_subtitle' => array(
                                'label' => __('Sub Heading Title', 'fw'),
                                'type' => 'typography',
                                'value' => array(
                                    'family' => 'Verdana',
                                    'style' => 'normal',
                                ),
                                'components' => array(
                                    'family' => true,
                                    'size' => false,
                                    'color' => false
                                ),
                                'desc' => __('Main Heading sub Title. you can create heading from shortcode <b>special heading</b>.', 'fw'),
                                
                            ),
                            'body_font' => array(
                                'label' => __('Body Font', 'fw'),
                                'type' => 'typography',
                                'value' => array(
                                    'family' => 'Verdana',
                                    'style' => 'normal',
                                ),
                                'components' => array(
                                    'family' => true,
                                    'size' => false,
                                    'color' => false
                                ),
                                'desc' => __('this is default body font .', 'fw'),
                                
                            ),
                        ),
                    ),
                )
            ),
            'css-box' => array(
                'title'   => __( 'EXTRA CSS', 'fw' ),
                'type'    => 'box',
                'options' => array(
                    'custom_css' => array(
                        'label' => __( 'Custom CSS', 'fw' ),
                        'desc'  => __( 'Custom Css changes that will be applied to the theme', 'fw' ),
                        'help'  => __( 'If you need to change major portions of the theme please add your custom CSS in the style.css file. This file is located on your server in the <strong>/child-theme/style.css</strong>', 'fw' ),
                        'type'  => 'textarea',
                        'value' => '',
                    ),
                )
            ),
        ),
    ),
);
