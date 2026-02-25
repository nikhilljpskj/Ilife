<?php

if (!defined('FW'))
    die('Forbidden');

$options = array(
    'image' => array(
        'label' => __('Image', 'fw'),
        'type' => 'upload',
        'value' => '',
    ),
    'name' => array(
        'label' => __('Title', 'fw'),
        'desc' => __('Add title', 'fw'),
        'type' => 'text',
        'value' => 'HTML/CSS',
    ),
    'text' => array(
        'label' => __('Description', 'fw'),
        'desc' => __('Add Description', 'fw'),
        'type' => 'textarea',
    ),
    'background_color' => array(
        'label' => __('Background color', 'fw'),
        'desc' => __('add background color', 'fw'),
        'type' => 'color-picker',
    ),
    'text_align' => array(
        'label' => __('Text Align', 'fw'),
        'type' => 'short-select',
        'value' => 'text-left',
        'desc' => __('Set your text align.', 'fw'),
        'choices' => array(
            'text-left' => 'Left',
            'text-center' => 'Center',
            'text-right' => 'Right',
        ),
        
    ),
    'icon-box-btn' => array(
        'type' => 'multi-picker',
        'label' => false,
        'desc' => false,
        'picker' => array(
            'show_bnt' => array(
                'type' => 'switch',
                'value' => '',
                'label' => __('Button', 'fw'),
                'desc' => __('Show button?', 'fw'),
                'left-choice' => array(
                    'value' => 'no',
                    'label' => __('No', 'fw'),
                ),
                'right-choice' => array(
                    'value' => 'yes',
                    'label' => __('Yes', 'fw'),
                )
            ),
        ),
        'choices' => array(
            'yes' => array(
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
                    'label' => __('Label', 'fw'),
                    'desc' => __('This is the text that appears on your button', 'fw'),
                    'type' => 'text',
                    'value' => 'Button Text'
                ),
                'link' => array(
                    'label' => __('Link', 'fw'),
                    'desc' => __('Where should your button link to ?', 'fw'),
                    'type' => 'text',
                    'value' => '#'
                ),
                'target' => array(
                    'type' => 'switch',
                    'label' => __('', 'fw'),
                    'desc' => __('Open link in new window?', 'fw'),
                    'value' => '_self',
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
                    'label' => __('Size', 'fw'),
                    'desc' => __('Choose button size', 'fw'),
                    'attr' => array('class' => 'fw-checkbox-float-left'),
                    'type' => 'radio',
                    'value' => '',
                    'choices' => array(
                        'btn-sm' => __('Small', 'fw'),
                        'btn-md' => __('Normal', 'fw'),
                        'btn-lg' => __('Large', 'fw'),
                    )
                ),
                'full_width' => array(
                    'type' => 'switch',
                    'label' => __('', 'fw'),
                    'desc' => __('Make this button full width?', 'fw'),
                    'value' => '',
                    'right-choice' => array(
                        'value' => 'fw-btn-full',
                        'label' => __('Yes', 'fw'),
                    ),
                    'left-choice' => array(
                        'value' => '',
                        'label' => __('No', 'fw'),
                    ),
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
                )
            )
        )
    ),
);
