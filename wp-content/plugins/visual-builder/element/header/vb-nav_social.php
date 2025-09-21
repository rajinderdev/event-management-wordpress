<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Social Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_social_options' ) ) {
add_filter('vb_element_options_vb_header', 'vb_nav_social_options');
function vb_nav_social_options($global) {
 	 
	$global['nav_social'] = 
	[
		'name'					=> 	esc_html__('Nav Social Profiles','visual-builder'),
		'img'					=>  VISUALBUILDER_DIR.'framework/assets/image/element/header/nav_social.png',
 		'type'					=>  'element',
 		'group'				=>__( 'Header', 'visual-builder' ), 
   	]; 
	
 	$option=[]; 
 
 
 	include VISUALBUILDER_PATH . 'element/header/nav_social/nav_social-general.php';
 	include VISUALBUILDER_PATH . 'element/header/nav_social/nav_social-social.php';
 	include VISUALBUILDER_PATH . 'element/header/nav_social/nav_social-layout.php';
 	include VISUALBUILDER_PATH . 'element/header/nav_social/nav_social-style.php';
 	include VISUALBUILDER_PATH . 'element/header/nav_social/nav_social-sub_style.php';
 	include VISUALBUILDER_PATH . 'element/header/nav_social/nav_social-social_style.php';
 


 	 
	  
 		
 	$global['nav_social']['options']=$option;
     return $global;
} 
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Social Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_social_config' ) ) {
add_filter('vb_element_nav_social', 'vb_nav_social_config');
function  vb_nav_social_config( $args=array() ) {
	extract(vb_extract($args));
  	$classes[]='vb-nav-social';	
  	$classes[]=vb_nav_classes($data,'social');
 	$position= vb_empty($data,'position',vb_header_default('social_position'));
  	$social_list= vb_empty($data,'social_list',vb_element_default('social_list'));
	$social= vb_empty($data,'social');

	if($social_list==='default' && has_filter('vb_social_default')){
		$social=apply_filters('vb_social_default',array());
	}
 	$social_style= vb_empty($data,'social_style',vb_element_default('social_style'));
 	?>
    
    
     <div class="<?php echo  esc_attr(join( ' ', $classes ));?>">
            <li>
                  
 			<?php  if( $position=='sub'){?>
            
				<a> 
					<?php echo wp_kses(vb_nav_icon($data,'social'),vb_kses());?>
                    <?php echo wp_kses(vb_nav_label($data,'social'),vb_kses());?>
				</a> 
                <?php echo wp_kses(vb_sub_heading($key,$data,'social'),vb_kses());?>
				<ul class="vb-drop vb-drop-first">
			<?php } ?>
         
           <div class="vb-social vb-social-style-<?php echo esc_attr($social_style);?>">
			<?php
            if(!empty($social)){
            foreach($social as $value){
                $icon = vb_empty($value,'icon');
				$url=array();
				$url['url']=vb_empty($value,'link');
				$url['is_external']=vb_empty($data,'is_external');
				$url['nofollow']=vb_empty($data,'nofollow');	
				$element_url =vb_element_url($url);		
                echo wp_kses('<a class="'.esc_attr($icon).'"  '.$element_url.'></a>',vb_kses());	
            }
            }?>
        </div>	       
           
			<?php if( $position=='sub' ){ ?>
                 </ul>	 
            <?php }?>
                            
            </li>     
		</div>     
	<?php
		
 
}
} 
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Social Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_social_css' ) ) {
add_filter('vb_element_css_nav_social', 'vb_nav_social_css');
function  vb_nav_social_css( $args=array() ) {
	extract(vb_extract($args));
	$css='';
 	$wrapper=$wrapper.' .vb-el-'.$key;
 
	if(empty($responsive)){ 
		$css.=vb_item_css($wrapper,vb_menu_style_css('--vb-nav',$data,'nav'));
 		$sub_css=vb_menu_style_css('--vb-sub',$data,'sub');
    	$sub_css.=vb_style_css('--vb-scl',$data,'social'); 
   		$css.=vb_item_css($wrapper.',body div.vb-sub-'.$key,$sub_css);
 
   		$count=0;
		$social_list= vb_empty($data,'social_list',vb_element_default('social_list'));
		$social= vb_empty($data,'social');

		if($social_list==='default' && has_filter('vb_social_default')){
			$social=apply_filters('vb_social_default',array());
		}
		if($social_list==='custom'){	
 		foreach($social as $value){
			$count++;
			$social_item_css=vb_var('--scl-bg',$value,'social_background');
			$social_item_css.=vb_var('--scl-cr',$value,'social_color');
			$css.=vb_item_css($wrapper.' .vb-social a:nth-child('.$count.'),body div.vb-sub-'.$key.' .vb-social a:nth-child('.$count.')',$social_item_css);
	
		
		}	
		}
	}
		
 
	
 	return $css;
}
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Social Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_social_style' ) ) {
 add_filter('vb_element_style_nav_social', 'vb_nav_social_style');
 function  vb_nav_social_style( $args=array() ) {
	extract(vb_extract($args));
	$style=array();
  	$style= vb_fontfamily_style($style);
 	$social_list= vb_empty($data,'social_list',vb_element_default('social_list'));
	$social= vb_empty($data,'social');

	if($social_list==='default' && has_filter('vb_social_default')){
			$social=apply_filters('vb_social_default',array());
	}
	if( $social_list!=='default'){
 	foreach($social as $value){
  		$style=vb_icon_fontfamily($style,$value,'icon');
 	}
	}
	
   	return $style;
} 
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Perview Nav Social  
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_preview_nav_social' ) ) {
add_action('vb_preview_element','vb_preview_nav_social');
function vb_preview_nav_social() {
	?>
	<script type="text/javascript" >
	 
	jQuery(document).ready(function($) {
		vb_preview_element_css['nav_social'] =  function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
			var $wrapper =$args.wrapper;
			var $data =$args.data;
			var $responsive =$args.responsive;
  			$wrapper=$wrapper+' .vb-el-'+$key+'';
 			var $css='';
 			if($responsive==''){
 				
				$css+=vb_item_css($wrapper,vb_menu_style_css('--vb-nav',$data,'nav'));
				
				var $sub_css='';
				$sub_css+=vb_menu_style_css('--vb-sub',$data,'sub');
				$sub_css+=vb_style_css('--vb-scl',$data,'social'); 
				$css+=vb_item_css($wrapper+',body div.vb-sub-'+$key,$sub_css);
 
  
				var $count=0;
				var $social_list= vb_empty($data,'social_list',vb_isset(vb_element_default,'social_list'));
				if($social_list=='custom'){
				
				jQuery.each($data.social, function ($id,$value) {
				if(vb_isset($value['icon'])){ 
					$count++;
					var $social_css=vb_var('--vb-scl-bg',$value,'social_background');
					$social_css+=vb_var('--vb-scl-cr',$value,'social_color');
					$css+=vb_item_css($wrapper+' .vb-social a:nth-child('+$count+'),body div.vb-sub-'+$key+' .vb-social a:nth-child('+$count+')',$social_css);
				}
				});
				}
  
   			}
			return vb_isset($css);  
		};
	  
		vb_preview_element_style['nav_social'] =  function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
 			var $data =$args.data;
  			var $style = {};
  			$style=vb_fontfamily_style($style,$data);
 			var $social_list= vb_empty($data,'social_list',vb_isset(vb_element_default,'social_list'));
			
			var $social=vb_empty($data,'social');
			if($social_list==='default' && typeof vb_social_default !== 'undefined' && vb_social_default){
				$social=vb_social_default;
			}
			if( $social_list!=='default'){		
			jQuery.each($social, function ($id, $value) {
 			if(vb_isset($value['icon'])){ 
				$style=vb_icon_fontfamily($style,$value,'icon');
 			}
			});
			}
			return vb_isset($style);

 		
		};
		vb_preview_element_js['nav_social'] =  function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
			var $wrapper=$args.wrapper.find('.vb-el-'+$key+' > [class*="vb-nav-"]');

   			var $data =$args.data;
 			var $count=0;
 			
			var $html='';
			var $social_list= vb_empty($data,'social_list',vb_isset(vb_element_default,'social_list'));

			var $social=vb_empty($data,'social');
			if($social_list==='default' && typeof vb_social_default !== 'undefined' && vb_social_default){
				$social=vb_social_default;
			}
			jQuery.each($social, function ($id, $value) {
 				var $icon =  vb_isset($value,'icon');
   	 			$html+='<a class="'+$icon+'"  ></a>';	
			});
			 
 			var $social_html=$social.html();
			if($social_html!==$html){
				$social.html('').append($html);
			}
			
			$social.vb_social_style_js($data);
			$wrapper.vb_nav_class_js($data,'social');
			 
 			
    	};
	});
	</script>
	<?php
}
}