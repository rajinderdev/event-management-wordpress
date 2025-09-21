<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Single Product Category Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_single_product_cat_options' ) ) {
//add_filter('vb_element_options_vb_single_product', 'vb_single_product_cat_options');
function vb_single_product_cat_options($global) {
 	 
	$global['single_product_cat'] = 
	[
		'name'					=> 	__('Product Categories','visual-builder'),
 		'img'					=>  VISUALBUILDER_DIR.'framework/assets/image/element/product/single_product_cat.png',
 		'type'					=>  'element',
		'group'					=>__( 'Single Product', 'visual-builder' ), 
   	]; 
	
 	$option=[]; 
 
	$option['product_cat_label_type']=
	[
		"name"					=> __('Label','visual-builder'),
   		"type"					=> "radio",
  		"default"				=>  vb_element_default('product_cat_label_type'),
		
     	"options"				=> array(
 										"hide" 			=> __('Hide','visual-builder'),
 										"text" 				=> __('Show','visual-builder'),
  									),
  	];
 
 	$option['product_cat_label_text']=
	[
		"name"					=> __('Singular Label Text','visual-builder'),
   		"or_fold"				=>  array("text"  => "product_cat_label_type"),
    	"type"					=> "text",
   		"input_width"			=> "100%",
  		"placeholder"				=>  vb_translate_default('category'),
   	];
	
 	$option['product_cat_plural_label_text']=
	[
		"name"					=> __('Plural Label Text','visual-builder'),
   		"or_fold"				=>  array("text"  => "product_cat_label_type"),
    	"type"					=> "text",
   		"input_width"			=> "100%",
  		"placeholder"				=>  vb_translate_default('categories'),
   	];
	
  	$option['icon_type']=
	[
		"name"					=> __('Icon Type','visual-builder'),
  		"default"				=>  vb_element_default('product_cat_icon_type'),
  		"type"					=> "radio",
      	"options"				=> array(
 										"none" 			=> __('None','visual-builder'),
 										"icon"			=> __('Icon','visual-builder'),
  									),
   	];
  
 
 	$option['icon']=
	[
		"name"					=> __('Icon','visual-builder'),
   		"type"					=> "icon",
		"or_fold"				=>  array("icon"  => "icon_type"),
	];
	

  	$option['taxonomy_separator']= [
		"name"					=> __('Separator Between','visual-builder'),
   		"type"					=> "radio",
    	"options"				=> 'separator',
  
  	]; 
	/*************************************************************************************************************************************************************************
  																	Layout
	 **************************************************************************************************************************************************************************/
 	$option['taxonomy_display']=
	[
		"name"					=> __('View','visual-builder'),
		"type"					=> "radio",
		"group"					=>  __('Layout','visual-builder'),
		"default"				=>  'stacked',
		"options"				=>   array(
 											'stacked'	=>__('Stacked','visual-builder'),
											'table'		=>__('Table','visual-builder'),
										),
	];
    
	foreach (vb_repsonsive_array() as $id =>$responsive) {
		$option['taxonomy_align'.$id]=
		[
			"name"					=> __('Alignment','visual-builder'),
			"type"					=> "choose",
			"preview"				=> true,
			"responsive"			=> $responsive,
			"group"					=>  __('Layout','visual-builder'),
			"options"				=>   'align',
			"or_unfold"				=>   array('table'=>'taxonomy_display'),
		];
	   
	   
		$option['taxonomy_between'.$id]=
		[
				"name"					=> __('Between','visual-builder'),
				"type"					=> "number",
				"preview"				=> true,
				"unit"					=> 'px',
				"responsive"			=> $responsive,
				"group"					=>  __('Layout','visual-builder'),
				"range"					=> true,
				"max"					=> '100',
		];	
			 
	 }
 
	/*************************************************************************************************************************************************************************
																	Label
	**************************************************************************************************************************************************************************/ 
	
	
	$option['tab_group'][__('Label Style','visual-builder')]=
	[
		"or_fold"			=> array(
										"text"=>'product_cat_label_type',
										"icon"=>'icon_type',
 									),
	];			
	 

	$option['label_style_heading']= 
	[
		"name"					=> __('Label Style','visual-builder'),
		"type"					=> "heading",
		"group"					=> __('Label Style','visual-builder'),
	]; 	
	foreach (vb_repsonsive_array() as $id =>$responsive) {	
	$option['label_width'.$id]= 
	[
		"name"					=> __('Label Width','visual-builder'),
		"type"					=> "size",
		"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
		"range"					=>  true,
		"max"					=>  '500',
		"range_em"				=>  true,
		"max_em"				=>  '10',
		"step_em"				=>  '0.1',
		"range_%"				=>  true,
		"max_%"					=>  '100',
		"step_%"				=>  '1',
		"or_fold"				=>   array('table'=>'taxonomy_display'),
 		"group"					=> __('Label Style','visual-builder'),
		"responsive"			=> $responsive,
		"preview"				=>true,
	]; 
	}
	

	$or_fold_icon= array('or_fold'=>array('icon'=>'icon_type'));
	$or_fold_label= array('or_fold'=>array('show'=>'product_cat_label_type'));
	$option['label_style']=
	[
			"name"					=> __('Label Style','visual-builder'),
			"type"					=> "total_control",
			"group"					=> __('Label Style','visual-builder'),
			"prefix"				=> 'label_',
			"options"				=> 'button_normal_style',
			"remove_options"		=> array(
											'label_style_start',
											'label_style_end',
											'label_space',
											'label_align',
											'label_between',
											'label_height',
											'label_icon_position', 
										),
			"change_options"		=> array(
											'label_color'				=>$or_fold_label,
											'label_icon_color'			=>$or_fold_icon,
											'label_icon_space'			=>$or_fold_icon,
											'label_icon_space_tablet'	=>$or_fold_icon,
											'label_icon_space_mobile'	=>$or_fold_icon,
 											'label_icon_size'			=>$or_fold_icon,
											'label_icon_size_tablet'	=>$or_fold_icon,
											'label_icon_size_mobile'	=>$or_fold_icon,
										),
 										
 	];
   
	/*************************************************************************************************************************************************************************
  																	Category Style
	**************************************************************************************************************************************************************************/
	
	$option['taxonomy_style']=
	[
			"name"					=> __('Category Style','visual-builder'),
			"type"					=> "total_control",
			"group"					=> __('Category Style','visual-builder'),
			"prefix"				=> 'taxonomy_',
			"options"				=> 'button_style',
			"remove_options"		=> array(
											'taxonomy_style_start',
											'taxonomy_style_end',
											'taxonomy_space',
											'taxonomy_align',
											'taxonomy_between',
 											'taxonomy_icon_color', 
 											'taxonomy_icon_hover_color', 
 											'taxonomy_icon_position', 
 											'taxonomy_icon_size', 
 											'taxonomy_icon_space', 
										),
  	]; 
	   
 
	$option['element']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "element", 
  	];	
	 
	 
	$global['single_product_cat']['options']=$option;
     return $global;
} 
}
  /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Single Product Category Preview
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_single_product_cat_preview' ) ) {
add_filter('vb_element_preview_single_product_cat', 'vb_single_product_cat_preview');
 function vb_single_product_cat_preview( $args=array() ) {
	extract(vb_extract($args)); 
	
	$data=is_array($data)?$data:array();
    
  	vb_taxonomy('preview',$data,'product_cat','category','categories'); 
 
 
 
}
}
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Single Product Category Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_single_product_cat_config' ) ) {
add_filter('vb_element_single_product_cat', 'vb_single_product_cat_config');
 function vb_single_product_cat_config( $args=array() ) {
	extract(vb_extract($args)); 
 	$data=is_array($data)?$data:array();
 	
	wp_reset_postdata();	
   	vb_taxonomy('product_cat',$data,'product_cat','category','categories'); 
 	
	wp_reset_postdata();	
}
}
  