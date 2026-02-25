<?php

if (!defined('FW'))
    die('Forbidden');

$options = array(
    'subscription_style' => array(
        'label' => __('Subscription Style', 'fw'),
        'type' => 'image-picker',
        'value' => '',
        'desc' => __('Select Subscription form style', 'fw'),
        'choices' => array(
            'subscription-1' => array(
                'small' => array(
                    'height' => 70,
                    'src' => XS_IMAGES . '/image-picker/subscription1.jpg'
                ),
                'large' => array(
                    'height' => 214,
                    'src' => XS_IMAGES . '/image-picker/subscription1.jpg'
                ),
            ),
            'subscription-2' => array(
                'small' => array(
                    'height' => 70,
                    'src' => XS_IMAGES . '/image-picker/subscription2.jpg'
                ),
                'large' => array(
                    'height' => 214,
                    'src' => XS_IMAGES . '/image-picker/subscription2.jpg'
                ),
            ),
        ),
        
    ),
    
);
