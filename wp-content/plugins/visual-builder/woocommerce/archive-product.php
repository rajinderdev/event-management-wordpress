<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
													Theme Woocommerce Product Loop Start									
																											
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if( ! function_exists( 'vb_theme_woocommerce_product_loop_start' ) ) {
function vb_theme_woocommerce_product_loop_start( $data = [] ) {
if ( function_exists( "is_woocommerce" ) ) {
	ob_start();
 	wc_set_loop_prop( 'loop', 0 );
 	echo '<div class="vb-item-wrap">';
	echo '<div class="vb-item-list '.esc_attr(vb_item_list_class($data)).'">';
	echo wp_kses(apply_filters( 'woocommerce_product_loop_start', ob_get_clean() ),vb_kses());
}
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
													Theme Woocommerce Product Loop End									
																											
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if( ! function_exists( 'vb_theme_woocommerce_product_loop_end' ) ) {
function vb_theme_woocommerce_product_loop_end( ) {
if ( function_exists( "is_woocommerce" ) ) {

	ob_start();
	echo '</div>';
	echo '</div>';
	echo wp_kses(apply_filters( 'woocommerce_product_loop_end', ob_get_clean() ),vb_kses());
 
}
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
													Theme Woocommerce Archive Product						
																											
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if( ! function_exists( 'vb_theme_archive_product' ) ) {
function  vb_theme_archive_product() {
if ( function_exists( "is_woocommerce" ) ) {
 	$data=vb_theme_product_args();
  	$classes = array(
 		'vb-product',
 		'vb-item-wrapper',
  		vb_module_class($data,'product'),
    	vb_box_class($data,'product'),
		vb_product_class($data)
  	);
 	global $post_data;
 	$post_data=$data; 
  
	echo '<div class="vb-el-product vb-element-product vb-aw">';
	echo '<div class="'.esc_attr(join( ' ', $classes )).'">';
 
 
 	do_action( 'woocommerce_shop_loop_header' );
	if ( woocommerce_product_loop() ) {
		
		
		//------------------------------------------ Before Loop --------------------------------------------/
		do_action( 'woocommerce_before_shop_loop' );
		vb_theme_woocommerce_product_loop_start($data); 
  		 
		if ( wc_get_loop_prop( 'total' ) ) {
		while ( have_posts() ) {
			the_post();
			wc_get_template_part( 'content', 'product' );
		}
		} 
		
		vb_theme_woocommerce_product_loop_end(); 
		do_action( 'woocommerce_after_shop_loop' );
		//------------------------------------------ After Loop --------------------------------------------/
	
	
	} else { 
		do_action( 'woocommerce_no_products_found' );
	}

	echo '</div>';
	echo '</div>';
	$post_data='';
}
}
}
  