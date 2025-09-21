(function($) {
		/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																				Search
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/   
    $.fn.vb_mini_cart = function() { 
  
		/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																	Added to Cart Reoved From Cart
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 
    $(document).on("added_to_cart removed_from_cart", function() {
		
		
		$('.vb-nav-cart,.vb-sub-cart').each(function() {
			var $this=$(this);
			var $data =$this.find('.vb-cart-data').html();

 			if($this.is('.vb-sub-cart')){
				var $sub_key =$this.vb_sub_key();
 				$data =$('.vb-el-'+$sub_key).find('.vb-cart-data').html();
			} 
			 $.ajax({
				type: "POST",
				dataType: "html",
				url: vb_js.ajaxurl,
				data:  {
					action: 'vb_nav_mini_cart',
					cart_data: $data,	
					_wpnonce: vb_js.nonce,
 				},
				success: function(html) {
 					if($this.is('.vb-sub-cart')){
							
						var $reza ='<div class="vb-cart">'+html+'</div>';
						var $html = $($reza);
  						 $html.find('.vb-sub-heading').remove();
  						 $html.find('a').first().remove();
						$html.find('.vb-cart-wrap').unwrap();
								$this.find('.vb-sub-wrap > .vb-drop').html('').append($html);
						}else{
								$this.find('li').first().html('').append(html);
						}
	
				},
				error: function(jqXHR, textStatus, errorThrown) {
					$loader.html(jqXHR + " :: " + textStatus + " :: " + errorThrown);
				}
			}); 
		});
	}); 
	
	jQuery(document).on('added_to_cart', function(event, fragments, cart_hash, $button) {
	   var $viewCartButton = $button.next('.added_to_cart');
	
	  if ($viewCartButton.length) {
		 var originalClasses = $button.attr('class');
		 //if( $button.hasClass('.vb-btn-addcart')){
		  $viewCartButton.attr('class', originalClasses + ' added_to_cart');
		 //}
	  }
	});

 	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																	Added to Cart Reoved From Cart
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 
    $(document).on('added_to_wishlist removed_from_wishlist', function() {
		var counter = $('.vb-nav-wish .vb-count span');
		$.ajax({
                url: yith_wcwl_l10n.ajax_url,
                data: {
                    action: 'yith_wcwl_update_wishlist_count'
                },
                dataType: 'json',
                success: function(data) {
                    counter.html(data.count);
                },
                beforeSend: function() {
                    counter.block();
                },
                complete: function() {
                    counter.unblock();
                }
            })
        });
		
	 		
		
 	};
}(jQuery));		