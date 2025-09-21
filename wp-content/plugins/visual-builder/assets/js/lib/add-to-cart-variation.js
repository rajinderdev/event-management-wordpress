(function($) {
'use strict';
jQuery(document).ready(function() {

	$.fn.wc_variations_image_update = null;
		$.fn.wc_variations_image_reset = null;

		$.fn.wc_variations_image_update = function( variation ) {
      		 	var $form             = this,
			$product          = $('.vb-element-single_product_images' ),
 			$single_image      = $product.find( '.vb-img-image' ).first(),
 			$gallery_image      = $product.find( '.vb-thumbnail' ).first();
 
 
		if ( variation && variation.image && variation.image.src && variation.image.src.length > 1 ) {
 	  
  			$single_image.find('.vb-image-stretch a').wc_set_variation_attr( 'href', variation.image.full_src );
			$single_image.find('.vb-image-stretch img').wc_set_variation_attr( 'src', variation.image.full_src );
 			
			if($gallery_image.length > 0 ){
				$gallery_image.find('.vb-thumbnail-stretch img').wc_set_variation_attr( 'src', variation.image.full_src );
 				$gallery_image.trigger( 'click' );
 			} 
 
 
  
		} else {
			$form.wc_variations_image_reset();
 		} 
		
    };
	
	$.fn.wc_variations_image_reset = function() {
	 		var $form             = this,
		$product          = $('.vb-element-single_product_images' ),
 			$single_image      = $product.find( '.vb-img-image' ).first(),
 			$gallery_image      = $product.find( '.vb-thumbnail' ).first();
 
   
  			$single_image.find('.vb-image-stretch a').wc_reset_variation_attr( 'href' );
			$single_image.find('.vb-image-stretch img').wc_reset_variation_attr( 'src');
			$gallery_image.find('.vb-thumbnail-stretch img').wc_reset_variation_attr( 'src');

			 
		};
 
	  
 });
 
 })(jQuery);