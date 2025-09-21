<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Rating Style Elementor
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_rating_style_elementor' ) ) {
function vb_rating_style_elementor() {
	$elementor['rating_style_start']= 
	[
		"label"					=> __('Rating Style','visual-builder'),
		"type"					=> "section_start",
		"tab"					=> \Elementor\Controls_Manager::TAB_STYLE,
  	];	
	 
 
 		 
	$elementor['rating_space']=
	[
		"label"					=> __('Space','visual-builder'),
		"type"					=> "slider" ,
		'size_units' 			=> ['px', 'em'],
		"responsive"			=>	true,
		"css"					=> '--vb-rating-sp',
	];
	$elementor['rating_align']=
	[
		"label"					=> __('Alignment','visual-builder'),
		"type"					=> "choose",
 		"responsive"			=>	true,
		"options"				=>  vb_align_options([],'elementor'), 
		"css"					=> '--vb-rating-ag',
		
	];   
	 
	$elementor['rating_between']=
	[
		"label"					=> __('Between','visual-builder'),
		"type"					=> "slider" ,
		'size_units' 			=> ['px', 'em'],
		"responsive"			=>	true,
		"css"					=> '--vb-rating-gap',
	];
	$elementor['rating_star_size']=
	[
		"label"					=> __('Star Size','visual-builder'),
		"type"					=> "slider" ,
		'size_units' 			=> ['px', 'em'],
		"responsive"			=>	true,
 		"separator"				 =>  'before',
		"css"					=> '--vb-rating-star-sz',
	];
	  
	$elementor['rating_star_color']=
	[
		"label"					=> __('Star Color','visual-builder'),
		"type"					=> "color" ,
  		"css"					=> '--vb-rating-star-cr',
	];

	$elementor['rating_star_empty_color']=
	[
		"label"					=> __('Star Color','visual-builder'),
		"type"					=> "color" ,
  		"css"					=> '--vb-rating-star-empty-cr',
	];
	   
	 
 
	 $elementor['rating_text_color']= 
	[
		"label"					=> __('Rating Text Color','visual-builder'),
		"type"					=> "color",
		"separator"				=> 'before',
		"css"					=> '--vb-rating-txt-cr',
 	]; 
	 
 
	$elementor["rating_text_typography"]=
	[
		"label"					=> __('Rating Text Typography','visual-builder'),
		"type"					=> "popover" ,
 		"options"				=>	vb_typography_elementor("rating_text","--vb-rating-txt"),
		"preview"				=> true,
  	];
   
	 
 	$elementor['rating_style_end']= 
	[
 		"type"					=> "section_end",
	];	
	
	return $elementor;
}
}