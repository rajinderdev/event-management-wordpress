<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Blog Badge Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_blog_badge_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_blog_badge_style_options' );
function vb_theme_blog_badge_style_options($option) {
	 $option['blog_badge_style_start']=
	[
		"name"					=>  __('Blog Badge Style','visual-builder'),
   		"type"					=> "according_start",
		"group"					=>  __('Blog Style','visual-builder'),
    		
	];
	$option['blog_badge_space']= 
	[
		"name"					=> __('Space','visual-builder'),
		"type"					=> "select",
 		"group"					=>  __('Blog Style','visual-builder'),
   		"options"				=>  vb_space_size_options([],true), 
	];
 
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
	$option['blog_badge_padding'.$id]= 
	[
		"name"					=> __('Padding','visual-builder'),
		"type"					=> "multi_options",
		"side_full_width"		 =>true,
		"name_bottom"			 =>true,
		"flex"		 			=>true,
		"number_set"			=>true,	
		"responsive"			=> $responsive,
 		"group"					=>  __('Blog Style','visual-builder'),
 		"options"				=>  vb_padding_options([],true), 
	];
	}
	
	$blog_badge_style =vb_prefix_normal_style_options([],true,'blog_badge_', __('Text Color','visual-builder'),__('Blog Style','visual-builder'));
 	unset($blog_badge_style['blog_badge_icon_color']);
  	unset($blog_badge_style['blog_badge_text_stroke']);
  	unset($blog_badge_style['blog_badge_text_shadow']);
  	unset($blog_badge_style['blog_badge_border']);
 	unset($blog_badge_style['blog_badge_shadow']); 
 	unset($blog_badge_style['blog_badge_transition']); 
	
	$blog_badge_style['blog_badge_color']['type']='global_color';	    
  	$blog_badge_style['blog_badge_background']['type']='global_color';	    
 	$option=array_replace($option,$blog_badge_style);	
	
 		
	
	$option['blog_badge_typography']=
	[
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"		=> true,
  		"options"				=> vb_typo_options([],true),
		"group"					=>  __('Blog Style','visual-builder'),
		"remove_options"		=>  array('line_height'),
   	];	 
	 $option['blog_badge_style_end']=
	[
    	"type"					=> "according_end",
		"group"					=>  __('Blog Style','visual-builder'),
    		
	];
	return $option;
}
}