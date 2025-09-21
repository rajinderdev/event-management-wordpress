(function($, undefined) {
    'use strict';
/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Coloris
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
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
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
         																	Coloris
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
     $.fn.vb_coloris = function() { 
  		 rang_Coloris({el: '.vb-coloris',swatches: [
			'rgba(255,255,255,0.0)','#000000','#ffffff','#444444','#888888','#bbbbbb','#FF1493','#FF00FF','#9400D3','#FA8072','#FF0000','#8B0000','#FF8C00','#FF4500','#ffd800','#FFFF00','#F0E68C','#ADFF2F','#32CD32','#00FA9A','#20B2AA','#00FFFF','#00CED1','#00BFFF','#6495ED','#0000FF','#191970','#D2691E','#A52A2A','#800000','#708090','rgba(0,0,0,0.5)','rgba(255,255,255,0.5)'    	 ]
		});
			 
	 };
 	 
	$.fn.vb_fontfamily = function() { 	
	 
		$(this).find('.vb_fontfamily').vb_fontpicker({lang:'fa',showClear: true,   variants: false,   localFonts: false}).on('change', function() {
			var $this =$(this);
 		 
				$this.trigger('input');
  		});
 	};
	 
	 
	  
 	$.fn.vb_control_default = function($options) {
		
 		var value_default = {};
		if(isset($options.options)){
		jQuery.each($options.options, function (index, option) {
 
			if (isset(option['default'])) {
				value_default[index] = option['default'];
			}
		});
		}
 		return isset(value_default);	 
	};
    /*************************************************************************************************************************************************************************
    --------------------------------------------------------------------------------------------------------------------------------------------------------------------------
     																	Fold Hide
    --------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    **************************************************************************************************************************************************************************/
	 $.fn.vb_control_value  = function(data='') {
		var $this  = $(this).parents('.vb_options_wrap').first();
          $this.find('.vb_control_value').each(function() {
 			var data_name = $(this).attr('data-name');
			var value = $().vb_getValueFromObject(data, data_name);
			$(this).attr('data-value',isset(value));
          }); 
    };
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		SettingEmptyAndZero
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	function settingEmptyAndZero(obj) {
		for (var key in obj) {
			if (obj[key] === null || obj[key] === undefined || obj[key] === 'undefined' || obj[key] === '') {
				delete obj[key];
			} else if ($.type(obj[key]) === 'object') {
				settingEmptyAndZero(obj[key]);
					var sum = Object.values(obj[key]).reduce(function(acc, val) {
					return acc + val;
				}, 0);
 				if (sum === 0) {
					delete obj[key];
				}
			}
		}
		return obj;
	}
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Popover Active
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_control_popover_active  = function(data='') {
          $(this).parents('.vb_options').find('[control-type="popover"],[control-type="gradient_color"]').each(function() {
	 
 			var data_id = $(this).attr('control-id');
 			var data_type = $(this).attr('control-type');
 			
			if(data_type==='popover'){
				var value =  $().vb_getValueFromObject(settingEmptyAndZero(data), data_id);
 				if(isset(value)){
					$(this).addClass('vb_popover_show_reset');
				}else{
					$(this).removeClass('vb_popover_show_reset');
				}
			}
			if(data_type==='gradient_color'){
				
 				if ($(this).find('.vb_gradient_color').children().length > 0){
					$(this).addClass('vb_has_gradient_color');
					
				}else{
 					$(this).removeClass('vb_has_gradient_color');
				}
			}
          });
          
		   
    }; 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Data Active
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
    $.fn.vb_data_active  = function(show='') {
		var $data_active=$(this).parent().attr('data-active');
		if (show === 'checked') {
		 if($data_active !=='show'){
				$(this).parent().attr('data-active', 'show');
		 	}
		 } else {
			if($data_active!=='hide'){
					$(this).parent().attr('data-active', 'hide');
			}
		}
	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Fold Parent
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
    $.fn.vb_fold_parent  = function(child='') {
	 $(this).find('.vb_control_'+child+'or_fold_item,.vb_control_'+child+'or_unfold_item,.vb_control_'+child+'and_fold_item,.vb_control_'+child+'and_unfold_item').each(function() {
            var data_name = $(this).attr('data-name');
            var actives = $('[control-id="' + data_name+'"]').attr('data-active');
            if (actives === 'hide') {
                $(this).parent().parent().attr('data-active', 'hide');
            }
        });
	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Fold Child
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_fold_child  = function(child ='',data='') {
		if(child==='child_'){
       		var child_id = $(this).parents('[control-id]').first().attr('control-id');
  			var control_id=  child_id.replace(/\[[^\]]*\]$/, '') ;
 			  data = $().vb_getValueFromObject(data, control_id);
		}
		return data;
	};
	
    /*************************************************************************************************************************************************************************
    --------------------------------------------------------------------------------------------------------------------------------------------------------------------------
     																	Fold Hide
    --------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    **************************************************************************************************************************************************************************/
    $.fn.vb_fold  = function(child='',data='') {
		var $this  = $(this).parents('.vb_options_middle').first();
 		
		 
 		/*---------------------------------- Or Fold --------------------------------------*/

        $this.find('.vb_control_'+child+'or_fold').each(function() {
 			var datas = $(this).vb_fold_child(child,data);
			var show='';
            $(this).find('.vb_control_'+child+'or_fold_item').each(function() {
				var vb_options = $(this).parents('.vb_options');
		 		
                var data_name = $(this).attr('data-name');
                var data_value = $(this).attr('data-value');
 				var value = $().vb_getValueFromObject(datas, data_name);
		 		if(child==='child_'){
						vb_options = $(this).parents('.vb_list_item,.vb_tab_item,[control-type="url"],[control-type="multi_options"],[control-type="popover"],[control-type="multi_control"]').first();
						var child_id=vb_options.attr('control-id');
						if(vb_options.hasClass('vb_list_item')){
						  child_id= vb_options.attr('list-key');
						}
						if(vb_options.hasClass('vb_tab_item')){
						  child_id= vb_options.attr('tab-key');
						}
                	 	data_name =child_id+'['+data_name+']';
   				} 		
			 	if(data_name==='responsive'){
						if ($('.vb_builder').hasClass('vb_responsive_mobile') && data_value === 'mobile') {
							show = 'checked';
						} else if ($('.vb_builder').hasClass('vb_responsive_tablet') && data_value === 'tablet') {
							show = 'checked';
					} else if (!$('.vb_builder').hasClass('vb_responsive_mobile') && !$('.vb_builder').hasClass('vb_responsive_tablet') && data_value === 'desktop') {
						show = 'checked';
					}

				}else{

				  	var hover = vb_options.find('[control-type="hover"][control-id="'+data_name+'"] [hover-id="'+data_value+'"]').attr('hover-active');
				 	if(hover==='active'){
						show = 'checked';
					}
				 
					if (value === data_value) {
						show = 'checked';
					} 
					
					if (data_value === 'isset' && isset(value)) {
						show = 'checked';
					}
					 
					if (data_value === 'empty' && !isset(value)) {
						show = 'checked';
					}  
					 
 					var actives = vb_options.find('[control-id="' + data_name+'"]').attr('data-active');
					if (actives === 'hide') {
						show = '';
					} 
				}
				if(show==='checked'){
					return false;  
				}
				 
           }); 
			$(this).vb_data_active(show);
            
		
        });
		
/*---------------------------------- Or unFold --------------------------------------*/

        $this.find('.vb_control_'+child+'or_unfold').each(function() {
 			var datas = $(this).vb_fold_child(child,data);
             var show='checked';
            $(this).find('.vb_control_'+child+'or_unfold_item').each(function() {
				var vb_options = $(this).parents('.vb_options');
                 var data_name = $(this).attr('data-name');
                var data_value = $(this).attr('data-value');
 				var value = $().vb_getValueFromObject(datas, data_name);
 				if(child==='child_'){
						vb_options = $(this).parents('.vb_list_item,.vb_tab_item,[control-type="url"],[control-type="multi_options"],[control-type="popover"],[control-type="multi_control"]').first();
						var child_id=vb_options.attr('control-id');
						if(vb_options.hasClass('vb_list_item')){
						  child_id= vb_options.attr('list-key');
						}
						if(vb_options.hasClass('vb_tab_item')){
						  child_id= vb_options.attr('tab-key');
						}
                	 	data_name =child_id+'['+data_name+']';
   				} 		
			  	if(data_name==='responsive'){
					if($('.vb_builder').hasClass('vb_responsive_mobile') && data_value==='mobile'){
 						show = '';
 					}else if($('.vb_builder').hasClass('vb_responsive_tablet') && data_value==='tablet'){
						show = '';
					} else if (!$('.vb_builder').hasClass('vb_responsive_mobile') && !$('.vb_builder').hasClass('vb_responsive_tablet') && data_value === 'desktop') {
						show = '';
 					}
				}else{
 				 
				  	var hover = vb_options.find('[control-type="hover"][control-id="'+data_name+'"] [hover-id="'+data_value+'"]').attr('hover-active');
				 	if(hover==='active'){
						show = '';
					}
					if (value === data_value) {
						show = '';
					}
					if (data_value === 'isset' && isset(value)) {
						show = '';
					}
					if (data_value === 'empty' && !isset(value)) {
						show = '';
					} 
				 
					var actives = vb_options.find('[control-id="' + data_name+'"]').attr('data-active');
					if (actives === 'hide') {
						show = '';
					}
					
				}
				if(show===''){
					return false;  
				}
				 	
           }); 
 
			$(this).vb_data_active(show);

        });		

		/*---------------------------------- and unFold --------------------------------------*/
       $this.find('.vb_control_'+child+'and_fold').each(function() {
 			var datas = $(this).vb_fold_child(child,data);
             var show='checked';
             $(this).find('.vb_control_'+child+'and_fold_item').each(function() {
				var vb_options = $(this).parents('.vb_options');
 
                var data_name = $(this).attr('data-name');
                var data_value = $(this).attr('data-value');
 				var value = $().vb_getValueFromObject(datas, data_name);
 				if(child==='child_'){
						vb_options = $(this).parents('.vb_list_item,.vb_tab_item,[control-type="url"],[control-type="multi_options"],[control-type="popover"],[control-type="multi_control"]').first();
						var child_id=vb_options.attr('control-id');
						if(vb_options.hasClass('vb_list_item')){
						  child_id= vb_options.attr('list-key');
						}
						if(vb_options.hasClass('vb_tab_item')){
						  child_id= vb_options.attr('tab-key');
						}
                	 	data_name =child_id+'['+data_name+']';
   				} 		
				
				 var hover = vb_options.find('[control-type="hover"][control-id="'+data_name+'"] [hover-id="'+data_value+'"]').attr('hover-active');
				 if(hover==='active'){
						show = 'checked';
				}else if (value === data_value) {
					show = 'checked';
				}else if (data_value === 'isset' && isset(value)) {
 					show = 'checked';
				}else if (data_value === 'empty' && !isset(value)) {
 					show = 'checked';
				}else{
 					show = '';
					return false;  
				}
				var actives = vb_options.find('[control-id="' + data_name+'"]').attr('data-active');
				if (actives === 'hide') {
 					show = '';
					return false;  
				} 
				
				
           }); 
 		 $(this).vb_data_active(show);

        });
	/*---------------------------------- and unFold --------------------------------------*/
	$this.find('.vb_control_'+child+'and_unfold').each(function() {
		var datas = $(this).vb_fold_child(child, data);
		var show = 'checked';
		$(this).find('.vb_control_'+child+'and_unfold_item').each(function() {
				var vb_options = $(this).parents('.vb_options');
 
                var data_name = $(this).attr('data-name');
                var data_value = $(this).attr('data-value');
 				var value = $().vb_getValueFromObject(datas, data_name);
 				if(child==='child_'){
						vb_options = $(this).parents('.vb_list_item,.vb_tab_item,[control-type="url"],[control-type="multi_options"],[control-type="popover"],[control-type="multi_control"]').first();
						var child_id=vb_options.attr('control-id');
						if(vb_options.hasClass('vb_list_item')){
						  child_id= vb_options.attr('list-key');
						}
						if(vb_options.hasClass('vb_tab_item')){
						  child_id= vb_options.attr('tab-key');
						}
                	 	data_name =child_id+'['+data_name+']';
   				} 		
				
				 var hover = vb_options.find('[control-type="hover"][control-id="'+data_name+'"] [hover-id="'+data_value+'"]').attr('hover-active');
				 if(hover==='active'){
						show = 'checked';
				}else if (value === data_value) {
					show = 'checked';
				}else if (data_value === 'isset' && isset(value)) {
 					show = 'checked';
				}else if (data_value === 'empty' && !isset(value)) {
 					show = 'checked';
				}else{
 					show = '';
					return false;  
				}
				var actives = vb_options.find('[control-id="' + data_name+'"]').attr('data-active');
				if (actives === 'hide') {
 					show = '';
					return false;  
				} 
				
		});
		if(show==='checked'){
 			show='';	
		}else{
 			show='checked';	
		}
		$(this).vb_data_active(show);
	});
    }; 
	/*************************************************************************************************************************************************************************
    --------------------------------------------------------------------------------------------------------------------------------------------------------------------------
     																	All Fold
    --------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    **************************************************************************************************************************************************************************/
	$.fn.vb_all_fold  = function(serialize='') {

		var $this= $(this);
  		var data=serialize;
 			if(isset(serialize)===''){
				data = $this.parents('.vb_options').vb_serializeFormToObject();
			}
					 
		$this.vb_control_value(data);
 		$this.vb_control_popover_active(data);
 		$this.vb_fold('',data);
		$this.vb_fold('child_',data);
 	};
		
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Number Set Empty
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_number_set_empty  = function() {
		
		var $multi_options=$(this);
		if($multi_options.hasClass('vb_control_number_set')){
			
			var $responsive='';
  			var val ='';
			$multi_options.find('.vb_control[control-type="number"]').each(function(index, element) {
				 
				 var value = $(this).find('input[type="number"]').val();
				 if(isset(value)){
					 val =value;
				 }
 
			});

			if(isset(val)){
 				$multi_options.find('.vb_control[control-type="number"]').each(function(index, element) {
		 			var input_placeholder = $(this).find('input[type="number"]').attr('placeholder');
					if(input_placeholder!=='0'){
   						$(this).find('input[type="number"]').attr('placeholder','0');
					}
				});
			}else{
				
				$multi_options.find('.vb_control[control-type="number"]').each(function(index, element) {
					
 					var default_placeholder =$(this).find('input[type="number"][default-placeholder]').attr('default-placeholder');
					var input_default_placeholder = $(this).find('input[type="number"]').attr('placeholder');
					if(input_default_placeholder!==default_placeholder){
  					$(this).find('input[type="number"]').attr('placeholder',default_placeholder);
					}
				 
 				});
			}
		}
 
	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Number PlaceHolder
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_number_placeholder  = function() {
		var $options= $(this);
 
  		 $options.find('[control-type="multi_options"]:not(.vb_control_tablet,.vb_control_mobile),[control-type="popover"]:not(.vb_control_tablet,.vb_control_mobile)').each(function(index, element) {
			$(this).vb_number_set_empty();
 		});
	 
 				 
		$(this).find('.vb_control.vb_control_tablet[control-type="multi_options"],.vb_control.vb_control_mobile[control-type="multi_options"]').each(function(index, element) {
			var $multi_options=$(this);
			var $control_id =$multi_options.attr('control-id');
 			var $parant_id='';
			if($(this).hasClass('vb_control_mobile')){
				$parant_id =$control_id.replace('_mobile', '_tablet');
			}else{
				$parant_id =$control_id.replace('_tablet', '');
			}
 					
			$multi_options.find('.vb_control[control-type="number"]').each(function(index, element) {
  				var control_parent =	$multi_options.parent().find('[control-id="'+$parant_id+'"] li:eq(' + (index) + ')');
				var value=control_parent.find('input[type="number"]').val();
 	 			var defalut_placeholder= control_parent.find('input[type="number"][placeholder]').attr('placeholder');
				 
				 if(!isset(value)){
					value = defalut_placeholder;
				 }
				var input_placeholder = $(this).find('input[type="number"]').attr('placeholder');
 				if(input_placeholder!==value){
				$(this).find('input[type="number"]').attr('placeholder',value);
				}
				var input_default_placeholder =  $(this).find('input[type="number"]').attr('default-placeholder');
				if(input_default_placeholder!==value){
				$(this).find('input[type="number"]').attr('default-placeholder',value);
				}
 			});
			$multi_options.vb_number_set_empty();
			
		});		
			
		$(this).find('.vb_control.vb_control_tablet:is([control-type="size"],[control-type="number"]),.vb_control.vb_control_mobile:is([control-type="size"],[control-type="number"])').each(function(index, element) {
	 
			var $number=$(this);
			var $control_id =$number.attr('control-id');
 			var $parant_id='';
			if($(this).hasClass('vb_control_mobile')){
				$parant_id =$control_id.replace('_mobile', '_tablet');
			}else{
				$parant_id =$control_id.replace('_tablet', '');
			}
			var control_parent =	$number.parent().find('[control-id="'+$parant_id+'"]');
			var value=control_parent.find('input[type="number"]').val();
 	 		var defalut_placeholder= control_parent.find('input[type="number"][placeholder]').attr('placeholder');
			 if(!isset(value)){
				value = defalut_placeholder;
			 }
			var input_placeholder = $(this).find('input[type="number"]').attr('placeholder');
			if(input_placeholder!==value){
				$(this).find('input[type="number"]').attr('placeholder',value);
			}
			var input_default_placeholder =  $(this).find('input[type="number"]').attr('default-placeholder');
			if(input_default_placeholder!==value){
				$(this).find('input[type="number"]').attr('default-placeholder',value);
			}
  			
		});		 
			 
			 
 	};		
	/*************************************************************************************************************************************************************************
    --------------------------------------------------------------------------------------------------------------------------------------------------------------------------
     																	Vb Icon Fonts Html
    --------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    **************************************************************************************************************************************************************************/
		
	$.fn.vb_icon_fonts_html  = function(full='') {
		 var $style={};
		 
		$('[control-type="icon"]').each(function(index) {
	 
            var $font_family = $(this).find('input').val();
		 
			
 			if ($font_family.indexOf('fa-') !== -1|| full==='full') {  
				$style['vb_fontawesome'] = visualbuilder_dir.dir+'assets/css/fonts/fontawesome.css';
			
			}
			if ($font_family.indexOf('flaticonarrow-'|| full==='full') !== -1) {  
				$style['vb_flaticonarrow'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonarrow.css';
			}
			if ($font_family.indexOf('flaticonmultimedia-'|| full==='full') !== -1 || full==='full') {  
				$style['vb_flaticonmultimedia'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonarrow.css';
			} 
			
			if ($font_family.indexOf('flaticonbusiness-') !== -1 || full==='full') {  
				$style['vb_flaticonbusiness'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonbusiness.css';
			} 
			if ($font_family.indexOf('flaticonoffice-') !== -1 || full==='full') {  
				$style['vb_flaticonoffice'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonoffice.css';
			} 
			if ($font_family.indexOf('flaticoninterface-') !== -1 || full==='full') {  
				$style['vb_flaticoninterface'] = visualbuilder_dir.dir+'assets/css/fonts/flaticoninterface.css';
			} 
			if ($font_family.indexOf('flaticonessentialset-') !== -1 || full==='full') {  
				$style['vb_flaticonessentialset'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonessentialset.css';
			} 
			if ($font_family.indexOf('flaticontechsupport-') !== -1 || full==='full') {  
				$style['vb_flaticontechsupport'] = visualbuilder_dir.dir+'assets/css/fonts/flaticontechsupport.css';
			} 
			if ($font_family.indexOf('flaticontech-') !== -1 || full==='full') {  
				$style['vb_flaticontech'] = visualbuilder_dir.dir+'assets/css/fonts/flaticontech.css';
			} 
			if ($font_family.indexOf('flaticonstrategy-') !== -1 || full==='full') {  
				$style['vb_flaticonstrategy'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonstrategy.css';
			} 
			if ($font_family.indexOf('flaticonhipster-') !== -1 || full==='full') {  
				$style['vb_flaticonhipster'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonhipster.css';
			} 
			if ($font_family.indexOf('flaticonfashion-') !== -1 || full==='full') {  
				$style['vb_flaticonfashion'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonfashion.css';
			} 
			if ($font_family.indexOf('flaticonwebdesign-') !== -1 || full==='full') {  
				$style['vb_flaticonwebdesign'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonwebdesign.css';
			} 
			if ($font_family.indexOf('flaticontravel-') !== -1 || full==='full') {  
				$style['vb_flaticontravel'] = visualbuilder_dir.dir+'assets/css/fonts/flaticontravel.css';
			} 
			if ($font_family.indexOf('flaticonnetwork-') !== -1 || full==='full') {  
				$style['vb_flaticonnetwork'] = visualbuilder_dir.dir+'assets/css/fonts/flaticonnetwork.css';
			} 
			 
			if ($font_family.indexOf('metrizeicon-') !== -1 || full==='full') {  
				$style['vb_metrizeicon'] = visualbuilder_dir.dir+'assets/css/fonts/metrizeicon.css';
			}
			if ($font_family.indexOf('typcn-') !== -1 || full==='full') {  
				$style['vb_typcn'] = visualbuilder_dir.dir+'assets/css/fonts/typcn.css';
			} 
			
					
        });	
		var $html='';
		$.each($style, function(id, url) {
 			$html+='<link rel="stylesheet" id="'+id+'-css" href="'+url+'" media="all">';
		});
		return $html;
	};		
	/*************************************************************************************************************************************************************************
    --------------------------------------------------------------------------------------------------------------------------------------------------------------------------
     																	Vb Icon Fonts
    --------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    **************************************************************************************************************************************************************************/
    $.fn.vb_icon_fonts  = function($full='') {
		if($('body').find('.vb_icon_fonts').length === 0){
			$('body').append('<div class="vb_icon_fonts">');
		 } 
		var $old=$('body').find('.vb_icon_fonts').html();
  
 		var $html= $().vb_icon_fonts_html($full);
		if($old!==$html){
		 $('body').find('.vb_icon_fonts').html('').append($html);
		}

 	}; 
	
	
	
	
    /*************************************************************************************************************************************************************************
    --------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    Tabs
    --------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    **************************************************************************************************************************************************************************/
     $.fn.vb_code_textarea  = function() {
		$(this).find('[control-type="code"] textarea').each(function() {
              var lines = $(this).val().split("\n").length;
            $(this).prev().empty();
				for (var i = 1; i <= lines; i++) {
				   $(this).prev().append(i + "<br>");
				}
			});
	};
 
    /*************************************************************************************************************************************************************************
    --------------------------------------------------------------------------------------------------------------------------------------------------------------------------
   																	 ImageSet
    --------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    **************************************************************************************************************************************************************************/
	$.fn.vb_image_set = function () {
		$('.vb_has_image').each(function (index, element) {
			var $this = $(this);
			var image_id = $this.parent().prevAll('.vb_input_image_id').val();
			var names = $this.find('.vb_image_id').parents('[control-id]').first().attr('control-id');
			var old_full_url = $this.find('.vb_input_image_url').val();
			var old_medium_url = $this.find('img').attr('src');
	
			if (isset(image_id)) {
				$.ajax({
					type: 'POST',
					url: vb.ajaxurl,
					data: {
						action: 'vb_control_image_set',
						id: image_id,
						_wpnonce: vb.nonce,
						post_id: vb_empty(vb, 'post_id')
					},
					success: function (response) {
						if (response.success && response.data) {
							//$this.find('.vb_loading').remove();
	
							var full_url = response.data.full;
							var full_medium = response.data.medium;
				 
 							
							if (full_medium !== old_medium_url) {
								if(isset(full_medium)){
									$this.find('img').attr('value', full_medium);
								}else{
									$this.find('img').attr('value', full_url);
								}
 							}
							if (old_full_url !== full_url) {
								$this.find('.vb_input_image_url').attr('value', full_url);
								$this.find('input').trigger('input');

 							}
	
						}
					},
					error: function (xhr, status, error) {
						console.error('vb_image_set error:', error);
					}
				});
			}
		});
	};

 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	Control Gallery Set
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$.fn.vb_gallery_set = function() {
		
		$('.vb_has_gallery').each(function(index, element) {
			var	$this =$(this);
			var	id =$(this).attr('gallery-id');
			var gallery_id = $(this).find('.vb_gallery_id').text();
			if(isset(gallery_id)){
 	 
 				$.ajax({
					type: 'POST',
					url: vb.ajaxurl,
					data: {
						action: 'vb_control_gallery_set',
						gallery: gallery_id,
						id: id,
						_wpnonce: vb.nonce,
						post_id : vb_empty(vb,'post_id'),


					},
					imeout: 30000,
	
					success: function(data) {
 							$this.addClass('vb_has_gallery').find('.vb_loading').remove();
							$this.find('.vb_loading').remove();
							$this.find('.vb_gallery_id').remove();
							$this.html('');

 							$this.append(data);
					 
					}
    
       	 		});
			}
		});

     };
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	Control Editor Set
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
    $.fn.vb_editor  = function() {
		
		var $this =$(this);
		
 		setTimeout(function() {
			
			$this.find('.vb_control_editor').each(function() {
				var $editor = $(this);
 				var $id = $(this).attr('editor-id');
				if($(this).children().hasClass('wp-editor-wrap')){
				}else{
				wp.editor.remove('vb_label_'+$id);
   				wp.editor.initialize( 'vb_label_'+$id  , {
					tinymce: {
					  height: 300,  
					  plugins : 'charmap colorpicker hr lists paste tabfocus textcolor fullscreen wordpress wpautoresize wpeditimage wpemoji wpgallery wplink wptextpattern',
					  toolbar1: 'formatselect,bold,italic,bullist,numlist,blockquote,alignleft,aligncenter,alignright,link,wp_more,spellchecker,fullscreen,wp_adv,listbuttons',
					  toolbar2: 'styleselect,strikethrough,hr,forecolor,pastetext,removeformat,charmap,outdent,indent,undo,redo,wp_help',
  					},
					quicktags: true,
					mediaButtons: true
				});
			 
				}
           	setTimeout(function() {
                var updateTextarea = function() {
                    var tinymceContent = tinyMCE.get('vb_label_' + $id).getContent();
                    $editor.find('textarea').val(tinymceContent).trigger('input');
                };

                 tinyMCE.get('vb_label_' + $id).on('change input keyup keydown click', updateTextarea);
                  $editor.find('iframe').contents().find('#tinymce').on('change input keyup keydown click', updateTextarea);

         	 }, 50);

			});
			
			
			
 		},100);
  
	 };
	 
	$.fn.vb_editor_remove = function() {
		$(this).find('.vb_control_editor').each(function() {
			
 			var $id = $(this).attr('editor-id');
 			wp.editor.remove('vb_label_'+$id);
		});
		
		$('body').find('.ui-helper-hidden-accessible').each(function(index) {
		   if (index > 0) {
				$(this).remove();
			}
		});
		$('body').find('[id*="ui-id-"]').each(function(index) {
		   if (index > 0) {
				$(this).remove();
			}
		});
		$('body').find('.vb-font-picker').each(function(index) {
 				$(this).remove();
			 
		});
 	 }; 
	$.fn.vb_font_picker_remove = function() {
	 $('body').find('.vb-font-picker:not(.vb-fp-select)').each(function(index) {
 				$(this).remove();
			 
		});
 	 }; 
	 
	 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	List Title Live
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/     
	$.fn.vb_list_title_live = function() {
		
		var $this = $(this);
		if($(this).hasClass('vb_list_item')){
  		} else{
			$this =$(this).find('.vb_list_item');
		}
 
		  $this.each(function() {
			var $data_preview= $(this).parents('[control-type="list"]').find('.vb_options_data').attr('data-preview');
 		   var $val= '';
		   
		  if( isset($data_preview)){
			 var $list_key=  $(this).attr('list-key');
			 var control_type= $(this).find('[control-id="'+$list_key+'['+$data_preview+']"]').attr('control-type');
			 if(control_type==='radio'){
				 $val =$(this).find('[control-id="'+$list_key+'['+$data_preview+']"]').find('input:checked').first().next('label').text();

			 }else{
			 	$val =$(this).find('[control-id="'+$list_key+'['+$data_preview+']"]').find('input,select,textarea').first().val();
			 }
		   }
			 $(this).find('.vb_list_title span').html('').append($val);
		});
    };
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	Control Sortablee
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/    
	$.fn.vb_control_sortable = function() {
 		$(this).find('[control-type="list"],[control-type="tab"]').find('.vb_control_content').first().sortable({
			opacity: 0.6,
			stop: function() {
				$(this).vb_element_drop_data();
				$(this).parents('.vb_control,.vb_control_child').first().trigger('input');
			}
		}); 
				
		$(this).find('.vb_gallery_list').sortable({
			opacity: 0.6,
 			stop: function() {
				$(this).vb_element_drop_data();
				$(this).parents('.vb_control,.vb_control_child').first().trigger('input');
 			}
		}); 
		$(this).find('.vb_gradient_color').sortable({
			opacity: 0.6,
 			stop: function() {
				$(this).vb_element_drop_data();
				$(this).parents('.vb_control,.vb_control_child').first().trigger('input');
				}
		}); 
				
		  
	};



})(jQuery);	