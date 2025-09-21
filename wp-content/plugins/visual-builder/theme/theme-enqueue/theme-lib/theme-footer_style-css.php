<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Options Global Style 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_footer_style_css' ) ) {
add_filter('vb_theme_css', 'vb_theme_footer_style_css',10,3);
function vb_theme_footer_style_css($css,$responsive) {
  	$data=vb_theme_option();
 	$item_css='';	
	$background_css=vb_var_background('--vb-wrap-bg',$data,'footer_background',$responsive);
	$css.=vb_item_css('body #vb-wrapper-footer,body .vb-footer-wrapper,.vb-theme .elementor-location-footer',$background_css);
	
	$global_css =vb_global_style_css('--vb-global',$data,'footer',$responsive);
	$css.=vb_item_css('
	body #vb-wrapper-footer,
	body .vb-footer-wrapper,
	.vb-theme .elementor-location-footer,
	*:is(body #vb-wrapper-footer,
	body .vb-footer-wrapper,
	.vb-theme .elementor-location-footer) *:is([class*="vb-el-"],
	.vb-aw > *)',$global_css);
  	return $css; 
}
}
 