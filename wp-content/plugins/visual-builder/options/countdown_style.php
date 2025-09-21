<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Price Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_countdown_style_options' ) ) {
add_filter('vb_control_options', 'vb_countdown_style_options');
function vb_countdown_style_options($control,$return='',$prefix_id='{{ID}}',$prefix_name='{{NAME}}',$prefix_group='{{GROUP}}') {
 
	$option["{$prefix_id}countdown_style_start"]= 
	[
		"name"					=> "{$prefix_name}",
		"type"					=> "according_start",
		"group"					=> "{$prefix_group}",

  	];
		
	$option["{$prefix_id}countdown_style_heading"]= 
	[
		"name"					=> "{$prefix_name}",
		"type"					=> "heading",
		"group"					=> "{$prefix_group}",
  	];	
	
	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
		$option["{$prefix_id}countdown_space{$id}"]=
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
		
		$option["{$prefix_id}countdown_align{$id}"]=
		[ 
			"name"					=> __('Alignment','visual-builder'),
			"type"					=> "choose",
			"preview"				=> true,
			"responsive"			=> $responsive,
 			"options"				=>  !empty($return)?vb_align_options([],true):'align',
			"group"					=> "{$prefix_group}",
		];	
		$option["{$prefix_id}countdown_between{$id}"]=
		[
			"name"					=> __('Space Between','visual-builder'),
			"type"					=> "number",
			"preview"				=> true,
			"unit"					=> 'px',
			"responsive"			=> $responsive,
			"range"					=> true,
			"max"					=> '100',
			"group"					=> "{$prefix_group}",

		];	
		$option["{$prefix_id}countdown_size{$id}"]=
		[
			"name"					=> __('Size','visual-builder'),
			"type"					=> "size",
			"unit"					=> array(''=>'px','em'=>'em'),
			"range"					=> true,
			"max"					=> '100',
			"range_em"				=> true,
			"max_em"				=> '10',		
			"step_em"				=> '0.1',		
			"preview"				=> 	true,
			"responsive"			=> $responsive,
			"group"					=> "{$prefix_group}",
		]; 
	}
	
	/*************************************************************************************************************************************************************************
  																	Main Color
	 **************************************************************************************************************************************************************************/ 

	$option["{$prefix_id}countdown_background"]= 
	[
		"name"					=> __('Background Color','visual-builder'),
		"type"					=> "color",
		"preview"				=> true,
		"group"					=> "{$prefix_group}",
 	]; 
	$option["{$prefix_id}countdown_border"]=
		[
		"name"					=> __('Border','visual-builder'),
		"type"					=> "popover",
		"preview"				=> true,
		"side_full_width" 	 	=> true,
		"group"					=> "{$prefix_group}",
		"number_set"			=>true,
		"options"				=>  !empty($return)?vb_border_options([],$return):'border',
	]; 	 
 		
	$option["{$prefix_id}countdown_shadow"]= 
	[
		"name"					=> __('Box Shadow','visual-builder'),
		"type"					=> "popover",
		"preview"				=> true,
		"side_full_width" 	 	=> true,
		"group"					=> "{$prefix_group}",
		"number_set"			=>true,
		"options"				=>  !empty($return)?vb_box_shadow_options([],$return):'shadow',
	]; 	
 
	$option["{$prefix_id}countdown_radius"]= 
	[
		"name"					=> __('Border Radius','visual-builder'),
		"type"					=> "multi_options",
		"preview"				 =>true,
		"side_full_width"		 =>true,
		"name_bottom"		 	=>true,
		"flex"		 			=>true,
		"number_set"				=>true,
 		"options"				=>  !empty($return)?vb_radius_options([],true):'radius',
		'separator'				=> 'after',
		"group"					=> "{$prefix_group}",
		
	]; 		
	$option["{$prefix_id}countdown_number_color"]= 
	[
		"name"					=> __('Number Color','visual-builder'),
		"type"					=> "color",
		"group"					=> "{$prefix_group}",
		"preview"				=> true,
 	]; 	
	$option["{$prefix_id}countdown_number_typography"]=
	 [
		"name"					=> __('Number Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"		=> true,

		"options"				=>  !empty($return)?vb_typo_options([],true):'typography',
		'separator'				=> 'after',
		"group"					=> "{$prefix_group}",
		
   		"remove_options"		=> array('line_height'),
 
  	];	
	foreach (vb_repsonsive_array() as $id =>$responsive) {

	$option["{$prefix_id}countdown_text_space{$id}"]=
	[
		"name"					=> __('Text Space','visual-builder'),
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
	}
	$option["{$prefix_id}countdown_text_color"]= 
	[
		"name"					=> __('Text Color','visual-builder'),
		"type"					=> "color",
		"preview"				=> true,
		"group"					=> "{$prefix_group}",
		
 	]; 
	 
	
	 
	$option["{$prefix_id}countdown_text_typography"]=
	 [
		"name"					=> __('Text Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"		=> true,

		"options"				=>  !empty($return)?vb_typo_options([],true):'typography',
   		"remove_options"		=> array('line_height' ),
		"group"					=> "{$prefix_group}",
		
 
  	];	 
	 
	 
	 
	$option["{$prefix_id}countdown_style_end"]= 
	[
		"name"					=>  __('Countdown Style','visual-builder'),
		"type"					=> "according_end",
		"group"					=> "{$prefix_group}",
  	];	
	
	
	$control['countdown_style']=$option;
  	 return !empty($return)?$control['countdown_style']:$control; 

}
}
 