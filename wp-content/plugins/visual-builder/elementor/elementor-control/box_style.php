<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Item Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
  if( ! function_exists( 'vb_item_style_elementor' ) ) {
function vb_item_style_elementor() {
	
 	$elementor['item_style_start']= 
	[
		"label"					=> __('Item Style','visual-builder'),
		"type"					=> "section_start",
		"tab"					=> \Elementor\Controls_Manager::TAB_LAYOUT,
	];	 
 	 
 	 
	$elementor['between_border']=
	[
 		"label"					=>  __('Between Border','visual-builder'),
  		"type"					=> "popover",
		"options"				=>  vb_between_border_elementor('between_border','--vb-bw'),
	];	
 
	$elementor['item_box']=
	[
		"label"					=> __('Item Box Style','visual-builder'),
 		"type"					=> "select",
  		"default"				=> '',
  		"options"			=> array(
  										""			=> __('Default','visual-builder'),
  										"none"			=> __('None','visual-builder'),
										"boxed" 		=> __('Boxed','visual-builder'),
 		  							)	
	];	
	
	
 
	$elementor['item_padding']=
	[
		"label"					=> __('Padding','visual-builder'),
		"type"					=> "multi_options" ,
		"responsive"			=>	true,
 		"size_units"			=> ['px','em' ,'%'],
		"condition" 			=> ["item_box" => ["boxed","boxed-2","boxed-3"]],
		"css"				=> '--vb-item-pd',
	];
	
/*************************************************************************************************************************************************************************
  																	Hover Tabs Start
 **************************************************************************************************************************************************************************/  
	$elementor['item_tabs_start']=["type"=>"tabs_start","condition" => ["item_box" => ["boxed","boxed-2","boxed-3"]]];	
 	foreach (vb_hover_array() as $id =>$hover) {
		$css=!empty($id)?'-hv':'';
		$elementor["item_".$hover."_start"]=
		[	
			"label"				=> 	empty($id)? __('Normal','visual-builder'):__('Hover','visual-builder'),
			"type"				=> "tab_start",
		];	
 		/*****************************************************************  Hover Tab  Start  ************************************************************************************/  	
	 
		$elementor["item_{$id}background"]=
		[
			"label"					=> __('Background Color','visual-builder'),
			"type"					=> "color" ,
 			"css"					=> "--vb-item{$css}-bg",
 		];
		
			
		$elementor["item_{$id}border"]=
		[
			"label"					=> __('Border','visual-builder'),
			"type"					=> "popover" ,
			"options"				=>	vb_border_elementor("item_{$id}border","--vb-item{$css}"),
 			"preview"				=> true,
  		];
		
		$elementor["item_{$id}shadow"]=
		[
			"label"					=> __('Box Shadow','visual-builder'),
			"type"					=> "popover" ,
			"options"				=>	vb_shadow_elementor("item_{$id}shadow","--vb-item{$css}"),
 			"preview"				=> true,
 		];
 
  		/*****************************************************************  Hover Tab  END  ************************************************************************************/  	
    		$elementor["item_".$hover."_end"]=["type"=> "tab_end"];		
				
	}
   	$elementor['item_tabs_end']=["type"=> "tabs_end"];			
/*************************************************************************************************************************************************************************
  																	Hover Tabs End
 **************************************************************************************************************************************************************************/  

	$elementor['item_radius']=
	[
		"label"					=> __('Border Radius','visual-builder'),
		"type"					=> "multi_options" ,
 		"css"					=> '--vb-item-rd',
		"condition" 			=> ["item_box" => ["boxed","boxed-2","boxed-3"]],
	];
 
 
 
 
 	$elementor['item_style_end']= 
	[
		"type"					=> "section_end",
	];
	return $elementor;
}
 }



/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Box Normal Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_box_normal_style_elementor' ) ) {
function vb_box_normal_style_elementor() {
	
	
 	$elementor['box_style_start']= 
	[
		"label"					=> __('Box Style','visual-builder'),
		"type"					=> "section_start",
		"tab"					=> \Elementor\Controls_Manager::TAB_LAYOUT,
	];	 
	$elementor['box']=
	[
		"label"					=> __('Box Style','visual-builder'),
 		"type"					=> "select",
  		"default"				=> '',
   		"options"				=> array(
  										""			=> __('Default','visual-builder'),
  										"none"			=> __('None','visual-builder'),
										"boxed" 		=> __('Boxed','visual-builder'),
 		  							)	
	];	
	
 
		
	$elementor['box_padding']=
	[
		"label"					=> __('Padding','visual-builder'),
		"type"					=> "multi_options" ,
		"responsive"			=>	true,
		"size_units"			=> ['px','em' ,'%'],		
		"condition" 			=> ["box" => ["boxed","boxed-content"]],
 		"css"				=> '--vb-box-pd',
	];
	
	
		
	$elementor['box_background']=
	[
		"label"					=> __('Background Color','visual-builder'),
		"type"					=> "color" ,
		"condition" 			=> ["box" => ["boxed","boxed-content"]],
 		"css"					=> '--vb-box-bg',
	];
	
		
	$elementor['box_border']=
	[
		"label"					=> __('Border','visual-builder'),
		"type"					=> "popover" ,
 		"options"				=>	vb_border_elementor('box_border','--vb-box'),
		"condition" 			=> ["box" => ["boxed","boxed-content"]],
		"preview"				=> true,
	];
	
	$elementor['box_shadow']=
	[
		"label"					=> __('Box Shadow','visual-builder'),
		"type"					=> "popover" ,
 		"options"				=>	vb_shadow_elementor('box_shadow','--vb-box'),
		"condition" 			=> ["box" => ["boxed","boxed-content"]],
		"preview"				=> true,
	];
	
	$elementor['box_radius']=
	[
		"label"					=> __('Border Radius','visual-builder'),
		"type"					=> "multi_options" ,
		"condition" 			=> ["box" => ["boxed","boxed-content"]],
 		"css"					=> '--vb-box-rd',
	];
	  
 	$elementor['box_style_end']= 
	[
		"type"					=> "section_end",
	];	 
	return $elementor;
}
} 

