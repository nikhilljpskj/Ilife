<?php

if (!defined('FW')) {
    die('Forbidden');
}



$options = array(
    'type' => array(
        'label' => __('Type', 'fw'),
        'desc' => __('Select divider type', 'fw'),
        'type' => 'image-picker',
        'value' => 'fw-line-solid',
        'choices' => array(
            'fw-line-solid' => array(
                'small' => array(
                    'height' => 50,
                    'src' => XS_IMAGES . '/image-picker/solid.jpg',
                    'title' => __('Solid Line', 'fw')
                ),
            ),
            'fw-line-dashed' => array(
                'small' => array(
                    'height' => 50,
                    'src' => XS_IMAGES . '/image-picker/dashed.jpg',
                    'title' => __('Dashed Line', 'fw')
                ),
            ),
            'fw-line-dotted' => array(
                'small' => array(
                    'height' => 50,
                    'src' => XS_IMAGES . '/image-picker/dotted.jpg',
                    'title' => __('Dotted Line', 'fw')
                ),
            ),
            'fw-line-double' => array(
                'small' => array(
                    'height' => 50,
                    'src' => XS_IMAGES . '/image-picker/double.jpg',
                    'title' => __('Double Line', 'fw')
                ),
            ),
            'fw-line-thick' => array(
                'small' => array(
                    'height' => 50,
                    'src' => XS_IMAGES . '/image-picker/thick.jpg',
                    'title' => __('Thick Line', 'fw')
                ),
            ),
            'fw-divider-space' => array(
                'small' => array(
                    'height' => 50,
                    'src' => XS_IMAGES . '/image-picker/space_gap.jpg',
                    'title' => __('Space', 'fw')
                ),
            ),
        ),
    ),
    'divider_size' => array(
        'type' => 'multi-picker',
        'label' => false,
        'desc' => false,
        'picker' => array(
            'size' => array(
                'label' => __('Height', 'fw'),
                'desc' => __('Select the top and bottom margin in px', 'fw'),
                'attr' => array('class' => 'fw-checkbox-float-left'),
                'type' => 'radio',
                'choices' => array(
                    'space-sm' => __('Small', 'fw'),
                    'space-md' => __('Medium', 'fw'),
                    'space-lg' => __('Large', 'fw'),
                    'custom' => __('Custom', 'fw'),
                ),
                'value' => 'space-md'
            ),
        ),
        'choices' => array(
            'custom' => array(
                'margin_top' => array(
                    'label' => __('Margin Top', 'fw'),
                    'desc' => __('Enter margin-top in px', 'fw'),
                    'attr' => array('class' => 'fw-option-width-small'),
                    'type' => 'short-text',
                    'value' => ''
                ),
                'margin_bottom' => array(
                    'label' => __('Margin Bottom', 'fw'),
                    'attr' => array('class' => 'fw-option-width-small'),
                    'desc' => __('Enter margin-bottom in px', 'fw'),
                    'type' => 'short-text',
                    'value' => ''
                ),
            ),
            'no' => array(),
        ),
        'show_borders' => false,
    ),
    'width' => array(
        'label' => __('Width', 'fw'),
        'desc' => __('Select the width size in %', 'fw'),
        'type' => 'radio-text',
        'choices' => array(
            '25' => __('25%', 'fw'),
            '50' => __('50%', 'fw'),
            '100' => __('100%', 'fw'),
        ),
        'custom' => 'custom_width',
        'value' => '100'
    ),
    'bg_color' => array(
        'label' => __('Color', 'fw'),
        'desc' => __('Select divider color', 'fw'),
        'value' => '',
        'type' => 'color-picker'
    ),
    'special_divider' => array(
        'type' => 'multi-picker',
        'label' => false,
        'desc' => false,
        'picker' => array(
            'selected_value' => array(
                'label' => __('Add Element', 'fw'),
                'desc' => __('Make a special divider by adding an icon or text to it', 'fw'),
                'attr' => array('class' => 'fw-checkbox-float-left'),
                'value' => 'none',
                'type' => 'radio',
                'choices' => array(
                    'none' => __('None', 'fw'),
                    'text' => __('Text', 'fw'),
                    'icon' => __('Icon', 'fw'),
                ),
            )
        ),
        'choices' => array(
            'text' => array(
                'title_text' => array(
                    'label' => __('', 'fw'),
                    'desc' => __('This text will be displayed on the divider', 'fw'),
                    'type' => 'text',
                    'value' => '',
                ),
                'color' => array(
                    'label' => __('Text Color', 'fw'),
                    'desc' => __('Select the text color', 'fw'),
                    'value' => '',
                    'type' => 'color-picker'
                ),
                'show_bg' => array(
                    'type' => 'switch',
                    'label' => __('Background', 'fw'),
                    'desc' => __('Add a background to your text?', 'fw'),
                    'value' => 'no',
                    'right-choice' => array(
                        'value' => 'yes',
                        'label' => __('Yes', 'fw'),
                    ),
                    'left-choice' => array(
                        'value' => 'no',
                        'label' => __('No', 'fw'),
                    ),
                ),
                'position' => array(
                    'label' => __('Position', 'fw'),
                    'desc' => __('Select text position', 'fw'),
                    'type' => 'image-picker',
                    'value' => '',
                    'choices' => array(
                        'title-left' => array(
                            'small' => array(
                                'height' => 50,
                                'src' => XS_IMAGES . '/image-picker/left-position.jpg',
                                'title' => __('Left', 'fw')
                            ),
                        ),
                        '' => array(
                            'small' => array(
                                'height' => 50,
                                'src' => XS_IMAGES . '/image-picker/center-position.jpg',
                                'title' => __('Center', 'fw')
                            ),
                        ),
                        'title-right' => array(
                            'small' => array(
                                'height' => 50,
                                'src' => XS_IMAGES . '/image-picker/right-position.jpg',
                                'title' => __('Right', 'fw')
                            ),
                        ),
                    ),
                ),
                'divider_size' => array(
                    'label' => __('Size', 'fw'),
                    'desc' => __('Select divider size', 'fw'),
                    'attr' => array('class' => 'fw-checkbox-float-left'),
                    'type' => 'radio',
                    'value' => 'fw-divider-size-md',
                    'choices' => array(
                        'fw-divider-size-sm' => __('Small', 'fw'),
                        'fw-divider-size-md' => __('Medium', 'fw'),
                        'fw-divider-size-lg' => __('Large', 'fw'),
                    ),
                ),
            ),
            'icon' => array(
                'icon_class' => array(
                    'type' => 'icon',
                    'label' => __('', 'fw')
                ),
                'color' => array(
                    'label' => __('Icon Color', 'fw'),
                    'desc' => __('Select the icon color', 'fw'),
                    'value' => '',
                    'type' => 'color-picker'
                ),
                'position' => array(
                    'label' => __('Position', 'fw'),
                    'desc' => __('Select icon position', 'fw'),
                    'type' => 'image-picker',
                    'value' => '',
                    'choices' => array(
                        'title-left' => array(
                            'small' => array(
                                'height' => 50,
                                'src' => XS_IMAGES . '/image-picker/left-position.jpg',
                                'title' => __('Left', 'fw')
                            ),
                        ),
                        '' => array(
                            'small' => array(
                                'height' => 50,
                                'src' => XS_IMAGES . '/image-picker/center-position.jpg',
                                'title' => __('Center', 'fw')
                            ),
                        ),
                        'title-right' => array(
                            'small' => array(
                                'height' => 50,
                                'src' => XS_IMAGES . '/image-picker/right-position.jpg',
                                'title' => __('Right', 'fw')
                            ),
                        ),
                    ),
                ),
                'divider_size' => array(
                    'label' => __('Size', 'fw'),
                    'desc' => __('Select divider size', 'fw'),
                    'attr' => array('class' => 'fw-checkbox-float-left'),
                    'type' => 'radio',
                    'value' => 'fw-divider-size-md',
                    'choices' => array(
                        'fw-divider-size-sm' => __('Small', 'fw'),
                        'fw-divider-size-md' => __('Medium', 'fw'),
                        'fw-divider-size-lg' => __('Large', 'fw'),
                    ),
                ),
            ),
            'none' => array(),
        ),
        'show_borders' => false,
    ),
    'link_id' => array(
        'type' => 'text',
        'label' => __('Link ID', 'fw'),
        'desc' => __('Enter a custom CSS id for this divider', 'fw'),
        'help' => sprintf("%s", __('Use this ID in any URL link in the page in order to anchor link to this divider', 'fw')),
        'value' => '',
    ),
    'class' => array(
        'label' => __('Custom Class', 'fw'),
        'desc' => __('Enter custom CSS class', 'fw'),
        'help' => __('you can use this options to add a class and further style the shortcode by adding your custom CSS in the style.css file. This file is located on your server in the /wow-child/style.css', 'fw'),
        'type' => 'text',
        'value' => '',
    ),
);
