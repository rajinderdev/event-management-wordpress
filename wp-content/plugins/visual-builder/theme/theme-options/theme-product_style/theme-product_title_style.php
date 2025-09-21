<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

									Theme Product Title Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_title_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_product_title_style_options' );
function vb_theme_product_title_style_options($option) { 

	 $option['product_title_style_heading']=
	[
		"name"					=>  __('Porduct Title Style','visual-builder'),
   		"type"					=> "according_start",
		"group"					=>  __('Products Style','visual-builder'),
    		
	];
	
 	$option['product_title_color'] = 
	[
  		"name"					=>  __('Text Color','visual-builder'),
   		"type"					=> "global_color", 
		"group"					=>  __('Products Style','visual-builder'),
  	] ;		
	 
 	$option['product_title_typography'] = 
	[
  		"name"					=>  __('Typography','visual-builder'),
   		"type"					=> "popover",
   		"group"					=>  __('Products Style','visual-builder'),
   		"options"				=> vb_typo_options([],true), 
   	] ;		
	 
	 $option['product_title_style_end']=
	[
		"type"					=>  'end',
 		"group"					=>  __('Products Style','visual-builder'),
    		
	];	 	 

	return $option;
}
}	