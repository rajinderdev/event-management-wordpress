<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
														Theme Product Countdown
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_countdown' ) ) {
function vb_theme_product_countdown() {
if ( function_exists( "is_woocommerce" ) ) {


	global $post,$product_data,$product;
 	$countdown=vb_theme_option('single_product_countdown','hide');
	if($countdown==='show'){
 		
		if ( $product->is_type( 'variable' ) ) {
				$variation_dates = array();
	
				$variations = $product->get_available_variations();
	
				 foreach ( $variations as $variation ) {
					$sale_from = get_post_meta( $variation['variation_id'], '_sale_price_dates_from', true );
					$sale_to = get_post_meta( $variation['variation_id'], '_sale_price_dates_to', true );
					  if ( !empty( $sale_from ) && !empty( $sale_to ) ) {
						$variation_dates[] = array(
							'sale_from' => $sale_from,
							'sale_to' => $sale_to
						);
					}
				}
				$latest_end_date = '';
				foreach ( $variation_dates as $date ) {
					if ( $date['sale_to'] > $latest_end_date ) {
						$latest_end_date = $date['sale_to'];
					}
				}
	
				 if ( !empty( $latest_end_date ) ) {
					echo  '<div class="vb-product-countdown">';
 					echo '<div class="vb-countdown" data-days="' . esc_attr(vb_translate_default( 'days' )) . '" data-hours="' . esc_attr(vb_translate_default( 'hours' )) . '" data-minutes="' . esc_attr(vb_translate_default( 'minutes' )) . '" data-seconds="' . esc_attr(vb_translate_default( 'seconds' )) . '" data-date="' . esc_attr( date_i18n( "Y-m-d", $latest_end_date ) ) . '"></div>';
					echo  '</div>';
				}
			} else {
				$sales_price_to = get_post_meta( $product->get_id(), '_sale_price_dates_to', true );
				$sales_price_from = get_post_meta( $product->get_id(), '_sale_price_dates_from', true );
				$diff = 0;
	
				if ( !empty( $sales_price_from ) ) {
					$diff = current_time( 'timestamp' ) - 12600 - $sales_price_from;
				}
	
				if ( !empty( $sales_price_to ) && ( $diff >= 0 ) ) {
					echo  '<div class="vb-product-countdown">';
					echo '<div class="vb-countdown" data-days="' . esc_attr(vb_translate_default( 'days' )) . '" data-hours="' .  esc_attr(vb_translate_default( 'hours' )) . '" data-minutes="' . esc_attr( vb_translate_default( 'minutes' )) . '" data-seconds="' .  esc_attr(vb_translate_default( 'seconds' )) . '" data-date="' . esc_attr( date_i18n( "Y-m-d", $sales_price_to ) ) . '"></div>';
					echo  '</div>';
				}
			}
 			
    }
	 
}
}
}
