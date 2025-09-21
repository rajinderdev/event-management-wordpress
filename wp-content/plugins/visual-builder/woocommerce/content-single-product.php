<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
																	Theme Content Single Product
																			
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if( ! function_exists( 'vb_theme_content_single_product' ) ) {
function  vb_theme_content_single_product() {
if ( function_exists( "is_woocommerce" ) ) {
	global $product;
	$product_data=vb_theme_single_product_args();
	$class=vb_theme_single_product_box('class');
	global $product_data;

 	if ( post_password_required() ) {
		echo wp_kses(get_the_password_form(),vb_kses());  
		return;
	}
	$data=array();
	$data['layout']='start';
	$data['layout_tablet']='top';
	$data['layout_mobile']='top';
	?>
	<div <?php wc_product_class( 'vb-single-product-content ', $product ); ?>>
    
    
		<?php do_action( 'woocommerce_before_single_product' );?>
        
        
         <div class="vb-el-single-product vb-aw <?php echo esc_attr(vb_theme_single_blog_box('class').' '.vb_module_class($data,'single_product'));?>">
          
             <div  class="vb-post-single-product"  >
             
             
                <?php do_action( 'woocommerce_before_single_product_summary' );?>
                <div class="vb-details vb-aw entry-summary">
                    <?php  do_action( 'woocommerce_single_product_summary' );?>
                </div>
                  
                  
            </div>
        </div>
        <?php do_action( 'woocommerce_after_single_product_summary' )?>
        
		<?php do_action( 'woocommerce_after_single_product' );?>
	
    </div>
	<?php
	$product_data=array();
}
}
}
