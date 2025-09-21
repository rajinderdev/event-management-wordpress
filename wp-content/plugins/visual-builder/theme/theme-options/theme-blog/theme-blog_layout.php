<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Blog Layout Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_blog_layout_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_blog_layout_options');
function vb_theme_blog_layout_options($option) {
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																Layout 
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option['blog_layout_start']= 
	[
		"name"					=>  __('Blog Layout','visual-builder'),
   		"type"					=> "according_start",		
   		"group"					=>  __('Blog','visual-builder'),
   	];	 
	
	
	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
  	$option["blog_layout{$id}"]= 
	[
		"name"					=> __('Layout Position','visual-builder'),
		"type"					=> "choose",
		"group"					=>  __('Blog','visual-builder'),
 		"responsive"			=> $responsive,
 		"options"				=>  array(
										 ''				=>  'none',
										'start'			=> 'position-start',		
										'top'			=> 'position-top',
										'end'			=> 'position-end',
									),
	];
	if(empty($id)){
 		unset($option['blog_layout']['options']['']);	 
 	} 
	}
 	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																Blog Start Layout 
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
  	$option['blog_start_heading']=
	[
		"name"					=> __('Start & End Layout','visual-builder'),
		"type"					=> "headig_mini",  
		"group"					=>  __('Blog','visual-builder'),
		'separator'				=> 'before',
    	
   	];

	foreach (vb_repsonsive_array() as $id =>$responsive) {
	$option["blog_layout_align_start{$id}"]=
	[
		"name"					=> __('Image Alignment','visual-builder'),
		"type"					=> "choose",  
   		"responsive"			=> $responsive,
		"group"					=>  __('Blog','visual-builder'),
		"options"				=>   array(
										''				=> 'none',		
										'start'				=> 'align-item-top',		
										'center'			=> 'align-item-middle',
										'end'				=> 'align-item-bottom',
									),			
   	];
 
 
	$option["blog_align_start{$id}"]=
	[
		"name"					=> __('Details Alignment','visual-builder'),
		"type"					=> "choose",
		"group"					=>  __('Blog','visual-builder'),
 		"responsive"			=> $responsive,
		"options"				=>  vb_text_align_options([],true), 
	];
	}
 	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																Blog Top Layout 
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	
  	$option['blog_top_heading']=
	[
		"name"					=> __('Top Layout','visual-builder'),
		"type"					=> "headig_mini",  
		"group"					=>  __('Blog','visual-builder'),
		'separator'				=> 'before',
    	
   	];

	foreach (vb_repsonsive_array() as $id =>$responsive) {
	$option["blog_layout_align_top{$id}"]=
	[
		"name"					=> __('Image Alignment','visual-builder'),
   		"type"					=> "choose",
 		"group"					=>  __('Blog','visual-builder'),
  		"responsive"			=> $responsive,
  		"options"				=>   array(
										''				=> 'none',		
										'start'				=> 'align-item-start',		
										'center'			=> 'align-item-center',
										'end'				=> 'align-item-end',
									),			
  	];

	$option["blog_align_top{$id}"]=
	[
		"name"					=> __('Details Alignment','visual-builder'),
		"type"					=> "choose",
		"group"					=>  __('Blog','visual-builder'),
 		"responsive"			=> $responsive,
		"options"				=>  vb_text_align_options([],true), 
		'separator'				=> 'after',
	];	
	$option["blog_align_top{$id}"]=
	[
		"name"					=> __('Details Alignment','visual-builder'),
		"type"					=> "choose",
		"group"					=>  __('Blog','visual-builder'),
 		"responsive"			=> $responsive,
		"options"				=>  vb_text_align_options([],true),
	];
 	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																Blog Layout Other
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 	$option["blog_grid{$id}"]=
	[
		"name"					=> __('Column','visual-builder'),
		"type"					=> "select",
		"responsive"			=> $responsive,
		"group"					=>  __('Blog','visual-builder'),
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
	 
  
	
	$option["blog_between{$id}"]=
	[
			"name"					=> __('Between','visual-builder'),
			"type"					=> "number",
			"preview"				=> true,
			"unit"					=> 'px',
 			"responsive"			=> $responsive,
			"group"					=>  __('Blog','visual-builder'),
			"range"					=> true,
			"max"					=> '100',
 	];	 
	}
	 
	$option['blog_layout_end']=
	[
    	"type"					=> "according_end",
		"group"					=>  __('Blog','visual-builder'),
    		
	];
	return $option;
}
}