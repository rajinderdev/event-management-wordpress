<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Blog Meta Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_blog_meta_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_blog_meta_options');
function vb_theme_blog_meta_options($option) {
	$option['blog_meta_start']= 
	[
		"name"					=>  __('Blog Meta Settings','visual-builder'),
		"type"					=> "according_start",
		"group"					=>  __('Blog','visual-builder'),
   	];	

  /*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Author														
																	
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	
	$option['blog_meta_author']=
	[
		"name"					=> __('Author','visual-builder'),
		"separator"				=>	"before",
		"name_bold"				=>	true,
		"type"					=>	'heading_mini',
   		"group"					=>  __('Blog','visual-builder'),
   	];
	
 
  
	$option['blog_meta_author_avatar']=
	[
		"name"					=> __('Avatar','visual-builder'),
   		"type"					=> "radio",
   		"options"				=> array(
				""			=>__('Default','visual-builder'),
				"show"	=>	__('Show','visual-builder'),		
				"hide"	=>	__('Hide','visual-builder'),
 		),
 		"group"					=>  __('Blog','visual-builder'),
   	];
	$option=array_replace($option,vb_meta_before_icon_options('blog_meta_author_',__('Blog','visual-builder')));					
  

  /*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Category															
																
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	
	$option['blog_meta_category']=
	[
		"name"					=> __('Category','visual-builder'),
		"separator"				=>	"before",
		"name_bold"				=>	true,
		"type"					=>	'heading_mini',
   		"group"					=>  __('Blog','visual-builder'),
   	];
	
 
 
 	$option['blog_meta_category_count']=
	[
		"name"					=> __('Count','visual-builder'),
   		"type"					=> "number",
   		"placeholder"			=> "1", 
   		"group"					=>  __('Blog','visual-builder'),
		
	];
	$option['blog_meta_category_separator']= [
		"name"					=> __('Separator Between','visual-builder'),
		"type"					=> "radio",
		"default"				=> "",
 		"options"				=>  vb_separator_options([],true),
		"group"					=>  __('Blog','visual-builder'),
	]; 
	
	 
	$option=array_replace($option,vb_meta_before_icon_options('blog_meta_category_',__('Blog','visual-builder')));					
 
  
  /*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Tag							
																								
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	
	$option['blog_meta_tag']=
	[
		"name"					=> __('Tag','visual-builder'),
		"separator"				=>	"before",
		"name_bold"				=>	true,
		"type"					=>	'heading_mini',
   		"group"					=>  __('Blog','visual-builder'),
   	];
	
 
 
 	$option['blog_meta_tag_count']=
	[
		"name"					=> __('Count','visual-builder'),
   		"type"					=> "number",
   		"placeholder"			=> "1", 
 		"group"					=>  __('Blog','visual-builder'),
		
	];
	$option['blog_meta_tag_separator']= [
		"name"					=> __('Separator Between','visual-builder'),
		"type"					=> "radio",
		"default"				=> "",
 		"options"				=>  vb_separator_options([],true),
		"group"					=>  __('Blog','visual-builder'),
	]; 
	
 
	$option=array_replace($option,vb_meta_before_icon_options('blog_meta_tag_',__('Blog','visual-builder')));					

	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Date
																	
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	
	$option['blog_meta_date']=
	[
		"name"					=> __('Date','visual-builder'),
		"separator"				=>	"before",
		"name_bold"				=>	true,
		"type"					=>	'heading_mini',
   		"group"					=>  __('Blog','visual-builder'),
   	];
   
	$option['blog_meta_date_format']=
	[
		"name"					=> __('Date Format','visual-builder'),
   		"type"					=> "select",
   		"group"					=>  __('Blog','visual-builder'),
 		"options"				=>  array(	
										""				=>__('Default','visual-builder'),
										"1"				=>__('February 1, 2025 (F j, Y)','visual-builder'),
										"2"				=>__('2025-02-01 (Y-m-d)','visual-builder'),
										"3"				=>__('02/01/2025 (m/d/Y)','visual-builder'),
										"4"				=>__('01/02/2025 (d/m/Y)','visual-builder'),
										"data_format"	=>__( 'General Settings WordPress','visual-builder'),
										"custom"		=>__('Custom','visual-builder'),
 		) 
  	];

  	$option['blog_meta_date_format_custom']=
	[
		"name"					=> __('Custom Date Format','visual-builder'),
   		"type"					=> "text",
   		"description"			=> __('Use the letters: l D d j S F m M n Y y','visual-builder'),
   		"placeholder"			=> "F j, Y", 
   		"group"					=>  __('Blog','visual-builder'),
   		"or_fold"			=> array("custom"=>"blog_meta_date_format"),
   	];
	
	$option=array_replace($option,vb_meta_before_icon_options('blog_meta_date_',__('Blog','visual-builder')));					

  /*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Time
																	
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		
	$option['blog_meta_time']=
	[
		"name"					=> __('Time','visual-builder'),
		"separator"				=>	"before",
		"name_bold"				=>	true,
		"type"					=>	'heading_mini',
   		"group"					=>  __('Blog','visual-builder'),
   	];
   
	$option['blog_meta_time_format']=
	[
		"name"					=> __('Time Format','visual-builder'),
   		"type"					=> "select",
   		"group"					=>  __('Blog','visual-builder'),
 		"options"				=>  array(	
										""			=>__('Default','visual-builder'),
										"1"			=>__('4:21 pm (g:i a)','visual-builder'),
										"2"			=>__('4:21 PM (g:i A)','visual-builder'),
										"3"			=>__('16:21 (H:i)','visual-builder'),
										"time_format"	=>__( 'General Settings WordPress','visual-builder'),
 										"custom"			=>__('Custom','visual-builder'),
 		) 
  	];

  	$option['blog_meta_time_format_custom']=
	[
		"name"					=> __('Custom Time Format','visual-builder'),
   		"type"					=> "text",
   		"description"			 => __('Use the letters: g G H i a A','visual-builder'),
   		"group"					=>  __('Blog','visual-builder'),
   		"placeholder"			=> "g:i a",
   		"or_fold"				=> array("custom"=>"blog_meta_time_format",__('Blog','visual-builder')),
   	];
	
	$option=array_replace($option,vb_meta_before_icon_options('blog_meta_time_',__('Blog','visual-builder')));					

  
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Commetns
																
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	
	$option['blog_meta_comments']=
	[
		"name"					=> __('Comments','visual-builder'),
		"separator"				=>	"before",
		"name_bold"				=>	true,
		"type"					=>	'heading_mini',
   		"group"					=>  __('Blog','visual-builder'),
   	];
   
  
	$option=array_replace($option,vb_meta_before_icon_options('blog_meta_comments_',__('Blog','visual-builder')));					

  
	$option['blog_meta_end']= 
	[
 		"type"					=> "according_end",
		"group"					=>  __('Blog','visual-builder'),
   	];	
	return $option;	
}
}