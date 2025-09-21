<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Share Buttons
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_social_profiles_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_social_profiles_options');				
function vb_theme_social_profiles_options($option) {
	  
 
 	$list['icon']=[
		"name"					=> __('Icon','visual-builder'),
   		"type"					=> "icon",
  		"preview"					=>true,
		"recommended"  			=>		 vb_recommended_social(),
  	];
   
 
   	$list['link']=
	[
		"name"					=> __('Link','visual-builder'),
   		"type"					=> "text",
   		"input_width"			=> "100%",
   		"placeholder"			=> __('Paste URL or type','visual-builder'),
   		"side_full_width"			=> true,
  		"preview"				=> true,
 		"group"					=> __('Social Profiles','visual-builder'),
 
 	];
  	$list['social_color']=
	[
		"name"					=> __('Icon Color','visual-builder'),
   		"type"					=> "color",
 		"group"					=> __('Social Profiles','visual-builder'),
   		"preview"				=> true,
  	];		 
  	$list['social_background']=
	[
		"name"					=> __('Background Color','visual-builder'),
   		"type"					=> "color",
   		"preview"				=> true,
 		"group"					=> __('Social Profiles','visual-builder'),
  	];	
	
 
	
 
 	$option['social']=
	[
		"name"					=> __('Social Profiles','visual-builder'),
   		"type"					=> "list",
   		"full_width"			=> true,
   		"preview"				=> true,
   		"preview_title"			=> 'icon',
   		"options"				=> $list,
   		"group"					=> __('Social Profiles','visual-builder'),
	];

	$option['social_is_external' ]=
	[
		"name"			=> __('Open in new window','visual-builder'),			
		"type"			=> "checkbox",
   		"group"					=> __('Social Profiles','visual-builder'),
	];
	
	$option['social_nofollow' ]=
	[
		"name"			=> __('Add nofollow','visual-builder'),			
		"type"			=> "checkbox",
 		"group"					=> __('Social Profiles','visual-builder'),
	];	
									 
 
	
	return $option;
}
}
 