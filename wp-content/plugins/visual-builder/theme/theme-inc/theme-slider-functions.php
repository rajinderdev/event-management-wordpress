<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Slider Functions
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 if( ! function_exists( 'vb_theme_slider_init' ) ) {
add_action( 'init', 'vb_theme_slider_init',999999 );
function vb_theme_slider_init() {
	if(has_filter('vb_theme_slug')){
 		add_filter('vb_element_default', 'vb_theme_slider_element_default',99,1);

	}
}
}
  /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Slider Element Default
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_slider_element_default' ) ) {
function vb_theme_slider_element_default($default) {
	$data=vb_theme_option();
	
	$array=array(
 		'slider_speed',
 		'slider_pause',
		'arrows_position',
		'arrows_visibility',
		'pager_visibility',
		'pager_position', 
 	);
   
	foreach($array as $key){
		if(!empty($data[$key])){
 			$default[$key]=$data[$key];
		}
 	}
	
	return $default;
}
}
 