<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Woocommerce Template Single Price Preview
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////S
if( ! function_exists( 'vb_woocommerce_template_single_price_preview' ) ) {
function vb_woocommerce_template_single_price_preview($data=array()) {
if ( function_exists( "is_woocommerce" ) ) {
	?>
      
	<div class="vb-price-wrap">
 		<?php 
		 if( function_exists( 'wc_price' ) ) {
  			echo wp_kses(vb_get_price(wc_price(250),vb_kses()));
     		echo wp_kses(vb_get_price('<span><del>'.wc_price(200).'</del><ins>'.wc_price(150).'</ins></span>'),vb_kses());
		 }
		?>
     </div>
	<?php
}
}
}
 
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Woocommerce Template Single Price 
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 if( ! function_exists( 'vb_woocommerce_template_single_price' ) ) {
function vb_woocommerce_template_single_price($data=array()) {
if ( function_exists( "is_woocommerce" ) ) {
 	global $product;
 	 if(  function_exists( 'wc_price' ) ) {
 	?>
    <div class="vb-price-wrap">
    <?php  echo wp_kses_post(vb_get_price($product->get_price_html(true)));?>
    </div> 
    <?php
	}
}
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																Theme Woocommerce Template Single Price 
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_woocommerce_template_single_price' ) ) {
function vb_theme_woocommerce_template_single_price() {
if ( function_exists( "is_woocommerce" ) ) {
	
	echo '<div class="vb-el-single-product-price vb-element_single_product_price">';
	vb_woocommerce_template_single_price();
    echo '</div>';
	
} 
}
}
  
  