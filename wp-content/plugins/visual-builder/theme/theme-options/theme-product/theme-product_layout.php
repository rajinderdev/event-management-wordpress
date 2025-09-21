<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Theme Product Layout Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_layout_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_product_layout_options');
function vb_theme_product_layout_options($option) {
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																Layout 
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option['product_layout_start']= 
	[
		"name"					=>  __('Product Layout','visual-builder'),
   		"type"					=> "according_start",		
   		"group"					=>  __('Products','visual-builder'),
   	];	 
	
	
	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
  	$option["product_layout{$id}"]= 
	[
		"name"					=> __('Layout Position','visual-builder'),
		"type"					=> "choose",
		"group"					=>  __('Products','visual-builder'),
 		"responsive"			=> $responsive,
 		"options"				=>  array(
										 ''				=>  'none',
										'start'			=> 'position-start',		
										'top'			=> 'position-top',
										'end'			=> 'position-end',
									),
	];
	if(empty($id)){
 		unset($option['product_layout']['options']['']);	 
 	} 
	}
 	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																product Start Layout 
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
  	$option['product_start_heading']=
	[
		"name"					=> __('Start & End Layout','visual-builder'),
		"type"					=> "headig_mini",  
		"group"					=>  __('Products','visual-builder'),
		'separator'				=> 'before',
    	
   	];

	foreach (vb_repsonsive_array() as $id =>$responsive) {
	$option["product_layout_align_start{$id}"]=
	[
		"name"					=> __('Image Alignment','visual-builder'),
		"type"					=> "choose",  
   		"responsive"			=> $responsive,
		"group"					=>  __('Products','visual-builder'),
		"options"				=>   array(
										''				=> 'none',		
										'start'				=> 'align-item-top',		
										'center'			=> 'align-item-middle',
										'end'				=> 'align-item-bottom',
									),			
   	];
 
 
	$option["product_align_start{$id}"]=
	[
		"name"					=> __('Details Alignment','visual-builder'),
		"type"					=> "choose",
		"group"					=>  __('Products','visual-builder'),
 		"responsive"			=> $responsive,
		"options"				=>  vb_text_align_options([],true), 
	];
	}
 	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																product Top Layout 
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	
  	$option['product_top_heading']=
	[
		"name"					=> __('Top Layout','visual-builder'),
		"type"					=> "headig_mini",  
		"group"					=>  __('Products','visual-builder'),
		'separator'				=> 'before',
    	
   	];

	foreach (vb_repsonsive_array() as $id =>$responsive) {
	$option["product_layout_align_top{$id}"]=
	[
		"name"					=> __('Image Alignment','visual-builder'),
   		"type"					=> "choose",
 		"group"					=>  __('Products','visual-builder'),
  		"responsive"			=> $responsive,
  		"options"				=>   array(
										''				=> 'none',		
										'start'				=> 'align-item-start',		
										'center'			=> 'align-item-center',
										'end'				=> 'align-item-end',
									),			
  	];

	$option["product_align_top{$id}"]=
	[
		"name"					=> __('Details Alignment','visual-builder'),
		"type"					=> "choose",
		"group"					=>  __('Products','visual-builder'),
 		"responsive"			=> $responsive,
		"options"				=>  vb_text_align_options([],true), 
		'separator'				=> 'after',
	];	
	$option["product_align_top{$id}"]=
	[
		"name"					=> __('Details Alignment','visual-builder'),
		"type"					=> "choose",
		"group"					=>  __('Products','visual-builder'),
 		"responsive"			=> $responsive,
		"options"				=>  vb_text_align_options([],true),
	];
 	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																Product Layout Other
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 	$option["product_grid{$id}"]=
	[
		"name"					=> __('Column','visual-builder'),
		"type"					=> "select",
		"responsive"			=> $responsive,
		"group"					=>  __('Products','visual-builder'),
 		"options"				=> array(
										'' 				 => __('Default','visual-builder'),
										'1' 				 => '1',
										'2' 				 => '2',
										'3' 				 => '3',
										'4' 				 => '4',
										'5' 				 => '5',
										'6' 				 => '6',
										'7' 				 => '7',
										'8' 				 => '8',
									),	
	];	
	 
  
	
	$option["product_between{$id}"]=
	[
			"name"					=> __('Between','visual-builder'),
			"type"					=> "number",
			"preview"				=> true,
			"unit"					=> 'px',
 			"responsive"			=> $responsive,
			"group"					=>  __('Products','visual-builder'),
			"range"					=> true,
			"max"					=> '100',
 	];	 
	}
	 
	$option['product_layout_end']=
	[
    	"type"					=> "according_end",
		"group"					=>  __('Products','visual-builder'),
    		
	];
	return $option;
}
}