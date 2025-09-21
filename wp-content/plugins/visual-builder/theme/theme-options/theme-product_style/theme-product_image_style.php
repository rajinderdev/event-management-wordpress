<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

									Theme Product Image Style Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_image_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_product_image_style_options' );
function vb_theme_product_image_style_options($option) {
	 $option['product_image_style_heading']=
	[
		"name"					=>  __('Product Image Style','visual-builder'),
   		"type"					=> "according_start",
		"group"					=>  __('Products Style','visual-builder'),
    		
	];
	
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
	
  	$option['product_image_width_start'.$id]=
	[
		"name"					=> __('Width in Start and End','visual-builder'),
   		"type"					=> "size",
		"unit"					=> array(''=>'%'),
		"range"					=> true,
		"max"					=> '100',
		"range_px"				=> true,
		"max_px"				=> '1500',
  		"responsive"			=> $responsive,
 		"group"					=>  __('Products Style','visual-builder'),
		
   	];
	$option['product_image_max_width_start'.$id]=
	[
		"name"					=> __('Max Width Start and End','visual-builder'),
   		"type"					=> "size",
		"unit"					=> array(''=>'%'),
		"range"					=> true,
		"max"					=> '100',
		"range_px"				=> true,
		"max_px"				=> '1500',
   		"responsive"			=> $responsive,
		"group"					=>  __('Products Style','visual-builder'),
  	];
	
  	$option['product_image_width_top'.$id]=
	[
		"name"					=> __('Width in Top','visual-builder'),
   		"type"					=> "size",
		"unit"					=> array(''=>'%'),
		"range"					=> true,
		"max"					=> '100',
		"range_px"				=> true,
		"max_px"				=> '1500',
  		"responsive"			=> $responsive,
 		"group"					=>  __('Products Style','visual-builder'),
   	];
	$option['product_image_max_width_top'.$id]=
	[
		"name"					=> __('Max Width Top','visual-builder'),
   		"type"					=> "size",
		"unit"					=> array(''=>'%'),
		"range"					=> true,
		"max"					=> '100',
		"range_px"				=> true,
		"max_px"				=> '1500',
   		"responsive"			=> $responsive,
		"group"					=>  __('Products Style','visual-builder'),
  	];
	}

	$option['product_image_stretch']=
	[
		"name"					=> __('Image Stretch','visual-builder'),
   		"type"					=> "radio",
		"default"				=> 	'',
  		"preview"		 		=> true,
		
   		"options"				=> 	array(
 										'auto'=>__('Auto','visual-builder'),
 										'ratio'=>__('Ratio','visual-builder'),
									),
		"group"					=>  __('Products Style','visual-builder'),
    	 
 	];
	
	
	 
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
	$option['product_image_ratio'.$id]=
	[
		"name"					=> __('Image Ratio','visual-builder'),
   		"type"					=> "number",
    		"range"					=> true, 
  		"max"					=> '2', 
		"step"					=> '0.01',
  		"responsive"			=> $responsive,
 		"group"					=>  __('Products Style','visual-builder'),
  	];				  
	}
 	$option['product_object_fit']=[
		"name"					=> __('Object Fit','visual-builder'),
		"type"					=> "radio" ,
 		"group"					=>  __('Products Style','visual-builder'),
   		"options"				=>  array(
 										'fill'			=>	__('Fill','visual-builder'),
										'cover'			=>	__('Cover','visual-builder'),
										'contain'			=>	__('Contain','visual-builder'),
 									),
						
											 
  
	]; 	
	
 
 	$option['product_object_position']=[ 
		"name"					=> __('Object Fit Position','visual-builder'),
		"type"					=> "select" ,
 		"group"					=>  __('Products Style','visual-builder'),
  		"options"				=>   vb_object_position_options([],true),
 	]; 	
	
 
  	$option['product_image_hover']=
	[
 		"type"					=> "hover",
		"preview"				=> 	true,
 		"group"					=>  __('Products Style','visual-builder'),
 		"options"				=>  array( 
										'normal'	=> __('Normal','visual-builder'),		
										'hover'		=> __('Hover','visual-builder'),		
  									),	
	];				
		
	
 	foreach (vb_hover_array() as $id =>$hover) {
	 
		$option['product_image_'.$id.'background']=
		[
			"name"					=> __('Background Overly','visual-builder'),
			"type"					=> "gradient_color",
			"preview"				=> true, 
 			"group"					=>  __('Products Style','visual-builder'),
			"or_fold"				=> array($hover => 'product_image_hover') ,
 		]; 			
	}
	 $option['product_image_style_end']=
	[
		"type"					=>  'end',
 		"group"					=>  __('Products Style','visual-builder'),
    		
	];	 	

	return $option;
}
}	