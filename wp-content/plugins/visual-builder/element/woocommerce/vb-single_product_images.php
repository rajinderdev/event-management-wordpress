<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Image Slider Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_single_product_images_options' ) ) {
//add_filter('vb_element_options_vb_single_product', 'vb_single_product_images_options');
function vb_single_product_images_options($global) {
 	
	
	$global['single_product_images'] = 
	[
		'name'					=> 	esc_html__('Product Images','visual-builder'),
 		'img'					=>  VISUALBUILDER_DIR.'framework/assets/image/element/single_product_images.png',
 		'type'					=>  'element',
		'group'					=>__( 'Single Product', 'visual-builder' ), 
   	]; 
 	$option=[];
	$option['template']=
	[
 		"name"					=>  __('Template','visual-builder'),
  		"type"					=> "radio",
		"options"				=> array(
										""   	=>  __('Visual Builder','visual-builder'),
										"default"   	=>  __('Default','visual-builder'),
 									)
	];	 
 
   	$option['image']=
	[
		"name"					=> __('Preview Images','visual-builder'),
   		"type"					=> "gallery",
   		"side_full_width"		=> "100%",
		"or_unfold"				=> 'template',
   		"default"				 => array(
										'g'.wp_rand(100000000, 999999999)	=>   VISUALBUILDER_DIR.'assets/image/image.jpg',
										'g'.wp_rand(100000000, 999999999)	=>   VISUALBUILDER_DIR.'assets/image/image.jpg',
										'g'.wp_rand(100000000, 999999999)	=>   VISUALBUILDER_DIR.'assets/image/image.jpg',
										'g'.wp_rand(100000000, 999999999)	=>   VISUALBUILDER_DIR.'assets/image/image.jpg',
										'g'.wp_rand(100000000, 999999999)	=>   VISUALBUILDER_DIR.'assets/image/image.jpg'
 									),	
									
   	];
   	$option['fallback_image']=
	[
		"name"					=> __('Fallback Featured Image','visual-builder'),
   		"type"					=> "image",
		"or_unfold"				=> 'template',
   	];	
	
 	$option['image_size']=
	[
		"name"					=> __('Image Size','visual-builder'),
   		"type"					=> "select",
   		"options"				=> "image_size",
		"or_unfold"				=> 'template',
  	];
		
 
 		
 
 	$option['link_to']=
	[
		"name"					=> __('Link','visual-builder'),
   		"type"					=> "radio",
   		"default"				=> "",
   		"preview"				=> true,
		"or_unfold"				=> 'template',
     	"options"				=> array(
										""			=> __('None','visual-builder'),
										"media"		=> __('Media File','visual-builder'),
 		),
 	];
	
	$option['lightbox']=
	[
		"name"					=> __('Lightbox','visual-builder'),
    	"type"					=> "switcher",
   		"or_fold"					=> array("media"=>'link_to'),
		
 	];
		
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Light Box Button
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
 
	
	$option['lightbox_button']=
	[
		"name"				=> __('Lightbox Button','visual-builder'),
    	"type"				=> "radio",
    	"separator"			=> "before",
		'name_bold'			=> true,
		'default'			=> 'show',
		"or_unfold"				=> 'template',
		'options'			=> array(
								'show'=> __('Show','visual-builder'),
								'hide'=> __('Hide','visual-builder'),
								),
 	];
	
	$option['lightbox_button_icon']=
	[
		"name"				=> __('Custom Lightbox Button Icon' ,'visual-builder'),
    	"type"				=> "icon",
 		'or_fold'			=> array('show'=>'lightbox_button'),
  	];
		
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 															Zoom
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
	$option['zoomove']=
	[
		"name"				=> __('Zoom and Move','visual-builder'),
    	"type"				=> "radio",
    	"separator"			=> "before",
		'name_bold'			=> true,
		'default'			=> 'show',
		"or_unfold"				=> 'template',
		'options'			=> array(
								'show'=> __('Show','visual-builder'),
								'hide'=> __('Hide','visual-builder'),
								),
 	];
	
		
	$option['zoomove_size']=
	[
		"name"				=> __('Zoom and Move Size','visual-builder'),
    	"type"				=> "number",
  		'or_fold'			=> array('show'=>'zoomove'),
  		'placeholder'		=> '2',
	 
 	];
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Featured Type
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
	
	$option['sale_type']=
	[
		'name'			=> __('Sale Badge','visual-builder'),
		'type'			=> 'radio',
		'default'		=> '',
		'none'			=> 'hide',
		'separator'		=> 'before',
		"or_unfold"				=> 'template',
		'name_bold'		=> true,
		'options'		=> array(
							''				=> __('Default','visual-builder'),
							'percentage'	=> __('Percentage','visual-builder'),
							'text'			=> __('Custom Text','visual-builder'),
 							'hide'			=> __('Hide','visual-builder'),
 						),
				
	];	
	 
		
	$option['sale_text']=
	[
		"name"					=> __('Custom "Sale" Text','visual-builder'),
		"type"					=> "text",
		"or_fold"					=> array('text'=>'sale_type'),
		'input_width'			=> '100%',
		"or_unfold"				=> 'template',
		"placeholder"			=> vb_translate_default('sale'),
	];	
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Featured Type
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
	
	$option['featured_type']=
	[
		'name'			=> __('Featured Badge','visual-builder'),
		'type'			=> 'radio',
		'default'		=>  '',
		'none'			=> 'hide',
		'separator'		=> 'before',
		"or_unfold"				=> 'template',
		
		'name_bold'		=> true,
		'options'		=> array(
								''=> __('Default','visual-builder'),
								'text'=> __('Show / Custom Text','visual-builder'),
								'hide'=> __('Hide','visual-builder'),
							),
								
	];	
		

	$option['featured_text']=
	[
		"name"					=> __('Custom "Featured" Text','visual-builder'),
		"type"					=> "text",
		"or_fold"					=> array('text'=>'featured_type'),
		'input_width'			=> '100%',
		"placeholder"			=> vb_translate_default('featured'),
	];			
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Layout
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
	$option['tab_group'][__('Layout','visual-builder')]=
	[
		"or_unfold"		=> 'template',
 	];
 	 
	$option['layout']=
	[ 
		"name"					=> __('Layout','visual-builder'),
 		"id"					=> "layout",
 		"default"				=>  'horizontal', 
		"type"					=> "radio_image",
		"column_500"			=> "3",
		"column_width_700"		=> "70px",
		"column_width"			=> "100px",
		
 		"group"					=>__('Layout','visual-builder'),
   		"options"				=>  array( 
										"normal"				=>  VISUALBUILDER_DIR.'framework/assets/image/slider_normal.png',
										"horizontal"			=>  VISUALBUILDER_DIR.'framework/assets/image/slider_horizontal.png',
										"vertical"				=> VISUALBUILDER_DIR.'framework/assets/image/slider_vertical.png',
 		),	 						
 		
  	]; 
 
 	foreach (vb_repsonsive_array() as $id =>$responsive) {
 	
	 
  	$option['thumbnail_item'.$id ]=
	[ 
		"name"					=> __('Thumbnail Item','visual-builder'),
 		"id"					=> "thumbnail_item",
 		"group"					=>__('Layout','visual-builder'),
 		"default"				=>  '5', 
  		"or_fold"				=> array( 
										"horizontal" => "layout" ,
										"vertical" => "layout"
		),
 		"responsive"			=>  $responsive,
  		"type"					=> "select",
		"options"				=> array(
										'' 				 => __('Default','visual-builder'),
										'1' 				 => '1',
										'2' 				 => '2',
										'3' 				 => '3',
										'4' 				 => '4',
										'5' 				 => '5',
										'6' 				 => '6',
										'7' 				 => '7',
										'8' 				 => '8',
										'9' 				 => '9',
										'10' 				 => '10',
										'11' 				 => '11',
										'12' 				 => '12',
				),						
		
  		
  	]; 	 
	 
	if(empty($id)){
		unset($option['thumb_item']['options']['']);	
	}
  
	$option['between'.$id]=
	[
			"name"					=> __('Between','visual-builder'),
			"type"					=> "number",
 			"unit"					=> 'px',
			"responsive"			=> $responsive,
			"range"					=> true,
			"max"					=> '100',
 		"group"					=>__('Layout','visual-builder'),
		 
 	];	
		 
	}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Slider
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
	$option['tab_group'][__('Slider','visual-builder')]=
	[
		"or_unfold"		=> 'template',
 	];
	
	$option['slider']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "slider", 
  		"group"					=>  __('Slider','visual-builder'),
   	];	 
	
 
 	$option['arrows']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "arrows", 
		"default" 				=> array(
									"arrows"			 => "1",
									"arrows_visibility"	 => "hover",
 								),
 		"group"					=>  __('Slider','visual-builder'),
   		"remove_options"		=> array('arrows_position','arrows_between'),
 		
  	];	
 	$option['thumbnail_arrows']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "thumbnail_arrows", 
		"default" 				=> array(
									"thumbnail_arrows"			 => "1",
									"thumbnail_arrows_visibility"	 => "hover",
 								),
								
								
 		"group"					=>  __('Slider','visual-builder'),
  		
  	];	
 
 
 
 	$option['pager']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "pager",
		
 		"default" 				=> array(
									"pager"			 => "1",
									"pager_visibility"	 => "hover",
									"pager_position" 	=> "top"
								),	
 		"group"				=>  __('Slider','visual-builder'),
		
   		
  	];
	
 	$option['pager']['change_options']['pager_start']['or_fold']=array('normal'=>"layout");
 	$option['pager']['change_options']['pager_end']['or_fold']=array('normal'=>"layout");
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Slider
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
 	$option['tab_group'][__('Image Style','visual-builder')]=
	 [
		 'or_fold'			=>	array('horizontal' => 'layout' ,'vertical' => 'layout'),
		 
	 ]; 
	$option['image_style']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "image_style", 
   		"group"					=> __('Image Style','visual-builder'),
   		"remove_options"		=>array(
										'image_style_start', 
										'image_style_end', 
										'image_align', 
 										'image_space',
 										'image_width', 				
 										'image_max_width', 				
 										'image_stretch'=>array('options','preview'), 				
 										 
					),			
    	];	

 
 $option['image_style']['change_options']['image_stretch']=	array(
																'options'=>array(
																			'auto' =>__('Auto','visual-builder'),
																			'height' =>__('Height','visual-builder'),
																			'ratio' =>__('Ratio','visual-builder')
																),
										); 
										 
 
	 $option['image_style']['change_options']['image_stretch']['default']='auto'; 
	$option['image_style']['change_options']['image_height']['preview']=''; 
	$option['image_style']['change_options']['image_height_tablet']['preview']=''; 
	$option['image_style']['change_options']['image_height_mobile']['preview']=''; 
	$option['image_style']['change_options']['image_ratio']['preview']=''; 
	$option['image_style']['change_options']['image_ratio_tablet']['preview']=''; 
	$option['image_style']['change_options']['image_ratio_mobile']['preview']=''; 
	
	
	$option['zoomove_background']=
	[
		"name"					=> __('Zoom and Move Background Color','visual-builder'),
   		"type"					=> "color",
		"preview"				=> 	true,
 		'separator'				=> 'before',
   		"group"					=> __('Image Style','visual-builder'),
 		'or_fold'				=> array('show'=>'zoomove'),
     ];	
	 	 
	/********************************************* Thumb ***********************************************/
	$option['tab_group'][__('Thumbnail Style','visual-builder')]=
	 [
		 'or_fold'			=>	array('horizontal' => 'layout' ,'vertical' => 'layout'),
		 
	 ]; 
	 $option['thumbnail_style']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "thumbnail_style", 
   		"group"					=> __('Thumbnail Style','visual-builder'),
   		"remove_options"		=>array(
										'thumbnail_style_start', 
										'thumbnail_style_end', 
	 				
 										 
					),			
    ];	
	 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		lightbox button style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/   
 		
		$option['lightbox_button_style']=
		[
				"name"					=>  __('LightBox Button Style','visual-builder'),
				"type"					=> "total_control",
				"preview"				=> 	true,
				"prefix"				=> 	'lightbox_button_',
				"group"					=>  __('Content Style','visual-builder'),
				"options"				=> "button_height_style", 
				"remove_options"		=> array(
												"lightbox_button_style_heading",
												"lightbox_button_align",
												"lightbox_button_padding",
												"lightbox_button_between",
												"lightbox_button_color",
												"lightbox_button_hover_color",
												"lightbox_button_icon_position",
												"lightbox_button_icon_space",
 									 
											), 
		];	 
					
		$option['lightbox_button_style']['change_options']['lightbox_style_start']['or_unfold']= array('hide'=>'lightbox_style');	
 	 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Sale
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/   
		$option['tab_group'][__('Content Style','visual-builder')]=
		[
			"or_unfold"		=> 'template',
		];
		$option['sale_style']=
		[
				"name"					=>  __('Sale Style','visual-builder'),
				"type"					=> "total_control",
				"preview"				=> 	true,
				"prefix"				=> 	'sale_',
				"group"					=>  __('Content Style','visual-builder'),
				"options"				=> "button_normal_style", 
				"remove_options"		=> array(
												"sale_style_heading",
												"sale_align",
												"sale_between",
												"sale_icon_color",
												"sale_icon_hover_color",
												"sale_icon_position",
												"sale_icon_space",
												"sale_icon_size",
												"sale_shadow",
												"sale_border",
												"sale_hover_shadow",
												"sale_hover_border",
											), 
		];	 
					
		$option['sale_style']['change_options']['sale_style_start']['or_unfold']= array('hide'=>'sale_type');	
 	 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Featured
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/ 
 		$option['featured_style']=
		[
				"name"					=>  __('Featured Style','visual-builder'),
				"type"					=> "total_control",
				"preview"				=> 	true,
				"prefix"				=> 	'featured_',
				"group"					=>  __('Content Style','visual-builder'),
				"options"				=> "button_normal_style", 
				"remove_options"		=> array(
												"featured_style_heading",
												"featured_align",
												"featured_between",
												"featured_icon_color",
												"featured_icon_hover_color",
												"featured_icon_position",
												"featured_icon_space",
												"featured_icon_size",
												"featured_shadow",
												"featured_border",
												"featured_hover_shadow",
												"featured_hover_border",
											), 
		];	 
		$option['featured_style']['change_options']['featured_style_start']['or_unfold']= array('hide'=>'featured_type');	
 	/********************************************* Element ***********************************************/
	$option['element']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "element", 
  	];
	$global['single_product_images']['options']=$option;
     return $global;
} 
}

 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Image Slider Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
 
