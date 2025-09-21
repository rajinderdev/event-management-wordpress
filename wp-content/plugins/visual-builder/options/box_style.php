<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Text Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
  if( ! function_exists( 'vb_item_style_options' ) ) {
add_filter('vb_control_options', 'vb_item_style_options');
function vb_item_style_options($control,$return='') {
	
	
 	$option['{{ID}}item_style_start']= 
	[
		"name"					=>  '{{NAME}}',
		"type"					=> "according_start",
	];	
 	$option['{{ID}}item_style_heading']= 
	[
		"name"					=>  '{{NAME}}',
		"type"					=> "heading",
 	];	
	$option['{{ID}}between']=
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
 	]; 
 
	$option['{{ID}}between_border']=
	[
 		"name"					=>  __('Between Border','visual-builder'),
  		"type"					=> "popover",
		"preview"				=> 	true,
		"side_full_width"		=> 	true,
 		"options"				=>  !empty($return)?vb_border_mini_options([],$return):'border_mini',
  	];	
	  
	$option['{{ID}}item_box']=
	[
		"name"					=> __('Item Box Style','visual-builder'),
 		"type"					=> "radio",
  		"default"				=> '',
		"preview"				=> 	true,
  		"options"				=> array(
  										""			=> __('Default','visual-builder'),
  										"none"			=> __('None','visual-builder'),
										"boxed" 		=> __('Boxed','visual-builder'),
 		  							)	
	];	
	
	
	$option['{{ID}}item_box_start']=
	[
 		"type"					=> "start",
		"or_fold"				=> array('boxed'=>'{{ID}}item_box','boxed-2'=>'{{ID}}item_box','boxed-3'=>'{{ID}}item_box'),

	];	
		
	foreach (vb_repsonsive_array() as $id =>$responsive) {
	 
		$option['{{ID}}item_padding'.$id]=
		[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "multi_options" ,
			"name_bottom"			=> true,
			"side_full_width"		=> true,
			"flex"		 			=> true,
			"number_set"		 	=> true,
			"responsive"			=>	$responsive,
 
			"options"				=>  !empty($return)?vb_padding_options([],$return):'padding',

		];  
	 	
 	}
	
   	$option['{{ID}}item_hover']=
	[	
 		"type"					=> "hover",
		"preview"				=> 	true,
  		"options"				=>  array( 
										'normal'	=> __('Normal','visual-builder'),		
										'hover'		=> __('Hover','visual-builder'),		
  									),	
	];	
	
 
 	foreach (vb_hover_array() as $id =>$hover) {
		 
		
 		$option['{{ID}}item_'.$id.'background']= 
		[
			"name"					=> __('Background Color','visual-builder'),
			"type"					=> "gradient_color",
			"preview"				=> true,
			"or_fold"				=> array($hover	=> '{{ID}}item_hover') ,
		]; 	
	 
	
		$option['{{ID}}item_'.$id.'border']= 
		[
			"name"					=> __('Border','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"side_full_width" 	 		=> true,
			"number_set"				=>true,
			
			"or_fold"				=>	array($hover => '{{ID}}item_hover') ,

			"options"				=>  !empty($return)?vb_border_options([],$return):'border',
					
		]; 	
	  
 		
		$option['{{ID}}item_'.$id.'shadow']= 
		[
			"name"					=> __('Box Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"side_full_width" 	 		=> true,
			"number_set"				=>true,
			
			 "or_fold"				=>	array($hover => '{{ID}}item_hover') ,

			"options"				=>  !empty($return)?vb_box_shadow_options([],$return):'shadow',					
		]; 	


	 		
		
	} 
		
	
	
	$option['{{ID}}item_transition']= 
	[
		"name"					=> __('Transition Duration','visual-builder'),
		"type"					=> "number" ,
		"range"					=> true,
		"min"					=> '0',
		"max"					=> '3000',
		"unit"					=> 'ms',
		"step"					=> '100',
		"preview"					=> true,
  	     "or_fold"				=>	array('hover' => '{{ID}}item_hover') ,
 	]; 	
 
  	$option['{{ID}}item_radius']=
	[
		"name"					=> __('Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"		 		=> true,
		"number_set"				=>true,
		
		"side_full_width"		=> true,
		"name_bottom"			=> true,
		"flex"			 		=> true,

		"options"				=>  !empty($return)?vb_radius_options([],$return):'radius',
						
	]; 	
	 
  
	$option['{{ID}}item_box_end']=
	[
  		"type"					=> "end",
  		"or_fold"				=> array('boxed'=>'{{ID}}item_box'),
	];		
 
	
	$option['{{ID}}item_style_end']= 
	[
 		"type"					=> "according_end",
   	];	
	
	
	$control['item_style']=$option;
  	 return !empty($return)?$control['item_style']:$control; 

}
 }



/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Text Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_box_normal_style_options' ) ) {
add_filter('vb_control_options', 'vb_box_normal_style_options');
function vb_box_normal_style_options($control,$return='') {
	
	
 	$option['{{ID}}box_style_start']= 
	[
		"name"					=>  '{{NAME}}',
		"type"					=> "according_start",
	];	
 	$option['{{ID}}box_style_heading']= 
	[
		"name"					=>  '{{NAME}}',
		"type"					=> "heading",
 	];	
	$option['{{ID}}box']=
	[
		"name"					=> '{{NAME}}',
 		"type"					=> "radio",
  		"default"				=> '',
		"preview"				=> 	true,
  		"options"				=> array(
  										""			=> __('Default','visual-builder'),
  										"none"			=> __('None','visual-builder'),
										"boxed" 		=> __('Boxed','visual-builder'),
 		  							)	
	];	
	
 	$option['{{ID}}box_start']=
	[
 		"type"					=> "start",
		"or_fold"				=> array('boxed'=>'{{ID}}box','boxed-content'=>'{{ID}}box'),

	];	
		
	foreach (vb_repsonsive_array() as $id =>$responsive) {
	 
		$option['{{ID}}box_padding'.$id]=
		[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "multi_options" ,
			"name_bottom"			=> true,
			"side_full_width"		=> true,
			"flex"		 			=> true,
			"number_set"		 			=> true,
			"responsive"			=>	$responsive,


			"options"				=>  !empty($return)?vb_padding_options([],$return):'padding',
 					  
		];  	
 
		
 	}

		$option['{{ID}}box_background']= 
		[
			"name"					=> __('Background Color','visual-builder'),
			"type"					=> "gradient_color",
			"preview"				=> true,
		]; 	
	
		$option['{{ID}}box_border']=
		[
			"name"					=> __('Border','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"side_full_width" 	 	=> true,
			"number_set"			=>true,
 			"options"				=>  !empty($return)?vb_border_options([],$return):'border',
		]; 	
	  
	  
	  
 		
		$option['{{ID}}box_shadow']= 
		[
			"name"					=> __('Box Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"side_full_width" 	 	=> true,
			"number_set"			=>true,
  			"options"				=>  !empty($return)?vb_box_shadow_options([],$return):'shadow',
		]; 	
 
		$option['{{ID}}box_radius']=
		[
			"name"					=> __('Border Radius','visual-builder'),
			"type"					=> "multi_options",
			"preview"		 		=> true,
			"number_set"				=>true,
			
			"side_full_width"		=> true,
			"name_bottom"			=> true,
			"flex"			 		=> true,
   			"options"				=>  !empty($return)?vb_radius_options([],$return):'radius',
		]; 	
 
	
	$option['{{ID}}box_end']=
	[
  		"type"					=> "end",
 	];		
	$option['{{ID}}box_style_end']= 
	[
 		"type"					=> "according_end",
   	];	
	$control['box_normal_style']=$option;
  	 return !empty($return)?$control['box_normal_style']:$control; 

}
} 

