<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Account Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_account_options' ) ) {
add_filter('vb_element_options_vb_header', 'vb_nav_account_options');
function vb_nav_account_options($global) {
 	 
	$global['nav_account'] = 
	[
		'name'					=> 	esc_html__('Nav Account','visual-builder'),
		'img'					=>  VISUALBUILDER_DIR.'framework/assets/image/element/header/nav_account.png',
 		'type'					=>  'element',
 		'group'				=>__( 'Header', 'visual-builder' ), 
   	]; 
	
 	$option=[]; 
	$id='account';
	$login='login';
	
	include_once VISUALBUILDER_PATH . 'element/header/nav_account/nav_account-account.php';
	include_once VISUALBUILDER_PATH . 'element/header/nav_account/nav_account-login.php';
	include_once VISUALBUILDER_PATH . 'element/header/nav_account/nav_account-layout.php';
	include_once VISUALBUILDER_PATH . 'element/header/nav_account/nav_account-style.php';
	include_once VISUALBUILDER_PATH . 'element/header/nav_account/nav_account-sub_style.php';
  	 
 		
 	$global['nav_account']['options']=$option;
     return $global;
} 
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Account Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_account_config' ) ) {
add_filter('vb_element_nav_account', 'vb_nav_account_config');
function  vb_nav_account_config( $args=array() ) {
	extract(vb_extract($args));
     global $user_ID, $user_identity, $user_level;
	/*--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Account
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/
	if (!empty($user_ID) ) :
	$classes=array();
		$classes[]='vb-nav-account';

	    $classes[]=vb_nav_classes($data,'account','account_');

		$link_class="";
 		$link='';
		$sub_menu_html='';
		// Account Icon
		
		$icon=vb_nav_icon($data,'account','account_');
		$label=vb_nav_label($data,'account','account_');
		$description=vb_nav_description($data,'account','account_');
		$pointer=vb_nav_pointer($data,'account','account_');
  
		// Link To
		$link_to=vb_empty($data,'account_link_to',vb_header_default('account_link_to'));
 		if($link_to==='wordpress_profile'){
 			$link = 'href="'.get_edit_profile_url($user_ID).'"';
		 
		}elseif($link_to==='woocommerce_account'){
			if ( function_exists ( "is_woocommerce" )){
				$link =  'href="'.get_permalink( get_option('woocommerce_myaccount_page_id') ).'"';
			}
		}elseif($link_to==='custom'){
			$link =vb_element_url(vb_empty($data,'link'));
		}
			
		// Sub Menu 

		$sub_menu=vb_empty($data,'account_sub_menu',vb_header_default('account_sub_menu'));
  		if($sub_menu==='wordpress_account'){
			
			$sub_menu_array=array(
				home_url( '/').'wp-admin' 				=> vb_translate_default('dashbord'),
				home_url( '/').'wp-admin/profile.php' 	=> vb_translate_default('profile'),
				wp_logout_url() 						=> vb_translate_default('logout'),
			);
			$sub_menu_html='<ul class="vb-drop vb-drop-first vb-menu" >';
			foreach($sub_menu_array as $endpoint => $name_label){
				$sub_menu_html.='<li><a href="'.esc_url($endpoint).'">'.esc_html($name_label).'</a><li>';
			}
			$sub_menu_html.='</ul>';
  		 
		}elseif($sub_menu==='woocommerce_account'){
			$sub_menu_html='<ul class="vb-drop vb-menu" >';
			
			if ( function_exists ( "is_woocommerce" )){
 			foreach( wc_get_account_menu_items() as $endpoint => $name_label){
				$sub_menu_html.='<li><a href="'.esc_url( wc_get_account_endpoint_url($endpoint)).'">'.esc_html($name_label).'</a><li>';
			}
			}
  			$sub_menu_html.='</ul>';
		} 
			
 	
  		?>
        
    
	<?php
	/*--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Login
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

	else  :  
		$classes=array();
 		$classes[]='vb-nav-login';
 	    $classes[]=vb_nav_classes($data,'login','login_');

		$link_class="";
 		$link='';
		$sub_menu_html='';
		// Account Icon
		
		$icon=vb_nav_icon($data,'login','login_');
		$label=vb_nav_label($data,'login','login_');
		$description=vb_nav_description($data,'login','login_');
		 $pointer='';

		// Link To
		$link_to=vb_empty($data,'login_link_to',vb_header_default('login_link_to'));
 		if($link_to==='wordpress_login'){
 			$link = 'href="'.wp_login_url().'"';
		 
		}elseif($link_to==='woocommerce_login'){
			if ( function_exists ( "is_woocommerce" )){
				$link = 'href="'.get_permalink( get_option('woocommerce_myaccount_page_id') ).'"';
			}
		}elseif($link_to==='custom'){
			$link =vb_element_url(vb_empty($data,'link'));
		}
			 
	endif;?>
    
     <div class="<?php echo  esc_attr(join( ' ', $classes ));?>">
            <li>
                 <a <?php echo wp_kses($link,vb_kses());?> ><?php
                    echo wp_kses($icon,vb_kses());
                    if($label && $description) echo '<span class="vb-twoline">';
                    echo wp_kses($label,vb_kses());
                    echo wp_kses($description,vb_kses());
                    if($label && $description) echo '</span>';
					echo wp_kses($pointer,vb_kses());
                ?></a> 
                        
                <?php  
				echo wp_kses(vb_sub_heading($key,$data,'account'),vb_kses());

				echo wp_kses($sub_menu_html,vb_kses());?>
                                     
            </li>     
		</div>     
	<?php
	
}
} 
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Account Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_account_css' ) ) {
add_filter('vb_element_css_nav_account', 'vb_nav_account_css');
function  vb_nav_account_css( $args=array() ) {
	extract(vb_extract($args));
	$css='';
 
	$wrapper=$wrapper.' .vb-el-'.$key;

	if(empty($responsive)){
 	
   		$css.=vb_item_css($wrapper,vb_menu_style_css('--vb-nav',$data,'nav'));
 		$css.=vb_item_css($wrapper.',body div.vb-sub-'.$key,vb_menu_style_css('--vb-sub',$data,'sub'));
		
	}
	 
	
 	return $css;
}
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Account Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_account_style' ) ) {
 add_filter('vb_element_style_nav_account', 'vb_nav_account_style');
 function  vb_nav_account_style( $args=array() ) {
	extract(vb_extract($args));
	return vb_fontfamily_style(array());
 			
} 
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Preview Nav Account
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_preview_nav_account' ) ) {
add_action('vb_preview_element','vb_preview_nav_account');
function vb_preview_nav_account() {
	?>
	<script type="text/javascript" >
	 
 	jQuery(document).ready(function($) {
		vb_preview_element_css['nav_account'] =  function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
			var $wrapper =$args.wrapper;
			var $data =$args.data;
			var $responsive =$args.responsive;
  			$wrapper=$wrapper+' .vb-el-'+$key+'';
 			var $css='';
 			if($responsive==''){
   		
   				$css+=vb_item_css($wrapper,vb_menu_style_css('--vb-nav',$data,'nav'));
 				$css+=vb_item_css($wrapper+',body div.vb-sub-'+$key,vb_menu_style_css('--vb-sub',$data,'sub'));

  			}
			return vb_isset($css);  
		};
		vb_preview_element_style['nav_account'] =  function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
 			var $data =$args.data;
  			var $style = {};
  			$style=vb_fontfamily_style($style,$data);
			return vb_isset($style);
		};
		
 
		vb_preview_element_js['nav_account'] =  function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
			var $wrapper=$args.wrapper.find('.vb-el-'+$key+' > [class*="vb-nav-"]');
  			var $data =$args.data;
 
 	 		$wrapper.vb_nav_class_js($data,'account');	 
			
			
    	};
	});

	</script>
	<?php
}
}
 
 
 