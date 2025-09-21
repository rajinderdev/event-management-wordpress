<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Countdown Style Elementor
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_countdown_style_elementor' ) ) {
function vb_countdown_style_elementor() {
	$elementor['countdown_style_start']= 
	[
		"label"					=>  __('Countdown Style','visual-builder'),
		"type"					=> "section_start",
		"tab"					=> \Elementor\Controls_Manager::TAB_STYLE,
  	];
		 
		 
	$elementor['countdown_space']=
	[
		"label"					=> __('Space','visual-builder'),
		"type"					=> "slider" ,
		'size_units' 			=> ['px', 'em'],
		"responsive"			=>	true,
		"css"					=> '--vb-cd-sp',
	];
	
	$elementor['countdown_align']=
	[
		"label"					=> __('Alignment','visual-builder'),
		"type"					=> "choose",
 		"responsive"			=>	true,
		"elementor"				=>  vb_align_options([],'elementor'), 
		"css"					=> '--vb-cd-ag',
		
	];
 	 
	$elementor['countdown_between']=
	[
		"label"					=> __('Between','visual-builder'),
		"type"					=> "slider" ,
		'size_units' 			=> ['px', 'em'],
		"responsive"			=>	true,
		"css"					=> '--vb-cd-gap',
	];
	
	
	$elementor['countdown_size']=
	[
		"label"					=> __('Size','visual-builder'),
		"type"					=> "slider" ,
		'size_units' 			=> ['px', 'em'],
		"responsive"			=>	true,
		"css"					=> '--vb-cd-sz',
	];
	 
  
 	$elementor["countdown_background"]=
	[
		"label"					=> __('Background Color','visual-builder'),
		"type"					=> "color",
		"css"					=> "--vb-cd-bg",
	]; 
	
		
	$elementor['countdown_border']=
	[
		"label"					=> __('Border','visual-builder'),
		"type"					=> "popover" ,
 		"options"				=>	vb_border_elementor('countdown_border','--vb-cd'),
 		"preview"				=> true,
	];
	
	$elementor['countdown_shadow']=
	[
		"label"					=> __('Box Shadow','visual-builder'),
		"type"					=> "popover" ,
 		"options"				=>	vb_shadow_elementor('countdown_shadow','--vb-cd'),
 		"preview"				=> true,
	];
	
	$elementor['countdown_radius']=
	[
		"label"					=> __('Border Radius','visual-builder'),
		"type"					=> "multi_options" ,
 		"css"					=> '--vb-cd-rd',
	];
 
	 
	$elementor['countdown_number_color']= 
	[
		"label"					=> __('Number Color','visual-builder'),
		"type"					=> "color",
		"separator"				=> 'before',
		"css"					=> "--vb-cd-num-cr",
		
 	]; 	
 

	$elementor["countdown_number_typography"]=
	[
		"label"					=> __('Typography','visual-builder'),
		"type"					=> "popover" ,
		"prefix"				=> "countdown_number_typography" ,
		"options"				=>	vb_typography_elementor(),
		"css"					=> "--vb-cd-num",
   		"remove_options"		=> array('line_height'),
	];
  
		 
	$elementor['countdown_text_space']=
	[
		"label"					=> __('Text Space','visual-builder'),
		"type"					=> "slider" ,
		'size_units' 			=> ['px', 'em'],
		"responsive"			=>	true,
		"separator"				=> 'before',
		"css"					=> '--vb-cd-txt-sp',
	];
 
 
	$elementor['countdown_text_color']= 
	[
		"label"					=> __('Text Color','visual-builder'),
		"type"					=> "color",
		"separator"				=> 'before',
		"css"					=> '--vb-cd-txt-cr',
 	]; 
	 
	
	$elementor["countdown_text_typography"]=
	[
		"label"					=> __('Typography','visual-builder'),
		"type"					=> "popover" ,
		"prefix"				=> "countdown_text_typography" ,
		"options"				=>	vb_typography_elementor(),
		"css"					=> "--vb-cd-txt",
   		"remove_options"		=> array('line_height'),
	];
 
	
	$elementor['countdown_style_end']= 
	[
 		"type"					=> "section_end",
  		
  	];
	
	return $elementor;

}
}
 