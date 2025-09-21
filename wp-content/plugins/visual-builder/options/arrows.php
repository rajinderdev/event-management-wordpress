<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Arrows Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_arrows_options' ) ) {
add_filter('vb_control_options', 'vb_arrows_options');
function vb_arrows_options($control,$return='') {
	$option['arrows_start']= 
	[
		"name"					=>  __('Arrows','visual-builder'),
		"type"					=> "according_start",
 		
  	];	
	
	$option['arrows']=
	[
		"name"					=> __('Arrows','visual-builder'),
  		"default"				=> true,
 		"type"					=> "switcher",
 		"default"				=> '1',
 	]; 		
		
	$option['arrows_content_start']= 
	[
   		"or_fold"				=>  'arrows',
 		"type"					=> "start",
 	 ];

	$option["arrows_position"]=
	[
		"name"					=> __('Position','visual-builder'),
		"type"					=> "radio",
 		"options"				=> array( 
										"" 		=>  __('Default','visual-builder'),
										"tbox"		=>__('in Title Box','visual-builder'),
										"content"		=>__('in Content','visual-builder'),
								),
	];
	$option["arrows_visibility"]=
	[
		"name"					=> __('Visibility','visual-builder'),
  		"type"					=> "radio",
		"options"				=> array( 
										"" 		=>  __('Default','visual-builder'),
										"hover" =>  __('Hover','visual-builder'),
										"fixed" =>  __('Fixed','visual-builder')
								),
	];
	if(vb_element_default('arrows_position')==='content'){
		$option['arrows_visibility']['or_fold']=array('empty'=>'arrows_position',"content"=> "arrows_position");
	}
	if(vb_element_default('arrows_position')==='tbox'){
		$option['arrows_visibility']['or_fold']=array("content"=> "arrows_position");
	}
	 		
 		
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
 			"responsive"			=> $responsive,
			"preview"				=>true,
 		];	
			
		$option['arrows_between'.$id]=
		[
			"name"					=> __('Between','visual-builder'),
			"type"					=> "number",
			"unit"					=> "px",
			"range"					=> true,
			"max"					=> '100',
			"preview"				=> true,
 			"responsive"			=> $responsive,
 		]; 
		
		if(vb_element_default('arrows_position')==='content'){
			$option['arrows_space'.$id]['or_fold']=array('empty'=>'arrows_position',"content"=> "arrows_position");
			$option['arrows_between'.$id]['or_fold']=array("tbox"=> "arrows_position");
  		}
		if(vb_element_default('arrows_position')==='tbox'){
			$option['arrows_space'.$id]['or_fold']=array("content"=> "arrows_position");
			$option['arrows_between'.$id]['or_fold']=array('empty'=>'arrows_position',"content"=> "arrows_position");
  		}		
		
		$option['arrows_size'.$id]=
		[
			"name"					=> __('Size','visual-builder'),
			"min"					=> "0",
			"max"					=> "100",
			"unit"					=> "px",
			"range"					=> true,
			"preview"				=> true,
			"type"					=> "number",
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
 			"options"				=>  !empty($return)?vb_padding_options([],true):'padding',
			
 					  
		];  	
	}
  	$option['arrows_style']=
	[
 		"name"					=>  __('Arrows Color','visual-builder'),
 		"type"					=> "total_control",
		"prefix"				=> 	'arrows_',
 		"options"				=>  !empty($return)?vb_prefix_style_options([],true):'prefix_style',
		"remove_options"		 =>  array(
										'arrows_icon_color',
										'arrows_icon_hover_color',
										'arrows_text_shadow',
										'arrows_hover_text_shadow',
										'arrows_text_stroke',
										'arrows_hover_text_stroke'),
  		  
	];				
	 
	$option['arrows_content_end']=
	[
   		"type"					=> "end",
 	]; 		
 
	$option['arrows_end']= 
	[
 		"type"					=> "according_end",
  	];	
	
	
 	$control['arrows']=$option;
  	 return !empty($return)?$control['arrows']:$control; 
	
}
}

 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Thumbnail Arrows Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_thumbnail_arrows_options' ) ) {
add_filter('vb_control_options', 'vb_thumbnail_arrows_options');
function vb_thumbnail_arrows_options($control,$return='') {
	$option['thumbnail_arrows_start']= 
	[
		"name"					=>  __('Thumbnail Arrows','visual-builder'),
		"type"					=> "according_start",
 		
  	];	
	
	$option['thumbnail_arrows']=
	[
		"name"					=> __('Thumbnail Arrows','visual-builder'),
  		"default"				=> true,
 		"type"					=> "switcher",
 		"default"				=> '1',
 	]; 		
		
	$option['thumbnail_arrows_content_start']= 
	[
   		"or_fold"				=>  'thumbnail_arrows',
 		"type"					=> "start",
 	 ];
 
	$option["thumbnail_arrows_visibility"]=
	[
		"name"					=> __('Visibility','visual-builder'),
		"or_unfold"				=> array("content"=> "thumbnail_arrows_position"),
 		"default"				=>  'hover',
		"type"					=> "radio",
		"options"				=> array( 
										"hover" =>  __('Hover','visual-builder'),
										"fixed" =>  __('Fixed','visual-builder')
								),
	];
	 
		
 		
	foreach (vb_repsonsive_array() as $id =>$responsive) {
		
		
 		$option['thumbnail_arrows_space'.$id]= 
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
 			"or_unfold"				=> array("content"=> "thumbnail_arrows_position"),
			"responsive"			=> $responsive,
			"preview"				=>true,
 		];	
			
 
		$option['thumbnail_arrows_size'.$id]=
		[
			"name"					=> __('Size','visual-builder'),
			"min"					=> "0",
			"max"					=> "100",
			"unit"					=> "px",
			"range"					=> true,
			"preview"				=> true,
			"type"					=> "number",
			"responsive"			=> $responsive,
		]; 	
 
		$option['thumbnail_arrows_padding'.$id]=
		[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "multi_options" ,
			"name_bottom"			=> true,
			"side_full_width"		=> true,
			"flex"		 			=> true,
			"number_set"		 			=> true,
			"responsive"			=>	$responsive,
			"options"				=> 'padding' ,
 					  
		];  	
	}
  	$option['thumbnail_arrows_style']=
	[
 		"name"					=>  __('thumbnail_arrows Color','visual-builder'),
 		"type"					=> "total_control",
		"prefix"				=> 	'thumbnail_arrows_',
		"options"				=> 	'prefix_style',
		
		"remove_options"		 =>  array(
										'thumbnail_arrows_icon_color',
										'thumbnail_arrows_icon_hover_color',
										'thumbnail_arrows_text_shadow',
										'thumbnail_arrows_hover_text_shadow',
										'thumbnail_arrows_text_stroke',
										'thumbnail_arrows_hover_text_stroke'),
  		  
	];				
	 
	$option['thumbnail_arrows_content_end']=
	[
   		"type"					=> "end",
 	]; 		
 
	$option['thumbnail_arrows_end']= 
	[
 		"type"					=> "according_end",
  	];	
	
	
 	$control['thumbnail_arrows']=$option;
	return $control;
	
}
}
  