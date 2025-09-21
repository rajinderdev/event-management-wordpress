<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

									Theme Product Meta Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_meta_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_product_meta_style_options' );
function vb_theme_product_meta_style_options($option) {
	 $option['product_meta_style_start']=
	[
		"name"					=>  __('Product Meta Style','visual-builder'),
   		"type"					=> "according_start",
		"group"					=>  __('Products Style','visual-builder'),
    		
	];
	$option['product_meta_color']= [
		"name"					=> __('Text Color','visual-builder'),
   		"type"					=> "global_color",
		"group"					=>  __('Products Style','visual-builder'),
  	]; 	 
	$option['product_meta_icon_color']= [
		"name"					=> __('Icon Color','visual-builder'),
   		"type"					=> "global_color",
		"group"					=>  __('Products Style','visual-builder'),
  	]; 	
 
	$option['product_meta_typography']=
	[
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
  		"options"				=> vb_typo_options([],true),
		"group"					=>  __('Products Style','visual-builder'),
   	];	
	
 
			
	$option['product_meta_icon_size']=
	[
		"name"					=>  __('Icon Size','visual-builder'),
		"type"					=> "number",
		"unit"					=> 'em',
		"range"					=> true,
		"max"					=>  '5',
		"step"					=>  '0.1',
		"group"					=>  __('Products Style','visual-builder'),
	];	
		
		 
	  
	 $option['product_meta_style_end']=
	[
    	"type"					=> "according_end",
		"group"					=>  __('Products Style','visual-builder'),
    		
	];

	return $option;
}
}