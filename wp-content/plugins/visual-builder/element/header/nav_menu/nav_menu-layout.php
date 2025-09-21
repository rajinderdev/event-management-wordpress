<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Menu - Layout
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
	
	$option['nav_layout']= 
	[
		"name"					=> __('Layout Position','visual-builder'),
   		"type"					=> "choose",
  		"default"				=>  vb_header_default($id.'_nav_layout'),
   		"group"					=>  __('Layout','visual-builder'),
  		"preview"				=> true,
 		"options"				=>  array(
 										'start'			=> 'position-start',		
										'top'			=> 'position-top',
										'end'			=> 'position-end',
  									),
	];
 
	if(!empty($nav_width)){
	$option['nav_layout_width']= 
	[
		"name"					=> __('Width Layout','visual-builder'),
   		"type"					=> "radio",
   		"default"				=>  vb_header_default($id.'_nav_layout_width'),
   		"group"					=>  __('Layout','visual-builder'),
   		"or_fold"					=>  array('desktop'=>'responsive'),
		"preview"				=> true,
		"options"				=> array(
									"auto" =>__('Auto','visual-builder'),
									"custom" =>__('Custom Width','visual-builder'),
									),
 	];   
	$option['nav_width']= 
	[
		"name"					=> __('Width','visual-builder'),
   		"type"					=> "number",
		"unit"					=> '%',
		"range"					=> true,
		"max"					=> '100',
		"or_fold"				=> array('custom'=>'nav_layout_width'),
		"group"					=>  __('Layout','visual-builder'),
		"preview"				=> true,
 	]; 
	
	}
  	$option['nav_height_element']= 
	[
		"name"					=> __('Element Height','visual-builder'),
		"type"					=> "number",
		"unit"					=> 'px',
		"range"					=> true,
		"max"					=> '500',
   		"group"					=>  __('Layout','visual-builder'),
		"preview"				=> true,
 	];  
	
  	$option['nav_sticky_height_element']= 
	[
		"name"					=> __('Sticky Element Height','visual-builder'),
		"type"					=> "number",
		"unit"					=> 'px',
		"range"					=> true,
		"max"					=> '500',
   		"group"					=>  __('Layout','visual-builder'),
		"preview"				=> true,
 	];  
	
	$option['nav_margin']=
		[
			"name"					=> __('Margin','visual-builder'),
			"type"					=> "multi_options" ,
			"side_full_width"		=> true,
			"name_bottom"		 	=> true,
			"flex"		 		=> true,
			"preview"				=> true,
 			"options"				=> 'padding' ,
			"number_set"			=>true,
  			"group"					=>  __('Layout','visual-builder'),
 					  
	]; 	  
 
	if(!empty($nav_between)){
    $option['nav_between']=
	[
		"name"					=> __('Space Between','visual-builder'),
 		"type"					=> "number",
		"unit"					=> 'px',
		"range"					=> true,
		"max"					=> 100,
		"range_em"				=> true,
		"max_em"				=>  10,
		"step_em"				=>  0.1,
 		"preview"				=> true,
		"group"					=> __('Layout','visual-builder'),
	]; 
	}