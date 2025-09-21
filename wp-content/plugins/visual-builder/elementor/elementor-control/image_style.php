<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Tbox Style Elementor
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_image_style_elementor' ) ) {
function vb_image_style_elementor() {
	$elementor['image_style_start']= 
	[
		"label"					=>  __('Image Style', 'visual-builder'),
		"type"					=> "section_start",
		"tab"					=> \Elementor\Controls_Manager::TAB_STYLE,
  	];	
	 
	$elementor['image_space']=
	[
		"label"					=> __('Space','visual-builder'),
		"type"					=> "slider" ,
		'size_units' 			=> ['px', 'em'],
		"responsive"			=>	true,
		"css"					=> '--vb-img-sp',
	];
	
	
	$elementor['image_width']=
	[
		"label"					=> __('Image Width','visual-builder'),
		"type"					=> "slider" ,
		'size_units' 			=> ['%', 'px', 'em'],
		'range'					=> ['px' => [  'min' => 0, 'max' => 1000 ]],
		"responsive"			=>	true,
		"css"					=> '--vb-img-wt',
	];
	
	$elementor['image_max_width']=
	[
		"label"					=> __('Image Max Width','visual-builder'),
		"type"					=> "slider" ,
		'size_units' 			=> ['%', 'px', 'em'],
		'range'					=> ['px' => [  'min' => 0, 'max' => 1000 ]],
		"responsive"			=>	true,
		"css"					=> '--vb-img-mx-wt',
	];	
	 
	$elementor['image_stretch']=
	[
		"label"					=> __('Image Stretch','visual-builder'),
		"type"					=> "select" ,
		'options'				 => [
										''       =>  __('Default', 'visual-builder'),
										 'auto'   =>  __('Auto', 'visual-builder'),
										 'height' =>  __('Height', 'visual-builder'),
										 'ratio'  =>   __('Ratio', 'visual-builder'),
									],
 	];	
	 	  
  
	$elementor['image_height']=
	[
		"label"					=> __('Image Height','visual-builder'),
		"type"					=> "slider" ,
		'size_units' 			=> ['px', '%', 'em'],
		'range'					=> ['px' => [  'min' => 0, 'max' => 1000 ]],
		"responsive"			=>	true,
		"css"					=> '--vb-img-ht',
 		'condition'				=> ['image_stretch' => 'height'],
	];
 
 
 	$elementor['image_ratio']=
	[
		"label"					=> __('Image Ratio','visual-builder'),
		"type"					=> "slider" ,
		'size_units' 			=> ['px'],
      	'range'    				=> ['px' => ['min' => 0,'max' => 2,'step' => 0.01]],
		"responsive"			=>	true,

 	 	'css'					=> '--vb-img-ratio',
 	 	'remove_unit'					=> true,
 		'condition'				=> ['image_stretch' => 'ratio'],
 	];
 
 	$elementor['object_fit']=[
		"label"					=> __('Object Fit','visual-builder'),
		"type"					=> "select" ,
 		'condition' 			=> ['image_stretch' => ['height', 'ratio']],
  		"options"				=>  array(
										''			=>	__('Default','visual-builder'),
										'fill'			=>	__('Fill','visual-builder'),
										'cover'			=>	__('Cover','visual-builder'),
										'contain'			=>	__('Contain','visual-builder'),
 									),
		"css"					=> '--vb-img-ob-fit',
 	]; 	
	
 
 	$elementor['object_position']=[ 
		"label"					=> __('Object Fit Position','visual-builder'),
		"type"					=> "select" ,
  		"condition"				=> ['object_fit'=>'cover'],
 		"options"				=>  'object_position',
		"css"					=> '--vb-img-ob-pos',
 	]; 	
	
  
/*************************************************************************************************************************************************************************
  																	Hover Tabs Start
 **************************************************************************************************************************************************************************/  
	$elementor['image_tabs_start']=["type"=>"tabs_start"];	
 	foreach (vb_hover_array() as $id =>$hover) {
		$css=!empty($id)?'-hv':'';
		$elementor["image_{$hover}_start"]=
		[	
			"label"				=> 	empty($id)? __('Normal','visual-builder'):__('Hover','visual-builder'),
			"type"				=> "tab_start",
		];	
  	 
		$elementor["image_{$id}background"]=
		[
			"label"					=> __('Background Overly','visual-builder'),
			"type"					=> "color",
			"css"					=> "--vb-img{$css}-bg",
  		]; 
	
			
		$elementor["image_{$id}border"]=
		[
			"label"					=> __('Border','visual-builder'),
			"type"					=> "popover" ,
 			"options"				=>	vb_border_elementor("image_{$id}border","--vb-img{$css}-sd"),
			"preview"				=> true,
		];
		
		$elementor["image_shadow"]=
		[
			"label"					=> __('Box Shadow','visual-builder'),
			"type"					=> "popover" ,
			"options"				=>	vb_shadow_elementor("image_{$id}shadow", "--vb-img{$css}-sd"),
			"preview"				=> true,
		];

  		/*****************************************************************  Hover Tab  END  ************************************************************************************/  	
    		$elementor['image_{$hover}_end']=["type"=> "tab_end"];			
	}
   	$elementor['image_tabs_end']=["type"=> "tabs_end"];			
	/*************************************************************************************************************************************************************************
  																	Hover Tabs End
 	**************************************************************************************************************************************************************************/  
  
	$elementor['image_radius']=
	[
		"label"					=> __('Border Radius','visual-builder'),
		"type"					=> "multi_options" ,
 		"css"					=> '--vb-img-rd',
	]; 
 	$elementor['image_style_end']= 
	[
		"type"					=> "section_end",
	];	
	return $elementor;
	
}
}
 