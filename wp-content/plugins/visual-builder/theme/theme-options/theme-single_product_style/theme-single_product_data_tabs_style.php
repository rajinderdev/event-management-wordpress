<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

														Theme Single Product Data Tab Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_product_data_tab_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_single_product_data_tab_style_options' );
function vb_theme_single_product_data_tab_style_options($option) {	
 
	 $option['single_product_data_tabs_style_start']=
	[
		"name"					=>  __('Single Product Data Tabs Style','visual-builder'),
   		"type"					=> "according_start",
		"group"					=>  __('Single Product Style','visual-builder'),
    		
	];
 
	$option['single_product_data_tab_title_hover']=
	[
 		"type"					=> "hover",
		"group"					=>  __('Single Product Style','visual-builder'),
  		"options"				=>  array( 
										'normal'	=> __('Normal','visual-builder'),		
										'hover'		=> __('Active','visual-builder'),		
  								),	
	];			
 
 	foreach (vb_hover_array() as $id =>$hover) {
 	
		$option["single_product_data_tab_title_{$id}color"]= 
		[
			"name"					=> __('Date Tab Title Color','visual-builder'),
			"type"					=> "color" ,
			"group"					=>  __('Single Product Style','visual-builder'),
			"or_fold"				=> array($hover => 'single_product_data_tab_title_hover') ,
			
		];		
 		
 	} 
		
 	$option['single_product_data_tab_title_typography'] = 
	[
  		"name"					=>  __('Date Tab Typography','visual-builder'),
   		"type"					=> "popover",
		"group"					=>  __('Single Product Style','visual-builder'),
   		"options"				=> vb_typography_options([],true), 
   		"remove_options"		=>array('font_family'), 
   	] ;	
	
	 $option['single_product_data_tab_style_end']=
	[
		"type"					=>  'end',
		"group"					=>  __('Single Product Style','visual-builder'),
    		
	];	 
	return $option;	
}
}	