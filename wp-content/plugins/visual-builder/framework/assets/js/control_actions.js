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
	Number
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
  
	 
	$(document).on('input change click', '.vb_control input[type="number"]', function() {
 		var value = $(this).val();
		var $this=$(this);
   		$this.parents('.vb_control').first().find('[type="range"]').val(value).attr('value', value);
 	});
	
  	
  	$(document).on('input change click', '.vb_control input[type="range"]', function() {
 		var value = $(this).val();
		var $this=$(this);
   		$this.parents('.vb_control').first().find('[type="number"]').val(value).attr('value', value);
 	});
	
	$(document).on('input change click', '.vb_control[control-type="size"] select', function() {
 		var value = $(this).val();
		$(this).parents('.vb_control').first().find('.vb_show_range').removeClass('vb_show_range');
		$(this).parents('.vb_control').first().find('[range="'+value+'"]').addClass('vb_show_range');
	});
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	gradient color
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on('click','.vb_color_add', function() {
		 event.preventDefault();
		var color_id = $(this).attr('color-id');
		var color_key =  'c'+$().vb_rand_key();
  		$(this).parent().find('.vb_gradient_color').append($().vb_control_color_item('',color_id,color_key));
		$(this).parents('.vb_control,.vb_control_child').first().trigger('input');
		$(this).parent().vb_coloris(); 
		$().vb_control_sortable();

	});
	
	$(document).on('click','.vb_color_remove', function() {
		event.preventDefault();
		var $this = $(this);
		$(this).parent('.vb_color_item').find('input').remove();
		$this.parents('.vb_control,.vb_control_child').first().trigger('input');
		$(this).parent('.vb_color_item').remove();
 
 
	});
	 

	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Code
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on('input','[control-type="code"] textarea', function() {
 		$(this).vb_code_textarea();
	});
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	Number
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************
	$(document).on('input change click', '.vb_control input[type="number"]', function() {
 		var value = $(this).val();
		$(this).parents('.vb_control').find('[type="range"]').val(value).attr('value', value);

	});
 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Checkbox
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	jQuery(document).on("click", '.vb_options [type="checkbox"]', function() {
 		if ($(this).is(':checked')) {
			$(this).val(1);
		} else {
			$(this).val('');
		}
	}); 
	
	jQuery(document).on('change', '.vb_control_switcher input[type="checkbox"]', function () {
	  let $checkbox = jQuery(this);
	  let $hidden = $checkbox.siblings('input[type="hidden"]');
	  let id_on = $checkbox.data('id-on');
	  let id_off = $checkbox.data('id-off');
	  let is_checked = $checkbox.is(':checked');
	
	  $hidden.val(is_checked ? id_on : id_off);
	});
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	MutliCheckbox
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$(document).on('click','.vb_dropdown dt a', function(event) {
		event.preventDefault();
		$(this).parents('.vb_dropdown').find("ul").slideToggle('fast');
	});
		
	$(document).on('click','.dropdown dd ul li a', function(event) {
	 event.preventDefault();
		$(".vb_dropdown dd ul").hide();
	}); 
 	$(document).bind('click', function(event) {
 		var clicked = $(event.target);
		if (!clicked.parents().hasClass("vb_dropdown")){
			$(".vb_dropdown dd ul").hide();
		}
	});
		
	$(document).on('click','.vb_mutliSelect input[type="checkbox"]', function(event) {
  		var title = $(this).next().text(),title = $(this).next().text() + "";
		var id = $(this).next().attr('checkbox-id');
		if ($(this).is(':checked')) {
			var html = '<span checkbox-id="' + id + '">' + title + '</span>';
			$(this).parents('.vb_dropdown').find('.vb_multiSel').append(html);
 		} else {
			$(this).parents('.vb_dropdown').find('span[checkbox-id="' + id + '"]').remove();
 		//	$(this).parents('.vb_dropdown').find('.vb_dropdown dt a').append(ret);
		
		}
	});  
 	
  	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	 																			Radio
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on("click", '.vb_radio_selected label', function() {
 	 
		 
		var value = $(this).find('input').val();
 		 var value_set =$(this).parents('.vb_control,.vb_control_child').first().attr('control-value-set');
		 
		if(isset(value_set)){
			var $control_value_set = $(this).parents('.vb_options').find('[name="'+isset(value_set)+'"]');
	 		 $control_value_set.val(value);
	 		 $control_value_set.parents('.vb_control,.vb_control_child').first().find('.vb_form_range').val(value);
			setTimeout(function() {
 			 $control_value_set.parents('.vb_control,.vb_control_child').first().trigger('input');
			},100);
		} 
	});
  	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	 																			Hover
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on("click", '.vb_hover_selected li label', function() {
		 event.preventDefault();
		var vb_hover_selected= $(this).parents('.vb_hover_selected');
		vb_hover_selected.find('[hover-active="active"]').attr('hover-active','');
		$(this).parent().attr('hover-active','active');
		$(this).parents('.vb_control').first().trigger('input');		
		event.stopPropagation();
 
	});	
 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	R
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	$(document).on('click','[control-type="url"] > .vb_control_setting   .vb_url_toggle', function(event) {
		 event.preventDefault();
		var controls =$(this).parents('.vb_control').first();
  		if(controls.hasClass('vb_control_url_active')){
  			controls.removeClass('vb_control_url_active');
		}else{
			controls.addClass('vb_control_url_active ');
		}
		event.stopPropagation();

	}); 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Image Add
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$(document).on('click', '.vb_image_add', function(event) {
 
		event.preventDefault();
  		var $this= $(this);
		var imageFrame;
		event.preventDefault();
		var options, attachment;
		var control = $this.parents('.vb_control').first();
		var id = control.attr('control-id');
		
		if ( imageFrame ) {
			imageFrame.open();
			return;
		}
		imageFrame = wp.media({
			title: vb_text.choose,
			multiple: false,
			library: {
				type: 'image'
			},
			button: {
                    text: vb_text.uploader_button
			}
		});

		imageFrame.on('select', function() {
        	var selection = imageFrame.state().get('selection');
            if (!selection)
			return;
			
			selection.each(function(attachment) {
				var image_id = attachment.attributes.id;
				var url='';

				if (attachment.attributes.sizes.medium) {
					url = attachment.attributes.sizes.medium.url;
                } else {
					url = attachment.attributes.sizes.full.url;
				}
				var full_url=attachment.attributes.sizes.full.url;
			 
 
                $this.parent().find('.vb_image').addClass('vb_has_image');
					
                $this.parent().find('.vb_image').addClass('vb_has_image');
                $this.parent().find('.vb_image img').remove();
                $this.parent().find('.vb_image input').remove();
				$this.parent().find('.vb_input_image_id').val(image_id);
				 var data = '<img  src="' + isset(url) + '"/>';
 
 				   data+= '<input class="vb_input_image_url" name="'+id+'[url]" type="hidden" value="' + full_url + '"/>';
 		 
                   $this.parent().find('.vb_image').append(data);
				   
				$this.parent().find('input').trigger('input');
           });
		   
		});

		imageFrame.open();
		
	});
    /*************************************************************************************************************************************************************************
     --------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	 Image Rmoeve
    --------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on('click', '.vb_image_remove', function(event) {
		event.preventDefault();
		$(this).parents('.vb_control').first().find('input').val('').attr('value', '');
		$(this).parent('.vb_image').find('img').remove();
		$(this).parent('.vb_image').find('input').remove();
		$(this).parent('.vb_image').removeClass('vb_has_image');
		$(this).parents('.vb_control').find('input').trigger('input');

 
	});
 		 		 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Gallery Add
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$(document).on( 'click', '.vb_gallery_add',function(event) {
  		event.preventDefault();
		var $this= $(this);
 		var imageFrame;
		event.preventDefault();
		var options, attachment;
		var $control = $this.parents('.vb_control').first();
		var id = $control.attr('control-id');
  		if ( imageFrame ) {
			imageFrame.open();
			return;
		}
		
		imageFrame = wp.media({
			title: vb_text.choose,
			multiple: true,
			library: {
				type: 'image'
			},
			button: {
				text:vb_text.uploader_button
			}
		});
			
		imageFrame.on( 'select', function() {
			var	selection = imageFrame.state().get('selection');
				
			if ( ! selection )
			return;
				
			selection.each( function( attachment ) {
				var image_id = attachment.attributes.id;
				var  url='';
				if(attachment.attributes.sizes.thumbnail){	
					url = attachment.attributes.sizes.thumbnail.url;
				}else{
					url = attachment.attributes.sizes.full.url;
				}
						
				var  key = 'g'+$().vb_rand_key();
				var  name_id = id+'['+key+']';
				
				var html = '<div class="vb_gallery_item" >';
						html+='<input  type="hidden"  name="'+ name_id+'" 	value="'+image_id+'">'; 
						html+= '<a class="vb_control_remove vb_gallery_remove"></a>';		   
						html+='<img  src="' + url + '"/>';
  					html+='</div>';
					
     				$this.parent().find('.vb_gallery_list').append(html);
					$(this).vb_control_sortable();
					$(this).vb_element_drop_data();
					$this.trigger('input');

				} );
			});
			
 		imageFrame.open();
	});
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Gallery Remove
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on('click', '.vb_gallery_remove', function(event) {
 		event.preventDefault();
		$(this).prev().remove();
		$(this).parent().parent().trigger('input');
        $(this).parent('.vb_gallery_item').remove();

	});
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Icon Add
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	jQuery(document).on("click", '.vb_icon_add', function(event) {
 		event.preventDefault();
		$().vb_icon_fonts();
  var $this =$(this);
		var key =  'i'+$().vb_rand_key();
		$(this).parent().attr('icon-key',key);
		$('body').vb_body_mouse_wait_start();
		var recommended= $(this).parent().find('.vb_options_data').html();
		var recommended_data= isset(recommended)?recommended:'';
  		$.ajax({
                url: vb.ajaxurl,
                type: 'POST',
                data: {
                    action: 'vb_icon_picker',
                    key: key,
                    recommended: recommended_data,
					_wpnonce: vb.nonce,
					post_id : vb_empty(vb,'post_id'),

               },
  
                success: function(data) {
 					 $('body').vb_mouse_wait_end();
                     $this.parents('.vb_builder_wrap').first().prepend(data);
 					  
					$().vb_icon_fonts('full');
	
					 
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
         																	Icon Item
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/		
 	jQuery(document).on("click", '.vb_icon_item', function(event) {
	 	event.preventDefault();
		$(this).parents('.vb_icon_picker').find('.vb_icon_selected').each(function() {
			$(this).removeClass('vb_icon_selected');
		});
		$(this).addClass('vb_icon_selected');
		
	});
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Icon Insert
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	jQuery(document).on("click", '.vb_icon_insert', function(event) {
 		event.preventDefault();
		var icon = $(this).parents('.vb_icon_picker').find('.vb_icon_selected').attr('data-icon');
		var key = $(this).parents('.vb_icon_picker').attr('icon-key');
		$('[icon-key="'+key+'"] i').attr('class',icon);
		$('[icon-key="'+key+'"] input').val(icon);
		$('[icon-key="'+key+'"] .vb_icon').addClass('vb_has_icon');
		$('[icon-key="'+key+'"] input').trigger('input');
		$().vb_icon_fonts();
 		$(this).vb_deactive_options();
			
	});
	
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Icon Remove
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	jQuery(document).on("click", '.vb_icon_remove', function(event) {
		event.preventDefault();
		var icon = $(this).parent('.vb_icon').first();
		icon.removeClass('vb_has_icon');
		icon.parents('.vb_control').first().find('input').val('').attr('value','').trigger('input');
		icon.find('i').attr('class','');
 		$(this).parents('.vb_control').first().trigger('input');
		$().vb_icon_fonts();
		

	}); 
	
		$(document).on('click', '.vb_options.vb_icon_picker .vb_options_close', function() {
		$(this).vb_deactive_options();
	});	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	popover
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	$(document).on('click','[control-type="popover"]:not(.vb_popover_active) > .vb_control_setting > .vb_popover_button > .vb_popover_toggle', function(event) {
		event.preventDefault();
		
		var controls =$(this).parents('.vb_control').first();
	 	if(controls.find('.vb_popover_content').length <1){
   			var id= controls.attr('control-id');
			var  options_data = isset(controls.find('.vb_options_data').first().text());
			var settings={};
			settings['options'] =  $().vb_decode(options_data ,'op');
 			var data=$().vb_control_default(settings);
	
			var  html = $().vb_control_popover_content(data,id,settings);
			var $html = $(html);
 			$html.vb_editor();
			$html.vb_list_title_live();
			$html.vb_fontfamily(); 
			$html.vb_code_textarea(); 
			controls.find('.vb_control_content').first().append($html);	
			setTimeout(function() {
			controls.parents('.vb_options').vb_image_set();
			controls.parents('.vb_options').vb_gallery_set();
			controls.parents('.vb_options').vb_control_sortable();
			controls.parents('.vb_options').vb_coloris();
			controls.parents('.vb_options').vb_icon_fonts();
			controls.parents('.vb_options').vb_list_title_live();
			},300);
			
		}
		
		controls.addClass('vb_popover_active vb_popover_has_active');
			 
		$('.vb_popover_active:not(.vb_popover_has_active)').each(function() {
			$(this).removeClass('vb_popover_active');
		});
		controls.removeClass('vb_popover_has_active'); 
		 
		event.stopPropagation();

	}); 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Popover Toggle
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	$(document).on('click','[control-type="popover"].vb_popover_active > .vb_control_setting > .vb_popover_button > .vb_popover_toggle', function(event) {
		event.preventDefault();
 		$('.vb_popover_active').each(function() {
             $(this).removeClass('vb_popover_active');
        });
   		 
		event.stopPropagation();

	}); 
 
	$(document).on('click','.vb_options ', function(event) {
		if (!$(event.target).closest('.vb_popover_content').length ) {
 		  $('.vb_popover_active').each(function(index, element) {
			   $(this).removeClass('vb_popover_active');
			}); 
		}
		
		if (!$(event.target).closest('.vb_control_url_content').length ) {
 	 
		  $('.vb_control_url_active').each(function(index, element) {
			   $(this).removeClass('vb_control_url_active');
			});
			 
		}
	});

		/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	popover Rest
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	 
  	$(document).on('click', '.vb_popover_reset', function(event) {
		event.preventDefault();
		$(this).parents('.vb_control').first().removeClass('vb_popover_show_reset vb_popover_active');
		$(this).parents('.vb_control').first().find('.vb_popover_content input,.vb_popover_content select,.vb_popover_content textarea').each(function() {
			$(this).val('');
		});
		$(this).parents('.vb_control').first().trigger('input');
	
	});
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Tabs
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	$(document).on('click', function(event) {
 		var myElement = $('#rang-picker');
		 if (!myElement.is(event.target) && myElement.has(event.target).length === 0) {
			 myElement.removeClass('rang-open');
		}
	}); 
	
		 
	 
 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Tabs
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	$(document).on('click' ,'.vb_tab_add,.vb_list_add', function(event){
 		event.preventDefault();
 		var control = $(this).parents('.vb_control').first();
 		var control_content = control.find('.vb_control_content').first();
 		var id= control.attr('control-id');
  		var  options_data = isset(control.find('.vb_options_data').first().text());
		var settings={};
   		 settings['options'] =  $().vb_decode(options_data ,'op');
 		var data=$().vb_control_default(settings);
		
		
		var key= 't'+$().vb_rand_key();
  	 	var id_key = id + '['+key+']';	
		var html = $().vb_control_tab_item(data,id_key,settings);
  		if($(this).hasClass('vb_list_add')){
			key= 'l'+$().vb_rand_key();
  	 	 	id_key = id + '['+key+']';	
			html = $().vb_control_list_item(data,id_key,settings);
  		}
		 var $html=$(html);
 
 		$html.vb_editor();
		$html.vb_list_title_live();
		$html.vb_fontfamily(); 
 		$html.vb_code_textarea();

 		control_content.append($html);
		setTimeout(function() {
 		control_content.parents('.vb_options').vb_image_set();
		control_content.parents('.vb_options').vb_gallery_set();
		control_content.parents('.vb_options').vb_control_sortable();
		control_content.parents('.vb_options').vb_coloris();
		control_content.parents('.vb_options').vb_icon_fonts();
		control_content.parents('.vb_options').vb_list_title_live();
		},300);
 		control.trigger('input');
		event.stopPropagation();
	}); 
	
		/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Eidtor
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 *********************************************************************************************************************************/	
 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Tabs Remove
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	$(document).on('click' ,'.vb_tab_duplicate,.vb_list_duplicate', function(event){
 		event.preventDefault();
		var control = $(this).parents('.vb_control').first();
		var id = control.attr('control-id');
 		var control_content = control.find('.vb_control_content').first();
 		var main_data = $(this).parents('.vb_options').serializeJSON();
  		
 		var options_data = isset(control.find('.vb_options_data').text());
		var settings={}
 		settings['options'] =  $().vb_decode(options_data ,'op');
		var el  = $(this).parents('[tab-key]').first();
		var el_key = el.attr('tab-key');
 		var key= 't'+$().vb_rand_key();
 		var data = $().vb_getValueFromObject(main_data,el_key);
  	 	var id_key = id + '['+key+']';	
		var html = $().vb_control_tab_item(data,id_key,settings)
		
		
 		if($(this).hasClass('vb_list_duplicate')){
			el  = $(this).parents('[list-key]').first();
			el_key = el.attr('list-key');
 			key= 'l'+$().vb_rand_key();
			data = $().vb_getValueFromObject(main_data,el_key);
  	 	 	id_key = id + '['+key+']';	
			html = $().vb_control_list_item(data,id_key,settings)
 		}
		var $html = $(html);
 		$html.vb_editor();
		$html.vb_list_title_live();
		$html.vb_fontfamily(); 
 		$html.vb_code_textarea();

 		el.after($html);
 
		setTimeout(function() {
			el.parents('.vb_options').vb_image_set();
			el.parents('.vb_options').vb_gallery_set();
			el.parents('.vb_options').vb_control_sortable();
			el.parents('.vb_options').vb_coloris();
			el.parents('.vb_options').vb_icon_fonts();
			el.parents('.vb_options').vb_list_title_live();
		},300);
		
 		$(this).parents('.vb_control').trigger('input');
		event.stopPropagation();
		$(this).vb_list_title_live();
  
	});	
	
	  	$(document).on('input ' ,'.vb_options .vb_list_item ', function(){
		$(this).vb_list_title_live();
 		});
	
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Tabs Remove
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	$(document).on('click' ,'.vb_tab_remove', function(event){
 		event.preventDefault();
		$(this).parent('.vb_tab_item').vb_editor_remove();

		$(this).parent('.vb_tab_item').find('.vb_tab_content').first().remove();
		$(this).vb_element_drop_data();
 		$(this).parents('.vb_control').first().trigger('input');
 		$(this).parent('.vb_tab_item').first().remove();
		event.stopPropagation();
	});  
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	List Title
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/		
	$(document).on('click' ,'.vb_list_title', function(event){
 		event.preventDefault();

		if($(this).parents('.vb_list_item').first().hasClass('vb_list_active')){
			$(this).parents('.vb_list_item').first().removeClass('vb_list_active');
		} else{
			$(this).parents('.vb_list_list,.vb_control_content').find('.vb_list_active').removeClass('vb_list_active');
			$(this).parents('.vb_list_item').first().addClass('vb_list_active');
			
		}
		event.stopPropagation();
 	}); 
 
	$(document).on('input' ,'[control-type="list"]', function(){
 		 $(this).parents('.vb_list_item').vb_list_title_live();
  	}); 
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	List Remove
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/		
	$(document).on('click' ,'.vb_list_remove', function(event){
  	event.preventDefault();
		$(this).parent('.vb_list_item').vb_editor_remove();

  		$(this).parents('.vb_list_item').find('.vb_list_content').first().remove();
		$(this).vb_element_drop_data();
 		$(this).parents('.vb_control').trigger('input');
 		$(this).parents('.vb_list_item').first().remove();
 
 	}); 
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	According
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/		
 	jQuery(document).on("click", '.vb_control[control-type="according_start"] > .vb_control_name', function(event) {
  		var  according  = $(this).parent().first();
			
		if( according.hasClass('vb_according_active')){
			according.removeClass('vb_according_active');
		}else{
			according.parents('.vb_options_wrap').find('.vb_according_active').removeClass('vb_according_active');
			according.addClass('vb_according_active');
		}
		
		$(this).parents('.vb_options').first().vb_options_set_local();
	});
			 
 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	Responsvie
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
 	$(document).on('click','.vb_control_responsive_item', function(event) {
		event.preventDefault();

  		var responsive = $(this).attr('data-responsive');
		 if(responsive ==='desktop' ){
 			$(this).parents('.vb_builder').removeClass('vb_responsive_mobile').removeClass('vb_responsive_tablet');
			 
		 }
		  if(responsive ==='tablet' ){
				$(this).parents('.vb_builder').removeClass('vb_responsive_mobile');
				$(this).parents('.vb_builder').addClass('vb_responsive_tablet');
				if( jQuery().vb_resizable_tablet){
					$(this).vb_resizable_tablet();
				}
			 
		 }
		  if(responsive ==='mobile' ){
			$(this).parents('.vb_builder').removeClass('vb_responsive_tablet');
			$(this).parents('.vb_builder').addClass('vb_responsive_mobile');
			if( jQuery().vb_resizable_mobile){
				$(this).vb_resizable_mobile();
			}
			 
		 }
	});
 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	Responsvie
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	
	var timer;
	var timer_frontend_preview;
	var timer_frontend_preview_range;
  	var timer_frontend_preview_ajax;
 	$(document).on('input' ,'.vb_options .vb_control ', function(event){
 		var type =$(this).attr('control-type');
		var $this=  $(this);
		
  
		var data={};
		if (timer) {clearTimeout(timer);}
		if (timer_frontend_preview) {clearTimeout(timer_frontend_preview);}
		if (timer_frontend_preview_range) {clearTimeout(timer_frontend_preview_range);}
		if (timer_frontend_preview_ajax) {clearTimeout(timer_frontend_preview_ajax);}
  
		timer = setTimeout(function() {	
 
 			  data = $this.parents('.vb_options').vb_serializeFormToObject();
			  console.log(data);
 			$this.vb_element_drop_data(data);
   	 
			if(type==='color' || type==='gradient_color'|| type==='color_rgba'|| type==='number' || type==='size'){
				$this.vb_control_popover_active(data);
 			}else{
 				$this.vb_all_fold(data);
			}
			
 			 $this.parents('.vb_list_item').vb_list_title_live();		 
 		 	$this.parents('.vb_options').vb_number_placeholder();
		 
		 
		 
 		},50);
		if ($(event.target).is('input[type="range"]')) {
 			timer_frontend_preview_range = setTimeout(function() {	
				$this.vb_control_preview(data);
				if($().vb_frontend_control_preview){
 				$this.vb_frontend_control_preview(data);
				}
			},500);
		}else{
			timer_frontend_preview = setTimeout(function() {	
 				$this.vb_control_preview(data);
				if($().vb_frontend_control_preview){
 				$this.vb_frontend_control_preview(data);
				}
			},100);
 		}
		
		timer_frontend_preview_ajax = setTimeout(function() {	
				if($().vb_frontend_control_preview_ajax){
 				$this.vb_frontend_control_preview_ajax(data);
				}
		},500);
		
		event.stopPropagation();

  
		
  	}); 
			 
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	FrontEnd Cotrol Live
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
   	if($().vb_frontend_control_preview){
   		$().vb_frontend_control_preview();
	 }
	 
	 
	  
})(jQuery);