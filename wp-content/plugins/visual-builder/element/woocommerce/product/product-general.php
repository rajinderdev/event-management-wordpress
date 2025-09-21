<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Product General
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option['general_start']= 
	[
		"name"					=>  __('General','visual-builder'),
		"type"					=> "according_start",
   	];	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Image
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 	$option['image']=
	[
		'name'					=> __('Image','visual-builder'),
		'type'					=> 'radio',
		'default'				=> 'show',
		'none'					=> 'hide',
		'name_bold'				=> true,
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
									),
				
	];
	$option['image_size']=
	[
		"name"					=> __('Image Size','visual-builder'),
		"type"					=> "select",
		"options"				=> "image_size",
		'or_fold'				=> ['show'=>'image'],
	];
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Post Title
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option['post_title']=
	[ 
		'name'					=> __('Product Title','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
		'separator'				=> 'before',
		'default'				=> 'show',
		
		'name_bold'				=> true,
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
	];
	$option['post_title_tag']= 
	[ 	
		"name"					=> __('Post Title HTML Tag','visual-builder'),
		"type"					=> "select",
		"options"				=> 'html_tag',	
		'or_fold'				=> ['show'=>'post_title'],
	];
		
	$option['post_title_length']= 
	[ 	
		"name"					=> __('Post Title Length','visual-builder'),
		"type"					=> "number",
		'or_fold'				=>['show'=>'post_title'],
	];
 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Price
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
 	$option['price']=
	[
		'name'					=> __('Price','visual-builder'),
		'type'					=> 'radio',
		'default'				=> 'show',
		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
				
	];	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Excerpt
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	if(empty($hide_excerpt)){
	$option['excerpt']=
	[
		'name'					=> __('Excerpt','visual-builder'),
		'type'					=> 'radio',
		'default'				=> 'hide',
		'none'					=>	'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
				
	];	
		
	$option['excerpt_length']= 
	[ 	
		"name"					=> __('Excerpt Length','visual-builder'),
		"type"					=> "number",
		'or_fold'				=>['show'=>'excerpt'],
	];
	}
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Countdown
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	if(empty($hide_countdown)){
	$option['countdown']=
	[
		'name'					=> __('Countdown','visual-builder'),
		'type'					=> 'radio',
		'default'				=> 'hide',
		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
				
	];	
	}
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	  Rating
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	$option['rating']=
	[
		'name'					=> __('Rating','visual-builder'),
		'type'					=> 'radio',
		'default'				=> 'show',
		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
				
	];	 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	  Post Meta
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	//
	$option['post_meta']=
	[
		'name'					=> __('Meta','visual-builder'),
		'type'					=> 'radio',
		'default'				=> 'show',
		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
				
	];	
 	 
	$meta_default=
	[
 		'category'	=> ['type' =>  'category'],
 	];			
			
	$option['meta']=
	[
		"name"					=> __('Meta Data','visual-builder'),
		"type"					=> "list",
		"full_width"			=> true,
		"preview_title"			=> 'type',
		"options"				=> 'product_meta',
		'or_fold'				=>['show'=>'post_meta'],
		"default" 				=> $meta_default,
	];
		
		
	$option['meta_separator']= [
		"name"					=> __('Meta Separator Between','visual-builder'),
		"type"					=> "radio",
		"default"				=> "",
		'or_fold'				=>['show'=>'post_meta'],
		"options"				=>  'separator',
	  
	]; 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	 Sale
																			
	*///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
  	$option['sale_type']=
	[
		'name'					=> __('Sale','visual-builder'),
		'type'					=> 'radio',
		'default'				=> '',
		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		'options'				=> array(
										''				=> __('Default','visual-builder'),
										'percentage'	=> __('Percentage','visual-builder'),
										'text'			=> __('Sale / Custom Text','visual-builder'),
										'hide'			=> __('Hide','visual-builder'),
									),
				
	];	
	 
		
	$option['sale_text']=
	[
		"name"					=> __('Custom "Sale" Text','visual-builder'),
		"type"					=> "text",
		"or_fold"				 => ['text'=>'sale_type'],
		'input_width'			=> '100%',
		"placeholder"			=> vb_translate_default('sale'),
	];
 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	 Featured
																			
	*///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option['featured_type']=
	[
		'name'					=> __('Featured','visual-builder'),
		'type'					=> 'radio',
		'default'				=>  '',
		'none'					=> 'hide',
		'separator'				=> 'before',
		'name_bold'				=> true,
		'options'				=> array(
										''	=> __('Default','visual-builder'),
										'text'=> __('Show / Custom Text','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
								
	];	
 
	$option['featured_text']=
	[
		"name"					=> __('Custom "Featured" Text','visual-builder'),
		"type"					=> "text",
		"or_fold"				=> array('text'=>'featured_type'),
		'input_width'			=> '100%',
		"placeholder"			=> vb_translate_default('featured'),
	];		
 		
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	 Product Buttons
																			
	*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	if(empty($hide_button)){
 	$option['product_button_heading']=
	[
		"name"					=> __('Product Button','visual-builder'),
		"type"					=> "heading-mini",
		"preview"				=> true,
		'name_bold'				=> true,
		'separator'				=> 'before',
	];
  
  
	$option['addcart']=
	[
		'name'					=> __('Add to Cart Button','visual-builder'),
		'type'					=> 'radio',
		'none'					=> 'hide',
		'default'				=> 'show',
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
	
	];	
 	   
	$option['addwish']=
	[
		'name'					=> __('Add to Wish Button','visual-builder'),
		'type'					=> 'radio',
		'none'					=> 'hide',
		'default'				=> 'show',
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
								
	];	
	$option['addcompare']=
	[
		'name'					=> __('Add to Compare Button','visual-builder'),
		'type'					=> 'radio',
		'none'					=> 'hide',
		'default'				=> 'show',
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
								
	];	
	$option['button_position']=
	[
		"name"					=> __('Product Button Position','visual-builder'),
		"type"					=> "select",
		"or_fold"				=> [
										['show' =>'addcart'],
										['show' =>'addwish'],
										['show' =>'addcompare'],
 									],
		"options"				=> array(
									"" 							=> __('Default','visual-builder'),
									"image-center"				=> __('On Image (Center)','visual-builder'),
  									"title-after"				=> __('Below Title','visual-builder'),
									),
	];
	}
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	 Stock Stats
																			
	*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	if(empty($hide_stock)){
 	$option['stockstats']=
	[
		"name"					=> __('Stock Status','visual-builder'),
		"type"					=> "heading-mini",
		"preview"				=> true,
		'name_bold'				=> true,
		'separator'				=> 'before',
	];
 
	$option['instock']=
	[
		'name'					=> __('Show in Stock','visual-builder'),
		'type'					=> 'radio',
		'default'				=> 'hide',
		'none'					=> 'hide',
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
								
	];	
	$option['instockquantity']=
	[
		'name'					=> __('Show in Stock Quantity','visual-builder'),
		'type'					=> 'number',
		'placeholder'			=> '99',
		'none'					=> 'hide',
		"or_fold"				=>	['show' =>'instock'],
		'desc'					=> __('If you specify this number, the maximum inventory will be displayed equal to the number.','visual-builder'),
 	];	
	$option['outofstock']=
	[
		'name'					=> __('Show Out of Stock','visual-builder'),
		'type'					=> 'radio',
		'default'				=>'show',
		'none'					=> 'hide',
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
								
	];	
	$option['backorder']=
	[
		'name'					=> __('Show On backorder','visual-builder'),
		'type'					=> 'radio',
		'default'				=>  'hide',
		'none'					=> 'hide',
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
								
	];	
	$option['otherstock']=
	[
		'name'					=> __('Show Other Stock','visual-builder'),
		'type'					=> 'radio',
		'default'				=> 'hide',
		'none'					=> 'hide',
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
								
	];	
	$option['stock_position']=
	[
		"name"					=> __('Stock Status Position','visual-builder'),
		"type"					=> "select",
		"or_fold"				=> [
										['show' =>'outofstock'],
										['show' =>'instock'],
										['show' =>'backorder'], 
										['show' =>'otherstock'], 
  									], 
		"options"				=> array(
										""					=> __('Default','visual-builder'),
										"image"				=> __('On Image','visual-builder'),
  										"title-before"		=> __('Above Title','visual-builder'),
  										"title-after"		=> __('Below Title','visual-builder'),
  										"price-before"		=> __('Above Price','visual-builder'),
  										"price-after"		=> __('Below Price','visual-builder'),
   			),
	];
	}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Product General End
																		
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
	$option['general_end']= 
	[
		"name"					=>  __('General','visual-builder'),
		"type"					=> "according_end",
   	];	