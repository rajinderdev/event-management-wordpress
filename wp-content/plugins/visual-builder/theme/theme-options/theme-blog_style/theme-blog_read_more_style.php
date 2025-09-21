<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Blog Read More Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_blog_read_more_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_blog_read_more_style_options' );
function vb_theme_blog_read_more_style_options($option) {
	 $option['blog_read_more_style_start']=
	[
		"name"					=>  __('Blog Read More Style','visual-builder'),
   		"type"					=> "according_start",
		"group"					=>  __('Blog Style','visual-builder'),
    		
	];
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
	$option['blog_read_more_padding'.$id]= 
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
	$blog_read_more_style =vb_prefix_style_options([],true,'blog_read_more_', __('Text Color','visual-builder'),__('Blog Style','visual-builder'));
	
 	unset($blog_read_more_style['blog_read_more_icon_color']);
	unset($blog_read_more_style['blog_read_more_icon_hover_color']);
	unset($blog_read_more_style['blog_read_more_text_stroke']);
	unset($blog_read_more_style['blog_read_more_hover_text_stroke']);
	unset($blog_read_more_style['blog_read_more_text_shadow']);
	unset($blog_read_more_style['blog_read_more_hover_text_shadow']);
	unset($blog_read_more_style['blog_read_more_transition']); 
	
	$blog_read_more_style['blog_read_more_color']['type']='global_color';	    
	$blog_read_more_style['blog_read_more_hover_color']['type']='global_color';	    
	$blog_read_more_style['blog_read_more_background']['type']='global_color';	    
	$blog_read_more_style['blog_read_more_hover_background']['type']='global_color';	    
	$blog_read_more_style['blog_read_more_border']['options']['color']['type']='global_color';	    
	$blog_read_more_style['blog_read_more_hover_border']['options']['color']['type']='global_color';	    
	$blog_read_more_style['blog_read_more_shadow']['options']['color']['type']='global_color';	
	$blog_read_more_style['blog_read_more_hover_shadow']['options']['color']['type']='global_color';
	 	
	$option=array_replace($option,$blog_read_more_style);					
	
	$option['blog_read_more_typography']=
	[
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"		=> true,
  		"options"				=> vb_typo_options([],true),
		"group"					=>  __('Blog Style','visual-builder'),
   	];	 
	
	 $option['blog_read_more_style_end']=
	[
    	"type"					=> "according_end",
		"group"					=>  __('Blog Style','visual-builder'),
    		
	];

	return $option;
}
}		