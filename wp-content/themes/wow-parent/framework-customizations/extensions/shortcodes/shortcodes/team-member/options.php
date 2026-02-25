<?php

if (!defined('FW')) {
    die('Forbidden');
}

$options = array(
    'image_group' => array(
        'type' => 'group',
        'options' => array(
            'image' => array(
                'label' => __('Image', 'fw'),
                'desc' => __('Upload an image', 'fw'),
                'type' => 'upload'
            ),
            'round_image' => array(
                'type' => 'switch',
                'label' => __('', 'fw'),
                'desc' => __('Make image round?', 'fw'),
                'value' => '',
                'right-choice' => array(
                    'value' => 'fw-team-circle',
                    'label' => __('Yes', 'fw'),
                ),
                'left-choice' => array(
                    'value' => '',
                    'label' => __('No', 'fw'),
                ),
            ),
        )
    ),
    'name' => array(
        'label' => __('Name', 'fw'),
        'desc' => __('Enter the team member name', 'fw'),
        'type' => 'text',
        'value' => ''
    ),
    'job' => array(
        'label' => __('Job Title', 'fw'),
        'desc' => __('Enter the job title', 'fw'),
        'type' => 'text',
        'value' => ''
    ),
    'desc' => array(
        'label' => __('Description', 'fw'),
        'desc' => __('Enter team member description', 'fw'),
        'value' => '',
        'type' => 'textarea',
//        'type' => 'wp-editor',
//        'tinymce' => true,
//        'reinit' => true,
    ),
    'socials' => array(
        'type' => 'addable-popup',
        'label' => __('Social Links', 'fw'),
        'desc' => __('Add social links', 'fw'),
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
                'desc' => __('Enter your social URL link', 'fw'),
                'type' => 'text',
            )
        ),
    ),
    'class' => array(
        'label' => __('Custom Class', 'fw'),
        'desc' => __('Enter custom CSS class', 'fw'),
        'type' => 'text',
        'value' => '',
        'help' => __('you can use this options to add a class and further style the shortcode by adding your custom CSS in the style.css file. This file is located on your server in the /wow-child/style.css.', 'fw'),
    ),
);
