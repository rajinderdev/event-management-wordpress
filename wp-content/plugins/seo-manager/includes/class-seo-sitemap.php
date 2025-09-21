<?php
/**
 * SEO Sitemap Class
 * Handles XML sitemap generation
 *
 * @package SEOManager
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class SEO_Sitemap {
    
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
        if (get_option('seo_manager_enable_sitemap', 1)) {
            // Add rewrite rules for sitemap
            add_action('init', array($this, 'add_rewrite_rules'));
            
            // Handle sitemap requests
            add_action('template_redirect', array($this, 'handle_sitemap_request'));
            
            // Add sitemap to robots.txt
            add_filter('robots_txt', array($this, 'add_sitemap_to_robots'), 10, 2);
        }
    }
    
    /**
     * Add rewrite rules
     */
    public function add_rewrite_rules() {
        add_rewrite_rule('^sitemap\.xml$', 'index.php?seo_sitemap=main', 'top');
        add_rewrite_rule('^sitemap-([^/]+?)\.xml$', 'index.php?seo_sitemap=$matches[1]', 'top');
        
        // Add query vars
        add_filter('query_vars', array($this, 'add_query_vars'));
    }
    
    /**
     * Add query vars
     */
    public function add_query_vars($vars) {
        $vars[] = 'seo_sitemap';
        return $vars;
    }
    
    /**
     * Handle sitemap request
     */
    public function handle_sitemap_request() {
        $sitemap = get_query_var('seo_sitemap');
        
        if (!$sitemap) {
            return;
        }
        
        // Set headers
        header('Content-Type: application/xml; charset=utf-8');
        header('X-Robots-Tag: noindex, follow');
        
        switch ($sitemap) {
            case 'main':
                $this->generate_main_sitemap();
                break;
            case 'posts':
                $this->generate_posts_sitemap();
                break;
            case 'pages':
                $this->generate_pages_sitemap();
                break;
            case 'categories':
                $this->generate_categories_sitemap();
                break;
            case 'tags':
                $this->generate_tags_sitemap();
                break;
            default:
                // Check if it's a custom post type
                if (post_type_exists($sitemap)) {
                    $this->generate_post_type_sitemap($sitemap);
                } else {
                    status_header(404);
                }
                break;
        }
        
        exit;
    }
    
    /**
     * Generate main sitemap index
     */
    private function generate_main_sitemap() {
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        
        // Posts sitemap
        if (wp_count_posts('post')->publish > 0) {
            $this->add_sitemap_entry('posts', $this->get_latest_post_date('post'));
        }
        
        // Pages sitemap
        if (wp_count_posts('page')->publish > 0) {
            $this->add_sitemap_entry('pages', $this->get_latest_post_date('page'));
        }
        
        // Categories sitemap
        if (get_terms(array('taxonomy' => 'category', 'hide_empty' => false))) {
            $this->add_sitemap_entry('categories', date('c'));
        }
        
        // Tags sitemap
        if (get_terms(array('taxonomy' => 'post_tag', 'hide_empty' => false))) {
            $this->add_sitemap_entry('tags', date('c'));
        }
        
        // Custom post types
        $post_types = get_post_types(array('public' => true, '_builtin' => false));
        foreach ($post_types as $post_type) {
            if (wp_count_posts($post_type)->publish > 0) {
                $this->add_sitemap_entry($post_type, $this->get_latest_post_date($post_type));
            }
        }
        
        echo '</sitemapindex>';
    }
    
    /**
     * Generate posts sitemap
     */
    private function generate_posts_sitemap() {
        $this->generate_post_type_sitemap('post');
    }
    
    /**
     * Generate pages sitemap
     */
    private function generate_pages_sitemap() {
        $this->generate_post_type_sitemap('page');
    }
    
    /**
     * Generate post type sitemap
     */
    private function generate_post_type_sitemap($post_type) {
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
        
        $posts = get_posts(array(
            'post_type' => $post_type,
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' => 'modified',
            'order' => 'DESC'
        ));
        
        foreach ($posts as $post) {
            // Skip if noindex is set
            $robots = get_post_meta($post->ID, '_seo_robots', true);
            if (strpos($robots, 'noindex') !== false) {
                continue;
            }
            
            echo '<url>' . "\n";
            echo '<loc>' . esc_url(get_permalink($post->ID)) . '</loc>' . "\n";
            echo '<lastmod>' . date('c', strtotime($post->post_modified)) . '</lastmod>' . "\n";
            echo '<changefreq>' . $this->get_change_frequency($post_type) . '</changefreq>' . "\n";
            echo '<priority>' . $this->get_priority($post_type) . '</priority>' . "\n";
            
            // Add images
            $this->add_post_images($post->ID);
            
            echo '</url>' . "\n";
        }
        
        echo '</urlset>';
    }
    
    /**
     * Generate categories sitemap
     */
    private function generate_categories_sitemap() {
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        
        $categories = get_terms(array(
            'taxonomy' => 'category',
            'hide_empty' => true
        ));
        
        foreach ($categories as $category) {
            echo '<url>' . "\n";
            echo '<loc>' . esc_url(get_term_link($category)) . '</loc>' . "\n";
            echo '<changefreq>weekly</changefreq>' . "\n";
            echo '<priority>0.6</priority>' . "\n";
            echo '</url>' . "\n";
        }
        
        echo '</urlset>';
    }
    
    /**
     * Generate tags sitemap
     */
    private function generate_tags_sitemap() {
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        
        $tags = get_terms(array(
            'taxonomy' => 'post_tag',
            'hide_empty' => true
        ));
        
        foreach ($tags as $tag) {
            echo '<url>' . "\n";
            echo '<loc>' . esc_url(get_term_link($tag)) . '</loc>' . "\n";
            echo '<changefreq>weekly</changefreq>' . "\n";
            echo '<priority>0.4</priority>' . "\n";
            echo '</url>' . "\n";
        }
        
        echo '</urlset>';
    }
    
    /**
     * Add sitemap entry to index
     */
    private function add_sitemap_entry($type, $lastmod) {
        echo '<sitemap>' . "\n";
        echo '<loc>' . home_url("/sitemap-{$type}.xml") . '</loc>' . "\n";
        echo '<lastmod>' . date('c', strtotime($lastmod)) . '</lastmod>' . "\n";
        echo '</sitemap>' . "\n";
    }
    
    /**
     * Get latest post date for post type
     */
    private function get_latest_post_date($post_type) {
        global $wpdb;
        
        $date = $wpdb->get_var($wpdb->prepare("
            SELECT post_modified 
            FROM {$wpdb->posts} 
            WHERE post_type = %s 
            AND post_status = 'publish' 
            ORDER BY post_modified DESC 
            LIMIT 1
        ", $post_type));
        
        return $date ? $date : date('Y-m-d H:i:s');
    }
    
    /**
     * Get change frequency for post type
     */
    private function get_change_frequency($post_type) {
        $frequencies = array(
            'post' => 'weekly',
            'page' => 'monthly',
            'event' => 'weekly'
        );
        
        return isset($frequencies[$post_type]) ? $frequencies[$post_type] : 'monthly';
    }
    
    /**
     * Get priority for post type
     */
    private function get_priority($post_type) {
        $priorities = array(
            'post' => '0.8',
            'page' => '0.9',
            'event' => '0.7'
        );
        
        return isset($priorities[$post_type]) ? $priorities[$post_type] : '0.5';
    }
    
    /**
     * Add post images to sitemap
     */
    private function add_post_images($post_id) {
        $images = array();
        
        // Featured image
        if (has_post_thumbnail($post_id)) {
            $image_id = get_post_thumbnail_id($post_id);
            $image_url = wp_get_attachment_image_url($image_id, 'full');
            if ($image_url) {
                $images[] = $image_url;
            }
        }
        
        // Images in content
        $post = get_post($post_id);
        preg_match_all('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $post->post_content, $matches);
        
        if (!empty($matches[1])) {
            foreach ($matches[1] as $img_url) {
                if (strpos($img_url, home_url()) === 0) {
                    $images[] = $img_url;
                }
            }
        }
        
        // Remove duplicates
        $images = array_unique($images);
        
        // Output image tags
        foreach ($images as $image_url) {
            echo '<image:image>' . "\n";
            echo '<image:loc>' . esc_url($image_url) . '</image:loc>' . "\n";
            echo '</image:image>' . "\n";
        }
    }
    
    /**
     * Add sitemap to robots.txt
     */
    public function add_sitemap_to_robots($output, $public) {
        if ($public) {
            $output .= "\nSitemap: " . home_url('/sitemap.xml') . "\n";
        }
        return $output;
    }
    
    /**
     * Generate sitemap manually (for admin tools)
     */
    public function generate_sitemap_files() {
        $upload_dir = wp_upload_dir();
        $sitemap_dir = $upload_dir['basedir'] . '/sitemaps/';
        
        // Create directory if it doesn't exist
        if (!file_exists($sitemap_dir)) {
            wp_mkdir_p($sitemap_dir);
        }
        
        // Generate main sitemap
        ob_start();
        $this->generate_main_sitemap();
        $content = ob_get_clean();
        file_put_contents($sitemap_dir . 'sitemap.xml', $content);
        
        // Generate individual sitemaps
        $sitemaps = array('posts', 'pages', 'categories', 'tags');
        
        foreach ($sitemaps as $sitemap_type) {
            ob_start();
            switch ($sitemap_type) {
                case 'posts':
                    $this->generate_posts_sitemap();
                    break;
                case 'pages':
                    $this->generate_pages_sitemap();
                    break;
                case 'categories':
                    $this->generate_categories_sitemap();
                    break;
                case 'tags':
                    $this->generate_tags_sitemap();
                    break;
            }
            $content = ob_get_clean();
            file_put_contents($sitemap_dir . "sitemap-{$sitemap_type}.xml", $content);
        }
        
        return true;
    }
    
    /**
     * Get sitemap statistics
     */
    public function get_sitemap_stats() {
        $stats = array();
        
        // Count posts
        $post_types = array('post', 'page');
        $custom_post_types = get_post_types(array('public' => true, '_builtin' => false));
        $post_types = array_merge($post_types, $custom_post_types);
        
        foreach ($post_types as $post_type) {
            $count = wp_count_posts($post_type);
            $stats[$post_type] = $count->publish;
        }
        
        // Count terms
        $stats['categories'] = wp_count_terms('category');
        $stats['tags'] = wp_count_terms('post_tag');
        
        return $stats;
    }
}