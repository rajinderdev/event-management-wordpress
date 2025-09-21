<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

									Theme Product Sale Style Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_sale_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_product_sale_style_options' );
function vb_theme_product_sale_style_options($option) {
	
 	$sale_style =vb_button_normal_style_options([],true,'product_sale_', __('Product Sale Style','visual-builder'),__('Products Style','visual-builder'));
	unset($sale_style['product_sale_style_heading']); 
	unset($sale_style['product_sale_align']); 
	unset($sale_style['product_sale_between']);  
	unset($sale_style['product_sale_icon_color']);  
	unset($sale_style['product_sale_icon_position']);  
	unset($sale_style['product_sale_icon_space']);  
	unset($sale_style['product_sale_icon_size']);  
	unset($sale_style['product_sale_shadow']);  
	unset($sale_style['product_sale_border']);  
 		
 	$sale_style['product_sale_space']['type']='select';	    
	$sale_style['product_sale_space_tablet']['type']='select';	    
	$sale_style['product_sale_space_mobile']['type']='select';	
 	$sale_style['product_sale_space']['options']= vb_space_size_options([],true);    
	$sale_style['product_sale_space_tablet']['options']= vb_space_size_options([],true);
	$sale_style['product_sale_space_mobile']['options']= vb_space_size_options([],true); 
 
	$option=array_replace($option,$sale_style);
	
	return $option;
}
}