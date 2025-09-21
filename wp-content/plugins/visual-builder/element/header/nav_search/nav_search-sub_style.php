<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Nav Search - Sub Menu Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/			
	$option['tab_group'][__('Sub Menu Style','visual-builder')]=array(
		 'or_fold'	=>	array(
		 					'sub'=>'position',
							'show' =>'search_ajax'

   						 ),
		 
	 );
	
	$option['sub_box_style']=
	[
   		"name"					=>  __('Sub Menu - Box Style','visual-builder'),
  		"type"					=> "total_control",
   		"group"					=>  __('Sub Menu Style','visual-builder'),
  		"prefix"				=> "sub_", 
  		"options"				=> "menu_box_style", 
  		"remove_responsive"		=> true, 		
  		"remove_options"				=> array('sub_box_width'), 
   	];  
	
	$option['sub_heading_style']=
	[
   		"name"					=>  __('Sub Menu - Heading Style','visual-builder'),
  		"type"					=> "total_control",
  		"prefix"				=> "sub_", 
   		"group"					=>  __('Sub Menu Style','visual-builder'),
  		"options"				=> "menu_heading_style", 
  		"remove_responsive"		=> true, 
   		"change_options"		=> array(
										'sub_heading_typography' 		 =>array('remove_responsive' =>true),
  										
									), 	
  	];	
 
	$option['ajax_start']= 
	[
		"name"					=>  __('Ajax Style','visual-builder'),
   		"group"					=>  __('Sub Menu Style','visual-builder'),
 		"type"					=> "according_start",
		"and_fold"					=> array('show' => 'search_ajax', 'product'=>'search_post_type'),
 		
  	];	
 
		
	$option['global_hover']=
	[
 		"type"					=> "hover",
		"preview"				=> true,
   		"group"					=>  __('Sub Menu Style','visual-builder'),
  		"options"				=> array( 
										'normal'					=> __('Normal','visual-builder'),		
										'hover'					=> __('Hover','visual-builder'),		
  									),	
	];	
 	foreach (vb_hover_array() as $id =>$hover) {
		$option['global_link_'.$id.'color']= 
		[
			"name"					=> __('Link Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
   			"group"					=>  __('Sub Menu Style','visual-builder'),
 			"or_fold"				=> array($hover => 'global_hover') ,
		]; 
	
		 
	
	}	
	$option['global_grey_color']= 
	[
		"name"					=> __('Meta Color','visual-builder'),
		"type"					=> "color",
   		"group"					=>  __('Sub Menu Style','visual-builder'),
		"preview"				=> true,
  	];  
 
		
	$option['global_border_color']= 
	[
		"name"					=> __('Border Color','visual-builder'),
		"type"					=> "color",
		"preview"				=> true,
   		"group"					=>  __('Sub Menu Style','visual-builder'),
  	]; 
				
 	
		   
 
	$option['ajax_end']= 
	[
   		"group"					=>  __('Sub Menu Style','visual-builder'),
 		"type"					=> "according_end",
   		"group"					=>  __('Sub Menu Style','visual-builder'),
		"and_fold"					=> array('show' => 'search_ajax', 'product'=>'search_post_type'),
		
  	];	 		
 
 
  
 
 		  