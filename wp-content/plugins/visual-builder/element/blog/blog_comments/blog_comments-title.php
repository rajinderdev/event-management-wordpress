<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	  Blog Comments Title General
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
 	$option['tab_group'][__('Title Box Style','visual-builder')]=
	[
		"or_unfold"		=> 'template',
 	];
 	 
	$option['tbox_style']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
    	"options"				=> "tbox_style", 
    	"group"					=> __('Title Box Style','visual-builder'),
    	"remove_options"					=> array('tab_style','view_all_style')
		
  
   	];	 
	
    $option['tbox_style']['change_options']['tbox_style']['change_options']['tbox_style_start']['or_fold']= ''; 
    $option['tbox_style']['change_options']['tbox_style']['change_options']['tbox_style_end']['or_fold']= ''; 
 