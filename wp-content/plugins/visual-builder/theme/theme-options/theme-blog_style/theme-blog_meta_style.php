<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Blog Meta Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_blog_meta_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_blog_meta_style_options' );
function vb_theme_blog_meta_style_options($option) { 
	 $option['blog_meta_style_start']=
	[
		"name"					=>  __('Blog Meta Style','visual-builder'),
   		"type"					=> "according_start",
		"group"					=>  __('Blog Style','visual-builder'),
    		
	];
	$option['blog_meta_color']= [
		"name"					=> __('Text Color','visual-builder'),
   		"type"					=> "global_color",
		"group"					=>  __('Blog Style','visual-builder'),
  	]; 	
	$option['blog_meta_author_color']= [
		"name"					=> __('Author Color','visual-builder'),
   		"type"					=> "global_color",
		"group"					=>  __('Blog Style','visual-builder'),
  	]; 
	$option['blog_meta_icon_color']= [
		"name"					=> __('Icon Color','visual-builder'),
   		"type"					=> "global_color",
		"group"					=>  __('Blog Style','visual-builder'),
  	]; 	
 
	$option['blog_meta_typography']=
	[
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
  		"options"				=> vb_typo_options([],true),
		"group"					=>  __('Blog Style','visual-builder'),
   	];	
	
	$option['blog_meta_author_font_weight']=
	[
		"name"					=> __('Author Font Weight','visual-builder'),
 		"type"					=> "select",
 		"options"				=>  vb_font_weight_options([],true),
		"group"					=>  __('Blog Style','visual-builder'),
	];	
 	 
		
			
	$option['blog_meta_icon_size']=
	[
		"name"					=>  __('Icon Size','visual-builder'),
		"type"					=> "number",
		"unit"					=> 'em',
		"range"					=> true,
		"max"					=>  '5',
		"step"					=>  '0.1',
		"group"					=>  __('Blog Style','visual-builder'),
	];	
		
		
	$option['blog_meta_avatar_size']=
	[
		"name"					=> __('Author Image Size','visual-builder'),
		"type"					=> "size",
		"type"					=> "number",
		"unit"					=> 'em',
		"range"					=> true,
		"max"					=>  '5',
		"step"					=>  '0.1',
		"group"					=>  __('Blog Style','visual-builder'),
	];
	  
	 $option['blog_meta_style_end']=
	[
    	"type"					=> "according_end",
		"group"					=>  __('Blog Style','visual-builder'),
    		
	];
	 	 
	return $option;
}
}	