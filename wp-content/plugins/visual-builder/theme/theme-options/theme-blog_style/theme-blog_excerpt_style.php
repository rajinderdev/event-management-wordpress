<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Blog Excerpt Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_blog_excerpt_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_blog_excerpt_style_options' );
function vb_theme_blog_excerpt_style_options($option) {

	 $option['blog_excerpt_style_start']=
	[
		"name"					=>  __('Blog Excerpt Style','visual-builder'),
   		"type"					=> "according_start",
		"group"					=>  __('Blog Style','visual-builder'),
    		
	];
	
 	$option['blog_excerpt_color'] = 
	[
  		"name"					=>  __('Text Color','visual-builder'),
   		"type"					=> "global_color", 
   		"group"					=>  __('Blog Style','visual-builder'),
  	] ;		
	 
 	$option['blog_excerpt_typography'] = 
	[
  		"name"					=>  __('Typography','visual-builder'),
   		"type"					=> "popover",
   		"group"					=>  __('Blog Style','visual-builder'),
   		"options"				=> vb_typo_options([],true), 
   	] ;		
	 
	 $option['blog_excerpt_style_end']=
	[
		"type"					=>  'end',
   		"group"					=>  __('Blog Style','visual-builder'),
    		
	];	 


	return $option;
}
}			