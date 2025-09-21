<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Button Style Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_button_style_options' ) ) {
add_filter('vb_control_options', 'vb_button_style_options');
function vb_button_style_options($control,$return='',$prefix_id='{{ID}}',$prefix_name='{{NAME}}',$prefix_group='{{GROUP}}') {
 
	
	$option["{$prefix_id}style_start"]= 
	[
		"name"					=>  "{$prefix_name}",
		"type"					=> "according_start",
		"group"					=> "{$prefix_group}",
  	];	
	 
	$option["{$prefix_id}style_heading"]=
	[
		"name"					=> "{$prefix_name}",
   		"type"					=> "heading",
		"group"					=> "{$prefix_group}",
  	];
  
	foreach (vb_repsonsive_array() as $id =>$responsive) {
 		$option["{$prefix_id}space{$id}"]= 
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
			"step_%"				=>  '1',
			
			"responsive"			=> $responsive,
			"preview"				=>true,
			"group"					=> "{$prefix_group}",
 		];	
		
		$option["{$prefix_id}align{$id}"]=
		[
			"name"					=> __('Alignment','visual-builder'),
			"type"					=> "choose",
			"preview"				=> true,
			"responsive"			=> $responsive,
 			"options"				=>  !empty($return)?vb_align_options([],true):'align', 
			"group"					=> "{$prefix_group}",
 		];
 	 
 
		$option["{$prefix_id}between{$id}"]=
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
		$option["{$prefix_id}padding{$id}"]= 
		[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "multi_options",
			"side_full_width"		 =>true,
			"name_bottom"			 =>true,
			"flex"		 			=>true,
			"number_set"				=>true,	
 			"responsive"			=>	$responsive,
  			"options"				=>  !empty($return)?vb_padding_options([],true):'padding',
			"group"					=> "{$prefix_group}",
		];
	}
   	$option["{$prefix_id}hover"]=
	[	
 		"type"					=> "hover",
		"preview"				=> 	true,
  		"options"				=>  array( 
										'normal'	=> __('Normal','visual-builder'),		
										'hover'		=> __('Hover','visual-builder'),		
  									),	
		"group"					=> "{$prefix_group}",
	];	
	
	
 	foreach (vb_hover_array() as $id =>$hover) {
 		$option["{$prefix_id}{$id}color"]=
		[
			"name"					=> __('Text Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
			"or_fold"				=> array($hover	=> "{$prefix_id}hover"),
			"group"					=> "{$prefix_group}",
		]; 
	 
		$option["{$prefix_id}icon_{$id}color"]= 
		[
			"name"					=> __('Icon Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
			"and_fold"				=> array(
											$hover	=> "{$prefix_id}hover",
 										) ,
			"group"					=> "{$prefix_group}",
		]; 	
		  
		 
	 
		$option["{$prefix_id}{$id}background"]= 
		[
			"name"					=> __('Background Color','visual-builder'),
			"type"					=> "gradient_color",
			"preview"				=> true,
			"or_fold"				=> array($hover	=> "{$prefix_id}hover") ,
			"group"					=> "{$prefix_group}",
		]; 	
	
		$option["{$prefix_id}{$id}border"]=
		[
			"name"					=> __('Border','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"side_full_width" 	 		=> true,
			"number_set"				=>true,
 			"or_fold"				=>	array($hover => "{$prefix_id}hover") ,
  			"options"				=>  !empty($return)?vb_border_options([],true):'border', 
			"group"					=> "{$prefix_group}",
		]; 	
	  
 		
		$option["{$prefix_id}{$id}shadow"]= 
		[
			"name"					=> __('Box Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"side_full_width" 	 		=> true,
			"number_set"				=>true,
			
			 "or_fold"				=>	array($hover => "{$prefix_id}hover") ,
  			"options"				=>  !empty($return)?vb_box_shadow_options([],true):'shadow', 
			"group"					=> "{$prefix_group}",
		]; 	
	}
	
	$option["{$prefix_id}transition"]= 
	[
		"name"					=> __('Transition Duration','visual-builder'),
		"type"					=> "number" ,
		"range"					=> true,
		"min"					=> '0',
		"max"					=> '3000',
		"unit"					=> 'ms',
		"step"					=> '100',
		"preview"					=> true,
  	     "or_fold"				=>	array('hover' => "{$prefix_id}hover") ,
		"group"					=> "{$prefix_group}",
 	]; 	
 
    
  	$option["{$prefix_id}radius"]=
	[
		"name"					=> __('Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"		 		=> true,
		"number_set"				=>true,
		
		"side_full_width"		=> true,
		"name_bottom"			=> true,
		"flex"			 		=> true,
		"options"				=>  !empty($return)?vb_radius_options([],true):'radius', 
		"group"					=> "{$prefix_group}",
	]; 	
	 
 
	
	$option["{$prefix_id}typography"]= array( 
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
 		"options"				=>  !empty($return)?vb_typo_options([],true):'typography',
		"group"					=> "{$prefix_group}",
  
  	);	
	
	
  	$option["{$prefix_id}icon_position"]=
	[
		"name"						=> __('Icon Position','visual-builder'),
   		"type"						=> "radio",
   		"deafult"					 => "",
		"preview"					=> true,
		"group"						=> "{$prefix_group}",
		"options"					=> array(
											"" => __('Before','visual-builder'),
											"after" => __('After','visual-builder'),
										),
  	];
	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
		
		$option["{$prefix_id}icon_space{$id}"]= array( 
			"name"					=> __('Icon Space','visual-builder'),
			"type"					=> "size",
			"preview"				=>true,
			"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
			"range"					=>  true,
			"max"					=>  '50',
			"range_em"				=>  true,
			"max_em"				=>  '3',
			"step_em"				=>  '0.1',
			"range_%"				=>  true,
			"max_%"					=>  '200',
			"step_%"				=>  '1',
			"responsive"			=> $responsive,
			"preview"				=>true,
			"group"					=> "{$prefix_group}",
  		 
		); 		
		$option["{$prefix_id}icon_size{$id}"]=
		[
			"name"					=>  __('Icon Size','visual-builder'),
			"type"					=> "size",
			"unit"					=> [''=>'px','em'=>'em' ],
			"range"					=> true,
			"max"					=> '200',
			"range_em"				=> true,
			"max_em"				=>  '10',
			"step_em"				=>  '0.1',
			"responsive"			=> $responsive,
			"preview"				=> true,
			"group"					=> "{$prefix_group}",
  		];	
		
	}  
	$option["{$prefix_id}style_end"]= 
	[
		"group"					=> "{$prefix_group}",
 		"type"					=> "according_end",
   	];	
	
	$control['button_style']=$option;
  	 return !empty($return)?$control['button_style']:$control; 
}
}

/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Button Style Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_button_normal_style_options' ) ) {
add_filter('vb_control_options', 'vb_button_normal_style_options');
function vb_button_normal_style_options($control,$return='',$prefix_id='{{ID}}',$prefix_name='{{NAME}}',$prefix_group='{{GROUP}}') {
;
	
	
	$option["{$prefix_id}style_start"]= 
	[
		"name"					=>  "{$prefix_name}",
		"type"					=> "according_start",
		"group"					=> "{$prefix_group}",
  	];	
	 
	$option["{$prefix_id}style_heading"]=
	[
		"name"					=> "{$prefix_name}",
   		"type"					=> "heading",
		"group"					=> "{$prefix_group}",
  	];
  
	foreach (vb_repsonsive_array() as $id =>$responsive) {
		$option["{$prefix_id}align{$id}"]=
		[
			"name"					=> __('Alignment','visual-builder'),
			"type"					=> "choose",
			"preview"				=> true,
			"responsive"			=> $responsive,
 			"options"				=>  !empty($return)?vb_align_options([],true):'align',
			"group"					=> "{$prefix_group}",
 		];
 	 
 		$option["{$prefix_id}space{$id}"]= 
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
			"step_%"				=>  '1',
			"responsive"			=> $responsive,
			"preview"				=>true,
			"group"					=> "{$prefix_group}",
 		];	
		$option["{$prefix_id}between{$id}"]=
		[
			"name"					=> __('Between','visual-builder'),
			"type"					=> "number",
			"preview"				=> true,
			"unit"					=> 'px',
			"responsive"			=> $responsive,
			"range"					=> true,
			"max"					=> '100',
			"group"					=> "{$prefix_group}",
		];		
		$option["{$prefix_id}padding{$id}"]= 
		[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "multi_options",
			"side_full_width"		 =>true,
			"name_bottom"			 =>true,
			"flex"		 			=>true,
			"number_set"				=>true,	
 			"responsive"			=>	$responsive,
 			"options"				=>  !empty($return)?vb_padding_options([],true):'padding', 
			"group"					=> "{$prefix_group}",
		];
	}
 
	
	
 		$option["{$prefix_id}color"]=
		[
			"name"					=> __('Text Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
			"group"					=> "{$prefix_group}",
		]; 
	 
		$option["{$prefix_id}icon_color"]= 
		[
			"name"					=> __('Icon Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
			"group"					=> "{$prefix_group}",
		]; 	
		  
		$option["{$prefix_id}background"]= 
		[
			"name"					=> __('Background Color','visual-builder'),
			"type"					=> "gradient_color",
			"preview"				=> true,
			"group"					=> "{$prefix_group}",
		]; 	
	
		$option["{$prefix_id}border"]=
		[
			"name"					=> __('Border','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"side_full_width" 	 		=> true,
			"number_set"				=>true,
  			"options"				=>  !empty($return)?vb_border_options([],true):'border',
			"group"					=> "{$prefix_group}",

		]; 	
	  
 		
		$option["{$prefix_id}shadow"]= 
		[
			"name"					=> __('Box Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"side_full_width" 	 		=> true,
			"number_set"				=>true,
  			"options"				=>  !empty($return)?vb_box_shadow_options([],true):'shadow', 	
			"group"					=> "{$prefix_group}",
		]; 	
 	
	$option["{$prefix_id}transition"]= 
	[
		"name"					=> __('Transition Duration','visual-builder'),
		"type"					=> "number" ,
		"range"					=> true,
		"min"					=> '0',
		"max"					=> '3000',
		"unit"					=> 'ms',
		"step"					=> '100',
		"preview"					=> true,
  	     "or_fold"				=>	array('hover' => "{$prefix_id}hover") ,
		"group"					=> "{$prefix_group}",
 	]; 	
 
    
  	$option["{$prefix_id}radius"]=
	[
		"name"					=> __('Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"		 		=> true,
		"number_set"				=>true,
 		"side_full_width"		=> true,
		"name_bottom"			=> true,
		"flex"			 		=> true,
 		"options"				=>  !empty($return)?vb_radius_options([],true):'radius', 	
		"group"					=> "{$prefix_group}",
	]; 	
	 
 
	
	$option["{$prefix_id}typography"]= array( 
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
		"options"				=>  !empty($return)?vb_typo_options([],true):'typography', 
		"group"					=> "{$prefix_group}",
  
  	);	
	
	
  	$option["{$prefix_id}icon_position"]=
	[
		"name"						=> __('Icon Position','visual-builder'),
   		"type"						=> "radio",
   		"deafult"					 => "",
    	"preview"					=> true,
		"group"					=> "{$prefix_group}",
		"options"					=> array(
											"" => __('Before','visual-builder'),
											"after" => __('After','visual-builder'),
										),
  	];
	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
		
		$option["{$prefix_id}icon_space{$id}"]= array( 
			"name"					=> __('Icon Space','visual-builder'),
			"type"					=> "size",
			"preview"				=>true,
			"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
			"range"					=>  true,
			"max"					=>  '50',
			"range_em"				=>  true,
			"max_em"				=>  '3',
			"step_em"				=>  '0.1',
			"range_%"				=>  true,
			"max_%"					=>  '200',
			"step_%"				=>  '1',
			"responsive"			=> $responsive,
			"preview"				=>true,
			"group"					=> "{$prefix_group}",
		); 		
		$option["{$prefix_id}icon_size{$id}"]=
		[
			"name"					=>  __('Icon Size','visual-builder'),
			"type"					=> "size",
			"unit"					=> [''=>'px','em'=>'em' ],
			"range"					=> true,
			"max"					=> '200',
			"range_em"				=> true,
			"max_em"				=>  '10',
			"step_em"				=>  '0.1',
			"responsive"			=> $responsive,
			"preview"				=> true,
			"group"					=> "{$prefix_group}",
  		];	
		
	}  
	$option["{$prefix_id}style_end"]= 
	[
 		"type"					=> "according_end",
		"group"					=> "{$prefix_group}",
   	];	
	
	$control['button_normal_style']=$option;
  	 return !empty($return)?$control['button_normal_style']:$control; 
}
}

/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Button Height Style Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_button_height_style_options' ) ) {
add_filter('vb_control_options', 'vb_button_height_style_options');
function vb_button_height_style_options($control,$return='',$prefix_id='{{ID}}',$prefix_name='{{NAME}}',$prefix_group='{{GROUP}}') {
 
	$option["{$prefix_id}style_start"]= 
	[
		"name"					=>  "{$prefix_name}",
		"type"					=> "according_start",
		"group"					=> "{$prefix_group}",
  	];	
	 
	$option["{$prefix_id}style_heading"]=
	[
		"name"					=> "{$prefix_name}",
   		"type"					=> "heading",
		"group"					=> "{$prefix_group}",
  	];
  
	foreach (vb_repsonsive_array() as $id =>$responsive) {
		$option["{$prefix_id}align{$id}"]=
		[
			"name"					=> __('Alignment','visual-builder'),
			"type"					=> "choose",
			"preview"				=> true,
			"responsive"			=> $responsive,
			"options"				=>   !empty($return)?vb_align_options([],$return):'align', 
			"group"					=> "{$prefix_group}",
		];
 	 
 		$option["{$prefix_id}space{$id}"]= 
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
			"step_%"				=>  '1',
			"group"					=> "{$prefix_group}",
			"responsive"			=> $responsive,
			"preview"				=>true,
 		];	
		
		
		$option["{$prefix_id}between{$id}"]=
		[
				"name"					=> __('Between','visual-builder'),
				"type"					=> "number",
				"preview"				=> true,
				"unit"					=> 'px',
				"responsive"			=> $responsive,
				"range"					=> true,
				"max"					=> '100',
			"group"					=> "{$prefix_group}",
		];		
		$option["{$prefix_id}height{$id}"]=
		[
			"name"					=> __('Height','visual-builder'),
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
		$option["{$prefix_id}padding{$id}"]=
		[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "size",
			"unit"					=> [''=>'px','em'=>'em' ],
			"range"					=>  true,
			"max"					=>  '100',
			"range_em"				=>  true,
			"max_em"				=>  '10',
			"step_em"				=>  '0.1',
			"preview"				=> 	true,
			"responsive"			=> $responsive,
			"default"		=> '',
			"group"					=> "{$prefix_group}",

		]; 	 
	}
   	$option["{$prefix_id}hover"]=
	[	
 		"type"					=> "hover",
		"preview"				=> 	true,
  		"options"				=>  array( 
										'normal'	=> __('Normal','visual-builder'),		
										'hover'		=> __('Hover','visual-builder'),		
  									),	
		"group"					=> "{$prefix_group}",

	];	
	
	
 	foreach (vb_hover_array() as $id =>$hover) {
 		$option["{$prefix_id}{$id}color"]=
		[
			"name"					=> __('Text Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
			"or_fold"				=> array($hover	=> "{$prefix_id}hover"),
			"group"					=> "{$prefix_group}",
		]; 
	 
		$option["{$prefix_id}icon_{$id}color"]= 
		[
			"name"					=> __('Icon Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
			"and_fold"				=> array(
											$hover	=> "{$prefix_id}hover",
 										) ,
			"group"					=> "{$prefix_group}",
		]; 	
		  
		 
	 
		$option["{$prefix_id}{$id}background"]= 
		[
			"name"					=> __('Background Color','visual-builder'),
			"type"					=> "gradient_color",
			"preview"				=> true,
			"or_fold"				=> array($hover	=> "{$prefix_id}hover") ,
			"group"					=> "{$prefix_group}",
		]; 	
	
		$option["{$prefix_id}{$id}border"]=
		[
			"name"					=> __('Border','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"side_full_width" 	 		=> true,
			"number_set"				=>true,
 			"or_fold"				=>	array($hover => "{$prefix_id}hover") ,
 			"options"				=>  !empty($return)?vb_border_options([],true):'border', 
			"group"					=> "{$prefix_group}",
		]; 	
	  
 		
		$option["{$prefix_id}{$id}shadow"]= 
		[
			"name"					=> __('Box Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"side_full_width" 	 		=> true,
			"number_set"				=>true,
 			 "or_fold"				=>	array($hover => "{$prefix_id}hover") ,
			"options"				=>  !empty($return)?vb_box_shadow_options([],true):'shadow', 
			"group"					=> "{$prefix_group}",
		]; 	
	}
	
	$option["{$prefix_id}transition"]= 
	[
		"name"					=> __('Transition Duration','visual-builder'),
		"type"					=> "number" ,
		"range"					=> true,
		"min"					=> '0',
		"max"					=> '3000',
		"unit"					=> 'ms',
		"step"					=> '100',
		"preview"					=> true,
  	     "or_fold"				=>	array('hover' => "{$prefix_id}hover") ,
		"group"					=> "{$prefix_group}",
 	]; 	
 
    
  	$option["{$prefix_id}radius"]=
	[
		"name"					=> __('Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"		 		=> true,
		"number_set"				=>true,
		
		"side_full_width"		=> true,
		"name_bottom"			=> true,
		"flex"			 		=> true,
 		"options"				=>  !empty($return)?vb_radius_options([],true):'radius', 	
		"group"					=> "{$prefix_group}",
	]; 	
	 
 
	
	$option["{$prefix_id}typography"]= array( 
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
   		"options"				=> !empty($return)?vb_typo_options([],$return):'typography', 
		"group"					=> "{$prefix_group}",
  		"remove_options"		=> array('line_height'),
 
  	);	
	
	
  	$option["{$prefix_id}icon_position"]=
	[
		"name"						=> __('Icon Position','visual-builder'),
   		"type"						=> "radio",
   		"deafult"					 => "",
    		"preview"					=> true,
		"options"					=> array(
											"" => __('Before','visual-builder'),
											"after" => __('After','visual-builder'),
										),
		"group"					=> "{$prefix_group}",
  	];
	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
		
		$option["{$prefix_id}icon_space{$id}"]= array( 
			"name"					=> __('Icon Space','visual-builder'),
			"type"					=> "size",
			"preview"				=>true,
			"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
			"range"					=>  true,
			"max"					=>  '50',
			"range_em"				=>  true,
			"max_em"				=>  '3',
			"step_em"				=>  '0.1',
			"range_%"				=>  true,
			"max_%"					=>  '200',
			"step_%"				=>  '1',
			"responsive"			=> $responsive,
			"preview"				=>true,
			"group"					=> "{$prefix_group}",
  		 
		); 		
		$option["{$prefix_id}icon_size{$id}"]=
		[
			"name"					=>  __('Icon Size','visual-builder'),
			"type"					=> "size",
			"unit"					=> [''=>'px','em'=>'em' ],
			"range"					=> true,
			"max"					=> '200',
			"range_em"				=> true,
			"max_em"				=>  '10',
			"step_em"				=>  '0.1',
			"responsive"			=> $responsive,
			"preview"				=> true,
			"group"					=> "{$prefix_group}",
  		];	
		
	}  
	$option["{$prefix_id}style_end"]= 
	[
 		"type"					=> "according_end",
   	];	
	
	$control['button_height_style']=$option;
  	 return !empty($return)?$control['button_height_style']:$control; 
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Button Hight Normal Style Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************  */
if( ! function_exists( 'vb_button_height_normal_style_options' ) ) {
add_filter('vb_control_options', 'vb_button_height_normal_style_options');
function vb_button_height_normal_style_options($control,$return='',$prefix_id='{{ID}}',$prefix_name='{{NAME}}',$prefix_group='{{GROUP}}') {
 
	
	$option["{$prefix_id}style_start"]= 
	[
		"name"					=>  "{$prefix_name}",
		"type"					=> "according_start",
		"group"					=> "{$prefix_group}",
  	];	
	 
	$option["{$prefix_id}style_heading"]=
	[
		"name"					=>  "{$prefix_name}",
   		"type"					=> "heading",
		"group"					=> "{$prefix_group}",
  	];
  
	foreach (vb_repsonsive_array() as $id =>$responsive) {
	 
		
 	 
 		$option["{$prefix_id}space{$id}"]= 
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
			"step_%"				=>  '1',
 			"responsive"			=> $responsive,
			"preview"				=>true,
			"group"					=> "{$prefix_group}",
 		];	
		$option["{$prefix_id}align{$id}"]=
		[
			"name"					=> __('Alignment','visual-builder'),
			"type"					=> "choose",
			"preview"				=> true,
			"responsive"			=> $responsive,
 			"options"				=>  !empty($return)?vb_align_options([],true):'align',
			"group"					=> "{$prefix_group}",
 		];
		
		$option["{$prefix_id}between{$id}"]=
		[
			"name"					=> __('Between','visual-builder'),
			"type"					=> "number",
			"preview"				=> true,
			"unit"					=> 'px',
			"responsive"			=> $responsive,
			"range"					=> true,
			"max"					=> '100',
			"group"					=> "{$prefix_group}",
		];		
		$option["{$prefix_id}height{$id}"]=
		[
			"name"					=> __('Height','visual-builder'),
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
		$option["{$prefix_id}padding{$id}"]=
		[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "size",
			"unit"					=> [''=>'px','em'=>'em' ],
			"range"					=>  true,
			"max"					=>  '100',
			"range_em"				=>  true,
			"max_em"				=>  '10',
			"step_em"				=>  '0.1',
			"preview"				=> 	true,
			"responsive"			=> $responsive,
			"default"		=> '',
			"group"					=> "{$prefix_group}",

		]; 	 
	}
 
  		$option["{$prefix_id}color"]=
		[
			"name"					=> __('Text Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
			"group"					=> "{$prefix_group}",
 		]; 
	 
		$option["{$prefix_id}icon_color"]= 
		[
			"name"					=> __('Icon Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
			"group"					=> "{$prefix_group}",
		]; 	
		  
		 
	 
		$option["{$prefix_id}background"]= 
		[
			"name"					=> __('Background Color','visual-builder'),
			"type"					=> "gradient_color",
			"preview"				=> true,
			"group"					=> "{$prefix_group}",
		]; 	
	
		$option["{$prefix_id}border"]=
		[
			"name"					=> __('Border','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"side_full_width" 	 		=> true,
			"number_set"				=>true,
 			"options"				=>  !empty($return)?vb_border_options([],true):'border',			
			"group"					=> "{$prefix_group}",
		]; 	
	  
 		
		$option["{$prefix_id}shadow"]= 
		[
			"name"					=> __('Box Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"side_full_width"		=> true,
			"number_set"			=>true, 
			"options"				=>  !empty($return)?vb_box_shadow_options([],true):'shadow',					
			"group"					=> "{$prefix_group}",
		]; 	
 
	
 
    
  	$option["{$prefix_id}radius"]=
	[
		"name"					=> __('Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"		 		=> true,
		"number_set"				=>true,
		
		"side_full_width"		=> true,
		"name_bottom"			=> true,
		"flex"			 		=> true,
  		"options"				=>  !empty($return)?vb_radius_options([],true):'radius',	
		"group"					=> "{$prefix_group}",
	]; 	
	 
 
	
	$option["{$prefix_id}typography"]= array( 
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
 		"options"				=>  !empty($return)?vb_typo_options([],true):'typography',
  		"remove_options"		=> array('line_height'),
		"group"					=> "{$prefix_group}",
  	);	
	
	
  	$option["{$prefix_id}icon_position"]=
	[
		"name"						=> __('Icon Position','visual-builder'),
   		"type"						=> "radio",
   		"deafult"					 => "",
    		"preview"					=> true,
		"options"					=> array(
											"" => __('Before','visual-builder'),
											"after" => __('After','visual-builder'),
										),
		"group"					=> "{$prefix_group}",
  	];
	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
		
		$option["{$prefix_id}icon_space{$id}"]= array( 
			"name"					=> __('Icon Space','visual-builder'),
			"type"					=> "size",
			"preview"				=>true,
			"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
			"range"					=>  true,
			"max"					=>  '50',
			"range_em"				=>  true,
			"max_em"				=>  '3',
			"step_em"				=>  '0.1',
			"range_%"				=>  true,
			"max_%"					=>  '200',
			"step_%"				=>  '1',
			"responsive"			=> $responsive,
			"preview"				=>true,
			"group"					=> "{$prefix_group}",
		); 		
		$option["{$prefix_id}icon_size{$id}"]=
		[
			"name"					=>  __('Icon Size','visual-builder'),
			"type"					=> "size",
			"unit"					=> [''=>'px','em'=>'em' ],
			"range"					=> true,
			"max"					=> '200',
			"range_em"				=> true,
			"max_em"				=>  '10',
			"step_em"				=>  '0.1',
			"responsive"			=> $responsive,
			"preview"				=> true,
			"group"					=> "{$prefix_group}",
  		];	
		
	}  
	$option["{$prefix_id}style_end"]= 
	[
 		"type"					=> "according_end",
		"group"					=> "{$prefix_group}",
   	];	
	
 	
	$control['button_height_normal_style']=$option;
  	 return !empty($return)?$control['button_height_normal_style']:$control; 
}
} 