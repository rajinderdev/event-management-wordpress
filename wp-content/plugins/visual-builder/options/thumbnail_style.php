<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	thumbnail Style Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_thumbnail_style_options' ) ) {
add_filter('vb_control_options', 'vb_thumbnail_style_options');
function vb_thumbnail_style_options($control,$return='') {
	
	$option['thumbnail_style_start']= 
	[
		"name"					=>  __('Thumbnail Style','visual-builder'),
		"type"					=> "according_start",
		'or_fold'			=>	array('horizontal' => 'layout' ,'vertical' => 'layout'),

 		 
  	];	
	
 
	$option['thumbnail_style_heading']=
	[
  		"name"					=>  __('Thumbnail Style','visual-builder'),
  		"type"					=> "heading",
		"preview"				=> 	true,
    	];	 
   
  
	foreach (vb_repsonsive_array() as $id =>$responsive) { 
 
  		
	$option['thumbnail_width'.$id]= 
	[
		"name"					=> __('Thumbnail Width','visual-builder'),
		"type"					=> "size",
		"unit"					=> [''=>'px','%'=>'%' ],
		"range"					=>  true,
		"max"					=>  '200',
		"range_%"				=>  true,
		"max_%"					=>  '100',
		"step_%"				=>  '1',
		"group"					=>  __('Thumbnail Style','visual-builder'),
		"responsive"			=> $responsive,
		"and_fold"				=> array( 
										"auto" 			=> "image_stretch" ,
										"vertical" 		=> "layout" ,
 		),		
 	]; 	
		 
	
	$option['thumbnail_ratio'.$id]=
	[
		"name"					=> __('Thumbnail Ratio','visual-builder'),
   		"type"					=> "number",
   		"range"					=> true, 
  		"max"					=> '2', 
		"step"					=> '0.01',
   		"and_unfold"			=> array( 
		
										"vertical" 			=> "layout" ,
 										"ratio" 			=> "image_stretch" ,
 		),		
  		"responsive"			=> $responsive,
		
   	];				  
	}
 	$option['thumbnail_object_fit']=[
		"name"					=> __('Object Fit','visual-builder'),
		"type"					=> "select" ,
		"preview"				=> 	true,
  		"options"				=>  array(
										''			=>	__('Default','visual-builder'),
										'fill'			=>	__('Fill','visual-builder'),
										'cover'			=>	__('Cover','visual-builder'),
										'contain'			=>	__('Contain','visual-builder'),
 									),
						
											 
  
	]; 	
	
 
 	$option['thumbnail_object_position']=[ 
		"name"					=> __('Object Fit Position','visual-builder'),
		"type"					=> "select" ,
		"preview"				=> 	true,
 		"or_fold"				=> array('cover'=>'thumbnail_object_fit'),
 		"options"			=>  !empty($return)?vb_object_position_options([],true):'object_position',
 	]; 	
	
 
  	$option['thumbnail_hover']=
	[
 		"type"					=> "hover",
		"preview"				=> 	true,
 		"options"				=>  array( 
										'normal'	=> __('Normal','visual-builder'),		
										'hover'		=> __('Active','visual-builder'),		
  									),	
	];				
		
	
 	foreach (vb_hover_array() as $id =>$hover) {
		$option['thumbnail_'.$id.'opacity']=[
			"name"					=> __(' Opacity','visual-builder'),
			"type"					=> "number" ,
			"or_fold"				=> array($hover => 'thumbnail_hover') ,
			"preview"				=> true,
			"range"					=> true,
			"min"					=>'0',
			"max"					=> '1',
			"step"					=> '0.01',
	  
		]; 	 
		$option['thumbnail_'.$id.'background']=
		[
			"name"					=> __('Background Overly','visual-builder'),
			"type"					=> "gradient_color",
			"preview"				=> true, 
			"or_fold"				=> array($hover => 'thumbnail_hover') ,
 		]; 		
		$option['thumbnail_'.$id.'border']=
		[
			"name"					=> __('Border','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"number_set"		 	=> true,
			"side_full_width" 	 	=> true,
			"or_fold"				=> array($hover => 'thumbnail_hover') ,
   			"options"				=>  !empty($return)?vb_border_options([],true):'border',
		]; 	 
		
		$option['thumbnail_'.$id.'shadow']=
		[
			"name"					=> __('Box Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"		 		=> true,
			"number_set"		 	=> true,
			"side_full_width" 	 	=> true,
			 "or_fold"				=> array($hover => 'thumbnail_hover') ,
  			"options"				=>  !empty($return)?vb_box_shadow_options([],true):'shadow',
		]; 	
	}
	

	$option['thumbnail_transition']= array( 
		"name"					=> __('Transition Duration','visual-builder'),
		"type"					=> "number" ,
		"range"					=> true,
		"min"					=> '0',
		"max"					=> '3000',
		"unit"					=> 'ms',
		"step"					=> '100',	
		"or_fold"				=>	array( 'hover' => 'thumbnail_hover') ,
 	); 	
	 
  	$option['thumbnail_radius']= array( 
		"name"					=> __('Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"				=> true,
		"side_full_width"		=> true,
		"name_bottom"			=> true,
		"flex"		 		=> true,
		"number_set"		 		=> true,
 		"options"				=>  !empty($return)?vb_radius_options([],true):'radius',
	); 	
	
	$option['thumbnail_style_end']= 
	[
		"name"					=>  __('thumbnail Style','visual-builder'),
		"type"					=> "according_start",
 		
  	];	
  
	$control['thumbnail_style']=$option;
  	 return !empty($return)?$control['thumbnail_style']:$control; 


}
} 