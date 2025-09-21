<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																	Multiple Icon Box Options
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_multiple_image_box_options' ) ) {
add_filter('vb_element_options', 'vb_multiple_image_box_options');
function vb_multiple_image_box_options($global) {
 	
	
	$global['multiple_image_box'] = 
	[
		'name'			=> 	esc_html__('Multiple Image Box','visual-builder'),
 		'img'			=>  VISUALBUILDER_DIR.'framework/assets/image/element/multiple_image_box.png',
 		'type'			=>  'element',
		'group'				=>__( 'General', 'visual-builder' ), 
   	]; 
 	$option=[];
	
 	$list['image']=[
		"name"					=> __('Image','visual-builder'),
  		"default"				=>  VISUALBUILDER_DIR.'assets/image/image_mini.jpg',
  		"type"					=> "image",
  	];
 
	 
   	$list['title']=[
		"name"					=> __('Title','visual-builder'),
  		"default"				=> __('Lorem ipsum dolor sit amet','visual-builder'),
  		"type"					=> "text",
  		"input_width"				=> '100%',
  		"preview"				=> true,
  		"side_full_width"			=> true,
 	];

 	 
   	$list['excerpt']=[
		"name"					=> __('Excerpt','visual-builder'),
  		"default"				=> __('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore','visual-builder'),
  		"type"					=> "textarea",
  		"preview"				=> true,
  		"side_full_width"			=> true,
		
 	];
 
 
  
	
 	$list['button']=[
		"name"					=> __('Button Text','visual-builder'),
  		"default"				=> __('Button','visual-builder'),
  		"type"					=> "text",
  		"preview"				=> true,
  	];
 

  	$list['button_icon']=[
		"name"					=> __('Button Icon','visual-builder'),
   		"type"					=> "icon",
		 'child_or_fold'				=>'button',
  		"preview"				=> true,
  	];	
	

   	$list['link']=[
		"name"					=> __('Link','visual-builder'),
   		"type"					=> "url",
   		"placeholder"			=> __('Paste URL or type','visual-builder'),
   		"side_full_width"			=> true,
  		"preview"				=> true,
   		"options"				=> array(
		'is_external' => array( 
				"name"			=> __('Open in new window','visual-builder'),			
 				"type"			=> "checkbox",
  			),
			'nofollow' => array( 
				"name"			=> __('Add nofollow','visual-builder'),			
 				"type"			=> "checkbox",
  			),
			),
 	];
		 
		 
	$default=array(
		'l'.wp_rand(100000000, 999999999)	=>  array( 
"image"				=>  VISUALBUILDER_DIR.'assets/image/image_mini.jpg',
			'title' =>  __('Lorem ipsum dolor sit amet','visual-builder'),
			'excerpt' =>  __('Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa','visual-builder'),
		 
			),
		'l'.wp_rand(100000000, 999999999)	=> array( 
"image"				=>  VISUALBUILDER_DIR.'assets/image/image_mini.jpg',
			'title' =>  __('Lorem ipsum dolor sit amet','visual-builder'),
			'excerpt' =>  __('Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa','visual-builder'),
 			),
		'l'.wp_rand(100000000, 999999999)	=> array( 
		"image"				=>  VISUALBUILDER_DIR.'assets/image/image_mini.jpg',
			'title' =>  __('Lorem ipsum dolor sit amet','visual-builder'),
			'excerpt' =>  __('Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa','visual-builder'),
 			), 		 
		 
		 
	);	 
 	$option['image_box_list']=[
		"name"					=> __('Image Box','visual-builder'),
   		"type"					=> "list",
   		"preview_title"					=> "title",
   		"full_width"					=> true,
   		"not_preview"					=> true,
   		"options"					=> $list,
		"default" =>$default,
	];
 		 
 	$option['image_size']=[
		"name"					=> __('Image Size','visual-builder'),
   		"type"					=> "select",
   		"options"				=> "image_size",
   	];

	$option['html_tag']= array( 
		"name"			=> __('HTML Tag','visual-builder'),
   		"type"			=> "select",
  		"preview"				=> true,
  		"options"		=>  array( 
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
 		  
	);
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
  		"default"				=>  array(
										'layout'	=>'top',
										'grid'		=>'3'
									),
  		"options"				=> "module", 
  		
	];
  
	  
	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Box Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/ 
	 $option['box_style']=
	[
		"name"					=>  __('Box Style','visual-builder'),
   		"type"					=> "total_control",
		"preview"				=> 	true,
		"prefix"				=> 	'',
 		"group"					=>  __('Box Style','visual-builder'),
  		"options"				=> "box_normal_style", 
		"default"				=> 	array(
										'box'=> 'none'
									),
 		"remove_options"		=>  array('box_style_heading'),
		
	];	    
  
	$option['item_box_style']=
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
 		"remove_options"		=>  array('item_style_heading','between'),
 		
	];	      
   	
 	/*************************************************************************************************************************************************************************
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
																		Image Style
	--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
	**************************************************************************************************************************************************************************/ 
 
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
	
 
	 
	$option['element']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "element", 
  	];	 
	 
 		 
 	  													 
									 
 												
    
	$global['multiple_image_box']['options']=$option;
     return $global;
} 
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		multiple_image_box Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_multiple_image_box_config' ) ) {
add_filter('vb_element_multiple_image_box', 'vb_multiple_image_box_config');
function  vb_multiple_image_box_config( $args=array() ) {
  
	extract(vb_extract($args));
  
 	$classes = array(
 		'vb-multiple-image-box',
		'vb-item-wrapper',
		vb_box_class($data),
  		vb_module_class($data),
   		vb_button_class($data),
  	);
	 ?>
	<div class="<?php echo  esc_attr(join( ' ', $classes ));?>">

	<div class="vb-item-wrap">
		<div class="vb-item-list <?php echo esc_attr(vb_item_list_class($data));?>">
			<?php
            if(!empty($data['image_box_list'])){
            foreach($data['image_box_list'] as $value){
               if(is_array(vb_empty($value,'image'))){
 				  $value['image']=vb_empty_2($value,'image','id',vb_empty_2($value,'image','url'));
 			   }
			   
			   	$value['image_size'] =vb_empty($data,'image_size','full');
                $value['image_stretch'] =vb_empty($data,'image_stretch','auto');
          		  ?>
                <div class="vb-item vb-aw">
                <div class="vb-post-image  ">
                    <?php if(!empty($value['image'])) vb_element_image($value);?>
                     <div class="vb-details vb-aw">
                        <?php 
                        if(!empty($value['title'])) vb_element_title($value);
                        if(!empty($value['excerpt'])) vb_element_excerpt($value);
                        if(!empty($value['button'])) vb_element_button($value);
                        ?>
                    </div>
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
 																		multiple_image_box Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_multiple_image_box_css' ) ) {
add_filter('vb_element_css_multiple_image_box', 'vb_multiple_image_box_css');
function  vb_multiple_image_box_css( $args=array() ) {
	extract(vb_extract($args));
 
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
 																		multiple_image_box Css
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_multiple_image_box_style' ) ) {
add_filter('vb_element_style_multiple_image_box', 'vb_multiple_image_box_style');
function  vb_multiple_image_box_style( $args=array() ) {
	extract(vb_extract($args));
	$css='';
	$item_css='';
	$style=array();
	
	if(!empty($data['image_box_list'])){
 	foreach($data['image_box_list'] as $value){
   		$style=vb_icon_fontfamily($style,$value,'button_icon');
 	}
	}
	$style=vb_fontfamily_style($style,$data); 
   	return $style;
 
} 
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																		multiple_image_box JS
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_preview_multiple_image_box' ) ) {
 add_action('vb_preview_element','vb_preview_multiple_image_box');
function  vb_preview_multiple_image_box() {
	?>
	<script type="text/javascript" >
 	jQuery(document).ready(function($) {
	 	vb_preview_element_css['multiple_image_box'] = function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
			var $wrapper =$args.wrapper+' .vb-el-'+$key;
			var $data =$args.data;
			var $responsive =$args.responsive;
			
 			var $css='';
			var $item_css='';
	 		$item_css+= vb_module_style_css($data,$responsive); 
   			$item_css+= vb_box_style_css($data,$responsive); 
		  	$item_css+= vb_image_style_css($data,$responsive); 
			$item_css+=vb_style_css('--vb-tl',$data,'title',$responsive);
			$item_css+=vb_style_css('--vb-ex',$data,'excerpt',$responsive);
			$item_css+=vb_style_css('--vb-btn',$data,'button',$responsive); 
 			$css+=vb_item_css($wrapper,$item_css);
 		 
			return vb_isset($css);
		
		};
		 
		vb_preview_element_style['multiple_image_box'] = function($object_args){
			var $args =Object.assign({}, $object_args);
			var $key =$args.key;
 			var $data =$args.data;
  			var $style = {};
			if(vb_empty($data,'image_box_list')){			
			jQuery.each($data.image_box_list, function ($id, $data) {
  				$style=vb_icon_fontfamily($style,$data,'button_icon');
 			});	
			}
 			$style=vb_fontfamily_style($style,$data); 
 			return vb_isset($style);
 		
		};
		
	  
		vb_preview_element_js['multiple_image_box'] = function($object_args){
			
			var $args =Object.assign({}, $object_args);
			
			var $key =$args.key;
			var $wrapper=$args.wrapper.find('.vb-el-'+$key+' > .vb-multiple-image-box');
			
  			var $data =$args.data;
 			var $count=0;
			if(vb_empty($data,'image_box_list')){			
			jQuery.each($data.image_box_list, function ($id, $value) {
				$count++;
				$value['html_tag'] =vb_isset($data,'html_tag');
	
				var $html='';
				 $html+=$().vb_element_title($value);
				 $html+=$().vb_element_excerpt($value);
				 $html+=$().vb_element_button($value);
 		 
				var $post = $wrapper.find('.vb-item-list > div:nth-child('+$count+') .vb-post-image .vb-details');
				var $multiple_image_box=$post.html();
				if($multiple_image_box!==$html){
					$post.html('').append($html);
				} 
         	 });
			} 
	 
			$wrapper.vb_module_class_js($data);
			$wrapper.vb_box_class_js($data);
			$wrapper.vb_button_class_js($data); 
			$wrapper.vb_image_class_js($data);
         
 	  }; 
	 }); 

	</script>
	<?php
 
}

}
 