(function ($, undefined) {
 "use strict";
 
    var defaults = {
        item: 1,
        autoWidth: false,
        slideMove: 1,
        slideMargin: 0,
        addClass: '',
        mode: 'slide',
        useCSS: true,
        cssEasing: 'linear', //'cubic-bezier(0.25, 0, 0.25, 1)',
        easing: 'linear', //'for jquery animation',//
        speed: 400, //ms'
        auto: true,
        pauseOnHover: true,
        loop: false,
        slideEndAnimation: true,
        pause: 2000,
        keyPress: false,
        controls: false,
        timer: false,
        prevHtml: '',
        nextHtml: '',
        rtl: false,
        between: 0,
        adaptiveHeight: false,
        vertical: false,
        verticalHeight: 500,
        vThumbWidth: 160,
        thumbItem: 10,
		thumb_ratio:'1',
        pager: true,
        gallery: false,
        gallery_thumb: false,
		pager_position:'top',
        gallery_thumb_text: false,
        gallery_text: false,
        gallery_inner_bottom_text: false,
         galleryMargin: 0,
        thumbMargin: 0,
        currentPagerPosition: 'middle',
        enableTouch: true,
        enableDrag: true,
        freeMove: true,
        swipeThreshold: 40,
        responsive: [],
        /* jshint ignore:start */
        onBeforeStart: function ($el) {},
        onSliderLoad: function ($el) {},
        onSliderLoad2: function ($el) {},
        onBeforeSlide: function ($el, scene) {
			
			},
        onAfterSlide: function ($el, scene) {},
        onBeforeNextSlide: function ($el, scene) {},
        onBeforePrevSlide: function ($el, scene) {}
        /* jshint ignore:end */
    };
    $.fn.vb_lightslider = function (options) {
		
 
   			
     

        if (this.length === 0) {
            return this;
        }

        if (this.length > 1) {
            this.each(function () {
                $(this).vb_lightslider(options);
            });
            return this;
        }

        var plugin = {},
            settings = $.extend(true, {}, defaults, options),
            settingsTemp = {},
            $el = this;
        plugin.$el = this;

        if (settings.mode === 'fade') {
        //    settings.vertical = false;
        }
        var $children = $el.children(),
            windowW = $(window).width(),
            breakpoint = null,
            resposiveObj = null,
            length = 0,
            w = 0,
            on = false,
            elSize = 0,
            $slide = '',
            scene = 0,
            property =  '--sl-list-wt',
            gutter =  'margin-right',
            slideValue = 0,
            pagerWidth = 0,
            slideWidth = 0,
            thumbWidth = 0,
            interval = null,
            isTouch = ('ontouchstart' in document.documentElement);
        var refresh = {};

        refresh.chbreakpoint = function () {
 
 
	  
            windowW = $(window).width();
  			 
			
			
            if (settings.responsive.length) {
                var item;
                if (settings.autoWidth === false) {
                    item = settings.item;
                }
                if (windowW < settings.responsive[0].breakpoint) {
					
                    for (var i = 0; i < settings.responsive.length; i++) {
                        if (windowW < settings.responsive[i].breakpoint) {
                            breakpoint = settings.responsive[i].breakpoint;
                            resposiveObj = settings.responsive[i];
                        }
                    }
                }
                if (typeof resposiveObj !== 'undefined' && resposiveObj !== null) {
                    for (var j in resposiveObj.settings) {
                        if (resposiveObj.settings.hasOwnProperty(j)) {
                            if (typeof settingsTemp[j] === 'undefined' || settingsTemp[j] === null) {
                                settingsTemp[j] = settings[j];
                            }
                            settings[j] = resposiveObj.settings[j];
                        }
                    }
                }
                if (!$.isEmptyObject(settingsTemp) && windowW > settings.responsive[0].breakpoint) {
                    for (var k in settingsTemp) {
                        if (settingsTemp.hasOwnProperty(k)) {
                            settings[k] = settingsTemp[k];
                        }
                    }
                }
                if (settings.autoWidth === false) {
                    if (slideValue > 0 && slideWidth > 0) {
                        if (item !== settings.item) {
                            scene = Math.round(slideValue / ((slideWidth + settings.slideMargin) * settings.slideMove));
                        }
                    }
                }
            }
			
			
	 	
        };
 		 
 
 
        refresh.calSW = function () {
            if (settings.autoWidth === false) {
                slideWidth = (elSize - ((settings.item * (settings.slideMargin)) - settings.slideMargin)) / settings.item;
            }
        };

        refresh.calWidth = function (cln) {
            var ln = cln === true ? $slide.find('.vb-slide').length : $children.length;
 			
            if (settings.autoWidth === false) {
                w = ln * (slideWidth );
            } else {
                w = 0;
                for (var i = 0; i < ln; i++) {
                    w += (parseInt($children.eq(i).width()));
                }
            }
             return w;
        };


		function adjustBoxShadow(boxShadow, maxPx) {
			if (boxShadow.includes('inset')) {
				return boxShadow;
			}
			  maxPx = (maxPx/2.25);
			let parts = boxShadow.split(/\s+/);
		
		 
			let maxAbsValue = 0;
			for (let i = 0; i < parts.length; i++) {
				if (parts[i].endsWith('px')) {
					let value = parseFloat(parts[i]);
					let absValue = Math.abs(value);
					if (absValue > maxAbsValue) {
						maxAbsValue = absValue;
					}
				}
			}
		
			 if (maxAbsValue > maxPx) {
				let ratio =  maxPx  / maxAbsValue ;
		
				 for (let i = 0; i < parts.length; i++) {
					if (parts[i].endsWith('px')) {
						let value = parseFloat(parts[i]);
						let newValue = value * ratio;
						parts[i] = `${Math.round(newValue)}px`;
					}
				}
			}
		
			return parts.join(' ');
		}

 

		$.fn.vb_adjustShadow = function(variableName, maxBlur) {
		  return this.each(function() {
			const $element = $(this);  
			const element = $element[0]; 
		
 			var shadowValue = getComputedStyle(element).getPropertyValue(variableName);
 			if (shadowValue) {
  			 var newShadowValue= adjustBoxShadow(shadowValue,maxBlur);
		 
				  $element.parents('.vb-slider-content').first().css(variableName+'-min', newShadowValue);
 			  
			}
		  });
		};
		
		$.fn.vb_return_adjustShadow = function(variableName, maxBlur) {
		  return this.each(function() {
			const $element = $(this);  
			const element = $element[0]; 
		
 			var shadowValue = getComputedStyle(element).getPropertyValue(variableName);
 			if (shadowValue) {
  			 var newShadowValue= adjustBoxShadow(shadowValue,maxBlur);
		 
				  return newShadowValue;
 			  
			}
		  });
		};
 
  

        plugin = {
            gap: function () {
				var mainGap = $el.css('--main-gap');
				if (mainGap && mainGap.includes('calc')) {
							 
					var calcMatch = mainGap.match(/calc\(([^)]+)\)/);
					if (calcMatch && calcMatch[1]) {
						 var expression = calcMatch[1].replace(/px/g, '');  
						mainGap = eval(expression);  
					 } else {
						mainGap = 0;  
					}
				 } else {
					mainGap = parseFloat(mainGap) || 0;  
				}
				 
				return  parseFloat(mainGap);
			
			},
			
			shadom_min: function () {
 					var half_gap= (plugin.gap() / 2);
 						
				  		var image_shadow = $el.find('[class*="vb-img-"]').vb_adjustShadow('--img-sd',half_gap);
				  		var image_hover_shadow = $el.find('[class*="vb-img-"]').vb_adjustShadow('--img-hv-sd',half_gap);
    					$el.find('[class*="vb-img-"]').vb_adjustShadow('--img-sd',half_gap);
						if(image_shadow !== image_hover_shadow){
   							$el.find('[class*="vb-img-"]').vb_adjustShadow('--img-hv-sd',half_gap);
						}
				  		var item_shadow = $el.find('[class*="vb-img-"]').vb_adjustShadow('--item-sd',half_gap);
				  		var item_hover_shadow = $el.find('[class*="vb-img-"]').vb_adjustShadow('--item-hv-sd',half_gap);
						$el.find('[class*="vb-post-"]').vb_adjustShadow('--item-sd',half_gap);
						if(item_shadow !== item_hover_shadow){
   							$el.find('[class*="vb-post-"]').vb_adjustShadow('--item-hv-sd',half_gap);
						}
						 
   			
			},
				/*
			elSize: function () {
				var slidersize=0;
 			     if (settings.vertical) {
   
 
					 if(settings.ratio==true){
						var $slider_width = $el.parents('.vb-slider-content').outerWidth()  + plugin.gap();
						var $thumbItem= parseInt(settings.thumbItem, 10) ;
  						slidersize =  (($slider_width / ($thumbItem + 1)) * $thumbItem);
					 
   					 }else{
						  slidersize = settings.verticalHeight +  plugin.gap();
 					 }
                 } else {
                    slidersize = $el.parents('.vb-slider-content').outerWidth() + plugin.gap();
                }
				return slidersize;
   			
			},*/
			slider_width: function () {
				var $width=0;
				//if(settings.item===1){
					var $slider_width= $el.parents('.vb-slider-content').outerWidth()  + plugin.gap();
					var $slider_height = parseFloat($el.css('--sl-height'));
					var $thumbItem= parseInt(settings.thumbItem, 10);
 					var $thumbnail_width = parseFloat($el.parents('.vb-slider-content').first().find('.vb-thumbnail-wrap').outerWidth());
					var $thumbnail_ratio =  parseFloat($el.parents('.vb-slider-content').first().find('.vb-thumbnail').css('--tm-ratio'));
 					if (settings.vertical) {
						
						if(settings.image_stretch==='ratio'){
 							$width = ($slider_width / ($thumbItem + 1)) * $thumbItem ;
						}else if(settings.image_stretch==='height'){
  							$width = $slider_width - (($slider_height / $thumbItem) / $thumbnail_ratio);
 						}else{
  					 	 	$width=  $slider_width  - $thumbnail_width;
 						}
 					}else{
					 	$width= $slider_width;
	
					}
    	//			}
			//	}

				return $width;
 				 
			}, 
			 slider_height: function () {
				var $height=0;
				if(settings.item===1){
  					var $slider_ratio = parseFloat($el.css('--sl-ratio'));	
					
					if(settings.image_stretch==='ratio'){
 						 $height = (plugin.slider_width() * $slider_ratio);
					 
 					}else if(settings.image_stretch==='height'){
 						 
						$height = parseFloat($el.css('--sl-height'));	
					 
					}else{
						$height = $el.find('.vb-slide-active').find('[class*="vb-post-"]').height()  + plugin.gap() ;
 					}

					 
				}
				return $height;
			},
			slider_size: function () {
 				if (settings.vertical  && (settings.image_stretch==='ratio' || settings.image_stretch==='height')){

					var $widths = plugin.slider_width();

					if (!isNaN($widths) && $widths > 0) {
						$el.parents('.vb-slider-content').css('--sl-wt',Math.floor($widths)+'px');
					}
				}
				var $height = plugin.slider_height();
 				if (!isNaN($height) && $height > 0) {
					$el.parents('.vb-slider-content').css('--sl-ht',Math.floor($height)+'px');
				}
				 
			}, 
		  	thumbnail_width: function () {
				var $thumbnail_width=0;
				if (settings.gallery === true) {
					
					var $slider_width= $el.parents('.vb-slider-content').outerWidth()  + plugin.gap();
					var $slider_height = parseFloat($el.css('--sl-height'));
					var $thumbItem= parseInt(settings.thumbItem, 10);
					var $thumbnail_ratio =  parseFloat($el.parents('.vb-slider-content').first().find('.vb-thumbnail').css('--tm-ratio'));
 					
  					if (settings.vertical) {
						if(settings.image_stretch==='ratio'){
  							$thumbnail_width = $slider_width / ($thumbItem + 1) ;
						}else if(settings.image_stretch==='height'){
 							$thumbnail_width =  ($slider_height / $thumbItem) / $thumbnail_ratio ;
 						}else{
							$thumbnail_width = parseFloat($el.parents('.vb-slider-content').first().find('.vb-thumbnail-wrap').width());
	
						}
						
  					} else{
						$thumbnail_width = $slider_width ;
						
					}
 				}
				return $thumbnail_width;

			},
			thumbnail_height: function () {
				var $thumbnail_height=0;
				if (settings.gallery === true) {
					var $thumbItem= parseInt(settings.thumbItem, 10);
					var $slider_height = parseFloat($el.css('--sl-height'));	
					var $slider_ratio = parseFloat($el.css('--sl-ratio'));
					var $thumbnail_ratio =  parseFloat($el.parents('.vb-slider-content').first().find('.vb-thumbnail').css('--tm-ratio'));

  					if (settings.vertical) {
 							
						if(settings.image_stretch==='ratio'){
								$thumbnail_height = (plugin.thumbnail_width() * $slider_ratio )  *  $thumbItem ;
						}else if(settings.image_stretch==='height'){
							$thumbnail_height =  $slider_height ;
 						}else{
								$thumbnail_height = (plugin.thumbnail_width() * $thumbnail_ratio )  *  $thumbItem ;
	
							//$height = $el.find('.vb-slide-active').find('[class*="vb-post-"]').height()  + plugin.gap() ;
						} 
							
 					} else{
					 	$thumbnail_height = $el.parents('.vb-slider-content').first().find('.vb-thumbnail-stretch').height() + plugin.gap();
 					}
 				}
				return $thumbnail_height;

			},
			thumbnail_size: function () {
		 		var $width = plugin.thumbnail_width();
				if (settings.gallery === true) {
					if (settings.vertical  && (settings.image_stretch==='ratio' || settings.image_stretch==='height')){
 						if (!isNaN($width) && $width > 0) {
							$el.parents('.vb-slider-content').css('--tm-wt',Math.floor($width)+'px');
						}
					}
					var $height = plugin.thumbnail_height();
					if (!isNaN($height) && $height > 0) {
						$el.parents('.vb-slider-content').css('--tm-ht',Math.floor($height)+'px');
					}
				}
			},
			
            arrows_hide: function () {
				if (settings.loop !== true ) {

				var $slider = $el.parents('.vb-slider').first();
				 if($slider.find('.vb-pager-list').first().length){
 					if($slider.find('.vb-pager-list').find('.vb-pager-item').first().hasClass('vb-pager-active')){
						$slider.addClass('vb-hide-prev');
					 
					}else{
						$slider.removeClass('vb-hide-prev');
					}
					
					if($slider.find('.vb-pager-list').find('.vb-pager-item').last().hasClass('vb-pager-active')){
						$slider.addClass('vb-hide-next');
					}else{
						$slider.removeClass('vb-hide-next');
					}					 
 				} 
				 if($slider.find('.vb-thumbnail-list').first().length){
					if($slider.find('.vb-thumbnail-list').find('.vb-thumbnail-item').first().hasClass('vb-thumbnail-active')){
						$slider.addClass('vb-hide-prev');
					}else{
						$slider.removeClass('vb-hide-prev');
					}
					
					if($slider.find('.vb-thumbnail-list').find('.vb-thumbnail-item').last().hasClass('vb-thumbnail-active')){
						$slider.addClass('vb-hide-next');
					}else{
						$slider.removeClass('vb-hide-next');
					}					 
 				} 
			}
				
			 
			},
            doCss: function () {
                var support = function () {
                    var transition = ['transition', 'MozTransition', 'WebkitTransition', 'OTransition', 'msTransition', 'KhtmlTransition'];
                    var root = document.documentElement;
                    for (var i = 0; i < transition.length; i++) {
                        if (transition[i] in root.style) {
                            return true;
                        }
                    }
                };
                if (settings.useCSS && support()) {
                    return true;
                }
                return false;
            },
            keyPress: function () {
                if (settings.keyPress) {
                    $(document).on('keyup.vb-slider', function (e) {
                        if (!$(':focus').is('input, textarea')) {
                            if (e.preventDefault) {
                                e.preventDefault();
                            } else {
                                e.returnValue = false;
                            }
                            if (e.keyCode === 37) {
                                $el.goToPrevSlide();
                            } else if (e.keyCode === 39) {
                                $el.goToNextSlide();
                            }
                        }
                    });
                }
            },
 
            controls: function () {
				 
 			     
                    $slide.parents("[class*='vb-slider']").find("[class*='arrow-next'],[class*='lSNext']").on('click', function (e) {
                        if (e.preventDefault) {
                            e.preventDefault();
 
                        } else {
                            e.returnValue = false;
                        }
                     
                            $el.goToNextSlide();
 
                         return false;
                    });
					$slide.parents("[class*='vb-slider']").find("[class*='arrow-prev'],[class*='lSPrev']").on('click', function (e) {
                        if (e.preventDefault) {
                            e.preventDefault();
 
                        } else {
                            e.returnValue = false;
                        }
						$el.goToPrevSlide();
				      	 
                        return false;
                    });
                
			   
			    
            }, 
	 
            initialStyle: function () {
                var $this = this;
                if (settings.mode === 'fade') {
                    settings.autoWidth = false;
                    settings.slideEndAnimation = false;
                 }
                if (settings.auto) {
                    settings.slideEndAnimation = false;
                }
                if (settings.autoWidth) {
                    settings.slideMove = 1;
                    settings.item = 1;
                }
               
				
				
                 settings.onBeforeStart.call(this, $el);
				 
				
                refresh.chbreakpoint();
                $el.addClass('vb-slider-list').wrap('<div class="vb-slider-wrap  vb-item-wrap"></div>');
 				plugin.arrows_hide();
 			//	plugin.shadom_min();
  
                $slide = $el.parent('.vb-slider-wrap');
				
				
					 
                if (settings.rtl === true) {
                    $slide.parent().addClass('vb-slide-rtl');
                }
                if (settings.vertical) {
                    $slide.parent().addClass('vb-slider-vertical');
                 }
				if(settings.item ===1){
                    $slide.parent().addClass('vb-slider-one');
				}else{
                    $slide.parent().removeClass('vb-slider-one');
				}
				
				 elSize = plugin.slider_width();
                $children.addClass('vb-slide');
				 
				
         
                refresh.sSW = function () {
                    length = $children.length;
                     
                    if (settings.autoWidth === false) {
                       // $children.css(property, slideWidth + 'px');
                    }
                 //   $children.css(gutter, settings.slideMargin + 'px');
                    w = refresh.calWidth(false);
                    $el.css(property, w + 'px');
                    
                };
                refresh.calL = function () {
                    $children = $el.children();
                    length = $children.length;
                };
                
                refresh.calL();
                if (settings.mode === 'slide') {
                    refresh.calSW();
                    refresh.sSW();
                    
					
				 
                    if (settings.vertical === false) {
                        this.setHeight($el, false);
                    }
 
                } else {
                    this.setHeight($el, true);
                    $el.addClass('vb-mode-fade');
                    if (!this.doCss()) {
                        $children.fadeOut(0);
                        $children.eq(scene).fadeIn(0);
                    }
                }
				
 

                 
                    $children.first().addClass('vb-slide-active');
 					$children.slice(0,  settings.item).addClass('vb-slide-active');
		 
                 
				plugin.slider_size();
				plugin.thumbnail_size();
 
            },
            pager: function () {
                var $this = this;
                refresh.createPager = function () {
		 			var $thumbItem= parseInt(settings.thumbItem, 10);
					
					
					if(settings.vertical === true){
                    	thumbWidth = plugin.thumbnail_height() / $thumbItem;
					}else{
                    	thumbWidth = plugin.thumbnail_width() / $thumbItem ;
					}
                       var $children = $slide.find('.vb-slide');
 
					
					
					
                    var length = $slide.find('.vb-slide').length;
                    var i = 0,
                        pagers = '',
                        v = 0;
                    for (i = 0; i < length; i++) {
                        if (settings.mode === 'slide') {
                            // calculate scene * slide value
                            if (!settings.autoWidth) {
                                 v = i * ((slideWidth + settings.slideMargin) * settings.slideMove);
                            } else {
                                v += ((parseInt($children.eq(i).width()) + settings.slideMargin) * settings.slideMove);
                            }
                        }
						
						 
						 if (settings.gallery_thumb === true) {
 							var thumb_src = $children.eq(i).find('.vb-thumb img,[class*="vb-img-"] img').first().attr('src');
    							var thumb = '<div class="vb-thumbnail"><div class="vb-thumbnail-stretch"><img src="'+thumb_src+'"></img></div></div>';
							 
							
						 }
						 
  						if (settings.gallery === true) {
                            pagers += '<div class="vb-thumbnail-item">'+thumb+'</div>';
 
                        } else {
                            pagers += '<div class="vb-pager-item">' + (i + 1) + '</div>';
                        }
                        if (settings.mode === 'slide') {
                            if ((v) >= w - plugin.slider_width() ) {
                                i = i + 1;
                                var minPgr = 2;
                                if (settings.autoWidth) {
                                    pagers += '<class="vb-pager-item">' + (i + 1) + '</div>';
                                    minPgr = 1;
                                }
                                if (i < minPgr) {
                                    pagers = null;
                                    $slide.parent().addClass('noPager');
                                } else {
                                    $slide.parent().removeClass('noPager');

                                }
                                break;
                            }
                        }
                    }
                    var $cSouter = $slide.parent();
                    $cSouter.find('.vb-pager-list,.vb-thumbnail-list').html(pagers); 
   
  
                    if (settings.gallery === true) {
                      
	
					/*
					 if(settings.ratio==true){
 						var sl_ratio = parseFloat($el.css('--sl-ratio'));  
                        pagerWidth = (i * thumbWidth) * sl_ratio ;
   					 }else{*/
                        pagerWidth = (i * thumbWidth) ;
 				//	 }
						var thumbnail_property =(settings.vertical === true) ? '--tm-list-ht' : '--tm-list-wt';

                        $cSouter.find('.vb-thumbnail-list').css({
                            thumbnail_property: pagerWidth + 'px', 
                        });
						 
                         $cSouter.find('.vb-thumbnail-list').css(thumbnail_property, pagerWidth + 'px');
                    }
                    var $pager = $cSouter.find('.vb-pager-list,.vb-thumbnail-list').find('.vb-pager-item,.vb-thumbnail-item');
                   	if($pager.first().hasClass('vb-thumbnail-item')){
				   		$pager.first().addClass('vb-thumbnail-active');
					}else{
				    	$pager.first().addClass('vb-pager-active');
					}
                    $pager.on('click', function () {
                     
                        scene = $pager.index(this);
                        
                        $el.mode(false);
                        if (settings.gallery === true) {
                            $this.slideThumb();
                        }
                        return false;
                    });
					
					
					plugin.thumbnail_size();

                };
 
 
				
				
                if (settings.pager) {
                    if (settings.gallery) {
  						$slide.after('<div class="vb-thumbnail-wrap   vb-item-wrap" ><div class="vb-thumbnail-list " ></div></div>');
                     }else{
						$slide.after('<div class="vb-pager-list" ></div>');
					 }
 						
                      refresh.createPager();
                }
				 
	
                setTimeout(function () {
                      refresh.init();
                }, 0);
				
				
			 
            }, 
             setHeight: function (ob, fade) {
                var obj = null,
                    $this = this;
               
			   
                    obj = ob.children().first();
                
                var setCss = function () {
                    var tH = obj.outerHeight(),
                        tP = 0,
                        tHT = tH;
                    if (fade) {
                        tH = 0;
                        tP = ((tHT) * 100) / plugin.slider_width();
                    }
				 
                };
                setCss();
                if (obj.find('img').length) {
                    if ( obj.find('img')[0].complete) {
                        setCss();
                        if (!interval) {
                            $this.auto();
                        }   
                    }else{
                        obj.find('img').load(function () {
                            setTimeout(function () {
                                setCss();
                                if (!interval) {
                                    $this.auto();
                                }
                            }, 100);
                        });
                    }
                }else{
                    if (!interval) {
                        $this.auto();
                    }
                }
            }, 
			active: function (ob, t) {
				 ob.removeClass('vb-slide-active');
			
				if (this.doCss() && settings.mode === 'fade') {
					$slide.addClass('on');
				}
			
				var sc = 0;
 				
				var last_scane = length - settings.item;
				if(scene > last_scane){
					scene = last_scane;
				}
 				if (scene * settings.slideMove < length) {
					if (!this.doCss() && settings.mode === 'fade' && t === false) {
						ob.fadeOut(settings.speed);
					}
					if (t === true) {
						sc = scene;
					} else {
						sc = scene * settings.slideMove;
					}
			
				 
			
					if (!this.doCss() && settings.mode === 'fade' && t === false) {
						ob.eq(sc).fadeIn(settings.speed);
					}
			
					 for (let i = 0; i < settings.item; i++) {
						const currentSlideIndex = sc + i;
						if (currentSlideIndex < ob.length) {
							const $currentSlide = ob.eq(currentSlideIndex);
			 
							if (!$currentSlide.hasClass('clone')) {
								$currentSlide.addClass('vb-slide-active');
							}
						}
					}
					
 				} else {
					 
					const $lastSlide = ob.eq(ob.length - 1);
			
				
					if (!$lastSlide.hasClass('clone')) {
						$lastSlide.addClass('vb-slide-active');
						if (!this.doCss() && settings.mode === 'fade' && t === false) {
							ob.fadeOut(settings.speed);
							ob.eq(sc).fadeIn(settings.speed);
						}
					} 
				}
			 
				const $pager = $slide.parent().find('.vb-pager-list').find('.vb-pager-item');
				const $thumbnail = $slide.parent().find('.vb-thumbnail-list').find('.vb-thumbnail-item');
				$pager.removeClass('vb-pager-active'); 
				$thumbnail.removeClass('vb-thumbnail-active'); 
				 
				if (scene < $pager.length) {
					$pager.eq(scene).addClass('vb-pager-active');  
				}
				if (scene < $thumbnail.length) {
					$thumbnail.eq(scene).addClass('vb-thumbnail-active');  
				}
				plugin.slider_size();
				plugin.thumbnail_size();
 				plugin.arrows_hide();

			
		},
	move: function (ob, v, first = false, $vertical = '') {
 	
		if (first === false) {
			$el.addClass('vb-moving');
		}
	
		if (settings.rtl === true) {
			v = -v;
		}
	
		if (this.doCss()) {
 			let transformValue;
			if ($vertical === 'vertical') {
				
				transformValue = 'translate3d(0px, ' + (-v) + 'px, 0px)';
			} else {
				transformValue = 'translate3d(' + (-v) + 'px, 0px, 0px)';
			}
			ob.css({
				'transform': transformValue,
			});
	
 			const duration = settings.speed || 500;  
			setTimeout(() => {
				$el.removeClass('vb-moving');
			}, duration + 50);  
	
		} else {
 			ob.css('position', 'relative').animate({
				left: -v + 'px'
			}, settings.speed, settings.easing, function () {
				$el.removeClass('vb-moving');
			});
		}
	
 		$el.off('transitionend vb-fix').on('transitionend vb-fix', function (e) {
			if (e.originalEvent?.propertyName === 'transform') {
				$el.removeClass('vb-moving');
			}
		});
	},

		fade: function () {
				this.active($children, false);
				
				var $thumb = $slide.parent().find('.vb-pager-list').find('.vb-pager-item');
				this.active($thumb, true);
				plugin.slider_size();
				plugin.thumbnail_size();
				
  				plugin.arrows_hide();
				

             },
            slide: function (first=false) {
                var $this = this;
                refresh.calSlide = function () {
					elSize= plugin.slider_width();
                    if (w > elSize) {
                        slideValue = $this.slideValue();
                        $this.active($children, false);
                        if ((slideValue) > w - elSize - settings.slideMargin) {
                            slideValue = w - elSize - settings.slideMargin;
                        } else if (slideValue < 0) {
                            slideValue = 0;
                        }
                        $this.move($el, slideValue,first);
                        
                    }
                };
                refresh.calSlide();
            },
            resetSlide: function (s) {
                var $this = this;
                setTimeout(function () {
                    scene = s;
                    $slide.css('--sl-tr', '0ms');
                    slideValue = $this.slideValue();
                    $this.active($children, false);
                    plugin.move($el, slideValue);
                    setTimeout(function () {
                        $slide.css('--sl-tr', settings.speed + 'ms');
                        $slide.find('.lSAction a').removeClass('disabled');
						 $el.on('transitionend', function() {
							 $el.removeClass('vb-moving');
						});
                    }, 50);
                }, settings.speed + 100);
            },
            slideValue: function () {
                var _sV = 0;
                if (settings.autoWidth === false) {
                    _sV = scene * ((slideWidth + settings.slideMargin) * settings.slideMove);
                } else {
                    _sV = 0;
                    for (var i = 0; i < scene; i++) {
                        _sV += (parseInt($children.eq(i).width()) + settings.slideMargin);
                    }
                }
                return _sV;
            },
            slideThumb: function () {
                var position;
					var $thumbItem= parseInt(settings.thumbItem, 10) ;

					if(settings.vertical === true){
						elSize =plugin.thumbnail_height();
					}else{
						elSize = plugin.thumbnail_width();
					}
				
					if(settings.vertical === true){
                    	thumbWidth = plugin.thumbnail_height() / $thumbItem;
					}else{
                    	thumbWidth = plugin.thumbnail_width() / $thumbItem ;
					}
			 
 					if (settings.thumbItem % 2 === 0) {
						 position = (elSize / 2) - (thumbWidth / 1);
					} else {
						position = (elSize / 2) - (thumbWidth / 2);
					}
			 

                var sc = scene - $el.find('.clone.left').length;
                var $pager = $slide.parent().find('.vb-pager-list,.vb-thumbnail-list');
               
                 var thumbSlide = sc * (thumbWidth) - (position);
                  if ((thumbSlide + elSize) > pagerWidth) {
                    thumbSlide = pagerWidth - elSize;
                }
                if (thumbSlide < 0) {
                    thumbSlide = 0;
                }
 				if(settings.vertical === true){
                this.move($pager, thumbSlide,'','vertical');
				}else{
                this.move($pager, thumbSlide,'');
				}
            },
            auto: function () {
                if (settings.auto) {
 				clearInterval(interval);
                    interval = setInterval(function () {
  
                        $el.goToNextSlide();
                    }, settings.pause);
                }
            },
            pauseOnHover: function(){
                var $this = this;
                if (settings.auto && settings.pauseOnHover ) {
                    $slide.on('mouseenter', function(){
                        $(this).addClass('ls-hover');
                        $el.pause();
                        settings.auto = true;
                    });
                    $slide.on('mouseleave',function(){
                        $(this).removeClass('ls-hover');
                        if (!$slide.find('.vb-slider').hasClass('vb-grabbing')) {
                            $this.auto();

                        }
                    });
                }
            },
            touchMove: function (endCoords, startCoords) {
				elSize= plugin.slider_width();

                $slide.css('--sl-tr', '0ms');
                if (settings.mode === 'slide') {
                    var distance = endCoords - startCoords;
                    var swipeVal = slideValue - distance;
                    if ((swipeVal) >= w - elSize - settings.slideMargin) {
                        if (settings.freeMove === false) {
                            swipeVal = w - elSize - settings.slideMargin;
                        } else {
                            var swipeValT = w - elSize - settings.slideMargin;
                            swipeVal = swipeValT + ((swipeVal - swipeValT) / 5);

                        }
                    } else if (swipeVal < 0) {
                        if (settings.freeMove === false) {
                            swipeVal = 0;
                        } else {
                            swipeVal = swipeVal / 5;
                        }
                    }
                    this.move($el, swipeVal);
                }
            },

            touchEnd: function (distance) {
				elSize= plugin.slider_width();

                $slide.css('--sl-tr', settings.speed + 'ms');
                if (settings.mode === 'slide') {
                    var mxVal = false;
                    var _next = true;
                    slideValue = slideValue - distance;
                    if ((slideValue) > w - elSize - settings.slideMargin) {
                        slideValue = w - elSize - settings.slideMargin;
                        if (settings.autoWidth === false) {
                            mxVal = true;
                        }
                    } else if (slideValue < 0) {
                        slideValue = 0;
                    }
                    var gC = function (next) {
                        var ad = 0;
                        if (!mxVal) {
                            if (next) {
                                ad = 1;
                            }
                        }
                        if (!settings.autoWidth) {
                            var num = slideValue / ((slideWidth + settings.slideMargin) * settings.slideMove);
                            scene = parseInt(num) + ad;
                            if (slideValue >= (w - elSize - settings.slideMargin)) {
                                if (num % 1 !== 0) {
                                    scene++;
                                }
                            }
                        } else {
                            var tW = 0;
                            for (var i = 0; i < $children.length; i++) {
                                tW += (parseInt($children.eq(i).width()) + settings.slideMargin);
                                scene = i + ad;
                                if (tW >= slideValue) {
                                    break;
                                }
                            }
                        }
                    };
                    if (distance >= settings.swipeThreshold) {
                        gC(false);
                        _next = false;
                    } else if (distance <= -settings.swipeThreshold) {
                        gC(true);
                        _next = false;
                    }
                    $el.mode(_next);
                    this.slideThumb();
                } else {
                    if (distance >= settings.swipeThreshold) {
                        $el.goToPrevSlide();
 						
                    } else if (distance <= -settings.swipeThreshold) {
                        $el.goToNextSlide();
                   }
                }
            },



            enableDrag: function () {
              var $this = this;
				var dragging = false; 
				if (!isTouch) {
					var startCoords = 0,
						endCoords = 0,
						isDraging = false;
					$slide.find('.vb-slider-list').addClass('vb-grab');
					
				let hasMoved = false;

			$slide.on('mousedown', function (e) {
				if (w < elSize) {
					if (w !== 0) {
						return false;
					}
				}
				startCoords =  e.pageX;
				isDraging = true;
				dragging = false;  
				hasMoved = false;  
			
				if (e.preventDefault) {
					e.preventDefault();
				} else {
					e.returnValue = false;
				}
			
				$slide.scrollLeft += 1;
				$slide.scrollLeft -= 1;
 				$slide.find('.vb-slider-list').removeClass('vb-grabbing').addClass('vb-grab');
			
				clearInterval(interval);
			});
			
			$(window).on('mousemove', function (e) {
				if (isDraging) {
					endCoords = e.pageX;
					dragging = true;
			
					if (!hasMoved) {
 						$slide.find('.vb-slider-list').removeClass('vb-grab').addClass('vb-grabbing');
						hasMoved = true;
					}
			
					if (settings.rtl === true ) {
						$this.touchMove(startCoords, endCoords);
					} else {
						$this.touchMove(endCoords, startCoords);
					}
				}
			});
				$(window).on('mouseup', function (e) {
					if (isDraging) {
						$slide.find('.vb-slider-list').removeClass('vb-grabbing').addClass('vb-grab');
						isDraging = false;
						endCoords =  e.pageX;
						var distance;
						if (settings.rtl === true  ) {
							distance = startCoords - endCoords;
						} else {
							distance = endCoords - startCoords;
						}
			
						if (Math.abs(distance) >= settings.swipeThreshold) {
							$(window).on('click.ls', function (e) {
								if (e.preventDefault) {
									e.preventDefault();
								} else {
									e.returnValue = false;
								}
								e.stopImmediatePropagation();
								e.stopPropagation();
								$(window).off('click.ls');
							});
						}
			
						$this.touchEnd(distance);
					}
				});
			
				 $slide.on('click', function (e) {
					if (dragging) {
						e.preventDefault();
						e.stopImmediatePropagation();
						dragging = false;  
					}
				});
			}

            },




            enableTouch: function () {
                var $this = this;
                if (isTouch) {
                    var startCoords = {},
                        endCoords = {};
                    $slide.on('touchstart', function (e) {
                        endCoords = e.originalEvent.targetTouches[0];
                        startCoords.pageX = e.originalEvent.targetTouches[0].pageX;
                        startCoords.pageY = e.originalEvent.targetTouches[0].pageY;
 
                        clearInterval(interval);
 							
 

                    });
                    $slide.on('touchmove', function (e) {
                        if (w < elSize) {
                            if (w !== 0) {
                                return false;
                            }
                        }
                        var orig = e.originalEvent;
                        endCoords = orig.targetTouches[0];
                        var xMovement = Math.abs(endCoords.pageX - startCoords.pageX);
                        var yMovement = Math.abs(endCoords.pageY - startCoords.pageY);
                         
                            if ((xMovement * 3) > yMovement) {
                                e.preventDefault();
                             }
							
							if (settings.rtl === true) {
								$this.touchMove(startCoords.pageX, endCoords.pageX);
							}else{
                           	  $this.touchMove(endCoords.pageX, startCoords.pageX);
							}
						 

                    });
 					$slide.on('touchend', function () {
                        if (w < elSize) {
                            if (w !== 0) {
                                return false;
                            }
                        }
                        var distance;
                        
							if (settings.rtl === true) {
                            		distance = startCoords.pageX - endCoords.pageX;
 							}else{
								distance = endCoords.pageX - startCoords.pageX;
							}
							
                         
                        $this.touchEnd(distance);
                    });
                }
            },
            build: function () {
                var $this = this;
                $this.initialStyle();
                if (this.doCss()) {

                    if (settings.enableTouch === true) {
                        $this.enableTouch();
                    }
                    if (settings.enableDrag === true) {
                        $this.enableDrag();
                    }
                }

                $(window).on('focus', function(){
                    $this.auto();
                });
                
                $(window).on('blur', function(){
                    clearInterval(interval);
 
                });

                $this.pager();
                $this.pauseOnHover();
                $this.controls();
                $this.keyPress();
            }
        };
        plugin.build();
        refresh.init = function () {
            refresh.chbreakpoint();
       
			elSize= plugin.slider_width();

           
            refresh.calL();
            if (settings.mode === 'slide') {
              //  $el.removeClass('vb-mode-slide');
            }
            if (settings.mode === 'slide') {
                refresh.calSW();
                refresh.sSW();
            }
            setTimeout(function () {
                if (settings.mode === 'slide') {
                    $el.addClass('vb-mode-slide');
                }
            }, 1000);
            if (settings.pager) {
                refresh.createPager();
            }
            if (settings.adaptiveHeight === true && settings.vertical === false) {
               // $el.css('height', $children.eq(scene).outerHeight(true));
            }
            if (settings.adaptiveHeight === false) {
                if (settings.mode === 'slide') {
                     
                        plugin.auto();
                     
                } else {
                  //  plugin.setHeight($el, true);
                }
            }
            if (settings.gallery === true) {
                plugin.slideThumb();
            }
            if (settings.mode === 'slide') {
               plugin.slide();
			   
            }
	 
			
            if (settings.autoWidth === false) {
                if ($children.length <= settings.item) {
                    $slide.find('.lSAction').hide();
                } else {
                    $slide.find('.lSAction').show();
                }
            } else {
                if ((refresh.calWidth(false) < elSize) && (w !== 0)) {
                    $slide.find('.lSAction').hide();
                } else {
                    $slide.find('.lSAction').show();
                }
            }
				 
			plugin.slider_size();
			plugin.thumbnail_size();
 			plugin.arrows_hide();
			
        };
     $el.goToPrevSlide = function () {
            if (scene > 0) {
                settings.onBeforePrevSlide.call(this, $el, scene);
                scene--;
                $el.mode(false);
                if (settings.gallery === true) {
                    plugin.slideThumb();
                }
            } else {
              if (settings.loop === true) {
                    settings.onBeforePrevSlide.call(this, $el, scene);
                 //   if (settings.mode === 'fade') {
                        var l = (length - 1);
                        scene = parseInt(l / settings.slideMove);
                   // }
                    $el.mode(false);
                    if (settings.gallery === true) {
                        plugin.slideThumb();
                    }
                } else if (settings.slideEndAnimation === true) {
                    $el.addClass('leftEnd');
                    setTimeout(function () {
                        $el.removeClass('leftEnd');
                    }, 400);
                }
            }
        };
         $el.goToNextSlide = function () {
			 
            var nextI = true;
            if (settings.mode === 'slide') {
                var _slideValue = plugin.slideValue();
                nextI = _slideValue < w - elSize - settings.slideMargin;
            }
			
            if (((scene * settings.slideMove) < length - settings.slideMove) && nextI) {
                settings.onBeforeNextSlide.call(this, $el, scene);
                scene++;
                $el.mode(false);
                if (settings.gallery === true) {
                    plugin.slideThumb();
                }
				
            } else {
				if (settings.loop === true) {
                    settings.onBeforeNextSlide.call(this, $el, scene);
                    scene = 0;
                    $el.mode(false);
                    if (settings.gallery === true) {
                        plugin.slideThumb();
                    }
                }else if (settings.slideEndAnimation === true) {
                    $el.addClass('rightEnd');
                    setTimeout(function () {
                        $el.removeClass('rightEnd');
                    }, 400);
                }
            }
        };
        $el.mode = function (_touch) {
            if (settings.adaptiveHeight === true) {
                $el.css('height', $children.eq(scene).outerHeight(true));
            }
            if (on === false) {
                if (settings.mode === 'slide') {
                    if (plugin.doCss()) {
                        $el.addClass('vb-mode-slide');
                        if (settings.speed !== '') {
                            $slide.css('--sl-tr', settings.speed + 'ms');
                        }
                        
                    }
                } else {
                    if (plugin.doCss()) {
                        if (settings.speed !== '') {
                            $el.css('--sl-tr', settings.speed + 'ms');
                        }
                        
                    }
                }
            } 
			
			settings.onBeforeSlide.call(this, $el, scene);
				 
				 
			 
            if (settings.mode === 'slide') {
                plugin.slide();
            } else {
                plugin.fade();
            }
	 
			plugin.slider_size();
			plugin.thumbnail_size();
 			plugin.arrows_hide();
			plugin.shadom_min();
 			
            if (!$slide.hasClass('ls-hover')) {
                plugin.auto();
            }
            setTimeout(function () {
                     settings.onAfterSlide.call(this, $el, scene);
                
            }, settings.speed);
            on = true;
        };
        $el.play = function () {
            $el.goToNextSlide();
            settings.auto = true;
            plugin.auto();
        };
        $el.pause = function () {
            settings.auto = false;
             clearInterval(interval);

        };
		
		
		
        $el.refresh = function () {
            refresh.init();
        };
        $el.getCurrentSlideCount = function () {
            var sc = scene;
            
            return sc + 1;
        }; 
        $el.getTotalSlideCount = function () {
            return $slide.find('.vb-slide').length;
        };
        $el.goToSlide = function (s) {
            
             scene = s;
            
            $el.mode(false);
            if (settings.gallery === true) {
                plugin.slideThumb();
            }
        };
        $el.destroy = function () {
            if ($el.lightSlider) {
                $el.goToPrevSlide = function(){};
                $el.goToNextSlide = function(){};
                $el.mode = function(){};
                $el.play = function(){};
                $el.pause = function(){};
                $el.refresh = function(){};
                $el.getCurrentSlideCount = function(){};
                $el.getTotalSlideCount = function(){};
                $el.goToSlide = function(){}; 
                $el.lightSlider = null;
                refresh = {
                    init : function(){}
                };
                $el.parent().parent().find('.lSAction, .vb-pager-list,.vb-thumbnail-list').remove();
                $el.removeClass('vb-slider-list vb-mode-fade  vb-mode-slide vb-grab lsGrabbing leftEnd right').removeAttr('style').unwrap().unwrap();
                $el.children().removeAttr('style');
                $children.removeClass('vb-slide active vb-slide-active');
                $el.find('.clone').remove();
                $children = null;
                interval = null;
                on = false;
                scene = 0;
            }
			
 

        };
        setTimeout(function () {

            settings.onSliderLoad.call(this, $el);
			plugin.shadom_min();
         }, 10);
		
                setTimeout(function () {
			 $el.removeClass('vb-moving');

				},1000);
		 
        $(window).on('resize orientationchange', function (e) {
            setTimeout(function () {
 
                if (e.preventDefault) {
                    e.preventDefault();
                } else {
                    e.returnValue = false;
                }
                refresh.init();
 			 
				 
				 
            }, 200);
        });
        return this;
    };
}(jQuery));