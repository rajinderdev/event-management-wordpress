<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																	Nav Account - Sub Style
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
  										
									), 		
  		"remove_options"		=> array(
										'sub_primary_background',
										'sub_primary_hover_background',
										'sub_primary_color',
										'sub_primary_hover_color',

										'sub_description_space',
										'sub_description_color',
										'sub_description_hover_color',
										'sub_description_typography',
										
 										'sub_pointer_size',
										'sub_pointer_color',
										'sub_pointer_hover_color',				
 									)
									
									
 		
  	];