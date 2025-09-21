<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Title Start Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_tbox_wrap_style_options' ) ) {
add_filter('vb_control_options', 'vb_tbox_wrap_style_options');
function vb_tbox_wrap_style_options($control,$return='') {
	
$option['tbox_wrap_style_start']= 
	[
		"name"					=>  __('Title Box Wrapper Style','visual-builder'),
		"type"					=> "according_start",
		"group"					=> __('Style','visual-builder'),
  		
  	];	
	$option['tbox_wrap_style_heading']= 
	[
		"name"					=>  __('Title Box Wrapper Style','visual-builder'),
		"type"					=> "heading",
		"group"					=> __('Style','visual-builder'),
  		
  	];	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
 	$option['tbox_wrap_align'.$id]=
	[ 
		"name"					=> __('Alignment','visual-builder'),
   		"type"					=> "choose",
  		"preview"				=> true,
  		"responsive"			=> $responsive,
  		"options"				=>  array(
				''					=> 'none',		
				'start'				=> 'horizontal-start',		
				'center'			=> 'horizontal-center',
				'end'				=> 'horizontal-end',
				'space-between'		=> 'horizontal-space-between',
		),
		"group"					=> __('Style','visual-builder'),
  	];	
	$option['tbox_wrap_space'.$id]=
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
 		"step_%"				=>  1,
   		"responsive"			=> $responsive,
		"preview"				=>true,
		"group"					=> __('Style','visual-builder'),
		
   	];	
	$option['tbox_wrap_between'.$id]=
	[
			"name"					=> __('Between','visual-builder'),
			"type"					=> "number",
			"preview"				=> true,
			"unit"					=> 'px',
			"responsive"			=> $responsive,
 			"range"					=> true,
			"max"					=> '100',
		"group"					=> __('Style','visual-builder'),

 	];		
	}

 	
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
 		$option['tbox_wrap_padding'.$id]=
		[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "multi_options" ,
			"preview"				=>true,
			"side_full_width"		=>true,
			"name_bottom"		 	=>true,
			"flex"		 			=>true,
			"number_set"			=>true,
			"responsive"			=> $responsive,
  			"options"				=>  !empty($return)?vb_padding_options([],true):'padding',
			"group"					=> __('Style','visual-builder'),
			
		]; 	 
	}
	$option['tbox_wrap_background']=
	[
			"name"					=> __('Background Color','visual-builder'),
			"type"					=> "gradient_color",
			"preview"				=> true,
		"group"					=> __('Style','visual-builder'),
 	]; 
	
 	$option['tbox_wrap_border']= 
	[
		"name"					=> __('Border','visual-builder'),
  		"type"					=> "popover",
		"preview"				=>true,
		"side_full_width" 	 	=>true,
		"number_set"			=>true,
 		"options"				=>  !empty($return)?vb_border_options([],true):'border',
		"group"					=> __('Style','visual-builder'),
							
	]; 	
 	$option['tbox_wrap_border_middle']= 
	[
		"name"					=> __('Border Middle','visual-builder'),
  		"type"					=> "popover",
		"preview"				=>true,
		"side_full_width" 	 	=>true,
		"number_set"			=>true, 
		"options"				=>  !empty($return)?vb_border_mini_options([],true):'border_mini',
		"group"					=> __('Style','visual-builder'),
	]; 		
	
	$option['tbox_wrap_shadow']=
	[
		"name"					=> __('Box Shadow','visual-builder'),
  		"type"					=> "popover",
		"preview"		 		=>true,
		"side_full_width" 	 	=>true,
		"number_set"			=>true,
 		"options"				=>  !empty($return)?vb_box_shadow_options([],true):'shadow',	
		"group"					=> __('Style','visual-builder'),
	]; 	
 
  	$option['tbox_wrap_radius']= 
	[
		"name"					=> __('Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"				 =>true,
		"side_full_width"		 =>true,
		"name_bottom"		 	=>true,
		"flex"		 			=>true,
		"number_set"				=>true,
		"options"				=>  !empty($return)?vb_radius_options([],true):'radius',
		"group"					=> __('Style','visual-builder'),
				
	]; 	
 
	
 
	$option['tbox_wrap_style_end']= 
	[
 		"type"					=> "according_end",
		"group"					=> __('Style','visual-builder'),
   	];	
	
	$control['tbox_wrap_style']=$option;
  	 return !empty($return)?$control['tbox_wrap_style']:$control; 
}
}
 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Title Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_tbox_style_options' ) ) {
