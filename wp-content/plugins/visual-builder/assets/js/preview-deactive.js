(function($, undefined) {
 'use strict';
 
  	$.fn.vb_preview_deactive = function() {
 
 	 	$('.vb_preview').contents().find('.vb_wrapper_preview').vb_menu_deacitve();
 		$('.vb_preview').contents().find('.vb-side .vb-side-close').vb_side_close();
 		$('.vb_preview').contents().find('.vb-lightbox').vb_lightbox_close();
		$('.vb_preview').contents().find('body').vb_search_all_close();

 		 
 	}; 
 
})(jQuery);