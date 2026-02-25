<?php

if (!defined('FW')) {
    die('Forbidden');
}

$options = array(
    'title' => array(
        'label' => __('Title', 'fw'),
        'desc' => __('Option Testimonials Title', 'fw'),
        'type' => 'text',
    ),
    'testimonials' => array(
        'label' => __('Testimonials', 'fw'),
        'popup-title' => __('Add/Edit Testimonial', 'fw'),
        'desc' => __('Here you can add, remove and edit your Testimonials.', 'fw'),
        'type' => 'addable-popup',
        'template' => '{{=author_name}}',
        'popup-options' => array(
            'content' => array(
                'label' => __('Quote', 'fw'),
                'desc' => __('Enter the testimonial here', 'fw'),
                'type' => 'textarea',
                'teeny' => true
            ),
            'author_avatar' => array(
                'label' => __('Image', 'fw'),
                'desc' => __('Either upload a new, or choose an existing image from your media library', 'fw'),
                'type' => 'upload',
            ),
            'author_name' => array(
                'label' => __('Name', 'fw'),
                'desc' => __('Enter the Name of the Person to quote', 'fw'),
                'type' => 'text'
            ),
            'author_job' => array(
                'label' => __('Position', 'fw'),
                'desc' => __('Can be used for a job description', 'fw'),
                'type' => 'text'
            ),
        )
    ),
    'autoplay' => array(
        'label' => __('Auto play', 'fw'),
        'type' => 'switch',
        'right-choice' => array(
            'value' => 'true',
            'label' => __('Yes', 'fw')
        ),
        'left-choice' => array(
            'value' => 'false',
            'label' => __('no', 'fw')
        ),
        'value' => 'false',
        'desc' => __('If you set yes testimonial will auto slide.', 'fw'),
    ),
    'slide_control' => array(
        'label' => __('Slide control', 'fw'),
        'type' => 'switch',
        'right-choice' => array(
            'value' => 'true',
            'label' => __('Yes', 'fw')
        ),
        'left-choice' => array(
            'value' => 'y',
            'label' => __('no', 'fw')
        ),
        'value' => 'true',
        'desc' => __('If you set No testimonial bottom control dots will be hide.', 'fw'),
    ),
    'slide_img' => array(
        'label' => __('Hide all Testmonial image ?', 'fw'),
        'type' => 'switch',
        'right-choice' => array(
            'value' => 'yes',
            'label' => __('Yes', 'fw')
        ),
        'left-choice' => array(
            'value' => 'no',
            'label' => __('no', 'fw')
        ),
        'value' => 'no',
        'desc' => __('If you set yes testimonial all Images will be hide.', 'fw'),
    ),
    
);
