<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																Element Builder
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
 if ( !function_exists ( "vb_element_builder" )){ 
function vb_element_builder( $widget, $options ) {
	$options=$options;
	foreach ( $options as $id => $settings ) {
 	vb_elementor_control( $widget,$id,$settings );		
	}
}
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 															  	Elementor Control
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if ( !function_exists ( "vb_elementor_control" )){ 
function vb_elementor_control( $widget,$id='',$settings='' ) {
 	$options = isset($settings['options']) ? $settings['options'] : '';
	$type = isset($settings['type']) ? $settings['type'] : '';
 
   
	if(!empty($settings['name_bold'])){
 		$settings['classes'] ='vb-elementor-label-name-bold';
	}
 	if (!empty($type) ){
		switch ( $type) {
			case 'section_start':
 					$widget->start_controls_section( $id,$settings  );
				break;
				case 'section_end':
					$widget->end_controls_section();
 				break;
 				case 'text':
					$settings['type'] = \Elementor\Controls_Manager::TEXT;
				break;
 				case 'number':
 					$settings['type'] = \Elementor\Controls_Manager::NUMBER;
					if(empty($settings['selectors']) && !empty($settings['css'])){
						$settings['selectors'] = ['{{WRAPPER}} [class*="vb-el-"]' =>  $settings['css'].':{{VALUE}};'];
 					}
 				break;
		 
				case 'color':
				case 'color_rgba':
				case 'gradient_color':

					$settings['type'] = \Elementor\Controls_Manager::COLOR;
					if(empty($settings['selectors']) && !empty($settings['css'])){
						$settings['selectors'] = ['{{WRAPPER}} [class*="vb-el-"]' => $settings['css'].':{{VALUE}};'];
 					}
					
				 break;
 				break;
				case 'textarea':
					$settings['type'] = \Elementor\Controls_Manager::TEXTAREA;
				break;
		
				case 'code':
					$settings['type'] = \Elementor\Controls_Manager::CODE;
					break;
		 
				case 'select':
 					$settings['type'] = \Elementor\Controls_Manager::SELECT;
					if(!empty($settings['css'])){
						$settings['selectors'] = ['{{WRAPPER}} [class*="vb-el-"]' =>$settings['css'].':{{VALUE}};'];
 					}					
					
					break;
				case 'slider':
				case 'size':
					$settings['type'] = \Elementor\Controls_Manager::SLIDER;
				 
					if(empty($settings['selectors']) && !empty($settings['css'])){
						$unit= empty($settings['remove_unit'])?'{{UNIT}}':'';
						$settings['selectors'] = ['{{WRAPPER}} [class*="vb-el-"]' =>$settings['css'].':{{SIZE}}'.$unit.';'];
 					}
				break;
 				case 'switcher':
					$settings['type'] = \Elementor\Controls_Manager::SWITCHER;
					break;			
 				case 'radio':
					$settings['type'] = \Elementor\Controls_Manager::SELECT;
				break;
 			 
				case 'choose':
					$settings['type'] = \Elementor\Controls_Manager::CHOOSE;
 					$settings['options']=vb_elementor_control_choose(vb_empty($settings,'options'));
					if(empty($settings['selectors']) && !empty($settings['css'])){
						$settings['selectors'] = ['{{WRAPPER}} [class*="vb-el-"]' =>$settings['css'].':{{VALUE}};'];
 					}
				break;			
		
				case 'tabs_start':
					$widget->start_controls_tabs( $id,$settings );
 				break;
				case 'tab_start':
  					  $widget->start_controls_tab($id,$settings);
 				break;
				case 'tab_end':
					$widget->end_controls_tab();
 				break;	
				case 'tabs_end':
  					    $widget->end_controls_tabs();
 				break;				
			 
				case 'url':
					$settings['type'] = \Elementor\Controls_Manager::URL;
					$settings['options']=   ['url', 'is_external', 'nofollow' ];
				break;
				case 'image':
					$settings['type'] = \Elementor\Controls_Manager::MEDIA;
				break;
		
				case 'gallery':
						$settings['type'] = \Elementor\Controls_Manager::GALLERY;
				break;
			 
				case 'icon':
 					$settings['type'] = \Elementor\Controls_Manager::ICONS;
				break;
				case 'fontfamily':
 					$settings['type'] = \Elementor\Controls_Manager::FONT;
				break;
				case 'editor':
					$settings['type'] = \Elementor\Controls_Manager::WYSIWYG;
 				break;
				case 'multicheck':
					$settings['type'] = \Elementor\Controls_Manager::SELECT2;
					$settings['multiple'] = true;
				break;
				case 'DIMENSIONS':
				case 'multi_options':
				 
 					$settings['type']=\Elementor\Controls_Manager::DIMENSIONS;
					if(empty($settings['selectors']) && !empty($settings['css'])){
 						$settings['selectors'] = ['{{WRAPPER}} [class*="vb-el-"]' =>$settings['css'].':{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'];
 					}
 
						
						
  				break;
			 
				case 'popover':
				case 'border':
				case 'typography':
				case 'shadow':
				
  					$settings['type'] = \Elementor\Controls_Manager::POPOVER_TOGGLE;
 					 	if(!empty($settings['preview'])){
						$settings['selectors'] = ['' => ''];
						}
 					
  					$widget->add_control( $id.'_popover', $settings );
					
					
					vb_elementor_control_popover( $widget,$id,$settings );
					
 				break;
 				case 'list':
					$settings['type'] = \Elementor\Controls_Manager::REPEATER;
 					$repeater = new \Elementor\Repeater();
					vb_elementor_control_list($repeater,$settings['options']); 
 					$settings['fields']=  $repeater->get_controls();		
  			  	 break;
 				}
		
		}
 		 
 		
 		 if($type == 'section_start'|| 
		 $type == 'section_end'  ||
		 $type == 'start_controls_tabs' ||
		 $type == 'end_controls_tabs'  ||
		 $type == 'start_controls_tab' ||
		 $type == 'end_controls_tab' || 
		 $type == 'tabs_start' || 
		 $type == 'tabs_end' || 
		 $type == 'tab_start' || 
		 $type == 'tab_end' || 
		 $type == 'popover') {
		}else{
			if(vb_empty($settings,'responsive')==true){
   				$widget->add_responsive_control( $id, $settings );
   			}else{
  				$widget->add_control( $id, $settings );
			}
		}
	 
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Elementor Control Popover
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
 if ( !function_exists ( "vb_elementor_control_popover" )){ 
function vb_elementor_control_popover($widget,$id, $settings=array())  {

		$widget->start_popover(); 
		if (isset($settings['options'])) {
		foreach ($settings['options'] as $child_id=>$child_settings) { 
			
			if(!empty($settings['preview'])){
 				$child_settings['condition'] =  [
					$id.'_popover' => 'yes',
				];
			
			} 
 			vb_elementor_control($widget,$child_id, $child_settings);
		}
		} 
		$widget->end_popover();		
	 

}
 }
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																				Elementor Control Choose
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if ( !function_exists ( "vb_elementor_control_choose" )){ 
function vb_elementor_control_choose( $options ) {
	$new_options = [];

	foreach ( $options as $key => $icon ) {
		$new_options[ $key ] = [
			'title' => ucfirst( $key ),
			'icon'  => $icon,
		];
	}

	return $new_options;
}
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 															Elementor Control List
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if ( !function_exists ( "vb_elementor_control_list" )){ 
function vb_elementor_control_list($repeater,$settings=array())  {
	
 
	if (isset($settings)) {
	foreach ($settings as $child_id=>$child_settings) { 
 		vb_elementor_control($repeater,$child_id, $child_settings);
	}
 	}
	
}
}
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 															Prefix label Control
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_prefix_label_control' ) ) { 
function vb_prefix_label_control($object_options = [], $prefix_label = '') {
    $old_options = $object_options;
    $new_options = [];
    
    if (!empty($old_options)) {
        foreach ($old_options as $old_key => $old_value) {
            $new_key = str_replace('{{label}}', $prefix_label, $old_key);
            
            if (is_array($old_value) && $new_key !== 'options') {
                $new_value = vb_prefix_label_control($old_value, $prefix_label);
            } elseif (is_string($old_value) && strpos($old_value, '{{LABEL}}') !== false) {
                $new_value = str_replace('{{LABEL}}', $prefix_label, $old_value);
            } else {
                $new_value = $old_value;
            }
            
            $new_options[$new_key] = $new_value;
        }
    }
    
    return $new_options;
}
}

 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 															Prefix css Control
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_prefix_css_control' ) ) { 
function vb_prefix_css_control($object_options = [], $prefix_css = '') {
    $old_options = $object_options;
    $new_options = [];
    
    if (!empty($old_options)) {
        foreach ($old_options as $old_key => $old_value) {
            $new_key = str_replace('{{CSS}}', $prefix_css, $old_key);
            
            if (is_array($old_value) && $new_key !== 'options') {
                $new_value = vb_prefix_css_control($old_value, $prefix_css);
            } elseif (is_string($old_value) && strpos($old_value, '{{CSS}}') !== false) {
                $new_value = str_replace('{{CSS}}', $prefix_css, $old_value);
            } else {
                $new_value = $old_value;
            }
            
            $new_options[$new_key] = $new_value;
        }
    }
    
    return $new_options;
}
}
 
 