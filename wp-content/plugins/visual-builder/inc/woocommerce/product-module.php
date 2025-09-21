<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
															Product Module Init
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if ( !function_exists( "vb_product_module_init" ) ) {
function vb_product_module_init(){
if ( function_exists( "is_woocommerce" ) ) {
	
	global $post_data;
	$button_position = vb_empty($post_data,'button_position',vb_element_default('product_button_position'));
	$stock_position = vb_empty($post_data,'stock_position',vb_element_default('stock_position'));
	
	 
	 // Details Before 
	add_action( 'vb_product_item_before','vb_product_image',5 );
 	
  	
	// Product Image 
	if($stock_position=='image'){
	add_action('vb_product_image', 'vb_product_stock', 5);
	}
	add_action( 'vb_product_image','vb_product_sale',10 );
 	add_action( 'vb_product_image','vb_product_featured',15 );
	if($button_position=='image-center'){
	add_action( 'vb_product_image','vb_product_button_image_center',20 );
	}	
	
	
	
	
	// Product Title 
 	add_action( 'vb_product_title_before','vb_product_meta',10 );
 	if(	$stock_position==='title-before'){
 	add_action( 'vb_product_title_before','vb_product_stock',5 );
	}	
	
 	add_action( 'vb_product_title','vb_product_title',5 );
	if(	$stock_position==='title-after'){
	add_action('vb_product_title_after', 'vb_product_stock', 5);
	}	
  	add_action( 'vb_product_title_after','vb_product_rating',10 );
 	add_action( 'vb_product_title_after','vb_product_price',15 );
	add_action( 'vb_product_title_after','vb_product_excerpt',20 );
	add_action( 'vb_product_title_after','vb_product_countdown',25 );
	if($button_position==='title-after'){
 	add_action( 'vb_product_title_after','vb_product_button_title_after',30 );
	}
	
	// Product Price 
  	if(	$stock_position==='price-before'){
	add_action('vb_product_price_before', 'vb_product_stock', 5);
	}		 
	if(	$stock_position==='price-after'){
	add_action('vb_product_price_after', 'vb_product_stock', 5);
	}	
	
	 
	
}
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
															Product Module Before
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if ( !function_exists( "vb_product_module_before" ) ) {
function vb_product_module_before(){
if ( function_exists( "is_woocommerce" ) ) {

	remove_action( 'vb_product_item_before','vb_product_image',5 );
   	
	// Product Image 
	remove_action('vb_product_image', 'vb_product_stock', 5);
	remove_action( 'vb_product_image','vb_product_sale',10 );
 	remove_action( 'vb_product_image','vb_product_featured',15 );
	remove_action( 'vb_product_image','vb_product_button_image_center',20 );
	
	// Product Title 
 	remove_action( 'vb_product_title_before','vb_product_meta',10 );
 	remove_action( 'vb_product_title_before','vb_product_stock',5 );
	
 	remove_action( 'vb_product_title','vb_product_title',5 );
	
	remove_action('vb_product_title_after', 'vb_product_stock', 5);
  	remove_action( 'vb_product_title_after','vb_product_rating',10 );
 	remove_action( 'vb_product_title_after','vb_product_price',15 );
	remove_action( 'vb_product_title_after','vb_product_excerpt',20 );
	remove_action( 'vb_product_title_after','vb_product_countdown',25 );
 	remove_action( 'vb_product_title_after','vb_product_button_title_after',30 );
	
	
	// Product Price 
	remove_action('vb_product_price_before', 'vb_product_stock', 5);
	remove_action('vb_product_price_after', 'vb_product_stock', 5);
}
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Product Module 1
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_product_module' ) ) {
function vb_product_module(){
if ( function_exists( "is_woocommerce" ) ) {
	 
	 
 	global $product;
	 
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
 	
}
} 
}