if( ! function_exists( 'vb_single_product_images_config' ) ) {
add_filter('vb_element_single_product_images', 'vb_single_product_images_config');
function  vb_single_product_images_config( $args=array() ) {
 
	extract(vb_extract($args));
  	$data=is_array($data)?$data:array();
	
	wp_reset_postdata();
	 if(vb_empty($data,'template')==='default'){
		 if(!empty($preview)){
		  $product =vb_get_first_product();
		 }
    		 if(function_exists( 'vb_woocommerce_show_product_images' )) {
 			 woocommerce_show_product_images();
		 }
	 }else{
		 vb_woocommerce_show_product_images($data,$preview);
 	 }
	
	wp_reset_postdata();
     
}
}

 

 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Image Slider Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_single_product_images_css' ) ) {
add_filter('vb_element_css_single_product_images', 'vb_single_product_images_css');
function  vb_single_product_images_css( $args=array() ) {
	extract(vb_extract($args));
 
	$wrapper=$wrapper.' .vb-el-'.$key.'';
 
	$css='';
	$item_css='';  
	$layout=vb_empty($data,'layout','normal');
  	$item_css.=vb_slider_style_css($data,$responsive); 
	$item_css.=vb_image_style_css($data,$responsive); 
	$item_css.=vb_module_style_css($data,$responsive); 
   	if($layout == 'horizontal' || $layout == 'vertical-start' || $layout == 'vertical-end' ){
  		$item_css.=vb_thumbnail_style_css($data,$responsive); 

  	}  
	$item_css.=vb_style_css('--vb-lbox-btn',$data,'lightbox_button',$responsive); 
	$item_css.=vb_style_css('--vb-sale',$data,'sale',$responsive); 
	$item_css.=vb_style_css('--vb-featured',$data,'featured',$responsive); 
 	$css.=vb_item_css($wrapper,$item_css);
 	if(vb_empty($data,'template')!=='default'){
		return $css;
	}else{
		return array();
	}
} 
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Single product add_to_cart Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_single_product_images_style' ) ) {
add_filter('vb_element_style_single_product_images', 'vb_single_product_images_style');
function  vb_single_product_images_style( $args=array() ) {
	extract(vb_extract($args));
  	$style=array();
 	$style=vb_icon_fontfamily($style,$data,'lightbox_button_icon');
 	$style=vb_style_fontfamily($style,$data,'sale_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'featured_typography','font_family');
 		 
	if(vb_empty($data,'template')!=='default'){
		return $style;
	}else{
		return array();
	}
	
} 
}
  /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Preview Image Slider
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_preview_single_product_images' ) ) {

