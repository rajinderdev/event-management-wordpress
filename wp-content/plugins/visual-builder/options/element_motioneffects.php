<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Motione Effects Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_motioneffects_options' ) ) {
add_filter('vb_control_options', 'vb_motioneffects_options');
function vb_motioneffects_options($control,$return='') {
   		
 	 
	$option['motioneffects_start']= 
	[
		"name"					=>  __('Motion Effects','visual-builder'),
		"type"					=> "according_start",
  		"group"					=>  __('Advanced','visual-builder'),
 	];	
	
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
 		$option['element_animation'.$id]= 
		[
			"name"					=>  __('Entrance Animation','visual-builder'),
			"type"					=> "select",
			"group"					=>  __('Advanced','visual-builder'),
			"responsive"			=>  $responsive,
			"options"				=>  'animation',

			"options"				=>  !empty($return)?vb_animation_options([],true):'animation',
		];  
		$option['element_animation_duration'.$id]= 
		[
			"name"					=>  __('Animation Duration','visual-builder'),
			"type"					=> "number",
			"default"				=> "",
			"group"					=>  __('Advanced','visual-builder'),
			"range"					=> true,
			"unit"					=> 'ms',
			"max"					=> '3000',
			"step"					=> '100',
			"responsive"			=> $responsive,
			"preview"				=> true, 
		];  
		
		$option['element_animation_delay'.$id]= 
		[
			"name"					=>  __('Animation Delay','visual-builder'),
			"type"					=> "number",
			"group"					=>  __('Advanced','visual-builder'),
			"range"					=> true,
			"unit"					=> 'ms',
			"max"					=> '3000',
			"step"					=> '100',
			"responsive"			=> $responsive,
			"preview"				=> true,
  
		];  
	} 
	$option['motioneffects_end']= 
	[
 		"type"					=> "according_end",
		"group"					=>  __('Advanced','visual-builder'),
 	];	
	
	$control['element_motioneffects']=$option;
  	 return !empty($return)?$control['element_motioneffects']:$control; 
} 
}
 