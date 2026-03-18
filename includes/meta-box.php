    <?php
    if (!defined('ABSPATH')) exit;
    
    /* 
    ADD META BOX FOR EVENTS
    */
    function event_add_meta_box() {
        add_meta_box(
            'events_details',
            'Event Details',
            'events_meta_box_callback',
            'events',
            'normal',
            'high'
        );
    }
    add_action('add_meta_boxes', 'event_add_meta_box');

    /*
    ADD META BOX FOR SPEAKERS
     */
    function speaker_add_meta_box() {
        add_meta_box(
            'speaker_details',
            'Speaker Details',
            'speaker_meta_box_callback',
            'speakers',
            'normal',
            'high'
        );
    }
    add_action('add_meta_boxes', 'speaker_add_meta_box');

    /*
    EVENTS META BOX HTML
*/
    function events_meta_box_callback($post) {

        wp_nonce_field('events_save_meta', 'events_meta_nonce');

        $city        = get_post_meta($post->ID, '_events_city', true);
        $state       = get_post_meta($post->ID, '_events_state', true);
        $country     = get_post_meta($post->ID, '_events_country', true);
        $start_date  = get_post_meta($post->ID, '_events_start_date', true);
        $expiry_date = get_post_meta($post->ID, '_events_expiry_date', true);
    ?>

    <p>
        <label><strong>City:</strong></label><br>
        <input type="text" name="event_city" value="<?php echo esc_attr($city); ?>" style="width:100%;">
    </p>

    <p>
        <label><strong>State:</strong></label><br>
        <input type="text" name="event_state" value="<?php echo esc_attr($state); ?>" style="width:100%;">
    </p>

  <p>
    <label><strong>Country:</strong></label><br>

    <?php

    $countries = array(
        "IN" => "India",
        "US" => "United States",
        "CA" => "Canada",
        "UK" => "United Kingdom",
        "AU" => "Australia",
        "DE" => "Germany",
        "FR" => "France",
        "SG" => "Singapore",
        "JP" => "Japan",
        "AE" => "United Arab Emirates"
    );

    ?>

    <select name="event_country" style="width:100%;">

        <option value="">Select Country</option>

        <?php
        foreach ($countries as $key => $value) {
        ?>

            <option value="<?php echo esc_attr($key); ?>" <?php selected($country, $key); ?>>
                <?php echo esc_html($value); ?>
            </option>

        <?php
        }
        ?>

    </select>

</p>
    <p>
        <label><strong>Start Date:</strong></label><br>
        <input type="date" name="event_start_date" value="<?php echo esc_attr($start_date); ?>" style="width:100%;">
    </p>

    <p>
        <label><strong>Expiry Date:</strong></label><br>
        <input type="date" name="event_expiry_date" value="<?php echo esc_attr($expiry_date); ?>" style="width:100%;">
    </p>

    <p>
<label><strong>Select Speaker:</strong></label><br>

<?php

$speaker_selected = get_post_meta($post->ID, '_event_speaker', true);

$speakers = get_posts(array(
    'post_type' => 'speakers',
    'numberposts' => -1
));

?>

<select name="event_speaker" style="width:100%;">

<option value="">Select Speaker</option>

<?php
foreach ($speakers as $speaker) {
?>

<option value="<?php echo $speaker->ID; ?>" <?php selected($speaker_selected, $speaker->ID); ?>>
<?php echo esc_html($speaker->post_title); ?>
</option>

<?php
}
?>

</select>

</p>
    <?php
    }

    /* 
    SPEAKERS META BOX HTML
    */
    function speaker_meta_box_callback($post) {

        wp_nonce_field('speaker_save_meta', 'speaker_meta_nonce');

        $designation = get_post_meta($post->ID, '_speaker_designation', true);
        $company     = get_post_meta($post->ID, '_speaker_company', true);
        $email       = get_post_meta($post->ID, '_speaker_email', true);
        $phone       = get_post_meta($post->ID, '_speaker_phone', true);
    ?>

    <p>
        <label><strong>Designation:</strong></label><br>
        <input type="text" name="speaker_designation" value="<?php echo esc_attr($designation); ?>" style="width:100%;">
    </p>

    <p>
        <label><strong>Company:</strong></label><br>
        <input type="text" name="speaker_company" value="<?php echo esc_attr($company); ?>" style="width:100%;">
    </p>

    <p>
        <label><strong>Email:</strong></label><br>
        <input type="email" name="speaker_email" value="<?php echo esc_attr($email); ?>" style="width:100%;">
    </p>

    <p>
        <label><strong>Phone:</strong></label><br>
        <input type="text" name="speaker_phone" value="<?php echo esc_attr($phone); ?>" style="width:100%;">
    </p>

    <?php
    }

    /* 
    SAVE EVENTS META
    */
    function events_save_meta($post_id) {

    if (!isset($_POST['events_meta_nonce']) || !wp_verify_nonce($_POST['events_meta_nonce'], 'events_save_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['event_city']))
        update_post_meta($post_id, '_events_city', sanitize_text_field($_POST['event_city']));

    if (isset($_POST['event_state']))
        update_post_meta($post_id, '_events_state', sanitize_text_field($_POST['event_state']));

    if (isset($_POST['event_country']))
        update_post_meta($post_id, '_events_country', sanitize_text_field($_POST['event_country']));

    if (isset($_POST['event_start_date']))
        update_post_meta($post_id, '_events_start_date', sanitize_text_field($_POST['event_start_date']));

    if (isset($_POST['event_expiry_date']))
        update_post_meta($post_id, '_events_expiry_date', sanitize_text_field($_POST['event_expiry_date']));

    
    if (isset($_POST['event_speaker']))
        update_post_meta($post_id, '_event_speaker', intval($_POST['event_speaker']));

}
add_action('save_post', 'events_save_meta');
    /* 
    SAVE SPEAKERS META
   */
    function speaker_save_meta($post_id) {

        if (!isset($_POST['speaker_meta_nonce']) || !wp_verify_nonce($_POST['speaker_meta_nonce'], 'speaker_save_meta')) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

        if (!current_user_can('edit_post', $post_id)) return;

        if (isset($_POST['speaker_designation'])) update_post_meta($post_id, '_speaker_designation', sanitize_text_field($_POST['speaker_designation']));
        if (isset($_POST['speaker_company'])) update_post_meta($post_id, '_speaker_company', sanitize_text_field($_POST['speaker_company']));
        if (isset($_POST['speaker_email'])) update_post_meta($post_id, '_speaker_email', sanitize_email($_POST['speaker_email']));
        if (isset($_POST['speaker_phone'])) update_post_meta($post_id, '_speaker_phone', sanitize_text_field($_POST['speaker_phone']));
    }
   add_action('save_post_speakers', 'speaker_save_meta');