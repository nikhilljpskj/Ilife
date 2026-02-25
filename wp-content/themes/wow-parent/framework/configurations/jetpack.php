<?php
/**
 * Jetpack Compatibility File
 * See: http://jetpack.me/
 *
 * @package _spx
 */

/**
 * Add theme support for Infinite Scroll.
 * See: http://jetpack.me/support/infinite-scroll/
 */
function xs_jetpack_setup() {
	add_theme_support( 'infinite-scroll', array(
		'container' => 'main',
		'footer'    => 'page',
	) );
}
add_action( 'after_setup_theme', 'xs_jetpack_setup' );
