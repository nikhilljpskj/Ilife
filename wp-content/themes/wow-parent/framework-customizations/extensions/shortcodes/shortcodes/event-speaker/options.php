<?php

if (!defined('FW'))
    die('Forbidden');

$options = array(
    'day' => array(
        'label' => __('Day', 'fw'),
        'type' => 'text',
        'value' => 'DAY ONE',
    ),
    'date' => array(
        'label' => __('Date', 'fw'),
        'desc' => __('Skille Name', 'fw'),
        'type' => 'text',
        'value' => '11-11-2015',
    ),
    'tabs' => array(
        'type' => 'addable-popup',
        'label' => __('Tabs', 'fw'),
        'popup-title' => __('Add/Edit Speaker', 'fw'),
        'desc' => __('Add Event Speaker', 'fw'),
        'template' => '{{=title}}',
        'popup-options' => array(
            'time' => array(
                'label' => __('Time', 'fw'),
                'desc' => __('Enter the Time', 'fw'),
                'type' => 'text',
                'value' => __('', 'fw'),
            ),
            'title' => array(
                'label' => __('Topic Title', 'fw'),
                'desc' => __('Enter the Speaker topic', 'fw'),
                'type' => 'text',
                'value' => __('', 'fw'),
            ),
            'image' => array(
                'label' => __('Speaker', 'fw'),
                'desc' => __('Add Speaker small image', 'fw'),
                'type' => 'upload',
            ),
            'content' => array(
                'label' => __('Content', 'fw'),
                'desc' => __('Enter the Topic content', 'fw'),
                'type' => 'wp-editor',
                'tinymce' => true,
                'reinit' => true,
            ),
            'opened' => array(
                'type' => 'switch',
                'label' => __('Default State', 'fw'),
                'desc' => __('Set the default state for the Speaker Topic', 'fw'),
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
            'name' => array(
                'label' => __('Speaker Name', 'fw'),
                'type' => 'text',
            ),
            'position' => array(
                'label' => __('Speaker Position', 'fw'),
                'type' => 'text',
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
