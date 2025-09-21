(function($) {
 	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	 
																	resizechange
	 
	*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$.fn.vb_resizechange = function(callback) {
        let currentState;

        function checkWindowSize() {
            if (window.matchMedia('(max-width: 1024px) and (min-width: 768px)').matches) {
                if (currentState !== 'medium') {
                    currentState = 'medium';
                     callback.call(this);
                }
            } else if (window.matchMedia('(max-width: 767px) and (min-width: 1px)').matches) {
                if (currentState !== 'small') {
                    currentState = 'small';
                     callback.call(this);
                }
            } else {
                if (currentState !== 'large') {
                    currentState = 'large';
                     callback.call(this);
                }
            }
        }

		const element = this;
		$(window).on('resize', function() {
            checkWindowSize.call(element);
        });
 

        return this;
	};

})(jQuery); 