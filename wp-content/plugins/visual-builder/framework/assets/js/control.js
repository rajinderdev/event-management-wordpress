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
    																				escapeHTML
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	function escapeHTML(str='') { 
		if (typeof str === 'object') {
		return '';
		}
		return str.replace(/[&<>"'`=\/]/g, function(s) {
			
			return {
				"&": "&amp;",
				"<": "&lt;",
				">": "&gt;",
				"\"": "&quot;",
				"'": "&#39;",
				"`": "&#x60;",
				"=": "&#x3D;",
				"/": "&#x2F;"
			}[s];
		});
	}

  	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
     $.fn.vb_control = function(data='',id='',object_settings='',parent_id='') {
		var settings =Object.assign({}, object_settings);
  		settings['options'] = settings_options(settings.options);
		
		settings['options'] = $().vb_prefix_id_control(settings.options, settings.prefix);
		settings['options'] = $().vb_prefix_name_control(settings.options, settings.name);		
		settings['options'] = $().vb_remove_control(settings.options,settings.remove_options);
  		settings['options'] = $().vb_change_control(settings.options,settings.change_options);
 		 if(isset(settings.remove_responsive)){ 
  			 settings['options']=  $().vb_remove_responsive(settings.options);
		 }
 		 
   		var type = isset(settings.type); 
		var $class = '';
        var style = '';
        var html = '';
 
		if( type ==='end' || type ==='according_end'  ){
		}else{
	 
			html += '<div class="vb_control  '+ isset(control_class(data,settings))+'" data-active="show" control-id="'+ id +'" control-type="'+ type +'" '+isset(control_style(settings))+'  '+ isset(control_attr(settings))+'>';
 			html += control_value(data,settings,parent_id);
 			html += control_preview(data,settings);
   			html += $().vb_control_fold(settings,'or_fold',parent_id);
 			html += $().vb_control_fold(settings,'or_unfold',parent_id);
 			html += $().vb_control_fold(settings,'and_fold',parent_id);
 			html += $().vb_control_fold(settings,'and_unfold',parent_id);
			
 			html += $().vb_control_fold(settings,'child_or_fold',parent_id);
 			html += $().vb_control_fold(settings,'child_or_unfold',parent_id);
 			html += $().vb_control_fold(settings,'child_and_fold',parent_id);
 			html +=$().vb_control_fold(settings,'child_and_unfold',parent_id);			
 
				 
			//---------------------------------------------------------------Name---------------------------------------------------/
			if(isset(settings.name)){
					
				html += '<div class="vb_control_name">';
					html += '<label for="vb_label_' + id + '" >' + isset(settings.name) + '</label>';
						 
						if(isset(settings.responsive)){
 							html += '<div class="vb_control_responsive_wrap" >';
 							html += '<span class="vb_control_responsive_item vb_icn_desktop" data-responsive="desktop" ></span>';
 							html += '<span class="vb_control_responsive_item vb_icn_tablet" data-responsive="tablet"></span>';
 							html += '<span class="vb_control_responsive_item vb_icn_mobile" data-responsive="mobile"></span>';
  							html += '</div>';
 						}
						if(isset(settings.desc)){
 							html += '<div class="vb_control_description">' + isset(settings.desc) + '</div>';
 						}
					html += '</div>';
 			 }
			html += '<div class="vb_control_setting">';
				 
		}
		html += control_type(data,id ,settings);
		 
			
		if( type ==='start'|| type ==='according_start'){
		}else{
			html += '</div>';
			if(isset(settings.full_width) ||  type ==='multi_control'){
				html += control_content(data,id,settings);
			}
			html += '</div>';
		} 
         return html;
		
 	}; 
	
	
	
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Settings Options
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function settings_options(settings_options='') {
		
		if (typeof settings_options === 'object') {
			return settings_options;
		} else  {
			 
			var opt;
			if(isset(vb_control_options)){
			$.each(vb_control_options, function(id, array) {
 				if(settings_options===id){
					opt =array;
 				}
			});
			}
			return opt; 
		}
 	}
  
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				 Prefix ID
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$.fn.vb_prefix_id_control = function(object_options='',prefix_id=''){
 		var old_options =Object.assign({}, object_options);
		var new_options = {};
		if(isset(old_options)){
		jQuery.each(old_options, function( old_key,old_value) {
  			var new_key='';
  			var new_value='';
			 if (old_key.includes('{{ID}}')) {
				new_key = old_key.replace(/{{ID}}/g, prefix_id);
			}else{
				new_key = old_key;
			}
 			 if (typeof old_value === 'object' && old_value !== null && new_key!=='options'   ) {
			 	 
			 	 	 new_value= $().vb_prefix_id_control(old_value,prefix_id);
				  
			 }else if (typeof old_value === 'string' && old_value.includes('{{ID}}')) {
 				new_value = old_value.replace(/{{ID}}/g,prefix_id);
 				 
 			 }else{
  				new_value = old_value;
			}
			 
			new_options[new_key]=new_value;
 		 
		});
		}
 		return new_options;
 	};
	
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				 Prefix Name
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$.fn.vb_prefix_name_control = function(object_options='',prefix_name=''){
		
		var old_options =Object.assign({}, object_options);
		var new_options = {};
		if(isset(old_options)){
		jQuery.each(old_options, function( old_key,old_value) {
  			var new_key='';
  			var new_value='';
			 if (old_key.includes('{{NAME}}')) {
				new_key = old_key.replace(/{{NAME}}/g, prefix_name);
			}else{
				new_key = old_key;
			}
 			 if (typeof old_value === 'object' && old_value !== null && new_key!=='options'  ) {
			 	 
			 	 	 new_value= $().vb_prefix_name_control(old_value,prefix_name);
				  
			 }else if (typeof old_value === 'string' && old_value.includes('{{NAME}}')) {
 				new_value = old_value.replace(/{{NAME}}/g,prefix_name);
 				 
 			 }else{
  				new_value = old_value;
			}
			 
			new_options[new_key]=new_value;
 		 
		});
		}
 		return new_options;
 	};
	
 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				 Remove Control
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_remove_control = function(object_options = '', remove_options = '') {
		var new_options = Object.assign({}, object_options);
	
		if (isset(new_options)) {
			jQuery.each(new_options, function(old_key, old_value) {
				if (isset(remove_options)) {
					jQuery.each(remove_options, function(remove_key, remove_value) {
 						if (typeof remove_value === 'object' && old_key === remove_key) {
							if (isset(new_options[old_key])) {
								jQuery.each(remove_value, function(remove_subkey, remove_subvalue) {
									if (remove_subvalue in new_options[old_key]) {
										delete new_options[old_key][remove_subvalue];
									}
								});
							}
						} else if (old_key === remove_value) {
							 delete new_options[remove_value];
							delete new_options[remove_value + '_tablet'];
							delete new_options[remove_value + '_mobile'];
						}
					});
				}
			});
		}
	
		return new_options;
	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				 Remove responsive
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_remove_responsive = function(object_options = '') {
		var new_options = Object.assign({}, object_options);
	
		if (isset(new_options)) {
			jQuery.each(new_options, function(old_key, old_value) {
				
				 	if (new_options[old_key] && new_options[old_key]['responsive']) {
						delete new_options[old_key]['responsive'];
					}
 				 
 						delete new_options[old_key+ '_tablet'];
						delete new_options[old_key+ '_mobile'];
 			 
					 
  			});
		}
 
		return new_options;
	};
	  
	
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																 Settings Chagne Control
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$.fn.vb_change_control = function(object_options='',add_options='') {
		var new_options = Object.assign({}, object_options);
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
			mergeDeep(new_options, add_options);
		}
	
		return new_options;
	
 	};
    /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Value
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_value(data,object_settings_options='',parent_id='') {
		var settings_options =Object.assign({}, object_settings_options);
		var html='';
 		if (object_settings_options.value) {
  				jQuery.each(object_settings_options.value, function(i, id) {
					if(isset(id)){
						if(vb_empty(parent_id)){
								id=parent_id+'['+id+']';
						}
					
 					html += '<div class="vb_control_value" data-name="' + id + '" data-value=""></div>';
					}
				});
			}
		return html;
	} 
	function  control_preview(data,object_settings_options='') {
		var settings_options =Object.assign({}, object_settings_options);
		var html='';
 		if (isset(object_settings_options.css_preview)) {
			html+= '<div class="vb_control_css_preview">'+ object_settings_options.css_preview +'</div>';
		}
		if (isset(object_settings_options.html_preview)) {
			html+= '<div class="vb_control_html_preview">'+ object_settings_options.html_preview +'</div>';
		}
		return html;
	} 	
    /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control fold
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$.fn.vb_control_fold = function(settings='',fold='',parent_id='' ) {

		var html='';
		var settings_fold=settings[fold];
		if (isset(settings_fold)) {
 				html += '<div class="vb_control_'+fold+'">';
				
				if(typeof settings_fold=== 'object'){
 					jQuery.each(settings_fold, function(fold_key, fold_value) {
						
						if(typeof fold_value==='object'){
							
								jQuery.each(fold_value, function(array_fold_key, array_fold_value) {
									if(vb_empty(parent_id)){
										array_fold_value=parent_id+'['+array_fold_value+']';
									}
  									html += '<div class="vb_control_'+fold+'_item" data-name="' + array_fold_value + '" data-value="' + array_fold_key + '"></div>';
								});

						}else{
							if(vb_empty(parent_id)){
								fold_value=parent_id+'['+fold_value+']';
							}
 							html += '<div class="vb_control_'+fold+'_item" data-name="' + fold_value + '" data-value="' + fold_key + '"></div>';
						}
					});
				}else{
					if(vb_empty(parent_id)){
								settings_fold=parent_id+'['+settings_fold+']';
						}
					
					 html += '<div class="vb_control_'+fold+'_item" data-name="' + settings_fold + '" data-value="isset"></div>';
 				}
 				html += '</div>';
			}
		return html;
	} 
  
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Class
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_class(data='',settings='') {
		var	$class="";
		 
		  if(isset(settings.number_set)){
			$class+=' vb_control_number_set ';
 		}  
		 
		 if (settings.responsive === 'desktop') {
           $class+=' vb_control_desktop ';
        }else if (settings.responsive === 'tablet') {
           $class+=' vb_control_tablet ';
        } else if (settings.responsive === 'mobile') {
            $class+= ' vb_control_mobile ';
        }
		
		 if (settings.separator === 'before') {
            $class+= ' vb_control_separator_before ';
        }
		
		 if (settings.separator === 'after') {
            $class+= ' vb_control_separator_after ';
        }
		if(isset(settings.name_bold)){
             $class+= ' vb_control_name_bold ';
        } 
		 if (settings.or_responsive === 'desktop') {
           $class+=' vb_control_or_desktop ';
        }else if (settings.or_responsive === 'tablet') {
           $class+=' vb_control_or_tablet ';
        } else if (settings.or_responsive === 'mobile') {
            $class+= ' vb_control_or_mobile ';
        }
 		
		if(isset(settings.hide_name)){
			$class+=' vb_control_hide_name ';
 		}   
	 
		if(isset(settings.full_width) || isset(settings.type)=='multi_control'){
			$class+=' vb_control_full_width ';
 			
 		}else if(isset(settings.frontend_full_width)){
			$class+=' vb_control_frontend_full_width ';
 		} 
		  if(isset(settings.side_full_width)){
			$class+=' vb_control_side_full_width ';
 		}  
		 
 		if(isset(settings.preview)   ){
			$class+=' vb_has_preview ';
 		} 
		if(isset(settings.not_preview)   ){
			$class+=' vb_not_preview ';
 		} 
		if(isset(settings.name_bottom)){
			$class+=' vb_control_name_bottom ';
		}
		if(isset(settings.column)){ 
			$class+=' vb_control_column ';
		}
		if(isset(settings.column_300)){ 
			$class+=' vb_control_column_300';
		}
		
		if(isset(settings.column_400)){ 
			$class+=' vb_control_column_400';
		}	
		
		if(isset(settings.column_500)){ 
			$class+=' vb_control_column_500';
		}	
		
		if(isset(settings.column_700)){ 
			$class+=' vb_control_column_700';
		}	
		if(isset(settings.column_900)){ 
			$class+=' vb_control_column_900';
		}
		if(isset(settings.column_1200)){ 
			$class+=' vb_control_column_1200';
		}
 
		if(isset(settings.column_height)){
			$class+=' vb_control_column_height';
		}
		if(isset(settings.column_width)){
			$class+=' vb_control_column_width';
		}
		
		if(isset(settings.column_width_300)){ 
			$class+=' vb_control_column_width_300';
		}
		
		if(isset(settings.column_width_400)){ 
			$class+=' vb_control_column_width_300';
		}	
		
		if(isset(settings.column_width_500)){ 
			$class+=' vb_control_column_width_500';
		}	
		
		if(isset(settings.column_width_700)){ 
			$class+=' vb_control_column_width_700';
		}	
		if(isset(settings.column_width_900)){ 
			$class+=' vb_control_column_width_900';
		}
		if(isset(settings.column_width_1200)){ 
			$class+=' vb_control_column_width_1200';
		}
		
		 
		if( isset(settings.flex) ){
			$class+=' vb_control_flex ';
		} 
		if( isset(settings.none_flex) || isset(settings.width) ){
			$class+=' vb_control_none_flex';
		} 
 		if( isset(settings.image_background) ){
			$class+=' vb_control_image_background';
		} 
		
		if(isset(settings.type) === 'popover'){
			if(isset(data)){
				$class+=' vb_popover_show_reset ';
			}
		}
		return $class;
	}
     /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Attr
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	function control_attr(settings='') {
		var	$attr="";
		 if (isset(settings.value_set)) {
             $attr+= ' control-value-set="'+settings.value_set+'" ';
        }
  		return $attr;
	} 
     /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_style(settings='') {
 		var style='';
        if(isset(settings.width)){
			style+=' width:' +settings.width+' !important;';
 		}  
		if(isset(settings.input_width)){
			style+=' --vb-input-width:' +settings.input_width+';';
 		}  
 
		
		if(isset(settings.name_max_width)){
			style+=' --vb-name-max-width:' +settings.name_max_width+';';
 		}  
		
		if(isset(settings.column)){
			style+=' --vb-control-column:' +settings.column+';';
 		}  
 
		if(isset(settings.column_300)){
			style+=' --vb-control-column-300:' +settings.column_300+';';
 		}  
		
		if(isset(settings.column_400)){
			style+=' --vb-control-column-400:' +settings.column_400+';';
 		}  
		if(isset(settings.column_500)){
			style+=' --vb-control-column-500:' +settings.column_500+';';
 		}   
		if(isset(settings.column_700)){
			style+=' --vb-control-column-700:' +settings.column_700+';';
 		}  
 		if(isset(settings.column_900)){
			style+=' --vb-control-column-900:' +settings.column_900+';';
 		}  
		if(isset(settings.column_1200)){
			style+=' --vb-control-column-1200:' +settings.column_1200+';';
 		}  		
	   		
		
		if(isset(settings.column_width)){
			style+=' --vb-control-column-width:' +settings.column_width+';';
 		}  
	
			if(isset(settings.column_width_300)){
			style+=' --vb-control-column-width-300:' +settings.column_width_300+';';
 		}  	
 
		if(isset(settings.column_width_400)){
			style+=' --vb-control-column-width-400:' +settings.column_width_400+';';
 		}  
		if(isset(settings.column_width_500)){
			style+=' --vb-control-column-width-500:' +settings.column_width_500+';';
 		}   
		if(isset(settings.column_width_700)){
			style+=' --vb-control-column-width-700:' +settings.column_width_700+';';
 		}  
 		if(isset(settings.column_width_900)){
			style+=' --vb-control-column-width-900:' +settings.column_width_900+';';
 		}  
		if(isset(settings.column_width_1200)){
			style+=' --vb-control-column-width-1200:' +settings.column_width_1200+';';
 		}  		
	 
		 	
		if(isset(settings.column_height)){
			style+=' --vb-control-column-height:' +settings.column_height+';';
 		}  
		
		
				
		if(isset(style)){
			 style='style=" '+style+'"';	
		}

		return style;
	}

	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Type
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	function control_type(data='',id='',  settings='') {
		var type = isset(settings.type);
		var html = '';
		switch (type) {
			case 'text':
				html += control_text(data,id, settings);
				break;
	
			case 'number':
				html += control_number(data,id, settings);
				break;
	
			case 'color':
			case 'color_rgba':
				html += control_color(data,id, settings);
				break;
	
			case 'gradient_color':
				html += control_gradient_color(data,id, settings);
				break;
	 
			case 'global_color':
				   html += control_global_color(data,id, settings);
			break;	 
			case 'textarea':
				html += control_textarea(data,id, settings);
				break;
	
			case 'code':
				html += control_code(data,id, settings);
				break;
	
	 
			case 'select':
				html += control_select(data,id, settings);
				break;
	 
			case 'size':
				html += control_size(data,id, settings);
				break;
			 
			case 'checkbox':
				html += control_checkbox(data,id, settings);
				break;
			case 'switcher':
				html += control_switcher(data,id, settings);
				break;
			case 'radio':
				html += control_radio(data,id, settings);
				break;
	
			case 'radio_image':
				html += control_radio_image(data,id, settings);
				break;
			case 'choose':
				html += control_choose(data,id, settings);
				break;
				
			case 'hover':
				html += control_hover(data,id, settings);
				break;
				
			case 'url':
				html += control_url(data,id, settings);
				break;
				
			case 'image':
				html += control_image(data,id, settings);
				break;
	
			case 'gallery':
				html += control_gallery(data,id, settings);
				break;
			 
			case 'icon':
				html += control_icon(data,id, settings);
				break;
			case 'fontfamily':
				html += control_fontfamily(data,id, settings);
				break;
			case 'editor':
				html += control_editor(data,id, settings);
				break;
 
			case 'multicheck':
				html += control_multicheck(data,id, settings);
				break;
		 
			case 'multi_options':
				html += control_multi_options(data,id, settings);
				break;
	 
			case 'popover':
				html += control_popover(data,id, settings);
				break;
	 
			case 'tab':
				html += control_tab(data,id, settings);
				break;
	
			case 'list':
			
				html += control_list(data,id, settings);
				break;   
		}
 		return html;
 	}
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Content
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_content(data = '',id='', settings='') {
		var type = isset(settings.type);
 		var html = '';
		switch (type) {
  			case 'multi_control':
 				html += control_multi_control(data,id, settings);
			break;
 		}
		return html;
			 
	}
    /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Text
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	function control_text(data='',id='',settings='') {
  		return '<input type="text" name="' + id + '" id="vb_label_' + id + '"  placeholder="' +  isset(settings.placeholder) + '"  value="'+escapeHTML(data)+'" >';
 	}

  	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Number
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_number(data='',id='',settings='')  { 
		var attr='';
 
		var html  = '<div class="vb_number_wrap">';
		html += '<div class="vb_number">';
 
		html+='<input type="number" name="' + id + '" id="vb_label_' + id + '"  placeholder="' +  isset(settings.placeholder) + '"  default-placeholder="' +  isset(settings.placeholder) + '"   min="' + isset(settings.min) + '" max="' + isset(settings.max) + '"  step="' + isset(settings.step) + '"  value="'+escapeHTML(data)+'"  >';
			html += ' </div>';
		if( isset(settings.unit)){
			html += '<span>' + isset(settings.unit) + '</span>';
		}
		 html+= '</div>';
		 html+= '<div class="vb_control_content">';

		if (isset(settings.max) && isset(settings.range)) {
			if(escapeHTML(data)){
			}else{
				data='0';
			}
			html += ' <input type="range" class="vb_form_range" autocomplete="off" min="' + isset(settings.min) + '" max="' +isset(settings.max) + '"  step="' + isset(settings.step) + '" value="'+escapeHTML(data)+'" >';
		}
		 html+= '</div>';
		
		return html;
		
 	} 
    	 
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Color
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_color(data='',id='',settings='') {
   		return '<input class="vb-coloris vb-color" data-rgba="'+isset(settings.rgba)+'" type="text" name="' + id + '" id="vb_label_' + id + '" value="'+escapeHTML(data)+'" >';
   	} 
	
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Color
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_global_color(data='',id='',object_settings='') {
		var settings =Object.assign({}, object_settings);
		settings.options=vb_control_options.global_color;
 		var html  = '<select name="' + isset(id) + '"  placeholder="' + isset(settings.placeholder) + '" id="vb_label_' + id + '">';
 
  			if(isset(settings.options)){
			if (typeof settings.options === 'object') {
			jQuery.each(settings.options, function(select_key, select_text) {
 				html += '<option value="' + select_key + '" ' + (data === select_key ? ' selected' : '') + '>' + select_text + '</option>';
				
			});
			}
		}
		html += '</select>';
		return html;
   	} 
		
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Gradient Color
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_gradient_color(data='',id='',settings='') {
		
		var id_first = id + '[first]';
		var id_orientation = id + '[orientation]';
		var orientation_array={
			'' : '→', 
			'vertical' : '↓', 
			'diagonal' : '↘', 
			'diagonal-bottom' : '↗', 
			'radial' :'○', 
		};
   		var html = '<div class="vb_gradient_wrap" >';
			html+='<input class="vb-coloris vb-color" data-rgba="true" type="text" name="'+id_first+'" id="vb_label_' + id_first + '"  value="'+escapeHTML(data.first)+'" >';
			html+= '<div class="vb_gradient_color" >';
			if(isset(data)){
			jQuery.each(data, function (color_key,color_value) {
  				if(color_key!=='first' && color_key!=='orientation'){
					html+= $().vb_control_color_item(data[color_key],id,color_key);
				}
			});
			}
			
			html+= '</div>';
			html+='<a class="vb_color_add" color-id="'+id+'" ></a>';
			if(isset(settings.remove_orientation)){
			}else{
				html += '<select name="' + isset(id_orientation) + '"   id="vb_label_' + isset(id_orientation) + '">';
				jQuery.each(orientation_array, function(select_key, select_text) {
							html += '<option value="' + select_key + '"' + (data.orientation === select_key ? ' selected' : '') + '>' + select_text + '</option>';
				});
			 
			html += '</select>';
			}
			html+= '</div>';
				
	 return html;
  	} 
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Color Item
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_control_color_item = function(data='',id='',key='') {
		var color_name = id+'['+key+']';
 		var html='';
 			html+= '<div class="vb_color_item">';
			html+= '<input class="vb-coloris vb-color" data-rgba="true" type="text" name="'+color_name+'" value="'+escapeHTML(data)+'" >';
			html+= '<a class="vb_color_remove"></a>';
			html+= '</div>';	
  		return html;
	  
    };		 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Textarea
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_textarea(data='',id='',settings='') {
 		return '<textarea name="' + id + '" id="vb_label_' + id + '"  placeholder="' + isset(settings.placeholder) + '">'+escapeHTML(data)+'</textarea>';
 	}
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Code
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/  
	function control_code(data='',id='',settings='') {
 		var html  = '<div  class="vb_code_textarea" >';
				html +=	'<div class="vb_line_number"></div>';
				html +=	'<textarea name="' + id + '"  id="vb_label_' + id + '"   >'+escapeHTML(data)+'</textarea>';
			html += '</div>'; 
		return html; 
  	}
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Select
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_select(data='',id='',settings='') {
 		var html  = '<select name="' + isset(id) + '"  placeholder="' + isset(settings.placeholder) + '" id="vb_label_' + id + '">';
 
  			if(isset(settings.options)){
			if (typeof settings.options === 'object') {
			jQuery.each(settings.options, function(select_key, select_text) {
 				html += '<option value="' + select_key + '" ' + (data === select_key ? ' selected' : '') + '>' + select_text + '</option>';
				
			});
			}
			}
 			html += '</select>';
		return html;
  	 }
