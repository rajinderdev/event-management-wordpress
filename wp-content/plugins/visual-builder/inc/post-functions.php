<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
if( ! function_exists( 'vb_post_list' ) ) {
function vb_verify_secure_data($base64, $sign) {
    $expected = hash_hmac('sha256', $base64, vb_get_secret_key());
    return hash_equals($expected, $sign);
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Post List
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

if( ! function_exists( 'vb_post_list' ) ) {
function vb_post_list($data=''){
	
 	if(!empty(filter_input(INPUT_POST, 'post_ajax', FILTER_VALIDATE_BOOLEAN))){ 
 		if ( !isset($_POST['_wpnonce']) ) {
		if ( wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'vb_nonce') ) {
			return;  
		}
		}
		
		$base64= !empty($_POST['base64'])?sanitize_text_field(wp_unslash($_POST['base64'])):'';
		$secret_key= !empty($_POST['secret_key']) ? sanitize_text_field(wp_unslash($_POST['secret_key'])):'';
   
		if (!vb_verify_secure_data($base64, $secret_key)) {
		return;
   		}else{
  			$data =vb_decode(vb_validate_decode_code(wp_unslash(base64_decode($base64))),'dt');
			$tab_key= !empty($_POST['tab_key']) ? sanitize_text_field(wp_unslash($_POST['tab_key'])):'';
 			$data=vb_date_tab($data,$tab_key);
  		}
		ob_start();  
	}
 	 $post_data='';
  	global $post_data;
 	$post_data=$data; 
 	$post_type = vb_empty($post_data,'post_type');
 	if($post_type==='post'){
		vb_blog_list();
	}
	if($post_type==='product'){
		vb_product_list();
	}
	 
	 
	if(!empty(filter_input(INPUT_POST, 'post_ajax', FILTER_VALIDATE_BOOLEAN))){ 
	    $html_output = ob_get_clean(); 
 		$pageNumber = !empty($_POST['pageNumber']) ?(int) $_POST['pageNumber']:1;
 		$max_page =vb_query($post_data)->max_num_pages;
		 $is_last_page = ($max_page === $pageNumber);

        wp_send_json_success([
            'html' => $html_output,
            'last_page' => $is_last_page,
        ]);
        wp_die();
	}
  	$post_data='';

}
 
add_action('wp_ajax_nopriv_vb_post_list', 'vb_post_list');
add_action('wp_ajax_vb_post_list', 'vb_post_list'); 
}

 
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																	Date Ajax
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_date_ajax' ) ) {
function vb_date_ajax($data=array()){
	
	if(empty($data['none_ajax'])){
	$data['max_page']=vb_query($data)->max_num_pages;
	$tab=vb_empty($data,'tabs');
	$tabs=vb_empty($data,'tabs');
	
	if(!empty($tab) && !empty($tabs) &&  is_array($tabs)  ){
	foreach ($tabs as  $key => $value) : 
		$tab_data = array_replace($data, $value);
 		$data['tabs'][$key]['max_page']=vb_query($tab_data)->max_num_pages;

	endforeach;
	} 
		 
  	$base64 = base64_encode(vb_encode(vb_removeEmptyValues($data),'dt'));
	$signature = hash_hmac('sha256', $base64, vb_get_secret_key());
	 	 
	echo '<div class="vb-data-ajax"  secret-key="'.esc_attr($signature).'">'.esc_html($base64).'</div>';
 
	}
 
}
}

