<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*------------------------------------------------------------------------------------------------------------------------------------------------------
--------------------------------------------------------------------------------------------------------------------------------------------------------

															Theme Blog Style css 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_style_css' ) ) {
add_filter('vb_theme_css', 'vb_theme_style_css',11,4);
function vb_theme_style_css($css,$responsive) {
 	$data= vb_theme_option(); 
  
	$item_css=vb_tbox_style_css($data,$responsive);
	$item_css.=vb_style_css('--vb-pagination',$data,'pagination',$responsive); 	
	$item_css.=vb_style_css('--vb-pg',$data,'pager',$responsive);
  	$item_css.=vb_style_css('--vb-aw',$data,'arrows',$responsive,'','%');
	
   	$css.=vb_item_css('[class*="vb-el-"],.vb-widget',$item_css); 
	
	
	 $body_css=vb_var('--vb-global-font-family',$data,'custom_body_font_family'.$responsive);
	 $body_css.=vb_var_typography('--vb-custom-h1',$data,'h1_typography',$responsive);
	 $body_css.=vb_var_typography('--vb-custom-h2',$data,'h2_typography',$responsive);
	 $body_css.=vb_var_typography('--vb-custom-h3',$data,'h3_typography',$responsive);
	 $body_css.=vb_var_typography('--vb-custom-h4',$data,'h4_typography',$responsive);
	 $body_css.=vb_var_typography('--vb-custom-h5',$data,'h5_typography',$responsive);
	 $body_css.=vb_var_typography('--vb-custom-h6',$data,'h6_typography',$responsive);
	 $body_css.=vb_var_typography('--vb-global',$data,'p_typography',$responsive);
	 $body_css.=vb_var_typography('--vb-global-btn',$data,'button_typography',$responsive);
	 $body_css.=vb_var_typography('--vb-global-fld',$data,'field_typography',$responsive);
	  
	 
   	 $css.=vb_item_css('body:is(body),[class*="vb-el-"],.vb-aw > *',$body_css); 
	
	
	$social= vb_empty($data,'social');
	$count=0;
	if(empty($responsive) && !empty($social)){
	foreach($social as $value){
		$count++;
		$social_css=vb_var('--scl-bg',$value,'social_background',true);
		$social_css.=vb_var('--scl-cr',$value,'social_color',true);
		$css.=vb_item_css( '.vb-social.vb-social-style-main a:nth-child('.$count.')',$social_css);

	}
	}	 
 	/*------------------------------------------------------------------------------------------------------------------------------------------------------
	--------------------------------------------------------------------------------------------------------------------------------------------------------

																		Title
																		
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$post_css=vb_var('--vb-post-tl-sz',vb_isset($data,'post_title_typography'),'font_size'.$responsive);
   	$post_css.=vb_var('--vb-post-tl',$data,'post_title_color',$responsive);
	$post_css.=vb_var_typo('--vb-post-tl',$data,'post_title_typography',$responsive);
 
   	$css.=vb_item_css('.vb-tl-title',$post_css); 
   	return $css;
 
  
}  
}
if( ! function_exists( 'vb_theme_font_style' ) ) {
add_filter('vb_theme_style', 'vb_theme_font_style',11,4);
function vb_theme_font_style($style) {
 	$data= vb_theme_option(); 

  	$style=vb_style_fontfamily($style,$data,'custom_body_font_family');

	$social= vb_empty($data,'social');
 	if( !empty($social)){
 	foreach($social as $value){
  		$style=vb_icon_fontfamily($style,$value,'icon');
 	}
	}
	
	
 
   	return $style;
 
  
}  
}

