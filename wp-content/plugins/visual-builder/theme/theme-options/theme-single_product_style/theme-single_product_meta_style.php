<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

									Theme Single Product Meta Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_product_meta_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_single_product_meta_style_options' );
function vb_theme_single_product_meta_style_options($option) {
	 $option['single_product_meta_style_start']=
	[
		"name"					=>  __('Single Product Meta Style','visual-builder'),
   		"type"					=> "according_start",
		"group"					=>  __('Single Product Style','visual-builder'),
    		
	];
	 
 
	$option['single_product_meta_label_typography']=
	[
		"name"					=> __('Label Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
  		"options"				=> vb_typography_options([],true),
  		"remove_options"		=> ['font_family'],
		"group"					=>  __('Single Product Style','visual-builder'),
   	];	
	
	$option['single_product_meta_taxonomy_typography']=
	[
		"name"					=> __('Value Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
  		"options"				=> vb_typography_options([],true),
  		"remove_options"		=> ['font_family'],
		"group"					=>  __('Single Product Style','visual-builder'),
   	];	
	
  
	 $option['single_product_meta_style_end']=
	[
    	"type"					=> "according_end",
		"group"					=>  __('Single Product Style','visual-builder'),
    		
	];

	return $option;
}
}