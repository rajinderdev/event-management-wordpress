<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Product List
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
***************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_product_list' ) ) {
function vb_product_list(){
if ( function_exists( "is_woocommerce" ) ) {
	global $post_data;
 	$layout=vb_empty($post_data,'layout','top');
	$query = vb_query($post_data);
 	if( $query->have_posts() ) : 
	while ( $query->have_posts() ) : $query->the_post(); 
	
		vb_product_module();
 		 
	endwhile; 
	endif; 
}
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	 Product Class
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
***************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_product_class' ) ) {
function vb_product_class($data=array()){
if ( function_exists( "is_woocommerce" ) ) {
	
	$button_position = vb_empty($data,'button_position',vb_element_default('product_button_position'));
	$stock_position = vb_empty($data,'stock_position',vb_element_default('product_stock_position'));
	$classes = array(
 		'vb-product',
  		'vb-product-button-'.$button_position,
  		'vb-stock-'.$stock_position,
  	);
	return join( ' ', $classes );
}
}
}

/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

 															 	Product Image
																		
*///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 if( ! function_exists( 'vb_product_image' ) ) {
function vb_product_image() { 
if ( function_exists( "is_woocommerce" ) ) {
	
	
	global $post_data,$post;
	$image=vb_empty($post_data,'image','show');
	if($image==='show'){
		
		
 		$image_size = vb_empty($post_data,'image_size','full');    
		if(  has_post_thumbnail()){
			
			$thumbnail= wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), $image_size );
			$the_permalink = get_permalink();
			$class='vb-img-'.vb_empty($post_data,'image_stretch',vb_element_default('product_image_stretch'));
	
			if(!empty($thumbnail[0])){
			?>
				<div class="vb-img-product vb-aw <?php echo esc_attr($class);?>" > 
					<div class="vb-image-stretch">
					 <a <?php if(!empty($the_permalink)){?>href="<?php echo esc_url($the_permalink) ?>"  <?php } ?> >
						  <?php the_post_thumbnail($image_size,array('alt'=>esc_attr(get_the_title())));	?>
					  </a>
					</div>
					<?php  if(has_action('vb_product_image')){?>
					<div class="vb-image-container"><?php do_action('vb_product_image');?></div>
					<?php  } ?>
				 </div>
			<?php
			}
		}
		
		
	}
	
	
}
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

 															 	Product Title
																		
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

if( ! function_exists( 'vb_product_title' ) ) {
function vb_product_title() {
if ( function_exists( "is_woocommerce" ) ) {
	
	
	global $post_data;
	$post_title=vb_empty($post_data,'post_title','show');
 	if($post_title=='show'){
	
	
		$post_title = vb_empty($post_data,'post_title','show');    
		$limit = vb_empty($post_data,'post_title_length');    
		$html_tag = vb_empty($post_data,'post_title_tag','h3');    
		$the_title = wp_strip_all_tags(get_the_title());
		if ( !empty($limit) && strlen($the_title) > $limit){
			$content= mb_substr($the_title, 0,$limit).'...';
				 
		} else {
			$content= $the_title;
			$dots='';
		}
		?>
		<?php echo wp_kses('<'.$html_tag.'  class="vb-tl-title"><a href="'.get_permalink().'">'.esc_html($content).'</a></'.$html_tag.'>',vb_kses());
	 
	}
	
}
}
}

