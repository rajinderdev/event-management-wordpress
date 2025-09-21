<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Image Style Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_image_style_options' ) ) {
add_filter('vb_control_options', 'vb_image_style_options');
function vb_image_style_options($control,$return='') {
	
	$option['{{ID}}image_style_start']= 
	[
		"name"					=>  '{{NAME}}',
		"type"					=> "according_start",
 		
  	];	
	
	$option['{{ID}}image_style_heading']=
	[
  		"name"					=> '{{NAME}}',
  		"type"					=> "heading",
     ];	 
   
 	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
 
  	$option['{{ID}}image_space'.$id]=
	[
		"name"					=> __('Image Space','visual-builder'),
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
  		
 	$option['{{ID}}image_align'.$id]=
	[ 
		"name"					=> __('Alignment','visual-builder'),
   		"type"					=> "choose",
  		"preview"				=> true,
  		"responsive"			=> $responsive,
   		"group"					=> __('Image','visual-builder'),
 		"options"				=>  !empty($return)?vb_align_options([],true):'align',
  	];			
  	$option['{{ID}}image_width'.$id]=
	[
		"name"					=> __('Width','visual-builder'),
   		"type"					=> "size",
		"unit"					=> array(''=>'%','px'=>'px'),
		"range"					=> true,
		"max"					=> '100',
		"range_px"				=> true,
		"max_px"				=> '1500',
  		"responsive"			=> $responsive,
  		"preview"				=> true,
   	];
	$option['{{ID}}image_max_width'.$id]=
	[
		"name"					=> __('Max Width','visual-builder'),
   		"type"					=> "size",
		"unit"					=> array(''=>'%','px'=>'px'),
		"range"					=> true,
		"max"					=> '100',
		"range_px"				=> true,
		"max_px"				=> '1500',
   		"preview"				=> true,
  		"responsive"			=> $responsive,
  		"group"					=>  __('Image Style','visual-builder'),
  	];
	
 
	
  
 	}	
	
	$option['{{ID}}image_stretch']=
	[
		"name"					=> __('Image Stretch','visual-builder'),
   		"type"					=> "radio",
		"default"				=> 	'',
  		"preview"		 		=> true,
		
   		"options"				=> 	array(
										''=>__('Default','visual-builder'),
										'auto'=>__('Auto','visual-builder'),
										'height'=>__('Height','visual-builder'),
										'ratio'=>__('Ratio','visual-builder'),
									),
   		"group"					=> __('Image','visual-builder'),
    	 
 	];
	
	
	
	foreach (vb_repsonsive_array() as $id =>$responsive) { 
 
  	$option['{{ID}}image_height'.$id]=
	[
		"name"					=> __('Height','visual-builder'),
   		"type"					=> "number",
		"unit"					=> 'px',
		"range"					=> true,
		"max"					=> '1000',
   		"preview"				=> true,
   		"or_fold"				=> array('height'=>'{{ID}}image_stretch'),
  		"responsive"			=> $responsive,
   		"group"					=> __('Image','visual-builder'),
  	];	

			 
	
	$option['{{ID}}image_ratio'.$id]=
	[
		"name"					=> __('Image Ratio','visual-builder'),
   		"type"					=> "number",
   		"preview"				=> 	true,
 		"or_fold"				=>  array('ratio'=>'{{ID}}image_stretch'),
  		"range"					=> true, 
  		"max"					=> '2', 
		"step"					=> '0.01',
  		"responsive"			=> $responsive,
		
		"group"					=> __('Image','visual-builder'),
  	];				  
	}
 	$option['{{ID}}object_fit']=[
		"name"					=> __('Object Fit','visual-builder'),
		"type"					=> "select" ,
		"preview"				=> 	true,
 		"or_fold"				=>  array(
										'height'=>'{{ID}}image_stretch',
										'ratio'=>'{{ID}}image_stretch'
									),
 		"options"				=>  array(
										''			=>	__('Default','visual-builder'),
										'fill'			=>	__('Fill','visual-builder'),
										'cover'			=>	__('Cover','visual-builder'),
										'contain'			=>	__('Contain','visual-builder'),
 									),
						
											 
  
	]; 	
	
 
 	$option['{{ID}}object_position']=[ 
		"name"					=> __('Object Fit Position','visual-builder'),
		"type"					=> "select" ,
		"preview"				=> 	true,
 		"or_fold"				=> array('cover'=>'{{ID}}object_fit'),
 		"options"				=>  !empty($return)?vb_object_position_options([],true):'object_position',
 	]; 	
	
 
  	$option['{{ID}}image_hover']=
	[
 		"type"					=> "hover",
		"preview"				=> 	true,
 		"options"				=>  array( 
										'normal'	=> __('Normal','visual-builder'),		
										'hover'		=> __('Hover','visual-builder'),		
  									),	
	];				
		
	
 	foreach (vb_hover_array() as $id =>$hover) {
		$option['{{ID}}image_'.$id.'opacity']=[
			"name"					=> __(' Opacity','visual-builder'),
			"type"					=> "number" ,
			"or_fold"				=> array($hover => '{{ID}}image_hover') ,
			"preview"				=> true,
			"range"					=> true,
			"min"					=>'0',
			"max"					=> '1',
			"step"					=> '0.01',
	  
		]; 	 
		$option['{{ID}}image_'.$id.'background']=
		[
			"name"					=> __('Background Overly','visual-builder'),
			"type"					=> "gradient_color",
			"preview"				=> true, 
			"or_fold"				=> array($hover => '{{ID}}image_hover') ,
 		]; 		
		$option['{{ID}}image_'.$id.'border']=
		[
			"name"					=> __('Border','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"number_set"		 		=> true,
			
			"side_full_width" 	 		=> true,
			"or_fold"				=> array($hover => '{{ID}}image_hover') ,
  			"options"				=>  !empty($return)?vb_border_options([],true):'border',
		]; 	 
		
		$option['{{ID}}image_'.$id.'shadow']=
		[
			"name"					=> __('Box Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"		 		=> true,
			"number_set"		 		=> true,
			"side_full_width" 	 		=> true,
			 "or_fold"				=> array($hover => '{{ID}}image_hover') ,
 			"options"				=>  !empty($return)?vb_box_shadow_options([],true):'shadow',
		]; 	
	}
	

	$option['{{ID}}image_transition']= array( 
		"name"					=> __('Transition Duration','visual-builder'),
		"type"					=> "number" ,
		"range"					=> true,
		"min"					=> '0',
		"max"					=> '3000',
		"unit"					=> 'ms',
		"step"					=> '100',	
		"or_fold"				=>	array( 'hover' => '{{ID}}image_hover') ,
 	); 	
	 
  	$option['{{ID}}image_radius']= array( 
		"name"					=> __('Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"				=> true,
		"side_full_width"		=> true,
		"name_bottom"			=> true,
		"flex"		 		=> true,
		"number_set"		 		=> true,
		"options"				=>  !empty($return)?vb_radius_options([],true):'radius',
 	); 	
	
	$option['{{ID}}image_style_end']= 
	[
 		"type"					=> "according_end",
 		
  	];	
  
	$control['image_style']=$option;
	 return !empty($return)?$control['image_style']:$control; 

}
}

/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Image Style Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_image_mini_style_options' ) ) {
add_filter('vb_control_options', 'vb_image_mini_style_options');
function vb_image_mini_style_options($control,$return='') {
	
	  	$option['image_hover']=
	[
 		"type"					=> "hover",
		"preview"				=> 	true,
 		"options"				=>  array( 
										'normal'	=> __('Normal','visual-builder'),		
										'hover'		=> __('Hover','visual-builder'),		
  									),	
	];				
		
	
 	foreach (vb_hover_array() as $id =>$hover) {
		$option['image_'.$id.'opacity']=[
			"name"					=> __(' Opacity','visual-builder'),
			"type"					=> "number" ,
			"or_fold"				=> array($hover => 'image_hover') ,
			"preview"				=> true,
			"range"					=> true,
			"min"					=>'0',
			"max"					=> '1',
			"step"					=> '0.01',
	  
		]; 	 
		$option['image_'.$id.'background']=
		[
			"name"					=> __('Background Overly','visual-builder'),
			"type"					=> "gradient_color",
			"preview"				=> true, 
			"or_fold"				=> array($hover => 'image_hover') ,
 		]; 	
		$option['image_'.$id.'border']=
		[
			"name"					=> __('Border','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"number_set"		 		=> true,
			
			"side_full_width" 	 		=> true,
			"or_fold"				=> array($hover => 'image_hover') ,
  			"options"				=>  !empty($return)?vb_border_options([],true):'border',
		]; 	 
		
		$option['image_'.$id.'shadow']=
		[
			"name"					=> __('Box Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"		 		=> true,
			"number_set"		 		=> true,
			"side_full_width" 	 		=> true,
			 "or_fold"				=> array($hover => 'image_hover') ,
 			"options"				=>  !empty($return)?vb_box_shadow_options([],true):'shadow',
		]; 	
	}
	

	$option['image_transition']= array( 
		"name"					=> __('Transition Duration','visual-builder'),
		"type"					=> "number" ,
		"range"					=> true,
		"min"					=> '0',
		"max"					=> '3000',
		"unit"					=> 'ms',
		"step"					=> '100',	
		"or_fold"				=>	array( 'hover' => 'image_hover') ,
 	); 	
	 
  	$option['image_radius']= array( 
		"name"					=> __('Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"				=> true,
		"side_full_width"		=> true,
		"name_bottom"			=> true,
		"flex"		 		=> true,
		"number_set"		 		=> true,
		"options"				=>  !empty($return)?vb_radius_options([],true):'radius',
 	); 	
  
	$control['image_mini_style']=$option;
	 return !empty($return)?$control['image_mini_style']:$control; 

	
	
	
}
}