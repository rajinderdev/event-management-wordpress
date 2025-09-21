<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Single Blog Related Options
																		
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if( ! function_exists( 'vb_theme_single_blog_related_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_single_blog_related_options');			
	
function vb_theme_single_blog_related_options($option) {
	
	$option['single_blog_related_start']= 
	[
		"name"					=>  __('Single Blog Related','visual-builder'),
		"type"					=> "according_start",
		"group"					=>  __('Single Blog','visual-builder'),
   	];	 
 
	 /*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
															 Single Related Image
																			
	*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
	$option['single_blog_related']=
	[
		'name'					=> __('Single Blog Related','visual-builder'),
		'type'					=> 'radio',
		"group"					=>  __('Single Blog','visual-builder'),
		'none'					=> 'hide',
		'name_bold'					=> true,
		"separator"				=>	'before',
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
				
	];	
	$option['single_blog_related_show_start']=
	[
 		'type'					=> 'start',
 		'or_fold'				=> array('show'=>'single_blog_related'),
		"group"					=>  __('Single Blog','visual-builder'),
 				
	];		
	/*************************************************************************************************************************************************************************
  																Single Blog Related Title Box
	 **************************************************************************************************************************************************************************/ 
	 
 	$option['single_blog_related_title_heading']= 
	[
		"name"					=>  __('Title Box','visual-builder'),
		"type"					=> "heading_mini",
		"separator"				=>	'before',
		"name_bold"				=>	true,
		"group"					=>  __('Single Blog','visual-builder'),
		
   	];	
 
 	$option['single_blog_related_tbox_tag']= 
	[ 	
		"name"					=> __('Title Box HTML Tag','visual-builder'),
   		"type"					=> "select",
		"group"					=>  __('Single Blog','visual-builder'),
   		"options"				=> vb_html_tag_options([],true),						
 	];
	
 
 	/*************************************************************************************************************************************************************************
  																Single Blog Related Query
	 **************************************************************************************************************************************************************************/  
	$option['single_blog_related_query']= 
	[
		"name"					=>  __('Query','visual-builder'),
		"type"					=> "heading_mini",
		"separator"				=>	'before',
		"name_bold"				=>	true,
		"group"					=>  __('Single Blog','visual-builder'),
		
   	];	
	$option['single_blog_related_posts_per_page']=
	[
		'name'			=> __('Posts Per Page','visual-builder'),
		'type'			=> 'number',
		'default'		=> '4',
		'placeholder'	=> '4',
		"group"					=>  __('Single Blog','visual-builder'),
		
  	];
	 
	$option['single_blog_related_type']=
	[
		'name'			=> __('Related Type','visual-builder'),
		'type'			=> 'radio',
		'default'		=> '',
		"group"					=>  __('Single Blog','visual-builder'),
		
 		'options'		=> array(
							'' 				=> __('Default','visual-builder'),
							'recent' 		=>  __('Recent' ,'visual-builder'),
							'category' 		=> __('Category' ,'visual-builder'),
							'tags' 			=> __('Tags' ,'visual-builder'),
 					  
			)
 			
 	];
	
 	$option['single_blog_related_date']=
 	[
		'name'			=> __('Date','visual-builder'),
		'type'			=> 'select',
		"group"			=>  __('Single Blog','visual-builder'),
   		"options"		=> vb_blog_date_options([],true),
 	];
	$option['single_blog_related_orderby']=
 	[
		'name'			=> __('Orderby','visual-builder'),
		'type'			=> 'select',
  		"options"		=> vb_blog_orderby_options([],true),
		"group"					=>  __('Single Blog','visual-builder'),
		
 			
 	];
 	 
	$option['single_blog_related_order']=
 	[
		'name'			=> __('Order','visual-builder'),
		'type'			=> 'select',
		"options"		=> vb_blog_order_options([],true),
		'options'		=> 'blog_order',
		"group"					=>  __('Single Blog','visual-builder'),
 			
 	];
	/*************************************************************************************************************************************************************************
  																Single Blog Related General
	 **************************************************************************************************************************************************************************/  
	$option['single_blog_related_general']= 
	[
		"name"					=>  __('General','visual-builder'),
		"type"					=> "heading_mini",
		"separator"				=>	'before',
		"name_bold"				=>	true,
		"group"					=>  __('Single Blog','visual-builder'),
		
   	];	
 
	/*************************************************************************************************************************************************************************
  																Single Blog Related Image
	 **************************************************************************************************************************************************************************/  
	$option['single_blog_related_image']=
	[
		'name'					=> __('Image','visual-builder'),
		'type'					=> 'radio',
		"group"					=>  __('Single Blog','visual-builder'),
		'none'					=> 'hide',
 
		'options'				=> array(
								'show'=> __('Show','visual-builder'),
								'hide'=> __('Hide','visual-builder'),
								),
				
	];
	$option['single_blog_related_image_size']=
	[
		"name"					=> __('Image Size','visual-builder'),
		"type"					=> "select",
		"options"				=> vb_all_image_sizes([],true),
		"group"					=>  __('Single Blog','visual-builder'),
		'or_fold'				=>array('show'=>'single_blog_related_image'),
	];
	/*************************************************************************************************************************************************************************
  																Single Blog Related Post Title
	 **************************************************************************************************************************************************************************/  
 	$option['single_blog_related_post_title']=
	[
		'name'				=> __('Blog Title','visual-builder'),
		'type'				=> 'radio',
		"group"					=>  __('Single Blog','visual-builder'),
		'none'				=> 'hide',
 		'options'			=> array(
								'show'=> __('Show','visual-builder'),
								'hide'=> __('Hide','visual-builder'),
								),
				
	];
		 
	$option['single_blog_related_post_title_tag']= 
	[ 	
		"name"					=> __('Blog Title HTML Tag','visual-builder'),
		"type"					=> "select",
		"options"				=> 'html_tag',	
 		"group"					=>  __('Single Blog','visual-builder'),
		'or_fold'				=>array('show'=>'single_blog_related_post_title'),
	];
	
 	$option['single_blog_related_post_title_length']= 
	[ 	
		"name"					=> __('Blog Title Length','visual-builder'),
		"type"					=> "number",
		"group"					=>  __('Single Blog','visual-builder'),
		'or_fold'				=>array('show'=>'single_blog_related_post_title'),
	];
 	/*************************************************************************************************************************************************************************
  																Single Blog Related Excerpt
	 **************************************************************************************************************************************************************************/ 
 
 
	$option['single_blog_related_excerpt']=
	[
		'name'					=> __('Excerpt','visual-builder'),
		'type'					=> 'radio',
		'none'				=> 'hide',
  		"group"					=>  __('Single Blog','visual-builder'),
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
	];	
	
	$option['single_blog_related_excerpt_length']= 
	[ 	
		"name"					=> __('Excerpt Length','visual-builder'),
		"type"					=> "number",
		"group"					=>  __('Single Blog','visual-builder'),
		'or_fold'				=>array('show'=>'single_blog_related_excerpt'),
	];
 
 	/*************************************************************************************************************************************************************************
  																Single Blog Related Read More
	 **************************************************************************************************************************************************************************/ 
	$option['single_blog_related_post_meta']=
	[
		'name'					=> __('Meta','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
    	"group"					=>  __('Single Blog','visual-builder'),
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
	$option['single_blog_related_meta']=
	[
		"name"					=> __('Meta Data','visual-builder'),
		"type"					=> "list",
		"preview_title"					=> "type",
		"full_width"			=> true,
    	"group"					=>  __('Single Blog','visual-builder'),
		"options"				=> $meta,
		'or_fold'				=> array('show'=>'blog_post_meta'),
 	];
	
 	/*************************************************************************************************************************************************************************
  																Single Blog Related Read More
	 **************************************************************************************************************************************************************************/ 
	$option['single_blog_related_read_more']=
	[
		'name'					=> __('Read More','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
    	 "group"					=>  __('Single Blog','visual-builder'),
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
				
	];	
  
	$option['single_blog_related_badge']=
	[
		'name'					=> __('Badge','visual-builder'),
		'type'					=> 'radio',
   		"group"					=>  __('Single Blog','visual-builder'),
		'none'					=> 'hide',
 
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
				
		];	
	/*************************************************************************************************************************************************************************
  																Single Blog Related Layout
	 **************************************************************************************************************************************************************************/  
	$option['single_blog_related_layout_heading']= 
	[
		"name"					=>  __('Layout','visual-builder'),
		"type"					=> "heading_mini",
		"separator"				=>	'before',
		"name_bold"				=>	true,
		"group"					=>  __('Single Blog','visual-builder'),
		
   	];	
	$single_blog_related_module =vb_module_options([],true,'single_blog_related_',__('Image Alignment','visual-builder'), __('Single Blog','visual-builder'));
	$option=array_replace($option,$single_blog_related_module);					

	
	$option['single_blog_related_show_end']=
	[
 		'type'					=> 'end',
 		'or_fold'				=> array('show'=>'single_blog_related'),
		"group"					=>  __('Single Blog','visual-builder'),
 				
	];		
	
	$option['single_blog_related_end']= 
	[
 		"type"					=> "according_end",
		"group"					=>  __('Single Blog','visual-builder'),
   	];	
	
	return $option;
}
}