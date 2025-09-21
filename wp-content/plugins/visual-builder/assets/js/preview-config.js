(function($, undefined) {
 'use strict';
	 /*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	 
																	Config List
	 
	*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$.fn.vb_config_list = function($object_element={}) {
		var $element =Object.assign({}, $object_element);
		var html ='';
		jQuery.each( $element.element, function($key, $value) {
			var $args = {
				'key': vb_isset($key),
				'id': vb_isset($value.id),
				'type': vb_isset($value.type),
				'data': vb_isset($().vb_decode(vb_isset($value.data), 'dt')),
				'element': vb_isset($value.element),
				'wrapper': vb_isset($element.wrapper),
				'inline': vb_isset($element.inline),
				'custom_class': vb_isset($element.custom_class),
				'container_class': vb_isset($element.container_class),
				'column_class': vb_isset($element.column_class)
				
				 
			};
			html+=$().vb_config_item($args);
		});
		 
		return html;
	}; 
	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	 
																	Config Item
	 
	*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
  	$.fn.vb_config_item =  function($object_args={}) {
		var $args =Object.assign({}, $object_args);
 
 		var $id = $args.id || '';
		var $custom_class = $args.custom_class || '';
		var $key = $args.key || '';
 		var $class= typeof  vb_preview_element_class[$id]=== 'function' && vb_isset(vb_preview_element_class[$id])  ?vb_preview_element_class[$id]($args ):'';
		var $element_class= typeof  vb_preview_element_class['element']=== 'function' && vb_isset(vb_preview_element_class['element'])  ?vb_preview_element_class['element']($args ):'';
		
 		var $classes = [
			'vb-el-' + $key,
			'vb-element-' + $id,
			$.isArray($class) ? $class.join(' ') : '',
			$.isArray($element_class) ? $element_class.join(' ') : '',
			$custom_class
		];
		var html= '<aside class="'+$classes.join(' ')+'"   >';
		if(vb_isset(vb_preview_element[$id])){ 
			html+=vb_preview_element[$id]($args);
		}
			 
		var css ={};
				 
		css['css']='';
		css['tablet_css']='';
		css['moible_css']='';
				 
				 
		if(typeof  vb_preview_element_css[$id]=== 'function'){
 			$args['responsive']='';
			var item_css= vb_preview_element_css[$id]($args);
			if(vb_isset(item_css)){
				css['css']+= vb_isset(item_css);
			}
			$args['responsive']='_tablet';
			var tablet_item_css= vb_preview_element_css[$id]($args);
			if(vb_isset( tablet_item_css)){
				css['tablet_css']+= vb_isset(tablet_item_css);
			}
						
			$args['responsive']='_mobile';
			var mobile_item_css= vb_preview_element_css[$id]($args);
			if(vb_isset( mobile_item_css)){
				css['mobile_css']+=vb_isset(mobile_item_css);
			}	
		}
 
		if(typeof  vb_preview_element_css['element']=== 'function'){
			$args['responsive']='';
			var element_item_css= vb_preview_element_css['element']($args);
			if(vb_isset(element_item_css)){
				css['css']+= vb_isset(element_item_css);
			}
						
			$args['responsive']='_tablet';
			var tablet_element_item_css= vb_preview_element_css['element']($args);
			if(vb_isset( tablet_element_item_css)){
				css['tablet_css']+= vb_isset(tablet_element_item_css);
			}
						
			$args['responsive']='_mobile';
			var mobile_element_item_css= vb_preview_element_css['element']($args);
			if(vb_isset( mobile_element_item_css)){
				css['mobile_css']+=vb_isset(mobile_element_item_css);
			}	
		} 
       	html+='<style class="vb_preview_css" type="text/css">';
			if(vb_isset( css.css)){
				css.css = css.css.replace(/undefined/g, '');
 				html+= css.css;
			}
			if(vb_isset( css.tablet_css)){
				css.tablet_css = css.tablet_css.replace(/undefined/g, '');

				html+= '@media (max-width: 1024px)   {'+vb_isset(css.tablet_css)+'}';
			}
			if(vb_isset(css.mobile_css)){
				css.mobile_css = css.mobile_css.replace(/undefined/g, '');
 			   html+= '@media (max-width: 767px)  {'+vb_isset(css.mobile_css)+'}';
			}  
		html+='</style>';
		 
		html+='<div class="vb_preview_style">';
		
		if(typeof vb_preview_element_style[$id]=== 'function'){
 			var item_style= vb_preview_element_style[$id]($args);
			if(vb_isset(item_style)){
 			$.each(item_style, function(id, href) {
				 html+="<link rel='stylesheet' id='"+id+"-css' href='"+href+"' media='all' />";
			});
			}		
		 }
		html+='</div>';
	 
		html+='</aside>';
		return html;
	};


})(jQuery);