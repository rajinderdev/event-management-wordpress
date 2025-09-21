<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
																		
																 Element Default
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_element_default' ) ) {
function vb_element_default($id=''){
	$default= array(
 	
  		"icon_box_layout"				=>	'top',  
  		"icon_box_box"					=>	'none',  
  		"icon_box_item_box"					=>	'none',  
		
		"image_box_layout"				=>	'top',  
  		"image_box_box"					=>	'boxed', 
  		"image_box_item_box"					=>	'boxed',  
   		
		"icon_list_box"					=>	'none',  
		"slider_speed"					=>500,
		"slider_pause"					=>10000,
		"arrows_position"				=>'content',
		"arrows_visibility"				=>'hover',
		"pager_position"				=>'top',
		"pager_visibility"				=>'hover',
		
 
 
		 
  		"social_list"					=>	'custom',  
  		"social_style"					=>	'main',  
		
		
		"share_label_type"				=>	'text', 
		"share_icon_type"				=>	'none', 
		"share_icon"					=>	'vbicon-share-1', 
		"share_view"					=>	'icon-text', 
		"share_icon_box"				=>	'none', 
		"share_style"					=>	'main', 
		
		
		
		
		
 		/*****************************************************************************************************************************************************
  																 Title Box
		******************************************************************************************************************************************************/
 	
  		"tab_all"					=>	__('All','visual-builder'),  
  		"tab_all_icon"				=>	'none',  
  		"view_all_icon_type"		=>	'icon',  
  		"view_all_icon"				=>	'vbicon-arrow-right',  
		
  		 
 		"load_more_icon_type"		=>	'icon',  
  		"load_more_icon"			=>	'vbicon-plus', 
 
 		/*****************************************************************************************************************************************************
  																 Blog General
		******************************************************************************************************************************************************/
 
		"blog_meta_separator"			=>	'separator_2', 
   		"blog_meta_author_icon_type"	=>	'icon', 
   		"blog_meta_author_icon"			=>	'vbicon-meta-author-1', 
 
		"blog_meta_category_icon_type"	=>	'icon', 
		"blog_meta_category_icon"		=>	'vbicon-meta-category-1', 
		"blog_meta_category_separator"	=>	'separator_1', 
		"blog_meta_category_count"		=>	1, 
		
		"blog_meta_tag_icon_type"		=>	'icon', 
		"blog_meta_tag_icon"			=>	'vbicon-meta-tag-1', 
		"blog_meta_tag_separator"		=>	'separator_1', 
		"blog_meta_tag_count"			=>	1, 
		 
 		"blog_meta_date_icon_type"		=>	'icon', 
		"blog_meta_date_icon"			=>	'vbicon-meta-date-1', 
		"blog_meta_date_format"			=>	'custom', 
		"blog_meta_date_format_custom"	=>	get_option('date_format'),
		 
		"blog_meta_time_icon_type"		=>	'icon', 
		"blog_meta_time_icon"			=>	'vbicon-meta-time-1', 
		"blog_meta_time_format"			=>	'custom', 
		"blog_meta_time_format_custom"	=>	get_option('time_format'), 
		
		"blog_meta_comments_icon_type"		=>	'icon', 
		"blog_meta_comments_icon"			=> 'vbicon-meta-comments-1',
		 
		 
		"no_comments"					=> vb_translate_default('no_comments'),
		"one_comment"					=> vb_translate_default('one_comment'),
		"comments"						=> vb_translate_default('comments'),
		"comments_time_position"		=> 'space-between',
		"comments_time_format"			=> 'time_format',
		"comments_box"					=> 'none',
 		"comments_icon_type"			=> 'none',
		"comments_icon"					=> 'vbicon-meta-comments-1',
 		/*****************************************************************************************************************************************************
  																 Blog Layout
		******************************************************************************************************************************************************/
		"blog_layout"					=>	'top', 
		"blog_box"						=>	'none', 
		"blog_item_box"					=>	'none',  
 		"blog_image_stretch"			=>	'auto',  


		"navigation_label_type"			=> 'show',
		"navigation_arrows_type"		=> 'icon',
		
		"navigation_previous_icon"				=> 'vbicon-arrow-left',
		"navigation_next_icon"				=> 'vbicon-arrow-right',
		
		"author_bio_box"				=>	'none',  
		"author_bio_layout"				=>	'start',  

		"blog_category_label_type"		=>	'text', 
		"blog_category_icon_type"		=>	'none', 
		"blog_category_icon"		=>	'vbicon-meta-category-1', 
		"blog_category_separator"		=>	'separator_1', 
		 
		"blog_post_tag_label_type"		=>	'text', 
		"blog_post_tag_icon_type"		=>	'none', 
		"blog_post_tag_icon"				=>	'vbicon-meta-tag-1', 
		"blog_post_tag_separator"		=>	'separator_1', 
		
 
 		
		 
  		"product_layout"				=>	'top',  
  		"product_box"					=>	'none',
  		"product_image_stretch"			 =>	'auto',
		
		
		"product_image"				=>	'show',  
		"product_title"				=>	'show',  
		"product_price"				=>	'show',  
		"product_excerpt"			=>	'hide',  
		"product_countdown"			=>	'hide',  
		"product_rating"			=>	'hide',  
		"product_meta"				=>	'hide',  
		 
		 
		"product_sale_type"				=>	'percentage',  
		"product_featured_type"				=>	'text',  
  		
		
		
		
 		"product_meta_cat_icon"		=>	'', 
 		"product_meta_cat_before_text"	=>	'', 
		"product_meta_cat_separator"	=>	'separator_3', 		
		
 		"product_meta_tag_icon"		=>	'', 
 		"product_meta_tag_before_text"	=>	'', 
		"product_meta_tag_separator"	=>	'separator_3', 		
	
 		"product_meta_brand_icon"		=>	'', 
 		"product_meta_brand_before_text"	=>	'', 
		"product_meta_brand_separator"	=>	'separator_3', 	
			
			
		"product_addcart"				=>	'show',  
		"product_addwish"				=>	'show',  
		"product_addcompare"			=>	'show',  

			
			
			
		"product_button_position"	=>	'image-center', 		





		"outofstock"				=>	'show', 		
		"instock"					=>	'hide', 		
		"instockquantity"			=>	'99', 		
		"backorder"					=>		'hide', 		
		"otherstock"				=>	'hide', 		
		"product_stock_position"	=>	'image', 
 		
		
		"product_cat_label_type"	=>	'text', 
 		"product_cat_icon_type"		=>	'none', 
 		"product_cat_icon"			=>	'vbicon-meta-category-1', 
		"product_cat_separator"		=>	'separator_1', 
		"product_cat_count"			=>	1, 
		 
		"product_tag_label_type"	=>	'text', 
 		"product_tag_icon_type"		=>	'none', 
 		"product_tag_icon"			=>	'vbicon-meta-tag-1', 
		"product_tag_separator"		=>	'separator_1', 
		"product_tag_count"			=>	1, 
		
		"product_brand_label_type"	=>	'text', 
 		"product_brand_icon_type"	=>	'none', 
 		"product_brand_icon"		=>	'', 
		"product_brand_separator"	=>	'separator_1', 		
		"product_brand_count"			=>	1, 


		"product_sku_label_type"	=>	'text', 
		"product_sku_icon_type"		=>	'none', 
		"product_sku_icon"			=>	'', 
 
		"add_to_cart_icon_type"		=>	'icon', 		
		"add_to_cart_icon"		=>	'vbicon-cart-1', 	
		
  		"product_cat_layout"				=>	'top',  		
		"product_cat_image_stretch"  => 'auto',	
		
		
		"widget_box"				  => 'none',	

   	);
	$action=array();
	if(has_filter('vb_element_default')){
		$action=apply_filters('vb_element_default',$action);
	} 
	$default = array_replace($default, $action);
   	if(empty($id)){
		return $default;
		
	}else{	
		 return isset($default[$id])?$default[$id]:'';		
		 
	}
 } 
}
