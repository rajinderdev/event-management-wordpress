<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
														Woocommerce Template Single Title Preview
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////S
if( ! function_exists( 'vb_woocommerce_template_single_title_preview' ) ) {
function vb_woocommerce_template_single_title_preview($data=array()) {
if ( function_exists( "is_woocommerce" ) ) {
	$title_link = vb_empty($data,'title_link');
 	if($title_link=='permalink'){
		$data['link']['url']='#';
	}
 	 
	$data['html_tag']=vb_empty($data,'html_tag','h1');		
 	?>
      
	<div class="vb-title-wrap  <?php echo esc_attr(vb_title_class($data));?>">
    <?php vb_element_title($data);?>
    </div>
    <?php
}
}
}
 
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Woocommerce Template Single Title 
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 if( ! function_exists( 'vb_woocommerce_template_single_title' ) ) {
function vb_woocommerce_template_single_title($data=array()) {
if ( function_exists( "is_woocommerce" ) ) {
	$title_link = vb_empty($data,'title_link');
 
	$data['title']=get_the_title();
	if($title_link=='permalink'){
		$data['link']['url']=get_permalink();
	}
	$data['html_tag']=vb_empty($data,'html_tag','h1');		
	if(!empty($data['title'])){
	?>
	<div class="vb-title-wrap   <?php echo esc_attr(vb_title_class($data));?>">
    <?php vb_element_title($data);?>
    </div>
    <?php
	}
}
}
}

 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
															  Theme Woocommerce Template Single Title 
  
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 if( ! function_exists( 'vb_theme_woocommerce_template_single_title' ) ) {
function vb_theme_woocommerce_template_single_title() {
if ( function_exists( "is_woocommerce" ) ) {
 	$data=array(
		'html_tag' => vb_theme_option('single_product_title_tag')
	);
   	echo '<div class="vb-el-single-product-title vb-element_single_product_title">';
	vb_woocommerce_template_single_title($data);
  	echo '</div>';
}
}
}


 