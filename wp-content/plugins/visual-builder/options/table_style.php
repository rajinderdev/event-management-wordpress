<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	table Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_table_style_options' ) ) {
add_filter('vb_control_options', 'vb_table_style_options');
function vb_table_style_options($control,$return='') {
	$option['table_style_start']= 
	[
		"name"					=>  '{{NAME}}',
		"type"					=> "according_start",
  		
  	];	
	
	$option['table_style_heading']=
	[
		"name"					=> '{{NAME}}',
 		"type"					=> "heading",
   		  	
	];	 
	 	
	
 
 	$option['table_background']=
	[
		"name"					=> __('Background Color','visual-builder'),
		"type"					=> 'color',
		"preview"				=> true,
  	];

	$option['table_second_background']=
	[
		"name"					=> __('Second Background Color','visual-builder'),
		"type"					=> 'color',
		"preview"				=> true,
  	];

	 
	$option['table_border']=
	[
 		"name"					=> __('Wrap Border','visual-builder'),
		"type"					=> 'popover',
		"options"				=>  !empty($return)?vb_border_options([],true):'border',

		"preview"				=> true,
  		"side_full_width"			=> true,
  	];
	$option['table_row_border']=
	[
 		"name"					=> __('Row Border','visual-builder'),
		"type"					=> 'popover',
 		"options"				=>  !empty($return)?vb_border_mini_options([],true):'border_mini',
		"preview"				=> true,
  		"side_full_width"			=> true,
  	];
	
	$option['table_column_border']=
	[
 		"name"					=> __('Column Border','visual-builder'),
		"type"					=> 'popover',
 		"options"				=>  !empty($return)?vb_border_mini_options([],true):'border_mini',
		"preview"				=> true,
  		"side_full_width"			=> true,
  	];
 
	foreach (vb_repsonsive_array() as $id =>$responsive) { 
		$option['table_padding'.$id]= 
		[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "multi_options",
			"side_full_width"		 =>true,
			"name_bottom"			 =>true,
			"flex"		 			=>true,
			"number_set"				=>true,	
			"responsive"			=>	$responsive,
 			"options"				=>  !empty($return)?vb_padding_options([],true):'padding',
		"preview"				=> true,
			 
		];
		$option['table_label_width'.$id]= 
		[
			"name"					=> __('Label Width','visual-builder'),
			"type"					=> "size",
			"unit"					=> [''=>'px','%'=>'%' ],
			"range"					=>  true,
			"max"					=>  '500',
			"range_%"				=>  true,
			"max_%"					=>  '100',
			"step_%"				=>  '1',
			"separator"				=>  'before',
 			"responsive"			=>	$responsive,
			"preview"				=> true,
		]; 	
		 
	}
	$option['table_label_color']= 
	[
		"name"					=> __('Label Color','visual-builder'),
		"type"					=> "color",
		"preview"				=> true,
 
	]; 	
		  
	
	$option['table_label_typography']= array( 
		"name"					=> __('Label Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"		=> true,
 		"options"				=>  !empty($return)?vb_typography_options([],true):'typography',
  
  	);	 
	
	$option['table_value_color']= 
	[
		"name"					=> __('Value Color','visual-builder'),
		"type"					=> "color",
		"preview"				=> true,
		"separator"				=>  'before',
 
	]; 	
		  
	
	$option['table_value_typography']= array( 
		"name"					=> __('Value Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width" 		=> true,
 		"options"				=>  !empty($return)?vb_typography_options([],true):'typography',
  
  	);	 
	
	$option['table_style_end']= 
	[
		"name"					=>  __('Table Style','visual-builder'),
		"type"					=> "according_end",
  		
  	];	
	
	
	$control['table_style']=$option;
  	 return !empty($return)?$control['table_style']:$control; 

}
}
 