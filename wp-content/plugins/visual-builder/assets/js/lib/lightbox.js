(function($) {
	 'use strict';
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
		
																				Light Box Open
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/   
    $.fn.vb_lightbox_open = function() { 
		var $body=$(this).parents('body').last();

		var all_image='';   
		var count=0;
        var this_image = $(this).attr('href');
 		var this_caption='';
		if($(this).parents('[class*="vb-img-"]').first().find('.vb-txt-caption').length > 0){
				this_caption = $(this).parents('[class*="vb-img-"]').first().find('.vb-txt-caption').text();
		}
        var this_index = 0;
		
  		$body.find('[class*="vb-el-"]').find('.vb-image-lightbox').each(function(index, element) {
        	index = index+1;
			count++;
 			var image=$(this).attr('href');
 			var caption='';
			if($(this).parents('[class*="vb-img-"]').first().find('.vb-txt-caption').length > 0){
				 caption = $(this).parents('[class*="vb-img-"]').first().find('.vb-txt-caption').text();
			}
			
			all_image+='<div class="vb-lightbox-item" data-src="'+image+'"  data-item="'+count+'">'+caption+'</div>';
 			
			 if (image === this_image) {
                this_index = count;
            }
			
		});
 		
 
 		var lightbox='';
		
		var counter =this_index+' / '+count;
		lightbox+='<div class="vb-lightbox">';
			lightbox+='<div class="vb-lightbox-data" data-count="'+count+'">';
				lightbox+=all_image;
			lightbox+='</div>';
			lightbox+='<div class="vb-lightbox-outer"></div>';
			lightbox+='<i class="vb-lightbox-close vbicon-close"></i>';
			lightbox+='<i class="vb-lightbox-nextbig vbicon-arrow-right"></i>';
			lightbox+='<i class="vb-lightbox-prevbig vbicon-arrow-left"></i>';
			lightbox+='<div class="vb-lightbox-img" image-id="'+this_index+'">';
			lightbox+='<img src="'+this_image+'" class="vb-lightbox-targetimg" alt="#"/>';
 			lightbox+='</div>';
			lightbox+='<div class="vb-lightbox-bottom">';
			
 			lightbox+='<h3>'+isset(this_caption)+'</h3>';
			lightbox+='<span>'+counter+'</span>';
			lightbox+='</div>';
		lightbox+='</div>';
		
 		if($body.find('.vb-lightbox').length > 0){
		$body.find('.vb-lightbox').remove();
 		} 
		$body.find('footer').append(lightbox);

		 setTimeout(function() {
 			$body.find('.vb-lightbox').addClass('vb-lightbox-active');
		}, 50);
		
	};
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																				Light Box Prev
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 
		$.fn.vb_lightbox_prev = function() { 
			var $body=$(this).parents('body').last();
 			var count =parseInt($body.find('.vb-lightbox-data').attr('data-count'));
			var image_id= parseInt($body.find('.vb-lightbox-img').attr('image-id'));
 			var prev_id = image_id - 1;
			if(prev_id<1){
				prev_id = count;
			} 
			
			var prev=$body.find('.vb-lightbox-data').find('[data-item='+prev_id+']');
  			var image=isset(prev.attr('data-src'));
 			$body.find('.vb-lightbox-img').html('').attr('image-id',prev_id).append('<img src="'+image+'" class="vb-lightbox-targetimg" alt="#"/>');
			
			 var caption=isset(prev.html());
  			$body.find('.vb-lightbox h3').html('').append(caption);
			
 			var counter =prev_id+' / '+count;
 			$body.find('.vb-lightbox span').html('').append(counter);
		};
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																				Light Box Next
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 
 		$.fn.vb_lightbox_next = function() { 
			var $body=$(this).parents('body').last();
			var count =parseInt($body.find('.vb-lightbox-data').attr('data-count'));
			var image_id= parseInt($body.find('.vb-lightbox-img').attr('image-id'));
 			var next_id = image_id + 1;
			if(next_id>count){
				next_id = 1;
			} 
			
			
			var next=$body.find('.vb-lightbox-data').find('[data-item='+next_id+']');
  			var image=isset(next.attr('data-src'));
 			$body.find('.vb-lightbox-img').html('').attr('image-id',next_id).append('<img src="'+image+'" class="vb-lightbox-targetimg" alt="#"/>');
			
			 var caption=isset(next.html());
  			$body.find('.vb-lightbox h3').html('').append(caption);
			
 			var counter =next_id+' / '+count;
 			$body.find('.vb-lightbox span').html('').append(counter);
		};
		
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																				Light Box Close
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/  
	$.fn.vb_lightbox_close = function() { 
		var $body=$(this).parents('body').last();
		$(this).parents('.vb-lightbox').off();
		$(this).parents('.vb-lightbox').removeClass('vb-lightbox-active');
		setTimeout(function() {
			$body.find('.vb-lightbox').remove();
		}, 350);
	}; 
	/******************************************************************************************************************************************************
	******************************************************************************************************************************************************
		
																				Light Box 
																				
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/ 
	
	$.fn.vb_lightbox = function() { 
 		if(vb_js.vb_preview!=='true'){
  			$(document).on('click','.vb-image-lightbox',function(event) {
				event.preventDefault();
				if(!$(this).parents('[class*="vb-el-"]').find('.vb-btn-lightbox').length){
 				$(this).vb_lightbox_open();
				} 
				event.stopPropagation();

			});
			
			$(document).on('click','.vb-btn-lightbox',function(event) {
				event.preventDefault();
				var $lightbox = $(this).parents('[class*="vb-el-"]').find('.vb-image-lightbox');
  				$lightbox.vb_lightbox_open();
 				event.stopPropagation();

			});
			
			
			$(document).on('click','.vb-lightbox-prevbig',function(event) {
				event.preventDefault();
				$(this).vb_lightbox_prev();
				event.stopPropagation();
       		});
			$(document).on('click','.vb-lightbox-nextbig',function(event) {
				event.preventDefault();
				$(this).vb_lightbox_next();
				event.stopPropagation();
 			});
 		
			 $(document).on('keydown', function(event) {
				if (event.keyCode === 37) {
				$(this).vb_lightbox_prev();
				}
			 });
			 $(document).on('keydown', function(event) {
				if (event.keyCode === 39) {
					$(this).vb_lightbox_next();
 				}
      		  });
			
			$(document).on('click','.vb-lightbox-close',function(event) {
				event.preventDefault();
 				$(this).vb_lightbox_close();
				event.stopPropagation();
				
			});			 
			
		}
	};



   
}(jQuery));