<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

														 	 Elementor Product General
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$elementor=[];
	$elementor['general_start']= 
	[
		"label"					=>  __('General','visual-builder'),
		"type"					=> "section_start",
   	];		
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Image
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$elementor['image']=
	[
		'label'					=> __('Image','visual-builder'),
		'type'					=> 'switcher',
		'name_bold'				=> true,
		"default"				=> 'show',
		'return_value'			=> 'show',
	 
				
	];
	$elementor['image_size']=
	[
		"label"					=> __('Image Size','visual-builder'),
		"type"					=> "select",
		"options"				=> vb_all_image_sizes([],'elementor'),
		'condition'				=>['image'=>'show'],
	];
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Post Title
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$elementor['post_title']=
	[
		'label'					=> __('Product Title','visual-builder'),
		'type'					=> 'switcher',
		'default'				=> 'show',
		'separator'				=> 'before',
		'name_bold'				=> true,
		'return_value'			=> 'show',
	];
 	$elementor['post_title_tag']= 
	[	
		"label"					=> __('Product Title HTML Tag','visual-builder'),
		"type"					=> "select",
		"options"				=> vb_html_tag_options([],'elementor'),
		'condition'				=>['post_title'=>'show'],
	];
		
	$elementor['post_title_length']= 
	[ 	
			"label"					=> __('Product Title Length','visual-builder'),
			"type"					=> "number",
			'condition'				=>['post_title'=>'show'],
	];
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Price
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
 	$elementor['price']=
	[
		'label'					=> __('Price','visual-builder'),
		'type'					=> 'switcher',
		'default'				=> 'show',
		'separator'				=> 'before',
		'name_bold'				=> true,
		'return_value'			=> 'show',
 	];	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Excerpt
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	$elementor['excerpt']=
	[
		'label'					=> __('Excerpt','visual-builder'),
		'type'					=> 'switcher',
		'default'				=> 'no',
		'separator'				=> 'before',
		'name_bold'				=> true,
		'return_value'			=> 'show',
	];	
	$elementor['excerpt_length']= 
	[ 	
		"label"					=> __('Excerpt Length','visual-builder'),
		"type"					=> "number",
		'condition'				=>['excerpt'=>'show'],
	];
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Countdown
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
 	$elementor['countdown']=
	[
		'label'					=> __('Countdown','visual-builder'),
		'type'					=> 'switcher',
		'default'				=> 'no',
		'separator'				=> 'before',
		'name_bold'				=> true,
		'return_value'			=> 'show',
	];	
		 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	  Rating
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	$elementor['rating']=
	[
		'label'					=> __('Rating','visual-builder'),
		'type'					=> 'switcher',
		'default'				=> 'show',
		'separator'				=> 'before',
		'name_bold'				=> true,
		'return_value'			=> 'show',
	];	
		 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	  Post Meta
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	$elementor['post_meta']=
	[
		'label'					=> __('Meta','visual-builder'),
		'type'					=> 'switcher',
		'default'				=> 'show',
		'separator'				=> 'before',
		'name_bold'				=> true,
		'return_value'			=> 'show',
 	];	
	
	$meta_default=
	[
		['type' =>  'category'],
	];	  
			
	$elementor['meta']=
	[
		"label"					=> __('Meta Data','visual-builder'),
		"type"					=> "list",
		"full_width"			=> true,
		"preview_title"			=> 'type',
		"options"				=> vb_product_meta_elementor(),
		'condition'				=>['post_meta'=>'show'],
		"default" 				=> $meta_default,
	];
 		
	$elementor['meta_separator']= [
		"label"					=> __('Meta Separator Between','visual-builder'),
		"type"					=> "select",
		"default"				=> "",
		'condition'				=>['post_meta'=>'show'],
		"options"				=>  vb_separator_options([],'elementor'),
	]; 
 	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	 Sale
																			
	*///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$elementor['sale_type']=
	[
		'label'					=> __('Sale','visual-builder'),
		'type'					=> 'select',
		'default'				=> '',
		'separator'				=> 'before',
		'name_bold'				=> true,
		'options'				=> array(
										''				=> __('Default','visual-builder'),
										'percentage'	=> __('Percentage','visual-builder'),
										'text'			=> __('Sale / Custom Text','visual-builder'),
										'hide'			=> __('Hide','visual-builder'),
 									),
				
	];	
 		
	$elementor['sale_text']=
	[
		"name"					=> __('Custom "Sale" Text','visual-builder'),
		"type"					=> "text",
		"condition"				=> array('sale_type'=>'text'),
		"placeholder"			=> vb_translate_default('sale'),
	];
 	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	 Featured
																			
	*///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$elementor['featured_type']=
	[
		'label'					=> __('Featured','visual-builder'),
		'type'					=> 'select',
		'default'				=> '',
		'separator'				=> 'before',
		'name_bold'				=> true,
		'options'				=> array(
										''	=> __('Default','visual-builder'),
										'text'=> __('Show / Custom Text','visual-builder'),
										'hide'=> __('Hide','visual-builder'),
									),
								
	];	
		

	$elementor['featured_text']=
	[
		"name"					=> __('Custom "Featured" Text','visual-builder'),
		"type"					=> "text",
		"condition"				 => array('featured_type'=>'text'),
		"placeholder"			=> vb_translate_default('featured'),
	];		
 		
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	 Product Buttons
																			
	*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$elementor['product_button_heading']=
	[
		"label"					=> __('Product Buttons','visual-builder'),
		"type"					=> "heading",
		'name_bold'				=> true,
		'separator'				=> 'before',
	];
  
	$elementor['addcart']=
	[
		'label'					=> __('Add to Cart Button','visual-builder'),
		'type'					=> 'switcher',
		'default'				=> 'show',
		'return_value'			=> 'show',
	];	
 	
	$elementor['addwish']=
	[
		'label'					=> __('Add to Wish Button','visual-builder'),
		'type'					=> 'switcher',
		'default'				=> 'show',
		'return_value'			=> 'show',
	];	
	$elementor['addcompare']=
	[
		'label'					=> __('Add to Compare Button','visual-builder'),
		'type'					=> 'switcher',
		'default'				=> 'show',
		'return_value'			=> 'show',
	];
		
	$elementor['button_position']=
	[
		"label"					=> __('Product Button Position','visual-builder'),
		"type"					=> "select",
		"options"				=> array(
										"" 							=> __('Default','visual-builder'),
										"image-center"				=> __('On Image (Center)','visual-builder'),
  										"title-after"				=> __('Below Title','visual-builder'),
									),
		'conditions' 			=> [
									'relation' => 'or',
										'terms' => [
												['name' => 'addcart','operator' => '==','value' => 'show'],
												['name' => 'addwish','operator' => '==','value' => 'show'],
												['name' => 'addcompare','operator' => '==','value' => 'show'],
											],
										],
 	];
		
	  
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	 Stock Stats
																			
	*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$elementor['stockstats']=
	[
		"label"					=> __('Stock Status','visual-builder'),
		"type"					=> "heading",
		'name_bold'				=> true,
		'separator'				=> 'before',
	];
 
	$elementor['instock']=
	[
		'label'					=> __('Show in Stock','visual-builder'),
		'type'					=> 'switcher',
		'default'				=> 'no',
		'return_value'			=> 'show',
 	];	
	
	$elementor['instockquantity']=
	[
		'label'					=> __('Show in Stock Quantity','visual-builder'),
		'type'					=> 'number',
		'placeholder'			=> '99',
		"condition"				=>	['instock' =>'show'],
		'description'			=> __('If you specify this number, the maximum inventory will be displayed equal to the number.','visual-builder'),
	];	
	
	$elementor['outofstock']=
	[
		'label'					=> __('Show Out of Stock','visual-builder'),
		'type'					=> 'switcher',
		'default'				=> 'show',
		'return_value'			=> 'show',
 	];	
	
	$elementor['backorder']=
	[
		'label'					=> __('Show On backorder','visual-builder'),
		'type'					=> 'switcher',
		'default'				=> 'no',
		'return_value'			=> 'show',
	];	
	
	$elementor['otherstock']=
	[
		'label'					=> __('Show Other Stock','visual-builder'),
		'type'					=> 'switcher',
 		'default'				=> 'no',
		'return_value'			=> 'show',
 	];	
		
	$elementor['stock_position']=
	[
		"label"					=> __('Stock Status Position','visual-builder'),
		"type"					=> "select",
		"options"				=> array(
										"" 							=> __('Default','visual-builder'),
  										"image"						=> __('On Image','visual-builder'),
  										"title-before"				=> __('Above Title','visual-builder'),
  										"title-after"				=> __('Below Title','visual-builder'),
  										"price-before"				=> __('Above Price','visual-builder'),
  										"price-after"				=> __('Below Price','visual-builder'),
									),
		'conditions' 			=> [
										'relation' => 'or',
										'terms' => [
											['name' => 'instock','operator' => '==','value' => 'show'],
											['name' => 'outofstock','operator' => '==','value' => 'show'],
											['name' => 'backorder','operator' => '==','value' => 'show'],
											['name' => 'otherstock','operator' => '==','value' => 'show'],
										],
									],
			
	];
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Elementor Product General End
																		
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
	$elementor['general_end']= 
	[
 		"type"					=> "section_end",
   	];	
	vb_element_builder( $this,$elementor);
