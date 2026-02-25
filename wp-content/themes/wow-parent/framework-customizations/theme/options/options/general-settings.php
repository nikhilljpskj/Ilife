<?php

if (!defined('FW')) {
    die('Forbidden');
}

$colors = array('color_1' => '#96243a','color_2' => '#17284d','color_3' => '#71c7e0', 'color_4' => '#ffffff', 'color_5' => '#2b303d');
$admin_url = admin_url();
$color_settings = fw_get_db_settings_option('color_settings', $colors);
$template_directory = get_template_directory_uri();

$options = array(
    'general' => array(
        'title' => __('General', 'fw'),
        'type' => 'tab',
        'options' => array(
            'general-box' => array(
                'title' => __('General Settings', 'fw'),
                'type' => 'box',
                'options' => array(
                    'menu_logo' => array(
                        'label' => __('Menu Logo', 'fw'),
                        'desc' => __('Add your website menu logo', 'fw'),
                        'type' => 'upload',
                    ),
                    'menu_logo' => array(
                        'label' => __('Menu Logo', 'fw'),
                        'desc' => __('Add your website menu logo', 'fw'),
                        'type' => 'upload',
                    ),
                    'home_logo' => array(
                        'label' => __('Home Logo', 'fw'),
                        'desc' => __('Add your Home page logo', 'fw'),
                        'type' => 'upload'
                    ),
                    'favicon' => array(
                        'label' => __('Favicon', 'fw'),
                        'desc' => __('Upload a favicon image', 'fw'),
                        'type' => 'upload'
                    ),
                    'loader' => array(
                        'label' => __('Pre loader', 'fw'),
                        'desc' => __('Upload a preloader image (size 80px 80px). you can create preloader image from http://preloaders.net/en/circular', 'fw'),
                        'type' => 'upload',
                    ),
                    
                    'menu_style' => array(
                        'label' => __('Menu Style', 'fw'),
                        'type' => 'image-picker',
                        'value' => 'menu-1',
                        'desc' => __('We have 3 types of menu. first one is logo with background, second one fixed nav and third one hidden menu when you scroll down it will be visible in top.', 'fw'),
                        'choices' => array(
                            'menu-1' => array(
                                'small' => array(
                                    'height' => 70,
                                    'src' => XS_IMAGES . '/image-picker/menu1.jpg'
                                ),
                                'large' => array(
                                    'height' => 214,
                                    'src' => XS_IMAGES . '/image-picker/menu1.jpg'
                                ),
                            ),
                            'menu-2' => array(
                                'small' => array(
                                    'height' => 70,
                                    'src' => XS_IMAGES . '/image-picker/menu2.jpg'
                                ),
                                'large' => array(
                                    'height' => 214,
                                    'src' => XS_IMAGES . '/image-picker/menu2.jpg'
                                ),
                            ),
                            'menu-3' => array(
                                'small' => array(
                                    'height' => 70,
                                    'src' => XS_IMAGES . '/image-picker/menu3.jpg'
                                ),
                                'large' => array(
                                    'height' => 214,
                                    'src' => XS_IMAGES . '/image-picker/menu3.jpg'
                                ),
                            ),
                            'menu-4' => array(
                                'small' => array(
                                    'height' => 70,
                                    'src' => XS_IMAGES . '/image-picker/menu4.jpg'
                                ),
                                'large' => array(
                                    'height' => 214,
                                    'src' => XS_IMAGES . '/image-picker/menu4.jpg'
                                ),
                            ),
                        ),
                    ),
                    'menu_postion' => array(
                        'label' => __('Menu Postion', 'fw'),
                        'type' => 'switch',
                        'right-choice' => array(
                            'value' => 'right',
                            'label' => __('right', 'fw')
                        ),
                        'left-choice' => array(
                            'value' => 'left',
                            'label' => __('left', 'fw')
                        ),
                        'value' => 'right',
                        'desc' => __('Select your prefered logo position.', 'fw'),
                    ),

                ),
            ),
        )
    )
);
