<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
																	Theme Widget Product List
																			
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if( ! function_exists( 'vb_theme_before_widget_product_list' ) ) {
function vb_theme_before_widget_product_list() {
if ( function_exists( "is_woocommerce" ) ) {
	$html='<div class="vb-item-wrapper vb-module-start  vb-product">';
	$html.='<div class="vb-item-wrap">';
 	$html.='<div class="vb-item-list vb-flex vb-grid_1 vb-flex-tab  vb-grid_1-tab vb-flex-mob  vb-grid_1-mob ">';
	return  $html;
}
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
																	Theme Widget Product List
																			
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if( ! function_exists( 'vb_theme_after_widget_product_list' ) ) {
function vb_theme_after_widget_product_list() {
if ( function_exists( "is_woocommerce" ) ) {

	 return '</div></div></div>'; 
}
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
																	Theme Widget Product 
																			
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if( ! function_exists( 'vb_theme_content_widget_product' ) ) {
function  vb_theme_content_widget_product() {
if ( function_exists( "is_woocommerce" ) ) {
	$data=[''];
	$data['rating']='show';
	$data['excerpt']='hide';
	$data['countdown']='hide';
	$data['addcart']='hide';
	$data['addwish']='hide';
	$data['addcompare']='hide';
	$data['instock']='hide';
	$data['instockquantity']='hide';
	$data['outofstock']='hide';
	$data['backorder']='hide';
  	global $post_data,$product;
 	$post_data = $data;
 
	vb_product_module_before();
	vb_product_module_init();
  	?>
	<div class="vb-item vb-aw">
	<div  <?php wc_product_class( 'vb-post-product', $product ); ?>  >
		<?php
	 
		do_action( 'vb_product_item_before' );
		?>
		<div class="vb-details vb-aw">
		<?php	 
		do_action( 'vb_product_title_before' );
		do_action( 'vb_product_title' );
		do_action( 'vb_product_title_after' );
		?>
		</div>
		<?php do_action( 'vb_product_item_after' );?>
	</div>
	</div>
	<?php
 	
	$post_data='';

}
}
}  