<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Module
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_module_options' ) ) {
add_filter('vb_control_options', 'vb_module_options');
function vb_module_options($control,$return='',$prefix_id='{{ID}}',$prefix_name='{{NAME}}',$prefix_group="{{GROUP}}") {
 
	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
		
	$value_tablet=($responsive=='tablet' || $responsive=='mobile')?"{$prefix_id}layout_tablet":'';
	$value_mobile=($responsive=='mobile')?"{$prefix_id}layout_mobile":'';
			 
	$option["{$prefix_id}layout{$id}"]= 
	[
		"name"					=> __('Layout Position','visual-builder'),
		"type"					=> "choose",
		"preview"		 		=> true,
   		"group"					=> "{$prefix_group}",
		"responsive"			=> $responsive,
 		"options"				=>  array(
										 ''				=>  'none',
										'start'			=> 'position-start',		
										'top'			=> 'position-top',
										'end'			=> 'position-end',
									),
	];
	if(empty($id)){
		$option["{$prefix_id}layout"]['default'] ='top';
		unset($option["{$prefix_id}layout"]['options']['']);	 
	
	} 
 	
	$option["{$prefix_id}layout_align{$id}"]=
	[
		"name"					=> "{$prefix_name}",
		"type"					=> "choose",
		"preview"				=> true,
		"responsive"			=> $responsive,
   		"group"					=> "{$prefix_group}",
		"value"					=> array(
											"{$prefix_id}layout",
											$value_tablet,
											$value_mobile,
									),
		"options"				=>   array(
										''				=> 'none',		
										'start'				=> 'align-item-start',		
										'center'			=> 'align-item-center',
										'end'				=> 'align-item-end',
									),
 									
	];		
 	
 
			
	$option["{$prefix_id}align{$id}"]=
	[
		"name"					=> __('Details Alignment','visual-builder'),
		"type"					=> "choose",
		"preview"				=> true,
 		"responsive"			=> $responsive,
   		"group"					=> "{$prefix_group}",
		"options"				=>   !empty($return)?vb_text_align_options([],$return):'text_align',
	];
  
 	$option["{$prefix_id}grid{$id}"]=
	[
		"name"					=> __('Column','visual-builder'),
		"type"					=> "select",
		"responsive"			=> $responsive,
   		"group"					=> "{$prefix_group}",
  		"options"				=> array(
										'' 				 => __('Default','visual-builder'),
										'1' 				 => '1',
										'2' 				 => '2',
										'3' 				 => '3',
										'4' 				 => '4',
										'5' 				 => '5',
										'6' 				 => '6',
										'7' 				 => '7',
										'8' 				 => '8',
										'9' 				 => '9',
										'10' 				 => '10',
										'11' 				 => '11',
										'12' 				 => '12',
									),	
	];	
	 
	$option["{$prefix_id}grid"]['default']='3';
 
	
	$option["{$prefix_id}between{$id}"]=
	[
			"name"					=> __('Between','visual-builder'),
			"type"					=> "number",
			"preview"				=> true,
			"unit"					=> 'px',
   			"group"					=> "{$prefix_group}",
 			"responsive"			=> $responsive,
 			"range"					=> true,
			"max"					=> '100',
 	];	
		 
	}
	
 	 
	$control['module']=$option;
  	 return !empty($return)?$control['module']:$control; 

		
}
}