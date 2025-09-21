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
																				 Offset
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 
	$.fn.vb_offset = function($parent = $(document)) {
		if (!this.length || !this.offset()) {
			return {
				top: 0,
				bottom: 0,
				left: 0,
				right: 0
			};
		}
	
		if (!$parent.length) {
			console.warn('vb_offset: Parent not found, defaulting to document');
			$parent = $(document);
		}
	
		var $el = this;
		var offset = $el.offset();
		var distanceFromTop = offset.top;
		var distanceFromBottom = $parent.height() - (offset.top + $el.outerHeight());
		var distanceFromLeft = offset.left;
		var distanceFromRight = $parent.width() - (offset.left + $el.outerWidth());
	
		return {
			top: distanceFromTop,
			bottom: distanceFromBottom,
			left: distanceFromLeft,
			right: distanceFromRight
		};
	};

 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				 Offset Fixed
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/  	$
	$.fn.vb_offset_fixed = function($parent=$(document)) {
		var element = $(this)[0].getBoundingClientRect();
		var windowHeight = $parent.height(); 
		 return {
			top: element.top,
			bottom: windowHeight -element.bottom
		};
	};

 
	
	 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Frontend Element Cover Right
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/		
	$.fn.vb_frontend_element_cover_offset= function() {
		 
		 $().vb_frontend().find('.vb_element_cover').each(function() {
         
			 var $this=$(this);
 				var $element =  $this;
				var $cover =  $this;
				var $heading =  $this.find(' > .vb_element_heading');
				var left = $heading.vb_offset().left;
				var  right     = $heading.vb_offset($().vb_preview().find('body')).right;	
	 			
 				if (left < 0) {
					var margin_left = (left * -1);  
					$heading.css({'margin-left': margin_left + 'px', 'margin-right': 'auto'});  
				}
			 
 				 if (right < 0) {
 					$heading.css({'margin-left': right + 'px', 'margin-right': 'auto'});  
				}
				
				 
				
				if($cover.parents('.vb-sticky-top.vb-sticky-enable').first().length > 0){
					var top = $element.vb_offset_fixed($('.vb_preview')).top - 30;
					var sticky_top = $element.parents('.vb-sticky-top.vb-sticky-enable').first().vb_offset_fixed($('.vb_preview')).top;
   					if( top < sticky_top  ){
 					 	 $cover.addClass('vb_element_heading_bottom');
					}else{
						$cover.removeClass('vb_element_heading_bottom');

					}

				}else if($cover.parents('.vb-sticky-bottom').length > 0){
					    var bottom = $element.vb_offset_fixed($('.vb_preview')).bottom - 30;
					var sticky_bottom = $element.parents('.vb-sticky-bottom').first().vb_offset_fixed($('.vb_preview')).bottom;
  					if( bottom < 0  ){
 					 	 $cover.addClass('vb_element_additives_top');
					}else{
 					 	 $cover.removeClass('vb_element_additives_top');
					}
					
 				}else{
  				
					var top = $element.vb_offset().top - 30;
					
  					var wrapper_top = $().vb_preview().find('.vb_wrapper_preview').vb_offset().top;
 					var bottom = $element.vb_offset($().vb_preview().find('body')).bottom - 30;
					var wrapper_bottom = $().vb_preview().find('.vb_wrapper_preview').vb_offset($().vb_preview().find('body')).bottom;
			 
					if(top < wrapper_top  ){
						 $cover.addClass('vb_element_heading_bottom');
					} else{
						 $cover.removeClass('vb_element_heading_bottom');
					}
			 
					if(bottom < wrapper_bottom ){
							$cover.addClass('vb_element_additives_top');
					}else{
							$cover.removeClass('vb_element_additives_top');
					}
					
				
				}
 				
			});
	 
			 
	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Frontend Element Cover Postiion
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	$.fn.vb_frontend_element_cover_position= function() {
 		$().vb_frontend_element_cover_offset();
		setTimeout(function() {
			$().vb_frontend_element_cover_offset();
		},350);
		$().vb_preview().find('body').on('resize', function() {
			$().vb_frontend_element_cover_offset();
		});
	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Frontend Element Cover
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
 	$.fn.vb_frontend_element_cover = function(active='') {
		if($(this).length){
			var key =$(this).vb_key();
			
			var id= $('.vb_element[data-key='+key+']').attr('data-id');
			var element_options_id = isset(vb_element_options[id]);		
			var $class='';	
			
			if(active==='active'){
				$(this).addClass('vb_element_active');
			}
		 
		 
			var html='<div class="vb_element_cover '+$class+'">';
	
	
				if (isset(element_options_id.name)) {
	
					html += '<div class="vb_element_heading">';
						html += '<span class="vb_element_move vb_icn_fullscreen"></span>';
						if(!$(this).parent().parent().is('.vb_wrapper_preview,.vb_content_preview') ){
						html += '<a class="vb_element_parent vb_icn_parent"  title="'+vb_text.selectparent+'" ></a>';
						}
						html += '<a class="vb_element_options vb_icn_options" title="'+vb_text.options+'"></a>';
						html += '<a class="vb_element_contextmenu vb_icn_contextmenu" title="'+vb_text.settings+'"></a>';
						html += '<a class="vb_element_remove vb_icn_remove" title="'+vb_text.delete+'"></a>';
					html += '</div>'; 
				}
				
				if (isset(element_options_id.column)) {
					html +='<div class="vb_element_additives_wrap" >'; 
					jQuery.each(element_options_id.column, function (column_key,column_width) {
					
						html +='<div class="vb_element_additives_column" data-column="'+column_key+'" style="--vb-col-width:'+column_width+';" >'; 
						html +='<div class="vb_element_additives"   >'; 
							html += '<a class="vb_element_add vb_icn_add"  title="'+vb_text.addelement+'"></a>';
							html += '<a class="vb_element_contextmenu vb_icn_contextmenu" title="'+vb_text.settings+'"></a>';
						html += '</div>';
						html += '</div>';
					});
					html += '</div>';
				}
				if (isset(element_options_id.container)) {
					html +='<div class="vb_element_additives_wrap">'; 
					html +='<div class="vb_element_additives"  >'; 
						html += '<a class="vb_element_add vb_icn_add"  title="'+vb_text.addelement+'"></a>';
					html += '</div>';
					html += '</div>';
				}
				 
				html += '</div>'; 
						 
				$(this).prepend(html);
				
				$().vb_frontend_element_cover_position();
		 
	 
		}
	};
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			GET Frontend Path
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	$.fn.vb_get_frontend_key = function() {
		var key='content';
		if($(this).parents('.vb_content_preview').first().length){
			  key =$(this).parents('.vb_content_preview').first().vb_content_key();
		}	
		if($(this).parents('.vb_element_preview').first().length){
			key = $(this).parents('.vb_element_preview').first().vb_key();
		}			 
		return key;
		
	};
 	$.fn.vb_get_frontend_column_key = function() {
		var column_key='';
	 	
		if( $(this).parent().hasClass('vb_column_preview')){
			column_key =$(this).parent().vb_column_key();
		}		
		if($(this).hasClass('vb_column_preview') ){
			column_key =$(this).vb_column_key();
		}	
		if($(this).parents('.vb_element_additives_column').first().length>0){
			column_key =$(this).parents('.vb_element_additives_column').first().attr('data-column');
		}
 		return column_key;
 	};
	 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Frontend wrapper Load
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_frontend_wrapper_append = function() {
		setTimeout(function() {

 		var ajax_key = Math.floor(Math.random() * 9999999999);
  		
 		 var elements =$('.vb_builder_content .vb_content,.vb_builder_heading .vb_element').vb_output();

		 		 
    	 var el=$().vb_preview().find('#vb-wrapper-'+vb.post_id+'.vb_wrapper_preview');
		el.attr('ajax-key',ajax_key);
 		$.ajax({
			url: vb.ajaxurl,
			type: 'POST',
			data: {
			action:  'vb_preview',
				post_id: vb.post_id ,
				post_type: vb.post_type ,
				element: elements,
				preview:true,
				_wpnonce: vb.nonce,
			},
 			
			success: function (data) {
				
 				var el=$().vb_preview().find('#vb-wrapper-'+vb.post_id+'.vb_wrapper_preview[ajax-key="'+ajax_key+'"]');
				el.html('').append(data);
 				if(el.children().first().parent().is( '#vb-wrapper-'+vb.post_id+'.vb_wrapper_preview[ajax-key="'+ajax_key+'"]' ) ) {
					el.children().first().unwrap();
					setTimeout(function() {
						if($().vb_preview_deactive){
						$().vb_preview_deactive(); 
						}
						$().vb_preview_action();
						var massage ={
							'massage':'triggerChange',	
							'element':'body',
						};
						$('.vb_preview')[0].contentWindow.postMessage(massage, '*');
						$().vb_element_sortable();

 
					},300);
				}
			 
			},
		timeout: 40000,
 				error: function(requestObject, error, errorThrown) {
					$().vb_error(error);
				}				
		});
		
		},500);
		
	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Frontend Elemenet Append
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_frontend_element_append = function(key='',column_key='',index='',html='',end='') {
		
		var this_element =$('.vb_element[data-key="'+key+'"]');
		var data_type=this_element.attr('data-type');
		if(data_type==='element'){
 		  index = this_element.index();
 		  key= this_element.vb_get_key();
  		  column_key= this_element.vb_get_column_key();
  		}
		 
		
		var frontend_path = $().vb_frontend().find('.vb_element_preview.vb-el-'+key).first().find('.vb_container_preview').first();
		var preview_path = '.vb_element_preview.vb-el-'+key;
		
		if(isset(column_key)){
			frontend_path = $().vb_frontend().find('.vb_element_preview.vb-el-'+key).find('.vb_column_preview.vb-column-'+column_key);
			preview_path = '.vb_element_preview.vb-el-'+key+' .vb_column_preview.vb-column-'+column_key;		
  		}
 		if(key==='content' ){
			frontend_path = $().vb_frontend().find('.vb_container_preview').first();
			preview_path = '.vb_wrapper_preview > .vb_container_preview';
 		}else if(key==='desktop' || key==='mobile' ){
			frontend_path = $().vb_frontend().find('.vb_content_preview.vb-content-'+key).find('.vb_container_preview').first();
			preview_path = '.vb_content_preview.vb-content-'+key;

 		}  
		   
		if (index === 0) {
			frontend_path.prepend(html);
 		}else if( index > 0){
			frontend_path.find('> aside:eq(' + (index - 1) + ')').first().after(html);
		}else{
			frontend_path.append(html);
		} 
		
 		$().vb_container_preview_empty_add();
 		$().vb_container_preview_empty_remove();
		setTimeout(function() {
			if (typeof end === 'function') {
				end();
			}
			
			var massage ={
				'massage':'triggerChange',	
				'element':preview_path,
			};
			$('.vb_preview')[0].contentWindow.postMessage(massage, '*');
 		 	if($().vb_preview_deactive){
			$().vb_preview_deactive(); 
			}
			$().vb_element_sortable();
 
			 
 		},300);	 
		
		
	};	
  
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Frontend Eelement Drop
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_frontend_element_drop = function(key='',column_key='',index='',elements='',end='') {
		var this_element =$('.vb_element[data-key="'+key+'"]');
		var data_type=this_element.attr('data-type');
		if(data_type==='element'){
 		  index = this_element.index();
 		  key= this_element.vb_get_key();
  		  column_key= this_element.vb_get_column_key();
  		}
		
		
	 	elements = $().vb_encode(elements, 'el');
 		
		if(key==='wrapper' ||  key==='all_content'){
	 		elements = $().vb_encode(elements, 'el');
   			$().vb_frontend_wrapper_append();
			
		}else{
 			var html_loading= '<div class="vb_element_preview  vb_loading" ></div>';
			$().vb_frontend_element_append(key,column_key,index,html_loading);
  		 
 			$.ajax({
				url: vb.ajaxurl,
				type: 'POST',
				data: {
				action:  'vb_preview_config_list_ajax',
					post_id: vb.post_id ,
					element: elements,
					preview:true,
				_wpnonce: vb.nonce,
				},
 				
				success: function (data) {
					if(data.length) {
 						$().vb_frontend().find('.vb_loading').remove();
  						$().vb_frontend_element_append(key,column_key,index,data,end);
  						 
					 } 
					$().vb_element_sortable();

		
				 },
				 timeout: 40000,
 				error: function(requestObject, error, errorThrown) {
					$().vb_error(error);
				}	
			});
		
		}
			 
			 
 	};
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	Frontend Element Add
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
  
	$.fn.vb_frontend_element_drop_preview = function(key='',column_key='',index='',elements='',end='') {
   		var args = {
			'element': elements,
			'inline': true,
			'wrapper': '#vb-wrapper-' + vb.post_id+'.vb_wrapper_preview',
			'custom_class': 'vb_element_preview',
			'container_class': 'vb_container_preview',
			'column_class': 'vb_column_preview',
			
		};
  		var html =$().vb_config_list(args);
 		$().vb_frontend_element_append(key,column_key,index,html,end); 
		if($().vb_preview_deactive){
			$().vb_preview_deactive(); 
		}
 		
 	};
	
	
		
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Sortable Move Frontend
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/		
  
	$.fn.vb_sortable_move_frontend = function() {
			 
 		var movedItem = $(this);
		var element_key = $(movedItem).attr('data-key');
		var index = $(movedItem).index();
		
		
		var key= $(movedItem).vb_get_key();
  		var column_key= $(movedItem).vb_get_column_key();	
		
	 		
		var html = $().vb_frontend().find('.vb_container_preview').find('.vb_element_preview.vb-el-' + element_key + '').first().clone();
 		$().vb_frontend().find('.vb_container_preview').find('.vb_element_preview.vb-el-' + element_key + '').remove();
		 
 
		$().vb_frontend_element_append(key,column_key,index,html);

 	
	 
	};

	
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Frontend Move Sortable
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	$.fn.vb_frontend_move_sortable = function() {
		
 			var movedItem = $(this);
			var element_key = $(movedItem).vb_key();
			var index = $(movedItem).index();
		 
  						 
			var html = $('.vb_element[data-key="' + element_key + '"]').first().clone();
 			$('.vb_element[data-key="' + element_key + '"]').remove();
		 
		  	var key = $(movedItem).vb_get_frontend_key();
		  	var column_key = $(movedItem).vb_get_frontend_column_key();
  			$().vb_element_append(key,column_key,index,html);
 		 
		
	};		
		 	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																	Frontend Element Sortable
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	
	$.fn.vb_frontend_element_sortable = function() {
		var $sortable={
			opacity: 0.6,
			disabled: false,
  			connectWith: $().vb_frontend().find('.vb_container_preview'),
			start: function(event, ui) {
  				ui.item.parents('.vb_wrapper_preview').addClass('vb_sortable_enable');
				ui.item.addClass('vb_sortable_item_enable');
 				var classes= ui.item.attr('class');
  				var style= ui.item.attr('style');
  				ui.placeholder.addClass(classes ).attr('style',style ).css({"width":""});
				$().vb_contextmenu_remove();
				if( ui.item.hasClass('vb-element-navbar') ||  ui.item.hasClass('vb-element-navbar_single')){
 					$().vb_frontend().find('.vb_element_preview.vb-element-navbar,.vb_element_preview.vb-element-navbar_single').each(function() {
                      var navbarhtml = $(this).html();
					  $(this).html('').append(navbarhtml);
                    });
         			 
				}
 		 		 event.stopPropagation();
				 

			},stop: function(event, ui) {
				ui.item.vb_frontend_element_cover_offset();
				setTimeout(function() {
  				ui.item.parents('.vb_wrapper_preview').removeClass('vb_sortable_enable');
  				ui.item.removeClass('vb_sortable_item_enable');
				ui.item.css({'position':'','z-index':'','opacity':'','left':'','top':'','right':'','botton':'' });
				
				
				if($().vb_container_preview_empty_remove){
 					$().vb_container_preview_empty_remove();

				}
 		
				}, 350);
				if($().vb_frontend_element_cover_position){
					$().vb_frontend_element_cover_position();
				}				
				$().vb_frontend_element_sortable();
				 event.stopPropagation();
			},			
  			update: function(event, ui) {
				
			 ui.item.vb_frontend_move_sortable();
				$().vb_container_preview_empty_add();
				$().vb_container_preview_empty_remove();
				ui.item.css({'position':'','z-index':'','opacity':'','left':'','top':'','right':'','botton':'' });
				if($().vb_frontend_element_cover_position){
					$().vb_frontend_element_cover_position();
				}
			
				event.stopPropagation();
			}, 
			over: function(event, ui) {
				$().vb_container_preview_empty_add();
  				ui.item.parents('.vb_wrapper_preview').addClass('vb_sortable_enable');
 			},
			
				
		};
  
  		
		 $().vb_frontend().find('.vb_container_preview').sortable( $sortable); 
		
 
  
 		 
	}; 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																	Frontend Element Sortable Disable
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_frontend_element_sortable_disable = function() {
		$().vb_frontend().find('.vb_container_preview').each(function(index, element) {
			$(this).sortable( "disable" ).removeClass('ui-sortable ui-sortable-disabled');
		});
		$().vb_frontend().find('.vb_element_preview').each(function(index, element) {
			$(this).removeClass(' ui-sortable-handle');
		}); 
 	}; 
	 
	 
	
	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Frontend Element Remove
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
   	$.fn.vb_frontend_element_active = function(key='') {
		
		$().vb_frontend().find('.vb_element_cover').remove();
		$().vb_preview_deactive(); 

		$().vb_frontend().find('.vb_element_active').removeClass('vb_element_active');
		if( key!=='content'){
 			var frontend_el = $().vb_frontend().find('.vb_element_preview.vb-el-'+key+'');
 			frontend_el.vb_frontend_element_cover('active');
			
 		}
	
  	 };	
		
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Frontend Element Remove
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
   	$.fn.vb_frontend_element_remove = function(key='') {
		
		if(key==='content'){
				$().vb_frontend().find('.vb_container_preview').html(''); 
		}else if(key==='desktop' || key==='mobile' ){
 			$().vb_frontend().find('.vb_content_preview.vb-content-'+key+' > .vb_container_preview').html('');
		} else{
			$().vb_frontend().find('.vb_element_preview.vb-el-'+ key).animate({opacity: 0}, 200, function() {
				$(this).remove();
				$().vb_container_preview_empty_add();
			}); 
			 
		}
		$().vb_container_preview_empty_add();
 	 };	
	 
 	  
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Frontend Element Action	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/		 
 	$.fn.vb_frontend_element_actions = function() {
	 
		/*************************************************************************************************************************************************************************
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				Frontend Element Hover
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
		**************************************************************************************************************************************************************************/		 
 		$().vb_frontend().on({
			mouseenter: function() { 
				 if($(this).hasClass('vb_element_active')){
					 
				}else{
					var $this= $(this);
					$this.vb_frontend_element_cover();
 			 
				}

             },
            mouseleave: function() {
 				$(this).not('.vb_element_active').find('> .vb_element_cover').remove();
 			}
			
		},'.vb_element_preview');
			  
		/*************************************************************************************************************************************************************************
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				Frontend Element Click
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
		**************************************************************************************************************************************************************************/		
		$().vb_frontend().on('click','.vb_element_preview' ,function(event) {
			
 			event.preventDefault();
			var $this =$(this);
			
			setTimeout(function() {
				if($this.hasClass('vb_element_active')){
				}else{
 				if($this.parents('.vb_wrapper_preview').hasClass('vb_sortable_enable')){
 				}else{
					var key = $this.vb_key();
					$().vb_element_options(key);
				}
				}
			},50);
			$(this).find('#vb_contextmenu').remove();
			
  			event.stopPropagation();
				 
 		});
  
 		$().vb_frontend().on('click','.vb_element_active .vb_element_options ' ,function(event) {
			event.preventDefault();
			$().vb_element_close();
			$(this).find('#vb_contextmenu').remove();
 			event.stopPropagation();
			 
 		}); 
		/*************************************************************************************************************************************************************************
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Frontend Element Parant
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
		**************************************************************************************************************************************************************************/	
		$().vb_frontend().on('click','.vb_element_parent' ,function(event) {
			event.preventDefault();
			
			
 			var key = $(this).parents('.vb_element_preview').first().parents('.vb_element_preview').first().vb_key();
			$().vb_element_options(key);
			$(this).find('#vb_contextmenu').remove();
  			event.stopPropagation();
		}); 
		/*************************************************************************************************************************************************************************
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Frontend Element Parant
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
		**************************************************************************************************************************************************************************/	
		$().vb_frontend().on('click','.vb_element_preview:has(>.vb_element_cover_hide)' ,function(event) {
 				$('.vb_frontend').removeClass('vb_frontend_'+$().vb_frontend_dock()+'_hide_active');
	
				setTimeout(function() {
					$('.vb_frontend').addClass('vb_frontend_'+$().vb_frontend_dock());
					setTimeout(function() {
							$('.vb_frontend').addClass('vb_frontend_'+$().vb_frontend_dock()+'_active');
					}, 10);
				}, 10);
				$().vb_frontend().find('.vb_element_cover').removeClass('vb_element_cover_hide');
 		 
		}); 
		  
		/*************************************************************************************************************************************************************************
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Frontend Element ContextMenu
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
		**************************************************************************************************************************************************************************/	
		$().vb_frontend().on('click', ".vb_element_contextmenu", function(event) {
  		 	event.preventDefault();
			var element = $(this).parents('.vb_element_preview,.vb_column_preview,.vb_content_preview,.vb_element_additives_column').first();
 		 
			$(this).find('#vb_contextmenu').remove();
			element.vb_contextmenu($().vb_preview(),event);
 			event.stopPropagation();
         });  
		 
		if(!vb.developer){
		$().vb_frontend().on("contextmenu", '.vb_column_preview,.vb_element_preview,.vb_content_preview',function(event) {
			event.preventDefault();
			$(this).vb_contextmenu($().vb_preview(),event);
			event.stopPropagation();
		}); 
		} 
		$().vb_preview().vb_contextmenu_action();
		$().vb_contextmenu_remove();

		/*************************************************************************************************************************************************************************
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Frontend Element Remove
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
		**************************************************************************************************************************************************************************/	
  		$().vb_frontend().on('click','.vb_element_remove' ,function(event) {
			event.preventDefault();
  			 var key = $(this).parents('.vb_element_preview').first().vb_key();
   			$().vb_element_remove(key);
			
			$(this).find('#vb_contextmenu').remove();
 			event.stopPropagation();
  		});
			
		 
	};
 

})(jQuery);