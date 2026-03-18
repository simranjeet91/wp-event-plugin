<?php
/**
 * Plugin Name: Events
 * Description: Custom Events Plugin
 * Version: 1.0
 * Author: Simran
 */

if (!defined('ABSPATH')) exit;

define('EVENTS_PATH', plugin_dir_path(__FILE__));
define('EVENTS_URL', plugin_dir_url(__FILE__));

require_once EVENTS_PATH . 'includes/post-type.php';
require_once EVENTS_PATH . 'includes/taxonomy.php';
require_once EVENTS_PATH . 'includes/meta-box.php';
require_once EVENTS_PATH . 'includes/save-meta.php';
require_once EVENTS_PATH . 'includes/shortcode-events.php';
require_once EVENTS_PATH . 'includes/user-profile-fields.php';
require_once EVENTS_PATH . 'includes/settings.php';

/**
 * Enqueue scripts and styles
 */
function events_ajax_scripts() {

    wp_enqueue_script(
        'events-ajax',
        EVENTS_URL . 'assets/js/events-ajax.js',
        array('jquery'),
        null,
        true
    );

    wp_localize_script(
        'events-ajax',
        'events_ajax',
        array(
            'ajax_url' => admin_url('admin-ajax.php')
        )
    );

    wp_enqueue_style(
        'events-style',
        EVENTS_URL . 'assets/css/events-style.css',
        array()
    );
}
add_action('wp_enqueue_scripts', 'events_ajax_scripts');

/**
 * AJAX search handlers
 */
add_action('wp_ajax_events_ajax_search', 'events_ajax_search');
add_action('wp_ajax_nopriv_events_ajax_search', 'events_ajax_search');

function events_ajax_search(){
    $city    = isset($_POST['city']) ? sanitize_text_field($_POST['city']) : '';
    $country = isset($_POST['country']) ? sanitize_text_field($_POST['country']) : '';

    $atts = array(
        'posts_per_page' => -1,
        'city' => $city,
        'country' => $country,
        'show_past' => 'no'
    );

    echo events_get_cards($atts);

    wp_die();
}

add_action('wp_ajax_load_events', 'events_ajax_load_events');
add_action('wp_ajax_nopriv_load_events', 'events_ajax_load_events');

function events_ajax_load_events() {
    $keyword   = isset($_POST['keyword']) ? sanitize_text_field($_POST['keyword']) : '';
    $event_cat = isset($_POST['event_cat']) ? sanitize_text_field($_POST['event_cat']) : '';
    $atts = array('posts_per_page' => -1);

    echo events_get_cards($atts, $keyword, $event_cat);
    wp_die();
}

/**
 * Single event template
 */
function events_single_template($template) {    
    if (is_singular('events')) {
        $plugin_template = plugin_dir_path(__FILE__) . 'templates/single-events.php';
        if (file_exists($plugin_template)) {
            return $plugin_template;
        }
    }
    return $template;
}
add_filter('template_include', 'events_single_template');

//  custom table for notifications
//  
function create_event_notification_table() {
    global $wpdb;

    $table = $wpdb->prefix . 'event_notifications';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table (
        id INT NOT NULL AUTO_INCREMENT,
        name VARCHAR(100) DEFAULT '',
        email VARCHAR(100) NOT NULL,
        event_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');// this file is for the data base 
    dbDelta($sql);
}
register_activation_hook(__FILE__, 'create_event_notification_table');

/**
 * AJAX handler to save user notification
 */
add_action('wp_ajax_save_notify_user', 'save_notify_user');
add_action('wp_ajax_nopriv_save_notify_user', 'save_notify_user');

function save_notify_user() {
    global $wpdb;

    $name     = sanitize_text_field($_POST['name'] ?? '');
    $email    = sanitize_email($_POST['email'] ?? '');
    $event_id = intval($_POST['event_id']);

    if (!$email || !$event_id) {
        wp_send_json_error("Invalid data");
    }

    $table = $wpdb->prefix . 'event_notifications';

    // Prevent duplicate entries
    $exists = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(id) FROM $table WHERE email=%s AND event_id=%d",
        $email, $event_id
    ));

    if ($exists) {
        wp_send_json_success("Already registered");
    } else {
        $wpdb->insert($table, [
            'name'     => $name,
            'email'    => $email,
            'event_id' => $event_id
        ]);
        wp_send_json_success("Saved");
    }

    wp_die();
}

/**
 * Cron schedule for 30 minutes
 */
add_filter('cron_schedules', function($schedules){
    $schedules['every_30_minutes'] = array(
        'interval' => 30 * 60,
        'display'  => 'Every 30 Minutes'
    );
    return $schedules;
});

// Schedule cron if not already scheduled
if (!wp_next_scheduled('events_reminder_cron')) {
    wp_schedule_event(time(), 'every_30_minutes', 'events_reminder_cron');
}

// Hook cron event
add_action('events_reminder_cron', 'event_notify_users');

/**
 * Cron function to notify users 24h before event
 */
function event_notify_users() {
    global $wpdb;

    $table = $wpdb->prefix . 'event_notifications';
 $users = $wpdb->get_results("SELECT id, name, email, event_id, created_at FROM $table");

    foreach ($users as $user) {
        $event_date = get_post_meta($user->event_id, '_events_start_date', true);
        if (!$event_date) continue;

        $event_time   = strtotime($event_date);
        $current_time = current_time('timestamp');
        $time_left    = $event_time - $current_time;

        // Notify 24h before
        if ($time_left <= 86400 && $time_left > 0) {
            wp_mail(
                $user->email,
                "Event Reminder",
                "Hi {$user->name}, your event \"" . get_the_title($user->event_id) . "\" starts in 24 hours."
            );

            // Remove from table after sending
            $wpdb->delete($table, ['id' => $user->id]);
        }
    }
}
add_action('init', 'create_event_notification_table');


