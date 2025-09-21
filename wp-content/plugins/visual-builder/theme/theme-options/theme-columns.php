<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Columns Options 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_columns_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_columns_options');
function vb_theme_columns_options($option) {
 
	$option['columns']=
	[
		"type"					=> "total_control",
     	"options"				=> vb_columns_layout_options('',__('Columns','visual-builder'),__('Columns','visual-builder')),
   		
	];	
	
	$option['widget_heading']=
	[
		"name"					=> __('Widget Style','visual-builder'),
 		"type"					=> "heading",
		"group"					=>  __('Columns','visual-builder'),
	];	
	$option['widget_box']=
	[
		"name"					=> __('Widget Box Style','visual-builder'),
 		"type"					=> "radio",
		"group"					=>  __('Columns','visual-builder'),
  		"options"				=> array(
  										"none"			=> __('None','visual-builder'),
										"boxed" 		=> __('Boxed','visual-builder'),
										"boxed-content" 		=> __('Boxed Content','visual-builder'),
 		  							)	
	];	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
	$option['widget_box_padding'.$id]=
	[
		"name"					=> __('Box Padding','visual-builder'),
		"type"					=> "multi_options" ,
		"name_bottom"			=> true,
		"side_full_width"		=> true,
		"flex"		 			=> true,
		"number_set"			=> true,
		"group"					=>  __('Columns','visual-builder'),
		"responsive"			=>	$responsive,
		"options"				=>  vb_padding_options([],true)
 					  
	];  	
	}
 	return $option; 
}
} 
 