<?php

if (!defined('FW'))
    die('Forbidden');

$options = array(
    'screenshot_images' => array(
        'label' => __('Screenshot', 'fw'),
        'type' => 'addable-popup',
        'desc' => __('screenshot image minimum 4', 'fw'),
        'template' => '{{- text }}',
        'popup-options' => array(
            'text' => array(
                'label' => __('Recognise name', 'fw'),
                'desc' => __('Add a name for internal use.', 'fw'),
                'type' => 'text',
            ),
            'small_images' => array(
                'label' => __('Slide Image', 'fw'),
                'desc' => __('Upload Slide Image.', 'fw'),
                'type' => 'upload',
            ),
            'large_images' => array(
                'label' => __('Large Popup Image', 'fw'),
                'desc' => __('Upload Large Popup image.', 'fw'),
                'type' => 'upload',
            ),
        )
    ),
);
