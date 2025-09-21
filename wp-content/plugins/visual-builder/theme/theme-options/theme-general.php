<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme General Options
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_general_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_general_options');
function vb_theme_general_options($option) {
	 
 
	$option['general_heading']=
	[
		'name'					=> __('General','visual-builder'),
		'type'					=> 'heading',
 		"group"					=>  __('General','visual-builder'),
	 
	];
	$option['responsive']=
	[
		'name'					=> __('Responsive Design','visual-builder'),
		'type'					=> 'radio',
		"desc" 					=>  __( 'SCheck this box to use the responsive design features. If left unchecked then the fixed layout is used.','visual-builder'),
 		"group"					=>  __('General','visual-builder'),
		'none'					=> 'disable',
		'name_bold'				=> true,
		'options'				=> array(
									'enable'		=> __('Enable','visual-builder'),
									'disable'		=> __('Disable','visual-builder'),
								),
				
	];
	
	$option['breadcrumbs']=
	[
		'name'					=> __('Breadcrumbs','visual-builder'),
		'type'					=> 'radio',
 		"group"					=>  __('General','visual-builder'),
		'none'					=> 'hide',
		'name_bold'				=> true,
		'options'				=> array(
									'show'=> __('Show','visual-builder'),
									'hide'=> __('Hide','visual-builder'),
								),
				
	];
	
	return $option;
}
}

