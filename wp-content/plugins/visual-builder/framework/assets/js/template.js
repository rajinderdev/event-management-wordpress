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
																					 template Tabs
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	var template_tabs = function(classes, settings) {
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
																					 template Content
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	var template_content = function(classes='', settings='') {
		var count_container = 0;
		var html = '';
 
		$.each(settings.option, function(key, tabs) {
			count_container++;
			var group_active = count_container === 1 ? 'vb_layout_group_active' : '';
			html += '<header class="vb_options_wrap ' + group_active + '" data-tab="' + key + '">';
				
			if(key==='visualbuilder'){
			if(isset(vb_module_template[settings.id])){
   				html+='<ul class="vb_library_wrap"  >';

  				$.each(vb_module_template[settings.id], function(id, value) {
 						
 					html+='<li class="vb_library_item   vb_template_import_data" data-id="'+id+'"  builder-type="visualbuilder"  >';
					if(isset(value.img)){ 
						html+='<img src="'+value.img+'" />';
					}
					if(isset(value.name)){ 
						html+= '<span>'+value.name+'</span>';
					}
					if(isset(value.element)){ 
						html+= '<vb_data>'+value.element+'</vb_data>';
							}
						html+='</li>';
					});
					html+='</ul>';
 				}
			}
 			html+='</header>';
		});
 		return html;
	};
			 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																					 Mytemplate Content
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/		
	var mylibrary = function(template_id='') {
		if(!isset(vb_module_template[template_id])){
		$('.vb_options_wrap[data-tab="visualbuilder"]').addClass('vb_options_loading');
 		$.ajax({
			url: vb.ajaxurl,
			type: 'POST',
			data: {
				action: 'vb_library_visualbuilder',
				template_id : template_id,
				post_id : vb_empty(vb,'post_id'),
 				_wpnonce: vb.nonce,
 			},
			success: function(data) {
 				$('.vb_options_wrap[data-tab="visualbuilder"]').append(data);
				$('.vb_options_wrap[data-tab="visualbuilder"]').removeClass('vb_options_loading');
			},
 			timeout: 40000,
 			error: function(requestObject, error, errorThrown) {
				$().vb_error(error);
			}	
		});
		}
			 	 
	} 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																					 Mytemplate Content
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/		
	var mytemplate = function(template_id,template_name) {
 		$('.vb_options_wrap[data-tab="mytemplate"]').addClass('vb_options_loading');
		$.ajax({
			url: vb.ajaxurl,
			type: 'POST',
			data: {
				action: 'vb_mytemplate',
				template_id : template_id,
				template_name : template_name,
				_wpnonce: vb.nonce,
				post_id : vb_empty(vb,'post_id'),
			
 			},
			success: function(data) {
 				 $('.vb_options_wrap[data-tab="mytemplate"]').removeClass('vb_options_loading').append(data);
				$('.vb_options_wrap[data-tab="mytemplate"]').removeClass('vb_options_loading');
 				 
			},
 			timeout: 40000,
 			error: function(requestObject, error, errorThrown) {
				$().vb_error(error);
			}	
		});
	};	
		
 	var template = function(classes, settings) {
   		mylibrary(settings.id); 
 		mytemplate(settings.id,settings.template_name); 
 	};		
			
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																					Element template
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_template = function(action='',key='',column_key='',) {
		$().vb_font_picker_remove();
		$('.vb_options_element').vb_editor_remove();
 		var $class="";
		var id =vb.post_type;
		var template_name= vb.post_type_name;
		var tabs ={};
		var type='';
		tabs.visualbuilder=vb_text.mylibrary;
		tabs.mytemplate=vb_text.mytemplate;
 
		if(action==='module'){		
			id=$(this).parents('.vb_module_item').first().attr('data-id');
			type=$(this).parents('.vb_module_item').first().attr('data-type');
			template_name=$(this).parent().find('span').html();
			delete tabs.mytemplate;
		} 	
		if(action==='library'){		
			id=$(this).attr('library-id');
			type=$(this).attr('library-type');
			template_name=$(this).attr('title');
 			delete tabs.mytemplate;
		} 	
				
		if(key==='admin'){		
			id=$('.vb_admin').attr('admin-id');
		  template_name= $('.vb_builder_heading h3').text();
		} 			
		if(action==='template'){		
			delete tabs.visualbuilder;
		} 				
		if(action==='save'){		
			$class=" vb_template_export";
			delete tabs.visualbuilder;
		}
		if(action==='add'){		
			$class=" vb_template_import";
			delete tabs.visualbuilder;
		} 
 		$('.vb_builder_wrap').vb_options({
			name: template_name+' '+vb_text.templates, 
 			id: id,
			option: tabs,
			key: key,
			column: column_key,
			close: true,
			tabs: template_tabs,
			type: type ,
			template_name: template_name,
			class: 'vb_options_template' + $class,
			content: template_content,
			callback: template,
		});
 
	} 
	
	$(document).on('click', '.vb_template ', function(event) {
		event.preventDefault();
 		
		var key = 'wrapper';
		var action = '';
		if($('.vb_panel').hasClass('vb_admin')){
			key = 'admin';
			var library= $('.vb_admin').attr('vb-library');
			action = isset(library)?'':'template';
		}
		$().vb_template(action,key);
		event.stopPropagation();
		
 	});		
		
	$(document).on('click', '.vb_options.vb_options_template .vb_options_close', function() {
		$(this).vb_deactive_options();
	});	
		
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			template Save
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on('click', '.vb_mytemplate_save', function(event) {
		event.preventDefault();
 		var id = 't'+$().vb_rand_key();
		var name = $('[name="vb_mytemplate_name"]').val();
		var key = $(this).parents('.vb_options_template').attr('data-key');
		var template_id = $(this).parents('.vb_options_template').attr('data-id');
		
		
		var elements = '';
 		if(key==='content' ||key==='desktop' || key==='mobile'){
			elements=  $('.vb_content[data-key="'+key+'"] > .vb_element_list > .vb_element').vb_output(true);
  		 	
		}else if(key==='wrapper'){
			elements=  $('.vb_builder_content .vb_content,.vb_builder_heading .vb_element').vb_output(true);
			
		} else if( $('.vb_element[data-key="'+key+'"]').length){
 			elements=  $('.vb_element[data-key="'+key+'"]').vb_output(true);	
		} else if(key ==='admin'){
 			elements=  $().vb_encode($('.vb_options').serializeJSON(),'dt');
		}
 		if(isset(name)){
 			$('.vb_options_scroll').vb_mouse_wait_start();
			$.ajax({
				url: vb.ajaxurl,
				type: 'POST',
				data : {
					action : 'vb_mytemplate_save',
					name : name,
					id : id,
					element : elements,
					template_id : template_id,
					_wpnonce: vb.nonce,
					post_id : vb_empty(vb,'post_id'),
				},
				success:function(data) {
								 
					$('body').vb_mouse_wait_end();
					$().vb_message(vb_text.savedsuccessfully,'vb_message_successfully');

 					var html ='<li class="vb_mytemplate_item" >';
							html+='<div class="vb_mytemplate_name" >'+name+'</div>';
							html+='<a class="vb_mytemplate_delete"   data-id="'+id+'">'+vb_text.vb_delete+'</a>';
							html+='<a class="vb_mytemplate_import  vb_template_import"  data-id="'+id+'"  buidler-type="mytemplate">'+vb_text.vb_import+'</a>';
					html+='</li>';
 					 $('.vb_mytemplate_list').append(html);
							
 				},
				timeout: 40000,
 				error: function(requestObject, error, errorThrown) {
					$().vb_error(error);
				}	
			});
		}
	});
		
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			template Delete
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
     $(document).on('click', '.vb_mytemplate_delete', function(event) {
 		event.preventDefault();
		var this_element = $(this);
		var $this= $(this).parent();
		var id = $(this).attr('data-id');
		var template_id = $(this).parents('.vb_options_template').attr('data-id');

 		$('body').vb_confirm({
			classes: 'vb_delete_template',
			message: vb_text.delete_template,
			text_yes: vb_text.vb_delete,
			text_no: vb_text.cancel,
 			yes:  function() {
 				this_element.vb_mouse_wait_start('',50);
				$.ajax({
					url: vb.ajaxurl,
					type: 'POST',
					data : {
						action : 'vb_mytemplate_delete',
						id : id,
						template_id : template_id,
						_wpnonce: vb.nonce,
						post_id : vb_empty(vb,'post_id'),

	
					},
					success:function(data) {
						$this.remove();
						$().vb_message(vb_text.deletedsuccessfully,'vb_message_successfully');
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
																			template Import
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function vb_template_import(key='',column_key='',id='',template_id='',builder_type='') {
		$('.vb_options_template .vb_options_scroll').vb_mouse_wait_start();
		$.ajax({
			url: vb.ajaxurl,
			type: 'POST',
			data : {
				action : 'vb_template_import',
				id : id,
				template_id : template_id,
				builder_type : builder_type,
				post_id : vb_empty(vb,'post_id'),
				_wpnonce: vb.nonce,
				post_id : vb_empty(vb,'post_id'),
	
			},
			success:function(data) {
 					$().vb_deactive_all_options();
				
				if(key==='admin'){
					$().vb_option_full_width_reload(data);
 				}else{				
					$('body').vb_mouse_wait_end();
   					var elements = $().vb_decode(data,'el');
					elements= $().vb_element_change_key(elements);
 
 					$().vb_element_drop(key,column_key,'',elements);
					if($().vb_frontend_element_drop){
						$().vb_frontend_element_drop(key,column_key,'',elements);
					} 
				}
									 
			},
		 	timeout: 40000,
			error: function(requestObject, error, errorThrown) {
				$().vb_error(error);
			}	
		});	
 	}
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			template Import
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$(document).on('click', '.vb_template_import', function(event) {
		event.preventDefault();
		var $this= $(this).parent();
 		var key =isset( $(this).parents('.vb_options_template').attr('data-key'));
 		var column_key = isset($(this).parents('.vb_options_template').attr('data-column'));
		var template_id =isset( $(this).parents('.vb_options_template').attr('data-id'));
		var id = $(this).attr('data-id');
		var builder_type = $(this).attr('builder-type');
 
		if(key==='wrapper'){
 			$('body').vb_confirm({
				classes: 'vb_import_template',
				message: vb_text.override,
				text_yes: vb_text.apply,
				text_no: vb_text.dontapply,
  				yes:  function() {
 				 	vb_template_import('all_content',column_key,id,template_id,builder_type);
   				},no:  function() {
 				  	vb_template_import('wrapper',column_key,id,template_id,builder_type);
   				}
 			});
		}else{
			 vb_template_import(key,column_key,id,template_id,builder_type);
		}
			 
		event.stopPropagation();
	});
		 
   /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			template Import
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on('click', '.vb_page_builder .vb_template_import_data', function(event) {
		event.preventDefault();
		var $this= $(this).parent();
 		var key =isset( $(this).parents('.vb_options_template').attr('data-key'));
 		var column_key = isset($(this).parents('.vb_options_template').attr('data-column'));
		var template_id =isset( $(this).parents('.vb_options_template').attr('data-id'));
		var type = $(this).parents('.vb_options_template').attr('data-type');
 		var builder_type = $(this).attr('builder-type');
		var elements = $(this).find('vb_data').html();
		
 	
 		elements = $().vb_decode(elements,'el');
 	 
		elements= $().vb_element_content(key,elements);
		 
		if(key  ==='content' && type!=='section'){
			elements={
 				'k0000000000' : {
					'id':'section',
					'type':'section',
					'data':$().vb_element_default('section'),
					'element':elements
				}
			};
		} 
		 
		elements= $().vb_element_change_key(elements);
  		 
 		$().vb_element_drop(key,column_key,'',elements);
		 
		if(typeof vb_preview_element  !== 'undefined' && typeof vb_preview_element[template_id] !== 'undefined'){
  			if($().vb_frontend_element_drop_preview){
				$().vb_frontend_element_drop_preview(key,column_key,'',elements);
			}
		}else{
			if($().vb_frontend_element_drop){
				$().vb_frontend_element_drop(key,column_key,'',elements);
			}
		}
  		$().vb_deactive_all_options();
 		event.stopPropagation();
		 
	});
		 
		 
})(jQuery);