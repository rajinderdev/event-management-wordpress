<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Wish Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_wish_options' ) ) {
add_filter('vb_element_options_vb_header', 'vb_nav_wish_options');
function vb_nav_wish_options($global) {
 	 
	$global['nav_wish'] = 
	[
		'name'					=> 	esc_html__('Nav Wishlist','visual-builder'),
		'img'					=>  VISUALBUILDER_DIR.'framework/assets/image/element/header/nav_wish.png',
 		'type'					=>  'element',
 		'group'				=>__( 'Header', 'visual-builder' ), 
   	]; 
 
 
	 /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			General
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	 
  	$option['icon_type']=
	[
		"name"					=> __('Icon Type','visual-builder'),
  		"default"				=>  vb_header_default('wish_icon_type'),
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
  		"default"				=>  vb_header_default('wish_label_type'),
		
     	"options"				=> array(
 										"hide" 			=> __('Hide','visual-builder'),
 										"text" 				=> __('Show','visual-builder'),
  									),
  	];
 
 	$option['label_text']=
	[
		"name"					=> __('Label Text','visual-builder'),
   		"or_fold"				=>  array("text"  => "label_type"),
    	"type"					=> "text",
   		"input_width"			=> "100%",
  		"placeholder"				=>  vb_header_default('wish_label_text'),
   	];
 	 
	
	$option['description_type']=
	[
		"name"					=> __('Description','visual-builder'),
   		"type"					=> "radio",
  		"default"				=>  vb_header_default('wish_description_type'),
     	"options"				=> array(
 										"hide" 			=> __('Hide','visual-builder'),
 										"text" 				=> __('Show','visual-builder'),
  									),
  	];
 
 	$option['description_text']=
	[
		"name"					=> __('Description Text','visual-builder'),
   		"type"					=> "text",
   		"input_width"			=> "100%",
   		"or_fold"				=>  array("text"  => "description_type"),
  		"placeholder"				=>  vb_header_default('wish_description_text'),
  	];

	$option['wish_count']=
	[
		"name"					=> __('Wishlist Item Count','visual-builder'),
   		"type"					=> "radio",
  		"preview"				=> true,
	  		"default"				=>  vb_header_default('wish_count'),
	
     	"options"				=> array(
 										"hide" 			=> __('Hide','visual-builder'),
 										"show"			=> __('Show','visual-builder'),
  									),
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
	  	"default"				=>  vb_header_default('wish_nav_layout'),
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
  		'default'				=> array('nav_item_box'=>vb_header_default('wish_nav_item_box')),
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
  		'default'				=> array('nav_icon_box'=>vb_header_default('wish_nav_icon_box')),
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
 										'nav_pointer_size',
										'nav_pointer_color',
										'nav_pointer_hover_color',		
									),
   		"change_options"		=> array(
										'nav_label_typography' 		 =>array('remove_responsive' =>true),
										'nav_description_typography' =>array('remove_responsive' =>true),
 										
									), 
  	];
		
 	$global['nav_wish']['options']=$option;
     return $global;
} 
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Wish Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_wish_config' ) ) {
add_filter('vb_element_nav_wish', 'vb_nav_wish_config');
function  vb_nav_wish_config( $args=array() ) {
	
	extract(vb_extract($args));
	if ( function_exists ( "is_woocommerce" ) && function_exists('yith_wcwl_count_all_products')) {

  	$classes = array();
	$classes[]='vb-nav-wish';
     $classes[]=vb_nav_classes($data,'wish');

  	$link_class="";
 	$link='';
 	
	$icon=vb_nav_icon($data,'wish');
	$label=vb_nav_label($data,'wish');
	$description=vb_nav_description($data,'wish'); 
	$count=vb_empty($data,'wish_count',vb_header_default('wish_count'));
 
	$wishlist = !empty(get_option('yith_wcwl_wishlist_page_id')) ?get_option('yith_wcwl_wishlist_page_id'):'';
	$wish_url = get_permalink($wishlist);
 
 
	?>
    
    <div class="<?php echo  esc_attr(join( ' ', $classes ));?>">

        <li>
        
			<a href="<?php echo esc_url($wish_url);?>" ><?php
				if($count==='show'){
					echo '<div class="vb-count"><span>'.esc_html(vb_number_replace(esc_html(WC()->cart->cart_contents_count))).'</span></div>';
				}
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
}
 
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Wish Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_wish_css' ) ) {
add_filter('vb_element_css_nav_wish', 'vb_nav_wish_css');
function  vb_nav_wish_css( $args=array() ) {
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
 																		Nav Wish Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_wish_style' ) ) {
 add_filter('vb_element_style_nav_wish', 'vb_nav_wish_style');
 function  vb_nav_wish_style( $args=array() ) {
	extract(vb_extract($args));
	$style=array();
	return vb_fontfamily_style(array());

} 
}
 
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Perview Nav Wish
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_preview_nav_wish' ) ) {
add_action('vb_preview_element','vb_preview_nav_wish');
function vb_preview_nav_wish() {
	?>
	<script type="text/javascript" >

 	jQuery(document).ready(function($) {
		vb_preview_element_css['nav_wish'] =  function($object_args){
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
	  
		vb_preview_element_style['nav_wish'] =  function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
 			var $data =$args.data;
  			var $style = {};
			$style=vb_fontfamily_style($style,$data);
 			return vb_isset($style);
 		};
		vb_preview_element_js['nav_wish'] =  function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
			var $wrapper=$args.wrapper.find('.vb-el-'+$key+' > [class*="vb-nav-"]');
  			var $data =$args.data;
	 		$wrapper.vb_nav_class_js($data,'wish');	 
			 
		}
	});
	</script>
	<?php
}
}
 
 
 