<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Footer Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_footer_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_footer_options');
function vb_theme_footer_options($option) {
	 
 
	$option['footer_heading']=
	[
		'name'					=> __('Footer','visual-builder'),
		'group'					=> __('Footer','visual-builder'),
		'type'					=> 'heading',
	 
	];
 
 	$columns=[
		'1',				
		'2',			
		'1-3_2-3',			
		'2-3_1-3',	
		'1-3',	
		'4',
		'1-4_3-4',
		'3-4_1-4',
		'2-4_1-4_1-4',
		'2-4_1-4_1-4',
		'1-4_2-4_1-4',
		'1-4_1-4_2-4',
		'5',
		'6',
 	];
	$footer_columns=array();
	foreach($columns as $value){
		$footer_columns[$value]= VISUALBUILDER_DIR . 'framework/assets/image/column/'.$value.'.jpg';
	}
	
	$option['footer_columns'] = 
	[
		"name"					=> esc_html__( 'Columns' ,'visual-builder'),
 		"type" 					=> "radio_image",
 		"column_width"			=> 	 '180px',
		"column_400"			=> 	 '2',
		"column_500"			=> 	 '2',
		"column_700"			=> 	 '3',
		"column_900"			=> 	 '5',
		"column_1200"			=> 	'7',
		'group'					=> __('Footer','visual-builder'),
 		"full_width"			 => true,
 		"options"				=>  $footer_columns,
				
	];

	$option['footer_text'] = 
	[
		"name"					=> esc_html__( 'Footer Text' ,'visual-builder'),
 		"type" 					=> "textarea", 
		'group'					=> __('Footer','visual-builder'),
 		
 				
	]; 

 	$option['footer_background_heading']= 
	[
		"name"					=>  __('Background Style','visual-builder'),
		"type"					=> "heading",
		'group'					=> __('Footer','visual-builder'),
   	];	
		
 
 
	$option['footer_background']=[
		"name"					=> __('Background Color','visual-builder'),
		"type"					=> "multi_control",
		"preview"				=>true,
		'group'					=> __('Footer','visual-builder'),
		"full_width"			=>true,
 		"options"				=>  vb_background_mini_options([],true), 						
	];
	
	 
	$option['footer_style']=[
 		"name"					=> __('Elements Style','visual-builder'),
		"type"					=> "total_control",
		"preview"				=> true,
		"prefix"				=> 'footer_',
		'group'					=> __('Footer','visual-builder'),
 		"side_full_width"		=> true,
 		"options"				=> 'global_style', 				
 		"remove_options"		=> array(
										'footer_style_start',
										'footer_style_end',
										'footer_primary_background',
										'footer_primary_color',
										'footer_primary_hover_background',
										'footer_primary_hover_color',
										'footer_radius',
										'footer_button_radius'
									),						
	];
 
 	return $option;
}
}

