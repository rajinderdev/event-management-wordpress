<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

														Theme Single Product Countdown Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_product_countdown_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_single_product_countdown_style_options' );
function vb_theme_single_product_countdown_style_options($option) {	
 
 	$countdown_style =vb_countdown_style_options([],true,'single_product_', __('Single Product Countdown Style','visual-builder'),__('Single Product Style','visual-builder'));
 	unset($countdown_style['single_product_countdown_style_heading']); 
 	unset($countdown_style['single_product_countdown_align']); 
 	unset($countdown_style['single_product_countdown_space']); 
 	unset($countdown_style['single_product_countdown_between']); 
 	unset($countdown_style['single_product_countdown_radius']); 
 	unset($countdown_style['single_product_text_space']); 
	 
  	unset($countdown_style['single_product_countdown_background']); 
 	unset($countdown_style['single_product_countdown_number_color']); 
 	unset($countdown_style['single_product_countdown_text_color']); 
 	unset($countdown_style['single_product_countdown_text_space']); 
	
	$countdown_style["single_product_countdown_number_typography"]['options']=vb_typography_options([],true);
	unset($countdown_style["single_product_countdown_number_typography"]['options']['font_family']); 
	$countdown_style["single_product_countdown_text_typography"]['options']=vb_typography_options([],true);
	unset($countdown_style["single_product_countdown_text_typography"]['options']['font_family']); 
	
 	$option=array_replace($option,$countdown_style);
 
 	return $option;	
}
}