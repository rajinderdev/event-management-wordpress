<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

									Theme Single Product Rating Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_product_rating_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_single_product_rating_style_options' );
function vb_theme_single_product_rating_style_options($option) {
	
 	$rating_style =vb_rating_style_options([],true,'single_product_', __('Single Product Rating Style','visual-builder'),__('Single Product Style','visual-builder'));
	
 	unset($rating_style['single_product_rating_style_heading']); 
 	unset($rating_style['single_product_rating_between']); 
  	unset($rating_style['single_product_rating_space']); 
 	unset($rating_style['single_product_rating_align']); 
 	unset($rating_style['single_product_rating_star_color']); 
 	unset($rating_style['single_product_rating_star_empty_color']); 
 
   	$rating_style["single_product_rating_text_typography"]['options']=vb_typography_options([],true);
	unset($rating_style["single_product_rating_text_typography"]['options']['font_family']); 
 		     	
	$option=array_replace($option,$rating_style);	
	
	 
	return $option;
}
}	

