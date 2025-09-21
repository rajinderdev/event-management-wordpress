<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
	
																	Theme Mini Cart
																			
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if( ! function_exists( 'vb_theme_mini_cart' ) ) {
function vb_theme_mini_cart() { 
if ( function_exists ( "is_woocommerce" )) {
		
	$count=vb_empty($data,'cart_count',vb_header_default('cart_count'));
  
	$cart_button_width=vb_empty($data,'cart_button_width',vb_header_default('cart_button_width'));
	$key=vb_empty($data,'key');
 	?>			 
 
	<div class="vb-cart-wrap vb-aw">
     
        <?php if ( !WC()->cart->is_empty() ){?>
            
            <?php vb_mini_cart_product($data);?>
            
            <div class="vb-cart-stats"> 
            
                <div class="vb-cart-total">
                    <strong class="vb-txt-subtotal"><?php echo esc_html(vb_translate_default( 'subtotal')).':';?></strong><span class="vb-txt-subtotal-price"><?php echo wp_kses(WC()->cart->get_cart_subtotal(),vb_kses());?></span>
                </div>
                <div class="vb-cart-buttons vb-cart-buttons-<?php echo esc_attr($cart_button_width);?>">
                    <?php 
                    vb_mini_cart_view_cart();
                    vb_mini_cart_checkout();
                    ?>
                </div>
     
            </div>
        <?php }else { ?>
            <div class="vb-cart-stats"><?php echo esc_html(vb_translate_default( 'noproducts' )); ?></div>
        <?php } ?>
        
	</div>
    
	<?php
}
}
}