<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Button Style Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_menu_heading_style_options' ) ) {
add_filter('vb_control_options', 'vb_menu_heading_style_options');
function vb_menu_heading_style_options($control,$return='') {
   
 	$option['{{ID}}heading_style_start']= 
	[
		"name"					=>  '{{NAME}}',
		"type"					=> "according_start",
		"or_fold"				=> array(
 										'side'=>'{{ID}}type',
 										'mobile'=>'responsive',
 									),
 		
  	];	  
	 

 		$option['{{ID}}heading_background']= 
		[
			"name"					=> __('Background Color','visual-builder'),
			"type"					=> "gradient_color" ,
			"preview"				=>true,
 	  
		];	
 	  
	  	$option['{{ID}}heading_color']=
		[
			"name"					=> __('Text Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
	  	]; 
		
		$option['{{ID}}heading_icon_color']=
		[
			"name"					=> __('Icon Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
 			 
	  	]; 	
		
		$option['{{ID}}heading_close_color']=
		[
			"name"					=> __('Close Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
	  	]; 				
		$option['{{ID}}heading_border']= 
		[
			"name"					=> __('Border','visual-builder'),
			"type"					=> "popover",
			"preview"				=>true,
			"side_full_width" 	 		=>true,		

			"options"				=>  !empty($return)?vb_border_options([],true):'border',				
		]; 	
	  
	
	 
 
	
	$option['{{ID}}heading_typography']=
	 [
		"name"				=> __('Typography','visual-builder'),
   		"type"				=> "popover",
  		"preview"			=> true,
  		"side_full_width"		=> true,
		"options"				=>  !empty($return)?vb_typography_options([],true):'typography',
  
  	];	
	foreach (vb_repsonsive_array() as $id =>$responsive) {

	$option['{{ID}}heading_icon_size'.$id]=
	[
		"name"					=> __('Icon Size','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
 		"range"					=>  true,
 		"max"					=>  '100',
 		"range_em"				=>  true,
 		"max_em"				=>  '10',
 		"step_em"				=>  '0.1',
 		"range_%"				=>  true,
 		"max_%"					=>  '200',
 		"step_%"				=>  '1',
		"responsive"			=> $responsive,
 		"preview"				=> true,
   	];	
 
	$option['{{ID}}heading_close_size'.$id]=
	[
		"name"					=> __('Close Size','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
 		"range"					=>  true,
 		"max"					=>  '100',
 		"range_em"				=>  true,
 		"max_em"				=>  '10',
 		"step_em"				=>  '0.1',
		"responsive"			=> $responsive,
 		"range_%"				=>  true,
 		"max_%"					=>  '200',
 		"step_%"				=>  '1',
 		"preview"				=> true,
   	];	
	}
	
$option['{{ID}}heading_style_end']= 
	[
 		"type"					=> "according_end",
  	];	
 	
	
	$control['menu_heading_style']=$option;
  	 return !empty($return)?$control['menu_heading_style']:$control; 
}
}