add_filter('vb_control_options', 'vb_tbox_style_options');
function vb_tbox_style_options($control,$return='') {
	
	$option['tbox_wrap_style']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
 		"options"				=>  !empty($return)?vb_tbox_wrap_style_options([],true):'tbox_wrap_style',
	 	"remove_options"		=>  array('tbox_wrap_style_heading')
  	];	 
 
 	$or_fold_icon=array('or_fold'=>array('icon'=>'tbox_icon_type'));
	$option['tbox_style']=
	[
 		"name"					=> __('Title Box Style','visual-builder'),		
  		"type"					=> "total_control",
		"preview"				=> 	true,
 		"prefix"				=> 	'tbox_',
 		"group"					=> __('Title Box Style','visual-builder'),		
   		"options"				=>  !empty($return)?vb_button_normal_style_options([],true):'button_normal_style',
		
	 	"remove_options"		=>  array(
		
										'tbox_align',
										'tbox_style_heading',
										'tbox_space',
										'tbox_between',
										'tbox_icon_position',
										
										
 									),
	 	"change_options"		=>  array(
										'tbox_style_start'	=>array('or_fold'=>'tbox_text'),
										'tbox_style_end' =>array('or_fold'=>'tbox_text'),
										'tbox_icon_color' =>$or_fold_icon ,
										'tbox_icon_size' => $or_fold_icon,
										'tbox_icon_size_tablet' => $or_fold_icon,
										'tbox_icon_size_mobile' => $or_fold_icon,
										'tbox_icon_space'		 => $or_fold_icon,
										'tbox_icon_space_tablet' => $or_fold_icon,
										'tbox_icon_space_mobile' => $or_fold_icon
 									)
						 
						 
		];

	$fold_tab_icon=array('or_fold'=>array('icon'=>'tab_icon_type'));

	$option['tab_style']=
	[
 		"name"					=> __('Tabs Style','visual-builder'),		
  		"type"					=> "total_control",
		"preview"				=> 	true,
 		"prefix"				=> 	'tab_',
 		"group"					=> __('Title Box Style','visual-builder'),		
   		"options"				=>  !empty($return)?vb_button_style_options([],true):'button_style',
		
		"remove_options"		=>  array(
		
										'tab_align',
										'tab_style_heading',
										'tab_space',
 										'tab_icon_position',
										'tab_hover'=>array('options')
 									),
		 "change_options"		=>  array(
		 								'tab_style_start'			=>	array('or_fold'=>'tab'),
										'tab_style_end' 			=>	array('or_fold'=>'tab'),
										'tab_hover'				=>	array('options'=> array(
																								'normal'=>__('Normal','visual-builder'),
																								'hover'=>__('Active','visual-builder')
																							)) ,
 										'tab_icon_color'			=>	array('and_fold'=> array('icon'=>'tab_icon_type','normal'=>'tab_hover')),
 										'tab_icon_hover_color'		=>	array('and_fold'=> array('icon'=>'tab_icon_type','hover'=>'tab_hover')),
 										'tab_icon_size'				=>	$fold_tab_icon,
										'tab_icon_size_tablet'		=>	$fold_tab_icon,
										'tab_icon_size_mobile'		=>	$fold_tab_icon,
										'tab_icon_space'			=>	$fold_tab_icon,
										'tab_icon_space_tablet'		=> 	$fold_tab_icon,
										'tab_icon_space_mobile'		=>	$fold_tab_icon
 									)							
  	];	 
	
 	$or_fold_view_icon=array('or_fold'=>array('icon'=>'view_all_icon_type'));
	$option['view_all_style']=
	[
 		"name"					=> __('View All Style','visual-builder'),		
  		"type"					=> "total_control",
		"preview"				=> 	true,
 		"prefix"				=> 	'view_all_',
 		"group"					=> __('Title Box Style','visual-builder'),		
  		"options"				=>  !empty($return)?vb_button_style_options([],true):'button_style',
	 	"remove_options"		=>  array(	
										'view_all_align',
										'view_all_style_heading',
										'view_all_space',
										'view_all_between',
										'view_all_icon_position',
							 
 									),
		 "change_options"		=>  array(
										'view_all_style_start'			=>array('or_fold'=>'view_all'),
										'view_all_style_end' 			=>array('or_fold'=>'view_all'),
  										'view_all_icon_color'			=>	array('and_fold'=> array('icon'=>'view_all_icon_type','normal'=>'view_all_hover')),
 										'view_all_icon_hover_color'		=>	array('and_fold'=> array('icon'=>'view_all_icon_type','hover'=>'view_all_hover')),
 										'view_all_icon_size'			=>	$or_fold_view_icon,
										'view_all_icon_size_tablet'		=>	$or_fold_view_icon,
										'view_all_icon_size_mobile'		=>	$or_fold_view_icon,
										'view_all_icon_space'			=>	$or_fold_view_icon,
										'view_all_icon_space_tablet'	=> 	$or_fold_view_icon,
										'view_all_icon_space_mobile'	=>	$or_fold_view_icon
 									)				
 									
  	];	
  
	  	
	
	$control['tbox_style']=$option;
  	 return !empty($return)?$control['tbox_style']:$control; 

}
}
 
 