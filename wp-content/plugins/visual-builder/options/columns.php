<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																Columns Layout
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_columns_layout_options' ) ) {
function vb_columns_layout_options($prefix_id='{{ID}}',$prefix_name='{{NAME}}',$prefix_group='{{GROUP}}') {
 
	 
	$url_column = VISUALBUILDER_DIR . '/framework/assets/image/theme-column/';
	$option["{$prefix_id}columns_heading"]= 
	[
		"name"					=> "{$prefix_name}",
		"type"					=> "heading",
		"group"					=> "{$prefix_group}",
   	];	
	
	$option["{$prefix_id}columns"] = 
	[
		"name"					=> esc_html__( 'Columns' ,'visual-builder'),
 		"type" 					=> "radio_image",
 		"column_width"			=> 	 '180px',
		"column_400"			=> 	 '2',
		"column_500"			=> 	 '2',
		"column_700"			=> 	 '3',
		"column_900"			=> 	 '4',
		"column_1200"			=> 	'6',
		"group"					=> "{$prefix_group}",
 		"responsive"			 => 'desktop',
 		"full_width"			 => true,
 		"options"				=> array(
										'main' 				=> $url_column . 'desktop/main.png',
										'main_end' 			=> $url_column . 'desktop/main_end.png',
										'start_main' 		=> $url_column . 'desktop/start_main.png',
										'main_start_end' 	=> $url_column . 'desktop/main_start_end.png', 
										'start_main_end' 	=> $url_column . 'desktop/start_main_end.png',  
										'start_end_main' 	=> $url_column . 'desktop/start_end_main.png',  
									),
 	];


	$option["{$prefix_id}columns_tablet"] = 
	[
		"name"					=> esc_html__( 'Columns' ,'visual-builder'),
 		"type" 					=> "radio_image",
 		"column_width"			=> 	 '180px',
		"column_400"			=> 	 '2',
		"column_500"			=> 	 '2',
		"column_700"			=> 	 '3',
		"column_900"			=> 	 '4',
		"column_1200"			=> 	'6',
		"responsive"			=>	'tablet',
 		"full_width"			=>	true,
		"group"					=> "{$prefix_group}",
  		"value"					=>	array( "{$prefix_id}columns"),
 		"options"				=>	array(
										'' 							=> $url_column . 'tablet/default.png', 
										'main' 						=> $url_column . 'tablet/main.png',
										'main_end' 					=> $url_column . 'tablet/main_end.png',
										'main_start'				=> $url_column . 'tablet/main_start.png',
										'start_main' 				=> $url_column . 'tablet/start_main.png',
										'end_main' 					=> $url_column . 'tablet/end_main.png',
  										'main_fullend' 				=> $url_column . 'tablet/main_fullend.png',  
										'main_fullstart' 			=> $url_column . 'tablet/main_fullstart.png',  
  										'fullend_main' 				=> $url_column . 'tablet/fullend_main.png', 
										'fullstart_main' 			=> $url_column . 'tablet/fullstart_main.png', 
 										'main_fullstart_fullend' 	=> $url_column . 'tablet/main_fullstart_fullend.png', 
										'fullstart_main_fullend' 	=> $url_column . 'tablet/fullstart_main_fullend.png',  
										'fullstart_fullend_main' 	=> $url_column . 'tablet/fullstart_fullend_main.png',  
 										'main_start_end' 			=> $url_column . 'tablet/main_start_end.png', 
										'start_end_main' 			=> $url_column . 'tablet/start_end_main.png', 
									),
				
	];
	
	$option["{$prefix_id}columns_mobile"] = 
	[
		"name"					=> esc_html__( 'Columns' ,'visual-builder'),
 		"type" 					=> "radio_image",
 		"column_width"			=> 	 '180px',
		"column_400"			=> 	 '2',
		"column_500"			=> 	 '2',
		"column_700"			=> 	 '3',
		"column_900"			=> 	 '4',
		"column_1200"			=> 	'6',
		"responsive"			=> 	'mobile',
		"full_width"			=> 	true,
		"group"					=> "{$prefix_group}",
		"value"					=> 	array( "{$prefix_id}columns"),
		"options"				=> array(
										'' 							=> $url_column . 'tablet/default.png', 
										'main' 						=> $url_column . 'tablet/main.png', 
 										'main_fullstart' 			=> $url_column . 'tablet/main_fullstart.png',  
										'main_fullend' 				=> $url_column . 'tablet/main_fullend.png',  
 										'fullstart_main' 			=> $url_column . 'tablet/fullstart_main.png', 
										'fullend_main' 				=> $url_column . 'tablet/fullend_main.png', 
 										'main_fullstart_fullend' 	=> $url_column . 'tablet/main_fullstart_fullend.png', 
										'fullstart_main_fullend' 	=> $url_column . 'tablet/fullstart_main_fullend.png',  
										'fullstart_fullend_main' 	=> $url_column . 'tablet/fullstart_fullend_main.png',  
									),
				
	];	
/*****************************************************************************************************************************************************
															Column Start 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option["{$prefix_id}column_start_start"] = 
	[
  		"or_fold"				=> array(
										"start_main"		=>"{$prefix_id}columns",
										"main_start_end"	=>"{$prefix_id}columns",
										"start_main_end"	=>"{$prefix_id}columns",
										"start_end_main"	=>"{$prefix_id}columns"
 									),
		"group"					=> "{$prefix_group}",
  		"type" 					=> "start",
 	];	
	
 		
	foreach (vb_repsonsive_array() as $id =>$responsive) {
		if($responsive!=='mobile'){
		$option["{$prefix_id}column_start_width{$id}"]=
		[
			"name"					=> __('Sidebar Left Width','visual-builder'),
			"type"					=> "size",
			"unit"					=> array(''=>'%','px'=>'px'),
			"range"					=> true,
			"max"					=> '50',
			"range_px"				=> true,
			"group"					=> "{$prefix_group}",
			"max_px"				=> '800',
			"responsive"			=> $responsive,
 			
		];	
		}
	}
	$option["{$prefix_id}column_start_width_tablet"]['or_fold']=array(
														'main_start'=>"{$prefix_id}columns_tablet",
														'start_main'=>"{$prefix_id}columns_tablet"
													);
	
	
 
	
	$option["{$prefix_id}column_start_end"] = 
	[
		"group"					=> "{$prefix_group}",
  		"type" 					=> "end",
 	];	
/*****************************************************************************************************************************************************
															Column End 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option["{$prefix_id}column_end_start"] = 
	[
  		"or_fold"				=> array(
										'main_end'			=>"{$prefix_id}columns",
										'main_start_end'	=>"{$prefix_id}columns",
										'start_main_end'	=>"{$prefix_id}columns",
										'start_end_main'	=>"{$prefix_id}columns"
 									),
		"group"					=> "{$prefix_group}",

  		"type" 					=> "start",
 	];	
 
	foreach (vb_repsonsive_array() as $id =>$responsive) {
	if($responsive!=='mobile'){
 		$option["{$prefix_id}column_end_width{$id}"]=
		[
			"name"					=> __('Sidebar Right Width','visual-builder'),
			"type"					=> "size",
			"unit"					=> array(''=>'%','px'=>'px'),
			"range"					=> true,
			"max"					=> '50',
			"range_px"				=> true,
			"max_px"				=> '800',
			"group"					=> "{$prefix_group}",
			"responsive"			=> $responsive,
  			
		];	
	}
 	}
	
	$option["{$prefix_id}column_end_width_tablet"]['or_fold']=array(
														'main_end'=>"{$prefix_id}columns_tablet",
														'end_main'=>"{$prefix_id}columns_tablet"
													);	
	$option["{$prefix_id}column_end_end"] = 
	[
		"group"					=> "{$prefix_group}",
   		"type" 					=> "end",
 	];	
  
  
 	$option["{$prefix_id}columns_sticky"] = 
	[
		"name"					=>  __('Sticky Sidebar','visual-builder'),
   		"or_fold"				=> array(
										"main_end"		=>"{$prefix_id}columns",
										"start_main"		=>"{$prefix_id}columns",
										"main_start_end"	=>"{$prefix_id}columns",
										"start_main_end"	=>"{$prefix_id}columns",
										"start_end_main"	=>"{$prefix_id}columns"
 									),
  		"type" 					=> "radio",
		"group"					=> "{$prefix_group}",
  		"none" 					=> "disable",
   		"options" 				=> array(
										'enable'=>  __('Enable','visual-builder'),
										'disable'=>  __('Disable','visual-builder')
									)
 	];	 
  	
	return $option;
}
}