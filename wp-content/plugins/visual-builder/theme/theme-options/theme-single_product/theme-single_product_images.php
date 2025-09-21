<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Single Product Images Options 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
if( ! function_exists( 'vb_theme_single_product_images_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_single_product_images_options');		
function vb_theme_single_product_images_options($option) {
	
	$option['single_product_images_start']= 
	[
		"name"					=>  __('Single Product Images','visual-builder'),
		"type"					=> "according_start",
		"group"					=>  __('Single Product','visual-builder'),
   	];	 
		 
	/*************************************************************************************************************************************************************************
  																Single Product Title
 **************************************************************************************************************************************************************************/	 
  	$option['single_product_images_fallback_image']=
	[
		"name"					=> __('Fallback Featured Image','visual-builder'),
   		"type"					=> "image",
		"group"					=>  __('Single Product','visual-builder'),
   	];	
	
 	$option['single_product_images_image_size']=
	[
		"name"					=> __('Image Size','visual-builder'),
   		"type"					=> "select",
   		"options"				=> 	vb_all_image_sizes([],true),
		"group"					=>  __('Single Product','visual-builder'),
   	];
		
 
 		
 
 	$option['single_product_images_link_to']=
	[
		"name"					=> __('Link','visual-builder'),
   		"type"					=> "radio",
   		"none"				=> "none",
   		"preview"				=> true,
		"group"					=>  __('Single Product','visual-builder'),
     	"options"				=> array(
										"none"			=> __('None','visual-builder'),
										"media"		=> __('Media File','visual-builder'),
 		),
 	];
	
	$option['single_product_images_lightbox']=
	[
		"name"					=> __('Lightbox','visual-builder'),
    	"type"					=> "radio",
		"none"				=> "disable",

		"group"					=>  __('Single Product','visual-builder'),
   		"or_fold"					=> array("media"=>'single_product_images_link_to'),
		'options'			=> array(
								'enable'=> __('Enable','visual-builder'),
								'disable'=> __('Disable','visual-builder'),
								),
		
 	];
	
	
	$option['single_product_images_lightbox_button']=
	[
		"name"				=> __('Lightbox Button','visual-builder'),
    	"type"				=> "radio",
    	"separator"			=> "before",
		"none"				=> "hide",
		'name_bold'			=> true,
		"group"					=>  __('Single Product','visual-builder'),
		'options'			=> array(
								'show'=> __('Show','visual-builder'),
								'hide'=> __('Hide','visual-builder'),
								),
 	];
 		
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 															Zoom
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
	$option['single_product_images_zoomove']=
	[
		"name"				=> __('Zoom and Move','visual-builder'),
    	"type"				=> "radio",
    	"separator"			=> "before",
		'name_bold'			=> true,
		'default'			=> 'show',
		"none"				=> "hide",
		"group"					=>  __('Single Product','visual-builder'),
		'options'			=> array(
								'show'=> __('Show','visual-builder'),
								'hide'=> __('Hide','visual-builder'),
								),
 	];
	
		
	$option['single_product_images_zoomove_size']=
	[
		"name"				=> __('Zoom and Move Size','visual-builder'),
    	"type"				=> "number",
  		'or_fold'			=> array('show'=>'single_product_images_zoomove'),
  		'placeholder'		=> '2',
		"group"					=>  __('Single Product','visual-builder'),
	 
 	];
	

 
 
	$option['single_product_images_layout']=
	[ 
		"name"					=> __('Layout','visual-builder'),
 		"id"					=> "layout",
 		"default"				=>  'horizontal', 
		"type"					=> "radio_image",
		"column_500"			=> "3",
		"column_width_700"		=> "70px",
		"column_width"			=> "100px",
    	"separator"			=> "before",
    	"name_bold"			=> true,
		"group"					=>  __('Single Product','visual-builder'),
    		"options"				=>  array( 
										"normal"				=>  VISUALBUILDER_DIR.'framework/assets/image/slider_normal.png',
										"horizontal"			=>  VISUALBUILDER_DIR.'framework/assets/image/slider_horizontal.png',
 										"vertical-end"				=> VISUALBUILDER_DIR.'framework/assets/image/slider_vertical_end.png',
										"vertical-start"				=> VISUALBUILDER_DIR.'framework/assets/image/slider_vertical_start.png',
 		),	 						
 		
  	]; 
	
	
	$option['single_product_images_arrows']=
	[
		"name"					=> __('Arrows','visual-builder'),
  		"default"				=> true,
 		"type"					=> "radio",
 		"none"					=> "hide",
		"group"					=>  __('Single Product','visual-builder'),
 		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
 	]; 		
 
	$option["single_product_images_arrows_visibility"]=
	[
		"name"					=> __('Visibility','visual-builder'),
		"or_fold"				=> array("show"=> "single_product_images_arrows"),
 		"default"				=>  'hover',
		"type"					=> "radio",
		"group"					=>  __('Single Product','visual-builder'),
		"options"				=> array( 
										"hover" =>  __('Hover','visual-builder'),
										"fixed" =>  __('Fixed','visual-builder')
								),
	];
	 
 
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
 	
	 
  	$option['single_product_images_thumbnail_item'.$id ]=
	[ 
		"name"					=> __('Thumbnail Item','visual-builder'),
		"group"					=>  __('Single Product','visual-builder'),
 		"default"				=>  '5', 
  		"or_fold"				=> array( 
										"horizontal" => "single_product_images_layout" ,
										"vertical-start" => "single_product_images_layout",
										"vertical-end" => "single_product_images_layout"
		),
 		"responsive"			=>  $responsive,
  		"type"					=> "select",
		"options"				=> array(
										'' 				 => __('Default','visual-builder'),
										'1' 				 => '1',
										'2' 				 => '2',
										'3' 				 => '3',
										'4' 				 => '4',
										'5' 				 => '5',
										'6' 				 => '6',
										'7' 				 => '7',
										'8' 				 => '8',
										'9' 				 => '9',
										'10' 				 => '10',
										'11' 				 => '11',
										'12' 				 => '12',
				),						
		
  		
  	]; 	 
	 
	if(empty($id)){
		unset($option['single_product_images_thumbnail_item']['options']['']);	
	}
  
  
	}				
		 
	$option['single_product_images_end']= 
	[
 		"type"					=> "according_end",
		"group"					=>  __('Single Product','visual-builder'),
   	];	
	
	return $option;
}
}
 