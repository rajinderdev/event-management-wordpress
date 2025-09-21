<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Options Global Style 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_style_options');					
function vb_theme_style_options($option) {
	 
  
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Title box Wrap Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/

 	$tbox_wrap_style =vb_tbox_wrap_style_options([],true);


 	 unset($tbox_wrap_style['tbox_wrap_style_heading']);
   
 	$tbox_wrap_style['tbox_wrap_background']['type']='global_color';	    
 	$tbox_wrap_style['tbox_wrap_border']['options']['color']['type']='global_color';	    
 	$tbox_wrap_style['tbox_wrap_border_middle']['options']['color']['type']='global_color';	
 	$tbox_wrap_style['tbox_wrap_shadow']['options']['color']['type']='global_color';	
	$option=array_replace($option,$tbox_wrap_style);
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Title box  Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$tbox_style= vb_button_normal_style_options([],true,'tbox_',__('Title Box Style','visual-builder'),__('Style','visual-builder'));

 		
	unset($tbox_style['tbox_style_heading']);
	unset($tbox_style['tbox_space']);
	unset($tbox_style['tbox_between']);
	unset($tbox_style['tbox_icon_position']);
  	
 	$tbox_style['tbox_color']['type']='global_color';	    
 	$tbox_style['tbox_icon_color']['type']='global_color';	    
 	$tbox_style['tbox_background']['type']='global_color';	
 	$tbox_style['tbox_border']['options']['color']['type']='global_color';	
 	$tbox_style['tbox_shadow']['options']['color']['type']='global_color';	
 	$tbox_style['tbox_typography']['options']=vb_typography_options([],true);	   	
 	unset($tbox_style['tbox_typography']['options']['font_family']);	
	
	$option=array_replace($option,$tbox_style);
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Tab  Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$tab_style= vb_button_style_options([],true,'tab_',__('Tabs Style','visual-builder'),__('Style','visual-builder'));
	
	unset($tab_style['tab_style_heading']);
	unset($tab_style['tab_align']);
	unset($tab_style['tab_space']);
	unset($tab_style['tab_icon_position']);
	unset($tab_style['tab_icon_space']);
	unset($tab_style['tab_icon_size']);
	
	 
  	$tab_style['tab_color']['type']='global_color';	    
 	$tab_style['tab_hover_color']['type']='global_color';	    
 	$tab_style['tab_icon_color']['type']='global_color';	
 	$tab_style['tab_icon_hover_color']['type']='global_color';	
 	$tab_style['tab_background']['type']='global_color';	
 	$tab_style['tab_hover_background']['type']='global_color';	
 	$tab_style['tab_border']['change_options']['color']['type']='global_color';	
 	$tab_style['tab_hover_border']['change_options']['color']['type']='global_color';	
 	$tab_style['tab_shadow']['change_options']['color']['type']='global_color';		
 	$tab_style['tab_hover_shadow']['change_options']['color']['type']='global_color';	
  	$tab_style['tab_typography']['options']=vb_typography_options([],true);	   	
 	unset($tbox_style['tab_typography']['options']['font_family']);	
	$option=array_replace($option,$tab_style);
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		View All  Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	*************************************************************************************************************************************************************************/
	  
	$view_all_style= vb_button_style_options([],true,'view_all_',__('View All Style','visual-builder'),__('Style','visual-builder'));
 
	unset($view_all_style['view_all_style_heading']);
	unset($view_all_style['view_all_align']);
	unset($view_all_style['view_all_space']);
	unset($view_all_style['view_all_between']);
	unset($view_all_style['view_all_icon_position']); 
	 	
 	$view_all_style['view_all_color']['type']='global_color';	    
 	$view_all_style['view_all_hover_color']['type']='global_color';	    
 	$view_all_style['view_all_icon_color']['type']='global_color';	
 	$view_all_style['view_all_icon_hover_color']['type']='global_color';	
 	$view_all_style['view_all_background']['type']='global_color';	
 	$view_all_style['view_all_hover_background']['type']='global_color';	
 	$view_all_style['view_all_border']['options']['color']['type']='global_color';	
 	$view_all_style['view_all_hover_border']['options']['color']['type']='global_color';	
 	$view_all_style['view_all_shadow']['options']['color']['type']='global_color';		
 	$view_all_style['view_all_hover_shadow']['options']['color']['type']='global_color';	

 	$view_all_style['view_all_typography']['options']=vb_typography_options([],true);	  
	unset($view_all_style['view_all_typography']['options']['font_family']); 
	$option=array_replace($option,$view_all_style);

	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Pagination Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 	$pagination_style= vb_button_style_options([],true,'pagination_',__('Pagination Style','visual-builder'),__('Style','visual-builder'));
	unset($pagination_style['pagination_style_heading']);
	unset($pagination_style['pagination_icon_position']);
 
 
 	$pagination_style['pagination_color']['type']='global_color';	    
 	$pagination_style['pagination_hover_color']['type']='global_color';	    
 	$pagination_style['pagination_icon_color']['type']='global_color';	
 	$pagination_style['pagination_icon_hover_color']['type']='global_color';	
 	$pagination_style['pagination_background']['type']='global_color';	
 	$pagination_style['pagination_hover_background']['type']='global_color';	
 	$pagination_style['pagination_border']['options']['color']['type']='global_color';	
 	$pagination_style['pagination_hover_border']['options']['color']['type']='global_color';	
 
 	$pagination_style['pagination_shadow']['options']['color']['type']='global_color';		
 	$pagination_style['pagination_hover_shadow']['options']['color']['type']='global_color';	
 	$pagination_style['pagination_typography']['options']=vb_typography_options([],true);	  
	unset($pagination_style['pagination_typography']['options']['font_family']);  
	
	
	$option=array_replace($option,$pagination_style);


	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Post Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
 $option['post_title_style_heading']=
	[
		"name"					=>  __('Post Title Style','visual-builder'),
   		"type"					=> "according_start",
		"group"					=>  __('Style','visual-builder'),
    		
	];
	
 	$option['post_title_color'] = 
	[
  		"name"					=>  __('Text Color','visual-builder'),
   		"type"					=> "global_color", 
		"group"					=>  __('Style','visual-builder'),
  	] ;		
	 
 	$option['post_title_typography'] = 
	[
  		"name"					=>  __('Typography','visual-builder'),
   		"type"					=> "popover",
   		"group"					=>  __('Style','visual-builder'),
   		"options"				=> vb_typo_options([],true), 
   		"remove_options"				=> array('font_style','text_transform','text_decoration'), 
   	] ;		
	 
	 $option['post_title_style_end']=
	[
		"type"					=>  'end',
 		"group"					=>  __('Style','visual-builder'),
    		
	];	 	 	

	return $option;
}
} 