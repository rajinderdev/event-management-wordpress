<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Options Global Style 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_typography_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_typography_options');					
function vb_theme_typography_options($option) {
	
	$option['typography_heading']=
	[
		'name'					=> __('Typography','visual-builder'),
		'type'					=> 'heading',
  		"group"					=>  __('Typography','visual-builder'),
  				
	];
	$option['custom_body_font_family']=
	[
		'name'					=> __('Body Font Family','visual-builder'),
		'type'					=> 'fontfamily',
  		"group"					=>  __('Typography','visual-builder'),
 		'name_bold'				=> true,
	 
				
	];
	
	
	$typography=[
		'h1' =>  __('Custom Heading 1 Typography','visual-builder'),
		'h2' =>  __('Custom Heading 2 Typography','visual-builder'),
		'h3' =>  __('Custom Heading 3 Typography','visual-builder'),
		'h4' =>  __('Custom Heading 4 Typography','visual-builder'),
		'h5' =>  __('Custom Heading 5 Typography','visual-builder'),
		'h6' =>  __('Custom Heading 6 Typography','visual-builder'),
		'p'	 =>  __('Custom Paragraphe Typography','visual-builder'),
		'button'	 =>  __('Custom Button Typography','visual-builder'),
		'field'	 =>  __('Custom Form Field Typography','visual-builder'),
	];
	foreach($typography as $typography_key => $typography_name){
	$option["{$typography_key}_typography"]=
	[
		'name'					=> $typography_name,
		'type'					=> 'popover',
		'options'				=> 'typography',
  		"group"					=>  __('Typography','visual-builder'),
  		"remove_options"		=>  ['font_family']
 				
	];
	}
	 
	  
	return $option;
}
} 