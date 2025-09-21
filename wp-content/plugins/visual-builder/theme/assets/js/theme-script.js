(function($) {
'use strict';
jQuery(document).ready(function() {
		function qty_max_hide($class){
            var val =  parseInt($class.find('.qty').val());
            var max_qty =  parseFloat($class.find('.qty').attr('max'));
            var min_qty =  parseFloat($class.find('.qty').attr('min'));
			 if (isNaN(min_qty)) {
				min_qty =0;
			  }
			   if (isNaN(max_qty)) {
					max_qty =99999999;
			  }
				if (isNaN(val)) {
					val =0;
			  }
			if(val === max_qty){
 				$class.find('.vb-qty-plus').addClass('vb-qty-hide');
			}else{
 				$class.find('.vb-qty-plus').removeClass('vb-qty-hide');
			}
 			if(val === min_qty){
 				$class.find('.vb-qty-minus').addClass('vb-qty-hide');
 			}else{
 				$class.find('.vb-qty-minus').removeClass('vb-qty-hide');
			}
		}
		$('.quantity').each(function(index, element) {
            qty_max_hide($(this));
        });
        $(document).on('click', '.vb-qty-plus,.vb-qty-minus', function() {
            var qty = $(this).closest('.quantity').find('.qty');
            if (qty.val() == '') {
                var val = 0;
            } else {
                var val = parseInt(qty.val());
            }
            var max = parseFloat(qty.attr('max'));
            var min = parseFloat(qty.attr('min'));
            var step = parseFloat(qty.attr('step'));


              
            if ($(this).is('.vb-qty-plus')) {
                if (max && (max <= val)) {
                    qty.val(max);
                  } else {
                      qty.val(val + step);
                }
				
			 
            } else {

                if (min && (min >= val)) {
                    qty.val(min);

                } else if (val >= 1) {
                    qty.val(val - step);
                }
            }
			
			 qty_max_hide($(this).parent('.quantity'));
			
			
			$('button[name="update_cart"]').attr('aria-disabled','false').removeAttr('disabled');
			
        });
 
		$(document).on('select2:open', function (e) {
		 
		  
		});
 });
 		 
 
}(jQuery));