<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
														Woocommerce Template Single Add to Wish
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if ( !function_exists( "vb_woocommerce_template_single_add_to_wish" ) ) {
 function vb_woocommerce_template_single_add_to_wish( $data=array() ) {
if( function_exists( "is_woocommerce" ) && function_exists( 'yith_wishlist_constructor' )  ) {
		$view= vb_empty($data,'view','icon-text');	
		echo '<div  class="vb-add-to-wish vb-add-to-wish-'.esc_attr($view).'">';
  		echo do_shortcode( "[yith_wcwl_add_to_wishlist]" );
		echo '</div>';
		global $product;
	 
}	
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
														Theme Woocommerce Template Single Add to Wish
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 if( ! function_exists( 'vb_theme_woocommerce_template_single_add_to_wish' ) ) {
function vb_theme_woocommerce_template_single_add_to_wish() {
 if ( function_exists( "is_woocommerce" ) ) {
 	global $post;
    echo '<div class="vb-el-single-add-to-wish vb-element-single_product_add_to_wish">';
	vb_woocommerce_template_single_add_to_wish();
    echo '</div>';
	
}
}
}