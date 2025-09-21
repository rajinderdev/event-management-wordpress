<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Single Blog General Options 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////    
if( ! function_exists( 'vb_theme_single_blog_general_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_single_blog_general_options');	
function vb_theme_single_blog_general_options($option) {
	
	$option['single_blog_general_start']= 
	[
		"name"					=>  __('Single Blog General','visual-builder'),
		"type"					=> "according_start",
		"group"					=>  __('Single Blog','visual-builder'),
   	];	 
		 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 Single Blog Title 
																			
	*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
	$option['single_blog_title_link']=
	[
		"name"					=> __('Blog Title Link','visual-builder'),
   		"type"					=> "radio",
		"group"					=>  __('Single Blog','visual-builder'),
		
      	"options"				=> array(
											'none'=>__('None','visual-builder'),
											'permalink'=>__('Post Url','visual-builder'),
									),
  	];
 
	 
	$option['single_blog_title_tag']=
	[ 
		"name"					=> __('Blog Title HTML Tag','visual-builder'),
   		"type"					=> "select",
		"group"					=>  __('Single Blog','visual-builder'),
		
   		"options"				=> vb_html_tag_options([],true),
  		  
	];
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 Single Blog Title Meta
																			
	*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 		
 	$option['single_blog_post_meta']=
	[
		'name'					=> __('Meta','visual-builder'),
		'name_bold'				=> true,
		'type'					=> 'radio',
 		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		"group"					=>  __('Single Blog','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
	];	
   	
 
	$option['single_blog_meta']=
	[
		"name"					=> __('Meta Data','visual-builder'),
   		"type"					=> "list",
   		"full_width"			=> true,
   		"preview_title"			=> 'type',
   		"group"					=> __('Single Blog','visual-builder'),
   		"options"				=> vb_blog_meta_options([],true),
   		"or_fold"				=> array('show'=>'single_blog_post_meta'),
 	];
	 
	$option['single_blog_meta_separator']= [
		"name"					=> __('Meta Separator Between','visual-builder'),
		"type"					=> "radio",
		"default"				=> "",
		"group"					=>  __('Single Blog','visual-builder'),
 		"options"				=>  vb_separator_options([],true),
   		"or_fold"				=> array('show'=>'single_blog_post_meta'),
	  
	]; 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 Single Blog Tag
																			
	*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
 	$option['single_blog_tag']=
	[
		'name'					=> __('Tag','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		"group"					=>  __('Single Blog','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
	];	
   		 
 
	$option['single_blog_share_buttons']=
	[
		"name"					=> __('Share Buttons','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
 		'none_bold'				 => true,
		'separator'				=> 'before',
		'name_bold'				=> true,
   		"group"					=> __('Single Blog','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
 	];
 	 
		 
	$option['single_blog_general_end']= 
	[
 		"type"					=> "according_end",
		"group"					=>  __('Single Blog','visual-builder'),
   	];	
	
	return $option;
}
}

