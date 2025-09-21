<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Blog Style 
																		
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
																		
	if(vb_element_default('blog_box')!=='none' ){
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
																		

	if(vb_element_default('blog_item_box')!=='none' ){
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
		$option['tbox_style']['remove_options']=array('tab_style');
	}
	if(empty($view_all)){
		$option['tbox_style']['remove_options']=array('view_all_style');
	}
	if(empty($tab) && empty($view_all)){
		$option['tbox_style']['remove_options']=array('tab_style','view_all_style');
	}
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Image Style
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 	$option['image_style']=
	[
   		"name"					=> __('Image Style','visual-builder'),
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "image_style", 
   		"group"					=> __('Image Style','visual-builder'),
   		"remove_options"		=> array(
										'image_style_heading',  
										'image_align',  
   									),
	];	
	if(vb_element_default('blog_image_stretch')==='ratio' ){
 		   	$option['image_style']["change_options"]['image_ratio']['or_fold']= ['empty'=>'image_stretch'];
 		   	$option['image_style']["change_options"]['object_fit']['or_fold']= ['empty'=>'image_stretch'];
 	}
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Post Title Style
																			
	*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
  	$option['title_style']=
	[
  		"name"					=>  __('Post Title Style','visual-builder'),
   		"prefix"				=> "title_", 
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"group"					=>  __('Content Style','visual-builder'),
   		"options"				=> "text_style", 
   		"remove_options"		 => array(
 										'title_style_heading',
										'title_space',
										'title_align'
									), 
  	];	  
	
	$option['title_style']['change_options']['title_color']['type']= 'gradient_color';	
	$option['title_style']['change_options']['title_hover_color']['type']= 'gradient_color';	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Excerpt Style
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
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
 	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Meta Style
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
	$option['meta_style']=
	[
		"name"					=> __('Meta Style','visual-builder'),
		"type"					=> "total_control",
		"preview"				=> 	true,
		"group"					=>  __('Content Style','visual-builder'),
		"options"				=> "meta_style", 
		"remove_options"		=> array("meta_style_heading"), 
	];	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Read More Style
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
	 
 	$option['read_more_style']=
	[
		"name"					=>  __('Read More Style','visual-builder'),
		"type"					=> "total_control",
		"preview"				=> 	true,
		"prefix"				=> 	'read_more_',
		"group"					=>  __('Content Style','visual-builder'),
		"options"				=> "button_style", 
		"remove_options"		=> array(
										"read_more_style_heading",
										"read_more_align",
										"read_more_between",
										"read_more_icon_color",
										"read_more_icon_hover_color",
										"read_more_icon_position",
										"read_more_icon_space",
										"read_more_icon_size"
									), 
	];	 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Badge Style
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
	 
	$option['badge_style']=
	[
			"name"					=>  __('Badge Style','visual-builder'),
			"type"					=> "total_control",
			"preview"				=> 	true,
			"prefix"				=> 	'badge_',
			"group"					=>  __('Content Style','visual-builder'),
			"options"				=> "button_style", 
			"remove_options"		=> array(
											"badge_style_heading",
											"badge_align",
											"badge_between",
											"badge_icon_color",
											"badge_icon_hover_color",
											"badge_icon_position",
											"badge_icon_space",
											"badge_icon_size",
											"badge_shadow",
											"badge_border",
											"badge_hover_shadow",
											"badge_hover_border",
										), 
   	];	 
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
			"remove_options"		=> ['pagination_style_heading','pagination_icon_position'], 
		 
  	 	];	
	}