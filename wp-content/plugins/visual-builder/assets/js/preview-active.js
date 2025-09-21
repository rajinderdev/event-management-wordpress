(function($, undefined) {
 'use strict';
 
  	$.fn.vb_preview_active = function() {
 
		/******************************************************************************************************************************************************
		******************************************************************************************************************************************************
			
																					vb_header
																					
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/   
		$('.vb_preview').contents().find('.vb_wrapper_preview').on("click", " .vb_element_active > .vb-menu-clicked:not(.vb-sub-side) > li:has(> .vb-drop) > a", function(event) {
			event.preventDefault(); 
			$(this).vb_menu_acitve();
			event.stopPropagation();
		});
		
		$('.vb_preview').contents().find('.vb_wrapper_preview').on("click",'.vb_element_active > [class*="vb-nav-"].vb-menu > li:has(>.vb-drop) > a',function (event) {
			event.preventDefault(); 
			$(this).vb_side_active();
			event.stopPropagation();		
			event.stopImmediatePropagation();  
		});
		
 		$('.vb_preview').contents().on("click",'.vb-side .vb-side-close',function () {
	 		event.preventDefault(); 
			$(this).vb_side_close();
			event.stopPropagation();
  		}); 
		$('.vb_preview').contents().on("click", " .vb-pointer", function(event) {
			event.preventDefault(); 
			$(this).vb_menu_pointer();
			event.stopPropagation();
 		 }); 
		/******************************************************************************************************************************************************
		******************************************************************************************************************************************************
			
																					Light Box
																					
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/   
		 
		$('.vb_preview').contents().find('.vb_wrapper_preview').on("click",'.vb_element_active .vb-image-lightbox',function(event) {
			event.preventDefault();
			if(!$(this).parents('.vb_element_active').find('.vb-btn-lightbox').length){
 				$(this).vb_lightbox_open();
			} 
			$(this).vb_lightbox_open();
			event.stopPropagation();
		});
		$('.vb_preview').contents().find('.vb_wrapper_preview').on("click",'.vb_element_active .vb-btn-lightbox',function(event) {
			event.preventDefault();
			var $lightbox = $(this).parents('.vb_element_active').find('.vb-image-lightbox');
 			$lightbox.vb_lightbox_open();
			event.stopPropagation();
		});
		
		$(document).on('click','.vb-btn-lightbox',function(event) {
				event.preventDefault();
				var $lightbox = $(this).parents('[class*="vb-el-"]').find('.vb-image-lightbox');
  				$lightbox.vb_lightbox_open();
 				event.stopPropagation();

			});
		$('.vb_preview').contents().on('click','.vb-lightbox-prevbig',function(event) {
			event.preventDefault();
			$(this).vb_lightbox_prev();
			event.stopPropagation();
		});
		
		$('.vb_preview').contents().on('click','.vb-lightbox-nextbig',function(event) {
			event.preventDefault();
			$(this).vb_lightbox_next();
			event.stopPropagation();
		});
 		
 		$('.vb_preview').contents().on('click','.vb-lightbox-close',function(event) {
			event.preventDefault();
			$(this).vb_lightbox_close();
			event.stopPropagation();
		});					 
		 
		/******************************************************************************************************************************************************
		******************************************************************************************************************************************************
			
																					Tabs According
																					
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/  
		$('.vb_preview').contents().find('.vb_wrapper_preview').on('click','.vb_element_active > .vb-accordion .vb-tl-accordion', function(event) {
			event.preventDefault(); 
			$(this).vb_accordion();
			event.stopPropagation();		 
		});
			
		$('.vb_preview').contents().find('.vb_wrapper_preview').on('click','.vb_element_active  .vb-tabs-wrap .vb-tl-tab-title', function(event) {
			event.preventDefault(); 
			$(this).vb_tabs();
			event.stopPropagation();		 				
		});		
	 	/******************************************************************************************************************************************************
		******************************************************************************************************************************************************
			
																					Search Close
																					
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 
		$('.vb_preview').contents().find('.vb_wrapper_preview').on('keyup','.vb_element_active .vb-search input', function() {
			$(this).vb_search_keyup();
 		});
		
        $('.vb_preview').contents().on('click',function (event) {
	  		if ($(event.target).closest(".vb-search-ajax-drop,.vb-search,.vb-side-search").length === 0) {
				$(this).vb_search_all_close();
			}
		});

		$('.vb_preview').contents().find('.vb_wrapper_preview').on('click','.vb_element_active .vb-search .vb-search-ajax-close',function () {
			event.preventDefault(); 
			$(this).vb_search_close();
				event.stopPropagation();
		
		 });
	 	/******************************************************************************************************************************************************
		******************************************************************************************************************************************************
			
																					Search Close
																					
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 
		$('.vb_preview').contents().find('.vb_wrapper_preview').on('keyup','.vb_element_active .vb-search input', function() {
			$(this).vb_search_keyup();
 		});
		
        $('.vb_preview').contents().on('click',function (event) {
	  		if ($(event.target).closest(".vb-search-ajax-drop,.vb-search,.vb-side-search").length === 0) {
				$(this).vb_search_all_close();
			}
		});

 		 
		  
	 	 
		  
 	}; 
 
})(jQuery);