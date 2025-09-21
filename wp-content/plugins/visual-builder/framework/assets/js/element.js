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
																			Randkey
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    **************************************************************************************************************************************************************************/
	$.fn.vb_rand_key = function(length=8) {
		var chars = 'abcdefghijklmnopqrstuvwxyz0123456789';
		var key = '';
		for (var i = 0; i < length; i++) {
			key += chars[Math.floor(Math.random() * chars.length)];
		}
		return key;
	}

	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Element change Key
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    **************************************************************************************************************************************************************************/
	$.fn.vb_element_change_key = function(elements) {
		var new_elements={};
		
		if(isset(elements)){ 
			jQuery.each(elements, function (element_key, element_value) {
 				var element_type =isset(element_value.type);
				
				if( element_type==='section' || element_type==='container' || element_type==='element' ){
					
  
					var new_key = 'k'+$().vb_rand_key();
					new_elements[new_key]=element_value;
					if(isset(element_value.element)){
						new_elements[new_key]['element'] = $.fn.vb_element_change_key(element_value.element);
					}
					 
				}else{
					new_elements[element_key] = element_value;
					if(isset(element_value.element)){
						new_elements[element_key]['element'] = $.fn.vb_element_change_key(element_value.element);
					}
				}
				
			});
		}
		return new_elements;
			 
	};

	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Element Global
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    **************************************************************************************************************************************************************************/ 
	$.fn.vb_element_global = function(elements) {
		if(isset(elements)){ 
		jQuery.each(elements, function (element_key, element_value) {
			
			if( element_value.type==='options'){
				$('.vb_builder_heading').find('.vb_element[data-key='+element_key+'] > vb_data').html('').append(element_value.data);
			}
			
		});
		}
 
	} ;
	
	
	
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				Column List
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    **************************************************************************************************************************************************************************/ 	 
	$.fn.vb_column_list = function(columns='',elements='') {
		var html='';
		if(isset(columns)){ 
		jQuery.each(columns, function (column_key,column_width) {
			
  			 var column_element= elements[column_key] ? elements[column_key]:{};
			html +=$().vb_column(column_key,column_width ,column_element);
	 
		});
		}
		
		return html;
	};
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																	Column 
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_column = function(key,width='100%',value={}) {
 		
		
   		var html='';
		html+= '<li class="vb_column" data-column="' + isset(key) + '"    style="--vb-col-width:'+ width+';">';
			html += '<ul class="vb_element_list vb_sortable_list">';
			if(isset(value.element)){	
				html += $().vb_element_list(value.element);						
			}
			html += '</ul>';
			html += '<div class="vb_element_additives">';
				html += '<a class="vb_element_add vb_icn_add" title="'+vb_text.addelement+'" ></a>';
				html += '<a class="vb_element_contextmenu vb_icn_contextmenu" title="'+vb_text.menu+'"></a>';
			html += '</div>';
		html += '</li>';
		
		return html;
     }; 
	 	
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				Element List
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    **************************************************************************************************************************************************************************/ 	 
	$.fn.vb_element_list = function(elements) {
		var html='';
		
		if(isset(elements)){ 
		jQuery.each(elements, function (element_key,element_value) {
	
			var element_type =isset(element_value.type);
			if(element_type !== 'settings' && element_type !== 'global') {
				html+= $().vb_element(element_key,element_value);
			}
						
		});
		}
		
		return html;
	};
   	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	Element 
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_element = function(key,value) {
  		if ( typeof vb_element_options[isset(value.id)]  !== 'undefined'){
			var  element_options_id=vb_element_options[isset(value.id)];
		}else{
			var  element_options_id={};
		}
		
  		var html='';
 		var element_data=isset($().vb_decode(isset(value.data),'dt'));
		var style= vb_element_css_preview(element_options_id, element_data);
					
			 
			html+= '<li class="vb_element" data-key="' + isset(key) + '"  data-id="' + isset(value.id) + '"   data-type="' + isset(value.type) + '" style="'+style+'">';
			
				html += '<vb_data>' + isset(value.data) + '</vb_data>';
			
		
				html += '<div class="vb_element_wrap"  >';
				html += '<div class="vb_element_middle"  >';
				html += '<div class="vb_element_heading"  >';
				
					html += '<div class="vb_element_title"  >';
					
					html += '<img class="vb_element_img" src="' + isset(element_options_id.img) + '">';
					html += '<span class="vb_element_name">' + isset(element_options_id.name) + '</span>';
					html += '<span class="vb_element_description">' + isset(vb_element_html_preview(element_options_id,element_data)) + '</span>';
					html += '</div>';

 					 
					html += '<div class="vb_element_setting">';
						html += '<a class="vb_element_options vb_icn_options" title="'+vb_text.options+'"></a>';
   						html += '<a class="vb_element_contextmenu vb_icn_contextmenu" title="'+vb_text.menu+'"></a>';
   						html += '<a class="vb_element_remove vb_icn_remove" title="'+vb_text.delete+'"></a>';
						if(isset(element_options_id.column) || isset(element_options_id.container)){
    						html += '<a class="vb_element_toggle vb_icn_top" title="'+vb_text.toggle+'"></a>';
						}
						html += '</div>';
					html += '</div>';
					
					html += '<div class="vb_element_scroll"  >';
					if(isset(element_options_id.column)){
						 html += '<ul class="vb_column_list ">'; 
							 html += $().vb_column_list(element_options_id.column,value.element);
						html += '</ul>'; 
 					}
		
		
					if (isset(element_options_id.container) || isset(element_options_id.element)) {
						var sortable = 'vb_sortable_list';
						
						 if(isset(element_options_id.element)){
						  sortable = '';
						 }
							  
						html += '<ul class="vb_element_list ' + sortable + '">';
 						if(isset(value.element)){	
							html += $().vb_element_list(value.element);						
						}
						html += '</ul>';
						if (isset(sortable)) {
						html += '<div class="vb_element_additives">';
							html += '<a class="vb_element_add vb_icn_add" title="'+vb_text.addelement+'" ></a>';
						 html += '</div>';
						}
					}
						html += '</div>';
				html += '</div>';
				html += '</div>';

			html += '</li>';
		return html;
     }; 
	 
	 
	 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	Element default
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function vb_element_css_preview(element_options_id='', element_data='') {
		var style = '';
			if(isset(element_options_id.options)){
			$.each(element_options_id.options, function(index, option) {
 				var value = isset(element_data[index]);
 				if (option.css_preview && value) {
					style += option.css_preview + ':' + value+';';
				}
			});
		}
		return style;
	}

	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	Element default
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function vb_element_html_preview(element_options_id, element_data) {
		var html = '';
 
 			if(isset(element_options_id.options)){
			$.each(element_options_id.options, function(index, option) {
  				var value = isset(element_data[index]);
  				if (option.html_preview && value) {
					
  					html += option.html_preview.replace('{{VALUE}}', value);
				}
			});
		}
		return html;
	}
	
	function  change_options(object_settings_options   ) {
		var settings_options = Object.assign({}, object_settings_options);
 		function mergeDeep(target, source) {
			for (var key in source) {
				if (source.hasOwnProperty(key)) {
					 if (typeof source[key] === 'object' && source[key] !== null && target.hasOwnProperty(key) && typeof target[key] === 'object') {
						mergeDeep(target[key], source[key]);
					} else {
						 target[key] = source[key];
					}
				}
			}
		}
	
		if (typeof add_options === 'object' && add_options !== null) {
			mergeDeep(settings_options, add_options);
		}
	
		return settings_options;
	}
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	Total Control
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_total_control = function(object_element_options) {
 		var element_options = Object.assign({}, object_element_options);
		var new_options = {};
	
		if (isset(element_options)) {
			$.each(element_options, function(control_id, option) {
				if (option.type === 'total_control' && isset(option.options)) {
 
						var new_control_options = {};
	
						if (typeof option.options === 'object') {
							new_control_options = Object.assign({}, option.options);
						} else {
							if (isset(vb_control_options[option.options])) {
								new_control_options = Object.assign({}, vb_control_options[option.options]);
	 
							}
						}

						
						new_control_options = $().vb_prefix_id_control(new_control_options, option.prefix);
						new_control_options = $().vb_prefix_name_control(new_control_options, option.name);
						new_control_options = $().vb_remove_control(new_control_options, option.remove_options);
						new_control_options = $().vb_change_control(new_control_options, option.change_options);
						if(isset(option.remove_responsive)){ 
							new_control_options = $().vb_remove_responsive(new_control_options);
						}
						$.each(new_control_options, function(total_control_id, total_control_options) {
							if (isset(option.group)) {
								total_control_options['group'] = option.group;
							}
							new_options[total_control_id] = total_control_options;
		
						});
						 
				 
				 
				} else {
					new_options[control_id] = option;
				}
			 
			});
			
		}
	
		return new_options;
	}
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	Element Defatut
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
  	$.fn.vb_element_default = function(id,object) {
		
		if ( typeof vb_element_options[id]){
			var  $options=vb_element_options[id];
		}else{
			var  $options={};
		}
 		var value_default = {};
 		if(isset($options) && isset($options.options)){
		jQuery.each($options.options, function (index, option) {
 			
		if(option['type']==='total_control'){ 
 			if(isset(option['default'])){
			jQuery.each( option['default'], function (default_index, default_option) {
 				value_default[default_index] = default_option;
			});
			}
		}else{
			if (isset(option['default'])) {
				value_default[index] = option['default'];
			}
		}
			
		});
		}
 		return isset($().vb_encode(value_default, 'dt'));	 
	};
	 
 
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	collectElementData
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function collectElementData(element) {
		var data = {};
 		if (isset(element.attr('data-id'))) {
			data['id'] = element.attr('data-id');
		}
	 
		if (isset(element.attr('data-type'))) {
			data['type'] = element.attr('data-type');
		}
		if (isset(element.children('vb_data').html())) {
			data['data'] = element.children('vb_data').html();
		}
		data['element'] = {};
	
		element.find('.vb_element_list,.vb_column_list').first().children('.vb_element,.vb_column').each(function () {
			var key='';
			if(isset( $(this).attr('data-key'))){
			  key = $(this).attr('data-key');
			}
 			if(isset( $(this).attr('data-key'))){
			  key = $(this).attr('data-key');
			}
			if(isset( $(this).attr('data-column'))){
			  key = $(this).attr('data-column');
			}
			
			var childData = collectElementData($(this));
			data.element[key] = childData;
		});
	 
		
		return data;
	}
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
															OutPut Onine
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$.fn.vb_output = function(single) {
 		var elements = {};
		
		$(this).each(function() {
		if (single === true || !$(this).parent().parent().parent().parent().parent().hasClass('vb_element')) {  
			var key = $(this).attr('data-key');
			var data = collectElementData($(this)); 
			elements[key] = data;
		}
		});
 
		return $().vb_encode(elements,'el');
	};
 	$.fn.vb_output_online = function() {
		$('#vb_builder_data').html('').append($('.vb_builder_content .vb_content,.vb_builder_heading .vb_element').vb_output());
	};	
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
															Funtions Elemenet Sortable
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_element_sortable = function() {
		var $sortable={
			opacity: 0.6,
			connectWith: ".vb_element_list.vb_sortable_list",
			 start: function(event, ui) {
 				var classes= ui.item.attr('class');
 				var data_key= ui.item.attr('data-key');
				var data_id= ui.item.attr('data-id');
				var data_type= ui.item.attr('data-type');
				var style= ui.item.attr('style');
 	 
  				ui.placeholder.addClass(classes ).attr('data-key',data_key ).attr('data-id',data_id ).attr('data-type',data_type ).attr('style',style ).css({"width":""});
				$().vb_contextmenu_remove();
 				if(data_id==='navbar' || data_id==='navbar_single'){
					$('.vb_element[data-id="navbar"],.vb_element[data-id="navbar_single"]').each(function() {
                      var navbarhtml = $(this).html();
					  $(this).html('').append(navbarhtml);
                    });
         			 
				}
			  },
			  stop: function(event, ui) {
				ui.item.css({'position':'','z-index':'','opacity':'','left':'','top':'','right':'','botton':'' });
				$().vb_element_sortable();
 
			},
 			update: function(event, ui) {
				var data_id= ui.item.attr('data-id');
 				if($().vb_sortable_move_frontend){
					ui.item.vb_sortable_move_frontend();
				} 		
				if($().vb_frontend_element_sortable){			
					$().vb_frontend_element_sortable();
				}
				$().vb_output_online();
				
				if($().vb_frontend_element_cover_position){
					$().vb_frontend_element_cover_position();
				}
				if (ui.item.parents('[data-id="navbar"]').length > 0) {
					if(data_id==='navbar'){
 					 return false;
					}
					 
				}
			} 
				 
		};
		$('.vb_element_list.vb_sortable_list').sortable($sortable); 
		 if($().vb_frontend_element_sortable){
		 	$().vb_frontend_element_sortable();
		 }
	};
	jQuery(document).ready(function($) {
 		$().vb_element_sortable();
	});
	
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
													Funtions Elemenet Preview
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$.fn.vb_element_preview = function() {
 		$('.vb_builder_content .vb_element').each(function() {
             var key = $(this).attr('data-key');
             var data = $(this).find('vb_data').first().html();
 			data = isset($().vb_decode(isset(data),'dt'));
			$().vb_control_preview(key,data);
        });		
				
	};
	jQuery(document).ready(function($) {
 		$().vb_element_preview();	
	}); 
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			GET Key
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	$.fn.vb_get_key = function() {
		var key='content';
 		
		if($(this).parents('.vb_content').first().length){
		  key = $(this).parents('.vb_content').first().attr('data-key');
		}
		if($(this).parents('.vb_element').first().length){
		  key = $(this).parents('.vb_element').first().attr('data-key');
		}
		return key;
		
	};
 	$.fn.vb_get_column_key = function() {
		var column_key='';
		if($(this).parent().parent('.vb_column').first().length){
		  column_key = $(this).parent().parent('.vb_column').first().attr('data-column');
		}
 		return column_key;
 	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Element Content
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
 	$.fn.vb_element_content = function(key='',elements='') {
 		if(key==='all_content' || key==='wrapper'){
		}else{
			if(isset(elements.content)){
				var elements_content=elements.content;
				elements = elements_content.element;
				
			}
			if(isset(elements.desktop)){
				var elements_desktop=elements.desktop;
				elements = elements_desktop.element;
				
			}
			if(isset(elements.mobile)){
				var elements_mobile=elements.mobile;
				elements = elements_mobile.element;
				
			}
		}
		return elements;
	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Element Append
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
 	$.fn.vb_element_append = function(key='',column_key='',index='',html='') {
		var this_element =$('.vb_element[data-key="'+key+'"]');
		var data_type=this_element.attr('data-type');
		if(data_type==='element'){
 		  index = this_element.index();
 		  key= this_element.vb_get_key();
  		  column_key= this_element.vb_get_column_key();
  		}
		
 		var builder_path = $('.vb_element[data-key="'+key+'"]').find('.vb_element_list').first();
  		if(isset(column_key)){
			 builder_path = $('.vb_element[data-key="'+key+'"]').find('.vb_column_list').first().find('.vb_column[data-column="'+column_key+'"]').find('.vb_element_list').first();		
		}
  			
		if(key==='content' || key==='desktop' || key==='mobile'){
			builder_path = $('.vb_content[data-key="'+key+'"]').first().find('.vb_element_list').first();		
		}
		if (index === 0) {
			builder_path.prepend(html);
		}else if( index > 0){
			builder_path.find('> li:eq(' + (index - 1) + ')').first().after(html);
		}else{
			builder_path.append(html);
		}
 		
	}	
/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
															Funtions Element Drop
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$.fn.vb_element_drop = function(key='',column_key='',index='',elements='') {
 		if(key==='all_content' || key==='wrapper'){
			var html= $().vb_element_list(isset(elements));
		   var content=isset(elements.content);
		   var html_content=isset(content.element)?$().vb_element_list(isset(content.element)):'';
		   
		   var desktop=isset(elements.desktop);
		   var html_desktop=isset(desktop.element)?$().vb_element_list(isset(desktop.element)):'';
			   
		   var mobile=isset(elements.mobile);
		   var html_mobile=isset(mobile.element)?$().vb_element_list(isset(mobile.element)):'';
		   if(!isset(content.element) && !isset(mobile.element) && !isset(desktop.element)){
				html_content=html;
				html_desktop=html;
		   }
		}else{
 
			var html= $().vb_element_list(isset(elements));
		}
 		if(key==='all_content'){
 			$('.vb_content[data-key="content"] .vb_element_list').first().append(html_content);		
   			$('.vb_content[data-key="desktop"] .vb_element_list').first().append(html_desktop);	
  			$('.vb_content[data-key="mobile"] .vb_element_list').first().append(html_mobile);	
			
			
		}else if(key==='wrapper'){
  			$().vb_element_global(elements);
 			
  			$('.vb_content[data-key="content"]  .vb_element_list').first().html('').append(html_content);		
  			$('.vb_content[data-key="desktop"] .vb_element_list').first().html('').append(html_desktop);	
  			$('.vb_content[data-key="mobile"] .vb_element_list').first().html('').append(html_mobile);	
		} else {
			
			$().vb_element_append(key,column_key,index,html);
		
		}
 		 
		$().vb_element_sortable();
		$().vb_output_online();
		$().vb_element_preview();
		
 	};
	
	 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																 Element Drop Data
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_element_drop_data = function(serialize='') {
 		var $options=serialize;
		if(isset(serialize)===''){
			$options = $(this).parents('.vb_options').vb_serializeFormToObject();
		}
  		var data =  $().vb_encode($options,'dt');
		var key =$(this).parents('.vb_options').attr('data-key');
 
		$('.vb_element[data-key=' + key + '] > vb_data').html('').append(data);
		$().vb_output_online();
		
	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																 Element Drop Close
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_element_close = function() {
  			$('.vb_builder').find('.vb_element_active').removeClass('vb_element_active');
 
			$().vb_deactive_all_options();
			if($().vb_frontend){
				$().vb_frontend().find('.vb_element_active').removeClass('vb_element_active');
				$().vb_frontend().find('.vb_element_cover').remove();
				$().vb_frontend_options_deactive(); 
				 if($().vb_preview_deactive){
					$().vb_preview_deactive(); 
				}
  			}
			$('.vb_options_element').vb_editor_remove();
			$().vb_font_picker_remove();
  		
	}; 
	 
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																	  Element Options Has Tabs
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_has_tabs = function(element_options) {


 			var tab = {};
			$.each(element_options, function(id, option) {
				
				var name = '';
				var key = '';
					
				if (id ==='tab_group') {
 					jQuery.each(option, function(group_key,group_value) {
									
						name = group_key;
						key =  encodeURI(group_key.toLowerCase());
						tab[key]=name;	 
					});
				}
				
 				if (isset(option.group)) {
					 
						 
 					   	name = option.group;
					   	key =  encodeURI(option.group.toLowerCase());
						tab[key]=name;
					 
				} else {
  					  name = vb_text.general;
 					 tab['general']=name;
				}
				
			});
			return tab;
		} 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				Element Options Tabs
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	  $.fn.element_options_tabs = function(classes, settings) {
		var element_options = settings.option;
		var html = '';
		var array_tab = $().vb_has_tabs(element_options);
		var count_tab = 0;
	
		var option_id= settings.id;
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
	  $.fn.element_options_content = function(classes, settings) {
		var data_value = '';
		var data = ''; 
			
		if (isset(settings.data)) {
			data_value = settings.data.html();
			if (isset(data_value)) {
				data =  $().vb_decode(data_value,'dt');
			}
		} 
		var element_options = settings.option;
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
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Element Options After
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	var element_after = function(classes, settings) {
		var html = '';
		html+='<div class="vb_frontend_options_hide">';
		html+= '</div>';
		return html;
	};		
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Element Options  
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	 
	$.fn.vb_element_options = function(key) {
 		$().vb_contextmenu_remove();
		$().vb_font_picker_remove();
	
		$('.vb_options:not(.vb_options_static)').remove();
		$('.vb_builder').find('.vb_element_active').removeClass('vb_element_active');
		if($().vb_preview_deactive){
 		$().vb_preview_deactive(); 
		}
		var el = $('.vb_element[data-key="'+key+'"]');
		var id = el.attr('data-id');
		var key = el.attr('data-key');
		var type = el.attr('data-type');
		var data = el.find('> vb_data');
		el.addClass('vb_element_active');
		if($().vb_frontend_element_active){
			$().vb_frontend_element_active(key);
		}
		 
		if ( typeof vb_element_options[id]  !== 'undefined'){
			var vb_element_options_id=vb_element_options[id];
		}else{
			var vb_element_options_id={};
		}
		
		var  options_class='';
		if($().vb_frontend_dock){
			 options_class= 'vb_options_'+$().vb_frontend_dock();
 		}
		
 		
 		$('.vb_builder_wrap').vb_options({
			name: isset(vb_element_options_id['name']),
			id: id,
			key: key,
			data: isset(data),
			close:true,
			dock:$().vb_frontend_size_resizable?true:'',
			type:type,
			class:options_class+' vb_options_element',
			option:$().vb_total_control( $().vb_total_control(isset(vb_element_options_id['options']))) ,
			tabs: $.fn.element_options_tabs,
			content: $.fn.element_options_content,
			after:$().vb_frontend? element_after :''
		}); 
 			 
		if($().vb_frontend_options_active){
 			$().vb_frontend_options_active();
		}
		if($().vb_frontend_element_cover_position){
			$().vb_frontend_element_cover_position();
		}
			 
	};
  

	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			 Element Remove
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$.fn.vb_element_remove= function(key='') {
		if(key==='content' || key==='desktop' || key==='mobile'){
   			$('.vb_content[data-key="'+key+'"] .vb_element_list').first().html('');		
 		 
		}else{
			$('.vb_element[data-key="'+key+'"]').animate({opacity: 0}, 200, function() {
				$(this).remove();
				$().vb_output_online();
				if($().vb_container_preview_empty_add){
					$().vb_container_preview_empty_add();
					$().vb_container_preview_empty_remove();
				}

			});  
		  
		}
				 
		if($().vb_frontend_element_remove){
			$().vb_frontend_element_remove(key);
		}
		$().vb_deactive_all_options();
		$().vb_output_online();
		$().vb_element_sortable();
		$().vb_element_close();
				 
	 
	}
		 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			 Element Remove
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$.fn.vb_element_toggle= function(key='') {
		 if($('.vb_element[data-key="'+key+'"]').hasClass('vb_element_closed')){
			$('.vb_element[data-key="'+key+'"]').removeClass('vb_element_closed');
		}else{
			$('.vb_element[data-key="'+key+'"]').addClass('vb_element_closed');
		}
	 
	}
		 		 
	 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
        																Element Opions Click
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	
	$(document).on('click', '.vb_element:not([data-type="settings"]) .vb_element_options', function(event) {
		event.preventDefault();
 		if($(this).parents('.vb_element').first().hasClass('vb_element_active')){
			$().vb_element_close();
		}else{
			var key = $(this).vb_get_key();
			$().vb_element_options(key);
		}
		event.stopPropagation();
	});	
	
	$(document).on('click', '.vb_element[data-type="settings"] .vb_element_options', function(event) {
		event.preventDefault();
		$('body').vb_body_mouse_wait_start();
		var id= $(this).parents('.vb_element').first().attr('data-id');

		$.ajax({
			url: vb.ajaxurl,
			type: 'POST',
			data: {
				action: 'vb_builder_element_settings',
				post_id:vb.post_id,
				post_type:vb.post_type,
				id:id,
				_wpnonce: vb.nonce,

             },
            success: function(data) {
 						
 				$('body').vb_mouse_wait_end();
        		  $('.vb_builder_wrap').append(data);
                     $('.vb_options_element_settings').addClass('vb_active');
            },
				timeout: 40000,
 				error: function(requestObject, error, errorThrown) {
					$().vb_error(error);
				}	
         });
		 
		event.stopPropagation();

	});
	 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
        																Element Opions Close
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on('click', '.vb_options_element .vb_options_close', function(event) {
		event.preventDefault();
		$().vb_element_close();
		event.stopPropagation();
	});	
	
	$(document).on('click', '.vb_options .vb_options_cancel', function(event) {
		event.preventDefault();
		$().vb_element_close();
		event.stopPropagation();
	});	
	
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Element Context Menu
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$(document).on('click', ".vb_element_contextmenu", function(event) {
		event.preventDefault();
		var element = $(this).parents('.vb_element,.vb_content,.vb_column').first();
		element.vb_contextmenu($(document),event);
		event.stopPropagation();
	});  
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Element Context Right Click
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	 if(typeof vb !== 'undefined' && !vb.developer){
	$(document).on("contextmenu", '.vb_element,.vb_content,.vb_column',function(event) {
		event.preventDefault();
		$(this).vb_contextmenu($(document),event);
		event.stopPropagation();
 	});
	 }
	jQuery(document).ready(function($) {
 		$(document).vb_contextmenu_action();
 	});
 
 
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Element ReMOVE
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	
	$(document).on('click', '.vb_element_remove', function(event) {
		event.preventDefault();
 		var key = $(this).vb_get_key();
		$().vb_element_remove(key);
 		event.stopPropagation();
	});	
	
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Element Context Toggle
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
  	$(document).on('click', ".vb_element_toggle", function(event) {
		event.preventDefault();
	 	var key = $(this).vb_get_key();
		$().vb_element_toggle(key)
		event.stopPropagation();
	});  
		  
 	 
})(jQuery);