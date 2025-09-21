<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Nav Social - General
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	
	$option['position']= 
	[
		"name"					=> __('Social Position','visual-builder'),
   		"type"					=> "radio",
   		"default"				=> vb_header_default('social_position'),
  		"options"				=>  array(
  										'fixed'		=> __('Fixed','visual-builder'), 
 										'sub'	=> __('Sub Menu','visual-builder'), 
 								),
   	]; 
 	$option['sub_start']=
	[
   		"type"					=> "start",
   		"or_fold"					=> array('sub'=>'position'),
		
	];
 	$option['icon_type']=
	[
		"name"					=> __('Icon Type','visual-builder'),
  		"default"				=>  vb_header_default('social_icon_type'),
  		"type"					=> "radio",
     	"options"				=> array(
 										"hide" 			=> __('Hide','visual-builder'),
 										"icon"			=> __('Icon','visual-builder'),
  									),
   	];
  
 
 	$option['icon']=
	[
		"name"					=> __('Custom Icon','visual-builder'),
   		"type"					=> "icon",
    	"or_fold"				=>  array("icon"  => "icon_type"),
    ];
	 
  	$option['label_type']=
	[
		"name"					=> __('Label','visual-builder'),
   		"type"					=> "radio",
    	"default"			=> vb_header_default('social_label_type'),
     	"options"				=> array(
 										"hide" 				=> __('Hide','visual-builder'),
 										"text" 				=> __('Text','visual-builder'),
  									),
  	];
 
 	$option['label_text']=
	[
		"name"					=> __('Custom Label Text','visual-builder'),
   		"or_fold"				=>  array("text"  => "label_type"),
    	"type"					=> "text",
    	"input_width"			=> "100%",
    	"placeholder"			=> vb_header_default('social_label_text'),
		
		 
   	];
 	 
	
 
		 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Search Form
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
 
 
	$option['sub_heading']= 
	[
		"name"					=> __('Sub Menu','visual-builder'),
   		"type"					=> "heading",
  	];
 
 	$option['sub_type']= 
	[
		"name"					=> __('Sub Menu Type','visual-builder'),
   		"type"					=> "radio",
  		"default"				=>  vb_header_default('social_sub_type'),
   		"or_fold"				=> array(
  										'desktop'=>'responsive',
 										),
   		"options"				=>  array(
 										'dropdown'			=> __('Dropdown','visual-builder'),	
 										'side'			=> __('Side','visual-builder'),	
  									),
	];
	$option['sub_heading_start']=
	[
   		"type"					=> "start",
    	"or_fold"				=> array(
 										'side'=>'sub_type',
 										'mobile'=>'responsive',
 										),
		
	]; 
 	$option['sub_heading_Text']= 
	[
		"name"					=> __('Sub Menu Heading Text','visual-builder'),
   		"type"					=> "text",
    	"default"				=>  vb_header_default('social_sub_heading_text'),
  		"input_width"				=> '100%',
  
	]; 
	
 	$option['sub_heading_icon_type']=
	[
		"name"					=> __('Sub Menu Heading Icon Type','visual-builder'),
  		"default"				=>  '',
  		"type"					=> "radio",
   		"default"				=>  vb_header_default( 'social_icon_type'),
     	"options"				=> array(
 										"hide" 			=> __('Hide','visual-builder'),
 										"icon"			=> __('Show','visual-builder'),
  									),
   	];
	$option['sub_heading_icon']=
	[
		"name"					=> __('Sub Menu Heading Icon','visual-builder'),
   		"type"					=> "icon",
    		"or_fold"				=>  array("icon"  => "sub_heading_icon_type"),
	];
 	$option['sub_heading_end']=
	[
   		"type"					=> "end",
  		
	];
	
	
 	$option['sub_end']=
	[
   		"type"					=> "end",
  		
	];
 	 