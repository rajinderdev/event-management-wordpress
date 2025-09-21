<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
 include_once VISUALBUILDER_PATH . 'menu/menu-menu.php';
 include_once VISUALBUILDER_PATH . 'menu/menu-section.php';
 include_once VISUALBUILDER_PATH . 'menu/menu-elementor.php';
 include_once VISUALBUILDER_PATH . 'menu/menu-visualbuilder.php';

 
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Walker Nav Menu
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! class_exists( 'vb_Walker_Nav_Menu' ) ) {
class vb_Walker_Nav_Menu extends Walker {
 
        public $tree_type = array( 'post_type', 'taxonomy', 'custom' );
		public $db_fields = array( 'parent' => 'menu_item_parent', 'id' => 'db_id' );
 		public function start_lvl( &$output, $depth = 0, $args = array() ) {
                $indent = str_repeat("\t", $depth);
				
				$fallback= !empty($args->fallback_cb)?$args->fallback_cb:'';
 
				$drop_first= vb_empty($fallback,'first') && $depth==0?'':'';
                $output .= '<ul class="vb-drop vb-menu '.$drop_first.'">';
				  
	    } 
        public function end_lvl( &$output, $depth = 0, $args = array() ) {
                $indent = str_repeat("\t", $depth);
                $output .= "$indent</ul>\n";
        } 
		
		
        public function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
			if(has_filter('vb_search_ajax')){
 				$atts = array();
				
				$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
                $atts['target'] = ! empty( $item->target )     ? $item->target     : '';
                $atts['rel']    = ! empty( $item->xfn )        ? $item->xfn        : '';
                $atts['href']   = ! empty( $item->url )        ? $item->url        : '';
  				$fallback= !empty($args->fallback_cb)?$args->fallback_cb:'';
				$menu_location = !empty($fallback['menu_location'])?$fallback['menu_location']:'main';
 				if($item->type == 'blog_grid'){
					include  VISUALBUILDER_PATH . '/menu/old_config/blog_grid-start.php';   
				}elseif($item->type == 'widget'){
					include  VISUALBUILDER_PATH . '/menu/old_config/widget-start.php';   
				}elseif($item->type == 'image_text'){
					include  VISUALBUILDER_PATH .'/menu/old_config/image_text-start.php'; 	
					  
 				}elseif($item->type == 'image'){
					include  VISUALBUILDER_PATH . '/menu/old_config/image-start.php';   
 				}elseif($item->type == 'page_builder'){
				 	include  VISUALBUILDER_PATH . '/menu/old_config/page_builder-start.php';  
 				}else if($item->type == 'section'){
					include  VISUALBUILDER_PATH . '/menu/old_config/section-start.php';   
 				}else{  
					if($menu_location=='main'){
 						include  VISUALBUILDER_PATH . '/menu/old_config/main_menu_item-start.php';   
				 
					}
				 }
			}else{
					 
				$type=!empty($item->type)?$item->type:'menu';	 
				ob_start(); 	 
				if(has_filter('vb_menu_start_'.$type)) {
					apply_filters('vb_menu_start_'.$type, $item,$depth, $args, $id);
				}else{
					if(has_filter('vb_menu_start_menu')) {
						apply_filters('vb_menu_start_menu', $item,$depth, $args, $id);
					}
				}
				$output .= apply_filters( 'walker_nav_menu_start_el', ob_get_clean(), $item,$depth, $args, $id );
				}
					 
			}
       
        public function end_el( &$output, $item, $depth = 0, $args = array() ) {
    		
			
			if(has_filter('vb_search_ajax')){
				 if($item->type == 'blog_grid'){
				 }elseif($item->type == 'widget'){
				 }else if($item->type == 'image_text'){
				 }elseif($item->type == 'image'){
				 } elseif($item->type == 'page_builder'){
				 }else if($item->type == 'section'){ 
					include  VISUALBUILDER_PATH .'/menu/old_config/section-end.php';   
				 }else{ 
					$output .= "</li>";
				 }  
			}else{
				$type=!empty($item->type)?$item->type:'menu';	 
				ob_start(); 	 
	 
				if(has_filter('vb_menu_end_'.$type)) {
					apply_filters('vb_menu_end_'.$type, $item,$depth, $args);
				}else{
					if(has_filter('vb_menu_end_menu')) {
						apply_filters('vb_menu_end_menu', $item,$depth, $args);
					}
				}
				$output .= apply_filters( 'walker_nav_menu_end_el', ob_get_clean(), $item, $depth, $args );
			}
 			 
		}
} 
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Menu Data
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_menu_data' ) ) {
function vb_menu_data($item =false,$id=false,$default=false) {
	return isset( $item->$id ) ? $item->$id : $default;
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																Icon Enqueue
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_icon_enqueue' ) ) {
function vb_icon_enqueue($icon='') {
	$style =array();
 	$style=vb_icon_fontfamily(array(),$icon) ;
 		foreach($style as $id => $href){
			wp_enqueue_style($id,$href,'',1,false);
		
	}
  
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																Nav Menu Width
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_nav_menu_width' ) ) {
function vb_nav_menu_width($name='',$size=false) {
	if($size=='200'){
 		return $name.'-wt:200px;';
	}elseif($size=='300'){
 		return $name.'-wt:300px;';
	}elseif($size=='400'){
 		return $name.'-wt:400px;';
 	}elseif($size=='500'){
 		return $name.'-wt:500px;';
 	}elseif($size=='600'){
 		return $name.'-wt:600px;';
   	}elseif($size=='700'){
 		return $name.'-wt:700px;';
  	}elseif($size=='800'){
 		return $name.'-wt:800px;';
 	}elseif($size=='900'){
 		return $name.'-wt:900px;';
 	}elseif($size=='1000'){
 		return $name.'-wt:1000px;';
 
 	}elseif($size=='full-width'){
 		return  '';
 
 	}else{
 		return '';
	}
 	
} 
}