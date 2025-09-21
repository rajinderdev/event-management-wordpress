(function($) {
 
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
		
																				ArrayPelace
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/
	function arrayReplace(object_1={},object_2='') {
		var object_main =Object.assign({}, object_1);
		var object_new=object_main;
		
		if (typeof object_main === 'object') {
 		jQuery.each(object_main, function( old_key,old_value) {
 				if (typeof object_2 === 'object') {
  				jQuery.each(object_2, function( new_key,new_value) {
 					object_new[new_key]=new_value;
				});
				}
 		});
		}
		return object_new;
	} 
		
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																				Tab Ajax
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/
 			
	$.fn.vb_tab_ajax = function() {

            var $this = $(this);
			$this.parent().find('.vb-tab-active').removeClass('vb-tab-active');
			$this.addClass('vb-tab-active');
			
            var $element = $(this).parents('.vb-ajax-tabs');
			
			var $base64 =$element.find('.vb-data-ajax').html();
 			
			var $secret_key = $element.find('.vb-data-ajax').attr('secret-key');
		 	var $tab_key = $this.attr('tab-key');
			
		//	var $tab_data = vb_empty(vb_empty($data,'tabs'),$tab_key);
		
			//$data = arrayReplace($data,$tab_data);
 			$element.addClass('vb-ajax-loading'); 	
			
       		$element.find('.vb-btn-load-more').attr('data-page', '2');
			var $more_page =2;
    
			var $slider = false;

            if ($element.hasClass('vb-slider')) {
                var $slider = true;
				var height =$element.find('.vb-slider-content').height();
				var width =$element.find('.vb-slider-content').width();
				$element.find('.vb-slider-content').css({'height':height+'px','width':width+'px'});
             }  
   			 
			$.ajax({
				type: "POST",
			 	dataType: "json",
				url: vb_js.ajaxurl,
				data:{
					action :'vb_post_list',
					post_ajax :1,
					base64 :$base64,
					secret_key :$secret_key,
					 tab_key :$tab_key,
					 pageNumber :1,

 					_wpnonce :vb_js.nonce,
 					
				},
			    success: function(response) {
					if (response.success) {
						var html = response.data.html || '';
						var last_page = response.data.last_page;
			
						html = html.replaceAll("vb-post-", "vb-new-post vb-post-");
						var $html = $(html);
			
						if ($html.length) {
							if ($slider === true) {
								$element.find('.vb-slider-wrap').remove();
								$element.find('.vb-slider-content').prepend('<div class="vb-item-list">' + html + '</div>');
							} else {
								$element.find('.vb-item-list').html('').append($html);
							}
			
							$element.removeClass('vb-ajax-loading');
						}
			
						if (last_page) {
							$element.find('.vb-btn-load-more').addClass('vb-load-more-hide');
						} else {
							$element.find('.vb-btn-load-more').removeClass('vb-load-more-hide');
						}
			
						setTimeout(function() {
							if ($slider === true && jQuery().vb_slider) {
								$element.vb_slider();
								$element.find('.vb-slider-content').css({ 'height': '', 'width': '' });
							}
						}, 20);
			
						setTimeout(function() {
							$element.find('.vb-new-post').removeClass('vb-new-post');
							if ($element.vb_countdown) {
								$element.vb_countdown();
							}
						}, 40);
					}
				},
				error: function(jqXHR, textStatus, errorThrown) {
					$loader.html(jqXHR + " :: " + textStatus + " :: " + errorThrown);
				}
			}); 
		};
 
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																			Load More
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 			
		$.fn.vb_load_more_ajax = function() {
            var $this = $(this);
			var $element = $(this).parents('[class*="vb-el-"]').first();
 			
			var $base64 = $element.find('.vb-data-ajax').html();
			var $secret_key = $element.find('.vb-data-ajax').attr('secret-key');
		
		 	var $tab_key = $element.find('.vb-tab-active').attr('tab-key');
 	
			var $pageNumber = parseInt($this.attr('data-page'));
 		 
			$this.addClass('vb-loading'); 			 
			 $.ajax({
				type: "POST",
				dataType: "json",
				url: vb_js.ajaxurl,
				data:{
					action :'vb_post_list',
					post_ajax :1,
  					base64 :$base64,
					secret_key :$secret_key,
					 tab_key :$tab_key,
					 pageNumber :$pageNumber,
 					_wpnonce :vb_js.nonce,
				},
				success: function(response) {
					if (response.success) {
					var html = response.data.html || '';
					var last_page = response.data.last_page;
						
					html = html.replaceAll("vb-post-", "vb-new-post vb-post-");
 					var $html = $(html);
  					if ($html.length) {
              		   $element.find('.vb-item-list').append($html);
                       $this.removeClass('vb-loading');
            
					}
					
					$pageNumber++;
                    $this.attr('data-page', $pageNumber);
				 
						if (last_page) {
							$element.find('.vb-btn-load-more').addClass('vb-load-more-hide');
						} else {
							$element.find('.vb-btn-load-more').removeClass('vb-load-more-hide');
						}
					
					setTimeout(function() {
							$element.find('.vb-new-post').each(function(index, element) {
						 		$(this).removeClass('vb-new-post');
							});
							 if ($element.vb_countdown) {
								$element.vb_countdown();
							}  
					}, 20);
					 
					}
				},
				error: function(jqXHR, textStatus, errorThrown) {
					$loader.html(jqXHR + " :: " + textStatus + " :: " + errorThrown);
				}
			}); 
 
		}
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																			Pagination Ajax
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 	
		$.fn.vb_pagination_ajax = function() {

             var $element = $(this).parents('[class*="vb-el-"]').first();
            var key = $element.vb_key();
             var x = $element.offset().top;
            window.scrollTo(0, x - 60);
             var link = jQuery(this).attr('href');
            $element.addClass('vb-ajax-loading');
 
            jQuery('.vb-pagination-ajax').load(link + ' .vb-el-' + key + '  .vb-pagination-ajax', function() {
                $element.find('.vb-pagination-ajax').fadeIn(0);
                $element.find(".vb-pagination-ajax").children('.vb-pagination-ajax').unwrap();
            });

            $element.find('.vb-item-list').load(link + ' .vb-el-' + key + '  .vb-item-list', function() {

                $element.find('[class*="vb-post-"]').each(function(index, element) {
                    $(this).addClass('vb-new-post');
                });
                $element.removeClass('vb-ajax-loading');

                window.history.pushState("object or string", "Title", link);

                $element.find(".vb-item-list").children('.vb-item-list').unwrap();
 

                setTimeout(function() {
                    $element.find('.vb-new-post').each(function(index, element) {
                        $(this).removeClass('vb-new-post');
                    });
					 if ($element.vb_countdown) {
							$element.vb_countdown();
						}  
                 }, 20);
                


            });
	};



	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																			Ajax
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 	
    $.fn.vb_ajax = function() {
		if(vb_js.vb_preview!=='true'){
			$(document).on("click",'.vb-ajax-tabs .vb-tbox-wrap .vb-tl-tab', function(event) {
		 		event.preventDefault(); 
 				$(this).vb_tab_ajax();
				event.stopPropagation();
			});

     		 $(document).find(".vb-btn-load-more").on("click", function(event) {
	 			event.preventDefault(); 
 				$(this).vb_load_more_ajax();
				event.stopPropagation();
			});

   		     jQuery(document).on('click', ".vb-pagination-ajax a", function(event) {
				event.preventDefault(); 
 				$(this).vb_pagination_ajax();
				event.stopPropagation();
			});
		}

	};
})(jQuery);