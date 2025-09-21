<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Image Box Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_image_box_options' ) ) {
add_filter('vb_element_options', 'vb_image_box_options');
function vb_image_box_options($global) {
 	
	
	$global['image_box'] = 
	[
		'name'					=> 	esc_html__('Image Box','visual-builder'),
 		'img'					=>  VISUALBUILDER_DIR.'framework/assets/image/element/image_box.png',
 		'type'					=>  'element',
		'group'					=>__( 'General', 'visual-builder' ), 
   	]; 
 	$option=[];
	
 	$option['image']=[
		"name"					=> __('Image','visual-builder'),
 		"default"				=>  array(
										'id'=>VISUALBUILDER_DIR.'assets/image/image_mini.jpg',
										'url'=>VISUALBUILDER_DIR.'assets/image/image_mini.jpg'
									),
  		"type"					=> "image",
  	];
	
 	$option['image_size']=
	[
		"name"					=> __('Image Size','visual-builder'),
   		"type"					=> "select",
   		"options"				=> "image_size",
		 'or_fold'				=>'image',
  	];
	

    $option['title']=
	[
		"name"					=> __('Title','visual-builder'),
  		"default"				=> __('Lorem ipsum dolor sit amet','visual-builder'),
  		"type"					=> "text",
  		"input_width"				=> '100%',
  		"html_preview"			 => "{{VALUE}}",
  		"preview"				=> true,
  		"side_full_width"			=> true,
 	];

 	 
   	$option['excerpt']=
	[
		"name"					=> __('Excerpt','visual-builder'),
  		"default"				=> __('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore','visual-builder'),
  		"type"					=> "textarea",
  		"preview"				=> true,
  		"side_full_width"		=> true,
		
 	];
  
	$option['html_tag']= 
	[ 	
		"name"					=> __('HTML Tag','visual-builder'),
   		"type"					=> "select",
  		"preview"				=> true,
		
 		"options"				=>  array( 
										''		=>	 esc_html__('Default','visual-builder'),				
										'h1'	=> 'h1',						
										'h2' 	=> 'h2',						
										'h3' 	=> 'h3',						
										'h4' 	=> 'h4',						
										'h5' 	=> 'h5',						
										'h6' 	=> 'h6',						
										'p'		=> 'p',						
										'div'	=> 'div',						
										'span'	=> 'span',						
		),
	];
	 
	
 	$option['button']=
	[
		"name"					=> __('Button Text','visual-builder'),
  		"default"				=> __('Button','visual-builder'),
  		"type"					=> "text",
  		"preview"				=> true,
  	];
 

  	$option['button_icon']=
	[
		"name"					=> __('Button Icon','visual-builder'),
   		"type"					=> "icon",
		 'or_fold'				=>'button',
  		"preview"				=> true,
  	];	
	
   	$option['link']=
	[
		"name"					=> __('Link','visual-builder'),
   		"type"					=> "url",
   		"placeholder"			=> __('Paste URL or type','visual-builder'),
   		"side_full_width"			=> true,
  		"preview"				=> true,
   		"options"				=> 'url',
 	];
	 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Layout
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/ 
	
	
	 $option['module']=
	[
		"name"					=>  __('Image Alignment','visual-builder'),
   		"type"					=> "total_control",
		"preview"				=> 	true,
  		"group"					=>  __('Layout','visual-builder'),
  		"options"				=> "module", 
  		"default"				=>  array(
										'layout'	=> 'top',
 									),
   		"remove_options"		 => array(	
										'grid',
										'between'
									), 
 		
	];

 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Box Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/ 
 
	$option['item_style']=
	[
		"name"					=>  __('Item Style','visual-builder'),
   		"type"					=> "total_control",
		"preview"				=> 	true,
		"prefix"				=> 	'',
 		"group"					=>  __('Box Style','visual-builder'),
  		"options"				=> "item_style", 
		"default"				=> 	array(
										'item_box'=> 'none'
									),
 									
 		"remove_options"		=>  array(
									'item_style_start',
									'item_style_end',
 									'between',
									'between_border'
 								),
		
	];	     
	 
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Image Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/ 
	 $option['tab_group'][__('Image Style','visual-builder')]=[
		 'or_fold'=>'image',
		 
	 ];
	$option['image_style']=
	[
		"name"					=>  __('Image Style','visual-builder'),
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "image_style", 
   		"group"					=> __('Image Style','visual-builder'),
   		"remove_options"		=> array( 
										'image_style_start',
										'image_style_end',
										'image_align',
									 )
  	];	 	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Title Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/ 	 
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Title Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/ 
	  $option['tab_group'][__('Content Style','visual-builder')]=
	 [
		 'or_fold'=>array(array('isset'=>'title'),array('isset'=>'excerpt')),
 	 ];
 	 			
 	$option['title_style']=
	[
  		"name"					=>  __('Title Style','visual-builder'),
   		"prefix"				=> "title_", 
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"group"					=>  __('Content Style','visual-builder'),
   		"options"				=> "text_style", 
   		"remove_options"		 => array(
										'title_style_start',
										'title_style_end',
										'title_space',
										'title_align'
									), 
  	];	  
	
	$option['title_style']['change_options']['title_color']['type']= 'gradient_color';	
	$option['title_style']['change_options']['title_hover_color']['type']= 'gradient_color';	
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Excerpt Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/ 
  
 	$option['excerpt_style']=
	[
  		"name"					=>  __('Excerpt Style','visual-builder'),
   		"prefix"				=> "excerpt_", 
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"group"					=>  __('Content Style','visual-builder'),
   		"options"				=> "text_normal_style", 
   		"remove_options"		 => array(
										'excerpt_style_start',
										'excerpt_style_end',
										'excerpt_align',
										'excerpt_text_stroke'
									), 
  	];	   
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Button Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/ 
  	
	  $option['tab_group'][__('Button Style','visual-builder')]=
	 [
		 'or_fold'=>'button',
 	 ];
 	 	
	$option['button_style']=
	[
 		"name"					=> __('Button Style','visual-builder'),		
  		"type"					=> "total_control",
		"preview"				=> 	true,
 		"prefix"				=> 	'button_',
  		"group"					=>  __('Button Style','visual-builder'),
  		"options"				=> "button_style", 
	 	"remove_options"		=>  array(	
										'button_style_start',
										'button_style_end',
  										'button_align', 
				  						'button_between',						
									),
  	];	 
	
 
 
	/********************************************* Element ***********************************************/
	$option['element']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "element", 
  	];	 							
    
	$global['image_box']['options']=$option;
     return $global;
} 
}

 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Image Box Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_image_box_config' ) ) {
