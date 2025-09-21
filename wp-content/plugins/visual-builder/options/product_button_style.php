<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	product_button Style Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_product_button_style_options' ) ) {
add_filter('vb_control_options', 'vb_product_button_style_options');
function vb_product_button_style_options($control,$return='') {
	  
	$option['button_style']=
	[
 		"name"					=> __('Product Buttons Style','visual-builder'),		
  		"type"					=> "total_control",
		"preview"				=> 	true,
 		"prefix"				=> 	'button_',
		"options"				=>  !empty($return)?vb_button_height_style_options([],true):'button_height_style',
    		"remove_options"		=> array(
										"button_style_heading",
										"button_align",
 										"button_typography",
										'button_icon_position',
										"button_icon_space",
										"button_padding",
									), 
  
  	];	 	  
	 
	$option['addcart_style']=
	[
 		"name"					=> __('Add To Cart Style','visual-builder'),		
  		"type"					=> "total_control",
		"preview"				=> 	true,
 		"prefix"				=> 	'addcart_',
		"options"				=>  !empty($return)?vb_button_height_normal_style_options([],true):'button_height_normal_style',
		"remove_options"		=> array(
										"addcart_style_heading",
										"addcart_space",
										"addcart_between",
										"addcart_align",
										'addcart_icon_position'
									), 
  
  	];	  
	$control['product_button_style']=$option;
  	 return !empty($return)?$control['product_button_style']:$control; 
}
}