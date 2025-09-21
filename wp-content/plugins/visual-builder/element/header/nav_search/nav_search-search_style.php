<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Nav Search - Search Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	

	$option['search_style']=
	[
   		"name"					=>  __('Search Style','visual-builder'),
  		"type"					=> "total_control",
   		"group"					=>  __('Search Style','visual-builder'),
  		"options"				=> "search_style", 
  		"remove_responsive"		=> true, 
  		"change_options"		=> array(
										'search_typography'				=>array('remove_responsive' =>true),
										'search_category_typography'	=>array('remove_responsive' =>true),
										'search_button_typography'		=>array('remove_responsive' =>true)
 									)
 		
  	];
   