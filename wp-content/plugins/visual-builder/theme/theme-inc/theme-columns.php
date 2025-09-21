<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Columns
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_columns' ) ) {
function vb_theme_columns($retrun,$sticky='',$slug='') {
 	if ( function_exists( 'is_woocommerce' ) && $slug ==='product' ) {
		$columns_sticky=vb_theme_option('product_columns_sticky');
		$column=vb_theme_option('product_columns');
		$columns_tablet=vb_theme_option('product_columns_tablet');
		$columns_mobile=vb_theme_option('product_columns_mobile');
	 
	}else if ( function_exists( 'is_woocommerce' ) && $slug ==='single-product' ) {
	
		$column='main';
		$columns_tablet='main';
		$columns_mobile='main';
		$columns_sticky='';
	
	} else {
		$columns_sticky=vb_theme_option('columns_sticky');
		$column=vb_theme_option('columns');
		$columns_tablet=vb_theme_option('columns_tablet');
		$columns_mobile=vb_theme_option('columns_mobile');
	} 
	
	$class=array(
		'dasktop'=>'',
		'tablet'=>'',
		'mobile'=>'',
	);
	$start='';
	$start_tablet='';
	$end='';
	$end_tablet='';
 
	/************************************************************* Main ************************************************/
	if($column==='main'){
		$class['desktop']='vb-main';
	/************************************************************* Main End ************************************************/
	}elseif($column==='main_end'){
		$end=true;
		
		$class['desktop']='vb-main_end ';
		
		if($columns_tablet==='main'){
			$class['tablet']='vb-main-tab';
			
		}elseif($columns_tablet==='main_end'){
			$class['tablet']='vb-main_end-tab';
			$end_tablet=true;
			
		}elseif($columns_tablet==='end_main'){
			$class['tablet']='vb-end_main-tab';
			$end_tablet=true;
			
		}elseif($columns_tablet==='main_fullend'){
			$class['tablet']='vb-main_fullend-tab';
			
 		}elseif($columns_tablet==='fullend_main'){
			$class['tablet']= 'vb-fullend_main-tab';
		}else{
			$end_tablet=true;
			$class['tablet']= 'vb-main-tab';
		}
		
		if($columns_mobile==='main'){
			$class['mobile']=' vb-main-mob';
			
 		}elseif($columns_mobile==='main_fullend'){
			$class['mobile']='vb-main_fullend-mob';
			
 		}elseif($columns_mobile==='fullend_main'){
			$class['mobile']= 'vb-fullend_main-mob';
		}else{
			$class['mobile']='vb-main_fullend-mob';
		} 
		
		
	/************************************************************* Start Main ************************************************/
	}elseif($column=='start_main'){
		
		$start=true;
		$class['desktop']='vb-start_main ';
		
		
		if($columns_tablet==='main'){
			$class['tablet']='vb-main-tab';
			
		}elseif($columns_tablet==='start_main'){
			$start_tablet=true;
			$class['tablet']='vb-start_main-tab';
			
		}elseif($columns_tablet==='main_start'){
			$start_tablet=true;
			$class['tablet']='vb-main_start-tab';
			
		}elseif($columns_tablet==='main_fullstart'){
			$class['tablet']='vb-main_fullstart-tab';
			
 		}elseif($columns_tablet==='fullstart_main'){
			$class['tablet']= 'vb-fullstart_main-tab';
		}else{
			$class['tablet']='vb-start_main-tab';
		} 
		 
		if($columns_mobile==='main'){
			$class['mobile']=' vb-main-mob';
			
 		}elseif($columns_mobile==='main_fullstart'){
			$class['mobile']=' vb-main_fullstart-mob';
			
 		}elseif($columns_mobile==='fullstart_main'){
			$class['mobile']= 'vb-fullstart_main-mob';
		}else{
			$class['mobile']='vb-fullstart_main-mob';
		} 
		
				 
	/************************************************************* 3 Column ************************************************/
	}elseif($column==='main_start_end' || $column==='start_main_end'|| $column==='start_end_main' ){
		$start=true;
		$end=true;
		$class['desktop']='vb-'.$column;
		
		if($columns_tablet==='start_main' || $columns_tablet==='main_start'){
			$start_tablet=true;
			$class['tablet']='vb-'.$columns_tablet.'-tab';
 	 
		}elseif($columns_tablet==='end_main' || $columns_tablet==='end_start'){
			$end_tablet=true;
			$class['tablet']='vb-'.$columns_tablet.'-tab';
 	 
		}elseif(!empty($columns_tablet)){
			$class['tablet']='vb-'.$columns_tablet.'-tab';
 		}else{
			$class['tablet']='vb-main_start_end-tab';
		}
		
		if(!empty($columns_mobile)){
			$class['mobile']='vb-'.$columns_mobile.'-mob';
 		}else{
			$class['mobile']='vb-main_fullstart_full_end-mobile';
		}
		 
	}
	 
	 
	 
	if ($retrun === 'start' || $retrun === 'end') {
		//Sticky ---------------------------------------------------------------/
		if ($sticky === 'class') {
			if ($columns_sticky=== 'enable') {
 				if ($retrun === 'start') {
					$tablet_class = !empty($start_tablet) ? ' vb-sticky-container-tablet':'';
				 } else {
					$tablet_class = !empty($end_tablet) ? ' vb-sticky-container-tablet':'';
 				}
 				return 'vb-sticky-container-desktop' . $tablet_class;
			}
			return '';
			
			
		} else {
			return $retrun === 'start' ? $start : $end;
		}
	} elseif ($retrun === 'class') {
		return esc_attr(join(' ', $class));
	}

}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Columns Class
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_columns_class' ) ) {
add_filter('vb_columns_class','vb_theme_columns_class',10,1);
function vb_theme_columns_class($slug='') {
	return vb_theme_columns('class','',$slug) ;

}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Columns
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_active_sidebar' ) ) {
function vb_active_sidebar($column,$slug='') {
	
	if ( function_exists( 'is_woocommerce' ) && $slug ==='product' ) {
  		$sidebar = 'sidebar_product_'.$column;
	}else{
  		$sidebar = 'sidebar_main_'.$column;
	}
  	return $sidebar;
}
}