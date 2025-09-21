<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Icon Style Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_icon_style_options' ) ) {
add_filter('vb_control_options', 'vb_icon_style_options');
function vb_icon_style_options($control,$return='') {
	$option['{{ID}}style_start']= 
	[
		"name"					=> '{{NAME}}',
		"type"					=> "according_start",
 		
  	];	  

	$option['{{ID}}style_heading']=
	[
		"name"					=> '{{NAME}}',
 		"type"					=> "heading",
 		
  		  	
	];	 
 
	foreach (vb_repsonsive_array() as $id =>$responsive) {
		$option['{{ID}}align'.$id]=
		[
			"name"					=> __('Alignment','visual-builder'),
			"type"					=> "choose",
			"preview"				=> true,
			"responsive"			=> $responsive,
			"options"				=>   'align',
			"preview"				=>true,	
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
			"step_%"				=>  '1',
			
			"responsive"			=> $responsive,
			"preview"				=>true,
			
		];	
	 
 		$option['{{ID}}size'.$id]=
		[
			"name"					=>  __('Size','visual-builder'),
			"type"					=> "size",
			"unit"					=> [''=>'px','em'=>'em' ],
			"range"					=> true,
			"max"					=> '200',
			"range_em"				=> true,
			"max_em"				=>  '10',
			"step_em"				=>  '0.1',
			"responsive"			=> $responsive,
			"preview"				=> true,
 		];	
  	}
	$option['{{ID}}hover']=
	[
 		"type"					=> "hover",
		"preview"				=> true,
  		"options"				=> array( 
										'normal'	=> __('Normal','visual-builder'),		
										'hover'	=> __('Hover','visual-builder'),		
  									),	
	];			
	
	foreach (vb_hover_array() as $id =>$hover) {
		
		$option['{{ID}}'.$id.'color']=
		[
			"name"					=> __('Icon Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
			"or_fold"				=> array($hover	=> '{{ID}}hover') ,
		]; 
		  
		$option['{{ID}}'.$id.'text_stroke']=
		[
			"name"					=> __('Text Stroke','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"side_full_width"			=> true,
			"number_set"				=>true,
    		 "options"				=>  !empty($return)?vb_text_stroke_options([],true):'text_stroke',
 			"or_fold"				=> array($hover => '{{ID}}hover') ,
		]; 
		$option['{{ID}}'.$id.'text_shadow']=
		[
			"name"					=> __('Text Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"side_full_width"			=> true,
			"number_set"				=>true,
			
 			"or_fold"				=> array($hover	=> '{{ID}}hover' ) ,
  			"options"				=>  !empty($return)?vb_text_shadow_options([],true):'text_shadow',
		]; 
	
	}
	$option['{{ID}}transition']= array( 
		"name"					=> __('Transition Duration','visual-builder'),
		"type"					=> "number" ,
		"range"					=> true,
		"min"					=> '0',
		"max"					=> '3000',
		"unit"					=> 'ms',
		"step"					=> '100',	
		"preview"				=> true,
 	     "or_fold"				=> array('hover' => '{{ID}}hover') ,
						
	); 	
	
	
 
 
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
  		"id"					=> "icon_box_start",
		"type"					=> "start",
   		"or_fold"				=> array('boxed'=>'{{ID}}box'),

	];	
		
	foreach (vb_repsonsive_array() as $id =>$responsive) {
	 
	$option['{{ID}}padding'.$id]=
	[
		"name"					=> __('Padding','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em' ],
 		"range"					=>  true,
 		"max"					=>  '100',
 		"range_em"				=>  true,
 		"max_em"				=>  '10',
 		"step_em"				=>  '0.1',
		"number_set"				=>true,
		
		"preview"				=> 	true,
  		"responsive"			=> $responsive,
  		"default"					=> '',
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
			"type"					=> "gradient_color" ,
			"preview"		 		=>true,
			"number_set"				=>true,
			
			"or_fold"				=>	array( $hover=> '{{ID}}box_hover') ,
	 
		];			
		
	 
	  
		$option['{{ID}}'.$id.'border']=
		[
			"name"					=> __('Border','visual-builder'),
			"type"					=> "popover",
			"preview"				=>true,
			"side_full_width" 	 		=>true,
			"number_set"				=>true,
		
			"or_fold"				=>	array($hover => '{{ID}}box_hover') ,
			"options"				=>  'border',						
		]; 	
	   
		$option['{{ID}}'.$id.'shadow']=
		[
			"name"					=> __('Box Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"number_set"				=>true,
			
			"side_full_width" 			=> true,
			"or_fold"				=> array($hover => '{{ID}}box_hover') ,
 			"options"				=>  !empty($return)?vb_box_shadow_options([],true):'shadow',
		]; 	
	}
	 
    
  	$option['{{ID}}radius']= 
	[
		"name"					=> __('Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"		 		=> true,
		"side_full_width"		=> true,
		"name_bottom"			=> true,
		"flex"		 		=> true, 
		"number_set"				=>true,
		"options"				=>  !empty($return)?vb_radius_options([],true):'radius',
 	]; 	
	
	$option['{{ID}}box_end']=
	[
  		"id"					=> "icon_box_end",
 		"type"					=> "end",
  		"or_fold"				=> array('boxed'=>'{{ID}}box'),
	];		
	
	$option['{{ID}}style_end']= 
	[
 		"type"					=> "according_end",
 		
  	];	
	$control['icon_style']=$option;
	 return !empty($return)?$control['icon_style']:$control; 

}
}