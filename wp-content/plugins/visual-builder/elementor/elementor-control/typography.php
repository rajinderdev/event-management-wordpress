<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																Typography Elementor
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_typography_elementor' ) ) {
function vb_typography_elementor($prefix_id='',$prefix_css='') {
	$elementor=[];
	$elementor["{$prefix_id}_font_size"]=
	[
		'label'					=> __('Font Size', 'visual-builder'),
		'size_units' 			=> ['px', 'em', 'rem'],
		'type'					=> "slider",
   		'responsive'			=> true,
		'default' 				=> ['size' => ''],
		'css'					=> "{$prefix_css}-fn-sz",
   	];	 
	
	$elementor["{$prefix_id}_line_height"]=
	[
		'label'					=> __('Line Height', 'visual-builder'),
		'size_units' 			=> ['em', 'px'],
		'type'					=> "slider",
   		'responsive'			=> true,
		'default' 				=> ['size' => ''],
		'css'					=> "{$prefix_css}-li-ht",
   	];	 
	
	$elementor["{$prefix_id}_font_weight"]=
	[
		'label'					=>  __('Font Weight', 'visual-builder'),
 		'type'					=> "select",
 		'options' 				=>  vb_font_weight_options([],'elementor'),
		'css'					=> "{$prefix_css}-fn-wt",
   	];	 
	
	$elementor["{$prefix_id}_text_transform"]=
	[
		'label'					=>  __('Text Transform', 'visual-builder'),
 		'type'					=> "select",
 		'options' 				=>  vb_text_transform_options([],'elementor'),
		'css'					=> "{$prefix_css}-txt-tf",
   	];	 
	
	$elementor["{$prefix_id}_font_style"]=
	[
		'label'					=>  __('Font Style', 'visual-builder'),
 		'type'					=> "select",
 		'options' 				=>  vb_font_style_options([],'elementor'),
		'css'					=> "{$prefix_css}-fn-st",
   	];	  
	
	$elementor["{$prefix_id}_text_decoration"]=
	[
		"label"					=> __('Text Decoration','visual-builder'),
 		"type"					=> "select",
		"options"				=>  vb_text_decoration_options([],'elementor'),
		'css'					=> "{$prefix_css}-txt-dec",
 	];	
	return $elementor;
}
}
