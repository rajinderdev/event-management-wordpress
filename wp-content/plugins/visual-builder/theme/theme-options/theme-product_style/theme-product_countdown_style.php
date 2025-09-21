<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

									Theme Product Countdown Style  Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_countdown_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_product_countdown_style_options' );
function vb_theme_product_countdown_style_options($option) {	
 
 	$countdown_style =vb_countdown_style_options([],true,'product_', __('Product Countdown Style','visual-builder'),__('Products Style','visual-builder'));
 	unset($countdown_style['product_countdown_style_heading']); 
 	unset($countdown_style['product_countdown_align']); 
 	unset($countdown_style['product_countdown_space']); 
 	unset($countdown_style['product_countdown_size']); 
 	unset($countdown_style['product_countdown_between']); 
 	unset($countdown_style['product_countdown_text_space']); 
 	
	
 	$countdown_style['product_countdown_background']['type']='global_color';
	$countdown_style['product_countdown_border']['options']['color']['type']='global_color';	    
 	$countdown_style['product_countdown_shadow']['options']['color']['type']='global_color';	
	
 	$countdown_style['product_countdown_number_color']['type']='global_color';	     	
 	$countdown_style['product_countdown_text_color']['type']='global_color';
		     	
	$option=array_replace($option,$countdown_style);
 
 	return $option;	
}
}