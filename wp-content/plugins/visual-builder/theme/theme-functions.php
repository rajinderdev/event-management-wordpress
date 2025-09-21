<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
include_once VISUALBUILDER_PATH . 'theme/theme-options.php';
include_once VISUALBUILDER_PATH . 'theme/theme-enqueue/theme-enqueue.php';
include_once VISUALBUILDER_PATH . 'theme/theme-admin/theme-admin.php';

include_once VISUALBUILDER_PATH . 'theme/theme-inc/theme-columns.php';
include_once VISUALBUILDER_PATH . 'theme/theme-inc/theme-blog-functions.php';
include_once VISUALBUILDER_PATH . 'theme/theme-inc/theme-single_blog-functions.php';
include_once VISUALBUILDER_PATH . 'theme/theme-inc/theme-product-functions.php';
include_once VISUALBUILDER_PATH . 'theme/theme-inc/theme-single_product-functions.php';
include_once VISUALBUILDER_PATH . 'theme/theme-inc/theme-page-functions.php';
include_once VISUALBUILDER_PATH . 'theme/theme-inc/theme-footer-functions.php';
include_once VISUALBUILDER_PATH . 'theme/theme-inc/theme-slider-functions.php';
include_once VISUALBUILDER_PATH . 'theme/theme-widget.php';
 
