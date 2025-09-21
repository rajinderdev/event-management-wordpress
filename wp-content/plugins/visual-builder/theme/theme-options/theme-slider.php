<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Options Global Style 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_slider_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_slider_options');					
function vb_theme_slider_options($option) {
	 
   
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Pagination Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
 	$option['slider_heading']=
	[
		"name"					=> __('Slider','visual-builder'),
		"type"					=> "heading",
		"group"					=>  __('Slider','visual-builder'),
		
   	]; 	
	
	$option['slider_speed']=
	[
		"name"					=> __('Animation Speed','visual-builder'),
 		"placeholder"			=>  '1000',
 		"min"					=>  '0',
		"max"					=>  '10000',
		"step"					=>  '100',
 		"unit"					=>  'ms',
		"range"					=>  'ms',
		"group"					=>  __('Slider','visual-builder'),
 		"type"					=> "number",
   	]; 	 
	
	$option['slider_pause']=
	[
		"name"					=> __('Animation Pause Time','visual-builder'),
 		"placeholder"			=>  '10000',
		"max"					=>  '20000',
		"step"					=>  '100',
 		"unit"					=>  'ms',
 		"min"					=>  '0',
		"range"					=>  'ms',
		"group"					=>  __('Slider','visual-builder'),
 		"type"					=> "number",
   	]; 	   	
   
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Arrow Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/		
 	$option['arrows_heading']=
	[
		"name"					=> __('Arrows','visual-builder'),
		"type"					=> "heading",
		"group"					=>  __('Slider','visual-builder'),
		
   	]; 	
	
	$option["arrows_position"]=
	[
		"name"					=> __('Position','visual-builder'),
		"type"					=> "radio",
		"group"					=>  __('Slider','visual-builder'),
		
 		"options"				=> array( 
 										"tbox"		=>__('in Title Box','visual-builder'),
										"content"		=>__('in Content','visual-builder'),
								),
	];
	$option["arrows_visibility"]=
	[
		"name"					=> __('Visibility','visual-builder'),
  		"type"					=> "radio",
		"group"					=>  __('Slider','visual-builder'),
		
		"options"				=> array( 
										"hover" =>  __('Hover','visual-builder'),
										"fixed" =>  __('Fixed','visual-builder')
								),
	];
	foreach (vb_repsonsive_array() as $id =>$responsive) { 
 		$option['arrows_space'.$id]= 
		[
			"name"					=> __('Space','visual-builder'),
			"type"					=> "size",
			"unit"					=> [''=>'%','px'=>'px','em'=>'em'  ],
			"range"					=>  true,
			"min"					=>  '-200',
			"max"					=>  '200',
			
			"range_px"				=>  true,
			"min_px"				 =>  '-100',
			"max_px"				 =>  '100',
			"step_px"				=>  '1',
			"range_em"				=>  true,
			"min_em"				=>  '-10',
			"max_em"				=>  '10',
			"step_em"				=>  '0.1',
			"group"					=>  __('Slider','visual-builder'),
			"responsive"			=> $responsive,
			"preview"				=>true,
 		];	
			
		$option['arrows_between'.$id]=
		[
			"name"					=> __('Space Between','visual-builder'),
			"type"					=> "number",
			"unit"					=> "px",
			"range"					=> true,
			"max"					=> '100',
			"preview"				=> true,
			"group"					=>  __('Slider','visual-builder'),
			"responsive"			=> $responsive,
 		]; 
		
		$option['arrows_size'.$id]=
		[
			"name"					=> __('Size','visual-builder'),
			"min"					=> "0",
			"max"					=> "100",
			"unit"					=> "px",
			"range"					=> true,
			"preview"				=> true,
			"type"					=> "number",
			"group"					=>  __('Slider','visual-builder'),			
			"responsive"			=> $responsive,
		]; 	
 
		$option['arrows_padding'.$id]=
		[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "multi_options" ,
			"name_bottom"			=> true,
			"side_full_width"		=> true,
			"flex"		 			=> true,
			"number_set"		 			=> true,
			"responsive"			=>	$responsive,
				"group"					=>  __('Slider','visual-builder'),
		
 			"options"				=> vb_padding_options([],true),
			
 					  
		];  			
		
	}
	
	
	
 	$option['arrows_style']=
	[
 		"name"					=>  __('Arrows Color','visual-builder'),
 		"type"					=> "total_control",
		"prefix"				=> 	'arrows_',
		"group"					=>  __('Slider','visual-builder'),
 		"options"				=>  vb_prefix_style_options([],true),
		"remove_options"		 =>  array(
										'arrows_icon_color',
										'arrows_icon_hover_color',
										'arrows_text_shadow',
										'arrows_hover_text_shadow',
										'arrows_text_stroke',
										'arrows_hover_text_stroke'),
  		  
	];				
	 
	 
 	$option['arrows_style']['change_options']['arrows_color']['type']='global_color';	    
 	$option['arrows_style']['change_options']['arrows_hover_color']['type']='global_color';	    
 	$option['arrows_style']['change_options']['arrows_background']['type']='global_color';	
 	$option['arrows_style']['change_options']['arrows_hover_background']['type']='global_color';	
 	$option['arrows_style']['change_options']['arrows_border']['change_options']['color']['type']='global_color';	
 	$option['arrows_style']['change_options']['arrows_hover_border']['change_options']['color']['type']='global_color';	
 	$option['arrows_style']['change_options']['arrows_shadow']['change_options']['color']['type']='global_color';		
 	$option['arrows_style']['change_options']['arrows_hover_shadow']['change_options']['color']['type']='global_color';			 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		pager Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/				 
 	$option['pager_heading']=
	[
		"name"					=> __('Pager','visual-builder'),
		"type"					=> "heading",
		"group"					=>  __('Slider','visual-builder'),
		
   	]; 	
	$option['pager_visibility']=
	[
		"name"					=> __('Pager visibility','visual-builder'),
  		"group"					=>  __('Pager','visual-builder'),
 		"type"					=> "radio",
		"group"					=>  __('Slider','visual-builder'),
		"options"				=> array( 
 										"hover" =>  __('Hover','visual-builder'),
										"fixed" =>  __('Fixed','visual-builder')
									),
  		
  	]; 	  
	
 	$option['pager_position']=
	[
		"name"					=> __('Pager Position','visual-builder'),
  		"type"					=> "radio",
		"group"					=>  __('Slider','visual-builder'),		
 		"options"				=> array( 
 										"top" =>  __('Top','visual-builder'),
										"bottom" =>  __('Bottom','visual-builder')
								),
  		
  	]; 	 
	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
 	$option['pager_space'.$id]= 
		[
			"name"					=> __('Space','visual-builder'),
			"type"					=> "size",
			"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
			"range"					=>  true,
			"max"					=>  '100',
			"range_em"				=>  true,
			"max_em"				=>  '10',
			"step_em"				=>  '0.1',
			"range_%"				=>  true,
			"max_%"					=>  '200',
			"step_%"				=>  '1',
			"group"					=>  __('Slider','visual-builder'),
			"responsive"			=> $responsive,
			"preview"				=>true,
	];	
	}
 	$option['pager_hover']=
	[
 		"type"					=> "hover",
		"preview"				=> 	true,
		"group"					=>  __('Slider','visual-builder'),
		
  		"options"				=>  array( 
										'normal'	=> __('Normal','visual-builder'),		
										'hover'		=> __('Active','visual-builder'),		
  								),	
	];			
 
 	foreach (vb_hover_array() as $id =>$hover) {
 	
		$option['pager_'.$id.'color']= 
		[
			"name"					=> __('Pager Color','visual-builder'),
			"type"					=> "global_color" ,
			"group"					=>  __('Slider','visual-builder'),
			"or_fold"				=> array($hover => 'pager_hover') ,
			
		];		
 		
 	} 
 
	
	return $option;
}
} 