/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Product Price
																		
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_product_price' ) ) {
function vb_product_price() {
if ( function_exists( "is_woocommerce" ) ) {
	do_action( 'vb_product_price_before' );
	
	global $post_data,$product;
 	$price=vb_empty($post_data,'price','show');
 	if($price==='show'){
  		echo wp_kses(vb_get_price($product->get_price_html(true)),vb_kses());
  	}
	
	do_action( 'vb_product_price_after' );
}
}
}   

 
  
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Product Get Price
																		
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_get_price' ) ) {
function vb_get_price($price='') {
if ( function_exists( "is_woocommerce" ) ) {
	
	
	$price_html='';
 	if(!empty($price)){
	 	if(has_filter('vb_get_price_html')){
 			$price_html.= apply_filters( 'vb_get_price_html',$price);
		  }else{
		 	$price_html.='<div class="vb-price">';
		 	$price_html.=vb_number_replace($price);  
			$price_html.='</div>';	
		}
	}
 	return $price_html;


}
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Product Excerpt
																		
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

if( ! function_exists( 'vb_product_excerpt' ) ) {
function vb_product_excerpt() {
if ( function_exists( "is_woocommerce" ) ) {
	
	
	global $post,$post_data;
  	$excerpt=vb_empty($post_data,'excerpt','hide');
 	if($excerpt==='show'){
		
		
		$excerpt = vb_empty($post_data,'excerpt','hide'); 
		$limit = vb_empty($post_data,'excerpt_length');
		$visualbuilder= get_post_meta(get_the_ID(), 'visualbuilder', true);
		$get_the_excerpt = apply_filters( 'woocommerce_short_description', $post->post_excerpt );
		
		if (!empty($visualbuilder[0])){
			$get_the_excerpt= !empty($post->post_excerpt)?$post->post_excerpt:'';
		}  
		
		if(!is_array($get_the_excerpt)&& !empty( $get_the_excerpt)){
		 
				
			$the_excerpt =  wp_strip_all_tags($get_the_excerpt);
			if ( !empty($limit) && strlen($the_excerpt) > $limit){
				 $content= mb_substr( wp_strip_all_tags($get_the_excerpt), 0,$limit).'...';
					 
			}else{
				$content= $get_the_excerpt;
			}
			if(!empty($content)){?>
				<div class="vb-txt-excerpt"><?php echo wp_kses($content,vb_kses());?></div>
				<?php 
				}
				
		}
	
	
	}
	
	
}
}
}
 
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Product Countdown
																		
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

if( ! function_exists( 'vb_product_countdown' ) ) {
function vb_product_countdown() {
if ( function_exists( "is_woocommerce" ) ) {


	global $post,$post_data,$product;
 	$countdown=vb_empty($post_data,'countdown','hide');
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
					echo wp_kses('<div class="vb-countdown" data-days="' . vb_translate_default( 'days' ) . '" data-hours="' . vb_translate_default( 'hours' ) . '" data-minutes="' . vb_translate_default( 'minutes' ) . '" data-seconds="' . vb_translate_default( 'seconds' ) . '" data-date="' . esc_attr( date_i18n( "Y-m-d", $latest_end_date ) ) . '"></div>',vb_kses());
				}
			} else {
				$sales_price_to = get_post_meta( $product->get_id(), '_sale_price_dates_to', true );
				$sales_price_from = get_post_meta( $product->get_id(), '_sale_price_dates_from', true );
				$diff = 0;
	
				if ( !empty( $sales_price_from ) ) {
					$diff = current_time( 'timestamp' ) - 12600 - $sales_price_from;
				}
	
				if ( !empty( $sales_price_to ) && ( $diff >= 0 ) ) {
					echo wp_kses('<div class="vb-countdown" data-days="' . vb_translate_default( 'days' ) . '" data-hours="' . vb_translate_default( 'hours' ) . '" data-minutes="' . vb_translate_default( 'minutes' ) . '" data-seconds="' . vb_translate_default( 'seconds' ) . '" data-date="' . esc_attr( date_i18n( "Y-m-d", $sales_price_to ) ) . '"></div>',vb_kses());
				}
			}
			
			
    }
	 
}
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Product Rating
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_product_rating' ) ) {
function vb_product_rating() {
if ( function_exists( "is_woocommerce" ) ) {
	
	
  	global $product,$post_data;
	$rating=vb_empty($post_data,'rating','hide');
 	if($rating==='show'){
 		
		
 		$rating_review =  $product->get_average_rating()  ;
		?>
         <div class="vb-rating">
            <?php if(!empty($rating_review)){?>
            <?php echo wp_kses(wc_get_rating_html( $product->get_average_rating() ),vb_kses());?>
            <?php }else{?>
            <div class="star-rating"><span> <strong class="rating"></strong> </span></div>
            <?php }?>
        </div>
		<?php
	
	
	}
	 
} 
} 
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Product Rating
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_product_meta' ) ) {
function vb_product_meta(){ 
if ( function_exists( "is_woocommerce" )  ) {
	
	
 	global $post_data;
	$post_meta = vb_empty($post_data,'post_meta','show');
	$meta = vb_empty($post_data,'meta');	 
 	if($post_meta==='show' && !empty($meta)){
	
	
  		$count=0;
  		echo '<ul class="vb-meta-wrap ">';	
		foreach($meta as $key => $value){
			$count++;
			if($count > 1){
				echo wp_kses(vb_meta_separator($post_data,'meta_separator','product_meta_separator'),vb_kses());
			}
			$type= vb_empty($value,'type');
			
			 if($type==='category'){ 
				vb_meta_terms($value,__('Category','visual-builder'),'product_cat','product_meta_cat');
			}elseif($type==='tags'){ 
				vb_meta_terms($value,__('Tag','visual-builder'),'product_tag','product_meta_tag');
			} elseif($type==='brand'){ 
				vb_meta_terms($value,__('Brand','visual-builder'),'product_brand','product_meta_brand');
			}  
				
			
		 }
		 echo  '</ul>';
		 
		
	} 
	
}
} 
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Product Sale
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_product_sale' ) ) {
function vb_product_sale($preview=''){
if ( function_exists( "is_woocommerce" )  ) {
	
			
	global $post_data,$product,$post;
	$sale_type = vb_empty($post_data,'sale_type',vb_element_default('product_sale_type'));
	if($sale_type !=='hide' || !empty($preview)){
			
			
 		if(!empty($preview)){
 		
			if($sale_type =='percentage'){
				$percentage = '-50%';
				$sale =vb_number_replace($percentage);

 			}else if ($sale_type =='text'){
				$sale = vb_empty($post_data,'sale_text',vb_translate_default('sale'));
				
			}
			echo '<div class="vb-txt-product-sale">' .wp_kses($sale,vb_kses()) . '</div>';
 			 
			
		} elseif (!empty($product) && !empty($product->is_on_sale()) ){
		
			if($sale_type =='percentage'){
				if( $product->is_type('variable')){
					$percentages = array();
					$prices = $product->get_variation_prices();
					foreach( $prices['price'] as $key => $price ){
						if( $prices['regular_price'][$key] !== $price ){
							$percentages[] = '-'.round(100 - ($prices['sale_price'][$key] / $prices['regular_price'][$key] * 100));
						}
					}
					$percentage = max($percentages) . '%';
				} else {
					$regular_price = (float) $product->get_regular_price();
					$sale_price    = (float) $product->get_sale_price();
					if(!empty($regular_price) && !empty($sale_price )){
					$percentage    = '-'.round(100 - ($sale_price / $regular_price * 100)) . '%';
					}else{
						$percentage='';
					}
				}
				$sale =vb_number_replace($percentage);
			}else if ($sale_type =='text'){
				$sale = vb_empty($post_data,'sale_text',vb_translate_default('sale'));
				
			}else{
				$sale ='';
			}
		  
			if(!empty($sale)){
				echo wp_kses(apply_filters( 'woocommerce_sale_flash', '<div class="vb-txt-product-sale">' .$sale . '</div>', $post, $product ),vb_kses()); 
			}
		}	
		
		
	}
	
	
}
} 
}

