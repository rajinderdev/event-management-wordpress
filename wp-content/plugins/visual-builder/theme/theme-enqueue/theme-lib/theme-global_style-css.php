<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Options Global Style 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_global_style_css' ) ) {
add_filter('vb_theme_css', 'vb_theme_global_style_css',10,3);
function vb_theme_global_style_css($css,$responsive) {
  	$data=vb_theme_option();
 	$item_css='';	
	$item_css.=vb_var_background('--vb-global-bg',$data,'body_background',$responsive);
	$item_css.=vb_global_style_css('--vb-global',$data,'global',$responsive);
	$css.=vb_item_css('body:is(body),[class*="vb-el-"],.vb-aw > *',$item_css);
  	return $css; 
}
}
 