<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Register Widget blog
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 if ( !function_exists ( "vb_register_widget_blog_tag" )){
add_action( 'widgets_init', 'vb_register_widget_blog_tag' );
function vb_register_widget_blog_tag() {
    register_widget( 'vb_widget_blog_tag' );
}
}
if ( ! class_exists( 'vb_widget_blog_tag' ) ) {
class vb_widget_blog_tag extends WP_Widget {
 	function __construct() {
		if(has_filter('vb_theme_slug')){
			$slug=__('Theme','visual-builder');
		}else{
			$slug=__('Visual Builder','visual-builder');	
		}
		parent::__construct(
			'vb_blog_tag',
			 $slug.' - '.  __('Blog Tags', 'visual-builder') 
		);
	}
	public function option(){
 
	  $blog= vb_blog_tag_options([]);
 		return $blog['blog_tag']['options'];
    }	
	
   /********** Update the widget info from the admin panel *******/
 	public function update( $new_instance, $old_instance ) {
	 $new_instance['title']= sanitize_text_field($new_instance['tbox_text']);
       return vb_removeEmptyValues($new_instance);
  	}
 	/********** Display the widget update form *******/
 	public function form( $instance ) { 
  		$defaults = vb_widget_default($this->option());
 		$instance = wp_parse_args( (array) $instance, $defaults );
 		vb_widget_form($instance,$this->id_base,$this->number,$this->option());
  	}	
    /**********  The widget For Display *******/
 	public function widget( $args, $instance ) {
		extract( $args );
		$key='widget_'.$this->id_base.'_'.$this->number;
		$args=[
				'key'	=> $key,
				'id'	=>'blog_tag' ,
				'data'	=>$instance ,
					'wrapper' => 'body:is(body) '
			
		] ;
   			 
		echo '<div class="vb-el-'.esc_attr($key).' vb-element-blog_tag vb-aw">';
			vb_blog_tag_config($args);
			vb_elementor_inline_css($args);
		echo '</div>';
 	}
}
}