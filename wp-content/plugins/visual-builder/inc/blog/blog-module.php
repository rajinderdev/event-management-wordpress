<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																	Blog Module 1
 
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_blog_module' ) ) {
function vb_blog_module(){
    ?>
    
	<div class="vb-item vb-aw">
		<div class="vb-post-blog  ">
			<?php vb_blog_thumb(vb_blog_badge_category());?>
            
            <div class="vb-details vb-aw">
                <?php 
                vb_blog_title();
				vb_blog_meta();
				vb_blog_excerpt();
				vb_readmore(); 
            	?>
		</div>
		</div>	
	</div>	

<?php  
} 
}