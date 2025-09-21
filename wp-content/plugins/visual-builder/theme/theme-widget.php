<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Widgets init Register Sidebar
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_widgets_init' ) ) {
function vb_theme_widgets_init() {
	  
	 $tbox_tag='h4';
	 $tbox_icon='';
	$data=[];
	$data['box']=vb_theme_option('widget_box');
 	$boxed=vb_box_class($data,'widget');
   	if ( function_exists('register_sidebar') ) {
		
		if( vb_theme_columns('end') ){
		register_sidebar(array(
			'name' 				=>  esc_html__('Primary Right Sidebar' , 'visual-builder'),
			'id' 				=> 'sidebar_main_end',  
			'before_widget'		=> '<div id="%1$s" class="vb-el-widget  vb-aw widget %2$s"><div class="vb-widget-wrapper '.$boxed.'">',
			'after_widget' 		=> '</aside></div></div>',
			
			'before_title'	=> 	'<div class="vb-tbox-wrap"><div class="vb-tbox-start"></div><'.$tbox_tag.' class="vb-tl-tbox '.$tbox_icon.' ">',
			'after_title'		=> 	'</'.$tbox_tag.'><div class="vb-tbox-center"></div><div class="vb-tbox-end"></div></div><aside class="widget-container">', 	
 		)); 
 	 }
	
	if( vb_theme_columns('start') ){
		register_sidebar(array(
			'name' 				=>  esc_html__('Primary Left Sidebar' , 'visual-builder'),
			'id' 				=> 'sidebar_main_start',  
			'before_widget'		=> '<div id="%1$s" class="vb-el-widget vb-aw widget %2$s"><div class="vb-widget-wrapper '.$boxed.'">',
			'after_widget' 		=> '</aside></div></div>',
			'before_title'	=> 	'<div class="vb-tbox-wrap"><div class="vb-tbox-start"></div><'.$tbox_tag.' class="vb-tl-tbox '.$tbox_icon.' ">',
			'after_title'		=> 	'</'.$tbox_tag.'><div class="vb-tbox-center"></div><div class="vb-tbox-end"></div></div><aside class="widget-container">', 	
		)); 
 	}
	
	if ( function_exists( "is_woocommerce" ) ) {
		
		if(!empty( vb_theme_columns('start','','product' ))){
			register_sidebar(array(
				'name' 				=>  esc_html__('Product Left Sidebar' , 'visual-builder'),
				'id' 				=> 'sidebar_product_start',  
				'before_widget'		=> '<div id="%1$s" class="vb-el-widget widget vb-aw %2$s"><div class="vb-widget-wrapper '.$boxed.'">',
				'after_widget' 		=> '</aside></div></div>',
				'before_title'	=> 	'<div class="vb-tbox-wrap"><div class="vb-tbox-start"></div><'.$tbox_tag.' class="vb-tl-tbox '.$tbox_icon.' ">',
				'after_title'		=> 	'</'.$tbox_tag.'><div class="vb-tbox-center"></div><div class="vb-tbox-end"></div></div><aside class="widget-container">', 	
			)); 
		 }	 
		 
			
		if(!empty( vb_theme_columns('end','','product' ))){
			register_sidebar(array(
				'name' 				=>  esc_html__('Product Right Sidebar' , 'visual-builder'),
				'id' 				=> 'sidebar_product_end',  
				'before_widget'		=> '<div id="%1$s" class="vb-el-widget vb-aw widget %2$s"><div class="vb-widget-wrapper '.$boxed.'">',
				'after_widget' 		=> '</aside></div></div>',
				
				'before_title'	=> 	'<div class="vb-tbox-wrap"><div class="vb-tbox-start"></div><'.$tbox_tag.' class="vb-tl-tbox '.$tbox_icon.' ">',
				'after_title'		=> 	'</'.$tbox_tag.'><div class="vb-tbox-center"></div><div class="vb-tbox-end"></div></div><aside class="widget-container">', 	
			)); 
		 }
		 for ($i = 1; $i <= vb_theme_footer_column_count(); $i++) {
					 
			register_sidebar(array(
				'name' 				=> esc_html__('Footer Column' , 'visual-builder').' '.$i, 
				'id' 				=> 'sidebar_footer_'.$i,
				'before_widget'		=> '<div id="%1$s" class="vb-el-widget vb-aw  widget %2$s">',
				'after_widget' 		=> '</aside></div>',
				'before_title'	=> 	'<div class="vb-tbox-wrap"><div class="vb-tbox-start"></div><'.$tbox_tag.' class="vb-tl-tbox '.$tbox_icon.' "><div class="vb-widget-wrapper">',
				'after_title'		=> 	'</'.$tbox_tag.'><div class="vb-tbox-center"></div><div class="vb-tbox-end"></div></div><aside class="widget-container">', 	
			)); 
		} 	 
	
	}
	 
}
}
}