add_filter('vb_element_image_box', 'vb_image_box_config');
function vb_image_box_config( $args=array() ) {
  
	extract(vb_extract($args));
	$data=is_array($data)?$data:array();

  	$classes = array(
 		'vb-image-box',
 		vb_box_class($data),
  		vb_module_class($data),
   		vb_button_class($data),
  	);
 	
	?>
    <div class="<?php echo  esc_attr(join( ' ', $classes ));?>">
    <div class="vb-post-image">
    	<?php if(!empty($data['image']))  vb_element_image($data);?>
  		 <div class="vb-details vb-aw">
         	<?php 
			if(!empty($data['title'])) vb_element_title($data);
			if(!empty($data['excerpt'])) vb_element_excerpt($data);
			if(!empty($data['button'])) vb_element_button($data);
			?>
		</div>
	</div>	
	</div>	
 
 <?php
}
}
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Image Box Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_image_box_css' ) ) {
add_filter('vb_element_css_image_box', 'vb_image_box_css');
function vb_image_box_css( $args=array() ) {
	extract(vb_extract($args));
	$css='';
 	 
	$wrapper=$wrapper.' .vb-el-'.$key.'';

	$css='';
	$item_css=''; 
  	$item_css.=vb_module_style_css($data,$responsive); 
 	$item_css.=vb_box_style_css($data,$responsive); 
  	$item_css.=vb_image_style_css($data,$responsive); 
  	$item_css.=vb_style_css('--vb-tl',$data,'title',$responsive);
 	$item_css.=vb_style_css('--vb-ex',$data,'excerpt',$responsive);
 	$item_css.=vb_style_css('--vb-btn',$data,'button',$responsive); 
  	$css.=vb_item_css($wrapper,$item_css);
    
	return $css;
 
} 
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Image Box Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_image_box_style' ) ) {
add_filter('vb_element_style_image_box', 'vb_image_box_style');
function  vb_image_box_style( $args=array() ) {
	extract(vb_extract($args));
  	return vb_fontfamily_style(array(),$data);

 
} 
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Preview Image Box
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_preview_image_box' ) ) {
add_action('vb_preview_element','vb_preview_image_box');
function  vb_preview_image_box() {
	?>
	<script type="text/javascript" >
 	jQuery(document).ready(function($) {
		vb_preview_element['image_box'] = function($object_args){
			var $args =Object.assign({}, $object_args);
			var $data=$args.data;
  			var $img='img';
			var $html='<div class="vb-image-box vb-module-top ">';
 			$html+='<div class="vb-post-image">';
			 $html+='<figure class="vb-img-image"><div class="vb-image-stretch"><'+$img+' src="'+visualbuilder_dir.dir+'assets/image/image_mini.jpg"></div></figure>';
 			 $html+='<div class="vb-details vb-aw">';
			  $html+=$().vb_element_title($data);
			  $html+=$().vb_element_excerpt($data);
			  $html+=$().vb_element_button($data);
			  $html+='</div>';
			  $html+='</div>';
			$html+='</div>';
 			
			return $html;
		}; 
	 
 
		vb_preview_element_css['image_box'] = function($object_args){
			var $args =Object.assign({}, $object_args);

			var $key =$args.key;
			var $wrapper =$args.wrapper+' .vb-el-'+$key;
			var $data =$args.data;
			var $responsive =$args.responsive;
			
 			var $css='';
			var $item_css='';
			
 		 	$item_css+=vb_module_style_css($data,$responsive); 
			$item_css+=vb_box_style_css($data,$responsive);  
			$item_css+=vb_image_style_css($data,$responsive);  
 			$item_css+=vb_style_css('--vb-tl',$data,'title',$responsive);
			$item_css+=vb_style_css('--vb-ex',$data,'excerpt',$responsive);
			$item_css+=vb_style_css('--vb-btn',$data,'button',$responsive); 
 			$css+=vb_item_css($wrapper,$item_css);
			return vb_isset($css);
		
		};
		
 		vb_preview_element_style['image_box'] = function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
 			var $data =$args.data;
   			$style= vb_fontfamily_style({},$data); 
 			return vb_isset($style);
 		
		};
 		vb_preview_element_js['image_box'] = function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
			var $wrapper=$args.wrapper.find('.vb-el-'+$key+' .vb-image-box');
  			var $data =$args.data;
 
			var $html=$().vb_element_title($data);
			$html+=$().vb_element_excerpt($data);
			$html+=$().vb_element_button($data);
 			
			$old_html=$wrapper.find('.vb-post-image .vb-details').html();
			if($old_html!==$html){
			$wrapper.find('.vb-post-image .vb-details').html('').append( $html);
			}
	 
			$wrapper.vb_module_class_js($data);
			$wrapper.vb_box_class_js($data);
 			$wrapper.vb_button_class_js($wrapper,$data);
 			$wrapper.vb_image_class_js($data);
			  
 		 
 	  };
	     
	  
	 }); 

	</script>
	<?php
 
}
}
 
 