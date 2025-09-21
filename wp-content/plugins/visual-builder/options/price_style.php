<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Price Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_price_style_options' ) ) {
add_filter('vb_control_options', 'vb_price_style_options');
function vb_price_style_options($control,$return='',$prefix_id='{{ID}}',$prefix_name='{{NAME}}',$prefix_group='{{GROUP}}') {
 
	
	$option["{$prefix_id}price_style_start"]= 
	[
		"name"					=>  "{$prefix_name}",
		"type"					=> "according_start",
		"group"					=> "{$prefix_group}",
  		
  	];	
	
	$option["{$prefix_id}price_style_heading"]=
	[
		"name"					=> "{$prefix_name}",
 		"type"					=> "heading",
		"group"					=> "{$prefix_group}",
   		  	
	];	 
	 	
 
 
	foreach (vb_repsonsive_array() as $id =>$responsive) {
 	$option["{$prefix_id}price_space{$id}"]=
	[
		"name"					=> __('Space','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
 		"range"					=>  true,
 		"max"					=>  '100',
 		"range_em"				=>  true,
 		"max_em"				=> '10',
 		"step_em"				=> '0.1',
 		"range_%"				=>  true,
 		"max_%"					=>  '200',
 		"step_%"				=>  '1',
   		"responsive"			=> $responsive,
		"preview"				=> true,
		"group"					=> "{$prefix_group}",
   	];	
	
	$option["{$prefix_id}price_align{$id}"]=
	[
		"name"					=> __('Alignment','visual-builder'),
		"type"					=> "choose",
		"preview"				=> true,
		"responsive"			=> $responsive,
		"options"				=>   !empty($return)?vb_align_options([],true):'align',
		"group"					=> "{$prefix_group}",
 			
	];	
	$option["{$prefix_id}price_direction{$id}"] = [
		"name"					=>  __('Direction','visual-builder'),
		"type"					=> "choose",
		"default"				=> "",
		"responsive"			=> $responsive,
 		"preview"				=> true,
		"group"					=> "{$prefix_group}",
		"options"				=>  array( 
											''					=> 'none',		
											'row'				=> 'arrow-right',		
											'column'			=> 'arrow-bottom',
											'row-reverse'		=> 'arrow-left',
											'column-reverse'	=> 'arrow-top',
									),	 		 
	];
 	$option["{$prefix_id}price_between{$id}"]=
	[
		"name"					=> __('Space Between','visual-builder'),
		"type"					=> "number",
		"preview"				=> true,
		"unit"					=> 'px',
		"responsive"			=> $responsive,
		"range"					=> true,
		"max"					=> '100',
		"group"					=> "{$prefix_group}",
	];	
	
  	}	
	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Main Color
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		
	$option["{$prefix_id}price_color"]= 
	[
		"name"					=> __('Main Color','visual-builder'),
		"type"					=> "color",
		"preview"				=> true,
		'separator'			=> 'before',
		"group"					=> "{$prefix_group}",
 	]; 
	$option["{$prefix_id}price_currency_color"]=
	[
		"name"					=> __('Main Currency Color','visual-builder'),
   		"type"					=> "color",
  		"preview"				=> true,
		"group"					=> "{$prefix_group}",
  
  	];	 
 

	$option["{$prefix_id}price_typography"]=
	[
		"name"					=> __('Main Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
		"options"				=>  !empty($return)?vb_typo_options([],true):'typography',
		"group"					=> "{$prefix_group}",
  	];	 
	
	$option["{$prefix_id}price_currency_typography"]=
	[
		"name"					=> __('Main Currency Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"		=> true,
		"options"				=>  !empty($return)?vb_typo_options([],true):'typography',
		"group"					=> "{$prefix_group}",

   		"remove_options"		=> array(
			'font_family',
			'text_transform',
			'font_style',
			'text_decoration',
			'letter_spacing',
			'letter_spacing_tablet',
			'letter_spacing_mobile',
			'word_spacing',
			'word_spacing_tablet',
			'word_spacing_mobile'
		),
 
  	];	 
	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Sale Color
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$option["{$prefix_id}price_sale_color"]= 
	[
		"name"					=> __('Sale Color','visual-builder'),
		"type"					=> "color",
		"preview"				=> true,
		'separator'			=> 'before',
		"group"					=> "{$prefix_group}",
 	]; 
	$option["{$prefix_id}price_sale_currency_color"]=
	[
		"name"					=> __('Sale Currency Color','visual-builder'),
   		"type"					=> "color",
  		"preview"				=> true,
		"group"					=> "{$prefix_group}",
  	];	 
 

	$option["{$prefix_id}price_sale_typography"]=
	[
		"name"					=> __('Sale Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
		"options"				=>  !empty($return)?vb_typo_options([],true):'typography',
		"group"					=> "{$prefix_group}",

   	];	 
	
	$option["{$prefix_id}price_sale_currency_typography"]=
	[
		"name"					=> __('Sale Currency Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"		=> true,
		"options"				=>  !empty($return)?vb_typo_options([],true):'typography',
		"group"					=> "{$prefix_group}",
   		"remove_options"		=> array(
			'font_family',
			'text_transform',
			'font_style',
			'text_decoration',
			'letter_spacing',
			'letter_spacing_tablet',
			'letter_spacing_mobile',
			'word_spacing',
			'word_spacing_tablet',
			'word_spacing_mobile'
		),
 
  	];	 
	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																	Regular Color
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 
	$option["{$prefix_id}price_regular_color"]= 
	[
		"name"					=> __('Regular Color','visual-builder'),
		"type"					=> "color",
		"preview"				=> true,
		'separator'			=> 'before',
		"group"					=> "{$prefix_group}",
 	]; 
	$option["{$prefix_id}price_regular_currency_color"]=
	[
		"name"					=> __('Regular Currency Color','visual-builder'),
   		"type"					=> "color",
  		"preview"				=> true,
		"group"					=> "{$prefix_group}",
  	];	 
 

	$option["{$prefix_id}price_regular_typography"]=
	[
		"name"					=> __('Regular Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
		"group"					=> "{$prefix_group}",
		"options"				=>  !empty($return)?vb_typo_options([],true):'typography',
  
  	];	 
	
	$option["{$prefix_id}price_regular_currency_typography"]=
	[
		"name"					=> __('Regular Currency Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"		=> true,
		"group"					=> "{$prefix_group}",
		"options"				=>  !empty($return)?vb_typo_options([],true):'typography',
   		"remove_options"		=> array(
			'font_family',
			'text_transform',
			'font_style',
			'text_decoration',
			'letter_spacing',
			'letter_spacing_tablet',
			'letter_spacing_mobile',
			'word_spacing',
			'word_spacing_tablet',
			'word_spacing_mobile'
		),
 
  	];	 
 
	$option["{$prefix_id}price_style_end"]= 
	[
		"group"					=> "{$prefix_group}",
 		"type"					=> "according_end",
  		
  	];	
	
	
	$control['price_style']=$option;
  	 return !empty($return)?$control['price_style']:$control; 

}
}
 