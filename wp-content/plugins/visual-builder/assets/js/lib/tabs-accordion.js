 jQuery(function($) {
 

	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																				Accordion
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/   				 
 
 	$.fn.vb_accordion = function() {
 		var $this = $(this);
		if($(this).parent().hasClass('vb-accordion-active')){
			$this.parent().removeClass('vb-accordion-active');
 		}else{
			$this.parents('.vb-accordion').find('> .vb-accordion-item.vb-accordion-active').each(function() {
				var $this_active = $(this);
				$this_active.removeClass('vb-accordion-active');
 
 			});
 			$this.parent().addClass('vb-accordion-active');
		}
 
 	};
 
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																				Tabs
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/  
 		
 	$.fn.vb_tabs = function() {
		var key = $(this).attr('data-key');
		$(this).parents('.vb-tabs-wrap').find('.vb-tab-active').each(function(index, block) {
			$(this).removeClass('vb-tab-active');
		});
		$(this).parents('.vb-tabs-wrap').find('.vb-tab-content-active').each(function(index, block) {
			$(this).removeClass('vb-tab-content-active');
		});	
		$(this).parents('.vb-tabs-wrap').find('[data-key="'+key+'"]').addClass('vb-tab-content-active');
		$(this).addClass('vb-tab-active');
	};
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																				Tabs According
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/  
	$.fn.vb_tabs_accordion = function() {
		if(vb_js.vb_preview!=='true'){
			$(document).on('click', '.vb-tl-accordion', function(event) {
				event.preventDefault(); 
 				$(this).vb_accordion();
				event.stopPropagation();		 
				
			});
			
			$(document).on('click', '.vb-tl-tab-title', function(event) {
 				event.preventDefault(); 
 				$(this).vb_tabs();
				event.stopPropagation();		 				
			});		
		}
	 };
 
});
 