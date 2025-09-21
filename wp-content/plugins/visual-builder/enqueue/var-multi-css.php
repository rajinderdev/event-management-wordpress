<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																			Style Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_style_css' ) ) {

function vb_style_css($name='',$data=array(),$id='',$responsive='',$block='',$unit_space='px',$unit_width='%') {
	
   	$css='';
	if(isset($data[$id.'_space']) && is_array($data[$id.'_space'])){
		$css.=vb_var_size($name.'-sp',$data,$id.'_space'.$responsive,$unit_space);
	}else{
		$css.=vb_var($name.'-sp',$data,$id.'_space'.$responsive);
	}	
	
	if(isset($data[$id.'_size']) && is_array($data[$id.'_size'])){
		$css.=vb_var_size($name.'-sz',$data,$id.'_size'.$responsive,'px');
	}else{
		$css.=vb_var($name.'-sz',$data,$id.'_size'.$responsive);
	}		
   	$css.=vb_var_size($name.'-wt',$data,$id.'_width'.$responsive,$unit_width);
   	$css.=vb_var_size($name.'-mx-wt',$data,$id.'_max_width'.$responsive,$unit_width); 
	$css.=vb_var_size($name.'-ht',$data,$id.'_height'.$responsive,'px');
	
	$css.=vb_var_flex_direction($name,$data,$id,$responsive); 
	$css.=vb_var($name.'-flex-wrap',$data,$id.'_flex_wrap'.$responsive); 	
	$css.=vb_var($name.'-ag',$data,$id.'_align'.$responsive);
	$css.=vb_var_unit($name.'-gap',$data,$id.'_between'.$responsive,'px');
  	$css.=vb_var_typography($name,$data,$id.'_typography',$responsive);
	if(empty($responsive)){ 
	 	$css.=vb_var_between_border($name.'-bw',$data,$id.'_between_border');
	
  		$css.=vb_var_text_gradient($name,$data,$id.'_color');
 		$css.=vb_var_text_gradient($name.'-hv',$data,$id.'_hover_color');
 
 		$css.=vb_var_text_gradient($name.'-icn',$data,$id.'_icon_color');
 		$css.=vb_var_text_gradient($name.'-icn-hv',$data,$id.'_icon_hover_color');
 		 

 		$css.=vb_var_text_stroke($name,$data,$id.'_text_stroke');
   		$css.=vb_var_text_stroke($name.'-hv',$data,$id.'_hover_text_stroke');
		
 		$css.=vb_var_text_shadow($name,$data,$id.'_text_shadow');
		$css.=vb_var_text_shadow($name.'-hv',$data,$id.'_hover_text_shadow');	
			
		$css.=vb_var($name.'-op',$data,$id.'_opacity');
		$css.=vb_var($name.'-hv-op',$data,$id.'_hover_opacity');


  		$css.=vb_var_background_color($name,$data,$id.'_background');
		$css.=vb_var_background_color($name.'-hv',$data,$id.'_hover_background');
 		
 
   		$css.=vb_var_border_mini($name.'-mid',$data,$id.'_border_middle');
 		$css.=vb_var_border($name,$data,$id.'_border');
   		$css.=vb_var_border($name.'-hv',$data,$id.'_hover_border');
 
		$css.=vb_var_box_shadow($name,$data,$id.'_shadow');
  		$css.=vb_var_box_shadow($name.'-hv',$data,$id.'_hover_shadow'); 
		
		$css.=vb_var_border_radius($name,$data,$id.'_radius'); 
		
  		$css.=vb_var_unit($name.'-ti',$data,$id.'_transition','ms'); 
  		
   	}
  	if(!empty($block)){
		$css.=vb_var_padding_block($name.'-pd',$data,$id.'_padding'.$responsive);
	}else{
		$css.=vb_var_padding($name.'-pd',$data,$id.'_padding'.$responsive);
	}
	$css.=vb_var_padding_space($name.'-pd',$data,$id.'_padding_space'.$responsive);
	$css.=vb_var_size($name.'-icn-pd',$data,$id.'_icon_padding'.$responsive);
   
	$css.=vb_var_size($name.'-icn-sp',$data,$id.'_icon_space'.$responsive,'px');
	$css.=vb_var_size($name.'-icn-sz',$data,$id.'_icon_size'.$responsive,'px');
	
 	return !empty($css)?$css:'';
	
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 															 			Blog Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_fontfamily_style' ) ) {
function vb_fontfamily_style( $style=array(),$data=array()) {
	
 	$style=vb_icon_fontfamily($style,$data,'tbox_icon');
	$style=vb_icon_fontfamily($style,$data,'tab_all_icon');
	if(!empty($data['tabs'])){
 	foreach($data['tabs'] as $value){
   		$style=vb_icon_fontfamily($style,$value,'tab_icon');
 	}
	}	 
	$style=vb_icon_fontfamily($style,$data,'view_all_icon');
  	$style=vb_style_fontfamily($style,$data,'tbox_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'tab_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'view_all_typography','font_family');
	
	
	$style=vb_icon_fontfamily($style,$data,'load_more_icon');
	
 	$style=vb_icon_fontfamily($style,$data,'icon');
	$style=vb_style_fontfamily($style,$data,'caption_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'title_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'text_typography','font_family');
  	$style=vb_style_fontfamily($style,$data,'excerpt_typography','font_family');
  	$style=vb_style_fontfamily($style,$data,'meta_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'button_typography','font_family');
	$style=vb_icon_fontfamily($style,$data,'button_icon');
 	$style=vb_style_fontfamily($style,$data,'read_more_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'badge_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'pagination_typography','font_family');
 
 	$style=vb_style_fontfamily($style,$data,'nav_label_typography','font_family');
 	$style=vb_style_fontfamily($style,$data,'nav_description_typography','font_family');
	
	$style=vb_style_fontfamily($style,$data,'menu_label_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'menu_description_typography','font_family');
	
   	$style=vb_style_fontfamily($style,$data,'sub_heading_typography','font_family');
	$style=vb_icon_fontfamily($style,$data,'sub_heading_icon');
  	$style=vb_style_fontfamily($style,$data,'sub_label_typography','font_family');
  	$style=vb_style_fontfamily($style,$data,'sub_description_typography','font_family'); 	  
	
  	$style=vb_style_fontfamily($style,$data,'price_typography','font_family'); 	  
  	$style=vb_style_fontfamily($style,$data,'price_sale_typography','font_family'); 	  
  	$style=vb_style_fontfamily($style,$data,'price_regular_typography','font_family'); 	  
  	$style=vb_style_fontfamily($style,$data,'countdown_typography','font_family'); 	  
  	$style=vb_style_fontfamily($style,$data,'countdown_text_typography','font_family'); 	  
 	
  	$style=vb_style_fontfamily($style,$data,'sale_typography','font_family'); 	  
  	$style=vb_style_fontfamily($style,$data,'featured_typography','font_family'); 	  
  	$style=vb_style_fontfamily($style,$data,'product_button_typography','font_family'); 	  
  	$style=vb_style_fontfamily($style,$data,'addcart_typography','font_family'); 	  
  	$style=vb_style_fontfamily($style,$data,'stock_typography','font_family'); 		 

 	  
	if(!empty($data['meta'])){
 	foreach($data['meta'] as $value){
   		$style=vb_icon_fontfamily($style,$value,'icon');
 	}
	}	   
	  
	return $style;
	
}
}
 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																			Global Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_global_style_css' ) ) {
function vb_global_style_css($name='--vb-global',$data='',$id='',$responsive='') {
	$css='';
	$css.=vb_var_unit($name.'-body-wt',$data,$id.'_width'.$responsive,'px');
	$css.=vb_var_padding_block($name.'-mg',$data,$id.'_element_margin'.$responsive);
	$css.=vb_var_padding_block($name.'-pd',$data,$id.'_element_padding'.$responsive);
 	if(empty($responsive)){ 
	$css.=vb_var_background_color($name.'-primary',$data,$id.'_primary_background');
	$css.=vb_var_background_color($name.'-primary-hv',$data,$id.'_primary_hover_background');
 	$css.=vb_var($name.'-primary-cr',$data,$id.'_primary_color');
	$css.=vb_var($name.'-primary-hv-cr',$data,$id.'_primary_hover_color');
	
 	$css.=vb_var($name.'-primary-bg-cr',vb_empty($data,$id.'_primary_background'),'first');
	$css.=vb_var($name.'-primary-hv-bg-cr',vb_empty($data,$id.'_primary_hover_background'),'first');
	
	$css.=vb_var($name.'-lk-cr',$data,$id.'_link_color');
	$css.=vb_var($name.'-lk-hv-cr',$data,$id.'_link_hover_color');
	$css.=vb_var_unit($name.'-ti-duration',$data,$id.'_transition','ms');
	$css.=vb_var($name.'-tl-cr',$data,$id.'_title_color');
	$css.=vb_var($name.'-cr',$data,$id.'_color');
	$css.=vb_var($name.'-ex-cr',$data,$id.'_excerpt_color');
	$css.=vb_var($name.'-hl-cr',$data,$id.'_highlight_color');
	$css.=vb_var($name.'-gry-cr',$data,$id.'_grey_color');
	$css.=vb_var($name.'-gry-bg',$data,$id.'_grey_background');
	$css.=vb_var($name.'-br-cr',$data,$id.'_border_color');
	$css.=vb_var_border_radius($name,$data,$id.'_radius');
	$css.=vb_var_border_radius($name.'-btn',$data,$id.'_button_radius');
		
		
	$css.=vb_var_background_color($name.'-box',$data,$id.'_box_background');
	$css.=vb_var_background_color($name.'-box-hv',$data,$id.'_box_hover_background');
	$css.=vb_var_border($name.'-box',$data,$id.'_box_border');
	$css.=vb_var_border($name.'-box-hv',$data,$id.'_box_hover_border');
	$css.=vb_var_box_shadow($name.'-box',$data,$id.'_box_shadow');
	$css.=vb_var_box_shadow($name.'-box-hv',$data,$id.'_box_hover_shadow');
	$css.=vb_var_border_radius($name.'-box',$data,$id.'_button_radius');
	  
	}
	return $css;
	
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																			Typography
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_var_typography' ) ) {
function vb_var_typography($name='',$data='',$id='',$responsive='' ) {
   	  $css='';
 	if(!empty($data[$id])){
  		 $typography =  $data[$id];
		if(empty($responsive)){ 
			$css.=vb_var($name.'-fn-fm',$typography,'font_family');
			$css.=vb_var($name.'-fn-wt',$typography,'font_weight');
			$css.=vb_var($name.'-txt-tf',$typography,'text_transform');
			$css.=vb_var($name.'-fn-st',$typography,'font_style');
			$css.=vb_var($name.'-txt-dec',$typography,'text_decoration'); 
		} 
  		$css.=vb_var_size($name.'-fn-sz',$typography,'font_size'.$responsive,'px');
  		$css.=vb_var_size($name.'-li-ht',$typography,'line_height'.$responsive,'em','',true);
  		$css.=vb_var_size($name.'-lt-sp',$typography,'letter_spacing'.$responsive,'px');
  		$css.=vb_var_size($name.'-wd-sp',$typography,'word_spacing'.$responsive,'px');
		 
	}
 
	return $css;
	
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																			Typography
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_var_typo' ) ) {
function vb_var_typo($name='',$data='',$id='',$responsive='' ) {
   	  $css='';
 	if(!empty($data[$id])){
  		 $typography =  $data[$id];
		if(empty($responsive)){ 
 			$css.=vb_var($name.'-fn-wt',$typography,'font_weight');
			$css.=vb_var($name.'-txt-tf',$typography,'text_transform');
			$css.=vb_var($name.'-fn-st',$typography,'font_style');
			$css.=vb_var($name.'-txt-dec',$typography,'text_decoration'); 
		} 
   		$css.=vb_var_unit($name.'-li-ht',$typography,'line_height'.$responsive,'em','',true);
 		 
	}
 
	return $css;
	
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																			Items
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_var_items' ) ) {
function vb_var_items($data='',$responsive='' ) {
	$css='';
	$css.=vb_var('--vb-flex-dir',$data,'flex_direction'.$responsive);
	$css.=vb_var('--vb-ju-cn',$data,'justify_content'.$responsive);
	$css.=vb_var('--vb-ag-cn',$data,'align_content'.$responsive);
	$css.=vb_var('--vb-flex-wrap',$data,'flex_wrap'.$responsive);
	
	  
	$css.=vb_var_gap('--vb',$data,'gap'.$responsive);
 

	return $css;
	
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	 Boxed Style Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_boxed_style_css' ) ) {
function vb_box_style_css($data='',$responsive='' ) {
	$css=''; 
	$box= vb_empty($data,'box');

	$css.=vb_style_css('--vb-box',$data,'box',$responsive);
	if($box=='boxed-item'){
  		$css.=vb_style_css('--vb-item',$data,'box',$responsive);
	}
  	$css.=vb_style_css('--vb-item',$data,'item',$responsive);
	if(empty($responsive)){
   		if($box !=='boxed-item'){
 	 	$css.=vb_var_between_border('--vb-bw',$data,'between_border');
		}
  	}
 	return $css;
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	module Style css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_module_style_css' ) ) {
function vb_module_style_css($data='',$responsive='' ) {
	 $css=''; 
  	$css.='';
	$css.=vb_var('--vb-ag-cn',$data,'align_content'.$responsive);
	$css.=vb_var('--vb-ag',$data,'align'.$responsive);
	$css.=vb_var('--vb-layout-ag',$data,'layout_align'.$responsive);
	$css.=vb_var_unit('--vb-gap',$data,'between'.$responsive,'px');
  
 	return $css;
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Image Style css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_image_style_css' ) ) {
function vb_image_style_css($data='',$responsive='' ) {
	$css='';
	$css.=vb_var('--vb-img-ratio',$data,'image_ratio'.$responsive);
   	if(empty($responsive)){ 
		$css.=vb_var_unit('--vb-zoomove-sz',$data,'zoomove_size','');
		$css.=vb_var('--vb-zoomove-bg',$data,'zoomove_background');
  		if(!empty($data['object_fit'])){
			$css.=vb_var('--vb-img-ob-fit',$data,'object_fit');
 			$css.=vb_var('--vb-img-ob-pos',$data,'object_position');
		} 
 	}
	
 	$css.=vb_style_css('--vb-img',$data,'image'.$responsive);
 	$css.=vb_style_css('--vb-cap',$data,'caption',$responsive);
	
 	return $css;
	
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Image Style css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_thumbnail_style_css' ) ) {
function vb_thumbnail_style_css($data='',$responsive='' ) {
	$css='';
	$css.=vb_var('--vb-tm-ratio',$data,'thumbnail_ratio'.$responsive);
 
  	if(empty($responsive)){ 
  		if(!empty($data['thumbnail_object_fit'])){
			$css.=vb_var('--vb-tm-ob-fit',$data,'thumbnail_object_fit');
 			$css.=vb_var('--vb-tm-ob-pos',$data,'thumbnail_object_position');
		} 
 	}
	
 	$css.=vb_style_css('--vb-tm',$data,'thumbnail',$responsive,'','','px');
  	
 	return $css;
	
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Image Style css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_avatar_style_css' ) ) {
function vb_avatar_style_css($data='',$responsive='' ) {
	$css='';
 	
 	$css.=vb_var_size('--vb-dt-sp',$data,'avatar_space'.$responsive);
	$css.=vb_var_size('--vb-avatar-sz',$data,'avatar_size'.$responsive,'px');
   	if(empty($responsive)){ 
 
 		$css.=vb_var_border('--vb-avatar',$data,'avatar_border');
		$css.=vb_var_box_shadow('--vb-avatar',$data,'avatar_shadow');
		$css.=vb_var_border_radius('--vb-avatar',$data,'avatar_radius');
 		$css.=vb_var_border('--vb-avatar-hv',$data,'avatar_hover_border');
		$css.=vb_var_box_shadow('--vb-avatar-hv',$data,'avatar_hover_shadow');
   		$css.=vb_var_unit('--vb-avatar-ti',$data,'avatar_transition','ms');
 	}
 	return $css;
	
}
}
 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																	Meta Style Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_meta_style_css' ) ) {
function vb_meta_style_css($data='',$responsive='' ) {
	$css='';
 	if(empty($responsive)){ 
		$css.=vb_var('--vb-meta-separator',$data,'meta_separator');
		$css.=vb_var('--vb-meta-author-cr',$data,'meta_author_color');
		$css.=vb_var('--vb-meta-author-fn-wt',$data,'meta_author_font_weight');
		
 	}
	$css.=vb_var_size('--vb-meta-avatar-sz',$data,'meta_avatar_size'.$responsive,'px');
 	$css.=vb_style_css('--vb-meta',$data,'meta',$responsive);

 	return $css;
}
} 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																	Scoial Style Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
 
if( ! function_exists( 'vb_social_style_css' ) ) {
function vb_social_style_css($data='',$responsive='' ) {
	$css=''; 
 
  	return $css;
}
}
 
 
 
 
 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																			Slider Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_slider_style_css' ) ) {
function vb_slider_style_css($data='',$responsive='' ) {
	$css='';
 	if(!empty($data['pager'])){
		$css.=vb_style_css('--vb-pg',$data,'pager',$responsive);
 	}
	if(!empty($data['arrows'])){ 
		$css.=vb_style_css('--vb-aw',$data,'arrows',$responsive,'','%');
  	}
  	return $css;
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																			Search Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_search_style_css' ) ) {
function vb_search_style_css($data='',$responsive='',$unit='px') {
	$css='';
	
 	$css.=vb_var('--vb-srh-wt',$data,'search_width'.$responsive,$unit);	
   	$css.=vb_var_unit('--vb-srh-ht',$data,'search_height'.$responsive,'px');	
	$css.=vb_var_size('--vb-srh-pd',$data,'search_padding'.$responsive);
	if(empty($responsive)){ 
  	$css.=vb_var('--vb-srh-cr',$data,'search_color');
   	$css.=vb_var_background_color('--vb-srh',$data,'search_background');
 	$css.=vb_var_border_block('--vb-srh',$data,'search_border');
	$css.=vb_var_box_shadow('--vb-srh',$data,'search_shadow');
	$css.=vb_var_border_radius('--vb-srh',$data,'search_radius');
  	$css.=vb_global_style_css('--vb-srh-global',$data,'global');
 
 	}
	$css.=vb_var_typography('--vb-srh',$data,'search_typography',$responsive);
 	$css.=vb_style_css('--vb-srh-cat',$data,'search_category',$responsive); 
	$css.=vb_style_css('--vb-srh-btn',$data,'search_button',$responsive); 
 	 
 	return $css;
}
} 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																 Menu Style Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_menu_style_css' ) ) {
function vb_menu_style_css($name='',$data=array(),$id='' ) {
	$css='';
	 
	$css.=vb_var_unit($name.'-element-ht',$data,$id.'_height_element','px');
	$css.=vb_var_unit($name.'-sticky-element-ht',$data,$id.'_sticky_height_element','px');		  
			
	$css.=vb_var_padding_block($name.'-mg',$data,$id.'_margin');	
 
  	$css.=vb_var_unit($name.'-gap',$data,$id.'_between','px');
	$css.=vb_var_between_border($name.'-bw',$data,$id.'_between_border');	
	
   	$css.=vb_style_css($name.'-box',$data,$id.'_box','','','','px');
  	$css.=vb_style_css($name.'-item',$data,$id.'_item','',true);
	
  	$css.=vb_style_css($name.'-head',$data,$id.'_heading');
	$css.=vb_var($name.'-head-close-cr',$data,$id.'_heading_close_color');	
	$css.=vb_var_size($name.'-head-close-sz',$data,$id.'_heading_close_size');
	
 	$css.=vb_style_css($name.'-icn',$data,$id.'_icon');
 	$css.=vb_style_css($name.'-lab',$data,$id.'_label');
 	$css.=vb_style_css($name.'-des',$data,$id.'_description');
  	$css.=vb_style_css($name.'-pot',$data,$id.'_pointer');
	
	
 	$css.=vb_var_background_color($name.'-primary',$data,$id.'_primary_background');
 	$css.=vb_var($name.'-primary-bg-cr',vb_empty($data,$id.'_primary_background'),'first');
	$css.=vb_var($name.'-primary-cr',$data,$id.'_primary_color');

 	$css.=vb_var_background_color($name.'-primary-hv',$data,$id.'_primary_hover_background');
 	$css.=vb_var($name.'-primary-hv-bg-cr',vb_empty($data,$id.'_primary_hover_background'),'first');
	$css.=vb_var($name.'-primary-hv-cr',$data,$id.'_primary_hover_color');


	

 	return $css;

}	
}
 
 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																Title Box 
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_tbox_style_css' ) ) {
function vb_tbox_style_css($data=array(),$responsive='') {
	$css='';

	$css.=vb_var_title_align('--vb-tbox-wrap',$data,'tbox_wrap_align'.$responsive);
  	$css.=vb_style_css('--vb-tbox-wrap',$data,'tbox_wrap',$responsive);
   	$css.=vb_style_css('--vb-tbox',$data,'tbox',$responsive);
	$css.=vb_style_css('--vb-tab',$data,'tab',$responsive);
	$css.=vb_style_css('--vb-view',$data,'view_all',$responsive);
 	return $css;

}
}  

 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 															 			form Style Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_form_style_css' ) ) {
function vb_form_style_css( $data=array(),$responsive='' ) {
   	$css='';
	
	$css.=vb_var_size('--vb-form-sp',$data,'form_space'.$responsive,'px');
 	$css.=vb_var_unit('--vb-form-gap',$data,'form_between'.$responsive,'px');

	if(empty($responsive)){ 
	   	$css.=vb_var('--vb-form-lk-cr',$data,'form_link_color');
	   	$css.=vb_var('--vb-form-lk-hv-cr',$data,'form_link_hover_color');
	   	$css.=vb_var('--vb-form-label-cr',$data,'form_label_color');
	   	$css.=vb_var('--vb-form-cr',$data,'form_color');
	   	$css.=vb_var('--vb-form-hl-cr',$data,'form_highlight_color');
		$css.=vb_var_border_radius('--vb-form-fld-textarea',$data,'form_field_textarea_radius'); 
 	}
	
    $css.=vb_var_typography('--vb-form-label',$data,'form_label_typography');
   	$css.=vb_var_typography('--vb-form',$data,'form_typography');
  	
   	$css.=vb_style_css('--vb-form-fld',$data,'form_field',$responsive);
	$css.=vb_var_size('--vb-form-fld-textarea-ht',$data,'form_field_textarea_height'.$responsive,'px');
	
	$css.=vb_style_css('--vb-form-btn',$data,'form_button',$responsive);
 	 
   
	return $css;
	
}
}


/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 															 			Blog Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
************************************************************************************************************************************************************************** /
*/
if( ! function_exists( 'vb_blog_style_css' ) ) {
function vb_blog_style_css( $data=array(),$responsive='' ) {
   	$css='';
 
	$css.=vb_tbox_style_css($data,$responsive); 
   	$css.=vb_module_style_css($data,$responsive); 
	$css.=vb_slider_style_css($data,$responsive ); 
 	$css.=vb_box_style_css($data,$responsive); 
  	$css.=vb_image_style_css($data,$responsive); 
   	$css.=vb_style_css('--vb-tl',$data,'title',$responsive);
 	$css.=vb_style_css('--vb-ex',$data,'excerpt',$responsive);	
	$css.=vb_meta_style_css($data,$responsive); 
	$css.=vb_style_css('--vb-read',$data,'read_more',$responsive);
	$css.=vb_style_css('--vb-badge',$data,'badge',$responsive);
	$css.=vb_style_css('--vb-badge',$data,'badge',$responsive);
  	$css.=vb_style_css('--vb-pagination',$data,'pagination',$responsive); 
	 
 
	return $css;
	
}
}

 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 															 			Product Style Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_product_style_css' ) ) {
function vb_product_style_css( $data=array(),$responsive='' ) {
   	$css='';
 
 	$css.=vb_tbox_style_css($data,$responsive); 
   	$css.=vb_module_style_css($data,$responsive); 
	$css.=vb_slider_style_css($data,$responsive ); 
 	$css.=vb_box_style_css($data,$responsive); 
  	$css.=vb_image_style_css($data,$responsive); 
   	$css.=vb_style_css('--vb-tl',$data,'title',$responsive);
   	$css.=vb_style_css('--vb-tl-count',$data,'title_count',$responsive);
 	$css.=vb_style_css('--vb-ex',$data,'excerpt',$responsive);	
 	$css.=vb_price_style_css($data,$responsive); 
  	$css.=vb_rating_style_css($data,$responsive); 
	$css.=vb_meta_style_css($data,$responsive); 
	$css.=vb_style_css('--vb-cd',$data,'countdown',$responsive);
	$css.=vb_style_css('--vb-cd-num',$data,'countdown_number',$responsive);
	$css.=vb_style_css('--vb-cd-txt',$data,'countdown_text',$responsive);
	$css.=vb_style_css('--vb-sale',$data,'sale',$responsive);
	$css.=vb_style_css('--vb-featured',$data,'featured',$responsive);
 	$css.=vb_style_css('--vb-product-btn',$data,'button',$responsive);
	$css.=vb_style_css('--vb-addcart',$data,'addcart',$responsive);
	$css.=vb_stock_style_css($data,$responsive);
	$css.=vb_style_css('--vb-pagination',$data,'pagination',$responsive); 	 
	return $css;
	
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 															 			Price Style Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_price_style_css' ) ) {
function vb_price_style_css( $data=array(),$responsive='' ) {
   	$css='';
	$css.=vb_var('--vb-price-ag',$data,'price_align'.$responsive);
	$css.=vb_var_size('--vb-price-sp',$data,'price_space'.$responsive);
 	$css.=vb_var_unit('--vb-price-gap',$data,'price_between'.$responsive,'px');
 	$css.=vb_var('--vb-price-dir',$data,'price_direction'.$responsive);
	if(!empty($responsive)){ 
	   	$css.=vb_var('--vb-price-cr',$data,'price_color');
	   	$css.=vb_var('--vb-price-cur-cr',$data,'price_currency_color');
	   	$css.=vb_var('--vb-price-sale-cr',$data,'price_sale_color');
	   	$css.=vb_var('--vb-price-sale-cur-cr',$data,'price_sale_currency_color');
		
	   	$css.=vb_var('--vb-price-regular-cr',$data,'price_regular_color');
	   	$css.=vb_var('--vb-price-regular-cur-cr',$data,'price_regular_currency_color');	
  	}
	$css.=vb_var_typography('--vb-price',$data,'price_typography',$responsive);
	$css.=vb_var_typography('--vb-price-cur',$data,'price_currency_typography',$responsive);

	$css.=vb_var_typography('--vb-price-sale',$data,'price_sale_typography',$responsive);
	$css.=vb_var_typography('--vb-price-sale-cur',$data,'price_sale_currency_typography',$responsive);
	
	$css.=vb_var_typography('--vb-price-regular',$data,'price_regular_typography',$responsive);
	$css.=vb_var_typography('--vb-price-regular-cur',$data,'price_regular_currency_typography',$responsive);	
 
	return $css;
	
}
} 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 															 			Rating Style Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
***************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_rating_style_css' ) ) {
function vb_rating_style_css( $data=array(),$responsive='' ) {
   	$css='';
 	$css.=vb_style_css('--vb-rating',$data,'rating_text',$responsive);
 	$css.=vb_var_size('--vb-rating-star-sz',$data,'rating_star_size'.$responsive);
  	if(empty($responsive)){ 
	   	$css.=vb_var('--vb-rating-star-cr',$data,'rating_star_color');
	   	$css.=vb_var('--vb-rating-star-empty-cr',$data,'rating_star_empty_color');
    } 
	return $css;
	
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 															 			Stock Style Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
***************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_stock_style_css' ) ) {
function vb_stock_style_css( $data=array(),$responsive='' ) {
   	$css='';
   	if(empty($responsive)){ 
 	$css.=vb_var('--vb-instock-cr',$data,'instock_color');
 	$css.=vb_var('--vb-outofstock-cr',$data,'outofstock_color');
 	$css.=vb_var('--vb-backorder-cr',$data,'backorder_color');
 	$css.=vb_var('--vb-stock-cr',$data,'stock_color');
	} 
	$css.=vb_style_css('--vb-stock',$data,'stock',$responsive);
	return $css;
	
}
} 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 															 			Table Style Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
***************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_table_style_css' ) ) {
function vb_table_style_css( $data=array(),$responsive='' ) {
   	$css='';
	$css.=vb_var_padding('--vb-table-pd',$data,'table_padding'.$responsive);
	$css.=vb_var_size('--vb-table-label-wt',$data,'table_label_width'.$responsive,'px');
   	if(empty($responsive)){ 
		$css.=vb_var('--vb-table-bg',$data,'tabel_background');
		$css.=vb_var('--vb-table-bg',$data,'table_background');
		$css.=vb_var('--vb-table-second-bg',$data,'table_second_background'); 
		$css.=vb_var_border('--vb-table',$data,'table_border'); 
		$css.=vb_var_border_mini('--vb-table-row',$data,'table_row_border'); 
		$css.=vb_var_border_mini('--vb-table-col',$data,'table_column_border'); 


 		$css.=vb_var('--vb-table-label-cr',$data,'table_label_color');
		$css.=vb_var('--vb-table-value-cr',$data,'table_value_color');
	} 
	$css.=vb_var_typography('--vb-table-label',$data,'table_label_typography',$responsive);
	$css.=vb_var_typography('--vb-table-value',$data,'table_value_typography',$responsive);
	return $css;
	
}
} 
 