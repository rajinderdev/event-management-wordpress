(function($, undefined) {
	"use strict";
	

	$.fn.vb_widget_builder_tabs = function($bass='',$number='',element_options) {
 		var html = '';
		var array_tab = $().vb_has_tabs(element_options);
		var count_tab = 0;
		
		var option_id= 'widget-'+$bass+'_'+$number;
		
		var tab_cookie='';
		if(vb_isset(option_id)){	
		tab_cookie= $().vb_getCookie('vb_tab_'+option_id);
		}		
		html = '<div class="vb_title_tabs">';
			
			$.each(array_tab, function(key, tabs) {
				count_tab++;
				  
				var tab_active = count_tab === 1 ? 'vb_layout_active' : '';
				if(key ===tab_cookie){
				  tab_active = 'vb_layout_active' ;
				}
				var tab_group = vb_isset(element_options.tab_group);
 				html += '<a class="vb_tab_' + key + ' ' + tab_active + '" data-id="' + key + '">';
				 html += tabs;

				 html += $().vb_control_fold(tab_group[tabs],'or_fold','widget-'+$bass+'[' +$number+']');
				 html += $().vb_control_fold(tab_group[tabs],'and_fold','widget-'+$bass+'[' +$number+']');
				 html += $().vb_control_fold(tab_group[tabs],'or_unfold','widget-'+$bass+'[' +$number+']');
				 html += $().vb_control_fold(tab_group[tabs],'and_unfold','widget-'+$bass+'[' +$number+']');
				 html += '</a>';
				 
 			});
		html += '</div>';
		return html;
	};
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Element Options Content
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$.fn.vb_widget_builder_content = function(data,$bass,$number,element_options) {
  			
	 
 		var html = '';

		var array_tab = $().vb_has_tabs(element_options);
		var count_container = 0;
	 
 		$.each(array_tab, function(key, tabs) {

			count_container++;
			 
				var group_active =count_container === 1 ? 'vb_layout_group_active' : '';	
				 
                html += '<header class="vb_options_wrap ' + group_active + '" data-tab="' + key + '">';
					
                $.each(element_options, function(id, option) {
					let optionss= option;
 					var general = vb_isset(optionss.group) ? encodeURI(optionss.group.toLowerCase()) : 'general';
                    if (key ===  general && id && optionss.type) {
						var data_id = vb_isset(data[id]);
						var $child_id = 'widget-'+$bass+'[' +$number+']['+id+']';
						
                        html += $('body').vb_control(data_id,$child_id,optionss,'widget-'+$bass+'[' +$number+']');
                    }
                });

                html += '</header>';

            }); 
			
			return html;

	};
	
	
 	$.fn.vb_widget_builder_options = function() {
		var $this = $(this);
 
  
		var  $options = vb_isset($this.find('.vb_widget_options').first().text());
		var $settings={};
		var $op =  $().vb_decode($options ,'op');
 		var $settings = $().vb_total_control($().vb_total_control(vb_empty($op,'options')));
		var $bass = $op.id;
		var $numberss = $op.number;
  
 		var $data=[];
		$data = vb_isset($this.find('.vb_widget_data').first().text());
  		 $data =   $().vb_decode($data,'dt');
   		var $html ='';
		$html += '<ul  class="vb_builder_heading">';
		$html += $().vb_builder_desktop();
		$html += $().vb_builder_tablet();
		$html += $().vb_builder_mobile();
		$html += '</ul>';
		
		$html += '<div class="vb_builder_wrap">';
			
			$html += '<div id="vb_options_widget" class="vb_options vb_options_side vb_options_element vb_active vb_options_static">';
			$html += '<div class="vb_options_middle">';
			
			$html += '<div class="vb_options_title">';
			$html += $().vb_widget_builder_tabs($bass,$numberss,$settings);
			$html += '</div>';
			
			$html += '<ul class="vb_options_scroll">';
			$html += '<div class="vb_options_content">';
			  $html += $().vb_widget_builder_content($data,$bass,$numberss,$settings);
			 $html += '</div>';
			 $html += '</ul>';
			
			 $html += '</div>';
			 $html += '</div>';
			 
			 
		$html += '</div>';
		 $html = $($html);
		$html.vb_options_get_local();
		$this.find('.vb_builder').html('').append($html);
			 
		$().vb_options_reload(); 
		 
	};
 
})(jQuery);