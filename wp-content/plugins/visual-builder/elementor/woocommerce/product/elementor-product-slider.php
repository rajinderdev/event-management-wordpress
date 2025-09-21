<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
vb_slider_elementor($this);
vb_arrows_elementor($this);
vb_pager_elementor($this);
	 
	 /*
  	$option['slider']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "slider", 
 		"group"					=>  __('Slider','visual-builder'),
   		"remove_options"		=> array('effect'),
	 
		
  	];	 
	
 
 	$option['arrows']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "arrows", 
		"default" 				=> array(
									"arrows"			 => "1",
									"arrows_visibility"	 => "hover",
									"arrows_position"	 => vb_element_default('arrows_position'),
 								),
  		"group"				=>  __('Slider','visual-builder'),
  		
  	];	
	
 	$option['pager']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "pager",
  		"group"					=>  __('Slider','visual-builder'),
   		"remove_options"		=> array('pager_position','pager_visibility'),
				
  	];
 	*/