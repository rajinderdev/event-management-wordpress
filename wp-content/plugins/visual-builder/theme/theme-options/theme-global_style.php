<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Options Global Style 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_global_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_global_style_options');
function vb_theme_global_style_options($option) {
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																Body Background
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	$option['body_background_heading']= 
	[
		"name"					=>  __('Background Style','visual-builder'),
		"type"					=> "heading",
		"group"					=>  __('Global Style','visual-builder'),
   	];	
		
 
 
	$option['body_background']=[
		"name"					=> __('Background Color','visual-builder'),
		"type"					=> "multi_control",
 		"group"					=>  __('Global Style','visual-builder'),
		"full_width"			=>true,
 		"options"				=>  vb_background_mini_options([],true), 						
	];
	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																Element Layout
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	$option['element_layout_heading']= 
	[
		"name"					=>  __('Global Layout','visual-builder'),
		"type"					=> "heading",
		"group"				=> __('Global Style','visual-builder'),
   	];		
	 
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
		$width=$responsive=='tablet'?'1024':'1920';
		$width=$responsive=='mobile'?'768':$width;
		$option["global_width{$id}"]=
		[
			"name"					=> __('Contents Width','visual-builder'),
			"type"					=> "number",
			"range"					=> true,
			"max"					=> 	$width,
			"unit"					=> 'px',
			"responsive"			=> $responsive,
 			"preview"				=> true,
 			"group"					=> __('Global Style','visual-builder'),
		];  	 
 
		$option["global_element_margin{$id}"]= 
		[
			"name"					=> __('Elements Margin','visual-builder'),
			"type"					=> "multi_options" ,
			"side_full_width"		=> true,
			"name_bottom"		 	=> true,
			"flex"			 		=> true,
 			"responsive"			=> $responsive,
			"options"				=> vb_padding_options([],true),
			"number_set"			=>true,
 			"group"					=> __('Global Style','visual-builder'),
			
		];		
		
		
		$option["global_element_padding{$id}"]= 
		[
			"name"					=> __('Elements Padding','visual-builder'),
			"type"					=> "multi_options" ,
			"name_bottom"			=> true,
			"side_full_width"		=> true,
			"flex"		 			=> true,
 			"responsive"			=> $responsive,
			"options"				=> vb_padding_options([],true),
 			"group"					=> __('Global Style','visual-builder'),
			
		];		
	}
 	 

	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																Global Style
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
 
 
	$option['global_style']=[
		"name"					=> __('Global Style','visual-builder'),
		"type"					=> "total_control",
 		"group"					=>  __('Global Style','visual-builder'),
  		"options"				=>  'global_style', 						
  		"prefix"				=>  'global_', 						
  		"remove_options"				=>  ['global_style_start','global_style_end'], 						
	];	
	 
 
	
	
	return $option;
}
} 