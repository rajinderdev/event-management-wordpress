<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Single Add To Cart Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_product_add_to_compare_options' ) ) {
//add_filter('vb_element_options_vb_single_product', 'vb_single_product_add_to_compare_options');
function vb_single_product_add_to_compare_options($global) {
 	 
	$global['single_product_add_to_compare'] = 
	[
		'name'					=> 	__('Add To Compare','visual-builder'),
 		'img'					=>  VISUALBUILDER_DIR.'framework/assets/image/element/product/single_product_add_to_compare.png',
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
	
 	$option['view']=
	[
		"name"					=> __('View','visual-builder'),
   		"type"					=> "radio",
		"preview"				=> true,
		"default"				=> 'icon-text',
   		"or_unfold"				=> 'template',
		"options"				=>array(
									'icon-text'=>__('Icon & Text','visual-builder'),
									'icon'=>__('Icon','visual-builder'),
									'text'=>__('Text','visual-builder'),
									
									),
 	];
	$option['add_to_compare_style'][__('Add to compare Button Style','visual-builder')]=
	[
	 		"or_unfold"		=> 'template',

	];
	
	$option['add_to_compare_style']=
	[
 		"name"					=> __('Add to Compare Button Style','visual-builder'),		
  		"type"					=> "total_control",
		"preview"				=> 	true,
 		"prefix"				=> 	'add_to_compare_',
		"group"   				=>  __('Add to Compare Button Style','visual-builder'),
		"options"				=> "button_height_style", 
   		"remove_options"		=> array(
										"add_to_compare_style_start",
										"add_to_compare_style_end",
										"add_to_compare_align",
										"add_to_compare_between",
										"add_to_compare_space",
  									), 
  
  	];	 
	
	$option['element']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "element", 
  	];	  			
    
	$global['single_product_add_to_compare']['options']=$option;
     return $global;
} 
}
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Single Product Add To Cart Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_single_product_add_to_compare_config' ) ) {
add_filter('vb_element_single_product_add_to_compare', 'vb_single_product_add_to_compare_config');
 function vb_single_product_add_to_compare_config( $args=array() ) {
	extract(vb_extract($args)); 
  	$data=is_array($data)?$data:array();

	
	wp_reset_postdata();
	 if(vb_empty($data,'template')==='default'){
  	 }else{
	 
		$view= vb_empty($data,'view','icon-text');	
		echo '<div  class="vb-add-to-compare vb-add-to-compare-'.esc_attr($view).'">';
		$home = get_home_url();
		global $post;

 		echo '<a  class="compare button" href="'.esc_url($home.'?action=yith-woocompare-view-table&amp;iframe=yes').'"  data-product_id="'.esc_attr($post->ID).'" rel="nofollow"><span>'.esc_html(vb_translate_default('compare')).'</span></a>';
		echo '</div>';
 	
		
		
  	 }
	
	wp_reset_postdata();
  
}
}
 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Single product add_to_compare Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_product_add_to_compare_css' ) ) {
add_filter('vb_element_css_single_product_add_to_compare', 'vb_single_product_add_to_compare_css');
 function  vb_single_product_add_to_compare_css( $args=array() ) {
	extract(vb_extract($args));
	
  	$wrapper=$wrapper.' .vb-el-'.$key.'';

	$css=''; 
	$item_css=''; 
 	$item_css.=vb_style_css('--vb-atw',$data,'add_to_compare',$responsive); 
  	$css.=vb_item_css($wrapper,$item_css);
	
	if(vb_empty($data,'template')!=='default'){
		return $css;
	}else{
		return '';
	}
		
} 
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Single product add_to_compare Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_product_add_to_compare_style' ) ) {
add_filter('vb_element_style_single_product_add_to_compare', 'vb_single_product_add_to_compare_style');
function  vb_single_product_add_to_compare_style( $args=array() ) {
	extract(vb_extract($args));
  	$style=array();
 	$style=vb_icon_fontfamily($style,$data,'icon');
 	$style=vb_style_fontfamily($style,$data,'add_to_compare_typography','font_family'); 
	
	
	if(vb_empty($data,'template')!=='default'){
		return $style;
	}else{
		return array();
	}
} 
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Preview Single product add_to_compare  
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
 if( ! function_exists( 'vb_preview_single_product_add_to_compare' ) ) {
//add_action('vb_preview_element','vb_preview_single_product_add_to_compare');
function  vb_preview_single_product_add_to_compare() {
	?>
	<script type="text/javascript" >
 	jQuery(document).ready(function($) {
 
		vb_preview_element_css['single_product_add_to_compare'] = function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
			var $wrapper =$args.wrapper+' .vb-el-'+$key+' ';
			var $data =$args.data;
			var $responsive =$args.responsive;
			var $item_css=''; 
  			$item_css+=vb_style_css('--vb-atw',$data,'add_to_compare',$responsive); 
 			if(vb_empty($data,'template')!=='default'){
   				return vb_item_css($wrapper,$item_css);
			}else{
				return '';
			}
   		};
		 
		vb_preview_element_style['single_product_add_to_compare'] = function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
 			var $data =$args.data;
 			var $style = {};
   			$style=vb_style_fontfamily($style,$data,'add_to_compare_typography','font_family'); 
 			if(vb_empty($data,'template')!=='default'){
				return vb_isset($style);
			}else{
				return {};
			}
			
 		};
 	  
		vb_preview_element_js['single_product_add_to_compare'] = function($object_args){
			var $args =Object.assign({}, $object_args);

			var $key =$args.key;
			var $wrapper=$args.wrapper.find('.vb-el-'+$key+' > .vb-add-to-compare' );
  			var $data =$args.data;
 			 
			$wrapper.vb_add_class(
				$data,
				'view',
				'vb-add-to-compare-{{VALUE}}',
				'vb-add-to-compare-icon vb-add-to-compare-icon-text vb-add-to-compare-text',
				'icon-text'
 			);
		   
		};
	     
	});
	</script>
	<?php
}
}