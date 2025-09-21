<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Tbox Wrap Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_tbox_wrap_style_elementor' ) ) {
function vb_tbox_wrap_style_elementor() {
	
 	$elementor['tbox_wrap_start']= 
	[
		"label"					=> __('Title Box Wrapper Style','visual-builder'),
		"type"					=> "section_start",
		"tab"					=> \Elementor\Controls_Manager::TAB_STYLE,
	];	 

	$elementor['tbox_wrap_align']= 
	[
		"label"					=> __('Alignment','visual-builder'),
		"type"					=> "choose",
		"responsive"			=>	true,
		"options"					=> vb_align_content_options([],'elementor'),
	];	 
  
	$elementor['tbox_wrap_space']=
	[
		"label"					=> __('Space','visual-builder'),
		"type"					=> "slider" ,
		'size_units' 			=> ['px', 'em'],
		"responsive"			=>	true,
		"css"					=> '--vb-tbox-wrap-sp',
	];
	
	$elementor['tbox_wrap_between']=
	[
		"label"					=> __('Between','visual-builder'),
		"type"					=> "slider" ,
		'size_units' 			=> ['px', 'em'],
		"responsive"			=>	true,
		"css"					=> '--vb-tbox-wrap-gap',
	];
	 
	
	$elementor['tbox_wrap_padding']=
	[
		"label"					=> __('Padding','visual-builder'),
		"type"					=> "multi_options" ,
		"responsive"			=>	true,
		"size_units"			=> ['px','em' ,'%'],		
		"css"				=> '--vb-tbox-wrap-pd',
	];
	 
	$elementor['tbox_wrap_background']=
	[
		"label"					=> __('Background Color','visual-builder'),
		"type"					=> "color" ,
 		"css"					=> '--vb-tbox-wrap-bg',
	];
	
	$elementor['tbox_wrap_border']=
	[
		"label"					=> __('Border','visual-builder'),
		"type"					=> "popover" ,
 		"options"				=>	vb_border_elementor('tbox_wrap_border','--vb-tbox-wrap'),
 		"preview"					=> true,
	];
	
	$elementor['tbox_wrap_border_middle']=
	[
		"label"					=> __('Border Middle','visual-builder'),
		"type"					=> "popover" ,
		"options"				=>	vb_border_mini_elementor('tbox_wrap_border_middle','--vb-tbox-wrap-mid'),
		"preview"					=> true,
	];
	
	$elementor['tbox_wrap_shadow']=
	[
		"label"					=> __('Box Shadow','visual-builder'),
		"type"					=> "popover" ,
 		"options"				=>	vb_shadow_elementor('tbox_wrap_shadow','--vb-tbox-wrap'),
		"preview"					=> true,
		
 	];
	
	$elementor['tbox_wrap_radius']=
	[
		"label"					=> __('Border Radius','visual-builder'),
		"type"					=> "multi_options" ,
 		"css"					=> '--vb-tbox-wrap-rd',
	];
	$elementor['tbox_wrap_style_end']= 
	[
		"type"					=> "section_end",
	];	
	return $elementor; 
	
} 
}

/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Tbox Style Elementor
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
function vb_tbox_style_elementor($widget='',$tab='',$view_all='') {
  
	vb_element_builder( $widget,vb_tbox_wrap_style_elementor());
 	
	
	$tbox_style = vb_button_normal_style_elementor(__('Title Box Style','visual-builder'),'tbox_','--vb-tbox');
	
	unset($tbox_style['tbox_style_heading']);
	unset($tbox_style['tbox_align']);
	unset($tbox_style['tbox_space']);
	unset($tbox_style['tbox_between']);
	unset($tbox_style['tbox_icon_color']);
	unset($tbox_style['tbox_icon_size']);
	unset($tbox_style['tbox_icon_space']);
	vb_element_builder( $widget,$tbox_style);
	 
	if(!empty($tab)){ 
		$tab_style = vb_button_style_elementor( __('Tabs Style','visual-builder'),'tab_','--vb-tab');
		unset($tab_style['tab_style_heading']);
		unset($tab_style['tab_align']);
		unset($tab_style['tab_space']);
		unset($tab_style['tab_icon_color']);
		unset($tab_style['tab_icon_hover_color']);
		unset($tab_style['tab_icon_size']);
		unset($tab_style['tab_icon_space']);
		$tab_style['tab_style_start']['condition']= ['tab'=>'yes'];
		vb_element_builder( $widget,$tab_style);
	}
	
	 
	if(!empty($view_all)){ 
		$view_all_style = vb_button_style_elementor( __('View All Style','visual-builder'),'view_all_','--vb-view');
		unset($view_all_style['view_all_style_heading']);
		unset($view_all_style['view_all_align']);
		unset($view_all_style['view_all_space']);
		unset($view_all_style['view_all_between']);
		unset($view_all_style['view_all_icon_color']);
		unset($view_all_style['view_all_icon_hover_color']);
		unset($view_all_style['view_all_icon_size']);
		unset($view_all_style['view_all_icon_space']);
		$tab_style['tab_style_start']['condition']= ['view_all'=>'yes'];
		vb_element_builder( $widget,$view_all_style);	 
	}
	 
}

 






