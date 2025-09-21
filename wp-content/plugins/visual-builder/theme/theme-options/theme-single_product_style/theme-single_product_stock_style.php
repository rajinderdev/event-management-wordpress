<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

									Theme Single Product Stock Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_product_stock_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_single_product_stock_style_options' );
function vb_theme_single_product_stock_style_options($option) {
	
 	$stock_style =vb_stock_style_options([],true,'single_product_', __('Single Product Stock Style','visual-builder'),__('Single Product Style','visual-builder'));
	unset($stock_style['single_product_stock_style_heading']); 
	unset($stock_style['single_product_stock_padding']); 
	unset($stock_style['single_product_stock_align']); 
	unset($stock_style['single_product_stock_space']);  
	unset($stock_style['single_product_stock_background']);  
	unset($stock_style['single_product_stock_radius']);  
	
	$stock_style["single_product_stock_typography"]['options']=vb_typography_options([],true);
	unset($stock_style["single_product_stock_typography"]['options']['font_family']); 
		 
	$option=array_replace($option,$stock_style);
	 
 	return $option;
}
}		 