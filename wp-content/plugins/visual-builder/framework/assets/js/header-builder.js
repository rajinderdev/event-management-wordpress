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
																				Header Builder
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_header_builder= function($builder='') {
		
		var $elements =  $().vb_decode($builder,'el');
		var $html = '';
 		$html += '<div class="vb_builder vb_header">';
		$html += '<ul class="vb_builder_heading">';
 			$html += $().vb_builder_add_element();
			$html += $().vb_builder_frontend_editor();
			$html += $().vb_builder_backend_editor();
			$html += $().vb_builder_element_global($elements);
			$html += $().vb_builder_template();
			$html += $().vb_builder_import();
			$html += $().vb_builder_export();
			$html += $().vb_builder_desktop();
			$html += $().vb_builder_mobile();
			$html += $().vb_builder_save();
			$html += $().vb_builder_back();
			$html += $().vb_builder_view();
		$html += '</ul>';
	
		$html += '<div class="vb_builder_wrap">';
		
			$html += '<div class="vb_builder_content_wrap">';
			$html += '<div class="vb_builder_content">';
		
			$html += '<div class="vb_content" data-key="desktop">';
				$html += '<ul class="vb_element_list vb_sortable_list">';
		 
				if ($elements && $elements.desktop && $elements.desktop.element) {
				   $html += $().vb_element_list($elements.desktop.element);
				}
				$html += '</ul>';
		
				$html += '<div class="vb_element_additives">';
				$html += '<a class="vb_element_add vb_icn_add" title="'+vb_text.addelement+'"></a>';
				$html += '<a class="vb_column_add vb_icn_column" title="'+vb_text.column+'" library-id="column" library-type="container"></a>';
				$html += '<a class="vb_element_contextmenu vb_icn_contextmenu" title="'+vb_text.settings+'"></a>';
				$html += '</div>';  
			$html += '</div>'; 
			
			$html += '<div class="vb_content" data-key="mobile">';
				$html += '<ul class="vb_element_list vb_sortable_list">';
		 
				if ($elements && $elements.mobile && $elements.mobile.element) {
				   $html += $().vb_element_list($elements.mobile.element);
				}
				$html += '</ul>';
		
				$html += '<div class="vb_element_additives">';
				$html += '<a class="vb_element_add vb_icn_add" title="'+vb_text.addelement+'"></a>';
				$html += '<a class="vb_column_add vb_icn_column" title="'+vb_text.column+'" library-id="column" library-type="container"></a>';
				$html += '<a class="vb_element_contextmenu vb_icn_contextmenu" title="'+vb_text.settings+'"></a>';
				$html += '</div>';  
			$html += '</div>'; 
			
			
			$html += '</div>'; 
			$html += '</div>'; 
		 
	 
		 
		if($().vb_frontend){
			var $post='p';
			if(vb.post_type==='page'){
				var $post='page_id';
			}
			$html += '<div class="vb_preview_wrap">';
			$html += '<div class="vb_preview_resizable">';
			$html += '<div class="vb_preview_content">';
			$html += '<iframe class="vb_preview" src="'+vb.home_url+'?'+$post+'='+vb.post_id+'&post_type='+vb.post_type+'&vb_preview=true"></iframe>';
			$html += '</div></div></div>';
		} else {
			$html += '<textarea name="vb_builder" id="vb_builder_data">'+vb_empty( $builder )+'</textarea>';
		}
		
		$html += '</div>'; 
		$html += '</div>'; 

	   return $html;
	}; 
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			 Builder Element Global
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_builder_element_global= function($elements=[]) {
		
 		if ( typeof vb_element_options){
			var $vb_element_options=vb_element_options;
		}else{
			var $vb_element_options={};
		}
		
		var $html='';
		$.each($vb_element_options, function($id, $properties) {
			var $type = vb_empty($properties, 'type');
			if($type=='settings' && $().vb_frontend){ 

				$elements = $elements || {}; 
			
					if (typeof $elements[$id] === 'undefined') {
						$elements[$id] = {};
						$elements[$id]['data'] = '';
					}
			
					$elements[$id]['id'] = $id;
					$elements[$id]['type'] = $type;
		
				  $html+= $().vb_element(vb_empty($id), vb_empty($elements, vb_empty($id)));
			}
			
			if ($type === 'options') {
				$elements = $elements || {}; 
		
				if (typeof $elements[$id] === 'undefined') {
					$elements[$id] = {};
					$elements[$id]['data'] = $().vb_element_default($id);
				}
		
				$elements[$id]['id'] = $id;
				$elements[$id]['type'] = $type;
		
				  $html+= $().vb_element(vb_empty($id), vb_empty($elements, vb_empty($id)));
			}
		});

		return $html;
	}
 
 	 
})(jQuery);