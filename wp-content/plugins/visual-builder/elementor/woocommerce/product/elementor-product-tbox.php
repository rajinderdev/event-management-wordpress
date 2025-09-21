<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
														Elementor Product Title Box
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$elementor=[];
	$elementor['tbox_start']= 
	[
		"label"					=>  __('Title Box','visual-builder'),
		"type"					=> "section_start",
   	];
 
	$elementor['tbox_text']= 
	[
		"label"					=> __('Title Box Text','visual-builder'),
		"type"					=> "text",
 		"default"				=> $tbox_text ,
		"label_block"			=> true ,
	];
	
	$elementor['tbox_tag']= 
	[
		"label"					=> __('Title Box HTML Tag','visual-builder'),
		"type"					=> "select",
		"options"				=> vb_html_tag_options([],'elementor'),
	];	 
 	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	 
																	Product Tab
	 
	*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	if(!empty($tab)){
		$elementor['tab']= 
		[
			"label"					=> __('Show Tabs','visual-builder'),
			"type"					=> "switcher",
			"default"				=> '' ,
			"separator"				=> "before",
			"name_bold"				=> true ,
		];
		
		$elementor['tab_all_text']= 
		[
			"label"					=> __('Tab All Text','visual-builder'),
			"type"					=> "text",
			"default"				=> '' ,
			"separator"				=> "before",
			"name_bold"				=> true ,
			'placeholder'		=>vb_translate_default('all'),		
			'condition'				=>['tab'=> 'yes'],
		]; 
		
		$tab=[];
		$tab['tab_text']= 
		[
			"label"					=> __('Title Tab','visual-builder'),
			"type"					=> "text",
			'default'				=> vb_translate_default('tab'),
		]; 
		
		$tab['category']=
		[
			'label'					=> __('Category','visual-builder'),
			'type'					=> 'select',
			'options'				=>  vb_product_category_options([],'elementor'),
					
		];
			
		$tab['brand']=
		[
			'label'					=> __('Brands','visual-builder'),
			'type'					=> 'select',
			'options'				=>  vb_product_brand_options([],'elementor'),
					
		]; 
		
		$tab['date']=
		[
			'label'				=> __('Date','visual-builder'),
			'type'				=> 'select',
			'options'			=>   vb_blog_date_options([],'elementor'),
				
		];
		
		$tab['orderby']=
		[
			'label'				=> __('Orderby','visual-builder'),
			'type'				=> 'select',
			'options'			=>  vb_product_orderby_options([],'elementor'),
				
		];
		 
		$tab['order']=
		[
			'label'				=> __('Order','visual-builder'),
			'type'				=> 'select',
			'options'			=> vb_blog_order_options([],'elementor'),
					
		];
		   
		   
		$elementor['tabs']=
		[
			'label'				=> __('Add tabs','visual-builder'),
			'type'				=> 'list',
			'condition'			=> ['tab'=> 'yes'],
			'options'			=> $tab,
			'title_field' 		=> '{{{ tab_text }}}',		
		];
			
	}
				 
	/*****************************************************************************************************************************************************
	******************************************************************************************************************************************************
	 
																	View All
	 
	*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	if(!empty($view_all)){
	 
		$elementor['view_all']= 
		[
			"label"					=>  __('Show View All','visual-builder'),
			"type"					=> "switcher",
			"default"				=> '' ,
			"separator"				=> "before",
			"name_bold"				=> true ,
		]; 
	  
 		$elementor['view_all_text']= 
		[
			"label"					=>  __('View all Text','visual-builder'),
			"type"					=> "text",
			'placeholder'			=>  vb_translate_default('view_all'),
			'condition'				=>['view_all'=> 'yes'],
		]; 
	   
		$elementor['view_all_link']= 
		[
			"label"					=>  __('View all Custom Link','visual-builder'),
			"type"					=> "url",
			'condition'				=> ['view_all'=> 'yes'],
		]; 
		 
	}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
														Elementor Product Title Box End
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
	$elementor['tbox_end']= 
	[
 		"type"					=> "section_end",
   	];
	
	vb_element_builder( $this,$elementor);
	