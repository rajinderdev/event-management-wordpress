(function($) {
    
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																				Isset
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/   
 
 
  	$.fn.vb_key = function() {
		var lastKey = null;
		
		this.each(function() {
			var classes = $(this).attr('class') || '';
			var matches = classes.match(/\bvb-el-(\w+)\b/g);
			if (matches) {
				matches.forEach(function(fullClass) {
					lastKey = fullClass.replace('vb-el-', '');
				});
			}
		});
		
		return lastKey;
	}; 
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																				Sub Key
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/   	
  	$.fn.vb_sub_key = function() {
		var lastKey = null;
		
		this.each(function() {
			var classes = $(this).attr('class') || '';
			var matches = classes.match(/\bvb-sub-(\w+)\b/g);
			if (matches) {
				matches.forEach(function(fullClass) {
					lastKey = fullClass.replace('vb-sub-', '');
				});
			}
		});
		
		return lastKey;
	}; 	
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																				Isset
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/   		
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
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																			Sticky
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/  
 	$.fn.vb_navbar_sticky = function() {
	  
		var main_sticky = $(this).offset().top + 100;
		var $this=$(this);
		$(window).on('scroll', function() {
			var top =$(window).scrollTop();
			var height_sticky = main_sticky;
				
			if (top > height_sticky) {
					
				$this.addClass('vb-sticky-start');
 				$this.show(1, function() {
						
                 	$this.addClass('vb-sticky-enable');
					var $position = jQuery("#wpadminbar").css('position');
					if($position==='fixed'){
						var top_height = jQuery("#wpadminbar").height();
						 
						if(top_height!== undefined){
							top_height = top_height;
						}else{
							top_height=0;
						}
					}
					 
				 	$this.prevAll().each(function() {
 						if($(this).hasClass('vb-sticky-enable')){
							var this_height = $(this).height();
							if(this_height!== undefined){
								top_height = top_height + this_height;
							} 
						}
					});
 					if($this.hasClass('vb-sticky-enable')){
						$this.css({"--vb-sticky-mg": top_height + "px"});
					}
				});	 
					
			} else { 
				$this.css({
					"--vb-sticky-mg": ""
				});
				$this.removeClass('vb-sticky-enable');
				$this.removeClass('vb-sticky-start'); 
				$this.find('.vb-nav-category-menu > li').each(function(index, element) {
						$(this).removeClass('vb-menu-active').removeAttr('style'); 		 
				});  
 
			} 
		});
 	};   
 
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																		Offset Left
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 
	 $.fn.vb_offset_start = function() {
		if($(this).length > 0){
			var left = $(this).offset().left;
			return left;
		} else {
			return '';    
		}
	};
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																		Offset Right
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/
 	$.fn.vb_offset_end = function() {
		if($(this).length > 0){
			var windowWidth = $(window).width();
			var right = windowWidth - ($(this).offset().left + $(this).outerWidth());
				return right;
			} else {
				return '';	
			}
	};
			
	
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																		Drop Active
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 	
	$.fn.vb_drop_active = function(active='hover') {
		
		if($(this).parents('.vb-menu-section ').length === 0){
	
			var $body=$(this).parents('body').last();
		
			 jQuery(this).addClass('vb-menu-'+active);
			 
			var currentDropTp = parseInt($(this).css('--drop-tp'), 10); 
			var currentHeight = $(this).height(); 
	
			 if (currentDropTp !== currentHeight) {
				 $(this).css('--drop-tp', currentHeight + 'px');
			}
					
			var $drop = $(this).find('> .vb-drop').first();
			
			
			/*************************** Full Width *******************/
			if( $(this).hasClass('vb-menu-full-width')){
				
				var $full_width = parseFloat($body.width());
				var $drop_offset_start = $drop.vb_offset_start();
				if($(this).parents('.vb-middle-navbar ').length > 0){
					
					$full_width=$(this).parents('.vb-middle-navbar').outerWidth();
					
					$nav_offest_start= $(this).parents('.vb-middle-navbar').vb_offset_start() ;
					$drop_offset_start = $drop_offset_start - ($nav_offest_start - 1);
	 
				}  
				if($(this).parent('[class*="vb-nav-"]').length === 0){
					//var $drop_offset_start = $drop.vb_offset_start();
					$full_width=$full_width - $drop_offset_start;
				}
				
				$(this).css({
					'--drop-custom-wt': Math.floor($full_width) + 'px',
				});
			}
			 
			 
			/*************************** Offest End *******************/
	
			var $drop_offset_end = $drop.vb_offset_end();
			if($(this).parents('.vb-middle-navbar').length > 0){
				$drop_offset_end =$drop_offset_end - $(this).parents('.vb-middle-navbar').vb_offset_end() ;
			}	
		 
			
			if ($drop_offset_end < 0) {
				$drop.addClass('vb-drop-inverse');
				$drop.css({
					'--drop-inverse-st': Math.floor($drop_offset_end) + 'px',
				});
			}  
			
			
			$drop.removeClass('vb-none-pointer');
		}
			
	};
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																		Drop DeActive
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 
	$.fn.vb_drop_deactive = function(active='hover') {
		if($(this).parents('.vb-menu-section ').length === 0){
			jQuery(this).removeClass('vb-menu-'+active);
				 
			var $this = $(this);
			var $drop =  $this.find('> .vb-drop');
			$drop.addClass('vb-not-pointer');
			setTimeout(function() {
				$drop.removeClass('vb-not-pointer');
			},300);
		}
   			 
		 
	};	 
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																		Nav Mouse Hover
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 
 
  	 $.fn.vb_menu_hover = function() {
 
		 $('body').on({
			mouseenter: function() {
 
				 var $body=$(this).parents('body').last();
  				 if ($body.width() > 1024){
					$(this).vb_drop_active();
				 }
			},
			mouseleave: function() {
				var  $body=$(this).parents('body').last();
				if ($body.width() > 1024){
				$(this).vb_drop_deactive();
				}
			}
		}, '.vb-menu:not(.vb-menu-clicked) > li:has(> .vb-drop)'); 
	 };
/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																		Drop Active
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 	
	$.fn.vb_cat_sub = function() { 
			var currentDropTp = parseInt($(this).css('--drop-tp'), 10); 
			var currentHeight = $(this).height(); 
	
			 if (currentDropTp !== currentHeight) {
				 $(this).css('--drop-tp', currentHeight + 'px');
			}
 	};
			 
 	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																		Nav Pointer
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 
  
  	 $.fn.vb_menu_pointer = function() {
		var $this = $(this);
 		var $body=$this.parents('body').last();
 
		if ($body.width() < 1024){

		 var li =  $this.parents('li').first();
	 
		
		if (li.hasClass('vb-menu-active')) {
	 
			li.find('.vb-menu-active').each(function(index, element) {
				$(this).removeClass('vb-menu-active');
			});
			li.removeClass('vb-menu-active');
		} else {
			li.parent().find('.vb-menu-active').each(function(index, element) {
				$(this).removeClass('vb-menu-active');
			});
			li.addClass('vb-menu-active');
		}
		}
		
	 }
 
	  
 	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																	Menu Clicked
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 
 	 $.fn.vb_menu_acitve = function() {

		var $this = $(this).parent();
		if($this.children('.vb-drop').length>0){
			 if ($this.hasClass('vb-menu-active')) {
				 $this.removeClass('vb-menu-active');
				 $this.vb_drop_deactive('active');
			} else {
				$this.addClass('vb-menu-active');
				 $this.vb_drop_active('active');
			}
		}
	};
	 $.fn.vb_menu_deacitve = function() {
          $(this).find('.vb-menu-active').each(function() {
 			 $(this).removeClass('vb-menu-active');
		 	 $(this).vb_drop_deactive('active');

         });
        
  			 
 	};	
 		
  
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																	Sub Type Side
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 
  	 $.fn.vb_side_active = function() {
		var $this=$(this);
		var $body=$this.parents('body').last();
		if ( $this.nextAll('.vb-drop').length>0 && ( $this.parents('.vb-sub-side').length>0 ||  $body.width() < 1024)){
  		event.preventDefault();
 	 
		 $body.find('.vb-side').remove();
		var $nav =	 $this.parents('[class*="vb-nav-"]');
 		var $data_key =	$nav.parent().vb_key();
		
		var $drop =	'';
 
		 $this.parent().find('> .vb-drop').each(function() {
 			  $drop+= $(this).clone().removeClass('vb-drop-first vb-drop-cat vb-not-pointer').prop('outerHTML');
          });
 		 		
		
		var $class='';
		var $heading='';
		var $icon='';
		var $icon_style='';
		if( $this.find('span').first().length>0){
			if( $this.find('> span').first().is('.vb-twoline')){
 			 $heading = $this.find('.vb-twoline > span').first().html();
			}else{
			 $heading = $this.find('span').first().html();
			}
		}
		if( $this.find('i').first().length>0){
 			$icon =  $this.find('i').first().attr('class');
			if( $this.find('i').first().hasClass('vb-menu-icon-image')){
			$icon_style  =  $this.find('i').first().attr('style');
			}
 		}
 
		if( $this.parent().find('> .vb-sub-heading').first().length>0){
			 $heading =	 $this.parent().find('> .vb-sub-heading').first().html();
 			 $icon = $this.parent().find('.vb-sub-heading').attr('class');
			 
		}
		if(!isset($heading)){
			$icon='';
		}
		
		if($nav.hasClass('vb-nav-search')){
			$class+=' vb-side-search';	
		}
 		
		if($nav.hasClass('vb-nav-cart')){
			$class+=' vb-side-cart';	
		}
		if($nav.hasClass('vb-nav-social')){
			$class+=' vb-side-social';	
		}
 		 
		if($nav.hasClass('vb-sub-icon-boxed')){
			$class+=' vb-sub-icon-boxed';	
		}
 		  
		 
		 
 		var $html='';
	  
		$html+='<div class="vb-side '+$class+'  vb-sub-'+$data_key+'">';
 			$html+='<div class="vb-side-middle">';
			
				$html+='<div class="vb-side-heading vb-txt-heading '+$icon+'" style="'+$icon_style+'">';
					if(isset($heading)){
						$html+='<span >'+$heading+'</span>';
					}
					$html+='<a class="vb-side-close  vbicon-close"></a>';
				$html+='</div>';
				
				$html+='<div class="vb-side-wrap">';
 					$html+=$drop;
 				$html+='</div>';
				
			$html+='</div>';
		$html+='</div>';
		 $html = $($html);
		if (  $body.width() < 1024){
			$html.find('div.vb-menu-section').each(function() {
			 $(this).find('> .vb-drop').unwrap();
			});
		 
 		 }
		$html.find('.vb-side-wrap > .vb-drop > div.vb-menu-section > .vb-drop,.vb-drop > .vb-drop').each(function() {
			$(this).unwrap();
		});
		$html.find('.vb-drop > .vb-drop').each(function() {
			$(this).unwrap();
		});		 
		 
  		 $this.parents('body').append($html);
		setTimeout(function() {
			 $body.find('.vb-side').addClass('vb-side-active');
 		}, 50);
		}
		
	 };
	 
	$.fn.vb_side_close = function() {
		var $body=$(this).parents('body').last();
 		 $body.find('.vb-side').removeClass('vb-side-active');
		setTimeout(function() {
		 $body.find('.vb-side').remove();
 		}, 300); 
	};
 
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																				vb_header
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/   
	$.fn.vb_header = function() {
		var $this=$(this);
		$this.find('.vb-sticky-top').each(function() {
             $(this).vb_navbar_sticky();
         });
        
		if( $this.is('.vb-sticky-top')){
			$this.vb_navbar_sticky();
 		}
 
		$this.vb_menu_hover();
		$this.find('.vb-cat-sub').vb_cat_sub();
		
		if(vb_js.vb_preview!=='true'){

 		jQuery(document).on("click", ".vb-menu-clicked:not(.vb-sub-side) > li:has(> .vb-drop) > a", function(event) {
		 	event.preventDefault(); 
 				$(this).vb_menu_acitve();
				
				event.stopPropagation();
		});
 		jQuery(document).on("click", ".vb-pointer", function(event) {
			event.preventDefault(); 

 			$(this).vb_menu_pointer();
			event.stopPropagation();
		 });
		jQuery(document).on("click",'[class*="vb-nav-"].vb-menu > li:has(>.vb-drop) > a',function (event) {
	 
 				$(this).vb_side_active();
 		});
		
		jQuery(document).on("click",'.vb-side .vb-side-close',function () {
		 	event.preventDefault(); 
 				$(this).vb_side_close();
				event.stopPropagation();
 		}); 
		}
		
	 } ;
 
}(jQuery));