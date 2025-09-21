<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

									Theme Product Featured Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_featured_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_product_featured_options' );
function vb_theme_product_featured_options($option=[]) {
 	$featured_style =vb_button_normal_style_options([],true,'product_featured_', __('Product Featured Style','visual-builder'),__('Products Style','visual-builder'));
 
	unset($featured_style['product_featured_style_heading']); 
	unset($featured_style['product_featured_align']); 
	unset($featured_style['product_featured_between']);  
	unset($featured_style['product_featured_icon_color']);  
	unset($featured_style['product_featured_icon_position']);  
	unset($featured_style['product_featured_icon_space']);  
	unset($featured_style['product_featured_icon_size']);  
	unset($featured_style['product_featured_shadow']);  
	unset($featured_style['product_featured_border']);  
 		
 	$featured_style['product_featured_space']['type']='select';	    
	$featured_style['product_featured_space_tablet']['type']='select';	    
	$featured_style['product_featured_space_mobile']['type']='select';	
 	$featured_style['product_featured_space']['options']= vb_space_size_options([],true);    
	$featured_style['product_featured_space_tablet']['options']= vb_space_size_options([],true);
	$featured_style['product_featured_space_mobile']['options']= vb_space_size_options([],true); 
 
     	
	$option=array_replace($option,$featured_style);
 	 
	return $option; 
}
}