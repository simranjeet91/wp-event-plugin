<?php
if ( ! defined( 'ABSPATH' ) ) exit; 

/**
 * Display custom field on user profile (edit and add new)
 */
function my_custom_user_profile_fields( $user ) {
    $value = $user ? get_user_meta( $user->ID, 'linkedin_url', true ) : '';
    ?>
    <h2>Additional Information</h2>

    <table class="form-table">
        <tr>
            <th><label for="linkedin_url">LinkedIn Profile URL</label></th>
            <td>
                <input type="url" name="linkedin_url" id="linkedin_url" 
                       value="<?php echo esc_attr( $value ); ?>" 
                       class="regular-text" />
                <p class="description">Enter your full LinkedIn profile link.</p>
            </td>
        </tr>
    </table>
    <?php
}


add_action( 'show_user_profile', 'my_custom_user_profile_fields' );
add_action( 'edit_user_profile', 'my_custom_user_profile_fields' );


add_action( 'user_new_form', function($form_type){
    my_custom_user_profile_fields( null ); // no user yet
});

/**
 * Save the LinkedIn URL
 */
function my_save_custom_user_profile_fields( $user_id ) {


    if ( ! current_user_can( 'edit_user', $user_id ) ) {
        return false;
    }

    if ( isset( $_POST['linkedin_url'] ) ) {
        update_user_meta( $user_id, 'linkedin_url', sanitize_text_field( $_POST['linkedin_url'] ) );
    }
}


add_action( 'personal_options_update', 'my_save_custom_user_profile_fields' );
add_action( 'edit_user_profile_update', 'my_save_custom_user_profile_fields' );
add_action( 'user_register', 'my_save_custom_user_profile_fields' ); 