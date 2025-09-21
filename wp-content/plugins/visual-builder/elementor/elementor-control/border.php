<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Border Elementor 
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_border_elementor' ) ) {
function vb_border_elementor($prefix_id='',$prefix_css='') {
	
 
	$elementor["{$prefix_id}_width"]=
	[
		'label'       => __('Width','visual-builder'),
		'type'        => 'multi_options',
		'size_units'  => ['px', 'em'],
		'default'     => [
							'top' => '',
							'right' => '',
							'bottom' => '',
							'left' => '',
						],
		'css'     		=> "{$prefix_css}-br-wt"
 
	];
	$elementor["{$prefix_id}_style"]=
	[
		'label'			=> __('Style','visual-builder'),
		'type'			=> 'select',
 		'default'		=> '',
		'options'		=> [
								''         => __('Solid','visual-builder'),
								'dotted'   => __('Dotted','visual-builder'),
								'dashed'   => __('Dashed','visual-builder'),
								'double'   => __('Double','visual-builder'),
								'groove'   => __('Groove','visual-builder'),
							],
		'css'			=> "{$prefix_css}-br-st"
 
	];	


	$elementor["{$prefix_id}_color"]=
	[
		'label'			=> __('Color','visual-builder'),
		'type'			=> 'color',
 		'default'		=> '',
 		'css'			=> "{$prefix_css}-br-cr"
 
	];	  
 	return $elementor;
}
}

/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Between Border Elementor 
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/   
if( ! function_exists( 'vb_between_border_elementor' ) ) {
function vb_between_border_elementor($prefix_id='',$prefix_css='') {
	

 
	$elementor["{$prefix_id}_width"]=
	[
		'label'       => __('Width','visual-builder'),
		'type'        => 'slider',
		'size_units'  => ['px'],
		'default'     => ['size' => '']
  
	];
	$elementor["{$prefix_id}_style"]=
	[
		'label'			=> __('Style','visual-builder'),
		'type'			=> 'select',
 		'default'		=> '',
		'options'		=> [
								''         => __('Solid','visual-builder'),
								'dotted'   => __('Dotted','visual-builder'),
								'dashed'   => __('Dashed','visual-builder'),
								'double'   => __('Double','visual-builder'),
								'groove'   => __('Groove','visual-builder'),
							],
		'css'			=> '{$prefix_css}-br-wt'
	];	


	$elementor["{$prefix_id}_color"]=
	[
		'label'			=> __('Color','visual-builder'),
		'type'			=> 'color',
 		'default'		=> '',
 		'css'			=> "{$prefix_css}-br-cr"
	];	  
  	return $elementor;
}
}


/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Border Mini Elementor 
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_border_mini_elementor' ) ) {
function vb_border_mini_elementor($prefix_id='',$prefix_css='') {
	
	
	$elementor["{$prefix_id}_width"]=
	[
		'label'       => __('Width','visual-builder'),
		'type'        => 'slider',
		'size_units'  => ['px', 'em'],
		'default'     => [
							'size' => '', 
						],
		'css'     		=> "{$prefix_css}-br-wt"
 
	];
	$elementor["{$prefix_id}_style"]=
	[
		'label'			=> __('Style','visual-builder'),
		'type'			=> 'select',
 		'default'		=> '',
		'options'		=> [
								''         => __('Solid','visual-builder'),
								'dotted'   => __('Dotted','visual-builder'),
								'dashed'   => __('Dashed','visual-builder'),
								'double'   => __('Double','visual-builder'),
								'groove'   => __('Groove','visual-builder'),
							],
		'css'			=> "{$prefix_css}-br-st"
 
	];	


	$elementor["{$prefix_id}_color"]=
	[
		'label'			=> __('Color','visual-builder'),
		'type'			=> 'color',
 		'default'		=> '',
 		'css'			=> "{$prefix_css}-br-cr"
 
	];	
 	return $elementor;
}
}