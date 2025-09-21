<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Image Style Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_avatar_style_options' ) ) {
add_filter('vb_control_options', 'vb_avatar_style_options');
function vb_avatar_style_options($control,$return='') {
 
	$option['avatar_style_start']= 
	[
		"name"					=>  '{{NAME}}',
		"type"					=> "according_start",
 		
  	];	
	
	$option['avatar_style_heading']=
	[
  		"name"					=> '{{NAME}}',
  		"type"					=> "heading",
     ];	 
   
	foreach (vb_repsonsive_array() as $id =>$responsive) {
 
  	$option['avatar_space'.$id]=
	[
		"name"					=> __('Space','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
 		"range"					=>  true,
 		"max"					=>  '100',
 		"range_em"				=>  true,
 		"max_em"				=>  '10',
 		"step_em"				=>  '0.1',
 		"range_%"				=>  true,
 		"max_%"					=>  '200',
 		"step_%"				=>  1,
		
  		"responsive"			=> $responsive,
		"preview"				=>true,
		
   	];	
  		
 
  			
  	$option['avatar_size'.$id]=
	[
		"name"					=> __('Size','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
 		"range"					=>  true,
 		"max"					=>  '100',
 		"range_em"				=>  true,
 		"max_em"				=>  '10',
 		"step_em"				=>  '0.1',
 		"range_%"				=>  true,
 		"max_%"					=>  '200',
 		"step_%"				=>  1,
		
  		"responsive"			=> $responsive,
		"preview"				=>true,
   	];
	 
 	}	
	 
	
 
 
		 
	$option['avatar_border']=
	[
		"name"					=> __('Border','visual-builder'),
		"type"					=> "popover",
		"preview"				=> true,
		"number_set"		 		=> true,
		"side_full_width" 	 		=> true,

		"options"				=>  !empty($return)?vb_border_options([],true):'border',		
	]; 	 
		
	$option['avatar_shadow']=
	[
		"name"					=> __('Box Shadow','visual-builder'),
		"type"					=> "popover",
		"preview"		 		=> true,
		"number_set"		 		=> true,
		"side_full_width" 	 		=> true,

		"options"				=>  !empty($return)?vb_box_shadow_options([],true):'shadow',
	]; 	
 
	 
  	$option['avatar_radius']= array( 
		"name"					=> __('Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"				=> true,
		"side_full_width"		=> true,
		"name_bottom"			=> true,
		"flex"		 		=> true,
		"number_set"		 		=> true,
		"options"				=>  !empty($return)?vb_radius_options([],true):'radius',				
	); 	
	
	$option['avatar_style_end']= 
	[
 		"type"					=> "according_end",
 		
  	];	
	$control['avatar_style']=$option;
  	 return !empty($return)?$control['avatar_style']:$control; 

}
}
 