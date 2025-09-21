<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
if( ! function_exists( 'vb_theme_footer' ) ) {
function vb_theme_footer() {
	
?>
	<div id="vb-wrapper-footer">
    	<section class="vb-element-section vb-el-wrapper">
        <div class="vb-container">
 			<div class="vb-content vb-footer-<?php echo esc_attr(vb_theme_option('footer_columns'));?>">

				<?php for ($i = 1; $i <= vb_theme_footer_column_count(); $i++) {?>
					<section class="vb-sidebar vb-aw">
                        <?php if(is_active_sidebar( 'sidebar_footer_'.$i ) ){ dynamic_sidebar('sidebar_footer_'.$i) ; } ;?>
                    </section>
 				<?php }?>
            
       		</div>
         
        
       	</div>
   	 	</section>
        
		<section class="vb-element-section vb-el-footer-button">
        <div class="vb-container">
            <?php if(vb_theme_option('footer_text')){?>
 			<div class="vb-footer-text">
            	<?php echo wp_kses(vb_theme_option('footer_text'),vb_kses());?>
       		</div>
            <?php }?>
		</div>
		</div>
	</div>
    
<?php }   
}
if( ! function_exists( 'vb_theme_footer_column_count' ) ) {

function vb_theme_footer_column_count() {
 $count=1;
$columns =vb_theme_option('footer_columns');	
	switch ( $columns ) {
		case '1':
			$count = 1;
			break;
		case '2':
			$count = 2;
			break;
		case '1-3_2-3':
		case '2-3_1-3':
			$count = 2;  
			break;
		case '4':
			$count = 4;
			break;
		case '1-4_3-4':
		case '3-4_1-4':
			$count = 2;
			break;
		case '2-4_1-4_1-4':
		case '1-4_2-4_1-4':
		case '1-4_1-4_2-4':
			$count = 3;
			break;
		case '5':
			$count = 5;
			break;
		case '6':
			$count = 6;
			break;
		default:
			$count = 1;  
			break;
	
}
	return $count;
}
}
 