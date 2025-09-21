<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Menu Element Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_menu_menu_options' ) ) {
add_filter('vb_menu_options', 'vb_menu_menu_options');
function vb_menu_menu_options($global) {
 	 
	$global['menu'] = 
	[
		'name'					=> 	esc_html__('Menu','visual-builder'),
  		
   	]; 
	
 	$option=[]; 
  	$option['tag']= array( 
		"name"			=>  __('Tag','visual-builder'),
 		"type"			=> "text",
 		"input_width"			=> "100%",
		"placeholder"		=> __('New','visual-builder'),
 	);
 
 	$option['icon_type']=
	[
		"name"					=> __('Icon Type','visual-builder'),
   		"type"					=> "radio",
     	"options"				=> array(
 										"" 			=> __('None','visual-builder'),
 										"icon"			=> __('Icon','visual-builder'),
 										"image"			=> __('Image','visual-builder'),
  									),
   	];
  
 
 	$option['icon']=
	[
		"name"					=> __('Icon','visual-builder'),
   		"type"					=> "icon",
		"or_fold"				=>  array("icon"  => "icon_type"),
    ];
	
 	$option['image']=
	[
		"name"					=> __('Image','visual-builder'),
   		"type"					=> "image",
		"or_fold"				=>  array("image"  => "icon_type"),
    ];
	 
	
	
	$option['sub_box_width_layout'] =
	[
		"name"					=> __( 'Sub Menu - Width Layout', 'visual-builder' ),
		"type"					=> "radio",
		"preview"				=> true,
  		"options" 				=> array(
										""			=> __( 'Default', 'visual-builder' ),
										"custom"	=> __( 'Custom Width', 'visual-builder' ),
										"full"		=> __( 'Full Width', 'visual-builder' ),
								),
	 ];	
	 
	$option['sub_box_width'] =
	[
		"name"					=> __( 'Sub Menu - Width', 'visual-builder' ),
		"type"					=> "number",
		"unit"					=> 'px',
		"max"					=> '1920',
		"range"					=> true,
		"or_fold"				=>  array("custom"  => "sub_box_width_layout"),
	 ];	 
	$option['icon_style']=
	[
   		"name"					=>  __('Icon Style','visual-builder'),
  		"type"					=> "total_control",
   		"group"					=>  __('Style','visual-builder'),
  		"options"				=> "icon_style", 
  		"prefix"				=> "icon_", 
  		"remove_responsive"		=> true, 
  		'remove_options'		=> array(
										'icon_style_heading',
										'icon_align',
										'icon_text_stroke',
										'icon_hover_text_stroke',
										'icon_text_shadow',
										'icon_hover_text_shadow',
										'icon_transition',
										'icon_hover',
										'icon_color',
										'icon_hover_color',
										'icon_box',
										'icon_padding',
										'icon_box_hover',
										'icon_background',
										'icon_border',
										'icon_shadow',
										'icon_hover_background',
										'icon_hover_border',
										'icon_hover_shadow',
										'icon_radius',
										'icon_box_start',
										'icon_box_end'
									),
		
  	];
 
   
  	$global['menu']['options']=$option;
     return $global;
} 
} 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Menu Element Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_menu_start_config' ) ) {
add_filter('vb_menu_start_menu', 'vb_menu_start_config', 10, 4);
function vb_menu_start_config($item,$depth,$args,$id) {

	$atts = array();
	$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
	$atts['target'] = ! empty( $item->target )     ? $item->target     : '';
	$atts['rel']    = ! empty( $item->xfn )        ? $item->xfn        : '';
	$atts['href']   = ! empty( $item->url )        ? $item->url        : '';
  	$fallback= !empty($args->fallback_cb)?$args->fallback_cb:'';
	$data= vb_decode(vb_menu_data($item,'vb_data'),'dt');
 	$menu_location = !empty($fallback['menu_location'])?$fallback['menu_location']:'main';
			
	$li_class="vb-menu-".vb_menu_data($item,'ID');
 	
	$link_class="";
	$link_style="";
	
	$icon_html ="";
	$label_html ="";
	$description_html ="";
	$pointer_html ="";
	$link='';
	$sub_menu_html=''; 
 	$classes = empty( $item->classes ) ? array() : (array) $item->classes;
	$li_class.=!empty($classes[0])?$classes[0]:null;
	$args = apply_filters( 'nav_menu_item_args', $args, $item, $depth );
	$current='current';
	 
	if(vb_menu_data($item,'url') !== home_url('#')){
	  $li_class.= vb_menu_data($item,'current')  ?'vb-menu-current ':'';
	}
	$sub_width = vb_empty($data,'sub_box_width_layout');
 	if($sub_width ==='custom'){
		$li_class.= ' vb-menu-custom-width';
	}elseif($sub_width ==='full'){
		$li_class.=  ' vb-menu-full-width';
		
	}
	 
	 
	 
	 if(vb_empty($fallback,'icon')==='icon'){	
	$icon_type =vb_empty($data,'icon_type'); 	 
	if($icon_type =='image'&& vb_var_image($data,'image') ){
		$icon_html=' <i class="vb-menu-icon-image"></i>';		
 	 
 	}elseif($icon_type =='icon' && vb_empty($data,'icon')){
			$icon_html=' <i class="'.esc_attr($data['icon']).'"></i>';
			vb_icon_enqueue($data['icon']);						 

	}
 	}
	$label= vb_menu_data($item,'title');
	if( vb_empty($fallback,'label')==='text' || $depth !== 0){
		if(!empty($label)){
		$label_html='<span>'.wp_kses($label,vb_kses()).'</span>';
		}
	}
	
	$description= vb_menu_data($item,'description');
	if(  vb_empty($fallback,'description')==='text' || $depth !== 0){
		if(!empty($description)){
		$description_html='<div class="vb-des">'.wp_kses($description,vb_kses()).'</div>';
		}
	}
	
	
	if(  vb_empty($fallback,'pointer')==='show' || $depth !== 0){
		if(!empty($args->walker->has_children)){
		$pointer_html='<div class="vb-pointer"></div>';
		}
	}
	
	$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );
	$attributes = '';
	foreach ( $atts as $attr => $value ) {
		if ( ! empty( $value ) ) {
		$value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
		$link .= ' ' . $attr . '="' . $value . '"';
		}
	}
	
	
  	echo '<li  class="'.esc_attr($li_class).'"   >';
 
		$attr_link_style=!empty($link_style) ? '':'';
 		echo '<a  class="'.esc_attr($link_class).'"   '.wp_kses($link.' '.$attr_link_style,vb_kses()).' >';
			
		echo wp_kses($icon_html,vb_kses());
				
		if($label_html && $description_html) echo '<span class="vb-twoline">';
		echo wp_kses($label_html.$description_html,vb_kses());
		if($label_html && $description_html) echo '</span>';
				
		echo wp_kses($pointer_html,vb_kses());
	
		if(!empty($data['tag'])){
			echo '<span class="vb-menu-tag">'.esc_html($data['tag']).'</span>';
		}
	echo '</a>';
	vb_menu_item_style_css($item,$depth,$args,$data);
 
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Menu Start Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_menu_start_config' ) ) {
add_filter('vb_menu_end_menu', 'vb_menu_end_config',10, 3);
function vb_menu_end_config($item,$depth,$args) {
	echo "</li>";
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Menu Item Style Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_menu_item_style_css' ) ) {
function vb_menu_item_style_css($item,$depth,$args,$data=[]) {
	$fallback= !empty($args->fallback_cb)?$args->fallback_cb:'';
 	$wrapper=' .vb-menu-'.vb_menu_data($item,'ID');

	$css='';
	$item_css="";
	 if(vb_empty($fallback,'icon')==='icon'){
		 if(vb_empty($data,'icon_type')==='image'){	
   			$item_css.=vb_var('--menu-icn-img',vb_var_image($data,'image'));
		 }
	}
	$sub_width = vb_empty($data,'sub_box_width_layout');
 	 if($sub_width ==='custom'){
		$item_css.= vb_var_unit('--drop-custom-wt',$data,'sub_box_width','px');
	 } 
	 
	$item_css.=vb_style_css('--menu-icn',$data,'icon');

	$css.=vb_item_css($wrapper,$item_css);
	
	
	 if(!empty($css)){
 		echo '<style>'.wp_kses($css,vb_kses()).'</style>';	
	 }
}
}