<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Product Style 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Box Style 
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option['tab_group'][ __('Box Style','visual-builder')]=[];
	$option['box_style']=
	[
		"name"					=>  __('Box Style','visual-builder'),
   		"type"					=> "total_control",
		"preview"				=> 	true,
		"prefix"				=> 	'',
 		"group"					=>  __('Box Style','visual-builder'),
  		"options"				=> "box_normal_style", 
		"default"				=>  '',
 		"remove_options"		=>  array('box_style_heading'),
		
	];	    
   	$option['box_style']["change_options"]['box']['options']=['boxed-content'=>__('Boxed Content','visual-builder')];
	
 	if(vb_element_default('product_box')!=='none' ){
		$option['box_style']["remove_options"]['box_start']=['or_fold'];
		$option['box_style']["change_options"]['box_start']=['or_unfold'=> ['none'=>'box']];
 	} 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Item Style 
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option['item_box_style']=
	[
		"name"					=>  __('Item Style','visual-builder'),
   		"type"					=> "total_control",
		"preview"				=> 	true,
		"prefix"				=> 	'',
 		"group"					=>  __('Box Style','visual-builder'),
  		"options"				=> "item_style", 
		"default"				=> 	'',
 		"remove_options"		=>  array('item_style_heading','between'),
 		
	];	      
   	$option['item_box_style']["change_options"]['item_box']['options']=[
																		'boxed-2'=>__('Boxed 2','visual-builder'),
																		'boxed-3'=>__('Boxed 3','visual-builder')
																	 	];
 
	if(vb_element_default('product_item_box')!=='none'){
		$option['item_box_style']["remove_options"]['item_box_start']=['or_fold'];
		$option['item_box_style']["change_options"]['item_box_start']=['or_unfold'=> ['none'=>'item_box']];
 	} 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Title Box Style
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option['tab_group'][__('Title Box Style','visual-builder')]=
	[
		"or_fold"			=> [
									['isset'=>'tbox_text'],
									['isset'=>'tab'],
									['isset'=>'view_all']
								],
	];
	$option['tbox_style']=
	[
		"type"					=> "total_control",
		"preview"				=> 	true,
		"group"					=>  __('Title Box Style','visual-builder'),
		"options"				=> "tbox_style", 
	];	 
	  
	if(empty($tab)){
		$option['tbox_style']['remove_options']=['tab_style'];
	}
	if(empty($view_all)){
		$option['tbox_style']['remove_options']=['view_all_style'];
	}
	if(empty($tab) && empty($view_all)){
		$option['tbox_style']['remove_options']=['tab_style','view_all_style'];
	}
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Image Style
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option['tab_group'][__('Image Style','visual-builder')]=[
		 'or_fold'=>['show'=>'image'],
	];
	$option['image_style']=
	[
   		"name"					=> __('Image Style','visual-builder'),
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "image_style", 
   		"group"					=> __('Image Style','visual-builder'),
   		"remove_options"		=> [
										'image_style_start',  
										'image_style_end',  
 										'image_align',  
   									],
		
		 
   	];	
 	if(vb_element_default('product_image_stretch')==='ratio' ){
		$option['image_style']["change_options"]['image_ratio']['or_fold']= ['empty'=>'image_stretch'];
		$option['image_style']["change_options"]['object_fit']['or_fold']= ['empty'=>'image_stretch'];
 	}
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Price Style
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
  	$option['post_title_style']=
	[
  		"name"					=>  __('Product Title Style','visual-builder'),
   		"prefix"				=> "title_", 
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"group"					=>  __('Content Style','visual-builder'),
   		"options"				=> "text_style", 
   		"remove_options"		=>[
 										'title_style_heading',
										'title_space',
										'title_align'
									], 
  	];	  
	
	$option['post_title_style']['change_options']['title_color']['type']= 'gradient_color';	
	$option['post_title_style']['change_options']['title_hover_color']['type']= 'gradient_color';	
	$option['post_title_style']['change_options']['title_style_start']['or_fold']= ['show'=>'post_title'];	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Price Style
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
	$option['price_style']=
	[
 		"name"					=>  __('Price Style','visual-builder'),
		"type"					=> "total_control",
		"preview"				=> 	true,
		"group"					=>  __('Content Style','visual-builder'),
		"options"				=> "price_style", 
		"remove_options"		=>array("price_style_heading",'price_align'), 
	];	 
	$option['price_style']['change_options']['price_style_start']['or_fold']= ['show'=>'price'];	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Excerpt Style
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////   
	if(empty($hide_excerpt)){
	$option['excerpt_style']=
	[
  		"name"					=>  __('Excerpt Style','visual-builder'),
   		"prefix"				=> "excerpt_", 
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"group"					=>  __('Content Style','visual-builder'),
   		"options"				=> "text_normal_style", 
   		"remove_options"		 => array(
										'excerpt_style_heading',
										'excerpt_align',
										'excerpt_text_stroke'
									), 
  	];	
	$option['excerpt_style']['change_options']['excerpt_style_start']['or_fold']= ['show'=>'excerpt'];	
	}
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Countdown Style
																			
	*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
	if(empty($hide_countdown)){
	$option['countdown_style']=
	[
		"name"					=>  __('Countdown Style','visual-builder'),
		"type"					=> "total_control",
		"preview"				=> 	true,
		"group"					=>  __('Content Style','visual-builder'),
		"options"				=> "countdown_style",
		"remove_options"		 => array('countdown_style_heading','countdown_align'), 
	];	 
	 	
	$option['countdown_style']['change_options']['countdown_style_start']['or_fold']= ['show'=>'countdown'];	
	}
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Rating Style
																			
	*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
	$option['rating_style']=
	[
		"name"					=>  __('Rating Style','visual-builder'),	
		"type"					=> "total_control",
		"preview"				=> 	true,
		"group"					=>  __('Content Style','visual-builder'),
		"options"				=> "rating_style", 
		"remove_options"		=>array(
									"rating_style_heading",
									'rating_text_color',
									'rating_text_typography',
									'rating_align',
									'rating_between'
									), 
	];	 
	$option['rating_style']['change_options']['rating_style_start']['or_fold']=['show'=>'rating'];	
	 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Meta Style
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
	$option['meta_style']=
	[
			"type"					=> "total_control",
			"preview"				=> 	true,
			"group"					=>  __('Content Style','visual-builder'),
			"options"				=> "meta_style", 
			"remove_options"		 =>array( 'meta_style_heading','meta_author_color','meta_author_font_weight','meta_avatar_size'), 
	];	 
	$option['meta_style']['change_options']['meta_style_start']['or_fold']= ['show'=>'post_meta'];	
	 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Sale Style
																			
	*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
	$option['sale_style']=
	[
		"name"						=>  __('Sale Style','visual-builder'),
		"type"						=> "total_control",
		"preview"					=> 	true,
		"prefix"					=> 	'sale_',
		"group"						=>  __('Content Style','visual-builder'),
		"options"					=> "button_normal_style", 
		"remove_options"			=> array(
											"sale_style_heading",
											"sale_align",
											"sale_between",
											"sale_icon_color",
											"sale_icon_hover_color",
											"sale_icon_position",
											"sale_icon_space",
											"sale_icon_size",
											"sale_shadow",
											"sale_border",
											"sale_hover_shadow",
											"sale_hover_border",
										), 
	];	 
					
	$option['sale_style']['change_options']['sale_style_start']['or_fold']= ['percentage'=>'sale_type','text'=>'sale_type'];	
 
	if(vb_element_default('product_sale_type')!=='hide'){
		$option['sale_style']['remove_options']['sale_style_start']=['or_fold'];
		$option['sale_style']['change_options']['sale_style_start']['or_unfold']= ['hide'=>'sale_type'];	
 	}

	 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Featured Style
																			
	*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
 	$option['featured_style']=
	[
		"name"						=>  __('Featured Style','visual-builder'),
		"type"						=> "total_control",
		"preview"					=> 	true,
		"prefix"						=> 	'featured_',
		"group"						=>  __('Content Style','visual-builder'),
		"options"					=> "button_normal_style", 
		"remove_options"			=> array(
											"featured_style_heading",
											"featured_align",
											"featured_between",
											"featured_icon_color",
											"featured_icon_hover_color",
											"featured_icon_position",
											"featured_icon_space",
											"featured_icon_size",
											"featured_shadow",
											"featured_border",
											"featured_hover_shadow",
											"featured_hover_border",
										), 
	];	 
	
	$option['featured_style']['change_options']['featured_style_start']['or_fold']= ['text'=>'featured_type'];	
 
	if(vb_element_default('product_featured_type')!=='hide'){
		$option['featured_style']['remove_options']['featured_style_start']=['or_fold'];
		$option['featured_style']['change_options']['featured_style_start']['or_unfold']= ['hide'=>'featured_type'];	
 	}
	 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Product Buttons Style
																			
	*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
	if(empty($hide_button)){

  	$option['product_button_style']=
	[
		"type"					=> "total_control",
		"preview"				=> 	true,
		"group"					=>  __('Content Style','visual-builder'),
		"options"				=> "product_button_style", 
		"remove_options"		=>array("product_button_heading"), 
	];	
		 
	$option['product_button_style']['change_options']['button_style']['change_options']['button_style_start']['or_fold']=[
		['show' =>'addcart'],
		['show' =>'addwish'],
		['show' =>'addcompare']
	];
		
	$option['product_button_style']['change_options']['button_style']['change_options']['addcart_style_start']['or_fold']= [
		['show' =>'addcart'],
	]; 
	}
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Stock Style
																			
	*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 	
	if(empty($hide_stock)){
 	$option['stock_style']=
	[
		"name"					=>  __('Stock Style','visual-builder'),
		"type"					=> "total_control",
		"preview"				=> 	true,
		"group"					=>  __('Content Style','visual-builder'),
		"options"				=> "stock_style", 
		"remove_options"		=> array("stock_style_heading",'stock_align'), 
	];	
	
			 
	$option['stock_style']['change_options']['stock_style_start']['or_fold']=[
 		['show' =>'outofstock'],
		['show' =>'instock'],
		['show' =>'backorder'], 
		['show' =>'otherstock'], 
 	];
	}
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Pagination Style
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	if(!empty($pagination)){
 		$option['tab_group'][__('Pagination Style','visual-builder')]=
		[
			"or_fold"	=> array(
							"load_more"		=>'pagination_type',
							"page_numbers"	=>'pagination_type'
							),
		];			
 	 
 		$option['pagination_style']=
		[
			"name"					=>  __('Pagination Style','visual-builder'),
			"type"					=> "total_control",
			"preview"				=> 	true,
			"prefix"				=> 	'pagination_',
			"group"					=>  __('Pagination Style','visual-builder'),
			"options"				=> "button_height_style", 
			"remove_options"		=> ['pagination_style_heading'], 
		 
  	 	];	
	}