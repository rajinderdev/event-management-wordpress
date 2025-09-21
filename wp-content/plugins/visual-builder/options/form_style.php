<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Form Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/	
if( ! function_exists( 'vb_form_style_options' ) ) {
add_filter('vb_control_options', 'vb_form_style_options');
function vb_form_style_options($control,$return='') {
	
	
 	$option['form_style_start']= 
	[
		"name"					=> __('Form Style','visual-builder'),
		"type"					=> "according_start",
	];	
 

	foreach (vb_repsonsive_array() as $id =>$responsive) {
		$option['form_space'.$id]= 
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
 			"responsive"			=> $responsive,
			"preview"				=>true,
 		];			
		$option['form_between'.$id]=
		[
				"name"					=> __('Between','visual-builder'),
				"type"					=> "number",
				"preview"				=> true,
				"unit"					=> 'px',
				"responsive"			=> $responsive,
				"range"					=> true,
				"max"					=> '100',
 				
		];	
 
	}
	
	$option['form_hover']=
	[
 		"type"					=> "hover",
		"preview"				=> true,
		"group"					=> __('Form Style','visual-builder') ,
		
  		"options"				=> array( 
										'normal'					=> __('Normal','visual-builder'),		
										'hover'					=> __('Hover','visual-builder'),		
  									),	
	];	
	foreach (vb_hover_array() as $id =>$hover) {
		$option['form_link_'.$id.'color']= 
		[
			"name"					=> __('Link Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
		"group"					=> __('Form Style','visual-builder') ,
 			"or_fold"				=> array($hover => 'form_hover') ,
		]; 
	 
	
	}	
	$option['form_color']= 
	[
		"name"					=> __('Text Color','visual-builder'),
		"type"					=> "color",
		"group"					=> __('Form Style','visual-builder') ,
		
		"preview"				=> true,
  	];  
	$option['form_label_color']=
	[
			"name"					=> __('Label Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
		"group"					=> __('Form Style','visual-builder') ,
			
 	];  
	
	$option['form_highlight_color']=
	[
		"name"					=> __('Highlight Color','visual-builder'),
		"type"					=> "color",
		"preview"				=> true,
		"group"					=> __('Form Style','visual-builder') ,
			
 	];
	$option['form_typography']=
	[
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
		"group"					=> __('Form Style','visual-builder') ,
 		"options"				=>  !empty($return)?vb_typography_options([],true):'typography',
 
  	];	 
	$option['form_label_typography']=
	[
		"name"					=> __('Label Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
		"group"					=> __('Form Style','visual-builder') ,
  		"options"				=>  !empty($return)?vb_typography_options([],true):'typography',
  	];	 
	$option['form_style_end']= 
	[
 		"type"					=> "according_end",
   	];	
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Form Field Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/	
 
 	$option['form_field_style_start']= 
	[
		"name"					=> __('Form Field Style','visual-builder'),
		"type"					=> "according_start",
	];	
 
	foreach (vb_repsonsive_array() as $id =>$responsive) {
	$option['form_field_height'.$id]=
		[
			"name"					=> __('Input Height','visual-builder'),
			"type"					=> "size",
			"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
			"range"					=>  true,
			"max"					=>  '200',
			"range_em"				=>  true,
			"max_em"				=> '10',
			"step_em"				=> '0.1',
			"range_%"				=>  true,
			"max_%"					=>  '200',
			"step_%"				=>  '1',
			"responsive"			=> $responsive,
			"preview"				=> true,
 			
	]; 	 
	$option['form_field_textarea_height'.$id]=
		[
			"name"					=> __('Textarea Height','visual-builder'),
			"type"					=> "size",
			"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
			"range"					=>  true,
			"max"					=>  '500',
			"range_em"				=>  true,
			"max_em"				=> '10',
			"step_em"				=> '0.1',
			"range_%"				=>  true,
			"max_%"					=>  '200',
			"step_%"				=>  '1',
			"responsive"			=> $responsive,
			"preview"				=> true,
  	]; 	 
		
		 
	
	$option['form_field_padding'.$id]=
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
 			
		]; 	 
	}	
 
	
	$option['form_field_color']=
	[
			"name"					=> __('Text Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
 			
 	];  	
	
	$option['form_field_background']=
	[
			"name"					=> __('Background Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
 			
 	];  
	
 	$option['form_field_border']= 
	[
		"name"					=> __('Border','visual-builder'),
  		"type"					=> "popover",
		"preview"				=>true,
		"side_full_width" 	 	=>true,
		"number_set"			=>true,
 		"options"				=>  !empty($return)?vb_border_options([],true):'border',
 								
	]; 	
 
	
	$option['form_field_shadow']=
	[
		"name"					=> __('Box Shadow','visual-builder'),
  		"type"					=> "popover",
		"preview"		 		=>true,
		"side_full_width" 	 	=>true,
		"number_set"			=>true,
 		"options"				=>  'shadow',
 								
	]; 	
 
  	$option['form_field_radius']= 
	[
		"name"					=> __('Input Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"				 =>true,
		"side_full_width"		 =>true,
		"name_bottom"		 	=>true,
		"flex"		 			=>true,
		"number_set"				=>true,
  		"options"				=>  !empty($return)?vb_radius_options([],true):'radius',

	]; 	
 
   	$option['form_field_textarea_radius']= 
	[
		"name"					=> __('Textarea Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"				 =>true,
		"side_full_width"		 =>true,
		"name_bottom"		 	=>true,
		"flex"		 			=>true,
		"number_set"				=>true,
  		"options"				=>  !empty($return)?vb_radius_options([],true):'radius',

	]; 	
 
	$option['form_field_typography']=
	[
		"name"					=> __('Text Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
   		"options"				=>  !empty($return)?vb_typography_options([],true):'typography',
  	];	  

 	$option['form_field_style_end']= 
	[
 		"type"					=> "according_end",
	];	
	
	
	
	
	
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Form Field Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/	
 
 	$option['form_button_style_start']= 
	[
		"name"					=> __('Form Button Style','visual-builder'),
		"type"					=> "according_start",
	];		
  
	foreach (vb_repsonsive_array() as $id =>$responsive) {
	$option['form_button_height'.$id]=
		[
			"name"					=> __('Height','visual-builder'),
			"type"					=> "size",
			"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
			"range"					=>  true,
			"max"					=>  '200',
			"range_em"				=>  true,
			"max_em"				=> '10',
			"step_em"				=> '0.1',
			"range_%"				=>  true,
			"max_%"					=>  '200',
			"step_%"				=>  '1',
			"responsive"			=> $responsive,
			"preview"				=> true,
 			
	]; 	  
	
	$option['form_button_padding'.$id]=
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
 			
		]; 	 
	}	
 
 	$option['form_button_style']=
	[
		"name"					=>  __('Text Style','visual-builder'),
		"type"					=> "total_control",
		"preview"				=> 	true,
		"prefix"				=> 	'form_button_',
		"options"				=>  !empty($return)?vb_prefix_style_options([],true):'prefix_style',
		"remove_options"		=> array(
									'form_button_icon_color',
									'form_button_icon_hover_color',
									'form_button_text_shadow',
 									'form_button_hover_text_shadow',
									'form_button_text_stroke',
 									'form_button_hover_text_stroke',
 									), 
		 
	];	 
	$option['form_button_typography']=
	[
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"		=> true,
		"options"				=>  !empty($return)?vb_typography_options([],true):'typography',
  
  	];	  
 	$option['form_button_style_end']= 
	[
 		"type"					=> "according_end",
	];		
	$control['form_style']=$option;
	 return !empty($return)?$control['form_style']:$control; 

}
} 

