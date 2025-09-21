(function($, undefined) {
 'use strict';
  	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																			Isset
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
 
  
	/***********************************************************************************************************************************************
	------------------------------------------------------------------------------------------------------------------------------------------------
																Frontend Control Previw
	-----------------------------------------------------------------------------------------------------------------------------------------------
	************************************************************************************************************************************************/
 
	
 	$.fn.vb_frontend_control_preview  = function(data='') {

		
		var $this= $(this);
		
 		var $options = $this.parents('.vb_options').first();
		var key = $options.attr('data-key');
		var	id = $options.attr('data-id');
		var type =$options.attr('data-type');
		var type =$options.attr('data-type');
		var control_type =$this.attr('control-type');
		
		 
 		if(!$this.hasClass('vb_not_preview')  && ($this.parents('.vb_has_preview').length ||  $this.hasClass('vb_has_preview')|| $this.find('.vb_has_preview').length)){
   				var element=' .vb-el-'+ key+'';
 				var  args={
					'key'			: key,
					'id'			: id,
					'type'			: type,
					'data'			: data,
					'wrapper'		: 'body #vb-wrapper-'+vb.post_id+'.vb_wrapper_preview' ,
					'responsive'		: '' ,
				};
				
 				var css ={};
				 
				 css['css']='';
				 css['tablet_css']='';
				 css['moible_css']='';
				 
				 
					if (typeof vb_preview_element_css[id]  === 'function') {
						var item_css= vb_preview_element_css[id](args );
						args['responsive']='';
						if(isset(item_css)){
							css['css']+= isset(item_css);
						}
					 
						args['responsive']='_tablet';
						var tablet_item_css= vb_preview_element_css[id](args );
						if(isset( tablet_item_css)){
							css['tablet_css']+= isset(tablet_item_css);
						}
						
						
						args['responsive']='_mobile';
						var mobile_item_css= vb_preview_element_css[id](args );
						if(isset( mobile_item_css)){
							css['mobile_css']+=isset(mobile_item_css);
						}	
					}
					if (typeof vb_preview_element_css['element'] === 'function') {
						args['responsive']='';
						var element_item_css= vb_preview_element_css['element'](args );
						if(isset(element_item_css)){
							css['css']+= isset(element_item_css);
						}
						
						args['responsive']='_tablet';
						var tablet_element_item_css= vb_preview_element_css['element'](args );
						if(isset( tablet_element_item_css)){
							css['tablet_css']+= isset(tablet_element_item_css);
						}
						
						
						args['responsive']='_mobile';
						var mobile_element_item_css= vb_preview_element_css['element'](args );
						if(isset( mobile_element_item_css)){
							css['mobile_css']+=isset(mobile_element_item_css);
						}	
					}
  		 
				var css_style='';
				if(isset( css.css)){
					 css_style+= css.css;
				}
				
				 
				if(isset( css.tablet_css)){
					 css_style+= '@media (max-width: 1024px)   {'+isset(css.tablet_css)+'}';
				}
				if(isset(css.mobile_css)){
					 css_style+= '@media (max-width: 767px)  {'+isset(css.mobile_css)+'}';
				} 
				
				
			
				if($().vb_frontend().find('.vb_element_preview.vb-el-'+args.key+'').length===0){
						$().vb_frontend().prepend('<aside class="vb-el-'+args.id+' vb_element_preview vb-el-'+args.key+'" style=""><style type="text/css"></style><div class="vb_preview_style"></div></aside>');
				}
				 css_style = css_style.replace(/undefined/g, '');
				 
				var old_css_style= $().vb_frontend().find('.vb-el-'+args.key+' > style').html();
				if(old_css_style!==css_style){
 				$().vb_frontend().find('.vb-el-'+args.key+' > style').html('').append(css_style);
				}
				 
				if (typeof vb_preview_element_style[id]  === 'function') {
	
					var item_style= vb_preview_element_style[id](args );
					var style='';
					if(isset(item_style)){
					$.each(item_style, function(id, href) {
						 style+="<link rel='stylesheet' id='"+id+"-css' href='"+href+"' media='all' />";
					});
					}
					
					var old_style= $().vb_frontend().find('.vb-el-'+args.key+' > .vb_preview_style').html();
					if(old_style!==style){
 					$().vb_frontend().find('.vb-el-'+args.key+' > .vb_preview_style').html('').append(style);
					}
				}
				
				
				
				
				var args_js=args;
				args_js['wrapper']=$().vb_frontend();
				args_js['preview']=$().vb_preview();
 
 				if (typeof  vb_preview_element_js[id]=== 'function') {
					vb_preview_element_js[id](args_js );
				}
 				if (typeof  vb_preview_element_js['element']=== 'function') {
					vb_preview_element_js['element'](args_js );
				}
				
				var massage ={
				'massage':'triggerChange',	
				'element':'.vb_element_preview.vb-el-'+key+'',
				};
				$('.vb_preview')[0].contentWindow.postMessage(massage, '*');
				
				
  				
		}
	};
	
 	$.fn.vb_frontend_control_preview_ajax  = function(data='') {
	var ajax_key = Math.floor(Math.random() * 9999999999);

		var $this= $(this);
		
 		var $options = $this.parents('.vb_options').first();
		var key = $options.attr('data-key');
		var	id = $options.attr('data-id');
		var type =$options.attr('data-type');
 		var control_type =$this.attr('control-type');
		
		 
		if( !$this.hasClass('vb_not_preview')  && ( $this.parents('.vb_has_preview').length || $this.hasClass('vb_has_preview')|| $this.find('.vb_has_preview').length)){
		}else{
 		 
 				if(type==='global'){
					
 					$().vb_frontend_wrapper_append();
					
				}else{
					
 					$().vb_frontend().find('.vb_element_preview.vb-el-'+key+'').attr('ajax-key',ajax_key);
					var elements = $('.vb_element[data-key='+key+']').vb_output(true);
					$.ajax({
						url: vb.ajaxurl,
						type: 'POST',
						data: {
							action: 'vb_preview_config_list_ajax',
							element: elements,
							type: type,
							post_id: vb.post_id,
							preview:true,
							_wpnonce: vb.nonce,

						},
 		
						success: function(data) {
							 
							var el=$().vb_frontend().find('.vb_element_preview.vb-el-'+key+'[ajax-key="'+ajax_key+'"]');
							el.html('').append(data);
							if(el.children().first().parent().is( '.vb_element_preview.vb-el-'+key+'[ajax-key="'+ajax_key+'"]' ) ) {
								el.children().first().vb_frontend_element_cover('active');
								el.children().first().unwrap();
							}
							var massage ={'massage':'triggerChange','element':'.vb_element_preview.vb-el-'+key+''};
							$('.vb_preview')[0].contentWindow.postMessage(massage, '*');
					 
						 },
						timeout: 40000,
						error: function(requestObject, error, errorThrown) {
							$().vb_error(error);
						}					 
					
					});		 
				}
				
 			
		}
 		
	};
 

})(jQuery);