(function($, undefined) {
    "use strict";
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Element Options  
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	 
 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				Element Options Tabs
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 
	$.fn.vb_menu_depth = function() {
		var maxDepth = 0;
	
		this.each(function() {
			var classes = $(this).attr('class') || '';
			var match = classes.match(/\bmenu-item-depth--?(\d+)\b/);
	
			if (match && match[1]) {
				var depth = parseInt(match[1], 10);
				if (depth > maxDepth) {
					maxDepth = depth;
				}
			}
		});
	
		return maxDepth;
	};
		
	  
    $(document).ready(function () {

         function addMegaMenuButton() {
            $('.menu-item-bar').each(function () {
                if (!$(this).find('.vb-menu-options').length) {
                    const $type = $(this).find('.item-type');
                    if ($type.length) {
                        $('<span class="vb-menu-options vb_icn_setting">'+vb_text.advancedsettings+'</span>').insertAfter($type);
                    }
                }
            });
        }

         addMegaMenuButton();
         $(document).ajaxComplete(function (event, xhr, settings) {
            if (settings.data && settings.data.includes('action=add-menu-item')) {
                setTimeout(addMegaMenuButton, 50);
            }
        });
		
			
		$(document).on('click', '.vb-menu-options', function(event) {
 			event.preventDefault();
			$().vb_font_picker_remove();
			var $menu =$(this).parents('.menu-item').first();
			var $menu_id =$menu.attr('id');
  			$('.vb_options:not(.vb_options_static)').remove();
 			var el = $('#vb-'+$menu_id).first();
 			var name = $menu.find('.menu-item-title').text();
 			var id = el.attr('data-id');
			var key = el.attr('data-key');
 			var data = el.find('textarea');
 			var builder_wrap =$menu.find('.vb_builder_wrap').first();
			var depth = $menu.vb_menu_depth();
     
			if ( typeof vb_menu_options[id]  !== 'undefined'){
				var vb_menu_options_id=vb_menu_options[id];
			}else{
				var vb_menu_options_id={};
			}
			var  options_class='';
			 if($menu.hasClass('menu-item-edit-inactive')){
				$(this).nextAll('.item-edit').trigger('click');
			 }
 
  			builder_wrap.vb_options({
				name: name,
				id: id,
				key: key,
				data: vb_isset(data),
				type: depth,
				close:true,
				class:' vb_options_element',
				option:$().vb_total_control( $().vb_total_control(vb_menu_options_id['options'])) ,
				tabs: $.fn.element_options_tabs,
				content: $.fn.element_options_content,
 				bottom: function(classes, settings) {
					var html = '<a class="vb_btn vb_options_cancel">' + vb_text.cancel + '</a>';
						html+='<a class="vb_btn vb_menu_update">' + vb_text.updatechanges + '</a>';
					return html;
				 } 

			}); 
			event.stopPropagation();
	});	
	
	$(document).on('click', '.vb_menu_update', function(event) {
		event.preventDefault();
 	 
		var $options = $(this).parents('.vb_options').vb_serializeFormToObject();
			
  		var data =  $().vb_encode($options,'dt');
		var key =$(this).parents('.vb_options').attr('data-key');
 		
		$('.vb_menu_panel[data-key=' + key + ']').find('textarea').first().html('').append(data);
		if(vb_empty(data) !==''){
			$('.vb_menu_panel[data-key=' + key + ']').find('textarea').first().addClass('vb-menu-has-data');
		}else{
			$('.vb_menu_panel[data-key=' + key + ']').find('textarea').first().removeClass('vb-menu-has-data');
		}
		
		$().vb_element_close();

		event.stopPropagation();
	});
		
    });

})(jQuery);
