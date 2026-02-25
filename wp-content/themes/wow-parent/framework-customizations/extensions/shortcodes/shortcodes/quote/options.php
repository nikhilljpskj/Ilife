<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$template_directory = get_template_directory_uri();
$options = array(
	'text_align' => array(
		'label' => __( 'Text Alignment', 'fw' ),
		'desc'  => __( 'Select the prefered text alignment', 'fw' ),
		'type'  => 'image-picker',
		'value' => '',
		'choices' => array(
			'fw-quote-left' => array(
				'small' => array(
					'height' => 50,
					'src' => XS_IMAGES .'/image-picker/left-position.jpg',
					'title' => __('Left','fw')
				),
			),
			'fw-quote-center' => array(
				'small' => array(
					'height' => 50,
					'src' => XS_IMAGES .'/image-picker/center-position.jpg',
					'title' => __('Center','fw')
				),
			),
			'fw-quote-right' => array(
				'small' => array(
					'height' => 50,
					'src' => XS_IMAGES .'/image-picker/right-position.jpg',
					'title' => __('Right','fw')
				),
			),
		),
	),
	'text'  => array(
		'label'   => __( 'Text', 'fw' ),
		'desc'    => __( 'Enter quote text', 'fw' ),
		'value'   => '',
		'type'    => 'wp-editor',
		'tinymce' => true,
		'reinit'  => true,
		'wpautop' => false,
	),
    'text_group' => array(
        'type' => 'group',
        'options' => array(
            'author'  => array(
                'label' => __( 'Author', 'fw' ),
                'desc'  => __( 'Enter the quote author', 'fw' ),
                'type'  => 'text',
                'value' => ''
            ),
            'author_link'   => array(
                'label' => __( 'Link', 'fw' ),
                'desc'  => __( 'Enter the author link', 'fw' ),
                'type'  => 'text',
                'value' => ''
            ),
        )
    ),
	'font_size' => array(
		'label' => __( 'Font Size', 'fw' ),
		'desc'  => __( 'Select font size', 'fw' ),
		'attr'  => array( 'class' => 'fw-checkbox-float-left' ),
		'type'  => 'radio',
		'value' => 'fw-quote-md',
		'choices' => array(
			'fw-quote-sm' => __( 'Small', 'fw' ),
			'fw-quote-md' => __( 'Medium', 'fw' ),
			'fw-quote-lg' => __( 'Large', 'fw' ),
		),
	),
	'class'  => array(
		'label' => __( 'Custom Class', 'fw' ),
		'desc'  => __( 'Enter custom CSS class', 'fw' ),
		'type'  => 'text',
		'value' => '',
		'help'  => __( 'you can use this options to add a class and further style the shortcode by adding your custom CSS in the style.css file. This file is located on your server in the /wow-child/style.css', 'fw' ),
	),
);