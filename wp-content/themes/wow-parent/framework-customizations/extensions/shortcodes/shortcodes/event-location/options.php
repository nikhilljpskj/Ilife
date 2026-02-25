<?php

if (!defined('FW'))
    die('Forbidden');

$options = array(
    'style' => array(
        'label' => __('Style', 'fw'),
        'desc' => __('Choose button style', 'fw'),
        'type' => 'image-picker',
        'value' => '',
        'choices' => array(
            'style-1' => array(
                'small' => array(
                    'height' => 70,
                    'src' => XS_IMAGES . '/image-picker/event-details2.png'
                ),
                'large' => array(
                    'height' => 208,
                    'src' => XS_IMAGES . '/image-picker/event-details2.png'
                ),
            ),
            'style-2' => array(
                'small' => array(
                    'height' => 70,
                    'src' => XS_IMAGES . '/image-picker/event-details1.png'
                ),
                'large' => array(
                    'height' => 208,
                    'src' => XS_IMAGES . '/image-picker/event-details1.png'
                ),
            ),
        ),
    ),
    'icon' => array(
        'label' => __('Icon', 'fw'),
        'type' => 'icon',
        'value' => '',
    ),
    'title' => array(
        'label' => __('Title', 'fw'),
        'desc' => __('Add Title', 'fw'),
        'type' => 'text',
    ),
    'details' => array(
        'label' => __('Details', 'fw'),
        'desc' => __('Add details', 'fw'),
        'type' => 'text',
    ),
);
