<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Motione Effects Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_attributes_options' ) ) {
add_filter('vb_control_options', 'vb_attributes_options');
function vb_attributes_options($control,$return='') {
   		
 	 
	$option['attributes_start']= 
	[
		"name"					=>  __('Attributes','visual-builder'),
		"type"					=> "according_start",
 		"preview"				=> true,
  		"group"					=>  __('Advanced','visual-builder'),
 	];	
	 
	$option['element_custom_id']= 
	[
		"name"					=>  __('Custom ID','visual-builder'),
 		"type"					=> "text",
 		"preview"				=> true,
  		"input_width"			=> "100%",
		"group"					=>  __('Advanced','visual-builder'),
 	];	
	 
	$option['element_custom_class']= 
	[
		"name"					=>  __('Custom Class','visual-builder'),
 		"type"					=> "text",
 		"preview"				=> true,
 		"input_width"			=> "100%",
		"group"					=>  __('Advanced','visual-builder'),
 	];		 
	 
	$option['attributes_end']= 
	[
 		"type"					=> "according_end",
		"group"					=>  __('Advanced','visual-builder'),
 	];	
	
	$control['element_attributes']=$option;
  	 return !empty($return)?$control['element_attributes']:$control; 
} 
}
 