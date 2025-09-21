<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Element Space Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_element_space_options' ) ) {
add_filter('vb_control_options', 'vb_element_space_options');
function vb_element_space_options($control,$return='') {
 	global $element_id;
	$option['element_space_start']= 
	[
		"name"					=> __('Space','visual-builder'),
		"type"					=> "according_start",
		"preview"				=> true,
		
  	];	 
						 
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
		
 		$option['element_margin'.$id]= 
		[
			"name"					=> __('Margin','visual-builder'),
			"type"					=> "multi_options" ,
			"side_full_width"		=> true,
			"name_bottom"		 	=> true,
	 		"flex"		 		=> true,
 			"preview"				=> true,
 			"number_set"		 	=> true,
			"responsive"			=> $responsive,
 			"options"				=>  !empty($return)?vb_padding_options([],true):'padding',
		];		
		
		
		$option['element_padding'.$id]= 
		[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "multi_options" ,
			"name_bottom"			=> true,
			"side_full_width"		=> true,
			"flex"		 			=> true,
 			"number_set"		 	=> true,
			"responsive"			=> $responsive,
 			"options"				=>  !empty($return)?vb_padding_options([],true):'padding',

		];		
		 
	}
  
			 
	$option['element_space_end']= 
	[
 		"type"					=> "according_end",
  	];	
	
	$control['element_space']=$option;
	 return !empty($return)?$control['element_space']:$control; 
} 
}