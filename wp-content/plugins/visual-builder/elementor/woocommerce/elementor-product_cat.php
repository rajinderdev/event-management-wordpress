<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																 Elementor Product 
																		
*////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// 
if ( ! class_exists( 'vb_elementor_product_cat' ) ) {
class vb_elementor_product_cat extends \Elementor\Widget_Base {

	public function get_name() {
		return 'vb_product_cat';
	}

	public function get_title() {
		return __( 'Product Categories', 'visual-builder' );
	}


	public function get_icon() {
		return 'vb_elementor_product_cat';
	}

	public function get_categories() {
		return [ 'visual-builder' ];
	}

	protected function register_controls() {
		$elementor = [];
			 
  		$tbox_text = vb_translate_default('product_categories');		
   	 	include VISUALBUILDER_PATH . 'elementor/woocommerce/product_cat/elementor-product_cat-query.php';
  		include VISUALBUILDER_PATH . 'elementor/woocommerce/product/elementor-product-tbox.php';
		include VISUALBUILDER_PATH . 'elementor/woocommerce/product_cat/elementor-product_cat-general.php';
	 	include VISUALBUILDER_PATH . 'elementor/woocommerce/product/elementor-product-layout.php';
   		include VISUALBUILDER_PATH . 'elementor/woocommerce/product_cat/elementor-product_cat-style.php';
 
 		}

		protected function render() {
			$data = $this->get_settings_for_display();
			$args=[
				'key'	=> $this->get_id(),
				'id'	=>'product_cat' 
 			] ;
  			$config_args=$args; 
			$css_args=$args; 

  
 			$config = array(
				'category'						=> vb_elementor_data_select_2($data,'category'),
				'brand'							=> vb_elementor_data_select_2($data,'brand'),
   				'image'							=> vb_elementor_data($data,'image','show','hide'),
				'category_title'				=> vb_elementor_data($data,'category_title','show','hide'),
				'category_count'				=> vb_elementor_data($data,'category_count','show','hide'),
			  
   			);
  			$config_args['data'] = array_replace($data, $config);
  			$css = array(
  				'between_border'				=> vb_elementor_data_between_border($data,'between_border'),
  				'tbox_wrap_align'				=> vb_empty($data,'tbox_wrap_align'),
 				
				
  			); 
  			$css_args['data'] = $css;
		
 			echo '<div class="vb-el-'.esc_attr($args['key']).' vb-element-product_cat vb-aw">';
				vb_product_cat_config($config_args);
				vb_elementor_inline_script($this);			
				vb_elementor_inline_css($css_args);
			echo '</div>';
 		}
	}

	\Elementor\Plugin::instance()->widgets_manager->register( new \vb_elementor_product_cat() );
}

 