/*------------------------------------------------------------------------------------------------------------------------------------------------------*
	
																	Theme Init
																			
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
if( ! function_exists( 'vb_theme_init' ) ) {
add_action( 'after_setup_theme', 'vb_theme_init',999999 );
function vb_theme_init() {
 
	if(has_filter('vb_theme_slug')){
		add_filter( 'get_search_form', 'vb_get_search_form' );
		add_action( 'wp_head', 'vb_theme_wp_head' );
		add_filter( 'gutenberg_use_widgets_block_editor', '__return_false' );
		add_filter( 'use_widgets_block_editor', '__return_false' );
		add_action( 'widgets_init', 'vb_theme_widgets_init' );
		add_filter('vb_element_default', 'vb_theme_blog_element_default',99,1);
		add_action( 'after_setup_theme', 'vb_load_theme_options' );
		
		add_action( 'wp_enqueue_scripts', 'vb_theme_enqueue_register',999999999 ); 
		add_action( 'yith_woocompare_popup_head', 'vb_theme_yith_woocompare_style',999999999 ); 
		add_action('vb_social_default','vb_theme_social_default');
		
		add_filter('vb_translate_default', 'vb_theme_translate_default',10,1);
		add_action('admin_enqueue_scripts', 'vb_theme_admin_enqueue_register');
 	}
 
}
}

/*------------------------------------------------------------------------------------------------------------------------------------------------------*
	
																	Theme Slug
																			
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
if( ! function_exists( 'vb_theme_slug' ) ) {
function vb_theme_slug(){
	$slug="";
	if(has_filter('vb_theme_slug')){
	$slug=apply_filters('vb_theme_slug','');	
	}
	return $slug;
}
}
/*------------------------------------------------------------------------------------------------------------------------------------------------------*
	
																	Theme Name
																			
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
if( ! function_exists( 'vb_theme_name' ) ) {
function vb_theme_name(){
	$slug="";
	if(has_filter('vb_theme_slug')){
	$slug=apply_filters('vb_theme_slug','');	
	}
	return $slug;
}
}
/*------------------------------------------------------------------------------------------------------------------------------------------------------*
	
																	Theme Option
																			
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  
if ( ! function_exists( 'vb_load_theme_options' ) ) {
	function vb_load_theme_options() {
		static $loaded = false;

		if ( $loaded ) {
			return;
		}

		$default = vb_admin_default( vb_theme_slug() );
		$data_option = get_option( 'visualbuilder_' . vb_theme_slug() );
		$data = ! empty( $data_option ) ? vb_decode( $data_option, 'dt' ) : array();

		if ( ! is_array( $default ) ) {
			$default = array();
		}
		if ( ! is_array( $data ) ) {
			$data = array();
		}

		$GLOBALS['vb_theme_settings'] = array_replace( $default, $data );
		$loaded = true;
	}
}
/*------------------------------------------------------------------------------------------------------------------------------------------------------*

																		Theme Options
																		
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_option' ) ) {
function vb_theme_option( $id = '' ) {
	if ( ! isset( $GLOBALS['vb_theme_settings'] ) ) {
		vb_load_theme_options();
	}

	$data = $GLOBALS['vb_theme_settings'];
	return ! empty( $id ) ? vb_isset( $data, $id ) : $data;
}
}
 
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																		WP Head
																		
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_wp_head' ) ) { 
function vb_theme_wp_head() {
 	?>  
 	<?php if ( vb_theme_option('responsive') == 'enable' ) { ?>
 		<meta name="viewport" content="width=device-width, initial-scale=1">
 	<?php }else{?>
    	<meta name="viewport" content="width=1920px, initial-scale=1">
	<?php } 
 
 }
 }
/*------------------------------------------------------------------------------------------------------------------------------------------------------*

																		Theme Breadcrumbs
																		
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_breadcrumbs' ) ) {
add_action('vb_wrapper_before','vb_theme_breadcrumbs',10);
function vb_theme_breadcrumbs() { 

 	if(!is_front_page() && vb_theme_option('breadcrumbs')==='show'){?>
        <section class="vb-element-section vb-el-breadcrumbs-wrapper">
        <div class="vb-container">
            <div class="vb-element-breadcrumbs vb-el-breadcrumbs">
             <?php vb_breadcrumbs();?>
            </div> 
        </div>
        </section>
	<?php
	}
}
}
/*------------------------------------------------------------------------------------------------------------------------------------------------------*


																		Theme Share Buttons
																		
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_share_buttons' ) ) {
function vb_theme_share_buttons() {
	$share_buttons=array('data'=>[
	 	"share_buttons"					=>  vb_theme_option('share_buttons'),
	 	"view"							=>  vb_theme_option('share_buttons_view'),
 	]);	
 	 ?>
  	<div class="vb-element-share_buttons vb-el-share-buttons">
        <?php vb_share_buttons_config($share_buttons);?>
    </div>  
    <?php
}
}
/*------------------------------------------------------------------------------------------------------------------------------------------------------*

																		Theme Comments
																		
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_comments' ) ) {
function vb_theme_comments(){
	 $comments=array(
		"box"					=>  vb_theme_single_blog_box(),
		"tbox_icon_type"		=>  vb_theme_option('single_blog_comments_tbox_icon_type'),
		"tbox_icon"				=>  vb_theme_option('single_blog_comments_tbox_icon'),
		"time_position"			=>  vb_theme_option('single_blog_comments_time_position'),
		"time_format"			=>  vb_theme_option('single_blog_comments_time_format') 
	);
	?>
	<div class="vb-element-comments vb-el-comments">
	<?php vb_comments($comments);?>
	</div>
	<?php
}
}
/*------------------------------------------------------------------------------------------------------------------------------------------------------*

																		Theme Searhc Form
																		
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_get_search_form' ) ) {
function vb_get_search_form( $form ) {
  	ob_start();
	echo '<div class="vb-get-search-form">';
		vb_search([]);
	echo '</div>';
 	return ob_get_clean();
}
}

/*------------------------------------------------------------------------------------------------------------------------------------------------------*

	
																	Theme Blog Element Default
																			
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

if( ! function_exists( 'vb_theme_social_default' ) ) {
function vb_theme_social_default($social=array()){
  return vb_theme_option('social');
  
 } 
}

/*------------------------------------------------------------------------------------------------------------------------------------------------------*

	
																	Theme Blog Element Default
																			
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

if( ! function_exists( 'vb_theme_social_default' ) ) {
function vb_theme_social_default($social=array()){
  return vb_theme_option('social');
  
 } 
}


/*------------------------------------------------------------------------------------------------------------------------------------------------------*
	
																	Theme Blog Element Default
																			
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_translate_default' ) ) {
function vb_theme_translate_default($default) {
 		$keys = vb_theme_option();
		$args = [];

		foreach ( $keys as $key => $value ) {
			if ( strpos( $key, 'translate_' ) === 0 ) {
				$new_key = str_replace( 'translate_', '', $key );
				if ( !empty( $value ) ) {
					$args[ $new_key ] = $value;
				}
			}
		}

		return $args;
 
 
}
}
 