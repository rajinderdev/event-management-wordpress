<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Single Blog Navigation Options 
																		
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if( ! function_exists( 'vb_theme_single_blog_navigation_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_single_blog_navigation_options');			
function vb_theme_single_blog_navigation_options($option) {
	
	$option['single_blog_navigation_start']= 
	[
		"name"					=>  __('Single Blog Navigation','visual-builder'),
		"type"					=> "according_start",
		"group"					=>  __('Single Blog','visual-builder'),
   	];	 
	
 	$option['single_blog_navigation']=
	[
		'name'					=> __('Blog Navigation','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
 		'name_bold'				=> true,
		"group"					=>  __('Single Blog','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
	];	
	
	
	
 	$option['single_blog_navigation_show_start']=
	[
 		"group"					=>  __('Single Blog','visual-builder'),
		"type"					=> "start",
 		"group"					=>  __('Single Blog','visual-builder'),
		
   		"or_fold"				=> array("show"		=>"single_blog_navigation"),
  	];
 	$option['single_blog_navigation_label_type']=
	[
		"name"					=> __('Label','visual-builder'),
   		"type"					=> "radio",
		'none'					=> 'hide',
		
 		"group"					=>  __('Single Blog','visual-builder'),
		"options"				=> array(
										"show" => __( 'Show', 'visual-builder' ),
										"hide" => __( 'Hide', 'visual-builder' ),
									),
  
 	];
 	$option['single_blog_navigation_arrows_type']=
	[
		"name"					=> __('Arrows Type','visual-builder'),
   		"type"					=> "radio",
   		"default"				=> "icon",
   		"separator"				=> "before",
		'none'					=> 'none',
		
		"group"					=>  __('Single Blog','visual-builder'),
      	"options"				=> array(
 										"icon"			=> __('Icon','visual-builder'),
									 	 "none" 			=> __('None','visual-builder'),
	
  									),
   	];
	$option['single_blog_navigation_post_title']=
	[
		'name'					=> __('Post Title','visual-builder'),
		'type'					=> 'radio',
		'default'				=> 'show',
		'none'					=> 'hide',
   		"separator"				=> "before",
		"group"					=>  __('Single Blog','visual-builder'),
 		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
 			
 	];
	
	$option['single_blog_navigation_post_title_tag']= 
	[ 	
		"name"					=> __('Post Title HTML Tag','visual-builder'),
   		"type"					=> "select",
   		"options"				=> vb_html_tag_options([],true),	
		"group"					=>  __('Single Blog','visual-builder'),
 	];
 	$option['single_blog_navigation_show_end']=
	[
		"type"					=> "end",
		"group"					=>  __('Single Blog','visual-builder'),
   		"or_fold"				=> array("show" =>"single_blog_navigation"),
  	]; 
	$option['single_blog_navigation_end']= 
	[
 		"type"					=> "according_end",
		"group"					=>  __('Single Blog','visual-builder'),
   	];	
 
	
	return $option;
}
}