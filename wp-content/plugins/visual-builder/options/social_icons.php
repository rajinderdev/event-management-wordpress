<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	recommended_social
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_recommended_social' ) ) {
function vb_recommended_social($id='vbicon-') {

return array(
    $id.'facebook'             =>__('Facebook','visual-builder'),
    $id.'youtube'              =>__('YouTube','visual-builder'),
    $id.'whatsapp'             =>__('WhatsApp','visual-builder'),
    $id.'instagram'            =>__('Instagram','visual-builder'),
    $id.'tiktok'               =>__('TikTok','visual-builder'),
    $id.'snapchat'             =>__('Snapchat','visual-builder'),
    $id.'twitter'              =>__('Twitter(X)','visual-builder'),
    $id.'telegram'              =>__('Telegram','visual-builder'),
    $id.'vkontakte'            =>__('VK(VKontakte)','visual-builder'),
    $id.'linkedin'             =>__('LinkedIn','visual-builder'),
    $id.'discord'              =>__('Discord','visual-builder'),
    $id.'reddit'               =>__('Reddit','visual-builder'),
    $id.'pinterest'            =>__('Pinterest','visual-builder'),
    $id.'twitch'               =>__('Twitch','visual-builder'),
    $id.'soundcloud'           =>__('SoundCloud','visual-builder'),
    $id.'spotify'              =>__('Spotify','visual-builder'),
    $id.'github'               =>__('GitHub','visual-builder'),
    $id.'steam'                =>__('Steam','visual-builder'),
    $id.'threads'              =>__('Threads','visual-builder'),
    $id.'dribbble'             =>__('Dribbble','visual-builder'),
    $id.'flickr'               =>__('Flickr','visual-builder'),
    $id.'behance'              =>__('Behance','visual-builder'),
    $id.'deviantart'           =>__('DeviantArt','visual-builder'),
    $id.'vimeo'                =>__('Vimeo','visual-builder'),
    $id.'tumblr'               =>__('Tumblr','visual-builder'),
    $id.'jsfiddle'             =>__('JSFiddle','visual-builder'),
    $id.'rss'                  =>__('RSS','visual-builder'),
    $id.'skype'                =>__('Skype','visual-builder'),
    $id.'digg'                 =>__('Digg','visual-builder'),
    $id.'yahoo'                =>__('Yahoo','visual-builder'),
    $id.'email'                =>__('Email','visual-builder'),
    $id.'link'                 =>__('Link','visual-builder'),
);

  }
}

