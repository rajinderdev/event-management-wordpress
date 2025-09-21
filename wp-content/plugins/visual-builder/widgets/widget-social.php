<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Register Widget social
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 if ( !function_exists ( "vb_register_widget_social" )){
add_action( 'widgets_init', 'vb_register_widget_social' );
function vb_register_widget_social() {
    register_widget( 'vb_widget_social' );
}
}
if ( ! class_exists( 'vb_widget_social' ) ) {
class vb_widget_social extends WP_Widget {
 	function __construct() {
		if(has_filter('vb_theme_slug')){
			$slug=__('Theme','visual-builder');
		}else{
			$slug=__('Visual Builder','visual-builder');	
		}
		parent::__construct(
			'vb_social',
			 $slug.' - '.  __('Social Profiles', 'visual-builder') 
		);
	}
	public function option(){
 
	  	$option=[]; 
 	  	$social= vb_social_options([]);
 		return $social['social']['options'];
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
				'id'	=>'social' ,
				'data'	=>$instance ,
				'wrapper' => 'body:is(body) '
	
		] ; 
		$classes = array(
				'vb-widget-social',
				'vb-item-wrapper',
				vb_box_class($instance,'social'),
		);
   			 
		echo '<div class="vb-el-'.esc_attr($key).' vb-element-social vb-aw">';
		?>
		 
			<div class="<?php echo  esc_attr(join( ' ', $classes ));?>">
 				<?php
                vb_tbox($instance);
                vb_social_config($args);
                ?>
            </div>
		 
         <?php 
		vb_elementor_inline_css($args);
 		echo '</div>';
 	}
}
}