<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Product Buttons Style Elementor
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_product_button_style_elementor' ) ) {
function vb_product_button_style_elementor($widget) {
	  
	  
	$button_style= vb_button_height_style_elementor(__('Product Buttons Style','visual-builder'),'button_','--vb-product-btn');
	unset($button_style['button_style_heading']); 
	unset($button_style['button_align']); 
	unset($button_style['button_color']); 
	unset($button_style['button_icon_position']); 
	unset($button_style['button_icon_space']); 
 	unset($button_style['button_padding']); 
	$button_style['button_style_start']['conditions'] = 
	[
		'relation' => 'or',
		'terms' => [
						['name' => 'addcart','operator' => '==','value' => 'show'],
						['name' => 'addwish','operator' => '==','value' => 'show'],
						['name' => 'addcompare','operator' => '==','value' => 'show'],
					],
	];
	vb_element_builder( $widget,$button_style);
	
	
	$addcart_style= vb_button_height_style_elementor(__('Add To Cart Style','visual-builder'),'addcart_','--vb-addcart');
	unset($addcart_style['addcart_style_heading']); 
	unset($addcart_style['addcart_align']); 
	unset($addcart_style['addcart_between']); 
	unset($addcart_style['addcart_icon_position']); 
	$addcart_style['addcart_style_start']['condition'] = [  'addcart'=> 'show'];
 	vb_element_builder( $widget,$addcart_style);
	
 }
}