<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Call Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_text_options' ) ) {
add_filter('vb_element_options_vb_header', 'vb_nav_text_options');
function vb_nav_text_options($global) {
 	 
	$global['nav_text'] = 
	[
		'name'					=> 	esc_html__('Nav Text','visual-builder'),
		'img'					=>  VISUALBUILDER_DIR.'framework/assets/image/element/header/nav_text.png',
 		'type'					=>  'element',
 		'group'					=>__( 'Header', 'visual-builder' ), 
   	]; 
 
 
	 /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			General
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	
	
	
  	$option['icon_type']=
	[
		"name"					=> __('Icon Type','visual-builder'),
  		"default"				=>  vb_header_default('text_icon_type'),
  		"type"					=> "radio",
     	"options"				=> array(
 										"none" 			=> __('None','visual-builder'),
 										"icon"			=> __('Icon','visual-builder'),
  									),
   	];
  
 
 	$option['icon']=
	[
		"name"					=> __('Icon','visual-builder'),
   		"type"					=> "icon",
    		"or_fold"				=>  array("icon"  => "icon_type"),
    	];
	
  
	 
  
  	$option['label_type']=
	[
		"name"					=> __('Label','visual-builder'),
   		"type"					=> "radio",
  		"default"				=>  vb_header_default('text_label_type'),
		
     	"options"				=> array(
 										"hide" 				=> __('Hide','visual-builder'),
 										"text" 				=> __('Text','visual-builder'),
 										"shortcode"			=> __('Shortcode','visual-builder'),
    									),
  	];
 
 	$option['label_text']=
	[
		"name"					=> __('Label Text','visual-builder'),
   		"or_fold"				=>  array("text"  => "label_type"),
    	"type"					=> "textarea",
    	"side_full_width"			=> true,
  		"placeholder"				=>  vb_header_default('text_label_text'),
   	];
 	 
 	$option['label_shortcode']=
	[
		"name"					=> __('Label Shortcode','visual-builder'),
   		"type"					=> "textarea",
    	"side_full_width"			=> true,
   		"or_fold"				=>  array("shortcode"  => "label_type"),
    	];
	
	
	$option['description_type']=
	[
		"name"					=> __('Description','visual-builder'),
   		"type"					=> "radio",
  		"default"				=>  vb_header_default('text_description_type'),
     	"options"				=> array(
 										"hide" 			=> __('Hide','visual-builder'),
										"text" 				=> __('Text','visual-builder'),
 										"shortcode"			=> __('Shortcode','visual-builder'),
    									),
  	];
 
 	$option['description_text']=
	[
		"name"					=> __('Description Text','visual-builder'),
   		"type"					=> "textarea",
    	"side_full_width"			=> true,
   		"or_fold"				=>  array("text"  => "description_type"),
  		"placeholder"				=>  vb_header_default('text_description_text'),
  	];
 	$option['description_shortcode']=
	[
		"name"					=> __('Description Shortcode','visual-builder'),
   		"type"					=> "textarea",
    	"side_full_width"			=> true,
   		"or_fold"				=>  array("shortcode"  => "description_type"),
  	];
	
   	$option['link']=
	[
		"name"					=> __('Custom Link','visual-builder'),
   		"type"					=> "url",
   		"placeholder"			=> __('Paste URL or type','visual-builder'),
   		"side_full_width"			=> true,
    	"options"				=> 'url',
  	];
 
	 /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Layout
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$option['nav_layout']= 
	[
		"name"					=> __('Layout Position','visual-builder'),
   		"type"					=> "choose",
  		"placeholder"				=>  vb_header_default('text_nav_layout'),
  		"group"					=>  __('Layout','visual-builder'),
  		"preview"				=> true,
 		"options"				=>  array(
 										'start'			=> 'position-start',		
										'top'			=> 'position-top',
										'end'			=> 'position-end',
  									),
	];
  
	 
  	$option['nav_height_element']= 
	[
		"name"					=> __('Element Height','visual-builder'),
		"type"					=> "number",
		"unit"					=> 'px',
		"range"					=> true,
		"max"					=> '500',
   		"group"					=>  __('Layout','visual-builder'),
		"preview"				=> true,
 	];  
	
	$option['nav_sticky_height_element']= 
	[
		"name"					=> __('Sticky Element Height','visual-builder'),
		"type"					=> "number",
		"unit"					=> 'px',
		"range"					=> true,
		"max"					=> '500',
   		"group"					=>  __('Layout','visual-builder'),
		"preview"				=> true,
 	];  
	
	
	$option['nav_margin']=
		[
			"name"					=> __('Margin','visual-builder'),
			"type"					=> "multi_options" ,
			"side_full_width"		=> true,
			"name_bottom"		 	=> true,
			"flex"		 			=> true,
			"preview"				=> true,
			"number_set"				=> true,
			
 			"options"				=> 'padding' ,
  			"group"					=>  __('Layout','visual-builder'),
 					  
	]; 	  
 
	 /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			Nav Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	 $option['nav_item_style']=
	[
   		"name"					=>  __('Item Style','visual-builder'),
  		"type"					=> "total_control",
   		"group"					=>  __('Style','visual-builder'),
  		"prefix"				=> "nav_", 
  		"options"				=> "item_style", 
  		'default'				=> array('nav_item_box'=>vb_header_default('text_nav_item_box')),
  		"remove_options"		=>	array('nav_item_style_heading','nav_item_transition','nav_between','nav_between_border'),
  		"remove_responsive"		=> true, 

   	];
		

	$option['nav_icon_style']=
	[
   		"name"					=>  __('Icon Style','visual-builder'),
  		"type"					=> "total_control",
   		"group"					=>  __('Style','visual-builder'),
  		"options"				=> "icon_style", 
  		"prefix"				=> "nav_icon_", 
  		"remove_responsive"		=> true, 
  		'default'				=> array('nav_icon_box'=>vb_header_default('text_nav_icon_box')),
  		'remove_options'		=> array(
									'nav_icon_style_heading',
									'nav_icon_align',
									'nav_icon_text_stroke',
									'nav_icon_hover_text_stroke',
									'nav_icon_text_shadow',
									'nav_icon_hover_text_shadow',
									'nav_icon_transition',
									),
		
  	];
	
	$option['nav_text_style']=
	[
   		"name"					=>  __('Text Style','visual-builder'),
  		"type"					=> "total_control",
   		"group"					=>  __('Style','visual-builder'),
  		"options"				=> "menu_text_style", 
  		"prefix"				=> "nav_", 
  		"remove_responsive"		=> true, 
  		"remove_options"		=> array(
										'nav_primary_background',
										'nav_primary_hover_background',
										'nav_primary_color',
										'nav_primary_hover_color',
										'nav_pointer_size',
										'nav_pointer_color',
										'nav_pointer_hover_color',		
									),
  		"change_options"		=> array(
										'nav_label_typography' 		 =>array('remove_responsive' =>true),
										'nav_description_typography' =>array('remove_responsive' =>true),
 										
									), 
  	];
		
  	  					
 	$global['nav_text']['options']=$option;
     return $global;
} 
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Call Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_text_config' ) ) {
add_filter('vb_element_nav_text', 'vb_nav_text_config');
function  vb_nav_text_config( $args=array() ) {
	extract(vb_extract($args));
  	$classes = array();
	$classes[]='vb-nav-text';
     $classes[]=vb_nav_classes($data,'text');

  	$link_class="";
 	$link='';
 	
	$icon=vb_nav_icon($data,'text');
	$label=vb_nav_label($data,'text');
	$description=vb_nav_description($data,'text'); 
	$link =vb_element_url(vb_empty($data,'link'));
 	?>
    
    <div class="<?php echo  esc_attr(join( ' ', $classes ));?>">

        <li>
 			<a <?php echo wp_kses($link,vb_kses());?> ><?php
				echo wp_kses($icon,vb_kses());
 				if($label && $description) echo '<span class="vb-twoline">';
 				echo wp_kses($label,vb_kses());
 				echo wp_kses($description,vb_kses());
				if($label && $description) echo '</span>';
			?></a> 
            	 
		
		</li>     
	</div>     
 
<?php 
	
	
}
}
 
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Call Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_text_css' ) ) {
add_filter('vb_element_css_nav_text', 'vb_nav_text_css');
function  vb_nav_text_css( $args=array() ) {
	extract(vb_extract($args));
	$css='';
	$wrapper=$wrapper.' .vb-el-'.$key.'';
	if(empty($responsive)){	
 		$css.=vb_item_css($wrapper,vb_menu_style_css('--vb-nav',$data,'nav'));
 	}
 	return $css;
}
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Call Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_text_style' ) ) {
 add_filter('vb_element_style_nav_text', 'vb_nav_text_style');
 function  vb_nav_text_style( $args=array() ) {
	extract(vb_extract($args));
	$style=array();
	return vb_fontfamily_style(array());
 } 
}
 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Preview Nav Call
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_preview_nav_text' ) ) {
add_action('vb_preview_element','vb_preview_nav_text');
function vb_preview_nav_text() {
	?>
	<script type="text/javascript" >
	 
	jQuery(document).ready(function($) {
			
		vb_preview_element_css['nav_text'] =  function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
			var $wrapper =$args.wrapper;
			var $data =$args.data;
			var $responsive =$args.responsive;
  			$wrapper=$wrapper+' .vb-el-'+$key+'';
 			var $css='';
 			if($responsive==''){
   				$css+=vb_item_css($wrapper,vb_menu_style_css('--vb-nav',$data,'nav'));
   			}
			return vb_isset($css);  
		};
	  
		vb_preview_element_style['nav_text'] =  function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
 			var $data =$args.data;
  			var $style = {};
			$style=vb_fontfamily_style($style,$data);
 			return vb_isset($style);

 		
		};
		vb_preview_element_js['nav_text'] = function($args){
			var $key =$args.key;
			var $wrapper=$args.wrapper.find('.vb-el-'+$key+' > [class*="vb-nav-"]');
  			var $data =$args.data;
 			$wrapper.vb_nav_class_js($data,'text');
			
    	};
	});
	</script>
	<?php
}
}
 
 
 