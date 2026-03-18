<?php
if (!defined('ABSPATH')) exit;

function events_register_taxonomy() {

    $labels = array(
        'name'          => 'Event Categories',
        'singular_name' => 'Event Category',
        'menu_name'     => 'Event Categories',
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'event-category'),
        'show_in_rest'      => true,
    );

    register_taxonomy('event_category', array('events'), $args);
}

add_action('init','events_register_taxonomy');
