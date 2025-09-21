<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Button Style Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_menu_box_style_options' ) ) {
add_filter('vb_control_options', 'vb_menu_box_style_options');
function vb_menu_box_style_options($control,$return='') {
	
	
	$option['{{ID}}box_style_start']= 
	[
		"name"					=>  '{{NAME}}',
		"type"					=> "according_start",
 		
  	];
	
	 
	foreach (vb_repsonsive_array() as $id =>$responsive) {

	$option['{{ID}}box_width'.$id]= 
	[
		"name"					=> __('Width','visual-builder'),
   		"type"					=> "number",
		"unit"					=> 'px',
		"range"					=> true,
		"max"					=> '1500',
		"preview"				=> true,
			"responsive"			=> $responsive,
 	]; 
		 
	$option['{{ID}}box_padding'.$id]=
		[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "multi_options" ,
			"preview"				 =>true,
			"side_full_width"		 =>true,
			"name_bottom"		 	=>true,
			"flex"		 		=>true,
			"number_set"				=>true,
			"responsive"			=> $responsive,
 			"options"				=> 'padding' ,
 					  
	]; 	 
	}
	
	$option['{{ID}}box_background']= 
	[
		"name"					=>  __('Background Color','visual-builder'),
 		"type"					=> "color" ,
		"preview"				=>true,
   
  	];			
	
 
  
 	$option['{{ID}}box_border']= 
	[
		"name"					=> __('Border','visual-builder'),
  		"type"					=> "popover",
		"preview"				=>true,
		"side_full_width" 	 		=>true,
		"options"				=>  !empty($return)?vb_border_options([],true):'border',
 	]; 	
  

  	
	$option['{{ID}}box_shadow']=
	[
		"name"					=> __('Box Shadow','visual-builder'),
  		"type"					=> "popover",
		"preview"		 		=>true,
		"side_full_width" 	 		=>true,
		"number_set"				=>true,
		
		"options"				=>  !empty($return)?vb_box_shadow_options([],true):'shadow',
	]; 	
 
  	$option['{{ID}}box_radius']= 
	[
		"name"					=> __('Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"				 =>true,
		"side_full_width"		 =>true,
		"name_bottom"		 	=>true,
		"number_set"				=>true,
		
		"flex"		 		=>true,
		"options"				=>  !empty($return)?vb_radius_options([],true):'radius',
 	]; 	
	
		  
	$option['{{ID}}box_style_end']= 
	[
 		"type"					=> "according_end",
  	];	
	
	
	$control['menu_box_style']=$option;
  	 return !empty($return)?$control['menu_box_style']:$control; 
}
}