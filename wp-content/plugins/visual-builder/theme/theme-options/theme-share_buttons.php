<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Share Buttons
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_share_buttons_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_share_buttons_options');				
function vb_theme_share_buttons_options($option) {
	  
   	$list['network']=[
		"name"					=> __('Network','visual-builder'),
   		"type"					=> "select",
   		"options"				=> vb_recommended_share(''),
   	];
    
   	 
	$list['custom_label']=[
		"name"					=> __('Custom Label','visual-builder'),
   		"type"					=> "text",
   		"input_width"			 => '100%',
   	];
     
 	$option['share_buttons']=
	[
		"name"					=> __('Share Buttons','visual-builder'),
   		"type"					=> "list",
   		"full_width"			=> true,
   		"preview"				=> true,
   		"preview_title"				=> 'network',
   		"options"				=> $list,
		"group"					=> __('Share Buttons','visual-builder'),
 	];
	
 	$option['share_buttons_view']=
	[
		"name"					=> __('Share Buttons View','visual-builder'),
   		"type"					=> "radio",
		"group"					=> __('Share Buttons','visual-builder'),
 		"options"				=>array(
										'icon-text'	=>__('Icon & Text','visual-builder'),
										'icon'		=>__('Icon','visual-builder'),
										'text'		=>__('Text','visual-builder'),									
									),
 	];
	
	return $option;
}
}
 