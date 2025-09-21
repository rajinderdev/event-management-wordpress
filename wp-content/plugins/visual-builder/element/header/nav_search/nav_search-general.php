<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Nav Search - General
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	

	$option['position']= 
	[
		"name"					=> __('Search Position','visual-builder'),
   		"type"					=> "radio",
   		"default"				=> vb_header_default('search_position'),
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
  		"default"				=>  vb_header_default('search_icon_type'),
  		"type"					=> "radio",
     	"options"				=> array(
 										"hide" 			=> __('Hide','visual-builder'),
 										"icon"			=> __('Icon','visual-builder'),
  									),
   	];
  
 
 	$option['icon']=
	[
		"name"					=> __('Icon','visual-builder'),
   		"type"					=> "icon",
    	"or_fold"				=>  array("icon"  => "icon_type"),
    ];
	 
  	$option['label_type']=
	[
		"name"					=> __('Label','visual-builder'),
   		"type"					=> "radio",
    	"default"				=> vb_header_default('search_label_type'),
     	"options"				=> array(
 										"hide" 				=> __('Hide','visual-builder'),
 										"text" 				=> __('Text','visual-builder'),
  									),
  	];
 
 	$option['label_text']=
	[
		"name"					=> __('Label Text','visual-builder'),
   		"or_fold"				=>  array("text"  => "label_type"),
    	"type"					=> "text",
    	"input_width"			=> "100%",
    	"placeholder"			=> vb_header_default('search_label_text'),
		
		 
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
  		"default"				=>  vb_header_default('search_sub_type'),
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
    	"default"				=>  vb_header_default('search_sub_heading_text'),
  		"input_width"				=> '100%',
  
	]; 
	
 	$option['sub_heading_icon_type']=
	[
		"name"					=> __('Sub Menu Heading Icon Type','visual-builder'),
  		"default"				=>  '',
  		"type"					=> "radio",
   		"default"				=>  vb_header_default( 'search_icon_type'),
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
	
	
 	$option['sub_type_end']=
	[
   		"type"					=> "end",
  		
	];
	 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Search Form
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
	$option['search_heading']= 
	[
		"name"					=> __('Search Form','visual-builder'),
   		"type"					=> "heading",
  	];		
	$option['search_post_type']= 
	[
		"name"					=> __('Search Post Type','visual-builder'),
   		"type"					=> "radio",
    	"default"			=> vb_header_default('search_post_type'),
  		"options"				=>  array(
 										'all'		=> __('All','visual-builder'), 
										'post'		=> __('Post','visual-builder'), 
 										'product'		=> __('Product','visual-builder'), 
 								),
	];
			
 
			
	$option['search_placeholder']= 
	[
		"name"					=> __('Search Placeholder','visual-builder'),
   		"type"					=> "radio",
    	"default"			=> vb_header_default('search_placeholder'),
   		"options"				=>  array(
 										'hide'		=> __('Hide','visual-builder'), 
 										'show'		=> __('Show','visual-builder'), 
 								),
	];
	
	$option['search_placeholder_text']= 
	[
		"name"					=> __('Search Placeholder Text','visual-builder'),
   		"type"					=> "text",
    	"placeholder"			=> vb_header_default('search_placeholder_text'),
    	"input_width"			=> '100%',
   		"or_fold"					=> array('show' => 'search_placeholder'),
	];
				
	$option['search_category']= 
	[
		"name"					=> __('Select Category','visual-builder'),
   		"type"					=> "radio",
    	"default"				=> vb_header_default('search_category'),
    	"or_fold"				=> array('product'=>'search_post_type'),
  		"options"				=>  array(
 										'hide'		=> __('Hide','visual-builder'), 
 										'show'		=> __('Show','visual-builder'), 
 								),
	];
		
 
	$option['search_category_text']= 
	[
		"name"					=> __('Select Category Text','visual-builder'),
   		"type"					=> "text",
    	"placeholder"			=> vb_header_default('search_category_text'),
    	"input_width"			=> '100%',
   		"or_fold"					=> array('show' => 'search_category'),
  	];
	
	$option['search_button']= 
	[
		"name"					=> __('Search Button','visual-builder'),
   		"type"					=> "radio",
   		"default"				=> vb_header_default('search_button'),
  		"options"				=>  array(
  										'icon'		=> __('Icon','visual-builder'), 
 										'text'		=> __('Text','visual-builder'), 
 								),
  	];
	$option['search_button_icon']=
	[
		"name"					=> __('Search Button Icon','visual-builder'),
   		"type"					=> "icon",
    	"or_fold"				=>  array("icon"  => "search_button"),
    ];
	$option['search_button_text']= 
	[
		"name"					=> __('Search Button Text','visual-builder'),
   		"type"					=> "text",
   		"placeholder"			=> vb_header_default('search_button_text'),
    	"or_fold"				=> array('text'=>'search_button'),
    	"input_width"			=> "100%",
  	];


	$option['search_ajax']= 
	[
		"name"					=> __('Search with AJAX','visual-builder'),
   		"type"					=> "radio",
    	"default"				=> vb_header_default('search_ajax'),
    	"or_fold"				=> array('product'=>'search_post_type'),
  		"options"				=>  array(
 										'hide'		=> __('Hide','visual-builder'), 
 										'show'		=> __('Show','visual-builder'), 
 								),
  	];
 