/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Product Featured
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_product_featured' ) ) {
function vb_product_featured($preview='') {
if ( function_exists( "is_woocommerce" )  ) {
	
	
	global $post_data,$product;
	$featured_type = vb_empty($post_data,'featured_type',vb_element_default('product_featured_type'));
	$featured_text = vb_empty($post_data,'featured_text',vb_translate_default('featured'));	 
 	if($featured_type =='text'  &&  (!empty($preview) || !empty($product) && !empty($product->get_featured()))){
 		echo '<div class="vb-txt-product-featured">'.esc_html($featured_text).'</div>';
	}
	
	
}
}
}

/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Product Wishlist
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_product_wishlist' ) ) {
function vb_product_wishlist($class='') {
if(  function_exists( 'yith_wishlist_constructor' ) )  {
	
	
	global $post_data,$product;
	$addwish = vb_empty($post_data,'addwish','show');
	if($addwish ==='show'){
		echo '<div  class="vb-btn-addwish '.esc_attr($class).'  vbicon-wish-1">';
		echo do_shortcode( "[yith_wcwl_add_to_wishlist]" );
		echo '</div>';
	}
	
	
}				 
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Compare Button
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_product_compare' ) ) {
function vb_product_compare( $class='') {
if(  function_exists( 'yith_woocompare_constructor' )) {
	global $post_data,$post;
	
	$addcompare = vb_empty($post_data,'addcompare','show');
 	if($addcompare==='show'){
		
		
		$home = get_home_url();
 		echo wp_kses('<a  class="vb-btn-addcompare  '.$class.' vbicon-compare-1 compare button" href="'.esc_url($home.'?action=yith-woocompare-view-table&amp;iframe=yes').'"  data-product_id="'.esc_attr($post->ID).'" rel="nofollow"><span>'.vb_translate_default('compare').'</span></a>',vb_kses());
		
		
 	}
	
}
} 
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Button Add to Cart
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_product_add_to_cart' ) ) {
function vb_product_add_to_cart($class='') {
if(  function_exists( 'is_woocommerce' )) {
	
	
	global $post_data,$product;
	$addcart = vb_empty($post_data,'addcart','show');
 	if($addcart ==='show'){
	
	
		global $product;
		$args = array();
	
		if ( ! ( $product instanceof WC_Product ) ) {
			return;
		}
	
		$defaults = array(
			'quantity'              => 1,
			'class'                 => implode(
				' ',
				array_filter(
					array(
						'button',
						wc_wp_theme_get_element_class_name( 'button' ), // escaped in the template.
						'product_type_' . $product->get_type(),
						$product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '',
						$product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock() ? 'ajax_add_to_cart' : '',
						'vb-btn-addcart',
						 $class,
						'vbicon-cart-1',
					)
				)
			),
			'aria-describedby_text' => $product->add_to_cart_aria_describedby(),
			'attributes'            => array(
				'data-product_id'  => $product->get_id(),
				'data-product_sku' => $product->get_sku(),
				'aria-label'       => $product->add_to_cart_description(),
				'rel'              => 'nofollow',
			),
		);
	
		if ( is_a( $product, 'WC_Product_Simple' ) ) {
			$defaults['attributes']['data-success_message'] = $product->add_to_cart_success_message();
		}
	
		 
		
		$args = apply_filters( 'woocommerce_loop_add_to_cart_args', wp_parse_args( $args, $defaults ), $product );
	
		if ( ! empty( $args['attributes']['aria-describedby'] ) ) {
			$args['attributes']['aria-describedby'] = wp_strip_all_tags( $args['attributes']['aria-describedby'] );
		}
	
		if ( isset( $args['attributes']['aria-label'] ) ) {
			$args['attributes']['aria-label'] = wp_strip_all_tags( $args['attributes']['aria-label'] );
		}
	
		if ( ! ( $product instanceof WC_Product ) ) {
			return;
		}
	
	 
		$button = sprintf(
			'<a href="%s" data-quantity="%s" class="%s" %s><span>%s</span></a>',
			esc_url($product->add_to_cart_url()),
			esc_attr(isset($defaults['quantity']) ? $defaults['quantity'] : 1),
			esc_attr(isset($defaults['class']) ? $defaults['class'] : 'button'),
			isset($defaults['attributes']) ? wc_implode_html_attributes($defaults['attributes']) : '',
			esc_html($product->add_to_cart_text())
		);
		
		echo wp_kses($button,vb_kses());
		
	}
}
}
}

 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Product Button Image Center
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_product_button_image_center' ) ) {
function vb_product_button_image_center($class='') {
if(  function_exists( 'is_woocommerce' )) {
	
 	?>
    <div class="vb-product-button">
		<?php vb_product_wishlist('vb-btn-icon');?>
		<?php vb_product_add_to_cart('vb-btn-icon');?>
		<?php vb_product_compare('vb-btn-icon');?>
	</div>
	 
	<?php    
	 
}
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Product Button Title After
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_product_button_title_after' ) ) {
function vb_product_button_title_after($class='') {
if(  function_exists( 'is_woocommerce' )) {
	
 	?>
    <div class="vb-product-button">
 		<?php vb_product_add_to_cart();?>
		<?php vb_product_wishlist('vb-btn-icon');?>
 		<?php vb_product_compare('vb-btn-icon');?>
	</div>
	
	
	<?php     
	
}
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Product Stock
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_product_stock' ) ) {
function vb_product_stock() {
if ( function_exists( "is_woocommerce" ) ) {
	
	global $post_data;
	global $product;
	$outofstock = vb_empty($post_data,'outofstock',vb_element_default('outofstock'));
	$instock = vb_empty($post_data,'instock',vb_element_default('instock'));
  	$instockquantity = vb_isset($post_data,'instockquantity');
	if(!is_numeric($instockquantity)){
  		$instockquantity = vb_element_default('instockquantity');
	}

 
 	$backorder = vb_empty($post_data,'backorder',vb_element_default('backorder'));
	$otherstock = vb_empty($post_data,'otherstock',vb_element_default('otherstock'));
 
 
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
	
}
}
}