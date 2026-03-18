<?php
if (!defined('ABSPATH')) exit;

function events_register_post_type() {

    $labels = array(
    'name'          => 'Events',
    'singular_name' => 'Event',
    'add_new_item'  => 'Add New Event',
    'edit_item'     => 'Edit Event',
    'menu_name'     => 'Events',
    );

    $args = array(
     'labels'       => $labels,
     'public'       => true,
     'has_archive'  => true,
     'menu_icon'    => 'dashicons-calendar',
     'supports'     => array('title', 'editor', 'thumbnail', 'author'),
     'rewrite'      => array('slug' => 'events'),
     'show_in_rest' => true,
    );

    register_post_type('events', $args);
    
}
add_action('init', 'events_register_post_type');

/*  REGISTER SPEAKERS CPT
  */
    function speaker_register_post_type() {

        $labels = array(
            'name'          => 'Speakers',
            'singular_name' => 'Speaker',
            'add_new_item'  => 'Add New Speaker',
            'edit_item'     => 'Edit Speaker',
            'menu_name'     => 'Speakers',
        );

        $args = array(
            'labels'       => $labels,
            'public'       => true,
            'has_archive'  => true,
            'menu_icon'    => 'dashicons-microphone',
            'supports'     => array('title', 'editor', 'thumbnail', 'author'),
            'rewrite'      => array('slug' => 'speakers'),
            'show_in_rest' => true,
            'show_in_menu' => 'edit.php?post_type=events', 
        );

        register_post_type('speakers', $args);
    }
    add_action('init', 'speaker_register_post_type');

