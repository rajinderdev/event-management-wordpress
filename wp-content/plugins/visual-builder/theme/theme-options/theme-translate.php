<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Translate Options 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if ( ! function_exists( 'vb_theme_translate_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_translate_options');					
function vb_theme_translate_options( $option ) {

	$translate = vb_translate_default( '', true );
		
	if ( ! empty( $translate ) ) {
	foreach ( $translate as $id => $value ) {
		$option[ 'translate_' . $id ] = [
				'name'         => __( 'Orginal', 'visual-builder' ) . ' <strong>"' . $value . '"</strong>',
				'type'         => 'text',
				"group"        => __( 'Translate', 'visual-builder' ),
				'placeholder'   => $value,
				'input_width'  => '100%',
			];
		}
	}

	return $option;
}
}