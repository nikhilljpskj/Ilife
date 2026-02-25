<?php

if (!defined('FW'))
    die('Forbidden');

$options = array(
    'partner_img' => array(
        'label' => __('Partner Image', 'fw'),
        'type' => 'upload',
    ),
    'partner_link' => array(
        'label' => __('Partner Link', 'fw'),
        'desc' => __('if you want you can use partner link also. or just Leave it blank', 'fw'),
        'type' => 'text',
    ),
);
