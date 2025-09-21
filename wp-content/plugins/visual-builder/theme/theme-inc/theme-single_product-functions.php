<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Single Blog Args
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_product_args' ) ) {
function vb_theme_single_product_args() {
	$keys = vb_theme_option();
	$args = [];

	foreach ($keys as $key => $value) {
		if (strpos($key, 'single_product_') === 0) {
			$new_key = str_replace('single_product_', '', $key);
			if(isset($value)){
			$args[$new_key] = $value;
			}
		}
	}

	return $args;
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Single Blog Init
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_product_init' ) ) {
add_action( 'after_setup_theme', 'vb_theme_single_product_init',999999 );
function vb_theme_single_product_init() {
	 	if (has_filter('vb_theme_slug')) {

	 
	  
  	remove_action( 'woocommerce_before_single_product', 'woocommerce_output_all_notices', 10 );
	 
  	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
  	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
	
  	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
 	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);
 	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);
	
 	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
	 
 	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );
	
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );


 
   	add_action( 'woocommerce_before_single_product_summary', 'vb_theme_woocommerce_show_product_images', 20 );
 
	add_action( 'woocommerce_single_product_summary', 'vb_theme_woocommerce_template_single_title', 5 ); 
 	add_action( 'woocommerce_single_product_summary', 'vb_theme_woocommerce_template_single_rating', 10 ); 
	add_action( 'woocommerce_single_product_summary', 'vb_theme_woocommerce_template_single_price', 10 );  
 	add_action( 'woocommerce_single_product_summary', 'vb_theme_woocommerce_template_single_excerpt', 20 ); 
	
  	add_action( 'woocommerce_single_product_summary', 'vb_theme_product_countdown', 25 ); 
	add_action( 'woocommerce_single_product_summary', 'vb_theme_product_line', 27 ); 
 	add_action( 'woocommerce_single_product_summary', 'vb_theme_woocommerce_template_single_stock', 29 );
  	add_action( 'woocommerce_single_product_summary', 'vb_theme_woocommerce_template_single_add_to_cart', 30 ); 
	add_action( 'woocommerce_single_product_summary', 'vb_theme_product_buttton_before', 38 );	
	add_action( 'woocommerce_single_product_summary', 'vb_theme_woocommerce_template_single_add_to_wish', 38 );	
	add_action( 'woocommerce_single_product_summary', 'vb_theme_woocommerce_template_single_add_to_compare', 38 );
	add_action( 'woocommerce_single_product_summary', 'vb_theme_product_buttton_after', 38 );	
 	add_action( 'woocommerce_single_product_summary', 'vb_theme_product_line', 39 ); 
	add_action( 'woocommerce_single_product_summary', 'vb_theme_woocommerce_template_single_meta', 41 ); 
	add_action( 'woocommerce_single_product_summary', 'vb_theme_single_product_share', 50 ); 
 	add_action( 'woocommerce_after_single_product_summary', 'vb_theme_woocommerce_output_product_data_tabs', 10 ); 
	add_action( 'woocommerce_after_single_product_summary', 'vb_theme_woocommerce_upsell_display', 15 ); 
	add_action( 'woocommerce_after_single_product_summary', 'vb_theme_woocommerce_output_related_products', 20 ); 		
     
 
	}
}
} 

function vb_theme_product_line( ) { 
	echo '<div class="vb-element-divider vb-el-single-product-divider"><div class="vb-divider"></div></div>';
 	 
}
function vb_theme_product_buttton_before( ) { 
	echo '<div class="vb-single-product-button">';
 	 
}	 
function vb_theme_product_buttton_after( ) { 
	echo '</div>';
 	 
}

 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Single Blog Box
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_product_box' ) ) {
function vb_theme_single_product_box($class='') {
	
	$blog_box=vb_element_default('product_box');
	$blog_item_box=vb_element_default('product_item_box');
  	if($blog_box==='boxed'|| $blog_box==='boxed-content'||$blog_item_box=='boxed' || $blog_item_box=='boxed-2' || $blog_item_box=='boxed-3'){
		if($class=='class'){
 			return 'vb-boxed';	
		}else{
 			return 'boxed';	
		}
	}else{
		if($class!=='class'){
 			return 'none';	
 		}
 
 	}
	 
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Single Blog Share
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_product_share' ) ) {
function vb_theme_single_product_share() {
	 if(vb_theme_option('single_product_share_buttons')==='show'){
		 vb_theme_share_buttons();
 }
		 
}
}