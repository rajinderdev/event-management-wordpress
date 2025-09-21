<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Blog Commets General
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
	$option['template']=
	[
 		"name"					=>  __('Template','visual-builder'),
  		"type"					=> "radio",
		"options"				=> array(
										""   	=>  __('Visual Builder','visual-builder'),
										"default"   	=>  __('Default','visual-builder'),
 									)
	];	 
	$option['comments_start']=
	[
		"type"					=> "start",
   		"or_unfold"				=> 'template',

	  
  	];
	
	
	$option['tbox_tag']= 
	[ 	
		"name"					=> __('Title Box HTML Tag','visual-builder'),
   		"type"					=> "select",
   		"options"				=> 'html_tag',		
		
   		"or_unfold"				=> 'template',
			
 	];
	
	
 	$option['tbox_icon_type']=
	[
		"name"					=> __('Title Box Icon Type','visual-builder'),
  		"default"				=> vb_element_default('comments_icon_type'),
  		"none"					=> 'none',
  		"type"					=> "radio",
     	"options"				=> array(
 										"none" 			=> __('None','visual-builder'),
 										"icon"			=> __('Icon','visual-builder'),
  									),
   	];
  
  
 	$option['tbox_icon']= 
 	[
		'name'			=> __( 'Title Box Icon', 'visual-builder' ),
		'type'			=> 'icon',
		'or_fold'		=> array('icon'=>'tbox_icon_type'),
	];  	
	 
	
	if(!empty($comments)){
	$option['comments_format']=
	[
		"name"					=> __('Comments Format','visual-builder'),
   		"type"					=> "switcher",
 	  
  	];
	
	 
  	$option['no_comments']=
	[
		"name"					=> __('No Comments','visual-builder'),
   		"type"					=> "text",
    	"placeholder"			=> __('No Comments','visual-builder'),
   		"or_fold"			=> 'comments_format',
   	];
	
  	$option['one_comment']=
	[
		"name"					=> __('1 Comment','visual-builder'),
   		"type"					=> "text",
    	"placeholder"			=> __('1 Comment','visual-builder'),
   		"or_fold"			=> 'comments_format',
   	];
  	$option['comments']=
	[
		"name"					=> __('Comments','visual-builder'),
   		"type"					=> "text",
    	"placeholder"			=> __('% Comments','visual-builder'),
   		"or_fold"			=> 'comments_format',
   	];
	$option['comments_off']=
	[
		"name"					=> __('Comments Off','visual-builder'),
   		"type"					=> "text",
    	"placeholder"			=> __('Comments Off','visual-builder'),
   		"or_fold"			=> 'comments_format',
   	];
	}
	
	if(!empty($reviews)){
	$option['reviews_format']=
	[
		"name"					=> __('Reviews Format','visual-builder'),
   		"type"					=> "switcher",
 	  
  	];
	
	 
  	$option['no_reviews']=
	[
		"name"					=> __('No Reviews','visual-builder'),
   		"type"					=> "text",
    	"placeholder"			=> __('No Reviews','visual-builder'),
   		"or_fold"			=> 'reviews_format',
   	];
	
  	$option['one_review']=
	[
		"name"					=> __('1 Reviews','visual-builder'),
   		"type"					=> "text",
    	"placeholder"			=> __('1 Reviews','visual-builder'),
   		"or_fold"			=> 'reviews_format',
   	];
  	$option['reviews']=
	[
		"name"					=> __('reviews','visual-builder'),
   		"type"					=> "text",
    	"placeholder"			=> __('% Reviews','visual-builder'),
   		"or_fold"			=> 'reviews_format',
   	];
	$option['reviews_off']=
	[
		"name"					=> __('Reviews Off','visual-builder'),
   		"type"					=> "text",
    	"placeholder"			=> __('Reviews Off','visual-builder'),
   		"or_fold"			=> 'reviews_format',
   	];
	}
	
	$option['time_position']=
	[
		"name"					=> __('Time Position','visual-builder'),
   		"type"					=> "select",
  		"options"				=>  array(	
										""			=>__('Default','visual-builder'),
  										"none"	=>__( 'None','visual-builder'),
  										"under"	=>__( 'Under the  Author','visual-builder'),
										"after"	=>__('After Author','visual-builder'),
										"space-between"	=>__('Space Between Author','visual-builder'),
   		) 
  	];
	
	$option['time_format']=
	[
		"name"					=> __('Time Format','visual-builder'),
   		"type"					=> "select",
  		"options"				=>  array(	
										""			=>__('Default','visual-builder'),
  										"time_format"	=>__( 'General Settings WordPress','visual-builder'),
										"time_ago"	=>__('Time ago','visual-builder'),
  		) 
  	];

	
	
	$option['comments_end']=
	[
		"type"					=> "end",
   		"or_unfold"				=> 'template',
 	  
  	];
	 