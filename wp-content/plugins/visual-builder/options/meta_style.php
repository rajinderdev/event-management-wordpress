<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Meta Style Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
 
 if( ! function_exists( 'vb_meta_style_options' ) ) {
add_filter('vb_control_options', 'vb_meta_style_options');
function vb_meta_style_options($control ,$return='' ) {
	$option['{{ID}}meta_style_start']= 
	[
		"name"					=>  __('Meta Style','visual-builder'),
		"type"					=> "according_start",
		"or_fold"				=> '{{ID}}meta',
  		
  	];	
	$option['{{ID}}meta_style_heading']= 
	[
		"name"					=>  __('Meta Style','visual-builder'),
		"type"					=> "heading",
   		
  	];	
	
 
	 
	foreach (vb_repsonsive_array() as $id =>$responsive) {
 	$option['{{ID}}meta_space'.$id]=
	[
		"name"					=> __('Meta Space','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
 		"range"					=>  true,
 		"max"					=>  '100',
 		"range_em"				=>  true,
 		"max_em"				=> '10',
 		"step_em"				=> '0.1',
 		"range_%"				=>  true,
 		"max_%"					=>  '200',
 		"step_%"				=>  '1',
   		"responsive"			=> $responsive,
		"preview"				=> true,
   	];
	$option['{{ID}}meta_between'.$id]=
	[
			"name"					=> __('Between','visual-builder'),
			"type"					=> "number",
			"preview"				=> true,
			"unit"					=> 'px',
			"responsive"			=> $responsive,
 			"range"					=> true,
			"max"					=> '100',
 	];	
  	}	
 
	$option['{{ID}}meta_color']= [
		"name"					=> __('Text Color','visual-builder'),
   		"type"					=> "color",
  		"preview"				=> true,
 
  	]; 	
	$option['{{ID}}meta_author_color']= [
		"name"					=> __('Author Color','visual-builder'),
   		"type"					=> "color",
  		"preview"				=> true,
 
  	]; 
	$option['{{ID}}meta_icon_color']= [
		"name"					=> __('Icon Color','visual-builder'),
   		"type"					=> "color",
  		"preview"				=> true,
 
  	]; 	
 
	$option['{{ID}}meta_typography']=
	[
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
  		"options"				=>  !empty($return)?vb_typography_options([],true):'typography',
   	];	
	
	$option['{{ID}}meta_author_font_weight']=
	[
		"name"					=> __('Author Font Weight','visual-builder'),
 		"type"					=> "select",
 		"options"				=>  !empty($return)?vb_font_weight_options([],true):'font_weight',
  		"preview"				=> true,
	];	
 	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
  
  	$option['{{ID}}meta_icon_space'.$id]= array( 
			"name"					=> __('Icon Space','visual-builder'),
			"type"					=> "size",
			"preview"				=>true,
			"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
			"range"					=>  true,
			"max"					=>  '50',
			"range_em"				=>  true,
			"max_em"				=>  '3',
			"step_em"				=>  '0.1',
			"range_%"				=>  true,
			"max_%"					=>  '200',
			"step_%"				=>  '1',
			"responsive"			=> $responsive,
			"preview"				=>true,
  		 
		); 	
		
			
		$option['{{ID}}meta_icon_size'.$id]=
		[
			"name"					=>  __('Icon Size','visual-builder'),
			"type"					=> "size",
			"unit"					=> [''=>'px','em'=>'em' ],
			"range"					=> true,
			"max"					=> '200',
			"range_em"				=> true,
			"max_em"				=>  '10',
			"step_em"				=>  '0.1',
			"responsive"			=> $responsive,
			"preview"				=> true,
  		];	
		
		
		$option['{{ID}}meta_avatar_size'.$id]=
		[
			"name"					=> __('Author Image Size','visual-builder'),
			"type"					=> "size",
			"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
			"range"					=>  true,
			"max"					=>  '100',
			"range_em"				=>  true,
			"max_em"				=>  '10',
			"step_em"				=>  '0.1',
			"range_%"				=>  true,
			"max_%"					=>  '200',
			"step_%"				=>  1,
			
			"responsive"			=> $responsive,
			"preview"				=>true,
		];
	 
 	}		
	
	$option['{{ID}}meta_style_end']= 
	[
 		"type"					=> "according_end",
 		"group"					=>  __('Content Style','visual-builder'),
  	];	
	$control['meta_style']=$option;
  	 return !empty($return)?$control['meta_style']:$control; 

} 
}