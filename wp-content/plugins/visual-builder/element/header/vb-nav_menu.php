<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Menu Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_menu_options' ) ) {
add_filter('vb_element_options_vb_header', 'vb_nav_menu_options');
function vb_nav_menu_options($global) {
 	 
	$global['nav_menu'] = 
	[
		'name'					=> 	esc_html__('Nav Menu','visual-builder'),
		'img'					=>  VISUALBUILDER_DIR.'framework/assets/image/element/header/nav_menu.png',
 		'type'					=>  'element',
 		'responsive'					=>  'desktop',
 		'group'				=>__( 'Header', 'visual-builder' ), 
    	]; 
 
 
 	$option=[]; 
	$id='menu';
	$position=true;
	$description=true;
	$description_text=true;
	$sub_type=true;
	$mega_menu=true;
	
	$nav_between=true;
	$nav_label_featured=true;
	include  VISUALBUILDER_PATH . 'element/header/nav_menu/nav_menu-general.php';
	include VISUALBUILDER_PATH . 'element/header/nav_menu/nav_menu-layout.php';
	include VISUALBUILDER_PATH . 'element/header/nav_menu/nav_menu-style.php';
	include VISUALBUILDER_PATH . 'element/header/nav_menu/nav_menu-sub_style.php';
	
 	$global['nav_menu']['options']=$option;
     return $global;
} 
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Menu Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_menu_config' ) ) {
add_filter('vb_element_nav_menu', 'vb_nav_menu_config');
function  vb_nav_menu_config( $args=array() ) {
	extract(vb_extract($args));
    
	$menu=vb_empty($data,'menu');
	$classes = array();
	$classes[]='vb-nav-menu';
    $classes[]=vb_nav_classes($data,'menu');
  
  
  	$sub_type=vb_empty($data,'sub_type');

	$position=vb_empty($data,'position',vb_header_default('menu_position'));
 	
	if($position==='sub'){
		$menu_class ='vb-drop vb-menu';
 		$fallback =array( 
						'menu_location'		=> 'main',
						'icon' 				=> 'icon',
						'label'				=> 'text',
						'description' 		=> 'text',
						'pointer' 			=> 'show',
					);
	}else{
		$menu_class =join( ' ', $classes );
		$fallback = array( 
						'first'		=> true,
						'menu_location'		=> 'main',
						'icon' 				=> vb_empty($data,'icon_type',vb_header_default('menu_icon_type')),
						'label'				=> vb_empty($data,'label_type',vb_header_default('menu_label_type')),
						'description' 		=> vb_empty($data,'description_type',vb_header_default('menu_description_type')),
						'pointer' 			=> vb_empty($data,'pointer',vb_header_default('menu_pointer')),
					);
	}
	if($position==='sub'){?>
		<div class="<?php echo  esc_attr(join( ' ', $classes ));?>">
			<li>
        
                <a><?php
                    echo wp_kses(vb_nav_icon($data,'menu').vb_nav_label($data,'menu').vb_nav_pointer($data,'menu'),vb_kses());
                ?></a> 
            	 
		<?php
 	   		echo wp_kses(vb_sub_heading($key,$data,'menu'),vb_kses());
  		} 
		
		wp_nav_menu( 
			array(
				'container'			=> '',
				'fallback_cb'		=>  $fallback,
				'menu_class'		=> $menu_class.' menu',
				'theme_location'	=> false,
				'menu' 				=> $menu,
				'walker'			=> new vb_Walker_Nav_Menu 
			) 
		); 
	
		if($position==='sub'){?>
				</li>     
			</div>     
		<?php
		}
}
}
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Menu Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_menu_css' ) ) {
add_filter('vb_element_css_nav_menu', 'vb_nav_menu_css');
function  vb_nav_menu_css( $args=array() ) {
	extract(vb_extract($args));
	$css='';
 	$wrapper=$wrapper.' .vb-el-'.$key.'';

	if(empty($responsive)){
   		$css.=vb_item_css($wrapper,vb_menu_style_css('--vb-nav',$data,'nav'));
 		$css.=vb_item_css($wrapper.',body div.vb-sub-'.$key,vb_menu_style_css('--vb-sub',$data,'sub'));
    	}
	
 	return $css;
}
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Menu Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_menu_style' ) ) {
 add_filter('vb_element_style_nav_menu', 'vb_nav_menu_style');
 function  vb_nav_menu_style( $args=array() ) {
	extract(vb_extract($args));
	$css='';
 
  	return vb_fontfamily_style(array());
} 
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Perview Nav Menu
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_preview_nav_menu' ) ) {
add_action('vb_preview_element','vb_preview_nav_menu');
function vb_preview_nav_menu() {
	?>
	<script type="text/javascript" >
	 
 	jQuery(document).ready(function($) {
		vb_preview_element_css['nav_menu'] =  function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
			var $wrapper =$args.wrapper;
			var $data =$args.data;
			var $responsive =$args.responsive;
  			$wrapper=$wrapper+' aside.vb-el-'+$key+'';
 			var $css='';
 			if($responsive==''){
				$css+=vb_item_css($wrapper,vb_menu_style_css('--vb-nav',$data,'nav'));
				$css+=vb_item_css($wrapper+',	body div.vb-sub-'+$key,vb_menu_style_css('--vb-sub',$data,'sub'));
   			}
			return vb_isset($css);  
		};
	  
	  
		vb_preview_element_style['nav_menu'] =  function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
 			var $data =$args.data;
  			var $style = {};
  			$style=vb_fontfamily_style($style,$data);
			return vb_isset($style);
		};
		
		vb_preview_element_js['nav_menu'] = function($args){
			var $key =$args.key;
			var $wrapper=$args.wrapper.find('.vb-el-'+$key+' > [class*="vb-nav-"]');
  			var $data =$args.data;
 			$wrapper.vb_nav_class_js($data,'menu');
			
			  
    	};
	});

	</script>
	<?php
}
}
 
 
 