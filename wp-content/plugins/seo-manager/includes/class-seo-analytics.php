<?php
/**
 * SEO Analytics Class
 * Handles SEO analytics and tracking
 *
 * @package SEOManager
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class SEO_Analytics {
    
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
        if (get_option('seo_manager_enable_analytics', 1)) {
            // Add Google Analytics
            add_action('wp_head', array($this, 'add_google_analytics'));
            
            // Add Search Console verification
            add_action('wp_head', array($this, 'add_search_console_verification'));
            
            // Add Bing Webmaster verification
            add_action('wp_head', array($this, 'add_bing_verification'));
            
            // Track internal analytics
            add_action('wp', array($this, 'track_page_view'));
        }
    }
    
    /**
     * Add Google Analytics code
     */
    public function add_google_analytics() {
        $ga_id = get_option('seo_manager_google_analytics_id');
        if (!$ga_id || is_admin() || current_user_can('manage_options')) {
            return;
        }
        
        // Detect GA4 or Universal Analytics
        if (strpos($ga_id, 'G-') === 0) {
            // GA4
            ?>
            <!-- Global site tag (gtag.js) - Google Analytics -->
            <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr($ga_id); ?>"></script>
            <script>
                window.dataLayer = window.dataLayer || [];
                function gtag(){dataLayer.push(arguments);}
                gtag('js', new Date());
                gtag('config', '<?php echo esc_js($ga_id); ?>');
            </script>
            <?php
        } else {
            // Universal Analytics
            ?>
            <!-- Google Analytics -->
            <script>
                (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
                (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
                m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
                })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');
                
                ga('create', '<?php echo esc_js($ga_id); ?>', 'auto');
                ga('send', 'pageview');
            </script>
            <?php
        }
    }
    
    /**
     * Add Google Search Console verification
     */
    public function add_search_console_verification() {
        $verification_code = get_option('seo_manager_google_search_console');
        if ($verification_code && !is_admin()) {
            echo '<meta name="google-site-verification" content="' . esc_attr($verification_code) . '">' . "\n";
        }
    }
    
    /**
     * Add Bing Webmaster verification
     */
    public function add_bing_verification() {
        $verification_code = get_option('seo_manager_bing_webmaster');
        if ($verification_code && !is_admin()) {
            echo '<meta name="msvalidate.01" content="' . esc_attr($verification_code) . '">' . "\n";
        }
    }
    
    /**
     * Track page view for internal analytics
     */
    public function track_page_view() {
        if (is_admin() || wp_is_json_request() || is_robots() || is_feed()) {
            return;
        }
        
        global $post;
        
        if (is_single() || is_page()) {
            $this->log_page_view($post->ID);
        }
    }
    
    /**
     * Log page view
     */
    private function log_page_view($post_id) {
        $views = get_post_meta($post_id, '_seo_page_views', true);
        $views = $views ? intval($views) + 1 : 1;
        update_post_meta($post_id, '_seo_page_views', $views);
        
        // Update last viewed
        update_post_meta($post_id, '_seo_last_viewed', current_time('mysql'));
    }
    
    /**
     * Get SEO performance data
     */
    public function get_seo_performance() {
        global $wpdb;
        
        $performance = array();
        
        // Average SEO score
        $avg_score = $wpdb->get_var("
            SELECT AVG(CAST(meta_value AS UNSIGNED)) 
            FROM {$wpdb->postmeta} 
            WHERE meta_key = '_seo_score' 
            AND meta_value != ''
        ");
        $performance['average_score'] = round($avg_score, 1);
        
        // Total content with SEO data
        $total_with_seo = $wpdb->get_var("
            SELECT COUNT(DISTINCT post_id) 
            FROM {$wpdb->postmeta} 
            WHERE meta_key IN ('_seo_title', '_seo_description') 
            AND meta_value != ''
        ");
        $performance['content_with_seo'] = intval($total_with_seo);
        
        // Total published content
        $total_content = $wpdb->get_var("
            SELECT COUNT(*) 
            FROM {$wpdb->posts} 
            WHERE post_status = 'publish' 
            AND post_type IN ('post', 'page')
        ");
        $performance['total_content'] = intval($total_content);
        
        // SEO completion percentage
        $performance['completion_percentage'] = $total_content > 0 ? 
            round(($total_with_seo / $total_content) * 100, 1) : 0;
        
        // Top performing pages
        $top_pages = $wpdb->get_results("
            SELECT p.ID, p.post_title, pm.meta_value as seo_score,
                   pv.meta_value as page_views
            FROM {$wpdb->posts} p
            LEFT JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id AND pm.meta_key = '_seo_score'
            LEFT JOIN {$wpdb->postmeta} pv ON p.ID = pv.post_id AND pv.meta_key = '_seo_page_views'
            WHERE p.post_status = 'publish' 
            AND p.post_type IN ('post', 'page')
            AND pm.meta_value IS NOT NULL
            ORDER BY CAST(pm.meta_value AS UNSIGNED) DESC
            LIMIT 10
        ");
        $performance['top_pages'] = $top_pages;
        
        // Recent SEO issues
        $issues = $this->get_seo_issues();
        $performance['issues'] = $issues;
        
        return $performance;
    }
    
    /**
     * Get SEO issues
     */
    public function get_seo_issues() {
        global $wpdb;
        
        $issues = array();
        
        // Posts without SEO title
        $no_title = $wpdb->get_results("
            SELECT p.ID, p.post_title, p.post_type
            FROM {$wpdb->posts} p
            LEFT JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id AND pm.meta_key = '_seo_title'
            WHERE p.post_status = 'publish' 
            AND p.post_type IN ('post', 'page')
            AND (pm.meta_value IS NULL OR pm.meta_value = '')
            LIMIT 20
        ");
        
        if (!empty($no_title)) {
            $issues['no_title'] = array(
                'title' => __('Posts without SEO title', 'seo-manager'),
                'count' => count($no_title),
                'posts' => $no_title,
                'severity' => 'high'
            );
        }
        
        // Posts without meta description
        $no_description = $wpdb->get_results("
            SELECT p.ID, p.post_title, p.post_type
            FROM {$wpdb->posts} p
            LEFT JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id AND pm.meta_key = '_seo_description'
            WHERE p.post_status = 'publish' 
            AND p.post_type IN ('post', 'page')
            AND (pm.meta_value IS NULL OR pm.meta_value = '')
            LIMIT 20
        ");
        
        if (!empty($no_description)) {
            $issues['no_description'] = array(
                'title' => __('Posts without meta description', 'seo-manager'),
                'count' => count($no_description),
                'posts' => $no_description,
                'severity' => 'high'
            );
        }
        
        // Posts with low SEO scores
        $low_scores = $wpdb->get_results("
            SELECT p.ID, p.post_title, p.post_type, pm.meta_value as seo_score
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id AND pm.meta_key = '_seo_score'
            WHERE p.post_status = 'publish' 
            AND p.post_type IN ('post', 'page')
            AND CAST(pm.meta_value AS UNSIGNED) < 60
            ORDER BY CAST(pm.meta_value AS UNSIGNED) ASC
            LIMIT 20
        ");
        
        if (!empty($low_scores)) {
            $issues['low_scores'] = array(
                'title' => __('Posts with low SEO scores', 'seo-manager'),
                'count' => count($low_scores),
                'posts' => $low_scores,
                'severity' => 'medium'
            );
        }
        
        // Posts without featured images
        $no_featured_image = $wpdb->get_results("
            SELECT p.ID, p.post_title, p.post_type
            FROM {$wpdb->posts} p
            LEFT JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id AND pm.meta_key = '_thumbnail_id'
            WHERE p.post_status = 'publish' 
            AND p.post_type IN ('post', 'page')
            AND pm.meta_value IS NULL
            LIMIT 20
        ");
        
        if (!empty($no_featured_image)) {
            $issues['no_featured_image'] = array(
                'title' => __('Posts without featured images', 'seo-manager'),
                'count' => count($no_featured_image),
                'posts' => $no_featured_image,
                'severity' => 'low'
            );
        }
        
        return $issues;
    }
    
    /**
     * Get page views data
     */
    public function get_page_views_data($post_id = null, $days = 30) {
        global $wpdb;
        
        if ($post_id) {
            // Get views for specific post
            $views = get_post_meta($post_id, '_seo_page_views', true);
            return intval($views);
        } else {
            // Get top viewed pages
            $top_pages = $wpdb->get_results("
                SELECT p.ID, p.post_title, pm.meta_value as page_views
                FROM {$wpdb->posts} p
                INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id AND pm.meta_key = '_seo_page_views'
                WHERE p.post_status = 'publish' 
                AND p.post_type IN ('post', 'page')
                ORDER BY CAST(pm.meta_value AS UNSIGNED) DESC
                LIMIT 20
            ");
            
            return $top_pages;
        }
    }
    
    /**
     * Generate SEO report
     */
    public function generate_seo_report() {
        $performance = $this->get_seo_performance();
        
        $report = array(
            'generated_at' => current_time('mysql'),
            'summary' => array(
                'total_content' => $performance['total_content'],
                'content_with_seo' => $performance['content_with_seo'],
                'completion_percentage' => $performance['completion_percentage'],
                'average_score' => $performance['average_score']
            ),
            'top_performing_pages' => $performance['top_pages'],
            'issues' => $performance['issues'],
            'recommendations' => $this->get_recommendations($performance)
        );
        
        // Save report to database
        update_option('seo_manager_last_report', $report);
        
        return $report;
    }
    
    /**
     * Get SEO recommendations
     */
    private function get_recommendations($performance) {
        $recommendations = array();
        
        if ($performance['completion_percentage'] < 80) {
            $recommendations[] = array(
                'type' => 'completion',
                'message' => sprintf(
                    __('Only %s%% of your content has SEO data. Consider optimizing more pages.', 'seo-manager'),
                    $performance['completion_percentage']
                ),
                'priority' => 'high'
            );
        }
        
        if ($performance['average_score'] < 70) {
            $recommendations[] = array(
                'type' => 'score',
                'message' => sprintf(
                    __('Your average SEO score is %s. Focus on improving content quality and SEO elements.', 'seo-manager'),
                    $performance['average_score']
                ),
                'priority' => 'high'
            );
        }
        
        if (!get_option('seo_manager_google_analytics_id')) {
            $recommendations[] = array(
                'type' => 'analytics',
                'message' => __('Set up Google Analytics to track your website performance.', 'seo-manager'),
                'priority' => 'medium'
            );
        }
        
        if (!get_option('seo_manager_google_search_console')) {
            $recommendations[] = array(
                'type' => 'search_console',
                'message' => __('Verify your site with Google Search Console for better insights.', 'seo-manager'),
                'priority' => 'medium'
            );
        }
        
        return $recommendations;
    }
    
    /**
     * Export analytics data
     */
    public function export_analytics_data($format = 'csv') {
        $performance = $this->get_seo_performance();
        
        if ($format === 'csv') {
            return $this->export_to_csv($performance);
        } elseif ($format === 'json') {
            return $this->export_to_json($performance);
        }
        
        return false;
    }
    
    /**
     * Export to CSV
     */
    private function export_to_csv($data) {
        $filename = 'seo-analytics-' . date('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // Headers
        fputcsv($output, array('Page Title', 'SEO Score', 'Page Views', 'Post Type'));
        
        // Data
        foreach ($data['top_pages'] as $page) {
            fputcsv($output, array(
                $page->post_title,
                $page->seo_score,
                $page->page_views ?: 0,
                get_post_type($page->ID)
            ));
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * Export to JSON
     */
    private function export_to_json($data) {
        $filename = 'seo-analytics-' . date('Y-m-d') . '.json';
        
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        echo json_encode($data, JSON_PRETTY_PRINT);
        exit;
    }
}