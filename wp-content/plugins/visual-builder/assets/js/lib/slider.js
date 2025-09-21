(function($) {
    $.fn.vb_slider = function() {
        $(this).find('.vb-slider-options').each(function(index, block) {

            var data_slider = jQuery.parseJSON($(this).html());

             if ($(this).parents('.vb-slider').find('.vb-item-list').hasClass('vb-slider-list')) {
 				} else {
                if (jQuery().vb_lightslider) {

                    $(this).parents('.vb-slider').find('.vb-item-list').vb_lightslider(data_slider);
                 }
            }
			
		 
        });
    }
}(jQuery));