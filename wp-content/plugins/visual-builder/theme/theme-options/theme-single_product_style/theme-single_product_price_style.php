<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

									Theme Single Product Price Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_product_price_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_single_product_price_style_options' );
function vb_theme_single_product_price_style_options($option) {
 
	$price_style =vb_price_style_options([],true,'single_product_', __('Single Product Price Style','visual-builder'),__('Single Product Style','visual-builder'));
 	unset($price_style['single_product_price_style_heading']); 
 	unset($price_style['single_product_price_space']); 
 	unset($price_style['single_product_price_between']); 
 	unset($price_style['single_product_price_align']); 
		
	foreach([
		'price',
		'price_currency',
		'price_sale',
		'price_sale_currency',
		'price_sale_currency',
		'price_regular',
		'price_regular_currency',
	] as $key){
			
		unset($price_style["single_product_{$key}_color"]); 
		$price_style["single_product_{$key}_typography"]['options']=vb_typography_options([],true);
		unset($price_style["single_product_{$key}_typography"]['options']['font_family']); 
	
 	} 
	
	
 	$option=array_replace($option,$price_style);					
	return $option;
}
}