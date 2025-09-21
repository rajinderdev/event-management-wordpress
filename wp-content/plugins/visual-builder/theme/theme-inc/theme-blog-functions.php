<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
																	Theme Blog Init
																			
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
if( ! function_exists( 'vb_theme_blog_init' ) ) {
add_action( 'after_setup_theme', 'vb_theme_blog_init',999999 );
function vb_theme_blog_init() {
	if(has_filter('vb_theme_slug')){
		add_filter('vb_element_default', 'vb_theme_blog_element_default',99,1);
 	}
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
																	Theme Blog Args
																			
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
if( ! function_exists( 'vb_theme_blog_args' ) ) {
function vb_theme_blog_args() {
	$keys = vb_theme_option();
	$args = [];
 	foreach ($keys as $key => $value) {
		if (strpos($key, 'blog_') === 0) {
			$new_key = str_replace('blog_', '', $key);
			if(isset($value)){
			$args[$new_key] = $value;
			}
		}
	}

	return $args;
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
																	Theme Blog
																			
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_blog' ) ) {
function vb_theme_blog($tbox_text=''){

 	$args=array(
  		'data'					=>  vb_theme_blog_args(), 
  	);
 	$args['data']['tbox_text']=!empty($tbox_text)?$tbox_text:vb_translate_default('blog');
 	$args['data']['tbox_tag']='h1';
 	$args['data']['archive']=true;
 	$args['data']['none_ajax']=true;
 	$args['data']['posts_per_page']=get_option('posts_per_page');
 	$args['data']['pagination_type']='page_numbers';
	  
     echo '<div class="vb-el-blog vb-element-blog vb-aw">';
	vb_blog_config($args);
	echo '</div>';
 			
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
																	Theme Blog Element Default
																			
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_blog_element_default' ) ) {
function vb_theme_blog_element_default($default) {
	$data=vb_theme_blog_args();
	
	$array=array(
 		'meta_separator',
 		'meta_author_avatar',
		'meta_category_count',
		'meta_category_separator',
		'meta_tag_count',
		'meta_tag_separator',
		'meta_date_format',
		'meta_date_format_custom',
		'meta_time_format',
		'meta_time_format_custom',
		'pagination_ajax',
 		'box',
		'item_box',
		'image_stretch',
 	);
  
	
	$blog_meta=array(
		'author',
		'category',
		'tag',
		'date',
		'time',
		'comments'
	);
	foreach($blog_meta as $meta_key){
		$array[]='meta_'.$meta_key.'_before_type';
		$array[]='meta_'.$meta_key.'_before_text';
		$array[]='meta_'.$meta_key.'_icon_type';
		$array[]='meta_'.$meta_key.'_icon';
 	}
	
	foreach($array as $key){
		if(!empty($data[$key])){
 			$default['blog_'.$key]=$data[$key];
		}
 	}
	
	return $default;
}
}
 