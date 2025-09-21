<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	rating Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_rating_style_options' ) ) {
add_filter('vb_control_options', 'vb_rating_style_options');
function vb_rating_style_options($control,$return='',$prefix_id='{{ID}}',$prefix_name='{{NAME}}',$prefix_group='{{GROUP}}') {
 
	
	
	$option["{$prefix_id}rating_style_start"]= 
	[
		"name"					=>  "{$prefix_name}",
		"type"					=> "according_start",
		"group"					=> "{$prefix_group}",
		
  		
  	];	
	
	$option["{$prefix_id}rating_style_heading"]=
	[
		"name"					=>  "{$prefix_name}",
 		"type"					=> "heading",
		"group"					=> "{$prefix_group}",
		
   		  	
	];	 
	 	
	
	/*************************************************************************************************************************************************************************
  																	Main Color
	 **************************************************************************************************************************************************************************/ 

	 foreach (vb_repsonsive_array() as $id =>$responsive) {
		 
 	$option["{$prefix_id}rating_space{$id}"]=
	[
		"name"					=> __('Space','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
 		"range"					=>  true,
 		"max"					=>  '100',
 		"range_em"				=>  true,
 		"max_em"				=> '10',
 		"step_em"				=> '0.1',
 		"range_%"				=>  true,
 		"max_%"					=>  '200',
 		"step_%"				=>  '1',
   		"responsive"			=> $responsive,
		"preview"				=> true,
		"group"					=> "{$prefix_group}",
		
   	];	
	
  	$option["{$prefix_id}rating_align{$id}"]=
	[
		"name"					=> __('Alignment','visual-builder'),
   		"type"					=> "choose",
  		"preview"				=> true,
  		"responsive"			=> $responsive,
		"group"					=> "{$prefix_group}",
		
			"group"					=> "{$prefix_group}",
 		"options"				=>  !empty($return)? vb_align_options([],true):'align',

  	];
   
   
	$option["{$prefix_id}rating_between{$id}"]=
	[
			"name"					=> __('Between','visual-builder'),
			"type"					=> "number",
			"preview"				=> true,
			"unit"					=> 'px',
			"responsive"			=> $responsive,
 			"group"					=>  __('Rating Style','visual-builder'),
			"range"					=> true,
			"group"					=> "{$prefix_group}",
		
			"max"					=> '100',
 	];	 
	
 	$option["{$prefix_id}rating_star_size{$id}"]=
	[
		"name"					=> __('Size','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em'  ],
 		"range"					=>  true,
 		"max"					=>  '100',
 		"separator"				 =>  'before',
		  
 		"range_em"				=>  true,
 		"max_em"				=> '10',
 		"step_em"				=> '0.1',
 		"range_%"				=>  true,
 		"max_%"					=>  '200',
 		"step_%"				=>  '1',
		"group"					=> "{$prefix_group}",
		
   		"responsive"			=> $responsive,
		"preview"				=> true,
   	];	
  	}	
	
	$option["{$prefix_id}rating_star_color"]= 
	[
		"name"					=> __('Star Color','visual-builder'),
		"type"					=> "color",
		"preview"				=> true,
		"group"					=> "{$prefix_group}",
 	]; 
	$option["{$prefix_id}rating_star_empty_color"]=
	[
		"name"					=> __('Empty Star Color','visual-builder'),
   		"type"					=> "color",
  		"preview"				=> true,
		"group"					=> "{$prefix_group}",
		
	];	  
 
 
	 $option["{$prefix_id}rating_text_color"]= 
	[
		"name"					=> __('Rating Text Color','visual-builder'),
		"type"					=> "color",
			"group"					=> "{$prefix_group}",
	  
		"separator"				=> 'before',
		"preview"				=> true,
 	]; 
	 
	
	 
	$option["{$prefix_id}rating_text_typography"]=
	 [
		"name"					=> __('Rating Text Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"		=> true,

		"options"				=>  !empty($return)?vb_typo_options([],true):'typography',
 		"group"					=> "{$prefix_group}",
		
 
  	];	 
	 
 	$option["{$prefix_id}rating_style_end"]= 
	[
 		"type"					=> "according_end",
  		"preview"				=>true,
		"group"					=> "{$prefix_group}",
		
   	];	
	
	$control['rating_style']=$option;
  	 return !empty($return)?$control['rating_style']:$control; 

}
}
 