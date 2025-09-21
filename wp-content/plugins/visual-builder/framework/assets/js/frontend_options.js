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
   $.fn.vb_frontend_dock = function() {
 				
		if(isset($().vb_getCookie('vb_frontend_dock')) ){
			
			return $().vb_getCookie('vb_frontend_dock');
		}else{
			return 'side';
		}
	}	
    
    /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				 Frontend Side Active
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
    $.fn.vb_frontend_options_active = function() { 	
 		if(!$('.vb_frontend').hasClass('vb_frontend_'+$().vb_frontend_dock()+'_active') ){
 		setTimeout(function() {
            $('.vb_frontend').addClass('vb_frontend_'+$().vb_frontend_dock());
			setTimeout(function() {
				$('.vb_frontend').addClass('vb_frontend_'+$().vb_frontend_dock()+'_active')
			}, 10);
 		}, 10);
		}
 	}; 
	
    /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				 Frontend Side DeActive
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_frontend_options_deactive = function() { 	
  
		$('.vb_frontend').removeClass('vb_frontend_'+$().vb_frontend_dock()+'_active');
 		setTimeout(function() {
			$('.vb_frontend').removeClass('vb_frontend_'+$().vb_frontend_dock());
 		}, 310);
		
	}; 
    /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				 Frontend Side DeActive
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_frontend_options_hide = function() { 	

		$(document).on('click', '.vb_frontend_side_active .vb_frontend_options_hide,.vb_frontend_below_active .vb_frontend_options_hide', function (event) {
			 event.preventDefault();
 			$('.vb_frontend').addClass('vb_frontend_'+$().vb_frontend_dock()+'_hide_active').removeClass('vb_frontend_'+$().vb_frontend_dock()+'_active');
 			setTimeout(function() {
                $('.vb_frontend').removeClass('vb_frontend_'+$().vb_frontend_dock());
			}, 310);
			$().vb_frontend().find('.vb_element_cover').addClass('vb_element_cover_hide');
 		});
		 
		 $(document).on('click', '.vb_frontend:not(.vb_frontend_side_active,.vb_frontend_below_active) .vb_frontend_options_hide', function (event) {
			event.preventDefault();
			$('.vb_frontend').removeClass('vb_frontend_'+$().vb_frontend_dock()+'_hide_active');

			setTimeout(function() {
				$('.vb_frontend').addClass('vb_frontend_'+$().vb_frontend_dock());
				setTimeout(function() {
						$('.vb_frontend').addClass('vb_frontend_'+$().vb_frontend_dock()+'_active');
				}, 10);
			}, 10);
			$().vb_frontend().find('.vb_element_cover').removeClass('vb_element_cover_hide');

  		});
	
	}
 
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Frontend Size Resizble
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
    $.fn.vb_frontend_size_resizable   = function() {
		$( ".vb_frontend .vb_options_side" ).resizable({
			handles: "e",
 			minWidth: 300,
			maxWidth: 1000,
			
			start: function(event, ui) {
			  $('body').addClass('vb_has_resizable');
 				$('.vb_panel').css('--vb-options-start-width', ui.size.width + 'px');

			},
			stop: function(event, ui) {
			   $('body').removeClass('vb_has_resizable');
				$('.vb_panel').css('--vb-options-start-width','');
			},
			resize: function(event, ui) {
  				$().vb_setCookie('vb_options_side',ui.size.width,30);
  			   $('.vb_panel').css('--vb-options-width', ui.size.width + 'px');
			   
			   
			}
   	   }); 
	   
		$( ".vb_frontend .vb_options_below" ).resizable({
			handles: "n",
 			minHeight: 200,
			maxHeight: 600,
			
			start: function(event, ui) {
			  $('body').addClass('vb_has_resizable');
 				$('.vb_panel').css('--vb-options-start-height', ui.size.height + 'px');
			},
			stop: function(event, ui) {
			   $('body').removeClass('vb_has_resizable');
 				$('.vb_panel').css('--vb-options-start-height','');
			},
			resize: function(event, ui) {
   				$().vb_setCookie('vb_options_below',ui.size.height,30);
  			   $('.vb_panel').css({'--vb-options-height': ui.size.height + 'px'});
			   
			   
			   
			}
   	   }); 	    
	   
	};	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Frontend Side Sziw
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
    $.fn.vb_frontend_options_size  = function() {
		 if(isset( $().vb_getCookie( 'vb_options_side'))){
			$('.vb_frontend.vb_panel').css('--vb-options-width', $().vb_getCookie( 'vb_options_side') + 'px');
		}
		if(isset( $().vb_getCookie( 'vb_options_below'))){
			$('.vb_frontend.vb_panel').css('--vb-options-height', $().vb_getCookie( 'vb_options_below') + 'px');
		}		
		
 	};		
		 

})(jQuery);