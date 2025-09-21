 
(function($) {
    $.fn.vb_product_button = function() {
 
        $('body').on({
            mouseenter: function() {
                var $this = $(this);
				var text = '';

				if($this.hasClass('vb-btn-addcart')){
					text= $this.find('span').text();
				} 
				if($this.is('.vb-btn-addcart.added_to_cart').length > 0){
					text= $this.find('span').text();
				} 
				if($this.hasClass('vb-btn-addwish') || $this.hasClass('vb-add-to-wish')){
					text= $this.find('.yith-wcwl-add-to-wishlist-button__label').text();
					if($this.find('.add_to_wishlist span').length > 0){
					text= $this.find('.add_to_wishlist span').text();
					}
					if($this.find('.yith-wcwl-wishlistaddedbrowse a').length > 0){
					text= $this.find('.yith-wcwl-wishlistaddedbrowse a').text();
					}
					 
				} 
				
				
				if($this.hasClass('vb-btn-addcompare') || $this.hasClass('vb-add-to-compare')){
					text= $this.find('span').text();
				} 
				
                  $('body').append('<div class="vb-product-button-text-hover"><span>' + text + '</span></div>');
                 
                 var btn_height = $this.outerHeight();
                 var btn_width = $this.outerWidth() / 2;
                 var left = $this.offset().left + btn_width;
                var top = $this.offset().top - 35;
                $('.vb-product-button-text-hover').css({
                        'top': top.toFixed(0) + 'px',
                        'left': left.toFixed(0) + 'px'
                });
             },
            mouseleave: function() {
                	 $('.vb-product-button-text-hover').remove();
            },
        },'.vb-product-button > [class*="vb-btn-"],.vb-add-to-wish,.vb-add-to-compare');
    };
}(jQuery));