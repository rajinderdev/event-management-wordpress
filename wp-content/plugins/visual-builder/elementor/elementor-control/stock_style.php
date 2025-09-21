<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Stock Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_stock_style_elementor' ) ) {
function vb_stock_style_elementor() {
	$elementor['stock_style_start']= 
	[
		"label"					=>  __('Stock Style','visual-builder'),
		"tab"					=> \Elementor\Controls_Manager::TAB_STYLE,
 		"type"					=> "section_start",


  	];	
		 
	$elementor['stock_space']=
	[
		"label"					=> __('Space','visual-builder'),
		"type"					=> "slider" ,
		'size_units' 			=> ['px', 'em'],
		"responsive"			=>	true,
		"css"					=> '--vb-stock-sp',
	];
	
	$elementor['stock_align']=
	[
		"label"					=> __('Alignment','visual-builder'),
		"type"					=> "choose",
 		"responsive"			=>	true,
		"options"				=>  vb_align_options([],'elementor'), 
		"css"					=> '--vb-stock-ag',
		
	];   
	$elementor['stock_padding']=
	[
		"label"					=> __('Padding','visual-builder'),
		"type"					=> "multi_options" ,
		"responsive"			=>	true,
		"size_units"			=> ['px','em' ,'%'],
		"css"					=> '--vb-stock-pd',
	];
	
	/*************************************************************************************************************************************************************************
  																	Main Color
	 **************************************************************************************************************************************************************************/ 
 
	 
	 
	$elementor['stock_color']= 
	[
		"label"					=> __('Stock Color','visual-builder'),
		"type"					=> "color",
		"css"					=> '--vb-stock-cr',
 	]; 
	$elementor['instock_color']= 
	[
		"label"					=> __('in Stock Color','visual-builder'),
		"type"					=> "color",
		"css"					=> '--vb-instock-cr',
 	]; 
	$elementor['outofstock_color']=
	[
		"label"					=> __('Out of Stock Color','visual-builder'),
   		"type"					=> "color",
		"css"					=> '--vb-outofstock-cr',
  
  	];	
	$elementor['backorder_color']=
	[
		"label"					=> __('BackOrder Color','visual-builder'),
   		"type"					=> "color",
		"css"					=> '--vb-backorder-cr',
  	];	
	$elementor['stock_background']= 
	[
		"label"					=> __('Background Color','visual-builder'),
		"type"					=> "color",
		"css"					=> '--vb-stock-bg',
	]; 	

	$elementor['stock_radius']=
	[
		"label"					=> __('Border Radius','visual-builder'),
		"type"					=> "multi_options" ,
 		"css"					=> '--vb-stock-rd',
	];
  
	 
  	$elementor["stock_typography"]=
	[
		"label"					=> __('Typography','visual-builder'),
		"type"					=> "popover",
 		"options"				=> vb_typography_elementor("stock", "--vb-stock"),
		"preview"				=> true,
	];
	 
	$elementor['stock_style_end']= 
	[
 		"type"					=> "section_end",
  		
  	];	
	 
	return $elementor;
}
}
 