<?php
/**
 * Child Event Theme Functions
 * 
 * @package ChildEvent
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue parent and child theme styles
 */
function child_event_enqueue_styles() {
    // Get parent theme info
    $parent_style = 'twentytwentyfour-style';
    
    // Enqueue parent theme style
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/style.css');
    
    // Enqueue child theme style with parent as dependency
    wp_enqueue_style('child-event-style',
        get_stylesheet_directory_uri() . '/style.css',
        array($parent_style),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'child_event_enqueue_styles');

/**
 * Theme setup function
 */
function child_event_setup() {
    // Add theme support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
    // Add theme support for custom background
    add_theme_support('custom-background', array(
        'default-color' => 'ffffff',
    ));
    
    // Add theme support for post thumbnails
    add_theme_support('post-thumbnails');
    
    // Add custom image sizes for events
    add_image_size('event-thumbnail', 300, 200, true);
    add_image_size('event-large', 800, 400, true);
}
add_action('after_setup_theme', 'child_event_setup');

/**
 * Register custom post type for Events
 */
function child_event_register_post_types() {
    // Register Events post type
    register_post_type('event', array(
        'labels' => array(
            'name'               => 'Events',
            'singular_name'      => 'Event',
            'menu_name'          => 'Events',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New Event',
            'edit_item'          => 'Edit Event',
            'new_item'           => 'New Event',
            'view_item'          => 'View Event',
            'search_items'       => 'Search Events',
            'not_found'          => 'No events found',
            'not_found_in_trash' => 'No events found in trash',
        ),
        'public'        => true,
        'menu_icon'     => 'dashicons-calendar-alt',
        'supports'      => array('title', 'editor', 'thumbnail', 'excerpt'),
        'has_archive'   => true,
        'rewrite'       => array('slug' => 'events'),
        'show_in_rest'  => true, // Enable Gutenberg editor
    ));
}
add_action('init', 'child_event_register_post_types');

/**
 * Add custom meta boxes for events
 */
function child_event_add_meta_boxes() {
    add_meta_box(
        'event-details',
        'Event Details',
        'child_event_meta_box_callback',
        'event',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'child_event_add_meta_boxes');

/**
 * Meta box callback function
 */
function child_event_meta_box_callback($post) {
    // Add nonce field for security
    wp_nonce_field('child_event_meta_box', 'child_event_meta_box_nonce');
    
    // Get current values
    $event_date = get_post_meta($post->ID, '_event_date', true);
    $event_time = get_post_meta($post->ID, '_event_time', true);
    $event_location = get_post_meta($post->ID, '_event_location', true);
    $event_price = get_post_meta($post->ID, '_event_price', true);
    
    echo '<table class="form-table">';
    echo '<tr>';
    echo '<th><label for="event_date">Event Date:</label></th>';
    echo '<td><input type="date" id="event_date" name="event_date" value="' . esc_attr($event_date) . '" /></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="event_time">Event Time:</label></th>';
    echo '<td><input type="time" id="event_time" name="event_time" value="' . esc_attr($event_time) . '" /></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="event_location">Location:</label></th>';
    echo '<td><input type="text" id="event_location" name="event_location" value="' . esc_attr($event_location) . '" style="width: 100%;" /></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="event_price">Price:</label></th>';
    echo '<td><input type="text" id="event_price" name="event_price" value="' . esc_attr($event_price) . '" placeholder="Free or $25.00" /></td>';
    echo '</tr>';
    echo '</table>';
}

/**
 * Save event meta data
 */
function child_event_save_meta_box($post_id) {
    // Check if nonce is valid
    if (!isset($_POST['child_event_meta_box_nonce']) || 
        !wp_verify_nonce($_POST['child_event_meta_box_nonce'], 'child_event_meta_box')) {
        return;
    }
    
    // Check if user has permission to edit
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    // Save meta data
    if (isset($_POST['event_date'])) {
        update_post_meta($post_id, '_event_date', sanitize_text_field($_POST['event_date']));
    }
    
    if (isset($_POST['event_time'])) {
        update_post_meta($post_id, '_event_time', sanitize_text_field($_POST['event_time']));
    }
    
    if (isset($_POST['event_location'])) {
        update_post_meta($post_id, '_event_location', sanitize_text_field($_POST['event_location']));
    }
    
    if (isset($_POST['event_price'])) {
        update_post_meta($post_id, '_event_price', sanitize_text_field($_POST['event_price']));
    }
}
add_action('save_post', 'child_event_save_meta_box');

/**
 * Register navigation menu
 */
function child_event_register_menus() {
    register_nav_menus(array(
        'main-menu' => 'Main Menu',
        'footer-menu' => 'Footer Menu',
    ));
}
add_action('init', 'child_event_register_menus');

/**
 * Add custom excerpt length for events
 */
function child_event_excerpt_length($length) {
    if (is_post_type_archive('event') || is_singular('event')) {
        return 30;
    }
    return $length;
}
add_filter('excerpt_length', 'child_event_excerpt_length');

/**
 * Customize excerpt more text
 */
function child_event_excerpt_more($more) {
    if (is_post_type_archive('event') || is_singular('event')) {
        return ' <a href="' . get_permalink() . '">Read more...</a>';
    }
    return $more;
}
add_filter('excerpt_more', 'child_event_excerpt_more');

/**
 * Enqueue custom JavaScript
 */
function child_event_enqueue_scripts() {
    wp_enqueue_script(
        'child-event-js',
        get_stylesheet_directory_uri() . '/js/child-event.js',
        array('jquery'),
        wp_get_theme()->get('Version'),
        true
    );
}
add_action('wp_enqueue_scripts', 'child_event_enqueue_scripts');