/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	recommended_social
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_recommended_share' ) ) {
function vb_recommended_share($id='vbicon-') {

return array(
    $id.'facebook'             =>__('Facebook','visual-builder'),
    $id.'twitter'              =>__('Twitter','visual-builder'),
    $id.'linkedin'             =>__('LinkedIn','visual-builder'),
    $id.'pinterest'            =>__('Pinterest','visual-builder'),
    $id.'reddit'               =>__('Reddit','visual-builder'),
    $id.'vkontakte'            =>__('VKontakte','visual-builder'),
    $id.'tumblr'               =>__('Tumblr','visual-builder'),
    $id.'digg'                 =>__('Digg','visual-builder'),
    $id.'skype'                =>__('Skype','visual-builder'),
     $id.'telegram'              =>__('Telegram','visual-builder'),
    $id.'whatsapp'             =>__('WhatsApp','visual-builder'),
    $id.'email'                =>__('Email','visual-builder'),
     $id.'link'                 =>__('Link','visual-builder'),
     $id.'print'                 =>__('Print','visual-builder'),
);

  }
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Social Icons
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_social_icons_style_options' ) ) {
add_filter('vb_control_options', 'vb_social_icons_style_options');
function vb_social_icons_style_options($control,$return='') {
	$option=array();
 	$option['social_icons_heading']=
	[
  		"name"					=>  __('Social Icons','visual-builder'),
 		"group"					=> __('Social Icons','visual-builder'),
		
  		"type"					=> "heading",
		"preview"				=> 	true,
	];	 
	foreach (vb_repsonsive_array() as $id =>$responsive) {
 	$option['social_align'.$id]=
	[
		"name"					=> __('Alignment','visual-builder'),
   		"type"					=> "choose",
  		"preview"				=> true,
  		"responsive"			=> $responsive,
  		"options"				=>   'align',
		"preview"				=>true,
 		"group"					=> __('Social Icons','visual-builder'),
  	];
	
  	$option['social_between'.$id]=
	[
		"name"					=> __('Space Between','visual-builder'),
 		"type"					=> "number",
 		"unit"					=> "px",
 		"range"					=> true,
 		"max"					=> '100',
  		"preview"				=> true,
  		"responsive"			=> $responsive,
		"group"					=> __('Social Icons','visual-builder'),
	]; 
  
	$option['social_size'.$id]=
	[
		"name"					=> __('Size','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em' ],
 		"range"					=>  true,
 		"max"					=>  '200',
 		"range_em"				=>  true,
 		"max_em"				=>  '10',
 		"step_em"				=>  '0.1',
  		"responsive"			=> $responsive,
		"preview"				=>true,
		"group"					=> __('Social Icons','visual-builder'),
  	];		
  
 
	 
	$option['social_padding'.$id]=
	[
		"name"					=> __('Padding','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em' ],
 		"range"					=>  true,
 		"max"					=>  '100',
 		"range_em"				=>  true,
 		"max_em"				=>  '10',
 		"step_em"				=>  '0.1',
		"preview"				=> 	true,
  		"responsive"			=> $responsive,
		"group"					=> __('Social Icons','visual-builder'),
   		"default"		=> '',
  				  
	]; 	 	
 	}	
	
 	$option['social_style']=
	[
  		"name"					=>  __('Social Icons Style','visual-builder'),
 		"group"					=> __('Social Icons','visual-builder'),
		
  		"type"					=> 	'radio',
  		"default"				=> 	'main',
		"preview"				=> 	true,
		"options"				=> 	array(
										'main'	=>__('Main Color','visual-builder'),
										'custom'	=>__('Custom Color','visual-builder'),
 									),
  	];	
	$option['social_style_style_start']=
	[
  		"type"					=> 'start',
  		"or_fold"				=> array('custom'=>'social_style'),
 		"group"					=> __('Social Icons','visual-builder'),
	 
  	];			 
  	$option['social_hover']=
	[
 		"type"				=> "hover",
		"preview"			=> 	true,
		"group"					=> __('Social Icons','visual-builder'),
 		"options"			=>  array( 
									'normal'					=> __('Normal','visual-builder'),		
									'hover'					=> __('Hover','visual-builder'),		
  								),	
	];	 
	
	
	$option['social_color']=
	[
		"name"					=> __('Icon Color','visual-builder'),
  		"type"					=> "total_control",
   		"preview"				=> true,
   		"prefix"				=> 'social_',
 		"options"				=>  !empty($return)?vb_prefix_style_options([],true):'prefix_style',
		"remove_options"			=> array(
										'social_icon_color',
										'social_icon_hover_color',
										'social_text_stroke',
										'social_hover_text_stroke',
										'social_text_shadow',
										'social_hover_text_shadow',
										'social_radius'
										),
	
		
  	]; 
 
 
	$option['social_icons_style_end']=
	[
  		"type"					=> 'end',
		"group"					=> __('Social Icons','visual-builder'),
	 
  	];		
	$option['social_radius']=
	[
		"name"					=> __('Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"		 		=>true,
		"side_full_width"		=>true,
		"name_bottom"		 	=>true,
		"flex"			 		=>true,
		"number_set"				=>true,
		
		"group"					=> __('Social Icons','visual-builder'),
 		"options"				=>  !empty($return)?vb_radius_options([],true):'radius',					
	]; 	
  
	$control['social_icons_style']=$option;
  	 return !empty($return)?$control['social_icons_style']:$control; 

}
}
 