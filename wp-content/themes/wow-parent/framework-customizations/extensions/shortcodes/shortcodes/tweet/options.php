<?php

if (!defined('FW'))
    die('Forbidden');

$options = array(
    'twitterpost' => array(
        'label' => __('Show Twitter Post', 'fw'),
        'type' => 'short-text',
        'value' => '3',
        'desc' => __('How many post will be display', 'fw'),
    ),
    'twitterid' => array(
        'label' => __('Twitter Widget ID', 'fw'),
        'desc' => __('you need twitter feed id. check this easily you can create twitter ID http://goo.gl/YFwdZN', 'fw'),
        'type' => 'text',
        'value' => '569000074533814272',
    ),
);
