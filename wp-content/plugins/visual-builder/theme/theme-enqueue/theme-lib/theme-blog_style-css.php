<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Blog Style css 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_blog_style_css' ) ) {
add_filter('vb_theme_css', 'vb_theme_blog_style_css',10,4);
function vb_theme_blog_style_css($css,$responsive) {
 	$data= vb_theme_blog_args(); 
	$global_blog_css='';
	$global_css='';
	$blog_css='';
	$item_css='';
 
	
	/*****************************************************************************************************************************************************
																		Layout
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$item_css.=vb_var('--vb-blog-layout-ag-start',$data,'layout_align_start'.$responsive); 
   	$item_css.=vb_var('--vb-blog-layout-ag-top',$data,'layout_align_top'.$responsive); 
   	$item_css.=vb_var('--vb-blog-ag-end',$data,'align_start'.$responsive); 
   	$item_css.=vb_var('--vb-blog-ag-top',$data,'align_top'.$responsive); 
	$item_css.=vb_var_unit('--vb-gap',$data,'between'.$responsive,'px');
	
	/*****************************************************************************************************************************************************
																		Boxed
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
   	$item_css.=vb_var_padding('--vb-box-pd',$data,'box_padding'.$responsive,'px');
	/*****************************************************************************************************************************************************
																		Boxed Item
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 	$blog_css.=vb_var_padding_space('--vb-item-pd-sp',$data,'item_padding'.$responsive);
	$item_css.=vb_var_between_border('--vb-bw',$data,'between_border'.$responsive);	
 	/*****************************************************************************************************************************************************
																		Image
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
   	$item_css.=vb_var_unit('--vb-blog-img-wt-start',$data,'image_width_start'.$responsive,'%');
   	$item_css.=vb_var_unit('--vb-blog-img-mx-wt-start',$data,'image_max_width_start'.$responsive,'%');
   	$item_css.=vb_var_unit('--vb-blog-img-wt-top',$data,'image_width_top'.$responsive,'%');
   	$item_css.=vb_var_unit('--vb-blog-img-mx-wt-top',$data,'image_max_width_top'.$responsive,'%');
	$item_css.=vb_var('--vb-img-ratio',$data,'image_ratio'.$responsive);
	$item_css.=vb_var('--vb-img-ob-fit',$data,'object_fit'.$responsive);
	$item_css.=vb_var('--vb-img-ob-pos',$data,'object_position'.$responsive);
   	$item_css.=vb_var_background_color('--vb-img',$data,'image_background'.$responsive);
   	$item_css.=vb_var_background_color('--vb-img-hv',$data,'image_hover_background'.$responsive);
	
 	/*****************************************************************************************************************************************************
																		Title
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$blog_css.=vb_var('--vb-tl-sz',vb_isset($data,'title_typography'),'font_size'.$responsive);
   	$item_css.=vb_var('--vb-tl-cr',$data,'title_color',$responsive);
	$item_css.=vb_var_typo('--vb-tl',$data,'title_typography',$responsive);
 	/*****************************************************************************************************************************************************
																		Excerpt
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$blog_css.=vb_var('--vb-ex-sz',vb_isset($data,'excerpt_typography'),'font_size'.$responsive);
   	$item_css.=vb_var('--vb-ex-cr',$data,'excerpt_color'.$responsive);
   	$item_css.=vb_var_typo('--vb-ex',$data,'excerpt_typography',$responsive);
 	/*****************************************************************************************************************************************************
																		Meta
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$blog_css.=vb_var('--vb-meta-sz',vb_isset($data,'meta_typography'),'font_size'.$responsive);
   	$item_css.=vb_var('--vb-meta-cr',$data,'meta_color'.$responsive);
   	$item_css.=vb_var('--vb-meta-icn-cr',$data,'meta_icon_color'.$responsive);
   	$item_css.=vb_var('--vb-meta-author-cr',$data,'meta_author_color'.$responsive);
	$item_css.=vb_var_typo('--vb-meta',$data,'meta_typography',$responsive);
 	$item_css.=vb_var('--vb-meta-author-fn-wt',$data,'meta_author_font_weight'); 	
 	$item_css.=vb_var_unit('--vb-meta-icn-sz',$data,'meta_icon_size','em'); 	
 	$item_css.=vb_var_unit('--vb-meta-author-sz',$data,'meta_author_size','em'); 	
 	/*****************************************************************************************************************************************************
																		Read
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$blog_css.=vb_var_padding('--vb-read-pd',$data,'read_more_padding'.$responsive);
	$blog_css.=vb_var('--vb-read-sz',vb_isset($data,'read_more_typography'),'font_size'.$responsive);
	
   	$item_css.=vb_var('--vb-read-cr',$data,'read_more_color'.$responsive);
   	$item_css.=vb_var_background_color('--vb-read',$data,'read_more_background'.$responsive);
   	$item_css.=vb_var_border('--vb-read',$data,'read_more_border'.$responsive);
   	$item_css.=vb_var_box_shadow('--vb-read',$data,'read_more_shadow'.$responsive);
	
   	$item_css.=vb_var('--vb-read-hv-cr',$data,'read_more_hover_color'.$responsive);
   	$item_css.=vb_var_background_color('--vb-read-hv',$data,'read_more_hover_background'.$responsive);
   	$item_css.=vb_var_border('--vb-read-hv',$data,'read_more_hover_border'.$responsive);
   	$item_css.=vb_var_box_shadow('--vb-read-hv',$data,'read_more_hover_shadow'.$responsive);
	
   	$item_css.=vb_var_border_radius('--vb-read',$data,'read_more_radius'.$responsive);
	$item_css.=vb_var_typo('--vb-read',$data,'read_more_typography',$responsive);
	
	 /*****************************************************************************************************************************************************
																		Badge
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$blog_css.=vb_var('--vb-badge-sp',$data,'badge_space'.$responsive);
	$blog_css.=vb_var_padding('--vb-badge-pd',$data,'badge_padding'.$responsive);
	$blog_css.=vb_var('--vb-badge-sz',vb_isset($data,'badge_typography'),'font_size'.$responsive);
	
    $item_css.=vb_var('--vb-badge-cr',$data,'badge_color'.$responsive);
   	$item_css.=vb_var_background_color('--vb-badge',$data,'badge_background'.$responsive);
	$item_css.=vb_var_border_radius('--vb-badge',$data,'badge_radius'.$responsive);
   	$item_css.=vb_var_typo('--vb-badge',$data,'badge_typography',$responsive); 
	
 	
   	$css.=vb_item_css('body .vb-post-blog,body .vb-post-blog .vb-aw > *',$blog_css);  
  	$css.=vb_item_css('body .vb-element-blog,body .vb-element-blog_carousel,body .vb-element-single_blog_related,body .vb-element-single_blog_carousel',$item_css); 
	
	
   	return $css;
 
  
} 
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Blog Style css 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_blog_style_style' ) ) {
add_filter('vb_theme_style', 'vb_theme_blog_style_style',10,1);
function vb_theme_blog_style_style($style=array()) {
	$data=vb_theme_blog_args();
   	$style=vb_icon_fontfamily($style,$data,'tbox_icon');
	
	$blog_meta=array('author','category','tag','date','time','comments');
	foreach($blog_meta as $meta_key){
		$style=vb_icon_fontfamily($style,$data,'meta_'.$meta_key.'_icon');

 	}
	$typography=array("title","excerpt","meta","read_more","badge");
 	foreach($typography as $typography_key){
  	 	$style=vb_style_fontfamily($style,$data,$typography_key.'_typography','font_family');
  	}
	
  
 	return $style;
}
}
 