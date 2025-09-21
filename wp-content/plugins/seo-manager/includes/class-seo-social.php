<?php
/**
 * SEO Social Class
 * Handles social media meta tags (Open Graph, Twitter Cards)
 *
 * @package SEOManager
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class SEO_Social {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('init', array($this, 'init'));
    }
    
    /**
     * Initialize
     */
    public function init() {
        if (get_option('seo_manager_enable_social', 1)) {
            add_action('wp_head', array($this, 'output_social_meta'), 5);
        }
    }
    
    /**
     * Output social media meta tags
     */
    public function output_social_meta() {
        if (is_admin()) {
            return;
        }
        
        // Open Graph tags
        $this->output_open_graph_tags();
        
        // Twitter Card tags
        $this->output_twitter_card_tags();
        
        // Facebook specific tags
        $this->output_facebook_tags();
    }
    
    /**
     * Output Open Graph tags
     */
    private function output_open_graph_tags() {
        global $post;
        
        // Basic OG tags
        echo '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";
        echo '<meta property="og:locale" content="' . esc_attr(get_locale()) . '">' . "\n";
        
        if (is_front_page()) {
            // Homepage
            echo '<meta property="og:type" content="website">' . "\n";
            echo '<meta property="og:title" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";
            echo '<meta property="og:description" content="' . esc_attr(get_bloginfo('description')) . '">' . "\n";
            echo '<meta property="og:url" content="' . esc_url(home_url('/')) . '">' . "\n";
        } elseif (is_single() || is_page()) {
            // Single post/page
            $og_type = is_page() ? 'website' : 'article';
            echo '<meta property="og:type" content="' . $og_type . '">' . "\n";
            
            // Title
            $og_title = get_post_meta($post->ID, '_seo_title', true);
            if (!$og_title) {
                $og_title = get_the_title();
            }
            echo '<meta property="og:title" content="' . esc_attr($og_title) . '">' . "\n";
            
            // Description
            $og_description = get_post_meta($post->ID, '_seo_description', true);
            if (!$og_description) {
                $og_description = wp_trim_words(strip_tags($post->post_content), 25);
            }
            echo '<meta property="og:description" content="' . esc_attr($og_description) . '">' . "\n";
            
            // URL
            echo '<meta property="og:url" content="' . esc_url(get_permalink($post->ID)) . '">' . "\n";
            
            // Article specific tags
            if (is_single()) {
                echo '<meta property="article:published_time" content="' . esc_attr(get_the_date('c')) . '">' . "\n";
                echo '<meta property="article:modified_time" content="' . esc_attr(get_the_modified_date('c')) . '">' . "\n";
                echo '<meta property="article:author" content="' . esc_attr(get_the_author()) . '">' . "\n";
                
                // Categories
                $categories = get_the_category();
                if ($categories) {
                    foreach ($categories as $category) {
                        echo '<meta property="article:section" content="' . esc_attr($category->name) . '">' . "\n";
                    }
                }
                
                // Tags
                $tags = get_the_tags();
                if ($tags) {
                    foreach ($tags as $tag) {
                        echo '<meta property="article:tag" content="' . esc_attr($tag->name) . '">' . "\n";
                    }
                }
            }
        } elseif (is_category()) {
            // Category page
            echo '<meta property="og:type" content="website">' . "\n";
            echo '<meta property="og:title" content="' . esc_attr(single_cat_title('', false)) . '">' . "\n";
            echo '<meta property="og:description" content="' . esc_attr(category_description()) . '">' . "\n";
            echo '<meta property="og:url" content="' . esc_url(get_category_link(get_queried_object_id())) . '">' . "\n";
        } elseif (is_tag()) {
            // Tag page
            echo '<meta property="og:type" content="website">' . "\n";
            echo '<meta property="og:title" content="' . esc_attr(single_tag_title('', false)) . '">' . "\n";
            echo '<meta property="og:description" content="' . esc_attr(tag_description()) . '">' . "\n";
            echo '<meta property="og:url" content="' . esc_url(get_tag_link(get_queried_object_id())) . '">' . "\n";
        } elseif (is_author()) {
            // Author page
            $author = get_queried_object();
            echo '<meta property="og:type" content="profile">' . "\n";
            echo '<meta property="og:title" content="' . esc_attr($author->display_name) . '">' . "\n";
            echo '<meta property="og:description" content="' . esc_attr(get_the_author_meta('description', $author->ID)) . '">' . "\n";
            echo '<meta property="og:url" content="' . esc_url(get_author_posts_url($author->ID)) . '">' . "\n";
        }
        
        // Image
        $og_image = $this->get_og_image();
        if ($og_image) {
            echo '<meta property="og:image" content="' . esc_url($og_image['url']) . '">' . "\n";
            echo '<meta property="og:image:width" content="' . esc_attr($og_image['width']) . '">' . "\n";
            echo '<meta property="og:image:height" content="' . esc_attr($og_image['height']) . '">' . "\n";
            echo '<meta property="og:image:type" content="' . esc_attr($og_image['type']) . '">' . "\n";
            
            // Alt text
            if (!empty($og_image['alt'])) {
                echo '<meta property="og:image:alt" content="' . esc_attr($og_image['alt']) . '">' . "\n";
            }
        }
    }
    
    /**
     * Output Twitter Card tags
     */
    private function output_twitter_card_tags() {
        global $post;
        
        // Card type
        $card_type = 'summary_large_image';
        if (!$this->get_og_image()) {
            $card_type = 'summary';
        }
        echo '<meta name="twitter:card" content="' . $card_type . '">' . "\n";
        
        // Site username
        $twitter_username = get_option('seo_manager_twitter_username');
        if ($twitter_username) {
            echo '<meta name="twitter:site" content="@' . esc_attr($twitter_username) . '">' . "\n";
        }
        
        if (is_front_page()) {
            // Homepage
            echo '<meta name="twitter:title" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";
            echo '<meta name="twitter:description" content="' . esc_attr(get_bloginfo('description')) . '">' . "\n";
        } elseif (is_single() || is_page()) {
            // Single post/page
            $twitter_title = get_post_meta($post->ID, '_seo_title', true);
            if (!$twitter_title) {
                $twitter_title = get_the_title();
            }
            echo '<meta name="twitter:title" content="' . esc_attr($twitter_title) . '">' . "\n";
            
            $twitter_description = get_post_meta($post->ID, '_seo_description', true);
            if (!$twitter_description) {
                $twitter_description = wp_trim_words(strip_tags($post->post_content), 25);
            }
            echo '<meta name="twitter:description" content="' . esc_attr($twitter_description) . '">' . "\n";
            
            // Author
            $author_twitter = get_the_author_meta('twitter');
            if ($author_twitter) {
                echo '<meta name="twitter:creator" content="@' . esc_attr($author_twitter) . '">' . "\n";
            }
        } elseif (is_category()) {
            echo '<meta name="twitter:title" content="' . esc_attr(single_cat_title('', false)) . '">' . "\n";
            echo '<meta name="twitter:description" content="' . esc_attr(category_description()) . '">' . "\n";
        } elseif (is_tag()) {
            echo '<meta name="twitter:title" content="' . esc_attr(single_tag_title('', false)) . '">' . "\n";
            echo '<meta name="twitter:description" content="' . esc_attr(tag_description()) . '">' . "\n";
        }
        
        // Image
        $og_image = $this->get_og_image();
        if ($og_image) {
            echo '<meta name="twitter:image" content="' . esc_url($og_image['url']) . '">' . "\n";
            if (!empty($og_image['alt'])) {
                echo '<meta name="twitter:image:alt" content="' . esc_attr($og_image['alt']) . '">' . "\n";
            }
        }
    }
    
    /**
     * Output Facebook specific tags
     */
    private function output_facebook_tags() {
        $fb_app_id = get_option('seo_manager_facebook_app_id');
        if ($fb_app_id) {
            echo '<meta property="fb:app_id" content="' . esc_attr($fb_app_id) . '">' . "\n";
        }
        
        // Add admins if set
        $fb_admins = get_option('seo_manager_facebook_admins');
        if ($fb_admins) {
            $admins = explode(',', $fb_admins);
            foreach ($admins as $admin) {
                echo '<meta property="fb:admins" content="' . esc_attr(trim($admin)) . '">' . "\n";
            }
        }
    }
    
    /**
     * Get Open Graph image
     */
    private function get_og_image() {
        global $post;
        
        $image_data = null;
        
        if (is_single() || is_page()) {
            // Custom OG image from meta
            $custom_image = get_post_meta($post->ID, '_seo_og_image', true);
            if ($custom_image) {
                $image_data = $this->get_image_data($custom_image);
            }
            
            // Featured image
            if (!$image_data && has_post_thumbnail($post->ID)) {
                $image_id = get_post_thumbnail_id($post->ID);
                $image_data = $this->get_image_data_by_id($image_id);
            }
            
            // First image in content
            if (!$image_data) {
                $image_data = $this->get_first_content_image($post->post_content);
            }
        }
        
        // Default site image
        if (!$image_data) {
            $default_image = get_option('seo_manager_default_og_image');
            if ($default_image) {
                $image_data = $this->get_image_data($default_image);
            }
        }
        
        // Site logo as fallback
        if (!$image_data) {
            $custom_logo_id = get_theme_mod('custom_logo');
            if ($custom_logo_id) {
                $image_data = $this->get_image_data_by_id($custom_logo_id);
            }
        }
        
        return $image_data;
    }
    
    /**
     * Get image data by URL
     */
    private function get_image_data($image_url) {
        $attachment_id = attachment_url_to_postid($image_url);
        if ($attachment_id) {
            return $this->get_image_data_by_id($attachment_id);
        }
        
        // If we can't get the attachment ID, return basic data
        return array(
            'url' => $image_url,
            'width' => '',
            'height' => '',
            'type' => '',
            'alt' => ''
        );
    }
    
    /**
     * Get image data by attachment ID
     */
    private function get_image_data_by_id($attachment_id) {
        $image_url = wp_get_attachment_image_url($attachment_id, 'full');
        if (!$image_url) {
            return null;
        }
        
        $image_meta = wp_get_attachment_metadata($attachment_id);
        $alt_text = get_post_meta($attachment_id, '_wp_attachment_image_alt', true);
        
        return array(
            'url' => $image_url,
            'width' => isset($image_meta['width']) ? $image_meta['width'] : '',
            'height' => isset($image_meta['height']) ? $image_meta['height'] : '',
            'type' => get_post_mime_type($attachment_id),
            'alt' => $alt_text
        );
    }
    
    /**
     * Get first image from content
     */
    private function get_first_content_image($content) {
        preg_match('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $content, $matches);
        
        if (!empty($matches[1])) {
            $image_url = $matches[1];
            // Only use images from our domain
            if (strpos($image_url, home_url()) === 0) {
                return $this->get_image_data($image_url);
            }
        }
        
        return null;
    }
    
    /**
     * Add social meta boxes
     */
    public function add_social_meta_boxes() {
        $post_types = get_post_types(array('public' => true));
        
        foreach ($post_types as $post_type) {
            add_meta_box(
                'seo-manager-social',
                __('Social Media Settings', 'seo-manager'),
                array($this, 'social_meta_box_callback'),
                $post_type,
                'normal',
                'default'
            );
        }
    }
    
    /**
     * Social meta box callback
     */
    public function social_meta_box_callback($post) {
        wp_nonce_field('seo_manager_social_meta_box', 'seo_manager_social_meta_box_nonce');
        
        $og_title = get_post_meta($post->ID, '_seo_og_title', true);
        $og_description = get_post_meta($post->ID, '_seo_og_description', true);
        $og_image = get_post_meta($post->ID, '_seo_og_image', true);
        $twitter_title = get_post_meta($post->ID, '_seo_twitter_title', true);
        $twitter_description = get_post_meta($post->ID, '_seo_twitter_description', true);
        
        echo '<div class="seo-social-meta-box">';
        
        echo '<h4>' . __('Open Graph (Facebook)', 'seo-manager') . '</h4>';
        
        echo '<p>';
        echo '<label for="seo_og_title">' . __('OG Title:', 'seo-manager') . '</label><br>';
        echo '<input type="text" id="seo_og_title" name="seo_og_title" value="' . esc_attr($og_title) . '" style="width: 100%;" placeholder="' . __('Leave empty to use SEO title', 'seo-manager') . '">';
        echo '</p>';
        
        echo '<p>';
        echo '<label for="seo_og_description">' . __('OG Description:', 'seo-manager') . '</label><br>';
        echo '<textarea id="seo_og_description" name="seo_og_description" rows="3" style="width: 100%;" placeholder="' . __('Leave empty to use meta description', 'seo-manager') . '">' . esc_textarea($og_description) . '</textarea>';
        echo '</p>';
        
        echo '<p>';
        echo '<label for="seo_og_image">' . __('OG Image URL:', 'seo-manager') . '</label><br>';
        echo '<input type="url" id="seo_og_image" name="seo_og_image" value="' . esc_attr($og_image) . '" style="width: 100%;" placeholder="' . __('Leave empty to use featured image', 'seo-manager') . '">';
        echo '</p>';
        
        echo '<h4>' . __('Twitter Cards', 'seo-manager') . '</h4>';
        
        echo '<p>';
        echo '<label for="seo_twitter_title">' . __('Twitter Title:', 'seo-manager') . '</label><br>';
        echo '<input type="text" id="seo_twitter_title" name="seo_twitter_title" value="' . esc_attr($twitter_title) . '" style="width: 100%;" placeholder="' . __('Leave empty to use OG title', 'seo-manager') . '">';
        echo '</p>';
        
        echo '<p>';
        echo '<label for="seo_twitter_description">' . __('Twitter Description:', 'seo-manager') . '</label><br>';
        echo '<textarea id="seo_twitter_description" name="seo_twitter_description" rows="3" style="width: 100%;" placeholder="' . __('Leave empty to use OG description', 'seo-manager') . '">' . esc_textarea($twitter_description) . '</textarea>';
        echo '</p>';
        
        echo '</div>';
    }
    
    /**
     * Save social meta boxes
     */
    public function save_social_meta_boxes($post_id) {
        if (!isset($_POST['seo_manager_social_meta_box_nonce']) || 
            !wp_verify_nonce($_POST['seo_manager_social_meta_box_nonce'], 'seo_manager_social_meta_box')) {
            return;
        }
        
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
        
        $fields = array(
            'seo_og_title',
            'seo_og_description',
            'seo_og_image',
            'seo_twitter_title',
            'seo_twitter_description'
        );
        
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
            }
        }
    }
}