(function($, undefined) {
 'use strict';
 
  	$.fn.vb_element_preview = function() {
 
		var $element =$(this); 
		if (jQuery().vb_header) {
			$element.vb_header();
		} 
		if (jQuery().vb_aos) {
			$('body').vb_aos();
		} 
		if (jQuery().vb_sticky_container) {
			$element.vb_sticky_container();
		} 
		if (jQuery().vb_video) {
			$element.vb_video();
		}   
		if (jQuery().vb_nav_responsive) {
			$element.vb_nav_responsive();
		}  	 
 
	  	if (jQuery().vb_slider) {
             $element.vb_slider();
         } 
		 
		 if (jQuery().vb_counter) {
             $element.vb_counter();
         }
  		if (jQuery().vb_search) {
			 $element.vb_search();
 		} 
		 if (jQuery().vb_mini_cart) {
			 $element.vb_mini_cart();
 		}  
		 
		if (jQuery().vb_countdown) {
			$element.vb_countdown();
		}  
		if (jQuery().vb_zoomove) {
			$element.vb_zoomove();
		}  			 
 	 };
	 
	jQuery(document).ready(function() {		
 	window.addEventListener('message', function(event) {
			if (event.data.massage === 'triggerChange') {
				$(event.data.element).vb_element_preview();
			}
	}, false);
	});
 
})(jQuery);