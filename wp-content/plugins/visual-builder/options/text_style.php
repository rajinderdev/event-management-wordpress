<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Text Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_text_style_options' ) ) {
add_filter('vb_control_options', 'vb_text_style_options');
function vb_text_style_options($control,$return='') {
	
	
 	$option['{{ID}}style_start']= 
	[
		"name"					=>  '{{NAME}}',
		"type"					=> "according_start",
	];	
 	$option['{{ID}}style_heading']= 
	[
		"name"					=>  '{{NAME}}',
		"type"					=> "heading",
 	];	
  
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
		$option['{{ID}}align'.$id]=
		[ 
			"name"					=> __('Alignment','visual-builder'),
			"type"					=> "choose",
			"preview"				=> true,
			"responsive"			=> $responsive,
  			"options"				=>  !empty($return)?vb_text_align_options([],true):'text_align',

		];
			
		$option['{{ID}}space'.$id]=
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
	}
 	$option['{{ID}}hover']=
	[	
 		"type"					=> "hover",
		"preview"				=> 	true,
  		"options"				=>  array( 
										'normal'	=> __('Normal','visual-builder'),		
										'hover'		=> __('Hover','visual-builder'),		
  									),	
	];	

 	foreach (vb_hover_array() as $id =>$hover) {
 		$option['{{ID}}'.$id.'color']=
		[
			"name"					=> __('Text Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
			"or_fold"				=> array($hover	=> '{{ID}}hover'),
		]; 
		$option['{{ID}}'.$id.'text_stroke']=
		[
			"name"					=> __('Text Stroke','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"number_set"			=> true,
			"side_full_width"		=> true,
   			"options"				=>  !empty($return)?vb_text_stroke_options([],true):'text_stroke',
 			"or_fold"				=> array($hover	=> '{{ID}}hover'),
 		]; 
		$option['{{ID}}'.$id.'text_shadow']=
		[
			"name"					=> __('Text Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"number_set"				=>true,
 			"side_full_width"			=> true,
   			"options"				=>  !empty($return)?vb_text_shadow_options([],true):'text_shadow',
 			"or_fold"				=> array($hover	=> '{{ID}}hover'),
			
		];  
		 
	}
	$option['{{ID}}transition']= 
	[
		"name"					=> __('Transition Duration','visual-builder'),
		"type"					=> "number" ,
		"range"					=> true,
		"min"					=> '0',
		"max"					=> '3000',
		"unit"					=> 'ms',
		"step"					=> '100',
		"preview"					=> true,
  	     "or_fold"				=>	array('hover' => '{{ID}}hover') ,
 	]; 	
	$option[ '{{ID}}typography']=
	[
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
   		"options"				=>  !empty($return)?vb_typography_options([],true):'typography',

 
  	];	 
 	$option['{{ID}}style_end']= 
	[
 		"type"					=> "according_end",
	];	
	
	$control['text_style']=$option;
   	 return !empty($return)?$control['text_style']:$control; 

}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Text Box Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_text_box_style_options' ) ) {
add_filter('vb_control_options', 'vb_text_box_style_options');
function vb_text_box_style_options($control,$return='') {
	
	
 	$option['{{ID}}style_start']= 
	[
		"name"					=>  '{{NAME}}',
		"type"					=> "according_start",
	];	
 	$option['{{ID}}style_heading']= 
	[
		"name"					=>  '{{NAME}}',
		"type"					=> "heading",
 	];	
  
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
		$option['{{ID}}align'.$id]=
		[ 
			"name"					=> __('Alignment','visual-builder'),
			"type"					=> "choose",
			"preview"				=> true,
			"responsive"			=> $responsive,
    			"options"				=>  !empty($return)?vb_text_align_options([],true):'text_align',
	 
		];
			
		$option['{{ID}}space'.$id]=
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
	}
 	$option['{{ID}}hover']=
	[	
 		"type"					=> "hover",
		"preview"				=> 	true,
  		"options"				=>  array( 
										'normal'	=> __('Normal','visual-builder'),		
										'hover'		=> __('Hover','visual-builder'),		
  									),	
	];	

 	foreach (vb_hover_array() as $id =>$hover) {
 		$option['{{ID}}'.$id.'color']=
		[
			"name"					=> __('Text Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
			"or_fold"				=> array($hover	=> '{{ID}}hover'),
		]; 
		$option['{{ID}}'.$id.'text_stroke']=
		[
			"name"					=> __('Text Stroke','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"number_set"			=> true,
			"side_full_width"		=> true,
   			"options"				=>  !empty($return)?vb_text_stroke_options([],true):'text_stroke',
			"or_fold"				=> array($hover	=> '{{ID}}hover'),
 		]; 
		$option['{{ID}}'.$id.'text_shadow']=
		[
			"name"					=> __('Text Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"number_set"				=>true,
 			"side_full_width"			=> true,
  		"options"				=>  !empty($return)?vb_text_shadow_options([],true):'text_shadow',
			"or_fold"				=> array($hover	=> '{{ID}}hover'),
			
		];  
		 
	}
	$option['{{ID}}transition']= 
	[
		"name"					=> __('Transition Duration','visual-builder'),
		"type"					=> "number" ,
		"range"					=> true,
		"min"					=> '0',
		"max"					=> '3000',
		"unit"					=> 'ms',
		"step"					=> '100',
		"preview"					=> true,
  	     "or_fold"				=>	array('hover' => '{{ID}}hover') ,
 	];
	$option[ '{{ID}}typography']=
	[
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
 		"options"				=>  !empty($return)?vb_typography_options([],true):'typography',

  	];	 
	
	  	
	$option['{{ID}}box']=
	[
		"name"					=> __('Box Style','visual-builder'),
 		"type"					=> "radio",
  		"default"				=> 'none',
		"preview"				=> 	true,
  		"options"				=> array(
  										"none"			=> __('None','visual-builder'),
										"boxed" 		=> __('Boxed','visual-builder'),
 		  							)	
	];	
	
	
	$option['{{ID}}box_start']=
	[
 		"type"					=> "start",
		"or_fold"				=> array('boxed'=>'{{ID}}box'),

	];	
		
	foreach (vb_repsonsive_array() as $id =>$responsive) {
	 
		$option['{{ID}}padding'.$id]=
		[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "multi_options" ,
			"name_bottom"			=> true,
			"side_full_width"		=> true,
			"flex"		 			=> true,
			"number_set"		 			=> true,
			"responsive"			=>	$responsive,
 			"options"				=>  !empty($return)?vb_padding_options([],true):'padding',
 
		];  	
 	}
	
   	$option['{{ID}}box_hover']=
	[	
 		"type"					=> "hover",
		"preview"				=> 	true,
  		"options"				=>  array( 
										'normal'	=> __('Normal','visual-builder'),		
										'hover'		=> __('Hover','visual-builder'),		
  									),	
	];	
	
 
 	foreach (vb_hover_array() as $id =>$hover) {
 
	 
		$option['{{ID}}'.$id.'background']= 
		[
			"name"					=> __('Background Color','visual-builder'),
			"type"					=> "gradient_color",
			"preview"				=> true,
			"or_fold"				=> array($hover	=> '{{ID}}box_hover') ,
		]; 	
	
		$option['{{ID}}'.$id.'border']=
		[
			"name"					=> __('Border','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"side_full_width" 	 		=> true,
			"number_set"				=>true,
			
			"or_fold"				=>	array($hover => '{{ID}}box_hover') ,
 
			"options"				=>  !empty($return)?vb_border_options([],true):'border',
		]; 	
	  
 		
		$option['{{ID}}'.$id.'shadow']= 
		[
			"name"					=> __('Box Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"side_full_width" 	 		=> true,
			"number_set"				=>true,
			
			 "or_fold"				=>	array($hover => '{{ID}}box_hover') ,
 			"options"				=>  !empty($return)?vb_box_shadow_options([],true):'shadow',							
		]; 	
	}
	$option['{{ID}}radius']=
	[
		"name"					=> __('Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"		 		=> true,
		"number_set"				=>true,
		
		"side_full_width"		=> true,
		"name_bottom"			=> true,
		"flex"			 		=> true,
 		"options"				=>  !empty($return)?vb_radius_options([],true):'radius',				
	]; 	
	$option['{{ID}}box_end']=
	[
 		"type"					=> "end",
		"or_fold"				=> array('boxed'=>'{{ID}}box'),

	];		
	
 	$option['{{ID}}style_end']= 
	[
 		"type"					=> "according_end",
	];	
 	$control['text_box_style']=$option;
  	 return !empty($return)?$control['text_box_style']:$control; 

}
} 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Text Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_text_normal_style_options' ) ) {
add_filter('vb_control_options', 'vb_text_normal_style_options');
function vb_text_normal_style_options($control,$return='') {
	
	
 	$option['{{ID}}style_start']= 
	[
		"name"					=>  '{{NAME}}',
		"type"					=> "according_start",
	];	
 	$option['{{ID}}style_heading']= 
	[
		"name"					=>  '{{NAME}}',
		"type"					=> "heading",
 	];	
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
		$option['{{ID}}align'.$id]=
		[ 
			"name"					=> __('Alignment','visual-builder'),
			"type"					=> "choose",
			"preview"				=> true,
			"responsive"			=> $responsive,
 			"options"				=>  !empty($return)?vb_text_align_options([],true):'text_align',
		];
			
		$option['{{ID}}space'.$id]=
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
	}
 
 		$option['{{ID}}color']= 
		[
			"name"					=> __('Text Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
 		]; 
		 
	 
		  
		$option['{{ID}}text_stroke']=
		[
			"name"					=> __('Text Stroke','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"number_set"			=> true,
			"side_full_width"		=> true,
 			"options"				=>  !empty($return)?vb_text_stroke_options([],true):'text_stroke',			

 		]; 
		$option['{{ID}}text_shadow']=
		[
			"name"					=> __('Text Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"number_set"				=>true,
 			"side_full_width"			=> true,
 
			"options"				=>  !empty($return)?vb_text_shadow_options([],true):'text_shadow',			
		]; 
	 
	
  
	
	$option[ '{{ID}}typography']=
	[
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
 		"options"				=>  !empty($return)?vb_typography_options([],true):'typography',			
 
  	];	 
 	$option['{{ID}}style_end']= 
	[
 		"type"					=> "according_end",
	];	
	
	$control['text_normal_style']=$option;
  	 return !empty($return)?$control['text_normal_style']:$control; 

}
}
 
  