<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Style Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_search_style_options' ) ) {
add_filter('vb_control_options', 'vb_search_style_options');
function vb_search_style_options($control,$return='') {
 
 /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Search Text
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
 
	$option['search_style_start']=
	[
   		"name"					=>  __('Search Style','visual-builder'),
 		"type"					=> "according_start",
  	];
	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
 	$option['search_padding'.$id]=
	[
		"name"					=> __('Padding','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em' ],
 		"range"					=>  true,
 		"max"					=>  '100',
 		"range_em"				=>  true,
 		"max_em"				=>  '10',
 		"step_em"				=>  '0.1',
		"number_set"				=>true,
		
		"preview"				=> 	true,
  		"responsive"			=> $responsive,
  		"default"					=> '',
 	]; 	 	
 	}	
	
 	 
	$option['search_style']=
	[
   		"name"					=>  __('Text Color','visual-builder'),
  		"type"					=> "total_control",
   		"prefix"				=> "search_", 
   		"options"				=> "prefix_normal_style", 
   		"remove_options"		=> array("search_icon_color","search_text_stroke","search_text_shadow"), 
   		"change_options"		=> array("search_background"=>array("type"=>"color")) ,
 		
  	]; 
  

	$option['search_typography']=
	 [
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
   		"options"				=> 'typography',
  		"remove_options"		=> array('line_height'),
   	];	
	$option['search_style_end']= 
	[
 		"type"					=> "according_end",
   	];	

 
	 /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Search Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 
	$option['search_category_style_start']=
	[
   		"name"					=>  __('Select Category Style','visual-builder'),
 		"type"					=> "according_start",
  	];
	
	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
 	$option['search_category_padding'.$id]=
	[
		"name"					=> __('Padding','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em' ],
 		"range"					=>  true,
 		"max"					=>  '100',
 		"range_em"				=>  true,
 		"max_em"				=>  '10',
 		"step_em"				=>  '0.1',
		"number_set"				=>true,
		
		"preview"				=> 	true,
  		"responsive"			=> $responsive,
  		"default"					=> '',
 	]; 	 	
 	}	
	
	$option['search_category_style']=
	[
   		"name"					=>  __('Text Color','visual-builder'),
  		"type"					=> "total_control",
   		"prefix"				=> "search_category_", 
 		"options"				=>  !empty($return)?vb_prefix_normal_style_options([],true):'prefix_normal_style',   	 
   		"remove_options"		=> array("search_category_icon_color","search_category_text_stroke","search_category_text_shadow","search_category_shadow") 
 		
  	]; 
   

	$option['search_category_typography']=
	 [
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
 		"options"				=>  !empty($return)?vb_typography_options([],true):'typography',
  		"remove_options"		=> array('line_height'),
   	];	
	$option['search_category_style_end']= 
	[
 		"type"					=> "according_end",
   	];	
	
 /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Search Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 
	$option['search_button_style_start']=
	[
   		"name"					=>  __('Search Button Style','visual-builder'),
 		"type"					=> "according_start",
  	];
	
	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
 	 
 	$option['search_button_icon_size'.$id]=
	[
		"name"					=>  __('Icon Size','visual-builder'),
		"type"					=> "size",
		"unit"					=> [''=>'px','em'=>'em' ],
		"range"					=> true,
		"max"					=> 200,
		"range_em"				=> true,
		"max_em"				=>  10,
		"step_em"				=>  0.1,
 		"preview"				=> true,
  		"responsive"			=> $responsive,
		"or_fold"				=>array('icon'=>'search_button'),
		
	];		
 	$option['search_button_padding'.$id]=
	[
		"name"					=> __('Padding','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em' ],
 		"range"					=>  true,
 		"max"					=>  '100',
 		"range_em"				=>  true,
 		"max_em"				=>  '10',
 		"step_em"				=>  '0.1',
		"number_set"				=>true,
		
		"preview"				=> 	true,
  		"responsive"			=> $responsive,
  		"default"					=> '',
 	]; 	 	
 	}
	$option['search_button_hover']=
	[
 		"type"					=> "hover",
		"preview"				=> 	true,
 
  		"options"				=>  array( 
										'normal'	=> __('Normal','visual-builder'),		
										'hover'		=> __('Hover','visual-builder'),		
  								),	
	];		
 	foreach (vb_hover_array() as $id =>$hover) {
	 	
 		$option['search_button_'.$id.'color']= 
		[
			"name"					=>  __('Text Color','visual-builder'),
			"type"					=> "color" ,
 			"preview"				=>true,
			"or_fold"				=> array($hover	=> 'search_button_hover'),
		];	
				 
		$option['search_button_'.$id.'background']= 
		[
			"name"					=>  __('Background Color','visual-builder'),
			"type"					=> "gradient_color" ,
 			"preview"				=>true,
			"or_fold"				=> array($hover	=> 'search_button_hover'),
	   
		];		
	}
  	$option['search_button_radius']= 
	[
		"name"					=> __('Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"				 =>true,
		"side_full_width"		 =>true,
		"name_bottom"		 	=>true,
		"number_set"			=>true,
		"flex"		 			=>true,
 		"options"				=>  !empty($return)?vb_radius_options([],true):'radius',						
	]; 	

	$option['search_button_typography']=
	 [
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
 		"or_fold"				=>array('text'=>'search_button'),
		"options"				=>  !empty($return)?vb_typography_options([],true):'typography',
  		"remove_options"		=> array('line_height'),
   	];	
	$option['search_button_style_end']= 
	[
 		"type"					=> "according_end",
   		"group"					=>  __('Search Style','visual-builder'),
  	];	
		
 
 
	$control['search_style']=$option;
  	 return !empty($return)?$control['search_style']:$control; 
}
}