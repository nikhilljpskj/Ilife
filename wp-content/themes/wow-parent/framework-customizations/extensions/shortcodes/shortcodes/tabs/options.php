<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$template_directory = get_template_directory_uri();
$options = array(

    'tabs_position_picker' => array(
        'type'  => 'multi-picker',
        'label' => false,
        'desc'  => false,
        'picker' => array(
            'tabs_type' => array(
                'label' => __('Type', 'fw'),
                'type'  => 'image-picker',
                'value' => '',
                'desc'  => __('Choose the tabs type', 'fw'),
                'choices' => array(
                    'one' => array(
                        'small' => array(
                            'height' => 75,
                            'src' => XS_IMAGES .'/image-picker/framed-top.jpg',
                        ),
                        'large' => array(
                            'height' => 208,
                            'src' => XS_IMAGES .'/image-picker/framed-top.jpg'
                        ),
                    ),
                    'two' => array(
                        'small' => array(
                            'height' => 75,
                            'src' => XS_IMAGES .'/image-picker/framed-side.jpg',
                        ),
                        'large' => array(
                            'height' => 208,
                            'src' => XS_IMAGES .'/image-picker/framed-side.jpg'
                        ),
                    ),
                    'three' => array(
                        'small' => array(
                            'height' => 75,
                            'src' => XS_IMAGES .'/image-picker/minimal-top.jpg',
                        ),
                        'large' => array(
                            'height' => 208,
                            'src' => XS_IMAGES .'/image-picker/minimal-top.jpg'
                        ),
                    ),
                    'four' => array(
                        'small' => array(
                            'height' => 75,
                            'src' => XS_IMAGES .'/image-picker/minimal-side.jpg',
                        ),
                        'large' => array(
                            'height' => 208,
                            'src' => XS_IMAGES .'/image-picker/minimal-side.jpg'
                        ),
                    ),
                ),
            ),
        ),
        'choices' => array(
            'one' => array(
                'tabs_justified' => array(
                    'type'  => 'switch',
                    'value' => '',
                    'label' => __('', 'fw'),
                    'desc'  => __('Make tabs justified', 'fw'),
                    'left-choice' => array(
                        'value' => '',
                        'label' => __('No', 'fw'),
                    ),
                    'right-choice' => array(
                        'value' => 'nav-justified',
                        'label' => __('Yes', 'fw'),
                    )
                ),
            ),
            'three' => array(
                'tabs_justified' => array(
                    'type'  => 'switch',
                    'value' => '',
                    'label' => __('', 'fw'),
                    'desc'  => __('Make tabs justified', 'fw'),
                    'left-choice' => array(
                        'value' => '',
                        'label' => __('No', 'fw'),
                    ),
                    'right-choice' => array(
                        'value' => 'nav-justified',
                        'label' => __('Yes', 'fw'),
                    )
                ),
            )
        )
    ),
	'tabs' => array(
		'type'          => 'addable-popup',
		'label'         => __( 'Tabs', 'fw' ),
		'popup-title'   => __( 'Add/Edit Tab', 'fw' ),
		'desc'          => __( 'Add tabs', 'fw' ),
		'template'      => '{{=tab_title}}',
		'popup-options' => array(
            'tab_title' => array(
                'type' => 'group',
                'options' => array(
                    'tab_title'   => array(
                        'type'  => 'text',
                        'label' => __('Title', 'fw'),
                        'desc' => __('Enter tab title', 'fw')
                    ),
                    'tab_icon' => array(
                        'type' => 'icon',
                        'label' => __( 'Icon', 'fw' ),
                        'desc' => __( 'Choose tab icon', 'fw' )
                    ),
                )
            ),
            'content' => array(
                'type' => 'group',
                'options' => array(
                    'tab_content_title'   => array(
                        'type'  => 'text',
                        'label' => __('Content Title', 'fw'),
                        'desc' => __('Enter content title', 'fw')
                    ),
                    'tab_content' => array(
                        'type'   => 'wp-editor',
                        'teeny'  => true,
                        'reinit' => true,
                        'label' => __('Tab Content', 'fw'),
                        'desc' => __('Enter tab content', 'fw')
                    )
                )
            )

		)
	),
    'class'  => array(
        'attr'  => array( 'class' => 'border-bottom-none'),
        'label'   => __( 'Custom Class', 'fw' ),
        'desc'    => __( 'Enter custom CSS class', 'fw' ),
        'type'    => 'text',
        'help' => __('You can use this class to further style this shortcode by adding your custom CSS in the <strong>style.css</strong> file. This file is located on your server in the <strong>child-theme</strong> folder.','fw'),
        'value' => '',
    ),
);