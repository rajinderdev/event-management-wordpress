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
																				 Context Menu
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_contextmenu = function($this,event) {
		if ($(event.target).closest("#vb_contextmenu").length > 0) {
			return;
		}
		$this.find("#vb_contextmenu").remove();

		var menu_item ={};
		 var  key = 'content';
		var  column_key = '';
		var  closed = '';
		
		if($(this).is('.vb_content')){
			key = $(this).attr('data-key');
  		}
 		if($(this).is('.vb_element')){
			key = $(this).attr('data-key'); 
			if( $(this).hasClass('vb_element_closed')){
				closed='vb_contextmenu_closed';
			}
   		}
	 	 
		if($(this).is('.vb_column')){
			 key = $(this).vb_get_key();
			 column_key = $(this).attr('data-column');
  		}
		if($(this).is('.vb_content_preview')){
			 key = $(this).vb_content_key();
  		}
		if($(this).is('.vb_element_preview')){
			 key = $(this).vb_key();
  		}
		if($(this).is('.vb_column_preview')){
			 key = $(this).vb_get_frontend_key();
			 column_key = $(this).vb_column_key();
  		}		
  	 
	 if($(this).is('.vb_element_additives_column')){
 			 key = $(this).vb_get_frontend_key();
			 column_key = $(this).attr('data-column');
   		}		
  	 
	 
	 	if(key==='content' ||  key==='desktop' || key==='mobile'){
			menu_item['element_add'] =  vb_text.addelement;
 			menu_item['duplicate'] = vb_text.duplicate+' '+vb_text.allcontent;
			menu_item['copy'] = vb_text.copy+' '+vb_text.allcontent;
			menu_item['paste'] = vb_text.paste;
 			menu_item['template_save'] = vb_text.saveintemplate+' '+vb_text.allcontent;
 			menu_item['template_add'] = vb_text.addtemplate;
			menu_item['export'] = vb_text.export+' '+vb_text.allcontent;
 			menu_item['import'] = vb_text.import;
  			menu_item['remove'] =  vb_text.vb_delete+' '+vb_text.allcontent;
		
		}else{
			if(isset(column_key)){
 				menu_item['element_add'] =  vb_text.addelement;
				menu_item['paste'] = vb_text.paste;
 				menu_item['template_add'] = vb_text.addtemplate;
 				menu_item['import'] = vb_text.import;
				
			}else{
				var id= $('.vb_element[data-key='+key+']').attr('data-id');
		
				if (vb_element_options && typeof vb_element_options[id] ){
					var  element_options_id= vb_element_options[id];
				}else{
					var element_options_id={};
				}
				
				menu_item['options'] =    element_options_id.name+' '+vb_text.options;
				
				if (isset(element_options_id.container)) {
				menu_item['element_add'] =  vb_text.addelement;
				}
				menu_item['duplicate'] = vb_text.duplicate;
				menu_item['copy'] = vb_text.copy;
				
 					menu_item['paste'] = vb_text.paste;
				 
				menu_item['template_save'] = vb_text.saveintemplate;
 				menu_item['template_add'] = vb_text.addtemplate;
 				menu_item['export'] = vb_text.export;
 				 menu_item['import'] = vb_text.import;
 				menu_item['remove'] =  vb_text.vb_delete;
				if (isset(element_options_id.container)) {
				menu_item['toggle'] =  vb_text.toggle;
				}
 			}
		} 
 			 
 		var menuHeight=10;
		
		var menu_column = isset(column_key) ? 'menu-column="'+column_key+'"':'';
 		var contentmenu = '<div id="vb_contextmenu" class="'+closed+'" menu-key="'+key+'" '+menu_column+'>';
		$.each(menu_item, function (action, name) {
			var border_top='';
			if(action==='copy'|| action==='remove' || action==='template_save' || action==='export'){
				border_top='vb_contextmenu_border_top';
				menuHeight = menuHeight+40;
			}else{
				menuHeight = menuHeight+30;
			}
			contentmenu += '<div class="vb_contextmenu_item vb_icn_'+action+' '+border_top+'"  menu-action="'+action+'">'+name+'</div>';
		});
		contentmenu+= '</div>';
	 	var allmenu =$(contentmenu);
		var menuWidth = 240;
		var menuLeft = Math.min(event.pageX, $this.width() - menuWidth);
		var menuTop = Math.min(event.pageY, $this.height() - menuHeight);
		if (menuTop + menuHeight >  $this.height()) {
			menuTop =  $this.height() - menuHeight;
		}
		allmenu.css({
			'left': menuLeft + 'px',
			'top': menuTop + 'px',
			'width': menuWidth + 'px',
			'height': menuHeight + 'px',
		});
		$this.find('body').append(allmenu);
		event.stopPropagation();
 			 
 	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																					 Context Menu Action
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 		 
	$.fn.vb_contextmenu_action = function() {
		var $this = $(this);
		$(this).on('click','.vb_contextmenu_item' ,function(event) {
			event.preventDefault();
			var key = $(this).parent().attr('menu-key');
			var column_key = isset($(this).parent().attr('menu-column'));
			var action = $(this).attr('menu-action');
 			if(action==='options'){
				$().vb_element_options(key);
				
			}else if(action==='element_add'){
				$().vb_element_add(key,column_key);
				
			}else if(action==='duplicate'){
  				 $().vb_element_duplicate(key);
				 
			}else if(action==='copy'){
  				$().vb_element_copy(key);
				 
			}else if(action==='paste'){
  				$().vb_element_paste(key,column_key);
					 
			}else if(action==='template_save'){
  					$().vb_template('save',key);
					
			}else if(action==='template_add'){
  				 $().vb_template('add',key);
				 
			}else if(action==='export'){
  				 $().vb_element_export(key);
				 
			}else if(action==='import'){
  				 $().vb_element_import(key,column_key);
					 
			}else if(action==='remove'){
  				 $().vb_element_remove(key);
				 
			}else if(action==='toggle'){
  				 $().vb_element_toggle(key);
			}
 				 
			$this.find('#vb_contextmenu').remove();
			event.stopPropagation();
		 
		}); 
					
		$(document).on("keyup click keydown", function() {
			
			$(document).find('#vb_contextmenu').remove();
		}); 
		if($().vb_preview){
			$().vb_preview().on("keyup click keydown", function() {
				$().vb_preview().find('#vb_contextmenu').remove();
			}); 
		}
			 
	};
 	$.fn.vb_contextmenu_remove = function() {
  			$(document).find('#vb_contextmenu').remove();
 			if($().vb_preview){
 				$().vb_preview().find('#vb_contextmenu').remove();
			}
 	};

})(jQuery);