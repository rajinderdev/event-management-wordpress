<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

														Theme Single Product Content Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_product_content_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_single_product_content_style_options' );
function vb_theme_single_product_content_style_options($option) {

	 $option['single_product_content_style_start']=
	[
		"name"					=>  __('Single Product Content Style','visual-builder'),
   		"type"					=> "according_start",
		"group"					=>  __('Single Product Style','visual-builder'),
    		
	];
	
 	$option['single_product_content_color'] = 
	[
  		"name"					=>  __('Text Color','visual-builder'),
   		"type"					=> "color", 
		"group"					=>  __('Single Product Style','visual-builder'),
  	] ;		
	 
 	$option['single_product_content_typography'] = 
	[
  		"name"					=>  __('Typography','visual-builder'),
   		"type"					=> "popover",
   		"group"					=>  __('Single Product Style','visual-builder'),
   		"options"				=> vb_typography_options([],true), 
		"remove_options"		=>  array('font_family'),
   	] ;		
	 
	 $option['single_product_content_style_end']=
	[
		"type"					=>  'end',
		"group"					=>  __('Single Product Style','visual-builder'),
    		
	];	 


	return $option;
}
}			