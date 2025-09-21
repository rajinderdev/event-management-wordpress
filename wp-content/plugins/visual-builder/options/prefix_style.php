<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	prefix Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_prefix_style_options' ) ) {
add_filter('vb_control_options', 'vb_prefix_style_options');
function vb_prefix_style_options($control,$return='',$prefix_id='{{ID}}',$prefix_name='{{NAME}}',$prefix_group='{{GROUP}}') {
 
  	$option[ "{$prefix_id}hover"]=
	[
 		"type"					=> "hover",
		"preview"				=> true,
		"group"					=> "{$prefix_group}",
 		"options"				=> array( 
										'normal'					=> __('Normal','visual-builder'),		
										'hover'					=> __('Hover','visual-builder'),		
  									),	
	];	
 	foreach (vb_hover_array() as $id =>$hover) {
		$option["{$prefix_id}{$id}color"]= 
		[
			"name"					=> "{$prefix_name}",
			"type"					=> "color",
			"group"					=> "{$prefix_group}",
			"preview"				=> true,
			"or_fold"				=> array($hover =>  "{$prefix_id}hover") ,
		]; 
	
		$option["{$prefix_id}icon_{$id}color"]= 
		[
			"name"					=> __('Icon Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
			"group"					=> "{$prefix_group}",
			"or_fold"				=> array($hover =>  "{$prefix_id}hover") ,
		];  
 
		$option["{$prefix_id}{$id}text_stroke"]=
		[
			"name"					=> __('Text Stroke','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"number_set"			=> true,
			"side_full_width"		=> true,
			"group"					=> "{$prefix_group}",
 			"options"				=>  !empty($return)?vb_text_stroke_options([],true):'text_stroke',
  			"or_fold"				=>  array($hover	=>  "{$prefix_id}hover") ,
		]; 
		
		$option["{$prefix_id}{$id}text_shadow"]=
		[
			"name"					=> __('Text Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"number_set"			=> true,
			"group"					=> "{$prefix_group}",
			"side_full_width"		=> true,
 			"or_fold"				=> array($hover	=> "{$prefix_id}hover") ,
  			"options"				=>  !empty($return)?vb_text_shadow_options([],true):'text_shadow',
		]; 
	  
  		$option["{$prefix_id}{$id}background"]= 
		[
			"name"					=> __('Background Color','visual-builder'),
			"type"					=> "gradient_color" ,
			"preview"		 		=>true,
			"group"					=> "{$prefix_group}",
 			"or_fold"				=>	array( $hover=> "{$prefix_id}hover") ,
 		];			 
	  
		$option["{$prefix_id}{$id}border"]=
		[
			"name"					=> __('Border','visual-builder'),
			"type"					=> "popover",
			"preview"				=>  true,
			"number_set"		 	=> true,
			"group"					=> "{$prefix_group}",
			"side_full_width" 	 	=>  true,
 			"or_fold"				=>	array($hover => "{$prefix_id}hover") ,
			"options"				=>  !empty($return)?vb_border_options([],true):'border',
		]; 	
	   
		$option["{$prefix_id}{$id}shadow"]=
		[
			"name"					=> __('Box Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"number_set"			=> true,
 			"side_full_width"		=> true,
			"group"					=> "{$prefix_group}",
 			"or_fold"				=> array($hover => "{$prefix_id}hover") ,
   			"options"				=>  !empty($return)?vb_box_shadow_options([],true):'shadow',
		]; 	
	}
	
	$option["{$prefix_id}transition"]= 
	[
		"name"					=> __('Transition Duration','visual-builder'),
		"type"					=> "number" ,
		"range"					=>true,
		"preview"				=>true,
		"min"					=> '0',
		"max"					=>'3000',
		"unit"					=>'ms',
		"step"					=>'100',
		"group"					=> "{$prefix_group}",
		"or_fold"				=>	array('hover' =>  "{$prefix_id}hover") ,
						
	]; 		
 
	$option["{$prefix_id}radius"]= 
	[
		"name"					=> __('Border Radius','visual-builder'),
		"type"					=> "multi_options",
		"preview"		 		=> true,
		"side_full_width"		=> true,
		"name_bottom"			=> true,
		"flex"			 		=> true,
		"number_set"		  	=> true,
		"group"					=> "{$prefix_group}",
 		"options"				=>  !empty($return)?vb_radius_options([],true):'radius',
	]; 	
		   
	$control['prefix_style']=$option;
   	return !empty($return)?$control['prefix_style']:$control; 
}
}
 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	prefix Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_prefix_normal_style_options' ) ) {
add_filter('vb_control_options', 'vb_prefix_normal_style_options');
function vb_prefix_normal_style_options($control,$return='',$prefix_id='{{ID}}',$prefix_name='{{NAME}}',$prefix_group='{{GROUP}}') {
 
	
	$option["{$prefix_id}color"]= 
	[
		"name"					=> "{$prefix_name}",
		"type"					=> "color",
		"preview"				=> true,
		"group"					=> "{$prefix_group}",
	]; 

	$option["{$prefix_id}icon_color"]= 
	[
		"name"					=> __('Icon Color','visual-builder'),
		"type"					=> "color",
		"preview"				=> true,
		"group"					=> "{$prefix_group}",
	];  

	$option["{$prefix_id}text_stroke"]=
	[
		"name"					=> __('Text Stroke','visual-builder'),
		"type"					=> "popover",
		"preview"				=> true,
		"number_set"			=> true,
		"side_full_width"		=> true,
		"group"					=> "{$prefix_group}",
		"options"				=>  !empty($return)?vb_text_stroke_options([],true):'text_stroke',
  	]; 

	$option["{$prefix_id}text_shadow"]=
	[
		"name"					=> __('Text Shadow','visual-builder'),
		"type"					=> "popover",
		"preview"				=> true,
		"number_set"			=> true,
 		"side_full_width"		=> true,
		"group"					=> "{$prefix_group}",
		"options"				=>  !empty($return)?vb_text_shadow_options([],true):'text_shadow',
	]; 
  
  	$option["{$prefix_id}background"]= 
	[
		"name"					=> __('Background Color','visual-builder'),
		"type"					=> "gradient_color" ,
		"preview"		 		=>true,
		"group"					=> "{$prefix_group}",
 	];			 
	  
	$option["{$prefix_id}border"]=
	[
		"name"					=> __('Border','visual-builder'),
		"type"					=> "popover",
		"preview"				=>  true,
		"number_set"		 	=> true,
 		"side_full_width" 	 	=>  true,
		"group"					=> "{$prefix_group}",
		"options"				=>  !empty($return)?vb_border_options([],true):'border',				
	]; 	
	   
	$option["{$prefix_id}shadow"]= 
	[
		"name"					=> __('Box Shadow','visual-builder'),
		"type"					=> "popover",
		"preview"				=> true,
		"number_set"			=> true,
 		"side_full_width"		=> true,
		"group"					=> "{$prefix_group}",
		"options"				=>  !empty($return)?vb_box_shadow_options([],true):'shadow',					
	]; 	

	$option["{$prefix_id}radius"]= 
	[
		"name"					=> __('Border Radius','visual-builder'),
		"type"					=> "multi_options",
		"preview"		 		=> true,
		"side_full_width"		=> true,
		"name_bottom"			=> true,
		"flex"			 		=> true,
		"number_set"		 	=> true,
		"group"					=> "{$prefix_group}",
		"options"				=>  !empty($return)?vb_radius_options([],true):'radius',					
	]; 	 
		 
	$control['prefix_normal_style']=$option;
  	return !empty($return)?$control['prefix_normal_style']:$control; 
}
}