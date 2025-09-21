<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																 Elementor Product 
																		
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if ( ! class_exists( 'vb_elementor_product' ) ) {
class vb_elementor_product extends \Elementor\Widget_Base {

	public function get_name() {
		return 'vb_product';
	}

	public function get_title() {
		return __( 'Products', 'visual-builder' );
	}

	public function get_icon() {
		return 'vb_elementor_product';
	}

	public function get_categories() {
		return [ 'visual-builder' ];
	}

	protected function register_controls() {
		$elementor = [];
			
		$query_category=true;
 		$query_category=true;
		$query_brand=true;
 		$tbox_text = vb_translate_default('products');		
 		$tab=true;
		$view_all=true; 
		$pagination=true;
  		 include VISUALBUILDER_PATH . 'elementor/woocommerce/product/elementor-product-query.php';
  		include VISUALBUILDER_PATH . 'elementor/woocommerce/product/elementor-product-tbox.php';
		include VISUALBUILDER_PATH . 'elementor/woocommerce/product/elementor-product-general.php';
 	 	include VISUALBUILDER_PATH . 'elementor/woocommerce/product/elementor-product-pagination.php';
		include VISUALBUILDER_PATH . 'elementor/woocommerce/product/elementor-product-layout.php';
   		include VISUALBUILDER_PATH . 'elementor/woocommerce/product/elementor-product-style.php';
 
	}

	protected function render() {
			$data = $this->get_settings_for_display();
			$args=[
				'key'	=> $this->get_id(),
				'id'	=>'product' 
 			] ;
  			$config_args=$args; 
			$css_args=$args; 

  
 			$config = array(
				'category'						=> vb_elementor_data_select_2($data,'category'),
				'brand'							=> vb_elementor_data_select_2($data,'brand'),
  				'image'							=> vb_elementor_data($data,'image','show','hide'),
				'post_title'					=> vb_elementor_data($data,'post_title','show','hide'),
				'price'							=> vb_elementor_data($data,'price','show','hide'),
				'excerpt'						=> vb_elementor_data($data,'excerpt','show','hide'),
				'product_meta'					=> vb_elementor_data($data,'product_meta','show','hide'),
				'countdown'						=> vb_elementor_data($data,'countdown','show','hide'),
 				'rating'						=> vb_elementor_data($data,'rating','show','hide'),
				'addcompare'					=> vb_elementor_data($data,'addcompare','show','hide'),
				'addwish'						=> vb_elementor_data($data,'addwish','show','hide'),
				'addcart'						=> vb_elementor_data($data,'addcart','show','hide'), 
 				'instock'						=> vb_elementor_data($data,'instock','show','hide'),
				'backorder'						=> vb_elementor_data($data,'backorder','show','hide'),
				'outofstock'					=> vb_elementor_data($data,'outofstock','show','hide'),
				'instock'						=> vb_elementor_data($data,'instock','show','hide'),
				'otherstock'					=> vb_elementor_data($data,'otherstock','show','hide'),
 				'pagination_ajax'				=> vb_elementor_data($data,'pagination_ajax','enable','disable'), 
   			);
  			$config_args['data'] = array_replace($data, $config);
			
  			$css = array(
  				'between_border'				=> vb_elementor_data_between_border($data,'between_border'),
  				'tbox_wrap_align'				=> vb_empty($data,'tbox_wrap_align'),
   			); 
  			$css_args['data'] = $css; 
			echo '<div class="vb-el-'.esc_attr($args['key']).' vb-element-product vb-aw">';
				vb_product_config($config_args);
				vb_elementor_inline_script($this);			
				vb_elementor_inline_css($css_args);
			echo '</div>';
 		}
	}

	\Elementor\Plugin::instance()->widgets_manager->register( new \vb_elementor_product() );
}

 