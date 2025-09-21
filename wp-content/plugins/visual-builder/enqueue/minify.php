<?php
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	All Minify
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_all_minify' ) ) {
add_action( 'after_setup_theme', 'vb_all_minify',999999 );
	
function vb_all_minify() {
 	$minify =vb_minify();
if(!empty($minify)){ 
		vb_minify_css(vb_style_array(),'vb-style-all.min',VISUALBUILDER_FILE.'/assets/css/');
		vb_minify_css(vb_theme_style_array(),'vb-theme-all.min',VISUALBUILDER_FILE.'/theme/assets/css/');
		vb_minify_js(vb_scripts_array(),'vb-script-all.min',VISUALBUILDER_FILE.'/assets/js/');
 	}
 
}
} 
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

                                                                    Minify CSS

******************************************************************************************************************************************************
*****************************************************************************************************************************************************/
if ( ! function_exists( 'vb_minify_css' ) ) {
    function vb_minify_css( $array, $name, $path = '' ) {
        global $wp_filesystem;

        if ( empty( $wp_filesystem ) ) {
            require_once ABSPATH . '/wp-admin/includes/file.php';
            WP_Filesystem();
        }

        if ( ! $wp_filesystem->is_dir( $path ) || ! $wp_filesystem->is_writable( $path ) ) {
            error_log("CSS path not writable: $path");
            return;
        }

        $style = '';
        if ( is_array( $array ) ) {
            foreach ( $array as $key => $value ) {
                $file = $path . $key . '.css';
                if ( $wp_filesystem->exists( $file ) ) {
                    $style .= $wp_filesystem->get_contents( $file );
                } else {
                    error_log("CSS file not found: $file");
                }
            }
        } else {
            $style .= $array;
        }

        $output_file = $path . $name . '.css';
        if ( ! $wp_filesystem->put_contents( $output_file, $style, FS_CHMOD_FILE ) ) {
            error_log("Failed to write CSS file: $output_file");
        }
    }
}

/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

                                                                    Minify JS

******************************************************************************************************************************************************
*****************************************************************************************************************************************************/
if ( ! function_exists( 'vb_minify_js' ) ) {
    function vb_minify_js( $array, $name, $path = '' ) {
        global $wp_filesystem;

        if ( empty( $wp_filesystem ) ) {
            require_once ABSPATH . '/wp-admin/includes/file.php';
            WP_Filesystem();
        }

        if ( ! $wp_filesystem->is_dir( $path ) || ! $wp_filesystem->is_writable( $path ) ) {
            error_log("JS path not writable: $path");
            return;
        }

        $script = '';
        if ( is_array( $array ) ) {
            foreach ( $array as $key => $value ) {
                $file = $path . $key . '.js';
                if ( $wp_filesystem->exists( $file ) ) {
                    $script .= $wp_filesystem->get_contents( $file );
                } else {
                    error_log("JS file not found: $file");
                }
            }
        } else {
            $script .= $array;
        }

        $output_file = $path . $name . '.js';
        if ( ! $wp_filesystem->put_contents( $output_file, $script, FS_CHMOD_FILE ) ) {
            error_log("Failed to write JS file: $output_file");
        }
    }
}