<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

									Theme Product Stock Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_stock_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_product_stock_style_options' );
function vb_theme_product_stock_style_options($option) {
	
 	$stock_style =vb_stock_style_options([],true,'product_', __('Product Stock Style','visual-builder'),__('Products Style','visual-builder'));
	unset($stock_style['product_stock_style_heading']); 
	unset($stock_style['product_stock_align']); 
	unset($stock_style['product_stock_space']);  
		
 	$stock_style['product_instock_color']['type']='global_color';	    
	$stock_style['product_outofstock_color']['type']='global_color';	    
	$stock_style['product_backorder_color']['type']='global_color';	    
	$stock_style['product_stock_color']['type']='global_color';	    
	$stock_style['product_stock_background']['type']='global_color';	     
     	
	$option=array_replace($option,$stock_style);
	 
 	return $option;
}
}		 