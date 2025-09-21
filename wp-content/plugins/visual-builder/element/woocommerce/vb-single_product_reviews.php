<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
														Single product Comments Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_single_product_reviews_options' ) ) {
//add_filter('vb_element_options_vb_single_product', 'vb_single_product_reviews_options');
function vb_single_product_reviews_options($global) {
 	 
	$global['single_product_reviews'] = 
	[
		'name'					=> 	__('Product Reviews','visual-builder'),
 		'img'					=>  VISUALBUILDER_DIR.'framework/assets/image/element/product/single_product_reviews.png',
 		'type'					=>  'element',
		'group'					=>__( 'Single Product', 'visual-builder' ), 
   	]; 
	 
	
 	$option=[]; 
 
	
	
	$review=true;
 	include VISUALBUILDER_PATH . 'element/blog/blog_comments/blog_comments-general.php';
 	include VISUALBUILDER_PATH . 'element/blog/blog_comments/blog_comments-box.php';
 	include VISUALBUILDER_PATH . 'element/blog/blog_comments/blog_comments-title.php';
	$rating=true;
 	include VISUALBUILDER_PATH . 'element/blog/blog_comments/blog_comments-comments-style.php';
 	include VISUALBUILDER_PATH . 'element/blog/blog_comments/blog_comments-form-style.php';
                                          	
	
	 
	   
	$option['element']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "element", 
  	];	  			
    
	$global['single_product_reviews']['options']=$option;
     return $global;
} 
} 
  /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
														Single product Comments Preview
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_single_product_reviews_preview' ) ) {
add_filter('vb_element_preview_single_product_reviews', 'vb_single_product_reviews_preview');
 function vb_single_product_reviews_preview( $args=array() ) {
	extract(vb_extract($args)); 
	
	
	wp_reset_postdata();
	 if(vb_empty($data,'template')==='default'){
		$product =vb_get_first_product();
		 if(function_exists( 'comments_template' ) && !empty($product)) {
 			  comments_template();
		 }
	 }else{
		 vb_woocommerce_product_reviews_tab_preview($data);
 	 }
	
	wp_reset_postdata();	
	 
	
}
}
  /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
														Single product Comments Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_single_product_reviews_config' ) ) {
add_filter('vb_element_single_product_reviews', 'vb_single_product_reviews_config');
 function vb_single_product_reviews_config( $args=array() ) {
	extract(vb_extract($args)); 
	
	
	wp_reset_postdata();
	 if(vb_empty($data,'template')==='default'){
 		 if(function_exists( 'comments_template' ) ) {
 			  comments_template();
		 }
	 }else{
		 vb_woocommerce_product_reviews_tab($data);
 	 }
	
	wp_reset_postdata();	
 
	 
	 
}
}
  /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
														Single product Comments Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_single_product_reviews_css' ) ) {
add_filter('vb_element_css_single_product_reviews', 'vb_single_product_reviews_css');
function  vb_single_product_reviews_css( $args=array() ) {
	extract(vb_extract($args));
	$css='';
 	 
	$wrapper=$wrapper.' .vb-el-'.$key.'';

	$css='';
	$item_css=''; 
	$item_css.=vb_box_style_css($data,$responsive); 
	$item_css.=vb_tbox_style_css($data,$responsive);
  	$item_css.=vb_style_css('--vb-avatar',$data,'avatar',$responsive);
   	$item_css.=vb_style_css('--vb-comment',$data,'comment',$responsive);
 	$item_css.=vb_var_size('--vb-date-sp',$data,'date_space'.$responsive);
	$item_css.=vb_var_size('--vb-reply-sp',$data,'reply_space'.$responsive);
 	if(empty($responsive)){ 
		$item_css.=vb_var('--vb-comment-reply-bg',$data,'comment_reply_background');
		$item_css.=vb_var('--vb-author-cr',$data,'author_color');
		$item_css.=vb_var('--vb-date-cr',$data,'date_color');
		$item_css.=vb_var('--vb-reply-cr',$data,'reply_color');
 	}
	$item_css.=vb_var_typography('--vb-author',$data,'author_typography',$responsive);	
	$item_css.=vb_var_typography('--vb-date',$data,'date_typography',$responsive);	
 	$item_css.=vb_var_typography('--vb-reply',$data,'reply_typography',$responsive);	
	
	$item_css.=vb_style_css('--vb-pagination',$data,'pagination',$responsive); 
	$item_css.=vb_form_style_css($data,$responsive); 
	$item_css.=vb_rating_style_css($data,$responsive); 

   	$css.=vb_item_css($wrapper,$item_css);
    
	if(vb_empty($data,'template')!=='default'){
		return $css;
	}else{
		return '';
	} 
 
} 
}
  /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
														Single product Comments Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_single_product_reviews_style' ) ) {
