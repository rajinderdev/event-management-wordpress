(function($, undefined) {
 'use strict';
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				 Isset
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function isset(variable) {
		if (variable === "undefined") {
			return '';
		} else if (variable === undefined) {
	
			return '';
		} else if (variable === null) {
			return '';
		} else if (variable === 0) {
			return 0;
		} else if (variable === '0') {
			return '0';
		} else {
			return variable;
		}
	
	};
	
 				 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				Frontend
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_frontend = function() {
 		return $('.vb_preview').contents().find('#vb-wrapper-'+vb.post_id+'.vb_wrapper_preview');
 	};
	$.fn.vb_preview = function() {
 		return $('.vb_preview').contents();
 	};
			
  	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				Resizable Tablet
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_resizable_tablet = function() {
		
		if(isset($().vb_getCookie( 'vb_preview_tablet'))){
			$('.vb_responsive_tablet').css('--vb-preview-tablet', $().vb_getCookie( 'vb_preview_tablet') + 'px');
		}
				
		$( ".vb_preview_resizable" ).resizable({
			handles: "e,w",
			minWidth: 767,
			maxWidth: 1024,
			start: function() {
				$('body').addClass('vb_has_resizable_repsonsive');
				
			},
			stop: function() {
				$('body').removeClass('vb_has_resizable_repsonsive');
				
			},
 			 resize: function(event, ui) {
				$().vb_setCookie('vb_preview_tablet',isset(ui.size.width),30);
				$('.vb_responsive_tablet').css('--vb-preview-tablet', isset(ui.size.width) + 'px');
				
			}
 
 		});
		
 	};
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				Resizable Mobile
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
    $.fn.vb_resizable_mobile = function() {
	
		if(isset($().vb_getCookie( 'vb_preview_mobile'))){
			$('.vb_responsive_mobile').css('--vb-preview-mobile', $().vb_getCookie( 'vb_preview_mobile') + 'px');
		}
				
		$( ".vb_preview_resizable" ).resizable({
			handles: "e,w",
			minWidth: 300,
			maxWidth: 767,
			start: function() {
				$('body').addClass('vb_has_resizable_repsonsive');
				
				
			},
			stop: function() {
				   $('body').removeClass('vb_has_resizable_repsonsive');
			},
		 	 
			 resize: function(event, ui) {
				$().vb_setCookie('vb_preview_mobile',isset(ui.size.width),30);
				$('.vb_responsive_mobile').css('--vb-preview-mobile', isset(ui.size.width) + 'px');
				
			}
			
		});
		  
	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				Resizable Tablet Mobile
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	
 $.fn.vb_resizable_tablet_mobile = function() {
		
		if(isset($().vb_getCookie( 'vb_preview_tablet_mobile'))){
			$('.vb_responsive_mobile').css('--vb-preview-mobile', $().vb_getCookie( 'vb_preview_tablet_mobile') + 'px');
		}
				
		$( ".vb_preview_resizable" ).resizable({
			handles: "e,w",
			minWidth: 300,
			maxWidth: 1024,
			start: function() {
				$('body').addClass('vb_has_resizable_repsonsive');
				
			},
			stop: function() {
				   $('body').removeClass('vb_has_resizable_repsonsive');
			},
		 	 
			 resize: function(event, ui) {
				$().vb_setCookie('vb_preview_tablet_mobile',isset(ui.size.width),30);
				$('.vb_responsive_mobile').css('--vb-preview-mobile', isset(ui.size.width) + 'px');
				
			}
			
		});
		
 	}; 
  	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Frontend Disable
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/ 
	$.fn.vb_frontend_disable_alllink = function() { 	
  		$().vb_preview().on('click', 'a',function(e){
      		e.preventDefault(); 
    	});
		$().vb_preview_active();
 
  
	};
 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         														Ajax Save
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	$(document).on('click', ".vb_frontend .vb_save ", function(event) {
		event.preventDefault();
		$('body').vb_body_mouse_wait_start();
		console.log($('.vb_builder_content .vb_content,.vb_builder_heading .vb_element:not([data-type="settings"])').vb_output());
		$.ajax({
			url: vb.ajaxurl,
			type: 'POST',
			data: {
				action: 'vb_frontend_save_ajax',
				post_id:vb.post_id,
				_wpnonce: vb.nonce,
 				element:$('.vb_builder_content .vb_content,.vb_builder_heading .vb_element:not([data-type="settings"])').vb_output(),
            },
            success: function(data) {
 						
 				$('body').vb_mouse_wait_end();
				$().vb_message(vb_text.savedsuccessfully,'vb_message_successfully');
                     
            },
				timeout: 40000,
 				error: function(requestObject, error, errorThrown) {
					$().vb_error(error);
				}	
         });
	});
  	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Element Settings Save
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/ 
	$(document).on('click', ".vb_options_element_settings  .vb_options_save ", function(event) {
		event.preventDefault();
  		var $options = $(this).parents('.vb_options').serializeJSON();
		 
  		var data =  $().vb_encode($options,'dt');
		var id =$(this).parents('.vb_options').attr('data-id');
		var element=$('.vb_builder_content .vb_content,.vb_builder_heading .vb_element:not([data-type="settings"])').vb_output();
 		$('body').vb_body_mouse_wait_start();
			
		$.ajax({
			url: vb.ajaxurl,
			type: 'POST',
			data: {
				action: 'vb_element_save',
				post_id:vb.post_id,
				data:data,
			 	id:id,
				_wpnonce: vb.nonce,
				element:element ,
				
            },
            success: function(data) {
 				if(vb.developer){
					$('body').vb_mouse_wait_end();
				}
 				$().vb_message(vb_text.savedsuccessfully,'vb_message_successfully');
				$().vb_element_close();
 				$('.vb_frontend_full_load').addClass('vb_frontend_active ').removeClass('vb_frontend_full_load');
 				$().vb_frontend_length();
                      
            },
			timeout: 40000,
			error: function(requestObject, error, errorThrown) {
				$().vb_error(error);
			}
		});
	});

})(jQuery);