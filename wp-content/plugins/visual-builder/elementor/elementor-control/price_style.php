<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Price Stle Elementor
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_price_style_elementor' ) ) {

function vb_price_style_elementor() {
	$elementor=[];
	$elementor['price_style_start']= 
	[
		"label"					=>  __('Price Style','visual-builder'),
		"type"					=> "section_start",
		"tab"					=>	\Elementor\Controls_Manager::TAB_STYLE,
	];	
	
 
	 	
	
	/*************************************************************************************************************************************************************************
  																	Main Color
	 **************************************************************************************************************************************************************************/ 
 
 	$elementor['price_space']=
	[
		"label"					=> __('Space','visual-builder'),
		"type"					=> "slider",
 		"size_units"			=> ['px','em' ],
 		"css"					=> '--vb-price-sp',
 		"responsive"			=>true,
   	];	
	
	$elementor['price_align']=
	[
		"label"					=> __('Alignment','visual-builder'),
		"type"					=> "choose",
		"preview"				=> true,
 		"responsive"			=>true,
		"options"				=> vb_align_options([],'elementor'),
 		"css"					=> '--vb-price-ag',
 			
	];	
	$elementor['price_direction'] = [
		"label"					=>  __('Direction','visual-builder'),
		"type"					=> "choose",
		"default"				=> "",
 		"responsive"			=>true,
		"options"				=>  array( 
											''					=> 'eicon-ban',		
											'row'				=> 'eicon-arrow-right',		
											'column'			=> 'eicon-arrow-down',
											'row-reverse'		=> 'eicon-arrow-left',
											'column-reverse'	=> 'eicon-arrow-up',
									),	 
 		"css"					=> '--vb-price-dir',

	];
 	$elementor['price_between']=
	[
		"label"					=> __('Space Between','visual-builder'),
		"type"					=> "slider",
  		"size_units"			=> ['px','em' ],
 		"responsive"			=>true,
 		"css"					=> '--vb-price-gap',
	];	
 
	$elementor['price_color']= 
	[
		"label"					=> __('Main Color','visual-builder'),
		"type"					=> "color",
 		"css"					=> '--vb-price-cr',
 		'separator'				=> 'before',
 	]; 
	$elementor['price_currency_color']=
	[
		"label"					=> __('Main Currency Color','visual-builder'),
   		"type"					=> "color",
 		"css"					=> '--vb-price-cur-cr',
   	];	 
 

	$elementor['price_typography']=
	[
		"label"					=> __('Main Typography','visual-builder'),
   		"type"					=> "popover",
   		"options"				=> vb_typography_elementor('price','--vb-price'),
		"preview"				=> true,
  
  	];
 
	
	$elementor['price_currency_typography']=
	[
		"label"					=> __('Main Currency Typography','visual-builder'),
   		"type"					=> "popover",
		"options"				=> vb_typography_elementor('price_currency','--vb-price-cur'),
		"preview"				=> true,
   		"remove_options"		=> array(
										'price_text_transform',
										'price_font_style',
										'price_text_decoration',
 									),
 
  	];	 
 /*************************************************************************************************************************************************************************
  																	Sale Color
	 **************************************************************************************************************************************************************************/
	$elementor['price_sale_color']= 
	[
		"label"					=> __('Sale Color','visual-builder'),
		"type"					=> "color",
 		'separator'				=> 'before',
  	 	"css"					=> '--vb-price-sale-cr',
 	]; 
	$elementor['price_sale_currency_color']=
	[
		"label"					=> __('Sale Currency Color','visual-builder'),
   		"type"					=> "color",
  	 	"css"					=> '--vb-price-sale-cur-cr',
  	];	 
 

	$elementor['price_sale_typography']=
	[
		"label"					=> __('Sale Typography','visual-builder'),
   		"type"					=> "popover",
   		"options"				=> vb_typography_elementor('price_sale','--vb-price-sale'),
		"preview"				=> true,
	];	 
	
	$elementor['price_sale_currency_typography']=
	[
		"label"					=> __('Sale Currency Typography','visual-builder'),
   		"type"					=> "popover",
   		"options"				=> vb_typography_elementor('price_sale_currency','--vb-price-sale-cur'),
  		"preview"				=> true,
   		"remove_options"		=> array(
										'price_sale_currency_text_transform',
										'price_sale_currency_font_style',
										'price_sale_currency_text_decoration',
 									),
 
  	];	 
 
/*************************************************************************************************************************************************************************
  																	Regular Color
	 **************************************************************************************************************************************************************************/
	$elementor['price_regular_color']= 
	[
		"label"					=> __('Regular Color','visual-builder'),
		"type"					=> "color",
 		'separator'				=> 'before',
  	 	"css"					=> '--vb-price-regular-cr',
 	]; 
	
	$elementor['price_regular_currency_color']=
	[
		"label"					=> __('Regular Currency Color','visual-builder'),
   		"type"					=> "color",
  	 	"css"					=> '--vb-price-regular-cur-cr',
  	];	 
 

	$elementor['price_regular_typography']=
	[
		"label"					=> __('Regular Typography','visual-builder'),
   		"type"					=> "popover",
   		"options"				=> vb_typography_elementor('price_regular','--vb-price-regular'),
  		"preview"				=> true,
	];	 
	
	$elementor['price_regular_currency_typography']=
	[
		"label"					=> __('Regular Currency Typography','visual-builder'),
   		"type"					=> "popover",
   		"options"				=> vb_typography_elementor('price_regular_currency','--vb-price-regular-cur'),
  		"preview"				=> true,
		"remove_options"		=> array(
										'price_regular_currency_text_transform',
										'price_regular_currency_font_style',
										'price_regular_currency_text_decoration',
 									),
 
  	];	 
 
	$elementor['price_style_end']= 
	[
 		"type"					=> "section_end",
	];	
	return $elementor;

} 
}