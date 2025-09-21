<?php
/**
 * Plugin Name: SEO Manager
 * Plugin URI: https://yourwebsite.com/seo-manager
 * Description: A comprehensive SEO management plugin for WordPress that handles meta tags, sitemaps, social media optimization, and more.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://yourwebsite.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: seo-manager
 * Domain Path: /languages
 * Requires at least: 5.0
 * Tested up to: 6.3
 * Requires PHP: 7.4
 *
 * @package SEOManager
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('SEO_MANAGER_VERSION', '1.0.0');
define('SEO_MANAGER_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SEO_MANAGER_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SEO_MANAGER_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main SEO Manager Class
 */
class SEOManager {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('init', array($this, 'init'));
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    /**
     * Initialize the plugin
     */
    public function init() {
        // Load text domain for translations
        load_plugin_textdomain('seo-manager', false, dirname(plugin_basename(__FILE__)) . '/languages');
        
        // Include required files
        $this->includes();
        
        // Initialize components
        $this->init_hooks();
    }
    
    /**
     * Include required files
     */
    private function includes() {
        require_once SEO_MANAGER_PLUGIN_DIR . 'includes/class-seo-meta.php';
        require_once SEO_MANAGER_PLUGIN_DIR . 'includes/class-seo-admin.php';
        require_once SEO_MANAGER_PLUGIN_DIR . 'includes/class-seo-sitemap.php';
        require_once SEO_MANAGER_PLUGIN_DIR . 'includes/class-seo-social.php';
        require_once SEO_MANAGER_PLUGIN_DIR . 'includes/class-seo-analytics.php';
        require_once SEO_MANAGER_PLUGIN_DIR . 'includes/class-seo-schema.php';
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Initialize classes
        new SEO_Meta();
        new SEO_Admin();
        new SEO_Sitemap();
        new SEO_Social();
        new SEO_Analytics();
        new SEO_Schema();
        
        // Add meta tags to head
        add_action('wp_head', array($this, 'add_meta_tags'));
        
        // Add admin styles and scripts
        add_action('admin_enqueue_scripts', array($this, 'admin_scripts'));
        
        // Add frontend scripts
        add_action('wp_enqueue_scripts', array($this, 'frontend_scripts'));
    }
    
    /**
     * Add meta tags to head
     */
    public function add_meta_tags() {
        if (is_admin() || wp_is_json_request()) {
            return;
        }
        
        // Basic meta tags
        echo '<meta name="generator" content="SEO Manager ' . SEO_MANAGER_VERSION . '">' . "\n";
        
        // Viewport meta tag
        echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">' . "\n";
        
        // Charset meta tag
        echo '<meta charset="' . get_bloginfo('charset') . '">' . "\n";
    }
    
    /**
     * Enqueue admin scripts and styles
     */
    public function admin_scripts($hook) {
        wp_enqueue_style(
            'seo-manager-admin',
            SEO_MANAGER_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            SEO_MANAGER_VERSION
        );
        
        wp_enqueue_script(
            'seo-manager-admin',
            SEO_MANAGER_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            SEO_MANAGER_VERSION,
            true
        );
        
        // Localize script
        wp_localize_script('seo-manager-admin', 'seoManager', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('seo_manager_nonce'),
            'strings' => array(
                'saving' => __('Saving...', 'seo-manager'),
                'saved' => __('Saved!', 'seo-manager'),
                'error' => __('Error saving settings', 'seo-manager'),
            )
        ));
    }
    
    /**
     * Enqueue frontend scripts
     */
    public function frontend_scripts() {
        wp_enqueue_script(
            'seo-manager-frontend',
            SEO_MANAGER_PLUGIN_URL . 'assets/js/frontend.js',
            array('jquery'),
            SEO_MANAGER_VERSION,
            true
        );
    }
    
    /**
     * Plugin activation
     */
    public function activate() {
        // Create database tables if needed
        $this->create_tables();
        
        // Set default options
        $this->set_default_options();
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Plugin deactivation
     */
    public function deactivate() {
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Create database tables
     */
    private function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // SEO Analytics table
        $table_name = $wpdb->prefix . 'seo_analytics';
        
        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            post_id bigint(20) NOT NULL,
            date_recorded datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            seo_score int(3) NOT NULL,
            issues longtext,
            recommendations longtext,
            PRIMARY KEY (id),
            KEY post_id (post_id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
    
    /**
     * Set default options
     */
    private function set_default_options() {
        $default_options = array(
            'seo_manager_title_separator' => '|',
            'seo_manager_meta_description_length' => 160,
            'seo_manager_meta_title_length' => 60,
            'seo_manager_enable_sitemap' => 1,
            'seo_manager_enable_social' => 1,
            'seo_manager_enable_analytics' => 1,
            'seo_manager_enable_schema' => 1,
        );
        
        foreach ($default_options as $option => $value) {
            if (!get_option($option)) {
                add_option($option, $value);
            }
        }
    }
}

// Initialize the plugin
if (!function_exists('add_action')) {
    exit; // Exit if accessed directly
}

new SEOManager();