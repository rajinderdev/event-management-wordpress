<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
													Theme Content Product Cetegory
																											
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
 if( ! function_exists( 'vb_theme_content_product_cat' ) ) {
function  vb_theme_content_product_cat($category) {
if ( function_exists( "is_woocommerce" ) ) {
	
	if (  !did_action( 'elementor/frontend/the_content' ) ) {
	 vb_product_cat_module($category); 
	}else{?>
	
	<li <?php wc_product_cat_class( '', $category ); ?>>
		<?php
		do_action( 'woocommerce_before_subcategory', $category );
		do_action( 'woocommerce_before_subcategory_title', $category );
		do_action( 'woocommerce_shop_loop_subcategory_title', $category );
		do_action( 'woocommerce_after_subcategory_title', $category );
		do_action( 'woocommerce_after_subcategory', $category );
		?>
	</li>
	<?php
	}
}
}
}