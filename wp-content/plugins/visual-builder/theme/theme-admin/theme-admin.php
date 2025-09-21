<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
} 
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Register Enqueue
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_admin_enqueue_register' ) ) {
 function vb_theme_admin_enqueue_register() {
	if (has_filter('vb_theme_slug')) {
	
 
		wp_enqueue_style( 'vb_theme_admin_style', VISUALBUILDER_DIR.'theme/theme-admin/assets/css/theme-admin.css','',vb_version(),false);
  		wp_add_inline_style( 'vb_theme_admin_style', vb_theme_admin_css());
 	 
		$data= vb_theme_option();
		$style=vb_style_fontfamily([],$data,'custom_body_font_family');
 		if(!empty($style)){
		foreach($style as $id => $href){
			 wp_enqueue_style($id,$href,'',vb_developer());
		}
		} 
		
		
		
	}
}
} 
  /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Theme Css
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_admin_css' ) ) {
function vb_theme_admin_css() {
	$item_css='';
	$default_font=',vs-rubik,rubik,vs-iransans,IRANSANS,-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Tahoma, Arial, sans-serif';
	if(vb_theme_option('custom_body_font_family')){
 		$item_css=vb_var('--vs-font-family',vb_theme_option('custom_body_font_family').$default_font);
	}elseif(vb_theme_option('body_font_family')){
	 	$item_css=vb_var('--vs-font-family',vb_theme_option('body_font_family').$default_font);
	}
 	return vb_item_css('body',$item_css);
}
}
 