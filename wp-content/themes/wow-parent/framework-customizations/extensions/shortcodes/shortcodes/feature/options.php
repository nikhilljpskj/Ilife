<?php

if (!defined('FW'))
    die('Forbidden');

$options = array(
    'feature' => array(
        'type' => 'multi-picker',
        'label' => false,
        'desc' => false,
        'picker' => array(
            'feature_style' => array(
                'label' => __('Feature Style', 'fw'),
                'desc' => __('Choose Feature Style', 'fw'),
                'type' => 'image-picker',
                'value' => '',
                'choices' => array(
                    'feature-1' => array(
                        'small' => array(
                            'height' => 70,
                            'src' => XS_IMAGES . '/image-picker/features1.jpg'
                        ),
                        'large' => array(
                            'height' => 208,
                            'src' => XS_IMAGES . '/image-picker/features1.jpg'
                        ),
                    ),
                    'feature-2' => array(
                        'small' => array(
                            'height' => 70,
                            'src' => XS_IMAGES . '/image-picker/features2.jpg'
                        ),
                        'large' => array(
                            'height' => 208,
                            'src' => XS_IMAGES . '/image-picker/features2.jpg'
                        ),
                    ),
                    'feature-3' => array(
                        'small' => array(
                            'height' => 70,
                            'src' => XS_IMAGES . '/image-picker/features3.jpg'
                        ),
                        'large' => array(
                            'height' => 208,
                            'src' => XS_IMAGES . '/image-picker/features3.jpg'
                        ),
                    ),
                    'feature-4' => array(
                        'small' => array(
                            'height' => 70,
                            'src' => XS_IMAGES . '/image-picker/features4.jpg'
                        ),
                        'large' => array(
                            'height' => 208,
                            'src' => XS_IMAGES . '/image-picker/features4.jpg'
                        ),
                    ),
                ),
            ),
        ),
        'choices' => array(
            'feature-1' => array(
                
                'phone_image' => array(
                    'type' => 'upload',
                    'label' => __('Upload Mobile Image here', 'fw'),
                ),
                
            ),
            'feature-2' => array(
                
                'phone_image' => array(
                    'type' => 'upload',
                    'label' => __('Upload Mobile Image here', 'fw'),
                ),
                
            ),
            
        ),
        'show_borders' => false,
    ),
    'feature_left' => array(
        'label' => __('Feature Left', 'fw'),
        'type' => 'addable-popup',
        'desc' => __('Add Left Side Feature', 'fw'),
        'template' => 'Feature : {{- title}}',
        'popup-options' => array(
            'title' => array(
                'label' => __('Title)', 'fw'),
                'desc' => __('Add Feature Title here.', 'fw'),
                'type' => 'text',
            ),
            'message' => array(
                'label' => __('Message', 'fw'),
                'type' => 'textarea',
                'value' => '',
                'desc' => __('Add feature Message Here', 'fw'),
            ),
            'icon' => array(
                'label' => __('Icon', 'fw'),
                'type' => 'icon',
                'value' => '',
                'desc' => __('Add feature Icon Here', 'fw'),
            )
        )
    ),
    'feature_right' => array(
        'label' => __('Feature Right', 'fw'),
        'type' => 'addable-popup',
        'desc' => __('Add Right Side Feature', 'fw'),
        'template' => 'Feature : {{- title}}',
        'popup-options' => array(
            'title' => array(
                'label' => __('Title)', 'fw'),
                'desc' => __('Add Feature Title here.', 'fw'),
                'type' => 'text',
            ),
            'message' => array(
                'label' => __('Message', 'fw'),
                'type' => 'textarea',
                'value' => '',
                'desc' => __('Add feature Message Here', 'fw'),
            ),
            'icon' => array(
                'label' => __('Icon', 'fw'),
                'type' => 'icon',
                'value' => '',
                'desc' => __('Add feature Icon Here', 'fw'),
            )
        )
    ),
);
