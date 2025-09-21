<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

									Theme Product Price Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_price_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_product_price_style_options' );
function vb_theme_product_price_style_options($option) {
 
	$product_price =vb_price_style_options([],true,'product_', __('Product Price Style','visual-builder'),__('Products Style','visual-builder'));
 	unset($product_price['product_price_style_heading']); 
 	unset($product_price['product_price_space']); 
 	unset($product_price['product_price_between']); 
 	unset($product_price['product_price_align']); 
 	
	
 	$product_price['product_price_color']['type']='global_color';	    
 	$product_price['product_price_currency_color']['type']='global_color';	   
  	$product_price['product_price_sale_color']['type']='global_color';	    
 	$product_price['product_price_sale_currency_color']['type']='global_color';	
 	$product_price['product_price_regular_color']['type']='global_color';	    
 	$product_price['product_price_regular_currency_color']['type']='global_color';	
	$option=array_replace($option,$product_price);					
	return $option;
}
}