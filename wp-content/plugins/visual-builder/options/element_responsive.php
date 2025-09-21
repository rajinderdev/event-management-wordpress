<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Element Responsive Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_element_responsive_options' ) ) {
add_filter('vb_control_options', 'vb_element_responsive_options');
function vb_element_responsive_options($control,$return='') {
   		
 
	$option['element_responsive_start']= 
	[
		"name"					=> __('Responsive','visual-builder'),
		"type"					=> "according_start",
		"preview"				=> true,
 		"group"					=> __('Advanced','visual-builder'),
 	];	
   		
 	$option['element_hide_desktop']= 
	[
		"name"					=> __('Hide On Desktop','visual-builder'),
		"type"					=> "switcher",
		"default"				=> "",
 		"group"					=>  __('Advanced','visual-builder'),
		"preview"				=> true,
 	]; 
	
	$option['element_hide_tablet']= 
	[
		"name"					=>  __('Hide On Tablet','visual-builder'),
		"type"					=> "switcher",
		"default"				=> "",
 		"group"					=>  __('Advanced','visual-builder'),
		"preview"				=> true,
	];	
	
	$option['element_hide_mobile']= 
	[
		"name"					=>  __('Hide On Mobile','visual-builder'),
		"type"					=> "switcher",
		"default"				=> "",
 		"group"					=>  __('Advanced','visual-builder'),
		"preview"				=> true,
 			 
	];	  
 
	$option['element_responsive_end']= 
	[
 		"type"					=> "according_end",
		"group"					=>  __('Advanced','visual-builder'),
 	];	
	
	$control['element_responsive']=$option;
	 return !empty($return)?$control['element_responsive']:$control; 
} 
}