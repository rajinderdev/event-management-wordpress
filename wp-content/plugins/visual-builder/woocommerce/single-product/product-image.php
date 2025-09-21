<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																Woocommerce Show Product Images
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 if( ! function_exists( 'vb_woocommerce_show_product_images' ) ) {
function vb_woocommerce_show_product_images($data=array(),$preview='') {
if ( function_exists( "is_woocommerce" ) ) {

	$layout=vb_empty($data,'layout','normal');
	 
 	$classes='';
	$classes = array(
		'vb-image-slider',
		'vb-item-wrapper',
		'vb-slider-'.vb_empty($data,'image_stretch','auto'),
 		vb_slider_class($data),
   	 
 	); 
 	if($layout==='vertical-start' || $layout==='vertical-end' ){
		$classes[]='vb-slider-'.$layout;
	}
	$gallery_image='';
 	if(!empty($preview)){
		if(vb_empty($data,'image')){
 			$thumbnail_image  = reset(vb_empty($data,'image'));
   			$gallery_image = count(vb_empty($data,'image')) >1 ? vb_empty($data,'image'):'';
		}else{
			$thumbnail_image=vb_empty($data,'fallback_image' );
			$gallery_image=array();
			
		}
 
	}else{
		global $product;
 		$thumbnail_image =has_post_thumbnail()?get_post_thumbnail_id():vb_empty($data,'fallback_image' );
  		$gallery_image = !empty($product)?$product->get_gallery_image_ids():array();
		$gallery_image = array_merge( array( $thumbnail_image ), $gallery_image );

  	}
  	
	if(!empty($gallery_image) && count($gallery_image) >1){
	?>
  	<div class="<?php echo  esc_attr(join( ' ', $classes ));?>">	
  		
		<div class="vb-slider-content">
        <div class="vb-item-list">
			<?php
            if(!empty($gallery_image)){
            foreach($gallery_image as $value){
                
            ?>
                <div class="vb-item vb-aw">
                <div class="vb-post-gallery  ">
                
                    <?php 
                     $image['image']=$value;
                     $image['image_size']=vb_empty($data,'image_size');
                     $image['link_to']=vb_empty($data,'link_to');
                     $image['lightbox']=vb_empty($data,'lightbox');
                     $image['caption']=vb_empty($data,'caption');
 					$image['image_stretch'] = vb_empty($data,'image_stretch','auto');
					$image['lightbox_button'] = vb_empty($data,'lightbox_button','show');
					
					$image['zoomove']=vb_empty($data,'zoomove','show');
                    if(!empty($image['image'])) vb_element_image($image,true);?>
                     
                </div>	
                </div>	
          
            <?php  
            }
            }?>
            
    	</div>	
        
        <?php  vb_product_sale($data,$preview);?>
        <?php  vb_product_featured($data,$preview);?>
        <?php if(vb_empty($data,'lightbox_button','show')=='show'){?>
		<div class="vb-btn-lightbox vb-btn-icon <?php echo esc_attr(vb_empty($data,'lightbox_button_icon','vbicon-search-1'));?>"></div>
		<?php }?>
        <?php vb_arrows($data);?>
        <?php 
		if($layout!=='normal'){
		vb_thumbnail_arrows($data);
		}?>
 
         
        <?php
  		$layout=vb_empty($data,'layout','normal');
        $thumbItem = vb_empty($data,'thumbnail_item', 5);
        $thumbItem_tablet = vb_empty($data,'thumbnail_item_tablet',  vb_grid_responsive($thumbItem,'tablet','gallery') );
        $thumbItem_mobile = vb_empty($data,'thumbnail_item_mobile',  vb_grid_responsive($thumbItem,'mobile','gallery') );
		
 
		
		
 		$slider_options = array();
         if($layout == 'horizontal') {
            $slider_options['gallery']= true;
            $slider_options['gallery_thumb']= true;
			$slider_options['pager']=   true ;
			$slider_options['thumbItem']= $thumbItem;
          }elseif($layout == 'vertical-start' || $layout == 'vertical-end') {
 			$slider_options['gallery']= true;
            $slider_options['gallery_thumb']= true;
            $slider_options['vertical']= true;
			$slider_options['thumbItem']= $thumbItem;
 			$slider_options['pager']=  true ;
        } 
		
		 
 		 $slider_options['responsive'] =   array(   
                array( 
                    "breakpoint"		=> 1024,
                    "settings"			=> 
                        array( 
                            "thumbItem"			=> (int)$thumbItem_tablet ,
                           ),
                ),
                array( 
                    "breakpoint"		=> 767,
                    "settings"			=> 
                        array( 
                             "thumbItem"			=>(int)$thumbItem_mobile,
                           ),
                )
                 
                
        ); 	
  		$slider_options['image_stretch']=vb_empty($data,'image_stretch','auto');
 		
	    vb_lightslider($data,$slider_options);
		?>
    	</div>	
	</div>	
	<?php
	}else{?>
		
        <div class="vb-image-wrap">
        <?php
		$image['image']=$thumbnail_image;
		$image['image_size']=vb_empty($data,'image_size');
		$image['zoomove']=vb_empty($data,'zoomove','show');
		$image['image_stretch'] = vb_empty($data,'image_stretch','auto');
		$image['lightbox_button'] = vb_empty($data,'lightbox_button','show');
 		vb_element_image($image,true);
		
			$product_data=vb_theme_single_product_args();
	global $product_data;

		?>		
		<?php  vb_product_sale($preview);?>
        <?php  vb_product_featured($preview);?>
       
        <?php if(vb_empty($data,'lightbox_button','show')=='show'){?>
		<div class="vb-btn-lightbox vb-btn-icon <?php echo esc_attr(vb_empty($data,'lightbox_button_icon','vbicon-search-1'));?>"></div>
		<?php }?>
		</div>
		
	<?php
	$product_data=array();

	}
   
}
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																Theme Woocommerce Show Product Images
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 if( ! function_exists( 'vb_theme_woocommerce_show_product_images' ) ) {
function vb_theme_woocommerce_show_product_images($data=array()) {
if ( function_exists( "is_woocommerce" ) ) {

  	$images_data=array(
	 	"fallback_image"		=>  vb_theme_option('single_product_images_fallback_image'),
	 	"image_size"			=>  vb_theme_option('single_product_images_image_size'),
	 	"link_to"				=>  vb_theme_option('single_product_images_link_to'),
	 	"lightbox"				=>  vb_theme_option('single_product_images_lightbox')=='enable'?true:'',
	 	"lightbox_button"		=>  vb_theme_option('single_product_images_lightbox_button'),
 	 	"zoomove"				=>  vb_theme_option('single_product_images_zoomove'),
	 	"zoomove_size"			=>  vb_theme_option('single_product_images_zoomove_size'),
  	 	"layout"				=>  vb_theme_option('single_product_images_layout'),
  	 	"arrows"				=> vb_theme_option('single_product_images_arrows')=='show'?true:'',
  	 	"arrows_visibility"		=>  vb_theme_option('single_product_images_arrows_visibility'),
		
	 	"thumbnail_item"		=>  vb_theme_option('single_product_images_thumbnail_item'),
	 	"thumbnail_item_tablet"		=>  vb_theme_option('single_product_images_thumbnail_item_tablet'),
	 	"thumbnail_item_mobile"		=>  vb_theme_option('single_product_images_thumbnail_item_mobile'), 
 		
	 	"effect"				=>  "fade",
  	 	"image_stretch"			=>  vb_theme_option('single_product_images_stretch'),
   		
 	 	"sale_type"				=>  vb_theme_option('single_product_sale_type'),
 	 	"featured_type"			=>  vb_theme_option('single_product_featured_type'),
		 
 		 
 	);
	
   
		
 	echo '<div class="vb-el-single-product-images vb-element-single_product_images vb-aw">';
	vb_woocommerce_show_product_images($images_data);	
	echo '</div>';
	 
}
}
}

 
 