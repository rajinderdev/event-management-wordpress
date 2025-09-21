<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																Single product countdown Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_single_product_countdown_options' ) ) {
//add_filter('vb_element_options_vb_single_product', 'vb_single_product_countdown_options');
function vb_single_product_countdown_options($global) {
 	 
	$global['single_product_countdown'] = 
	[
		'name'					=> 	__('Product Countdown','visual-builder'),
 		'img'					=>  VISUALBUILDER_DIR.'framework/assets/image/element/product/single_product_countdown.png',
 		'type'					=>  'element',
		'group'					=>__( 'Single Product', 'visual-builder' ), 
   	]; 
	
 	$option=[]; 
 
		$option['countdown_style']=
		[
			"type"					=> "total_control",
			"preview"				=> 	true,
			"group"					=>  __('Content Style','visual-builder'),
			"options"				=> "countdown_style",
			"remove_options"		 => array('countdown_style_start','countdown_style_end','countdown_space','countdown_style_heading'), 
		];	 
  
	$option['element']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "element", 
  	];	
	 
	$global['single_product_countdown']['options']=$option;
     return $global;
} 
}
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Single product countdown Preview
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_single_product_countdown_preview' ) ) {
add_filter('vb_element_preview_single_product_countdown', 'vb_single_product_countdown_preview');
 function vb_single_product_countdown_preview( $args=array() ) {
	extract(vb_extract($args)); 
 	$data=is_array($data)?$data:array();?>
    
	<div class="vb-countdown-wrap">
	<?php echo '<div class="vb-countdown" data-days="' . esc_attr(vb_translate_default( 'days' )) . '" data-hours="' . esc_attr(vb_translate_default( 'hours' ) ) . '" data-minutes="' . esc_attr(vb_translate_default( 'minutes' )) . '" data-seconds="' . esc_attr(vb_translate_default( 'seconds' )) . '" data-date="' . esc_attr( gmdate("Y-m-d", strtotime("+3 years")) ) . '"></div>';
	?>
    </div>
 
<?php
}
}
  
   /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Single product countdown Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_single_product_countdown_config' ) ) {
//add_filter('vb_element_single_product_countdown', 'vb_single_product_countdown_config');
 function vb_single_product_countdown_config( $args=array() ) {
	extract(vb_extract($args)); 	
	$data=is_array($data)?$data:array();
 	
	wp_reset_postdata();	
	?>
    <div class="vb-countdown-wrap">
	<?php vb_product_countdown(array('countdown'=>'show'));?>
    </div>
    <?php
  	
	wp_reset_postdata();	
}
}
  
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Single product countdown Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_single_product_countdown_css' ) ) {
add_filter('vb_element_css_single_product_countdown', 'vb_single_product_countdown_css');
 function  vb_single_product_countdown_css( $args=array() ) {
	extract(vb_extract($args));
	$css='';
 	 
	$wrapper=$wrapper.' .vb-el-'.$key.'';

	$css='';
	$item_css=''; 
	$item_css.=vb_style_css('--vb-cd',$data,'countdown',$responsive);
	$item_css.=vb_style_css('--vb-cd-txt',$data,'countdown_text',$responsive);
   	$css.=vb_item_css($wrapper,$item_css);
    
	return $css;
 
} 
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Single product countdown Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_single_product_countdown_style' ) ) {
add_filter('vb_element_style_single_product_countdown', 'vb_single_product_countdown_style');
function  vb_single_product_countdown_style( $args=array() ) {
	extract(vb_extract($args));
  	$style=array();
	$style=vb_style_fontfamily($style,$data,'countdown_typography','font_family');
	$style=vb_style_fontfamily($style,$data,'countdown_text_typography','font_family');
  	return $style;
} 
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Perview Single product countdown
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
 if( ! function_exists( 'vb_preview_single_product_countdown' ) ) {
//add_action('vb_preview_element','vb_preview_single_product_countdown');
function  vb_preview_single_product_countdown() {
	?>
	<script type="text/javascript" >
	
 	jQuery(document).ready(function($) {
		vb_preview_element_css['single_product_countdown'] = function($object_args){
			var $args =Object.assign({}, $object_args);
 			var $key =$args.key;
			var $wrapper =$args.wrapper+' .vb-el-'+$key;
			var $data =$args.data;
			var $responsive =$args.responsive;
			
 			var $css='';
			var $item_css='';
			$item_css+=vb_style_css('--vb-cd',$data,'countdown',$responsive);
			$item_css+=vb_style_css('--vb-cd-txt',$data,'countdown_text',$responsive);
  			$css+=vb_item_css($wrapper,$item_css);
   		    return vb_isset($css);
  		};
		 
		vb_preview_element_style['single_product_countdown'] = function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
 			var $data =$args.data;
 			var $style = {};
  			$style=vb_style_fontfamily($style,$data,'countdown_typography','font_family');
  			$style=vb_style_fontfamily($style,$data,'countdown_text_typography','font_family');
   		    return vb_isset($style);
 		};
 	  
	});
	     
	   
	</script>
	<?php
}
}