(function($, undefined) {
 'use strict'; 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		 Page Builder Load
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	function vb_page_builder_load(callback) {
		var checkExist = setInterval(function() {
			var $headerPanel = $('.vb_page_builder.vb_header_builder.vb_panel:not(.vb_frontend)');
			var $defaultPanel = $('.vb_page_builder.vb_panel:not(.vb_frontend)');

			if ($headerPanel.length || $defaultPanel.length) {
				clearInterval(checkExist);
				callback($headerPanel.length ? $headerPanel : $defaultPanel);
			}
		}, 500);
	}
 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Ready Page Builder Load
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	jQuery(document).ready(function($) {
		
		vb_page_builder_load(function($panel) {	
			 
  			if(vb.post_type==='vb_header'){
				var $vb_header_builder=$().vb_header_builder(vb_empty(vb_builder,'elements'));
				$('.vb_page_builder.vb_header_builder.vb_panel:not(.vb_frontend)').html('').append($vb_header_builder);
			}else{
				var $vb_builder=$().vb_builder(vb_empty(vb_builder,'elements'));
				$('.vb_page_builder.vb_panel:not(.vb_frontend)').html('').append($vb_builder);
			}
			
			$().vb_element_sortable();
			$().vb_output_online();
			$().vb_element_preview();
		});
	});
 	 
})(jQuery);