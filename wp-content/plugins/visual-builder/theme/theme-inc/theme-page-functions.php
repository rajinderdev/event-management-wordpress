<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
if( ! function_exists( 'vb_theme_404_page' ) ) {
function vb_theme_404_page() {
	echo wp_kses('<div class="vb-el-404 vb-aw '.vb_theme_single_blog_box('class').'">',vb_kses());
		echo wp_kses('<h1 class="vb-error-code">' .vb_translate_default('404').'</h1>',vb_kses());
		echo wp_kses('<h2 class="vb-error-title">' .vb_translate_default('pagenotfound').'</h2>',vb_kses());
		echo wp_kses('<p class="vb-error-message">' .vb_translate_default('itlookslikenothing') . '</p>',vb_kses());
 		echo '<div class="vb-error-search">';
		get_search_form();
		echo '</div>';
    echo '</div>';

 }   
}


if( ! function_exists( 'vb_theme_search_page' ) ) {
function vb_theme_search_page() {
	 						; 
	
 
		if ( have_posts() ) :
			vb_theme_blog(sprintf(vb_translate_default('searchresults'), '<span>' . get_search_query() . '</span>'));
		else :  
			echo '<div class="vb-el-blog vb-aw">';
			echo '<div class="vb-blog '.esc_attr(vb_box_class('','blog')).'">';
 
 			vb_tbox(array(
				'tbox_text'		=>vb_translate_default('nothingfound'),
				'tbox_tag'		=>'h1'
			));
			echo '<div class="vb-post-no-results">';
			echo '<div class="vb-details vb-aw">';
			echo '<p class="no-results-text">'.esc_html(vb_translate_default('sorrynoresults')).'</p>';
			get_search_form(); 
			echo '</div>';
			echo '</div>';
    		echo '</div>';
			
		endif; 
 

 }   
}

/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Single Blog Init
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_page_init' ) ) {
add_action( 'init', 'vb_theme_page_init',999999 );
function vb_theme_page_init() {
	
 	add_action( 'vb_page_summary', 'vb_theme_single_blog_title', 5 ); 
  	add_action( 'vb_page_summary', 'vb_theme_single_blog_divider', 15 ); 
 	add_action( 'vb_page_summary', 'vb_theme_single_blog_image', 20 ); 
 	add_action( 'vb_page_summary', 'vb_theme_single_blog_content', 25 ); 
  	add_action( 'vb_page_summary_after', 'vb_theme_page_comments', 30 ); 
 	  
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Page
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_page' ) ) {
function vb_theme_page() {
	
 	echo '<div class="vb-page">';
		do_action( 'vb_page_summary_before' );
		
		echo '<article class="vb-el-page vb-aw '.wp_kses(vb_theme_single_blog_box('class'),vb_kses()).'">';
			
			do_action( 'vb_page_summary' );
		
		echo '</article>';
		
		do_action( 'vb_page_summary_after' );
		
		
  	echo '</div>';
}
} 
 
 
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Page Comments
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_page_comments' ) ) {
function vb_theme_page_comments() {
	comments_template('',true);
  
}
} 

