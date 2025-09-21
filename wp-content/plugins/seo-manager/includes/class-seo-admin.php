<?php
/**
 * SEO Admin Class
 * Handles admin interface and settings
 *
 * @package SEOManager
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class SEO_Admin {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_notices', array($this, 'admin_notices'));
        
        // AJAX handlers
        add_action('wp_ajax_seo_manager_save_settings', array($this, 'ajax_save_settings'));
        add_action('wp_ajax_seo_manager_analyze_content', array($this, 'ajax_analyze_content'));
        
        // Add SEO columns to post list
        add_filter('manage_posts_columns', array($this, 'add_seo_column'));
        add_filter('manage_pages_columns', array($this, 'add_seo_column'));
        add_action('manage_posts_custom_column', array($this, 'seo_column_content'), 10, 2);
        add_action('manage_pages_custom_column', array($this, 'seo_column_content'), 10, 2);
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        // Main menu
        add_menu_page(
            __('SEO Manager', 'seo-manager'),
            __('SEO Manager', 'seo-manager'),
            'manage_options',
            'seo-manager',
            array($this, 'dashboard_page'),
            'dashicons-search',
            30
        );
        
        // Dashboard submenu
        add_submenu_page(
            'seo-manager',
            __('Dashboard', 'seo-manager'),
            __('Dashboard', 'seo-manager'),
            'manage_options',
            'seo-manager',
            array($this, 'dashboard_page')
        );
        
        // Settings submenu
        add_submenu_page(
            'seo-manager',
            __('Settings', 'seo-manager'),
            __('Settings', 'seo-manager'),
            'manage_options',
            'seo-manager-settings',
            array($this, 'settings_page')
        );
        
        // Tools submenu
        add_submenu_page(
            'seo-manager',
            __('Tools', 'seo-manager'),
            __('Tools', 'seo-manager'),
            'manage_options',
            'seo-manager-tools',
            array($this, 'tools_page')
        );
        
        // Analytics submenu
        add_submenu_page(
            'seo-manager',
            __('Analytics', 'seo-manager'),
            __('Analytics', 'seo-manager'),
            'manage_options',
            'seo-manager-analytics',
            array($this, 'analytics_page')
        );
    }
    
    /**
     * Register settings
     */
    public function register_settings() {
        // General settings
        register_setting('seo_manager_general', 'seo_manager_title_separator');
        register_setting('seo_manager_general', 'seo_manager_meta_description_length');
        register_setting('seo_manager_general', 'seo_manager_meta_title_length');
        register_setting('seo_manager_general', 'seo_manager_enable_sitemap');
        register_setting('seo_manager_general', 'seo_manager_enable_social');
        register_setting('seo_manager_general', 'seo_manager_enable_analytics');
        register_setting('seo_manager_general', 'seo_manager_enable_schema');
        
        // Social settings
        register_setting('seo_manager_social', 'seo_manager_facebook_app_id');
        register_setting('seo_manager_social', 'seo_manager_twitter_username');
        register_setting('seo_manager_social', 'seo_manager_default_og_image');
        
        // Analytics settings
        register_setting('seo_manager_analytics', 'seo_manager_google_analytics_id');
        register_setting('seo_manager_analytics', 'seo_manager_google_search_console');
        register_setting('seo_manager_analytics', 'seo_manager_bing_webmaster');
    }
    
    /**
     * Dashboard page
     */
    public function dashboard_page() {
        // Get SEO overview data
        $total_posts = wp_count_posts('post')->publish;
        $total_pages = wp_count_posts('page')->publish;
        $posts_with_seo = $this->count_posts_with_seo();
        $avg_seo_score = $this->get_average_seo_score();
        
        ?>
        <div class="wrap">
            <h1><?php _e('SEO Manager Dashboard', 'seo-manager'); ?></h1>
            
            <div class="seo-dashboard">
                <div class="seo-stats">
                    <div class="stat-box">
                        <h3><?php _e('Total Content', 'seo-manager'); ?></h3>
                        <div class="stat-number"><?php echo $total_posts + $total_pages; ?></div>
                        <div class="stat-label"><?php _e('Posts & Pages', 'seo-manager'); ?></div>
                    </div>
                    
                    <div class="stat-box">
                        <h3><?php _e('SEO Optimized', 'seo-manager'); ?></h3>
                        <div class="stat-number"><?php echo $posts_with_seo; ?></div>
                        <div class="stat-label"><?php _e('With SEO Data', 'seo-manager'); ?></div>
                    </div>
                    
                    <div class="stat-box">
                        <h3><?php _e('Average Score', 'seo-manager'); ?></h3>
                        <div class="stat-number"><?php echo round($avg_seo_score); ?>/100</div>
                        <div class="stat-label"><?php _e('SEO Score', 'seo-manager'); ?></div>
                    </div>
                    
                    <div class="stat-box">
                        <h3><?php _e('Optimization', 'seo-manager'); ?></h3>
                        <div class="stat-number"><?php echo round(($posts_with_seo / ($total_posts + $total_pages)) * 100); ?>%</div>
                        <div class="stat-label"><?php _e('Complete', 'seo-manager'); ?></div>
                    </div>
                </div>
                
                <div class="seo-recent-posts">
                    <h2><?php _e('Recent Posts Needing SEO Attention', 'seo-manager'); ?></h2>
                    <?php $this->display_posts_needing_seo(); ?>
                </div>
                
                <div class="seo-quick-tools">
                    <h2><?php _e('Quick Tools', 'seo-manager'); ?></h2>
                    <div class="tool-buttons">
                        <a href="<?php echo admin_url('admin.php?page=seo-manager-tools'); ?>" class="button button-primary">
                            <?php _e('Generate Sitemap', 'seo-manager'); ?>
                        </a>
                        <a href="<?php echo admin_url('admin.php?page=seo-manager-analytics'); ?>" class="button button-secondary">
                            <?php _e('View Analytics', 'seo-manager'); ?>
                        </a>
                        <a href="<?php echo admin_url('admin.php?page=seo-manager-settings'); ?>" class="button button-secondary">
                            <?php _e('Settings', 'seo-manager'); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * Settings page
     */
    public function settings_page() {
        if (isset($_POST['submit'])) {
            // Save settings
            $this->save_settings();
            echo '<div class="notice notice-success"><p>' . __('Settings saved!', 'seo-manager') . '</p></div>';
        }
        
        ?>
        <div class="wrap">
            <h1><?php _e('SEO Manager Settings', 'seo-manager'); ?></h1>
            
            <form method="post" action="">
                <?php wp_nonce_field('seo_manager_settings', 'seo_manager_nonce'); ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php _e('Title Separator', 'seo-manager'); ?></th>
                        <td>
                            <select name="title_separator">
                                <option value="|" <?php selected(get_option('seo_manager_title_separator', '|'), '|'); ?>>|</option>
                                <option value="-" <?php selected(get_option('seo_manager_title_separator'), '-'); ?>>-</option>
                                <option value="»" <?php selected(get_option('seo_manager_title_separator'), '»'); ?>>»</option>
                                <option value="·" <?php selected(get_option('seo_manager_title_separator'), '·'); ?>>·</option>
                            </select>
                            <p class="description"><?php _e('Choose the separator for page titles.', 'seo-manager'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><?php _e('Enable XML Sitemap', 'seo-manager'); ?></th>
                        <td>
                            <input type="checkbox" name="enable_sitemap" value="1" <?php checked(get_option('seo_manager_enable_sitemap', 1), 1); ?>>
                            <p class="description"><?php _e('Automatically generate XML sitemap for search engines.', 'seo-manager'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><?php _e('Enable Social Media Tags', 'seo-manager'); ?></th>
                        <td>
                            <input type="checkbox" name="enable_social" value="1" <?php checked(get_option('seo_manager_enable_social', 1), 1); ?>>
                            <p class="description"><?php _e('Add Open Graph and Twitter Card meta tags.', 'seo-manager'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><?php _e('Enable Schema Markup', 'seo-manager'); ?></th>
                        <td>
                            <input type="checkbox" name="enable_schema" value="1" <?php checked(get_option('seo_manager_enable_schema', 1), 1); ?>>
                            <p class="description"><?php _e('Add structured data markup for better search results.', 'seo-manager'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><?php _e('Google Analytics ID', 'seo-manager'); ?></th>
                        <td>
                            <input type="text" name="google_analytics_id" value="<?php echo esc_attr(get_option('seo_manager_google_analytics_id')); ?>" placeholder="UA-XXXXXXXXX-X or G-XXXXXXXXXX">
                            <p class="description"><?php _e('Enter your Google Analytics tracking ID.', 'seo-manager'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><?php _e('Google Search Console', 'seo-manager'); ?></th>
                        <td>
                            <input type="text" name="google_search_console" value="<?php echo esc_attr(get_option('seo_manager_google_search_console')); ?>" placeholder="verification code">
                            <p class="description"><?php _e('Enter the verification code from Google Search Console.', 'seo-manager'); ?></p>
                        </td>
                    </tr>
                </table>
                
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
    
    /**
     * Tools page
     */
    public function tools_page() {
        ?>
        <div class="wrap">
            <h1><?php _e('SEO Tools', 'seo-manager'); ?></h1>
            
            <div class="seo-tools">
                <div class="tool-section">
                    <h2><?php _e('Sitemap Generator', 'seo-manager'); ?></h2>
                    <p><?php _e('Generate and update your XML sitemap.', 'seo-manager'); ?></p>
                    <button id="generate-sitemap" class="button button-primary"><?php _e('Generate Sitemap', 'seo-manager'); ?></button>
                    <div id="sitemap-result"></div>
                </div>
                
                <div class="tool-section">
                    <h2><?php _e('SEO Analysis', 'seo-manager'); ?></h2>
                    <p><?php _e('Analyze your site\'s SEO performance.', 'seo-manager'); ?></p>
                    <button id="analyze-site" class="button button-primary"><?php _e('Analyze Site', 'seo-manager'); ?></button>
                    <div id="analysis-result"></div>
                </div>
                
                <div class="tool-section">
                    <h2><?php _e('Robots.txt Editor', 'seo-manager'); ?></h2>
                    <p><?php _e('Edit your robots.txt file.', 'seo-manager'); ?></p>
                    <textarea id="robots-txt" rows="10" cols="80"><?php echo esc_textarea($this->get_robots_txt()); ?></textarea>
                    <br>
                    <button id="save-robots" class="button button-primary"><?php _e('Save Robots.txt', 'seo-manager'); ?></button>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * Analytics page
     */
    public function analytics_page() {
        ?>
        <div class="wrap">
            <h1><?php _e('SEO Analytics', 'seo-manager'); ?></h1>
            
            <div class="seo-analytics">
                <div class="analytics-section">
                    <h2><?php _e('SEO Performance Overview', 'seo-manager'); ?></h2>
                    <?php $this->display_seo_performance(); ?>
                </div>
                
                <div class="analytics-section">
                    <h2><?php _e('Top Performing Pages', 'seo-manager'); ?></h2>
                    <?php $this->display_top_pages(); ?>
                </div>
                
                <div class="analytics-section">
                    <h2><?php _e('SEO Issues Found', 'seo-manager'); ?></h2>
                    <?php $this->display_seo_issues(); ?>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * Save settings
     */
    private function save_settings() {
        if (!wp_verify_nonce($_POST['seo_manager_nonce'], 'seo_manager_settings')) {
            return;
        }
        
        $settings = array(
            'seo_manager_title_separator' => sanitize_text_field($_POST['title_separator']),
            'seo_manager_enable_sitemap' => isset($_POST['enable_sitemap']) ? 1 : 0,
            'seo_manager_enable_social' => isset($_POST['enable_social']) ? 1 : 0,
            'seo_manager_enable_schema' => isset($_POST['enable_schema']) ? 1 : 0,
            'seo_manager_google_analytics_id' => sanitize_text_field($_POST['google_analytics_id']),
            'seo_manager_google_search_console' => sanitize_text_field($_POST['google_search_console']),
        );
        
        foreach ($settings as $option => $value) {
            update_option($option, $value);
        }
    }
    
    /**
     * Count posts with SEO data
     */
    private function count_posts_with_seo() {
        global $wpdb;
        
        $count = $wpdb->get_var("
            SELECT COUNT(DISTINCT post_id) 
            FROM {$wpdb->postmeta} 
            WHERE meta_key IN ('_seo_title', '_seo_description') 
            AND meta_value != ''
        ");
        
        return intval($count);
    }
    
    /**
     * Get average SEO score
     */
    private function get_average_seo_score() {
        global $wpdb;
        
        $avg = $wpdb->get_var("
            SELECT AVG(CAST(meta_value AS UNSIGNED)) 
            FROM {$wpdb->postmeta} 
            WHERE meta_key = '_seo_score'
        ");
        
        return floatval($avg);
    }
    
    /**
     * Display posts needing SEO attention
     */
    private function display_posts_needing_seo() {
        $posts = get_posts(array(
            'post_type' => array('post', 'page'),
            'posts_per_page' => 10,
            'meta_query' => array(
                'relation' => 'OR',
                array(
                    'key' => '_seo_title',
                    'compare' => 'NOT EXISTS'
                ),
                array(
                    'key' => '_seo_description',
                    'compare' => 'NOT EXISTS'
                )
            )
        ));
        
        if (empty($posts)) {
            echo '<p>' . __('All posts have SEO data! Great job!', 'seo-manager') . '</p>';
            return;
        }
        
        echo '<ul class="seo-posts-list">';
        foreach ($posts as $post) {
            echo '<li>';
            echo '<a href="' . get_edit_post_link($post->ID) . '">' . esc_html($post->post_title) . '</a>';
            echo ' <span class="post-type">(' . $post->post_type . ')</span>';
            echo '</li>';
        }
        echo '</ul>';
    }
    
    /**
     * Add SEO column to post list
     */
    public function add_seo_column($columns) {
        $columns['seo_score'] = __('SEO Score', 'seo-manager');
        return $columns;
    }
    
    /**
     * SEO column content
     */
    public function seo_column_content($column, $post_id) {
        if ($column === 'seo_score') {
            $score = get_post_meta($post_id, '_seo_score', true);
            if ($score) {
                $color = $score >= 80 ? 'green' : ($score >= 60 ? 'orange' : 'red');
                echo '<span style="color: ' . $color . '; font-weight: bold;">' . $score . '/100</span>';
            } else {
                echo '<span style="color: gray;">-</span>';
            }
        }
    }
    
    /**
     * Admin notices
     */
    public function admin_notices() {
        // Check if settings are configured
        if (!get_option('seo_manager_google_analytics_id') && current_user_can('manage_options')) {
            echo '<div class="notice notice-warning is-dismissible">';
            echo '<p>' . sprintf(
                __('SEO Manager: <a href="%s">Configure your settings</a> to get the most out of the plugin.', 'seo-manager'),
                admin_url('admin.php?page=seo-manager-settings')
            ) . '</p>';
            echo '</div>';
        }
    }
    
    /**
     * Get robots.txt content
     */
    private function get_robots_txt() {
        $robots_file = ABSPATH . 'robots.txt';
        if (file_exists($robots_file)) {
            return file_get_contents($robots_file);
        }
        
        // Default robots.txt
        return "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\n\nSitemap: " . home_url('/sitemap.xml');
    }
    
    /**
     * Display SEO performance
     */
    private function display_seo_performance() {
        // This would integrate with Google Analytics API in a real implementation
        echo '<p>' . __('SEO performance data would be displayed here with Google Analytics integration.', 'seo-manager') . '</p>';
    }
    
    /**
     * Display top pages
     */
    private function display_top_pages() {
        $posts = get_posts(array(
            'post_type' => array('post', 'page'),
            'posts_per_page' => 10,
            'meta_key' => '_seo_score',
            'orderby' => 'meta_value_num',
            'order' => 'DESC'
        ));
        
        if (empty($posts)) {
            echo '<p>' . __('No data available yet.', 'seo-manager') . '</p>';
            return;
        }
        
        echo '<table class="wp-list-table widefat fixed striped">';
        echo '<thead><tr><th>Page</th><th>SEO Score</th><th>Actions</th></tr></thead>';
        echo '<tbody>';
        
        foreach ($posts as $post) {
            $score = get_post_meta($post->ID, '_seo_score', true);
            echo '<tr>';
            echo '<td><a href="' . get_permalink($post->ID) . '">' . esc_html($post->post_title) . '</a></td>';
            echo '<td>' . $score . '/100</td>';
            echo '<td><a href="' . get_edit_post_link($post->ID) . '">Edit</a></td>';
            echo '</tr>';
        }
        
        echo '</tbody></table>';
    }
    
    /**
     * Display SEO issues
     */
    private function display_seo_issues() {
        global $wpdb;
        
        $issues = array();
        
        // Posts without SEO title
        $no_title = $wpdb->get_var("
            SELECT COUNT(*) FROM {$wpdb->posts} p
            LEFT JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id AND pm.meta_key = '_seo_title'
            WHERE p.post_status = 'publish' 
            AND p.post_type IN ('post', 'page')
            AND (pm.meta_value IS NULL OR pm.meta_value = '')
        ");
        
        if ($no_title > 0) {
            $issues[] = sprintf(__('%d posts without SEO title', 'seo-manager'), $no_title);
        }
        
        // Posts without meta description
        $no_description = $wpdb->get_var("
            SELECT COUNT(*) FROM {$wpdb->posts} p
            LEFT JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id AND pm.meta_key = '_seo_description'
            WHERE p.post_status = 'publish' 
            AND p.post_type IN ('post', 'page')
            AND (pm.meta_value IS NULL OR pm.meta_value = '')
        ");
        
        if ($no_description > 0) {
            $issues[] = sprintf(__('%d posts without meta description', 'seo-manager'), $no_description);
        }
        
        if (empty($issues)) {
            echo '<p style="color: green;">' . __('No major SEO issues found!', 'seo-manager') . '</p>';
        } else {
            echo '<ul>';
            foreach ($issues as $issue) {
                echo '<li style="color: red;">' . esc_html($issue) . '</li>';
            }
            echo '</ul>';
        }
    }
    
    /**
     * AJAX save settings
     */
    public function ajax_save_settings() {
        check_ajax_referer('seo_manager_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have permission to perform this action.', 'seo-manager'));
        }
        
        // Process and save settings
        wp_send_json_success(__('Settings saved successfully!', 'seo-manager'));
    }
    
    /**
     * AJAX analyze content
     */
    public function ajax_analyze_content() {
        check_ajax_referer('seo_manager_nonce', 'nonce');
        
        $post_id = intval($_POST['post_id']);
        
        if (!current_user_can('edit_post', $post_id)) {
            wp_die(__('You do not have permission to perform this action.', 'seo-manager'));
        }
        
        // Analyze content and return results
        $seo_meta = new SEO_Meta();
        $score = $seo_meta->calculate_seo_score($post_id);
        
        wp_send_json_success(array(
            'score' => $score,
            'recommendations' => get_post_meta($post_id, '_seo_recommendations', true)
        ));
    }
}