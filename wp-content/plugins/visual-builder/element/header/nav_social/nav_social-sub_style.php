<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Nav Social - Sub Menu Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/			
	$option['tab_group'][__('Style','visual-builder')]=array(
		 'or_fold'	=>	array(
		 					'dropdown'=>'social_position',
							
  						 ),
		 
	 );
	$option['sub_box_style']=
	[
   		"name"					=>  __('Sub Menu - Box Style','visual-builder'),
  		"type"					=> "total_control",
   		"group"					=>  __('Sub Menu Style','visual-builder'),
  		"prefix"				=> "sub_", 
  		"options"				=> "menu_box_style", 
 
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
 
	$option['sub_heading_style']=
	[
   		"name"					=>  __('Sub Menu - Heading Style','visual-builder'),
  		"type"					=> "total_control",
  		"prefix"				=> "sub_", 
   		"group"					=>  __('Sub Menu Style','visual-builder'),
  		"options"				=> "menu_heading_style", 
  	];	
 
		