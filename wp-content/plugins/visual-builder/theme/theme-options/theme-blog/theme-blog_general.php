<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Theme Blog General Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_blog_general_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_blog_general_options');
function vb_theme_blog_general_options($option) {
	$option['blog_general_heading']= 
	[
		"name"					=>  __('Blog General','visual-builder'),
   		"type"					=> "according_start",		
		"group"					=>  __('Blog','visual-builder'),
   	];	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Image
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	
	$option['blog_image']=
	[
		'name'					=> __('Image','visual-builder'),
		'type'					=> 'radio',
 		"group"					=>  __('Blog','visual-builder'),
		'none'					=> 'hide',
		'name_bold'				=> true,
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
				
	];
	$option['blog_image_size']=
	[
		"name"					=> __('Image Size','visual-builder'),
		"type"					=> "select",
		"options"				=> vb_all_image_sizes([],true),
		"group"					=>  __('Blog','visual-builder'),
		'or_fold'				=>array('show'=>'blog_image'),
	];
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Post Title
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 	$option['blog_post_title']=
	[
		'name'					=> __('Post Title','visual-builder'),
		'type'					=> 'radio',
		"group"					=>  __('Blog','visual-builder'),
		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
				
	];
		 
	$option['blog_post_title_tag']= 
	[ 	
		"name"					=> __('Post Title HTML Tag','visual-builder'),
		"type"					=> "select",
		"options"				=> vb_html_tag_options([],true),	
		"group"					=>  __('Blog','visual-builder'),
		'or_fold'				=>['show'=>'blog_post_title'],
	];
 	$option['blog_post_title_length']= 
	[ 	
		"name"					=> __('Post Title Length','visual-builder'),
		"type"					=> "number",
		"group"					=>  __('Blog','visual-builder'),
		'or_fold'				=> ['show'=>'blog_post_title'],
	];
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Excerpt
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
 	$option['blog_excerpt']=
	[
		'name'					=> __('Excerpt','visual-builder'),
		'type'					=> 'radio',
		"group"					=>  __('Blog','visual-builder'),
		'separator'				=> 'before',
		'name_bold'				=> true,
 		'none'					=> 'hide',
		
		"group"					=>  __('Blog','visual-builder'),
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
	];	
	
	$option['blog_excerpt_length']= 
	[ 	
		"name"					=> __('Excerpt Length','visual-builder'),
		"type"					=> "number",
		"group"					=>  __('Blog','visual-builder'),
		'or_fold'				=>['show'=>'blog_excerpt'],
	];
 	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	  Post Meta
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
 	$option['blog_post_meta']=
	[
		'name'					=> __('Meta','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		"group"					=>  __('Blog','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
	];	
   
	$meta['type']=
	[
		"name"					=> __('Type','visual-builder'),
   		"type"					=> "radio",
   		"default"				=> "author",
   		"options"				=> array(
										'author'		=>__('Author','visual-builder'),
										'category'		=>__('Category','visual-builder'),
										'tag'			=>__('Tags','visual-builder'),
										'date'			=>__('Date','visual-builder'),
										'time'			=>__('Time','visual-builder'),
 										'comments'		=>__('Comments','visual-builder'),
 									),
 	];
	$option['blog_meta']=
	[
		"name"					=> __('Meta Data','visual-builder'),
		"type"					=> "list",
		"preview_title"			=> "type",
		"full_width"			=> true,
 		"group"					=>  __('Blog','visual-builder'),
		"options"				=> $meta,
		'or_fold'				=> ['show'=>'blog_post_meta'],
 	];
	
	
	$option['blog_meta_separator']= [
		"name"					=> __('Meta Separator Between','visual-builder'),
		"type"					=> "radio",
		"default"				=> "",
 		"options"				=>  vb_separator_options([],true),
		"group"					=>  __('Blog','visual-builder'),
	]; 
	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Read More
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option['blog_read_more']=
	[
		'name'					=> __('Read More','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		"group"					=>  __('Blog','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
				
	];	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Badge
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option['blog_badge']=
	[
		'name'					=> __('Badge','visual-builder'),
		'type'					=> 'radio',
		"group"					=>  __('Blog','visual-builder'),
		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
 		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
				
	];	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Pagination Ajax
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    $option['blog_pagination_ajax']=   
 	[
 		'name'					=> __('Pagination Ajax','visual-builder'),
		'type'					=> 'radio',
		'separator'				=> 'before',
 		'none'					=> 'disable',
		'name_bold'				=> true,
 		"group"					=>  __('Blog','visual-builder'),
 		'options'				=> array(
										'enable'=> __('Enable','visual-builder'),
										'disable'=> __('Disable','visual-builder'),
									),
	];
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Theme Blog General End
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option['blog_general_end']=
	[
    	"type"					=> "according_end",
		"group"					=>  __('Blog','visual-builder'),
    		
	];
 	return $option;
}
}