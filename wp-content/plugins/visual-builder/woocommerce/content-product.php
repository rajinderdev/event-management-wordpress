<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
													Theme Content Product
																											
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
 if( ! function_exists( 'vb_theme_content_product' ) ) {
function  vb_theme_content_product() {
if ( function_exists( "is_woocommerce" ) ) {
	
	if ( !did_action( 'elementor/frontend/the_content' ) ) {
 		vb_product_module();
	}else{
 		remove_filter( 'woocommerce_get_price_html', 'vb_theme_product_price' ); 
 		?>
		<li <?php wc_product_class( '', $product ); ?>>
        
			<?php
			do_action( 'woocommerce_before_shop_loop_item' );
			do_action( 'woocommerce_before_shop_loop_item_title' );
			do_action( 'woocommerce_shop_loop_item_title' );
			do_action( 'woocommerce_after_shop_loop_item_title' );
			do_action( 'woocommerce_after_shop_loop_item' );
			?>
            
		</li>
		<?php
		add_filter( 'woocommerce_get_price_html', 'vb_theme_product_price' ); 

	}
}
}
}