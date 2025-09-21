<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Single Blog Comments Options 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
if( ! function_exists( 'vb_theme_single_blog_comments_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_single_blog_comments_options');				
function vb_theme_single_blog_comments_options($option) {
	
	$option['single_blog_comments_start']= 
	[
		"name"					=>  __('Single Blog Comments','visual-builder'),
		"type"					=> "according_start",
		"group"					=>  __('Single Blog','visual-builder'),
   	];	 
  
 	$option['single_blog_comments']=
	[
		'name'					=> __('Comments','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
 		'name_bold'				=> true,
		"group"					=>  __('Single Blog','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
	];	
 	$option['single_blog_comments_show_start']=
	[
 		"group"					=>  __('Single Blog','visual-builder'),
		"type"					=> "start",
 		"group"					=>  __('Single Blog','visual-builder'),
		"or_fold"				=> array("show" =>"single_blog_comments"),
  	]; 
	
	 
  
	$option['single_blog_comments_time_position']=
	[
		"name"					=> __('Time Position','visual-builder'),
   		"type"					=> "select",
 		"group"					=>  __('Single Blog','visual-builder'),
		
  		"options"				=>  array(	
										""					=>__('Default','visual-builder'),
  										"none"				=>__( 'None','visual-builder'),
  										"under"				=>__( 'Under the  Author','visual-builder'),
										"after"				=>__('After Author','visual-builder'),
										"space-between"		=>__('Space Between Author','visual-builder'),
   		) 
  	];
	
	$option['single_blog_comments_time_format']=
	[
		"name"					=> __('Time Format','visual-builder'),
   		"type"					=> "select",
 		"group"					=>  __('Single Blog','visual-builder'),		
  		"options"				=>  array(	
										""					=>__('Default','visual-builder'),
  										"time_format"		=>__( 'General Settings WordPress','visual-builder'),
										"time_ago"			=>__('Time ago','visual-builder'),
  		) 
  	];

	
	
 	$option['single_blog_comments_show_end']=
	[
 		"type"					=> "end",
 		"group"					=>  __('Single Blog','visual-builder'),		
 		"or_fold"				=> array("show" =>"single_blog_comments"),
  	]; 
	 
	$option['single_blog_comments_end']= 
	[
 		"type"					=> "according_end",
		"group"					=>  __('Single Blog','visual-builder'),
   	];	
	
	return $option;
}
}



