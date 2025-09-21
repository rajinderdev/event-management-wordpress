(function($) {
	 'use strict';
	 
	 $.fn.vb_video_wrap = function() { 
 		$(this).find('.vb-video').each(function(index, block) { 
			var width = $(this).width();
			var height = $(this).height(); 
			$(this).find('video,iframe').attr('width',width).attr('height',height); 		 
		});  
	 }
		
	$.fn.vb_video = function() { 
		var $this = $(this);
		 $this.vb_video_wrap();
	   $(window).on('resize', function() {
			 $this.vb_video_wrap();
		});
	}; 
 

 
}(jQuery));