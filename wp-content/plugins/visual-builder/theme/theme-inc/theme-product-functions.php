<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Archive Product Init
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_archive_product_init' ) ) {
add_action( 'after_setup_theme', 'vb_theme_archive_product_init',9999999 );
function  vb_theme_archive_product_init() {
if ( function_exists( "is_woocommerce" ) ) {
	
	if (has_filter('vb_theme_slug')) {
		//Before Main Content
 		remove_action('woocommerce_before_main_content','woocommerce_breadcrumb',20);
		//Before Shop Header
		remove_action( 'woocommerce_shop_loop_header','woocommerce_product_taxonomy_archive_header' );
		add_action( 'woocommerce_shop_loop_header','vb_theme_woocommerce_product_taxonomy_archive_header' );

		remove_action( 'woocommerce_before_main_content', 'woocommerce_output_all_notices', 10 );
 		add_action( 'woocommerce_before_main_content','woocommerce_output_all_notices' ,10);
		//Before Shop Loop
		remove_action( 'woocommerce_before_shop_loop','woocommerce_output_all_notices' ,10);
		add_action( 'woocommerce_before_shop_loop','vb_woocommerce_output_all_notices',10 );
			 
		add_action( 'woocommerce_before_shop_loop','vb_theme_before_woocommerce_result_count',19 );
		add_action( 'woocommerce_before_shop_loop','vb_theme_after_woocommerce_result_count',31 );
 		if(vb_element_default('product_item_box')==='none' ){
			add_action( 'woocommerce_before_shop_loop','vb_theme_archive_product_divider',32 );
		}
		//After Shop Loop
		remove_action( 'woocommerce_after_shop_loop','woocommerce_pagination',10 );
		add_action( 'woocommerce_after_shop_loop','vb_theme_woocommerce_pagination',10 );
		
		//Other
		add_action( 'woocommerce_after_quantity_input_field', 'vb_quantity_plus_sign' );
		add_action( 'woocommerce_before_quantity_input_field', 'vb_quantity_minus_sign' );
		add_action( 'wp_enqueue_scripts', 'vb_woocommerce_cart_fragments', 11); 
		add_filter( 'woocommerce_get_price_html', 'vb_theme_product_price' );
		add_filter( 'woocommerce_cart_item_price', 'vb_theme_product_price' );
		add_filter( 'woocommerce_cart_item_subtotal', 'vb_theme_product_price' );  
		add_filter( 'woocommerce_cart_subtotal', 'vb_theme_product_price' );  
		add_filter( 'woocommerce_cart_total', 'vb_theme_product_price' );
		add_filter('vb_element_default', 'vb_theme_product_element_default',110,2);
		add_filter( 'vb_get_price_html', 'vb_theme_get_price_html',1);
		add_filter( 'loop_shop_per_page', 'vb_theme_loop_shop_per_page', 10 );
		
		
		
		
		add_filter('woocommerce_before_widget_product_list','vb_theme_before_widget_product_list',1);
		add_filter('woocommerce_after_widget_product_list','vb_theme_after_widget_product_list',1);
	
		add_filter('woocommerce_before_widget_product_review_list','vb_theme_before_widget_product_list',1);
		add_filter('woocommerce_after_widget_product_review_list','vb_theme_after_widget_product_list',1);
 
 		remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
 
 		add_filter( 'page_template', 'vb_theme_product_page_template',99);

 

	}
	
}
}
}
 if( ! function_exists( 'vb_theme_page_product_init' ) ) {
add_action( 'wp', 'vb_theme_page_product_init',9999999 );
function  vb_theme_page_product_init() {
if ( function_exists( "is_woocommerce" ) ) {

	if (has_filter('vb_theme_slug')) {
		
		if ( is_cart() ) {
		add_action( 'vb_main_after', 'vb_theme_woocommerce_cross_sell_display' );
		}
	}
}
}
}

