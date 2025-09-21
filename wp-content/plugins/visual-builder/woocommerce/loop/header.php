<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
																	Theme Woocommerce Product Taxonomy
																			
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if (!function_exists('vb_woocommerce_product_taxonomy_archive_header')) {
function vb_woocommerce_product_taxonomy_archive_header() {
if ( function_exists ( "is_woocommerce" )) {
	?>
    
	<header class="vb-woocommerce-products-header">
 	<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) :?>
    
		<div class="vb-tbox-wrap">
            <div class="vb-tbox-start"></div>
          	<h1 class="vb-tl-tbox"><?php woocommerce_page_title();?></h1>
            <div class="vb-tbox-center"></div>
            <div class="vb-tbox-end"></div>
		</div>
        
    <?php endif; ?>
    <?php do_action( 'woocommerce_archive_description' );?>
	</header>
	
	<?php
}  
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
																	Theme Woocommerce Product Taxonomy Archive Header
																			
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if (!function_exists('vb_theme_woocommerce_product_taxonomy_archive_header')) {
function vb_theme_woocommerce_product_taxonomy_archive_header() { 
if ( function_exists ( "is_woocommerce" )) {
 	 vb_woocommerce_product_taxonomy_archive_header();
}
}  
}
  