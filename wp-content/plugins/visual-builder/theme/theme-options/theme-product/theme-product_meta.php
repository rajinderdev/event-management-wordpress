<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Blog Layout Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_meta_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_product_meta_options');
function vb_theme_product_meta_options($option) {
	$option['product_meta_start']= 
	[
		"name"					=>  __('Product Meta Settings','visual-builder'),
		"type"					=> "according_start",
		"group"					=>  __('Products','visual-builder'),
   	];	
 
  	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************

																Category															

	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	
	$option['product_meta_category']=
	[
		"name"					=> __('Category','visual-builder'),
		"separator"				=>	"before",
		"name_bold"				=>	true,
		"type"					=>	'heading_mini',
   		"group"					=>  __('Products','visual-builder'),
   	];
	
 
 
 	$option['product_meta_category_count']=
	[
		"name"					=> __('Count','visual-builder'),
   		"type"					=> "number",
   		"placeholder"			=> "1", 
   		"group"					=>  __('Products','visual-builder'),
		
	];
	$option['product_meta_category_separator']= [
		"name"					=> __('Separator Between','visual-builder'),
		"type"					=> "radio",
		"default"				=> "",
 		"options"				=>  vb_separator_options([],true),
		"group"					=>  __('Products','visual-builder'),
	]; 
	
 
  	$option=array_replace($option,vb_meta_before_icon_options('product_meta_category_',__('Products','visual-builder')));					
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Brand														
	
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	
	$option['product_meta_tag']=
	[
		"name"					=> __('Tag','visual-builder'),
		"separator"				=>	"before",
		"name_bold"				=>	true,
		"type"					=>	'heading_mini',
   		"group"					=>  __('Products','visual-builder'),
   	];
	
 
 
 	$option['product_meta_tag_count']=
	[
		"name"					=> __('Count','visual-builder'),
   		"type"					=> "number",
   		"placeholder"			=> "1", 
 		"group"					=>  __('Products','visual-builder'),
		
	];
	$option['product_meta_tag_separator']= [
		"name"					=> __('Separator Between','visual-builder'),
		"type"					=> "radio",
		"default"				=> "",
 		"options"				=>  vb_separator_options([],true),
		"group"					=>  __('Products','visual-builder'),
	]; 
	
 
	$option=array_replace($option,vb_meta_before_icon_options('product_meta_tag_',__('Products','visual-builder')));					
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************

																Brand														

	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	
	$option['product_meta_brand']=
	[
		"name"					=> __('Brand','visual-builder'),
		"separator"				=>	"before",
		"name_bold"				=>	true,
		"type"					=>	'heading_mini',
   		"group"					=>  __('Products','visual-builder'),
   	];
	
 
 
 	$option['product_meta_brand_count']=
	[
		"name"					=> __('Count','visual-builder'),
   		"type"					=> "number",
   		"placeholder"			=> "1", 
 		"group"					=>  __('Products','visual-builder'),
		
	];
	$option['product_meta_brand_separator']= [
		"name"					=> __('Separator Between','visual-builder'),
		"type"					=> "radio",
		"default"				=> "",
 		"options"				=>  vb_separator_options([],true),
		"group"					=>  __('Products','visual-builder'),
	]; 
	$option=array_replace($option,vb_meta_before_icon_options('product_meta_brand_',__('Products','visual-builder')));					
	 
  
	 
	$option['product_meta_end']= 
	[
 		"type"					=> "according_end",
		"group"					=>  __('Products','visual-builder'),
   	];	
	return $option;	
}
}