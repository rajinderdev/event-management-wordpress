<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Image Gallery Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_image_gallery_options' ) ) {
add_filter('vb_element_options', 'vb_image_gallery_options');
function vb_image_gallery_options($global) {
 	
	
	
	$global['image_gallery'] = 
	[
		'name'					=> 	esc_html__('Images Gallery','visual-builder'),
 		'img'					=>  VISUALBUILDER_DIR.'framework/assets/image/element/image_gallery.png',
 		'type'					=>  'element',
		'group'					=>__( 'General', 'visual-builder' ), 
   	]; 
 	$option=[];
 	$option['image']=
	[
		"name"					=> __('Image','visual-builder'),
   		"type"					=> "gallery",
   		"side_full_width"		=> "100%",
   		"default"				 => array(
										'g'.wp_rand(100000000, 999999999)	=>   VISUALBUILDER_DIR.'assets/image/image.jpg',
										'g'.wp_rand(100000000, 999999999)	=>   VISUALBUILDER_DIR.'assets/image/image.jpg',
										'g'.wp_rand(100000000, 999999999)	=>   VISUALBUILDER_DIR.'assets/image/image.jpg',
										'g'.wp_rand(100000000, 999999999)	=>   VISUALBUILDER_DIR.'assets/image/image.jpg',
										'g'.wp_rand(100000000, 999999999)	=>   VISUALBUILDER_DIR.'assets/image/image.jpg'
 									),	
									
   	];
	
 	$option['image_size']=
	[
		"name"					=> __('Image Size','visual-builder'),
   		"type"					=> "select",
   		"options"				=> "image_size",
  	];
				  
 
 	$option['link_to']=
	[
		"name"					=> __('Link','visual-builder'),
   		"type"					=> "radio",
   		"default"				=> "",
   		"preview"				=> true,
     	"options"				=> array(
			""			=> __('None','visual-builder'),
			"media"		=> __('Media File','visual-builder'),
 		),
 	];
	
	$option['lightbox']=
	[
		"name"					=> __('Lightbox','visual-builder'),
    	"type"					=> "switcher",
   		"or_fold"					=> array("media"=>'link_to'),
 	];
	
 	$option['caption']=
	[
		"name"					=> __('Caption','visual-builder'),
   		"type"					=> "select",
    	"options"				=> array(
										""		=> __('None','visual-builder'),
										"attachment"		=> __('Attachment Caption','visual-builder'),
  
 									),
 	]; 
	foreach (vb_repsonsive_array() as $id =>$responsive) {
   	$option['layout_align'.$id]=
	[
		"name"					=> __('Image Vertical','visual-builder'),
   		"type"					=> "choose",
  		"preview"		 		=> true,
 		"group"					=>__('Layout','visual-builder'),
   		"responsive"			=> $responsive,
		"options"				=>   array(
										''				=> 'none',		
										'start'				=> 'align-item-top',		
										 'center'			=> 'align-item-middle',
										 'end'				=> 'align-item-bottom',
							),
	];		
  
	$option['align_content'.$id]= 
	[
		"name"					=> __('Alignment Item','visual-builder'),
		"type"					=> "choose",
		"preview"				=> true,
		"responsive"			=> $responsive,
 		"group"				=>__('Layout','visual-builder'),
 		"options"				=>   'align_content',
	];
	
	$option['grid'.$id]=
	[
		"name"					=> __('Columns','visual-builder'),
		"type"					=> "select",
 		"responsive"			=> $responsive,
 		"group"				=>__('Layout','visual-builder'),
 		"default"				=> '4',
 		"options"				=> array(
										'' 				 => __('Default','visual-builder'),
										'1' 				 => '1',
										'2' 				 => '2',
										'3' 				 => '3',
										'4' 				 => '4',
										'5' 				 => '5',
										'6' 				 => '6',
										'7' 				 => '7',
										'8' 				 => '8',
										'9' 				 => '9',
										'10' 				 => '10',
										'11' 				 => '11',
										'12' 				 => '12',
									),	
	];	
	
	if(empty($id)){
		unset($option['grid']['options']['']);	
	}
	$option['between'.$id]=
	[
			"name"					=> __('Between','visual-builder'),
			"type"					=> "number",
			"preview"				=> true,
			"unit"					=> 'px',
			"responsive"			=> $responsive,
			"range"				=> true,
 			"group"				=>__('Layout','visual-builder'),
			"max"				=> '100',
 	];	
		
  
	}
	$option['image_style']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "image_style", 
   		"group"					=> __('Image Style','visual-builder'),
   		"remove_options"		=> array(
										'image_style_start',
										'image_style_end',
										'image_align',
  										'image_space',
		 
									),
		
		 
   	];	
 
 
	$option['tab_group'][__('Caption Style','visual-builder')]=
	[
	 		"or_fold"		=> array( "attachment"=>'caption'),

	];
 	 
	$option['caption_style']=
	[
 		"name"				=>  __('Caption Style','visual-builder'),
 		"prefix"				=>  'caption_',
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"group"				=>  __('Caption Style','visual-builder'),
  		"options"				=> "text_normal_style", 
  		"remove_options"		=> array(
									'caption_style_start',
									'caption_style_end',
									'caption_text_stroke'), 
  	];	 	 
	

	 
	$option['element']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "element", 
  	];	  						
    
	$global['image_gallery']['options']=$option;
     return $global;
} 
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Image Gallery Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_image_gallery_config' ) ) {
add_filter('vb_element_image_gallery', 'vb_image_gallery_config');
function  vb_image_gallery_config( $args=array() ) {
  
	extract(vb_extract($args));
	$data=is_array($data)?$data:array();
 	$classes = array(
 		'vb-image-gallery',
		'vb-item-wrapper',
     );
	 ?>
	<div class="<?php echo  esc_attr(join( ' ', $classes ));?>">	
 		<div class="vb-item-wrap">
            <div class="vb-item-list <?php echo esc_attr(vb_item_list_class($data,'gallery'));?>">
                <?php
                if(!empty($data['image'])){
                foreach($data['image'] as $value){
                ?>
                    <div class="vb-item vb-aw">
                    <div class="vb-post-gallery ">
                    
                        <?php 
                         $image['image']=$value;
						 
                         $image['image_size']=vb_empty($data,'image_size');
                         $image['link_to']=vb_empty($data,'link_to');
                         $image['lightbox']=vb_empty($data,'lightbox');
                         $image['caption']=vb_empty($data,'caption');
			             $image['image_stretch'] =vb_empty($data,'image_stretch','auto');
			 
                        if(!empty($image['image'])) vb_element_image($image);?>
                         
                    </div>	
                    </div>	
                <?php  
                }
                }?>
            </div>	
		</div>	
	</div>	
<?php
}
}

 
 
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Image Gallery Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_image_gallery_css' ) ) {
add_filter('vb_element_css_image_gallery', 'vb_image_gallery_css');
function vb_image_gallery_css( $args=array() ) {
	extract(vb_extract($args));

	$wrapper=$wrapper.' .vb-el-'.$key.'';
	$css='';
	$item_css='';
	$item_css.=vb_module_style_css($data,$responsive); 
  	$item_css.=vb_image_style_css($data,$responsive); 
  	$css.=vb_item_css($wrapper,$item_css);
	return $css;
 
} 
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Image Gallery Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_image_gallery_style' ) ) {
add_filter('vb_element_style_image_gallery', 'vb_image_gallery_style');
function  vb_image_gallery_style( $args=array() ) {
	extract(vb_extract($args));
	$css='';
	$item_css='';
	$style=array();
 	$style=vb_style_fontfamily(array(),$data,'caption_typography','font_family');
   	return $style;
} 
}
 /*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		Preview Image Gallery
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_preview_image_gallery' ) ) {
add_action('vb_preview_element','vb_preview_image_gallery');
function  vb_preview_image_gallery() {
	?>
	<script type="text/javascript" >
 	jQuery(document).ready(function($) {
		vb_preview_element_css['image_gallery'] = function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
			var $wrapper =$args.wrapper+' .vb-el-'+$key;
			var $data =$args.data;
			var $responsive =$args.responsive;
			
 
			var $css='';
			var $item_css='';
			
 			$item_css+=vb_module_style_css($data,$responsive); 
  			$item_css+=vb_image_style_css($data,$responsive); 
   			$css+=vb_item_css($wrapper,$item_css);
 		 
			return vb_isset($css);
 
		
		};
		
		vb_preview_element_style['image_gallery'] = function($object_args){
			var $args =Object.assign({}, $object_args);

			var $key =$args.key;
 			var $data =$args.data; 
		 
			var $style=vb_style_fontfamily({},$data,'caption_typography','font_family');
 			return vb_isset($style);
		};
	  
		vb_preview_element_js['image_gallery'] = function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
			var $wrapper=$args.wrapper.find('.vb-el-'+$key+' .vb-image-gallery');
  			var $data =$args.data;
			
			$wrapper.vb_image_class_js($data);

 
 	 	 };
	 }); 
	  
	  
	</script>
	<?php
 
}
}
 
 