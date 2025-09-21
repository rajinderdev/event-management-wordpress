(function($) {
'use strict';
jQuery(document).ready(function() {
   	$.fn.vb_window = function() {
		return $(window); 
	};
   
	if (jQuery().vb_header) {
		$('body').vb_header();
 	} 
		 
	if (jQuery().vb_sticky_container) {
		$('body').vb_sticky_container();
 	} 
 
	if (jQuery().vb_aos) {
		$('body').vb_aos();
	} 
	
	if (jQuery().vb_lightbox) {
		$('body').vb_lightbox();
	} 
	if (jQuery().vb_video) {
		$('body').vb_video();
	} 

	 if ($('body').vb_nav_responsive) {
		$('body').vb_nav_responsive();
	}  	 
 
	 if ($('body').vb_countdown) {
		$('body').vb_countdown();
	}  	 
  
 	if (jQuery().vb_slider) {
		$('body').vb_slider();
	}
		 
	if (jQuery().vb_counter) {
		$('body').vb_counter();
	}
	
	if (jQuery().vb_search) {
		$('body').vb_search();
	} 
	
	if (jQuery().vb_mini_cart) {
		$('body').vb_mini_cart();
	} 
	
	if (jQuery().vb_tabs_accordion) {
		$('body').vb_tabs_accordion();
	}
			 
	if (jQuery().vb_ajax) {
		$('body').vb_ajax();
	} 
 		 
	if (jQuery().vb_zoomove) {
		$('body').vb_zoomove();
	} 
 
	 if ($('body').vb_product_button) {
		$('body').vb_product_button();
	}  	 
   	 
  		  
 });
 
 })(jQuery);