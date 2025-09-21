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
	
	}  
	 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				 Mouse Wite Start
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_mouse_wait_start = function(height='',size='') {
		
		var style='style="';
		if(isset(height)){
			style+=' height:'+height+'px;position: relative;';
		}
		if(isset(size)){
			style+=' background-size:'+size+'px;';
		}
		style+='"';
		$(this).append('<div class="vb_mouse_wait" '+style+'></div>');
		setTimeout(function() {
			$('.vb_mouse_wait').addClass('vb_active_wait');
		}, 1);
			
	};	
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				 Mouse Wite Start
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$.fn.vb_body_mouse_wait_start = function() {
 		$(this).append('<div class="vb_body_mouse_wait  vb_mouse_wait"  ></div>');
            setTimeout(function() {
			$('.vb_mouse_wait').addClass('vb_active_wait');
		}, 1);
			
	};	
	    
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																			Mouse Wite End
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$.fn.vb_mouse_wait_end = function() {
		
		$('.vb_mouse_wait').removeClass('vb_active_wait');
		setTimeout(function() {
			$('.vb_mouse_wait').remove();
		}, 300);
	};
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																			Mouse Wite End
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$.fn.vb_body_mouse_wait_end  = function() {
		
		$('.vb_body_mouse_wait').removeClass('vb_active_wait');
		setTimeout(function() {
			$('.vb_body_mouse_wait').remove();
		}, 300);
	};	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																		Coocke
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/

     $.fn.vb_setCookie = function(cname, cvalue, exdays) { 	
 		var d = new Date();
		d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
		var expires = "expires=" + d.toUTCString();
		document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
	};
	$.fn.vb_getCookie = function(cname) { 	
 		var name = cname + "=";
		var decodedCookie = decodeURIComponent(document.cookie);
		var ca = decodedCookie.split(';');
		for (var i = 0; i < ca.length; i++) {
			var c = ca[i];
			while (c.charAt(0) == ' ') {
				c = c.substring(1);
			}
			if (c.indexOf(name) == 0) {
				return c.substring(name.length, c.length);
			}
		}
    	return "";
	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Confirm End
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_confirm_end= function() {
			$('.vb_confirmbox').removeClass('vb_confirmbox_active');
				setTimeout(function() {
					$('.vb_confirmbox').remove();
				}, 300);

	};
	$.fn.vb_error= function(error='') {
	   
	   		if($().vb_frontend){
			$().vb_frontend().find('.vb_loading').remove();
			}
			$('body').vb_mouse_wait_end();
			 if (error === 'timeout') {
                $().vb_message(vb_text.connectionstimeout, 'vb_message_errored'); 
            } else {
          	 $().vb_message(vb_text.theoperationfailed,'vb_message_errored');
			}
		   
      };
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Confirm 
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	var defaults = {};
	
	$.fn.vb_confirm = function(options) {
		
		var settings = $.extend(true, {}, defaults, options);
 		var yes =vb_text.yes;
		var no =vb_text.no;
	
		if(isset(settings.text_yes)){
			yes = settings.text_yes;
		} 
		if(isset(settings.text_no)){
			no = settings.text_no;
		} 
			
  		var html='<div class="vb_confirmbox '+settings.classes+'">';
			
			html+='<div class="vb_confirmbox_middle">';
				html+='<span>' + settings.message + '</span>';
				html+='<div class="vb_close"></div>';
				html+='<a class="vb_yes vb_btn">' + yes + '</a>';
				html+='<a class="vb_no vb_btn">' + no + '</a>';
				html+='</div>';
			html+='</div>';

		$('body').append(html);

		setTimeout(function() {
			$('.vb_confirmbox').addClass('vb_confirmbox_active');
		}, 1);
 			
 		$(this).one('click', '.vb_yes ', function(event) {
			if (settings.yes) {
				settings.yes.call(this, settings);
			}
		});
		
		$(this).one('click', '.vb_no ', function(event) {
			if (settings.no) {
				settings.no.call(this, settings);
			}
		 });
			
		$(this).one('click', '.vb_close,.vb_confirmbox a', function(event) {
			$('body').vb_confirm_end();
		});	
				 
	 };
 
 	$(document).on("click", '.vb_confirmbox',function(e){
		if($(e.target).hasClass("vb_confirmbox")){
			 $('body').vb_confirm_end();
		}
	});  
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Massage 
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_message= function(message,classes) {
		var output = '';
		output = '<div class="vb_message '+classes+'">';
		output += message;
		output += '</div>';
		$('body').append(output);
		setTimeout(function() {
			$('.vb_message').addClass('vb_message_wait');
		}, 50);
		setTimeout(function() {
 			$('.vb_message_wait').removeClass('vb_message_wait');
		}, 1700);
		setTimeout(function() {
 			$('.vb_message').remove();
		}, 2000);
	};

       
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         															Switch Backend
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/			
	$(document).on('click', '.vb_switch_mode_backend', function(event) {
		event.preventDefault();
		$(this).parent().find('input').val(1);
		$(this).parent().addClass('vb_switch_active');
		$('body').addClass('visualbuilder_active');
		if($().vb_frontend_element_cover_position){
			$().vb_frontend_element_cover_position();
		}
	});
		 
	/********************************************************** Swith Mode Defatul ***************************************************************/
	$(document).on('click', '.vb_switch_mode_default', function(event) {
		event.preventDefault();
		$(this).parent().find('input').val('');
		$(this).parent().removeClass('vb_switch_active');
		$('body').removeClass('visualbuilder_active');
		if($().vb_frontend_element_cover_position){
			$().vb_frontend_element_cover_position();
		}
		$('.vb_switch_mode_block_editor').remove();
	}); 
		 
	 /********************************************************** Backend  ***************************************************************/
	$(document).on('click', '.vb_backend', function(event) {
		event.preventDefault();
		if($(this).parents('.vb_frontend').hasClass('vb_backend_active')){
			$(this).parents('.vb_frontend').removeClass('vb_backend_active');
		}else{
			$(this).parents('.vb_frontend').addClass('vb_backend_active');
		}

 		if($().vb_frontend_draggable_enable){
			$().vb_frontend_draggable_to_builder();
 			$().vb_frontend_draggable_enable();	
		}
	}); 
 
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         														Responsive Select
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	/********************************************************** Desktop  ***************************************************************/
	$(document).on('click', ".vb_desktop", function(event) {
		event.preventDefault();
		$(this).parents('.vb_builder').removeClass('vb_responsive_mobile').removeClass('vb_responsive_tablet');
	});
	/********************************************************** Tablet  ***************************************************************/
	$(document).on('click', ".vb_tablet", function(event) {
		event.preventDefault();
		$(this).parents('.vb_builder').removeClass('vb_responsive_mobile');
		$(this).parents('.vb_builder').addClass('vb_responsive_tablet');
 		if( jQuery().vb_resizable_tablet){
			$(this).vb_resizable_tablet();
		}
			 
	});
 	/********************************************************** Mobile  ***************************************************************/
	$(document).on('click', ".vb_mobile", function(event) {
		event.preventDefault();
		$(this).parents('.vb_builder').removeClass('vb_responsive_tablet');
		$(this).parents('.vb_builder').addClass('vb_responsive_mobile');
		if(vb.post_type==='vb_header'){
 			if( jQuery().vb_resizable_tablet_mobile){
				$(this).vb_resizable_tablet_mobile();
			}
		}else{
		if( jQuery().vb_resizable_mobile){
			$(this).vb_resizable_mobile();
		}
		}
	});
  
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         															Gutenbeg load
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	jQuery(document).ready(function($) {
		var  switch_mode_html = '<div class="vb_switch_mode">';
		
				  switch_mode_html += '<a class="vb_switch_mode_default">Back to Default Editor</a>';

 		if(vb.post_new){
             switch_mode_html += '<a class="vb_switch_mode_frontend vb_frontend_post_new" >'+vb_text.editvisualbuilder+'</a>';
		}else{
            switch_mode_html += '<a class="vb_switch_mode_frontend" href="'+vb.frontend_url+'">'+vb_text.editvisualbuilder+'</a>';
		}
		
		
		switch_mode_html += '</div>';

		function vb_switch_mode() {
			var editorHeaderToolbar = $('.edit-post-header-toolbar');
			if (editorHeaderToolbar.length && !editorHeaderToolbar.find('.vb_switch_mode').length) {
				editorHeaderToolbar.append(switch_mode_html);
				clearInterval(switch_mode_interval);
			}
		}

		var switch_mode_interval =setInterval(vb_switch_mode, 1000);
 		
		
		var editor_switch_mode_html = '<div class="vb_switch_mode_block_editor"><div class="vb_switch_mode">';
 		if(vb.post_new){
             editor_switch_mode_html += '<a class="vb_switch_mode_frontend vb_frontend_post_new" >'+vb_text.editvisualbuilder+'</a>';
		}else{
            editor_switch_mode_html += '<a class="vb_switch_mode_frontend" href="'+vb.frontend_url+'">'+vb_text.editvisualbuilder+'</a>';
		}
		editor_switch_mode_html += '</div></div>';

		function vb_editor_switch_mode() {
			var editorHeaderToolbar = $('.editor-styles-wrapper');
			if (editorHeaderToolbar.length && !editorHeaderToolbar.find('.vb_switch_mode_block_editor').length) {
				editorHeaderToolbar.append(editor_switch_mode_html);
				clearInterval(vb_editor_switch_mode_interval);
			}
		}

		var vb_editor_switch_mode_interval	=setInterval(vb_editor_switch_mode, 1000);
 	});
  	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         															Create Post
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
 
 	 
		 $(document).on('click', '.vb_frontend_post_new', function(event) {
			 if(vb.post_new || $(document).find('.post-new-php').length > 0){

			event.preventDefault();
			var post_title='';
			if($('.wp-block-post-title').length > 0){
				 post_title = $('.wp-block-post-title').html();
			}else{
 		 	 post_title = $('[name="post_title"]').val();
			}
   			$('input,select,textarea,button').each(function(index, element) {
                $(this).val('');
            });
			$('body').vb_body_mouse_wait_start();
 			var element = $('.vb_element,.vb_content').vb_output();
				$.ajax({
					url: vb.ajaxurl,
					type: 'POST',
					data: {
						action: 'vb_frontend_post_new_ajax',
 						post_title:isset(post_title),
						post_id: vb.post_id,
						post_type: vb.post_type,
						post_type_name: vb.post_type_name,
						element: element,
						_wpnonce: vb.nonce,

   					},
					success: function(response) {
 						$('body').vb_mouse_wait_end();
 						if (response.success && response.data) {
							window.location.href = response.data;
						}
 					},
					 timeout: 40000,
 				error: function(requestObject, error, errorThrown) {
	 
  					  $().vb_error(error);
				}	
				});
			event.stopPropagation();
			 }
 		}); 
  

})(jQuery);