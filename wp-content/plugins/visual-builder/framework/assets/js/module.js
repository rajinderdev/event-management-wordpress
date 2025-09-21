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
																					Module Type
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function vb_module_type(object_module={},module_type='' , module_group='') {
		var module = Object.assign({}, object_module);
 	
		if (isset(module)) {
        $.each(module, function(id, option) {
 
 
 				if ( option.type !== module_type) {
					delete module[id];
               }
			    if ( option.group !== module_group) {
				 	delete  module[id];
               	}
		});
		}
    	return module;
	}

	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																					Module
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 
 	function module_has_tabs(module='') {
		var tab = {'all':vb_text.all};
 		$.each(module, function(id,option) {
				if(option.type !== 'settings' && option.type !== 'options') {
			var name = '';
			var key = '';
			if (isset(option.group)) {
				name = option.group;
				key =  encodeURI(option.group.toLowerCase());
				tab[key]=name;
	
			} else {
				name = vb_text.general;
				tab['general']=name;
				}
			}
		});
 		return tab;
	} 
 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
        																		Module Tabs
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	var module_tabs = function(classes='', settings='') {
			
		var array_tab = module_has_tabs(settings.option);
		var count_tab = 0;
			
		var html = '';
		html+='<div class="vb_title_search vb_icn_search">';
		html+='<input id="search-input" class="search-icon-control  " placeholder="'+vb_text.searchelement+'" autocomplete="off" spellcheck="false" autocorrect="off" tabindex="1">';
		html+='</div>';
 
		html+= '<div class="vb_title_tabs">';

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
																				 Module Content
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	var module_content = function (classes='', object_settings='') {
		var settings = Object.assign({},object_settings);
        var html = '';			
		var array_tab = module_has_tabs(settings.option);
        var count_container = 0;
		$.each(array_tab, function(key, tabs) {
 			count_container++;
			var group_active =  '';
			
 			html += '<header class="vb_options_wrap vb_layout_group_active " data-tab="' + key + '">';
			
			html +='<div class="vb_control vb_according_active vb_control_full_width" data-active="show" control-type="according_start" control-id="' + key + '">';
			html +='<div class="vb_control_name"><label>'+tabs+'</label></div>';
			html +='<div class="vb_control_setting"> ';
			html +='<div class="vb_module_list"> ';
			
  			$.each(settings.option, function (id,option) {
				var group = isset(option.group) ? encodeURI(option.group.toLowerCase()) : 'general';
				if (key ===  group  ) {
				if(option.type !== 'settings' && option.type !== 'options') {
					
 					var $responsive= isset(option.responsive) ?'data-responsive="' +option.responsive +'" ' :'';
	 
					
					html += '<li class="vb_module_item" data-id="' + id + '" data-type="' + option.type + '" data-group="' + group + '" draggable="true" '+$responsive+'  >';
					html += '<div class="vb_module_image"  >';
					html += '<img src="' + option.img + '" />';
					html += '</div>';
					html += '<span>' + option.name + '</span>';
					if( isset(vb_module_template[ id])){
 						html += '<a class="vb_module_template_add vb_icn_template_add"></a>';
					}
						html += '</li>';
					}
				}
 			});
			html +='</div>';
			html +='</div>';
			html +='</div>';
			html += '</header>';
			 
		});
		
		
 		return html;
	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				 Module After
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/  
	var module_after = function(classes, settings) {
		var html = '';
		html+='<div class="vb_frontend_options_hide">';
		html += '</div>';
		return html;
 	};		
 
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				 Module ADD
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/  
	$.fn.vb_element_add = function(key='',column_key='') {
		$().vb_contextmenu_remove();
		$().vb_font_picker_remove();
				
		$('.vb_options:not(.vb_options_static)').remove();
		$('.vb_builder').find('.vb_element_active').removeClass('vb_element_active');
 	 
 		if($().vb_frontend_element_active){
			$().vb_frontend_element_active();
		} 
		var  module =Object.assign({}, vb_element_options);
		var  options_class='';
		 	if($().vb_frontend_dock){
			 options_class= 'vb_options_'+$().vb_frontend_dock();
 		}
		var element='element';
		var element_id = $('.vb_element[data-key="'+key+'"]').attr('data-id');
		var element_module=  isset(module[element_id]);
		var element_group =  isset(element_module.group);
		if( element_id==='navbar' || element_id==='navbar_single'){
   	 		 module =Object.assign({},vb_module_type(module,'element',encodeURI(element_group)));
		}
 
 
 		$('.vb_builder_wrap').vb_options({
			name: vb_text.addelement,
			key: key,
			id: element,
			column: column_key,
			type: 'module',
			close: true,
			dock:$().vb_frontend_size_resizable?true:'',
			class: 'vb_module '+options_class+' vb_options_module',
			tabs: module_tabs,
			option: module,
			content: module_content,
			after:$().vb_frontend? module_after :''
 		});
		if($().vb_frontend_options_active){
			$().vb_frontend_options_active();
			$().vb_frontend_draggable_to_builder();
 			$().vb_frontend_draggable_enable();	
		}
 	};
 
 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																					Element Add
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	
	$(document).on('click', ".vb_element_add", function(event) {
  	  
  		var key= $(this).vb_get_key();
  		var column_key= $(this).vb_get_column_key();
		
		if(vb.post_type=='vb_header' && $(this).parent().is('.vb_builder_heading')){
			key='desktop';
			if($(this).parents('.vb_builder').first().hasClass('vb_responsive_mobile')){
				key='mobile';
			}
		}
   		$().vb_element_add(key,column_key);
		 
	}); 
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																					Element Add
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	
	$(document).on('click', ".vb_column_add", function(event) {
 		  event.preventDefault(); 
		  $(this).vb_template('library', 'content');
		  event.stopPropagation();
 	}); 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																 	Module New	
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
    $(document).on('click', '.vb_module_template_add ', function(event) {
        event.preventDefault();
        var address_key =  $(this).parents('.vb_options').attr('data-key'); 
		 
        $(this).vb_template('module',address_key);
		event.stopPropagation();

	});		
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				Options Close
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on('click', '.vb_options_module .vb_options_close', function(event) {
		event.preventDefault();
		$().vb_element_close();
		event.stopPropagation();
 	});	 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				Search Item	
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	jQuery(document).on("keyup",".vb_title_search > input",function(event){
		var val = $(this).val();
 
		if(isset(val)){
			$(this).parents('.vb_module,.vb_icon_picker').attr('vb-has-search','active');
		}else{
			$(this).parents('.vb_module,.vb_icon_picker').attr('vb-has-search','deactive');
		}
 		$('.vb_module_item,.vb_icon_item').each(function(){
			$(this).addClass('vb_search_item');
			if($(this).find('span').text().toLowerCase().indexOf(""+val+"") !== -1 ){
				$(this).addClass('vb_search_show');
			}else{
				$(this).removeClass('vb_search_show');
			}
		});
				
		$('.vb_search_head').each(function(){
			$(this).addClass('vb_search_item');
		});
	});
			
		 
	 /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																 	Module Item	
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on('click', '.vb_options[data-id=element] .vb_module_item', function (event) {
 
		var $options =$(this).parents('.vb_options[data-id=element]');
		var new_key = 'k' + $().vb_rand_key(); 
 		var id = isset($(this).attr('data-id'));
 		var type =  isset($(this).attr('data-type'));
 		var key =isset($options.attr('data-key')); 
		var column_key = isset($options.attr('data-column')); 
		
   		var elements=$().vb_module_new(new_key,key,id,type);
 
  		var end = function(){
			$().vb_frontend().find('.vb_element_preview.vb-el-'+new_key).trigger('click');
 		};
		
   		$().vb_element_drop(key,column_key,'', elements);
		
   		if(typeof vb_preview_element  !== 'undefined' && typeof vb_preview_element[id] !== 'undefined'){
 
 			if($().vb_frontend_element_drop_preview){
				$().vb_frontend_element_drop_preview(key,column_key,'',elements,end);
			}
		}else{
 
 			if($().vb_frontend_element_drop){
				$().vb_frontend_element_drop(key, column_key,'',elements,end);
			}
		}
		
		if(!$().vb_frontend_length){
			$().vb_element_close();
 		}
					 
		event.stopPropagation();
	});
 	  
 		 
 /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																 	Module New	
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_module_new = function(new_key='',key='',id='',type='') {
		var parent_key = 'k' + $().vb_rand_key();
  		var elements={};
		
		if(vb.post_type==='vb_header'){ 
			 
			if((key ==='desktop' || key =='mobile') && type!=='section'){
				
				 if(id==='column' ){
					var element_child={};
					element_child[new_key]={'id':id,'type':type,'data':$().vb_element_default(id),'element':{}}; 
					elements[parent_key]={'id':'section','type':'section','data':$().vb_element_default('section'),'element':element_child};
					
				}else{
					var element_child={};
					element_child[new_key]={'id':id,'type':type,'data':$().vb_element_default(id),'element':{}}; 
					elements[parent_key]={
						'id':'navbar',
						'type':'section',
						'data':$().vb_element_default('navbar'),
						'element':{
							'start':{'element':element_child},
							'center':{},
							'end':{}
						} 
					};
				}
			}else{
				elements[new_key]={'id':id,'type':type,'data':$().vb_element_default(id),};
 			}
			
		}else{
			console.log(type);
			if(key  ==='content' && type!=='section'){
				var element_child={};

				element_child[new_key]={'id':id,'type':type,'data':$().vb_element_default(id),'element':{}}; 
				elements[parent_key]={'id':'section','type':'section','data':$().vb_element_default('section'),'element':element_child};
			}else{
				elements[new_key]={'id':id,'type':type,'data':$().vb_element_default(id),};
			}
		}
 		 return elements;
	
 	};
 
	
 

})(jQuery);