/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	 Template
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_theme_product_page_template' ) ) {
function vb_theme_product_page_template( $page_template ) {

        $content_template = VISUALBUILDER_PATH.'template/content-template.php';
 
        $wishlist_page_id = get_option( 'yith_wcwl_wishlist_page_id' );

        if ( has_filter('vb_theme_slug') && function_exists( 'is_checkout' ) && is_checkout() ) {
            $page_template = $content_template;

        } elseif ( has_filter('vb_theme_slug') && function_exists( 'is_cart' ) && is_cart() ) {
            $page_template = $content_template;

        } elseif ( has_filter('vb_theme_slug') && function_exists( 'is_account_page' ) && is_account_page() ) {
            $page_template = $content_template;

        } elseif ( has_filter('vb_theme_slug') && is_page( $wishlist_page_id ) ) {
             $page_template = $content_template;

		}

        return $page_template;
    }
} /*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Product Args
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_args' ) ) {
function vb_theme_product_args() {
	
	$keys = vb_theme_option();
	$args = [];

	foreach ($keys as $key => $value) {
		if (strpos($key, 'product_') === 0) {
			$new_key = str_replace('product_', '', $key);
			if(isset($value)){
			$args[$new_key] = $value;
			}
		}
	}
	

	return $args;

}
}


/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Product
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product' ) ) {
function vb_theme_product($tbox_text=''){
if ( function_exists( "is_woocommerce" ) ) {
 	$args=array(
  		'data'					=>  vb_theme_product_args(), 
  	);
 	$args['data']['tbox_text']=!empty($tbox_text)?$tbox_text:vb_translate_default('product');
 	$args['data']['archive']=true;
 	$args['data']['none_ajax']=true;
 	$args['data']['posts_per_page']=get_option('posts_per_page');
 	$args['data']['pagination_type']='page_numbers';
	  
	echo '<div class="vb-el-product vb-element-product vb-aw">';
	vb_product_config($args);
	echo '</div>';
}
 }
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Before Woocommerce Result Count
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_woocommerce_product_loop_start' ) ) {
 function  vb_theme_woocommerce_product_loop_start() {
if ( function_exists( "is_woocommerce" ) ) {
	 
	 	$data=vb_theme_product_args();
 
		echo '<div class="vb-item-wrap">';
	echo '<div class="vb-item-list '.esc_attr(vb_item_list_class($data)).'">';
	 

}
}
}
if( ! function_exists( 'vb_theme_woocommerce_product_loop_end' ) ) {
 function  vb_theme_woocommerce_product_loop_end() {
if ( function_exists( "is_woocommerce" ) ) {
	 
	echo '</div>';
	echo '</div>';
}
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Before Woocommerce Result Count
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_before_woocommerce_result_count' ) ) {
 function  vb_theme_before_woocommerce_result_count() {
if ( function_exists( "is_woocommerce" ) ) {
	 
 	$class=vb_element_default('product_item_box')!=='none'?'vb-boxed':'';
	echo '<div class="vb-woocommerce-result '.esc_attr($class).'">';
}
}
}
if( ! function_exists( 'vb_theme_after_woocommerce_result_count' ) ) {
 function  vb_theme_after_woocommerce_result_count() {
if ( function_exists( "is_woocommerce" ) ) {
	 
	echo '</div>';
	
}
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Archive Product Divider
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_archive_product_divider' ) ) {
function vb_theme_archive_product_divider() {
if ( function_exists( "is_woocommerce" ) ) {
	
	echo '<div class="vb-element-divider vb-el-archive-product-divider"><div class="vb-divider"></div></div>';
}
}
}
if( ! function_exists( 'vb_theme_woocommerce_output_all_notices' ) ) {
function vb_theme_woocommerce_output_all_notices() {
if ( function_exists( "is_woocommerce" ) ) {
	
	echo '<div class="vb-element-woocommerce_notices vb-el-woocommerce-notices">';
	vb_woocommerce_output_all_notices();
	echo '</div>';
}
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Content Product 
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_content_product' ) ) {
function  vb_theme_content_product() {
if ( function_exists( "is_woocommerce" ) ) {
	
	$args=vb_theme_product_args();
  	vb_product_module( $args);
}
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Product Element Default 
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_element_default' ) ) {
function vb_theme_product_element_default($default) {
if ( function_exists( "is_woocommerce" ) ) {
	
  	$data=vb_theme_option();
 	$array=array(
  		'product_meta_separator',
 		'product_sale_type',
	 	'product_featured_type', 
    	'product_box',
		'product_item_box',
		'product_image_stretch',
 	);
  
	
	$product_meta=array('cat','tag','brand');
	foreach($product_meta as $meta_key){
		$array[]='product_meta_'.$meta_key.'_before_type';
		$array[]='product_meta_'.$meta_key.'_before_text';
		$array[]='product_meta_'.$meta_key.'_icon_type';
		$array[]='product_meta_'.$meta_key.'_icon';
 	}
	
	foreach($array as $key){
		if(!empty($data[$key])){
 			$default[$key]=$data[$key];
		}
 	}
	if(isset($data['product_instockquantity'])){
	$default['instockquantity']=$data['product_instockquantity'];
	}
	return $default;
}
}
}/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Loop Shop Pre Page
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_loop_shop_per_page' ) ) {
function vb_theme_loop_shop_per_page( $cols ) {
if ( function_exists( "is_woocommerce" ) ) {
	
	return vb_theme_option('product_posts_per_page',12 );
}
}
}

 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Quantity Plus
 
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
 if( ! function_exists( 'vb_quantity_plus_sign' ) ) {
function vb_quantity_plus_sign() {
   echo '<div class="vb-qty-plus" >+</div>';
}
}
if( ! function_exists( 'vb_quantity_minus_sign' ) ) {
function vb_quantity_minus_sign() {
   echo '<div  class="vb-qty-minus" >-</div>';
}
}

 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Cart Fragments
 
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if( ! function_exists( 'vb_woocommerce_cart_fragments' ) ) {
function vb_woocommerce_cart_fragments() {
	if (is_front_page()) wp_dequeue_script('wc-cart-fragments');
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Cart Theme Product Price
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_price' ) ) {
function vb_theme_product_price( $price ) {
	$out='';
 
	if(!empty($price)){
		$out.='<div class="vb-price">';
 		$out.=vb_number_replace($price);
 		$out.='</div>';
	}
 	return $out;
} 
} 
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Price
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_price' ) ) {
 function vb_theme_price() {
if ( function_exists( "is_woocommerce" ) ) {
	 
 	global $product;
	echo wp_kses(vb_number_replace($product->get_price_html(true)),vb_kses());  
}
}   
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Get Price Html
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_get_price_html' ) ) {
function vb_theme_get_price_html( $price ) {
if ( function_exists( "is_woocommerce" ) ) {
	
	$out='';
 
	if(!empty($price)){
  		$out.=vb_number_replace($price);
 	}
 	return $out;
} 
}
}
 
  