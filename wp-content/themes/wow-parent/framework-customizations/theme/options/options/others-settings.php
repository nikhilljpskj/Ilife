<?php

if (!defined('FW')) {
    die('Forbidden');
}

$options = array(
    'others_settings' => array(
        'title' => __('Others Settings', 'fw'),
        'type' => 'tab',
        'options' => array(
            'header-others-box' => array(
                'title' => __('Others Settings', 'fw'),
                'type' => 'box',
                'options' => array(
                    'mailchimp' => array(
                        'type' => 'text',
                        'label' => __('Mailchimp URL', 'fw'),
                        'desc' => __('Add mailchimp OptIn URL. you can check this how to get optin Mailchimp OptIn URL <b>http://goo.gl/vjnzZm</b>', 'fw'),
                        'value' => __('http://facebook.us8.list-manage.com/subscribe/post-json?u=85f515a08b87483d03fee7755&id=dff5d2324f', 'fw'),
                    )
                )
            ),
        ),
    ),
);
