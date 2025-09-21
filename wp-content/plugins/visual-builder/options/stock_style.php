<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	stock Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_stock_style_options' ) ) {
add_filter('vb_control_options', 'vb_stock_style_options');
function vb_stock_style_options($control,$return='',$prefix_id='{{ID}}',$prefix_name='{{NAME}}',$prefix_group='{{GROUP}}') {
	 
	
	$option["{$prefix_id}stock_style_start"]= 
	[
		"name"					=>  "{$prefix_name}",
		"type"					=> "according_start",
		"group"					=> "{$prefix_group}",

  	];	
	
	$option["{$prefix_id}stock_style_heading"]=
	[
		"name"					=> '{$prefix_name}',
 		"type"					=> "heading",
		"group"					=> "{$prefix_group}",

	];	 
	 	
	
	/*************************************************************************************************************************************************************************
  																	Main Color
	 **************************************************************************************************************************************************************************/ 
 
	foreach (vb_repsonsive_array() as $id =>$responsive) {
		$option["{$prefix_id}stock_space{$id}"]=
		[
			"name"					=> __('Space','visual-builder'),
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
			"group"					=> "{$prefix_group}",
		];	
   	 	$option["{$prefix_id}stock_align{$id}"]=
		[
			"name"					=> __('Alignment','visual-builder'),
			"type"					=> "choose",
			"preview"				=> true,
			"responsive"			=> $responsive,
  			"options"				=>  !empty($return)?vb_align_options([],true):'align',	  
			"group"					=> "{$prefix_group}",

		];
	 
		$option["{$prefix_id}stock_padding{$id}"]=
		[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "multi_options" ,
			"name_bottom"			=> true,
			"side_full_width"		=> true,
			"flex"		 			=> true,
			"number_set"		 			=> true,
			"responsive"			=>	$responsive,
 			"options"				=>  !empty($return)?vb_padding_options([],true):'padding',	
			"group"					=> "{$prefix_group}",
		];  	
		
		
 	}
	$option["{$prefix_id}stock_color"]= 
	[
		"name"					=> __('Stock Color','visual-builder'),
		"type"					=> "color",
		"preview"				=> true,
		"group"					=> "{$prefix_group}",
 	]; 
	$option["{$prefix_id}instock_color"]= 
	[
		"name"					=> __('In Stock Color','visual-builder'),
		"type"					=> "color",
		"preview"				=> true,
		"group"					=> "{$prefix_group}",
 	]; 
	$option["{$prefix_id}outofstock_color"]=
	[
		"name"					=> __('Out Of Stock Color','visual-builder'),
   		"type"					=> "color",
  		"preview"				=> true,
		"group"					=> "{$prefix_group}",
  
  	];	
	$option["{$prefix_id}backorder_color"]=
	[
		"name"					=> __('BackOrder Color','visual-builder'),
   		"type"					=> "color",
  		"preview"				=> true,
		"group"					=> "{$prefix_group}",
  	];	
	$option["{$prefix_id}stock_background"]= 
	[
		"name"					=> __('Background Color','visual-builder'),
		"type"					=> "color",
		"preview"				=> true,
		"group"					=> "{$prefix_group}",
	]; 	
 
	$option["{$prefix_id}stock_radius"]=
	[
		"name"					=> __('Border Radius','visual-builder'),
		"type"					=> "multi_options",
		"preview"		 		=> true,
		"number_set"				=>true,
		"side_full_width"		=> true,
		"name_bottom"			=> true,
		"flex"			 		=> true,
 		"options"				=>  !empty($return)?vb_radius_options([],true):'radius',	
		"group"					=> "{$prefix_group}",
	]; 	
	 
	$option["{$prefix_id}stock_typography"]=
	[
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
 		"options"				=>  !empty($return)?vb_typo_options([],true):'typography',
		"group"					=> "{$prefix_group}",
 
  	];	 
	 
  
	 
	 
 
	$option["{$prefix_id}stock_style_end"]= 
	[
		"name"					=>  __('Stock Style','visual-builder'),
		"type"					=> "according_end",
		"group"					=> "{$prefix_group}",
  		
  	];	
	
	
	$control['stock_style']=$option;
  	 return !empty($return)?$control['stock_style']:$control; 

}
}
 