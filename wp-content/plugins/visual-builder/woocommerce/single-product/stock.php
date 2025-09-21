<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																Woocommerce Get Stock Html
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_wc_get_stock_html' ) ) {
function vb_wc_get_stock_html( $product ) {
if ( function_exists( "is_woocommerce" ) ) {
	
	$html         = '';
	$availabilitys = $product->get_availability();
	$class        = $availabilitys['class']; 
	$availability = $availabilitys['availability'];

	if ( ! empty( $availabilitys['availability'] ) ) {
 
		if ( $class == 'in-stock' ) {
			
			$html=sprintf (
				'<div class="vb-stock"><div class="stock in-stock">'.vb_translate_default('instockitemavailable'). '</div></div>',
				$product->get_stock_quantity()
			);
 		} elseif ( $class == 'out-of-stock' ) {
			$html=  '<div class="vb-stock"><div class="stock out-of-stock">' . vb_translate_default('outofstock') . '</div></div>';
		} elseif ( $class == 'available-on-backorder' ) {
			$html=  '<div class="vb-stock"><div class="stock available-on-backorder">' . vb_translate_default('backorder') . '</div></div>';
		}else{
			 $html= '<div class="vb-stock"><div class="stock ' . esc_attr( $class ) . '">' . $availability  . '</div></div>';	
		}
 
 	} 
	return $html;
}
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																Woocommerce template Single Stock Preview
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_woocommerce_template_single_stock_preview' ) ) {
function vb_woocommerce_template_single_stock_preview($data=array()) {
if ( function_exists( "is_woocommerce" ) ) {
	$stock = vb_empty($data,'preview_stock','instock');
	?> 
	<div class="vb-stock-wrap">
    <?php 
   
 	if( $stock =='outofstock' ){ 
		
			echo '<div class="vb-stock"><div class="stock out-of-stock">'.wp_kses(vb_translate_default('outofstock'),vb_kses()).'</div>';
		  
	}else if( $stock =='instockquantity' ){ 
		
		printf(
			'<div class="vb-stock"><div class="stock in-stock">'.wp_kses(vb_translate_default('instockitemavailable'),vb_kses()). '</div></div>',
			99
		);
			
	}else if( $stock =='instock' ){ 
		echo '<div class="vb-stock"><div class="stock in-stock">'.wp_kses(vb_translate_default('instock'),vb_kses()). '</div></div>';
 
	}elseif($stock =='backorder' ){  
	
		echo '<div class="vb-stock"><div class="stock available-on-backorder">'.wp_kses(vb_translate_default('backorder'),vb_kses()). '</div></div>';
		
	}  elseif($stock =='otherstock' ){  
	
		echo '<div class="vb-stock"><div class="stock">'.wp_kses(vb_translate_default('otherstock'),vb_kses()). '</div></div>';
		
	} ;?>
    </div>
    <?php
}
}
}
 
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																Woocommerce Template Single Stock
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_woocommerce_template_single_stock' ) ) {
function vb_woocommerce_template_single_stock($data=array()) {
if ( function_exists( "is_woocommerce" ) ) {
	
  	?> 
	<div class="vb-stock-wrap">
    <?php 
	global $product;
	$outofstock = vb_empty($data,'outofstock');
	$instock = vb_empty($data,'instock');
  	$instockquantity = vb_isset($data,'instockquantity');
	$backorder = vb_empty($data,'backorder');
	$otherstock = vb_empty($data,'otherstock');
	 
	$stock = !empty($product->get_stock_status())?$product->get_stock_status():'';
	$availabilitys = $product->get_availability();
	$availability = vb_empty($availabilitys,'availability');
 	if(!empty($availabilitys)){
		if( $outofstock ==='show' && $stock =='outofstock' ){ 
		
			echo '<div class="vb-stock"><div class="stock out-of-stock">'.esc_html(vb_translate_default('outofstock')).'</div></div>';
	  
		}else if($instock ==='show' && $stock =='instock' ){ 
			 $get_stock_quantity = !empty($product->get_stock_quantity())? intval($product->get_stock_quantity()):'';
			$instockquantity =  (isset($instockquantity) && is_numeric($instockquantity)) ?intval($instockquantity):99;
			if( !empty($get_stock_quantity)){
				 if($instockquantity > $get_stock_quantity){
					printf(
						'<div class="vb-stock"><div class="stock in-stock">'.esc_html(vb_translate_default('instockitemavailable')). '</div></div>',
						esc_html($product->get_stock_quantity())
					);
				} else{
					echo '<div class="vb-stock"><div class="stock in-stock">'.esc_html(vb_translate_default('instock')). '</div></div>';
				}
			}
		}elseif($backorder ==='show' && $stock =='onbackorder' ){ 
			echo  '<div class="vb-stock"><div class="stock available-on-backorder">'.esc_html(vb_translate_default('backorder')). '</div></div>';
		}elseif($otherstock ==='show'){ 
			echo '<div class="vb-stock"><div class="stock">'.wp_kses($availability,vb_kses()). '</div></div>';
			
		}
	} 
	?>
    </div>
    <?php
}
}
}
 
  /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																Theme Woocommerce Template Single Excrept
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 if( ! function_exists( 'vb_theme_woocommerce_template_single_stock' ) ) {
function vb_theme_woocommerce_template_single_stock() {
if ( function_exists( "is_woocommerce" ) ) {
	$data=[
		'outofstock'		=>vb_theme_option('single_product_outofstock'),
		'instock'			=>vb_theme_option('single_product_instock'),
		'instockquantity'	=>vb_theme_option('single_product_instockquantity'),
		'backorder'			=>vb_theme_option('single_product_backorder'),
		'otherstock'		=>vb_theme_option('single_product_otherstock'),
	
	];
	global $product;
 	if( vb_theme_option('single_product_instock')==='show' || vb_theme_option('single_product_instockquantity')==='show' || vb_theme_option('single_product_backorder')==='show') {	
		echo '<div class="vb-el-single-product-stock vb-element-single_product_stock">';
		  vb_woocommerce_template_single_stock($data);
		echo '</div>';
	}
	
}
}
}
 