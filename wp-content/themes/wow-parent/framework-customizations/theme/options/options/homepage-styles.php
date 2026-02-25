<?php

if (!defined('FW')) {
    die('Forbidden');
}

$options = array(
    'homepage' => array(
        'title' => __('HomePage', 'fw'),
        'type' => 'tab',
        'options' => array(
            'home-box' => array(
                'title' => __('HomePage Settings', 'fw'),
                'type' => 'box',
                'options' => array(
                    'homepage_bg' => array(
                        'type' => 'multi-picker',
                        'label' => false,
                        'desc' => false,
                        'value' => array(
                            'bg_style' => 'image',
                        ),
                        'picker' => array(
                            'bg_style' => array(
                                'label' => __('HomePage Background', 'fw'),
                                'type' => 'select',
                                'choices' => array(
                                    'image' => __('Image', 'fw'),
                                    'canvas' => __('Canvas', 'fw'),
                                    'surface' => __('Surface', 'fw'),
                                    'video' => __(' background Video', 'fw')
                                ),
                                'desc' => __('Select background style', 'fw'),
                            )
                        ),
                        'choices' => array(
                            'image' => array(
                                'bg_image' => array(
                                    'type' => 'upload',
                                    'label' => __('Background Image', 'fw'),
                                ),
                            ),
                            'canvas' => array(
                                'canvas_style' => array(
                                    'type' => 'select',
                                    'label' => __('Canvas', 'fw'),
                                    'choices' => array(
                                        'box' => __('Box Effect', 'fw'),
                                        'particle' => __('Particle', 'fw'),
                                        'bubble' => __('Bubble', 'fw'),
                                    )
                                ),
                                'bg_image' => array(
                                    'type' => 'upload',
                                    'label' => __('Background Image', 'fw'),
                                ),
                            ),
                            'surface' => array(
                                'surface_style' => array(
                                    'type' => 'select',
                                    'label' => __('Surface', 'fw'),
                                    'choices' => array(
                                        'blue' => __('Blue Surface', 'fw'),
                                        'red' => __('Red Surface', 'fw')
                                    )
                                )
                            ),
                            'video' => array(
                                'video_link' => array(
                                    'type' => 'text',
                                    'label' => __('Video Link', 'fw'),
                                    'desc' => __('Add your Youtube Video Link', 'fw'),
                                ),
                                'video_image' => array(
                                    'type' => 'upload',
                                    'label' => __('Image', 'fw'),
                                    'desc' => __('This image willload fast.  if your net slow this image will load fast then your video will load next', 'fw'),
                                )
                            ),
                        ),
                        'show_borders' => false,
                    ),
                    'home_overlay' => array(
                        'label' => __('Background Overlay', 'fw'),
                        'type' => 'rgba-color-picker',
                        'value' => 'rgba(0, 0, 0, .5)',
                        'desc' => __('You can change overlay color from here.', 'fw'),
                    ),
                    'homepage_style_settings' => array(
                        'type' => 'multi-picker',
                        'label' => false,
                        'desc' => false,
                        'picker' => array(
                            'homepage_style' => array(
                                'label' => __('Homepage Style', 'fw'),
                                'type' => 'image-picker',
                                'value' => 'home-1',
                                'desc' => __('Select Home page style.', 'fw'),
                                'choices' => array(
                                    'home-1' => array(
                                        'small' => array(
                                            'height' => 70,
                                            'src' => XS_IMAGES . '/image-picker/home1.jpg'
                                        ),
                                        'large' => array(
                                            'height' => 214,
                                            'src' => XS_IMAGES . '/image-picker/home1.jpg'
                                        ),
                                    ),
                                    'home-2' => array(
                                        'small' => array(
                                            'height' => 70,
                                            'src' => XS_IMAGES . '/image-picker/home2.jpg'
                                        ),
                                        'large' => array(
                                            'height' => 214,
                                            'src' => XS_IMAGES . '/image-picker/home2.jpg'
                                        ),
                                    ),
                                    'home-3' => array(
                                        'small' => array(
                                            'height' => 70,
                                            'src' => XS_IMAGES . '/image-picker/home3.jpg'
                                        ),
                                        'large' => array(
                                            'height' => 214,
                                            'src' => XS_IMAGES . '/image-picker/home3.jpg'
                                        ),
                                    ),
                                    'home-4' => array(
                                        'small' => array(
                                            'height' => 70,
                                            'src' => XS_IMAGES . '/image-picker/home4.jpg'
                                        ),
                                        'large' => array(
                                            'height' => 214,
                                            'src' => XS_IMAGES . '/image-picker/home4.jpg'
                                        ),
                                    ),
                                    'home-6' => array(
                                        'small' => array(
                                            'height' => 70,
                                            'src' => XS_IMAGES . '/image-picker/home7.jpg'
                                        ),
                                        'large' => array(
                                            'height' => 214,
                                            'src' => XS_IMAGES . '/image-picker/home7.jpg'
                                        ),
                                    ),
                                    'home-7' => array(
                                        'small' => array(
                                            'height' => 70,
                                            'src' => XS_IMAGES . '/image-picker/home8.jpg'
                                        ),
                                        'large' => array(
                                            'height' => 214,
                                            'src' => XS_IMAGES . '/image-picker/home8.jpg'
                                        ),
                                    ),
                                    'home-8' => array(
                                        'small' => array(
                                            'height' => 70,
                                            'src' => XS_IMAGES . '/image-picker/coming-soon.jpg'
                                        ),
                                        'large' => array(
                                            'height' => 214,
                                            'src' => XS_IMAGES . '/image-picker/coming-soon.jpg'
                                        ),
                                    ),
                                    'home-5' => array(
                                        'small' => array(
                                            'height' => 70,
                                            'src' => XS_IMAGES . '/image-picker/home5.jpg'
                                        ),
                                        'large' => array(
                                            'height' => 214,
                                            'src' => XS_IMAGES . '/image-picker/home5.jpg'
                                        ),
                                    ),
                                    'slider' => array(
                                        'small' => array(
                                            'height' => 70,
                                            'src' => XS_IMAGES . '/image-picker/slider.jpg'
                                        ),
                                        'large' => array(
                                            'height' => 214,
                                            'src' => XS_IMAGES . '/image-picker/slider.jpg'
                                        ),
                                    ),
                                ),
                            ),
                        ),
                        'choices' => array(
                            //slider
                            'slider' => array(
                                'slider_style' => array(
                                    'label' => __('Slider', 'fw'),
                                    'type' => 'addable-popup',
                                    'desc' => __('Add Slider Image And and Text.', 'fw'),
                                    'template' => '{{- slider_title }}',
                                    'popup-options' => array(
                                        'slider_image' => array(
                                            'label' => __('Slider Image', 'fw'),
                                            'desc' => __('Upload Slider Image.', 'fw'),
                                            'type' => 'upload',
                                        ),
                                        'slider_title' => array(
                                            'label' => __('Slider Title', 'fw'),
                                            'type' => 'text',
                                            'value' => 'wow %sLanding Page%s Wordpress Theme',
                                            'desc' => __('Add Slider Heading Title. %s for bold Text', 'fw'),
                                        ),
                                        'slider_subtitle' => array(
                                            'label' => __('Slider Sub Title', 'fw'),
                                            'type' => 'text',
                                            'value' => 'wow Just Awesome,  build your Wordpress Theme on the fly',
                                            'desc' => __('Add Slider Heading Title.', 'fw'),
                                        ),
                                        'slider_button' => array(
                                            'label' => __('Button', 'fw'),
                                            'type' => 'addable-popup',
                                            'desc' => __('Add Slider button button', 'fw'),
                                            'template' => 'Button : {{- btn_label }}',
                                            'popup-options' => array(
                                                'btn_style' => array(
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
                                                'btn_label' => array(
                                                    'label' => __('Button Label', 'fw'),
                                                    'desc' => __('This is the text that appears on your button', 'fw'),
                                                    'type' => 'text',
                                                    'value' => 'Read More'
                                                ),
                                                'btn_link' => array(
                                                    'label' => __('Button Link', 'fw'),
                                                    'desc' => __('Where should your button link to', 'fw'),
                                                    'type' => 'text',
                                                    'value' => '#'
                                                ),
                                                'btn_target' => array(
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
                                            )
                                        ),
                                    ),
                                ),
                            ),
                            'home-1' => array(
                                'mailchimp' => array(
                                    'type' => 'text',
                                    'label' => __('Mailchimp URL', 'fw'),
                                    'desc' => __('Add mailchimp OptIn URL. you can check this how to get optin Mailchimp OptIn URL <b>http://goo.gl/vjnzZm</b>', 'fw'),
                                
                                )
                            ),
                            'home-2' => array(
                                'side_image' => array(
                                    'type' => 'upload',
                                    'label' => __('Right side Image', 'fw'),
                                    'desc' => __('Upload any image mobile or whatever.  which will display in right side.  you can use it blank. so only left side text will show in home page', 'fw'),
                                )
                            ),
                            'home-4' => array(
                                'email' => array(
                                    'type' => 'text',
                                    'label' => __('Form Email', 'fw'),
                                    'desc' => __('Add Email Address. which you recive email', 'fw'),
                                    'value' => __('example@example.com', 'fw'),
                                ),
                                'title' => array(
                                    'type' => 'text',
                                    'label' => __('Form Title', 'fw'),
                                    'value' => __('TRY OUR SERVICE', 'fw'),
                                ),
                                'button_text' => array(
                                    'type' => 'text',
                                    'label' => __('Button Text', 'fw'),
                                    'value' => __('Lets Try Free', 'fw'),
                                )
                            ),
                            'home-5' => array(
                                'bottom_image' => array(
                                    'type' => 'upload',
                                    'label' => __('Bottom Image', 'fw'),
                                )
                            ),
                            'home-6' => array(
                                'right_video_link' => array(
                                    'type' => 'text',
                                    'label' => __('Video link', 'fw'),
                                    'desc' => __('Add your youtube or vimeo video link.  youtube video link will be embed video link', 'fw'),
                                    'value' => __('http://player.vimeo.com/video/104566183', 'fw'),
                                )
                            ),
                            'home-7' => array(
                                'date' => array(
                                    'type' => 'text',
                                    'label' => __('Date', 'fw'),
                                    'desc' => __('Date', 'fw'),
                                    'value' => __('Saturday, Nov 29 11:00 PM — 6:00 PM', 'fw'),
                                ),
                                'event' => array(
                                    'type' => 'date-picker',
                                    'label' => __('Events Countdown', 'fw'),
                                    'desc' => __('Add event date from here', 'fw'),
                                    'value' => '',
                                )
                            ),
                            'home-8' => array(
                                'event' => array(
                                    'type' => 'date-picker',
                                    'label' => __('Countdown', 'fw'),
                                    'desc' => __('Add countdown date from here', 'fw'),
                                    'value' => '',
                                ),
                                'subscribe' => array(
                                    'type' => 'text',
                                    'label' => __('Subscription Title', 'fw'),
                                    'desc' => __('Subscription title', 'fw'),
                                    'value' => __('Subscribe with us. to get update . When our SIte Will Be publish', 'fw'),
                                ),
                                'mailchimp' => array(
                                    'type' => 'text',
                                    'label' => __('Mailchimp URL', 'fw'),
                                    'desc' => __('Add mailchimp OptIn URL. you can check this how to get optin Mailchimp OptIn URL <b>http://goo.gl/vjnzZm</b>', 'fw'),
                               
                                )
                            ),
                        ),
                        'show_borders' => false,
                    ),
                    'home_title' => array(
                        'label' => __('Title', 'fw'),
                        'type' => 'text',
                        'value' => 'Launce your %sstartup with wow%s landing Page Theme',
                        'desc' => __('%s will be bold font. use this like %sstartup%s if you just use startup  text will be normal.', 'fw'),
                    ),
                    'home_subtitle' => array(
                        'label' => __('Sub Title', 'fw'),
                        'type' => 'textarea',
                        'value' => 'wow ultimate landing page builder save your tons of time to design your website, Loren ipsum dolar sit amet cool Apps showcase ',
                        'desc' => __('Add home page Message.', 'fw'),
                    ),
                    'home_button' => array(
                        'label' => __('Button', 'fw'),
                        'type' => 'addable-popup',
                        'desc' => __('Add Homepage button', 'fw'),
                        'template' => 'Button : {{- btn_label }}',
                        'popup-options' => array(
                            'btn_style' => array(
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
                            'btn_label' => array(
                                'label' => __('Button Label', 'fw'),
                                'desc' => __('This is the text that appears on your button', 'fw'),
                                'type' => 'text',
                                'value' => 'Read More'
                            ),
                            'btn_link' => array(
                                'label' => __('Button Link', 'fw'),
                                'desc' => __('Where should your button link to', 'fw'),
                                'type' => 'text',
                                'value' => '#'
                            ),
                            'btn_target' => array(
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
                        )
                    ),
                    'typography-box' => array(
                        'title' => __('HomePage Typography', 'fw'),
                        'type' => 'box',
                        'options' => array(
                            'home_title_h1' => array(
                                'label' => __('Home Title Typography', 'fw'),
                                'type' => 'typography',
                                'value' => array(
                                    'size' => 40,
                                    'family' => 'Verdana',
                                    'style' => 'normal',
                                    'color' => '#fff'
                                ),
                                'components' => array(
                                    'family' => true,
                                    'size' => true,
                                    'color' => true
                                ),
                                'desc' => __('This is for home page main title .', 'fw'),
                            ),
                            'home_title_h3' => array(
                                'label' => __('Home SubTitle Typography', 'fw'),
                                'type' => 'typography',
                                'value' => array(
                                    'size' => 18,
                                    'family' => 'Verdana',
                                    'style' => 'normal',
                                    'color' => '#fff'
                                ),
                                'components' => array(
                                    'family' => true,
                                    'size' => true,
                                    'color' => true
                                ),
                                'desc' => __('This is for home page main sub title.', 'fw'),
                            ),
                        ),
                    ),
                ),
            )
        ),
    )
);
