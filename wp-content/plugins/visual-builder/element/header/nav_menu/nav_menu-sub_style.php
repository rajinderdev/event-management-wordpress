<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Menu - Sub Menu Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/


	$option['sub_box_style']=
	[
   		"name"					=>  __('Sub Menu - Box Style','visual-builder'),
  		"type"					=> "total_control",
   		"group"					=>  __('Sub Menu Style','visual-builder'),
  		"prefix"				=> "sub_", 
  		"options"				=> "menu_box_style", 
  		"remove_responsive"		=> true, 
   	]; 
	 
	$option['sub_heading_style']=
	[
   		"name"					=>  __('Sub Menu - Heading Style','visual-builder'),
  		"type"					=> "total_control",
  		"prefix"				=> "sub_", 
   		"group"					=>  __('Sub Menu Style','visual-builder'),
  		"options"				=> "menu_heading_style", 
  		"remove_responsive"		=> true, 
   		"change_options"		=> array(
										'sub_heading_typography' 		 =>array('remove_responsive' =>true),
  										
									), 	
  	];	
 
 		
	$option['sub_item_style']=
	[
   		"name"					=>  __('Sub Menu - Item Style','visual-builder'),
  		"type"					=> "total_control",
  		"prefix"				=> "sub_", 
  		"remove_responsive"		=> true, 
		
   		"group"					=>  __('Sub Menu Style','visual-builder'),
  		"options"				=> "item_style", 
		"remove_options"		=> array(
										'sub_item_style_heading',
										'sub_item_box',
										'sub_item_box_start',		
										'sub_item_box_end',		
										),
  	];



	$option['sub_icon_style']=
	[
   		"name"					=>  __('Sub Menu - Icon Style','visual-builder'),
  		"type"					=> "total_control",
  		"prefix"				=> "sub_icon_", 
  		'default'				=> array('sub_icon_box'=>vb_header_default($id.'_sub_icon_box')),
   		"group"					=>  __('Sub Menu Style','visual-builder'),
  		"options"				=> "icon_style", 
  		"remove_responsive"		=> true,  
		'remove_options'		=> array(
								'sub_icon_style_heading',
									'sub_icon_align',
									'sub_icon_text_stroke',
									'sub_icon_hover_text_stroke',
									'sub_icon_text_shadow',
									'sub_icon_hover_text_shadow',
									),
 
  	];   
	$option['sub_text_style']=
	[
   		"name"					=>  __('Sub Menu - Text Style','visual-builder'),
  		"type"					=> "total_control",
  		"prefix"				=> "sub_", 
   		"group"					=>  __('Sub Menu Style','visual-builder'),
  		"options"				=> "menu_text_style",  
  		"remove_responsive"		=> true,  
  		"change_options"		=> array(
										'sub_label_typography' 		 =>array('remove_responsive' =>true),
										'sub_description_typography' =>array('remove_responsive' =>true),
 										
									), 
 
  	];   
	
	
	  