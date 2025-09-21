<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Module Ekementor
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_module_elementor' ) ) {
function vb_module_elementor() {
	$elementor['layout_start']= 
	[
		"label"					=>  __('Layout','visual-builder'),
		"type"					=> "section_start",
		"tab"					=> \Elementor\Controls_Manager::TAB_LAYOUT,
   	]; 	
	$elementor['layout']=
	[
		'label'					=> __('Layout Position', 'visual-builder'),
		'type'					=>'choose',
		'default' 				=> 'top',
		"responsive"			=> true,
		'options'				=> array(
										'start' =>  'eicon-h-align-left',
										'top' =>   'eicon-v-align-top',
										'end' =>  'eicon-h-align-right',
									),
 	 
	];


	$elementor['layout_align']=
	[
		'label'					=> __('Image Alignment', 'visual-builder'),
		'type'					=>'choose',
		'default' 				=> '',
		"responsive"			=> true,
		'options'				=> array(
										''			=>  'eicon-ban',
										'start' 	=>  'eicon-v-align-top',
										'center' 		=>   'eicon-v-align-middle',
										'end' 		=>  'eicon-v-align-bottom',
									),
		"css"					=>  '--vb-layout-ag: {{VALUE}};',
 	 
	];
	 

	$elementor['align']=
	[
		'label'					=> __('Details Alignment', 'visual-builder'),
		'type'					=>'choose',
		'default' 				=> '',
		"responsive"			=> true,
		'options'				=>  vb_text_align_options([],'elementor'),
		"css"					=>  '--vb-ag: {{VALUE}};',
 	 
	];
	
 
	$elementor['grid']=
	[
		'label'					=> __('Columns', 'visual-builder'),
		'type'					=>'select',
 		'default'				=> '3',
 		"responsive"			=> true,
		'options'				=> array(
										'' => __('Default', 'visual-builder'),
										'1' => '1',
										'2' => '2',
										'3' => '3',
										'4' => '4',
										'5' => '5',
										'6' => '6',
										'7' => '7',
										'8' => '8',
										'9' => '9',
										'10' => '10',
										'11' => '11',
										'12' => '12',
									),
  	]; 

	$elementor['between']=
	[
		'label'					=> __('Space Between Item', 'visual-builder'),
		'type'					=>'slider',
 		'responsive'			=> true,
		'size_units' 			=> ['px'],
		'css' 					=> '--vb-gap',

  	]; 
 	$elementor['layout_end']= 
	[
 		"type"					=> "section_end",
   	]; 	 
	return $elementor;

 }
}