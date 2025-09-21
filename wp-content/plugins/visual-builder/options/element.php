<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Elements Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_elements_options' ) ) {
 add_filter('vb_control_options', 'vb_elements_options',0);
function vb_elements_options($control,$return='') {
 
 
	$option['element_space']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "element_space", 
  		"group"					=> __('Element Style','visual-builder'),
 	];	 
	
	$option['element_background']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "element_background", 
  		"group"					=> __('Element Style','visual-builder'),
 	];		
 	 					
   	$option['element_overlay']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "element_overlay", 
  		"group"					=> __('Element Style','visual-builder'),
 	];		
	
	$option['element_border']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "element_border", 
  		"group"					=> __('Element Style','visual-builder'),
 	];	 
 	  					
 	
 	$option['element_responsive']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "element_responsive", 
		"group"					=>  __('Advanced','visual-builder'),
 	];	 
 
	$option['element_motioneffects']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "element_motioneffects", 
		"group"					=>  __('Advanced','visual-builder'),
 	];		
	
	$option['element_attributes']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "element_attributes", 
		"group"					=>  __('Advanced','visual-builder'),
 	];			  
	 		 
	$control['element']=$option;
  	 return !empty($return)?$control['element']:$control; 
}
}