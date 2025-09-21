<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Category Menu -Menu Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
	$option['cat_box_style']=
	[
   		"name"					=>  __('Category Menu - Box Style','visual-builder'),
  		"type"					=> "total_control",
   		"group"					=>  __('Category Menu Style','visual-builder'),
  		"prefix"				=> "cat_", 
  		"options"				=> "menu_box_style", 
  		"remove_responsive"		=> true, 
 
   	]; 
	 
 
 		
	$option['cat_item_style']=
	[
   		"name"					=>  __('Category Menu - Item Style','visual-builder'),
  		"type"					=> "total_control",
  		"prefix"				=> "cat_", 
  		"remove_responsive"		=> true, 
		
   		"group"					=>  __('Category Menu Style','visual-builder'),
  		"options"				=> "item_style", 
		"remove_options"		=> array(
										'cat_item_style_heading',
										'cat_item_box',
										'cat_item_box_start',		
										'cat_item_box_end',		
										),
  	];
 


	$option['cat_icon_style']=
	[
   		"name"					=>  __('Category Menu - Icon Style','visual-builder'),
  		"type"					=> "total_control",
  		"prefix"				=> "cat_icon_", 
  		'default'				=> array('cat_icon_box'=>vb_header_default($id.'_cat_icon_box')),
   		"group"					=>  __('Category Menu Style','visual-builder'),
  		"options"				=> "icon_style",  
  		"remove_responsive"		=> true,  
		'remove_options'		=> array(
									'cat_icon_style_heading',
									'cat_icon_align',
									'cat_icon_text_stroke',
									'cat_icon_hover_text_stroke',
									'cat_icon_text_shadow',
									'cat_icon_hover_text_shadow',
								),
 
  	]; 
 
	$option['cat_text_style']=
	[
   		"name"					=>  __('Category Menu - Text Style','visual-builder'),
  		"type"					=> "total_control",
  		"prefix"				=> "cat_", 
   		"group"					=>  __('Category Menu Style','visual-builder'),
  		"options"				=> "menu_text_style",  
  		"remove_responsive"		=> true,  
  		"change_options"		=> array(
										'cat_label_typography' 		 =>array('remove_responsive' =>true),
										'cat_description_typography' =>array('remove_responsive' =>true),
 										
									), 
 
  	];   
	
	