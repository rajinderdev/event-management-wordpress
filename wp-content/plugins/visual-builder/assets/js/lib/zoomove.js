 
(function($) {
    $.fn.vb_zoomove = function() {
 
        $('body').on({
            mouseenter: function(event) {
				  

                 var $this = $(this);
   				var $image = $this.find('.vb-image-stretch a').attr('href');
				if(vb_empty($image)==''){
				  $image = $this.find('.vb-image-stretch img').attr('src');
				}
                if (!$this.find('.vb-zoomove-image').length) {
              	  $this.find('img').parent().append('<div class="vb-zoomove-image" style="background-image: url(' + $image + ');"></div>');
             	}
            },
            mousemove: function(e) {
                var $this = $(this);
 					var offsetX = ((e.pageX - $this.offset().left) / $this.width()) * 100;
                    var offsetY = ((e.pageY - $this.offset().top) / $this.height()) * 100;

                    $this.find('.vb-zoomove-image').css({
                        'transform-origin': offsetX + '% ' + offsetY + '%'
                    });
                 
            },
            mouseleave: function() {
                var $this = $(this);
                  $this.find('.vb-zoomove-image').on('transitionend', function() {
					$this.find('.vb-zoomove-image').remove();
				});
             }
        }, '.vb-zoomove'); 

    };
}(jQuery));