add_filter('vb_element_style_single_product_reviews', 'vb_single_product_reviews_style');
function  vb_single_product_reviews_style( $args=array() ) {
	extract(vb_extract($args));
  	$style=array();
	$style=vb_icon_fontfamily($style,$data,'tbox_icon');
	$style=vb_style_fontfamily($style,$data,'tbox_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'author_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'date_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'commnent_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'reply_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'pagination_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'form_label_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'form_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'form_button_typography','font_family');
	 
if(vb_empty($data,'template')!=='default'){
		return $style;
	}else{
		return array();
	} 	 
} 
}
  /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
														Preview Single product Comments js
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
 if( ! function_exists( 'vb_preview_single_product_reviews' ) ) {
 //add_action('vb_preview_element','vb_preview_single_product_reviews');
function  vb_preview_single_product_reviews() {
	?>
	<script type="text/javascript" >
	
 	jQuery(document).ready(function($) {
		vb_preview_element_css['single_product_reviews'] = function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
			var $wrapper =$args.wrapper+' .vb-el-'+$key+' ';
			var $data =$args.data;
			var $responsive =$args.responsive; 
			
			var $item_css=''; 
			var $css=''; 
 			$item_css+=vb_box_style_css($data,$responsive); 
  			$item_css+=vb_tbox_style_css($data,$responsive); 		
   			$item_css+=vb_style_css('--vb-avatar',$data,'avatar',$responsive);
  			$item_css+=vb_style_css('--vb-comment',$data,'comment',$responsive);
  			$item_css+=vb_var_size('--vb-date-sp',$data,'date_space'+$responsive);
			$item_css+=vb_var_size('--vb-reply-sp',$data,'reply_space'+$responsive);
			if(vb_isset($responsive)===''){ 
				$item_css+=vb_var('--vb-comment-reply-bg',$data,'comment_reply_background');
				$item_css+=vb_var('--vb-author-cr',$data,'author_color');
				$item_css+=vb_var('--vb-date-cr',$data,'date_color');
 				$item_css+=vb_var('--vb-reply-cr',$data,'reply_color');
				
				 
			}
			$item_css+=vb_var_typography('--vb-author',$data,'author_typography',$responsive);	
			$item_css+=vb_var_typography('--vb-date',$data,'date_typography',$responsive);	
 			$item_css+=vb_var_typography('--vb-reply',$data,'reply_typography',$responsive); 
 			$item_css+=vb_style_css('--vb-pagination',$data,'pagination',$responsive); 
 			  
			$item_css+=vb_form_style_css($data,$responsive); 
			$item_css+=vb_rating_style_css($data,$responsive); 
			
 			$css+=vb_item_css($wrapper,$item_css);
			
	 
			if(vb_empty($data,'template')!=='default'){
				return vb_isset($css);
			}else{
				return '';
			} 	 			
   		};
		 
 
		vb_preview_element_style['single_product_reviews'] = function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
 			var $data =$args.data;
 			var $style = {};
			$style=vb_icon_fontfamily($style,$data,'tbox_icon');
    		$style=vb_style_fontfamily($style,$data,'tbox_typography','font_family');
 			$style=vb_style_fontfamily($style,$data,'author_typography','font_family');
			$style=vb_style_fontfamily($style,$data,'date_typography','font_family');
			$style=vb_style_fontfamily($style,$data,'commnent_typography','font_family');
			$style=vb_style_fontfamily($style,$data,'reply_typography','font_family');
 			$style=vb_style_fontfamily($style,$data,'pagination_typography','font_family');
			$style=vb_style_fontfamily($style,$data,'form_label_typography','font_family');
 			$style=vb_style_fontfamily($style,$data,'form_typography','font_family');
			$style=vb_style_fontfamily($style,$data,'form_button_typography','font_family');
			if(vb_empty($data,'template')!=='default'){
				return vb_isset($style);
			}else{
				return {};
			} 	
  		};
 	  
		vb_preview_element_js['single_product_reviews'] = function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
 			var $wrapper=$args.wrapper.find('.vb-el-'+$key+'   .vb-comments-box');
  			var $data =$args.data;
			if(vb_empty($data,'template')!=='default'){
    		$wrapper.vb_box_class_js($data,'comments');
			}
		};
	    
	});
	</script>
	<?php
}
 }
 