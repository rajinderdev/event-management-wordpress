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
         																	deactive Remove
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
     $.fn.vb_deactive_options = function() { 	
	 	var $this=$(this).parents('.vb_options:not(.vb_options_static)').first();
		
		$this.removeClass('vb_active');
 		setTimeout(function() {
		 
			$this.first().remove();
 		}, 310);
		
	}; 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Decactve All
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
   $.fn.vb_deactive_all_options = function() { 	
	 	 $('.vb_options:not(.vb_options_static)').each(function(index, element) {
			 var $this = $(this);
			 $this.removeClass('vb_active');
			 setTimeout(function() {
				$this.remove();
			 }, 310);
        });
		
	 	if($().vb_frontend_options_deactive){
			$().vb_frontend_options_deactive();
		}
  	}; 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																Options Set Coockie
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
		
   $.fn.vb_options_set_local = function() { 
		var option_id= $(this).attr('data-id');
		var vb_options={};
		if($(this).find('.vb_layout_active').length > 0){
			if(isset($(this).find('.vb_layout_active').attr('data-id'))){
				vb_options['tab']= $(this).find('.vb_layout_active').attr('data-id');
			}
 		}
		 
		$(this).find('.vb_control[control-type="according_start"]').each(function(index, element) {
			 
			if($(this).hasClass('vb_according_active')){
				var control_id = $(this).attr('control-id');
 				vb_options['according_'+control_id]= 'active';
				
				
			}
 		 });
 		localStorage.setItem('vb_options_'+option_id,$().vb_encode(vb_options,'co'));
   
   
   };
   	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																Options Get Local
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
   $.fn.vb_options_get_local  = function() { 
   		
		var option_id= $(this).attr('data-id');
   		var vb_options= localStorage.getItem('vb_options_'+option_id);
 		
		vb_options= isset(vb_options)?$().vb_decode(vb_options,'co'):'';
		
 		if(isset(vb_options.tab)){
			if($(this).find('.vb_title_tabs > a[data-id="'+vb_options.tab+'"]').length>0){
 			$(this).find('.vb_layout_active').removeClass('vb_layout_active');	
			$(this).find('.vb_layout_group_active').removeClass('vb_layout_group_active');	
			$(this).find('.vb_title_tabs > a[data-id="'+vb_options.tab+'"]').addClass('vb_layout_active');
			$(this).find('.vb_options_wrap[data-tab="'+vb_options.tab+'"]').addClass('vb_layout_group_active');
			}
		}
		$(this).find('.vb_control[control-type="according_start"]').each(function() {
			 
				var control_id = $(this).attr('control-id');
				var active=isset(vb_options['according_'+control_id]);
  			 	if(active==='active'){
					$(this).addClass('vb_according_active');
				}else{
					$(this).removeClass('vb_according_active');
				}
 
		});		
		 
		var active='';
 	 	 $(this).find('.vb_layout_group_active').find('> .vb_control[control-type="according_start"]').each(function() {
            if($(this).hasClass('vb_according_active')){
				active='active';	
			}
        });
		if(active!=='active'){
			$(this).find('.vb_layout_group_active').find('> .vb_control[control-type="according_start"]').first().addClass('vb_according_active');
		}  
  	}; 		
 
		
    /*************************************************************************************************************************************************************************
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																					   Options
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
    var defaults = {};
    $.fn.vb_options = function(options) {
		var settings = $.extend(true, {}, defaults, options);
  		var html = '';
 		var rand = Math.floor(Math.random() * 9999999999);
 		var data_value = '';
		var data = ''; 
		if (isset(settings.data)) {
			data_value = settings.data.html();
			if (isset(data_value)) {
				data =  $().vb_decode(data_value,'dt');
			}
		}
		
 		var column = isset(settings.column) ?' data-column="' + isset(settings.column) + '"':'';
		html += '<form id="vb_options_' + rand + '" class="vb_options  ' + isset(settings.class) + ' vb_deactive    " data-key="' + isset(settings.key) + '" '+column+'  data-id="' + isset(settings.id) + '"   data-type="' + isset(settings.type) + '"  >';
			html += '<div class="vb_options_middle" >';

				html += '<div class="vb_options_title">';
					html += '<h3>' + settings.name + '</h3>';
			 
					 
					if (settings.close) {
 					html += '<i class="vb_options_close vb_icn_close"></i>';
					}
					if (settings.dock) {
					html += '<div class="vb_dock_wrap">';
					
					html +=	'<i class="vb_dock_menu vb_icn_dockmenu"></i>';
 					html += '<div class="vb_dock_drop">';
 					html += '<span>'+vb_text.dock_side+'</span>';
 					html += '<i class="vb_dock_side vb_icn_side"></i>';
  					html += '<i class="vb_dock_below vb_icn_below"></i>';
 					html += '</div>';
					html += '</div>';
					
					}
 					if (settings.tabs) {
						html += settings.tabs.call(this, classes, settings);
					}
          		html += '</div>';
				

				html += '<ul class="vb_options_scroll">';
					html += '<div class="vb_options_content">';

       				if (settings.content) {
           				html += settings.content.call(this, classes, settings);
       				 }
        		html += '</div>';
       			html += '</ul>';
				
       			if (settings.bottom) {
       				html += '<div class="vb_options_bottom">';
						html += settings.bottom.call(this, classes, settings);
        			html += '</div>';
  		 		}

 
			html += '</div>';
				if (settings.after) {
						html += settings.after.call(this, classes, settings);
					}

        html += '</form>';
		var $html = $(html);
	
	 $html.find('.vb_options_middle .vb_control').vb_all_fold(data);
 	 
		$html.vb_editor();
		$html.vb_list_title_live();
 		$html.vb_code_textarea();
 		$html.vb_options_get_local();
 		$html.vb_number_placeholder(); 
  	 
         $(this).append($html);
		 
         var classes = $(document).find('#vb_options_' + rand);
        classes.addClass('vb_active ');
        classes.removeClass('vb_deactive');
 
         if (settings.callback) {
            settings.callback.call(this, classes, settings);
        }
		
		setTimeout(function() {
	  
			  classes.find('.vb_options_middle .vb_control').vb_all_fold(data);
			// classes.removeClass('vb_active_loading');
  		},50);
		
		setTimeout(function() {
 			 classes.vb_fontfamily(); 
  		},600);	

		setTimeout(function() {
 			$('.vb_options').each(function() {
				if($().vb_frontend_size_resizable){
					$().vb_frontend_size_resizable();
					$().vb_frontend_options_hide();
				}
				 
				$(this).not('.vb_options_static').vb_image_set();
				$(this).not('.vb_options_static').vb_gallery_set();
 			 
				$(this).vb_control_sortable();
				$(this).vb_coloris();
				$(this).vb_icon_fonts();
  				 $(this).has('.vb_options_static').find('.vb_layout_group_active .vb_control').first().vb_all_fold();
				 
				 
				  $(this).find('.vb_control.vb_has_preview').trigger('input');

			});
  		},300);
 	 
	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Tabs
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on("click", '.vb_title_tabs a', function(event) {
		$(this).parent().find('.vb_layout_active').removeClass('vb_layout_active');
		$(this).addClass('vb_layout_active');
		var value = $(this).attr('data-id');
  
		if(value==='all'){
			$(this).parents('.vb_icon,.vb_options_middle,.vb_model_middle').find('.vb_options_wrap').addClass('vb_layout_group_active');
		}else{
			$(this).parents('.vb_icon,.vb_options_middle,.vb_model_middle').find('.vb_layout_group_active').removeClass('vb_layout_group_active');
			$(this).parents('.vb_icon,.vb_options_middle,.vb_model_middle').find('[data-tab="' + value + '"]').addClass('vb_layout_group_active');
		}
 		 
 	
		var active='';
 	 	 $(this).parents('.vb_icon,.vb_options_middle,.vb_model_middle').first().find('.vb_layout_group_active').find('> .vb_control[control-type="according_start"]').each(function() {
            if($(this).hasClass('vb_according_active')){
				active='active';	
			}
        });
		if(active!=='active'){
			$(this).parents('.vb_icon,.vb_options_middle,.vb_model_middle').first().find('.vb_layout_group_active').find('> .vb_control[control-type="according_start"]').first().addClass('vb_according_active');
		}
		$(this).parents('.vb_options').vb_options_set_local(); 
	});
	 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Open Dock Menu
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on('click', '.vb_dock_menu', function(event) {
		event.preventDefault();
		if($('.vb_dock_wrap').hasClass('vb_dock_active')){
			$('.vb_dock_wrap').removeClass('vb_dock_active');
		}else{
			$('.vb_dock_wrap').addClass('vb_dock_active');
		}
  		event.stopPropagation();
	});	
 	$(document).on('click', function() {
 		if($(this).closest('.vb_dock_wrap')){
			$('.vb_dock_wrap').removeClass('vb_dock_active');
		}
 	});	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Dock Menu 
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$(document).on('click', '.vb_dock_drop i', function(event) {
		event.preventDefault();
		if($().vb_frontend_dock){
			if($(this).hasClass('vb_dock_below')){
				$('.vb_frontend').removeClass('vb_frontend_side vb_frontend_side_active').addClass('vb_frontend_below vb_frontend_below_active');
				$('.vb_options').removeClass('vb_options_side').addClass('vb_options_below');
 				$().vb_setCookie('vb_frontend_dock','below');
				
			}else{
				$('.vb_frontend').removeClass('vb_frontend_below vb_frontend_below_active').addClass('vb_frontend_side vb_frontend_side_active');
				$('.vb_options').removeClass('vb_options_below').addClass('vb_options_side');
 				$().vb_setCookie('vb_frontend_dock','side');	
			}
			 
 			$().vb_frontend_size_resizable();
 					$('.vb_dock_wrap').removeClass('vb_dock_active');

		} 
 		event.stopPropagation();
	});	
 


})(jQuery);