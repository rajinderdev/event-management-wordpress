<?php
/**
 * SEO Meta Class
 * Handles meta tags, titles, and descriptions
 *
 * @package SEOManager
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class SEO_Meta {
    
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
        // Meta boxes
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        add_action('save_post', array($this, 'save_meta_boxes'));
        
        // Frontend meta tags
        add_action('wp_head', array($this, 'output_meta_tags'), 1);
        
        // Title filter
        add_filter('wp_title', array($this, 'filter_title'), 10, 3);
        add_filter('document_title_parts', array($this, 'filter_title_parts'));
        
        // Meta description
        add_action('wp_head', array($this, 'output_meta_description'), 1);
        
        // Canonical URL
        add_action('wp_head', array($this, 'output_canonical'), 1);
        
        // Robots meta
        add_action('wp_head', array($this, 'output_robots'), 1);
    }
    
    /**
     * Add meta boxes
     */
    public function add_meta_boxes() {
        $post_types = get_post_types(array('public' => true));
        
        foreach ($post_types as $post_type) {
            add_meta_box(
                'seo-manager-meta',
                __('SEO Settings', 'seo-manager'),
                array($this, 'meta_box_callback'),
                $post_type,
                'normal',
                'high'
            );
        }
    }
    
    /**
     * Meta box callback
     */
    public function meta_box_callback($post) {
        // Add nonce field
        wp_nonce_field('seo_manager_meta_box', 'seo_manager_meta_box_nonce');
        
        // Get current values
        $seo_title = get_post_meta($post->ID, '_seo_title', true);
        $seo_description = get_post_meta($post->ID, '_seo_description', true);
        $seo_keywords = get_post_meta($post->ID, '_seo_keywords', true);
        $seo_canonical = get_post_meta($post->ID, '_seo_canonical', true);
        $seo_robots = get_post_meta($post->ID, '_seo_robots', true);
        $focus_keyword = get_post_meta($post->ID, '_seo_focus_keyword', true);
        
        echo '<div class="seo-manager-meta-box">';
        
        // Focus Keyword
        echo '<p>';
        echo '<label for="seo_focus_keyword"><strong>' . __('Focus Keyword:', 'seo-manager') . '</strong></label><br>';
        echo '<input type="text" id="seo_focus_keyword" name="seo_focus_keyword" value="' . esc_attr($focus_keyword) . '" style="width: 100%;" placeholder="' . __('Enter your focus keyword', 'seo-manager') . '">';
        echo '<small>' . __('The main keyword you want this page to rank for.', 'seo-manager') . '</small>';
        echo '</p>';
        
        // SEO Title
        echo '<p>';
        echo '<label for="seo_title"><strong>' . __('SEO Title:', 'seo-manager') . '</strong></label><br>';
        echo '<input type="text" id="seo_title" name="seo_title" value="' . esc_attr($seo_title) . '" style="width: 100%;" maxlength="60" placeholder="' . __('Enter SEO title (recommended: 50-60 characters)', 'seo-manager') . '">';
        echo '<div class="character-count"><span id="title-count">0</span>/60 characters</div>';
        echo '</p>';
        
        // SEO Description
        echo '<p>';
        echo '<label for="seo_description"><strong>' . __('Meta Description:', 'seo-manager') . '</strong></label><br>';
        echo '<textarea id="seo_description" name="seo_description" rows="3" style="width: 100%;" maxlength="160" placeholder="' . __('Enter meta description (recommended: 150-160 characters)', 'seo-manager') . '">' . esc_textarea($seo_description) . '</textarea>';
        echo '<div class="character-count"><span id="description-count">0</span>/160 characters</div>';
        echo '</p>';
        
        // SEO Keywords
        echo '<p>';
        echo '<label for="seo_keywords"><strong>' . __('Meta Keywords:', 'seo-manager') . '</strong></label><br>';
        echo '<input type="text" id="seo_keywords" name="seo_keywords" value="' . esc_attr($seo_keywords) . '" style="width: 100%;" placeholder="' . __('keyword1, keyword2, keyword3', 'seo-manager') . '">';
        echo '<small>' . __('Separate keywords with commas. Not used by most search engines.', 'seo-manager') . '</small>';
        echo '</p>';
        
        // Canonical URL
        echo '<p>';
        echo '<label for="seo_canonical"><strong>' . __('Canonical URL:', 'seo-manager') . '</strong></label><br>';
        echo '<input type="url" id="seo_canonical" name="seo_canonical" value="' . esc_attr($seo_canonical) . '" style="width: 100%;" placeholder="' . __('Leave empty to use default', 'seo-manager') . '">';
        echo '<small>' . __('The canonical URL for this page. Leave empty to use the default URL.', 'seo-manager') . '</small>';
        echo '</p>';
        
        // Robots Meta
        echo '<p>';
        echo '<label for="seo_robots"><strong>' . __('Robots Meta:', 'seo-manager') . '</strong></label><br>';
        echo '<select id="seo_robots" name="seo_robots" style="width: 100%;">';
        echo '<option value=""' . selected($seo_robots, '', false) . '>' . __('Default (index, follow)', 'seo-manager') . '</option>';
        echo '<option value="noindex"' . selected($seo_robots, 'noindex', false) . '>' . __('No Index', 'seo-manager') . '</option>';
        echo '<option value="nofollow"' . selected($seo_robots, 'nofollow', false) . '>' . __('No Follow', 'seo-manager') . '</option>';
        echo '<option value="noindex,nofollow"' . selected($seo_robots, 'noindex,nofollow', false) . '>' . __('No Index, No Follow', 'seo-manager') . '</option>';
        echo '</select>';
        echo '</p>';
        
        // SEO Analysis
        echo '<div class="seo-analysis">';
        echo '<h4>' . __('SEO Analysis', 'seo-manager') . '</h4>';
        echo '<div id="seo-score"><span class="score">0</span>/100</div>';
        echo '<div id="seo-recommendations"></div>';
        echo '</div>';
        
        echo '</div>';
    }
    
    /**
     * Save meta boxes
     */
    public function save_meta_boxes($post_id) {
        // Check nonce
        if (!isset($_POST['seo_manager_meta_box_nonce']) || 
            !wp_verify_nonce($_POST['seo_manager_meta_box_nonce'], 'seo_manager_meta_box')) {
            return;
        }
        
        // Check permissions
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
        
        // Save meta fields
        $fields = array(
            'seo_title',
            'seo_description',
            'seo_keywords',
            'seo_canonical',
            'seo_robots',
            'seo_focus_keyword'
        );
        
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
            }
        }
        
        // Calculate and save SEO score
        $this->calculate_seo_score($post_id);
    }
    
    /**
     * Output meta tags
     */
    public function output_meta_tags() {
        if (is_admin()) {
            return;
        }
        
        global $post;
        
        // Keywords meta tag
        if (is_single() || is_page()) {
            $keywords = get_post_meta($post->ID, '_seo_keywords', true);
            if ($keywords) {
                echo '<meta name="keywords" content="' . esc_attr($keywords) . '">' . "\n";
            }
        }
        
        // Author meta tag
        if (is_single()) {
            echo '<meta name="author" content="' . esc_attr(get_the_author()) . '">' . "\n";
        }
    }
    
    /**
     * Filter title
     */
    public function filter_title($title, $sep, $seplocation) {
        global $post;
        
        if (is_single() || is_page()) {
            $seo_title = get_post_meta($post->ID, '_seo_title', true);
            if ($seo_title) {
                return $seo_title;
            }
        }
        
        return $title;
    }
    
    /**
     * Filter title parts
     */
    public function filter_title_parts($title_parts) {
        global $post;
        
        if (is_single() || is_page()) {
            $seo_title = get_post_meta($post->ID, '_seo_title', true);
            if ($seo_title) {
                $title_parts['title'] = $seo_title;
            }
        }
        
        return $title_parts;
    }
    
    /**
     * Output meta description
     */
    public function output_meta_description() {
        if (is_admin()) {
            return;
        }
        
        global $post;
        $description = '';
        
        if (is_single() || is_page()) {
            $description = get_post_meta($post->ID, '_seo_description', true);
            if (!$description) {
                $description = wp_trim_words(strip_tags($post->post_content), 25);
            }
        } elseif (is_home()) {
            $description = get_bloginfo('description');
        } elseif (is_category()) {
            $description = category_description();
        } elseif (is_tag()) {
            $description = tag_description();
        }
        
        if ($description) {
            echo '<meta name="description" content="' . esc_attr(wp_trim_words($description, 25)) . '">' . "\n";
        }
    }
    
    /**
     * Output canonical URL
     */
    public function output_canonical() {
        if (is_admin()) {
            return;
        }
        
        global $post;
        $canonical = '';
        
        if (is_single() || is_page()) {
            $canonical = get_post_meta($post->ID, '_seo_canonical', true);
            if (!$canonical) {
                $canonical = get_permalink($post->ID);
            }
        } elseif (is_home()) {
            $canonical = home_url('/');
        }
        
        if ($canonical) {
            echo '<link rel="canonical" href="' . esc_url($canonical) . '">' . "\n";
        }
    }
    
    /**
     * Output robots meta
     */
    public function output_robots() {
        if (is_admin()) {
            return;
        }
        
        global $post;
        $robots = '';
        
        if (is_single() || is_page()) {
            $robots = get_post_meta($post->ID, '_seo_robots', true);
        }
        
        if ($robots) {
            echo '<meta name="robots" content="' . esc_attr($robots) . '">' . "\n";
        }
    }
    
    /**
     * Calculate SEO score
     */
    public function calculate_seo_score($post_id) {
        $score = 0;
        $recommendations = array();
        
        $post = get_post($post_id);
        $seo_title = get_post_meta($post_id, '_seo_title', true);
        $seo_description = get_post_meta($post_id, '_seo_description', true);
        $focus_keyword = get_post_meta($post_id, '_seo_focus_keyword', true);
        
        // Check title
        if ($seo_title) {
            $score += 20;
            if (strlen($seo_title) >= 30 && strlen($seo_title) <= 60) {
                $score += 10;
            } else {
                $recommendations[] = __('Title should be between 30-60 characters', 'seo-manager');
            }
        } else {
            $recommendations[] = __('Add an SEO title', 'seo-manager');
        }
        
        // Check description
        if ($seo_description) {
            $score += 20;
            if (strlen($seo_description) >= 120 && strlen($seo_description) <= 160) {
                $score += 10;
            } else {
                $recommendations[] = __('Meta description should be between 120-160 characters', 'seo-manager');
            }
        } else {
            $recommendations[] = __('Add a meta description', 'seo-manager');
        }
        
        // Check focus keyword
        if ($focus_keyword) {
            $score += 10;
            
            // Check if keyword is in title
            if ($seo_title && stripos($seo_title, $focus_keyword) !== false) {
                $score += 10;
            } else {
                $recommendations[] = __('Include focus keyword in title', 'seo-manager');
            }
            
            // Check if keyword is in content
            if (stripos($post->post_content, $focus_keyword) !== false) {
                $score += 10;
            } else {
                $recommendations[] = __('Include focus keyword in content', 'seo-manager');
            }
        } else {
            $recommendations[] = __('Set a focus keyword', 'seo-manager');
        }
        
        // Check content length
        $word_count = str_word_count(strip_tags($post->post_content));
        if ($word_count >= 300) {
            $score += 10;
        } else {
            $recommendations[] = __('Content should be at least 300 words', 'seo-manager');
        }
        
        // Check featured image
        if (has_post_thumbnail($post_id)) {
            $score += 10;
        } else {
            $recommendations[] = __('Add a featured image', 'seo-manager');
        }
        
        // Save score and recommendations
        update_post_meta($post_id, '_seo_score', $score);
        update_post_meta($post_id, '_seo_recommendations', $recommendations);
        
        return $score;
    }
}