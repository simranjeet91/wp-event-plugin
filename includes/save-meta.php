<?php
if (!defined('ABSPATH')) exit;

function events_save_meta_box($post_id) {


    if (!isset($_POST['events_meta_nonce'])) {
        return;
    }

    if (!wp_verify_nonce($_POST['events_meta_nonce'], 'events_save_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    if (isset($_POST['event_city'])) {
        update_post_meta($post_id, '_event_city', sanitize_text_field($_POST['event_city']));
    }
    if (isset($_POST['event_state'])) {
        update_post_meta($post_id, '_event_state', sanitize_text_field($_POST['event_state']));
    }
    if (isset($_POST['event_country'])) {
        update_post_meta($post_id, '_event_country', sanitize_text_field($_POST['event_country']));
    }
    if (isset($_POST['event_start_date'])) {
        update_post_meta($post_id, '_event_start_date', sanitize_text_field($_POST['event_start_date']));
    }
    if (isset($_POST['event_expiry_date'])) {
        update_post_meta($post_id, '_event_expiry_date', sanitize_text_field($_POST['event_expiry_date']));
    }
}

add_action('save_post', 'events_save_meta_box');