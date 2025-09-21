<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Mobile Menu Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_mobile_menu_options' ) ) {
add_filter('vb_element_options_vb_header', 'vb_nav_mobile_menu_options');
function vb_nav_mobile_menu_options($global) {
 	 
	$global['nav_mobile_menu'] = 
	[
		'name'					=> 	esc_html__('Nav Mobile Menu','visual-builder'),
		'img'					=>  VISUALBUILDER_DIR.'framework/assets/image/element/header/nav_mobile_menu.png',
 		'type'					=>  'element',
 		'responsive'			=>  'mobile',
 		'group'				=>__( 'Header', 'visual-builder' ), 
    	]; 
 
 
 	$option=[]; 
	$id='mobile_menu';
	$mega_menu=true;
	$none_description=true;
 
	include VISUALBUILDER_PATH . 'element/header/nav_menu/nav_menu-general.php';
	include VISUALBUILDER_PATH . 'element/header/nav_social/nav_social-social.php';
  	$option['social_list']["options"]["none"] = __('None','visual-builder');
				 
	
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Contact us
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
	
	$option['contact_us_heading']=
	[
  		"name"					=>  __('Contact us','visual-builder'),
  		"type"					=> "heading",
		"preview"				=> 	true,
  ];
  	$option['contact_us_label_type']=
	[
		"name"					=> __('Contact us Type','visual-builder'),
   		"type"					=> "radio",
  		"default"				=>  vb_header_default('contact_us_label_type'),
		
     	"options"				=> array(
 										"hide" 			=> __('Hide','visual-builder'),
 										"text" 				=> __('Show','visual-builder'),
    									),
  	];
 
 	$option['contact_us_label_text']=
	[
		"name"					=> __('Contact us Text','visual-builder'),
   		"or_fold"				=>  array("text"  => "contact_us_label_type"),
    	"type"					=> "text",
   		"input_width"			=> "100%",
  		"placeholder"				=>  vb_header_default('contact_us_label_text'),
   	];
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Call
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
	$option['call_heading']=
	[
  		"name"					=>  __('Call','visual-builder'),
  		"type"					=> "heading",
		"preview"				=> 	true,
  ];
  	$option['call_label_type']=
	[
		"name"					=> __('Call Type','visual-builder'),
   		"type"					=> "radio",
  		"default"				=>  vb_header_default('call_label_type'),
		
     	"options"				=> array(
 										"hide" 			=> __('Hide','visual-builder'),
 										"text" 				=> __('Show','visual-builder'),
    									),
  	];
 
 	$option['call_label_text']=
	[
		"name"					=> __('Call Text','visual-builder'),
   		"or_fold"				=>  array("text"  => "call_label_type"),
    	"type"					=> "text",
   		"input_width"			=> "100%",
  		"placeholder"				=>  vb_header_default('call_label_text'),
   	];
 	 	
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Shortcode
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
	$option['text_html']=[
		"name"					=> __('Text & HTML & Shortcode ','visual-builder'),
   		"type"					=> "textarea",
   		"side_full_width"		=> true,
 	];
	
 
 	include VISUALBUILDER_PATH . 'element/header/nav_menu/nav_menu-layout.php';
	include VISUALBUILDER_PATH . 'element/header/nav_menu/nav_menu-style.php';
	include VISUALBUILDER_PATH . 'element/header/nav_menu/nav_menu-sub_style.php';
	include VISUALBUILDER_PATH . 'element/header/nav_social/nav_social-social_style.php';
	$option['tab_group'][__('Social Icons Style','visual-builder')]=
	[
		"or_fold"			=> array(
										"default"=>'social_list',
										"custom"=>'social_list'
									),
 	];	
 	$global['nav_mobile_menu']['options']=$option;
     return $global;
} 
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Mobile Menu Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_mobile_menu_config' ) ) {
add_filter('vb_element_nav_mobile_menu', 'vb_nav_mobile_menu_config');
function  vb_nav_mobile_menu_config( $args=array() ) {
	
	$datas=array();
	extract(vb_extract($args));
    
	$menu=vb_empty($data,'menu');
	$classes = array();
	$classes[]='vb-nav-menu vb-nav-mobile';
	$data=!empty($data)?$data:array();
	if (is_array($data)) {
		$data['sub_type']='side';	
	} 
    $classes[]=vb_nav_classes($data,'mobile_menu');
 	
	$menu_class ='vb-drop vb-menu';
	$fallback =array( 
					'menu_location'		=> 'main',
					'icon' 				=> 'icon',
					'label'				=> 'text',
					'description' 		=> 'text',
					'pointer' 			=> 'show',
				);
				
				
				
	$social_list= vb_empty($data,'social_list',vb_header_default('social_list'));
	$social='';
 	if($social_list==='default'){
		if(has_filter('vb_social_default')){
		$social=apply_filters('vb_social_default',array());
		} 
	}elseif($social_list==='custom'){
	 	$social= vb_empty($data,'social');
	}	
 	$social_style= vb_empty($data,'social_style',vb_element_default('social_style'));
	
	$contact_us_icon=vb_header_default('contact_us_icon');
	$contact_us_label=vb_nav_label($data,'contact_us','contact_us_');
	$call_icon=vb_header_default('call_icon');
	$call_label=vb_nav_label($data,'call','call_');	
	
	

	
		?>
		<div class="<?php echo  esc_attr(join( ' ', $classes ));?>">
			<li>
        
                <a><?php
                    echo wp_kses(vb_nav_icon($data,'mobile_menu'),vb_kses());
                    echo wp_kses(vb_nav_label($data,'mobile_menu'),vb_kses());
                    echo wp_kses(vb_nav_pointer($data,'mobile_menu'),vb_kses());
                ?></a> 
            	 
					<?php
                    echo wp_kses(vb_sub_heading($key,$data,'mobile_menu',true),vb_kses());
                 
                    wp_nav_menu( 
						array(
							'container'			=> '',
							'fallback_cb'		=>  $fallback,
							'menu_class'		=> $menu_class.' ',
							'theme_location'	=> false,
							'menu' 				=> $menu,
							'walker'			=> new vb_Walker_nav_menu 
						) 
               	 	);?> 
					<?php if(!empty($contact_us_label)){?>
						<ul class="vb-drop vb-menu vb-flex-center">
						<li><span><i class="<?php echo esc_attr($contact_us_icon);?>"></i><?php echo wp_kses($contact_us_label,vb_kses());?></span></li>
						</ul>
					<?php }?>
                    
					<?php if(!empty($call_label)){?>
						<ul class="vb-drop vb-menu vb-flex-center">
						<li><span><i class="<?php echo esc_attr($call_icon);?>"></i><?php echo wp_kses($call_label,vb_kses());?></span></li>
						</ul>
 					<?php }	 ?>
                    
                    
					<?php if(!empty($data['text_html'])){?>
						<ul class="vb-drop vb-menu vb-flex-center">
                            <li><span class="vb-text-editor"><?php echo wp_kses($data['text_html'],vb_kses()) ;?></span></li>
 						</ul>
 					<?php }	 ?>
                    

				 
                    
                    
                    <?php if(!empty($social)){?>
                 	   <ul class="vb-drop vb-menu">
						<div class="vb-social-wrap">
                            <div class="vb-social vb-social-style-<?php echo esc_attr($social_style);?>">
                            <?php
                            if(!empty($social)){
                            foreach($social as $value){
                                $icon = vb_empty($value,'icon');
								$url=array();
								
								$url['url']=vb_empty($value,'link');
								$url['is_external']=vb_empty($data,'is_external');
								$url['nofollow']=vb_empty($data,'nofollow');	
                                echo wp_kses('<a class="'.esc_attr($icon).'" '.vb_element_url($url).'></a>',vb_kses());
                            }
                            }?>
                        </div>	       
						</div>	 
						</ul>	 
                     <?php }?>
                    
				</li>     
			</div>     
		<?php
	 
}
}
 
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Nav Mobile Menu Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_mobile_menu_css' ) ) {
add_filter('vb_element_css_nav_mobile_menu', 'vb_nav_mobile_menu_css');
function  vb_nav_mobile_menu_css( $args=array() ) {
	extract(vb_extract($args));
	$css='';
 	$wrapper=$wrapper.' .vb-el-'.$key.'';

	if(empty($responsive)){ 
		$css.=vb_item_css($wrapper,vb_menu_style_css('--vb-nav',$data,'nav'));
 		$sub_css=vb_menu_style_css('--vb-sub',$data,'sub');
    	$sub_css.=vb_style_css('--vb-scl',$data,'social'); 
   		$css.=vb_item_css($wrapper.',body div.vb-sub-'.$key,$sub_css);
 
   		$count=0;
		$social_list= vb_empty($data,'social_list',vb_element_default('social_list'));
 		if($social_list=='custom' &&!empty($data['social'])){
		foreach($data['social'] as $value){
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
 																		Nav Mobile Menu Style
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_nav_mobile_menu_style' ) ) {
 add_filter('vb_element_style_nav_mobile_menu', 'vb_nav_mobile_menu_style');
 function  vb_nav_mobile_menu_style( $args=array() ) {
	extract(vb_extract($args));
	$style=array();
  	$style= vb_fontfamily_style($style);
 	$social_list= vb_empty($data,'social_list',vb_element_default('social_list'));
	if($social_list=='custom' &&!empty($data['social'])){
 	foreach($data['social'] as $value){
  		$style=vb_icon_fontfamily($style,$value,'icon');
 	}
	}
   	return $style;
} 
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Preview Nav Mobile Menu
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_preview_nav_mobile_menu' ) ) {
add_action('vb_preview_element','vb_preview_nav_mobile_menu');
function vb_preview_nav_mobile_menu() {
	?>
	<script type="text/javascript" >
	 
 	jQuery(document).ready(function($) {
		vb_preview_element_css['nav_mobile_menu'] =  function($object_args){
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
	  
	  
		vb_preview_element_style['nav_mobile_menu'] =  function($object_args){
		var $args =Object.assign({}, $object_args);
			var $key =$args.key;
 			var $data =$args.data;
  			var $style = {};
  			$style=vb_fontfamily_style($style,$data);
 			var $social_list= vb_empty($data,'social_list',vb_isset(vb_element_default,'social_list'));
			if($social_list=='custom'){
			jQuery.each($data.social, function ($id, $value) {
 			if(vb_isset($value['icon'])){ 
				$style=vb_icon_fontfamily($style,$value,'icon');
 			}
			});
			} 
			return vb_isset($style);
 		};
		
		vb_preview_element_js['nav_mobile_menu'] = function($args){
			var $key =$args.key;
			var $wrapper=$args.wrapper.find('.vb-el-'+$key+' > .vb-menu[class*="vb-nav-"]');
  			var $data =$args.data;
    
			var $html='';
			var $social_list= vb_empty($data,'social_list',vb_isset(vb_element_default,'social_list'));
			
  			var $social = $wrapper.find('.vb-social');
 			if($social_list=='custom'){
			jQuery.each($data.social, function ($id, $value) {
 				var $icon =  vb_isset($value,'icon');
   	 			$html+='<a class="'+$icon+'"  ></a>';	
			});
			 
 			var $social_html=$social.html();
			if($social_html!==$html){
				$social.html('').append($html);
			}
			}
			$social.vb_social_style_js($data);
			$wrapper.vb_nav_class_js($data,'mobile_menu');
			 
			  
			 
    	};
	});

	</script>
	<?php
}
}
 
 
 