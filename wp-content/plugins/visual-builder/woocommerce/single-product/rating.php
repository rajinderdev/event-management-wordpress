<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																Woocommerce Temeplate Single Rating
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_woocommerce_template_single_rating_preview' ) ) {
function vb_woocommerce_template_single_rating_preview($data=[]) {
if ( function_exists( "is_woocommerce" ) ) {

 	$single_review = vb_empty($data,'customer_review',vb_translate_default('customer_review'));
	$multiple_reviews = vb_empty($data,'customer_reviews',vb_translate_default('customer_reviews'));
	?>
	
	<div class="vb-product-rating">
		<?php
		echo '<div class="vb-rating">'; 
		echo wp_kses(wc_get_rating_html( 3, 1 ),vb_kses()); 
		echo '</div>'; 
		if (strpos($multiple_reviews, '%s') !== false) {
			$customer=sprintf($multiple_reviews,3 );
		}else{
			$customer= $multiple_reviews ;
		}
		echo '<a href="#reviews" class="vb-tl-rating" rel="nofollow">' . wp_kses($customer,vb_kses()) . '</a>';
		?>
	</div>
	
<?php
}
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
													  Woocommerce Temeplate Single Rating
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_woocommerce_template_single_rating' ) ) {
function vb_woocommerce_template_single_rating($data=array()) {
if ( function_exists( "is_woocommerce" ) ) {
 
	if ( ! wc_review_ratings_enabled() ) {
		return;
	}
	global $product;
	
	$rating_count = $product->get_rating_count();
	$review_count = $product->get_review_count();
	$average      = $product->get_average_rating();
	$single_review = vb_empty($data,'customer_review',vb_translate_default('customer_review'));
	$multiple_reviews = vb_empty($data,'customer_reviews',vb_translate_default('customer_reviews'));
	if ( $rating_count > 0 ) : ?>
	
		<div class="vb-product-rating">
			<?php 
			echo '<div class="vb-rating">';
			echo wp_kses(wc_get_rating_html( $average, $rating_count ),vb_kses());
			echo '</div>'; 
		
			if ( comments_open() ) : 
				 
				if($review_count > 1){
					if (strpos($multiple_reviews, '%s') !== false) {
						$customer=sprintf($multiple_reviews,$review_count );
					}else{
						$customer= $multiple_reviews ;
					}
				}else{
					if (strpos($single_review, '%s') !== false) {
						$customer=sprintf($single_review,$review_count );
					}else{
						$customer= $single_review ;
					}
				}
				 
				echo '<a href="#reviews" class="vb-tl-rating" rel="nofollow">' . wp_kses($customer,vb_kses()). '</a>';
  			endif 
			?>
		</div>
	
	<?php endif;

}
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
												 Theme Woocommerce Temeplate Single Rating
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 if( ! function_exists( 'vb_theme_woocommerce_template_single_rating' ) ) {
function vb_theme_woocommerce_template_single_rating() {
if ( function_exists( "is_woocommerce" ) ) {
 	global $post;
 	if( vb_theme_option('single_product_rating')=='show') {	
    echo '<div class="vb-el-single-product-rating vb-element_single_product_rating">';
	vb_woocommerce_template_single_rating();
    echo '</div>';
	}
}
}
}