/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Size
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_size(data='',id='',object_settings='') {
		var settings =Object.assign({}, object_settings);
		var data_size =isset(data.size);
		var data_unit =isset(data.unit);
				var html  = '<div class="vb_number_wrap">';
				 html+= '<div class="vb_number">';

 		 html+= '<input type="number" name="' + id + '[size]" id="vb_label_' + id + '[size]" default-placeholder="' +  isset(settings.placeholder) + '" placeholder="' +  isset(settings.placeholder) + '"   value="'+escapeHTML(data_size)+'"  >';
 			html += '</div>';
		if( isset(settings.unit)){
			
			html += '<select name="' + isset(id) + '[unit]"  id="vb_label_' + id + '[unit]">';
  			if(isset(settings.unit)){
			jQuery.each(settings.unit, function(select_key,select_name) {
 				html += '<option value="' + select_key + '" ' + (data_unit === select_key ? ' selected' : '') + '>' + select_name + '</option>';
				
			});
			}
 			html += '</select>';
			
 		}
		html += '</div>';
		 html+= '<div class="vb_control_content">';
			
		var count=0;
		if(isset(settings.unit)){
		jQuery.each(settings.unit, function(select_key,select_name) {
			count++;
			var min,max,step,range;
	 
			if(isset(select_key)){
 				min =settings['min_'+select_key];
				max =settings['max_'+select_key];
				step =settings['step_'+select_key];
				range =settings['range_'+select_key];
			}else{
				min =settings['min'];
				max =settings['max'];
				step =settings['step'];
				range =settings['range'];	
			}
			
			if(range && max){
			
			var show=select_key ===isset(data['unit'])?'vb_show_range':'';
			if(isset(data['unit'])===''){
				show = count===1?'vb_show_range':'';
			}
 			html += ' <input type="range" class="vb_form_range '+show+' " range="'+select_key+'" autocomplete="off" min="' + isset(min) + '" max="' +isset(max) + '" step="' + isset(step) + '" value="'+escapeHTML(data_size)+'" >';
			}
		});
		}
		 html+= '</div>';
		
		return html;
		
 	} 
	 
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Checkbox
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_checkbox(data='',id='',settings='')  {
 		var html  = '<div class="vb_checkbox vb_checkbox_primary">';
				html +='<input type="checkbox" id="vb_label_' + id + '" name="' + id + '"  '+(data === '1' ? 'checked="checked"' : '')+'  value="' + data + '">';
			html +='<label for="vb_label_' + id + '"></label>';
 			html +='</div>';
		return html;
		
	} 	
	
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Checkbox
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_switcher(data = '', id = '', settings = '') {
	  let id_off = isset(settings.id_off) ? settings.id_off : '';
	  let id_on = isset(settings.id_on) ? settings.id_on : '1';
	  let off = isset(settings.name_off) ? settings.name_off : vb_text.no;
	  let on = isset(settings.name_on) ? settings.name_on : vb_text.yes;
	
	  let checked = data === id_on ? 'checked="checked"' : '';
	
	  let html = '<label for="vb_label_' + id + '" class="vb_control_switcher">';
	  html += '<input type="hidden" name="' + id + '" value="' + (data === id_on ? id_on : id_off) + '">';
	  html += '<input type="checkbox" id="vb_label_' + id + '" data-id-on="' + id_on + '" data-id-off="' + id_off + '" ' + checked + '>';
	  html += '<span class="vb_label_switch_off">' + off + '</span>';
	  html += '<span class="vb_label_switch_on">' + on + '</span>';
	  html += '</label>';
	
	  return html;
	}

	
	 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Radio
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_radio(data='',id='',settings='')  {
 		var html = '<ul class="vb_multi_control vb_radio_selected">';
		
 			if(isset(settings.options)){
			jQuery.each(settings.options, function(radio_key, radio_text) {
 				if(!isset(data)){
					data = isset(settings.default);
 				}
				var classes='';
 				if(isset(settings.none)===radio_key){ 
				  classes='vb_radio_label_none';
				}
				var checked = data === radio_key ? 'checked="checked"' : '';
				html += '<li>';
					html += '<input type="radio" class="'+classes+'" name="' + id + '" id="vb_label_' +  id + '_' + radio_key + '" value="' + radio_key + '" '+checked+' >';
               		html += '<label for="vb_label_' +  id + '_' + radio_key + '"  >' + radio_text + '</label>';
                html += '</li>';
				
			});
			}
		html += '</ul>';
		return html;
	}
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Radio Image
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_radio_image(data='',id='',settings='') {
 		var html = '<ul class="vb_multi_control vb_radio_selected">';
			if(isset(settings.options)){
			jQuery.each(settings.options, function(radio_key, radio_link) {
				
				var style='';
				var radio_id=radio_key;
				var radio_img=radio_link;
				var radio_name='';
				if (typeof radio_link === 'object') {
				radio_id = radio_link.id;
				radio_img = radio_link.img;
				radio_name = radio_link.name;
				}
				if(!isset(data)){
					data = isset(settings.default);
				}
				if(isset(settings.image_background)){
  					var style_css="--vb-radio-image:url('"+radio_img+"');";
  					style=' style="'+style_css+'"';
				}
				var checked = data === radio_id ? 'checked="checked"' : '';
                html += '<li '+style+'>';
					html += '<label>';
						html += '<input type="radio" name="' +  id + '" id="vb_label_' +  id + '_' + radio_id + '" value="' + radio_id + '"  '+checked+' >';
						html += '<img for="vb_label_' +  id + '_' + radio_id + '" src="' + radio_img + '"/>';
						if(isset(radio_name)){
						html += '<span>'+radio_name+'</span>';
						}
					html += '</label>';
				html += '</li>';
					
			});
			}
		html += '</ul>';
		return html;
 	}
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Radio
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_choose(data='',id='',settings='')  {
 		var html = '<ul class="vb_multi_control vb_control_choose vb_radio_selected">';
   			if(isset(settings.options)){
			jQuery.each(settings.options, function(radio_key, radio_icon) {
				if(!isset(data)){
					data = isset(settings.default);
				}
				var checked = data === radio_key ? 'checked="checked"' : '';
                html += '<li>';
					html += '<label>';
						html += '<input type="radio" name="' +  id + '" id="vb_label_' +  id + '_' + radio_key + '" value="' + radio_key + '"  '+checked+' >';
						html += '<i class="vb_icn_' + radio_icon + '" title="'+radio_icon+'"></i>';
					html += '</label>';
                html += '</li>';
					
			});
			}
			
		html += '</ul>';
		return html;
 	}
	
	 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Hover
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_hover(data='',id='',settings='')  {
			
		var count=1;
		var html = '<ul class="vb_multi_control vb_hover_selected">';
				 
			if(isset(settings.options)){
			jQuery.each(settings.options, function(radio_key, radio_text) {
				var active='';
				if(count===1){
					active='active';
				}
				count++;
				html += '<li  class="vb-input-hover" hover-id="'+radio_key+'" hover-active="'+active+'">';
 					html += '<label for="vb_label_' + isset(id) + '_' + radio_key + '">' + radio_text + '</label>';
				html += '</li>';
						
			});
			}
 		html += '</ul>';
		return html;
 	}
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				Control Radio
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_url(data='',id='',settings='')  {
		var html = '<div class="vb_control_url">';
			  html+= '<div class="vb_control_url_title">';
			html+=control_text(data['url'],id+'[url]',settings);
			if(isset(settings.options)){
			html+='<a class="vb_url_toggle  vb_icn_setting"></a>';
			}
 		 	 html+= '</div>';
			if(isset(settings.options)){
 		 	 html+= '<ul class="vb_control_url_content">';

 			if(isset(settings.options)){
			jQuery.each(settings.options, function( child_id,child_settings) {
						
					var child_id_id = id + '[' + isset(child_id) + ']';
					var	child_data=isset(data[isset(child_id)])? isset(data[isset(child_id)]):'';
					html +=$().vb_control(child_data,child_id_id,child_settings);
					
			});
			}
  				
		 	 html+= '</ul>';
			}
		 	 html+= '</div>';
			 
		
		
		
		return html;
 	}
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				 Control Image
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	function control_image(data='',id='',settings='')  {
		
		var html = '<a class="vb_control_add  vb_image_add">'+vb_text.upload+'</a>';
			var image_id='';
			var image_url='';
			if (typeof data === 'object') {
				image_id=vb_isset(data,'id');
				image_url=vb_isset(data,'url');
			}else{
				image_id=data;
  				if (image_id.includes('http')) {
				  image_url = image_id;
				}
			}
			html+= '<input type="hidden"  class="vb_input_image_id" name="' + id + '[id]" id="vb_label_' + id + '_id"    value="'+isset(image_id)+'"  />';
   			
			var has_image = isset(image_id) && isset(image_id) ? 'vb_has_image':'';
			
 			html+= '<div  class="vb_control_content">';
			html+= '<div  class="vb_image '+has_image+'  ">';
				if(isset(image_id)){
					 html +='<div class="vb_loading"></div>';	
 					html+= '<input type="hidden" class="vb_input_image_url" name="' + id + '[url]" id="vb_label_' + id + '[url]"  value="'+isset(image_url)+'"  />';
 					html+= '<img  src="'+isset(image_url)+'"  />';

				}
				html += '<a class="vb_control_remove vb_image_remove"></a>';		   
			html += '</div>';
			html += '</div>';
		return html;
		
	}
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				 Control Gallery
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_gallery(data='',id='',settings='')  {
		
		var html = '<a class="vb_control_add vb_gallery_add " >'+vb_text.addimage+'</a>';
			var has_gallery = isset(data) ? 'vb_has_gallery':'';
 			html+= '<div  class="vb_control_content">';
			
			html += '<div class="vb_gallery_list '+has_gallery+'"  gallery-id="'+id+'">';
			if(isset(data)){
				$.each(data, function(key, value) {
 				html +='<input  type="hidden" name="'+id+'['+key+']" 	value="'+value+'">'; 
				});
				 html +='<div class="vb_loading"></div>';	
				 html +='<div class="vb_gallery_id">'+$().vb_encode(data,'gl')+'</div>';	
			}
			
			html += '</div>';
			html += '</div>';
		return html;
		
 	}
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				 Control Icon
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_icon(data='',id='',settings='') { 
			   
		var html = '<a class="vb_control_add vb_icon_add ">'+vb_text.chooseicon+'</a>';
		
 			html+= '<div class="vb_options_data">'+$().vb_encode(isset(settings.recommended),'re')+'</div>';

		
			html+= '<input type="hidden" name="' + id+ '" id="vb_label_' + id + '"    value="'+escapeHTML(data)+'"  />';
			
			
			var has_gallery = isset(data) ? 'vb_has_icon':'';
 			html+= '<div  class="vb_control_content">';
			html+= '<div class="vb_icon '+has_gallery+'" >';
				html += '<a class="vb_control_remove vb_icon_remove"></a>';
				html += '<i class="'+data+'"></i>';
			html += '</div>';
			html += '</div>';
		 
		return html;
		
	}
	function control_fontfamily(data='',id='',settings='') { 
			   
	   		return '<input type="text" class="vb_fontfamily" name="' + id + '" id="vb_label_' + id + '"  placeholder="' +  isset(settings.placeholder) + '"  value="'+escapeHTML(data)+'" >';
			
  		
	}
	
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				 Control Editor
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	
	function control_editor(data='',id='',settings='')  {
		
		var new_key =  Math.floor(Math.random() * 9999999999);
		var html  = '<div  class="vb_control_editor"  editor-id="'+ new_key+'" >';
			html += '<textarea name="' + id + '" id="vb_label_' + new_key + '"  >'+escapeHTML(data)+'</textarea>';
			html += '</div>'; 
		return html; 
		
	} 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																				MultiCheck
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_multicheck(data='',id='',settings='') {
 		var html= '<div class="vb_dropdown">';
		
				html+= '<dt>';
					html+= '<a>';
						var style= isset(data)? 'style="display:none"':'';
						html+= '<div class="vb_hida" '+style+'>'+vb_text.select+'</div>';
						html+= '<p class="vb_multiSel">';
						
							if(isset(settings.options)){
							jQuery.each(settings.options, function(key, text) {
								var checkbox_id =id+'['+key+']';
									var	data_key=isset(data[key])?data[key]:'';
									if(data_key==='1'){
										html += ' <span checkbox-id="'+key +'">'+isset(text)+'</span>';
									}
									
							});
							}  
							
						html+= '</p>';
					html+= '</a>';
				html+= '</dt>';
			
				html+= '<dd>';
					html+= '<div class="vb_mutliSelect">';
					
						html += '<ul>';
						
						if(isset(settings.options)){
						jQuery.each(settings.options, function(key, text) {
 							var checkbox_id =id+'['+key+']';
 								var	data_key=isset(data[key])?data[key]:'';
 								html += '<li class="vb_checkbox vb_checkbox_primary" checkbox-id="'+key+'">';
									html += '<input type="checkbox" name="' + checkbox_id + '"   id="vb_label_'+checkbox_id+'"  '+(data_key === '1' ? 'checked="checked"' : '')+' value="'+data_key+'" />';
									html += '<label  checkbox-id="' + key + '"   for="vb_label_' + checkbox_id + '"   >'+isset(text)+'</label>';
								html += '</li>';
								
						});
						} 
						
						html += '</ul>';
					html += '</div>';
				
				html += '</dd>';
 
			html += '</div>';
		return html;
	}  
  
    /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																			Mutli_Options
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
      function control_multi_options(data='',id='',settings='') {
  		var html  = '<ul class="vb_multi_control" >';
		
 			if(isset(settings.options)){
			jQuery.each(settings.options, function( child_id,child_settings) {
				var child_id_id = id + '[' + isset(child_id) + ']';
 			
				html += '<li class="vb_control '+ isset(control_class(data,child_settings))+'"   control-id="'+ child_id_id +'" control-type="'+ isset(child_settings.type) +'"  '+ isset(control_attr(child_settings))+' '+ isset(control_style(child_settings))+' >';
				
				
				
				if(isset(settings.placeholder)){
				jQuery.each(settings.placeholder, function( placeholder_id,placeholder_settings) {
					
					if(!isset(child_settings.placeholder)){
						if(child_id===placeholder_id){
						child_settings.placeholder=placeholder_settings;
						}
					} 
					
				});
				}				
				
				
				
 				html += control_value(data,child_settings);
 		 
			
					html += $().vb_control_fold(child_settings,'child_or_fold');
					html += $().vb_control_fold(child_settings,'child_or_unfold');
					html += $().vb_control_fold(child_settings,'child_and_fold');
					html += $().vb_control_fold(child_settings,'child_and_unfold');	
							
				
					if (isset(child_settings.name)) {
						html += '<label for="vb_label_' + child_id_id + '">' + isset(child_settings.name) + '</label>';
					}
				 
					 	
				var	child_data=isset(data[isset(child_id)])? isset(data[isset(child_id)]):'';

				html += control_type(child_data,child_id_id,child_settings);
					
			 	
				html +='</li>';
					
 			});
			}
			
		html +='</ul>';
		return html;
		
	}
	
    /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																			Control Popover
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_popover(data='',id='',settings='') {
		
		var	classes=isset(data)? ' vb_popover_show_reset ':'';
		 			
		var	html='<div class="vb_popover_button">';
 			html+='<a class="vb_popover_toggle vb_control_btn vb_icn_options '+classes+'"></a>';
			html+='<a class="vb_popover_reset vb_control_btn vb_icn_prev"></a>';
			html+= '<div class="vb_options_data">'+$().vb_encode(isset(settings.options),'op')+'</div>';

		html+='</div>';
		html+=control_popover_list(data,id,settings);
  		 
		return html;
    }	
    /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																			Control Popover List
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_popover_list(data='',id='',settings='') {
				
 		var html='';
		html += '<div class="vb_control_content">';
		if(isset(data)){
			html+=$().vb_control_popover_content(data,id,settings);
 		}
  		html +='</div>';
		return html;
	}	
	
	$.fn.vb_control_popover_content = function(data='',id='',settings='') {

   		var html ='<div class="vb_popover_content" >';
 
   		if(isset(settings.options)){
		jQuery.each(settings.options, function( child_id,child_settings) {
 				var child_id_id = id + '[' + isset(child_id) + ']';
  				var	child_data=isset(data[isset(child_id)])? isset(data[isset(child_id)]):'';
 				html +=$().vb_control(child_data,child_id_id,child_settings);
				
		});
		} 
			
		html +='</div>';
		return html;

	}
    /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																			Control Tabs 
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_tab(data='',id='',settings='') {
 		 var html= '<a class="vb_tab_add vb_control_add ">'+vb_text.additem+'</a>';
 		html+= '<div class="vb_options_data">'+$().vb_encode(isset(settings.options),'op')+'</div>';
 			html+=control_tab_list(data,id,settings);
	 
		return html;
	}
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																			Control Tab List  
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	function control_tab_list(data = '', id = '', settings = '') {
 		var html = '';
		html += '<div class="vb_control_content">';
			$.each(data, function(key, value) {
					html+=$().vb_control_tab_item(value, id, key, settings);
			});
		html += '</div>';
		return html;
	}
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																			Control Tab Item  
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_control_tab_item = function(data='',id='',settings='') {
			
 		var html = '';
 		html+= '<li class="vb_tab_item" tab-key="'+ id+'">';
			html+= '<ul class="vb_tab_content" >';
 				 
 				html+=control_multi_options(data,id,settings);
 			 
			html+='</ul>';
 
 			html+='<a class="vb_tab_duplicate vb_icn_duplicate" Title="'+vb_text.duplicate+'"></a>';
 			html+='<a class="vb_tab_remove vb_icn_remove" Title="'+vb_text.remove+'"></a>';
 		html +='</li>';
		return html;
	};	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																			Control List
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_list(data='',id='',settings='') {
 		var html= '';
 		html+= '<a class="vb_list_add vb_control_add ">'+vb_text.additem+'</a>';
 		
 		html+= '<div class="vb_options_data" data-preview="'+isset(settings.preview_title)+'">'+$().vb_encode(settings.options,'op')+'</div>';
 			html+=control_list_list(data,id,settings);
		 
 		return html;
	}
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																			Control List List
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function control_list_list(data = '', id = '', settings = '') {
  		var html = '';

 		html += '<div class="vb_control_content">';
			$.each(data, function(child_id, value) {
				var child_id_id = id + '[' + isset(child_id) + ']';
 				html+=$().vb_control_list_item(value, child_id_id, settings);
			});
		html += '</div>';
		return html;
	}
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																			Control List Item
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_control_list_item = function(data='',id='',settings='',active='' ) {
   		var html ='';
   		html+='<div class="vb_list_item '+active+'" list-key="'+id+'">';
		
			html+='<div class="vb_list_title">';
				html+='<span></span>';
				html+='<a class="vb_list_duplicate vb_icn_duplicate" Title="'+vb_text.duplicate+'"></a>';				
				html+='<a class="vb_list_remove vb_icn_remove" Title="'+vb_text.remove+'"></a>';
				html+='<a class="vb_list_toggle vb_icn_bottom" Title="'+vb_text.toggle+'"></a>';
				
 			html+= '</div>';
 
			html+= '<div class="vb_list_content" >';
 			if(isset(settings.options)){
			jQuery.each(settings.options, function( child_id,child_settings) {
				var child_id_id = id + '[' + isset(child_id) + ']';
 				var	child_data=isset(data[isset(child_id)])? isset(data[isset(child_id)]):'';

					html +=$().vb_control(child_data,child_id_id,child_settings);
					
				});
			}
			
			html +='</div>';
			html +='</div>'; 
		
		return html;
		
     };	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																			Control Multi Control
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
  	function control_multi_control(data='',id='',settings='') {
 		var html='';
		if(isset(settings.options)){
		jQuery.each(settings.options, function( child_id,child_settings) {
 				var child_id_id = id + '[' + isset(child_id) + ']';
  				var	child_data=isset(data[isset(child_id)])? isset(data[isset(child_id)]):'';
 				html +=$().vb_control(child_data,child_id_id,child_settings);
				
		});
		}
 		return html;
     }	
	  
})(jQuery);