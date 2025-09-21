<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Blog Comments Options 
																		
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if( ! function_exists( 'vb_theme_single_blog_author_bio_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_single_blog_author_bio_options');		
function vb_theme_single_blog_author_bio_options($option) {
	
	$option['single_blog_author_bio_start']= 
	[
		"name"					=>  __('Single Blog Author Bio','visual-builder'),
		"type"					=> "according_start",
		"group"					=>  __('Single Blog','visual-builder'),
   	];	 
		 
 	$option['single_blog_author_bio']=
	[
		'name'					=> __('Author Bio','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
 		'name_bold'				=> true,
		"group"					=>  __('Single Blog','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
	];	
 	$option['single_blog_author_bio_show_start']=
	[
 		"group"					=>  __('Single Blog','visual-builder'),
		"type"					=> "start",
 		"group"					=>  __('Single Blog','visual-builder'),
		"or_fold"				=> array("show"		=>"single_blog_author_bio"),
  	];
	$option['single_blog_author_image']=[
		"name"					=> __('Author Image','visual-builder'),
   		"type"					=> "radio",
 		'none'					=> 'hide',
		
		"group"					=>  __('Single Blog','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),		
		
  	];
  	$option['single_blog_author_image_size']=
	[
		"name"					=> __('Author Image Size','visual-builder'),
   		"type"					=> "number",
		"unit"					=> 'px',
 		"range"					=> true,
		"max"					=> 100,
		"placeholder"			=> '100',
		"or_fold"				=> 'single_blog_author_image',
		"group"					=>  __('Single Blog','visual-builder'),
		
   	];
	 

    $option['single_blog_author_name']=
	[
		"name"					=> __('Author Name','visual-builder'),
 		"type"					=> "radio",
 		'none'					=> 'hide',
		
		"group"					=>  __('Single Blog','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),		
		
   	];
	
	
	$option['single_blog_author_html_tag']= 
	[ 	
		"name"					=> __('HTML Tag','visual-builder'),
   		"type"					=> "select",
		"group"					=>  __('Single Blog','visual-builder'),
 	   	"options"				=> vb_html_tag_options([],true),
	];
	 
	 
 	 
   	$option['single_blog_author_biography']=
	[
		"name"					=> __('Biography','visual-builder'),
 		"type"					=> "radio",
 		'none'					=> 'hide',
		
 		"group"					=>  __('Single Blog','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),		
		
		
 	];
  
 
    $option['single_blog_author_link_to']=
	[
		"name"					=> __('Link','visual-builder'),
  		"default"				=> 'website',
		"type"					=> "radio",
		"group"					=>  __('Single Blog','visual-builder'),
		
		"options"				 => array(
										'none' =>  __('None','visual-builder'),
										'website' =>  __('Website','visual-builder'),
										'posts_archive' =>  __('Posts Archive','visual-builder'),
									),
   	];

 	$option['single_blog_author_bio_show_end']=
	[
 		"group"					=>  __('Single Blog','visual-builder'),
		"type"					=> "end",
     	"or_fold"				=> array("show"		=>"single_blog_author_bio"),
  	];	
	
	$option['single_blog_author_bio_end']= 
	[
 		"type"					=> "according_end",
		"group"					=>  __('Single Blog','visual-builder'),
   	];	
	
	return $option;
}
}