<?php
/**
 * SEO Schema Class
 * Handles structured data markup (Schema.org)
 *
 * @package SEOManager
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class SEO_Schema {
    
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
        if (get_option('seo_manager_enable_schema', 1)) {
            add_action('wp_head', array($this, 'output_schema_markup'), 20);
        }
    }
    
    /**
     * Output schema markup
     */
    public function output_schema_markup() {
        if (is_admin()) {
            return;
        }
        
        $schema_data = array();
        
        // Always add website schema
        $schema_data[] = $this->get_website_schema();
        
        if (is_front_page()) {
            $schema_data[] = $this->get_organization_schema();
        } elseif (is_single()) {
            $schema_data[] = $this->get_article_schema();
        } elseif (is_page()) {
            $schema_data[] = $this->get_webpage_schema();
        } elseif (is_author()) {
            $schema_data[] = $this->get_person_schema();
        } elseif (is_category() || is_tag()) {
            $schema_data[] = $this->get_collection_page_schema();
        }
        
        // Check for custom post types
        if (is_singular('event')) {
            $schema_data[] = $this->get_event_schema();
        }
        
        // Output JSON-LD
        if (!empty($schema_data)) {
            echo '<script type="application/ld+json">' . "\n";
            echo json_encode($schema_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            echo "\n" . '</script>' . "\n";
        }
    }
    
    /**
     * Get website schema
     */
    private function get_website_schema() {
        return array(
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => get_bloginfo('name'),
            'description' => get_bloginfo('description'),
            'url' => home_url('/'),
            'potentialAction' => array(
                '@type' => 'SearchAction',
                'target' => array(
                    '@type' => 'EntryPoint',
                    'urlTemplate' => home_url('/?s={search_term_string}')
                ),
                'query-input' => 'required name=search_term_string'
            )
        );
    }
    
    /**
     * Get organization schema
     */
    private function get_organization_schema() {
        $logo_id = get_theme_mod('custom_logo');
        $logo_url = $logo_id ? wp_get_attachment_image_url($logo_id, 'full') : '';
        
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => get_bloginfo('name'),
            'description' => get_bloginfo('description'),
            'url' => home_url('/'),
            'sameAs' => $this->get_social_profiles()
        );
        
        if ($logo_url) {
            $schema['logo'] = array(
                '@type' => 'ImageObject',
                'url' => $logo_url
            );
        }
        
        return $schema;
    }
    
    /**
     * Get article schema
     */
    private function get_article_schema() {
        global $post;
        
        $author = get_userdata($post->post_author);
        $featured_image = get_the_post_thumbnail_url($post->ID, 'full');
        
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => get_the_title(),
            'description' => $this->get_post_description($post->ID),
            'url' => get_permalink($post->ID),
            'datePublished' => get_the_date('c', $post->ID),
            'dateModified' => get_the_modified_date('c', $post->ID),
            'author' => array(
                '@type' => 'Person',
                'name' => $author->display_name,
                'url' => get_author_posts_url($author->ID)
            ),
            'publisher' => array(
                '@type' => 'Organization',
                'name' => get_bloginfo('name'),
                'url' => home_url('/')
            ),
            'mainEntityOfPage' => array(
                '@type' => 'WebPage',
                '@id' => get_permalink($post->ID)
            )
        );
        
        // Add image if available
        if ($featured_image) {
            $schema['image'] = array(
                '@type' => 'ImageObject',
                'url' => $featured_image
            );
        }
        
        // Add categories
        $categories = get_the_category($post->ID);
        if ($categories) {
            $schema['articleSection'] = array();
            foreach ($categories as $category) {
                $schema['articleSection'][] = $category->name;
            }
        }
        
        // Add word count
        $word_count = str_word_count(strip_tags($post->post_content));
        if ($word_count > 0) {
            $schema['wordCount'] = $word_count;
        }
        
        return $schema;
    }
    
    /**
     * Get webpage schema
     */
    private function get_webpage_schema() {
        global $post;
        
        return array(
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => get_the_title(),
            'description' => $this->get_post_description($post->ID),
            'url' => get_permalink($post->ID),
            'datePublished' => get_the_date('c', $post->ID),
            'dateModified' => get_the_modified_date('c', $post->ID),
            'isPartOf' => array(
                '@type' => 'WebSite',
                'name' => get_bloginfo('name'),
                'url' => home_url('/')
            )
        );
    }
    
    /**
     * Get person schema (for author pages)
     */
    private function get_person_schema() {
        $author = get_queried_object();
        $avatar_url = get_avatar_url($author->ID, array('size' => 512));
        
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $author->display_name,
            'description' => get_the_author_meta('description', $author->ID),
            'url' => get_author_posts_url($author->ID),
            'sameAs' => array()
        );
        
        if ($avatar_url) {
            $schema['image'] = array(
                '@type' => 'ImageObject',
                'url' => $avatar_url
            );
        }
        
        // Add social profiles
        $website = get_the_author_meta('user_url', $author->ID);
        if ($website) {
            $schema['sameAs'][] = $website;
        }
        
        return $schema;
    }
    
    /**
     * Get collection page schema
     */
    private function get_collection_page_schema() {
        $term = get_queried_object();
        
        return array(
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $term->name,
            'description' => $term->description,
            'url' => get_term_link($term),
            'isPartOf' => array(
                '@type' => 'WebSite',
                'name' => get_bloginfo('name'),
                'url' => home_url('/')
            )
        );
    }
    
    /**
     * Get event schema (for custom event post type)
     */
    private function get_event_schema() {
        global $post;
        
        $event_date = get_post_meta($post->ID, '_event_date', true);
        $event_time = get_post_meta($post->ID, '_event_time', true);
        $event_location = get_post_meta($post->ID, '_event_location', true);
        $event_price = get_post_meta($post->ID, '_event_price', true);
        
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Event',
            'name' => get_the_title(),
            'description' => $this->get_post_description($post->ID),
            'url' => get_permalink($post->ID)
        );
        
        // Event date/time
        if ($event_date) {
            $start_date = $event_date;
            if ($event_time) {
                $start_date .= 'T' . $event_time;
            }
            $schema['startDate'] = $start_date;
        }
        
        // Location
        if ($event_location) {
            $schema['location'] = array(
                '@type' => 'Place',
                'name' => $event_location
            );
        }
        
        // Price
        if ($event_price && $event_price !== 'Free') {
            $price_value = preg_replace('/[^0-9.]/', '', $event_price);
            if ($price_value) {
                $schema['offers'] = array(
                    '@type' => 'Offer',
                    'price' => $price_value,
                    'priceCurrency' => 'USD'
                );
            }
        } else {
            $schema['offers'] = array(
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'USD'
            );
        }
        
        // Organizer
        $author = get_userdata($post->post_author);
        $schema['organizer'] = array(
            '@type' => 'Organization',
            'name' => get_bloginfo('name'),
            'url' => home_url('/')
        );
        
        // Image
        $featured_image = get_the_post_thumbnail_url($post->ID, 'full');
        if ($featured_image) {
            $schema['image'] = $featured_image;
        }
        
        return $schema;
    }
    
    /**
     * Get product schema (for WooCommerce compatibility)
     */
    private function get_product_schema() {
        if (!function_exists('wc_get_product')) {
            return null;
        }
        
        global $post;
        $product = wc_get_product($post->ID);
        
        if (!$product) {
            return null;
        }
        
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->get_name(),
            'description' => $product->get_short_description(),
            'sku' => $product->get_sku(),
            'url' => get_permalink($post->ID)
        );
        
        // Price
        $schema['offers'] = array(
            '@type' => 'Offer',
            'price' => $product->get_price(),
            'priceCurrency' => function_exists('get_woocommerce_currency') ? get_woocommerce_currency() : 'USD',
            'availability' => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock'
        );
        
        // Brand
        $brand = get_post_meta($post->ID, '_product_brand', true);
        if ($brand) {
            $schema['brand'] = array(
                '@type' => 'Brand',
                'name' => $brand
            );
        }
        
        // Reviews/Ratings
        $average_rating = $product->get_average_rating();
        $rating_count = $product->get_rating_count();
        
        if ($average_rating && $rating_count) {
            $schema['aggregateRating'] = array(
                '@type' => 'AggregateRating',
                'ratingValue' => $average_rating,
                'reviewCount' => $rating_count,
                'bestRating' => 5,
                'worstRating' => 1
            );
        }
        
        // Image
        $image_id = $product->get_image_id();
        if ($image_id) {
            $image_url = wp_get_attachment_image_url($image_id, 'full');
            $schema['image'] = $image_url;
        }
        
        return $schema;
    }
    
    /**
     * Get breadcrumb schema
     */
    public function get_breadcrumb_schema() {
        if (is_front_page()) {
            return null;
        }
        
        $breadcrumbs = array();
        $position = 1;
        
        // Home
        $breadcrumbs[] = array(
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => 'Home',
            'item' => home_url('/')
        );
        
        if (is_category() || is_tag()) {
            $term = get_queried_object();
            $breadcrumbs[] = array(
                '@type' => 'ListItem',
                'position' => $position++,
                'name' => $term->name,
                'item' => get_term_link($term)
            );
        } elseif (is_single()) {
            global $post;
            
            // Add categories
            $categories = get_the_category($post->ID);
            if ($categories) {
                $category = $categories[0];
                $breadcrumbs[] = array(
                    '@type' => 'ListItem',
                    'position' => $position++,
                    'name' => $category->name,
                    'item' => get_category_link($category->term_id)
                );
            }
            
            // Add post
            $breadcrumbs[] = array(
                '@type' => 'ListItem',
                'position' => $position++,
                'name' => get_the_title(),
                'item' => get_permalink($post->ID)
            );
        } elseif (is_page()) {
            global $post;
            
            // Add parent pages
            $ancestors = get_post_ancestors($post->ID);
            $ancestors = array_reverse($ancestors);
            
            foreach ($ancestors as $ancestor) {
                $breadcrumbs[] = array(
                    '@type' => 'ListItem',
                    'position' => $position++,
                    'name' => get_the_title($ancestor),
                    'item' => get_permalink($ancestor)
                );
            }
            
            // Add current page
            $breadcrumbs[] = array(
                '@type' => 'ListItem',
                'position' => $position++,
                'name' => get_the_title(),
                'item' => get_permalink($post->ID)
            );
        }
        
        if (count($breadcrumbs) <= 1) {
            return null;
        }
        
        return array(
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $breadcrumbs
        );
    }
    
    /**
     * Get post description
     */
    private function get_post_description($post_id) {
        $description = get_post_meta($post_id, '_seo_description', true);
        if (!$description) {
            $post = get_post($post_id);
            $description = wp_trim_words(strip_tags($post->post_content), 25);
        }
        return $description;
    }
    
    /**
     * Get social profiles
     */
    private function get_social_profiles() {
        $profiles = array();
        
        // Add social profile URLs from options
        $facebook = get_option('seo_manager_facebook_url');
        $twitter = get_option('seo_manager_twitter_url');
        $linkedin = get_option('seo_manager_linkedin_url');
        $instagram = get_option('seo_manager_instagram_url');
        
        if ($facebook) $profiles[] = $facebook;
        if ($twitter) $profiles[] = $twitter;
        if ($linkedin) $profiles[] = $linkedin;
        if ($instagram) $profiles[] = $instagram;
        
        return $profiles;
    }
    
    /**
     * Validate schema markup
     */
    public function validate_schema($schema_data) {
        // Basic validation
        if (!is_array($schema_data) || empty($schema_data['@context']) || empty($schema_data['@type'])) {
            return false;
        }
        
        // Check required fields based on type
        switch ($schema_data['@type']) {
            case 'Article':
                return !empty($schema_data['headline']) && !empty($schema_data['author']);
            case 'Event':
                return !empty($schema_data['name']) && !empty($schema_data['startDate']);
            case 'Product':
                return !empty($schema_data['name']) && !empty($schema_data['offers']);
            default:
                return true;
        }
    }
}