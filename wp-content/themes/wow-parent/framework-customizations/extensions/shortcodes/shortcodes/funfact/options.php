<?php

if (!defined('FW'))
    die('Forbidden');

$options = array(
    'funfact_icon' => array(
        'label' => __('Funfact Icon', 'fw'),
        'type' => 'icon',
    ),
    'funfact_number' => array(
        'label' => __('Funfact Number', 'fw'),
        'desc' => __('Add FunFact number which will Counting', 'fw'),
        'type' => 'text',
        'value' => '10',
    ),
    'funfact_title' => array(
        'label' => __('Funfact name', 'fw'),
        'desc' => __('Add FunFact Name', 'fw'),
        'type' => 'text',
        'value' => 'HTML/CSS',
    ),
);
