<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Theme Product General Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_general_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_product_general_options');
function vb_theme_product_general_options($option) {
	$option['product_general_start']= 
	[
		"name"					=>  __('Product General','visual-builder'),
		"type"					=> "according_start",
		"group"					=>  __('Products','visual-builder'),
   	];	
	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Product Query
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option['product_posts_per_page']=
	[
		'name'					=> __('Posts Per Page','visual-builder'),
		'type'					=> 'number',
 		'placeholder'			=> '',
 		"group"					=>  __('Products','visual-builder'),
   	];	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 	Product Image
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	$option['product_image']=
	[
		'name'					=> __('Image','visual-builder'),
		'type'					=> 'radio',
 		"group"					=>  __('Products','visual-builder'),
		'none'					=> 'hide',
		'name_bold'				=> true,
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
				
	];
	 
	$option['product_image_size']=
	[
		"name"					=> __('Image Size','visual-builder'),
		"type"					=> "select",
		"options"				=> vb_all_image_sizes([],true),
		"group"					=>  __('Products','visual-builder'),
		'or_fold'				=>['show'=>'product_image'],
	];
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 	 Product Title
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
 	$option['product_post_title']=
	[
		'name'					=> __('Product Title','visual-builder'),
		'type'					=> 'radio',
		"group"					=>  __('Products','visual-builder'),
		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		"group"					=>  __('Products','visual-builder'),
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
				
	];
		 
	$option['product_post_title_tag']= 
	[ 	
		"name"					=> __('Product Title HTML Tag','visual-builder'),
		"type"					=> "select",
		"options"				=> vb_html_tag_options([],true),	
		"group"					=>  __('Products','visual-builder'),
		'or_fold'				=> ['show'=>'product_post_title'],
	];
 	$option['product_post_title_length']= 
	[ 	
		"name"					=> __('Product Title Length','visual-builder'),
		"type"					=> "number",
		"group"					=>  __('Products','visual-builder'),
		'or_fold'				=>['show'=>'product_post_title'],
	];
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 	Product Price
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	$option['product_price']=
	[
		'name'					=> __('Price','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		"group"					=>  __('Products','visual-builder'),
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
				
	];		
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 	Product Excerpt
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
 	$option['product_excerpt']=
	[
		'name'					=> __('Excerpt','visual-builder'),
		'type'					=> 'radio',
		"group"					=>  __('Products','visual-builder'),
		'separator'				=> 'before',
		'name_bold'				=> true,
		"group"					=>  __('Products','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
	];	
	
	$option['product_excerpt_length']= 
	[ 	
		"name"					=> __('Excerpt Length','visual-builder'),
		"type"					=> "number",
		"group"					=>  __('Products','visual-builder'),
		'or_fold'				=>['show'=>'product_excerpt'],
	];
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 	Countdown
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	$option['product_countdown']=
	[
		'name'			=> __('Countdown','visual-builder'),
		'type'			=> 'radio',
 		'none'			=> 'hide',
		'separator'		=> 'before',
		'name_bold'		=> true,
		"group"					=>  __('Products','visual-builder'),
		'options'		=> array(
								'show'=> __('Show','visual-builder'),
								'hide'=> __('Hide','visual-builder'),
								),
				
	];	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 	Rating
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	$option['product_rating']=
	[
		'name'					=> __('Rating','visual-builder'),
		'type'					=> 'radio',
		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		"group"					=>  __('Products','visual-builder'),
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
	];	
 	  
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 	Post Meta
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	
	$option['product_post_meta']=
	[
		'name'					=> __('Meta','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		"group"					=>  __('Products','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
				
	];	
	$meta['type']=
	[
		"name"					=> __('Type','visual-builder'),
   		"type"					=> "radio",
   		"default"				=> "category",
   		"options"				=> array(
 										'category'		=>__('Category','visual-builder'),
										'tag'		=>__('Tags','visual-builder'),
  										'brand'		=>__('Brands','visual-builder'),
 									),
 	];
 
 
 
	$option['product_meta']=
	[
		"name"					=> __('Meta Data','visual-builder'),
		"type"					=> "list",
		"full_width"			=> true,
		"preview_title"			=> 'type',
		"options"				=> $meta,
		"group"					=>  __('Products','visual-builder'),
		'or_fold'				=>['show'=>'product_post_meta'],
 	];
		
		
	$option['product_meta_separator']= [
		"name"					=> __('Meta Separator Between','visual-builder'),
		"type"					=> "radio",
		'or_fold'				=>['show'=>'product_post_meta'],
 		"options"				=>  vb_separator_options([],true),
		"group"					=>  __('Products','visual-builder'),
	  ]; 
 	  
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 Sale
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	$option['product_sale_type']=
	[
		'name'					=> __('Sale','visual-builder'),
		'type'					=> 'radio',
		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		"group"					=>  __('Products','visual-builder'),
		'options'				=> array(
 									'percentage'	=> __('Percentage','visual-builder'),
									'text'			=> __('Sale','visual-builder'),
 									'hide'			=> __('Hide','visual-builder'),
 								),
	];	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 Featured
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
 
	$option['product_featured_type']=
	[
		'name'					=> __('Featured','visual-builder'),
		'type'					=> 'radio',
		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		"group"					=>  __('Products','visual-builder'),
		'options'				=> array(
									'text'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
	];	
	 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 Prduct Buttons
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
 	$option['product_button_heading']=
	[
		"name"					=> __('Product Button','visual-builder'),
		"type"					=> "heading-mini",
		"preview"				=> true,
		'name_bold'				=> true,
		'separator'				=> 'before',
		"group"					=>  __('Products','visual-builder'),
	]; 
	
	$option['product_addcart']=
	[
		'name'					=> __('Add to Cart Button','visual-builder'),
		'type'					=> 'radio',
		'none'					=> 'hide',
		"group"					=>  __('Products','visual-builder'),
 		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
	];	
 	   
	$option['product_addwish']=
	[
		'name'					=> __('Add to Wish Button','visual-builder'),
		'type'					=> 'radio',
		'none'					=> 'hide',
		"group"					=>  __('Products','visual-builder'),
 		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
								
	];	
	
	$option['product_addcompare']=
	[
		'name'					=> __('Add to Compare Button','visual-builder'),
		'type'					=> 'radio',
		'none'					=> 'hide',
		"group"					=>  __('Products','visual-builder'),
 		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
								
	];	
	
	$option['product_button_position']=
	[
		"name"					=> __('Add to Cart Position','visual-builder'),
		"type"					=> "select",
		"group"					=>  __('Products','visual-builder'),
 		"or_fold"				=> [
										['show' =>'product_addcart'],
										['show' =>'product_addwish'],
										['show' =>'product_addcompare'],
 									],
		"options"				=> array(
											"" 							=> __('Default','visual-builder'),
  											"image-center"			=> __('On Image (Center)','visual-builder'),
  											"title-after"				=> __('Below Title','visual-builder'),
   									),
	];
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 Prduct Stock Stats
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	$option['product_stockstats']=
	[
		"name"					=> __('Stock Status','visual-builder'),
		"type"					=> "heading-mini",
		"preview"				=> true,
		'name_bold'				=> true,
		"group"					=>  __('Products','visual-builder'),
		'separator'				=> 'before',
	];
 
	$option['product_instock']=
	[
		'name'					=> __('Show in Stock','visual-builder'),
		'type'					=> 'radio',
		'none'					=> 'hide',
		"group"					=>  __('Products','visual-builder'),
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
 	];	
	
	$option['product_instockquantity']=
	[
		'name'					=> __('Show in Stock Quantity','visual-builder'),
		'type'					=> 'number',
		'placeholder'			=> '99',
		"group"					=>  __('Products','visual-builder'),
		'none'					=> 'hide',
		"or_fold"				=>	array('show' =>'product_instock'),
		'desc'					=> __('If you specify this number, the maximum inventory will be displayed equal to the number.','visual-builder'),
	];	
	
	$option['product_outofstock']=
	[
		'name'					=> __('Show Out of Stock','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
		"group"					=>  __('Products','visual-builder'),
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
	];	
	
	$option['product_backorder']=
	[
		'name'					=> __('Show On backorder','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
		"group"					=>  __('Products','visual-builder'),
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
	];	
	$option['product_otherstock']=
	[
		'name'					=> __('Show Other Stock','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
		"group"					=>  __('Products','visual-builder'),
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
	];	
	
	$option['product_stock_position']=
	[
		"name"					=> __('Stock Status Position','visual-builder'),
		"type"					=> "select",
		"group"					=>  __('Products','visual-builder'),
		"or_fold"				=> [
										['show' =>'product_outofstock'],
										['show' =>'product_instock'],
										['show' =>'product_backorder'], 
  									], 
		"options"				=> array(
											"" 							=> __('Default','visual-builder'),
  											"image"						=> __('On Image','visual-builder'),
  											"title-before"				=> __('Above Title','visual-builder'),
  											"title-after"				=> __('Below Title','visual-builder'),
  											"price-before"				=> __('Above Price','visual-builder'),
  											"price-after"				=> __('Below Price','visual-builder'),
										),
	];
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
														Theme Product General Options End
 																			
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option['product_general_end']= 
	[
 		"type"					=> "according_end",
		"group"					=>  __('Products','visual-builder'),
   	];	
	
	return $option;
}
}