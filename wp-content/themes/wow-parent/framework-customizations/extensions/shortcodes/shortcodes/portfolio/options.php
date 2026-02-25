<?php

if (!defined('FW'))
    die('Forbidden');

$options = array(
    'portfolio_title' => array(
        'label' => __('Portfolio Title', 'fw'),
        'type' => 'text',
        'desc' => 'Maximum 30 word',
    ),
    'portfolio_style' => array(
        'label' => __('Portfolio Style', 'fw'),
        'type' => 'switch',
        'right-choice' => array(
            'value' => 'rounded',
            'label' => __('Round', 'fw')
        ),
        'left-choice' => array(
            'value' => 'circle',
            'label' => __('Circle', 'fw')
        ),
        'value' => 'rounded',
        'desc' => __('portfolio have two types of portfolio style round and circle.', 'fw'),
    ),
    'portfolio_image' => array(
        'label' => __('Portfolio Image', 'fw'),
        'type' => 'upload',
    ),
    'portfolio_hover' => array(
        'type' => 'multi-picker',
        'label' => false,
        'desc' => false,
        'picker' => array(
            'hover' => array(
                'label' => __('Portfolio', 'fw'),
                'type' => 'switch',
                'right-choice' => array(
                    'value' => 'image',
                    'label' => __('Image', 'fw')
                ),
                'left-choice' => array(
                    'value' => 'link',
                    'label' => __('Link', 'fw')
                ),
                'value' => 'image',
                'desc' => __('Set hover will be popup image or link.', 'fw'),
            )
        ),
        'choices' => array(
            'image' => array(
                'image_upload' => array(
                    'type' => 'upload',
                    'label' => __('Upload popup large image', 'fw'),
                ),
            ),
            'link' => array(
                'portfolio_link' => array(
                    'type' => 'text',
                    'label' => __('Add portfolio link', 'fw'),
                    'desc' => __('Link must be with http://', 'fw'),
                ),
                'portfolio_target' => array(
                    'label' => __('Open Link in New Window', 'fw'),
                    'type' => 'switch',
                    'right-choice' => array(
                        'value' => '_blank',
                        'label' => __('yes', 'fw')
                    ),
                    'left-choice' => array(
                        'value' => '_self',
                        'label' => __('No', 'fw')
                    ),
                    'value' => 'no',
                    'desc' => __('Select here if you want to open the linked page in a new window.', 'fw'),
                ),
            ),
        ),
        'show_borders' => false,
    ),
);
