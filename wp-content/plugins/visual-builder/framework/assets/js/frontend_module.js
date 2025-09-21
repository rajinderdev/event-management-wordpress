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
																Frontend Module ADD  
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
   	$.fn.vb_frontend_module = function() {
 
  		 $().vb_frontend().on('click','.vb_element_add,.vb_container_preview' ,function(event) {
			if( $(this).children().length===0){
			event.preventDefault(); 
			var $this =$(this);
			setTimeout(function() {
 				if($this.parents('.vb_wrapper_preview').hasClass('vb_sortable_enable')){
 				}else{
					var key="content";
					var column_key="";
  					
					 key = $this.vb_get_frontend_key();		 
 					 column_key =$this.vb_get_frontend_column_key();
 				 
					$().vb_element_add(key,column_key);
					$().vb_preview().find('#vb_contextmenu').remove();
					
				}
			},50);
		 
  		 	event.stopPropagation();
			 }
		 });
		 
		 $().vb_frontend().on('click','.vb_column_add' ,function(event) {
  		  event.preventDefault(); 
		  $(this).vb_template('library', 'content');
		  event.stopPropagation();
 
		 });
		 
		 
   	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				Frontend Module Draggable
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/  
			
	$.fn.vb_frontend_draggable_to_builder = function() {
 
		$('.vb_frontend .vb_module .vb_module_item').draggable({
			connectToSortable: ".vb_element_list",
			helper: function(){
				return $('<li class="vb_element"></li>');
			},
			revert: "invalid",
			start: function(event, ui) {
				$().vb_contextmenu_remove();
				var data_id = $(this).attr("data-id");
				if(data_id==='navbar' || data_id==='navbar_single'){
					$('.vb_element[data-id="navbar"],.vb_element[data-id="navbar_single"]').each(function() {
                      var navbarhtml = $(this).html();
					  $(this).html('').append(navbarhtml);
                    });
         			 
				}
 			},
			stop: function(event, ui) {
				var id = $(this).attr("data-id");
				var type =  $(this).attr('data-type');
				var index = ui.helper.index();
				var key = ui.helper.vb_get_key();;
 				var column_key = ui.helper.vb_get_column_key();
									
				var new_key = 'k' + $().vb_rand_key();
 				var elements=$().vb_module_new(new_key,key,id,type);
				var end = function(){
					$().vb_frontend().find('.vb_element_preview.vb-el-'+new_key).trigger('click');
				};
					 
				$().vb_element_drop(key,column_key,index,elements);
				
				if(typeof vb_preview_element  !== 'undefined' && typeof vb_preview_element[id] !== 'undefined'){
					if($().vb_frontend_element_drop_preview){
 
						$().vb_frontend_element_drop_preview(key,column_key,index,elements,end);
  
					}
				}else{
					if($().vb_frontend_element_drop){
						$().vb_frontend_element_drop(key,column_key, index,elements,index,end);
					}
				}
				ui.helper.remove();
				
 			event.stopPropagation();
			}
 			   
		});
  			 
	}; 
    
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																				Frontend Module Draggable
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/  
 	$.fn.vb_frontend_draggable_enable = function() {
		if($('.vb_frontend').hasClass('vb_backend_active')){
			$('.vb_frontend').find('.vb_module .vb_module_item').draggable('enable');
		}else{
			$('.vb_frontend').find('.vb_module .vb_module_item').draggable('disable');
		}
		if($().vb_frontend_element_cover_position){
			$().vb_frontend_element_cover_position();
		}
  
	};
 
 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																Frontend Module Drag Start  
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
var dragData = '';
 	
	$(document).on('dragstart','.vb_module_item', function(event) {
		$().vb_contextmenu_remove();

 		if ($(this).parents('.vb_frontend').hasClass('vb_backend_active')){
		}else{
 			$().vb_frontend().addClass('vb_sortable_enable');
 			$('.vb_frontend:not(.vb_backend_active)').find('.vb_module .vb_module_item').draggable('disable');
			
			dragData='dragging';
			var data_id =$(this).attr('data-id');
			event.originalEvent.dataTransfer.setData('text/plain', 'dragging');
			event.originalEvent.dataTransfer.setData('data-id', data_id);
			
			$().vb_frontend().find('.vb_container_preview_cover').each(function(index, element) {
				$(this).remove();
           	});
 			$().vb_frontend().find('.vb_container_preview').each(function() {
                $(this).append('<div class="vb_container_preview_cover"></div>');					
             });
			 
			if(data_id==='navbar' ||  data_id==='navbar_single' ){
				$().vb_frontend().find('.vb_element_preview.vb-element-navbar .vb_container_preview,.vb_element_preview.vb-element-navbar_single  .vb_container_preview').each(function() {
                        $(this).removeClass('vb_container_preview').addClass('vb_none_container_preview');
 				});		 
 			}
			 
 		}
	});
		
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																Frontend Module Drag Start  
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	***************************************************************************************************************************************************************************/
	$(document).on('dragend','.vb_module_item', function(event) {
		//event.preventDefault();
		$().vb_frontend().find('.distance_top,.distance_left,.distance_bottom,.distance_right,.distance_bottom').each(function(index, element) {
			$(this).removeClass('distance_top  distance_left distance_right distance_bottom distance_bottom');
		});
		$().vb_frontend().find('.vb_element_dragover').remove();
		$().vb_frontend().removeClass('vb_sortable_enable');
		$().vb_frontend().find('.vb_element_dragover_acitve').removeClass('vb_element_dragover_acitve');
		$().vb_frontend().find('.vb_none_container_preview').each(function() {
			$(this).removeClass('vb_none_container_preview').addClass('vb_container_preview');
		});	
		$().vb_frontend_element_sortable();
		
		dragData='';
 	});
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																Frontend Module Drag  
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
   	$.fn.vb_frontend_draggable_to_preview = function() {
		 
		/*************************************************************************************************************************************************************************
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																	Frontend  Drag Drop
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
		**************************************************************************************************************************************************************************/
		 
 		 $().vb_preview().on('drop','body,.vb_container_preview', function(event) {
 				event.preventDefault();
				
				 $().vb_frontend().find('.vb_container_preview_cover').each(function(index, element) {
                    $(this).remove();
                });
				var data = event.originalEvent.dataTransfer.getData('text/plain');
				var id = event.originalEvent.dataTransfer.getData('data-id');
				if (data === 'dragging') {
					var el_module = $('.vb_module_item[data-id="'+id+'"]');
					var type =   el_module.attr('data-type');
					var index = $().vb_frontend().find('.vb_element_dragover').index();
  					var key = $().vb_frontend().find('.vb_element_dragover').vb_get_frontend_key();
 					var column_key =  $().vb_frontend().find('.vb_element_dragover').vb_get_frontend_column_key();
 					var new_key = 'k' + $().vb_rand_key();
 					var elements=$().vb_module_new(new_key,key,id,type);
  					  
					var end = function(){
						$().vb_frontend().find('.vb_element_preview.vb-el-'+new_key).trigger('click');
				 
 					}
					
 					$().vb_element_drop(key,column_key, index,elements);
					
					
						if(typeof vb_preview_element  !== 'undefined' && typeof vb_preview_element[id] !== 'undefined'){
 
							if($().vb_frontend_element_drop_preview){
								$().vb_frontend_element_drop_preview(key,column_key,index,elements,end);
							}
						}else{
				 
							if($().vb_frontend_element_drop){
								$().vb_frontend_element_drop(key, column_key,index,elements,end);
							}
						}	
					 
  	
				}
				
				$().vb_frontend().find('.vb_element_dragover').remove();
 
				$().vb_frontend().find('.distance_top,.distance_left,.distance_bottom,.distance_right,.distance_bottom').each(function(index, element) {
					$(this).removeClass('distance_top  distance_left distance_right distance_bottom distance_bottom');
				});
 				$().vb_frontend().find('.vb_none_container_preview').each(function() {
                        $(this).removeClass('vb_none_container_preview').addClass('vb_container_preview');
 				});		 
				
				$().vb_frontend_element_sortable();
 				
				dragData='';
 				event.stopPropagation();
	 
		}); 
		/*************************************************************************************************************************************************************************
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																	Spaceing
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
		**************************************************************************************************************************************************************************/
		$.fn.vb_spacing  = function(direction) {
			var element = $(this);
			var padding = parseInt(element.css('padding-'+direction));
			var border = parseInt(element.css('border-'+direction+'-width'));
			var spacing=0;
			if(isset(padding)){
				spacing = spacing + padding;
			}
			if(isset(border)){
				spacing = spacing + border;
			}
			return spacing;
		};
		/*************************************************************************************************************************************************************************
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																Space
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
		**************************************************************************************************************************************************************************/
 		$().vb_preview().on('dragover','body,.vb_container_preview', function(event) {
			
	 	event.preventDefault();
			var $this =$(this);
 			var data = event.originalEvent.dataTransfer.getData('text/plain');
			var id = event.originalEvent.dataTransfer.getData('data-id');
			
	 	 
 		  if (dragData === 'dragging') {	
		   
				var dragover = '<div class="vb_element_dragover"></div>';
 				if($this.parents('body').length){
				  var body =  $this.parents('body').get(0).getBoundingClientRect();
				}else if($this.is('body')){
				  var body =  $this.get(0).getBoundingClientRect();
				}
				var mouse_left = event.pageX;
				var mouse_top = event.pageY;
				var container = $this;
				if( $this.is('body')){
					container =  $this.find('.vb_container_preview').first();
				}
				var container_height =  container.outerHeight();
				var container_width = container.outerWidth();
				var container_position = container.get(0).getBoundingClientRect();
				var container_position_top = container_position.top - body.top + container.vb_spacing('top') + 10;
				var container_position_left = (container_position.left - body.left) + container.vb_spacing('left')  + 10;
				var container_position_bottom = container_position_top + container_height - container.vb_spacing('bottom')  - 40;
				var container_position_right = container_position_left +container_width - container.vb_spacing('right') - 40;
				var distance_top = Number.MAX_SAFE_INTEGER;
				var distance_left = Number.MAX_SAFE_INTEGER;
				
				var elements =  $this.children('.vb_element_preview');
			 
							
				elements.each(function() {
					var element = $(this).get(0).getBoundingClientRect();
					var position_top = element.top - body.top;
					var position_left = element.left - body.left;
					var currentDistance_top = Math.abs(mouse_top - position_top);
					var currentDistance_left = Math.abs(mouse_left - position_left);
					if (currentDistance_top < distance_top) {
							distance_top = currentDistance_top;
					} 
					if (currentDistance_left < distance_left) {
						distance_left  = currentDistance_left ;
					} 
				});
				
				elements.each(function(index) {
					var element = $(this).get(0).getBoundingClientRect();
					var position_top = element.top - body.top;
					var position_left = element.left - body.left;
					var currentDistance_top = Math.abs(mouse_top - position_top);
					var currentDistance_left = Math.abs(mouse_left - position_left);
					
					if (currentDistance_top === distance_top) {
						if(!$(this).is('.distance_top')){
						$(this).addClass('distance_top');
						}
					} else{
						 $(this).removeClass('distance_top');
					}
					
					if (currentDistance_left === distance_left) {
						if(!$(this).is('.distance_left')){
						$(this).addClass('distance_left');
						}
 					} else{
						$(this).removeClass('distance_left');
					}
					
					var height = $(this).outerHeight();
					var width = $(this).outerWidth();
					var currentDistance_bottom = Math.abs(mouse_top - (position_top + height));
					var currentDistance_right = Math.abs(mouse_left - (position_left + width));
					
					if(currentDistance_bottom < currentDistance_top){
						if(!$(this).is('.distance_bottom')){
							$(this).addClass('distance_bottom');
						}	
 					}else{
						$(this).removeClass('distance_bottom');
					}
					
					if(currentDistance_right < currentDistance_left){
						if(!$(this).is('.distance_right')){
							$(this).addClass('distance_right');
						}	
 					}else{
						$(this).removeClass('distance_right');
					}
				}); 
				if( container.children('.vb_element_preview').length ){
  					
					if(mouse_top < container_position_top || mouse_left < container_position_left){
						if (!container.children().first().is('.vb_element_dragover')) {
							$().vb_frontend().find('.vb_element_dragover').remove();
							container.prepend(dragover);
						}
						
					}else if(mouse_top > container_position_bottom || mouse_left > container_position_right){
												
						if (!container.children().last().is('.vb_element_dragover')) {
							$().vb_frontend().find('.vb_element_dragover').remove();
							container.append('<div class="vb_element_dragover"></div>');
						}
						
						
					} else{
						if(container.find('.distance_top.distance_left').length > 0){
							
							if(container.find('.distance_top.distance_left').is('.distance_bottom.distance_right')){
								
								if(!container.find('.distance_top.distance_left.distance_bottom.distance_right').last().next().is('.vb_element_dragover')){
									$().vb_frontend().find('.vb_element_dragover').remove();
    								container.find('.distance_top.distance_left.distance_bottom.distance_right').last().after(dragover);
								} 
 								
  							}else if(container.find('.distance_top.distance_left').is('.distance_bottom')){
								if(!container.find('.distance_top.distance_left.distance_bottom').last().next().is('.vb_element_dragover')){
									$().vb_frontend().find('.vb_element_dragover').remove();
									container.find('.distance_top.distance_left.distance_bottom').last().after(dragover);
								}
 							
 							}else if(container.find('.distance_top.distance_left').is('.distance_right')){
								if(!container.find('.distance_top.distance_left.distance_right').last().next().is('.vb_element_dragover')){
									$().vb_frontend().find('.vb_element_dragover').remove();
									container.find('.distance_top.distance_left.distance_right').last().after(dragover);
								}
 							
 							}else{
								if(!container.find('.distance_top.distance_left').first().prev().is('.vb_element_dragover')){
									$().vb_frontend().find('.vb_element_dragover').remove();
									container.find('.distance_top.distance_left').first().before(dragover);
								}
							}
							
						}else if(container.find('.distance_top').length > 0){
							
 							if(container.find('.distance_top').is('.distance_bottom')){
								if(!container.find('.distance_top.distance_bottom').last().next().is('.vb_element_dragover')){
								$().vb_frontend().find('.vb_element_dragover').remove();
								container.find('.distance_top.distance_bottom').last().after(dragover);
								}
								
 							}else{
								if(!container.find('.distance_top').first().prev().is('.vb_element_dragover')){
								$().vb_frontend().find('.vb_element_dragover').remove();
 								container.find('.distance_top').first().before(dragover);
								}
								
							}
 							
						}else if(container.find('.distance_left').length > 0){
							
							if(container.find('.distance_left').is('.distance_right')){
								if(!container.find('.distance_left.distance_right').last().next().is('.vb_element_dragover')){
									$().vb_frontend().find(dragover).remove();
  									 container.find('.distance_left.distance_right').last().after(dragover);
								}
							}else{
								if(!container.find('.distance_left').first().prev().is('.vb_element_dragover')){
									$().vb_frontend().find('.vb_element_dragover').remove();
  									container.find('.distance_left').first().before(dragover);
								}
							}
 						} 
					}
 				}else{
					if (!container.children().last().is('.vb_element_dragover')) {
 					$().vb_frontend().find('.vb_element_dragover').remove();
					container.append(dragover);
					}
				} 
		 
 			 }
			event.stopPropagation();
		 
			 
 		});
 	};			
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																	Frontend  Drag Leave
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$.fn.vb_container_preview_empty_add = function(timer=0) {
		setTimeout(function() {
 		$().vb_frontend().find('.vb_container_preview .vb_container_preview').each(function() {
		var $this = $(this);
  		if($this.children('.vb_element_preview:not(.vb_sortable_item_enable)').length ){
 		}else{
			$this.addClass('vb_container_preview_empty');
		}
  		});
		},timer);
	};
 	$.fn.vb_container_preview_empty_remove = function(timer=0) {
		setTimeout(function() {
 		$().vb_frontend().find('.vb_container_preview .vb_container_preview').each(function() {
		var $this = $(this);
  		if($this.children('.vb_element_preview:not(.vb_sortable_item_enable)').length ){
			$this.removeClass('vb_container_preview_empty');
		} 
  		});
		},timer);
	};
		

})(jQuery);