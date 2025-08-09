<?php
/*
Plugin Name: Custom Event Manager
Description: A simple event management plugin example.
Version: 1.0
Author: Your Name
*/

// 1. Register Custom Post Type "Event"
function cem_register_event_cpt() {
    $args = array(
        'public' => true,
        'label'  => 'Events',
        'supports' => array('title', 'editor', 'custom-fields'),
        'has_archive' => true,
    );
    register_post_type('event', $args);
}
add_action('init', 'cem_register_event_cpt');

// 2. Add Meta Boxes for Event Date and Location
function cem_add_event_metaboxes() {
    add_meta_box('cem_event_date', 'Event Date', 'cem_event_date_callback', 'event', 'side', 'default');
    add_meta_box('cem_event_location', 'Event Location', 'cem_event_location_callback', 'event', 'side', 'default');
}
add_action('add_meta_boxes', 'cem_add_event_metaboxes');

// Callback for Event Date Meta Box
function cem_event_date_callback($post) {
    $value = get_post_meta($post->ID, '_cem_event_date', true);
    echo '<input type="date" name="cem_event_date" value="' . esc_attr($value) . '" />';
}

// Callback for Event Location Meta Box
function cem_event_location_callback($post) {
    $value = get_post_meta($post->ID, '_cem_event_location', true);
    echo '<input type="text" name="cem_event_location" value="' . esc_attr($value) . '" />';
}

// Save the meta box data
function cem_save_event_meta($post_id) {
    if (array_key_exists('cem_event_date', $_POST)) {
        update_post_meta($post_id, '_cem_event_date', sanitize_text_field($_POST['cem_event_date']));
    }
    if (array_key_exists('cem_event_location', $_POST)) {
        update_post_meta($post_id, '_cem_event_location', sanitize_text_field($_POST['cem_event_location']));
    }
}
add_action('save_post', 'cem_save_event_meta');

// 3. Shortcode to list latest 5 events
function cem_list_events() {
    $args = array(
        'post_type' => 'event',
        'posts_per_page' => 5,
    );
    $events = new WP_Query($args);
    $output = '<ul>';
    if ($events->have_posts()) {
        while ($events->have_posts()) {
            $events->the_post();
            $date = get_post_meta(get_the_ID(), '_cem_event_date', true);
            $location = get_post_meta(get_the_ID(), '_cem_event_location', true);
            $output .= '<li><a href="' . get_permalink() . '">' . get_the_title() . '</a>';
            if ($date) {
                $output .= ' — <em>Date: ' . esc_html($date) . '</em>';
            }
            if ($location) {
                $output .= ' — <em>Location: ' . esc_html($location) . '</em>';
            }
            $output .= '</li>';
        }
    } else {
        $output .= '<li>No events found</li>';
    }
    $output .= '</ul>';
    wp_reset_postdata();
    return $output;
}
add_shortcode('list_events', 'cem_list_events');
