<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																			Icon Element
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if ( !function_exists ( "vb_icon_element" )){ 
add_action('init','vb_icon_element');
 function vb_icon_element() { 
 
	global $vb_icon_element;
 	$element=array();
 	if(has_filter('vb_icon_element')) {
		$vb_icon_element = apply_filters('vb_icon_element', $element);
	}
  				 
 
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																			Icon Picker
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if ( !function_exists ( "vb_icon_picker" )){ 
add_action('wp_ajax_vb_icon_picker', 'vb_icon_picker');
function vb_icon_picker() {
   	if ( ! isset( $_POST['_wpnonce'] ) ||
	! wp_verify_nonce(sanitize_text_field(wp_unslash( $_POST['_wpnonce'])), 'vb_builder_nonce' ) )
	return;
	$post_id =!empty($_POST['post_id'])? absint(wp_unslash(filter_input( INPUT_POST, 'post_id',  FILTER_SANITIZE_NUMBER_INT ))): get_the_ID();
  	 if (!current_user_can('edit_post', $post_id) && !current_user_can('manage_options')){
 		 return;
	}
	
	global $vb_icon_element;

 	$vb_icons = array();
	 if(!empty($_POST['recommended'])){
		$recommended_data=vb_validate_decode_code(filter_input(INPUT_POST, 'recommended', FILTER_UNSAFE_RAW));
 		$recommended_data=vb_decode($recommended_data ,'re');
		$recommended =  array(__('Recommended','visual-builder') => array(''=>$recommended_data));
		
		
		$vb_icons =  $recommended + $vb_icon_element; 
	} else{
		$vb_icons =  $vb_icon_element; 
	}

 	$iconkey =!empty($_POST['key']) ? wp_unslash(filter_input( INPUT_POST, 'key', FILTER_SANITIZE_FULL_SPECIAL_CHARS )):'';
 	echo '<div class="vb_options vb_icon_picker  vb_active" icon-key="'.esc_attr($iconkey).'">';
	echo '<div class="vb_options_middle">';
	
 			//***************************************************** Title ****************************************/
			echo '<div class="vb_options_title">';
				echo '<h3>'.esc_html__('Choose Icon','visual-builder'). '</h3><i class="vb_options_close vb_icn_close"></i>';
			
				echo '<div class="vb_title_search vb_icn_search"><input id="search-input" class="search-icon-control" placeholder="'.esc_html__('Search Element By Name','visual-builder'). '" autocomplete="off" spellcheck="false" autocorrect="off" tabindex="1"></div>';
	
				echo '<div class="vb_title_tabs">';
		
					foreach ($vb_icons as  $icon_key => $icon_value):
						$count_tab++;
						if($count_tab==1){
							$tab_active = 'vb_layout_active';
						}else{
								$tab_active = '';
						}
 
						echo'<a class="vb_tab_'.esc_attr($icon_key).' '.esc_attr($tab_active).'" data-id="'.esc_attr($icon_key).'">'.esc_html($icon_key).'</a>';
					endforeach;  
				echo '</div>'; 
			echo '</div>';
							 
		//***************************************************** Content ****************************************/
 		echo '<ul class="vb_options_scroll">';
		echo '<div class="vb_options_content">';
  			$count_active=0;
			if(!empty($vb_icons)){
			foreach ($vb_icons as $font => $font_title) {
				$count_active++;
				if($count_active==1){
					$wrap_active = 'vb_layout_group_active';
				}else{
					$wrap_active = '';
				}
				echo '<section class="vb_options_wrap '.esc_attr($wrap_active).'" data-tab="'.esc_attr($font).'">';
									
  				foreach ($font_title as $value_head => $font_child) {
					echo  '<h2 class="vb_icon_head" >'.esc_attr($value_head).'</h2>';
 					foreach ($font_child as $key => $value ) {
					echo  '<li class="vb_icon_item" data-icon="'.esc_attr($key).'">';
						echo'<i class="'.esc_attr($key).'"></i>';
						echo'<span>'.esc_html($value).'</span>';
					echo   '</li>';	
				}
			 	}
				echo '</section>';							

			}
			} 	
		echo '</div>';
		echo '</ul>';


		echo '<div class="vb_options_bottom">';
			echo '<a class="vb_btn vb_icon_insert">'.esc_html__('Insert','visual-builder'). '</a>';
 		echo '</div>';
  	
	echo '</div>';
  	echo '</div>';

	die('');
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    																		 Icon fonts
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if ( !function_exists ( "vb_icon_fonts" )){ 
add_action('wp_ajax_vb_icon_fonts', 'vb_icon_fonts'); 
function vb_icon_fonts() {
 
   	if ( ! isset( $_POST['_wpnonce'] ) ||
	! wp_verify_nonce(sanitize_text_field(wp_unslash( $_POST['_wpnonce'])), 'vb_builder_nonce' ) )
	return;
	$post_id =!empty($_POST['post_id'])? absint(wp_unslash(filter_input( INPUT_POST, 'post_id',  FILTER_SANITIZE_NUMBER_INT ))): get_the_ID();
  	 if (!current_user_can('edit_post', $post_id) && !current_user_can('manage_options')){
 		 return;
	}
	
	
	echo'<div class="vb_icon_fonts">';
		$var='1.1';
		
		$array =array(
			'fontawesome',
			'flaticonarrow',
			'flaticonmultimedia',
			'flaticonbusiness',
			'flaticonoffice',
			'flaticoninterface',
			'flaticonessentialset',
			'flaticontechsupport',
			'flaticontech',
			'flaticonstrategy',
			'flaticonhipster',
			'flaticonfashion',
			'flaticonwebdesign',
			'flaticontravel',
			'flaticonnetwork',
			'metrizeicon',
			'typcn'
		);
		global $vs_fonticon_style;
		foreach($array as $font){
			$link='link';
 			$media='media="all"';
				echo  '<'.esc_attr($link).' rel="stylesheet" id="vb_'.esc_attr($font).'-css" href="' .esc_url(VISUALBUILDER_DIR."assets/css/fonts/".$font.".css?ver=".$var) . '" '.esc_attr('media').'="all" />';
 		
 
		}
 	
	echo'</div>';
 	if(!empty($_POST['has_icon'])){
	die('');			  	
 	}
} 
}