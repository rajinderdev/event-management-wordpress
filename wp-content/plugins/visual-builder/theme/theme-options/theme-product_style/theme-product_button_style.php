<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Product Button Style Options 
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_product_button_style_options' ) ) {
add_filter('vb_theme_options', 'vb_theme_product_button_style_options' );
function vb_theme_product_button_style_options($option) {

 
	 $option['product_button_style_start']=
	[
		"name"					=>  __('Product Buttons Style','visual-builder'),
   		"type"					=> "according_start",
		"group"					=>  __('Products Style','visual-builder'),
    		
	];
 	
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
	 $option['product_button_height'.$id]=[
 		"name"					=>  __('Height','visual-builder'),
		"type"					=> "size",
		"unit"					=> 	[''=>'em','px'=>'px' ],
		"range"					=>  true,
		"max"					=>  '5',
		"step"					=>  '0.1',
		"range_px"				=>  true,
		"max_px"					=>  '200',
		"step_px"				=>  '1',
		"responsive"			=> $responsive,
 		"group"					=>  __('Products Style','visual-builder'),
		
 	];			
	 
	}
	
	$product_button_style =vb_prefix_normal_style_options([],true,'product_button_', '',__('Products Style','visual-builder'));
 	unset($product_button_style['product_button_color']);
 	unset($product_button_style['product_button_text_stroke']);
 	unset($product_button_style['product_button_text_shadow']); 
	
 	$product_button_style['product_button_icon_color']['type']='global_color';	    
  	$product_button_style['product_button_background']['type']='global_color';	    
	$product_button_style['product_button_border']['options']['color']['type']='global_color';	    
 	$product_button_style['product_button_shadow']['options']['color']['type']='global_color';	
	  
	$option=array_replace($option,$product_button_style);			
	
	 
 	$option['product_button_typography']=
	[
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"		=> true,
  		"options"				=> vb_typo_options([],true),
		"group"					=>  __('Products Style','visual-builder'),
   	];	 
	
	$option['product_button_icon_size']=
	[
		"name"					=>  __('Icon Size','visual-builder'),
		"type"					=> "number",
		"unit"					=> 'em',
		"range"					=> true,
		"max"					=>  '5',
		"step"					=>  '0.1',
		"group"					=>  __('Products Style','visual-builder'),
	];		
	 $option['product_button_style_end']=
	[
    	"type"					=> "according_end",
		"group"					=>  __('Products Style','visual-builder'),
    		
	];	
/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Product Add Cart Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/ 
 
	 $option['product_addcart_style_start']=
	[
		"name"					=>  __('Product Add Cart Style','visual-builder'),
   		"type"					=> "according_start",
		"group"					=>  __('Products Style','visual-builder'),
    		
	];
 	
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
	 $option['product_addcart_height'.$id]=[
 		"name"					=>  __('Height','visual-builder'),
		"type"					=> "size",
		"unit"					=> 	[''=>'em','px'=>'px' ],
		"range"					=>  true,
		"max"					=>  '5',
		"step"					=>  '0.1',
		"range_px"				=>  true,
		"max_px"					=>  '200',
		"step_px"				=>  '1',
		"responsive"			=> $responsive,
 		"group"					=>  __('Products Style','visual-builder'),
		
 	];			
	 
		$option['product_addcart_padding'.$id]=
		[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "size",
			"unit"					=> [''=>'px','em'=>'em' ],
			"range"					=>  true,
			"max"					=>  '100',
			"range_em"				=>  true,
			"max_em"				=>  '10',
			"step_em"				=>  '0.1',
 			"responsive"			=> $responsive,
 		"group"					=>  __('Products Style','visual-builder'),
					  
		]; 	 
	
	}
	
	
	
	
	
	
	
	$product_addcart_style =vb_prefix_normal_style_options([],true,'product_addcart_', __('Text Color','visual-builder'),__('Products Style','visual-builder'));
  	unset($product_addcart_style['product_addcart_text_stroke']);
 	unset($product_addcart_style['product_addcart_text_shadow']); 
	
	$product_addcart_style['product_addcart_color']['type']='global_color';	    
	$product_addcart_style['product_addcart_icon_color']['type']='global_color';	    
  	$product_addcart_style['product_addcart_background']['type']='global_color';	    
	$product_addcart_style['product_addcart_border']['options']['color']['type']='global_color';	    
 	$product_addcart_style['product_addcart_shadow']['options']['color']['type']='global_color';	
	  
	$option=array_replace($option,$product_addcart_style);		

 
	$option['product_addcart_typography']=
	[
		"name"					=> __('Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"		=> true,
  		"options"				=> vb_typo_options([],true),
		"group"					=>  __('Products Style','visual-builder'),
   	];	 
	
	$option['product_addcart_icon_size']=
	[
		"name"					=>  __('Icon Size','visual-builder'),
		"type"					=> "number",
		"unit"					=> 'em',
		"range"					=> true,
		"max"					=>  '5',
		"step"					=>  '0.1',
		"group"					=>  __('Products Style','visual-builder'),
	];		
	 $option['product_addcart_style_end']=
	[
    	"type"					=> "according_end",
		"group"					=>  __('Products Style','visual-builder'),
    		
	];	
	
	return $option;
}
}