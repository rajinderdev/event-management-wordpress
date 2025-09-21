<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Template Single add To Compare
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if ( ! function_exists( 'vb_woocommerce_template_single_add_to_compare' ) ) {
function vb_woocommerce_template_single_add_to_compare( $data=array() ) {
if ( function_exists( "is_woocommerce" ) ) {

	$view= vb_empty($data,'view','icon-text');	
	echo '<div  class="vb-add-to-compare vb-add-to-compare-'.esc_attr($view).'">';
	$home = get_home_url();
	global $post;

	echo wp_kses('<a  class="compare button" href="'.esc_url($home.'?action=yith-woocompare-view-table&amp;iframe=yes').'"  data-product_id="'.esc_attr($post->ID).'" rel="nofollow"><span>'.vb_translate_default('compare').'</span></a>',vb_kses());
	echo '</div>';
 	
}
}
}

/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Theme Template Single add To Compare
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_theme_woocommerce_template_single_add_to_compare' ) ) {
function vb_theme_woocommerce_template_single_add_to_compare() {
if ( function_exists( "is_woocommerce" ) ) {

 	global $post;
 
    echo '<div class="vb-el-single-add-to-compare vb-element-single_product_add_to_compare">';
	vb_woocommerce_template_single_add_to_compare();
    echo '</div>';
	
}
}
}