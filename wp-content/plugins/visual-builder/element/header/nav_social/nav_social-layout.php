<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Nav Social - Layout
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$option['nav_layout']= 
	[
		"name"					=> __('Layout Position','visual-builder'),
   		"type"					=> "choose",
   		"default"				=> '',
  		"group"					=>  __('Layout','visual-builder'),
   		"or_fold"					=> array('sub' => 'position'),
  		"preview"				=> true,
    	"default"				=> vb_header_default('social_nav_layout'),
 		"options"				=>  array(
 										'start'			=> 'position-start',		
										'top'			=> 'position-top',
										'end'			=> 'position-end',
  									),
	];
  
  	$option['nav_height_element']= 
	[
		"name"					=> __('Element Height','visual-builder'),
		"type"					=> "number",
		"unit"					=> 'px',
		"range"					=> true,
		"max"					=> '500',
   		"or_fold"				=> array('sub' => 'position'),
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
   		"or_fold"				=> array('sub' => 'position'),
   		"group"					=>  __('Layout','visual-builder'),
		"preview"				=> true,
 	]; 
 
	
	$option['nav_margin']=
		[
			"name"					=> __('Margin','visual-builder'),
			"type"					=> "multi_options" ,
			"side_full_width"		=> true,
			"name_bottom"		 	=> true,
			"flex"		 			=> true,
			"preview"				=> true,
			"number_set"				=> true,

 			"options"				=> 'padding' ,
  			"group"					=>  __('Layout','visual-builder'),
 					  
	]; 	  