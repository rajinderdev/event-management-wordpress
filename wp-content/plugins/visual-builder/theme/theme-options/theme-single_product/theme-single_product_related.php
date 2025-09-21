<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Single Product Related Options 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
if( ! function_exists( 'vb_theme_single_product_related_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_single_product_related_options');			
	
function vb_theme_single_product_related_options($option) {
	
	$option['single_product_related_start']= 
	[
		"name"					=>  __('Single Product Related','visual-builder'),
		"type"					=> "according_start",
		"group"					=>  __('Single Product','visual-builder'),
   	];	 
 
	$option['single_product_related']=
	[
		'name'					=> __('Single Product Related','visual-builder'),
		'type'					=> 'radio',
		"group"					=>  __('Single Product','visual-builder'),
		'none'					=> 'hide',
		'name_bold'					=> true,
		"separator"				=>	'before',
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
				
	];	
	$option['single_product_related_show_start']=
	[
 		'type'					=> 'start',
 		'or_fold'				=> array('show'=>'single_product_related'),
		"group"					=>  __('Single Product','visual-builder'),
 				
	];		
	/*************************************************************************************************************************************************************************
  																Single Product Related Title Box
	 **************************************************************************************************************************************************************************/ 
 	$option['single_product_related_title_heading']= 
	[
		"name"					=>  __('Title Box','visual-builder'),
		"type"					=> "heading_mini",
		"separator"				=>	'before',
		"name_bold"				=>	true,
		"group"					=>  __('Single Product','visual-builder'),
		
   	];	
 
 	$option['single_product_related_tbox_tag']= 
	[ 	
		"name"					=> __('Title Box HTML Tag','visual-builder'),
   		"type"					=> "select",
		"group"					=>  __('Single Product','visual-builder'),
   		"options"				=> vb_html_tag_options([],true),						
 	];
	
 
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	 
																	Product Query
	 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
	$option['single_product_related_query']= 
	[
		"name"					=>  __('Query','visual-builder'),
		"type"					=> "heading_mini",
		"separator"				=>	'before',
		"name_bold"				=>	true,
		"group"					=>  __('Single Product','visual-builder'),
		
   	];	
	$option['single_product_related_posts_per_page']=
	[
		'name'			=> __('Posts Per Page','visual-builder'),
		'type'			=> 'number',
		'default'		=> '4',
		'placeholder'	=> '4',
		"group"					=>  __('Single Product','visual-builder'),
		
  	];
	 
	$option['single_product_related_orderby']=
 	[
		'name'			=> __('Orderby','visual-builder'),
		'type'			=> 'select',
 		"group"					=>  __('Single Product','visual-builder'),
		'options'		=>   array(
								''      	   => __('Default', 'visual-builder'),
								'date'         => __('Date', 'visual-builder'),
								'title'        => __('Title', 'visual-builder'),
 								'price'        => __('Price (Low to High)', 'visual-builder'),
 								'popularity'   => __('Popularity', 'visual-builder'),
 								'rating'       => __('Rating', 'visual-builder'),
								'rand'         => __('Random', 'visual-builder'),
 								'menu_order'   => __('Menu Order', 'visual-builder'),
   
							),
 			
 	];
 	  
 
 	 
	$option['single_product_related_order']=
 	[
		'name'			=> __('Order','visual-builder'),
		'type'			=> 'select',
		"options"		=> vb_blog_order_options([],true),
 		"group"					=>  __('Single Product','visual-builder'),
 			
 	];
	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
		 
																		Product General
		 
	*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////   
	$option['single_product_related_general']= 
	[
		"name"					=>  __('General','visual-builder'),
		"type"					=> "heading_mini",
		"separator"				=>	'before',
		"name_bold"				=>	true,
		"group"					=>  __('Single Product','visual-builder'),
		
   	];	
 
 /*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 	Product Image
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	$option['single_product_related_image']=
	[
		'name'					=> __('Image','visual-builder'),
		'type'					=> 'radio',
 		"group"					=>  __('Single Product','visual-builder'),
		'none'					=> 'hide',
		'name_bold'				=> true,
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
				
	];
	 
	$option['single_product_related_image_size']=
	[
		"name"					=> __('Image Size','visual-builder'),
		"type"					=> "select",
		"options"				=> vb_all_image_sizes([],true),
		"group"					=>  __('Single Product','visual-builder'),
		'or_fold'				=>['show'=>'single_product_related_image'],
	];
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 	 Product Title
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
 	$option['single_product_related_post_title']=
	[
		'name'					=> __('Product Title','visual-builder'),
		'type'					=> 'radio',
		"group"					=>  __('Single Product','visual-builder'),
		'none'					=> 'hide',
		'name_bold'				=> true,
		"group"					=>  __('Single Product','visual-builder'),
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
				
	];
		 
	$option['single_product_related_post_title_tag']= 
	[ 	
		"name"					=> __('Product Title HTML Tag','visual-builder'),
		"type"					=> "select",
		"options"				=> vb_html_tag_options([],true),	
		"group"					=>  __('Single Product','visual-builder'),
		'or_fold'				=> ['show'=>'single_product_related_post_title'],
	];
 	$option['single_product_related_post_title_length']= 
	[ 	
		"name"					=> __('Product Title Length','visual-builder'),
		"type"					=> "number",
		"group"					=>  __('Single Product','visual-builder'),
		'or_fold'				=>['show'=>'single_product_related_post_title'],
	];
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 	Product Price
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	$option['single_product_related_price']=
	[
		'name'					=> __('Price','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
		'name_bold'				=> true,
		"group"					=>  __('Single Product','visual-builder'),
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
				
	];		
 
 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 	Rating
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	$option['single_product_related_rating']=
	[
		'name'					=> __('Rating','visual-builder'),
		'type'					=> 'radio',
		'none'					=> 'hide',
		'name_bold'				=> true,
		"group"					=>  __('Single Product','visual-builder'),
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
	];	
 	  
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 	Post Meta
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	
	$option['single_product_related_post_meta']=
	[
		'name'					=> __('Meta','visual-builder'),
		'type'					=> 'radio',
 		'none'					=> 'hide',
		'name_bold'				=> true,
		"group"					=>  __('Single Product','visual-builder'),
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
 
 
 
	$option['single_product_related_meta']=
	[
		"name"					=> __('Meta Data','visual-builder'),
		"type"					=> "list",
		"full_width"			=> true,
		"preview_title"			=> 'type',
		"options"				=> $meta,
		"group"					=>  __('Single Product','visual-builder'),
		'or_fold'				=>['show'=>'single_product_related_post_meta'],
 	];
		
 
	 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																 Prduct Buttons
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
 	$option['single_product_related_button_heading']=
	[
		"name"					=> __('Product Button','visual-builder'),
		"type"					=> "heading-mini",
		"preview"				=> true,
		'name_bold'				=> true,
		'separator'				=> 'before',
		"group"					=>  __('Single Product','visual-builder'),
	]; 
	
	$option['single_product_related_addcart']=
	[
		'name'					=> __('Add to Cart Button','visual-builder'),
		'type'					=> 'radio',
		'none'					=> 'hide',
		"group"					=>  __('Single Product','visual-builder'),
 		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
	];	
 	   
	$option['single_product_related_addwish']=
	[
		'name'					=> __('Add to Wish Button','visual-builder'),
		'type'					=> 'radio',
		'none'					=> 'hide',
		"group"					=>  __('Single Product','visual-builder'),
 		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
								
	];	
	
	$option['single_product_related_addcompare']=
	[
		'name'					=> __('Add to Compare Button','visual-builder'),
		'type'					=> 'radio',
		'none'					=> 'hide',
		"group"					=>  __('Single Product','visual-builder'),
 		'options'				=> array(
										'show'=> __('Show','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
								
	];	
	
	$option['single_product_related_button_position']=
	[
		"name"					=> __('Add to Cart Position','visual-builder'),
		"type"					=> "select",
		"group"					=>  __('Single Product','visual-builder'),
 		"or_fold"				=> [
										['show' =>'single_product_related_addcart'],
										['show' =>'single_product_related_addwish'],
										['show' =>'single_product_related_addcompare'],
 									],
		"options"				=> array(
											"" 							=> __('Default','visual-builder'),
  											"image-center"			=> __('On Image (Center)','visual-builder'),
  											"title-after"				=> __('Below Title','visual-builder'),
   									),
	];
 
	/*************************************************************************************************************************************************************************
  																Single Product Related Layout
	 **************************************************************************************************************************************************************************/  
	$option['single_product_related_layout_heading']= 
	[
		"name"					=>  __('Layout','visual-builder'),
		"type"					=> "heading_mini",
		"separator"				=>	'before',
		"name_bold"				=>	true,
		"group"					=>  __('Single Product','visual-builder'),
		
   	];	
	$single_product_related_module =vb_module_options([],true,'single_product_related_',__('Image Alignment','visual-builder'), __('Single Product','visual-builder'));
	$option=array_replace($option,$single_product_related_module);					

	
	$option['single_product_related_show_end']=
	[
 		'type'					=> 'end',
 		'or_fold'				=> array('show'=>'single_product_related'),
		"group"					=>  __('Single Product','visual-builder'),
 				
	];		
	
	$option['single_product_related_end']= 
	[
 		"type"					=> "according_end",
		"group"					=>  __('Single Product','visual-builder'),
   	];	
	
	return $option;
}
}