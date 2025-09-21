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
																		 Element Duplicate 
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$.fn.vb_element_duplicate= function(key='') {

  		var element,frontend_element,duplicate,frontend_duplicate;
 		if(key==='content' || key==='desktop' || key==='mobile'){
			element = $('.vb_content[data-key="'+key+'"] > .vb_element_list').first();
 			duplicate = element.clone();
			if($().vb_frontend){
				frontend_element = $().vb_frontend().find('.vb_container_preview').first();
				frontend_duplicate = frontend_element.clone();
			}
		} else{
 			element =  $('.vb_element[data-key="'+key+'"]');
   			duplicate = element.clone();
			if($().vb_frontend){
 				 frontend_element = $().vb_frontend().find('.vb_element_preview.vb-el-'+key);
				 frontend_duplicate = frontend_element.clone();
    		}
  			var old_key = duplicate.attr('data-key');
			var new_key = 'k'+$().vb_rand_key();
			duplicate.attr('data-key',new_key);
			if($().vb_frontend){
			if(frontend_duplicate.is('.vb-el-'+old_key)){
			frontend_duplicate.removeClass('vb-el-'+old_key).addClass('vb-el-'+new_key).html(function(_, html) {
				return html.replace(new RegExp('\\b' + old_key + '\\b', 'g'), new_key);
				
			});
			}
			}
		}
		duplicate.find('.vb_element').each(function() {
			var old_key = $(this).attr('data-key');
			var new_key = 'k'+$().vb_rand_key();
			$(this).attr('data-key',new_key);
			if($().vb_frontend){
 			frontend_duplicate.find('.vb-el-'+old_key).removeClass('vb-el-'+old_key).addClass('vb-el-'+new_key).html(function(_, html) {
						return html.replace(new RegExp('\\b' + old_key + '\\b', 'g'), new_key);
			});
			}
		});
		duplicate.find('.vb_element_active').removeClass('vb_element_active');
 
		duplicate.removeClass('vb_element_active');
 		if($().vb_frontend){
			frontend_duplicate.find('.vb_element_active').removeClass('vb_element_active').find('.vb_element_cover').remove();
			frontend_duplicate.removeClass('vb_element_active').find('.vb_element_cover').remove();
		}
		if(key==='content'  || key==='desktop' || key==='mobile'){
			element.append(duplicate.html());
			if($().vb_frontend){
				frontend_element.append(frontend_duplicate.html());
				var massage ={'massage':'triggerChange','element':'.vb_wrapper_preview'};
				$('.vb_preview')[0].contentWindow.postMessage(massage, '*');
 
			}
		}else{
			 element.after(duplicate);
			if($().vb_frontend){
				frontend_element.after(frontend_duplicate);
					var massage ={'massage':'triggerChange','element':'.vb-el-'+ new_key};
				$('.vb_preview')[0].contentWindow.postMessage(massage, '*');
 
			}
		}
		if($().vb_preview_deactive){
 		$().vb_preview_deactive(); 
		}		
		$().vb_output_online();
		$().vb_element_sortable();
		$().vb_element_preview();
		 
 	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			 Element Copy
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	$.fn.vb_element_copy = function(key='') {
		var elements = '';
 		if(key==='content' ||key==='desktop' || key==='mobile'){
			elements=  $('.vb_content[data-key="'+key+'"] > .vb_element_list > .vb_element').vb_output(true);
  		 	
		} else if( $('.vb_element[data-key="'+key+'"]').length){
 			elements=  $('.vb_element[data-key="'+key+'"]').vb_output(true);	
		}
   		localStorage.setItem('visualbuilder',elements);
	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			 Element Paste
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_element_paste = function(key='',column_key='') {
 			
		$().vb_deactive_all_options();	
 		var elements = localStorage.getItem('visualbuilder');
 		if(isset(elements)){
			$('.vb_options:not(.vb_options_static)').remove();
			$('.vb_builder').find('.vb_element_active').removeClass('vb_element_active');
			if($().vb_preview_deactive){
			$().vb_preview_deactive(); 
			}
 			elements = $().vb_decode(elements,'el');
			elements= $().vb_element_change_key(elements);
  			$().vb_element_drop(key,column_key,'',elements);
			if($().vb_frontend_element_drop){
				$().vb_frontend_element_drop(key,column_key,'',elements);
			}
		}
	};
		 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			 Export
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
  	$.fn.vb_element_export = function(key='') {
		var elements= '';
		
 		if(key==='content' ||key==='desktop' || key==='mobile'){
			elements=  $('.vb_content[data-key="'+key+'"] > .vb_element_list > .vb_element').vb_output(true);
		  
 		}else if(key==='wrapper'){
			elements=  $('.vb_builder_content .vb_content,.vb_builder_heading .vb_element').vb_output(true);
			
		} else if( $('.vb_element[data-key="'+key+'"]').length){
 			elements=  $('.vb_element[data-key="'+key+'"]').vb_output(true);	
					
		}else if(key ==='admin'){
 			elements=  $().vb_encode($('.vb_options').serializeJSON(),'dt');
		}
		$('.vb_builder_wrap').vb_options({
			id: 'export',
			class: 'vb_export_wrap',
			key: 'export',
			close:true,
			name: vb_text.export,
			content: function(classes, settings) {
				var html = '<p>' + vb_text.export_json + '</p>';
					html += '<textarea>'+elements+'</textarea>';
				return html;
					
			},
		});
 	}
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			 Element Export
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on('click', ".vb_export", function(event) {
		event.preventDefault();
		var key = 'wrapper';
		if($('.vb_panel').hasClass('vb_admin')){
			key = 'admin';
		}
 		$().vb_element_export(key);
		event.stopPropagation();
	});
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			 Import
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_element_import = function(key='',column_key='') { 
		$('.vb_builder_wrap').vb_options({
			id: 'import',
			class: 'vb_import_wrap',
			key: key,
			column:column_key,
			close:true,
			name: vb_text.import,
			content: function(classes, settings) {
				var html = '<p>' + vb_text.import_json + '</p>';
					html +='<textarea id="vb_header_import" name="header_import"></textarea>';
				return html;
			 },
			bottom: function(classes, settings) {
 				var html = '<a class="vb_btn vb_options_cancel">' + vb_text.cancel + '</a>';
					html+='<a class="vb_btn vb_code_import">' + vb_text.vb_import + '</a>';
				return html;
			 } 
		});
	}
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			 Import
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function vb_import(key='',column_key='',data) {
   		if(key==='admin'){
			$().vb_option_full_width_reload(data);
		}else{
 		$('[data-key="import"] .vb_options_scroll').vb_mouse_wait_start();
 		var elements = $().vb_decode(data,'el');
		
	  
 		elements= $().vb_element_change_key(elements);
  		$().vb_element_drop(key,column_key,'',elements);
		
 		if($().vb_frontend_element_drop){
			$().vb_frontend_element_drop(key,column_key,'',elements);
		}
		}
		$().vb_deactive_all_options();
		
 	}
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			 Code Import
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on('click', ".vb_code_import", function(event) {
		event.preventDefault();
		var key= $(this).parents('.vb_import_wrap').attr('data-key');
  		var column_key= isset($(this).parents('.vb_import_wrap').attr('data-column'));
		var data=$('#vb_header_import').val();
		if(key==='wrapper'){
 			$('body').vb_confirm({
			classes: 'vb_import_template',
			message: vb_text.override,
			text_yes: vb_text.apply,
			text_no: vb_text.dontapply,
  			yes:  function() {
				vb_import('all_content','',data);
			},no:  function() {
   				vb_import('wrapper','',data);
			}
			});
		}else{
			
			vb_import(key,column_key,data);
		}		 
		event.stopPropagation();
 	}); 
 		
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			 Header Import
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on('click', ".vb_import", function(event) {
		event.preventDefault();
		var key = 'wrapper';
		if($('.vb_panel').hasClass('vb_admin')){
			key = 'admin';
		}
		$().vb_element_import(key);
		event.stopPropagation();
	});
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Close
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
		
	$(document).on('click', '.vb_options.vb_export_wrap .vb_options_close,.vb_options.vb_import_wrap .vb_options_close,.vb_options.vb_import_wrap  .vb_options_cancel', function(event) {
		event.preventDefault();
  		$(this).vb_deactive_options();
		event.stopPropagation();
  	 });	
	
	

})(jQuery);