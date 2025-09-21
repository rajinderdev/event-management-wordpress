<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Related Products Preview
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if ( ! function_exists( 'vb_woocommerce_related_products_preview' ) ) {
function vb_woocommerce_related_products_preview( $data = array() ) {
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
 																		Related Products Carousel Preview
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if ( ! function_exists( 'vb_woocommerce_related_products_carousel_preview' ) ) {
function vb_woocommerce_related_products_carousel_preview( $data = array() ) {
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
 																		Related Products  
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if ( ! function_exists( 'vb_woocommerce_related_products' ) ) {
function vb_woocommerce_related_products( $data = array() ) {
if ( function_exists( "is_woocommerce" ) ) {

	global $product;

	$posts_per_page = intval(vb_empty($data,'posts_per_page',-1));
 	$orderby	= vb_empty($data,'orderby','rand');
	$order	=  vb_empty($data,'order','desc');
 
	$related_products  = array_filter( array_map( 'wc_get_product', wc_get_related_products( $product->get_id(), $posts_per_page, $product->get_upsell_ids() ) ), 'wc_products_array_filter_visible' );
  	$related_products  = wc_products_array_orderby( $related_products, $orderby, $order );
	
	
  	if ( $related_products ) :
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
			 
                foreach ( $related_products as $related_product ):
                    $post_object = get_post( $related_product->get_id() );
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
 																		Related Products Carousel
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if ( ! function_exists( 'vb_woocommerce_related_products_carousel' ) ) {
function vb_woocommerce_related_products_carousel( $data = array() ) {
if ( function_exists( "is_woocommerce" ) ) {
	global $product;

	$posts_per_page = intval(vb_empty($data,'posts_per_page',-1));
 	$orderby	= vb_empty($data,'orderby','rand');
	$order	=  vb_empty($data,'order','desc');
 
	$related_products  = array_filter( array_map( 'wc_get_product', wc_get_related_products( $product->get_id(), $posts_per_page, $product->get_upsell_ids() ) ), 'wc_products_array_filter_visible' );
  	$related_products  = wc_products_array_orderby( $related_products, $orderby, $order );
	
  	if ( $related_products ) :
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
				foreach ( $related_products as $related_product ):
					$post_object = get_post( $related_product->get_id() );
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
 if( ! function_exists( 'vb_theme_woocommerce_output_related_products' ) ) {
function vb_theme_woocommerce_output_related_products() {
if ( function_exists( "is_woocommerce" ) ) {

	if(vb_theme_option('single_product_related')==='show'){
 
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
	$data['tbox_text']=vb_translate_default('products_related');
	$data['excerpt']='hide';
	$data['countdown']='hide';
	$data['instock']=vb_theme_option('product_instock');
	$data['instockquantity']=vb_theme_option('product_instockquantity');
	$data['backorder']=vb_theme_option('product_backorder');
	$data['outofstock']=vb_theme_option('product_outofstock');
	$data['stock_position']=vb_theme_option('product_stock_position');
    	 
   	echo '<div class="vb-el-single-product-related vb-element-single_product_related vb-aw">';
	vb_woocommerce_related_products($data);
  	echo '</div>';
	}
}
}
}  