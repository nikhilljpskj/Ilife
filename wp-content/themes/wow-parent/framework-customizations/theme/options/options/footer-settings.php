<?php

if (!defined('FW')) {
    die('Forbidden');
}

$options = array(
    'footer_settings' => array(
        'title' => __('Footer Settings', 'fw'),
        'type' => 'tab',
        'options' => array(
            'footer_box' => array(
                'title' => __('Footer Settings', 'fw'),
                'type' => 'box',
                'options' => array(
                    'footer' => array(
                        'type' => 'multi-picker',
                        'label' => false,
                        'desc' => false,
                        'picker' => array(
                            'footer_style' => array(
                                'label' => __('Footer Style', 'fw'),
                                'type' => 'image-picker',
                                'value' => 'footer-1',
                                'desc' => __('Select Footer style.', 'fw'),
                                'choices' => array(
                                    'footer-1' => array(
                                        'small' => array(
                                            'height' => 70,
                                            'src' => XS_IMAGES . '/image-picker/footer1.jpg'
                                        ),
                                        'large' => array(
                                            'height' => 214,
                                            'src' => XS_IMAGES . '/image-picker/footer1.jpg'
                                        ),
                                    ),
                                    'footer-2' => array(
                                        'small' => array(
                                            'height' => 70,
                                            'src' => XS_IMAGES . '/image-picker/footer2.jpg'
                                        ),
                                        'large' => array(
                                            'height' => 214,
                                            'src' => XS_IMAGES . '/image-picker/footer2.jpg'
                                        ),
                                    ),
                                    'footer-5' => array(
                                        'small' => array(
                                            'height' => 70,
                                            'src' => XS_IMAGES . '/image-picker/footer5.jpg'
                                        ),
                                        'large' => array(
                                            'height' => 214,
                                            'src' => XS_IMAGES . '/image-picker/footer5.jpg'
                                        ),
                                    ),
                                ),
                            ),
                        ),
                        'choices' => array(
                            'footer-1' => array(
                                'footer_heading' => array(
                                    'label' => __('Footer text', 'fw'),
                                    'type' => 'text',
                                    'value' => '©XpeedStudio . All Rights Reserved.',
                                    'desc' => __('Footer text.', 'fw'),
                                ),
                                'link' => array(
                                    'type' => 'addable-popup',
                                    'label' => __('Add Links', 'fw'),
                                    'desc' => __('Add your social profiles', 'fw'),
                                    'template' => '{{=title}}',
                                    'popup-options' => array(
                                        'title' => array(
                                            'label' => __('title', 'fw'),
                                            'desc' => __('Enter title', 'fw'),
                                            'type' => 'text',
                                        ),
                                        'link' => array(
                                            'label' => __('Link', 'fw'),
                                            'desc' => __('Enter your URL link ( dont forget to add <b>http://</b>)', 'fw'),
                                            'type' => 'text',
                                        )
                                    ),
                                ),
                            ),
                            'footer-2' => array(
                                'footer_heading' => array(
                                    'label' => __('Footer text', 'fw'),
                                    'type' => 'text',
                                    'value' => '©XpeedStudio . All Rights Reserved.',
                                    'desc' => __('Footer text.', 'fw'),
                                ),
                                'subtitle' => array(
                                    'type' => 'text',
                                    'label' => __('Footer Middle text', 'fw'),
                                )
                            ),
                            'footer-5' => array(
                                'footer_heading' => array(
                                    'label' => __('Footer text', 'fw'),
                                    'type' => 'text',
                                    'value' => '©XpeedStudio . All Rights Reserved.',
                                    'desc' => __('Footer text.', 'fw'),
                                ),
                                'footer_add_heading' => array(
                                    'label' => __('Address Title', 'fw'),
                                    'type' => 'text',
                                    'value' => 'New York, NY.',
                                    'desc' => __('Footer text.', 'fw'),
                                ),
                                'footer_addrs' => array(
                                    'label' => __('Address', 'fw'),
                                    'type' => 'text',
                                    'value' => '62 West 55th Street, Suite 302<br>',
                                    'desc' => __('Footer text.', 'fw'),
                                ),
                                'footer_addrs2' => array(
                                    'label' => __('Address line 2', 'fw'),
                                    'type' => 'text',
                                    'value' => 'New York, NY, 10230',
                                    'desc' => __('Footer text.', 'fw'),
                                ),
                            ),
                        ),
                    ),
                    'footer_logo' => array(
                        'label' => __('footer logo', 'fw'),
                        'type' => 'upload',
                        'value' => '',
                        'desc' => __('Upload footer logo.', 'fw'),
                    ),
                    'bg_color' => array(
                        'label' => __('Background Color', 'fw'),
                        'type' => 'color-picker',
                        'value' => '#F5F5F5',
                        'desc' => __('Footer background color.', 'fw'),
                    ),
                    'text_color' => array(
                        'label' => __(' Text Color', 'fw'),
                        'type' => 'color-picker',
                        'value' => '#4A4A4A',
                        'desc' => __('Footer text color.', 'fw'),
                    ),
                    'socials' => array(
                        'type' => 'addable-popup',
                        'label' => __('Social Links', 'fw'),
                        'desc' => __('Add your social profiles', 'fw'),
                        'template' => '{{=social_name}}',
                        'popup-options' => array(
                            'social_name' => array(
                                'label' => __('Name', 'fw'),
                                'desc' => __('Enter a name (it is for internal use and will not appear on the front end)', 'fw'),
                                'type' => 'text',
                            ),
                            'icon_class' => array(
                                'type' => 'icon',
                                'value' => 'fa fa-adn',
                                'label' => '',
                            ),
                            'social-link' => array(
                                'label' => __('Link', 'fw'),
                                'desc' => __('Enter your social URL link ( dont forget to add <b>http://</b>)', 'fw'),
                                'type' => 'text',
                            )
                        ),
                    ),
                ),
            ),
        ),
    ),
);
