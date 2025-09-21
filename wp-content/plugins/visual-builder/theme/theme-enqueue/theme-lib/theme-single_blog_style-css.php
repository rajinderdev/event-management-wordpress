<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Blog Style css 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_blog_style_css' ) ) {
add_filter('vb_theme_css', 'vb_theme_single_blog_style_css',11,4);
function vb_theme_single_blog_style_css($css,$responsive) {
 	$data= vb_theme_single_blog_args(); 
	$global_blog_css='';
	$global_css='';
	$blog_css='';
	$item_css='';
 
 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Title
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$title_css=vb_var_text_gradient('--vb-tl',$data,'title_color',$responsive);
	$title_css.=vb_var_typography('--vb-tl',$data,'title_typography',$responsive);
   	$css.=vb_item_css('body div.vb-el-single-blog-title',$title_css);  
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Content
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$content_css=vb_var('--vb-txt-cr',$data,'content_color'.$responsive);
   	$content_css.=vb_var_typography('--vb-txt',$data,'content_typography',$responsive);
   	$css.=vb_item_css('body .vb-el-single-blog-content',$content_css);  
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Meta
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    $meta_css =vb_var('--vb-meta-cr',$data,'meta_color'.$responsive);
   	$meta_css.=vb_var('--vb-meta-icn-cr',$data,'meta_icon_color'.$responsive);
   	$meta_css.=vb_var('--vb-meta-author-cr',$data,'meta_author_color'.$responsive);
	$meta_css.=vb_var_typography('--vb-meta',$data,'meta_typography',$responsive);
 	$meta_css.=vb_var('--vb-meta-author-fn-wt',$data,'meta_author_font_weight'); 	
 	$meta_css.=vb_var_unit('--vb-meta-icn-sz',$data,'meta_icon_size','em'); 	
 	$meta_css.=vb_var_unit('--vb-meta-author-sz',$data,'meta_author_size','em'); 	 
   	$css.=vb_item_css('body .vb-el-single-blog-meta',$meta_css);  
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Related
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$related_css =vb_var('--vb-ag-cn',$data,'related_align_content'.$responsive);
	$related_css.=vb_var('--vb-ag',$data,'related_align'.$responsive);
	$related_css.=vb_var('--vb-layout-ag',$data,'related_layout_align'.$responsive);
	$related_css.=vb_var_unit('--vb-gap',$data,'related_between'.$responsive,'px');
  	$css.=vb_item_css('body .vb-element-single_blog_related',$related_css); 
 
   	return $css;
 
  
}  
}