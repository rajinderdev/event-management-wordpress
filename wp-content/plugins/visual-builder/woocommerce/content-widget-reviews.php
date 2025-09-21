<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
																	Theme Content Widget Reviews
																			
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if( ! function_exists( 'vb_theme_content_widget_reveiws' ) ) {
function vb_theme_before_widget_reviews_list() {
if ( function_exists( "is_woocommerce" ) ) {
 	$html='<div class="vb-item-wrapper vb-module-start  vb-product">';
	$html.='<div class="vb-item-wrap">';
 	$html.='<div class="vb-item-list vb-flex   vb-grid_1 vb-flex-tab  vb-grid_1-tab vb-flex-mob  vb-grid_1-mob ">';
	return  $html;
}
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
																	Theme Content Widget Reviews List
																			
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if( ! function_exists( 'vb_theme_after_widget_reviews_list' ) ) {
function vb_theme_after_widget_reviews_list() {
if ( function_exists( "is_woocommerce" ) ) {
	 return '</div></div></div>'; 
}
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
																	Theme Content Widget Reviews 
																			
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if( ! function_exists( 'vb_theme_content_widget_reviews' ) ) {
function  vb_theme_content_widget_reviews($product,$comment) {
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
  	global $product_data;
 	$product_data = $data;
 
  	?>
	<div class="vb-item vb-aw">
	<div   class="vb-post-product" >
	 	<?php vb_product_image();?>
		<div class="vb-details vb-aw">
		<?php	 
		vb_product_title();
		?>
		<div class="vb-rating">
        <?php
		echo wp_kses( wc_get_rating_html( intval( get_comment_meta( $comment->comment_ID, 'rating', true ) ) ),vb_kses())
		?> 
        </div>
        <div class="vb-txt-reviewer">
        <?php
		// translators: %s is the comment author's name.
        echo wp_kses(sprintf( esc_html__( 'by %s', 'woocommerce' ), get_comment_author( $comment->comment_ID ) ),vb_kses());
        ?>
        </div>
 	</div>
	</div>
	<?php
 	
	$product_data='';
}
}
}  