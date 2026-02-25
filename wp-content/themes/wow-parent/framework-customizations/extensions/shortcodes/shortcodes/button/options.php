<?php

if (!defined('FW')) {
    die('Forbidden');
}

$options = array(
    'style' => array(
        'label' => __('Style', 'fw'),
        'desc' => __('Choose button style', 'fw'),
        'type' => 'image-picker',
        'value' => '',
        'choices' => array(
            'default' => array(
                'small' => array(
                    'height' => 70,
                    'src' => XS_IMAGES . '/image-picker/button-style1.jpg'
                ),
                'large' => array(
                    'height' => 208,
                    'src' => XS_IMAGES . '/image-picker/button-style1.jpg'
                ),
            ),
            'primary' => array(
                'small' => array(
                    'height' => 70,
                    'src' => XS_IMAGES . '/image-picker/button-style2.jpg'
                ),
                'large' => array(
                    'height' => 208,
                    'src' => XS_IMAGES . '/image-picker/button-style2.jpg'
                ),
            ),
            'download' => array(
                'small' => array(
                    'height' => 70,
                    'src' => XS_IMAGES . '/image-picker/button-style3.jpg'
                ),
                'large' => array(
                    'height' => 208,
                    'src' => XS_IMAGES . '/image-picker/button-style3.jpg'
                ),
            ),
        ),
    ),
    'label' => array(
        'label' => __('Button Label', 'fw'),
        'desc' => __('This is the text that appears on your button', 'fw'),
        'type' => 'text',
        'value' => 'Read More'
    ),
    'link' => array(
        'label' => __('Button Link', 'fw'),
        'desc' => __('Where should your button link to', 'fw'),
        'type' => 'text',
        'value' => '#'
    ),
    'target' => array(
        'type' => 'switch',
        'label' => __('Open Link in New Window', 'fw'),
        'desc' => __('Select here if you want to open the linked page in a new window', 'fw'),
        'right-choice' => array(
            'value' => '_blank',
            'label' => __('Yes', 'fw'),
        ),
        'left-choice' => array(
            'value' => '_self',
            'label' => __('No', 'fw'),
        ),
    ),
    'size' => array(
        'label' => __('Button Size', 'fw'),
        'desc' => __('Choose a Size for your button', 'fw'),
        'type' => 'select',
        'choices' => array(
            'lg' => __('Large', 'fw'),
            'md' => __('Medium', 'fw'),
            'sm' => __('Small', 'fw'),
        )
    ),
    'btn_alignment' => array(
        'label' => __('Alignment', 'fw'),
        'desc' => __('Choose button alignment', 'fw'),
        'type' => 'image-picker',
        'value' => '',
        'choices' => array(
            '' => array(
                'small' => array(
                    'height' => 50,
                    'src' => XS_IMAGES . '/image-picker/no-align.jpg',
                    'title' => __('None', 'fw')
                ),
            ),
            'text-left' => array(
                'small' => array(
                    'height' => 50,
                    'src' => XS_IMAGES . '/image-picker/left-position.jpg',
                    'title' => __('Left', 'fw')
                ),
            ),
            'text-center' => array(
                'small' => array(
                    'height' => 50,
                    'src' => XS_IMAGES . '/image-picker/center-position.jpg',
                    'title' => __('Center', 'fw')
                ),
            ),
            'text-right' => array(
                'small' => array(
                    'height' => 50,
                    'src' => XS_IMAGES . '/image-picker/right-position.jpg',
                    'title' => __('Right', 'fw')
                ),
            ),
        ),
    ),
    'btn_icon_group' => array(
        'type' => 'group',
        'options' => array(
            'icon' => array(
                'type' => 'icon',
                'label' => __('Icon', 'fw')
            ),
            'icon_position' => array(
                'type' => 'switch',
                'label' => __('', 'fw'),
                'desc' => __('Choose the icon position', 'fw'),
                'right-choice' => array(
                    'value' => 'pull-right',
                    'label' => __('Right', 'fw'),
                ),
                'left-choice' => array(
                    'value' => '',
                    'label' => __('Left', 'fw'),
                ),
            ),
        )
    ),
);
