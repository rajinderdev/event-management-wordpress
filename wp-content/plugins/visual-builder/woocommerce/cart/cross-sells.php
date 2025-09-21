<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Upsell Display Preview
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if ( ! function_exists( 'vb_woocommerce_cross_sell_display_preview' ) ) {
function vb_woocommerce_cross_sell_display_preview( $data = array() ) {
if ( function_exists( "is_woocommerce" ) ) {

 	$data['post_type']='product';
   	$classes = array(
 		'vb-product',
 		'vb-item-wrapper',
  		vb_module_class($data,'product'),
    	vb_box_class($data,'product'),
		vb_product_class($data)
  	);
	?>
	<div class="<?php echo  esc_attr(join( ' ', $classes ));?>">
         <?php vb_tbox($data);?>
        <div class="vb-item-content">
        <div class="vb-item-wrap">
            <div class="vb-item-list <?php echo esc_attr(vb_item_list_class($data));?>">
                <?php vb_post_list($data);?>
             </div>	
        </div>
 
	</div>	
	</div>	
    <?php 
}
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Upsell Display Carousel Preview
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if ( ! function_exists( 'vb_woocommerce_cross_sell_display_carousel_preview' ) ) {
function vb_woocommerce_cross_sell_display_carousel_preview( $data = array() ) {
if ( function_exists( "is_woocommerce" ) ) {

  	$data['post_type']='product';
   	$classes = array(
 		'vb-product',
 		'vb-item-wrapper',
  		vb_module_class($data,'product'),
    	vb_box_class($data,'product'),
		vb_product_class($data),
 		vb_slider_class($data),
  	);
  	 ?>
	<div class="<?php echo  esc_attr(join( ' ', $classes ));?>">
		<?php vb_tbox($data);?>
        <div class="vb-item-content">
		<div class="vb-slider-content">
            <div class="vb-item-list">
                <?php vb_post_list($data);?>
             </div>	
			<?php vb_post_carousel($data);?>
		</div>
   	</div>	
   	</div>	
    <?php 
}
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Upsell Display
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if ( ! function_exists( 'vb_woocommerce_cross_sell_display' ) ) {
function vb_woocommerce_cross_sell_display( $data = array() ) {
if ( function_exists( "is_woocommerce" ) ) {

	global $product;
	
	$cross_sells = isset( WC()->cart )
			? array_filter( array_map( 'wc_get_product', WC()->cart->get_cross_sells() ), 'wc_products_array_filter_visible' )
			: array();
	$posts_per_page= intval(vb_empty($data,'posts_per_page',-1));
 	$orderby= vb_empty($data,'orderby','rand');
	$order=  vb_empty($data,'order','desc');
 
	$cross_sells = wc_products_array_orderby( $cross_sells, $orderby, $order );
	$cross_sells = $limit > 0 ? array_slice( $cross_sells, 0, $posts_per_page ) : $cross_sells;
	
  	if ( $cross_sells ) :
 	$classes = array(
 		'vb-product',
 		'vb-item-wrapper',
  		vb_module_class($data,'product'),
    	vb_box_class($data,'product'),
		vb_product_class($data)
  	);
  	 ?>
	<div class="<?php echo  esc_attr(join( ' ', $classes ));?>">
		<?php vb_tbox($data);?>
        <div class="vb-item-content">
		<div class="vb-item-wrap">
            <div class="vb-item-list <?php echo esc_attr(vb_item_list_class($data));?>">
				<?php 
				global $post_data;
				$post_data=$data; 
                foreach ( $cross_sells as $cross_sell ):
                    $post_object = get_post( $cross_sell->get_id() );
                    setup_postdata( $GLOBALS['post'] = $post_object );
                    vb_product_module();  
                endforeach;
				$post_data=''; 

                ?>
             </div>	
         </div>
         </div>
    
	</div>	
    <?php 
	endif;
}
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Upsell Products Carousel
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if ( ! function_exists( 'vb_woocommerce_cross_sell_display_carousel' ) ) {
function vb_woocommerce_cross_sell_display_carousel( $data = array(),$return='') {
if ( function_exists( "is_woocommerce" ) ) {

	global $product;

	$cross_sells = isset( WC()->cart )
			? array_filter( array_map( 'wc_get_product', WC()->cart->get_cross_sells() ), 'wc_products_array_filter_visible' )
			: array();
	$posts_per_page= intval(vb_empty($data,'posts_per_page',-1));
 	$orderby= vb_empty($data,'orderby','rand');
	$order=  vb_empty($data,'order','desc');
 
	$cross_sells = wc_products_array_orderby( $cross_sells, $orderby, $order );
	$cross_sells = $limit > 0 ? array_slice( $cross_sells, 0, $posts_per_page ) : $cross_sells;
	
  	if ( $cross_sells ) :
  	$classes = array(
 		'vb-product',
 		'vb-item-wrapper',
  		vb_module_class($data,'product'),
 		vb_slider_class($data),
    	vb_box_class($data,'product'),
		vb_product_class($data)
  	);
  	 ?>
	<div class="<?php echo  esc_attr(join( ' ', $classes ));?>">
         <?php vb_tbox($data);?>
        <div class="vb-item-content">
		<div class="vb-slider-content">
             <div class="vb-item-list">
                 <?php 
				global $post_data;
				$post_data=$data; 
				foreach ( $cross_sells as $cross_sell ):
					$post_object = get_post( $cross_sell->get_id() );
 					setup_postdata( $GLOBALS['post'] = $post_object );
					vb_product_module();  
				endforeach;
 				$post_data=''; 
				?>
             </div>	
             
		<?php vb_post_carousel($data);?>
		</div>
	</div>
 
	</div>	
    <?php 
	endif;
}
}
}
  /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Single Product Title
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 if( ! function_exists( 'vb_theme_woocommerce_cross_sell_display' ) ) {
function vb_theme_woocommerce_cross_sell_display() {
if ( function_exists( "is_woocommerce" ) ) {
  
	$args = vb_theme_option();
	$data = [];

	foreach ($args as $key => $value) {
		if (strpos($key, 'single_product_related_') === 0) {
			$new_key = str_replace('single_product_related_', '', $key);
			if(isset($value)){
			$data[$new_key] = $value;
			}
		}
	}	
	$data['tbox_text']=vb_translate_default('products_cross_sells');
	$data['excerpt']='hide';
	$data['countdown']='hide';
	$data['instock']=vb_theme_option('product_instock');
	$data['instockquantity']=vb_theme_option('product_instockquantity');
	$data['backorder']=vb_theme_option('product_backorder');
	$data['outofstock']=vb_theme_option('product_outofstock');
	$data['stock_position']=vb_theme_option('product_stock_position');
    	 
	
   	echo '<div class="vb-el-single-product-cross_sell vb-element-single_product_cross_sell vb-aw">';
	vb_woocommerce_cross_sell_display($data);
  	echo '</div>';
}
}
}   