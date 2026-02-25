<?php

if (!defined('FW')) {
    die('Forbidden');
}

$template_directory = get_template_directory_uri();
$options = array(
    
    'tabs' => array(
        'type' => 'addable-popup',
        'label' => __('Tabs', 'fw'),
        'popup-title' => __('Add/Edit Tabs', 'fw'),
        'desc' => __('Add tabs', 'fw'),
        'template' => '{{=title}}',
        'popup-options' => array(
            'title' => array(
                'label' => __('Title', 'fw'),
                'desc' => __('Enter the tab title', 'fw'),
                'type' => 'text',
                'value' => __('', 'fw'),
            ),
            'content' => array(
                'label' => __('Content', 'fw'),
                'desc' => __('Enter the accordion content', 'fw'),
                'type' => 'wp-editor',
                'tinymce' => true,
                'reinit' => true,
            ),
            'opened' => array(
                'type' => 'switch',
                'label' => __('Default State', 'fw'),
                'desc' => __('Set the default state for the tab', 'fw'),
                'help' => __('Only one tab can be opened. If you choose two opened tabs the first one will be set as opened based on the position in the tab list.', 'fw'),
                'value' => '',
                'right-choice' => array(
                    'value' => 'opened',
                    'label' => __('Opened', 'fw'),
                ),
                'left-choice' => array(
                    'value' => '',
                    'label' => __('Closed', 'fw'),
                ),
            ),
            'icon' => array(
                'label' => __('Icon', 'fw'),
                'type' => 'icon',
            ),
        )
    ),
    'class' => array(
        'label' => __('Custom Class', 'fw'),
        'desc' => __('Enter custom CSS class', 'fw'),
        'type' => 'text',
        'value' => '',
        'help' => __('you can use this options to add a class and further style the shortcode by adding your custom CSS in the style.css file. This file is located on your server in the /wow-child/style.css', 'fw'),
    ),
);
