<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Single Blog Init
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_blog_init' ) ) {
add_action( 'init', 'vb_theme_single_blog_init',999999 );
function vb_theme_single_blog_init() {
	if(has_filter('vb_theme_slug')){
		add_action( 'vb_single_blog_summary', 'vb_theme_single_blog_title', 5 ); 
		add_action( 'vb_single_blog_summary', 'vb_theme_single_blog_meta', 10 ); 
		add_action( 'vb_single_blog_summary', 'vb_theme_single_blog_divider', 15 ); 
		add_action( 'vb_single_blog_summary', 'vb_theme_single_blog_image', 20 ); 
		add_action( 'vb_single_blog_summary', 'vb_theme_single_blog_content', 25 ); 
		add_action( 'vb_single_blog_summary', 'vb_theme_single_blog_tag', 30 ); 
		add_action( 'vb_single_blog_summary', 'vb_theme_single_blog_share', 35 ); 
	
	
		add_action( 'vb_after_single_blog_summary', 'vb_theme_single_blog_navigation', 5 ); 
		add_action( 'vb_after_single_blog_summary', 'vb_theme_single_blog_author_bio', 10 ); 
		add_action( 'vb_after_single_blog_summary', 'vb_theme_single_blog_related', 15 ); 
		add_action( 'vb_after_single_blog_summary', 'vb_theme_single_blog_comments', 20 ); 
	}
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Single Blog Args
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_blog_args' ) ) {
function vb_theme_single_blog_args() {
	$keys = vb_theme_option();
	$args = [];

	foreach ($keys as $key => $value) {
		if (strpos($key, 'single_blog_') === 0) {
			$new_key = str_replace('single_blog_', '', $key);
			if(isset($value)){
			$args[$new_key] = $value;
			}
		}
	}

	return $args;
}
}
 
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

															Theme Single Blog Init
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_blog' ) ) {
function vb_theme_single_blog(){
	
 	echo '<div class="vb-single-blog">';
		do_action( 'vb_before_single_blog_summary' );
		
		echo '<article class="vb-el-single-blog vb-aw '.esc_attr(vb_theme_single_blog_box('class')).'">';
			
			do_action( 'vb_single_blog_summary' );
		
		echo '</article>';
		
		do_action( 'vb_after_single_blog_summary' );
		
		
  	echo '</div>';
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Single Blog Box
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_blog_box' ) ) {
function vb_theme_single_blog_box($class='') {
	
	$blog_box=vb_element_default('blog_box');
	$blog_item_box=vb_element_default('blog_item_box');
  	if($blog_box==='boxed' || $blog_box==='boxed-content'||$blog_item_box=='boxed' || $blog_item_box=='boxed-2' || $blog_item_box=='boxed-3'){
		if($class=='class'){
 			return 'vb-boxed';	
		}else{
 			return 'boxed';	
		}
	}else{
		if($class!=='class'){
 			return 'none';	
 		}
 
 	}
	 
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Single Blog Box
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_blog_divider' ) ) {
function vb_theme_single_blog_divider() {
	echo '<div class="vb-element-divider vb-el-single-blog-divider"><div class="vb-divider"></div></div>';

}
}

 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Single Blog Title
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_blog_title' ) ) {
function vb_theme_single_blog_title() {
	$data=vb_theme_single_blog_args();
 	$title_data=array('data'=>[
		"title_link"				=>  vb_empty($data,'title_link'),
		"html_tag"					=>  vb_empty($data,'title_tag','h1'),
	]);
 	echo '<div class="vb-element-single_blog_title vb-el-single-blog-title">';
		vb_single_blog_title_config($title_data);
	echo '</div>';

}
}

 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Single Blog Meta
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_blog_meta' ) ) {
function vb_theme_single_blog_meta() {
	$data=vb_theme_single_blog_args();
	$meta_data=array('data'=>[
		"meta"						=>  vb_empty($data,'meta'),
		"meta_separator"			=>  vb_empty($data,'meta_separator'),
 	]);
	if(vb_empty($data,'post_meta')=='show'){
		echo '<div class="vb-element-single_blog_meta vb-el-single-blog-meta">';
			vb_single_blog_meta_config($meta_data);
		echo '</div>';
	}

}
}

 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Single Blog Image
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_blog_image' ) ) {
function vb_theme_single_blog_image() {
	echo '<div class="vb-element-single_blog_image vb-el-single-blog-image">';
		vb_single_blog_image_config();
	echo '</div>';

}
}

 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Single Blog Content
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_blog_content' ) ) {
function vb_theme_single_blog_content() {
	echo '<div class="vb-element-single_blog_content vb-el-single-blog-content">';
		vb_single_blog_content_config();
	echo '</div>';
	wp_link_pages();

}
}
function vb_theme_single_blog_link_pages( $args = '' ) {
	$defaults = array(
		'before' => '<div class="vb-post-pagination"><a>' . vb_translate_default('pages').'</a>', 
		'after' => '</div>',
		'text_before' => '',
		'text_after' => '',
		'next_or_number' => 'number', 
		'nextpagelink' =>  vb_translate_default('next').' '.vb_translate_default('page') ,
		'previouspagelink' =>  vb_translate_default('previous').' '.vb_translate_default('page'),
		'pagelink' => '%',
		'echo' => 1
	);

	$r = wp_parse_args( $args, $defaults );
	$r = apply_filters( 'wp_link_pages_args', $r );
	extract( $r, EXTR_SKIP );

	global $page, $numpages, $multipage, $more, $pagenow;

	$output = '';
	if ( $multipage ) {
		if ( 'number' == $next_or_number ) {
			$output .= $before;
			for ( $i = 1; $i < ( $numpages + 1 ); $i = $i + 1 ) {
				$j = str_replace( '%', $i, $pagelink );
				$output .= ' ';
				if ( $i != $page || ( ( ! $more ) && ( $page == 1 ) ) )
					$output .= _wp_link_page( $i );
				else
					$output .= '<span class="current-post-page">';

				$output .= $text_before . $j . $text_after;
				if ( $i != $page || ( ( ! $more ) && ( $page == 1 ) ) )
					$output .= '</a>';
				else
					$output .= '</span>';
			}
			$output .= $after;
		} else {
			if ( $more ) {
				$output .= $before;
				$i = $page - 1;
				if ( $i && $more ) {
					$output .= _wp_link_page( $i );
					$output .= $text_before . $previouspagelink . $text_after . '</a>';
				}
				$i = $page + 1;
				if ( $i <= $numpages && $more ) {
					$output .= _wp_link_page( $i );
					$output .= $text_before . $nextpagelink . $text_after . '</a>';
				}
				$output .= $after;
			}
		}
	} 
	if ( $echo )
		echo wp_kses($output,vb_kses());
	return   $output;
} 
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Single Blog Tag
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_blog_tag' ) ) {
function vb_theme_single_blog_tag() {
	$tag_data=array('data'=>[
		"post_tag_label_type" 					=>  'text',
		"taxonomy_separator"					=>  'none',
	]);	
	 
	if(vb_theme_option('single_blog_tag')==='show'){
            echo '<div class="vb-element-single_blog_tag vb-el-single-blog-tag">';
				vb_single_blog_tag_config($tag_data);
            echo '</div>';
        }
}
}

 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Single Blog Share
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_blog_share' ) ) {
function vb_theme_single_blog_share() {
	if(vb_theme_option('single_blog_share_buttons')==='show'){
		 vb_theme_share_buttons();
 	}
		 
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Single Blog Navigation
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_blog_navigation' ) ) {
function vb_theme_single_blog_navigation() {
	$data=vb_theme_single_blog_args();
	$box=vb_theme_option('blog_box');
	$item_box=vb_theme_option('blog_item_box');
  	if($box==='boxed' || $box==='boxed-content'){
		$box='boxed';
	}	
	
	if($item_box==='boxed' || $item_box==='boxed-2' || $item_box==='boxed-3'){
		$item_box='boxed';
	}	
	$navigation=array('data'=>[
	 	"box"					=>  $box,
	 	"item_box"				=>  $item_box,
	 	"label_type"			=>  vb_empty($data,'navigation_label_type'),
	 	"arrows_type"			=>  vb_empty($data,'navigation_arrows_type'),
	 	"post_title"			=>  vb_empty($data,'navigation_post_title'),
	 	"html_tag"				=>  vb_empty($data,'navigation_post_title_tag','h4'),
 	]);
	if( vb_empty($data,'navigation')==='show'){
		if(vb_theme_single_blog_box()!=='boxed'){	?>
		<div class="vb-element-divider vb-el-single-blog-divider"><div class="vb-divider"></div></div>
		<?php } ?>
		
		<div class="vb-element-single_blog_navigation vb-el-single-blog-navigation">
		<?php vb_single_blog_navigation_config($navigation);?>
		</div>
 	  <?php
	}
  
}
}
 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Single Blog Author Bio
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_blog_author_bio' ) ) {
function vb_theme_single_blog_author_bio() {
	$data=vb_theme_single_blog_args();
	$author_bio=array('data'=>[
		
 	 	"image"				=>  vb_empty($data,'author_image'),
	 	"image_size"		=>  vb_empty($data,'author_image_size'),
	 	"name"				=>  vb_empty($data,'author_name'),
 	 	"html_tag"			=>  vb_empty($data,'author_html_tag'),
	 	"biography"			=>  vb_empty($data,'author_biography'),
	 	"link_to"			=> vb_empty($data,'author_link_to'),
		"box"				=>vb_theme_single_blog_box(),
		
		
 	]);
	
 	if( vb_theme_option('single_blog_author_bio')==='show'){	
	
		if(vb_theme_single_blog_box()!=='boxed'){	?>
		<div class="vb-element-divider vb-el-single-blog-divider"><div class="vb-divider"></div></div>
		<?php } ?>
    
	<div class="vb-element-single_blog_author_bio vb-el-single-blog-author-bio">
	<?php vb_single_blog_author_bio_config($author_bio);?>
	</div> 
    
    <?php
	}

}
}
  /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Single Blog Related
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_blog_related' ) ) {
function vb_theme_single_blog_related(){
 
	$keys = vb_theme_option();
	$args = [];

	foreach ($keys as $key => $value) {
		if (strpos($key, 'single_blog_related_') === 0) {
			$new_key = str_replace('single_blog_related_', '', $key);
			if(isset($value)){
			$args[$new_key] = $value;
			}
		}
	}	
	$args['tbox_text']=vb_translate_default('blog_related');
	$args['ignore_sticky_posts']='1';
 
 	$data=[
 		'none_ajax'				=>  true, 
 		'data'					=>  $args, 
 		 
 	];
	if( vb_theme_option('single_blog_related')==='show'){	

    echo '<div class="vb-el-single-blog-related vb-element-single_blog_related vb-aw">';
	vb_single_blog_related_config($data);
	echo '</div>';
	}
 			
}
}
  /*****************************************************************************************************************************************************
******************************************************************************************************************************************************
 
																 Theme Single Blog Comments
 
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_theme_single_blog_comments' ) ) {
function vb_theme_single_blog_comments(){
 	
	wp_reset_postdata();
 
	if( vb_theme_option('single_blog_comments')==='show'){
  	?> 
 	  
 	<?php comments_template();?>
 
	<?php 
	
	wp_reset_postdata();
	}
}
}