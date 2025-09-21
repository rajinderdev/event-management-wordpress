<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-general.php';
include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-global_style.php';
include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-columns.php';
include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-blog.php';
include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-blog_style.php';
include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-single_blog.php';

include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-single_blog_style.php';
include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-product.php';
include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-product_style.php';
include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-single_product.php';

include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-single_product_style.php';
include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-footer.php';
include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-style.php';
include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-typography.php';
 
include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-slider.php';

include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-social_profiles.php'; 
include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-share_buttons.php'; 
include_once VISUALBUILDER_PATH . 'theme/theme-options/theme-translate.php'; 

/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

 															 	Theme All Options
																		
*///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_all_options' ) ) {
function vb_theme_all_options($option = array()) {
	
	$option['general']['group']					= __('General','visual-builder');
	$option['global-style']['group']			= __('Global Style','visual-builder');
	$option['columns']['group']					= __('Columns','visual-builder');
	$option['blog']['group']					= __('Blog','visual-builder'); 
	$option['blog-style']['group']		 		= __('Blog Style','visual-builder'); 
	$option['single-blog']['group']				= __('Single Blog','visual-builder'); 
	$option['single-blog-style']['group'] 		= __('Single Blog Style','visual-builder'); 
 	$option['produts']['group']					= __('Products','visual-builder'); 
	$option['produts-style']['group']		 	= __('Products Style','visual-builder'); 
	$option['single-products']['group']			= __('Single Product','visual-builder'); 
	$option['single-produts-style']['group'] 	= __('Single Product Style','visual-builder'); 
	$option['footer']['group'] 					= __('Footer','visual-builder'); 
	$option['style']['group'] 					= __('Style','visual-builder'); 
	$option['slider']['group'] 					= __('Slider','visual-builder'); 
	$option['typography']['group'] 					= __('Typography','visual-builder'); 
	$option['social-profiles']['group'] 			= __('Social Profiles','visual-builder'); 
	$option['share-buttons']['group'] 			= __('Share Buttons','visual-builder'); 
	$option['translate']['group'] 			= __('Translate','visual-builder'); 
 	 
	if (has_filter('vb_theme_options')) {
			$option = apply_filters('vb_theme_options', $option);
	}
	return $option;
}
}
 