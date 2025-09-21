<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
																		
																 Item List Class
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_item_list_class' ) ) {
function vb_item_list_class($data='',$type=''){
	$class='';
	$grid = floatval(vb_empty($data,'grid',3));
	$grid_tablet = floatval(vb_empty($data,'grid_tablet',vb_grid_responsive($grid,'tablet',$type)));
	$grid_mobile = floatval(vb_empty($data,'grid_mobile',vb_grid_responsive($grid,'mobile',$type)));
	
 
	$class.= $grid<=12?'vb-flex ':'vb-glider ' ;
	$class.=' vb-grid_'.$grid.' ' ;
	
	$class.= $grid_tablet<=12?'vb-flex-tab ':'vb-glider-tab ' ;
	$class.=' vb-grid_'.$grid_tablet.'-tab ';
	
	$class.= $grid_mobile<=12?'vb-flex-mob ':'vb-glider-mob ' ;
	$class.=' vb-grid_'.$grid_mobile.'-mob ';
  
	return  $class;  
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
																		
																Grid Responsive
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_grid_responsive' ) ) {
function vb_grid_responsive($grid=1,$res='tablet',$type=''){
	if($grid==1){
		if($type=='gallery'){
			$tablet=1;
			$mobile=1;
		}else{
			$tablet=1;
			$mobile=1;
		}
	}else if($grid==2){
		
		if($type=='gallery'){
			$tablet=2;
			$mobile=2;
		}else{
			$tablet=2;
			$mobile=1;
		}
		
	}else if($grid==3){
		if($type=='gallery'){
			$tablet=3;
			$mobile=3;
		}else{
			$tablet=3;
			$mobile=1;
		}
	 
		
	}else if($grid==4){
		if($type=='gallery'){
			$tablet=4;
			$mobile=4;
		}else{
			$tablet=2;
			$mobile=1;
		}
		
	}else if($grid==5){
		if($type=='gallery'){
			$tablet=5;
			$mobile=4;
		}else{
			$tablet=3;
			$mobile=2;
		}
		
	}else if($grid==6){
		if($type=='gallery'){
			$tablet=6;
			$mobile=4;
		}else{
			$tablet=3;
			$mobile=2;
		}
 
		
	}else if($grid==7){
		
		if($type=='gallery'){
			$tablet=5;
			$mobile=4;
		}else{
			$tablet=4;
			$mobile=2;
		}
 
		
	}else if($grid==8){
		
		
		if($type=='gallery'){
			$tablet=6;
			$mobile=4;
		}else{
			$tablet=4;
			$mobile=2;
		}
	}else if($grid==9){
		
		if($type=='gallery'){
			$tablet=6;
			$mobile=4;
		}else{
			$tablet=5;
			$mobile=2;
		}
	}else if($grid==10){
		if($type=='gallery'){
			$tablet=8;
			$mobile=4;
		}else{
			$tablet=6;
			$mobile=3;
		}
	}else if($grid==11){
		if($type=='gallery'){
			$tablet=8;
			$mobile=4;
		}else{
			$tablet=5;
			$mobile=3;
		}
	}else if($grid==12){
		if($type=='gallery'){
			$tablet=8;
			$mobile=4;
		}else{
			$tablet=6;
			$mobile=3;
		}
	}else{
		
		$tablet=1;
		$mobile=1;
		
	}
	if($res==='tablet'){
		return $tablet;
	}elseif($res==='mobile'){
		return $mobile;
	}
	
	
}
}