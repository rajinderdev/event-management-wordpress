<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Product Tabs
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
***************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_product_tabs' ) ) {
function vb_product_tabs($data=array()) {
if ( function_exists( "is_woocommerce" ) ) {

	global $product;
 

	$product_tabs = apply_filters( 'woocommerce_product_tabs', array() );
	$count = 0;
	$count_2 = 0;
	if ( ! empty( $product_tabs ) ) : ?>

        <div class="vb-tabs-wrap">
            <div class="vb-tabs-title-wrap" >
            
                <?php 
                foreach ( $product_tabs as $keys => $product_tab ) : 
                    $count++;
                    $tab_active = $count==1 ? ' vb-tab-active' : '';
                ?> 
                        <a data-key="<?php echo esc_attr($keys);?>"  class="vb-tl-tab-title <?php echo esc_attr($tab_active)?>">
                            <?php echo wp_kses( apply_filters( 'woocommerce_product_' . $keys . '_tab_title', $product_tab['title'], $keys ),vb_kses() ); ?>
                        </a>
             
                <?php 
                endforeach;
                ?>
                
            </div>
			<div class="vb-tabs-content-wrap  vb-boxed " >
            <?php foreach ( $product_tabs as $keys => $product_tab ) : 
				$callback = vb_empty($product_tab,'callback');
 				$count_2++;
				$tab_content_active = $count_2==1 ? 'vb-tab-content-active' : ' ';
			?>
            
            	 <div class="vb-txt-tab-content <?php echo esc_attr($tab_content_active);?>" data-key="<?php echo esc_attr($keys);?>">
                  <?php
				 	if($keys==='description'){
						
					} elseif ($keys==='additional_information'){
						
					}elseif( isset($callback ) ) {
                        call_user_func( $callback, $keys, $product_tab );
                    }
                    ?>
                </div>
            <?php endforeach; ?>
    
         	</div>
		</div>

	<?php
	endif; 
	?>
<?php
}
}
}