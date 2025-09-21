<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Blog Box Style Style 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_blog_box_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_blog_box_style_options' );
function vb_theme_blog_box_style_options($option) {
/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Box Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/ 
	 $option['blog_box_style_start']=
	[
		"name"					=>  __('Blog Box Style','visual-builder'),
   		"type"					=> "according_start",
		"group"					=>  __('Blog Style','visual-builder'),
    		
	];
	
 
	
	$option['blog_box']=
	[
		"name"					=> __('Box Style','visual-builder'),
 		"type"					=> "radio",
		"group"					=>  __('Blog Style','visual-builder'),
  		"options"				=> array(
  										"none"			=> __('None','visual-builder'),
										"boxed" 		=> __('Boxed','visual-builder'),
										"boxed-content" => __('Boxed Content','visual-builder'),
 		  							)	
	];	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
	$option['blog_box_padding'.$id]=
	[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "multi_options" ,
			"name_bottom"			=> true,
			"side_full_width"		=> true,
			"flex"		 			=> true,
			"number_set"		 			=> true,
			"group"					=>  __('Blog Style','visual-builder'),
			
			"responsive"			=>	$responsive,
 			"options"				=>  vb_padding_options([],true)
 					  
	];  	
	}
	 $option['blog_box_style_end']=
	[
		"type"					=> "according_end",
		"group"					=>  __('Blog Style','visual-builder'),
    		
	];
/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Box Item Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/ 
	 $option['blog_item_style_start']=
	[
		"name"					=>  __('Blog Item Style','visual-builder'),
   		"type"					=> "according_start",
		"group"					=>  __('Blog Style','visual-builder'),
    		
	];
	
 
	
 
	
	$option['blog_between_border']=
	[
 		"name"					=>  __('Between Border','visual-builder'),
  		"type"					=> "popover",
		"preview"				=> 	true,
		"side_full_width"		=> 	true,
		"group"					=>  __('Blog Style','visual-builder'),
 		"options"				=>  vb_border_mini_options([],true),
 		"change_options"		=>  array('color'=>array('type'=>'global_color')),
  	];	
	  	
	$option['blog_item_box']=
	[
		"name"					=> __('Item Box Style','visual-builder'),
 		"type"					=> "radio",
  		"default"				=> 'none',
		"preview"				=> 	true,
		"group"					=>  __('Blog Style','visual-builder'),
  		"options"				=> array(
  										"none"			=> __('None','visual-builder'),
										"boxed" 		=> __('Boxed','visual-builder'),
										"boxed-2" 		=> __('Boxed 2','visual-builder'),
										"boxed-3" 		=> __('Boxed 3','visual-builder'),
 		  							)	
	];		
	
	 
	$option['blog_item_padding']=
	[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "multi_options" ,
			"name_bottom"			=> true,
			"side_full_width"		=> true,
			"flex"		 			=> true,
			"number_set"		 	=> true,
 			"group"					=>  __('Blog Style','visual-builder'),
			"options"				=> vb_padding_space_options([],true),
 
	];	
	 $option['blog_item_style_end']=
	[
		"type"					=> "according_end",
		"group"					=>  __('Blog Style','visual-builder'),
    		
	];
	return $option;
	
}
}