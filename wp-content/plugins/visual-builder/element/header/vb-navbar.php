<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		navbar Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_navbar_options' ) ) {
add_filter('vb_element_options_vb_header', 'vb_navbar_options');
function vb_navbar_options($global) {
 	 
	$global['navbar'] = 
	[
		'name'					=> 	esc_html__('Navbar 3 Columns','visual-builder'),
		'img'					=>  VISUALBUILDER_DIR.'framework/assets/image/element/header/navbar.png',
 		'column'				=>  array('start' =>'33.331%','center'=>'33.331%','end'=>'33.331%'),
		'type'					=>  'section',
 		'group'				=>__( 'Header', 'visual-builder' ), 
   	]; 
	
 	$option=[]; 
	 /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Layout
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
 
	$option['layout'] =
	[
		"name"					=> __( 'Flex Layout', 'visual-builder' ),
		"type"					=> "radio",
		"preview"				=> true,
   		"group" 				=> __( 'Layout', 'visual-builder' ),
   
 		"options" 				=> array(
									'' 				=>__( 'Normal', 'visual-builder' ),
									'flex' 			=>__( 'Flex', 'visual-builder' ),
									'flex-center' 	=>__( 'Flex Center', 'visual-builder' ),
								),
	 ];	 	
	$option['layout_width'] =
	[
		"name"					=> __( 'Layout Width', 'visual-builder' ),
		"type"					=> "radio",
		"preview"				=> true,
  		"group" 				=> __( 'Layout', 'visual-builder' ),
 		"options" 				=> array(
										""			=> __( 'Content Boxed', 'visual-builder' ),
										"full"			=> __( 'Content Full Width', 'visual-builder' ),
										"fit"					=> __( 'Fit Content', 'visual-builder' ),
								),
	 ];	 
 	

   	$option['width']=
	[
 		"name"					=> __('Content Width','visual-builder'),
		"type"					=> "number",
		"range"					=> true,
		"unit"					=> 'px',
		"max"					=> '1920',
		"group"					=>  __('Layout','visual-builder'),
		"preview"				=> true,
		"or_unfold"				=> array(
										"full"				=> 'layout_width',
								),
    ];  

 			
  	$option['height']= 
	[
		"name"					=> __('Height','visual-builder'),
		"type"					=> "number",
		"unit"					=> 'px',
		"range"					=> true,
		"max"					=> '500',
   		"group"					=>  __('Layout','visual-builder'),
		"preview"				=> true,
 	]; 
	
  	$option['height_element']= 
	[
		"name"					=> __('Elements Height','visual-builder'),
		"type"					=> "number",
		"unit"					=> 'px',
		"range"					=> true,
		"max"					=> '500',
   		"group"					=>  __('Layout','visual-builder'),
		"preview"				=> true,
 	];  
 	    			 
	   
 
	$option['sticky'] =
	[
		"name" 					=> esc_html__( 'Make it Sticky', 'visual-builder' ),
 		"type" 					=> "radio",
   		"group"					=>  __('Layout','visual-builder'),
		"preview"					=> true,
 		"options"				=>	array(   
										"" 			=>esc_html__( 'Disable', 'visual-builder' ),
										"top" 		=>esc_html__( 'Top', 'visual-builder' ),
										"bottom" 		=>esc_html__( 'Bottom', 'visual-builder' ),
 									),
  	];	 
	   
	   
 			
  	$option['sticky_height']= 
	[
		"name"					=> __('Sticky Height','visual-builder'),
		"type"					=> "number",
		"unit"					=> 'px',
		"range"					=> true,
		"or_fold"			=> 'sticky',
		
		"max"					=> '25',
   		"group"					=>  __('Layout','visual-builder'),
		"preview"				=> true,
 	]; 
	
  	$option['sticky_height_element']= 
	[
		"name"					=> __('Sticky Elements Height','visual-builder'),
		"type"					=> "number",
		"unit"					=> 'px',
		"range"					=> true,
		"max"					=> '25',
		"or_fold"			=> 'sticky',
		
   		"group"					=>  __('Layout','visual-builder'),
		"preview"				=> true,
 	];  
 	    
	 /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Navbar Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
	$option['element_background_heading']= 
	[
		"name"					=>  __('Background','visual-builder'),
		"type"					=> "heading",
   		"group"					=>  __('Navbar Style','visual-builder'),
   	];	
		
 
 
	$option['element_background']=[
		"name"					=> __('Background','visual-builder'),
		"type"					=> "multi_control",
		"preview"				=>true,
   		"group"					=>  __('Navbar Style','visual-builder'),
		"full_width"			=>true,
 		"options"				=>  'background_mini',						
	];
   
	 
	$option['element_border_heading']= 
	[
		"name"					=>  __('Border','visual-builder'),
		"type"					=> "heading",
    	"group"					=>  __('Navbar Style','visual-builder'),
   	];	
 
	
 	
 	
	$option['element_border']= [
			"name"					=> __('Border','visual-builder'),
			"type"					=> "popover",
			"preview"				=>true,
			"full_width" 	 		=>true,
			"number_set"				=> true,
			
			"options"				=>  'border',	
   			"group"					=>  __('Navbar Style','visual-builder'),
	]; 	
	   
	$option['element_shadow']=[
			"name"					=> __('Box Shadow','visual-builder'),
			"type"					=> "popover",
			"preview"				=> true,
			"full_width" 		 	=> true,
			"options"				=>  'shadow',	
			"number_set"				=> true,
			
   			"group"					=>  __('Navbar Style','visual-builder'),
	]; 	
	
	
 
 
    
  	$option['element_radius']=
	[
		"name"					=> __('Border Radius','visual-builder'),
  		"type"					=> "multi_options",
		"preview"		 		=> true,
		"side_full_width"		=> true,
		"name_bottom"			=> true,
		"flex"			 		=> true,
 		"options"				=> 'radius',
			"number_set"				=> true,
   		"group"					=>  __('Navbar Style','visual-builder'),
	]; 	 
	  
	 /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Navbar Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/	
 	$option['nav_primary_background']= 
	[
		"name"					=> __('Primary Background','visual-builder'),
		"type"					=> "gradient_color" ,
		"preview"		 		=>true,
   		"group"					=>  __('Elements Style','visual-builder'),
		
 	 
	];			
		
	$option['nav_primary_color']=
	[
		"name"					=> __('Primary Color','visual-builder'),
		"type"					=> "color",
		"preview"				=> true,
   		"group"					=>  __('Elements Style','visual-builder'),
 	]; 
	
 
  	$option['nav_style_hover']=
	[
 		"type"					=> "hover",
		"preview"				=> 	true,
   		"group"					=>  __('Elements Style','visual-builder'),
 		"options"				=>  array( 
										'normal'	=> __('Normal','visual-builder'),		
										'hover'		=> __('Hover','visual-builder'),		
  								),	
	];				
 	
  	foreach (vb_hover_array() as $id =>$hover) {
		$option['nav_item_'.$id.'background']= 
		[
			"name"					=> __('Item Box Background','visual-builder'),
			"type"					=> "gradient_color" ,
   			"group"					=>  __('Elements Style','visual-builder'),
			"preview"				=>true,
			"or_fold"				=> array($hover	=> 'nav_style_hover'),
	  
		];	
 		
		$option['nav_icon_box_'.$id.'background']= 
		[
			"name"					=> __('Icon Box Background','visual-builder'),
			"type"					=> "gradient_color" ,
   			"group"					=>  __('Elements Style','visual-builder'),
			"preview"				=>true,
			"or_fold"				=> array($hover	=> 'nav_style_hover'),
	  
		];	
		$option['nav_icon_'.$id.'color']=
		[
			"name"					=> __('Icon Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
   			"group"					=>  __('Elements Style','visual-builder'),
 			"or_fold"				=> array($hover				=> 'nav_style_hover') ,
		]; 
				
		$option['nav_label_'.$id.'color']=
		[
			"name"					=> __('Label Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
   			"group"					=>  __('Elements Style','visual-builder'),
			"or_fold"				=> array($hover => 'nav_style_hover') ,
		]; 
		  
		$option['nav_description_'.$id.'color']=
		[
			"name"					=> __('Description Color','visual-builder'),
			"type"					=> "color",
			"preview"				=> true,
   			"group"					=>  __('Elements Style','visual-builder'),
			"or_fold"				=> array($hover => 'nav_style_hover') ,
		]; 
		
		 
	}
 

 	$option['nav_icon_size']=
	[
		"name"					=>  __('Icon Size','visual-builder'),
		"type"					=> "size",
		"unit"					=> [''=>'px','em'=>'em' ],
		"range"					=> true,
		"max"					=> 200,
		"range_em"				=> true,
		"max_em"				=>  10,
		"step_em"				=>  0.1,
   		"group"			=>  __('Elements Style','visual-builder'),
		
 		"preview"				=> true,
	];	
	$option['nav_label_typography']=
	 [
		"name"				=> __('Label Typography','visual-builder'),
   		"type"				=> "popover",
  		"preview"			=> true,
  		"side_full_width"		=> true,
   		"group"			=>  __('Elements Style','visual-builder'),
  		"options"			=> 'typography',
  		"remove_responsive"	 => true,
  		"remove_options"	=> array('line_height'),
 
  	];	
	
	

	$option['nav_description_typography']=
	 [
		"name"				=> __('Description Typography','visual-builder'),
   		"type"				=> "popover",
  		"preview"			=> true,
  		"side_full_width"		=> true,
   		"group"				=>  __('Elements Style','visual-builder'),
  		"options"			=> 'typography',
  		"remove_responsive"	 => true,
  		"remove_options"	=> array('line_height'),
 
  	];	

	$option['nav_pointer_size']=
	[
		"name"					=> __('Pointer Size','visual-builder'),
		"type"					=> "size",
 		"unit"					=> [''=>'px','em'=>'em','%'=>'%' ],
 		"range"					=>  true,
 		"max"					=>  100,
 		"range_em"				=>  true,
 		"max_em"				=>  10,
 		"step_em"				=>  0.1,
 		"range_%"				=>  true,
 		"max_%"					=>  200,
 		"step_%"				=>  1,
 		"preview"				=> true,
   		"group"					=>  __('Elements Style','visual-builder'),
  	];	
	
	 
	
	  					
 	$global['navbar']['options']=$option;
     return $global;
} 
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		navbar Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_navbar_config' ) ) {
add_filter('vb_element_navbar', 'vb_navbar_config');
function  vb_navbar_config( $args=array() ) {
	extract(vb_extract($args));
	
 
	$args_start= $args;
	$args_start['element']=!empty($args['element']['start']['element']) ?$args['element']['start']['element']:'';
  	
	
	$args_center= $args;
	$args_center['element']=!empty($args['element']['center']['element']) ?$args['element']['center']['element']:'';
	
	$args_end= $args;
	$args_end['element']=!empty($args['element']['end']['element']) ?$args['element']['end']['element']:'';
	
	
	?>
    <div class="vb-middle-navbar">
  	<div class="vb-container vb-column-start <?php echo esc_attr($container_class.' '.$column_class);?>">
  		<?php vb_config_list($args_start);?>
	</div>
    
   	<div class="vb-container  vb-column-center <?php echo esc_attr($container_class.' '.$column_class);?> ">
    		<?php vb_config_list($args_center);?>
  
 	</div>
    
	<div class="vb-container vb-column-end <?php echo esc_attr($container_class.' '.$column_class);?>">
     	 <?php vb_config_list($args_end);?>
 
 	</div>
 	</div>
   
 <?php
	
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		navbar Class
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_navbar_class' ) ) {
add_filter('vb_element_class_navbar', 'vb_navbar_class');
function  vb_navbar_class( $args=array() ) {
	extract(vb_extract($args));
  	$layout=vb_empty($data,'layout')?' vb-navbar-'.$data['layout']:'';	
  	$content_width_calss=vb_empty($data,'layout_width')?' vb-navbar-width-'.$data['layout_width']:'';	
  	$content_height_calss=vb_empty($data,'layout_height')?' vb-navbar-height-custom':'';	
  	$sticky=vb_empty($data,'sticky')?' vb-sticky-'.$data['sticky']:'';	
  	$class = array(
	
		$sticky,
  		$layout,
  		$content_width_calss,
 		$content_height_calss,
		vb_element_items_class($data),
	); 
	return $class;
}
}
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		navbar Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_navbar_css' ) ) {
add_filter('vb_element_css_navbar', 'vb_navbar_css');
function  vb_navbar_css( $args=array() ) {
	extract(vb_extract($args));
	$css='';
	 $item_css='';
	 $tablet_item_css='';
	 $mobile_item_css='';
	$wrapper=$wrapper.' .vb-el-'.$key;
	if(empty($responsive)){
		$item_css.=vb_var_unit('--vb-nav-wt',$data,'width','px');
		$item_css.=vb_var_unit('--vb-nav-ht',$data,'height','px');
		$item_css.=vb_var_unit('--vb-nav-el-ht',$data,'height_element','px');
		
		
		if(vb_empty($data,'sticky')){
			$item_css.=vb_var_unit('--vb-sticky-ht',$data,'sticky_height','px');
			$item_css.=vb_var_unit('--vb-sticky-el-ht',$data,'sticky_height_element','px');		
		}
		$css.=vb_item_css($wrapper,$item_css);
 		$css.=vb_item_css($wrapper.'',vb_menu_style_css('--vb-nav',$data,'nav'));		
	}
	return $css;
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		navbar JS
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_navbar_style' ) ) {
 add_filter('vb_element_style_navbar_style', 'vb_navbar_style');
 function  vb_navbar_style( $args=array() ) {
	extract(vb_extract($args));
	$style=array();
 	$style=vb_style_fontfamily($style,$data,'nav_label_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'nav_description_typography','font_family');
  			
   	return $style;
} 
}
 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		navbar JS
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_preview_navbar' ) ) {
add_action('vb_preview_element','vb_preview_navbar');
function vb_preview_navbar() {
	?>
	<script type="text/javascript" >
 	jQuery(document).ready(function($) {
	
		vb_preview_element['navbar'] =  function($object_args){
			var $args =Object.assign({}, $object_args);
 			var $args_start= $args;
			$args_start.element=$args.element && $args.element.start && $args.element.start.element ? $args.element.start.element:{};
  	
		var html=' <div class="vb-middle-navbar">';
 			html +='<div class="vb-container vb-column-start  vb_container_preview  vb_column_preview">';
    		html+=jQuery().vb_config_list($args_start);
			html+='</div>';
		 	html +='<div class="vb-container vb-column-center  vb_container_preview  vb_column_preview">';
   			html+='</div>';
		 	html +='<div class="vb-container vb-column-end  vb_container_preview  vb_column_preview">';
  			html+='</div>';
  			html+='</div>';
 			
			return html; 
		}; 
		
		vb_preview_element_css['navbar'] = function($args){
			var $key =$args.key;
			var $wrapper =$args.wrapper;
			var $data =$args.data;
			var $responsive =$args.responsive;
  			$wrapper=$wrapper+' .vb-el-'+$key;
 			var $css='';
 			var $item_css='';
			if($responsive===''){
				$item_css+=vb_var_unit('--vb-nav-wt',$data,'width','px');
				$item_css+=vb_var_unit('--vb-nav-ht',$data,'height','px');
				$item_css+=vb_var_unit('--vb-nav-el-ht',$data,'height_element','px');
				if(vb_empty($data,'sticky')){
					$item_css+=vb_var_unit('--vb-sticky-ht',$data,'sticky_height','px');
					$item_css+=vb_var_unit('--vb-sticky-el-ht',$data,'sticky_height_element','px');		
				}
				$css+=vb_item_css($wrapper,$item_css);
 				$css+=vb_item_css($wrapper+'',vb_menu_style_css('--vb-nav',$data,'nav'));		
				
			}
			   
			return vb_isset($css);  
		};
		
 
		vb_preview_element_style['navbar'] = function($args){
			var $key =$args.key;
 			var $data =$args.data;
  			var $style = {};
			$style=vb_style_fontfamily($style,$data,'nav_label_typography','font_family');
			$style=vb_style_fontfamily($style,$data,'nav_description_typography','font_family');
    	
			return vb_isset($style);

 		
		};
	  
		vb_preview_element_js['navbar'] = function($args){
			var $key =$args.key;
			var $wrapper=$args.wrapper.find('.vb-el-'+$key+'');
  			var $data =$args.data;
 			$wrapper.vb_add_class(
 				$data,
				'layout_width',
				'vb-navbar-width-{{VALUE}}',
				'vb-navbar-width-full vb-navbar-width-fit'
  			);
			
			$wrapper.vb_add_class(
				$data,
				'layout',
				'vb-navbar-{{VALUE}}',
				'vb-navbar-flex vb-navbar-flex-center'
  			);
			$wrapper.vb_add_class(
				$data,
				'sticky',
				'vb-sticky-{{VALUE}}',
				' vb-sticky-top vb-sticky-bottom'
  			);
			
			
 
		 
     	};
	});
	</script>
	<?php
}
}
 
 
 