//add_action('vb_preview_element','vb_preview_single_product_images');
function  vb_preview_single_product_images() {
	?>
	<script type="text/javascript" > 
 	jQuery(document).ready(function($) {
		vb_preview_element_css['single_product_images'] = function($object_args){
			var $args =Object.assign({}, $object_args);

			var $key =$args.key;
			var $wrapper =$args.wrapper+' .vb-el-'+$key;
			var $data =$args.data;
			var $responsive =$args.responsive;
			
 			var $css='';
			var $item_css='';
			var $layout=vb_isset($data,'layout');

			$item_css+= vb_slider_style_css($data,$responsive); 
   			$item_css+=vb_module_style_css($data,$responsive); 
			$item_css+=vb_image_style_css($data,$responsive); 
 			 
 			if($layout == 'horizontal' || $layout == 'vertical' ){
				$item_css+=vb_thumbnail_style_css($data,$responsive); 

			} 
			$item_css+=vb_style_css('--vb-lbox-btn',$data,'lightbox_button',$responsive); 
			$item_css+=vb_style_css('--vb-sale',$data,'sale',$responsive); 
			$item_css+=vb_style_css('--vb-featured',$data,'featured',$responsive); 
 			$css+=vb_item_css($wrapper,$item_css);
 		 
  			if(vb_empty($data,'template')!=='default'){
				return vb_isset($css);
			}else{
				return {};
			}
		
		};
		 
			 
		vb_preview_element_style['single_product_images'] = function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
 			var $data =$args.data;
 			var $style = {};
			$style=vb_icon_fontfamily($style,$data,'lightbox_button_icon');
			$style=vb_style_fontfamily($style,$data,'sale_typography','font_family');
			$style=vb_style_fontfamily($style,$data,'featured_typography','font_family');
			
 			if(vb_empty($data,'template')!=='default'){
				return vb_isset($style);
			}else{
				return {};
			}
  		};
 	   
	 }); 
 
	</script>
	<?php
 
}
 
}