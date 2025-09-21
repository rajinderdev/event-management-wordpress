<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Single Product General Options 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////    
if( ! function_exists( 'vb_theme_single_product_general_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_single_product_general_options');	
function vb_theme_single_product_general_options($option) {
	
	$option['single_product_general_start']= 
	[
		"name"					=>  __('Single Product General','visual-builder'),
		"type"					=> "according_start",
		"group"					=>  __('Single Product','visual-builder'),
   	];	 
		  
	$option['single_product_title_tag']=
	[ 
		"name"					=> __('Product Title HTML Tag','visual-builder'),
   		"type"					=> "select",
		"group"					=>  __('Single Product','visual-builder'),
		"options"				=> vb_html_tag_options([],true),
  		  
	];
	
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
																Product Excerpt
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 
	$option['single_product_excerpt']=
	[
		'name'					=> __('Excerpt','visual-builder'),
		'type'					=> 'radio',
		"group"					=>  __('Products','visual-builder'),
		'separator'				=> 'before',
		'name_bold'				=> true,
 		'none'					=> 'hide',
		
		"group"					=>  __('Single Product','visual-builder'),
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
	];	
	
	$option['single_product_excerpt_length']= 
	[ 	
		"name"					=> __('Excerpt Length','visual-builder'),
		"type"					=> "number",
		"group"					=>  __('Single Product','visual-builder'),
		'or_fold'				=>array('show'=>'single_product_excerpt'),
	];
 	
 
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 																Countdown
 *//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option['single_product_countdown']=
	[
		'name'			=> __('Countdown','visual-builder'),
		'type'			=> 'radio',
 		'none'			=> 'hide',
		'separator'		=> 'before',
		'name_bold'		=> true,
		"group"					=>  __('Single Product','visual-builder'),
		'options'		=> array(
								'show'=> __('Show','visual-builder'),
								'hide'=> __('Hide','visual-builder'),
								),
				
	];	
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 																Rating
 *//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option['single_product_rating']=
	[
		'name'			=> __('Rating','visual-builder'),
		'type'			=> 'radio',
		'none'			=> 'hide',
		'separator'		=> 'before',
		'name_bold'		=> true,
		"group"					=>  __('Single Product','visual-builder'),
		'options'		=> array(
								'show'=> __('Show','visual-builder'),
								'hide'=> __('Hide','visual-builder'),
								),
	];	
 
	$option['single_product_sku']=
	[
		"name"					=> __('Product SKU','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		"group"					=>  __('Single Product','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
	];	
   		 
	 
	$option['single_product_cat']=
	[
		"name"					=> __('Product Category','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		"group"					=>  __('Single Product','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
	];	
   		 
	
	$option['single_product_brand']=
	[
		"name"					=> __('Product Brand','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		"group"					=>  __('Single Product','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
	];	
   		 
	 	 
	$option['single_product_tag']=
	[
		"name"					=> __('Product Tag','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		"group"					=>  __('Single Product','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
	];	
 
 
	$option['single_product_share_buttons']=
	[
		"name"					=> __('Share Buttons','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
 		'none_bold'				 => true,
		'separator'				=> 'before',
		'name_bold'				=> true,
   		"group"					=> __('Single Product','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
 	];
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 																Product Stock
 *//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option['single_product_stockstats']=
	[
		"name"					=> __('Stock Status','visual-builder'),
		"type"					=> "heading-mini",
		"preview"				=> true,
		'name_bold'				=> true,
   		"group"					=> __('Single Product','visual-builder'),
		'separator'				=> 'before',
	];
 
	$option['single_product_instock']=
	[
		'name'				=> __('Show in Stock','visual-builder'),
		'type'				=> 'radio',
		'none'				=> 'hide',
   		"group"					=> __('Single Product','visual-builder'),
		'options'			=> array(
								'show'=> __('Show','visual-builder'),
								'hide'=> __('Hide','visual-builder'),
								),
 	];	
	$option['single_product_instockquantity']=
	[
		'name'			=> __('Show in Stock Quantity','visual-builder'),
		'type'			=> 'number',
		'placeholder'		=> '99',
   		"group"					=> __('Single Product','visual-builder'),
		'none'			=> 'hide',
		"or_fold"		=>	array('show' =>'product_instock'),
		'desc'			=> __('If you specify this number, the maximum inventory will be displayed equal to the number.','visual-builder'),
	];	
	$option['single_product_outofstock']=
	[
		'name'					=> __('Show Out of Stock','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
   		"group"					=> __('Single Product','visual-builder'),
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
	];	
	$option['single_product_backorder']=
	[
		'name'					=> __('Show On backorder','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
   		"group"					=> __('Single Product','visual-builder'),
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
	];	
	$option['single_product_otherstock']=
	[
		'name'					=> __('Show Other Stock','visual-builder'),
		'type'					=> 'radio',
		'default'				=> 'show',
		'none'					=> 'hide',
   		"group"					=> __('Single Product','visual-builder'),
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
								
	];		
	$option['single_product_general_end']= 
	[
 		"type"					=> "according_end",
		"group"					=>  __('Single Product','visual-builder'),
   	];	
	
	return $option;
}
} 