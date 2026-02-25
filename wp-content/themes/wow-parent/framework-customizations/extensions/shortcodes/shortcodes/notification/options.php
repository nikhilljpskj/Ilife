<?php

if (!defined('FW')) {
    die('Forbidden');
}

$options = array(
    'type' => array(
        'label' => __('Type', 'fw'),
        'desc' => __('Select the notification type', 'fw'),
        'value' => 'fw-alert-info',
        'type' => 'image-picker',
        'choices' => array(
            'success' => array(
                'small' => array(
                    'height' => 50,
                    'src' => XS_IMAGES . '/image-picker/notification-congratulation.jpg',
                    'title' => __('Congratulations', 'fw')
                ),
            ),
            'info' => array(
                'small' => array(
                    'height' => 50,
                    'src' => XS_IMAGES . '/image-picker/notification-information.jpg',
                    'title' => __('Information', 'fw')
                ),
            ),
            'warning' => array(
                'small' => array(
                    'height' => 50,
                    'src' => XS_IMAGES . '/image-picker/notification-warning.jpg',
                    'title' => __('Alert', 'fw')
                ),
            ),
            'danger' => array(
                'small' => array(
                    'height' => 50,
                    'src' => XS_IMAGES . '/image-picker/notification-error.jpg',
                    'title' => __('Error', 'fw')
                ),
            ),
        ),
    ),
    'message' => array(
        'label' => __('Message', 'fw'),
        'desc' => __('Notification message', 'fw'),
        'type' => 'text',
        'value' => __('Message!', 'fw'),
    ),
);
