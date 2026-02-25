<?php

if (!defined('FW')) {
    die('Forbidden');
}

$options = array(
    'action_style' => array(
        'label' => __(' Action Style', 'fw'),
        'desc' => __('Choose button style', 'fw'),
        'type' => 'image-picker',
        'value' => '',
        'choices' => array(
            'action_one' => array(
                'small' => array(
                    'height' => 70,
                    'src' => XS_IMAGES . '/image-picker/call-to-action1.jpg'
                ),
                'large' => array(
                    'height' => 208,
                    'src' => XS_IMAGES . '/image-picker/call-to-action1.jpg'
                ),
            ),
            'action_two' => array(
                'small' => array(
                    'height' => 70,
                    'src' => XS_IMAGES . '/image-picker/call-to-action2.jpg'
                ),
                'large' => array(
                    'height' => 208,
                    'src' => XS_IMAGES . '/image-picker/call-to-action2.jpg'
                ),
            ),
            
        ),
    ),
    'title' => array(
        'type' => 'text',
        'label' => __('Title', 'fw'),
        'desc' => __('This can be left blank', 'fw')
    ),
    'message' => array(
        'type' => 'textarea',
        'label' => __('Content', 'fw'),
        'desc' => __('Enter some content for this Info Box', 'fw')
    ),
    'text_color' => array(
        'type' => 'color-picker',
        'value' => '',
        'attr' => array('class' => 'custom-class', 'data-foo' => 'bar'),
        'label' => __('Text Color', 'fw'),
        'desc' => __('You can any color background', 'fw'),
    ),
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
    'button_label' => array(
        'label' => __('Button Label', 'fw'),
        'desc' => __('This is the text that appears on your button', 'fw'),
        'type' => 'text',
        'value' => 'Lets Talk'
    ),
    'button_link' => array(
        'label' => __('Button Link', 'fw'),
        'desc' => __('Where should your button link to. dont forget to add <b>http://</b>', 'fw'),
        'type' => 'text',
        'value' => '#'
    ),
    'button_target' => array(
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
    'color' => array(
        'type' => 'color-picker',
        'value' => '',
        'attr' => array('class' => 'custom-class', 'data-foo' => 'bar'),
        'label' => __('Background Color', 'fw'),
        'desc' => __('You can any color background', 'fw'),
    )
);
