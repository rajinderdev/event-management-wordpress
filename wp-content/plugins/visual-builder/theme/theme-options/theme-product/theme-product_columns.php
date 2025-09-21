<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Product Columns Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_columns_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_product_columns_options');
function vb_theme_product_columns_options($option) {

	$option['product_columns_start']= 
	[
		"name"					=>  __('Product Columns','visual-builder'),
		"type"					=> "according_start",
		"group"					=>  __('Products','visual-builder'),
   	];	
	
	$product_columns=vb_columns_layout_options('product_',__('Product Columns','visual-builder'),__('Products','visual-builder'));
	unset($product_columns['product_columns_heading']);
 	$option=array_replace($option,$product_columns);
 
 	 
	$option['product_columns_end']= 
	[
 		"type"					=> "according_end",
		"group"					=>  __('Products','visual-builder'),
   	];	
	
	return $option;
}
}