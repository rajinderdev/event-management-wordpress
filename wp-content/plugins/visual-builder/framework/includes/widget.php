<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																			Widget Form
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_widget_form' ) ) {
function vb_widget_form($data,$bass='',$number='',$options=[]) {
    $title = vb_empty($data,'tbox_text');
	?>
	
	<div id="vb-widget-<?php echo esc_attr($bass); ?>-<?php echo esc_attr($number); ?>" class="vb_admin vb_widget_panel vb_panel" >
	 
	<?php	$settings=[
			'id'=>$bass,
			'number'=>$number,
			'options'=>$options,
	];
	?>
    
 	<div class="vb_widget_options"><?php echo wp_kses(vb_validate_decode_code(vb_encode($settings,'op')),vb_kses());?></div>
	<data class="vb_widget_data"><?php echo  wp_kses(vb_validate_decode_code(vb_encode($data,'dt')),vb_kses());?></data>
     <input type="hidden"  class="widefat" id="widget-<?php echo esc_attr($bass);?>-<?php echo esc_attr($number);?>-title"  name="widget-<?php echo esc_attr($bass.'['.$number.'][title]'); ?>"value="<?php echo esc_html($title);?>"> 	
 	<div class="vb_builder">
	 
 	</div>
   
	</div>
	<script>
    jQuery(function($) {
        var $panel = $('#vb-widget-<?php echo esc_attr($bass); ?>-<?php echo esc_attr($number); ?>').vb_widget_builder_options();
    });
    </script>
    
    <?php
}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																			Widget Builder Has Tabs
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_widget_builder_has_tabs' ) ) {
function vb_widget_builder_has_tabs($settings=[]){
  	
	$tab = array();
	foreach ($settings as $id=> $option) {
 		$name = '';
		$key = '';
		if (!empty($option['group'])) {
			$name = $option['group'];
            $key = sanitize_title($option['group']);
            $tab[$key] = $name;
        } else {
            $name = 'General'; 
            $tab['general'] = $name;
        }
    }
    return $tab; 

}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																			Widget Builder Tabs
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_widget_builder_tabs' ) ) {
function vb_widget_builder_tabs( $settings=array()) {
 	$html = '';
    $array_tab = vb_widget_builder_has_tabs($settings);
	$count_tab = 0;
     echo '<div class="vb_title_tabs">';
     foreach ($array_tab as $key => $tabs) {
        $count_tab++;
        $tab_active = $count_tab === 1 ? 'vb_layout_active' : '';
        echo '<a class="vb_tab_' .esc_attr($key) . ' ' .esc_attr($tab_active) . '" data-id="' .esc_attr($key) . '">'.esc_html($tabs).'</a>';
    }
	echo '</div>'; 

}
}
/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																			Widget Builder Content
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_widget_builder_content' ) ) {
function vb_widget_builder_content($data='',$bass='',$number='',$settings=[]) {
    $data_value = '';
    $value = ''; 
	$html = '';
    $array_tab = vb_widget_builder_has_tabs($settings);
    $count_container = 0;

    foreach ($array_tab as $key => $tabs) {
        $count_container++;
         $group_active = $count_container === 1 ? 'vb_layout_group_active' : '';
        echo '<header class="vb_options_wrap ' . esc_attr($group_active) . '" data-tab="' . esc_attr($key) . '">';

        foreach ($settings as $id => $option) {
            $general = isset($option['group']) ? sanitize_title($option['group']) : 'general';
            if ($key === $general && isset($id) && isset($option['type'])) {
				$child_id = 'widget-'.$bass.'[' .$number.']['.$id.']';
				vb_control(vb_isset($data,$id),$child_id,  $option);
            }
        }

		echo '</header>';
	}
}
}

/*************************************************************************************************************************************************************************
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
 																			Widget Default
--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
**************************************************************************************************************************************************************************/ 
if( ! function_exists( 'vb_widget_default' ) ) {

function vb_widget_default($options=[]) {
    $value_default = [];
  
    if (isset($options) && is_array($options)) {
        foreach ($options  as $index => $option) {
            if (isset($option['type']) && $option['type'] === 'total_control') {
                if (isset($option['default']) && is_array($option['default'])) {
                    foreach ($option['default'] as $default_index => $default_option) {
                        $value_default[$default_index] = $default_option;
                    }
                }
            } else {
                if (isset($option['default'])) {
                    $value_default[$index] = $option['default'];
                }
            }
        }
    }

    return $value_default;
}
}
