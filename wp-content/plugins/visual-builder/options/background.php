<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Background 
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_background_options' ) ) {
 add_filter('vb_control_options', 'vb_background_options');
function vb_background_options($control,$return='') {
 
	$option['color']= 
	[
		"name"					=> __('Background Color','visual-builder'),
 		"type"					=> "color" ,
 
  	];		
	 
 
	$option['type']= 
	[
		"name"					=> __('Background Type','visual-builder'),
   		"type"					=> "radio",
   		"options"				=> array(
										""					=> __('None','visual-builder'),
										"gradient"			=> __('Gradient','visual-builder'),
										"image"				=> __('Image','visual-builder'),
									),
 
  
 	];	
	
	$option['gradient']= 
	[
		"name"					=> __('Background Gradient','visual-builder'),
 		"type"					=> "gradient_color" ,
 		"child_or_fold"			=> array('gradient'=>'type'),
 
  	];		
	 
	$option['image']= 
	[
		"name"						=> __('Background Image','visual-builder'),
   		"type"						=> "image",
  		"child_or_fold"				=> array('image'=>'type'),
 	];	
 
	$option['start']= 
	[ 
   		"type"						=> "start",
		"child_or_fold"				=> 'type',
  	];
	
	$option['repeat']= 
	[ 
		"name"						=> __('Background Repeat','visual-builder'),
  		"type"						=> "select",
		"child_or_fold"				=> 'image',
 		"options"				=>  !empty($return)?vb_background_repeat_options([],true):'background_repeat',		
		
 	];
	
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
		$option['position'.$id]= 
		[
			"name"					=> __('Background Position','visual-builder'),
			"type"					=> "select",
			"responsive"			=>	$responsive,
	

		"options"				=>  !empty($return)?vb_background_position_options([],true):'background_position',		
										
		];	
	
	}
	$option['attachment']=
	[
		"name"					=> __('Background Attachment','visual-builder'),
  		"type"					=> "select",
		"child_or_fold"				=> 'image',
     		"options"				=>  !empty($return)?vb_background_attachment_options([],true):'background_attachment',
  	];
	
	
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
		$option['size'.$id]= [
			"name"					=> __('Background Size','visual-builder'),
			"id"					=> "size",
			"type"					=> "select",
			"responsive"			=>	$responsive,
     		"options"				=>  !empty($return)?vb_background_size_options([],true):'background_size',

		];	
		 
	}
 
 
	$option['end']= 
	[ 
   		"type"					=> "end",
   	];
	
 
	$control['background']=$option;
     return $control;
} 
} 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Background 
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_background_mini_options' ) ) {
 add_filter('vb_control_options', 'vb_background_mini_options');
function vb_background_mini_options($control,$return='') {
 
	$option['color']= 
	[
		"name"					=> __('Background Color','visual-builder'),
 		"type"					=> "color" ,
 
  	];		
	 
 
	$option['type']= 
	[
		"name"					=> __('Background Type','visual-builder'),
   		"type"					=> "radio",
   		"options"				=> array(
										""					=> __('None','visual-builder'),
										"gradient"			=> __('Gradient','visual-builder'),
										"image"				=> __('Image','visual-builder'),
									),
   
 	];	
	
	$option['gradient']= 
	[
		"name"					=> __('Background Gradient','visual-builder'),
 		"type"					=> "gradient_color" ,
 		"child_or_fold"			=> array('gradient'=>'type'),
 
  	];		
	 
	$option['image']= 
	[
		"name"						=> __('Background Image','visual-builder'),
   		"type"						=> "image",
 		"child_or_fold"				=> array('image'=>'type'),
 	];	
 
	$option['start']= 
	[ 
   		"type"						=> "start",
		"child_or_fold"				=> 'type',
  	];
	
	$option['repeat']= 
	[ 
		"name"						=> __('Background Repeat','visual-builder'),
  		"type"						=> "select",
		"child_or_fold"				=> 'image',
    		"options"				=>  !empty($return)?vb_background_repeat_options([],true):'background_repeat',
 	];
	
	$option['position']= 
	[
		"name"					=> __('Background Position','visual-builder'),
		"type"					=> "select",
   		"options"				=>  !empty($return)?vb_background_position_options([],true):'background_position',
	];	
	
 	$option['attachment']=
	[
		"name"					=> __('Background Attachment','visual-builder'),
  		"type"					=> "select",
		"child_or_fold"			=> 'image',
  		"options"				=>  !empty($return)?vb_background_attachment_options([],true):'background_attachment',

 	];
	
	
	$option['size']= 
	[
		"name"					=> __('Background Size','visual-builder'),
		"id"					=> "size",
		"type"					=> "select",
 		"options"				=>  !empty($return)?vb_background_size_options([],true):'background_size',
 	];	

 
	$option['end']= 
	[ 
   		"type"					=> "end",
   	];
	
 
	$control['background_mini']=$option;
  	 return !empty($return)?$control['background_mini']:$control; 
} 
}