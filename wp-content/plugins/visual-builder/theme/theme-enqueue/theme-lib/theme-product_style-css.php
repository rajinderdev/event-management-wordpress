<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Product Style css 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_style_css' ) ) {
add_filter('vb_theme_css', 'vb_theme_product_style_css',10,4);
function vb_theme_product_style_css($css,$responsive) {
	
 	$data= vb_theme_product_args(); 
	$global_blog_css='';
	$global_css='';
	$blog_css='';
	$item_css='';
 
	
	$product_css='';
	$global_product_css='';
	$global_css='';
	$item_css='';

	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Layout
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$item_css.=vb_var('--vb-product-layout-ag-start',$data,'layout_align_start'.$responsive); 
   	$item_css.=vb_var('--vb-product-layout-ag-top',$data,'layout_align_top'.$responsive); 
   	$item_css.=vb_var('--vb-product-ag-end',$data,'align_start'.$responsive); 
   	$item_css.=vb_var('--vb-product-ag-top',$data,'align_top'.$responsive); 
	$item_css.=vb_var_unit('--vb-gap',$data,'between'.$responsive,'px');
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Boxed
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
   	$item_css.=vb_var_padding('--vb-box-pd',$data,'box_padding'.$responsive,'px');
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Boxed Item
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 	$product_css.=vb_var_padding_space('--vb-item-pd-sp',$data,'item_padding'.$responsive);
	$item_css.=vb_var_between_border('--vb-bw',$data,'between_border'.$responsive);	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Image
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
   	$item_css.=vb_var_size('--vb-product-img-wt-start',$data,'image_width_start'.$responsive,'%');
   	$item_css.=vb_var_size('--vb-product-img-mx-wt-start',$data,'image_max_width_start'.$responsive,'%');
   	$item_css.=vb_var_size('--vb-product-img-wt-top',$data,'image_width_top'.$responsive,'%');
   	$item_css.=vb_var_size('--vb-product-img-mx-wt-top',$data,'image_max_width_top'.$responsive,'%');
	$item_css.=vb_var('--vb-img-ratio',$data,'image_ratio'.$responsive);
	$item_css.=vb_var('--vb-img-ob-fit',$data,'object_fit'.$responsive);
	$item_css.=vb_var('--vb-img-ob-pos',$data,'object_position'.$responsive);
   	$item_css.=vb_var_background_color('--vb-img',$data,'image_background'.$responsive);
   	$item_css.=vb_var_background_color('--vb-img-hv',$data,'image_hover_background'.$responsive);
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Title
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$product_css.=vb_var('--vb-tl-sz',vb_isset($data,'title_typography'),'font_size'.$responsive);
   	$item_css.=vb_var('--vb-tl-cr',$data,'title_color',$responsive);
	$item_css.=vb_var_typo('--vb-tl',$data,'title_typography',$responsive);
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Price
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$item_css.=vb_var('--vb-price-dir',$data,'price_direction'.$responsive);
	
	$product_css.=vb_var('--vb-price-sz',vb_isset($data,'price_typography'),'font_size'.$responsive);
	$product_css.=vb_var('--vb-price-cur-sz',vb_isset($data,'price_currency_typography'),'font_size'.$responsive);
	$global_css.=vb_var('--vb-price-cr',$data,'price_color'.$responsive);
	$global_css.=vb_var('--vb-price-cur-cr',$data,'price_currency_color'.$responsive);
	$item_css.=vb_var_typo('--vb-price',$data,'price_typography',$responsive);
	$item_css.=vb_var_typo('--vb-price-cur',$data,'price_currency_typography',$responsive);
	
	$product_css.=vb_var('--vb-price-sale-sz',vb_isset($data,'price_sale_typography'),'font_size'.$responsive);
	$product_css.=vb_var('--vb-price-sale-cur-sz',vb_isset($data,'price_sale_currency_typography'),'font_size'.$responsive);
 	$global_css.=vb_var('--vb-price-sale-cr',$data,'price_sale_color'.$responsive);
	$global_css.=vb_var('--vb-price-sale-cur-cr',$data,'price_sale_currency_color'.$responsive);
	$item_css.=vb_var_typo('--vb-price-sale',$data,'price_sale_typography',$responsive);
	$item_css.=vb_var_typo('--vb-price-sale-cur',$data,'price_sale_currency_typography',$responsive);
		
	$product_css.=vb_var('--vb-price-regular-sz',vb_isset($data,'price_regular_typography'),'font_size'.$responsive);
	$product_css.=vb_var('--vb-price-regular-cur-sz',vb_isset($data,'price_regular_currency_typography'),'font_size'.$responsive);
 	$global_css.=vb_var('--vb-price-regular-cr',$data,'price_regular_color'.$responsive);
	$global_css.=vb_var('--vb-price-regular-cur-cr',$data,'price_regular_currency_color'.$responsive);
	$item_css.=vb_var_typo('--vb-price-regular',$data,'price_regular_typography',$responsive);
	$item_css.=vb_var_typo('--vb-price-regular-cur',$data,'price_regular_currency_typography',$responsive);
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Excerpt
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$product_css.=vb_var('--vb-ex-sz',vb_isset($data,'excerpt_typography'),'font_size'.$responsive);
   	$item_css.=vb_var('--vb-ex-cr',$data,'excerpt_color'.$responsive);
   	$item_css.=vb_var_typo('--vb-ex',$data,'excerpt_typography',$responsive);
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Countdown
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
   	$global_css.=vb_var_background_color('--vb-cd',$data,'countdown_background'.$responsive);
 	$global_css.=vb_var_border('--vb-cd',$data,'countdown_border'.$responsive);
 	$global_css.=vb_var_box_shadow('--vb-cd',$data,'countdown_shadow'.$responsive);
   	$global_css.=vb_var_border_radius('--vb-cd',$data,'countdown_radius'.$responsive);
	$product_css.=vb_var('--vb-cd-num-sz',vb_isset($data,'countdown_number_typography'),'font_size'.$responsive);
   	$global_css.=vb_var('--vb-cd-num-cr',$data,'countdown_number_color'.$responsive);
   	$item_css.=vb_var_typo('--vb-cd-num',$data,'countdown_number_typography',$responsive);
	$product_css.=vb_var('--vb-cd-txt-sz',vb_isset($data,'countdown_text_typography'),'font_size'.$responsive);
   	$global_css.=vb_var('--vb-cd-txt-cr',$data,'countdown_text_color'.$responsive);
	$item_css.=vb_var_typo('--vb-cd-txt',$data,'countdown_text_typography',$responsive);
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Meta
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$product_css.=vb_var('--vb-meta-sz',vb_isset($data,'meta_typography'),'font_size'.$responsive);
   	$item_css.=vb_var('--vb-meta-cr',$data,'meta_color'.$responsive);
   	$item_css.=vb_var('--vb-meta-icn-cr',$data,'meta_icon_color'.$responsive);
 	$item_css.=vb_var_typo('--vb-meta',$data,'meta_typography',$responsive);
  	$item_css.=vb_var_unit('--vb-meta-icn-sz',$data,'meta_icon_size','em'); 	
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Rating
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$global_product_css.=vb_var('--vb-rating-star-sz',$data,'rating_star_size'.$responsive);
	$global_css.=vb_var('--vb-rating-star-cr',$data,'rating_star_color'.$responsive);
	$global_css.=vb_var('--vb-rating-star-empty-cr',$data,'rating_star_empty_color'.$responsive);
	$global_product_css.=vb_var('--vb-rating-txt-sz',$data,'rating_text_size'.$responsive);	
   	$global_css.=vb_var('--vb-rating-txt-cr',$data,'rating_text_color'.$responsive);
 	$global_css.=vb_var_typo('--vb-rating',$data,'rating_text_typography',$responsive);
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Sale
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$global_product_css.=vb_var('--vb-sale-sp',$data,'sale_space'.$responsive);
	$global_product_css.=vb_var_padding('--vb-sale-pd',$data,'sale_padding'.$responsive);
	$global_product_css.=vb_var('--vb-sale-sz',vb_isset($data,'sale_typography'),'font_size'.$responsive);
 	$global_css.=vb_var('--vb-sale-cr',$data,'sale_color'.$responsive);
   	$global_css.=vb_var_background_color('--vb-sale',$data,'sale_background'.$responsive);
	$global_css.=vb_var_border_radius('--vb-sale',$data,'sale_radius'.$responsive);
   	$global_css.=vb_var_typo('--vb-sale',$data,'sale_typography',$responsive);  
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Featured
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$global_product_css.=vb_var('--vb-featured-sp',$data,'featured_space'.$responsive);
 	$global_product_css.=vb_var('--vb-featured-sz',vb_isset($data,'featured_typography'),'font_size'.$responsive);
	$global_css.=vb_var_padding('--vb-featured-pd',$data,'featured_padding'.$responsive);
 	$global_css.=vb_var('--vb-featured-cr',$data,'featured_color'.$responsive);
   	$global_css.=vb_var_background_color('--vb-featured',$data,'featured_background'.$responsive);
	$global_css.=vb_var_border_radius('--vb-featured',$data,'featured_radius'.$responsive);
   	$global_css.=vb_var_typo('--vb-featured',$data,'featured_typography',$responsive);  
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Buttons
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 	$product_css.=vb_var('--vb-product-btn-sz',vb_isset($data,'button_typography'),'font_size'.$responsive);
 	$item_css.=vb_var_padding('--vb-product-btn-pd',$data,'button_padding'.$responsive);
  	$item_css.=vb_var_size('--vb-product-btn-ht',$data,'button_height'.$responsive,'em');
 	$item_css.=vb_var('--vb-product-btn-icn-cr',$data,'button_icon_color'.$responsive);
   	$item_css.=vb_var_background_color('--vb-product-btn',$data,'button_background'.$responsive);
   	$item_css.=vb_var_border('--vb-product-btn',$data,'button_border'.$responsive);
   	$item_css.=vb_var_box_shadow('--vb-product-btn',$data,'button_shadow'.$responsive);
	$item_css.=vb_var_border_radius('--vb-product-btn',$data,'button_radius'.$responsive);
  	$item_css.=vb_var_unit('--vb-product-btn-icn-sz',$data,'button_icon_size'.$responsive,'em'); 	
 	$item_css.=vb_var_typo('--vb-product-btn',$data,'button_typography',$responsive);  
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Addcart
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 	$product_css.=vb_var('--vb-addcart-sz',vb_isset($data,'addcart_typography'),'font_size'.$responsive);
  	$item_css.=vb_var_padding('--vb-addcart-pd',$data,'addcart_padding'.$responsive);
  	$item_css.=vb_var_size('--vb-addcart-ht',$data,'addcart_height'.$responsive,'em');
 	$item_css.=vb_var('--vb-addcart-cr',$data,'addcart_color'.$responsive);
   	$item_css.=vb_var_background_color('--vb-addcart',$data,'addcart_background'.$responsive);
   	$item_css.=vb_var_border('--vb-addcart',$data,'addcart_border'.$responsive);
   	$item_css.=vb_var_box_shadow('--vb-addcart',$data,'addcart_shadow'.$responsive);
	$item_css.=vb_var_border_radius('--vb-addcart',$data,'addcart_radius'.$responsive);
  	$item_css.=vb_var_unit('--vb-product-icn-sz',$data,'addcart_icon_size','em'); 	
 	$item_css.=vb_var_typo('--vb-addcart',$data,'addcart_typography',$responsive);  
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	
																		Stock
																			
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////S
 	$product_css.=vb_var('--vb-stock-sz',vb_isset($data,'stock_typography'),'font_size'.$responsive);
  	$item_css.=vb_var_padding('--vb-stock-pd',$data,'stock_padding'.$responsive);
	$item_css.=vb_var('--vb-instock-cr',$data,'instock_color'.$responsive);
 	$item_css.=vb_var('--vb-outofstock-cr',$data,'outofstock_color'.$responsive);
 	$item_css.=vb_var('--vb-backorder-cr',$data,'backorder_color'.$responsive);
 	$item_css.=vb_var('--vb-stock-cr',$data,'stock_color'.$responsive);
 	$item_css.=vb_var_background_color('--vb-stock',$data,'stock_background'.$responsive);
  	$item_css.=vb_var_typo('--vb-stock',$data,'stock_typography',$responsive);  

 
   	$css.=vb_item_css('body .vb-post-product,body .vb-post-product .vb-aw > *',$product_css);  
  	$css.=vb_item_css('
		body .vb-element-product,
		body .vb-element-product_carousel,
		body .vb-element-single_product_related,
		body .vb-element-single_product_upsells,
		body .vb-element-single_product_cross_sell',$item_css); 
	
  	$css.=vb_item_css('body .vb-aw > *',$global_product_css);  
  	$css.=vb_item_css('body',$global_css);  
 	
	 
   	return $css;
	 
 
}  
}