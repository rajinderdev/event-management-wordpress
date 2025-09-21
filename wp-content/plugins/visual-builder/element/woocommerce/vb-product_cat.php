<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																 Product Options
																		
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
 if( ! function_exists( 'vb_product_cat_options' ) ) {
add_filter('vb_element_options', 'vb_product_cat_options');
function vb_product_cat_options($global) {
 
 	$global['product_cat'] = 
	[
		'name'			=> 	esc_html__('Product Categories','visual-builder'),
 		'img'			=>  VISUALBUILDER_DIR.'framework/assets/image/element/woocommerce/product_cat.png',
 		'type'			=>  'element',
		'group'				=>__( 'Woocommerce', 'visual-builder' ), 
   	]; 
	 
 	$option=[];
  	$tbox_text = vb_translate_default('product_categories');		
   
  	include VISUALBUILDER_PATH . 'element/woocommerce/product_cat/product_cat-query.php'; 
  	include VISUALBUILDER_PATH . 'element/woocommerce/product/product-tbox.php';
	include VISUALBUILDER_PATH . 'element/woocommerce/product_cat/product_cat-general.php';
	include VISUALBUILDER_PATH . 'element/woocommerce/product/product-layout.php';
	include VISUALBUILDER_PATH . 'element/woocommerce/product_cat/product_cat-style.php';
	
 	$option['element']=
	[
  		"type"					=> "total_control",
		"preview"				=> 	true,
  		"options"				=> "element", 
  	];	  				  						
    
	$global['product_cat']['options']=$option;
     return $global;
} 
 }
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																 Product Config
																		
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if( ! function_exists( 'vb_product_cat_config' ) ) {
add_filter('vb_element_product_cat', 'vb_product_cat_config');
function  vb_product_cat_config( $args=array() ) {
  
	extract(vb_extract($args));
	$data=is_array($data)?$data:array();
	
  
 	$classes = array(
 		'vb-product',
 		'vb-item-wrapper',
  		vb_module_class($data,'product_cat'),
    	vb_box_class($data,'product'),
		'vb-product'
  	);
	 
	
	$terms = get_terms(vb_product_cat_terms_args($data));
  	 ?>
	<div class="<?php echo  esc_attr(join( ' ', $classes ));?>">
         <?php vb_tbox($data);?>
        <div class="vb-item-content">
        <div class="vb-item-wrap">
            <div class="vb-item-list <?php echo esc_attr(vb_item_list_class($data));?>">
				<?php 
                foreach ( $terms as $term ) { 
					vb_product_cat_module($term,$data);
                }
                ?>  
			</div>	
			</div>	
        </div>
 
	</div>	
<?php
}
}


  