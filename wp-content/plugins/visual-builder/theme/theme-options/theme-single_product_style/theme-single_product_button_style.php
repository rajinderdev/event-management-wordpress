<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

													Theme Single Product Button Style Options 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_product_button_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_single_product_button_style_options' );
function vb_theme_single_product_button_style_options($option) {

 
	 $option['single_product_button_style_start']=
	[
		"name"					=>  __('Single Product Buttons Style','visual-builder'),
   		"type"					=> "according_start",
		"group"					=>  __('Single Product Style','visual-builder'),
    		
	];
 	
 
	$option['single_product_button_typography']=
	[
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"		=> true,
  		"options"				=> vb_typography_options([],true),
		"group"					=>  __('Single Product Style','visual-builder'),
		"remove_options"			=>  ['font_family'],
   	];	 
 	foreach (vb_repsonsive_array() as $id =>$responsive) {

	
	$option["single_product_button_icon_size{$id}"]=
	[
		"name"					=>  __('Icon Size','visual-builder'),
		"type"					=> "size",
		"unit"					=> [''=>'px','em'=>'em' ],
		"range"					=> true,
		"max"					=> '200',
		"range_em"				=> true,
		"max_em"				=>  '10',
		"step_em"				=>  '0.1',
		"responsive"			=> $responsive,
		"preview"				=> true,
		"group"					=>  __('Single Product Style','visual-builder'),
	];	
	}
	 $option['single_product_button_style_end']=
	[
    	"type"					=> "according_end",
		"group"					=>  __('Single Product Style','visual-builder'),
    		
	];	
	
	return $option;
}
}