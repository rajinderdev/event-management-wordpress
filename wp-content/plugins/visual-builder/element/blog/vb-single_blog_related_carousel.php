<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
														Single Blog Related Carousel Options
 --------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/  
if( ! function_exists( 'vb_single_blog_related_carousel_options' ) ) {
//add_filter('vb_element_options_vb_single_blog', 'vb_single_blog_related_carousel_options');
function vb_single_blog_related_carousel_options($global) {
 	
	
	$global['single_blog_related_carousel'] = 
	[
		'name'			=> 	esc_html__('Single Blog Related Carousel','visual-builder'),
 		'img'			=>  VISUALBUILDER_DIR.'framework/assets/image/element/blog/single_blog_related_carousel.png',
 		'type'			=>  'element',
		'group'			=>__( 'Blog', 'visual-builder' ), 
   	]; 
 	$option=[];
   
 
	$related_type=true;
 	$tbox=true;
	$tbox_text=vb_translate_default('blog_related');	
   
	$image=true;
	$post_title=true;
	$excerpt=true;
	$meta=true;
	$read_more=true;
	$badge=true;
 	$box=true;
 

  	include VISUALBUILDER_PATH . 'element/blog/blog/blog-query.php';
  	include VISUALBUILDER_PATH . 'element/blog/blog/blog-tbox.php';
	
 	include VISUALBUILDER_PATH . 'element/blog/blog/blog-general.php';
   	include VISUALBUILDER_PATH . 'element/blog/blog/blog-layout.php';
   	include VISUALBUILDER_PATH . 'element/blog/blog/blog-slider.php';
   	include VISUALBUILDER_PATH . 'element/blog/blog/blog-style.php';
   
	 
	$option['element']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "element", 
  	];	  
 												
    
	$global['single_blog_related_carousel']['options']=$option;
     return $global;
} 
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
														Single Blog Related Carousel Config
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/
if( ! function_exists( 'vb_single_blog_related_carousel_config' ) ) {
add_filter('vb_element_single_blog_related_carousel', 'vb_single_blog_related_carousel_config');
function  vb_single_blog_related_carousel_config( $args=array() ) {
  $data=array();
	extract(vb_extract($args));
	$data=is_array($data)?$data:array();
	$data['post_type']='post';
 
 	$classes = array(
 		'vb-blog',
 		'vb-carousel',
 		'vb-blog-related',
		'vb-item-wrapper',
  		vb_module_class($data,'blog'),
    	vb_box_class($data,'blog'),
 		vb_slider_class($data),
   	);
 	 ?>
 	<div class="<?php echo  esc_attr(join( ' ', $classes ));?>">
    
		<?php vb_date_ajax($data);?>
		<?php vb_tbox($data,'blog');?>
    
		<div class="vb-slider-content">
            <div class="vb-item-list">
                <?php vb_post_list($data);?>
            </div>	
     
			<?php 
			if( vb_empty($data,'arrows_position',vb_element_default('arrows_position'))==='content'){
				vb_arrows($data);
			}?>
	 
        
			<?php
             $item = vb_empty($data,'grid',3);
              $slider_options = array( 
                "responsive"		=>  array(  
                    array( 
                        "breakpoint"		=> 1024,
                        "settings"			=> 
                            array( 
                                "item"			=> vb_empty($data,'grid_tablet',vb_grid_responsive($item,'tablet')),
                                 "slideMove"	=> vb_empty($data,'slidemove_tablet',1),
                            ),
                    ),
                    array( 
                        "breakpoint"		=> 767,
                        "settings"			=> 
                            array( 
                                "item"			=> vb_empty($data,'grid_mobile',vb_grid_responsive($item,'mobile')),
                                 "slideMove"	=> vb_empty($data,'slidemove_mobile',1),
                            ),
                    ) ,
                     ),
                    
                    
            ); 	  
            
            $slider_options["item"] = (int)$item;
            $slider_options['slideMove']=   vb_empty($data,'slidemove',1);
          
            vb_lightslider($data,$slider_options);
		?>
		</div>	
 	</div>		
<?php
}
} 