(function($) {
	 
 	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	 
																	Auto Width
	 
	*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    $.fn.vb_nav_width = function() {
        var $aw  = $(this);
        var width  = parseFloat($aw.css('--vb-nav-wt'));
 
		var $aw_class='';
        if (1900 < width) {
            $aw_class='vb-navbar-1900';
		 } else if (1700 < width && width <= 1800) {
            $aw_class='vb-navbar-1800';

        } else if (1600 < width && width <= 1700) {
            $aw_class='vb-navbar-1700';

        } else if (1500 < width && width <= 1600) {
            $aw_class='vb-navbar-1600';

        } else if (1400 < width && width <= 1500) {
            $aw_class='vb-navbar-1500';

        } else if (1300 < width && width <= 1400) {
            $aw_class='vb-navbar-1400';

        } else if (1200 < width && width <= 1300) {
            $aw_class='vb-navbar-1300';

        } else if (1100 < width && width <= 1200) {
            $aw_class='vb-navbar-1200';

		
        } else if (1024 < width && width <= 1100) {
            $aw_class='vb-navbar-1100';

        } 
      
 		 if(!$aw.hasClass($aw_class)){
 			$aw.addClass($aw_class);
			 var $aw_removeclass='vb-navbar-1100 vb-navbar-1200 vb-navbar-1300 vb-navbar-1400 vb-navbar-1500 vb-navbar-1600 vb-navbar-1700 vb-navbar-1800 vb-navbar-1900 ';
			$aw_removeclass = $aw_removeclass.replace($aw_class,''); 
			 $aw.removeClass($aw_removeclass);
		 }
    };
 
  
 	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	 
																	All Auto Width
	 
	*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
   	$.fn.vb_nav_responsive = function() {
 		var $this= $(this);
        $this.find('.vb-middle-navbar').each(function() {
             $(this).vb_nav_width();
         });
        
		if( $this.is('.vb-middle-navbar')){
			$this.vb_nav_width();
		}
				
		$(window).on('resize', function() {
			$this.find('.vb-middle-navbar').each(function() {
            	 $(this).vb_nav_width();
			});
			
			if( $this.is('.vb-middle-navbar')){
				$this.vb_nav_width();
			}
		});		 

    };

})(jQuery);