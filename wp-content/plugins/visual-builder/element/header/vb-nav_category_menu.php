<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Category Menu Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_category_menu_options' ) ) {
add_filter('vb_element_options_vb_header', 'vb_nav_category_menu_options');
function vb_nav_category_menu_options($global) {
 	 
	$global['nav_category_menu'] = 
	[
		'name'					=> 	esc_html__('Nav Category Menu','visual-builder'),
		'img'					=>  VISUALBUILDER_DIR.'framework/assets/image/element/header/nav_category_menu.png',
 		'type'					=>  'element',
  		'group'				=>__( 'Header', 'visual-builder' ), 
   	]; 
 
 
	 /*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																			General
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/
	$option=[]; 
 	$id='category_menu';
 	$description=true;
	$description_text=true;
 	$homepage=true;
	
	$sub_type=true;
	$mega_menu=true;
	$nav_width=true;
 	include  VISUALBUILDER_PATH . 'element/header/nav_menu/nav_menu-general.php';
	include VISUALBUILDER_PATH . 'element/header/nav_menu/nav_menu-layout.php';
	include VISUALBUILDER_PATH . 'element/header/nav_menu/nav_menu-style.php';
	include VISUALBUILDER_PATH . 'element/header/nav_menu/nav_menu-cat_style.php';	
	include VISUALBUILDER_PATH . 'element/header/nav_menu/nav_menu-sub_style.php';	
	
 
 
	  					
 	$global['nav_category_menu']['options']=$option;
     return $global;
} 
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Category Menu Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_category_menu_config' ) ) {
add_filter('vb_element_nav_category_menu', 'vb_nav_category_menu_config');
function  vb_nav_category_menu_config( $args=array() ) {
	extract(vb_extract($args));
  	$classes = array();
	$classes[]='vb-nav-category-menu ';
    $classes[]=vb_nav_classes($data,'category_menu');
	$menu=vb_empty($data,'menu');

  	$link_class="";
 	$link='';
 	
	$icon=vb_nav_icon($data,'category_menu');
	$label=vb_nav_label($data,'category_menu');
	$description=vb_nav_description($data,'category_menu');
	$pointer=vb_nav_pointer($data,'category_menu');
 	$homepage=vb_empty($data,'homepage',vb_header_default('category_menu_homepage'));
	$sub_type = vb_empty($data,'sub_type',vb_header_default('category_menu_sub_type'));
	$classes[]= $sub_type==='dropdown' && $homepage=='show' && vb_category_sub_front_page() =='enable'?' vb-cat-sub ':'';
  	if($sub_type==='dropdown'){
		$classes[]='vb-menu-clicked';
	}
	?>
    
    <div class="<?php echo  esc_attr(join( ' ', $classes ));?>">

        <li>
        
			<a><?php
				echo wp_kses($icon,vb_kses());
 				if($label && $description) echo '<span class="vb-twoline">';
 				echo wp_kses($label,vb_kses());
 				echo wp_kses($description,vb_kses());
				if($label && $description) echo '</span>';
 				echo wp_kses($pointer,vb_kses());
				
			?></a> 
            	 
		
        <?php
			echo wp_kses(vb_sub_heading($key,$data,'category_menu'),vb_kses());

			wp_nav_menu( 
				array(
					'container'			=> '',
 					'fallback_cb'		=> array( 
										'frist' 		=> true,
										'menu_location' 		=> 'main',
										'icon' 				=> 'icon',
										'label'				=> 'text',
										'description' 		=> 'text',
										'pointer' 		=> 'show',
					),
					'menu_class'		=>'vb-menu vb-drop vb-drop-cat',
  					'theme_location'	=> false,
					'menu' 				=> $menu,
					'walker'			=> new vb_Walker_nav_menu 
				) 
			); ?>
            
		</li>     
	</div>     
 
<?php 
	
	
}
}
 
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Category Menu Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_category_menu_css' ) ) {
add_filter('vb_element_css_nav_category_menu', 'vb_nav_category_menu_css');
function  vb_nav_category_menu_css( $args=array() ) {
	extract(vb_extract($args));
	$css='';
	 $item_css='';
	 $tablet_item_css='';
	 $mobile_item_css='';
	$wrapper=$wrapper.' .vb-el-'.$key.'';
  

	if(empty($responsive)){
		$item_css='';
		$nav_layout_width=vb_empty($data,'nav_layout_width',vb_header_default('category_menu_nav_layout_width'));
		if($nav_layout_width==='custom'){
			$item_css.=vb_var_unit('--vb-nav-menu-wt',$data,'nav_width','');
 		}else{
			$item_css.='--vb-cat-box-wt:250px;';
 		}
		$item_css.=vb_menu_style_css('--vb-nav',$data,'nav');
		$item_css.=vb_menu_style_css('--vb-cat',$data,'cat');
 		$css.=vb_item_css($wrapper,$item_css);
 		$css.=vb_item_css($wrapper.',body div.vb-sub-'.$key,vb_menu_style_css('--vb-sub',$data,'sub'));
		
	}
	
 	return $css;
}
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Category Menu Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_menu_style' ) ) {
 add_filter('vb_element_style_nav_category_menu', 'vb_nav_category_menu_style');
 function  vb_nav_category_menu_style( $args=array() ) {
	extract(vb_extract($args));
	return vb_fontfamily_style(array());
} 
}
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Preview Nav Category Menu
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_preview_nav_category_menu' ) ) {
add_action('vb_preview_element','vb_preview_nav_category_menu');
function vb_preview_nav_category_menu() {
	?>
	<script type="text/javascript" >
	 
 	jQuery(document).ready(function($) {
		vb_preview_element_css['nav_category_menu'] =  function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
			var $wrapper =$args.wrapper;
			var $data =$args.data;
			var $responsive =$args.responsive;
  			$wrapper=$wrapper+' .vb-el-'+$key+'';
 			var $css='';
 			if($responsive==''){
				var $item_css='';
				var $nav_layout_width=vb_empty($data,'nav_layout_width',vb_isset(vb_header_default,'category_menu_nav_layout_width'));
  				if($nav_layout_width==='custom'){
					$item_css+=vb_var_unit('--vb-nav-menu-wt',$data,'nav_width','');
				}else{
 					$item_css+='--vb-cat-box-wt:250px;';
 				}
				$item_css+=vb_menu_style_css('--vb-nav',$data,'nav');
				$item_css+=vb_menu_style_css('--vb-cat',$data,'cat');
				$css+=vb_item_css($wrapper,$item_css);
				$css+=vb_item_css($wrapper+',body div.vb-sub-'+$key,vb_menu_style_css('--vb-sub',$data,'sub'));
				
   			}
			return vb_isset($css);  
		};
	  
 
 
		vb_preview_element_style['nav_category_menu'] =  function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
 			var $data =$args.data;
  			var $style = {};
  			$style=vb_fontfamily_style($style,$data);
			return vb_isset($style);
		};
		
	
		vb_preview_element_js['nav_category_menu'] =  function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
			var $wrapper=$args.wrapper.find('.vb-el-'+$key+' > [class*="vb-nav-"]');
  			var $data =$args.data;
  
 			$wrapper.vb_nav_class_js($data,'category_menu');
    	};
	});
   
	</script>
	<?php
}
}
 
 
 