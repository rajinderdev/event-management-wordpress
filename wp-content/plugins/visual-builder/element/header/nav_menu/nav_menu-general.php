<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Menu - General
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
*************************************************************************************************************************************************************************/
	$menu = array();
	$menu_obj = wp_get_nav_menus();
	if(!empty($menu_obj) && is_array($menu_obj) ){
 	foreach ($menu_obj as $menu_item) {
		$menu[$menu_item->slug] = $menu_item->name;
	}
	}
 
  	$option['menu']= 
	[
		"name"					=>__('Select Menu','visual-builder'),
   		"type"					=> "select",
  		"default"				=>  vb_header_default('menu'),
   		"options"				=>  $menu,
	];
	
	if(!empty($position)){
	$option['position']= 
	[
		"name"					=> __('Menu Position','visual-builder'),
   		"type"					=> "radio",
   		"default"				=> vb_header_default($id.'_position'),
  		"options"				=>  array(
  										'fixed'		=> __('Fixed','visual-builder'), 
 										'sub'		=> __('Sub Menu','visual-builder'), 
  								),
   	];
	}
	$option['icon_type']=
	[
		"name"					=> __('Icon','visual-builder'),
  		"default"				=>  '',
  		"type"					=> "radio",
  		"default"				=>  vb_header_default($id.'_icon_type'),
     	"options"				=> array(
 										"hide" 			=> __('Hide','visual-builder'),
 										"icon"			=> __('Show','visual-builder'),
  									),
   	];
  
 
 	$option['icon']=
	[
		"name"					=> __('Icon','visual-builder'),
   		"type"					=> "icon",
   		"and_fold"				=>  array(
										"icon"  => "icon_type",
 									),
	];
	if(!empty($position)){
		$option['icon']['and_fold']['sub']='position';
	}
	
	 
  	$option['label_type']=
	[
		"name"					=> __('Label','visual-builder'),
   		"type"					=> "radio",
  		"default"				=>  vb_header_default($id.'_label_type'),
     	"options"				=> array(
 										"hide" 				=> __('Hide','visual-builder'),
 										"text" 				=> __('Show','visual-builder'),
  									),
  	];
  	$option['label_text']=
	[
		"name"					=> __('Label Text','visual-builder'),
    	"and_fold"				=>  array(
										"text"  => "label_type",
 									),		
    	"type"					=> "text",
    	"input_width"			=> "100%",
  		"placeholder"			=>  vb_header_default($id.'_label_text'),
   	];
 	  	 
	if(!empty($position)){
		$option['label_text']['and_fold']['sub']='position';
	}
	
	if(!empty($description)){
	$option['description_type']=
	[
		"name"					=> __('Description','visual-builder'),
   		"type"					=> "radio",
    		"default"				=>  vb_header_default($id.'_description_type'),
     	"options"				=> array(
 										"hide" 				=> __('Hide','visual-builder'), 
										"text" 				=> __('Show','visual-builder'),
  									),
  	];
	
 
	if(!empty($description_text)){
		$option['description_text']=
		[
			"name"					=> __('Description Text','visual-builder'),
			"type"					=> "text",
			"input_width"			=> "100%",		
			"placeholder"			=>  vb_header_default('category_menu_description_text'),
			"and_fold"				=>  array("text"  => "description_type"),
		];
		if(!empty($position)){
			$option['description_text']['and_fold']['sub']='position';
		}	
	}
	}
	$option['pointer']=
	[
		"name"					=> __('Pointer','visual-builder'),
  		"default"				=>  '',
  		"type"					=> "radio",
   		"default"				=>  vb_header_default($id.'_pointer'),
     	"options"				=> array(
 										"hide" 			=> __('Hide','visual-builder'),
 										"show"			=> __('Show','visual-builder'),
  									),
   	];
	if(!empty($homepage)){
	$option['homepage']=
	[
		"name"					=> __('Display Menu in Homepage', 'visual-builder' ),
  		"default"				=>  vb_header_default($id.'_homepage'),
  		"type"					=> "radio",
		
      	"options"				=> array(
 										"hide" 			=> __('Hide','visual-builder'),
 										"show"			=> __('Show','visual-builder'),
  									),
   	];	
	}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Menu - Heading
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
*************************************************************************************************************************************************************************/
	$option['sub_heading']= 
	[
		"name"					=> __('Sub Menu','visual-builder'),
   		"type"					=> "heading",
 	];
	if(!empty($sub_type)){

 	$option['sub_type']= 
	[
		"name"					=> __('Sub Menu Type','visual-builder'),
   		"type"					=> "radio",
  		"default"				=>  vb_header_default($id.'_sub_type'),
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
										'side'	=>'sub_type',
 										'mobile'=>'responsive',
 									),
		
	];
	}

 	$option['sub_heading_text']= 
	[
		"name"					=> __('Sub Menu Heading Text','visual-builder'),
   		"type"					=> "text",
   		"default"				=>  vb_header_default($id.'_sub_heading_text'),
  		"input_width"				=> '100%',
		
  
	]; 
	
 	$option['sub_heading_icon_type']=
	[
		"name"					=> __('Sub Menu Heading Icon Type','visual-builder'),
  		"default"				=>  '',
  		"type"					=> "radio",
  		"default"				=>  vb_header_default($id.'_icon_type'),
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
	if(!empty($sub_type)){
	$option['sub_heading_end']=
	[
   		"type"					=> "end",
 		
	];
	}