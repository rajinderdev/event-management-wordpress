<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Blog Comments Avatar Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
 	$option['tab_group'][__('Comments Style','visual-builder')]=
	[
		"or_unfold"		=> 'template',
 	];
 	 
	$option['comment_style_start']=
	[
		"name"					=> __('Comment Style','visual-builder'),
		"type"					=> "according_start",
		"group"					=> __('Comments Style','visual-builder') ,
   	];
	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
	$option['comment_between'.$id]=
	[
			"name"					=> __('Between','visual-builder'),
			"type"					=> "number",
			"preview"				=> true,
			"unit"					=> 'px',
			"responsive"			=> $responsive,
 			"range"					=> true,
			"max"					=> '100',
		"group"					=> __('Comments Style','visual-builder') ,
			
 	];	
	$option['comment_padding'.$id]=
		[
			"name"					=> __('Padding','visual-builder'),
			"type"					=> "multi_options" ,
			"preview"				=>true,
			"side_full_width"		=>true,
			"name_bottom"		 	=>true,
			"flex"		 			=>true,
			"number_set"			=>true,
			"responsive"			=> $responsive,
 			"options"				=> 'padding' ,
		"group"					=> __('Comments Style','visual-builder') ,
			
		]; 	 
	}	
	
	
	
	$option['comment_background']=
	[
			"name"					=> __('Background Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
		"group"					=> __('Comments Style','visual-builder') ,
			
 	]; 
	
	$option['comment_reply_background']=
	[
			"name"					=> __('Reply Background Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
			"group"					=> __('Comments Style','visual-builder') ,
		
 	]; 
	
 	$option['comment_border']= 
	[
		"name"					=> __('Border','visual-builder'),
  		"type"					=> "popover",
		"preview"				=>true,
		"side_full_width" 	 	=>true,
		"number_set"			=>true,
 		"options"				=>  'border',
		"group"					=> __('Comments Style','visual-builder') ,
								
	]; 	
 
	
	$option['comment_shadow']=
	[
		"name"					=> __('Box Shadow','visual-builder'),
  		"type"					=> "popover",
		"preview"		 		=>true,
		"side_full_width" 	 	=>true,
		"number_set"			=>true,
 		"options"				=>  'shadow',
		"group"					=> __('Comments Style','visual-builder') ,
								
	]; 	
 
  	$option['comment_radius']= 
	[
		"name"					=> __('Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"				 =>true,
		"side_full_width"		 =>true,
		"name_bottom"		 	=>true,
		"flex"		 			=>true,
		"number_set"				=>true,
		"options"				=>  'radius',
		"group"					=> __('Comments Style','visual-builder') ,
								
	]; 	
 
	
 
	$option['comment_style_end']=
	[
		"name"					=> __('Comment Style','visual-builder'),
		"type"					=> "according_end",
		"group"					=> __('Comments Style','visual-builder') ,
   	];
 	
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Avatar Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	

 
	$option['avatar_style']=
	[
		"name"					=> __('Author Image Style','visual-builder') ,
   		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "avatar_style", 
		"group"					=> __('Comments Style','visual-builder') ,
  	];		
 
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Avatar Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	$option['comment_content_start']=
	[
		"name"					=> __('Content Style','visual-builder'),
		"type"					=> "according_start",
		"group"					=> __('Comments Style','visual-builder') ,
   	];
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Author  
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	$option['author_color']= array( 
		"name"					=> __('Author Name Color','visual-builder'),
   		"type"					=> "color",
  		"preview"				=> true,
		"group"					=> __('Comments Style','visual-builder') ,
	); 
	 
 
	$option['author_typography']=
	[
		"name"					=> __('Author Name Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
		"options"				=> 'typography',
 		"group"					=> __('Comments Style','visual-builder') ,
   	];		
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Date  
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
 	$option['date_space'.$id]=
	[
		"name"					=> __('Date Space','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
 		"range"					=>  true,
 		"max"					=>  '100',
 		"range_em"				=>  true,
 		"max_em"				=> '10',
 		"step_em"				=> '0.1',
 		"range_%"				=>  true,
 		"max_%"					=>  '200',
 		"step_%"				=>  '1',
 		"separator"				=>  'before',
   		"responsive"			=> $responsive,
		"preview"				=> true,
  		"group"					=> __('Comments Style','visual-builder') ,
		
  	];	
  	}	
 	
	$option['date_color']= array( 
		"name"					=> __('Date Color','visual-builder'),
   		"type"					=> "color",
  		"preview"				=> true,
  		"group"					=> __('Comments Style','visual-builder') ,
	); 
	
	
	$option['date_typography']=
	[
		"name"					=> __('Date Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
		"options"				=> 'typography',
 		"group"					=> __('Comments Style','visual-builder') ,
   	];	  
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Rating  
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	if(!empty($rating)){
	foreach (vb_repsonsive_array() as $id =>$responsive) {
	$option['rating_star_size'.$id]=
	[
		"name"					=> __('Rating Size','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em'  ],
 		"range"					=>  true,
 		"max"					=>  '100',
 		"range_em"				=>  true,
 		"max_em"				=> '10',
 		"step_em"				=> '0.1',
 		"range_%"				=>  true,
 		"max_%"					=>  '200',
 		"step_%"				=>  '1',
 		"separator"				=>  'before',
   		"responsive"			=> $responsive,
		"preview"				=> true,
  		"group"					=> __('Comments Style','visual-builder') ,
   	];	
  	}	
	
	$option['rating_star_color']= 
	[
		"name"					=> __('Rating Star Color','visual-builder'),
		"type"					=> "color",
		"preview"				=> true,
  		"group"					=> __('Comments Style','visual-builder') ,
 	]; 
	$option['rating_star_empty_color']=
	[
		"name"					=> __('Rating Empty Star Color','visual-builder'),
   		"type"					=> "color",
  		"preview"				=> true,
  		"group"					=> __('Comments Style','visual-builder') ,
	];	 
	}
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Comment Content  
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
 	$option['comment_space'.$id]=
	[
		"name"					=> __('Comment Content Space','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
 		"range"					=>  true,
 		"max"					=>  '100',
 		"range_em"				=>  true,
 		"max_em"				=> '10',
 		"step_em"				=> '0.1',
 		"range_%"				=>  true,
 		"max_%"					=>  '200',
 		"step_%"				=>  '1',
   		"responsive"			=> $responsive,
		"preview"				=> true,
 		"separator"				=>  'before',
		
  		"group"					=> __('Comments Style','visual-builder') ,
  	];	
  	}	
 	
 

	$option['comment_color']= array( 
		"name"					=> __('Comment Content Color','visual-builder'),
   		"type"					=> "color",
  		"preview"				=> true,
   		"group"					=> __('Comments Style','visual-builder') ,
	); 
	
	
	$option['comment_typography']=
	[
		"name"					=> __('Comment Content Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"			=> true,
   		"options"				=> 'typography',
 		"group"					=> __('Comments Style','visual-builder') ,
   	];	
		 
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Reply Content  
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	foreach (vb_repsonsive_array() as $id =>$responsive) {
 	$option['reply_space'.$id]=
	[
		"name"					=> __('Reply Space','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
 		"range"					=>  true,
 		"max"					=>  '100',
 		"range_em"				=>  true,
 		"max_em"				=> '10',
 		"step_em"				=> '0.1',
 		"range_%"				=>  true,
 		"max_%"					=>  '200',
 		"step_%"				=>  '1',
   		"responsive"			=> $responsive,
		"preview"				=> true,
 		"separator"				=>  'before',
		
  		"group"					=> __('Comments Style','visual-builder') ,
  	];	
  	}	
 
	$option['reply_color']= array( 
		"name"					=> __('Reply Color','visual-builder'),
   		"type"					=> "color",
  		"preview"				=> true,
  		"group"					=> __('Comments Style','visual-builder') ,
	); 
	
	
	$option['reply_typography']=
	[
		"name"					=> __('Reply Typography','visual-builder'),
   		"type"					=> "popover",
  		"preview"				=> true,
  		"side_full_width"		=> true,
   		"options"				=> 'typography',
 		"group"					=> __('Comments Style','visual-builder') ,
   	];	
		 
	
	$option['comment_content_end']= array( 
    		"type"					=> "according_end",
  			"preview"				=> true,
			"group"					=> __('Comments Style','visual-builder') ,
	); 
  	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Pagenation Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
 	$option['pagination_style']=
	[
		"name"					=>  __('Pagination Style','visual-builder'),
		"type"					=> "total_control",
		"preview"				=> 	true,
		"prefix"				=> 	'pagination_',
		"group"					=> __('Comments Style','visual-builder') ,
		"options"				=> "button_height_style", 
		"remove_options"		=> array(
									'pagination_style_heading',
									'pagination_icon_hover_color',
									'pagination_icon_size',
 									'pagination_icon_space',
									'pagination_icon_position'
									), 
		 
	];	 