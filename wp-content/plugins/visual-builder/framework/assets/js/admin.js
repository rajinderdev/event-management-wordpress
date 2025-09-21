(function($, undefined) {
	"use strict";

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
															Options Reload
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_options_reload = function() {
	 
	setTimeout(function() {
		$('.vb_options').each(function() {
			var data = $('.vb_options').vb_serializeFormToObject();
 			$(this).find('.vb_options_middle .vb_control').vb_all_fold(data);

			$(this).not('.vb_options_static').vb_image_set();
			$(this).not('.vb_options_static').vb_gallery_set();
			
			$(this).vb_editor();
			$(this).vb_list_title_live();
			$(this).vb_code_textarea();
 			$(this).vb_number_placeholder(); 
			
			$(this).vb_editor();
			if($().vb_frontend_size_resizable){
				$().vb_frontend_size_resizable();
				$().vb_frontend_side_hide();
			}
			$(this).not('.vb_options_static').vb_image_set();
			$(this).not('.vb_options_static').vb_gallery_set();
 			 
			$(this).vb_control_sortable();
			$(this).vb_coloris();
			$(this).vb_icon_fonts();
 			$(this).vb_fontfamily(); 
 			/*
 				$(this).vb_list_title_live();
				$(this).vb_control_sortable();
				$(this).vb_code_textarea();
				$(this).vb_coloris(); 
				$(this).vb_fontfamily(); 
				$(this).vb_icon_fonts(); 
			$(this).vb_all_fold();*/
		});
	},10);  
	} ;
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
															Options Fll Width Reload
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_option_full_width_reload = function(data='') {
 		var $this=$(this);
		var admin_id = $('.vb_admin').attr('admin-id');
		var options_id = $('.vb_admin').attr('options-id');
		
		if($('.vb_admin').hasClass('vb_admin_js')){
  			$().vb_admin_builder_options_js(data);
		}else{
 			$('body').vb_body_mouse_wait_start();
			$.ajax({
				url: vb.ajaxurl,
				type: 'POST',
				data: {
					action: 'vb_admin_builder_options',
					admin_id: admin_id,
					options_id: options_id,
					data: data,
					_wpnonce: vb.nonce,
					post_status: status,
				},
				success: function(data) {
					$('body').vb_mouse_wait_end();
					$('.vb_options_full_width').remove();
					$('.vb_builder').append(data);
					$().vb_options_reload();
				},
				timeout: 40000,
				error: function(requestObject, error, errorThrown) {
					$().vb_error(error);
				}	
			});
		}
		
	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
															Options Fll Width Reload
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				Element Options Tabs
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 
	$.fn.vb_admin_builder_tabs = function(element_options) {
 		var html = '';
		var array_tab = $().vb_has_tabs(element_options);
		var count_tab = 0;
		
		var option_id= 'hexwp_theme_options';
		var tab_cookie='';
		if(isset(option_id)){	
		tab_cookie= $().vb_getCookie('vb_tab_'+option_id);
		}		
		html = '<div class="vb_title_tabs">';
			
			$.each(array_tab, function(key, tabs) {
				count_tab++;
				  
				var tab_active = count_tab === 1 ? 'vb_layout_active' : '';
				if(key ===tab_cookie){
				  tab_active = 'vb_layout_active' ;
				}
				var tab_group = isset(element_options.tab_group);
 				html += '<a class="vb_tab_' + key + ' ' + tab_active + '" data-id="' + key + '">';
				 html += tabs;

				 html += $().vb_control_fold(tab_group[tabs],'or_fold');
				 html += $().vb_control_fold(tab_group[tabs],'and_fold');
				 html += $().vb_control_fold(tab_group[tabs],'or_unfold');
				 html += $().vb_control_fold(tab_group[tabs],'and_unfold');
				 html += '</a>';
				 
 			});
		html += '</div>';
		return html;
	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Element Options Content
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$.fn.vb_admin_builder_content = function(data,element_options) {
  			
	 
 		var html = '';

		var array_tab = $().vb_has_tabs(element_options);
		var count_container = 0;
	 
 		$.each(array_tab, function(key, tabs) {

			count_container++;
			 
				var group_active =count_container === 1 ? 'vb_layout_group_active' : '';	
				 
                html += '<header class="vb_options_wrap ' + group_active + '" data-tab="' + key + '">';
					
                $.each(element_options, function(id, option) {
					let optionss= option;
 					var general = isset(optionss.group) ? encodeURI(optionss.group.toLowerCase()) : 'general';
                    if (key ===  general && id && optionss.type) {
						var data_id = isset(data[id]);
                        html += $('body').vb_control(data_id,id,optionss);
                    }
                });

                html += '</header>';

            }); 
			
			return html;

	};
	
	
	
	$.fn.vb_admin_builder_options_js = function(data='') {
		var $admin_id = $('.vb_admin.vb_admin_js').attr('admin-id');
 		var $settings = {};
		if (typeof vb_admin_options !== 'undefined' && typeof vb_admin_options.options !== 'undefined') {
 		  $settings = $().vb_total_control($().vb_total_control(vb_admin_options.options));
		}
		var $data='';
		if(data==='reset'){
			 if (typeof vb_admin_default !== 'undefined') {
				$data=vb_admin_default;
 			 }
			
		}else{
 		 $data =   $().vb_decode(data,'dt');
		}
  
  		var $html ='';
		$html += '<form id="vb_options_' + $admin_id + '" class="vb_options vb_options_full_width vb_options_static">';
		$html += '<div class="vb_options_middle">';
		
		$html += '<div class="vb_options_title">';
		$html += $().vb_admin_builder_tabs($settings);
		$html += '</div>';
		
		$html += '<ul class="vb_options_scroll">';
		$html += '<div class="vb_options_content">';
		  $html += $().vb_admin_builder_content($data,$settings);
		 $html += '</div>';
		 $html += '</ul>';
		
		 $html += '</div>';
		 $html += '</form>';
		 $html = $($html);
		$html.vb_options_get_local();
		$('.vb_admin_js  .vb_builder_wrap').html('').append($html);
			 
		$().vb_options_reload(); 
		
	};
	
	jQuery(document).ready(function($) {
 		
		var $data ='';
		if (typeof vb_admin_data !== 'undefined') {
			 $data =  vb_empty(vb_admin_data,'data');
		}
		if($('.vb_admin').hasClass('vb_admin_js')){
   			$().vb_admin_builder_options_js($data);
		}else{
			$().vb_options_reload(); 
		}
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
														Admin Save
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on('click', ".vb_admin .vb_save ", function() {
  	 
		$('body').vb_body_mouse_wait_start();
		var data = $().vb_encode($('.vb_options').vb_serializeFormToObject(),'dt');
		
		var admin_id =$('.vb_admin ').attr('admin-id');
 		$.ajax({
			url: vb.ajaxurl,
			type: 'POST',
			data: {
				action: 'vb_admin_save_ajax',
				data: data,
				admin_id: admin_id,
				_wpnonce: vb.nonce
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
														Reset
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on('click', ".vb_reset", function(event) {
		event.preventDefault();
		
	 	 $('body').vb_confirm({
			classes: 'vb_import_template',
			message: vb_text.optionsreset,
 
  			yes:  function() {
  				$().vb_option_full_width_reload('reset');
			} 
		 });
		 	
 		 	 
		event.stopPropagation();
 	}); 
 			
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																library Tabs
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/		
	var library_tabs = function(classes, settings) {
		var vb_options_header = settings.option;
		var html = '';
		var array_tab = vb_options_header;
		var count_tab = 0;
			
		html = '<div class="vb_title_tabs">';
	
		$.each(array_tab, function(key, tabs) {
			count_tab++;
			var tab_active = count_tab === 1 ? 'vb_layout_active' : '';
			html += '<a class="vb_tab_' + key + ' ' + tab_active + '" data-id="' + key + '">' + tabs + '</a>';
		});
		html += '</div>';
	
		return html;
	};
		 
  
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																					 library Content
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	var library_content = function(classes='', settings='') {
		var count_container = 0;
		var html = '';
 
		$.each(settings.option, function(key, tabs) {
			count_container++;
			var group_active = count_container === 1 ? 'vb_layout_group_active' : '';
			html += '<header class="vb_options_wrap ' + group_active + '" data-tab="' + key + '">';
 			html+='</header>';
		});
 		return html;
	};		
 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Call Back	library
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/		
 		 
 	var library = function(classes, settings) {
   		mylibrary(settings.id,'visualbuilder'); 
	 	if(isset(settings.elementor)==='true'){
 		mylibrary(settings.id,'elementor'); 
	 	}
 	};
	var mylibrary = function(template_id,template_builder) {
		$('.vb_options_wrap[data-tab="'+template_builder+'"]').addClass('vb_options_loading');
 		$.ajax({
			url: vb.ajaxurl,
			type: 'POST',
 			data: {
				action: 'vb_library_'+template_builder,
				template_id : template_id,
				_wpnonce: vb.nonce,
			
  			},
			success: function(data) {
 				 $('.vb_options_wrap[data-tab="'+template_builder+'"]').removeClass('vb_options_loading').append(data);
  				 
			},
				timeout: 40000,
 				error: function(requestObject, error, errorThrown) {
					$().vb_error(error);
				}				
		});
	};				
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		 Builder Add
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 
	 					
 	$(document).on('click', '.vb_control_builder_add ', function() {
		var id =$(this).attr('data-id');
		var template_name= $(this).parents('.vb_control').first().find('.vb_control_name label').text();
		var tabs ={};
		var type=''; 
 		var elementor =$(this).attr('elementor');
		var post_type=$(this).attr('post-type');
		var $class="";
 		var tabs ={};
		tabs.visualbuilder=vb_text.visualbuilder;
		if(elementor==='true'){
			tabs.elementor=vb_text.elementor;
		}
		$('.vb_builder_wrap').vb_options({
			name: template_name+' '+vb_text.templates, 
			id: id,
			option: tabs,
 			close: true,
			tabs: library_tabs,
 			class: 'vb_options_template vb_admin_builder_create',
			content: library_content,
			elementor: elementor,
 			 callback: library,
			_wpnonce: vb.nonce,
			 
 		});
	});
	  
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		 Builder Add
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/					
 	$(document).on('click', '.vb_admin_builder_create  .vb_library_item ', function() {
 		var post_type = $(this).parents('.vb_options_template').attr('data-id');
 		var id =$(this).attr('data-id');
 		var builder_type=$(this).attr('builder-type');
		var title=$(this).find('span').text();
			$('.vb_options_template .vb_options_scroll').vb_mouse_wait_start();

		$.ajax({
			url: vb.ajaxurl,
			type: 'POST',
			data: {
				action: 'vb_control_builder_create',
 				id: id,
				post_type: post_type,
 				builder_type: builder_type,
				title: title,
				_wpnonce: vb.nonce,
			
			},
			success: function(response) {
				$('body').vb_mouse_wait_end();
				if (response.success && response.data) {
					window.location.href = response.data;
				}
 			},
			timeout: 30000,
  			error: function(requestObject, error, errorThrown) {
					$().vb_error(error);
			}	
			});
	}); 
   
  
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		 Builder Load
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
		$.fn.vb_control_builder = function(status='any') {
 			var $this=$(this);
 			var post_type =$this.attr('post-type');
 			
			$this.vb_mouse_wait_start();
			$.ajax({
				url: vb.ajaxurl,
				type: 'POST',
				data: {
					action: 'vb_control_builder_content',
					post_type: post_type,
					post_status: status,
					_wpnonce: vb.nonce,
				},
				success: function(data) {
 					$this.vb_mouse_wait_end();
				 	$this.html('').append(data);//
    					 
 				},
				timeout: 30000,
  				error: function(requestObject, error, errorThrown) {
					$().vb_error(error);
				}	
 			}); 
		
		};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		 Filter
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
		$(document).on('click', '.vb_control_builder_filter:not(.vb_control_builder_filter_active) ', function() {
			var builder = $(this).parents('.vb_control_builder');
  			var status = $(this).attr('data-filter');
 			
			builder.vb_control_builder(status);
			
 		});
		
		
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		 Copty
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
		
	
		$(document).on('click', '.vb_control[control-type="builder"]   .vb_item_duplicate ', function() {
			var $this= $(this).parents('.vb_control_builder_item');
			var post_id= $this.attr('post-id');
  			var post_type =$this.attr('post-type');
			var builder_type=$this.attr('builder-type');
			var builder= $(this).parents('.vb_control_builder');

			$('body').vb_confirm({
				classes: 'vb_import_template',
                message: vb_text.duplicate_template,
                text_yes: vb_text.duplicate,
                text_no: vb_text.cancel,
				
                yes:  function() {
					$('body').vb_body_mouse_wait_start();
					$.ajax({
						url: vb.ajaxurl,
						type: 'POST',
						data: {
							action: 'vb_control_builder_duplicate',
							post_id: post_id,
							_wpnonce: vb.nonce,
				
 						},
						success: function(data) {
							
						$('body').vb_body_mouse_wait_end();
   						$().vb_message(data,'vb_message_successfully');
 						builder.vb_control_builder(status);
					 
 		
				},
				timeout: 40000,
 				error: function(requestObject, error, errorThrown) {
					$().vb_error(error);
				}	
					});
				 
 				}
			});
		
		}); 
 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		 Filter
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
		
 	$(document).on('click', '.vb_control[control-type="builder"]   .vb_item_trash ', function() {
		var post_id= $(this).parents('.vb_control_builder_item').attr('post-id');
		var $this= $(this).parents('.vb_control_builder_item');
		var builder= $(this).parents('.vb_control_builder');

		$('body').vb_confirm({
			classes: 'vb_delete_template',
            message: vb_text.delete_template,
			text_yes: vb_text.vb_delete,
			text_no: vb_text.cancel,
				
             yes:  function() {
				$('body').vb_body_mouse_wait_start();
				$.ajax({
					url: vb.ajaxurl,
					type: 'POST',
					data: {
						action: 'vb_control_builder_delete',
						post_id: post_id,
					_wpnonce: vb.nonce,
					
						 
					},
					success: function(data) {
						$('body').vb_body_mouse_wait_end();
   						$().vb_message(data,'vb_message_successfully');
 						builder.vb_control_builder(status);

					},
				timeout: 40000,
 				error: function(requestObject, error, errorThrown) {
					$().vb_error(error);
				}	
				});
  				}
			});
		
		});  

    });
})(jQuery);