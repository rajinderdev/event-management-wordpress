<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

														Theme Single Product Images Style Options
																		
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
if( ! function_exists( 'vb_theme_single_product_images_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_single_product_images_style_options');		
function vb_theme_single_product_images_style_options($option) {
	 $option['single_product_images_style_heading']=
	[
		"name"					=>  __('Single Product Images Style','visual-builder'),
   		"type"					=> "according_start",
 		"group"					=>  __('Single Product Style','visual-builder'),
    		
	];
	
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
	
  	$option['single_product_images_width'.$id]=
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
 		"group"					=>  __('Single Product Style','visual-builder'),
		
   	];
	$option['single_product_images_max_width'.$id]=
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
 		"group"					=>  __('Single Product Style','visual-builder'),
  	];
	
 
	}

	$option['single_product_images_stretch']=
	[
		"name"					=> __('Image Stretch','visual-builder'),
   		"type"					=> "radio",
   		"options"				=> 	array(
  										'auto'=>__('Auto','visual-builder'),
										'height'=>__('Height','visual-builder'),
 										'ratio'=>__('Ratio','visual-builder'),
									),
 		"group"					=>  __('Single Product Style','visual-builder'),
    	 
 	];
	
	
	 
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
 	$option['single_product_images_height'.$id]=
	[
		"name"					=> __('Height','visual-builder'),
   		"type"					=> "number",
		"unit"					=> 'px',
		"range"					=> true,
		"max"					=> '1000',
   		"preview"				=> true,
   		"or_fold"				=> array('height'=>'single_product_images_stretch'),
  		"responsive"			=> $responsive,
 		"group"					=>  __('Single Product Style','visual-builder'),
  	];	

			 
	$option['single_product_images_ratio'.$id]=
	[
		"name"					=> __('Image Ratio','visual-builder'),
   		"type"					=> "number",
    		"range"					=> true, 
  		"max"					=> '2', 
		"step"					=> '0.01',
  		"responsive"			=> $responsive,
   		"or_fold"				=> array('ratio'=>'single_product_images_stretch'),
 		"group"					=>  __('Single Product Style','visual-builder'),
  	];				  
	}
 	$option['single_product_images_object_fit']=[
		"name"					=> __('Object Fit','visual-builder'),
		"type"					=> "radio" ,
 		"group"					=>  __('Single Product Style','visual-builder'),
		"or_unfold"				=> array('auto'=>'single_product_images_stretch'),

   		"options"				=>  array(
  										'fill'			=>	__('Fill','visual-builder'),
										'cover'			=>	__('Cover','visual-builder'),
										'contain'			=>	__('Contain','visual-builder'),
 									),
						
											 
  
	]; 	
	
 
 	$option['single_product_images_object_position']=[ 
		"name"					=> __('Object Fit Position','visual-builder'),
		"type"					=> "select" ,
 		"group"					=>  __('Single Product Style','visual-builder'),
 		"or_fold"				=> array('cover'=>'single_product_images_object_fit'),
  		"options"				=>   vb_object_position_options([],true),
 	]; 	
	
 

	$option['single_product_thumbnail_style_heading']=
	[
		"name"					=> __('Thumbnail','visual-builder'),
 		"group"					=>  __('Single Product Style','visual-builder'),
  		"type"					=> "heading_mini",
  		"name_bold"					=> true,
  		"separator"					=> 'before',
				 

	];	 
   
  
	foreach (vb_repsonsive_array() as $id =>$responsive) { 
 
  		
	$option['single_product_thumbnail_width'.$id]= 
	[
		"name"					=> __('Thumbnail Width','visual-builder'),
		"type"					=> "size",
		"unit"					=> [''=>'px','%'=>'%' ],
		"range"					=>  true,
		"max"					=>  '200',
		"range_%"				=>  true,
		"max_%"					=>  '100',
		"step_%"				=>  '1',
 		"group"					=>  __('Single Product Style','visual-builder'),
		"responsive"			=> $responsive,
		"and_fold"				=> array( 
										"auto" 				=> "single_product_images_stretch" ,
										"vertical-start"	=> "single_product_images_layout" ,
										"vertical-end" 		=> "single_product_images_layout" ,
 		),		
 	]; 	
		 
	
	$option['single_product_thumbnail_ratio'.$id]=
	[
		"name"					=> __('Thumbnail Ratio','visual-builder'),
   		"type"					=> "number",
   		"range"					=> true, 
  		"max"					=> '2', 
		"step"					=> '0.01',
	 	"group"					=>  __('Single Product Style','visual-builder'),
	
   		"and_unfold"			=> array( 
		
										"vertical-start"	=> "single_product_images_layout" ,
										"vertical-end" 			=> "single_product_images_layout" ,
 										"ratio" 			=> "single_product_images_stretch" ,
 		),		
  		"responsive"			=> $responsive,
		
   	];				  
	}
 	$option['single_product_thumbnail_object_fit']=[
		"name"					=> __('Object Fit','visual-builder'),
		"type"					=> "radio" ,
 		"group"					=>  __('Single Product Style','visual-builder'),
		
  		"options"				=>  array(
 										'fill'			=>	__('Fill','visual-builder'),
										'cover'			=>	__('Cover','visual-builder'),
										'contain'			=>	__('Contain','visual-builder'),
 									),
						
											 
  
	]; 	
	
 
 	$option['single_product_thumbnail_object_position']=[ 
		"name"					=> __('Object Fit Position','visual-builder'),
		"type"					=> "select" ,
		"preview"				=> 	true,
 		"group"					=>  __('Single Product Style','visual-builder'),
		
 		"or_fold"				=> array('cover'=>'single_product_thumbnail_object_fit'),
 		"options"				=>  vb_object_position_options([],true),
 	]; 	
		
	 
	 $option['single_product_images_style_end']=
	[
		"type"					=>  'end',
 		"group"					=>  __('Single Product Style','visual-builder'),
    		
	];	 	
	
	return  $option;
}
}


