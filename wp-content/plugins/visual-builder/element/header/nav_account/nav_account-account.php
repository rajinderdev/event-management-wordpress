<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																	Nav Account - Account
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$option['account_icon_type']=
	[
		"name"					=> __('Account Icon Type','visual-builder'),
  		"default"				=>  vb_header_default('account_icon_type'),
  		"type"					=> "radio",
  		"group"					=>  __('Account','visual-builder'),
      	"options"				=> array(
 										"hide" 			=> __('Hide','visual-builder'),
 										"icon"			=> __('Icon','visual-builder'),
  									),
   	];
  
 
 	$option['account_icon']=
	[
		"name"					=> __('Account Icon','visual-builder'),
  		"type"					=> "icon",
   		"or_fold"				=>  array("icon"  => "account_icon_type"),
 		"group"					=>  __('Account','visual-builder'),
   	];
	
 
  
  	$option['account_label_type']=
	[
		"name"					=> __('Account Label','visual-builder'),
   		"type"					=> "radio",
  		"default"				=>  vb_header_default('account_label_type'),
 		"group"					=>  __('Account','visual-builder'),
    	"options"				=> array(
 										"hide" 				=> __('Hide','visual-builder'),
										"user" 				=> __('User Name','visual-builder'),
										"text" 				=> __('Custom Text','visual-builder'),
  										"shortcode"			=> __('Shortcode','visual-builder'),
 									),
  	];
 
 	$option['account_label_text']=
	[
		"name"					=> __('Account Label Text','visual-builder'),
  		"placeholder"			=>  vb_header_default('account_label_text'),
     	"type"					=> "text",
    	"input_width"			=> "100%",
   		"or_fold"				=>  array("text"  => "account_label_type"),
 		"group"					=>  __('Account','visual-builder'),
   	];
 	$option['account_label_shortcode']=
	[
		"name"					=> __('Account Label Shortcode','visual-builder'),
   		"type"					=> "text",
    	"input_width"			=> "100%",
   		"or_fold"				=>  array("shortcode"  => "account_label_type"),
 		"group"					=>  __('Account','visual-builder'),
   	];
	
	
  	$option['account_description_type']=
	[
		"name"					=> __('Account Description','visual-builder'),
		"type"					=> "radio",
 		"group"					=>  __('Account','visual-builder'),
  		"default"				=>  vb_header_default('account_description_type'),
    	"options"				=> array(
 										"hide" 				=> __('Hide','visual-builder'),
										"user" 				=> __('User Name','visual-builder'),
										"text" 				=> __('Custom Text','visual-builder'),
  										"shortcode"			=> __('Shortcode','visual-builder'),
 									),
  	];
 
 	$option['account_description_text']=
	[
		"name"					=> __('Account Description Text','visual-builder'),
  		"placeholder"			=>  vb_header_default('account_description_text'),
   		"type"					=> "text",
   		"input_width"			=> "100%",
   		"or_fold"				=>  array("text"  => "account_description_type"),
 		"group"					=>  __('Account','visual-builder'),
  	];
  
 	$option['account_description_shortcode']=
	[
		"name"					=> __('Account Description Shortcode','visual-builder'),
   		"type"					=> "text",
   		"or_fold"				=>  array("shortcode"  => "account_description_type"),
 		"group"					=>  __('Account','visual-builder'),
  	];
 	$option['account_pointer']=
	[
		"name"					=> __('Account Pointer','visual-builder'),
   		"type"					=> "radio",
  		"default"			=>  vb_header_default('account_pointer'),
     	"options"				=> array(
										"hide" 			=> __('Hide','visual-builder'),
 										"show"			=> __('Show','visual-builder'),
  									),
 		"group"					=>  __('Account','visual-builder'),
  	];	
	
	$option['account_link_to']=
	[
		"name"					=> __('Account Link','visual-builder'),
   		"type"					=> "radio",
   		"default"				=> "",
  		"default"				=>  vb_header_default('account_link_to'),
      	"options"				=> array(
  										"none"					=> __('None','visual-builder'),
 										"wordpress_profile"		=> __('Wordpress Profile','visual-builder'),
 										"woocommerce_account"	=> __('Woocommerce Account','visual-builder'),
  										"custom"				=> __('Custom Url','visual-builder'),
									),
 		"group"					=>  __('Account','visual-builder'),
 	];
	
   	$option['account_link']=
	[
		"name"					=> __('Account Custom Link','visual-builder'),
   		"type"					=> "url",
   		"placeholder"			=> __('Paste URL or type','visual-builder'),
   		"side_full_width"			=> true,
    	"options"				=> 'url',
   		"or_fold"				=>  array("custom"  => "account_link_to"),
 		"group"					=>  __('Account','visual-builder'),
 	];
 
	$option['account_sub_menu']=
	[
		"name"					=> __('Account Sub Menu','visual-builder'),
   		"type"					=> "radio",
   		"group"					=>  __('Account','visual-builder'),
  		"default"				=>  vb_header_default('account_sub_menu'),
      	"options"				=> array(
  										"none"					=> __('None','visual-builder'),
  										"wordpress_account"		=> __('Wordpress Account','visual-builder'),
 										"woocommerce_account"	=> __('Woocommerce Account','visual-builder'),
 									),
 		
 	];
	
	 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Menu - Heading
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
*************************************************************************************************************************************************************************/
	$option['sub_type_heading']= 
	[
		"name"					=> __('Sub Menu Type','visual-builder'),
   		"type"					=> "heading",
   		"group"					=>  __('Account','visual-builder'),
 	];
 
 	$option['sub_type']= 
	[
		"name"					=> __('Sub Menu Type','visual-builder'),
   		"type"					=> "radio",
  		"default"				=>  vb_header_default('account_sub_type'),
   		"or_fold"				=> array(
  										'desktop'=>'responsive',
 										),
   		"group"					=>  __('Account','visual-builder'),
  		"options"				=>  array(
 										'dropdown'			=> __('Dropdown','visual-builder'),	
 										'side'			=> __('Side','visual-builder'),	
  									),
	];
	$option['sub_heading_start']=
	[
   		"type"					=> "start",
   		"group"					=>  __('Account','visual-builder'),
 		
   		"or_fold"				=> array(
 										'side'=>'sub_type',
 										'mobile'=>'responsive',
 										),
		
	];
 

 	$option['sub_heading_text']= 
	[
		"name"					=> __('Sub Menu Heading','visual-builder'),
   		"type"					=> "text",
   		"group"					=>  __('Account','visual-builder'),
   		"placeholder"				=>  vb_header_default('account_sub_heading'),
  		"input_width"				=> '100%',
  
	]; 
	
 	$option['sub_heading_icon_type']=
	[
		"name"					=> __('Sub Menu Heading Icon Type','visual-builder'),
  		"default"				=>  '',
  		"type"					=> "radio",
   		"group"					=>  __('Account','visual-builder'),
  		"default"				=>  vb_header_default( 'account_icon_type'),
     	"options"				=> array(
 										"hide" 			=> __('Hide','visual-builder'),
 										"icon"			=> __('Show','visual-builder'),
  									),
   	];
	$option['sub_heading_icon']=
	[
		"name"					=> __('Sub Menu Heading Icon','visual-builder'),
   		"type"					=> "icon",
   		"group"					=>  __('Account','visual-builder'),
   		"or_fold"				=>  array("icon"  => "sub_heading_icon_type"),
	];
 	$option['sub_heading_end']=
	[
   		"type"					=> "end",
   		"group"					=>  __('Account','visual-builder'),
 		
	];
	 