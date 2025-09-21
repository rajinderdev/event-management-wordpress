<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

									Theme Product Rating Style Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_rating_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_product_rating_style_options' );
function vb_theme_product_rating_style_options($option) {
	
 	$rating_style =vb_rating_style_options([],true,'product_', __('Product Rating Style','visual-builder'),__('Products Style','visual-builder'));
	
 	unset($rating_style['product_rating_style_heading']); 
 	unset($rating_style['product_rating_between']); 
  	unset($rating_style['product_rating_space']); 
 	unset($rating_style['product_rating_align']); 
 	unset($rating_style['product_rating_text_color']); 
 	unset($rating_style['product_rating_text_typography']); 
  	
  	$rating_style['product_rating_star_size']['type']='select';	     	
 	$rating_style['product_rating_star_size_tablet']['type']='select';	     	
 	$rating_style['product_rating_star_size_mobile']['type']='select';	
 	$rating_style['product_rating_star_size']['options']=vb_font_size_options([],true);
 	$rating_style['product_rating_star_size_tablet']['options']=vb_font_size_options([],true);   	
 	$rating_style['product_rating_star_size_mobile']['options']=vb_font_size_options([],true);
 		     	
	$option=array_replace($option,$rating_style);	
	
	 
	return $option;
}
}	