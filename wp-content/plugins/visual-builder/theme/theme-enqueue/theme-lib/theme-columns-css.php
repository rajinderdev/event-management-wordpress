<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Options Global Style 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_columns_css' ) ) {
add_filter('vb_theme_css', 'vb_theme_columns_css',10,3);
function vb_theme_columns_css($css,$responsive) {
  	$data=vb_theme_option();
  	$item_css =vb_var_size('--vb-col-st-wt',$data,'column_start_width'.$responsive,'%');
	$item_css.=vb_var_size('--vb-col-en-wt',$data,'column_end_width'.$responsive,'%');
	 
   	$css.=vb_item_css('body:is(body)',$item_css);
	
  	$product_css =vb_var_size('--vb-col-st-wt',$data,'product_column_start_width'.$responsive,'%');
	$product_css.=vb_var_size('--vb-col-en-wt',$data,'product_column_end_width'.$responsive,'%');
	 
   	$css.=vb_item_css('body:is(body) .vb-archive-product-wrapper',$product_css);
  	return $css; 
}
}

