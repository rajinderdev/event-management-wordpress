<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
include_once VISUALBUILDER_PATH . 'theme/theme-enqueue/theme-lib/theme-global_style-css.php';

include_once VISUALBUILDER_PATH . 'theme/theme-enqueue/theme-lib/theme-footer_style-css.php';
include_once VISUALBUILDER_PATH . 'theme/theme-enqueue/theme-lib/theme-columns-css.php';
include_once VISUALBUILDER_PATH . 'theme/theme-enqueue/theme-lib/theme-blog_style-css.php';
include_once VISUALBUILDER_PATH . 'theme/theme-enqueue/theme-lib/theme-single_blog_style-css.php';

include_once VISUALBUILDER_PATH . 'theme/theme-enqueue/theme-lib/theme-product_style-css.php';

include_once VISUALBUILDER_PATH . 'theme/theme-enqueue/theme-lib/theme-single_product_style-css.php';
include_once VISUALBUILDER_PATH . 'theme/theme-enqueue/theme-lib/theme-style-css.php';
/*------------------------------------------------------------------------------------------------------------------------------------------------------
 
																Theme Style Array
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_style_array' ) ) {
function vb_theme_style_array() {
	return array(
 
 		'style'									=> 'Style' ,
 		'body/body'								=> 'Body' ,
		 
 		'body/form'								=> 'form' ,
 		 'body/html-tags'						=> 'html-tags' , 
 		'body/content'							=> 'body/content' ,
 		'body/footer'							=> 'body/footer' ,
 		'body/breadcrumbs'						=> 'body/breadcrumbs' ,
 		'body/widgets'							=> 'body/widgets' ,
 		'body/wp-block'							=> 'body/wp-block' ,
 		'body/typography'							=> 'body/typography' ,
  		'body/elementor'								=> 'body/elementor' ,
 		'blog/single-blog'						=> 'blog/single-blog' ,
		
 		'blog/single-content'					=> 'blog/single-content' ,
  		'page/404'								=> 'page/404' ,
  		'woocommerce/single-product'			=> 'woocommerce/single-product' ,
 		'woocommerce/archive-product'			=> 'woocommerce/archive-product' ,
 		'woocommerce/woocommerce'				=> 'woocommerce/woocommerce' ,
 		'woocommerce/product-qty'				=> 'woocommerce/product-qty' ,
 		'woocommerce/product-widgets'			=> 'woocommerce/product-widgets' ,
 		'woocommerce/select2'					=> 'woocommerce/select2' ,
 		'woocommerce/cart'						=> 'woocommerce/cart' ,
		'woocommerce/my-account'				=> 'my-account' , 

  	); 
 
} 
}
 /*------------------------------------------------------------------------------------------------------------------------------------------------------
 
																	Register Enqueue
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_enqueue_register' ) ) {
function vb_theme_enqueue_register() {
	if (has_filter('vb_theme_slug')) {
		global $minify,$post;
		$post_id= !empty($post->ID)?$post->ID:'';
	   
		if(vb_developer()){
		$var = wp_rand(0,999999); 
			foreach(vb_theme_style_array() as $key => $value){
				wp_enqueue_style( 'vb_theme_'.str_replace('/','_',$key), VISUALBUILDER_DIR.'theme/assets/css/'.$key.'.css','',$var,false);
			} 		
		  
		 
		}else{
			$var = vb_version();
	 
			wp_enqueue_style( 'vb_theme_style', VISUALBUILDER_DIR.'theme/assets/css/vb-theme-all.min.css','',$var,false);
			
		}
		 wp_enqueue_script( 'vb_theme_scripts', VISUALBUILDER_DIR.'theme/assets/js/theme-script.js',array('jquery'),$var,false);
		$theme_css=vb_theme_css();

		if(!empty($theme_css)){	
			 wp_add_inline_style( 'vb_theme_style', $theme_css);
		} 
	 
		$style=array();
		if(has_filter('vb_theme_style')) {
			 $style= apply_filters('vb_theme_style', $style);
		}
		if(!empty($style)){
		foreach($style as $id => $href){
			 wp_enqueue_style($id,$href,'',vb_developer());
		}
		} 
		wp_dequeue_script('wc-cart-fragments');  
		
		
	}
}
} 
  /*------------------------------------------------------------------------------------------------------------------------------------------------------

 
																	Theme Css
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_css' ) ) {
function vb_theme_css($css = '') {
 
 	$css='';
 
 		$responsive = '';
		$item_css = apply_filters('vb_theme_css', '', $responsive);
		if (!empty($item_css)) {
			$css .= $item_css;
		}

 		$responsive = '_tablet';
		$tablet_item_css = apply_filters('vb_theme_css', '', $responsive);
		if (!empty($tablet_item_css)) {
			$css .= '@media (max-width: 1024px) {' . $tablet_item_css . '}';
		}

 		$responsive = '_mobile';
		$mobile_item_css = apply_filters('vb_theme_css', '', $responsive);
		if (!empty($mobile_item_css)) {
			$css .= '@media (max-width: 767px) {' . $mobile_item_css . '}';
		}
 	
	return $css;
}
}
if( ! function_exists( 'vb_theme_yith_woocompare_style' ) ) {
 function vb_theme_yith_woocompare_style() {
	
	if ( vb_developer()) {
		$var = wp_rand(0, 999999);

		foreach (vb_style_array() as $key => $value) {
			$handle = 'vb_' . str_replace('/', '_', $key);
			$href = VISUALBUILDER_DIR . 'assets/css/' . $key . '.css?v=' . $var;
			echo '<link rel="'.esc_attr('stylesheet').'" id="' . esc_attr($handle) . '-css" href="' . esc_url($href) . '" type="text/css" media="all" />' . "\n";
		}
		foreach (vb_theme_style_array() as $key => $value) {
			$handle = 'vb_theme_' . str_replace('/', '_', $key);
			$href = VISUALBUILDER_DIR . 'theme/assets/css/' . $key . '.css?v=' . $var;
			echo '<link rel="'.esc_attr('stylesheet').'" id="' . esc_attr($handle) . '-css" href="' . esc_url($href) . '" type="text/css" media="all" />' . "\n";
		}
	 
	} else {
		$var =   vb_version()  ;
 		echo '<link rel="'.esc_attr('stylesheet').'" id="vb_element-css" href="' . esc_url(VISUALBUILDER_DIR . 'assets/css/vb-style-all.min.css?v=' . $var) . '" type="text/css" media="all" />' . "\n";
 	}

	echo '<style type="text/css">'.wp_kses(vb_custom_css().vb_theme_css(),vb_kses()).'</style>'; 
	
  	if (has_filter('vb_theme_style')) {
		$style = apply_filters('vb_theme_style', []);
		if (!empty($style) && is_array($style)) {
			foreach ($style as $id => $href) {
				echo '<link rel="'.esc_attr('stylesheet').'" id="' . esc_attr($id) . '-css" href="' . esc_url($href) . '" type="text/css" media="all" />' . "\n";
			}
		}
	}

	
}
}

