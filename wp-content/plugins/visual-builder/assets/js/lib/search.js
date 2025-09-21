(function($) {
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																				Search Key Up
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/   
   
	$.fn.vb_search_keyup = function() {
		var element = $(this).parents('.vb-search-wrap');
		var val = $(this).val();
		var data_val= $(this).attr('data-search');
			
		if(val !== data_val){	
			$(this).parents('.vb-search-wrap').first().css({
			'--vb-menu-tp': $(this).parents('.vb-search').outerHeight() + 'px',
			});
			element.addClass('vb-search-ajax-active');
			var data_key = Math.floor(Math.random() * 9999999999);
			var product_cat = $(this).parent().find('select').val();
			var search_ajax = element.find('.vb-search-ajax');
			search_ajax.attr('data-key',data_key);
			search_ajax.html('');
			$(this).attr('data-search',val);
			  
			if(val !== ''){
							
				search_ajax.addClass('vb-ajax-loading');
				var dataajax = {};
				dataajax['action'] = 'vb_search_ajax';
				dataajax['search'] = val;
				dataajax['cats'] = product_cat;
								  
				setTimeout(function(){  
					if(search_ajax.attr('data-key') ==data_key){
						$.ajax({
							type: "POST",
							dataType: "html",
							url: vb_js.ajaxurl,
							data: dataajax,
							success: function(data) {
								var $data = $(data);
								search_ajax.html('');
								if ($data.length) {
									element.find('.vb-search-ajax[data-key="'+data_key+'"]').append($data);
								}
								element.find('.vb-search-ajax[data-key="'+data_key+'"]').removeClass('vb-ajax-loading');
							},
							error: function(jqXHR, textStatus, errorThrown) {
								$loader.html(jqXHR + " :: " + textStatus + " :: " + errorThrown);
							} 
						});
				}}, 500); 
				
			}else{
				search_ajax.removeClass('vb-ajax-loading');
				search_ajax.html('');
				element.removeClass('vb-search-ajax-active');	
			}
		}
	 
	 };
   	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																				Search All Close
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/   
 	 $.fn.vb_search_all_close = function() {
 				$(this).find('.vb-search-wrap').each(function() {
					$(this).find('.vb-search-ajax').removeClass('vb-ajax-loading ');
  					$(this).find('.vb-search-ajax').html('');
					$(this).removeClass('vb-search-ajax-active');

				}); 
	 };
   	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																				Search Close
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/  
	 
 	 $.fn.vb_search_close = function() {
 		var element = $(this).parents('.vb-search-ajax-active').first();
			element.find('.vb-search-ajax').removeClass('vb-ajax-loading ');
			element.find('.vb-search-ajax').html('');
			element.removeClass('vb-search-ajax-active');	

	 };
   
   	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																				Search
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/  
    $.fn.vb_search = function() { 
 		if(vb_js.vb_preview!=='true'){
 
		jQuery(document).on("keyup", ".vb-search input", function() {
			$(this).vb_search_keyup();
		 
		});
	
		/******************************************************************************************************************************************************
		******************************************************************************************************************************************************
			
																					Search Close
																					
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 
        jQuery(document).on("click",function (event) {
	  		if ($(event.target).closest(".vb-search-ajax-drop,.vb-search,.vb-sub-search").length === 0) {
				$(this).vb_search_all_close();
			}
		});
 		jQuery(document).on("click",'.vb-search-ajax-close',function () {
			$(this).vb_search_close();
		
		 });
		}
		
 	};
}(jQuery));		