if( ! function_exists( 'vb_date_tab' ) ) {
function vb_date_tab($data=[],$tab_key=''){
 	
	if($tab_key!=='all' && !empty($tab_key) ){
		$tab_data= $data['tabs'][$tab_key];
		$data=array_replace($data,$data['tabs'][$tab_key]);
	}
	return $data;
		
 
}
}
 /********************************************************************************************************************************************
******************************************************************************************************************************************************

																Title Box
																		
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_tbox') ) {
function vb_tbox($data='',$id=''){
	$default_tbox_icon_type=!empty($id)?vb_element_default($id.'_tbox_icon_type'):'';
	$default_tbox_icon=!empty($id)?vb_element_default($id.'_tbox_icon'):'';
 
 	$tbox_text=vb_empty($data,'tbox_text');
  	$tbox_icon_type=vb_empty($data,'tbox_icon_type',$default_tbox_icon_type);
  	$tbox_icon=$tbox_icon_type==='icon'?vb_empty($data,'tbox_icon',$default_tbox_icon):'';
 	$tbox_tag=vb_empty($data,'tbox_tag','h3');
	 
 	$tab=vb_empty($data,'tab');
	
  	$tabs=vb_empty($data,'tabs');
  	$tab_all_text=vb_empty($data,'tab_all_text',vb_translate_default('all'));
	$tab_icon_type=vb_empty($data,'tab_icon_type',vb_element_default('tab_icon_type'));
  	$tab_all_icon=$tab_icon_type==='icon'?vb_empty($data,'tab_all_icon'):'';
 
 
 
  	$view_all=vb_empty($data,'view_all');
  	$view_all_text=vb_empty($data,'view_all_text',vb_translate_default('view_all'));
 	$view_all_icon_type=vb_empty($data,'view_all_icon_type',vb_element_default('view_all_icon_type'));
 	$view_all_icon=$view_all_icon_type==='icon'?vb_empty($data,'view_all_icon',vb_element_default('view_all_icon')):'';
	
	$view_all_link=array();
	$view_all_link =vb_empty($data,'view_all_link',array());
 	
	if(empty($view_all_link['url'])){
  		 $view_all_link['url'] =vb_query($data,'',true);
	}
  	if(!empty($tbox_text) ||  (!empty($tab) && !empty($tabs) &&  is_array($tabs) ) ||  !empty($view_all) ){
  	echo '<div class="vb-tbox-wrap">';
		echo '<div class="vb-tbox-start"></div>';
	
		if(!empty($tbox_text)){
			echo wp_kses('<'.$tbox_tag.' class="vb-tl-tbox '.esc_attr($tbox_icon).'">',vb_kses());
 			echo wp_kses($tbox_text,vb_kses());
			echo wp_kses('</'.$tbox_tag.'>',vb_kses());
 		
 		}
		echo '<div class="vb-tbox-center"></div>';
 		echo '<div class="vb-tbox-list">';
 		 
        if(!empty($tab) && !empty($tabs) &&  is_array($tabs)  ){
 		 
 		echo '<ul class="vb-tabs">';
		 
		 
		 		echo '<li class="vb-tl-tab vb-tab-active '.esc_attr($tab_all_icon).'"  tab-key="all">';
 				   echo esc_html($tab_all_text);
 			   echo '</li>';
		 
		 
                foreach ($tabs as  $key => $value) : 
                $tab_text = vb_empty($value,'tab_text');
                $tab_icon = $tab_icon_type==='icon'?vb_empty($value,'tab_icon'):'';
 
               echo '<li class="vb-tl-tab '.esc_attr($tab_icon).'" tab-key="'.esc_attr($key).'">';
				   echo  esc_html($tab_text);
 			   echo '</li>';
				endforeach;
                
			echo '</ul>';
		 
		} 
 
	  		
		if(!empty($view_all)){
          		echo wp_kses('<a class="vb-btn-view-all '.esc_attr($view_all_icon).'" '.vb_element_url($view_all_link).' >',vb_kses());
				echo esc_html($view_all_text);
 				echo '</a>';
			}
			
			if( vb_empty($data,'arrows_position',vb_element_default('arrows_position'))==='tbox'){
  				vb_arrows($data);
			} 
           
       echo '</div>'; 
		echo '<div class="vb-tbox-end"></div>';
	echo '</div>';
		 
	}
	
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																	Qurey
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_query' ) ) {
function vb_query($data=array(),$pagenumber= false,$archive_link=false){
  
	if( vb_empty($data,'archive')){
	$page =get_query_var('paged') ? get_query_var('paged') : 1;
	}elseif(!empty($pagenumber)|| vb_empty($data,'pagination_type')==='page_numbers' ){
   		$page = is_front_page() ? get_query_var( 'page') :get_query_var( 'paged');
	}else{
		$pageNumber= wp_unslash(filter_input(INPUT_POST, 'pageNumber', FILTER_VALIDATE_INT));
   		$page = !empty($pageNumber)?$pageNumber : 1;
 	}

	$args['paged']=$page; 
   	$args['posts_per_page']=vb_empty($data,'posts_per_page',6);
 	
	$post_type=vb_empty($data,'post_type');
	$args['post_type'] = $post_type;
	$archive_args['post_type'] =  $post_type;
	$meta_key='meta_key';
	$meta_query='meta_query';
	$post_not_in='post__not_in';
	$tax_query='tax_query';
 	 
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Product
																		
*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

 

	if($post_type=='product'){
 		$product_category = vb_empty($data,'category');
		$product_brand= vb_empty($data,'brand');
 
		$product_orderby = vb_empty($data,'orderby');
		$product_order= vb_empty($data,'order');
 				
 
 		$args['post_type']= 'product';
		$search=vb_empty($data,'search');
		if(isset($search)){
		$args['s']= $search;
		}
 


		if(is_array($product_category)){
			 if(!empty($product_category[0])){
				unset($product_category[0]);
			}
			$args['product_cat']=implode(", ", array_keys($product_category));
			if(!empty($product_category)){
			$archive_args['product_cat'] = implode(", ", array_keys($product_category));
			}
		}else{
			  
			$args['product_cat']=$product_category;
			if(!empty($product_category)){
			$archive_args['product_cat'] = $product_category;
			}
		} 
 			


		if(is_array($product_brand)){
			 if(!empty($product_brand[0])){
				unset($product_brand[0]);
			}
			$args['product_brand']=implode(", ", array_keys($product_brand));
			if(!empty($product_brand)){
			$archive_args['product_brand'] = implode(", ", array_keys($product_brand));
			}
		}else{
			  
			$args['product_brand']=$product_brand;
			if(!empty($product_brand)){
			$archive_args['product_brand'] = $product_brand;
			}
		} 
		
		$args['orderby']= $product_orderby.' date';
		$archive_args['orderby'] = $product_orderby.' date';
		if(!empty($product_orderby)){
			
			if($product_orderby== 'popularity'){
 				$args['orderby'] =   'meta_value_num date';
				$args[$meta_key] =   'total_sales';
				$archive_args['orderby'] = 'popularity';
				
			}elseif($product_orderby== 'rating'){
				$args['orderby'] =   'meta_value_num date';
				$args[$meta_key] =   '_wc_average_rating';
				$archive_args['orderby'] = 'rating';
			}elseif($product_orderby== 'price'){
				$args['orderby']= 'meta_value_num date';
				$args['meta_key'] = '_price';
 				$args['meta_query']     =  WC()->query->get_meta_query();
				$args['tax_query']      =  WC()->query->get_tax_query();   
 				$archive_args['orderby'] = 'price';
 
			}elseif($product_orderby== 'featured'){
				$args[$tax_query] = array(array(
					'taxonomy' => 'product_visibility',
					'field'    => 'name',
					'terms'    => 'featured',
					),);
					
				$args['orderby']='date';

			}elseif($product_orderby== 'onsale'){
					$args[$meta_query]	=array(
						'relation' => 'OR',
								array( 
									'key'           => '_sale_price',
									'value'         => 0,
									'compare'       => '>',
									'type'          => 'numeric'
								),
								array( 
									'key'           => '_min_variation_sale_price',
									'value'         => 0,
									'compare'       => '>',
									'type'          => 'numeric'
								)
							);
				 
					$args['orderby']='date';
					
			}elseif($product_orderby== 'onsale_variation'){
				
				if(function_exists('is_woocommerce')){
	 				$args[$meta_query] = WC()->query->get_meta_query();
 					$args['post__in'] = array_merge( array( 0 ), wc_get_product_ids_on_sale() );
				}
				$args['orderby']='date';
					
			}elseif($product_orderby== 'stock'){
				
				$args[$meta_query]  = array(
				array(
					'key' => '_stock_status',
					'value' => 'instock'
				),
				array(
					'key' => '_backorders',
					'value' => 'no'
				)
				
				);
				$args['orderby']='date';
				}else{
					$args['orderby']=$product_orderby;
 					$archive_args['orderby'] = $product_orderby;
				}
			 
		}
		$args['date_query']= vb_date_query($data);
		if(!empty(vb_date_query($data))){
			$archive_args['date_query'] = vb_date_query($data);
		}
		
		$args['order']=$product_order;
		if($product_order){
			$archive_args['order']= $product_order;
		}
		
 	
 	}else{



	/*****************************************************************************************************************************************************
  																	Blog
	*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	/*****************************************************************************************************************************************************
  																	Related
	*/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	
		$related_type = vb_empty($data,'related_type','recent');
		if(($related_type=='category' || $related_type=='tag' )  && vb_is_single_blog()){
			
			
			wp_reset_postdata();
			global $post;
			$args[$post_not_in] =  array($post->ID);
			$archive_args[$post_not_in] =  $post->ID ;
	
		}
		
		if($related_type=='category' && vb_is_single_blog()){
			 $categories = wp_get_post_categories(get_the_ID());
	
		if (!empty($categories)) {
			$args['category__in'] = $categories;
		 }
		}
 		
		if($related_type == 'tags' && vb_is_single_blog()){
			$tags = get_the_tags(); 
 
			if ($tags && is_array($tags)) {  
				$tag_ids = array_map(function($tag) {
					return $tag->term_id;
				}, $tags);
		
				$args['tag__in'] = $tag_ids;
				$archive_args['tag'] = implode(",", array_keys($tags));
			}
		}
			
		 
		$blog_category = vb_empty($data,'category');
		 
	
		if(is_array($blog_category)){
			 if(!empty($blog_category[0])){
				unset($blog_category[0]);
			}
			$args['category_name']=implode(", ", array_keys($blog_category));
			if(!empty($blog_category)){
			$archive_args['category_name'] = implode(", ", array_keys($blog_category));
			}
		}else{
			  
			$args['category_name']=$blog_category;
			if(!empty($blog_category)){
			$archive_args['category_name'] = $blog_category;
			}
		} 
		
		
		$args['date_query']= vb_date_query($data);
		if(!empty(vb_date_query($data))){
			$archive_args['date_query'] = vb_date_query($data);
		}
		
		$args['orderby']= vb_empty($data,'orderby').' date';
		$archive_args['orderby'] = vb_empty($data,'orderby').' date';
		
		$args['order']= vb_empty($data,'order');
		if(vb_empty($data,'order')){
			$archive_args['order']= vb_empty($data,'order');
		}
		
		$args['ignore_sticky_posts']= vb_empty($data,'ignore_sticky_posts');
		if(vb_empty($data,'ignore_sticky_posts')){
			$archive_args['ignore_sticky_posts']= vb_empty($data,'ignore_sticky_posts');
		}
	}
	
	if(!empty($archive_link)){
  		unset($args['number']);
 		unset($args['page']);
  		unset($args['paged']);
 		unset($args['posts_per_page']);
 		unset($args['post_status']);
    	return home_url( '/').''.add_query_arg($archive_args,'','');
		
 	}else{
	return new WP_Query($args );
	}
 
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																	Date Qurey
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_date_query' ) ) {
function vb_date_query($data=array()){
  
	$date= vb_empty($data,'date');
	if($date =='today'){
			$date_query = array(array('after' => '1 day ago' )) ;
			
	}else if($date =='week'){
			$date_query = array(array('after' => '1 week ago' )) ;
	}else if($date =='month'){

  			$date_query = array(array('after' => '1 month ago' )) ;
 		
	}else if($date =='quarter'){

  			$date_query = array(array('after' => '3 month ago' )) ;
 		
	} elseif( $date =='year'){
			$date_query = array(array('after' => '1 year ago' )) ;
	}else{
 			$date_query='';
	}
	return $date_query;
	
} 
} 
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																	Post View
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_getPostViews' ) ) {
function vb_getPostViews($postID,$only_count =false){
 	if(function_exists('the_views')) {

     $count_key = 'views';

	}else{

  	  $count_key = 'hexwp_views_count';

	}
    $count = get_post_meta($postID, $count_key, true);
	
    if($count=='' || $count=='0'){
        delete_post_meta($postID, $count_key);
        add_post_meta($postID, $count_key, '0');
		if(!empty($only_count)){
        	return vb_translate_default('0');
		}else{
        	return vb_translate_default('0').' '.vb_translate_default('view');
		}
	}
	if(!empty($only_count)){
     	return vb_number_replace(round($count));
	}else{
     	return vb_number_replace(round($count)).' '. vb_translate_default('views') ;
 	}
}
}


	 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Blog Meta Icon
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	 /*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Blog Meta Before
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 if( ! function_exists( 'vb_meta_before' ) ) {
function vb_meta_before($data =array(),$id=''){ 
 	$before='';
	if(vb_empty($data,'before_type')=='text'){
		$before= vb_empty($data,'before_text',vb_element_default($id.'_before_text'));
 	}elseif (vb_empty($data,'before_type') =='hide'){
		$before= '';
	}else{
		$before= vb_element_default($id.'_before_text');
 	}
	return !empty($before)?$before.' ':'';
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Meta Icon
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_meta_icon' ) ) {
function vb_meta_icon($data =array(),$id=''){ 
 	$icon='';
	if(vb_empty($data,'icon_type')=='icon'){
		$icon= vb_empty($data,'icon_icon',vb_element_default($id.'_icon'));
 	}elseif (vb_empty($data,'icon_type') =='none'){
		$icon= '';
	}else{
		$icon= vb_element_default($id.'_icon');
 	}
	return $icon;
}
}

/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Blog Meta
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_meta_terms' ) ) {
function vb_meta_terms($data= array(),$name='',$id='',$id_default='',$preview='') { 

 	$icon= vb_meta_icon($data,$id_default.'_category');
 	$before= vb_meta_before($data,$id_default.'_category');
	
	
	if(!empty($preview)){
	$terms = array(
		(object) array('name' => $name.' '.__('1','visual-builder'), 'term_id' => 1),
		(object) array('name' => $name.' '.__('2','visual-builder'), 'term_id' => 2),
		(object) array('name' => $name.' '.__('3','visual-builder'), 'term_id' => 3),
		(object) array('name' => $name.' '.__('4','visual-builder'), 'term_id' => 4),
		(object) array('name' => $name.' '.__('5','visual-builder'), 'term_id' => 5)
	);	
	}else{
	$terms = wp_get_post_terms(get_the_ID(),$id);
	}
   
    
	$separator= vb_meta_separator($data,'taxonomy_separator',$id_default.'_separator');
	
 	
	$count=0;
	$default_count=!empty(vb_element_default($id_default.'_count'))?vb_element_default($id_default.'_count'):1;
	$item= vb_empty($data,'count', $default_count);
  	if(!empty($terms)){	
	echo '<li class="vb-meta-terms '.esc_attr($icon).'" >';
		echo esc_html($before);
		$total_terms = count($terms);   
 		foreach ( $terms as $term ) { $count++;  
		
 			$text = !empty($term->name)?$term->name:'';
 			$term_id = !empty(get_term_link($term->term_id))?get_term_link($term->term_id):'#';

			echo '<a href="'.esc_url($term_id).'">'.esc_html($text).'</a>';
 			
			 if ($count == $item || $count == $total_terms) { 
				break;
			}
			if ($count < $total_terms) {
				echo esc_html($separator);
			}
		} 
  	
	echo '</li>';
	}
}
}
/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Taxonomy
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_taxonomy' ) ) {
function vb_taxonomy($object='',$data= array(),$id='',$singular='tag',$plural='tags') {
  	
	 if ( $object=='preview'){
		$terms = array(
			(object) array('name' => vb_translate_default($singular).' '. __('1','visual-builder'), 'term_id' => 1),
			(object) array('name' => vb_translate_default($singular).' '.__('2','visual-builder'), 'term_id' => 2),
			(object) array('name' => vb_translate_default($singular).' '.__('3','visual-builder'), 'term_id' => 3),
			(object) array('name' => vb_translate_default($singular).' '.__('4','visual-builder'), 'term_id' => 4),
			(object) array('name' => vb_translate_default($singular).' '.__('5','visual-builder'), 'term_id' => 5)
		);	
	} else {
		$terms = wp_get_post_terms(get_the_ID(), $object);
	}
 
  	$label= vb_get_label($data,$id,$id.'_label_type',$id.'_label_text',$singular);
   	$plural_label= vb_get_label($data,$id,$id.'_label_type',$id.'_plural_label_text',$plural);
	
  
  
  	$icon= vb_get_icon($data,$id,'icon_type','icon',$id.'_icon');	
	 
  	$separator= vb_meta_separator($data,'taxonomy_separator',$id.'_separator');
	
 	$count=0;
	$taxonomy_display=vb_empty($data,'taxonomy_display','stacked');
	
   	if( !empty($terms)){
		echo '<div class="vb-taxonomy-'.esc_attr($id).' vb-taxonomy vb-taxonomy-'.esc_attr($taxonomy_display).' ">';
			$total_terms = count($terms); 
			$label_text  =$total_terms > 1? $plural_label:$label;
			if(!empty($label_text) || !empty($icon)){
				echo '<span class="vb-txt-label '.esc_attr($icon).'">'.esc_html($label_text).'</span>';
			}
			if(!empty($terms)){
			if($count ==0 && $separator!=='none'){
				echo " ";	
			}
			echo '<div class="vb-taxonomy-content">';
			foreach ( $terms as $term ) { 
					$count++;  
				 
					if($count >1 ){
						echo esc_html($separator);	
					}
					echo '<a class="vb-btn-taxonomy" href="'.esc_url(get_term_link($term->term_id)).'">'.esc_html( $term->name).'</a>';
					 
				} 
			echo '</div>';
			}
		echo '</div>';
		
	}
}
}

/*****************************************************************************************************************************************************
******************************************************************************************************************************************************

																Taxonomy
																		
*//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
if( ! function_exists( 'vb_post_carousel' ) ) {
function vb_post_carousel($data=array()) {
  	
	if( vb_empty($data,'arrows_position',vb_element_default('arrows_position'))==='content'){
		vb_arrows($data);
	} 
	$item = vb_empty($data,'grid',3);
	$slider_options = array( 
                "responsive"		=>  array(  
                    array( 
                        "breakpoint"		=> 1024,
                        "settings"			=> 
                            array( 
                                "item"			=> vb_empty($data,'grid_tablet',vb_grid_responsive($item,'tablet')),
                                 "slideMove"	=> vb_empty($data,'slidemove_tablet',1),
                            ),
                    ),
                    array( 
                        "breakpoint"		=> 767,
                        "settings"			=> 
                            array( 
                                "item"			=> vb_empty($data,'grid_mobile',vb_grid_responsive($item,'mobile')),
                                 "slideMove"	=> vb_empty($data,'slidemove_mobile',1),
                            ),
                    ) ,
                     ),
                    
                    
     ); 	
            
	$slider_options["item"] = (int)$item;
	$slider_options['slideMove']=   vb_empty($data,'slidemove',1);
          
	vb_lightslider($data,$slider_options);
 }
}