<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Nav Social - Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/		
	
	$option['tab_group'][__('Style','visual-builder')]=array(
		 'or_fold'	=>	array(
		 					'dropdown'=>'social_position',
							
  						 ),
		 
	 );
		
		
	 $option['nav_item_style']=
	[
   		"name"					=>  __('Item Style','visual-builder'),
  		"type"					=> "total_control",
   		"group"					=>  __('Style','visual-builder'),
  		"prefix"				=> "nav_", 
  		"options"				=> "item_style", 
  		'default'				=> array('nav_item_box'=>vb_header_default('social_nav_item_box')),
  		"remove_options"		=>	array('nav_item_style_heading','nav_item_transition','nav_between','nav_between_border'),
  		"remove_responsive"		=> true, 

   	];
	
 
	$option['nav_icon_style']=
	[
   		"name"					=>  __('Icon Style','visual-builder'),
  		"type"					=> "total_control",
   		"group"					=>  __('Style','visual-builder'),
  		"options"				=> "icon_style", 
  		"prefix"				=> "nav_icon_", 
  		"remove_responsive"		=> true, 
  		'default'				=> array('nav_icon_box'=>vb_header_default('social_nav_icon_box')),
  		'remove_options'		=> array(
									'nav_icon_style_heading',
									'nav_icon_align',
									'nav_icon_text_stroke',
									'nav_icon_hover_text_stroke',
									'nav_icon_text_shadow',
									'nav_icon_hover_text_shadow',
									'nav_icon_transition',
									),
		
  	];
	
	$option['nav_text_style']=
	[
   		"name"					=>  __('Text Style','visual-builder'),
  		"type"					=> "total_control",
   		"group"					=>  __('Style','visual-builder'),
  		"options"				=> "menu_text_style", 
  		"prefix"				=> "nav_", 
  		"remove_responsive"		=> true, 
  		"remove_options"		=> array(
										'nav_primary_background',
										'nav_primary_hover_background',
										'nav_primary_color',
										'nav_primary_hover_color',
										'nav_description_space',
										'nav_description_color',
										'nav_description_hover_color',
										'nav_description_typography',		
									),
  		"change_options"		=> array(
										'nav_label_typography' 		 =>array('remove_responsive' =>true),
   										
									), 
  	];
		